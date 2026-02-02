@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير العقود الموقعة - {{ $project_name }}</title>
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
        
        /* Bottom Action Buttons */
        .bottom-action-buttons {
            padding: 20px 30px;
            background: var(--light-gray);
            border-top: 1px solid var(--medium-gray);
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 20px;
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
        
        /* Badges */
        .badge {
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            border: 1px solid #dee2e6;
            background: #f8f9fa;
            color: #495057;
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
        
        /* Footer - Simple */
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
        
        /* Responsive */
        @media (max-width: 768px) {
            .top-action-buttons,
            .bottom-action-buttons {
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
        
        /* Print Styles */
        @media print {
            .btn, .top-action-buttons, .bottom-action-buttons {
                display: none !important;
            }
            
            .main-container {
                box-shadow: none !important;
                border: none !important;
            }
            
            body {
                padding: 0 !important;
            }
            
            .report-header {
                border-bottom: 2px solid #333 !important;
            }
            
            .table th {
                background: #f0f0f0 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body dir="rtl">
    <div class="main-container">
        <!-- Header -->
        <div class="report-header">
            <div class="header-content">
                <h1><i class="fas fa-file-contract"></i> تقرير العقود الموقعة</h1>
                @if($from_date || $to_date)
                <p>
                    الفترة: {{ $from_date ?? 'بداية التسجيلات' }} إلى {{ $to_date ?? 'آخر تحديث' }}
                </p>
                @endif
            </div>
        </div>
        
        <!-- Project Logo -->
        <div class="project-logo-section">
            <div class="project-logo-container">
                @php
                    $projectLogos = [
                        'azyanaldhahran' => asset('images/logo1.png'),
                        'azyanalbashaer' => asset('images/logo2.png'),
                        'jeddah' => asset('images/jadah.png'),
                        'azyanalfursan' => asset('images/alfursan.png')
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
                <div class="col-md-4 col-6 text-center">
                    <div class="stat-number">{{ $total_count ?? 0 }}</div>
                    <div class="stat-label">إجمالي العقود</div>
                </div>
                <div class="col-md-4 col-6 text-center">
                    <div class="stat-number">{{ number_format($total_amount ?? 0, 2) }}</div>
                    <div class="stat-label">إجمالي القيمة (ريال)</div>
                </div>
            </div>
        </div>
        
        <!-- Top Action Buttons -->
        <div class="top-action-buttons">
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
            
            <!-- زر التصدير الجديد -->
            <button onclick="exportToPDF()" class="btn btn-pdf">
                <i class="fas fa-file-pdf"></i> تصدير PDF
            </button>
            
            <a href="/admin/contracts/projects{{ $queryString }}" 
               class="btn btn-secondary">
                <i class="fas fa-arrow-right"></i> العودة
            </a>
        </div>
        
        <!-- Table -->
        <div class="table-container">
            <div class="table-header">
                <h4><i class="fas fa-table"></i> تفاصيل العقود الموقعة</h4>
            </div>
            
            @if($units->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <!-- العمود الأول في أقصى اليمين -->
                            <th width="15%" style="text-align: right; padding-right: 15px;">
                                اسم العميل
                            </th>
                            <!-- بيانات العميل -->
                            <th width="10%">رقم الهوية</th>
                            <th width="10%">رقم الجوال</th>
                            <th width="8%">كود الوحدة</th>
                            <th width="10%">سعر الوحدة</th>
                            <th width="15%">اسم المندوب</th>
                            <th width="10%">تاريخ التعاقد</th>
                            <th width="12%">البنك الممول</th>
                            <th width="5%">رقم العقد</th>
                            <th width="5%">#</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($units as $index => $unit)
                        <tr>
                            <!-- اسم العميل في أول عمود (أقصى اليمين) -->
                            <td class="client-name" style="text-align: right; padding-right: 15px;">
                                <strong>{{ $unit->lead_name ?? 'غير معروف' }}</strong>
                                @if($unit->lead_id)
                                <div class="mt-1">
                                    
                                </div>
                                @endif
                            </td>
                            
                            <!-- بيانات العميل -->
                            <td>
                                @if($unit->id_number)
                                <span class="badge">{{ $unit->id_number }}</span>
                                @else
                                <span class="badge">غير محدد</span>
                                @endif
                            </td>
                            
                            <td>
                                @if($unit->phonenumber)
                                <div>
                                    {{ $unit->phonenumber }}
                                </div>
                                @else
                                <span class="badge">غير محدد</span>
                                @endif
                            </td>
                            
                            <td>
                                @if($unit->description)
                                <span class="badge">{{ $unit->description }}</span>
                                @else
                                <span class="badge">غير محدد</span>
                                @endif
                            </td>
                            
                            <td>
                                @if($unit->rate)
                                <span class="badge">
                                    {{ number_format($unit->rate, 2) }} ريال
                                </span>
                                @else
                                <span class="badge">غير محدد</span>
                                @endif
                            </td>
                            
                            <td>
                                @if($unit->staff_full_name_ar)
                                <div class="d-flex flex-column align-items-center">
                                    <div>
                                        {{ $unit->staff_full_name_ar }}
                                    </div>
                                    @if($unit->staff_id)
                                    <div class="mt-1">
                                      
                                    </div>
                                    @endif
                                </div>
                                @else
                                <span class="badge">غير محدد</span>
                                @endif
                            </td>
                            
                            <td>
                                @if($unit->contracted_date)
                                <div>
                                    {{ $unit->contracted_date_formatted ?? $unit->contracted_date }}
                                </div>
                                @else
                                <span class="badge">غير محدد</span>
                                @endif
                            </td>
                            
                            <td>
                                @if($unit->bank_name)
                                <span class="badge">
                                    {{ $unit->bank_name }}
                                </span>
                                @else
                                <span class="badge">غير محدد</span>
                                @endif
                            </td>
                            
                            <td>
                                @if($unit->item_id)
                                <span class="badge">{{ $unit->item_id }}</span>
                                @else
                                <span class="badge">غير محدد</span>
                                @endif
                            </td>
                            
                            <td>
                                <span class="badge">{{ $index + 1 }}</span>
                            </td>
                        </tr>
                        @endforeach
                        
                        <!-- الإجماليات -->
                        <tr class="total-row">
                            <td colspan="4" style="text-align: left; padding-left: 15px;">
                                <strong>الإجمالي</strong>
                            </td>
                            <td class="text-center">
                                <strong>{{ number_format($total_amount, 2) }} ريال</strong>
                            </td>
                            <td colspan="4" class="text-center">
                                <strong>{{ $total_count }} عقد</strong>
                            </td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            @else
            <div class="empty-state">
                <i class="fas fa-file-contract"></i>
                <h3 class="mt-3">لا توجد عقود موقعة</h3>
                <p class="lead">
                    @if($from_date || $to_date)
                        لم يتم تسجيل أي عقود في الفترة المحددة
                    @else
                        لم يتم تسجيل أي عقود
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
                    <p><i class="fas fa-building"></i> المشروع: {{ $project_name }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    // تصدير إلى PDF - إصدار مبسط يعمل مباشرة
    function exportToPDF() {
        try {
            const exportBtn = event.target;
            const originalText = exportBtn.innerHTML;
            exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري التصدير...';
            exportBtn.disabled = true;
            
            // تحقق من تحميل المكتبات
            if (typeof html2canvas === 'undefined' || typeof window.jspdf === 'undefined') {
                showToast('خطأ', 'المكتبات المطلوبة غير محملة', 'error');
                exportBtn.innerHTML = originalText;
                exportBtn.disabled = false;
                return;
            }
            
            const element = document.querySelector('.main-container');
            
            html2canvas(element, {
                scale: 2,
                useCORS: true,
                logging: true,
                backgroundColor: '#ffffff',
                allowTaint: true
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
                    position = heightLeft - imgHeight + 10;
                    pdf.addPage();
                    pdf.addImage(imgData, 'PNG', 10, position, imgWidth, imgHeight);
                    heightLeft -= pageHeight;
                }
                
                const fileName = `تقرير_العقود_الموقعة_${new Date().toISOString().slice(0,10)}.pdf`;
                pdf.save(fileName);
                
                exportBtn.innerHTML = originalText;
                exportBtn.disabled = false;
                
                showToast('نجاح', 'تم تصدير التقرير بنجاح!', 'success');
            }).catch(error => {
                console.error('Error in html2canvas:', error);
                exportBtn.innerHTML = originalText;
                exportBtn.disabled = false;
                showToast('خطأ', 'حدث خطأ أثناء تصدير التقرير: ' + error.message, 'error');
            });
            
        } catch (error) {
            console.error('Error exporting PDF:', error);
            const exportBtn = event.target;
            exportBtn.innerHTML = '<i class="fas fa-file-pdf"></i> تصدير PDF';
            exportBtn.disabled = false;
            showToast('خطأ', 'حدث خطأ غير متوقع: ' + error.message, 'error');
        }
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
            direction: rtl;
        `;
        
        toast.innerHTML = `
            <strong>${title}</strong><br>
            ${message}
        `;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.style.animation = 'slideOutRight 0.3s ease-out';
            setTimeout(() => {
                if (toast.parentNode) {
                    document.body.removeChild(toast);
                }
            }, 300);
        }, 3000);
    }
    
    // إضافة أنيميشن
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