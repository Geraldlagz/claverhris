<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $primaryKey = 'employee_id';

    

    protected $fillable = [
        'first_name','middle_name','last_name','suffix',
        'birthdate','gender','civil_status',
        'contact_no','email','address',
        'date_hired','department_id','employment_type_id',
        'solo_parent','pwd','indigenous_person','status'
    ];


    // 🔹 Department
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    // 🔹 Employment Type
    public function employmentType()
    {
        return $this->belongsTo(EmploymentType::class, 'employment_type_id');
    }

    // ✅ NEW: Employee belongs to ONE position
    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }

    // 🔹 Government IDs
    public function governmentIds()
    {
        return $this->hasOne(GovernmentId::class, 'employee_id');
    }
}