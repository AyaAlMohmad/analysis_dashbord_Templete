<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\BudgetItem;
use Illuminate\Support\Facades\DB;

class CostLegislatorController extends Controller
{
  public function index($site, $id = null)
{
    // جلب كل المشاريع لهذا الموقع مع العلاقات المطلوبة
    $projects = Project::where('site', $site)->with('budgetItems')->get();

    $project = null;
    $budget = (object) []; // دائمًا كائن لتفادي أخطاء في ال view
    $action = route('admin.cost_legislator.store', $site);
    $method = 'POST';
    $scriptPath = asset('vendor/cost_legislator/scripts.js');

    if ($id) {
        // إذا مررنا id نعرض ذلك المشروع (تحرير)
        $project = Project::where('site', $site)->with('budgetItems')->findOrFail($id);
    } elseif ($projects->isNotEmpty()) {
        // إذا لم يمرر id لكن توجد مشاريع للموقع نأخذ أول مشروع تلقائياً
        $project = $projects->first();
    }

    if ($project) {
        // إذا وجد مشروع: نحضر الـmeta و نحوله لكائن (stdClass) حتى تعمل $budget->field في الBlade
        $meta = $project->meta ?? null;
        if ($meta && is_string($meta)) {
            $decoded = json_decode($meta, true);
            // إذا أردت أن يكون قابل للوصول كـ $budget->villa_count استخدم cast to object
            $budget = (object) ($decoded ?: []);
        } elseif (is_array($meta)) {
            $budget = (object) $meta;
        } elseif (is_object($meta)) {
            $budget = $meta;
        } else {
            $budget = (object) [];
        }

        // ضبط بيانات النموذج لتعمل كـ update
        $action = route('admin.cost_legislator.update', [$site, $project->id]);
        $method = 'PUT';
    } else {
        // لا توجد بيانات: نعرض نموذج جديد (افتراضياته في الBlade تبقى كما هي)
        $budget = (object) [];
        $action = route('admin.cost_legislator.store', $site);
        $method = 'POST';
    }

    return view('cost_legislator.index', compact('projects', 'project', 'budget', 'action', 'method', 'site', 'scriptPath'));
}


   public function store(Request $request, $site)
{
    $validated = $this->validateRequest($request);

    DB::beginTransaction();
    try {
        $data = $this->gatherBudgetData($request);

        $project = Project::create([
            'name' => $request->input('name', 'Budget Project'),
            'site' => $site,
            'meta' => json_encode($data),
        ]);

        $this->storeBudgetItems($project->id, $request);

        DB::commit();

        // بعد الإنشاء - نعيد التوجيه إلى صفحة القائمة مع فتح المشروع (عرض بياناته)
        return redirect()->route('admin.cost_legislator.index', [$site, $project->id])
                         ->with('success', 'تم الحفظ بنجاح');
    } catch (\Throwable $e) {
        DB::rollBack();
        return redirect()->back()->with('error', 'خطأ أثناء الحفظ: ' . $e->getMessage());
    }
}


