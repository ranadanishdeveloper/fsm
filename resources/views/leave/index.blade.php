@extends('layouts.app')
@section('page-title')
    {{ __('Leave') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">
                {{ __('Leave') }}
            </a>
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
                            <h5>{{ __('Leave List') }}</h5>
                        </div>
                        <div class="col-auto">
                            @if (Gate::check('create leave'))
                                <a class="btn btn-secondary customModal" href="#" data-size="md"
                                    data-url="{{ route('leave.create') }}" data-title="{{ __('Create Leave') }}">
                                    <i class="ti ti-circle-plus align-text-bottom"></i>
                                    {{ __('Create Leave') }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="dt-responsive table-responsive">
                        <table class="table table-hover advance-datatable">
                            <thead>
                                <tr>
                                    <th>{{ __('Employee') }}</th>
                                    <th>{{ __('Start Date') }}</th>
                                    <th>{{ __('End Date') }}</th>
                                    <th>{{ __('Reason') }}</th>
                                    <th>{{ __('status') }}</th>
                                    @if (Gate::check('edit leave') || Gate::check('delete leave'))
                                        <th>{{ __('Action') }}</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($leaves as $leave)
                                    <tr>
                                        <td>{{ $leave->employees->name }} </td>
                                        <td>{{ dateFormat($leave->start_date) }} </td>
                                        <td>{{ !empty($leave->end_date) ? dateFormat($leave->end_date) : '-' }}

                                        <td>{{ !empty($leave->reason) ? $leave->reason : '-' }}
                                        <td>
                                            @if ($leave->status == 'approved')
                                                <span
                                                    class="badge text-bg-success">{{ \App\Models\Leave::status()[$leave->status] }}</span>
                                            @elseif($leave->status == 'pending')
                                                <span
                                                    class="badge text-bg-info">{{ \App\Models\Leave::status()[$leave->status] }}</span>
                                            @elseif($leave->status == 'rejected')
                                                <span
                                                    class="badge text-bg-danger">{{ \App\Models\Leave::status()[$leave->status] }}</span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        @if (Gate::check('edit leave') || Gate::check('delete leave'))
                                            <td>
                                                <div class="cart-action">
                                                    {!! Form::open(['method' => 'DELETE', 'route' => ['leave.destroy', encrypt($leave->id)]]) !!}
                                                    @can('edit leave')
                                                        <a class="avtar avtar-xs btn-link-secondary text-secondary customModal"
                                                            data-bs-toggle="tooltip" data-size="md"
                                                            data-bs-original-title="{{ __('Edit') }}" href="#"
                                                            data-url="{{ route('leave.edit', encrypt($leave->id)) }}"
                                                            data-title="{{ __('Edit leave') }}"> <i
                                                                data-feather="edit"></i></a>
                                                    @endcan
                                                    @can('delete leave')
                                                        <a class=" avtar avtar-xs btn-link-danger text-danger confirm_dialog"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-original-title="{{ __('Detete') }}" href="#"> <i
                                                                data-feather="trash-2"></i></a>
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
    </div>
@endsection
