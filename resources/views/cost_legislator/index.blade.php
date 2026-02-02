<!-- resources/views/cost_legislator/index.blade.php -->
@extends('layouts.app')
@section('content')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

   <style>
/* --- متغيرات عامة للألوان/حجم الخط (عدّلها هنا بسهولة) --- */
:root{
    --accent: linear-gradient(180deg, var(--accent-dark), #08304e);
    --accent-dark: #05193a;
    --accent-light: #dbeafe;
    --border: #c7d2da;
    --muted: #6b7280;
    --table-font: 13px;
    --bg: #ffffff;
    --zebra: #fbfdff;
    --accent-contrast: #ffffff;
}
* { box-sizing: border-box; margin: 0; padding: 0; font-family: "Inter", Arial, sans-serif; -webkit-font-smoothing:antialiased; -moz-osx-font-smoothing:grayscale; }
body { background-color: var(--bg); color: #0f1724; line-height: 1.35; padding: 10px; font-size: 12px; }
.excel-container { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
.excel-table { width: 100%; border-collapse: collapse; min-width: 1000px; font-size: var(--table-font); direction: rtl; background: transparent; table-layout: fixed; }
.excel-table th, .excel-table td { border: 1px solid var(--border); padding: 8px 10px; text-align: right; vertical-align: middle; font-weight: 500; height: 36px; word-break: break-word; overflow-wrap: anywhere; }
.excel-table thead th { background-color: var(--accent-light); color: #083344; font-weight: 800; text-align: center; position: sticky; top: 0; z-index: 4; box-shadow: inset 0 -1px 0 rgba(0,0,0,0.03); }
.excel-table tbody tr:nth-child(odd) { background: var(--zebra); }
.excel-table tbody tr:hover { background: #eef6ff; }
.section-header, .dark-bar { background: linear-gradient(180deg, var(--accent-dark), #08304e); color: var(--accent-contrast); font-weight: 800; text-align: center; padding: 10px 12px; border: 1px solid rgba(0,0,0,0.06); }
.sub-header { background: linear-gradient(180deg, var(--accent), #1957d6); color: var(--accent-contrast); font-weight: 800; text-align: center; padding: 8px 12px; border-radius: 4px; display: inline-block; }
.summary-cell { background: #e6f2ff; text-align:center; padding:12px; font-weight:700; color:#083344; }
.total-row { background:#0b3250; font-weight:800; color:#fff; }
.input-display, .input-small, .count-input { width:100%; border:0; background:transparent; text-align:center; font-weight:700; direction:ltr; padding:6px 4px; }
.input-display { font-size:16px; }
.input-small { font-size:13px; }
.number { text-align:left; direction:ltr; }
.payment-select { font-size: 13px; height:36px; min-height:36px; padding:6px 8px; }
.project-info-extended { margin-bottom:18px; }
.note-small { font-size:11px; color:var(--muted); text-align:left; direction:ltr; padding-left:8px; }
.muted { color:var(--muted); font-size:12px; text-align:center; }
.add-btn, .remove-btn { cursor: pointer; border-radius:6px; transition: all .12s ease; }
.add-btn { background: transparent; color: var(--accent-dark); border: 1px solid #cfe4ff; padding:6px 8px; }
.add-btn:hover { transform: translateY(-1px); box-shadow: 0 2px 8px rgba(37,99,235,0.08); }
.remove-btn { background: #ffeef0; color: #b91c1c; border: 1px solid rgba(185,28,28,0.08); padding:4px 8px; }
.remove-btn:hover { background: #ffd6dc; }
.table-sm td, .table-sm th { padding:8px; }
.readonly { background-color: #f7fafc; color:#344054; }
.btn-primary { background: var(--accent); border-color: transparent; }
.btn-primary:hover { background: #194fbf; }
@media (max-width: 900px) { .container-fluid > .row { flex-direction: column; } .project-list { margin-top: 14px; } .excel-table { min-width: 760px; } }
@media print { body { padding: 0; } .add-btn, .remove-btn, .btn, .project-list { display: none !important; } .excel-table, .project-info-extended { page-break-inside: avoid; } .excel-table thead th { position: static; } }
input:focus, select:focus, button:focus { outline: 3px solid rgba(37,99,235,0.12); outline-offset: 2px; }
.number, .input-display { font-variant-numeric: tabular-nums; }
</style>

    <div class="container-fluid">
        @php
            $action = $action ?? route('admin.cost_legislator.store', $site ?? request()->route('site'));
            $method = $method ?? 'POST';
            $budget = $budget ?? (object) [];
            $projects = $projects ?? \App\Models\Project::where('site', $site ?? request()->route('site'))->get();
            $project = $project ?? null;
            $scriptPath = $scriptPath ?? asset('vendor/cost_legislator/scripts.js');
        @endphp

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div style="display:flex; gap:16px; align-items:flex-start; flex-wrap:wrap;">
            <div style="flex:1; min-width:700px;">
                <div class="project-title"
                    style="text-align:center; font-size:16px; font-weight:800; margin-bottom:12px; background:var(--accent); color:#fff; padding:10px; border:1px solid var(--border);">
                    موازنة مشروع الفرسان بالرياض
                </div>

                <div class="excel-container">
                    <form method="POST" action="{{ $action }}">
                        @csrf
                        @if (!empty($method) && $method === 'PUT')
                            @method('PUT')
                        @endif

                        <!-- START: معلومات المشروع -->
                        <table class="excel-table project-info-extended mb-3">
                            <tr>
                                <td class="dark-bar" colspan="9">معلومات المشروع</td>
                            </tr>

                            <tr>
                                <th style="width:200px;">النوع</th>
                                <th>فيلا</th>
                                <th>تاون هاوس</th>
                                <th>شقة</th>
                                <th>اجمالي عدد الوحدات</th>
                                <th>اجمالي قيمة المشروع</th>
                                <th>اجمالي اشهر البيع</th>
                                <th>نسبة التكاليف المخطط لها</th>
                                <th>&nbsp;</th>
                            </tr>

                            <tr>
                                <td style="font-weight:700; text-align:right; padding-right:12px;">العدد</td>

                                <td>
                                    <input type="number" id="villa_count" name="villa_count" min="0" class="count-input"
                                        value="{{ old('villa_count', data_get($budget, 'villa_count', 1243)) }}" />
                                </td>

                                <td>
                                    <input type="number" id="town_count" name="townhouse_count" min="0" class="count-input"
                                        value="{{ old('townhouse_count', data_get($budget, 'townhouse_count', 148)) }}" />
                                </td>

                                <td>
                                    <input type="number" id="apt_count" name="apartment_count" min="0" class="count-input"
                                        value="{{ old('apartment_count', data_get($budget, 'apartment_count', 375)) }}" />
                                </td>

                                <td style="text-align:center;">
                                    <a id="total_project_disp" class="input-display" tabindex="0"></a>
                                    <input type="hidden" name="total_project_value" id="total_project_hidden"
                                        value="{{ old('total_project_value', data_get($budget, 'total_project_value', 0)) }}" />
                                    <div class="note-small">جميع المبالغ (ر.س)</div>
                                </td>

                                <td style="text-align:center;">
                                    <input type="number" name="total_sale_months" id="total_sale_months" min="1"
                                        class="count-input"
                                        value="{{ old('total_sale_months', data_get($budget, 'total_sale_months', 40)) }}" />
                                </td>

                                <td style="text-align:center;">
                                    <input type="number" name="planned_cost_percentage" id="planned_cost_percentage"
                                        step="0.01" class="count-input"
                                        value="{{ old('planned_cost_percentage', data_get($budget, 'planned_cost_percentage', 2)) }}" />
                                </td>

                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                            </tr>

                            <tr>
                                <td style="font-weight:700; text-align:right; padding-right:12px;">متوسط السعر</td>

                                <td>
                                    <input type="number" id="villa_avg" name="villa_avg_price" min="0" class="count-input"
                                        value="{{ old('villa_avg_price', data_get($budget, 'villa_avg_price', 1000000)) }}" />
                                </td>

                                <td>
                                    <input type="number" id="town_avg" name="townhouse_avg_price" min="0" class="count-input"
                                        value="{{ old('townhouse_avg_price', data_get($budget, 'townhouse_avg_price', 1000000)) }}" />
                                </td>

                                <td>
                                    <input type="number" id="apt_avg" name="apartment_avg_price" min="0" class="count-input"
                                        value="{{ old('apartment_avg_price', data_get($budget, 'apartment_avg_price', 500000)) }}" />
                                </td>

                                <td colspan="5" style="text-align:center;" class="note-small">تعديل متوسط السعر يحدث
                                    حساب الإجماليات تلقائياً</td>
                            </tr>

                            <tr>
                                <td style="font-weight:700; text-align:right; padding-right:12px;">الإجمالي (قيمة)</td>

                                <td style="text-align:center;"><span id="villa_total_disp" class="input-small"></span>
                                    <input type="hidden" name="villa_total" id="villa_total_hidden"
                                        value="{{ old('villa_total', data_get($budget, 'villa_total', 0)) }}" />
                                </td>

                                <td style="text-align:center;"><span id="town_total_disp" class="input-small"></span>
                                    <input type="hidden" name="townhouse_total" id="town_total_hidden"
                                        value="{{ old('townhouse_total', data_get($budget, 'townhouse_total', 0)) }}" />
                                </td>

                                <td style="text-align:center;"><span id="apt_total_disp" class="input-small"></span>
                                    <input type="hidden" name="apartment_total" id="apt_total_hidden"
                                        value="{{ old('apartment_total', data_get($budget, 'apartment_total', 0)) }}" />
                                </td>

                                <td colspan="2" class="total-row" style="text-align:center;">
                                    <span id="grand_total_disp"></span>
                                    <input type="hidden" name="grand_total" id="grand_total_hidden"
                                        value="{{ old('grand_total', data_get($budget, 'grand_total', 0)) }}" />
                                </td>

                                <td colspan="3" style="text-align:center;" class="note-small">الحقول المحسوبة محمية
                                    (readonly)</td>
                            </tr>
                        </table>
                        <!-- END: معلومات المشروع -->

                        <!-- unified: ملخص تكلفة التسويق والمبيعات -->
                        <table class="excel-table marketing-summary mb-3">
                            <tr>
                                <td class="dark-bar" colspan="9">تكلفة تسويق ومبيعات المشروع - ملخص</td>
                            </tr>

                            <tr>
                                <td class="summary-cell" style="width:28%;" rowspan="2">ملخص البنود الأساسية</td>
                                <td class="light-head">1- تكلفة المواد والتجهيزات التسويقية الثابته</td>
                                <td class="light-head">2- تكلفة تسويق المشروع الدورية</td>
                                <td class="light-head">3- التكلفة الشهرية لموظفين المبيعات واستشارات</td>
                                <td class="light-head">4- المصاريف العمومية الدورية</td>
                                <td class="light-head" rowspan="2">إجمالي التكلفة قبل عمولات البيع (1+2+3+4)</td>
                                <td class="light-head" rowspan="2">يضاف عمولات البيع</td>
                                <td class="light-head" rowspan="2">إجمالي التكلفة</td>
                                <td class="light-head" style="width:90px;" rowspan="5">جميع المبالغ (ر.س)</td>
                            </tr>

                            <tr>
                                <td style="text-align:center;">تشمل: الهوية والمطبوعات / نظام المبيعات / الموقع الإلكتروني
                                    / تصاميم 3D</td>
                                <td style="text-align:center;">تشمل: الحملات الاعلانية / اشتراكات / مؤثرين / إنتاج</td>
                                <td style="text-align:center;">تشمل: مرتبات موظفي البيع + استشارات</td>
                                <td style="text-align:center;">تشمل: مصاريف تشغيلية وإدارية دورية</td>
                            </tr>

                            <tr>
                                <td class="muted" style="text-align:center;">إجمالي التكلفة</td>
                                <td class="total-cell"><input id="fixed_sum_bottom" name="total_fixed_marketing_cost" class="input-display readonly" readonly value="{{ old('total_fixed_marketing_cost', data_get($budget,'total_fixed_marketing_cost','')) }}"></td>
                                <td class="total-cell"><input id="periodic_total_bottom" name="total_periodic_cost" class="input-display readonly" readonly value="{{ old('total_periodic_cost', data_get($budget,'total_periodic_cost','')) }}"></td>
                                <td class="total-cell"><input id="staff_total_bottom" name="total_staff_consultant_cost" class="input-display readonly" readonly value="{{ old('total_staff_consultant_cost', data_get($budget,'total_staff_consultant_cost','')) }}"></td>
                                <td class="total-cell"><input id="general_total_bottom" name="total_general_cost" class="input-display readonly" readonly value="{{ old('total_general_cost', data_get($budget,'total_general_cost','')) }}"></td>
                                <td class="total-cell"><input id="before_commissions_bottom" name="total_cost_before_commissions" class="input-display readonly" readonly value="{{ old('total_cost_before_commissions', data_get($budget,'total_cost_before_commissions','')) }}"></td>
                                <td class="total-cell"><input id="commissions_bottom" name="commissions_total" class="input-display readonly" readonly value="{{ old('commissions_total', data_get($budget,'commissions_total','')) }}"></td>
                                <td class="total-cell"><input id="final_total_bottom" name="total_cost" class="input-display readonly" readonly value="{{ old('total_cost', data_get($budget,'total_cost','')) }}"></td>
                            </tr>

                            <tr>
                                <td class="muted" style="text-align:center;">إجمالي المبيعات %</td>
                                <td class="percent"><input id="fixed_percent" name="fixed_marketing_percentage" class="input-small readonly" readonly value="{{ old('fixed_marketing_percentage', data_get($budget,'fixed_marketing_percentage','')) }}"></td>
                                <td class="percent"><input id="periodic_percent" name="periodic_marketing_percentage" class="input-small readonly" readonly value="{{ old('periodic_marketing_percentage', data_get($budget,'periodic_marketing_percentage','')) }}"></td>
                                <td class="percent"><input id="staff_percent" name="staff_consultant_percentage" class="input-small readonly" readonly value="{{ old('staff_consultant_percentage', data_get($budget,'staff_consultant_percentage','')) }}"></td>
                                <td class="percent"><input id="general_percent" name="general_expenses_percentage" class="input-small readonly" readonly value="{{ old('general_expenses_percentage', data_get($budget,'general_expenses_percentage','')) }}"></td>
                                <td class="percent"><input id="before_commissions_percent" name="total_before_commissions_percentage" class="input-small readonly" readonly value="{{ old('total_before_commissions_percentage', data_get($budget,'total_before_commissions_percentage','')) }}"></td>
                                <td class="percent"><input id="commissions_percent" name="commissions_percentage" class="input-small readonly" readonly value="{{ old('commissions_percentage', data_get($budget,'commissions_percentage','')) }}"></td>
                                <td class="percent"><input id="final_total_percent" name="total_cost_percentage" class="input-small readonly" readonly value="{{ old('total_cost_percentage', data_get($budget,'total_cost_percentage','')) }}"></td>
                            </tr>

                            <tr>
                                <td class="muted" style="text-align:center;">متوسط التكلفة الشهريه</td>
                                <td class="muted">-</td>
                                <td class="muted"><input id="periodic_monthly_bottom" name="total_periodic_monthly_cost" class="input-small readonly" readonly value="{{ old('total_periodic_monthly_cost', data_get($budget,'total_periodic_monthly_cost','')) }}"></td>
                                <td class="muted"><input id="staff_monthly_bottom" name="total_staff_monthly_cost" class="input-small readonly" readonly value="{{ old('total_staff_monthly_cost', data_get($budget,'total_staff_monthly_cost','')) }}"></td>
                                <td class="muted"><input id="general_monthly_bottom" name="total_general_monthly_cost" class="input-small readonly" readonly value="{{ old('total_general_monthly_cost', data_get($budget,'total_general_monthly_cost','')) }}"></td>
                                <td class="muted" colspan="3"><input id="total_monthly_bottom" name="avg_monthly_marketing_cost" class="input-display readonly" readonly value="{{ old('avg_monthly_marketing_cost', data_get($budget,'avg_monthly_marketing_cost','')) }}"></td>
                            </tr>
                        </table>

                        <!-- ===== قسم: تكلفة المواد والتجهيزات التسويقية الثابته (مسطّح) ===== -->
                        <div class="mb-2 d-flex justify-content-between align-items-center" style="margin-top:8px;">
                            <div class="section-header" style="padding:6px 10px; width:auto;">1- تكلفة المواد والتجهيزات
                                التسويقية الثابته</div>
                            <div>
                                <button type="button" class="btn btn-sm btn-outline-success" onclick="addRowFromTemplate('fixedMarketing')">+ إضافة بند</button>
                            </div>
                        </div>

                        <table class="excel-table mb-3">
                            <thead>
                                <tr>
                                    <th style="width:18%;">البند</th>
                                    <th style="width:22%;">طريقة الدفع</th>
                                    <th style="width:35%;">ملاحظات</th>
                                    <th style="width:15%;">إجمالي التكلفة</th>
                                    <th style="width:10%;">إجراء</th>
                                </tr>
                            </thead>
                            <tbody id="fixedMarketing_tbody">
                                <tr>
                                    <td><input type="text" name="identity_name" class="form-control"
                                               value="{{ old('identity_name', data_get($budget,'identity_name','هوية')) }}"></td>
                                    <td>
                                        <select name="identity_payment_method" class="form-control payment-select">
                                            <option value="once" {{ old('identity_payment_method', data_get($budget,'identity_payment_method','once')) == 'once' ? 'selected':'' }}>مرة واحدة</option>
                                            <option value="installments" {{ old('identity_payment_method', data_get($budget,'identity_payment_method','once')) == 'installments' ? 'selected':'' }}>دفعات</option>
                                        </select>
                                    </td>
                                    <td><input type="text" name="identity_notes" class="form-control" value="{{ old('identity_notes', data_get($budget,'identity_notes','')) }}"></td>
                                    <td><input type="number" name="identity_cost" class="form-control number" value="{{ old('identity_cost', data_get($budget,'identity_cost',0)) }}"></td>
                                    <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-btn" onclick="removeRow(this)">حذف</button></td>
                                </tr>
                            </tbody>
                        </table>

                        <template id="fixedMarketing_template">
                            <tr>
                                <td><input type="text" name="fixed_custom_name[]" class="form-control"></td>
                                <td>
                                    <select name="fixed_custom_payment[]" class="form-control payment-select">
                                        <option value="once">مرة واحدة</option>
                                        <option value="installments">دفعات</option>
                                        <option value="periodic">على فترات</option>
                                        <option value="monthly">شهري</option>
                                    </select>
                                </td>
                                <td><input type="text" name="fixed_custom_notes[]" class="form-control"></td>
                                <td><input type="number" name="fixed_custom_cost[]" class="form-control number"></td>
                                <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-btn" onclick="removeRow(this)">حذف</button></td>
                            </tr>
                        </template>

                        <!-- ===== قسم: تكلفة تسويق المشروع الدورية (مسطّح) ===== -->
                        <div class="mb-2 d-flex justify-content-between align-items-center">
                            <div class="sub-header" style="padding:6px 10px; width:auto;">2- تكلفة تسويق المشروع الدورية
                            </div>
                            <div>
                                <button type="button" class="btn btn-sm btn-outline-success" onclick="addRowFromTemplate('periodicMarketing')">+ إضافة بند دوري</button>
                            </div>
                        </div>

                        <table class="excel-table mb-3">
                            <thead>
                                <tr>
                                    <th>البند</th>
                                    <th>طريقة الدفع</th>
                                    <th>المبلغ الشهري</th>
                                    <th>ملاحظات</th>
                                    <th>إجمالي التكلفة</th>
                                    <th>إجراء</th>
                                </tr>
                            </thead>
                            <tbody id="periodicMarketing_tbody">
                                <tr>
                                    <td><input type="text" name="ads_name" class="form-control" value="{{ old('ads_name', data_get($budget,'ads_name','الحملات الاعلانية')) }}"></td>
                                    <td>
                                        <select name="ads_payment_method" class="form-control payment-select">
                                            <option value="monthly" {{ old('ads_payment_method', data_get($budget,'ads_payment_method','monthly')) == 'monthly' ? 'selected':'' }}>شهري</option>
                                            <option value="periodic" {{ old('ads_payment_method', data_get($budget,'ads_payment_method','monthly')) == 'periodic' ? 'selected':'' }}>فترات</option>
                                        </select>
                                    </td>
                                    <td><input type="number" name="ads_monthly_cost" class="form-control number" value="{{ old('ads_monthly_cost', data_get($budget,'ads_monthly_cost',1)) }}"></td>
                                    <td><input type="text" name="ads_notes" class="form-control" value="{{ old('ads_notes', data_get($budget,'ads_notes','')) }}"></td>
                                    <td><input type="number" name="ads_total_cost" class="form-control number" value="{{ old('ads_total_cost', data_get($budget,'ads_total_cost',40)) }}"></td>
                                    <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-btn" onclick="removeRow(this)">حذف</button></td>
                                </tr>
                            </tbody>
                        </table>

                        <template id="periodicMarketing_template">
                            <tr>
                                <td><input type="text" name="periodic_custom_name[]" class="form-control"></td>
                                <td>
                                    <select name="periodic_custom_payment[]" class="form-control payment-select">
                                        <option value="monthly">شهري</option>
                                        <option value="periodic">فترات</option>
                                    </select>
                                </td>
                                <td><input type="number" name="periodic_custom_monthly[]" class="form-control number"></td>
                                <td><input type="text" name="periodic_custom_notes[]" class="form-control"></td>
                                <td><input type="number" name="periodic_custom_total[]" class="form-control number"></td>
                                <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-btn" onclick="removeRow(this)">حذف</button></td>
                            </tr>
                        </template>

                        <!-- ===== قسم: تكلفة الموظفين (مسطّح) ===== -->
                        <div class="mb-2 d-flex justify-content-between align-items-center">
                            <div class="sub-header" style="padding:6px 10px; width:auto;">3- التكلفة الشهرية لموظفين
                                المبيعات واستشارات</div>
                            <div>
                                <button type="button" class="btn btn-sm btn-outline-success" onclick="addRowFromTemplate('staff')">+ إضافة موظف / بند</button>
                            </div>
                        </div>

                        <table class="excel-table mb-3">
                            <thead>
                                <tr>
                                    <th>البند / الوظيفة</th>
                                    <th>طريقة الدفع</th>
                                    <th>راتب الموظف</th>
                                    <th>عدد الموظفين</th>
                                    <th>اجمالي التكلفة الشهرية</th>
                                    <th>ملاحظات</th>
                                    <th>إجمالي التكلفة للمشروع</th>
                                    <th>إجراء</th>
                                </tr>
                            </thead>
                            <tbody id="staff_tbody">
                                <tr>
                                    <td><input type="text" name="supervisor_name" class="form-control" value="{{ old('supervisor_name', data_get($budget,'supervisor_name','مشرف مبيعات')) }}"></td>
                                    <td>
                                        <select name="supervisor_payment_method" class="form-control payment-select">
                                            <option value="monthly" {{ old('supervisor_payment_method', data_get($budget,'supervisor_payment_method','monthly')) == 'monthly' ? 'selected':'' }}>راتب شهري</option>
                                        </select>
                                    </td>
                                    <td><input type="number" name="supervisor_salary" class="form-control number" value="{{ old('supervisor_salary', data_get($budget,'supervisor_salary',1)) }}"></td>
                                    <td><input type="number" name="supervisor_count" class="form-control number" value="{{ old('supervisor_count', data_get($budget,'supervisor_count',1)) }}"></td>
                                    <td><input type="number" name="supervisor_monthly_cost" class="form-control number" value="{{ old('supervisor_monthly_cost', data_get($budget,'supervisor_monthly_cost',1)) }}"></td>
                                    <td><input type="text" name="supervisor_notes" class="form-control" value="{{ old('supervisor_notes', data_get($budget,'supervisor_notes','')) }}"></td>
                                    <td><input type="number" name="supervisor_total_cost" class="form-control number" value="{{ old('supervisor_total_cost', data_get($budget,'supervisor_total_cost',40)) }}"></td>
                                    <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-btn" onclick="removeRow(this)">حذف</button></td>
                                </tr>
                            </tbody>
                        </table>

                        <template id="staff_template">
                            <tr>
                                <td><input type="text" name="staff_custom_role[]" class="form-control"></td>
                                <td>
                                    <select name="staff_custom_payment[]" class="form-control payment-select">
                                        <option value="monthly">راتب شهري</option>
                                        <option value="contract">عقد</option>
                                    </select>
                                </td>
                                <td><input type="number" name="staff_custom_salary[]" class="form-control number"></td>
                                <td><input type="number" name="staff_custom_count[]" class="form-control number"></td>
                                <td><input type="number" name="staff_custom_monthly[]" class="form-control number"></td>
                                <td><input type="text" name="staff_custom_notes[]" class="form-control"></td>
                                <td><input type="number" name="staff_custom_total[]" class="form-control number"></td>
                                <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-btn" onclick="removeRow(this)">حذف</button></td>
                            </tr>
                        </template>

                        <!-- ===== قسم: شركات الاستشارات (مسطّح) ===== -->
                        <div class="mb-2 d-flex justify-content-between align-items-center">
                            <div class="sub-header" style="padding:6px 10px; width:auto;">تكلفة شركات الاستشارات</div>
                            <div>
                                <button type="button" class="btn btn-sm btn-outline-success" onclick="addRowFromTemplate('consultants')">+ إضافة شركة</button>
                            </div>
                        </div>

                        <table class="excel-table mb-3">
                            <thead>
                                <tr>
                                    <th>الشركة</th>
                                    <th>طريقة الدفع</th>
                                    <th>ملاحظات</th>
                                    <th>المبلغ الشهري</th>
                                    <th>إجمالي التكلفة</th>
                                    <th>إجراء</th>
                                </tr>
                            </thead>
                            <tbody id="consultants_tbody">
                                <tr>
                                    <td><input type="text" name="kayan_name" class="form-control" value="{{ old('kayan_name', data_get($budget,'kayan_name','شركة الكيان المتحدة')) }}"></td>
                                    <td>
                                        <select name="kayan_payment_method" class="form-control payment-select">
                                            <option value="monthly" {{ old('kayan_payment_method', data_get($budget,'kayan_payment_method','monthly')) == 'monthly' ? 'selected':'' }}>شهري</option>
                                        </select>
                                    </td>
                                    <td><input type="text" name="kayan_notes" class="form-control" value="{{ old('kayan_notes', data_get($budget,'kayan_notes','')) }}"></td>
                                    <td><input type="number" name="kayan_monthly_cost" class="form-control number" value="{{ old('kayan_monthly_cost', data_get($budget,'kayan_monthly_cost',1)) }}"></td>
                                    <td><input type="number" name="kayan_total_cost" class="form-control number" value="{{ old('kayan_total_cost', data_get($budget,'kayan_total_cost',40)) }}"></td>
                                    <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-btn" onclick="removeRow(this)">حذف</button></td>
                                </tr>
                            </tbody>
                        </table>

                        <template id="consultants_template">
                            <tr>
                                <td><input type="text" name="consultant_custom_name[]" class="form-control"></td>
                                <td>
                                    <select name="consultant_custom_payment[]" class="form-control payment-select">
                                        <option value="monthly">شهري</option>
                                        <option value="periodic">فترات</option>
                                    </select>
                                </td>
                                <td><input type="text" name="consultant_custom_notes[]" class="form-control"></td>
                                <td><input type="number" name="consultant_custom_monthly[]" class="form-control number"></td>
                                <td><input type="number" name="consultant_custom_total[]" class="form-control number"></td>
                                <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-btn" onclick="removeRow(this)">حذف</button></td>
                            </tr>
                        </template>

                        <!-- ===== قسم: المصاريف العمومية (مسطّح) ===== -->
                        <div class="mb-2 d-flex justify-content-between align-items-center">
                            <div class="sub-header" style="padding:6px 10px; width:auto;">4- المصاريف العمومية الدورية
                            </div>
                            <div>
                                <button type="button" class="btn btn-sm btn-outline-success" onclick="addRowFromTemplate('general')">+ إضافة بند</button>
                            </div>
                        </div>

                        <table class="excel-table mb-3">
                            <thead>
                                <tr>
                                    <th>البند</th>
                                    <th>طريقة الدفع</th>
                                    <th>ملاحظات</th>
                                    <th>المبلغ الشهري</th>
                                    <th>إجمالي التكلفة</th>
                                    <th>إجراء</th>
                                </tr>
                            </thead>
                            <tbody id="general_tbody">
                                <tr>
                                    <td><input type="text" name="operational_name" class="form-control" value="{{ old('operational_name', data_get($budget,'operational_name','مصاريف تشغيلية')) }}"></td>
                                    <td>
                                        <select name="operational_payment_method" class="form-control payment-select">
                                            <option value="monthly" {{ old('operational_payment_method', data_get($budget,'operational_payment_method','monthly')) == 'monthly' ? 'selected':'' }}>شهري</option>
                                        </select>
                                    </td>
                                    <td><input type="text" name="operational_notes" class="form-control" value="{{ old('operational_notes', data_get($budget,'operational_notes','')) }}"></td>
                                    <td><input type="number" name="operational_monthly_cost" class="form-control number" value="{{ old('operational_monthly_cost', data_get($budget,'operational_monthly_cost',1)) }}"></td>
                                    <td><input type="number" name="operational_total_cost" class="form-control number" value="{{ old('operational_total_cost', data_get($budget,'operational_total_cost',40)) }}"></td>
                                    <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-btn" onclick="removeRow(this)">حذف</button></td>
                                </tr>
                            </tbody>
                        </table>

                        <template id="general_template">
                            <tr>
                                <td><input type="text" name="general_custom_name[]" class="form-control"></td>
                                <td>
                                    <select name="general_custom_payment[]" class="form-control payment-select">
                                        <option value="monthly">شهري</option>
                                    </select>
                                </td>
                                <td><input type="text" name="general_custom_notes[]" class="form-control"></td>
                                <td><input type="number" name="general_custom_monthly[]" class="form-control number"></td>
                                <td><input type="number" name="general_custom_total[]" class="form-control number"></td>
                                <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-btn" onclick="removeRow(this)">حذف</button></td>
                            </tr>
                        </template>

                        <!-- ===== قسم: توزيع العمولات (مسطّح) ===== -->
                        <div class="mb-2 d-flex justify-content-between align-items-center">
                            <div class="sub-header" style="padding:6px 10px; width:auto;">توزيع العمولات</div>
                            <div>
                                <button type="button" class="btn btn-sm btn-outline-success" onclick="addRowFromTemplate('commissions')">+ إضافة عمولة</button>
                            </div>
                        </div>

                        <table class="excel-table mb-4">
                            <thead>
                                <tr>
                                    <th>البند</th>
                                    <th>طريقة الدفع</th>
                                    <th>ملاحظات</th>
                                    <th>المبلغ للوحدة</th>
                                    <th>إجمالي التكلفة (ر.س)</th>
                                    <th>إجراء</th>
                                </tr>
                            </thead>
                            <tbody id="commissions_tbody">
                                <tr>
                                    <td><input type="text" name="consultant_commission_name" class="form-control" value="{{ old('consultant_commission_name', data_get($budget,'consultant_commission_name','استشاري المبيعات')) }}"></td>
                                    <td>
                                        <select name="consultant_commission_payment_method" class="form-control payment-select">
                                            <option value="per_unit" {{ old('consultant_commission_payment_method', data_get($budget,'consultant_commission_payment_method','per_unit')) == 'per_unit' ? 'selected':'' }}>لكل وحدة</option>
                                            <option value="percentage" {{ old('consultant_commission_payment_method', data_get($budget,'consultant_commission_payment_method','per_unit')) == 'percentage' ? 'selected':'' }}>نسبة</option>
                                        </select>
                                    </td>
                                    <td><input type="text" name="consultant_commission_notes" class="form-control" value="{{ old('consultant_commission_notes', data_get($budget,'consultant_commission_notes','')) }}"></td>
                                    <td><input type="number" name="consultant_commission_per_unit" class="form-control number" value="{{ old('consultant_commission_per_unit', data_get($budget,'consultant_commission_per_unit',1)) }}"></td>
                                    <td><input type="number" name="consultant_commission_total" class="form-control number" value="{{ old('consultant_commission_total', data_get($budget,'consultant_commission_total',1766)) }}"></td>
                                    <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-btn" onclick="removeRow(this)">حذف</button></td>
                                </tr>
                            </tbody>
                        </table>

                        <template id="commissions_template">
                            <tr>
                                <td><input type="text" name="commission_custom_name[]" class="form-control"></td>
                                <td>
                                    <select name="commission_custom_payment[]" class="form-control payment-select">
                                        <option value="per_unit">لكل وحدة</option>
                                        <option value="percentage">نسبة</option>
                                    </select>
                                </td>
                                <td><input type="text" name="commission_custom_notes[]" class="form-control"></td>
                                <td><input type="number" name="commission_custom_per_unit[]" class="form-control number"></td>
                                <td><input type="number" name="commission_custom_total[]" class="form-control number"></td>
                                <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-btn" onclick="removeRow(this)">حذف</button></td>
                            </tr>
                        </template>

                        <div style="text-align: center; margin: 20px 0;">
                            <button type="submit" class="btn btn-primary" style="padding: 10px 20px; font-size: 16px;">حفظ البيانات</button>
                            @if ($project)
                                <a href="{{ route('admin.cost_legislator.index', $site) }}" class="btn btn-secondary" style="margin-left:8px;">إنشاء جديد</a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // small helpers
        function n(v){ return Number(String(v).replace(/,/g,'')||0); }
        function fmt(nv){ return Number(nv).toLocaleString('en-US',{minimumFractionDigits:0,maximumFractionDigits:2}); }

        // set text/hidden by selector name
        function elByName(name){ return document.querySelector('[name="'+name+'"]'); }
        function setVal(name, val){
            const el = elByName(name);
            if(!el) return;
            el.value = Number(val || 0);
        }
        function getVal(name){
            const el = elByName(name);
            if(!el) return 0;
            return n(el.value);
        }

        // compute project totals (fills display spans and hidden inputs)
        (function(){
            const villaCountEl = document.querySelector('#villa_count');
            const townCountEl = document.querySelector('#town_count');
            const aptCountEl = document.querySelector('#apt_count');
            const villaAvgEl = document.querySelector('#villa_avg');
            const townAvgEl = document.querySelector('#town_avg');
            const aptAvgEl = document.querySelector('#apt_avg');

            function computeProject(){
                const vc = n(villaCountEl?.value);
                const tc = n(townCountEl?.value);
                const ac = n(aptCountEl?.value);

                const va = n(villaAvgEl?.value);
                const ta = n(townAvgEl?.value);
                const aa = n(aptAvgEl?.value);

                const villaTotal = vc * va;
                const townTotal = tc * ta;
                const aptTotal = ac * aa;
                const grandTotal = villaTotal + townTotal + aptTotal;

                document.getElementById('villa_total_disp').textContent = fmt(villaTotal);
                document.getElementById('town_total_disp').textContent = fmt(townTotal);
                document.getElementById('apt_total_disp').textContent = fmt(aptTotal);
                document.getElementById('grand_total_disp').textContent = fmt(grandTotal);
                document.getElementById('total_project_disp').textContent = fmt(grandTotal);

                // hidden inputs
                const hidden = id => document.getElementById(id);
                if(hidden('villa_total_hidden')) hidden('villa_total_hidden').value = villaTotal;
                if(hidden('town_total_hidden')) hidden('town_total_hidden').value = townTotal;
                if(hidden('apt_total_hidden')) hidden('apt_total_hidden').value = aptTotal;
                if(hidden('grand_total_hidden')) hidden('grand_total_hidden').value = grandTotal;
                // also set form fields expected by controller
                setVal('villa_total', villaTotal);
                setVal('townhouse_total', townTotal);
                setVal('apartment_total', aptTotal);
                setVal('grand_total', grandTotal);
                setVal('villa_count', vc);
                setVal('townhouse_count', tc);
                setVal('apartment_count', ac);
                setVal('villa_avg_price', va);
                setVal('townhouse_avg_price', ta);
                setVal('apartment_avg_price', aa);

                // trigger marketing summary recompute if defined
                if(typeof computeMarketingSummary === 'function') computeMarketingSummary();
            }

            ['input#villa_count','input#town_count','input#apt_count','input#villa_avg','input#town_avg','input#apt_avg'].forEach(sel=>{
                document.querySelectorAll(sel).forEach(el=>{
                    el?.addEventListener('input', computeProject);
                    el?.addEventListener('change', computeProject);
                });
            });

            document.addEventListener('DOMContentLoaded', computeProject);
            computeProject();
            // copy-to-clipboard on click
            document.getElementById('total_project_disp')?.addEventListener('click', function(){
                const v = document.getElementById('total_project_hidden')?.value || this.textContent;
                navigator.clipboard?.writeText(String(v)).then(()=>{ this.style.opacity=0.6; setTimeout(()=>this.style.opacity=1,250); }).catch(()=>{});
            });
        })();

        // compute marketing summary & derived totals
        (function(){
            function sumFields(names){
                return names.reduce((s,k)=> s + getVal(k), 0);
            }

            function computeMarketingSummary(){
                // fixed block (explicit keys)
                const fixedKeys = ['identity_cost','website_cost','opening_cost','printing_cost','system_cost','movie_cost','design_cost','other_cost','devices_cost','models_cost'];
                const fixedSum = fixedKeys.reduce((s,k)=> s + getVal(k), 0);
                setVal('total_fixed_marketing_cost', fixedSum);

                // periodic example
                const periodicMonthly = getVal('ads_monthly_cost') + getVal('subscriptions_monthly_cost') + getVal('production_monthly_cost') + getVal('cashback_monthly_cost') + getVal('events_monthly_cost') + getVal('influencers_monthly_cost');
                const periodicTotal = getVal('ads_total_cost') + getVal('subscriptions_total_cost') + getVal('production_total_cost') + getVal('cashback_total_cost') + getVal('events_total_cost') + getVal('influencers_total_cost');
                setVal('total_periodic_monthly_cost', periodicMonthly);
                setVal('total_periodic_cost', periodicTotal);

                // staff totals (we expect supervisor_*, sales_rep_*, etc.)
                // compute supervisor monthly from salary * count if present
                if(elByName('supervisor_salary') && elByName('supervisor_count')){
                    setVal('supervisor_monthly_cost', getVal('supervisor_salary') * getVal('supervisor_count'));
                }
                // sum staff monthly (we assume fields: supervisor_monthly_cost, sales_rep_monthly_cost, contracts_monthly_cost, phone_supervisor_monthly_cost, call_center_monthly_cost)
                const staffMonthly = getVal('supervisor_monthly_cost') + getVal('sales_rep_monthly_cost') + getVal('contracts_monthly_cost') + getVal('phone_supervisor_monthly_cost') + getVal('call_center_monthly_cost');
                setVal('total_staff_monthly_cost', staffMonthly);

                // total staff cost over sale period
                const totalSaleMonths = getVal('total_sale_months') || 1;
                setVal('total_staff_cost', staffMonthly * totalSaleMonths);

                // consultants totals
                const consultantsMonthly = getVal('kayan_monthly_cost') + getVal('masar_monthly_cost');
                const consultantsTotal = getVal('kayan_total_cost') + getVal('masar_total_cost');
                setVal('total_consultant_monthly_cost', consultantsMonthly);
                setVal('total_consultant_cost', consultantsTotal);

                // general operational
                setVal('total_general_monthly_cost', getVal('operational_monthly_cost'));
                setVal('total_general_cost', getVal('operational_total_cost'));

                // commissions per unit and total (use commission per-unit fields if exist)
                const commissionPerUnit = getVal('consultant_commission_per_unit') + getVal('call_center_commission_per_unit') + getVal('supervisor_commission_per_unit') + getVal('marketing_commission_per_unit') + getVal('kayan_commission_per_unit') + getVal('masar_commission_per_unit');
                setVal('total_commission_per_unit', commissionPerUnit);

                // number of units (from villa_count + townhouse_count + apartment_count)
                const units = getVal('villa_count') + getVal('townhouse_count') + getVal('apartment_count');
                setVal('total_commission_cost', commissionPerUnit * units);

                // before commissions and final totals
                const beforeCommissions = fixedSum + periodicTotal + getVal('total_staff_cost') + getVal('total_general_cost');
                setVal('total_cost_before_commissions', beforeCommissions);

                const commissionsTotal = getVal('sales_commissions') + getVal('total_commission_cost');
                setVal('commissions_total', commissionsTotal);

                const finalTotal = beforeCommissions + commissionsTotal;
                setVal('total_cost', finalTotal);

                // percentages relative to project value
                const projectValue = getVal('grand_total') || getVal('total_project_value');
                if(projectValue > 0){
                    elByName('fixed_marketing_percentage') && (elByName('fixed_marketing_percentage').value = ((fixedSum / projectValue) * 100).toFixed(2));
                    elByName('periodic_marketing_percentage') && (elByName('periodic_marketing_percentage').value = ((periodicTotal / projectValue) * 100).toFixed(2));
                    elByName('staff_consultant_percentage') && (elByName('staff_consultant_percentage').value = ((getVal('total_staff_cost')/projectValue)*100).toFixed(2));
                    elByName('general_expenses_percentage') && (elByName('general_expenses_percentage').value = ((getVal('total_general_cost')/projectValue)*100).toFixed(2));
                    elByName('total_cost_percentage') && (elByName('total_cost_percentage').value = ((finalTotal/projectValue)*100).toFixed(2));
                }
            }

            // attach listeners to all relevant inputs inside bodies
            function watchSelector(containerId){
                const tb = document.getElementById(containerId);
                if(!tb) return;
                tb.addEventListener('input', computeMarketingSummary);
                tb.addEventListener('change', computeMarketingSummary);
            }

            document.addEventListener('DOMContentLoaded', function(){
                ['fixedMarketing_tbody','periodicMarketing_tbody','staff_tbody','consultants_tbody','general_tbody','commissions_tbody'].forEach(watchSelector);
                // listen to grand_total changes
                const gt = document.getElementById('grand_total_hidden');
                gt && (gt.addEventListener('input', computeMarketingSummary), gt.addEventListener('change', computeMarketingSummary));
                computeMarketingSummary();
                window.computeMarketingSummary = computeMarketingSummary;
            });
        })();

        // dynamic add/remove rows (templates)
        function addRowFromTemplate(templateKey){
            const map = {
                'fixedMarketing': 'fixedMarketing_template',
                'periodicMarketing': 'periodicMarketing_template',
                'staff': 'staff_template',
                'consultants': 'consultants_template',
                'general': 'general_template',
                'commissions': 'commissions_template'
            };
            const tid = map[templateKey];
            if(!tid) return;
            const tpl = document.getElementById(tid);
            if(!tpl) return;
            const clone = tpl.content ? tpl.content.cloneNode(true) : tpl.cloneNode(true);
            // append to corresponding tbody
            const targetId = templateKey === 'fixedMarketing' ? 'fixedMarketing_tbody' :
                             templateKey === 'periodicMarketing' ? 'periodicMarketing_tbody' :
                             templateKey === 'staff' ? 'staff_tbody' :
                             templateKey === 'consultants' ? 'consultants_tbody' :
                             templateKey === 'general' ? 'general_tbody' :
                             templateKey === 'commissions' ? 'commissions_tbody' : null;
            const tb = document.getElementById(targetId);
            if(tb) tb.appendChild(clone);
        }

        function removeRow(btn){
            const tr = btn.closest('tr');
            if(!tr) return;
            tr.remove();
            // recompute totals after removal
            if(typeof computeMarketingSummary === 'function') computeMarketingSummary();
        }
    </script>

    @if ($scriptPath)
        <script src="{{ $scriptPath }}"></script>
    @endif
@endsection
 