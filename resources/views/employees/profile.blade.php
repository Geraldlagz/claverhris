@extends('layouts.app')

@section('content')

@php
$breadcrumbs = [
    ['label' => 'Employees', 'url' => url('/employees')],
    ['label' => 'Profile']
];
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Employee Profile</h4>

    <div>
        <a href="{{ url('/employees/edit/'.$employee->employee_id) }}"
           class="btn btn-primary">
            Edit
        </a>

        <a href="javascript:history.go(-1)"
           class="btn btn-secondary">
            Back
        </a>
    </div>
</div>

<!-- ===================== -->
<!-- BASIC INFORMATION -->
<!-- ===================== -->
<div class="card p-4 mb-3">
    <h5 class="mb-3">Basic Information</h5>

    <div class="row">
        <div class="col-md-6">
            <p><strong>Employee Code:</strong> {{ $employee->employee_code ?? 'N/A' }}</p>

            <p><strong>Name:</strong>
                {{ $employee->last_name }},
                {{ $employee->first_name }}
                {{ $employee->middle_name }}
            </p>

            <p><strong>Birthdate:</strong>
                {{ $employee->birthdate ? \Carbon\Carbon::parse($employee->birthdate)->format('M d, Y') : '' }}
            </p>

            <p><strong>Gender:</strong> {{ $employee->gender }}</p>
            <p><strong>Civil Status:</strong> {{ $employee->civil_status }}</p>
        </div>

        <div class="col-md-6">
            <p><strong>Contact No:</strong> {{ $employee->contact_no }}</p>
            <p><strong>Email:</strong> {{ $employee->email }}</p>
            <p><strong>Address:</strong> {{ $employee->address }}</p>

            <p><strong>Status:</strong>
                @if($employee->status == 'Active')
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-secondary">Inactive</span>
                @endif
            </p>
        </div>
    </div>
</div>

<!-- ===================== -->
<!-- EMPLOYMENT -->
<!-- ===================== -->
<div class="card p-4 mb-3">
    <h5 class="mb-3">Employment Details</h5>

    <div class="row">
        <div class="col-md-6">
            <p>
                <strong>Department:</strong>
                {{ $employee->department->name ?? '' }}
                @if(!empty($employee->department->description))
                    <small>({{ $employee->department->description }})</small>
                @endif
            </p>

            <p><strong>Employment Type:</strong>
                {{ $employee->employmentType->name ?? '' }}
            </p>
        </div>

        <div class="col-md-6">
            <p><strong>Date Hired:</strong>
                {{ $employee->date_hired ? \Carbon\Carbon::parse($employee->date_hired)->format('M d, Y') : '' }}
            </p>
        </div>
    </div>
</div>

<!-- ===================== -->
<!-- CLASSIFICATION -->
<!-- ===================== -->
<div class="card p-4 mb-3">
    <h5 class="mb-3">Employee Classification</h5>

    <div class="row">
        <div class="col-md-4">
            @if($employee->solo_parent)
                <span class="badge bg-info">Solo Parent</span>
            @endif
        </div>

        <div class="col-md-4">
            @if($employee->pwd)
                <span class="badge bg-warning">PWD</span>
            @endif
        </div>

        <div class="col-md-4">
            @if($employee->indigenous_person)
                <span class="badge bg-dark">Indigenous</span>
            @endif
        </div>
    </div>
</div>

<!-- ===================== -->
<!-- GOVERNMENT IDS -->
<!-- ===================== -->
<div class="card p-4 mb-3">
    <h5 class="mb-3">Government IDs</h5>

    <div class="row">
        <div class="col-md-3">
            <p><strong>TIN:</strong><br>
                {{ $employee->governmentIds->tin ?? '' }}
            </p>
        </div>

        <div class="col-md-3">
            <p><strong>PhilHealth:</strong><br>
                {{ $employee->governmentIds->philhealth ?? '' }}
            </p>
        </div>

        <div class="col-md-3">
            <p><strong>GSIS:</strong><br>
                {{ $employee->governmentIds->gsis ?? '' }}
            </p>
        </div>

        <div class="col-md-3">
            <p><strong>Pag-IBIG:</strong><br>
                {{ $employee->governmentIds->pagibig ?? '' }}
            </p>
        </div>
    </div>
</div>

@endsection