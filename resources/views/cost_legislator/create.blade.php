@extends('layouts.app')
@section('content')
<div class="container">
    <h3>إنشاء موازنة — {{ $site }}</h3>

    <form action="{{ route('admin.cost_legislator.store', $site) }}" method="POST">
        @csrf

        <div class="mb-2">
            <label>اسم المشروع</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="row">
            <div class="col">
                <label>إجمالي الوحدات</label>
                <input type="number" name="units_total" class="form-control">
            </div>
            <div class="col">
                <label>قيمة المشروع</label>
                <input type="number" step="0.01" name="project_value" class="form-control">
            </div>
            <div class="col">
                <label>شهور البيع</label>
                <input type="number" name="selling_months" class="form-control">
            </div>
        </div>

        <hr>
        <h5>بنود الموازنة</h5>
        <table class="table" id="itemsTable">
            <thead>
                <tr>
                    <th>القسم</th>
                    <th>البند</th>
                    <th>طريقة الدفع</th>
                    <th>المبلغ الشهري</th>
                    <th>إجمالي التكلفة</th>
                    <th></th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>

        <button type="button" id="addItem" class="btn btn-secondary mb-3">إضافة بند</button>

        <div>
            <button class="btn btn-success">حفظ</button>
            <a href="{{ route('admin.cost_legislator.index', $site) }}" class="btn btn-light">إلغاء</a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const itemsTable = document.querySelector('#itemsTable tbody');
    const addBtn = document.getElementById('addItem');

    function newRow(item = {}) {
        const idx = Date.now();
        return `
        <tr data-row="${idx}">
            <td>
                <select name="items[${idx}][section]" class="form-control">
                    @foreach($sections as $s)
                        <option value="{{ $s }}">{{ $s }}</option>
                    @endforeach
                </select>
            </td>
            <td><input name="items[${idx}][title]" value="${item.title||''}" class="form-control" required></td>
            <td><input name="items[${idx}][payment_method]" value="${item.payment_method||''}" class="form-control"></td>
            <td><input name="items[${idx}][monthly_amount]" value="${item.monthly_amount||0}" class="form-control"></td>
            <td><input name="items[${idx}][total_amount]" value="${item.total_amount||0}" class="form-control"></td>
            <td><button type="button" class="btn btn-sm btn-danger remove-row">حذف</button></td>
        </tr>`;
    }

    addBtn.addEventListener('click', ()=> itemsTable.insertAdjacentHTML('beforeend', newRow()) );

    itemsTable.addEventListener('click', function(e){
        if (e.target.matches('.remove-row')) e.target.closest('tr').remove();
    });
});
</script>
@endsection
