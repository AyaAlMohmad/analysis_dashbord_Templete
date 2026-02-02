<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;

class ReservedUnitsController extends Controller
{
    private $apiUrls = [
        'azyanaldhahran' => 'https://crm.azyanaldhahran.com/api/custom_reports/reserved_items_report_api',
        'azyanalbashaer' => 'https://crm.azyanalbashaer.com/api/custom_reports/reserved_items_report_api',
        'azyanjeddah' => 'https://crm.azyanjeddah.com/api/custom_reports/reserved_items_report_api',
        'azyanalfursan' => 'https://crm.azyanalfursan.com/api/custom_reports/reserved_items_report_api',
    ];

    private $projectNames = [
        'azyanaldhahran' => 'أزيا النظارة',
        'azyanalbashaer' => 'أزيا البشائر',
        'azyanjeddah' => 'أزيا جدة',
        'azyanalfursan' => 'أزيا الفرسان',
    ];

   public function index(Request $request)
{
    // لا تضف قيم افتراضية - خليها فارغة إذا ما حط المستخدم
    $from_date = $request->input('from_date', '');
    $to_date = $request->input('to_date', '');
    
    return view('reserved-units.index', [
        'projects' => $this->projectNames,
        'from_date' => $from_date,
        'to_date' => $to_date,
    ]);
}

    public function show($project, Request $request)
    {
 
    // لا تضف قيم افتراضية هنا كمان
    $from_date = $request->input('from_date', '');
    $to_date = $request->input('to_date', '');
    $date_type = $request->input('date_type', 'reservation_date');
    
    // جلب جميع البيانات من الـ API
    $allUnitsData = $this->fetchAllUnits($project);
    
    // تصفية البيانات حسب التاريخ
    $filteredData = $this->filterByDate($allUnitsData, $from_date, $to_date, $date_type);
     
        // تطبيق البحث إذا كان موجود
        $searchParams = [
            'client_name' => $request->input('client_name'),
            'client_number' => $request->input('client_number'),
            'unit_number' => $request->input('unit_number'),
            'id_number' => $request->input('id_number'),
            'delegate_name' => $request->input('delegate_name'),
            'reservation_status' => $request->input('reservation_status'),
            'model_name' => $request->input('model_name'),
            'funding_bank' => $request->input('funding_bank'),
        ];
        
        if (array_filter($searchParams)) {
            $filteredData = $this->applySearchFilters($filteredData, $searchParams);
        }
        
        // Pagination
        $perPage = 50;
        $currentPage = $request->input('page', 1);
        $offset = ($currentPage - 1) * $perPage;
        $paginatedItems = array_slice($filteredData, $offset, $perPage);
        
        $units = new LengthAwarePaginator(
            $paginatedItems,
            count($filteredData),
            $perPage,
            $currentPage,
            [
                'path' => route('admin.reserved-units.show', $project),
                'query' => array_merge([
                    'from_date' => $from_date,
                    'to_date' => $to_date,
                    'date_type' => $date_type
                ], $searchParams)
            ]
        );
        
        // حساب الإحصائيات
        $reservedCount = 0;
        $contractedCount = 0;
        $totalValue = 0;
        
        foreach ($filteredData as $unit) {
            if ($unit->reservation_status === 'محجوز') $reservedCount++;
            if ($unit->reservation_status === 'تم التعاقد') $contractedCount++;
            
            $price = (float) str_replace(['ر.س', ',', ' '], '', $unit->unit_price);
            $totalValue += $price;
        }
        
        return view('reserved-units.show', [
            'project' => $project,
            'project_name' => $this->projectNames[$project] ?? $project,
            'units' => $units,
            'from_date' => $from_date,
            'to_date' => $to_date,
            'date_type' => $date_type,
            'total_count' => count($filteredData),
            'reserved_count' => $reservedCount,
            'contracted_count' => $contractedCount,
            'total_value' => $totalValue,
            'search_params' => $searchParams,
        ]);
    }

