<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="Stack admin is super flexible, powerful, clean &amp; modern responsive bootstrap 4 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, stack admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="PIXINVENT">

    <title>Azyan</title>
    <link rel="icon" href="{{ asset('build/Tatwir-Favicon-1.png') }}" type="image/png">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <!-- BEGIN VENDOR CSS-->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/vendors.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/forms/icheck/icheck.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/forms/icheck/custom.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/charts/morris.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/extensions/unslider.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/weather-icons/climacons.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/fonts/font-awesome/css/font-awesome.min.css') }}">
    <!-- END VENDOR CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/tables/datatable/datatables.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/tables/datatable/select.dataTables.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/tables/extensions/keyTable.dataTables.min.css')}}">

    <!-- BEGIN STACK CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/app.css') }}">
    <!-- END STACK CSS-->
    <!-- BEGIN Page Level CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/core/menu/menu-types/vertical-menu.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/core/colors/palette-climacon.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/core/colors/palette-gradient.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/fonts/simple-line-icons/style.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/fonts/meteocons/style.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/pages/users.css') }}">
    <!-- END Page Level CSS-->
    <!-- BEGIN Custom CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
    <!-- END Custom CSS-->
    
    <!-- DARK MODE CSS - نفس اللون لكل شي -->
    <style>
      /* ========== DARK MODE COMPLETE FIX ========== */
body.dark-mode {
    /* خلفية أساسية */
    background-color: #121212 !important;
    color: #ffffff !important;
}

/* === 1. العناصر المذكورة في الصورة === */

/* Dropdown menus */
body.dark-mode .dropdown-menu,
body.dark-mode .dropdown-item {
    background-color: #1e1e1e !important;
    color: #ffffff !important;
    border-color: #333 !important;
}

body.dark-mode .dropdown-item:hover {
    background-color: #2d2d2d !important;
}

/* Select2 dropdowns */
body.dark-mode .select2-dropdown {
    background-color: #1e1e1e !important;
    border-color: #333 !important;
}

body.dark-mode .select2-results__option {
    background-color: #1e1e1e !important;
    color: #ffffff !important;
}

body.dark-mode .select2-results__option--highlighted {
    background-color: #2d2d2d !important;
}

/* Labels */
body.dark-mode label,
body.dark-mode .form-label,
body.dark-mode .control-label {
    color: #ffffff !important;
}

/* Badges */
body.dark-mode .badge,
body.dark-mode .tag {
    background-color: #333 !important;
    color: #ffffff !important;
}

/* Breadcrumbs */
body.dark-mode .breadcrumb {
    background-color: #1e1e1e !important;
}

body.dark-mode .breadcrumb-item.active {
    color: #bbbbbb !important;
}

/* Alerts */
body.dark-mode .alert {
    background-color: #1e1e1e !important;
    border-color: #333 !important;
    color: #ffffff !important;
}

/* Modals */
body.dark-mode .modal-header,
body.dark-mode .modal-footer {
    background-color: #1e1e1e !important;
    border-color: #333 !important;
}

/* Tabs */
body.dark-mode .nav-tabs {
    border-bottom-color: #333 !important;
}

body.dark-mode .nav-tabs .nav-link {
    background-color: #1e1e1e !important;
    border-color: #333 !important;
    color: #ffffff !important;
}

body.dark-mode .nav-tabs .nav-link.active {
    background-color: #2d2d2d !important;
    border-color: #333 #333 #2d2d2d !important;
}

/* === 2. عناصر أخرى محتملة === */

/* Tooltips */
body.dark-mode .tooltip .tooltip-inner {
    background-color: #333 !important;
    color: #ffffff !important;
}

/* Popovers */
body.dark-mode .popover {
    background-color: #1e1e1e !important;
    border-color: #333 !important;
    color: #ffffff !important;
}

body.dark-mode .popover-header {
    background-color: #2d2d2d !important;
    border-bottom-color: #333 !important;
}

/* Pagination */
body.dark-mode .page-item.disabled .page-link {
    background-color: #1e1e1e !important;
    color: #666 !important;
}

