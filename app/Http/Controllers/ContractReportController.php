<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ContractReportController extends Controller
{
    // روابط الـ APIs
    private $projectApis = [
        'dhahran' => 'https://crm.azyanaldhahran.com/api/custom_reports/contracted_report_api',
        'bashaer' => 'https://crm.azyanalbashaer.com/api/custom_reports/contracted_report_api',
        'jeddah' => 'https://crm.azyanjeddah.com/api/custom_reports/contracted_report_api',
        'alfursan' => 'https://crm.azyanalfursan.com/api/custom_reports/contracted_report_api',
    ];

    // أسماء المشاريع
    private $projectNames = [
        'dhahran' => 'الظهران',
        'bashaer' => 'البشائر',
        'jeddah' => 'جدة',
        'alfursan' => 'الفُرسان',
    ];

    /**
     * عرض قائمة المشاريع
     */
  /**
 * عرض قائمة المشاريع
 */
public function index(Request $request)
{
    // فقط احصل على التواريخ من الـ request، لا تعطي قيم افتراضية
    $from_date = $request->get('from_date');
    $to_date = $request->get('to_date');
    
    // جمع بيانات جميع المشاريع
    $projects = [];
    foreach ($this->projectNames as $key => $name) {
        $data = $this->getProjectData($key, $from_date, $to_date);
        
        // إذا لم تكن هناك تواريخ، استخدم جميع البيانات
        if (!$from_date && !$to_date) {
            $filteredUnits = $data['units'] ?? [];
        } else {
            // إذا كان هناك تواريخ، قم بالتصفية
            $filteredUnits = $this->filterByContractDate($data['units'] ?? [], $from_date, $to_date);
        }
        
        $projects[$key] = [
            'name' => $name,
            'count' => count($filteredUnits),
            'amount' => $this->calculateTotalAmount($filteredUnits)
        ];
    }
    
    return view('contracts.projects', compact('projects', 'from_date', 'to_date'));
}
    /**
     * عرض تفاصيل عقود مشروع معين
     */
 /**
 * عرض تفاصيل عقود مشروع معين
 */
public function show($project, Request $request)
{
    // فقط احصل على التواريخ من الـ request
    $from_date = $request->get('from_date');
    $to_date = $request->get('to_date');
    
    if (!array_key_exists($project, $this->projectNames)) {
        abort(404, 'المشروع غير موجود');
    }
    
    // جلب البيانات من الـAPI
    $data = $this->getProjectData($project, $from_date, $to_date);
    
    // **إذا لم تكن هناك تواريخ، استخدم جميع البيانات**
    if (!$from_date && !$to_date) {
        $filteredUnits = $data['units'] ?? [];
    } else {
        // إذا كان هناك تواريخ، قم بالتصفية
        $filteredUnits = $this->filterByContractDate($data['units'] ?? [], $from_date, $to_date);
    }
    
    // **إزالة التكرارات بناءً على item_id**
    $uniqueUnits = [];
    $seenItemIds = [];
    
    foreach ($filteredUnits as $unit) {
        $itemId = $unit['item_id'] ?? null;
        
        if ($itemId && !in_array($itemId, $seenItemIds)) {
            $uniqueUnits[] = $unit;
            $seenItemIds[] = $itemId;
        }
    }
    
    // تحويل البيانات إلى كائنات
    $units = collect($uniqueUnits)->map(function ($item) {
        return (object) [
            'item_id' => $item['item_id'] ?? 'N/A',
            'rate' => isset($item['rate']) ? floatval($item['rate']) : 0,
            'description' => $item['description'] ?? 'N/A',
            'lead_id' => $item['lead_id'] ?? 'N/A',
            'contracted_date' => $item['contracted_date'] ?? 'N/A',
            'lead_name' => $item['lead_name'] ?? 'N/A',
            'phonenumber' => $item['phonenumber'] ?? 'N/A',
            'staff_id' => $item['staff_id'] ?? 'N/A',
            'id_number' => $item['id_number'] ?? 'N/A',
            'action' => $item['action'] ?? 'N/A',
            'bank_name' => $item['bank_name'] ?? 'N/A',
            'staff_full_name_ar' => $item['staff_full_name_ar'] ?? 'N/A',
            'contracted_date_formatted' => $item['contracted_date_formatted'] ?? 'N/A'
        ];
    });
    
    $total_count = count($units);
    $total_amount = $units->sum('rate');
    $project_name = $this->projectNames[$project];
    
    // تسجيل للفحص
    Log::info("Showing {$total_count} unique contracts for {$project} from " . ($from_date ? $from_date : 'all') . " to " . ($to_date ? $to_date : 'all'));
    
    return view('contracts.details', compact(
        'units', 'total_count', 'total_amount', 
        'project_name', 'project', 'from_date', 'to_date'
    ));
}
    /**
     * جلب بيانات المشروع من الـAPI
     */
    private function getProjectData($project, $from_date, $to_date)
    {
        // استخدم التواريخ في الـcache key فقط
        $cacheKey = "contract_report_{$project}_{$from_date}_{$to_date}";
        
        return Cache::remember($cacheKey, 300, function () use ($project, $from_date, $to_date) {
            try {
                $apiUrl = $this->projectApis[$project] ?? null;
                
                if (!$apiUrl) {
                    return ['units' => [], 'total_count' => 0, 'total_amount' => 0];
                }
                
                // الـAPI يتجاهل التواريخ، لكن نرسلها لأي حال
                $response = Http::timeout(60)
                    ->withoutVerifying()
                    ->withHeaders([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                    ])
                    ->post($apiUrl, [
                        'from_date' => $from_date,
                        'to_date' => $to_date
                    ]);
                
                if ($response->successful()) {
                    $data = $response->json();
                    
                    Log::info("API Response for {$project}: " . count($data['data']['sources_data'] ?? []) . " total units");
                    
                    if (isset($data['status']) && $data['status'] === 'success' && isset($data['data']['sources_data'])) {
                        $units = $data['data']['sources_data'];
                        
                        // حساب المجموع الكلي من كل البيانات
                        $total_amount = 0;
                        foreach ($units as $unit) {
                            $total_amount += floatval($unit['rate'] ?? 0);
                        }
                        
                        return [
                            'units' => $units,
                            'total_count' => count($units), // العدد الكلي
                            'total_amount' => $total_amount // المجموع الكلي
                        ];
                    }
                }
                
                return ['units' => [], 'total_count' => 0, 'total_amount' => 0];
                
            } catch (\Exception $e) {
                Log::error("Error fetching contract data for {$project}: " . $e->getMessage());
                return ['units' => [], 'total_count' => 0, 'total_amount' => 0];
            }
        });
    }

    /**
     * تصفية البيانات حسب تاريخ التعاقد
     */
    private function filterByContractDate($units, $from_date, $to_date)
    {
        if (empty($units)) {
            return [];
        }
        
        $filtered = [];
        
        foreach ($units as $unit) {
            $contractDate = $unit['contracted_date'] ?? null;
            
            // إذا كان التاريخ فارغ، نضيفه للنتيجة (حسب طلبك)
            if (!$contractDate) {
                $filtered[] = $unit;
                continue;
            }
            
            // تحقق إذا التاريخ بين الفترة المطلوبة
            if ($contractDate >= $from_date && $contractDate <= $to_date) {
                $filtered[] = $unit;
            }
        }
        
        Log::info("Filtered units: " . count($filtered) . " out of " . count($units) . " for period {$from_date} to {$to_date}");
        
        return $filtered;
    }

    /**
     * حساب المجموع من وحدات مفلترة
     */
    private function calculateTotalAmount($units)
    {
        $total = 0;
        foreach ($units as $unit) {
            $total += floatval($unit['rate'] ?? 0);
        }
        return $total;
    }
    
    /**
     * اختبار الـAPI
     */
    public function testApi($project = 'dhahran')
    {
        $apiUrl = $this->projectApis[$project] ?? null;
        
        if (!$apiUrl) {
            return response()->json(['error' => 'API URL not found for project: ' . $project], 404);
        }
        
        $from_date = '2025-12-01';
        $to_date = '2025-12-02';
        
        try {
            $response = Http::timeout(30)
                ->withoutVerifying()
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])
                ->post($apiUrl, [
                    'from_date' => $from_date,
                    'to_date' => $to_date
                ]);
            
            $result = [
                'project' => $project,
                'api_url' => $apiUrl,
                'request' => [
                    'from_date' => $from_date,
                    'to_date' => $to_date
                ],
                'status' => $response->status(),
                'success' => $response->successful(),
            ];
            
            if ($response->successful()) {
                $data = $response->json();
                $result['response'] = $data;
                
                if (isset($data['data']['sources_data'])) {
                    $allUnits = $data['data']['sources_data'];
                    
                    // التصفية محلياً
                    $filteredUnits = $this->filterByContractDate($allUnits, $from_date, $to_date);
                    
                    $result['data_analysis'] = [
                        'total_units_from_api' => count($allUnits),
                        'filtered_units_by_date' => count($filteredUnits),
                        'filter_period' => "{$from_date} to {$to_date}",
                        'expected_for_period' => 'Only contracts with contracted_date in Dec 2025',
                        'actual_filtered' => array_column($filteredUnits, 'item_id')
                    ];
                }
            }
            
            return response()->json($result, 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'project' => $project,
                'url' => $apiUrl
            ], 500);
        }
    }
    public function debugData($project = 'dhahran')
{
    $from_date = '2025-11-01';
    $to_date = '2025-11-30';
    
    $data = $this->getProjectData($project, $from_date, $to_date);
    
    // تصفية البيانات
    $filteredUnits = $this->filterByContractDate($data['units'] ?? [], $from_date, $to_date);
    
    // تحليل التكرار
    $itemIds = array_column($filteredUnits, 'item_id');
    $duplicates = array_count_values($itemIds);
    
    $uniqueCount = count(array_unique($itemIds));
    $totalCount = count($filteredUnits);
    
    $result = [
        'from_date' => $from_date,
        'to_date' => $to_date,
        'total_from_api' => count($data['units'] ?? []),
        'filtered_count' => $totalCount,
        'unique_count' => $uniqueCount,
        'has_duplicates' => $totalCount !== $uniqueCount,
        'duplicate_analysis' => array_filter($duplicates, function($count) {
            return $count > 1;
        }),
        'sample_data' => [
            'first_5_items' => array_slice(array_column($filteredUnits, 'item_id'), 0, 5),
            'last_5_items' => array_slice(array_column($filteredUnits, 'item_id'), -5, 5),
        ],
        'all_item_ids' => $itemIds
    ];
    
    return response()->json($result);
}
}