@extends('layouts.app')

@section('content')
<style>
    :root {
        --bg: #f6f5f3;
        --card: #ffffff;
        --accent: #8b5a3b;
        --primary: #2980b9;
        --green: #27ae60;
        --red: #e74c3c;
        --shadow: 0 6px 18px rgba(0,0,0,0.08);
        --radius: 12px;
    }
    
    .container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
    }
    
    .page {
        background: var(--card);
        padding: 30px;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
    }
    
    .form-header {
        text-align: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #f0f0f0;
    }
    
    .form-header h2 {
        color: var(--accent);
        margin-bottom: 10px;
    }
    
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #333;
    }
    
    .form-control {
        width: 100%;
        padding: 12px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        transition: border-color 0.3s ease;
    }
    
    .form-control:focus {
        outline: none;
        border-color: var(--primary);
    }
    
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 15px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 2px solid #f0f0f0;
    }
    
    .btn {
        padding: 12px 30px;
        border: none;
        border-radius: 8px;
        font-weight: bold;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 14px;
    }
    
    .btn-primary {
        background: var(--primary);
        color: white;
    }
    
    .btn-secondary {
        background: #95a5a6;
        color: white;
    }
    
    .btn-success {
        background: var(--green);
        color: white;
    }
    
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .full-width {
        grid-column: 1 / -1;
    }
    
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="container">
    <div class="page">
        <div class="form-header">
            <h2>➕ إضافة موظف جديد</h2>
            <p style="color: #666;">أدخل بيانات الموظف الجديد</p>
        </div>

        <form action="{{ route('admin.staff-tree.store') }}" method="POST">
            @csrf
            
            <div class="form-grid">
                <div class="form-group">
                    <label for="name">الاسم الكامل *</label>
                    <input type="text" id="name" name="name" class="form-control" required 
                           value="{{ old('name') }}" placeholder="أدخل الاسم الكامل للموظف">
                </div>
                
                <div class="form-group">
                    <label for="position">المنصب *</label>
                    <input type="text" id="position" name="position" class="form-control" required 
                           value="{{ old('position') }}" placeholder="مثال: مدير مبيعات، مندوب">
                </div>
                
                <div class="form-group">
                    <label for="department">القسم *</label>
                    <input type="text" id="department" name="department" class="form-control" required 
                           value="{{ old('department') }}" placeholder="مثال: المبيعات، التسويق">
                </div>
                
                <div class="form-group">
                    <label for="project">المشروع *</label>
                    <select id="project" name="project" class="form-control" required>
                        <option value="">اختر المشروع</option>
                        <option value="jeddah" {{ old('project') == 'jeddah' ? 'selected' : '' }}>جدة</option>
                        <option value="albashaer" {{ old('project') == 'albashaer' ? 'selected' : '' }}>البشائر</option>
                        <option value="dhahran" {{ old('project') == 'dhahran' ? 'selected' : '' }}>الظهران</option>
                        <option value="alfursan" {{ old('project') == 'alfursan' ? 'selected' : '' }}>الفرسان</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="manager_id">المدير المباشر</label>
                    <select id="manager_id" name="manager_id" class="form-control">
                        <option value="">بدون مدير (رئيسي)</option>
                        @foreach($managers as $manager)
                            <option value="{{ $manager->id }}" {{ old('manager_id') == $manager->id ? 'selected' : '' }}>
                                {{ $manager->name }} - {{ $manager->position }} ({{ $manager->project }})
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="email">البريد الإلكتروني</label>
                    <input type="email" id="email" name="email" class="form-control" 
                           value="{{ old('email') }}" placeholder="example@company.com">
                </div>
                
                <div class="form-group full-width">
                    <label for="phone">رقم الهاتف</label>
                    <input type="text" id="phone" name="phone" class="form-control" 
                           value="{{ old('phone') }}" placeholder="+966 5X XXX XXXX">
                </div>
            </div>
            
            <div class="form-actions">
                <a href="{{ route('admin.staff-tree.index') }}" class="btn btn-secondary">
                    ← رجوع للقائمة
                </a>
                <button type="submit" class="btn btn-success">
                    💾 حفظ الموظف
                </button>
            </div>
        </form>
    </div>
</div>
@endsection