/* Progress bars */
body.dark-mode .progress {
    background-color: #2d2d2d !important;
}

/* List groups */
body.dark-mode .list-group-item {
    background-color: #1e1e1e !important;
    border-color: #333 !important;
    color: #ffffff !important;
}

/* Code blocks */
body.dark-mode code,
body.dark-mode pre {
    background-color: #2d2d2d !important;
    color: #ffffff !important;
}

/* === 3. العناصر الديناميكية === */

/* DataTables */
body.dark-mode .dataTables_wrapper .dataTables_length,
body.dark-mode .dataTables_wrapper .dataTables_filter,
body.dark-mode .dataTables_wrapper .dataTables_info,
body.dark-mode .dataTables_wrapper .dataTables_paginate {
    color: #ffffff !important;
}

body.dark-mode .dataTables_wrapper .dataTables_paginate .paginate_button {
    background-color: #1e1e1e !important;
    color: #ffffff !important;
    border-color: #333 !important;
}

body.dark-mode .dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background-color: #2d2d2d !important;
}

/* === 4. عناصر خاصة بالقالب === */

/* Stack Admin specific */
body.dark-mode .card .card-header {
    background-color: #1e1e1e !important;
    border-bottom-color: #333 !important;
}

body.dark-mode .card .card-footer {
    background-color: #1e1e1e !important;
    border-top-color: #333 !important;
}

body.dark-mode .table thead th {
    background-color: #1e1e1e !important;
}

body.dark-mode .btn-outline-light {
    color: #ffffff !important;
    border-color: #666 !important;
}

body.dark-mode .btn-outline-light:hover {
    background-color: #333 !important;
}

/* Icons */
body.dark-mode .ft-menu,
body.dark-mode .ft-maximize,
body.dark-mode .ft-user,
body.dark-mode .ft-power,
body.dark-mode .ficon {
    color: #ffffff !important;
}

/* Flag icons */
body.dark-mode .flag-icon {
    filter: brightness(0.8) !important;
}


/* === 5. حل شامل باستخدام !important قوي === */

/* حل قوي لكل النصوص المتبقية */
body.dark-mode *:not(button):not(input):not(textarea):not(select):not(option) {
    color: #ffffff !important;
}

/* استثناءات */
body.dark-mode input::placeholder,
body.dark-mode textarea::placeholder {
    color: #888 !important;
}

/* خلفيات العناصر */
body.dark-mode *:not(.dark-mode-exclude) {
    background-color: #121212 !important;
}

/* استثناءات للخلفيات */
body.dark-mode .card,
body.dark-mode .modal-content,
body.dark-mode .dropdown-menu,
body.dark-mode table,
body.dark-mode .list-group-item,
body.dark-mode .nav-tabs .nav-link,
body.dark-mode .page-link {
    background-color: #1e1e1e !important;
}

body.dark-mode .card-header,
body.dark-mode .modal-header,
body.dark-mode .table thead th {
    background-color: #2d2d2d !important;
}

/* === 6. Debug helper === */
.dark-mode-debug * {
    outline: 1px solid red !important;
}

/* ========== REMOVE ALL WHITE GLOW EFFECTS ========== */

/* 1. إزالة كل box-shadows البيضاء */
body.dark-mode * {
    box-shadow: none !important;
}

/* 2. إزالة text-shadows */
body.dark-mode * {
    text-shadow: none !important;
}

/* 3. إزالة outlines بيضاء */
body.dark-mode *:focus {
    outline: 2px solid #bb86fc !important; /* استبدال بالبنفسجي */
    outline-offset: 2px;
}

/* 4. إزالة gradients فاتحة */
body.dark-mode * {
    background-image: none !important;
    background: var(--bg-color, #121212) !important;
}

/* 5. إزالة borders فاتحة */
body.dark-mode * {
    border-color: #333 !important;
}

/* 6. خاص للكروت */
body.dark-mode .card {
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3) !important;
    border: 1px solid #333 !important;
}

