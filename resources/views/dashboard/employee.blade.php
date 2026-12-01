@extends('layouts.app')
@section('page-title')
    {{ __('Dashboard') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item" aria-current="page">{{ __('Dashboard') }}</li>
@endsection
<style>
    #calendar {
        height: 350px !important;
        overflow-y: auto;
    }
</style>

@section('content')
    <div class="row">
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-secondary">
                                <i class="ti ti-location f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Total WO Request') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0">{{ $result['totalWORequest'] }}
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-primary">
                                <i class="ti ti-file-text f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Today WO Request') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0">{{ $result['todayWORequest'] }}
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-warning">
                                <i class="ti ti-tag f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Total Work Order') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0">{{ $result['totalWorkOrder'] }}
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-info">
                                <i class="ti ti-credit-card f-24"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">{{ __('Today Work Order') }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="mb-0">{{ $result['todayWorkOrder'] }}
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-4">

            <div class="col-lg-6">

                {{-- Current Week WO Requests --}}
                <div class="card">
                    <div class="card-header">
                        <h5>{{ __('Current Week WO Requests') }}</h5>
                    </div>

                    <div class="card-body pt-0 table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>{{ __('Employee') }}</th>
                                    <th>{{ __('Asset') }}</th>
                                    <th>{{ __('Priority') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Due Date') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($result['currentWeekWORequests'] as $request)
                                    <tr>
                                        <td>{{ $request->assigned->name ?? '-' }}</td>
                                        <td>{{ $request->assets->name ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-info">
                                                {{ ucfirst($request->priority) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">
                                                {{ ucwords(str_replace('_', ' ', $request->status)) }}
                                            </span>
                                        </td>
                                        <td>{{ !empty($request->due_date) ? DateFormat($request->due_date) : '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            {{ __('No Data Found') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Current Week Work Orders --}}
                <div class="card mt-3">
                    <div class="card-header">
                        <h5>{{ __('Current Week Work Orders') }}</h5>
                    </div>

                    <div class="card-body pt-0 table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>{{ __('WO ID') }}</th>
                                    <th>{{ __('Employee') }}</th>
                                    <th>{{ __('Asset') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Due Date') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($result['currentWeekWorkOrders'] as $workOrder)
                                    <tr>
                                        <td>{{ $workOrder->wo_id ?? '-' }}</td>
                                        <td>{{ $workOrder->assigned->name ?? '-' }}</td>
                                        <td>{{ $workOrder->assets->name ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-success">
                                                {{ ucwords(str_replace('_', ' ', $workOrder->status)) }}
                                            </span>
                                        </td>
                                        <td>{{ !empty($workOrder->due_date) ? DateFormat($workOrder->due_date) : '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            {{ __('No Data Found') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <div class="col-lg-6">

                <div class="card h-100">
                    <div class="card-header">
                        <div class="float-end">
                            @if ($result['status'] == 1)
                                <a class="btn btn-secondary customModal" data-bs-toggle="tooltip" data-size="md"
                                    data-bs-original-title="{{ __('Clock In') }}" href="#"
                                    data-url="{{ route('employee.clock', encrypt(\Auth::user()->id)) }}"
                                    data-title="{{ __('Clock In') }}">
                                    {{ __('Clock In') }}
                                </a>
                            @else
                                <a href="{{ route('clock.in.out', encrypt(0)) }}" class="btn btn-danger">
                                    {{ __('Clock Out') }}
                                </a>
                            @endif
                        </div>

                        <h5>{{ __('Calendar') }}</h5>
                    </div>

                    <div class="card-body p-2">
                        <div id="calendar" class="calendar"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="calendar-modal" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header justify-content-between align-items-center">
                        <h3 class="calendar-modal-title f-w-600 text-truncate">Modal title</h3>
                        <a href="#" class="avtar avtar-s btn-link-danger btn-pc-default" data-bs-dismiss="modal">
                            <i class="ti ti-x f-20"></i>
                        </a>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="avtar avtar-xs bg-light-secondary">
                                    <i class="ti ti-heading f-20"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="mb-1"><b>Title</b></h5>
                                <p class="pc-event-title text-muted"></p>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="avtar avtar-xs bg-light-danger">
                                    <i class="ti ti-calendar-event f-20"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="mb-1"><b>Start Date</b></h5>
                                <p class="pc-event-date text-muted"></p>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="avtar avtar-xs bg-light-warning">
                                    <i class="ti ti-calendar-time f-20"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="mb-1"><b>End Date</b></h5>
                                <p class="pc-event-time text-muted"></p>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer justify-content-between">
                        <ul class="list-inline me-auto mb-0">
                            <li class="list-inline-item align-bottom">
                                <a href="#" id="pc_event_show"
                                    class="avtar avtar-s btn-link-warning btn-pc-default text-warning bg-light-warning"
                                    data-bs-toggle="tooltip">
                                    <i class="ti ti-eye f-18"></i>
                                </a>

                            </li>
                        </ul>
                        <div class="flex-grow-1 text-end">
                            <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">{{ __('Close') }}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script-page')
    <script>
        var eventData = {!! json_encode($result['calendar']) !!};
    </script>
    <script src="{{ asset('assets/js/plugins/index.global.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/calendar.js') }}"></script>
@endpush
