<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = ['name','site','currency','units_total','project_value','selling_months','meta','code'];
    protected $casts = ['meta' => 'array', 'project_value' => 'decimal:2'];

    public function budgetItems()
    {
        return $this->hasMany(BudgetItem::class)->orderBy('order');
    }
}