/* 7. خاص للأزرار */
body.dark-mode .btn {
    box-shadow: none !important;
}

body.dark-mode .btn-primary {
    box-shadow: 0 2px 5px rgba(187, 134, 252, 0.3) !important;
}

/* 8. إزالة glow من الصور */
body.dark-mode img {
    filter: drop-shadow(0 0 0 transparent) !important;
}

/* 9. إزالة glow من النصوص */
body.dark-mode h1,
body.dark-mode h2,
body.dark-mode h3,
body.dark-mode h4,
body.dark-mode h5,
body.dark-mode h6 {
    text-shadow: none !important;
}
/* ========== REMOVE OUTLINE FROM DARK MODE BUTTON ========== */

/* 1. إزالة outline كامل */
#darkModeToggle:focus,
#darkModeToggle:active {
    outline: none !important;
    box-shadow: none !important;
}

/* 2. إزالة border */
#darkModeToggle {
    border: none !important;
}

/* 3. إزالة أي تأثيرات focus */
#darkModeToggle:focus-visible {
    outline: none !important;
}

/* 4. إذا كان فيه class آخر */
.dark-mode-toggle:focus,
.theme-toggle:focus {
    outline: none !important;
    box-shadow: none !important;
}

/* 5. إزالة من كل الأزرار المشابهة */
.navbar-nav .nav-link:focus {
    outline: none !important;
    box-shadow: none !important;
}

/* 6. لكن نضيف تأثير hover بدل focus */
#darkModeToggle:hover {
    background-color: rgba(255, 255, 255, 0.1) !important;
    transform: scale(1.05);
    transition: all 0.3s ease;
}
/* ========== REMOVE ALL BORDERS/LINES FROM NAVBAR & SIDEBAR ========== */

/* 1. إزالة كل borders من النافبار */
body.dark-mode .header-navbar.navbar-border {
    border: none !important;
    border-bottom: none !important;
}

/* 2. إزالة borders من عناصر النافبار */
body.dark-mode .header-navbar .nav-link {
    border: none !important;
    outline: none !important;
}

/* 3. إزالة borders من dropdowns في النافبار */
body.dark-mode .header-navbar .dropdown-menu {
    border: 1px solid #333 !important; /* خط داكن بدل الفاتح */
}

/* 4. إزالة borders من أزرار النافبار */
body.dark-mode .header-navbar .btn {
    border: none !important;
}

/* 5. إزالة كل borders من السايدبار */
body.dark-mode .main-menu.menu-light {
    border: none !important;
    border-right: none !important;
}

/* 6. إزالة borders من عناصر السايدبار */
body.dark-mode .main-menu .navigation li a {
    border: none !important;
    border-bottom: none !important;
    outline: none !important;
}

/* 7. إزالة الخط البنفسجي من العناصر النشطة في السايدبار */
body.dark-mode .main-menu .navigation li.active > a {
    border-left: none !important;
    border-right: none !important;
    border-top: none !important;
    border-bottom: none !important;
}

/* 8. إزالة borders من القوائم الفرعية */
body.dark-mode .main-menu .navigation li ul.menu-content {
    border: none !important;
    border-left: none !important;
}

/* 9. إزالة outline من كل العناصر عند focus */
body.dark-mode *:focus {
    outline: none !important;
    box-shadow: none !important;
}

/* 10. إزالة أي borders فاتحة */
body.dark-mode * {
    border-color: #333 !important; /* تغيير كل الحدود للون داكن */
}
/* ========== DARK MODE BUTTON SIZE ========== */

/* 1. تكبير زر Dark Mode */
#darkModeToggle {
    /* الحجم */
    padding: 10px 15px !important; /* أكبر من زر اللغة */
    font-size: 1.1rem !important;
    height: 45px !important; /* نفس ارتفاع زر اللغة */
    min-width: 50px !important;
    
    /* المحاذاة */
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    
    /* التباعد */
    margin: 0 8px !important;
}

/* 2. أيقونة أكبر */
#darkModeToggle i {
    font-size: 1.3rem !important;
    margin: 0 !important;
}