    public function update(Request $request, $site, $id)
    {
        $validated = $this->validateRequest($request);

        $project = Project::where('site', $site)->findOrFail($id);

        DB::beginTransaction();
        try {
            $data = $this->gatherBudgetData($request);

            $project->meta = json_encode($data);
            $project->name = $request->input('name', $project->name);
            $project->save();

            $project->budgetItems()->delete();
            $this->storeBudgetItems($project->id, $request);

            DB::commit();

            return redirect()->route('admin.cost_legislator.index', [$site, $project->id])->with('success', 'Updated');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'خطأ أثناء التحديث: ' . $e->getMessage());
        }
    }

    protected function gatherBudgetData(Request $request)
    {
        return $request->except(['_token','_method']);
    }

    protected function storeBudgetItems(int $projectId, Request $request)
    {
        $items = [
            ['section' => 'fixed', 'key' => 'identity', 'title' => 'هوية', 'type' => 'single'],
            ['section' => 'fixed', 'key' => 'website', 'title' => 'تأسيس موقع الكتروني المشروع', 'type' => 'single'],
            ['section' => 'fixed', 'key' => 'opening', 'title' => 'الافتتاح', 'type' => 'single'],
            ['section' => 'fixed', 'key' => 'printing', 'title' => 'مطبوعات', 'type' => 'single'],
            ['section' => 'fixed', 'key' => 'system', 'title' => 'النظام', 'type' => 'single'],
            ['section' => 'fixed', 'key' => 'movie', 'title' => '3d movie', 'type' => 'single'],
            ['section' => 'fixed', 'key' => 'design', 'title' => 'Interior design', 'type' => 'single'],
            ['section' => 'fixed', 'key' => 'other', 'title' => 'أخرى', 'type' => 'single'],
            ['section' => 'fixed', 'key' => 'devices', 'title' => 'أجهزة', 'type' => 'single'],
            ['section' => 'fixed', 'key' => 'models', 'title' => 'مجسمات عرض', 'type' => 'single'],

            ['section' => 'periodic', 'key' => 'ads', 'title' => 'الحملات الاعلانية', 'type' => 'monthly_total'],
            ['section' => 'periodic', 'key' => 'subscriptions', 'title' => 'اشتراكات وانظمة اخرى', 'type' => 'monthly_total'],
            ['section' => 'periodic', 'key' => 'production', 'title' => 'انتاج فني', 'type' => 'monthly_total'],
            ['section' => 'periodic', 'key' => 'cashback', 'title' => 'عروض استرداد نقدي للعملاء', 'type' => 'monthly_total'],
            ['section' => 'periodic', 'key' => 'events', 'title' => 'معارض وفعاليات', 'type' => 'monthly_total'],
            ['section' => 'periodic', 'key' => 'influencers', 'title' => 'مؤثرين', 'type' => 'monthly_total'],

            ['section' => 'staff', 'key' => 'supervisor', 'title' => 'مشرف مبيعات', 'type' => 'salary'],
            ['section' => 'staff', 'key' => 'sales_rep', 'title' => 'ممثل مبيعات', 'type' => 'salary'],
            ['section' => 'staff', 'key' => 'contracts', 'title' => 'متابع عقود', 'type' => 'salary'],
            ['section' => 'staff', 'key' => 'phone_supervisor', 'title' => 'مشرف مبيعات هاتفية', 'type' => 'salary'],
            ['section' => 'staff', 'key' => 'call_center', 'title' => 'كول سنتر', 'type' => 'salary'],

            ['section' => 'consultant', 'key' => 'kayan', 'title' => 'شركة الكيان المتحدة', 'type' => 'monthly_total'],
            ['section' => 'consultant', 'key' => 'masar', 'title' => 'شركة دار الارجوان (مسار)', 'type' => 'monthly_total'],

            ['section' => 'general', 'key' => 'operational', 'title' => 'مصاريف تشغيلية لوجستية وتشغيل مراكز ومكاتب بيع', 'type' => 'monthly_total'],

            ['section' => 'commission', 'key' => 'consultant_commission', 'title' => 'استشاري المبيعات', 'type' => 'commission'],
            ['section' => 'commission', 'key' => 'call_center_commission', 'title' => 'مركز الاتصال', 'type' => 'commission'],
            ['section' => 'commission', 'key' => 'supervisor_commission', 'title' => 'عمولة مدير ومشرف المبيعات', 'type' => 'commission'],
            ['section' => 'commission', 'key' => 'marketing_commission', 'title' => 'عمولة قسم التسويق', 'type' => 'commission'],
            ['section' => 'commission', 'key' => 'kayan_commission', 'title' => 'عمولة شركة الكيان المتحدة', 'type' => 'commission'],
            ['section' => 'commission', 'key' => 'masar_commission', 'title' => 'عمولة شركة دار الارجوان (مسار)', 'type' => 'commission'],
        ];

        $order = 1;
        $toInsert = [];

        foreach ($items as $item) {
            $k = $item['key'];

            if ($item['type'] === 'single') {
                $totalKey = $k . '_cost';
                $notesKey = $k . '_notes';
                $paymentKey = $k . '_payment_method';

                $total = $this->toDecimal($request->input($totalKey), true);

                // skip entirely empty (all zeros) if desired:
                // if ($total == 0.00) { continue; }

                $toInsert[] = [
                    'project_id' => $projectId,
                    'section' => $item['section'],
                    'title' => $item['title'],
                    'notes' => $request->input($notesKey, ''),
                    'payment_method' => $request->input($paymentKey, ''),
                    'unit_amount' => 0.00,
                    'monthly_amount' => 0.00,
                    'total_amount' => $total,
                    'quantity' => null,
                    'order' => $order++,
                ];
            }

            if ($item['type'] === 'monthly_total') {
                $monthlyKey = $k . '_monthly_cost';
                $totalKey = $k . '_total_cost';
                $notesKey = $k . '_notes';
                $paymentKey = $k . '_payment_method';

                $monthly = $this->toDecimal($request->input($monthlyKey), true);
                $total = $this->toDecimal($request->input($totalKey), true);

                // if ($monthly == 0.00 && $total == 0.00) { continue; }

                $toInsert[] = [
                    'project_id' => $projectId,
                    'section' => $item['section'],
                    'title' => $item['title'],
                    'notes' => $request->input($notesKey, ''),
                    'payment_method' => $request->input($paymentKey, ''),
                    'unit_amount' => 0.00,
                    'monthly_amount' => $monthly,
                    'total_amount' => $total,
                    'quantity' => null,
                    'order' => $order++,
                ];
            }

            if ($item['type'] === 'salary') {
                $salaryKey = $k . '_salary';
                $countKey = $k . '_count';
                $monthlyCostKey = $k . '_monthly_cost';
                $totalKey = $k . '_total_cost';
                $notesKey = $k . '_notes';
                $paymentKey = $k . '_payment_method';

                $salary = $this->toDecimal($request->input($salaryKey), true);
                $count = $request->input($countKey);
                $monthlyCost = $this->toDecimal($request->input($monthlyCostKey), true);
                $total = $this->toDecimal($request->input($totalKey), true);

                // if ($salary == 0.00 && $monthlyCost == 0.00 && $total == 0.00) { continue; }

                $toInsert[] = [
                    'project_id' => $projectId,
                    'section' => $item['section'],
                    'title' => $item['title'],
                    'notes' => $request->input($notesKey, ''),
                    'payment_method' => $request->input($paymentKey, ''),
                    'unit_amount' => $salary,
                    'monthly_amount' => $monthlyCost,
                    'total_amount' => $total,
                    'quantity' => $count ? intval($count) : null,
                    'order' => $order++,
                ];
            }

            if ($item['type'] === 'commission') {
                $perUnitKey = $k . '_per_unit';
                $totalKey = $k . '_total';
                $notesKey = $k . '_notes';
                $paymentKey = $k . '_payment_method';

                $perUnit = $this->toDecimal($request->input($perUnitKey), true);
                $total = $this->toDecimal($request->input($totalKey), true);

                // if ($perUnit == 0.00 && $total == 0.00) { continue; }

                $toInsert[] = [
                    'project_id' => $projectId,
                    'section' => $item['section'],
                    'title' => $item['title'],
                    'notes' => $request->input($notesKey, ''),
                    'payment_method' => $request->input($paymentKey, ''),
                    'unit_amount' => $perUnit,
                    'monthly_amount' => 0.00,
                    'total_amount' => $total,
                    'quantity' => null,
                    'order' => $order++,
                ];
            }
        }

        if (!empty($toInsert)) {
            foreach ($toInsert as $row) {
                BudgetItem::create($row);
            }
        }
    }

    protected function toDecimal($val, $forceZeroWhenNull = false)
    {
        if ($val === null || $val === '') {
            return $forceZeroWhenNull ? 0.00 : null;
        }

        if (is_string($val)) {
            $val = str_replace([' ', ','], ['', '.'], $val);
        }

        if (is_numeric($val)) {
            return round((float)$val, 2);
        }

        return $forceZeroWhenNull ? 0.00 : null;
    }

    protected function validateRequest(Request $request)
    {
        return $request->validate([
            'name' => 'nullable|string|max:255',
        ]);
    }

    public function destroy($site, $id)
    {
        $project = Project::where('site', $site)->findOrFail($id);

        DB::beginTransaction();
        try {
            $project->budgetItems()->delete();
            $project->delete();

            DB::commit();
            return redirect()->route('admin.cost_legislator.index', $site)->with('success', 'Deleted');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'خطأ أثناء الحذف: ' . $e->getMessage());
        }
    }
}
