@extends('layouts.app')
@section('page-title')
    {{ __('Archived Work Orders') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('workorder.index') }}">{{ __('Work Order') }}</a>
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
                            {{-- <h5>{{ __('Archived Workorder List') }}</h5> --}}
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('workorder.index') }}" class="btn btn-secondary">
                                <i class="ti ti-arrow-left align-text-bottom"></i>
                                {{ __('Back to Active List') }}
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="dt-responsive table-responsive">
                        <table class="table table-hover" id="archive-workorder-table">
                            <thead>
                                <tr>
                                    <th>{{ __('ID') }}</th>
                                    <th>{{ __('Detail') }}</th>
                                    <th>{{ __('Type') }}</th>
                                    <th>{{ __('Client') }}</th>
                                    <th>{{ __('Asset') }}</th>
                                    <th>{{ __('Due Date') }}</th>
                                    <th>{{ __('Priority') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Assign') }}</th>
                                    <th>{{ __('Total') }}</th>
                                    <th>{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($workorders as $workorder)
                                    <tr>
                                        <td>{{ workOrderPrefix() . $workorder->wo_id }}</td>
                                        <td>{{ $workorder->wo_detail ?? '-' }}</td>
                                        <td>{{ !empty($workorder->types) ? $workorder->types->type : '-' }}</td>
                                        <td>{{ !empty($workorder->clients) ? $workorder->clients->name : '-' }}</td>
                                        <td>{{ !empty($workorder->assets) ? $workorder->assets->name : '-' }}</td>
                                        <td>{{ dateFormat($workorder->due_date) }}</td>
                                        <td>
                                            @if ($workorder->priority == 'low')
                                                <span
                                                    class="badge text-bg-primary">{{ \App\Models\WORequest::priority()[$workorder->priority] }}</span>
                                            @elseif ($workorder->priority == 'medium')
                                                <span
                                                    class="badge text-bg-info">{{ \App\Models\WORequest::priority()[$workorder->priority] }}</span>
                                            @elseif ($workorder->priority == 'high')
                                                <span
                                                    class="badge text-bg-warning">{{ \App\Models\WORequest::priority()[$workorder->priority] }}</span>
                                            @elseif ($workorder->priority == 'critical')
                                                <span
                                                    class="badge text-bg-danger">{{ \App\Models\WORequest::priority()[$workorder->priority] }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($workorder->status == 'pending')
                                                <span
                                                    class="badge text-bg-warning">{{ \App\Models\Workorder::status()[$workorder->status] }}</span>
                                            @elseif ($workorder->status == 'on_hold')
                                                <span
                                                    class="badge text-bg-primary">{{ \App\Models\Workorder::status()[$workorder->status] }}</span>
                                            @elseif ($workorder->status == 'approved' || $workorder->status == 'completed')
                                                <span
                                                    class="badge text-bg-success">{{ \App\Models\Workorder::status()[$workorder->status] }}</span>
                                            @else
                                                <span
                                                    class="badge text-bg-danger">{{ \App\Models\Workorder::status()[$workorder->status] }}</span>
                                            @endif
                                        </td>
                                        <td>{{ !empty($workorder->assigned) ? $workorder->assigned->name : '-' }}</td>
                                        <td>{{ priceFormat($workorder->getWorkorderTotalAmount()) }}</td>

                                        @if (Gate::check('archive work order'))
                                            <td>
                                                <div class="cart-action" style="display:flex; align-items:center; gap:4px;">
                                                    {!! Form::open([
                                                        'method' => 'GET',
                                                        'route' => ['workorder.unarchive', encrypt($workorder->id)],
                                                        'class' => 'd-inline',
                                                    ]) !!}
                                                    <a class="avtar avtar-xs btn-link-secondary text-secondary common_confirm_dialog"
                                                        data-bs-toggle="tooltip"
                                                        data-bs-original-title="{{ __('Unarchive') }}"
                                                        data-actions="{{ __('Unarchive') }}" href="#">
                                                        <i class="fas fa-box-open" style="font-size:16px;"></i>
                                                    </a>
                                                    {!! Form::close() !!}
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="text-center text-muted py-4">
                                            <i class="fas fa-archive me-2"></i>
                                            {{ __('No archived Work Orders found.') }}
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