/* 3. النص */
#darkModeToggle .dark-text {
    font-size: 0.95rem !important;
    margin-left: 8px !important;
    font-weight: 500 !important;
}

/* 4. تأثير hover */
#darkModeToggle:hover {
    transform: scale(1.05) !important;
    background-color: rgba(255, 255, 255, 0.15) !important;
}

/* 5. في Dark Mode */
body.dark-mode #darkModeToggle {
    background-color: rgba(255, 255, 255, 0.05) !important;
}

body.dark-mode #darkModeToggle:hover {
    background-color: rgba(255, 255, 255, 0.15) !important;
}

/* 6. ليتناسب مع زر اللغة */
.dropdown-language .nav-link {
    padding: 10px 15px !important;
    height: 45px !important;
    display: flex !important;
    align-items: center !important;
}

/* 7. جعل الأزرار متساوية */
.navbar-nav .nav-item {
    display: flex !important;
    align-items: center !important;
}
    </style>
</head>

<body class="vertical-layout vertical-menu 2-columns menu-expanded fixed-navbar" data-open="click"
    data-menu="vertical-menu" data-col="2-columns">
    
    <!-- النافبار -->
    <nav class="header-navbar navbar-expand-md navbar navbar-with-menu fixed-top navbar-light navbar-border">
        @include('layouts.includs.navbar')
    </nav>

    <!-- السايدبار -->
    <div class="main-menu menu-fixed menu-light menu-accordion" data-scroll-to-active="true">
        @include('layouts.includs.sidbar')
    </div>

    <!-- المحتوى -->
    <div class="app-content content">
        <div class="content-body">
            @yield('content')
        </div>
    </div>

    @stack('scripts')

    <!-- الفيندور جافاسكريبت -->
    <script src="{{ asset('app-assets/vendors/js/vendors.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('app-assets/data/jvector/visitor-data.js') }}" type="text/javascript"></script>
    <script src="{{ asset('app-assets/vendors/js/forms/icheck/icheck.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('app-assets/vendors/js/extensions/jquery.knob.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('app-assets/js/scripts/extensions/knob.js') }}" type="text/javascript"></script>
    <script src="{{ asset('app-assets/vendors/js/charts/raphael-min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('app-assets/vendors/js/charts/morris.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('app-assets/vendors/js/charts/jvector/jquery-jvectormap-2.0.3.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('app-assets/vendors/js/charts/jvector/jquery-jvectormap-world-mill.js') }}" type="text/javascript"></script>
    <script src="{{ asset('app-assets/vendors/js/charts/jquery.sparkline.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('app-assets/vendors/js/charts/chart.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('app-assets/vendors/js/extensions/unslider-min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('app-assets/vendors/js/charts/echarts/echarts.js') }}" type="text/javascript"></script>

    <!-- ستاك جافاسكريبت -->
    <script src="{{ asset('app-assets/js/core/app-menu.js') }}" type="text/javascript"></script>
    <script src="{{ asset('app-assets/js/core/app.js') }}" type="text/javascript"></script>
    <script src="{{ asset('app-assets/js/scripts/customizer.js') }}" type="text/javascript"></script>
    <script src="{{ asset('app-assets/vendors/js/tables/datatable/datatables.min.js')}}" type="text/javascript"></script>
    <script src="{{ asset('app-assets/vendors/js/tables/datatable/dataTables.fixedHeader.min.js')}}" type="text/javascript"></script>
    <script src="{{ asset('app-assets/vendors/js/tables/datatable/dataTables.keyTable.min.js')}}" type="text/javascript"></script>
    <script src="{{ asset('js/app.js') }}"></script>

    <!-- Dark Mode Script -->
    <script>
        
        // أضف هذا في سكريبت Dark Mode
