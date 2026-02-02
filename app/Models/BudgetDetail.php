<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_budget_id', 'category', 'item_name', 'payment_method',
        'notes', 'monthly_cost', 'unit_cost', 'quantity', 'total_cost'
    ];

    public function projectBudget()
    {
        return $this->belongsTo(ProjectBudget::class);
    }

    // حساب الإجمالي تلقائياً
    public function calculateTotal()
    {
        if ($this->monthly_cost > 0) {
            $this->total_cost = $this->monthly_cost * ($this->projectBudget->total_sale_months ?: 1);
        } else {
            $this->total_cost = $this->unit_cost * $this->quantity;
        }
    }
}