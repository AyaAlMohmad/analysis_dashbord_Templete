@extends('layouts.app')
@section('content')
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.4;
            padding: 8px; /* تصغير البادينج من 15px إلى 8px */
            font-size: 13px;
        }

        .budget-container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 6px; /* تصغير الزوايا المستديرة */
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); /* تصغير الظل */
            overflow: hidden;
        }

        .excel-container {
            width: 100%;
            overflow-x: auto;
            padding: 8px; /* تصغير البادينج من 10px إلى 8px */
        }

        .excel-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1300px;
            direction: rtl;
        }

        .excel-table th,
        .excel-table td {
            border: 1px solid #c8c8c8;
            padding: 4px 6px; /* تصغير البادينج من 6px 8px إلى 4px 6px */
            text-align: right;
            vertical-align: middle;
            font-weight: normal;
            height: 26px; /* تصغير الارتفاع من 28px إلى 26px */
        }

        .excel-table th {
            background-color: #e6f2ff;
            font-weight: 600;
            text-align: center;
        }

        .section-header {
            background-color: #2c5aa0;
            color: white;
            font-weight: bold;
            text-align: center;
            font-size: 13px; /* تصغير الخط من 14px إلى 13px */
        }

        .sub-header {
            background-color: #5b8de0;
            color: white;
            font-weight: bold;
            font-size: 12px; /* إضافة حجم خط أصغر */
        }

        .calculation {
            background-color: #f8f9fa;
        }

        .total-row {
            background-color: #4a678c;
            font-weight: bold;
            color: white;
        }

        .notes {
            font-style: italic;
            color: #666;
            font-size: 11px;
        }

        .project-title {
            text-align: center;
            font-size: 16px; /* تصغير من 18px إلى 16px */
            font-weight: bold;
            margin-bottom: 6px; /* تصغير من 10px إلى 6px */
            background: linear-gradient(to right, #2c5aa0, #4a678c);
            color: white;
            padding: 8px; /* تصغير من 12px إلى 8px */
            border-radius: 4px 4px 0 0; /* تصغير الزوايا */
        }

        .number {
            text-align: left;
            direction: ltr;
        }

        .currency-note {
            text-align: right;
            direction: rtl;
            font-size: 11px; /* تصغير من 12px إلى 11px */
            color: #666;
            margin-bottom: 6px; /* تصغير من 10px إلى 6px */
            padding: 4px 8px; /* تصغير من 5px 10px إلى 4px 8px */
            background-color: #f0f5ff;
            border-radius: 3px; /* تصغير الزوايا */
            border-right: 2px solid #2c5aa0; /* تصغير الحد */
        }

        input,
        select {
            width: 100%;
            border: 1px solid #d0d0d0;
            background: white;
            text-align: right;
            direction: ltr;
            padding: 3px 5px; /* تصغير من 4px 6px إلى 3px 5px */
            font-size: 11px; /* تصغير من 12px إلى 11px */
            height: 22px; /* تصغير من 24px إلى 22px */
            border-radius: 2px; /* تصغير الزوايا */
            transition: all 0.2s;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #2c5aa0;
            box-shadow: 0 0 0 1px rgba(44, 90, 160, 0.2); /* تصغير الظل */
        }

        .readonly {
            background-color: #f5f7fa;
            color: #555;
        }

        .btn {
            background: linear-gradient(to bottom, #2c5aa0, #1e3d6f);
            color: white;
            border: none;
            padding: 8px 20px; /* تصغير من 10px 24px إلى 8px 20px */
            cursor: pointer;
            border-radius: 3px; /* تصغير الزوايا */
            font-size: 13px; /* تصغير من 14px إلى 13px */
            font-weight: 600;
            transition: all 0.2s;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); /* تصغير الظل */
        }

        .btn:hover {
            background: linear-gradient(to bottom, #3a6bc5, #2c5aa0);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15); /* تصغير الظل */
        }

        .spacer-row {
            height: 8px; /* تصغير من 12px إلى 8px */
            background-color: #f5f7fa;
        }

        .notes-input {
            font-size: 10px; /* تصغير من 11px إلى 10px */
            color: #666;
            background-color: #f9f9f9;
        }

        .form-control {
            font-family: inherit;
        }

        .header-info {
            background-color: #f0f5ff;
            text-align: center;
            font-weight: 600;
            font-size: 12px; /* إضافة حجم خط أصغر */
        }

        .table-section {
            margin-bottom: 15px; /* تصغير من 20px إلى 15px */
        }
        
        .after-graduation {
            text-align: center;
            font-weight: 600;
            color: #2c5aa0;
            background-color: #f0f8ff;
            font-size: 12px; /* إضافة حجم خط أصغر */
        }
    </style>

   <div class="budget-container">
    <div class="project-title">موازنة مشروع {{ $projectBudget->project_name ?? 'الجديد' }}</div>
    
    <div class="currency-note">جميع المبالغ بالريال السعودي (ر.س)</div>

    <div class="excel-container">
<form method="POST" action="{{ isset($projectBudget) ? route('admin.budgets.update', $projectBudget->id) : route('admin.budgets.store') }}" id="budgetForm">            @csrf
            @if(isset($projectBudget))
                @method('PUT')
            @endif
            
           <table class="excel-table">
    <!-- معلومات المشروع -->
    <tr class="section-header">
        <td colspan="9">معلومات المشروع</td>
    </tr>
    <tr class="after-graduation">
        <td style="border: none;"></td>
        <td style="border: none;"></td>
        <td colspan="3">( بعد التدرج )</td>
        <td colspan="4" style="border: none;"></td>
    </tr>
    <tr class="header-info">
        <td>معلومات المشروع</td>
        <td>النوع</td>
        <td>فيلا</td>
        <td>تاون هاوس</td>
        <td>شقة</td>
        <td>إجمالي عدد الوحدات</td>
        <td>إجمالي قيمة المشروع</td>
        <td>إجمالي أشهر البيع</td>
        <td>نسبة التكاليف المخطط لها</td>
    </tr>
    <tr>
        <td style="border: none;">
            <input type="text" name="project_name" value="{{ $projectBudget->project_name ?? 'مشروع الفرسان بالرياض' }}" class="form-control" placeholder="اسم المشروع">
        </td>
        <td>العدد</td>
        <td><input type="number" name="villa_count" value="{{ $projectBudget->villa_count ?? 1243 }}" class="form-control number" oninput="calculateAll()"></td>
        <td><input type="number" name="townhouse_count" value="{{ $projectBudget->townhouse_count ?? 148 }}" class="form-control number" oninput="calculateAll()"></td>
        <td><input type="number" name="apartment_count" value="{{ $projectBudget->apartment_count ?? 375 }}" class="form-control number" oninput="calculateAll()"></td>
        <td><input type="number" name="total_units" value="{{ $projectBudget->total_units ?? 1766 }}" class="form-control number" readonly></td>
        <td><input type="number" name="total_project_value" value="{{ $projectBudget->total_project_value ?? 1578500000 }}" class="form-control number" readonly></td>
        <td><input type="number" name="total_sale_months" value="{{ $projectBudget->total_sale_months ?? 40 }}" class="form-control number" oninput="calculateAll()"></td>
        <td><input type="number" name="planned_cost_percentage" value="{{ $projectBudget->planned_cost_percentage ?? 2 }}" class="form-control number" oninput="calculateAll()"></td>
    </tr>
    <tr>
        <td style="border: none;"></td>
        <td>متوسط السعر</td>
        <td><input type="number" name="villa_avg_price" value="{{ $projectBudget->villa_avg_price ?? 1000000 }}" class="form-control number" oninput="calculateAll()"></td>
        <td><input type="number" name="townhouse_avg_price" value="{{ $projectBudget->townhouse_avg_price ?? 1000000 }}" class="form-control number" oninput="calculateAll()"></td>
        <td><input type="number" name="apartment_avg_price" value="{{ $projectBudget->apartment_avg_price ?? 500000 }}" class="form-control number" oninput="calculateAll()"></td>
        <td colspan="5" style="border-left: none; border-right: none;"></td>
    </tr>
    <tr>
        <td style="border: none;"></td>
        <td>الإجمالي</td>
        <td><input type="number" name="villa_total" value="{{ ($projectBudget->villa_count ?? 1243) * ($projectBudget->villa_avg_price ?? 1000000) }}" class="form-control number" readonly></td>
        <td><input type="number" name="townhouse_total" value="{{ ($projectBudget->townhouse_count ?? 148) * ($projectBudget->townhouse_avg_price ?? 1000000) }}" class="form-control number" readonly></td>
        <td><input type="number" name="apartment_total" value="{{ ($projectBudget->apartment_count ?? 375) * ($projectBudget->apartment_avg_price ?? 500000) }}" class="form-control number" readonly></td>
        <td colspan="5" style="border-left: none; border-right: none;"></td>
    </tr>

    <!-- مسافات -->
    <tr class="spacer-row">
        <td colspan="9"></td>
    </tr>

    <!-- تكلفة تسويق ومبيعات المشروع - ملخص -->
    <tr class="section-header">
        <td colspan="9">تكلفة تسويق ومبيعات المشروع - ملخص</td>
    </tr>
    <tr class="header-info">
        <td>ملخص البنود الأساسية</td>
        <td>1- تكلفة المواد والتجهيزات التسويقية الثابته</td>
        <td>2- تكلفة تسويق المشروع الدورية</td>
        <td>3- التكلفة الشهرية لموظفين المبيعات واستشارات شركة كيان وشركة مسار</td>
        <td>4- المصاريف العمومية الدورية</td>
        <td>إجمالي التكلفة قبل عمولات البيع (1+2+3+4)</td>
        <td>يضاف عمولات البيع (% إلى إجمالي مبيعات المشروع)</td>
        <td>إجمالي التكلفة</td>
        <td style="border-left: none; border-right: none;"></td>
    </tr>
    <tr>
        <td style="border: none;"></td>
        <td><input type="text" name="fixed_marketing_notes" value="وتشمل: الهوية والمطبوعات/ نظام مبيعات والموقع الكتروني/ تصاميم 3D ومجسمات العرض/وغير ذلك من تجهيزات" class="notes-input"></td>
        <td><input type="text" name="periodic_marketing_notes" value="وتشمل: المواد والوسائل التسويقية الدورية (مثل الحملات الاعلانية /اشتراكات منصات وانظمة أخرى/ مؤثرين وإنتاج فني) + مرتبات موظفي التسويق الدورية" class="notes-input"></td>
        <td><input type="text" name="staff_consultant_notes" value="وتشمل: مرتبات موظفي البيع الدورية + مرتبات مستشاريي البيع الدورية" class="notes-input"></td>
        <td><input type="text" name="general_expenses_notes" value="وتشمل: تشغيل مركز المبيعات وانتقالات + المصاريف العمومية الدورية" class="notes-input"></td>
        <td colspan="4" style="border-left: none; border-right: none;"></td>
    </tr>
    <tr class="calculation">
        <td>إجمالي التكلفة</td>
        <td><input type="number" name="fixed_marketing_cost" value="45" class="form-control number" readonly></td>
        <td><input type="number" name="periodic_marketing_cost" value="840" class="form-control number" readonly></td>
        <td><input type="number" name="staff_consultant_cost" value="560" class="form-control number" readonly></td>
        <td><input type="number" name="general_expenses_cost" value="40" class="form-control number" readonly></td>
        <td><input type="number" name="total_cost_before_commissions" value="1485" class="form-control number" readonly></td>
        <td><input type="number" name="sales_commissions" value="10596" class="form-control number" readonly></td>
        <td><input type="number" name="total_cost" value="12081" class="form-control number" readonly></td>
        <td style="border-left: none; border-right: none;"></td>
    </tr>
    <tr class="calculation">
        <td>% إجمالي المبيعات</td>
        <td><input type="number" name="fixed_marketing_percentage" value="0.00" step="0.01" class="form-control number" readonly></td>
        <td><input type="number" name="periodic_marketing_percentage" value="0.00" step="0.01" class="form-control number" readonly></td>
        <td><input type="number" name="staff_consultant_percentage" value="0.00" step="0.01" class="form-control number" readonly></td>
        <td><input type="number" name="general_expenses_percentage" value="0.00" step="0.01" class="form-control number" readonly></td>
        <td><input type="number" name="total_before_commissions_percentage" value="0.00" step="0.01" class="form-control number" readonly></td>
        <td><input type="number" name="commissions_percentage" value="0.00" step="0.01" class="form-control number" readonly></td>
        <td><input type="number" name="total_cost_percentage" value="0.00" step="0.01" class="form-control number" readonly></td>
        <td style="border-left: none; border-right: none;"></td>
    </tr>
    <tr class="calculation">
        <td>متوسط التكلفة الشهريه</td>
        <td>-</td>
        <td><input type="number" name="avg_monthly_marketing_cost" value="21" class="form-control number" readonly></td>
        <td><input type="number" name="avg_monthly_staff_cost" value="14" class="form-control number" readonly></td>
        <td><input type="number" name="avg_monthly_general_cost" value="1" class="form-control number" readonly></td>
        <td colspan="4" style="border-left: none; border-right: none;"></td>
    </tr>

    <!-- مسافات -->
    <tr class="spacer-row">
        <td colspan="9"></td>
    </tr>

    <!-- تكلفة تسويق ومبيعات المشروع - تفصيلي -->
    <tr class="section-header">
        <td colspan="9">تكلفة تسويق ومبيعات المشروع - تفصيلي</td>
    </tr>

    <!-- 1- تكلفة المواد والتجهيزات التسويقية الثابته -->
    <tr class="sub-header">
        <td colspan="9">1- تكلفة المواد والتجهيزات التسويقية الثابته</td>
    </tr>
    <tr class="header-info">
        <td>البند</td>
        <td colspan="2">طريقة الدفع</td>
        <td colspan="3">ملاحظات</td>
        <td colspan="3">إجمالي التكلفة</td>
    </tr>
    <tr>
        <!-- <td>هوية</td>
        <td colspan="2">
            <select name="identity_payment_method" class="form-control" oninput="calculateAll()">
                <option value="once">مرة واحدة في بداية المشروع</option>
                <option value="installments">تدفع على دفعات</option>
            </select>
        </td> -->
        <!-- <td colspan="3"><input type="text" name="identity_notes" class="form-control"></td> -->
        <!-- <td colspan="3"><input type="number" name="identity_cost" value="0" class="form-control number" oninput="calculateAll()"></td> -->
    </tr>
    <!-- <tr>
        <td>تأسيس موقع الكتروني المشروع</td>
        <td colspan="2">
            <select name="website_payment_method" class="form-control" oninput="calculateAll()">
                <option value="once">مرة واحدة في بداية المشروع</option>
                <option value="installments">تدفع على دفعات</option>
            </select>
        </td>
        <td colspan="3"><input type="text" name="website_notes" class="form-control"></td>
        <td colspan="3"><input type="number" name="website_cost" value="1" class="form-control number" oninput="calculateAll()"></td>
    </tr> -->
    <!-- <tr>
        <td>الافتتاح</td>
        <td colspan="2">
            <select name="opening_payment_method" class="form-control" oninput="calculateAll()">
                <option value="once">مرة واحدة في بداية المشروع</option>
                <option value="installments">تدفع على دفعات</option>
            </select>
        </td>
        <td colspan="3"><input type="text" name="opening_notes" class="form-control"></td>
        <td colspan="3"><input type="number" name="opening_cost" value="2" class="form-control number" oninput="calculateAll()"></td>
    </tr>
    <tr>
        <td>مطبوعات</td>
        <td colspan="2">
            <select name="printing_payment_method" class="form-control" oninput="calculateAll()">
                <option value="once">مرة واحدة في بداية المشروع</option>
                <option value="installments">تدفع على دفعات</option>
            </select>
        </td>
        <td colspan="3"><input type="text" name="printing_notes" class="form-control"></td>
        <td colspan="3"><input type="number" name="printing_cost" value="3" class="form-control number" oninput="calculateAll()"></td>
    </tr>
    <tr>
        <td>النظام</td>
        <td colspan="2">
            <select name="system_payment_method" class="form-control" oninput="calculateAll()">
                <option value="once">مرة واحدة في بداية المشروع</option>
                <option value="installments">تدفع على دفعات</option>
            </select>
        </td>
        <td colspan="3"><input type="text" name="system_notes" class="form-control"></td>
        <td colspan="3"><input type="number" name="system_cost" value="4" class="form-control number" oninput="calculateAll()"></td>
    </tr> -->
    <!-- <tr>
        <td>3d movie</td>
        <td colspan="2">
            <select name="movie_payment_method" class="form-control" oninput="calculateAll()">
                <option value="once">مرة واحدة في بداية المشروع</option>
                <option value="installments">تدفع على دفعات</option>
            </select>
        </td>
        <td colspan="3"><input type="text" name="movie_notes" class="form-control"></td>
        <td colspan="3"><input type="number" name="movie_cost" value="5" class="form-control number" oninput="calculateAll()"></td>
    </tr>
    <tr>
        <td>Interior design</td>
        <td colspan="2">
            <select name="design_payment_method" class="form-control" oninput="calculateAll()">
                <option value="once">مرة واحدة في بداية المشروع</option>
                <option value="installments">تدفع على دفعات</option>
            </select>
        </td>
        <td colspan="3"><input type="text" name="design_notes" class="form-control"></td>
        <td colspan="3"><input type="number" name="design_cost" value="6" class="form-control number" oninput="calculateAll()"></td>
    </tr>
    <tr>
        <td>أخرى</td>
        <td colspan="2">
            <select name="other_payment_method" class="form-control" oninput="calculateAll()">
                <option value="installments">تدفع على كذا دفعة حسب الحاجة</option>
                <option value="once">مرة واحدة</option>
            </select>
        </td>
        <td colspan="3"><input type="text" name="other_notes" value="مثل لوحات إعلانية بالشوارع وغيرها" class="form-control notes"></td>
        <td colspan="3"><input type="number" name="other_cost" value="7" class="form-control number" oninput="calculateAll()"></td>
    </tr>
    <tr>
        <td>أجهزة</td>
        <td colspan="2">
            <select name="devices_payment_method" class="form-control" oninput="calculateAll()">
                <option value="once">مرة واحدة في بداية المشروع</option>
                <option value="installments">تدفع على دفعات</option>
            </select>
        </td>
        <td colspan="3"><input type="text" name="devices_notes" class="form-control"></td>
        <td colspan="3"><input type="number" name="devices_cost" value="8" class="form-control number" oninput="calculateAll()"></td>
    </tr>
    <tr>
        <td>مجسمات عرض</td>
        <td colspan="2">
            <select name="models_payment_method" class="form-control" oninput="calculateAll()">
                <option value="once">مرة واحدة في بداية المشروع</option>
                <option value="installments">تدفع على دفعات</option>
            </select>
        </td>
        <td colspan="3"><input type="text" name="models_notes" class="form-control"></td>
        <td colspan="3"><input type="number" name="models_cost" value="9" class="form-control number" oninput="calculateAll()"></td>
    </tr>
    <tr class="total-row">
        <td>إجمالي تكلفة المواد والتجهيزات التسويقية الثابته</td>
        <td colspan="5"></td>
        <td colspan="3"><input type="number" name="total_fixed_marketing_cost" value="45" class="form-control number" readonly></td>
    </tr> -->

    <!-- مسافات -->
    <tr class="spacer-row">
        <td colspan="9"></td>
    </tr>

    <!-- 2- تكلفة تسويق المشروع الدورية -->
    <tr class="sub-header">
        <td colspan="9">2- تكلفة تسويق المشروع الدورية</td>
    </tr>
    <tr class="sub-header">
        <td colspan="9">تكلفة المواد والوسائل التسويقية الدورية</td>
    </tr>
    <tr class="header-info">
        <td>البند</td>
        <td>طريقة الدفع</td>
        <td colspan="3" style="border: none;"></td>
        <td>المبلغ الشهري</td>
        <td>ملاحظات</td>
        <td colspan="2">إجمالي التكلفة</td>
    </tr>
    <!-- <tr>
        <td>الحملات الاعلانية</td> -->
        <!-- <td>
            <select name="ads_payment_method" class="form-control" oninput="calculateAll()">
                <option value="monthly">مبلغ شهري</option>
                <option value="periodic">يدفع على فترات</option>
            </select>
        </td>
        <td colspan="3" style="border: none;"></td>
        <td><input type="number" name="ads_monthly_cost" value="1" class="form-control number" oninput="calculateAll()"></td>
        <td><input type="text" name="ads_notes" class="form-control"></td>
        <td colspan="2"><input type="number" name="ads_total_cost" value="40" class="form-control number" readonly></td>
    </tr> -->
           </table>
            <div style="text-align: center; margin: 25px 0;">
                <button type="button" class="btn" onclick="calculateAll()" style="background: #28a745; margin-right: 10px;">حساب تلقائي</button>
                <button type="submit" class="btn">حفظ البيانات</button>
                <a href="{{ route('admin.budgets.index') }}" class="btn" style="background: #6c757d; margin-right: 10px;">العودة للقائمة</a>
            </div>
        </form>
    </div>
</div>

   <script>
// تفعيل جميع الحقول قبل الإرسال
document.getElementById('budgetForm').addEventListener('submit', function(e) {
    // حساب نهائي قبل الإرسال
    calculateAll();
    
    // تفعيل جميع الحقول المحسوبة
    const readonlyInputs = document.querySelectorAll('input[readonly]');
    readonlyInputs.forEach(input => {
        input.removeAttribute('readonly');
    });
});

// إضافة event listeners لجميع الحقول القابلة للتعديل
document.addEventListener('DOMContentLoaded', function() {
    const editableInputs = document.querySelectorAll('input[type="number"]:not([readonly]), select');
    editableInputs.forEach(input => {
        input.addEventListener('input', calculateAll);
        input.addEventListener('change', calculateAll);
    });
    
    calculateAll(); // حساب أولي
});

function calculateAll() {
    calculateProjectInfo();
    calculateFixedMarketing();
    calculatePeriodicMarketing();
    calculateStaffSalaries();
    calculateConsultants();
    calculateGeneralExpenses();
    calculateCommissions();
    calculateSummary();
    calculatePercentages();
}

function calculateProjectInfo() {
    const villaCount = parseFloat(document.querySelector('input[name="villa_count"]').value) || 0;
    const townhouseCount = parseFloat(document.querySelector('input[name="townhouse_count"]').value) || 0;
    const apartmentCount = parseFloat(document.querySelector('input[name="apartment_count"]').value) || 0;
    
    const villaAvgPrice = parseFloat(document.querySelector('input[name="villa_avg_price"]').value) || 0;
    const townhouseAvgPrice = parseFloat(document.querySelector('input[name="townhouse_avg_price"]').value) || 0;
    const apartmentAvgPrice = parseFloat(document.querySelector('input[name="apartment_avg_price"]').value) || 0;

    const totalUnits = villaCount + townhouseCount + apartmentCount;
    const villaTotal = villaCount * villaAvgPrice;
    const townhouseTotal = townhouseCount * townhouseAvgPrice;
    const apartmentTotal = apartmentCount * apartmentAvgPrice;
    const totalProjectValue = villaTotal + townhouseTotal + apartmentTotal;

    document.querySelector('input[name="total_units"]').value = totalUnits;
    document.querySelector('input[name="villa_total"]').value = villaTotal;
    document.querySelector('input[name="townhouse_total"]').value = townhouseTotal;
    document.querySelector('input[name="apartment_total"]').value = apartmentTotal;
    document.querySelector('input[name="total_project_value"]').value = totalProjectValue;
}

function calculateFixedMarketing() {
    let totalFixed = 0;
    const fixedItems = ['identity_cost', 'website_cost', 'opening_cost', 'printing_cost', 'system_cost', 'movie_cost', 'design_cost', 'other_cost', 'devices_cost', 'models_cost'];
    
    fixedItems.forEach(item => {
        const cost = parseFloat(document.querySelector(`input[name="${item}"]`).value) || 0;
        totalFixed += cost;
    });
    
    document.querySelector('input[name="total_fixed_marketing_cost"]').value = totalFixed;
    document.querySelector('input[name="fixed_marketing_cost"]').value = totalFixed;
}

function calculatePeriodicMarketing() {
    const totalMonths = parseFloat(document.querySelector('input[name="total_sale_months"]').value) || 1;
    let totalPeriodic = 0;
    let totalMonthly = 0;
    
    const periodicItems = [
        { monthly: 'ads_monthly_cost', total: 'ads_total_cost' },
        { monthly: 'subscriptions_monthly_cost', total: 'subscriptions_total_cost' },
        { monthly: 'production_monthly_cost', total: 'production_total_cost' },
        { monthly: 'cashback_monthly_cost', total: 'cashback_total_cost' },
        { monthly: 'events_monthly_cost', total: 'events_total_cost' },
        { monthly: 'influencers_monthly_cost', total: 'influencers_total_cost' }
    ];
    
    periodicItems.forEach(item => {
        const monthlyCost = parseFloat(document.querySelector(`input[name="${item.monthly}"]`).value) || 0;
        const totalCost = monthlyCost * totalMonths;
        document.querySelector(`input[name="${item.total}"]`).value = totalCost;
        totalPeriodic += totalCost;
        totalMonthly += monthlyCost;
    });
    
    document.querySelector('input[name="total_periodic_cost"]').value = totalPeriodic;
    document.querySelector('input[name="periodic_marketing_cost"]').value = totalPeriodic;
    document.querySelector('input[name="total_periodic_monthly_cost"]').value = totalMonthly;
}

function calculateStaffSalaries() {
    const totalMonths = parseFloat(document.querySelector('input[name="total_sale_months"]').value) || 1;
    let totalStaff = 0;
    let totalMonthly = 0;
    let totalCount = 0;
    
    const staffItems = [
        { salary: 'supervisor_salary', count: 'supervisor_count', monthly: 'supervisor_monthly_cost', total: 'supervisor_total_cost' },
        { salary: 'sales_rep_salary', count: 'sales_rep_count', monthly: 'sales_rep_monthly_cost', total: 'sales_rep_total_cost' },
        { salary: 'contracts_salary', count: 'contracts_count', monthly: 'contracts_monthly_cost', total: 'contracts_total_cost' },
        { salary: 'phone_supervisor_salary', count: 'phone_supervisor_count', monthly: 'phone_supervisor_monthly_cost', total: 'phone_supervisor_total_cost' },
        { salary: 'call_center_salary', count: 'call_center_count', monthly: 'call_center_monthly_cost', total: 'call_center_total_cost' }
    ];
    
    staffItems.forEach(item => {
        const salary = parseFloat(document.querySelector(`input[name="${item.salary}"]`).value) || 0;
        const count = parseFloat(document.querySelector(`input[name="${item.count}"]`).value) || 0;
        const monthlyCost = salary * count;
        const totalCost = monthlyCost * totalMonths;
        
        document.querySelector(`input[name="${item.monthly}"]`).value = monthlyCost;
        document.querySelector(`input[name="${item.total}"]`).value = totalCost;
        
        totalStaff += totalCost;
        totalMonthly += monthlyCost;
        totalCount += count;
    });
    
    document.querySelector('input[name="total_staff_cost"]').value = totalStaff;
    document.querySelector('input[name="total_staff_monthly_cost"]').value = totalMonthly;
    document.querySelector('input[name="total_staff_count"]').value = totalCount;
}

function calculateConsultants() {
    const totalMonths = parseFloat(document.querySelector('input[name="total_sale_months"]').value) || 1;
    let totalConsultant = 0;
    let totalMonthly = 0;
    
    const consultantItems = [
        { monthly: 'kayan_monthly_cost', total: 'kayan_total_cost' },
        { monthly: 'masar_monthly_cost', total: 'masar_total_cost' }
    ];
    
    consultantItems.forEach(item => {
        const monthlyCost = parseFloat(document.querySelector(`input[name="${item.monthly}"]`).value) || 0;
        const totalCost = monthlyCost * totalMonths;
        document.querySelector(`input[name="${item.total}"]`).value = totalCost;
        totalConsultant += totalCost;
        totalMonthly += monthlyCost;
    });
    
    document.querySelector('input[name="total_consultant_cost"]').value = totalConsultant;
    document.querySelector('input[name="total_consultant_monthly_cost"]').value = totalMonthly;
    
    const totalStaff = parseFloat(document.querySelector('input[name="total_staff_cost"]').value) || 0;
    const totalStaffConsultant = totalStaff + totalConsultant;
    const totalStaffMonthly = parseFloat(document.querySelector('input[name="total_staff_monthly_cost"]').value) || 0;
    const totalStaffConsultantMonthly = totalStaffMonthly + totalMonthly;
    
    document.querySelector('input[name="total_staff_consultant_cost"]').value = totalStaffConsultant;
    document.querySelector('input[name="total_staff_consultant_monthly_cost"]').value = totalStaffConsultantMonthly;
    document.querySelector('input[name="staff_consultant_cost"]').value = totalStaffConsultant;
}

function calculateGeneralExpenses() {
    const totalMonths = parseFloat(document.querySelector('input[name="total_sale_months"]').value) || 1;
    const monthlyCost = parseFloat(document.querySelector('input[name="operational_monthly_cost"]').value) || 0;
    const totalCost = monthlyCost * totalMonths;
    
    document.querySelector('input[name="operational_total_cost"]').value = totalCost;
    document.querySelector('input[name="total_general_cost"]').value = totalCost;
    document.querySelector('input[name="total_general_monthly_cost"]').value = monthlyCost;
    document.querySelector('input[name="general_expenses_cost"]').value = totalCost;
}

function calculateCommissions() {
    const totalUnits = parseFloat(document.querySelector('input[name="total_units"]').value) || 0;
    let totalCommission = 0;
    
    const commissionItems = [
        'consultant_commission_per_unit', 'call_center_commission_per_unit',
        'supervisor_commission_per_unit', 'marketing_commission_per_unit',
        'kayan_commission_per_unit', 'masar_commission_per_unit'
    ];
    
    commissionItems.forEach(item => {
        const perUnit = parseFloat(document.querySelector(`input[name="${item}"]`).value) || 0;
        const total = perUnit * totalUnits;
        const totalField = item.replace('_per_unit', '_total');
        document.querySelector(`input[name="${totalField}"]`).value = total;
        totalCommission += total;
    });
    
    document.querySelector('input[name="total_commission_cost"]').value = totalCommission;
    document.querySelector('input[name="total_commission_per_unit"]').value = totalCommission / totalUnits || 0;
    document.querySelector('input[name="sales_commissions"]').value = totalCommission;
}

function calculateSummary() {
    const fixedMarketing = parseFloat(document.querySelector('input[name="fixed_marketing_cost"]').value) || 0;
    const periodicMarketing = parseFloat(document.querySelector('input[name="periodic_marketing_cost"]').value) || 0;
    const staffConsultant = parseFloat(document.querySelector('input[name="staff_consultant_cost"]').value) || 0;
    const generalExpenses = parseFloat(document.querySelector('input[name="general_expenses_cost"]').value) || 0;
    const salesCommissions = parseFloat(document.querySelector('input[name="sales_commissions"]').value) || 0;
    const totalMonths = parseFloat(document.querySelector('input[name="total_sale_months"]').value) || 1;

    const totalBeforeCommissions = fixedMarketing + periodicMarketing + staffConsultant + generalExpenses;
    const totalCost = totalBeforeCommissions + salesCommissions;

    const avgMonthlyMarketing = periodicMarketing / totalMonths;
    const avgMonthlyStaff = staffConsultant / totalMonths;
    const avgMonthlyGeneral = generalExpenses / totalMonths;

    document.querySelector('input[name="total_cost_before_commissions"]').value = totalBeforeCommissions;
    document.querySelector('input[name="total_cost"]').value = totalCost;
    document.querySelector('input[name="avg_monthly_marketing_cost"]').value = avgMonthlyMarketing.toFixed(2);
    document.querySelector('input[name="avg_monthly_staff_cost"]').value = avgMonthlyStaff.toFixed(2);
    document.querySelector('input[name="avg_monthly_general_cost"]').value = avgMonthlyGeneral.toFixed(2);
}

function calculatePercentages() {
    const totalProjectValue = parseFloat(document.querySelector('input[name="total_project_value"]').value) || 1;
    
    const fixedMarketing = parseFloat(document.querySelector('input[name="fixed_marketing_cost"]').value) || 0;
    const periodicMarketing = parseFloat(document.querySelector('input[name="periodic_marketing_cost"]').value) || 0;
    const staffConsultant = parseFloat(document.querySelector('input[name="staff_consultant_cost"]').value) || 0;
    const generalExpenses = parseFloat(document.querySelector('input[name="general_expenses_cost"]').value) || 0;
    const totalBeforeCommissions = parseFloat(document.querySelector('input[name="total_cost_before_commissions"]').value) || 0;
    const salesCommissions = parseFloat(document.querySelector('input[name="sales_commissions"]').value) || 0;
    const totalCost = parseFloat(document.querySelector('input[name="total_cost"]').value) || 0;

    // حساب النسب المئوية
    document.querySelector('input[name="fixed_marketing_percentage"]').value = ((fixedMarketing / totalProjectValue) * 100).toFixed(2);
    document.querySelector('input[name="periodic_marketing_percentage"]').value = ((periodicMarketing / totalProjectValue) * 100).toFixed(2);
    document.querySelector('input[name="staff_consultant_percentage"]').value = ((staffConsultant / totalProjectValue) * 100).toFixed(2);
    document.querySelector('input[name="general_expenses_percentage"]').value = ((generalExpenses / totalProjectValue) * 100).toFixed(2);
    document.querySelector('input[name="total_before_commissions_percentage"]').value = ((totalBeforeCommissions / totalProjectValue) * 100).toFixed(2);
    document.querySelector('input[name="commissions_percentage"]').value = ((salesCommissions / totalProjectValue) * 100).toFixed(2);
    document.querySelector('input[name="total_cost_percentage"]').value = ((totalCost / totalProjectValue) * 100).toFixed(2);
}

// دالة للحساب اليدوي
function manualCalculate() {
    calculateAll();
    alert('تم حساب جميع القيم بنجاح');
}
</script>
@endsection