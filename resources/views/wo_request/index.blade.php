@extends('layouts.app')

@section('page-title')
    {{ __('Work Order Request') }}
@endsection

@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('Work Order Request') }}</a>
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
                            <h5>{{ __('WO Request List') }}</h5>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="dt-responsive table-responsive">
                        <table class="table table-hover advance-datatable">
                            <thead>
                                <tr>
                                    <th>{{ __('Request') }}</th>
                                    <th>{{ __('Client') }}</th>
                                    <th>{{ __('Asset') }}</th>
                                    <th>{{ __('Due Date') }}</th>
                                    <th>{{ __('Priority') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Assign') }}</th>
                                    @if (Gate::check('show wo request') ||
                                            Gate::check('edit wo request') ||
                                            Gate::check('delete wo request') ||
                                            Gate::check('archive wo request'))
                                        <th>{{ __('Action') }}</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($woRequests as $woRequest)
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


                                        @if (Gate::check('show wo request') ||
                                                Gate::check('edit wo request') ||
                                                Gate::check('delete wo request') ||
                                                Gate::check('archive wo request'))
                                            <td>
                                                <div class="cart-action">


                                                    {!! Form::open([
                                                        'method' => 'DELETE',
                                                        'route' => ['wo-request.destroy', encrypt($woRequest->id)],
                                                        'id' => 'delete-form-' . $woRequest->id,
                                                        'style' => 'display:none;',
                                                    ]) !!}
                                                    {!! Form::close() !!}


                                                    @can('show wo request')
                                                        <a class="avtar avtar-xs btn-link-warning text-warning customModal"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-original-title="{{ __('Details') }}" data-size="lg"
                                                            data-url="{{ route('wo-request.show', encrypt($woRequest->id)) }}"
                                                            data-title="{{ __('WO Request Detail') }}" href="#">
                                                            <i data-feather="eye"></i>
                                                        </a>
                                                    @endcan


                                                    @can('edit wo request')
                                                        <a class="avtar avtar-xs btn-link-secondary text-secondary customModal"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-original-title="{{ __('Edit') }}" data-size="lg"
                                                            data-url="{{ route('wo-request.edit', encrypt($woRequest->id)) }}"
                                                            data-title="{{ __('Edit WO Request') }}" href="#">
                                                            <i data-feather="edit"></i>
                                                        </a>
                                                    @endcan


                                                    @can('delete wo request')
                                                        <a class="avtar avtar-xs btn-link-danger text-danger confirm_dialog"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-original-title="{{ __('Delete') }}"
                                                            data-form-id="delete-form-{{ $woRequest->id }}" href="#">
                                                            <i data-feather="trash-2"></i>
                                                        </a>
                                                    @endcan


                                                    @if (Gate::check('archive wo request'))
                                                        {!! Form::open([
                                                            'method' => 'GET',
                                                            'route' => ['wo-request.archive', encrypt($woRequest->id)],
                                                            'class' => 'd-inline',
                                                        ]) !!}
                                                        <a class="avtar avtar-xs btn-link-secondary text-secondary common_confirm_dialog"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-original-title="{{ __('Archive') }}"
                                                            data-actions="{{ __('Archive') }}" href="#">
                                                            <i class="fas fa-archive" style="font-size:16px;"></i>
                                                        </a>
                                                        {!! Form::close() !!}
                                                    @endif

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
    </div>
@endsection
