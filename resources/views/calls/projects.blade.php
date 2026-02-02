@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقارير المكالمات</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            direction: rtl;
        }
        
        .main-container {
            background: white;
            min-height: 100vh;
        }
        
        /* Header centered */
        .report-header {
            background: var(--light-gray);
            color: #495057;
            padding: 20px 30px;
            border-bottom: 2px solid var(--medium-gray);
            position: relative;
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
        
        /* Date Filter Section */
        .date-filter {
            background: white;
            padding: 25px;
            margin: 20px auto;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            max-width: 800px;
        }
        
        .date-filter h3 {
            font-size: 18px;
            color: #495057;
            margin-bottom: 20px;
            font-weight: 600;
            text-align: center;
        }
        
        .date-inputs {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            margin: 20px 0;
        }
        
        .date-input-group {
            text-align: center;
        }
        
        .date-input {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            width: 200px;
            text-align: center;
        }
        
        .date-label {
            display: block;
            margin-bottom: 8px;
            color: #4a5568;
            font-weight: 500;
        }
        
        .filter-btn {
            background: #6c757d;
            color: white;
            border: none;
            padding: 10px 30px;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            margin-top: 10px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .filter-btn:hover {
            background: #5a6268;
        }
        
        /* Projects Grid - متل باقي التقارير */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            padding: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .project-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            text-decoration: none;
            color: #2d3748;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
            text-align: center;
            border: 1px solid var(--medium-gray);
        }
        
        .project-card:hover {
            transform: translateY(-5px);
            text-decoration: none;
            color: #2d3748;
            border-color: var(--primary-color);
        }
        
        .project-name {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .project-subtitle {
            color: #6c757d;
            font-size: 14px;
            margin-top: 5px;
        }
        
        .note {
            background: #fed7d7;
            border: 1px solid #feb2b2;
            border-radius: 6px;
            padding: 15px;
            margin: 30px auto;
            color: #9c4221;
            font-size: 14px;
            text-align: center;
            max-width: 800px;
        }
        
        @media (max-width: 600px) {
            .date-inputs {
                flex-direction: column;
                align-items: center;
            }
            
            .date-input {
                width: 100%;
                max-width: 300px;
            }
            
            .projects-grid {
                grid-template-columns: 1fr;
                padding: 20px;
            }
        }
    </style>
</head>
<body dir="rtl">
    <!-- Header -->
    <div class="report-header">
        <div class="header-content">
            <h1><i class="fas fa-phone-alt"></i> تقارير المكالمات</h1>
            <p>اختر تاريخ ثم اختر المشروع</p>
        </div>
    </div>
    
    <!-- Date Filter -->
    <div class="date-filter">
        
        <div class="date-inputs">
            <div class="date-input-group">
                <span class="date-label">من تاريخ</span>
                <input type="date" 
                       id="from_date" 
                       class="date-input"
                       value="{{ $from_date ?? '' }}">
            </div>
            <div class="date-input-group">
                <span class="date-label">إلى تاريخ</span>
                <input type="date" 
                       id="to_date" 
                       class="date-input"
                       value="{{ $to_date ?? '' }}">
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 20px;">
            <button class="filter-btn" onclick="applyFilter()">
                <i class="fas fa-filter"></i> تطبيق الفلترة
            </button>
        </div>
    </div>
    
    <!-- Projects Grid -->
    <div class="projects-grid" id="projectsContainer">
        @php
            $projects = [
                'azyanaldhahran' => 'أزيان الظهران',
                'azyanalbashaer' => 'أزيان البشائر', 
                'azyanjeddah' => 'أزيان جدة',
                'azyanalfursan' => 'أزيان الفرسان'
            ];
        @endphp
        
        @foreach($projects as $key => $name)
        <a href="#" 
           class="project-card" 
           data-project="{{ $key }}"
           id="project-{{ $key }}">
            <div class="project-name">{{ $name }}</div>
        </a>
        @endforeach
    </div>
    
    <!-- Note -->
    <div class="note">
        <i class="fas fa-info-circle"></i>
        ملاحظة: إذا لم تختر تاريخ، سيتم عرض جميع المكالمات (تراكمي)
    </div>
    
    <script>
        // دالة لتحويل التاريخ من YYYY-MM-DD إلى DD/MM/YYYY
        function formatDateToDDMMYYYY(dateStr) {
            if (!dateStr) return '';
            const [year, month, day] = dateStr.split('-');
            return `${day}/${month}/${year}`;
        }
        
        // دالة لتحويل التاريخ من DD/MM/YYYY إلى YYYY-MM-DD
        function formatDateToYYYYMMDD(dateStr) {
            if (!dateStr) return '';
            const [day, month, year] = dateStr.split('/');
            return `${year}-${month}-${day}`;
        }
        
        function applyFilter() {
            let fromDate = document.getElementById('from_date').value;
            let toDate = document.getElementById('to_date').value;
            
            // تحويل التواريخ إلى DD/MM/YYYY للعرض
            const fromDisplay = fromDate ? formatDateToDDMMYYYY(fromDate) : '';
            const toDisplay = toDate ? formatDateToDDMMYYYY(toDate) : '';
            
            // تحديث روابط جميع المشاريع
            document.querySelectorAll('.project-card').forEach(card => {
                const project = card.getAttribute('data-project');
                let url = `/admin/calls-report/project/${project}`;
                let hasParams = false;
                
                if (fromDate) {
                    url += `?from_date=${fromDate}`;
                    hasParams = true;
                }
                
                if (toDate) {
                    if (hasParams) {
                        url += `&to_date=${toDate}`;
                    } else {
                        url += `?to_date=${toDate}`;
                    }
                }
                
                card.href = url;
            });
            
            // رسالة تأكيد
            if (fromDate || toDate) {
                if (fromDate && toDate) {
                    alert(`تم تطبيق الفلترة للفترة: ${fromDisplay} إلى ${toDisplay}`);
                } else if (fromDate) {
                    alert(`تم تطبيق الفلترة من تاريخ: ${fromDisplay}`);
                } else if (toDate) {
                    alert(`تم تطبيق الفلترة إلى تاريخ: ${toDisplay}`);
                }
            } else {
                alert('لم يتم اختيار تاريخ. سيتم عرض جميع المكالمات (تراكمي).');
            }
        }
        
        // عند التحميل، تحميل التواريخ من URL إذا موجودة
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            let fromDate = urlParams.get('from_date');
            let toDate = urlParams.get('to_date');
            
            // إذا كانت التواريخ بتنسيق DD/MM/YYYY، تحويلها إلى YYYY-MM-DD
            if (fromDate && fromDate.includes('/')) {
                fromDate = formatDateToYYYYMMDD(fromDate);
            }
            
            if (toDate && toDate.includes('/')) {
                toDate = formatDateToYYYYMMDD(toDate);
            }
            
            if (fromDate) {
                document.getElementById('from_date').value = fromDate;
            }
            
            if (toDate) {
                document.getElementById('to_date').value = toDate;
            }
            
            // إذا كان هناك تواريخ، طبق الفلترة مباشرة
            if (fromDate || toDate) {
                setTimeout(() => {
                    applyFilter();
                }, 100);
            }
        });
    </script>
</body>
</html>
@endsection