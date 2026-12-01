@extends('layouts.app')
@section('page-title')
    {{ clientPrefix() }}{{ !empty($client->clients) ? $client->clients->client_id : '' }} {{ __('Details') }}
@endsection

@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('client.index') }}">{{ __('Client') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">
                {{ clientPrefix() }}{{ !empty($client->clients) ? $client->clients->client_id : '' }} {{ __('Details') }}
            </a>
        </li>
    </ul>
@endsection
@push('css-page')
    <style>
        #clientwizard .wizard-nav .nav-link.active {
            background: var(--bs-secondary) !important;
            color: #fff !important;
            border-color: var(--bs-secondary) !important;
        }

        #clientwizard #theme-progress-bar {
            background: var(--bs-secondary) !important;
            transition: width .3s ease, background-color .3s ease;
        }

        #clientwizard .wizard-nav .nav-link.done {
            background: var(--bs-success) !important;
            color: #fff !important;
        }

        #clientwizard .wizard-nav .nav-link {
            transition: all .3s ease;
        }
    </style>
@endpush
@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div id="clientwizard" class="form-wizard row justify-content-center">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body p-3">
                            <ul class="nav nav-pills nav-justified wizard-nav">

                                <li class="nav-item" data-target-form="#aboutForm">
                                    <a href="#aboutPane" data-bs-toggle="tab" data-toggle="tab" class="nav-link active">
                                        <i class="ph-duotone ph-user-circle"></i>
                                        <span class="d-none d-sm-inline">{{ __('About') }}</span>
                                    </a>
                                </li>

                                <li class="nav-item" data-target-form="#requestsForm">
                                    <a href="#requestsPane" data-bs-toggle="tab" data-toggle="tab"
                                        class="nav-link icon-btn">
                                        <i class="ph-duotone ph-file-text"></i>
                                        <span class="d-none d-sm-inline">{{ __('WO Requests') }}</span>
                                    </a>
                                </li>

                                <li class="nav-item" data-target-form="#estimationsForm">
                                    <a href="#estimationsPane" data-bs-toggle="tab" data-toggle="tab"
                                        class="nav-link icon-btn">
                                        <i class="ph-duotone ph-calculator"></i>
                                        <span class="d-none d-sm-inline">{{ __('Estimations') }}</span>
                                    </a>
                                </li>

                                <li class="nav-item" data-target-form="#workordersForm">
                                    <a href="#workordersPane" data-bs-toggle="tab" data-toggle="tab"
                                        class="nav-link icon-btn">
                                        <i class="ph-duotone ph-wrench"></i>
                                        <span class="d-none d-sm-inline">{{ __('Work Orders') }}</span>
                                    </a>
                                </li>

                                <li class="nav-item" data-target-form="#invoicesForm">
                                    <a href="#invoicesPane" data-bs-toggle="tab" data-toggle="tab"
                                        class="nav-link icon-btn">
                                        <i class="ph-duotone ph-receipt"></i>
                                        <span class="d-none d-sm-inline">{{ __('Invoices') }}</span>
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

                                <div class="tab-pane show active" id="aboutPane">
                                    <div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
                                        <div class="avtar avtar-xl bg-light-primary"
                                            style="width:56px;height:56px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:600;color:#4680ff;">
                                            {{ strtoupper(substr($client->name, 0, 1)) }}{{ strtoupper(substr(strstr($client->name, ' '), 1, 1)) }}
                                        </div>
                                        <div class="flex-grow-1">
                                            <h5 class="mb-1">{{ $client->name }}</h5>
                                            <div class="d-flex flex-wrap gap-3">
                                                <span class="text-muted small"><i
                                                        class="ph-duotone ph-envelope me-1"></i>{{ $client->email }}</span>
                                                <span class="text-muted small"><i
                                                        class="ph-duotone ph-phone me-1"></i>{{ $client->phone_number ?? '-' }}</span>
                                                @if (!empty($client->clients->company))
                                                    <span class="text-muted small"><i
                                                            class="ph-duotone ph-buildings me-1"></i>{{ $client->clients->company }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        @if (!empty($client->clients))
                                            <span class="badge text-bg-light text-dark border" style="cursor:pointer;"
                                                onclick="window.location.href='{{ route('client.index', encrypt($client->clients->client_id)) }}'">
                                                {{ clientPrefix() }}{{ $client->clients->client_id }}
                                            </span>
                                        @else
                                            <span class="badge text-bg-light text-dark border">
                                                -
                                            </span>
                                        @endif
                                    </div>


                                    <div class="row g-2 mb-4">
                                        <div class="col-6 col-md-3">
                                            <div class="bg-light-primary rounded p-3 text-center">
                                                <div class="text-muted small mb-1">{{ __('WO Requests') }}</div>
                                                <div class="h4 mb-0 text-primary">{{ $woRequests->count() }}</div>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="bg-light-success rounded p-3 text-center">
                                                <div class="text-muted small mb-1">{{ __('Estimations') }}</div>
                                                <div class="h4 mb-0 text-success">{{ $estimations->count() }}</div>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="bg-light-info rounded p-3 text-center">
                                                <div class="text-muted small mb-1">{{ __('Work Orders') }}</div>
                                                <div class="h4 mb-0 text-info">{{ $workorders->count() }}</div>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="bg-light-warning rounded p-3 text-center">
                                                <div class="text-muted small mb-1">{{ __('Invoices') }}</div>
                                                <div class="h4 mb-0 text-warning">{{ $invoices->count() }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <h6 class="text-muted text-uppercase small mb-3 mt-3">
                                        <i class="ph-duotone ph-user me-1"></i>{{ __('Personal Info') }}
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b>{{ __('Name') }}</b>
                                                <p class="mb-20">{{ $client->name }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b>{{ __('Email') }}</b>
                                                <p class="mb-20">{{ $client->email }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b>{{ __('Phone Number') }}</b>
                                                <p class="mb-20">{{ $client->phone_number ?? '-' }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b>{{ __('Company') }}</b>
                                                <p class="mb-20">
                                                    {{ !empty($client->clients) ? $client->clients->company : '-' }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <hr>
                                    <h6 class="text-muted text-uppercase small mb-3">
                                        <i class="ph-duotone ph-map-pin me-1"></i>{{ __('Service Address') }}
                                    </h6>
                                    <div class="row mt-3">
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b>{{ __('Country') }}</b>
                                                <p class="mb-20">
                                                    {{ !empty($client->clients) ? $client->clients->service_country : '-' }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b>{{ __('State') }}</b>
                                                <p class="mb-20">
                                                    {{ !empty($client->clients) ? $client->clients->service_state : '-' }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b>{{ __('City') }}</b>
                                                <p class="mb-20">
                                                    {{ !empty($client->clients) ? $client->clients->service_city : '-' }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b>{{ __('Zip Code') }}</b>
                                                <p class="mb-20">
                                                    {{ !empty($client->clients) ? $client->clients->service_zip_code : '-' }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-8 col-lg-8">
                                            <div class="detail-group">
                                                <b>{{ __('Address') }}</b>
                                                <p class="mb-20">
                                                    {{ !empty($client->clients) ? $client->clients->service_address : '-' }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <hr>
                                    <h6 class="text-muted text-uppercase small mb-3">
                                        <i class="ph-duotone ph-credit-card me-1"></i>{{ __('Billing Address') }}
                                    </h6>
                                    <div class="row mt-3">
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b>{{ __('Billing Country') }}</b>
                                                <p class="mb-20">
                                                    {{ !empty($client->clients) ? $client->clients->billing_country : '-' }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b>{{ __('Billing State') }}</b>
                                                <p class="mb-20">
                                                    {{ !empty($client->clients) ? $client->clients->billing_state : '-' }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b>{{ __('Billing City') }}</b>
                                                <p class="mb-20">
                                                    {{ !empty($client->clients) ? $client->clients->billing_city : '-' }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-4">
                                            <div class="detail-group">
                                                <b>{{ __('Billing Zip Code') }}</b>
                                                <p class="mb-20">
                                                    {{ !empty($client->clients) ? $client->clients->billing_zip_code : '-' }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-8 col-lg-8">
                                            <div class="detail-group">
                                                <b>{{ __('Billing Address') }}</b>
                                                <p class="mb-20">
                                                    {{ !empty($client->clients) ? $client->clients->billing_address : '-' }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane" id="requestsPane">
                                    <div class="dt-responsive table-responsive">
                                        <table class="table table-hover align-middle">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('Request Detail') }}</th>
                                                    <th>{{ __('Asset') }}</th>
                                                    <th>{{ __('Due Date') }}</th>
                                                    <th>{{ __('Priority') }}</th>
                                                    <th>{{ __('Status') }}</th>
                                                    <th>{{ __('Assigned To') }}</th>
                                                    <th>{{ __('Preferred Date') }}</th>
                                                    <th>{{ __('Preferred Time') }}</th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($woRequests as $req)
                                                    <tr>
                                                        <td class="text-truncate" style="max-width:100px;">
                                                            {{ $req->request_detail ?? '-' }}
                                                        </td>
                                                        <td>{{ !empty($req->assets) ? $req->assets->name : '-' }}</td>
                                                        <td>{{ dateFormat($req->due_date ?? '-') }}</td>
                                                        <td>
                                                            @if ($req->priority == 'low')
                                                                <span
                                                                    class="badge text-bg-primary">{{ \App\Models\WORequest::priority()[$req->priority] }}</span>
                                                            @elseif($req->priority == 'medium')
                                                                <span
                                                                    class="badge text-bg-info">{{ \App\Models\WORequest::priority()[$req->priority] }}</span>
                                                            @elseif($req->priority == 'high')
                                                                <span
                                                                    class="badge text-bg-warning">{{ \App\Models\WORequest::priority()[$req->priority] }}</span>
                                                            @elseif($req->priority == 'critical')
                                                                <span
                                                                    class="badge text-bg-danger">{{ \App\Models\WORequest::priority()[$req->priority] }}</span>
                                                            @else
                                                                <span class="badge text-bg-secondary">-</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if ($req->status == 'pending')
                                                                <span
                                                                    class="badge text-bg-warning">{{ \App\Models\WORequest::status()[$req->status] }}</span>
                                                            @elseif($req->status == 'in_progress')
                                                                <span
                                                                    class="badge text-bg-primary">{{ \App\Models\WORequest::status()[$req->status] }}</span>
                                                            @elseif($req->status == 'completed')
                                                                <span
                                                                    class="badge text-bg-success">{{ \App\Models\WORequest::status()[$req->status] }}</span>
                                                            @elseif($req->status == 'cancel')
                                                                <span
                                                                    class="badge text-bg-danger">{{ \App\Models\WORequest::status()[$req->status] }}</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ !empty($req->assigned) ? $req->assigned->name : '-' }}</td>
                                                        <td>{{ dateFormat($req->preferred_date) }}</td>
                                                        <td>{{ $req->preferred_time ?? '-' }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="10" class="text-center text-muted py-4">
                                                            <i class="ph-duotone ph-file-x f-30 d-block mb-2"></i>
                                                            {{ __('No WO Requests found for this client.') }}
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="tab-pane" id="estimationsPane">
                                    <div class="dt-responsive table-responsive">
                                        <table class="table table-hover align-middle">
                                            <thead>
                                                <tr>

                                                    <th>{{ __('Estimation ID') }}</th>
                                                    <th>{{ __('Asset') }}</th>
                                                    <th>{{ __('Due Date') }}</th>
                                                    <th>{{ __('Status') }}</th>
                                                    <th class="text-end">{{ __('Grand Total') }}</th>
                                                    <th>{{ __('Action') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($estimations as $estimation)
                                                    <tr>

                                                        <td>
                                                            <a href="{{ route('estimation.show', encrypt($estimation->id)) }}"
                                                                class="text-primary fw-500">
                                                                {{ estimationPrefix() . $estimation->estimation_id }}
                                                            </a>
                                                        </td>
                                                        <td>{{ !empty($estimation->assets) ? $estimation->assets->name : '-' }}
                                                        </td>
                                                        <td>{{ dateFormat($estimation->due_date) }}</td>
                                                        <td>
                                                            @if ($estimation->status == 'pending')
                                                                <span
                                                                    class="badge text-bg-warning">{{ \App\Models\Estimation::status()[$estimation->status] }}</span>
                                                            @elseif($estimation->status == 'approved' || $estimation->status == 'completed')
                                                                <span
                                                                    class="badge text-bg-success">{{ \App\Models\Estimation::status()[$estimation->status] }}</span>
                                                            @elseif($estimation->status == 'on_hold')
                                                                <span
                                                                    class="badge text-bg-primary">{{ \App\Models\Estimation::status()[$estimation->status] }}</span>
                                                            @else
                                                                <span
                                                                    class="badge text-bg-danger">{{ \App\Models\Estimation::status()[$estimation->status] }}</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-end fw-500">
                                                            {{ priceFormat($estimation->getEstimationSubTotalAmount()) }}
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('estimation.show', encrypt($estimation->id)) }}"
                                                                class="avtar avtar-xs btn-link-secondary text-secondary"
                                                                data-bs-toggle="tooltip"
                                                                data-bs-original-title="{{ __('View') }}">
                                                                <i data-feather="eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="7" class="text-center text-muted py-4">
                                                            <i class="ph-duotone ph-file-x f-30 d-block mb-2"></i>
                                                            {{ __('No Estimations found for this client.') }}
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                            @if ($estimations->count())
                                                <tfoot>
                                                    <tr class="table-light">
                                                        <td colspan="5" class="text-end fw-500">{{ __('Total') }}
                                                        </td>
                                                        <td class="text-end fw-500 text-primary">
                                                            {{ priceFormat($estimations->sum(fn($e) => $e->getEstimationSubTotalAmount())) }}
                                                        </td>
                                                        <td></td>
                                                    </tr>
                                                </tfoot>
                                            @endif
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane" id="workordersPane">
                                    <div class="dt-responsive table-responsive">
                                        <table class="table table-hover align-middle">
                                            <thead>
                                                <tr>

                                                    <th>{{ __('WO ID') }}</th>
                                                    <th>{{ __('Type') }}</th>
                                                    <th>{{ __('Asset') }}</th>
                                                    <th>{{ __('Assigned To') }}</th>
                                                    <th>{{ __('Due Date') }}</th>
                                                    <th>{{ __('Priority') }}</th>
                                                    <th>{{ __('Status') }}</th>
                                                    <th class="text-end">{{ __('Total') }}</th>
                                                    <th>{{ __('Action') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($workorders as $workorder)
                                                    <tr>

                                                        <td>
                                                            <a href="{{ route('workorder.show', encrypt($workorder->id)) }}"
                                                                class="text-primary fw-500">
                                                                {{ workOrderPrefix() . $workorder->wo_id }}
                                                            </a>
                                                        </td>
                                                        <td>{{ !empty($workorder->types) ? $workorder->types->type : '-' }}
                                                        </td>
                                                        <td>{{ !empty($workorder->assets) ? $workorder->assets->name : '-' }}
                                                        </td>
                                                        <td>{{ !empty($workorder->assigned) ? $workorder->assigned->name : '-' }}
                                                        </td>
                                                        <td>{{ dateFormat($workorder->due_date) }}</td>
                                                        <td>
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
                                                            @else
                                                                <span class="badge text-bg-secondary">-</span>
                                                            @endif
                                                        </td>
                                                        <td>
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
                                                        </td>
                                                        <td class="text-end fw-500">
                                                            {{ priceFormat($workorder->getWorkorderTotalAmount()) }}</td>
                                                        <td>
                                                            <a href="{{ route('workorder.show', encrypt($workorder->id)) }}"
                                                                class="avtar avtar-xs btn-link-secondary text-secondary"
                                                                data-bs-toggle="tooltip"
                                                                data-bs-original-title="{{ __('View') }}">
                                                                <i data-feather="eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="10" class="text-center text-muted py-4">
                                                            <i class="ph-duotone ph-file-x f-30 d-block mb-2"></i>
                                                            {{ __('No Work Orders found for this client.') }}
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                            @if ($workorders->count())
                                                <tfoot>
                                                    <tr class="table-light">
                                                        <td colspan="8" class="text-end fw-500">{{ __('Total') }}
                                                        </td>
                                                        <td class="text-end fw-500 text-primary">
                                                            {{ priceFormat($workorders->sum(fn($w) => $w->getWorkorderTotalAmount())) }}
                                                        </td>
                                                        <td></td>
                                                    </tr>
                                                </tfoot>
                                            @endif
                                        </table>
                                    </div>
                                </div>

                                <div class="tab-pane" id="invoicesPane">
                                    <div class="dt-responsive table-responsive">
                                        <table class="table table-hover align-middle">
                                            <thead>
                                                <tr>

                                                    <th>{{ __('Invoice ID') }}</th>
                                                    <th>{{ __('Work Order') }}</th>
                                                    <th>{{ __('Invoice Date') }}</th>
                                                    <th>{{ __('Due Date') }}</th>
                                                    <th class="text-end">{{ __('Sub Total') }}</th>
                                                    <th class="text-end">{{ __('Discount') }}</th>
                                                    <th class="text-end">{{ __('Grand Total') }}</th>
                                                    <th>{{ __('Status') }}</th>
                                                    <th>{{ __('Action') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($invoices as $invoice)
                                                    @php
                                                        $relatedWO = $workorders->firstWhere('id', $invoice->wo_id);
                                                    @endphp
                                                    <tr>

                                                        <td>
                                                            <a href="{{ route('invoice.show', encrypt($invoice->id)) }}"
                                                                class="text-primary fw-500">
                                                                {{ invoicePrefix() . $invoice->invoice_id }}
                                                            </a>
                                                        </td>
                                                        <td>
                                                            @if (!empty($relatedWO))
                                                                <a href="{{ route('workorder.show', encrypt($relatedWO->id)) }}"
                                                                    class="text-secondary">
                                                                    {{ workOrderPrefix() . $relatedWO->wo_id }}
                                                                </a>
                                                            @else
                                                                -
                                                            @endif
                                                        </td>
                                                        <td>{{ dateFormat($invoice->invoice_date) }}</td>
                                                        <td>{{ dateFormat($invoice->due_date) }}</td>
                                                        <td class="text-end">{{ priceFormat($invoice->total) }}</td>
                                                        <td class="text-end text-danger">
                                                            @if ($invoice->discount > 0)
                                                                - {{ priceFormat($invoice->discount) }}
                                                            @else
                                                                -
                                                            @endif
                                                        </td>
                                                        <td class="text-end fw-500">
                                                            {{ priceFormat($invoice->total - $invoice->discount) }}</td>
                                                        <td>
                                                            @if ($invoice->status == 'paid')
                                                                <span
                                                                    class="badge text-bg-success">{{ \App\Models\Invoice::status()[$invoice->status] }}</span>
                                                            @elseif($invoice->status == 'In Process')
                                                                <span
                                                                    class="badge text-bg-info">{{ $invoice->status }}</span>
                                                            @else
                                                                <span
                                                                    class="badge text-bg-danger">{{ \App\Models\Invoice::status()[$invoice->status] }}</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('invoice.show', encrypt($invoice->id)) }}"
                                                                class="avtar avtar-xs btn-link-secondary text-secondary"
                                                                data-bs-toggle="tooltip"
                                                                data-bs-original-title="{{ __('View') }}">
                                                                <i data-feather="eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="10" class="text-center text-muted py-4">
                                                            <i class="ph-duotone ph-file-x f-30 d-block mb-2"></i>
                                                            {{ __('No Invoices found for this client.') }}
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                            @if ($invoices->count())
                                                <tfoot>
                                                    <tr class="table-light">
                                                        <td colspan="7" class="text-end fw-500">
                                                            {{ __('Grand Total') }}</td>
                                                        <td class="text-end fw-500 text-primary">
                                                            {{ priceFormat($invoices->sum(fn($i) => $i->total - $i->discount)) }}
                                                        </td>
                                                        <td colspan="2"></td>
                                                    </tr>
                                                </tfoot>
                                            @endif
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
        new Wizard('#clientwizard', {
            validate: false,
            progress: true
        });
    </script>
@endpush
