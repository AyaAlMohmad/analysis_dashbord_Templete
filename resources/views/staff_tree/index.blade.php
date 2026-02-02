@extends('layouts.app')
@section('content')
    <style>
        :root{
            --bg: #f6f5f3;
            --card: #ffffff;
            --accent: #8b5a3b;
            --muted: #6b6b6b;
            --primary: #2980b9;
            --green: #27ae60;
            --shadow: 0 6px 18px rgba(0,0,0,0.08);
            --radius: 12px;
        }

        *{box-sizing:border-box;margin:0;padding:0;font-family: "Arial",sans-serif}
        body{background:var(--bg);padding:20px;color:#222}
        #report-content{max-width:1200px;margin:0 auto}

        .page {
            background: var(--card);
            padding: 28px;
            border-radius: 14px;
            box-shadow: var(--shadow);
            margin-bottom: 20px;
        }

        .brand-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;direction:rtl}
        .brand-row img{height:48px;opacity:0.95}

        /* ---- شجرة المنظمة ---- */
        .org-wrapper{
            direction: rtl;
            display:flex;
            justify-content:center;
            padding: 24px 12px;
        }

        .org-tree {
            width: 100%;
            max-width: 980px;
            margin: 0 auto;
            position: relative;
        }

        /* مستوى المدير */
        .manager-level{
            display:flex;
            justify-content:center;
            align-items:center;
            margin-bottom:18px;
            position:relative;
        }

        .manager-card{
            display:flex;
            gap:14px;
            align-items:center;
            background:linear-gradient(135deg,#2e86c1,#2874a6);
            color:white;
            padding:14px 18px;
            border-radius: 14px;
            box-shadow: 0 8px 20px rgba(41,128,185,0.15);
            min-width: 340px;
        }

        .manager-avatar{
            width:64px;height:64px;border-radius:999px;
            background:rgba(255,255,255,0.15);
            display:flex;align-items:center;justify-content:center;
            font-weight:700;font-size:20px;
            border:3px solid rgba(255,255,255,0.12);
        }

        .manager-info{ text-align:right }
        .manager-title{ font-size:13px; opacity:0.9 }
        .manager-name{ font-size:18px; font-weight:700; margin-top:2px }

        /* الخط العمودي تحت المدير */
        .connector-down{
            width:2px;
            height:28px;
            background:linear-gradient(180deg, rgba(52,152,219,1), rgba(52,152,219,0.6));
            margin:10px auto 0;
            border-radius:2px;
        }

        /* مستوى الخدمات والموظفين المباشرين */
        .service-block{
            text-align:center;
            margin:18px 0;
        }
        .service-title{
            display:inline-block;
            background:var(--card);
            padding:10px 18px;
            border-radius:999px;
            font-weight:700;
            color:var(--muted);
            box-shadow: 0 6px 18px rgba(0,0,0,0.04);
        }

        .direct-employees{
            display:flex;
            justify-content:center;
            gap:12px;
            margin-top:12px;
            flex-wrap:wrap;
        }

        .emp-pill{
            background:var(--card);
            padding:10px 12px;
            border-radius:10px;
            box-shadow: 0 6px 14px rgba(0,0,0,0.04);
            min-width:120px;text-align:center;font-size:13px;
            position: relative;
        }

        /* شبكة المناصب */
        .positions-grid{
            display:grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap:16px;
            margin-top:26px;
        }

        .position-card{
            background:var(--card);
            border-radius:12px;
            padding:12px;
            box-shadow: var(--shadow);
            position:relative;
            overflow:hidden;
            transition:transform .18s ease, box-shadow .18s ease;
        }

        .position-card:hover{ transform: translateY(-6px); box-shadow:0 18px 36px rgba(0,0,0,0.09) }

        .position-head{
            background: linear-gradient(135deg, rgba(139,90,59,0.95), rgba(121,77,48,0.95));
            color:white;padding:10px;border-radius:10px;font-weight:800;text-align:center;font-size:14px;margin-bottom:10px;
        }

        .position-body{
            max-height:240px;overflow:auto;padding:6px;
        }

        .employee-item{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:8px 10px;border-radius:8px;margin-bottom:8px;
            background:linear-gradient(180deg,#fafafa,#fff);
            border-left:4px solid transparent;
            font-size:13px;
            position: relative;
        }

        .employee-item .name{color:#222;font-weight:600}
        .employee-item .meta{color:var(--muted);font-size:12px}

        .employee-item.vacant{ background: linear-gradient(180deg,#fff8e1,#fff3cd); border-left-color:#ffc107; color:#775500 }
        .employee-item.not-started{ background: linear-gradient(180deg,#fff0f0,#fdecea); border_left-color:#e53935; color:#7a1f1f }

        /* الأقسام والعدد */
        .departments-panel{
            margin-top:22px;
            padding:14px;background:linear-gradient(180deg,#f6fffa,#fff);
            border-radius:12px;box-shadow:0 8px 20px rgba(39,174,96,0.06)
        }

        .departments-list{ display:flex;flex-wrap:wrap;gap:10px;justify-content:center }
        .department-pill{ background:white;padding:8px 12px;border-radius:999px;border:1px solid #e9ecef;font-weight:700;color:#2e7d32;font-size:13px }

        .count-box{
            display:inline-block;margin-top:12px;padding:10px 16px;border-radius:999px;
            background:linear-gradient(135deg,#9b59b6,#8e44ad);color:white;font-weight:800;box-shadow:0 8px 20px rgba(142,68,173,0.14)
        }

        /* أزرار التحكم */
        .admin-controls {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: var(--shadow);
        }

        .control-buttons {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 15px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-success {
            background: var(--green);
            color: white;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        /* أزرار التعديل على الموظفين */
        .employee-actions {
            display: flex;
            gap: 8px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .employee-item:hover .employee-actions {
            opacity: 1;
        }

        .action-btn {
            padding: 4px 8px;
            border: none;
            border-radius: 4px;
            font-size: 11px;
            cursor: pointer;
            text-decoration: none;
        }

        .edit-btn {
            background: var(--primary);
            color: white;
        }

        .delete-btn {
            background: #e74c3c;
            color: white;
        }

        /* تجاوب */
        @media (max-width:920px){
            .manager-card{min-width:260px}
            .positions-grid{grid-template-columns:repeat(1,1fr)}
            .positions-grid::before{ display:none }
            .control-buttons{ flex-direction: column; }
        }

        /* طباعة */
        @media print{
            body *{visibility:hidden}
            #report-content, #report-content *{visibility:visible}
            #report-content{position:relative;left:0,top:0;width:100%}
            .admin-controls, .employee-actions { display: none !important; }
        }

        /* تحسينات التمرير الداخلي */
        .position-body::-webkit-scrollbar{height:8px;width:8px}
        .position-body::-webkit-scrollbar-thumb{background:rgba(0,0,0,0.08);border-radius:99px}

        /* رسائل التنبيه */
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid;
        }

        .alert-success {
            background: #d4edda;
            border-color: #28a745;
            color: #155724;
        }

        .alert-error {
            background: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }
    </style>

    <div id="report-content" class="page">
        <div class="brand-row">
            <div style="display:flex;gap:14px;align-items:center">
                <img src="{{ asset('build/logo6.png') }}" alt="Tatwir Logo">
                <div style="text-align:right">
                    <div style="font-weight:800;color:var(--accent);font-size:18px">لوحة شجرة الموظفين</div>
                    <div style="font-size:13px;color:var(--muted)">عرض منظم وواضح لكل مشروع</div>
                </div>
            </div>

            <div style="display:flex;gap:12px;align-items:center">
                <img src="{{ asset('images/kayan.png') }}" alt="Kayan" style="height:36px">
                <div style="display:flex;gap:10px">
                    <img src="{{ asset('images/logo4.png') }}" alt="" style="height:36px;opacity:0.9">
                    <img src="{{ asset('images/logo3.png') }}" alt="" style="height:36px;opacity:0.9">
                </div>
            </div>
        </div>

        {{-- رسائل التنبيه --}}
        @if(session('success'))
            <div class="alert alert-success">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                ❌ {{ session('error') }}
            </div>
        @endif

        {{-- أزرار التحكم باستخدام $userPermissions --}}
        @if (auth()->user()->userCan('view_staff_tree'))
        <div class="admin-controls">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="margin: 0; color: white;">
                        @if($userPermissions['can_create'])
                            لوحة تحكم المشرف
                        @else
                            عرض شجرة الموظفين
                        @endif
                    </h3>
                    <p style="margin: 5px 0 0 0; opacity: 0.9; font-size: 14px;">
                        @if($userPermissions['can_create'])
                            إدارة شجرة الموظفين
                        @else
                            صلاحية مشاهدة فقط
                        @endif
                    </p>
                </div>
                
                <div class="control-buttons">
                    @if($userPermissions['can_create'])
                    <a href="{{ route('admin.staff-tree.create') }}" class="btn btn-success">
                        <span>➕</span> إضافة موظف جديد
                    </a>
                    @endif
                    
                    <a href="{{ route('admin.staff-tree.index') }}" class="btn btn-primary">
                        <span>🔄</span> تحديث البيانات
                    </a>
                </div>
            </div>
        </div>
        @endif

        @php
            $projects = [
                'albashaer' => [
                    'name' => 'مشروع البشائر',
                    'logo' => 'images/logo5.png',
                    'data' => $albashaerStaffTree['data'] ?? [],
                    'status' => $albashaerStaffTree['status'] ?? false
                ],
                'dhahran' => [
                    'name' => 'مشروع الظهران',
                    'logo' => 'images/logo6.png',
                    'data' => $dhahranStaffTree['data'] ?? [],
                    'status' => $dhahranStaffTree['status'] ?? false
                ],
                'jeddah' => [
                    'name' => 'مشروع جدة',
                    'logo' => 'images/jadah.png',
                    'data' => $jeddahStaffTree['data'] ?? [],
                    'status' => $jeddahStaffTree['status'] ?? false
                ],
                'alfursan' => [
                    'name' => 'مشروع الفرسان',
                    'logo' => 'images/alfursan.png',
                    'data' => $alfursanStaffTree['data'] ?? [],
                    'status' => $alfursanStaffTree['status'] ?? false
                ]
            ];
        @endphp

        @foreach($projects as $projectKey => $project)
        <div class="page" style="margin-bottom:28px">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;direction:rtl">
                <div style="display:flex;align-items:center;gap:12px">
                    <img src="{{ asset($project['logo']) }}" alt="{{ $project['name'] }}" style="height:44px;border-radius:8px">
                    <div style="text-align:right">
                        <div style="font-weight:900;font-size:16px;color:var(--accent)">{{ $project['name'] }}</div>
                        <div style="font-size:12px;color:var(--muted)">نظرة عامة على هيكل الفريق</div>
                    </div>
                </div>
                <div style="font-size:13px;color:var(--muted)">{{ now()->format('d-m-Y') }}</div>
            </div>

            <div class="org-wrapper">
                <div class="org-tree">
                    @if(!$project['status'] || empty($project['data']))
                        <div style="padding:40px;text-align:center">
                            <div style="display:inline-block;background:#fff0f0;border:1px solid #f5c6cb;padding:12px 18px;border-radius:10px;color:#9b2b2b">
                                لا توجد بيانات متاحة لشجرة الموظفين
                            </div>
                        </div>
                    @else
                        {{-- المدير --}}
                        @if(!empty($project['data']['manager']))
                        <div class="manager-level">
                            <div style="text-align:center">
                                <div class="manager-card">
                                    <div class="manager-avatar">
                                        {{ \Illuminate\Support\Str::upper(collect(explode(' ', $project['data']['manager']))->map(function($p){return mb_substr($p,0,1); })->take(2)->implode('')) }}
                                    </div>
                                    <div class="manager-info">
                                        <div class="manager-title">{{ $project['data']['manager_title'] ?? 'المدير' }}</div>
                                        <div class="manager-name">{{ $project['data']['manager'] }}</div>
                                    </div>
                                </div>

                                <div class="connector-down"></div>
                            </div>
                        </div>
                        @endif

                        {{-- خدمة / عنوان --}}
                        @if(!empty($project['data']['service_title']))
                        <div class="service-block">
                            <div class="service-title">{{ $project['data']['service_title'] }}</div>

                            @if(!empty($project['data']['employees']))
                            <div class="direct-employees" style="margin-top:12px">
                                @foreach($project['data']['employees'] as $employee)
                                    <div class="emp-pill">
                                        {{ $employee }}
                                        
                                        {{-- أزرار التعديل والحذف باستخدام $userPermissions --}}
                                        @if($userPermissions['can_edit'] || $userPermissions['can_delete'])
                                        <div class="employee-actions">
                                            @if($userPermissions['can_edit'])
                                            <a href="{{ route('admin.staff-tree.edit', $employee['id'] ?? 0) }}" 
                                               class="action-btn edit-btn">تعديل</a>
                                            @endif
                                            
                                            @if($userPermissions['can_delete'])
                                            <form action="{{ route('admin.staff-tree.destroy', $employee['id'] ?? 0) }}" 
                                                  method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-btn delete-btn"
                                                        onclick="return confirm('هل أنت متأكد من حذف {{ $employee }}؟')">
                                                    حذف
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            @endif
                        </div>
                        @endif

                        {{-- المناصب --}}
                        @if(!empty($project['data']['positions']))
                        <div class="positions-grid" style="position:relative;margin-top:8px">
                            @foreach($project['data']['positions'] as $position => $employees)
                            <div class="position-card">
                                <div class="position-head">{{ $position }}</div>
                                <div class="position-body">
                                   @foreach($employees as $employee)
@php
    $cls = '';
    $employeeName = is_array($employee) ? ($employee['name'] ?? '') : $employee;
    $employeeId = is_array($employee) ? ($employee['id'] ?? 0) : 0;
    if(strpos($employeeName, 'شاغر') !== false) $cls = 'vacant';
    if(strpos($employeeName, 'لم تتم المباشرة') !== false) $cls = 'not-started';
@endphp
<div class="employee-item {{ $cls }}">
    <div class="name">{{ $employeeName }}</div>
    <div class="meta" style="display: flex; align-items: center; gap: 8px;">
        @if($cls=='vacant') شاغر @elseif($cls=='not-started') لم تتم المباشرة @else موظف @endif
        
        {{-- أزرار التعديل والحذف باستخدام $userPermissions --}}
        @if($userPermissions['can_edit'] || $userPermissions['can_delete'])
        <div class="employee-actions">
            @if($userPermissions['can_edit'])
            <a href="{{ route('admin.staff-tree.edit', $employeeId) }}" 
               class="action-btn edit-btn">تعديل</a>
            @endif
            
            @if($userPermissions['can_delete'])
            <form action="{{ route('admin.staff-tree.destroy', $employeeId) }}" 
                  method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="action-btn delete-btn"
                        onclick="return confirm('هل أنت متأكد من الحذف؟')">
                    حذف
                </button>
            </form>
            @endif
        </div>
        @endif
    </div>
</div>
@endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif

                        {{-- الأقسام والعدد --}}
                        <div class="departments-panel">
                            @if(!empty($project['data']['departments']))
                            <div class="departments-list">
                                @foreach($project['data']['departments'] as $department)
                                <div class="department-pill">{{ $department }}</div>
                                @endforeach
                            </div>
                            @endif

                            <div style="text-align:center">
                                <div class="count-box">عدد الموظفين : {{ $project['data']['total_employees'] ?? 0 }}</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:18px;direction:rtl">
                <div style="display:flex;gap:10px;align-items:center">
                    <img src="{{ asset('build/logo.png') }}" alt="Tatwir" style="height:36px">
                    <div style="font-size:12px;color:var(--muted)">توليد تلقائي لشجرة الموظفين</div>
                </div>
                <div style="font-size:12px;color:var(--muted)">صفحة المشروع</div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- رسالة إذا ما كان عند المستخدم صلاحية --}}
    @if (!auth()->user()->userCan('view_staff_tree'))
    <div style="text-align: center; padding: 50px;">
        <div style="background: #fff3cd; border: 1px solid #ffeaa7; padding: 20px; border-radius: 10px; display: inline-block;">
            <h3 style="color: #856404; margin-bottom: 10px;">⛔ صلاحية مرفوضة</h3>
            <p style="color: #856404;">ليس لديك صلاحية لعرض شجرة الموظفين</p>
        </div>
    </div>
    @endif
@endsection