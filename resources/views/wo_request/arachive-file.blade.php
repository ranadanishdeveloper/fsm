@extends('layouts.app')
@section('page-title')
    {{ __('Archived WO Requests') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('wo-request.index') }}">{{ __('Work Order Request') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('Archived') }}</a>
        </li>
    </ul>
@endsection
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center g-2">
                        <div class="col">
                            {{-- <h5>{{ __('Archived WO Request List') }}</h5> --}}
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('wo-request.index') }}" class="btn btn-secondary">
                                <i class="ti ti-arrow-left align-text-bottom"></i>
                                {{ __('Back to Active List') }}
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="dt-responsive table-responsive">
                        <table class="table table-hover" id="archive-workrequest-table">
                            <thead>
                                <tr>
                                    <th>{{ __('Request') }}</th>
                                    <th>{{ __('Client') }}</th>
                                    <th>{{ __('Asset') }}</th>
                                    <th>{{ __('Due Date') }}</th>
                                    <th>{{ __('Priority') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Assign') }}</th>
                                    <th>{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($woRequests as $woRequest)
                                    <tr>
                                        <td class="text-truncate" style="max-width:100px;">
                                            {{ $woRequest->request_detail }}
                                        </td>
                                        <td>{{ !empty($woRequest->clients) ? $woRequest->clients->name : '-' }}</td>
                                        <td>{{ !empty($woRequest->assets) ? $woRequest->assets->name : '-' }}</td>
                                        <td>{{ dateFormat($woRequest->due_date) }}</td>

                                        <td>
                                            @if ($woRequest->priority == 'low')
                                                <span
                                                    class="badge text-bg-primary">{{ \App\Models\WORequest::priority()[$woRequest->priority] }}</span>
                                            @elseif ($woRequest->priority == 'medium')
                                                <span
                                                    class="badge text-bg-info">{{ \App\Models\WORequest::priority()[$woRequest->priority] }}</span>
                                            @elseif ($woRequest->priority == 'high')
                                                <span
                                                    class="badge text-bg-warning">{{ \App\Models\WORequest::priority()[$woRequest->priority] }}</span>
                                            @elseif ($woRequest->priority == 'critical')
                                                <span
                                                    class="badge text-bg-danger">{{ \App\Models\WORequest::priority()[$woRequest->priority] }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($woRequest->status == 'pending')
                                                <span
                                                    class="badge text-bg-warning">{{ \App\Models\WORequest::status()[$woRequest->status] }}</span>
                                            @elseif ($woRequest->status == 'in_progress')
                                                <span
                                                    class="badge text-bg-primary">{{ \App\Models\WORequest::status()[$woRequest->status] }}</span>
                                            @elseif ($woRequest->status == 'completed')
                                                <span
                                                    class="badge text-bg-success">{{ \App\Models\WORequest::status()[$woRequest->status] }}</span>
                                            @elseif ($woRequest->status == 'cancel')
                                                <span
                                                    class="badge text-bg-danger">{{ \App\Models\WORequest::status()[$woRequest->status] }}</span>
                                            @endif
                                        </td>
                                        <td>{{ !empty($woRequest->assigned) ? $woRequest->assigned->name : '-' }}</td>
                                        <td>
                                            <div class="cart-action">
                                                @if (Gate::check('archive wo request'))
                                                    {!! Form::open([
                                                        'method' => 'GET',
                                                        'route' => ['wo-request.unarchive', encrypt($woRequest->id)],
                                                        'class' => 'd-inline',
                                                    ]) !!}
                                                    <a class="avtar avtar-xs btn-link-secondary text-secondary common_confirm_dialog"
                                                        data-bs-toggle="tooltip"
                                                        data-bs-original-title="{{ __('Unarchive') }}"
                                                        data-actions="{{ __('Unarchive') }}" href="#">
                                                        <i class="fas fa-box-open" style="font-size:16px;"></i>
                                                    </a>
                                                    {!! Form::close() !!}
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            <i class="fas fa-archive me-2"></i>
                                            {{ __('No archived WO Requests found.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
