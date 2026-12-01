@extends('layouts.app')
@section('page-title')
    {{ employeePrefix() }}{{ !empty($employee->employees) ? $employee->employees->employee_id : '' }} - {{ __('Details') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('employee.index') }}">{{ __('Employee') }}</a></li>
        <li class="breadcrumb-item active">{{ $employee->name }}</li>
    </ul>
@endsection
@push('css-page')
    <style>
        #employeewizard .wizard-nav .nav-link.active {
            background: var(--bs-secondary) !important;
            color: #fff !important;
            border-color: var(--bs-secondary) !important;
        }

        #employeewizard #theme-progress-bar {
            background: var(--bs-secondary) !important;
            transition: width .3s ease, background-color .3s ease;
        }

        #employeewizard .wizard-nav .nav-link.done {
            background: var(--bs-success) !important;
            color: #fff !important;
        }

        #employeewizard .wizard-nav .nav-link {
            transition: all .3s ease;
        }
    </style>
@endpush
@section('content')
    <div class="row">
        <div class="col-12">
            <div id="employeewizard" class="form-wizard row justify-content-center">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body p-3">
                            <ul class="nav nav-pills nav-justified wizard-nav">
                                <li class="nav-item" data-target-form="#personalPane">
                                    <a href="#personalPane" data-bs-toggle="tab" class="nav-link active">
                                        <i class="ph-duotone ph-user-circle"></i>
                                        <span class="d-none d-sm-inline">{{ __('Personal Info') }}</span>
                                    </a>
                                </li>
                                <li class="nav-item" data-target-form="#attendancePane">
                                    <a href="#attendancePane" data-bs-toggle="tab" class="nav-link">
                                        <i class="ph-duotone ph-clock"></i>
                                        <span class="d-none d-sm-inline">{{ __('Attendance') }}</span>
                                    </a>
                                </li>
                                <li class="nav-item" data-target-form="#leavePane">
                                    <a href="#leavePane" data-bs-toggle="tab" class="nav-link">
                                        <i class="ph-duotone ph-calendar-x"></i>
                                        <span class="d-none d-sm-inline">{{ __('Leaves') }}</span>
                                    </a>
                                </li>
                                <li class="nav-item" data-target-form="#tripPane">
                                    <a href="#tripPane" data-bs-toggle="tab" class="nav-link">
                                        <i class="ph-duotone ph-car"></i>
                                        <span class="d-none d-sm-inline">{{ __('Trips') }}</span>
                                    </a>
                                </li>
                                <li class="nav-item" data-target-form="#workorderPane">
                                    <a href="#workorderPane" data-bs-toggle="tab" class="nav-link">
                                        <i class="ph-duotone ph-wrench"></i>
                                        <span class="d-none d-sm-inline">{{ __('Work Orders') }}</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <div class="tab-content">
                                <div id="bar" class="progress mb-3" style="height:7px;">
                                    <div class="bar progress-bar progress-bar-striped progress-bar-animated"
                                        id="theme-progress-bar" style="background-color: var(--bs-secondary) !important;">
                                    </div>
                                </div>

                                <div class="tab-pane show active" id="personalPane">
                                    <div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
                                        <div class="avtar avtar-xl bg-light-primary"
                                            style="width:70px;height:70px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:600;color:#4680ff;">
                                            {{ strtoupper(substr($employee->name, 0, 1)) }}
                                        </div>
                                        <div class="flex-grow-1">
                                            <h4 class="mb-1">{{ $employee->name }}</h4>
                                            <div class="d-flex flex-wrap gap-3">
                                                <span class="text-muted small"><i
                                                        class="ph-duotone ph-envelope me-1"></i>{{ $employee->email }}</span>
                                                <span class="text-muted small"><i
                                                        class="ph-duotone ph-phone me-1"></i>{{ $employee->phone_number ?? '-' }}</span>
                                            </div>
                                        </div>

                                        @if (!empty($employee->employees))
                                            <span class="badge text-bg-light text-dark border" style="cursor:pointer;"
                                                onclick="window.location.href='{{ route('client.index', encrypt($employee->employees->employee_id)) }}'">
                                                {{ employeePrefix() }}{{ !empty($employee->employees) ? $employee->employees->employee_id : '' }}
                                            </span>
                                        @else
                                            <span class="badge text-bg-light text-dark border">
                                                -
                                            </span>
                                        @endif
                                    </div>

                                    <hr>
                                    <h6 class="text-muted text-uppercase small mb-3">
                                        <i class="ph-duotone ph-user me-1"></i> {{ __('Personal Information') }}
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-4"><b>{{ __('Name') }}</b>
                                            <p>{{ $employee->name }}</p>
                                        </div>
                                        <div class="col-md-4"><b>{{ __('Email') }}</b>
                                            <p>{{ $employee->email }}</p>
                                        </div>
                                        <div class="col-md-4"><b>{{ __('Phone') }}</b>
                                            <p>{{ $employee->phone_number ?? '-' }}</p>
                                        </div>
                                        <div class="col-md-4"><b>{{ __('Gender') }}</b>
                                            <p>{{ $employee->employees->gender ?? '-' }}</p>
                                        </div>
                                        <div class="col-md-4"><b>{{ __('Country') }}</b>
                                            <p>{{ $employee->employees->country ?? '-' }}</p>
                                        </div>
                                        <div class="col-md-4"><b>{{ __('State') }}</b>
                                            <p>{{ $employee->employees->state ?? '-' }}</p>
                                        </div>
                                        <div class="col-md-4"><b>{{ __('City') }}</b>
                                            <p>{{ $employee->employees->city ?? '-' }}</p>
                                        </div>
                                        <div class="col-md-4"><b>{{ __('Zip') }}</b>
                                            <p>{{ $employee->employees->zip_code ?? '-' }}</p>
                                        </div>
                                        <div class="col-md-4"><b>{{ __('Full Address') }}</b>
                                            <p>{{ $employee->employees->address ?? '-' }}</p>
                                        </div>
                                        <div class="col-md-4"><b>{{ __('Department') }}</b>
                                            <p>{{ $employee->employees->department ?? '-' }}</p>
                                        </div>
                                        <div class="col-md-4"><b>{{ __('Designation') }}</b>
                                            <p>{{ $employee->employees->designation ?? '-' }}</p>
                                        </div>
                                        <div class="col-md-4"><b>{{ __('Joining Date') }}</b>
                                            <p>{{ dateFormat($employee->employees->joining_date ?? '') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane" id="attendancePane">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('Date') }}</th>
                                                    <th>{{ __('Start Time') }}</th>
                                                    <th>{{ __('End Time') }}</th>
                                                    <th>{{ __('Hours') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($attendances ?? [] as $att)
                                                    <tr>
                                                        <td>{{ dateFormat($att->created_at) }}</td>
                                                        <td>{{ $att->start_time }}</td>
                                                        <td>{{ $att->end_time ?? '-' }}</td>
                                                        <td>{{ $att->start_time && $att->end_time ? '8 hrs' : '-' }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="text-center py-4">
                                                            {{ __('No attendance records found.') }}</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane" id="leavePane">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('From') }}</th>
                                                    <th>{{ __('To') }}</th>
                                                    <th>{{ __('Reason') }}</th>
                                                    <th>{{ __('Status') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($leaves ?? [] as $leave)
                                                    <tr>
                                                        <td>{{ dateFormat($leave->start_date) }}</td>
                                                        <td>{{ dateFormat($leave->end_date) }}</td>
                                                        <td>{{ $leave->reason ?? '-' }}</td>
                                                        <td>
                                                            <span
                                                                class="badge @if ($leave->status == 'approved') text-bg-success @elseif($leave->status == 'rejected') text-bg-danger @else text-bg-warning @endif">
                                                                {{ ucfirst($leave->status) }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="text-center py-4">
                                                            {{ __('No leave records found.') }}
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane" id="tripPane">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('Trip No') }}</th>
                                                    <th>{{ __('Workorder') }}</th>
                                                    <th>{{ __('User') }}</th>
                                                    <th>{{ __('Start Time') }}</th>
                                                    <th>{{ __('End Time') }}</th>
                                                    <th>{{ __('Distance (KM)') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($trips as $trip)
                                                    <tr>

                                                        <td>
                                                            {{ tripPrefix() . $trip->trip_id }}
                                                        </td>
                                                        <td>{{ !empty($trip->workOrders) ? workOrderPrefix() . $trip->workOrders->wo_id : '-' }}
                                                        </td>
                                                        <td>{{ !empty($trip->users) ? $trip->users->name : '-' }}</td>
                                                        <td>{{ dateformat($trip->start_time) . ' ' . timeformat($trip->start_time) }}
                                                        </td>
                                                        <td>{{ dateformat($trip->end_time) . ' ' . timeformat($trip->end_time) }}
                                                        </td>
                                                        <td>{{ $trip->distance }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="tab-pane" id="workorderPane">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('Id') }}</th>
                                                    <th>{{ __('Asset') }}</th>
                                                    <th>{{ __('Due Date') }}</th>
                                                    <th>{{ __('Priority') }}</th>
                                                    <th>{{ __('Status') }}</th>
                                                    <th>{{ __('Action') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($workorders ?? [] as $wo)
                                                    <tr>
                                                        <td>
                                                            <a href="{{ route('workorder.show', encrypt($wo->id)) }}"
                                                                class="text-primary fw-500">
                                                                {{ workOrderPrefix() . $wo->wo_id }}
                                                            </a>
                                                        </td>
                                                        <td>{{ $wo->assets->name ?? '-' }}</td>
                                                        <td>{{ dateFormat($wo->due_date) }}</td>
                                                        <td>{{ ucfirst($wo->priority) }}</td>
                                                        <td>
                                                            <span
                                                                class="badge text-bg-{{ $wo->status == 'completed' ? 'success' : 'warning' }}">
                                                                {{ ucfirst($wo->status) }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('workorder.show', encrypt($wo->id)) }}"
                                                                class="btn btn-sm btn-link">
                                                                <i data-feather="eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="7" class="text-center py-4">
                                                            {{ __('No work orders assigned.') }}</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="d-flex wizard justify-content-between flex-wrap gap-2 mt-3">
                                    <div class="first">
                                        <a href="javascript:void(0);" class="btn btn-secondary">{{ __('First') }}</a>
                                    </div>
                                    <div class="d-flex">
                                        <div class="previous me-2">
                                            <a href="javascript:void(0);"
                                                class="btn btn-secondary">{{ __('Back To Previous') }}</a>
                                        </div>
                                        <div class="next">
                                            <a href="javascript:void(0);"
                                                class="btn btn-secondary">{{ __('Next Step') }}</a>
                                        </div>
                                    </div>
                                    <div class="last">
                                        <a href="javascript:void(0);" class="btn btn-secondary">{{ __('Finish') }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script-page')
    <script src="{{ asset('assets/js/plugins/wizard.min.js') }}"></script>
    <script>
        new Wizard('#employeewizard', {
            validate: false,
            progress: true
        });
    </script>
@endpush
