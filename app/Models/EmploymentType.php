<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmploymentType extends Model
{
    protected $table = 'employment_types'; // explicit table name

    protected $primaryKey = 'employment_type_id'; // custom PK

    public $timestamps = false; 
    // ⚠️ because your table only has created_at (no updated_at)

    protected $fillable = [
        'name',
        'description'
    ];

    // 🔹 Relationship: One employment type has many employees
    public function employees()
    {
        return $this->hasMany(Employee::class, 'employment_type_id');
    }
}