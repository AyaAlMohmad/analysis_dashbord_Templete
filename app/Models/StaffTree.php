<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffTree extends Model
{
    use HasFactory;

    protected $table = 'staff_tree';
    
    protected $fillable = [
        'name', 'position', 'department', 'project', 
        'manager_id', 'email', 'phone', 'is_active', 'sort_order'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    // العلاقة مع المدير
    public function manager()
    {
        return $this->belongsTo(StaffTree::class, 'manager_id');
    }

    // الموظفين التابعين
    public function subordinates()
    {
        return $this->hasMany(StaffTree::class, 'manager_id');
    }
}