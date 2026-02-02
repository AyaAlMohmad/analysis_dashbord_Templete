<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class CallsReportController extends Controller
{
    private $projects = [
        'azyanaldhahran' => 'أزيان الظهران',
        'azyanalbashaer' => 'أزيان البشائر', 
        'azyanjeddah' => 'أزيان جدة',
        'azyanalfursan' => 'أزيان الفرسان'
    ];

    private $apiUrls = [
        'azyanaldhahran' => 'https://crm.azyanaldhahran.com/api/custom_reports/calls_leads_report_api',
        'azyanalbashaer' => 'https://crm.azyanalbashaer.com/api/custom_reports/calls_leads_report_api',
        'azyanjeddah' => 'https://crm.azyanjeddah.com/api/custom_reports/calls_leads_report_api',
        'azyanalfursan' => 'https://crm.azyanalfursan.com/api/custom_reports/calls_leads_report_api'
    ];

    public function projects(Request $request)
    {
        $defaultFromDate = date('Y-m-d', strtotime('-30 days'));
        $defaultToDate = date('Y-m-d');
        
        $from_date = $request->get('from_date', $defaultFromDate);
        $to_date = $request->get('to_date', $defaultToDate);
        
        return view('calls.projects', [
            'projects' => $this->projects,
            'from_date' => $from_date,
            'to_date' => $to_date
        ]);
    }

    public function projectCalls(Request $request, $project)
    {
        if (!isset($this->projects[$project])) {
            return redirect()->route('admin.calls.projects')
                ->with('error', 'المشروع غير موجود');
        }

        $from_date = $request->input('from_date');
        $to_date = $request->input('to_date');
        
        if (!$from_date || !$to_date) {
            $from_date = date('Y-m-d', strtotime('-30 days'));
            $to_date = date('Y-m-d');
        }

        Log::info("Fetching calls data for {$project} from {$from_date} to {$to_date}");
        
        // جلب البيانات الحقيقية
        $realData = $this->fetchRealCallsData($project, $from_date, $to_date);
        
        // إذا في بيانات حقيقية، استخدمها، وإلا استخدم الوهمية
        if ($realData && $realData->clients->count() > 0) {
            $callsData = $realData;
            $isSampleData = false;
        } else {
            $callsData = $this->getSampleData($project, $from_date, $to_date);
            $isSampleData = true;
        }

        return view('calls.project', [
            'project' => $project,
            'project_name' => $this->projects[$project],
            'reportData' => $callsData,
            'from_date' => $from_date,
            'to_date' => $to_date,
            'is_sample_data' => $isSampleData
        ]);
    }

    private function fetchRealCallsData($project, $from_date, $to_date)
    {
        try {
            $url = $this->apiUrls[$project] ?? '';
            
            if (!$url) {
                Log::error("No API URL for project: {$project}");
                return null;
            }

            Log::info("Calling API: {$url}");
            
            $response = Http::withOptions(['verify' => false])
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json'
                ])->timeout(30)
                  ->post($url, [
                      'date_from' => $from_date,
                      'date_to' => $to_date,
                      'status' => 'all'
                  ]);

            if ($response->successful()) {
                $apiData = $response->json();
                Log::info("API response successful for {$project}");
                
                // معالجة البيانات الجديدة (حسب الموظفين)
                return $this->processStaffBasedData($apiData, $from_date, $to_date);
            } else {
                Log::error("API failed for {$project}: " . $response->status());
            }
            
        } catch (\Exception $e) {
            Log::error('Error in fetchRealCallsData: ' . $e->getMessage());
        }
        
        return null;
    }

    private function processStaffBasedData($apiData, $from_date, $to_date)
    {
        // هيكلة البيانات الجديدة - حسب الموظفين
        $reportData = (object)[
            'date_from' => $from_date,
            'date_to' => $to_date,
            'clients' => collect(), // سنستخدمها للموظفين
            'totals' => (object)[
                'successful_total' => 0,
                'unsuccessful_total' => 0,
                'grand_total' => 0
            ],
            'is_staff_based' => true // علم أن البيانات حسب الموظفين
        ];

        if (!isset($apiData['success']) || $apiData['success'] !== true) {
            Log::error("API did not return success");
            return $reportData;
        }

        if (!isset($apiData['data']) || !is_array($apiData['data'])) {
            Log::error("No data array in API response");
            return $reportData;
        }

        $staffData = [];
        $totalSuccess = 0;
        $totalUnsuccess = 0;

        foreach ($apiData['data'] as $staff) {
            $staffName = $staff['staff_name_ar'] ?? $staff['staff_name_en'] ?? 'موظف غير معروف';
            
            // استخراج بيانات التحليل
            $leadsAnalysis = $staff['leads_analysis'] ?? [];
            
            $staffData[] = [
                'client_name' => $staffName . ' (' . ($staff['role'] ?? 'موظف') . ')',
                'interested' => $leadsAnalysis['interested'] ?? 0,
                'not_interested' => $leadsAnalysis['not_appropriate'] ?? 0, // not_appropriate = not_interested
                'no_call' => 0, // غير موجود في البيانات
                'not_qualified' => $leadsAnalysis['not_qualified'] ?? 0,
                'call_back' => $leadsAnalysis['call_back'] ?? 0,
                'no_answer' => $leadsAnalysis['no_answer'] ?? 0,
                'wrong_number' => $leadsAnalysis['wrong_number'] ?? 0,
                'closed' => $leadsAnalysis['closed'] ?? 0,
                'total_calls' => $staff['total_calls'] ?? 0,
                'unique_leads' => $staff['unique_leads_called'] ?? 0
            ];

            // حساب الإجماليات
            $totalSuccess += ($leadsAnalysis['interested'] ?? 0);
            $totalUnsuccess += 
                ($leadsAnalysis['not_appropriate'] ?? 0) +
                ($leadsAnalysis['call_back'] ?? 0) +
                ($leadsAnalysis['no_answer'] ?? 0) +
                ($leadsAnalysis['wrong_number'] ?? 0) +
                ($leadsAnalysis['closed'] ?? 0) +
                ($leadsAnalysis['not_qualified'] ?? 0);
        }

        $reportData->clients = collect($staffData);
        $reportData->totals->successful_total = $totalSuccess;
        $reportData->totals->unsuccessful_total = $totalUnsuccess;
        $reportData->totals->grand_total = $totalSuccess + $totalUnsuccess;

        Log::info("Processed {$reportData->clients->count()} staff members");
        
        return $reportData;
    }

    private function getSampleData($project, $from_date, $to_date)
    {
        // بيانات وهمية كـ fallback
       
        $clients = [];
        $numClients = rand(3, 7);
        
      
          
        
        
      
        
      

       
    }
}