   /**
 * جلب جميع البيانات من الـ API بدون فلترة
 */
private function fetchAllUnits($project)
{
    if (!isset($this->apiUrls[$project])) {
        return [];
    }

    $cacheKey = "all_reserved_units_{$project}";
    
    return Cache::remember($cacheKey, 300, function () use ($project) {
        try {
            // إرسال طلب بدون أي فلترة للحصول على جميع البيانات
            $apiParams = [
                'report_type' => 'reserved_units',
                // لا تضف status هنا حتى تحصل على جميع البيانات
                // 'status' => 'تم تسديد الرسوم',
            ];
            
            $response = Http::timeout(60)->post($this->apiUrls[$project], $apiParams);
            
            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['data']['sources_data']) && is_array($data['data']['sources_data'])) {
                    $apiData = $data['data']['sources_data'];
                    return $this->processApiData($apiData);
                }
                
                return [];
                
            } else {
                Log::error('API Error: ' . $response->status());
                return [];
            }
            
        } catch (\Exception $e) {
            Log::error('Fetch Error: ' . $e->getMessage());
            return [];
        }
    });
}
    public function showProject($project, Request $request)
{
    $from_date = $request->input('from_date');
    $to_date = $request->input('to_date');
    
    // بناء الاستعلام الأساسي
    $query = Unit::where('project', $project);
    
    // إضافة شرط التاريخ فقط إذا كان موجود
    if (!empty($from_date)) {
        $query->where('reservation_date', '>=', $from_date);
    }
    
    if (!empty($to_date)) {
        $query->where('reservation_date', '<=', $to_date);
    }
    
    $units = $query->paginate(20);
    
    return view('admin.reserved-units.project', compact('units', 'project', 'from_date', 'to_date'));
}

    /**
     * تصفية البيانات حسب التاريخ محلياً
     */
  /**
 * تصفية البيانات حسب التاريخ محلياً
 */
/**
 * تصفية البيانات حسب التاريخ محلياً
 */
