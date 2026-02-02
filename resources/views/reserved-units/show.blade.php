@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الوحدات المحجوزة - {{ $project_name }}</title>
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
        
        /* Table Styling */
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
        
        /* Badges */
        .badge {
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            border: 1px solid #dee2e6;
        }
        
        .badge-reserved {
            background: #f8f9fa;
            color: #495057;
            border-color: #adb5bd;
        }
        
        .badge-contracted {
            background: #f8f9fa;
            color: #495057;
            border-color: #adb5bd;
        }
        
        .badge-paid {
            background: #f8f9fa;
            color: #495057;
            border-color: #adb5bd;
        }
        
        .badge-unpaid {
            background: #f8f9fa;
            color: #495057;
            border-color: #adb5bd;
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
                <h1></i> تقرير الوحدات المحجوزة     </h1>
         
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
                    <div class="stat-number">{{ $total_count }}</div>
                    <div class="stat-label">عدد الوحدات</div>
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
            
            <a href="{{ route('admin.reserved-units.index') }}{{ $queryString }}" 
               class="btn btn-secondary">
                <i class="fas fa-arrow-right"></i> العودة
            </a>
        </div>
        
        <!-- Table -->
        <div class="table-container">
            <div class="table-header">
                <h4><i class="fas fa-table"></i> تفاصيل الوحدات</h4>
            </div>
            
            @if($units->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>رقم العميل</th>
                            <th>رقم الوحدة</th>
                            <th>اسم العميل</th>
                            <th>رقم الهوية</th>
                            <th>رقم الجوال</th>
                            <th>حالة المستفيد</th>
                            <th>النموذج</th>
                            <th>مساحة الوحدة</th>
                            <th>سعر الوحدة</th>
                            @if($date_type == 'contract_date')
                            <th>تاريخ التعاقد</th>
                            @else
                            <th>تاريخ الحجز</th>
                            @endif
                            <th>اسم المندوب</th>
                            <th>حالة الوحدة</th>
                            <th>دفع الرسوم</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($units as $unit)
                        <tr>
                            <td>{{ $unit->client_number }}</td>
                            <td>{{ $unit->unit_number }}</td>
                            <td>{{ $unit->client_name }}</td>
                            <td>{{ $unit->id_number }}</td>
                            <td>{{ $unit->mobile_number }}</td>
                            <td>{{ $unit->beneficiary_status }}</td>
                            <td>{{ $unit->model_name }}</td>
                            <td>{{ $unit->unit_area }} م²</td>
                            <td>{{ $unit->unit_price }}</td>
                            <td>
                                @if($date_type == 'contract_date')
                                    {{ $unit->contract_date }}
                                @else
                                    {{ $unit->reservation_date }}
                                @endif
                            </td>
                            <td>{{ $unit->delegate_name }}</td>
                            <td>
                                @if($unit->reservation_status == 'تم التعاقد')
                                    <span class="badge badge-contracted">{{ $unit->reservation_status }}</span>
                                @else
                                    <span class="badge badge-reserved">{{ $unit->reservation_status }}</span>
                                @endif
                            </td>
                            <td>
                                @if($unit->has_payment)
                                    <span class="badge badge-paid">تم الدفع</span>
                                @else
                                    <span class="badge badge-unpaid">لم يدفع</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $units->appends([
                    'from_date' => $from_date,
                    'to_date' => $to_date,
                    'date_type' => $date_type
                ])->links('pagination::bootstrap-4') }}
            </div>
            
            @else
            <div class="empty-state">
                <i class="fas fa-home"></i>
                <h3 class="mt-3">لا توجد وحدات</h3>
                <p class="lead">
                    @if($date_type == 'contract_date')
                        لم يتم التعاقد على أي وحدات
                    @else
                        لم يتم حجز أي وحدات
                    @endif
                    @if($from_date || $to_date)
                        في الفترة المحددة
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
                  
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    // نفس دالة تصدير PDF
    async function exportToPDF() {
        try {
            const exportBtn = event.target;
            const originalText = exportBtn.innerHTML;
            exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري التصدير...';
            exportBtn.disabled = true;
            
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
                    orientation: 'portrait',
                    unit: 'mm',
                    format: 'a4'
                });
                
                const imgWidth = 190;
                const pageHeight = 280;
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
                
                const fileName = `تقرير_الوحدات_المحجوزة_{{ $project_name }}_من_{{ $from_date ?? 'البداية' }}_إلى_{{ $to_date ?? 'النهاية' }}.pdf`;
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