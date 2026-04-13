@php
$breadcrumbs = [
    ['label' => 'Employees', 'url' => url('/employees')],
    ['label' => 'Add Employee']
];
@endphp
@extends('layouts.app')

@section('content')

<div class="card p-4">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Add Employee</h4>

    <button class="btn btn-success position-relative"
        data-bs-toggle="modal" data-bs-target="#todayModal">

    <i class="bi bi-clock"></i> Today's Employees

    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
        {{ $todayEmployees->count() }}
    </span>
</button>
</div>

@if(session('success'))
    <div id="alertBox" class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div id="alertBox" class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<form method="POST" action="{{ url('/employees/store') }}">
@csrf

<!-- PERSONAL -->
<h5>Personal Information</h5>

<div class="row">
    <div class="col-md-4 mb-3">
        <label>First Name</label>
        <input type="text" name="first_name" class="form-control" required>
    </div>

    <div class="col-md-4 mb-3">
        <label>Middle Name</label>
        <input type="text" name="middle_name" class="form-control">
    </div>

    <div class="col-md-4 mb-3">
        <label>Last Name</label>
        <input type="text" name="last_name" class="form-control" required>
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-3">
        <label>Suffix</label>
        <input type="text" name="suffix" class="form-control">
    </div>

    <div class="col-md-3 mb-3">
        <label>Birthdate</label>
        <input type="date" name="birthdate" class="form-control">
    </div>

    <div class="col-md-3 mb-3">
        <label>Gender</label>
        <select name="gender" class="form-control">
            <option value="">Select</option>
            <option>Male</option>
            <option>Female</option>
        </select>
    </div>

    <div class="col-md-3 mb-3">
        <label>Civil Status</label>
        <select name="civil_status" class="form-control">
            <option value="">Select</option>
            <option>Single</option>
            <option>Married</option>
        </select>
    </div>
</div>

<form method="POST" action="{{ url('/employees/store') }}">
@csrf

<!-- CONTACT -->
<h5 class="mt-4">Contact Information</h5>

<div class="row">
    <div class="col-md-4 mb-3">
        <label>Contact No</label>
        <input type="text" name="contact_no" class="form-control">
    </div>

    <div class="col-md-4 mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>

    <div class="col-md-4 mb-3">
        <label>Date Hired</label>
        <input type="date" name="date_hired" class="form-control">
    </div>
</div>

<div class="mb-3">
    <label>Address</label>
    <textarea name="address" class="form-control"></textarea>
</div>

<!-- CLASSIFICATION -->
<h5 class="mt-4">Employee Classification</h5>

<div class="row">
    <div class="col-md-4">
        <input type="checkbox" name="solo_parent"> Solo Parent
    </div>
    <div class="col-md-4">
        <input type="checkbox" name="pwd"> PWD
    </div>
    <div class="col-md-4">
        <input type="checkbox" name="indigenous"> Indigenous
    </div>
</div>

<!-- EMPLOYMENT -->
<h5 class="mt-4">Employment Details</h5>

<div class="row">
    <div class="col-md-6 mb-3">
        <label>Department</label>
        <select name="department_id" class="form-control">
            <option value="">Select</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->department_id }}">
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
                <option value="{{ $type->employment_type_id }}">
                    {{ $type->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<!-- GOV IDS -->
<h5 class="mt-4">Government IDs</h5>

<div class="row">
    <div class="col-md-3 mb-3">
        <label>TIN</label>
        <input type="text" name="tin" class="form-control">
    </div>

    <div class="col-md-3 mb-3">
        <label>PhilHealth</label>
        <input type="text" name="philhealth" class="form-control">
    </div>

    <div class="col-md-3 mb-3">
        <label>GSIS</label>
        <input type="text" name="gsis" class="form-control">
    </div>

    <div class="col-md-3 mb-3">
        <label>Pag-IBIG</label>
        <input type="text" name="pagibig" class="form-control">
    </div>
</div>
<div class="col-md-3 mb-3">
<button class="btn btn-primary">Save Employee</button>
<a href="javascript:history.go(-1)" class="btn btn-secondary">Back</a></div>

</form>

<!-- TODAY EMPLOYEES MODAL -->
<div class="modal fade" id="todayModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Today's Employees</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                @if($todayEmployees->count() > 0)

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">

                        <thead class="table-primary">
                            <tr>
                                <th>Action</th>
                                <th>Code</th>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Time Added</th>
                                <th>View</th>
                            </tr>
                        </thead>

                        <tbody>
                        @foreach($todayEmployees as $index => $emp)
<tr >

                                 <td>
        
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

    </td>
                                <td>{{ $emp->employee_code }}</td>

                                <td>
                                    {{ $emp->last_name }},
                                    {{ $emp->first_name }}
                                </td>

                                <td>{{ $emp->department->name ?? '' }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($emp->created_at)->diffForHumans() }}
                                </td>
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

                @else
                    <p class="text-muted">No employees added today.</p>
                @endif

            </div>

        </div>
    </div>
</div>

</div>


@endsection

<script>
setTimeout(function () {
    let alertBox = document.getElementById('alertBox');
    if (alertBox) {
        alertBox.style.transition = "opacity 0.5s";
        alertBox.style.opacity = "0";

        setTimeout(() => {
            alertBox.remove();
        }, 500);
    }
}, 3000);
</script>