function applyDarkModeToAllElements() {
    // جميع العناصر
    const allElements = document.querySelectorAll('*');
    
    allElements.forEach(el => {
        // تخطي العناصر التي لا تحتاج تغيير
        if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA' || el.tagName === 'SELECT' || el.tagName === 'BUTTON') {
            return;
        }
        
        // الحصول على الأنماط المطبقة
        const computedStyle = window.getComputedStyle(el);
        
        // إذا كان اللون قريب من الأسود، غيره للأبيض
        const color = computedStyle.color;
        if (color === 'rgb(0, 0, 0)' || color === '#000000' || color === 'rgb(51, 51, 51)' || color === '#333') {
            el.style.color = '#ffffff !important';
        }
        
        // إذا كانت الخلفية بيضاء، غيره للداكن
        const bgColor = computedStyle.backgroundColor;
        if (bgColor === 'rgb(255, 255, 255)' || bgColor === '#ffffff' || bgColor === 'rgb(248, 249, 250)') {
            el.style.backgroundColor = '#1e1e1e !important';
        }
    });
}

// استدعاء الدالة عند تبديل Dark Mode
document.getElementById('darkModeToggle').addEventListener('click', function() {
    setTimeout(applyDarkModeToAllElements, 100);
});
    document.addEventListener('DOMContentLoaded', function() {
        // إنشاء زر Dark Mode إذا ما كان موجود
        function createDarkModeButton() {
            const navbar = document.querySelector('.nav.navbar-nav.float-right');
            if (navbar && !document.getElementById('darkModeToggle')) {
                const button = document.createElement('button');
                button.id = 'darkModeToggle';
                button.className = 'btn btn-link nav-link';
                button.innerHTML = '<i class="fas fa-moon"></i> <span class="dark-text">Dark Mode</span>';
                button.title = 'تبديل الوضع الليلي';
                
                const li = document.createElement('li');
                li.className = 'nav-item';
                li.appendChild(button);
                
                // وضعه قبل زر اللغة
                const languageItem = navbar.querySelector('.dropdown-language');
                if (languageItem) {
                    navbar.insertBefore(li, languageItem);
                } else {
                    navbar.prepend(li);
                }
            }
        }
        
        // التحقق من وضع Dark Mode
        function initDarkMode() {
            const isDark = localStorage.getItem('darkMode') === 'true';
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            
            if (isDark || (!localStorage.getItem('darkMode') && prefersDark)) {
                document.body.classList.add('dark-mode');
                updateButtonIcon(true);
            }
        }
        
        // تحديث أيقونة الزر
        function updateButtonIcon(isDark) {
            const button = document.getElementById('darkModeToggle');
            if (button) {
                const icon = button.querySelector('i');
                const text = button.querySelector('.dark-text');
                if (isDark) {
                    icon.className = 'fas fa-sun';
                    if (text) text.textContent = 'Light Mode';
                } else {
                    icon.className = 'fas fa-moon';
                    if (text) text.textContent = 'Dark Mode';
                }
            }
        }
        
        // تبديل Dark Mode
        function toggleDarkMode() {
            const isDark = document.body.classList.toggle('dark-mode');
            localStorage.setItem('darkMode', isDark);
            updateButtonIcon(isDark);
            
            // تحديث العناصر الديناميكية
            setTimeout(() => {
                if (typeof $ !== 'undefined') {
                    // تحديث Select2
                    if ($.fn.select2) {
                        $('.select2').trigger('change.select2');
                    }
                    // تحديث DataTables
                    if ($.fn.DataTable) {
                        $('.dataTable').DataTable().draw();
                    }
                }
            }, 100);
        }
        
        // تهيئة
        createDarkModeButton();
        initDarkMode();
        
        // إضافة حدث النقر
        document.addEventListener('click', function(e) {
            if (e.target.id === 'darkModeToggle' || e.target.closest('#darkModeToggle')) {
                toggleDarkMode();
            }
        });
        
        // مراقبة تغيير تفضيل النظام
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(e) {
            if (!localStorage.getItem('darkMode')) {
                if (e.matches) {
                    document.body.classList.add('dark-mode');
                    updateButtonIcon(true);
                } else {
                    document.body.classList.remove('dark-mode');
                    updateButtonIcon(false);
                }
            }
        });
    });
    </script>

</body>
</html>