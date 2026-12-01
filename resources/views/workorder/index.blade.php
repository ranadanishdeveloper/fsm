@extends('layouts.app')
@section('page-title')
    {{ __('Work Order') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('Work Order') }}</a>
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
                            <h5>{{ __('Workorder List') }}</h5>
                        </div>

                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="dt-responsive table-responsive">
                        <table class="table table-hover advance-datatable">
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
                                @foreach ($workorders as $workorder)
                                    <tr>
                                        <td>{{ workOrderPrefix() . $workorder->wo_id }}</td>
                                        <td>{{ $workorder->wo_detail }}</td>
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

                                        <td>
                                            <div class="cart-action" style="display:flex; align-items:center; gap:4px;">


                                                @can('duplicate work order')
                                                    {!! Form::open([
                                                        'method' => 'POST',
                                                        'route' => ['workorder.duplicate', encrypt($workorder->id)],
                                                        'class' => 'd-inline',
                                                    ]) !!}
                                                    <a class="avtar avtar-xs btn-link-success text-success duplicate_dialog"
                                                        data-bs-toggle="tooltip" data-bs-original-title="{{ __('Duplicate') }}"
                                                        href="#">
                                                        <i data-feather="copy"></i>
                                                    </a>
                                                    {!! Form::close() !!}
                                                @endcan


                                                @can('show work order')
                                                    <a class="avtar avtar-xs btn-link-warning text-warning"
                                                        data-bs-toggle="tooltip" data-bs-original-title="{{ __('Detail') }}"
                                                        href="{{ route('workorder.show', encrypt($workorder->id)) }}">
                                                        <i data-feather="eye"></i>
                                                    </a>
                                                @endcan


                                                @can('edit work order')
                                                    <a class="avtar avtar-xs btn-link-secondary text-secondary"
                                                        data-bs-toggle="tooltip" data-bs-original-title="{{ __('Edit') }}"
                                                        href="{{ route('workorder.edit', encrypt($workorder->id)) }}">
                                                        <i data-feather="edit"></i>
                                                    </a>
                                                @endcan


                                                @can('delete work order')
                                                    {!! Form::open([
                                                        'method' => 'DELETE',
                                                        'route' => ['workorder.destroy', encrypt($workorder->id)],
                                                        'class' => 'd-inline',
                                                    ]) !!}
                                                    <a class="avtar avtar-xs btn-link-danger text-danger common_confirm_dialog"
                                                        data-bs-toggle="tooltip" data-bs-original-title="{{ __('Delete') }}"
                                                        data-actions="{{ __('Work Order') }}" href="#">
                                                        <i data-feather="trash-2"></i>
                                                    </a>
                                                    {!! Form::close() !!}
                                                @endcan


                                                @if (Gate::check('archive work order'))
                                                    {!! Form::open([
                                                        'method' => 'GET',
                                                        'route' => ['workorder.archive', encrypt($workorder->id)],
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
@push('script-page')
    <script>
        $(document).on("click", ".duplicate_dialog", function(e) {
            e.preventDefault();
            var title = $(this).attr("data-dialog-title");
            if (title == undefined) {
                title = "Are you sure you want to duplicate this record?";
            }
            var text = $(this).attr("data-dialog-text");
            if (text == undefined) {
                text = "A new duplicate copy will be created. Do you want to confirm?";
            }
            var dialogForm = $(this).closest("form");
            Swal.fire({
                title: title,
                text: text,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, Duplicate it!",
            }).then((data) => {
                if (data.isConfirmed) {
                    dialogForm.submit();
                }
            });
        });
    </script>
@endpush
