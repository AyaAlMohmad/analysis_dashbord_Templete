<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير PDF - {{ $project_name }}</title>
    <style>
        @font-face {
            font-family: 'Cairo';
            src: url('{{ storage_path('fonts/Cairo-Regular.ttf') }}') format('truetype');
        }
        
        body {
            font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            direction: rtl;
            margin: 0;
            padding: 20px;
            color: #333;
            line-height: 1.6;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #2c5aa0;
            padding-bottom: 15px;
        }
        
        .header h1 {
            color: #2c5aa0;
            margin-bottom: 10px;
            font-size: 24px;
        }
        
        .header p {
            margin: 5px 0;
            font-size: 14px;
        }
        
        .info-section {
            background: #f8f9fa;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }
        
        .info-section .stats {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 20px;
            font-weight: bold;
            color: #2c5aa0;
        }
        
        .stat-label {
            font-size: 12px;
            color: #666;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 10px;
        }
        
        th {
            background-color: #2c5aa0;
            color: white;
            padding: 8px;
            text-align: center;
            border: 1px solid #1a3a6d;
            font-weight: bold;
        }
        
        td {
            padding: 6px;
            text-align: center;
            border: 1px solid #dee2e6;
            word-wrap: break-word;
        }
        
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
            display: inline-block;
        }
        
        .badge-reserved {
            background: #28a745;
            color: white;
        }
        
        .badge-contracted {
            background: #ffc107;
            color: #000;
        }
        
        .badge-paid {
            background: #17a2b8;
            color: white;
        }
        
        .badge-unpaid {
            background: #6c757d;
            color: white;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 11px;
            color: #666;
            border-top: 1px solid #dee2e6;
            padding-top: 10px;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        /* طباعة */
        @media print {
            body {
                padding: 10px;
            }
            
            .header {
                margin-bottom: 20px;
            }
            
            table {
                font-size: 9px;
            }
            
            th, td {
                padding: 5px;
            }
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <div class="header">
        <h1>{{ $project_name }}</h1>
        <p>تقرير الوحدات المحجوزة</p>
        <p>الفترة: {{ $from_date }} إلى {{ $to_date }}</p>
        <p>حسب: {{ $date_type == 'contract_date' ? 'تاريخ التعاقد' : 'تاريخ الحجز' }}</p>
        <p>تاريخ التقرير: {{ date('Y-m-d H:i:s') }}</p>
    </div>
    
    <!-- Statistics Section -->
    <div class="info-section">
        <div class="stats">
            <div class="stat-item">
                <div class="stat-number">{{ $total_count }}</div>
                <div class="stat-label">عدد الوحدات</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $reserved_count }}</div>
                <div class="stat-label">محجوزة</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $contracted_count }}</div>
                <div class="stat-label">تم التعاقد</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ number_format($total_value) }}</div>
                <div class="stat-label">قيمة إجمالية (ر.س)</div>
            </div>
        </div>
    </div>
    
    <!-- Units Table -->
    @if(count($units) > 0)
    <table>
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
                <th>{{ $date_type == 'contract_date' ? 'تاريخ التعاقد' : 'تاريخ الحجز' }}</th>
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
                    <span class="badge {{ $unit->reservation_status == 'تم التعاقد' ? 'badge-contracted' : 'badge-reserved' }}">
                        {{ $unit->reservation_status }}
                    </span>
                </td>
                <td>
                    <span class="badge {{ $unit->has_payment ? 'badge-paid' : 'badge-unpaid' }}">
                        {{ $unit->has_payment ? 'تم الدفع' : 'لم يدفع' }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <!-- Total Units -->
    <div style="margin-top: 20px; text-align: left; font-size: 12px;">
        <p><strong>إجمالي عدد السجلات:</strong> {{ count($units) }}</p>
    </div>
    
    @else
    <!-- Empty State -->
    <div style="text-align: center; padding: 40px; background: #f8f9fa; border-radius: 5px; margin-top: 20px;">
        <h3 style="color: #666;">لا توجد وحدات</h3>
        <p style="color: #888;">
            @if($date_type == 'contract_date')
                لم يتم التعاقد على أي وحدات في الفترة من 
            @else
                لم يتم حجز أي وحدات في الفترة من 
            @endif
            {{ $from_date }} إلى {{ $to_date }}
        </p>
    </div>
    @endif
    
    <!-- Footer -->
    <div class="footer">
        <p>تم إنشاء التقرير تلقائياً بواسطة النظام</p>
        <p>الصفحة: 1 | تاريخ الطباعة: {{ date('Y-m-d H:i:s') }}</p>
        <p>© {{ date('Y') }} - جميع الحقوق محفوظة</p>
    </div>
</body>
</html>