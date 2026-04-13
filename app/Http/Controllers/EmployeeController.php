<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Department;
use App\Models\EmploymentType;
use Carbon\Carbon;
use App\Models\GovernmentId;


class EmployeeController extends Controller
{
    public function index(Request $request)
{
    $query = Employee::with(['department','employmentType','position']);

    // 🔍 SEARCH: NAME
    if ($request->name) {
        $query->where(function ($q) use ($request) {
            $q->where('first_name', 'like', "%{$request->name}%")
              ->orWhere('last_name', 'like', "%{$request->name}%")
              ->orWhere('middle_name', 'like', "%{$request->name}%");
        });
    }

    // 🔍 FILTER: DEPARTMENT
    if ($request->department_id) {
        $query->where('department_id', $request->department_id);
    }

    // 🔍 FILTER: EMPLOYMENT TYPE
    if ($request->employment_type_id) {
        $query->where('employment_type_id', $request->employment_type_id);
    }

    // 🔍 FILTER: STATUS
    if ($request->status) {
        $query->where('status', $request->status);
    }

    // SORT
    $query->orderBy('last_name')
          ->orderBy('first_name');

    // PAGINATION
    $employees = $query->paginate(10)->onEachSide(1)->withQueryString();

    // COUNT RESULTS
    $count = $employees->total();

    // DROPDOWNS
    $departments = Department::orderBy('name')->get();
    $employmentTypes = EmploymentType::all();

    return view('employees.index', compact(
        'employees','departments','employmentTypes','count'
    ));
}




public function create()
{
    $departments = Department::orderBy('name')->get();
    $employmentTypes = EmploymentType::all();

    // ✅ GET TODAY'S EMPLOYEES
    $todayEmployees = Employee::whereDate('created_at', \Carbon\Carbon::today())
    ->orderBy('created_at', 'desc') // ✅ latest first
    ->get();

    return view('employees.create', compact(
        'departments',
        'employmentTypes',
        'todayEmployees'
    ));
}

public function store(Request $request)
{
    $request->validate([
        'first_name' => 'required',
        'last_name' => 'required'
    ]);

    \DB::beginTransaction();

    try {

        $employee = Employee::create([
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'suffix' => $request->suffix,
            'birthdate' => $request->birthdate,
            'gender' => $request->gender,
            'civil_status' => $request->civil_status,
            'contact_no' => $request->contact_no,
            'email' => $request->email,
            'address' => $request->address,
            'date_hired' => $request->date_hired,
            'department_id' => $request->department_id,
            'employment_type_id' => $request->employment_type_id,
            'solo_parent' => $request->has('solo_parent'),
            'pwd' => $request->has('pwd'),
            'indigenous_person' => $request->has('indigenous'),
            'status' => 'Active'
        ]);

        GovernmentId::create([
            'employee_id' => $employee->employee_id,
            'tin' => $request->tin,
            'philhealth' => $request->philhealth,
            'gsis' => $request->gsis,
            'pagibig' => $request->pagibig
        ]);

        \DB::commit();

        return back()->with('success', 'Employee added successfully!');

    } catch (\Exception $e) {

        \DB::rollBack();
        return back()->with('error', $e->getMessage());
    }
}

public function edit($id)
{
    $employee = Employee::with('governmentIds')->findOrFail($id);

    $departments = Department::orderBy('name')->get();
    $employmentTypes = EmploymentType::all();

    return view('employees.edit', compact(
        'employee','departments','employmentTypes'
    ));
}

public function destroy($id)
{
    Employee::where('employee_id', $id)->delete();

    return back()->with('success','Employee deleted successfully');
}

public function profile($id)
{
    $employee = Employee::with([
        'department',
        'employmentType',
        'governmentIds'
    ])->findOrFail($id);

    return view('employees.profile', compact('employee'));
}


public function update(Request $request, $id)
{
    $employee = Employee::findOrFail($id);

    \DB::beginTransaction();

    try {

        $employee->update([
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'suffix' => $request->suffix,
            'birthdate' => $request->birthdate,
            'gender' => $request->gender,
            'civil_status' => $request->civil_status,
            'contact_no' => $request->contact_no,
            'email' => $request->email,
            'address' => $request->address,
            'date_hired' => $request->date_hired,
            'department_id' => $request->department_id,
            'employment_type_id' => $request->employment_type_id,
            'solo_parent' => $request->has('solo_parent'),
            'pwd' => $request->has('pwd'),
            'indigenous_person' => $request->has('indigenous'),
        ]);

        // GOVERNMENT IDS
        GovernmentId::updateOrCreate(
            ['employee_id' => $employee->employee_id],
            [
                'tin' => $request->tin,
                'philhealth' => $request->philhealth,
                'gsis' => $request->gsis,
                'pagibig' => $request->pagibig
            ]
        );

        \DB::commit();

        return back()->with('success','Employee updated successfully');

    } catch (\Exception $e) {

        \DB::rollBack();
        return back()->with('error',$e->getMessage());
    }
}




}
