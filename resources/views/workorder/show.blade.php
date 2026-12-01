@extends('layouts.app')
@section('page-title')
    {{ __('Workorder') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('workorder.index') }}">{{ __('Workorder') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ workOrderPrefix() . $workorder->wo_id }}</a>
        </li>
    </ul>
@endsection
@php
    $admin_logo = getSettingsValByName('company_logo');
    $settings = settings();
@endphp
@push('script-page')
    <script>
        $(document).on('click', '.print', function() {
            var printContents = document.getElementById('invoice-print').innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            $('.invoice-action').addClass('d-none');
            window.print();
            $('.invoice-action').removeClass('d-none');
            document.body.innerHTML = originalContents;
        });

        $(document).on('click', '.estimationStatusChange', function() {
            var estimationStatus = this.value;
            var estimationUrl = $(this).data('url');
            $.ajax({
                url: estimationUrl + '?status=' + estimationStatus,
                type: 'GET',
                cache: false,
                success: function(data) {
                    location.reload();
                },
            });
        });
    </script>
@endpush
@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-tabs profile-tabs border-bottom mb-3 d-print-none" id="myTab" role="tablist">
                        {{-- <li class="nav-item">
                            <a class="nav-link active" id="profile-tab-11" data-bs-toggle="tab" href="#profile-11"
                                role="tab" aria-selected="true">
                                {{ __('Services and Parts') }}
                            </a>
                        </li> --}}
                        <li class="nav-item">
                            <a class="nav-link active" id="profile-tab-1" data-bs-toggle="tab" href="#profile-1"
                                role="tab" aria-selected="true">
                                {{ __('Services and Parts') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="profile-tab-2" data-bs-toggle="tab" href="#profile-2" role="tab"
                                aria-selected="true">
                                {{ __('Service Tasks') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="profile-tab-3" data-bs-toggle="tab" href="#profile-3" role="tab"
                                aria-selected="true">
                                {{ __('Service Appointment') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="profile-tab-4" data-bs-toggle="tab" href="#profile-4" role="tab"
                                aria-selected="true">
                                {{ __('Trips') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="profile-tab-5" data-bs-toggle="tab" href="#profile-5" role="tab"
                                aria-selected="true">
                                {{ __('Time Sheets') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="profile-tab-6" data-bs-toggle="tab" href="#profile-6" role="tab"
                                aria-selected="true">
                                {{ __('Feedback') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="profile-tab-7" data-bs-toggle="tab" href="#profile-7" role="tab"
                                aria-selected="true">
                                {{ __('Attachment') }}
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content">


                        {{-- <div class="tab-pane show active" id="profile-1" role="tabpanel" aria-labelledby="profile-tab-1">
                            <div class="card border">


                            </div>
                        </div> --}}
                        <div class="tab-pane show active" id="profile-1" role="tabpanel" aria-labelledby="profile-tab-1">
                            <div class="card border">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <h5 class="mb-0">{{ __('Services and Parts') }}</h5>
                                        </div>
                                        <div class="col-sm-6 text-sm-end">
                                            <a href="javascript:void(0);" class="avtar avtar-s btn-link-secondary print"
                                                data-bs-toggle="tooltip" data-bs-original-title="{{ __('Download') }}">
                                                <i class="ph-duotone ph-printer f-22"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" id="invoice-print">


                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-12 ">
                                                <div class="row align-items-center g-3">
                                                    <div class="col-sm-6 ">
                                                        <div
                                                            class="d-flex align-items-center mb-2 navbar-brand img-fluid invoice-logo">
                                                            <img src="{{ asset(Storage::url('upload/logo/')) . '/' . (isset($admin_logo) && !empty($admin_logo) ? $admin_logo : 'logo.png') }}"
                                                                class="img-fluid brand-logo" alt="images" />
                                                        </div>
                                                        <p class="mb-0">{{ workOrderPrefix() . $workorder->wo_id }}</p>
                                                    </div>
                                                    <div class="col-sm-6 text-sm-end">

                                                        <h6>
                                                            {{ __('Assign To') }} :
                                                            <span
                                                                class="text-muted f-w-400">{{ !empty($workorder->assigned) ? $workorder->assigned->name : '-' }}
                                                            </span>
                                                        </h6>
                                                        <h6>
                                                            {{ __('Asset') }} :
                                                            <span
                                                                class="text-muted f-w-400">{{ !empty($workorder->assets) ? $workorder->assets->name : '-' }}</span>
                                                        </h6>
                                                        <h6>
                                                            {{ __('Type') }} :
                                                            <span
                                                                class="text-muted f-w-400">{{ !empty($workorder->types) ? $workorder->types->type : '-' }}</span>
                                                        </h6>
                                                        <h6>
                                                            {{ __('Due Date') }} :
                                                            <span
                                                                class="text-muted f-w-400">{{ dateFormat($workorder->due_date) }}</span>
                                                        </h6>
                                                        <h6>
                                                            {{ __('Status') }} :
                                                            <span class="text-muted f-w-400">
                                                                @if ($workorder->status == 'pending')
                                                                    <span
                                                                        class="badge text-bg-warning">{{ \App\Models\Estimation::status()[$workorder->status] }}</span>
                                                                @elseif($workorder->status == 'on_hold')
                                                                    <span
                                                                        class="badge text-bg-primary">{{ \App\Models\Estimation::status()[$workorder->status] }}</span>
                                                                @elseif($workorder->status == 'approved' || $workorder->status == 'completed')
                                                                    <span
                                                                        class="badge text-bg-success">{{ \App\Models\Estimation::status()[$workorder->status] }}</span>
                                                                @else
                                                                    <span
                                                                        class="badge text-bg-danger">{{ \App\Models\Estimation::status()[$workorder->status] }}</span>
                                                                @endif
                                                            </span>
                                                        </h6>
                                                        <h6>
                                                            {{ __('Priority') }} :
                                                            <span class="text-muted f-w-400">
                                                                @if ($workorder->priority == 'low')
                                                                    <span
                                                                        class="badge text-bg-primary">{{ \App\Models\WORequest::priority()[$workorder->priority] }}</span>
                                                                @elseif($workorder->priority == 'medium')
                                                                    <span
                                                                        class="badge text-bg-info">{{ \App\Models\WORequest::priority()[$workorder->priority] }}</span>
                                                                @elseif($workorder->priority == 'high')
                                                                    <span
                                                                        class="badge text-bg-warning">{{ \App\Models\WORequest::priority()[$workorder->priority] }}</span>
                                                                @elseif($workorder->priority == 'critical')
                                                                    <span
                                                                        class="badge text-bg-danger">{{ \App\Models\WORequest::priority()[$workorder->priority] }}</span>
                                                                @endif
                                                            </span>
                                                        </h6>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 col-md-4">
                                                <div class="border rounded p-3">
                                                    <h6 class="mb-0">{{ __('From') }} :</h6>
                                                    <h5>{{ $settings['company_name'] }}</h5>
                                                    <p class="mb-0">{{ $settings['company_phone'] }}</p>
                                                    <p class="mb-0">{{ $settings['company_email'] }}</p>
                                                </div>
                                            </div>
                                            <div
                                                class="col-sm-4 col-md {{ !empty($workorder->clients->clients->billing_address) ? '4' : '6' }}">
                                                <div class="border rounded p-3">
                                                    <h6 class="mb-0">{{ __('To') }} :</h6>
                                                    <h5>{{ !empty($invoice) && !empty($invoice->Customer) ? $invoice->Customer->name : '' }}
                                                    </h5>
                                                    <p class="mb-0">
                                                        {{ !empty($workorder->clients) ? $workorder->clients->name : '' }}
                                                        ({{ !empty($workorder->clients) && !empty($workorder->clients->clients) ? $workorder->clients->clients->company : '' }})
                                                    </p>

                                                    <p class="mb-0">
                                                        {{ !empty($workorder->clients) ? $workorder->clients->phone_number : '' }}
                                                    </p>

                                                    <p class="mb-0">
                                                    <h6 class="mt-10 text-primary">{{ __('Service Address') }}:</h6>

                                                    {{ !empty($workorder->clients) && !empty($workorder->clients->clients) ? $workorder->clients->clients->service_address : '' }}
                                                    @if (
                                                        !empty($workorder->clients) &&
                                                            !empty($workorder->clients->clients) &&
                                                            !empty($workorder->clients->clients->service_city))
                                                        <br> {{ $workorder->clients->clients->service_city }}
                                                        , {{ $workorder->clients->clients->service_state }}
                                                        , {{ $workorder->clients->clients->service_country }},
                                                        {{ $workorder->clients->clients->service_zip_code }}
                                                    @endif
                                                    </p>
                                                </div>
                                            </div>

                                            @if (!empty($workorder->clients->clients->billing_address))
                                                <div class="col-sm-12 col-md-4">
                                                    <div class="border rounded p-3">
                                                        <h6 class="mt-10 text-primary">{{ __('Billing Address') }}:</h6>

                                                        {{ !empty($workorder->clients) && !empty($workorder->clients->clients) ? $workorder->clients->clients->billing_address : '' }}
                                                        @if (
                                                            !empty($workorder->clients) &&
                                                                !empty($workorder->clients->clients) &&
                                                                !empty($workorder->clients->clients->billing_city))
                                                            <br> {{ $workorder->clients->clients->billing_city }}
                                                            , {{ $workorder->clients->clients->billing_state }}
                                                            , {{ $workorder->clients->clients->billing_country }},
                                                            {{ $workorder->clients->clients->billing_zip_code }}
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif

                                            <div class="col-12">
                                                <div class="table-responsive">
                                                    <table class="table table-hover mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th>{{ __('Service') }}</th>
                                                                <th>{{ __('Quantity') }}</th>
                                                                <th>{{ __('Description') }}</th>
                                                                <th>{{ __('Amount') }}</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>

                                                            @foreach ($workorder->services as $service)
                                                                <tr>
                                                                    <td>{{ !empty($service->serviceParts) ? $service->serviceParts->title : '-' }}
                                                                    </td>
                                                                    <td>{{ $service->quantity }}
                                                                        {{ !empty($service->serviceParts) ? $service->serviceParts->unit : '' }}
                                                                    </td>
                                                                    <td>{{ !empty($service->description) ? $service->description : '-' }}
                                                                    </td>
                                                                    <td>{{ priceFormat($service->amount) }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="text-start">
                                                    <hr class="mb-2 mt-1 border-secondary border-opacity-50" />
                                                </div>
                                            </div>



                                            <div class="col-12 mt-5">
                                                <div class="table-responsive">
                                                    <table class="table table-hover mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th>{{ __('Part') }}</th>
                                                                <th>{{ __('Quantity') }}</th>
                                                                <th>{{ __('Description') }}</th>
                                                                <th>{{ __('Amount') }}</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($workorder->parts as $part)
                                                                <tr>
                                                                    <td>
                                                                        {{ !empty($part->serviceParts) ? $part->serviceParts->title : '-' }}
                                                                    </td>
                                                                    <td>{{ $part->quantity }}
                                                                        {{ !empty($part->serviceParts) ? $part->serviceParts->unit : '' }}
                                                                    </td>
                                                                    <td>{{ !empty($part->description) ? $part->description : '-' }}
                                                                    </td>
                                                                    <td>{{ priceFormat($part->amount) }}</td>

                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="text-start">
                                                    <hr class="mb-2 mt-1 border-secondary border-opacity-50" />
                                                </div>
                                            </div>

                                            <div class="card-body p-3">
                                                <div class="rounded p-3 bg-light-secondary">
                                                    <div class="row justify-content-end">
                                                        <div class="col-auto">
                                                            <div class="table-responsive">
                                                                <table class="table table-borderless text-end mb-0">
                                                                    <tbody>

                                                                        <tr>
                                                                            <td class="pe-0 pt-0">

                                                                                <h4 class="text-primary m-r-10 ">
                                                                                    {{ __('Grand Total') }} :</h4>
                                                                            </td>
                                                                            <td class="ps-0 pt-0">

                                                                                <h4 class="text-primary">
                                                                                    {{ priceFormat($workorder->getWorkorderTotalAmount()) }}
                                                                                </h4>
                                                                            </td>
                                                                        </tr>

                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 text-dark">
                                                        @if (!empty($workorder->notes))
                                                            {{ __('Notes') }} : <p>{{ $workorder->notes }}</p>
                                                        @endif
                                                    </div>
                                                    @if (\Auth::user()->type == 'owner')
                                                        <div class="row mb-2">
                                                            @foreach ($status as $k => $val)
                                                                <div class="col-md-3 col-xxl-2">
                                                                    <div class="card border p-3">
                                                                        <div class="form-check">
                                                                            <input
                                                                                class="form-check-input estimationStatusChange"
                                                                                type="radio"
                                                                                value="{{ $k }}"
                                                                                {{ $workorder->status == $k ? 'checked' : '' }}
                                                                                id="{{ $val }}"
                                                                                data-url="{{ route('workorder.status', encrypt($workorder->id)) }}"
                                                                                name="status"></span>


                                                                            <label class="form-check-label d-block"
                                                                                for="{{ $val }}">
                                                                                <span
                                                                                    class="h5 mb-0 d-block mt-1">{{ $val }}</span>

                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane" id="profile-2" role="tabpanel" aria-labelledby="profile-tab-2">
                            <div class="card border">
                                <div class="card-header">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h5 class="mb-0">{{ __('Service Task List') }}</h5>
                                        </div>


                                        <div class="view-change col d-flex justify-content-end gap-2">

                                            <button class="btn btn-light btn-sm view-toggle active" data-view="kanban"
                                                title="Kanban View">
                                                <i class="ti ti-layout-kanban"></i>
                                            </button>

                                            <button class="btn btn-light btn-sm view-toggle " data-view="list"
                                                title="List View">
                                                <i class="ti ti-list"></i>
                                            </button>
                                        </div>

                                        <div class="col-auto text-sm-end">
                                            @if (Gate::check('create workorder service task'))
                                                <a class="btn btn-secondary btn-sm customModal mt-1" href="#"
                                                    data-url="{{ route('workorder.service.task.create', encrypt($workorder->id)) }}"
                                                    data-size="md" data-title="{{ __('Create Service Task') }}">
                                                    <i class="ti ti-circle-plus align-text-bottom"></i>
                                                    {{ __('Create Task') }}
                                                </a>
                                            @endif
                                        </div>


                                    </div>
                                </div>


                                <div class="card-body pt-0 list-view d-none" id="list-view">
                                    <div class="dt-responsive table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('Service') }}</th>
                                                    <th>{{ __('Service Task') }}</th>
                                                    <th>{{ __('Task Duration') }}</th>
                                                    <th>{{ __('Description') }}</th>
                                                    <th>{{ __('Status') }}</th>
                                                    @if (Gate::check('edit workorder service task') ||
                                                            Gate::check('delete workorder service task') ||
                                                            \Auth::user()->type == 'employee')
                                                        <th>#</th>
                                                    @endif
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($workorder->tasks as $task)
                                                    <tr>
                                                        <td>{{ !empty($task->services) ? $task->services->title : '-' }}
                                                        </td>
                                                        <td>{{ $task->service_task }}</td>
                                                        <td>{{ $task->duration }}</td>
                                                        <td>{{ $task->description }}</td>
                                                        <td>
                                                            @if ($task->status == 'pending')
                                                                <span
                                                                    class="badge text-bg-warning">{{ \App\Models\WOServiceTask::status()[$task->status] }}</span>
                                                            @elseif($task->status == 'in_progress')
                                                                <span
                                                                    class="badge text-bg-primary">{{ \App\Models\WOServiceTask::status()[$task->status] }}</span>
                                                            @elseif($task->status == 'on_hold')
                                                                <span
                                                                    class="badge text-bg-danger">{{ \App\Models\WOServiceTask::status()[$task->status] }}</span>
                                                            @elseif($task->status == 'completed')
                                                                <span
                                                                    class="badge text-bg-success">{{ \App\Models\WOServiceTask::status()[$task->status] }}</span>
                                                            @endif
                                                        </td>
                                                        @if (Gate::check('edit workorder service task') ||
                                                                Gate::check('delete workorder service task') ||
                                                                \Auth::user()->type == 'employee')
                                                            <td>
                                                                <div class="cart-action">
                                                                    {!! Form::open([
                                                                        'method' => 'DELETE',
                                                                        'route' => ['workorder.service.task.destroy', encrypt($workorder->id), encrypt($task->id)],
                                                                    ]) !!}

                                                                    @can('edit workorder service task')
                                                                        <a class="avtar avtar-xs btn-link-secondary text-secondary customModal"
                                                                            data-bs-toggle="tooltip" data-size="md"
                                                                            data-bs-original-title="{{ __('Edit') }}"
                                                                            href="#"
                                                                            data-url="{{ route('workorder.service.task.edit', [encrypt($workorder->id), encrypt($task->id)]) }}"
                                                                            data-title="{{ __('Edit Task') }}"> <i
                                                                                data-feather="edit"></i></a>
                                                                    @endcan
                                                                    @can('delete workorder service task')
                                                                        <a class=" avtar avtar-xs btn-link-danger text-danger confirm_dialog"
                                                                            data-bs-toggle="tooltip"
                                                                            data-bs-original-title="{{ __('Detete') }}"
                                                                            href="#"> <i data-feather="trash-2"></i></a>
                                                                    @endcan
                                                                    @if (\Auth::user()->type == 'employee')
                                                                        <a class="avtar avtar-xs btn-link-secondary text-secondary customModal"
                                                                            data-bs-toggle="tooltip" data-size="md"
                                                                            data-bs-original-title="{{ __('Change Status') }}"
                                                                            href="#"
                                                                            data-url="{{ route('workorder.service.task.edit', [encrypt($workorder->id), encrypt($task->id)]) }}"
                                                                            data-title="{{ __('Change Status') }}"> <i
                                                                                data-feather="refresh-cw"></i></a>
                                                                    @endif
                                                                    {!! Form::close() !!}
                                                                </div>
                                                            </td>
                                                        @endif

                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="card-body kanban-view" id="kanban-view">
                                    <div class="tab-content">
                                        <div class="pc-kanban-wrapper" data-plugin="dragula">
                                            @foreach ($stages as $key => $label)
                                                @php
                                                    $taskStatus = taskStatus($key, $workorder->id);
                                                @endphp

                                                <div class="pc-kanban-column kanban-column">
                                                    <div class="pc-kanban-header">
                                                        <h4>{{ $label }} &nbsp;<span
                                                                class="countTodo counts">({{ $taskStatus->count() }})</span>
                                                        </h4>

                                                    </div>

                                                    <div class="pc-kanban-body">
                                                        <div class="pc-kanban-cards" id="applicant-{{ $key }}"
                                                            data-stageId="{{ $key }}">
                                                            @foreach ($taskStatus as $task)
                                                                <div class="card border"
                                                                    data-applicantId="{{ $task->id }}">

                                                                    <div class="card-header pt-2 pb-2 d-flex">
                                                                        <div class="col mt-2">
                                                                            <h5 class="mb-1 text-truncate">
                                                                                {{ $task->service_task }}</h5>
                                                                        </div>
                                                                        <div class="float-end">
                                                                            @if (Gate::check('edit workorder service task') ||
                                                                                    Gate::check('delete workorder service task') ||
                                                                                    \Auth::user()->type == 'employee')
                                                                                <div class="dropdown">
                                                                                    <a class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
                                                                                        href="#"
                                                                                        data-bs-toggle="dropdown"
                                                                                        aria-haspopup="true"
                                                                                        aria-expanded="false">
                                                                                        <i class="ti ti-dots f-18"></i>
                                                                                    </a>
                                                                                    <div
                                                                                        class="dropdown-menu dropdown-menu-end drop-kanban">
                                                                                        @can('edit workorder service task')
                                                                                            <a class="dropdown-item customModal"
                                                                                                data-bs-toggle="tooltip"
                                                                                                data-size="md"
                                                                                                data-bs-original-title="{{ __('Edit') }}"
                                                                                                data-title="{{ __('Edit Task') }}"
                                                                                                href="#"
                                                                                                data-url="{{ route('workorder.service.task.edit', [encrypt($workorder->id), encrypt($task->id)]) }}"><i
                                                                                                    data-feather="edit">
                                                                                                </i>{{ __('Edit') }}</a>
                                                                                        @endcan

                                                                                        @can('delete workorder service
                                                                                            task')
                                                                                            {!! Form::open([
                                                                                                'method' => 'DELETE',
                                                                                                'route' => ['workorder.service.task.destroy', encrypt($workorder->id), encrypt($task->id)],
                                                                                                'id' => 'user-' . $task->id,
                                                                                            ]) !!}
                                                                                            <a
                                                                                                class="dropdown-item confirm_dialog"href="#"><i
                                                                                                    data-feather="trash-2"></i>{{ __('Delete') }}</a>
                                                                                            {!! Form::close() !!}
                                                                                        @endcan
                                                                                        @if (\Auth::user()->type == 'employee')
                                                                                            <a class="dropdown-item"
                                                                                                href="{{ route('workorder.service.task.edit', [encrypt($workorder->id), encrypt($task->id)]) }}"><i
                                                                                                    data-feather="eye">
                                                                                                </i>{{ __('Details') }}</a>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                            @endif
                                                                        </div>

                                                                    </div>
                                                                    <div class="card-body px-3 py-3">

                                                                        <div class="link-secondary text-sm mt-1">
                                                                            <i
                                                                                class="material-icons-two-tone text-secondary f-16 me-1">star_rate</i>
                                                                            <span>{{ __('Service') }} : </span>
                                                                            {{ !empty($task->services) ? $task->services->title : '-' }}
                                                                        </div>

                                                                        <div class="link-secondary text-sm mt-1">
                                                                            <i
                                                                                class="material-icons-two-tone text-secondary f-16 me-1">comment</i>
                                                                            <span>{{ __('Duration') }} : </span>
                                                                            {{ $task->duration }}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                    </div>
                                </div>

                            </div>

                        </div>

                        <div class="tab-pane" id="profile-3" role="tabpanel" aria-labelledby="profile-tab-3">
                            <div class="card border">
                                <div class="card-header">
                                    <div class="row align-items-center">
                                        <div class="col-sm-6">
                                            <h5 class="mb-0">{{ __('Service Appointment List') }}</h5>
                                        </div>
                                        <div class="col-sm-6 text-sm-end">
                                            @if (Gate::check('create service appointment'))
                                                <a class="btn btn-secondary btn-sm me-2 customModal " href="#"
                                                    data-url="{{ route('workorder.service.appointment', encrypt($workorder->id)) }}"
                                                    data-size="md" data-title="{{ __('Service Appointment') }}">
                                                    {{ __('Service Appointment') }}
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body pt-0">
                                    <div class="dt-responsive table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('Start Date') }}</th>
                                                    <th>{{ __('Start Time') }}</th>
                                                    <th>{{ __('End Date') }}</th>
                                                    <th>{{ __('End Time') }}</th>
                                                    <th>{{ __('Status') }}</th>
                                                    <th>{{ __('Description') }}</th>
                                                    @if (Gate::check('delete service appointment'))
                                                        <th>#</th>
                                                    @endif
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $appointment=$workorder->appointments; @endphp
                                                @if (!empty($appointment))
                                                    <tr>
                                                        <td>{{ dateFormat($appointment->start_date) }}</td>
                                                        <td>{{ timeFormat($appointment->start_time) }}</td>
                                                        <td>{{ dateFormat($appointment->end_date) }}</td>
                                                        <td>{{ timeFormat($appointment->end_time) }}</td>

                                                        <td>
                                                            @if (in_array($appointment->status, ['pending', 'on_hold']))
                                                                <span
                                                                    class="badge text-bg-warning">{{ \App\Models\WOServiceAppointment::status()[$appointment->status] }}</span>
                                                            @elseif(in_array($appointment->status, ['schedule', 'reschedule']))
                                                                <span
                                                                    class="badge text-bg-primary">{{ \App\Models\WOServiceAppointment::status()[$appointment->status] }}</span>
                                                            @elseif($appointment->status == 'dispatched')
                                                                <span
                                                                    class="badge text-bg-info">{{ \App\Models\WOServiceAppointment::status()[$appointment->status] }}</span>
                                                            @elseif($appointment->status == 'completed')
                                                                <span
                                                                    class="badge text-bg-success">{{ \App\Models\WOServiceAppointment::status()[$appointment->status] }}</span>
                                                            @else
                                                                <span
                                                                    class="badge text-bg-danger">{{ \App\Models\WOServiceAppointment::status()[$appointment->status] }}</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ !empty($appointment->notes) ? $appointment->notes : '-' }}
                                                        </td>
                                                        @if (Gate::check('delete service appointment'))
                                                            <td>
                                                                <div class="cart-action">
                                                                    {!! Form::open([
                                                                        'method' => 'DELETE',
                                                                        'route' => ['workorder.service.appointment.destroy', encrypt($workorder->id)],
                                                                    ]) !!}
                                                                    @can('delete service appointment')
                                                                        <a class=" avtar avtar-xs btn-link-danger text-danger confirm_dialog"
                                                                            data-bs-toggle="tooltip"
                                                                            data-bs-original-title="{{ __('Detete') }}"
                                                                            href="#"> <i data-feather="trash-2"></i></a>
                                                                    @endcan
                                                                    {!! Form::close() !!}
                                                                </div>
                                                            </td>
                                                        @endif

                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane" id="profile-4" role="tabpanel" aria-labelledby="profile-tab-4">
                            <div class="card border">
                                <div class="card-header">
                                    <div class="row align-items-center">
                                        <div class="col-sm-6">
                                            <h5 class="mb-0">{{ __('Trips List') }}</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body pt-0">
                                    <div class="dt-responsive table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('Trip No.') }}</th>
                                                    <th>{{ __('Workorder') }}</th>
                                                    <th>{{ __('User') }}</th>
                                                    <th>{{ __('Start Time') }}</th>
                                                    <th>{{ __('End Time') }}</th>
                                                    <th>{{ __('Distance (KM)') }}</th>
                                                    <th>{{ __('Description') }}</th>
                                                    @if (Gate::check('edit trip') || Gate::check('delete trip'))
                                                        <th>{{ __('Action') }}</th>
                                                    @endif
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($trips as $trip)
                                                    <tr>
                                                        <td>{{ tripPrefix() . $trip->trip_id }}</td>
                                                        <td>{{ !empty($trip->workOrders) ? workOrderPrefix() . $trip->workOrders->wo_id : '-' }}
                                                        </td>
                                                        <td>{{ !empty($trip->users) ? $trip->users->name : '-' }}</td>
                                                        <td>{{ dateformat($trip->start_time) . ' ' . timeformat($trip->start_time) }}
                                                        </td>
                                                        <td>{{ dateformat($trip->end_time) . ' ' . timeformat($trip->end_time) }}
                                                        </td>
                                                        <td>{{ $trip->distance }}</td>
                                                        <td>{{ $trip->description }}</td>

                                                        @if (Gate::check('edit trip') || Gate::check('delete trip'))
                                                            <td>
                                                                <div class="cart-action">
                                                                    {!! Form::open(['method' => 'DELETE', 'route' => ['trip.destroy', encrypt($trip->id)]]) !!}
                                                                    @can('edit trip')
                                                                        <a class="avtar avtar-xs btn-link-secondary text-secondary customModal"
                                                                            data-bs-toggle="tooltip" data-size="lg"
                                                                            data-bs-original-title="{{ __('Edit') }}"
                                                                            href="#"
                                                                            data-url="{{ route('trip.edit', encrypt($trip->id)) }}"
                                                                            data-title="{{ __('Edit trip') }}"> <i
                                                                                data-feather="edit"></i>
                                                                        </a>
                                                                    @endcan
                                                                    @can('delete trip')
                                                                        <a class=" avtar avtar-xs btn-link-danger text-danger confirm_dialog"
                                                                            data-bs-toggle="tooltip"
                                                                            data-bs-original-title="{{ __('Detete') }}"
                                                                            href="#"> <i data-feather="trash-2"></i></a>
                                                                    @endcan
                                                                    {!! Form::close() !!}
                                                                </div>

                                                            </td>
                                                        @endif
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane" id="profile-5" role="tabpanel" aria-labelledby="profile-tab-5">
                            <div class="card border">
                                <div class="card-header">
                                    <div class="row align-items-center">
                                        <div class="col-sm-6">
                                            <h5 class="mb-0">{{ __('Time Sheets') }}</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body pt-0">
                                    <div class="dt-responsive table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('Employee') }}</th>
                                                    <th>{{ __('Clock In Date') }}</th>
                                                    <th>{{ __('Clock In') }}</th>
                                                    <th>{{ __('Clock Out Date') }}</th>
                                                    <th>{{ __('Clock Out') }}</th>
                                                    @if (Gate::check('edit attendance') || Gate::check('delete attendance'))
                                                        <th>{{ __('Action') }}</th>
                                                    @endif
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($attendances as $attendance)
                                                    <tr>
                                                        <td>{{ !empty($attendance->employees) ? $attendance->employees->name : '-' }}
                                                        </td>
                                                        <td>{{ dateFormat($attendance->start_time) }} </td>
                                                        <td>{{ timeFormat($attendance->start_time) }} </td>
                                                        <td>{{ !empty($attendance->end_time) ? dateFormat($attendance->end_time) : '-' }}
                                                        <td>{{ !empty($attendance->end_time) ? timeFormat($attendance->end_time) : '-' }}
                                                        </td>
                                                        @if (Gate::check('edit attendance') || Gate::check('delete attendance'))
                                                            <td>
                                                                <div class="cart-action">
                                                                    {!! Form::open(['method' => 'DELETE', 'route' => ['attendance.destroy', encrypt($attendance->id)]]) !!}
                                                                    @can('edit attendance')
                                                                        <a class="avtar avtar-xs btn-link-secondary text-secondary customModal"
                                                                            data-bs-toggle="tooltip" data-size="md"
                                                                            data-bs-original-title="{{ __('Edit') }}"
                                                                            href="#"
                                                                            data-url="{{ route('attendance.edit', encrypt($attendance->id)) }}"
                                                                            data-title="{{ __('Edit attendance') }}"> <i
                                                                                data-feather="edit"></i></a>
                                                                    @endcan
                                                                    @can('delete attendance')
                                                                        <a class=" avtar avtar-xs btn-link-danger text-danger confirm_dialog"
                                                                            data-bs-toggle="tooltip"
                                                                            data-bs-original-title="{{ __('Detete') }}"
                                                                            href="#"> <i data-feather="trash-2"></i></a>
                                                                    @endcan
                                                                    {!! Form::close() !!}
                                                                </div>

                                                            </td>
                                                        @endif
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane" id="profile-6" role="tabpanel" aria-labelledby="profile-tab-6">
                            <div class="card border">
                                <div class="card-body">

                                    <div class="feedback-list" style="max-height: 350px; overflow-y: auto;">
                                        @foreach ($workorder->feedbackS as $feedback)
                                            <div class="bg-light rounded p-3 mb-3">
                                                <div class="d-flex align-items-start mb-2">
                                                    <div class="flex-shrink-0">
                                                        <img class="rounded-circle img-fluid"
                                                            style="width: 40px; height: 40px; object-fit: cover;"
                                                            src="{{ !empty($feedback->users) ? $profile . '/' . $feedback->users->profile : $profile . '/avatar.png' }}"
                                                            alt="User image">
                                                    </div>

                                                    <div class="flex-grow-1 mx-3">
                                                        <div
                                                            class="d-flex flex-wrap align-items-center justify-content-between">
                                                            <h6 class="mb-0 fw-bold">
                                                                {{ !empty($feedback->users) ? $feedback->users->name : __('Unknown User') }}
                                                            </h6>
                                                            <span class="text-muted small d-flex align-items-center">
                                                                <i class="fas fa-circle text-success f-8 me-2"></i>
                                                                {{ dateFormat($feedback->date) }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <p class="text-muted mb-0">
                                                    {{ $feedback->description }}
                                                </p>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="card-body border-top">
                                    {{ Form::open(['url' => 'feedback', 'method' => 'post']) }}
                                    <div class="d-flex align-items-start">
                                        <div class="flex-shrink-0">
                                            <img class="rounded-circle d-none d-sm-inline-block me-2"
                                                style="width: 40px; height: 40px; object-fit: cover;"
                                                src="{{ !empty($user->profile) ? $profile . '/' . $user->profile : $profile . '/avatar.png' }}"
                                                alt="User image">
                                        </div>

                                        <div class="flex-grow-1">
                                            <div class="form-floating">
                                                {!! Form::textarea('description', null, [
                                                    'class' => 'form-control',
                                                    'id' => 'floatingaddcomment',
                                                    'placeholder' => __('Write a comment...'),
                                                    'rows' => 2,
                                                    'required' => 'required',
                                                    'style' => 'resize:none;',
                                                ]) !!}
                                                <label for="floatingaddcomment">{{ __('Write a comment...') }}</label>
                                                {!! Form::hidden('wo_id', $workorder->id) !!}
                                            </div>
                                        </div>

                                        <div class="flex-shrink-0 ms-2">
                                            <button class="btn btn-secondary btn-lg">{{ __('Comment') }}</button>
                                        </div>
                                    </div>
                                    {!! Form::close() !!}
                                </div>
                            </div>

                        </div>

                        <div class="tab-pane" id="profile-7" role="tabpanel" aria-labelledby="profile-tab-7">
                            <div class="card ">
                                <div class="card-body">
                                    {{ Form::open([
                                        'route' => ['attachment.detail', encrypt($workorder->id)],
                                        'method' => 'POST',
                                        'enctype' => 'multipart/form-data',
                                    ]) }}

                                    <div class="row">
                                        <div class="form-group col">
                                            {{ Form::label('title', __('Title'), ['class' => 'form-label']) }}
                                            {!! Form::text('title', null, [
                                                'class' => 'form-control',
                                                'placeholder' => 'Enter title',
                                                'required' => 'required',
                                            ]) !!}
                                        </div>
                                        <div class="form-group col">
                                            {{ Form::label('attachment', __('Attachment'), ['class' => 'form-label']) }}
                                            {!! Form::file('attachment', ['class' => 'form-control', 'required' => 'required']) !!}
                                        </div>
                                        <div class="form-group col">
                                            {{ Form::label('note', __('Note'), ['class' => 'form-label']) }}
                                            {!! Form::textarea('notes', null, ['class' => 'form-control', 'rows' => '1', 'placeholder' => 'Enter note']) !!}
                                        </div>
                                        <div class="col-auto mt-4">
                                            {{ Form::submit(__('Add'), ['class' => 'btn btn-secondary ml-10']) }}
                                        </div>
                                    </div>
                                    {!! Form::close() !!}
                                </div>

                                <div class="card-body">
                                    <div class="feedback-list" style="max-height: 350px; overflow-y: auto;">
                                        @foreach ($workorder->attachmentS as $feedback)
                                            <div class="bg-light rounded p-3 mb-3">
                                                <div class="d-flex align-items-start mb-2">

                                                    <div class="flex-shrink-0">
                                                        <img class="rounded-circle img-fluid"
                                                            style="width: 40px; height: 40px; object-fit: cover;"
                                                            src="{{ !empty($feedback->users) ? $profile . '/' . $feedback->users->profile : $profile . '/avatar.png' }}"
                                                            alt="User image">
                                                    </div>

                                                    <div class="flex-grow-1 ms-3">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <h6 class="mb-0 fw-bold">
                                                                {{ !empty($feedback->users) ? $feedback->users->name : __('Unknown User') }}
                                                            </h6>
                                                            <span class="text-muted small">
                                                                <i class="fas fa-circle text-success f-8 me-1"></i>
                                                                {{ dateFormat($feedback->date) }}
                                                            </span>
                                                        </div>

                                                        <div
                                                            class="d-flex justify-content-between align-items-center mt-1">
                                                            <p class="mb-0 text-muted">
                                                                {{ $feedback->title ?? '-' }}
                                                            </p>
                                                            <a href="{{ asset('/storage/upload/attachment/' . $feedback->attachment) }}"
                                                                target="_blank" class="text-decoration-none small">
                                                                <i class="ti ti-download"></i> {{ __('Download') }}
                                                            </a>
                                                        </div>

                                                        <p class="text-muted mt-2 mb-0">
                                                            {{ $feedback->notes ?? '-' }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- [ sample-page ] end -->
    </div>
@endsection
@push('script-page')
    <script src="{{ asset('assets/js/plugins/dragula.min.js') }}"></script>
    <script>
        $(document).on("click", ".view-toggle", function() {
            var view = $(this).data("view");

            // Toggle active button
            $(".view-toggle").removeClass("active btn-secondary").addClass("btn-light");
            $(this).removeClass("btn-light").addClass("active btn-secondary");

            if (view === "list") {
                $("#list-view").removeClass("d-none");
                $("#kanban-view").addClass("d-none");
            } else {
                $("#kanban-view").removeClass("d-none");
                $("#list-view").addClass("d-none");
            }
        });
    </script>

    <script>
        @can('change status wo task')
            (function($) {
                "use strict";

                var Kanban = function() {
                    this.$body = $("body")
                };

                Kanban.prototype.init = function() {
                    $('[data-plugin="dragula"]').each(function() {
                        var containerArr = [];

                        $(this).find('.pc-kanban-cards').each(function() {
                            containerArr.push(this);
                        });

                        dragula(containerArr).on('drop', function(el, targetResult, sourceResult, sibling) {

                            var applicantOrder = [];
                            $("#" + targetResult.id + " > div").each(function() {
                                applicantOrder[$(this).index()] = $(this).attr(
                                    'data-applicantId');
                            });

                            var applicantId = $(el).attr('data-applicantId');
                            var stageId = $(targetResult).attr('data-stageId');

                            let sourceCount = $("#" + sourceResult.id + " > div").length;
                            $("#" + sourceResult.id).closest('.kanban-column')
                                .find('.countTodo').text("(" + sourceCount + ")");

                            let targetCount = $("#" + targetResult.id + " > div").length;
                            $("#" + targetResult.id).closest('.kanban-column')
                                .find('.countTodo').text("(" + targetCount + ")");

                            console.log("Moved:", applicantId, "->", stageId, applicantOrder);


                            $.ajax({
                                url: '{{ route('sales.pipeline.order') }}',
                                type: 'POST',
                                data: {
                                    applicantId: applicantId,
                                    stageId: stageId,
                                    "_token": $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function(data) {
                                    toastrs("Success!", "Task moved to " + stageId +
                                        ".",
                                        "success");
                                },
                                error: function(xhr) {
                                    toastrs("Error!", "Something went wrong.", "error");
                                    console.error(xhr.responseText);
                                }
                            });
                        });
                    });
                };
                $.Dragula = new Kanban;
                $.Dragula.Constructor = Kanban;

            }(window.jQuery));

            (function($) {
                "use strict";
                $.Dragula.init()
            }(window.jQuery));
        @endcan
    </script>
@endpush