private function filterByDate($data, $from_date, $to_date, $date_type)
{
    if (empty($data)) {
        return [];
    }

    // إذا كانت التواريخ فارغة أو NULL، ارجع كل البيانات
    if (empty($from_date) && empty($to_date)) {
        return $data;
    }

    $from = null;
    $to = null;
    
    if (!empty($from_date) && $from_date != 'null' && $from_date != 'undefined') {
        try {
            $from = Carbon::parse($from_date)->startOfDay();
        } catch (\Exception $e) {
            // إذا كان التاريخ غير صالح، تجاهله
        }
    }
    
    if (!empty($to_date) && $to_date != 'null' && $to_date != 'undefined') {
        try {
            $to = Carbon::parse($to_date)->endOfDay();
        } catch (\Exception $e) {
            // إذا كان التاريخ غير صالح، تجاهله
        }
    }
    
    // إذا لم يكن هناك تاريخ من أو إلى (بعد التحقق)، ارجع كل البيانات
    if (!$from && !$to) {
        return $data;
    }
    
    return array_filter($data, function($item) use ($from, $to, $date_type) {
        if ($date_type == 'contract_date') {
            $dateStr = $item->contract_date;
        } else {
            $dateStr = $item->reservation_date;
        }
        
        // إذا كان التاريخ "غير محدد" لا نعرضه في الفلترة
        if ($dateStr == 'غير محدد' || empty($dateStr)) {
            return false;
        }
        
        try {
            $date = Carbon::parse($dateStr);
            
            // الفلترة حسب الشروط
            $fromCondition = true;
            $toCondition = true;
            
            if ($from) {
                $fromCondition = $date->gte($from);
            }
            
            if ($to) {
                $toCondition = $date->lte($to);
            }
            
            return $fromCondition && $toCondition;
        } catch (\Exception $e) {
            return false;
        }
    });
}
    /**
     * معالجة بيانات الـ API
     */
    private function processApiData($apiData)
    {
        $processed = [];
        
        foreach ($apiData as $item) {
            try {
                // استخراج تاريخ الحجز
                $reservationDate = $item['reserved_at_formatted'] ?? $item['reserved_at'] ?? '';
                
                if (empty($reservationDate) || $reservationDate == '0000-00-00') {
                    $reservationDate = 'غير محدد';
                }
                
                // تحديد حالة الحجز
                $actionAr = $item['action_ar'] ?? '';
                $reservationStatus = ($actionAr === 'تعاقد') ? 'تم التعاقد' : 'محجوز';
                
                // تنظيف building_area
                $buildingArea = $item['building_area'] ?? '0';
                $buildingArea = str_replace(',', '', $buildingArea);
                
                // تحديد حالة الدفع
                $hasPayment = false;
                if (isset($item['has_payment'])) {
                    $hasPayment = ($item['has_payment'] === true || $item['has_payment'] === 1 || $item['has_payment'] === '1');
                }
                
                // تنسيق السعر
                $price = $item['rate'] ?? 0;
                $unitPrice = $this->formatPrice($price);
                
                // تنسيق التواريخ
                $reservationDateFormatted = $this->formatDate($reservationDate);
                $contractDateFormatted = $this->formatDate($item['contract_date_formatted'] ?? '');
                
                $processed[] = (object) [
                    // بيانات العميل
                    'client_number' => $item['lead_id'] ?? 'N/A',
                    'client_name' => $item['lead_name'] ?? 'غير محدد',
                    'id_number' => $item['id_number'] ?? 'غير محدد',
                    'mobile_number' => $item['phonenumber'] ?? 'غير محدد',
                    'beneficiary_status' => $item['category_name'] ?? 'مستفيد',
                    
                    // بيانات الوحدة
                    'unit_number' => $item['description'] ?? 'N/A',
                    'model_name' => $item['model_name'] ?? 'غير محدد',
                    'unit_area' => (float) $buildingArea,
                    'land_area' => (float) ($item['land_area'] ?? 0),
                    'unit_price' => $unitPrice,
                    
                    // التواريخ
                    'reservation_date' => $reservationDateFormatted,
                    'contract_date' => $contractDateFormatted,
                    
                    // بيانات إضافية
                    'delegate_name' => $item['staff_full_name_ar'] ?? 'غير محدد',
                    'reservation_status' => $reservationStatus,
                    'funding_bank' => $item['bank_name'] ?? 'غير محدد',
                    'has_payment' => $hasPayment,
                ];
                
            } catch (\Exception $e) {
                continue;
            }
        }
        
        return $processed;
    }

    /**
     * تطبيق فلتر البحث
     */
    private function applySearchFilters($data, $params)
    {
        return array_filter($data, function($item) use ($params) {
            foreach ($params as $key => $value) {
                if (empty($value)) continue;
                
                switch ($key) {
                    case 'client_name':
                        if (stripos($item->client_name, $value) === false) return false;
                        break;
                    case 'client_number':
                        if (stripos($item->client_number, $value) === false) return false;
                        break;
                    case 'unit_number':
                        if (stripos($item->unit_number, $value) === false) return false;
                        break;
                    case 'id_number':
                        if (stripos($item->id_number, $value) === false) return false;
                        break;
                    case 'delegate_name':
                        if (stripos($item->delegate_name, $value) === false) return false;
                        break;
                    case 'reservation_status':
                        if ($item->reservation_status !== $value) return false;
                        break;
                    case 'model_name':
                        if (stripos($item->model_name, $value) === false) return false;
                        break;
                    case 'funding_bank':
                        if (stripos($item->funding_bank, $value) === false) return false;
                        break;
                }
            }
            return true;
        });
    }

    /**
     * تنسيق السعر
     */
    private function formatPrice($price)
    {
        if (is_numeric($price)) {
            return number_format((float)$price, 0) . ' ر.س';
        }
        
        if (is_string($price)) {
            $cleanPrice = preg_replace('/[^0-9.]/', '', $price);
            if (is_numeric($cleanPrice)) {
                return number_format((float)$cleanPrice, 0) . ' ر.س';
            }
        }
        
        return '0 ر.س';
    }

    /**
     * تنسيق التاريخ
     */
    private function formatDate($date)
    {
        if (empty($date) || $date == '0000-00-00' || $date == 'null' || $date == 'غير محدد') {
            return 'غير محدد';
        }
        
        try {
            return date('Y-m-d', strtotime($date));
        } catch (\Exception $e) {
            return $date;
        }
    }

    public function export($project, Request $request)
    {
        $from_date = $request->input('from_date');
        $to_date = $request->input('to_date');
        $date_type = $request->input('date_type', 'reservation_date');
        
        // جلب وتصفية البيانات
        $allUnitsData = $this->fetchAllUnits($project);
        $filteredData = $this->filterByDate($allUnitsData, $from_date, $to_date, $date_type);
        
        return response()->json([
            'success' => true,
            'project' => $this->projectNames[$project] ?? $project,
            'from_date' => $from_date,
            'to_date' => $to_date,
            'date_type' => $date_type,
            'total_units' => count($filteredData),
            'units' => $filteredData,
        ]);
    }
}