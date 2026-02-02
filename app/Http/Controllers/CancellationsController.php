<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class CancellationsController extends Controller
{
    private $projects = [
        'azyanaldhahran' => [
            'name' => 'أزيان الظهران',
            'icon' => 'fas fa-map-pin',
            'color' => '#2c3e50'
        ],
        'azyanalbashaer' => [
            'name' => 'أزيان البشائر',
            'icon' => 'fas fa-building',
            'color' => '#2980b9'
        ],
        'azyanjeddah' => [
            'name' => 'أزيان جدة',
            'icon' => 'fas fa-sun',
            'color' => '#e74c3c'
        ],
        'azyanalfursan' => [
            'name' => 'أزيان الفرسان',
            'icon' => 'fas fa-shield',
            'color' => '#27ae60'
        ]
    ];

    public function projects(Request $request)
{
    $defaultFromDate = date('Y-m-d', strtotime('-30 days'));
    $defaultToDate = date('Y-m-d');
    
    $from_date = $request->get('from_date', $defaultFromDate);
    $to_date = $request->get('to_date', $defaultToDate);
    
    return view('cancellations.projects', [
        'projects' => $this->projects,
        'from_date' => $from_date,
        'to_date' => $to_date
    ]);
}
    public function projectCancellations(Request $request, $project)
{
    if (!isset($this->projects[$project])) {
        return redirect()->route('admin.cancellations.projects')
            ->with('error', 'المشروع غير موجود');
    }

    $from_date = $request->input('from_date');
    $to_date = $request->input('to_date');
    
    if (!$from_date || !$to_date) {
        $from_date = date('Y-m-d', strtotime('-30 days'));
        $to_date = date('Y-m-d');
    }

    $cancellations = $this->fetchDataWithFilter($project, $from_date, $to_date);

    // غير هذا السطر من admin.cancellations.project إلى cancellations.project
    return view('cancellations.project', [
        'project' => $project,
        'project_name' => $this->projects[$project]['name'],
        'units' => $cancellations,
        'from_date' => $from_date,
        'to_date' => $to_date,
        'total_count' => $cancellations->count(),
        'total_amount' => $cancellations->sum('unit_price')
    ]);
}

    private function fetchDataWithFilter($project, $from_date, $to_date)
    {
        try {
            $url = "https://crm.{$project}.com/api/custom_reports/cancel_units_result_api";
            
            Log::info("Fetching all cancellations from API: {$project}");
            
            // جلب كل البيانات من الـ API بدون فلترة
            $response = Http::withOptions(['verify' => false])
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json'
                ])->timeout(60) // زيادة المهلة
                  ->post($url, []); // إرسال طلب بدون تواريخ
            
            if ($response->successful()) {
                $data = $response->json();
                
                // فلترة البيانات محلياً حسب تاريخ الإلغاء
                return $this->processDataWithFilter($data, $project, $from_date, $to_date);
            }
            
            Log::error("API Response failed: " . $response->status());
            
        } catch (\Exception $e) {
            Log::error('Error fetching data: ' . $e->getMessage());
        }
        
        return collect([]);
    }

    private function processDataWithFilter($apiData, $project, $from_date, $to_date)
    {
        $cancellations = collect();
        
        if (isset($apiData['status']) && $apiData['status'] === 'success') {
            if (isset($apiData['data']['sources_data']) && is_array($apiData['data']['sources_data'])) {
                
                Log::info("Total records from API: " . count($apiData['data']['sources_data']));
                
                foreach ($apiData['data']['sources_data'] as $item) {
                    // احصل على تاريخ الإلغاء
                    $cancelledDate = $this->getCancelledDate($item);
                    
                    // تحقق إذا كان تاريخ الإلغاء في النطاق
                    if (!$this->isDateInRange($cancelledDate, $from_date, $to_date)) {
                        continue; // تخطى إذا كان خارج النطاق
                    }
                    
                    $cancellations->push((object)[
                        'unit_number' => $this->getUnitNumber($item),
                        'client_name' => $this->getClientName($item),
                        'mobile' => $this->getMobile($item),
                        'unit_type' => $this->getUnitType($item),
                        'unit_price' => $this->getUnitPrice($item),
                        'delegate' => $this->getDelegate($item),
                        'reserved_date' => $this->getReservedDate($item),
                        'cancelled_date' => $cancelledDate,
                        'days' => $this->getDaysCount($item),
                        'project' => $project
                    ]);
                }
                
                Log::info("Filtered records: " . $cancellations->count());
            }
        }
        
        return $cancellations;
    }
    

    // دالة للتحقق من تاريخ في نطاق
    private function isDateInRange($date, $from, $to)
    {
        if (empty($date)) {
            return false;
        }
        
        try {
            // تحويل التواريخ إلى كاربون
            $dateObj = Carbon::parse($date);
            $fromObj = Carbon::parse($from)->startOfDay();
            $toObj = Carbon::parse($to)->endOfDay();
            
            // التحقق إذا كان التاريخ بين from و to
            return $dateObj->between($fromObj, $toObj);
            
        } catch (\Exception $e) {
            Log::warning("Date parsing error: " . $e->getMessage());
            return false;
        }
    }

    // باقي الدوال كما هي مع تعديل بسيط في getCancelledDate
    private function getCancelledDate($item)
    {
        $date = $item['created_at'] ?? '';
        
        // إذا كان التاريخ يحتوي على T (ISO format)
        if (strpos($date, 'T') !== false) {
            return explode('T', $date)[0];
        }
        
        // تصحيح التنسيق "2025-11-3006:01:08" إلى "2025-11-30"
        if (preg_match('/^(\d{4}-\d{2}-\d{2})(\d{2}:\d{2}:\d{2})$/', $date, $matches)) {
            return $matches[1]; // تاريخ فقط
        }
        
        // إذا كان التاريخ يحتوي على مسافة
        if (preg_match('/^(\d{4}-\d{2}-\d{2})\s/', $date, $matches)) {
            return $matches[1]; // تاريخ فقط
        }
        
        return $date;
    }

    private function getUnitNumber($item)
    {
        if (isset($item['data_old'])) {
            $data = json_decode($item['data_old'], true);
            return $data['description'] ?? $item['item_description'] ?? 'N/A';
        }
        return $item['item_description'] ?? 'N/A';
    }

    private function getClientName($item)
    {
        if (isset($item['lead_data']['name'])) {
            return $item['lead_data']['name'];
        }
        
        $first = $this->extractName($item['user_firstname'] ?? '');
        $last = $this->extractName($item['user_lastname'] ?? '');
        
        return trim($first . ' ' . $last) ?: 'غير معروف';
    }

    private function extractName($nameData)
    {
        if (strpos($nameData, '{') === 0) {
            $data = json_decode($nameData, true);
            return $data['ar'] ?? $data['en'] ?? '';
        }
        return $nameData;
    }

    private function getMobile($item)
    {
        return $item['lead_data']['phone'] ?? 'N/A';
    }

    private function getUnitType($item)
    {
        if (isset($item['data_old'])) {
            $data = json_decode($item['data_old'], true);
            return $data['unit'] ?? 'غير محدد';
        }
        return 'غير محدد';
    }

    private function getUnitPrice($item)
    {
        if (isset($item['data_old'])) {
            $data = json_decode($item['data_old'], true);
            return (float)($data['rate'] ?? 0);
        }
        return 0;
    }

    private function getDelegate($item)
    {
        $first = $this->extractName($item['user_firstname'] ?? '');
        $last = $this->extractName($item['user_lastname'] ?? '');
        
        return trim($first . ' ' . $last) ?: 'غير معروف';
    }

    private function getReservedDate($item)
    {
        if (isset($item['data_old'])) {
            $data = json_decode($item['data_old'], true);
            $date = $data['reserved_at'] ?? '';
            
            // تصحيح التاريخ إذا كان 0000-00-00
            if ($date === '0000-00-00' || $date === '1970-01-01') {
                return '';
            }
            
            return $date;
        }
        return '';
    }

    private function getDaysCount($item)
    {
        $reserved = $this->getReservedDate($item);
        $cancelled = $this->getCancelledDate($item);
        
        if ($reserved && $cancelled && $reserved !== '0000-00-00' && $reserved !== '1970-01-01') {
            try {
                $reservedDate = Carbon::parse($reserved);
                $cancelledDate = Carbon::parse($cancelled);
                
                // تأكد أن تاريخ الإلغاء بعد تاريخ الحجز
                if ($cancelledDate->greaterThan($reservedDate)) {
                    return $reservedDate->diffInDays($cancelledDate);
                }
            } catch (\Exception $e) {
                Log::warning('Error calculating days: ' . $e->getMessage());
            }
        }
        
        return 0;
    }
}