@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير المكالمات - {{ $project_name }}</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- jsPDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        :root {
            --primary-color: #6c757d;
            --secondary-color: #5a6268;
            --light-gray: #f8f9fa;
            --medium-gray: #e9ecef;
        }
        
        body {
            font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #ffffff;
            min-height: 100vh;
            padding: 15px;
            direction: rtl;
        }
        
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            overflow: hidden;
            border: 1px solid var(--medium-gray);
        }
        
        /* Simple Header */
        .report-header {
            background: var(--light-gray);
            color: #495057;
            padding: 20px 30px;
            border-bottom: 2px solid var(--medium-gray);
            position: relative;
        }
        
        .header-content {
            text-align: center;
        }
        
        .header-content h1 {
            font-size: 24px;
            margin-bottom: 5px;
            font-weight: 700;
            color: #343a40;
        }
        
        .header-content p {
            font-size: 16px;
            color: #6c757d;
            margin-bottom: 0;
        }
        
        /* Project Logo Section */
        .project-logo-section {
            background: white;
            padding: 15px 0;
            border-bottom: 1px solid var(--medium-gray);
            text-align: center;
        }
        
        .project-logo-container {
            max-width: 300px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .project-logo {
            max-width: 100%;
            height: auto;
            max-height: 80px;
            object-fit: contain;
        }
        
        /* Simple Statistics */
        .stats-section {
            padding: 15px 30px;
            background: white;
            border-bottom: 1px solid var(--medium-gray);
        }
        
        .stat-number {
            font-size: 28px;
            font-weight: 700;
            color: #495057;
        }
        
        .stat-label {
            font-size: 14px;
            color: #6c757d;
        }
        
        /* Top Action Buttons */
        .top-action-buttons {
            padding: 15px 30px;
            background: white;
            border-bottom: 1px solid var(--medium-gray);
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        
        .btn {
            padding: 12px 25px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s;
            border: 1px solid #dee2e6;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            min-width: 150px;
            justify-content: center;
            background: white;
            color: #495057;
            text-decoration: none;
            cursor: pointer;
        }
        
        .btn:hover {
            background: var(--light-gray);
            border-color: #adb5bd;
            transform: translateY(-2px);
            text-decoration: none;
            color: #495057;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
            border-color: #6c757d;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
            border-color: #545b62;
            color: white;
        }
        
        .btn-pdf {
            background: #dc3545;
            color: white;
            border-color: #dc3545;
        }
        
        .btn-pdf:hover {
            background: #c82333;
            border-color: #bd2130;
            color: white;
        }
        
        /* Table Styling - Simple */
        .table-container {
            padding: 0;
        }
        
        .table-header {
            background: var(--light-gray);
            color: #495057;
            padding: 12px 20px;
            border-bottom: 1px solid var(--medium-gray);
        }
        
        .table-header h4 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
            color: #343a40;
        }
        
        .table {
            margin: 0;
            border-color: var(--medium-gray);
        }
        
        .table thead {
            background: #f8f9fa;
        }
        
        .table th {
            color: #495057;
            font-weight: 600;
            padding: 12px 10px;
            text-align: center;
            vertical-align: middle;
            border: 1px solid var(--medium-gray);
            font-size: 13px;
            white-space: nowrap;
            background: #f8f9fa;
        }
        
        .table td {
            padding: 10px;
            text-align: center;
            vertical-align: middle;
            border: 1px solid var(--medium-gray);
            font-size: 12px;
            color: #495057;
        }
        
        .table tbody tr:hover {
            background-color: #f8f9fa;
        }
        
        /* Badges - رمادي متل الإلغاءات */
        .badge {
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            border: 1px solid #dee2e6;
        }
        
        .badge-success {
            background: #f8f9fa;
            color: #495057;
            border-color: #adb5bd;
        }
        
        .badge-warning {
            background: #f8f9fa;
            color: #495057;
            border-color: #adb5bd;
        }
        
        .badge-info {
            background: #f8f9fa;
            color: #495057;
            border-color: #adb5bd;
        }
        
        .badge-danger {
            background: #f8f9fa;
            color: #495057;
            border-color: #adb5bd;
        }
        
        /* Total Rows */
        .total-row {
            background-color: #e9ecef !important;
            font-weight: 700;
        }
        
        .grand-total {
            background: linear-gradient(to right, #6c757d 0%, #5a6268 100%) !important;
            color: white !important;
            font-size: 16px;
        }
        
        .grand-total td {
            color: white !important;
            font-weight: 700;
        }
        
        /* Footer */
        .report-footer {
            background: var(--light-gray);
            padding: 15px 30px;
            border-top: 1px solid var(--medium-gray);
            text-align: center;
            color: #6c757d;
            font-size: 14px;
        }
        
        /* Empty State */
        .empty-state {
            padding: 60px 20px;
            text-align: center;
            color: #6c757d;
            background: white;
        }
        
        .empty-state i {
            font-size: 60px;
            color: #adb5bd;
            margin-bottom: 20px;
        }
        
        /* Client Name Styling */
        .client-name {
            color: #2c3e50;
            font-weight: 600;
            text-align: right !important;
            padding-right: 15px !important;
        }
        
        /* Simple Column Headers - رمادي فقط */
        .success-header {
            background: #f8f9fa !important;
            color: #495057 !important;
            border-bottom: 1px solid var(--medium-gray) !important;
        }
        
        .danger-header {
            background: #f8f9fa !important;
            color: #495057 !important;
            border-bottom: 1px solid var(--medium-gray) !important;
        }
        
        .success-column {
            background: white !important;
        }
        
        .danger-column {
            background: white !important;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .top-action-buttons {
                flex-direction: column;
                align-items: stretch;
            }
            
            .btn {
                width: 100%;
                min-width: unset;
            }
            
            .table-responsive {
                font-size: 11px;
            }
            
            .table th,
            .table td {
                padding: 6px 4px;
            }
        }
        
        @media (max-width: 576px) {
            .report-header {
                padding: 15px;
            }
            
            .header-content h1 {
                font-size: 20px;
            }
            
            .table th,
            .table td {
                font-size: 11px;
                padding: 4px 2px;
            }
            
            .btn {
                padding: 10px 15px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body dir="rtl">
    <div class="main-container">
        <!-- Header -->
        <div class="report-header">
            <div class="header-content">
                <h1><i class="fas fa-phone-alt"></i>    تقرير المكالمات  </h1>
            </div>
        </div>
        
        <!-- Project Logo -->
        <div class="project-logo-section">
            <div class="project-logo-container">
                @php
                    $projectLogos = [
                        'azyanaldhahran' => 'http://127.0.0.1:8000/images/logo1.png',
                        'azyanalbashaer' => 'http://127.0.0.1:8000/images/logo2.png',
                        'azyanjeddah' => 'http://127.0.0.1:8000/images/jadah.png',
                        'azyanalfursan' => 'http://127.0.0.1:8000/images/alfursan.png'
                    ];
                    
                    $logoUrl = $projectLogos[$project] ?? null;
                @endphp
                
                @if($logoUrl)
                <img src="{{ $logoUrl }}" 
                     alt="{{ $project_name }}" 
                     class="project-logo"
                     onerror="this.style.display='none'">
                @endif
            </div>
        </div>
        
        <!-- Statistics -->
        <div class="stats-section">
            <div class="row justify-content-center">
                <div class="col-md-3 col-6 text-center">
                    <div class="stat-number">{{ $reportData->totals->grand_total ?? 0 }}</div>
                    <div class="stat-label">إجمالي المكالمات</div>
                </div>
                <div class="col-md-3 col-6 text-center">
                    <div class="stat-number">{{ $reportData->totals->successful_total ?? 0 }}</div>
                    <div class="stat-label">مكالمات ناجحة</div>
                </div>
                <div class="col-md-3 col-6 text-center">
                    <div class="stat-number">{{ $reportData->totals->unsuccessful_total ?? 0 }}</div>
                    <div class="stat-label">مكالمات غير ناجحة</div>
                </div>
                <div class="col-md-3 col-6 text-center">
                    <div class="stat-number">{{ $reportData->clients->count() ?? 0 }}</div>
                    <div class="stat-label">عدد العملاء</div>
                </div>
            </div>
        </div>
        
        <!-- Top Action Buttons -->
        <div class="top-action-buttons">
            <button onclick="exportToPDF()" class="btn btn-pdf">
                <i class="fas fa-file-pdf"></i> تصدير PDF
            </button>
            
            @php
                $queryString = '';
                if ($from_date || $to_date) {
                    $params = [];
                    if ($from_date) {
                        $params[] = 'from_date=' . urlencode($from_date);
                    }
                    if ($to_date) {
                        $params[] = 'to_date=' . urlencode($to_date);
                    }
                    $queryString = '?' . implode('&', $params);
                }
            @endphp
            
            <a href="/admin/calls-report/projects{{ $queryString }}" 
               class="btn btn-secondary">
                <i class="fas fa-arrow-right"></i> العودة
            </a>
        </div>
        
        <!-- Table -->
        <div class="table-container">
            <div class="table-header">
                <h4><i class="fas fa-table"></i> تفاصيل المكالمات حسب العملاء</h4>
            </div>
            
            @if(isset($reportData->clients) && $reportData->clients->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <!-- الاسم أولاً في أقصى اليمين -->
                            <th rowspan="2" width="20%" class="client-name">
                                @if(isset($reportData->is_staff_based) && $reportData->is_staff_based)
                                <i class="fas fa-user-tie"></i> اسم الموظف
                                @else
                                <i class="fas fa-user"></i> اسم العميل
                                @endif
                            </th>
                            <!-- المكالمات الناجحة -->
                            <th colspan="4" class="text-center success-header">
                                <i class="fas fa-check-circle"></i> المكالمات الناجحة
                            </th>
                            <!-- المكالمات غير الناجحة -->
                            <th colspan="4" class="text-center danger-header">
                                <i class="fas fa-times-circle"></i> المكالمات غير الناجحة
                            </th>
                        </tr>
                        <tr>
                            <!-- أعمدة المكالمات الناجحة -->
                            <th class="success-column"><span class="badge badge-success">مهتم</span></th>
                            <th class="success-column"><span class="badge badge-warning">غير مهتم</span></th>
                            <th class="success-column"><span class="badge badge-info">عدم الانصال</span></th>
                            <th class="success-column"><span class="badge badge-danger">غير مؤهل</span></th>
                            <!-- أعمدة المكالمات غير الناجحة -->
                            <th class="danger-column"><span class="badge badge-info">إعادة الاتصال</span></th>
                            <th class="danger-column"><span class="badge badge-warning">لم يتم الرد</span></th>
                            <th class="danger-column"><span class="badge badge-danger">الرقم خطأ</span></th>
                            <th class="danger-column"><span class="badge badge-danger">مغلق</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reportData->clients as $client)
                        <tr>
                            <!-- الاسم في أول عمود (أقصى اليمين) -->
                            <td class="client-name">
                                <strong>{{ $client['client_name'] ?? 'غير معروف' }}</strong>
                                @if(isset($client['total_calls']))
                                <div style="margin-top: 5px;">
                                    <span class="badge badge-warning">
                                        <i class="fas fa-phone"></i> إجمالي: {{ $client['total_calls'] }}
                                    </span>
                                   
                                </div>
                                @endif
                            </td>
                            <!-- بيانات المكالمات الناجحة -->
                            <td class="success-column"><strong>{{ $client['interested'] ?? 0 }}</strong></td>
                            <td class="success-column"><strong>{{ $client['not_interested'] ?? 0 }}</strong></td>
                            <td class="success-column"><strong>{{ $client['no_call'] ?? 0 }}</strong></td>
                            <td class="success-column"><strong>{{ $client['not_qualified'] ?? 0 }}</strong></td>
                            <!-- بيانات المكالمات غير الناجحة -->
                            <td class="danger-column"><strong>{{ $client['call_back'] ?? 0 }}</strong></td>
                            <td class="danger-column"><strong>{{ $client['no_answer'] ?? 0 }}</strong></td>
                            <td class="danger-column"><strong>{{ $client['wrong_number'] ?? 0 }}</strong></td>
                            <td class="danger-column"><strong>{{ $client['closed'] ?? 0 }}</strong></td>
                        </tr>
                        @endforeach
                        
                        <!-- الإجماليات -->
                        <tr class="total-row">
                            <td class="client-name">
                                <strong><i class="fas fa-calculator"></i> الإجمالي</strong>
                            </td>
                            <!-- إجمالي الناجحة -->
                            <td colspan="4" class="text-center">
                                <strong>{{ $reportData->totals->successful_total ?? 0 }}</strong>
                            </td>
                            <!-- إجمالي غير الناجحة -->
                            <td colspan="4" class="text-center">
                                <strong>{{ $reportData->totals->unsuccessful_total ?? 0 }}</strong>
                            </td>
                        </tr>
                        <tr class="grand-total">
                            <td colspan="9" class="text-center">
                                <h5 class="mb-0">
                                    <i class="fas fa-chart-bar"></i>
                                    الإجمالي الكلي: {{ $reportData->totals->grand_total ?? 0 }}
                                </h5>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            @else
            <div class="empty-state">
                <i class="fas fa-phone-slash"></i>
                <h3 class="mt-3">لا توجد بيانات للمكالمات</h3>
                <p class="lead">
                    @if($from_date || $to_date)
                        لم يتم تسجيل أي مكالمات في الفترة المحددة
                    @else
                        لم يتم تسجيل أي مكالمات
                    @endif
                </p>
            </div>
            @endif
        </div>
        
        <!-- Footer -->
        <div class="report-footer">
            <div class="row">
                <div class="col-md-12">
                    <p><i class="fas fa-info-circle"></i> تم إنشاء التقرير بتاريخ: {{ date('Y-m-d H:i:s') }}</p>
                    @if(isset($reportData->is_staff_based) && $reportData->is_staff_based)
                    <p><i class="fas fa-users"></i> نوع التقرير: حسب أداء الموظفين</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    // دالة تصدير PDF
    async function exportToPDF() {
        try {
            const exportBtn = event.target;
            const originalText = exportBtn.innerHTML;
            exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري التصدير...';
            exportBtn.disabled = true;
            
            // انتظار تحميل المكتبات
            await loadScripts();
            
            const element = document.querySelector('.main-container');
            
            html2canvas(element, {
                scale: 2,
                useCORS: true,
                logging: false,
                backgroundColor: '#ffffff'
            }).then(canvas => {
                const imgData = canvas.toDataURL('image/png');
                const pdf = new window.jspdf.jsPDF({
                    orientation: 'landscape',
                    unit: 'mm',
                    format: 'a4'
                });
                
                const imgWidth = 280;
                const pageHeight = 190;
                const imgHeight = canvas.height * imgWidth / canvas.width;
                
                let heightLeft = imgHeight;
                let position = 10;
                
                pdf.addImage(imgData, 'PNG', 10, position, imgWidth, imgHeight);
                heightLeft -= pageHeight;
                
                while (heightLeft >= 0) {
                    position = heightLeft - imgHeight;
                    pdf.addPage();
                    pdf.addImage(imgData, 'PNG', 10, position, imgWidth, imgHeight);
                    heightLeft -= pageHeight;
                }
                
                const fileName = `تقرير_المكالمات_{{ $project_name }}_من_{{ $from_date ?? 'البداية' }}_إلى_{{ $to_date ?? 'النهاية' }}.pdf`;
                pdf.save(fileName);
                
                exportBtn.innerHTML = originalText;
                exportBtn.disabled = false;
                
                showToast('نجاح', 'تم تصدير التقرير بنجاح!', 'success');
            }).catch(error => {
                console.error('Error in html2canvas:', error);
                exportBtn.innerHTML = originalText;
                exportBtn.disabled = false;
                showToast('خطأ', 'حدث خطأ أثناء تصدير التقرير', 'error');
            });
            
        } catch (error) {
            console.error('Error exporting PDF:', error);
            const exportBtn = event.target;
            exportBtn.innerHTML = '<i class="fas fa-file-pdf"></i> تصدير PDF';
            exportBtn.disabled = false;
            showToast('خطأ', 'حدث خطأ أثناء تصدير التقرير', 'error');
        }
    }
    
    async function loadScripts() {
        if (typeof window.jspdf === 'undefined') {
            await loadScript('https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js');
        }
        
        if (typeof html2canvas === 'undefined') {
            await loadScript('https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js');
        }
    }
    
    function loadScript(src) {
        return new Promise((resolve, reject) => {
            const script = document.createElement('script');
            script.src = src;
            script.onload = resolve;
            script.onerror = reject;
            document.head.appendChild(script);
        });
    }
    
    function showToast(title, message, type) {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'}`;
        toast.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            animation: slideInRight 0.3s ease-out;
        `;
        
        toast.innerHTML = `
            <strong>${title}</strong><br>
            ${message}
        `;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.style.animation = 'slideOutRight 0.3s ease-out';
            setTimeout(() => {
                document.body.removeChild(toast);
            }, 300);
        }, 3000);
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideInRight {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            @keyframes slideOutRight {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    });
    </script>
</body>
</html>
@endsection