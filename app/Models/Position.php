<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    protected $primaryKey = 'position_id';

    protected $fillable = [
        'item_name','position_title','salary_grade','step','department_id','status'
    ];

    // 🔹 One position can have many employees
    public function employees()
    {
        return $this->hasMany(Employee::class, 'position_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
}