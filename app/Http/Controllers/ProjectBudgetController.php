<?php

namespace App\Http\Controllers;

use App\Models\ProjectBudget;
use App\Models\BudgetDetail;
use Illuminate\Http\Request;

class ProjectBudgetController extends Controller
{
    public function index()
    {
        $budgets = ProjectBudget::with('details')->get();
        return view('budgets.index', compact('budgets'));
    }

    public function create()
    {
        return view('budgets.create');
    }

   public function store(Request $request)
{
   
    $request->validate([
        'project_name' => 'required|string|max:255',
        'villa_count' => 'required|integer|min:0',
        'townhouse_count' => 'required|integer|min:0',
        'apartment_count' => 'required|integer|min:0',
        'villa_avg_price' => 'required|numeric|min:0',
        'townhouse_avg_price' => 'required|numeric|min:0',
        'apartment_avg_price' => 'required|numeric|min:0',
        'total_sale_months' => 'required|integer|min:1',
    ]);

    \Log::info('Form Data:', $request->all()); // للت debugging

    $budget = new ProjectBudget($request->all());
    $budget->calculateTotals();
    $budget->save();

    // حفظ التفاصيل
    $this->saveBudgetDetails($budget, $request);

    return redirect()->route('admin.budgets.index')
        ->with('success', 'تم حفظ الموازنة بنجاح');
}

    public function show(ProjectBudget $projectBudget)
    {
        $projectBudget->load('details');
        return view('budgets.show', compact('projectBudget'));
    }

    public function edit(ProjectBudget $projectBudget)
    {
        $projectBudget->load('details');
        return view('budgets.edit', compact('projectBudget'));
    }

    public function update(Request $request, ProjectBudget $projectBudget)
    {
        $request->validate([
            'project_name' => 'required|string|max:255',
            'villa_count' => 'required|integer|min:0',
            'townhouse_count' => 'required|integer|min:0',
            'apartment_count' => 'required|integer|min:0',
            'villa_avg_price' => 'required|numeric|min:0',
            'townhouse_avg_price' => 'required|numeric|min:0',
            'apartment_avg_price' => 'required|numeric|min:0',
            'total_sale_months' => 'required|integer|min:1',
        ]);

        $projectBudget->fill($request->all());
        $projectBudget->calculateTotals();
        $projectBudget->save();

        // تحديث التفاصيل
        $projectBudget->details()->delete();
        $this->saveBudgetDetails($projectBudget, $request);

        return redirect()->route('budgets.show', $projectBudget->id)
            ->with('success', 'تم تحديث الموازنة بنجاح');
    }

    public function destroy(ProjectBudget $projectBudget)
    {
        $projectBudget->delete();
        return redirect()->route('budgets.index')
            ->with('success', 'تم حذف الموازنة بنجاح');
    }

private function saveBudgetDetails(ProjectBudget $budget, Request $request)
{
    $categories = [
        'fixed_marketing' => [
            'هوية', 'تأسيس موقع الكتروني المشروع', 'الافتتاح', 'مطبوعات',
            'النظام', '3d movie', 'Interior design', 'أخرى', 'أجهزة', 'مجسمات عرض'
        ],
        'periodic_marketing' => [
            'الحملات الاعلانية', 'اشتراكات وانظمة اخرى', 'انتاج فني',
            'عروض استرداد نقدي للعملاء', 'معارض وفعاليات', 'مؤثرين'
        ],
        'staff_salaries' => [
            'مشرف مبيعات', 'ممثل مبيعات', 'متابع عقود',
            'مشرف مبيعات هاتفية', 'كول سنتر'
        ],
        'consultants' => [
            'شركة الكيان المتحدة', 'شركة دار الارجوان (مسار)'
        ],
        'general_expenses' => [
            'مصاريف تشغيلية لوجستية وتشغيل مراكز ومكاتب بيع'
        ],
        'commissions' => [
            'استشاري المبيعات', 'مركز الاتصال', 'عمولة مدير ومشرف المبيعات',
            'عمولة قسم التسويق', 'عمولة شركة الكيان المتحدة', 'عمولة شركة دار الارجوان (مسار)'
        ]
    ];

    foreach ($categories as $category => $items) {
        foreach ($items as $item) {
            $key = str_replace(' ', '_', $item);
            
            BudgetDetail::create([
                'project_budget_id' => $budget->id,
                'category' => $category,
                'item_name' => $item,
                'payment_method' => $request->input("{$key}_payment_method"),
                'notes' => $request->input("{$key}_notes"),
                'monthly_cost' => $request->input("{$key}_monthly_cost", 0),
                'unit_cost' => $request->input("{$key}_per_unit", 0),
                'quantity' => $request->input("{$key}_count", $budget->total_units),
                'total_cost' => $request->input("{$key}_total_cost", 0)
            ]);
        }
    }
}
}