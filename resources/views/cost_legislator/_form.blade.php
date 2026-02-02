{{-- resources/views/cost_legislator/_form.blade.php --}}
@php
    // $budget يجب أن يكون object أو array؛ نضمن وجوده كـ (object) حتى نستعمل ->prop
    $budget = (object) ($budget ?? []);
@endphp

<div class="currency-note">جميع المبالغ (ر.س)</div>

<div class="excel-container">
    <div class="project-title">{{ $project->name ?? ($title ?? 'موازنة المشروع') }}</div>

    {{-- إذا أردت تضمين الفورم هنا، فتوفر الـ <form> في الصفحات التي تستدعي الـ partial --}}
    <table class="excel-table">
        {{-- هنا انسخ كامل محتوى الـ <table> من الملف الذي أرسلته
            استخدم القيم مثل: value="{{ $budget->villa_count ?? 1243 }}" كما في المثال الأصلي --}}
        {{-- put full table markup here (exact content from your HTML) --}}
    </table>
</div>
