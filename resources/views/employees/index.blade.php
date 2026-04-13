@php
$breadcrumbs = [
    ['label' => 'Employees']
];
@endphp
@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Employee List</h3>

    
</div>
<div class="card p-3 mb-3">

<form method="GET" action="{{ url('/employees') }}">

<div class="row">

    <!-- NAME -->
    <div class="col-md-3 mb-2">
        <input type="text" name="name" class="form-control"
               placeholder="Search name..."
               value="{{ request('name') }}">
    </div>

    <!-- DEPARTMENT -->
    <div class="col-md-2 mb-2">
        <select name="department_id" class="form-control">
            <option value="">All Department</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->department_id }}"
                    {{ request('department_id') == $dept->department_id ? 'selected' : '' }}>
                    {{ $dept->name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- EMPLOYMENT TYPE -->
    <div class="col-md-2 mb-2">
        <select name="employment_type_id" class="form-control">
            <option value="">All Type</option>
            @foreach($employmentTypes as $type)
                <option value="{{ $type->employment_type_id }}"
                    {{ request('employment_type_id') == $type->employment_type_id ? 'selected' : '' }}>
                    {{ $type->name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- STATUS -->
    <div class="col-md-2 mb-2">
        <select name="status" class="form-control">
            <option value="">All Status</option>
            <option value="Active" {{ request('status')=='Active'?'selected':'' }}>Active</option>
            <option value="Inactive" {{ request('status')=='Inactive'?'selected':'' }}>Inactive</option>
        </select>
    </div>

    <!-- BUTTONS -->
    <div class="col-md-3 mb-2 d-flex gap-2">
        <button class="btn btn-primary w-100">
            <i class="bi bi-search"></i> Search
        </button>

        <a href="{{ url('/employees') }}" class="btn btn-secondary w-100">
            Clear
        </a>
    </div>

</div>

</form>
</div>
<div class="d-flex justify-content-between align-items-center mb-2">
    <small class="text-muted">
        Showing {{ $count }} result(s)
    </small>

    <a href="{{ url('/employees/create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add Employee
    </a>
</div>
<div class="table-responsive">
<table class="table table-bordered table-striped">
    <thead class="table-primary">
        <tr>
            <th>Action</th>
            
            <th>Name</th>
            <th>Department</th>
            <th>Employment Type</th>
            <th>Status</th>
            <th>Profile</th>
        </tr>
    </thead>
    <tbody>
        @foreach($employees as $emp)
        <tr>
            
             <td>
                <div class="col-md-3 mb-2 d-flex gap-2">
        <a href="{{ url('/employees/edit/'.$emp->employee_id) }}"
           class="btn btn-sm btn-warning">
            <i class="bi bi-pencil"></i>
        </a>

        <form action="{{ url('/employees/delete/'.$emp->employee_id) }}"
              method="POST" style="display:inline;">
            @csrf
            @method('DELETE')

            <button class="btn btn-sm btn-danger"
                    onclick="return confirm('Delete this employee?')">
                <i class="bi bi-trash"></i>
            </button>
        </form>
</div>
    </td>
            
            <td>{{ $emp->first_name }} {{ $emp->last_name }}</td>
            <td>{{ $emp->department->name ?? '' }}</td>
            <td>{{ $emp->employmentType->name ?? '' }}</td>
            <td>{{ $emp->status }}</td>
             <td>
        <a href="{{ url('/employees/profile/'.$emp->employee_id) }}"
           class="btn btn-sm btn-info">
            <i class="bi bi-person"></i>
        </a>
    </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>

<div class="d-flex justify-content-center mt-3">
    {{ $employees->links('vendor.pagination.bootstrap-5') }}
</div>

@endsection