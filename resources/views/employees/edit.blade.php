@php
$breadcrumbs = [
    ['label' => 'Employees', 'url' => url('/employees')],
    ['label' => 'Edit Employee']
];
@endphp
@extends('layouts.app')

@section('content')

<div class="card p-4">

<h4>Edit Employee</h4>

@if(session('success'))
<div id="alertBox" class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
<div id="alertBox" class="alert alert-danger">{{ session('error') }}</div>
@endif

<form method="POST" action="{{ url('/employees/'.$employee->employee_id) }}">
    @csrf
    @method('PUT')

<!-- ===================== -->
<!-- PERSONAL INFORMATION -->
<!-- ===================== -->
<h5>Personal Information</h5>

<div class="row">
    <div class="col-md-4 mb-3">
        <label>First Name</label>
        <input type="text" name="first_name" class="form-control"
               value="{{ $employee->first_name }}">
    </div>

    <div class="col-md-4 mb-3">
        <label>Middle Name</label>
        <input type="text" name="middle_name" class="form-control"
               value="{{ $employee->middle_name }}">
    </div>

    <div class="col-md-4 mb-3">
        <label>Last Name</label>
        <input type="text" name="last_name" class="form-control"
               value="{{ $employee->last_name }}">
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-3">
        <label>Suffix</label>
        <input type="text" name="suffix" class="form-control"
               value="{{ $employee->suffix }}">
    </div>

    <div class="col-md-3 mb-3">
        <label>Birthdate</label>
        <input type="date" name="birthdate" class="form-control"
               value="{{ $employee->birthdate }}">
    </div>

    <div class="col-md-3 mb-3">
        <label>Gender</label>
        <select name="gender" class="form-control">
            <option value="">Select</option>
            <option value="Male" {{ $employee->gender=='Male'?'selected':'' }}>Male</option>
            <option value="Female" {{ $employee->gender=='Female'?'selected':'' }}>Female</option>
        </select>
    </div>

    <div class="col-md-3 mb-3">
        <label>Civil Status</label>
        <select name="civil_status" class="form-control">
            <option value="">Select</option>
            <option value="Single" {{ $employee->civil_status=='Single'?'selected':'' }}>Single</option>
            <option value="Married" {{ $employee->civil_status=='Married'?'selected':'' }}>Married</option>
            <option value="Widowed" {{ $employee->civil_status=='Widowed'?'selected':'' }}>Widowed</option>
        </select>
    </div>
</div>

<!-- ===================== -->
<!-- CONTACT -->
<!-- ===================== -->
<h5 class="mt-4">Contact Information</h5>

<div class="row">
    <div class="col-md-4 mb-3">
        <label>Contact No</label>
        <input type="text" name="contact_no" class="form-control"
               value="{{ $employee->contact_no }}">
    </div>

    <div class="col-md-4 mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control"
               value="{{ $employee->email }}">
    </div>

    <div class="col-md-4 mb-3">
        <label>Date Hired</label>
        <input type="date" name="date_hired" class="form-control"
               value="{{ $employee->date_hired }}">
    </div>
</div>

<div class="mb-3">
    <label>Address</label>
    <textarea name="address" class="form-control">{{ $employee->address }}</textarea>
</div>

<!-- ===================== -->
<!-- CLASSIFICATION -->
<!-- ===================== -->
<h5 class="mt-4">Employee Classification</h5>

<div class="row">
    <div class="col-md-4">
        <input type="checkbox" name="solo_parent"
            {{ $employee->solo_parent ? 'checked' : '' }}> Solo Parent
    </div>

    <div class="col-md-4">
        <input type="checkbox" name="pwd"
            {{ $employee->pwd ? 'checked' : '' }}> PWD
    </div>

    <div class="col-md-4">
        <input type="checkbox" name="indigenous"
            {{ $employee->indigenous_person ? 'checked' : '' }}> Indigenous
    </div>
</div>

<!-- ===================== -->
<!-- EMPLOYMENT -->
<!-- ===================== -->
<h5 class="mt-4">Employment Details</h5>

<div class="row">
    <div class="col-md-6 mb-3">
        <label>Department</label>
        <select name="department_id" class="form-control">
            <option value="">Select</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->department_id }}"
                    {{ $employee->department_id == $dept->department_id ? 'selected' : '' }}>
                    {{ $dept->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label>Employment Type</label>
        <select name="employment_type_id" class="form-control">
            <option value="">Select</option>
            @foreach($employmentTypes as $type)
                <option value="{{ $type->employment_type_id }}"
                    {{ $employee->employment_type_id == $type->employment_type_id ? 'selected' : '' }}>
                    {{ $type->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<!-- ===================== -->
<!-- GOVERNMENT IDS -->
<!-- ===================== -->
<h5 class="mt-4">Government IDs</h5>

<div class="row">
    <div class="col-md-3 mb-3">
        <label>TIN</label>
        <input type="text" name="tin" class="form-control"
               value="{{ $employee->governmentIds->tin ?? '' }}">
    </div>

    <div class="col-md-3 mb-3">
        <label>PhilHealth</label>
        <input type="text" name="philhealth" class="form-control"
               value="{{ $employee->governmentIds->philhealth ?? '' }}">
    </div>

    <div class="col-md-3 mb-3">
        <label>GSIS</label>
        <input type="text" name="gsis" class="form-control"
               value="{{ $employee->governmentIds->gsis ?? '' }}">
    </div>

    <div class="col-md-3 mb-3">
        <label>Pag-IBIG</label>
        <input type="text" name="pagibig" class="form-control"
               value="{{ $employee->governmentIds->pagibig ?? '' }}">
    </div>
</div>

<!-- ===================== -->
<!-- BUTTONS -->
<!-- ===================== -->
<button class="btn btn-primary">Update Employee</button>
<a href="javascript:history.go(-1)"
   class="btn btn-secondary">
    Back
</a>

</form>
</div>

<!-- AUTO HIDE ALERT -->
<script>
setTimeout(function () {
    let alertBox = document.getElementById('alertBox');
    if (alertBox) {
        alertBox.style.transition = "opacity 0.5s";
        alertBox.style.opacity = "0";
        setTimeout(() => alertBox.remove(), 500);
    }
}, 3000);
</script>

@endsection