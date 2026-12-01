@extends('layouts.app')
@section('page-title')
    {{ __('Attendance') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">
                {{ __('Attendance') }}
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
                            <h5>{{ __('Attendance List') }}</h5>
                        </div>
                        <div class="col-auto">
                            @if (Gate::check('create attendance'))
                                <a class="btn btn-secondary customModal" href="#" data-size="md"
                                    data-url="{{ route('attendance.create') }}" data-title="{{ __('Create Attendance') }}">
                                    <i class="ti ti-circle-plus align-text-bottom"></i>
                                    {{ __('Create Attendance') }}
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
                                    <th>{{ __('Clock In Date') }}</th>
                                    <th>{{ __('Clock In') }}</th>
                                    <th>{{ __('Clock Out Date') }}</th>
                                    <th>{{ __('Clock Out') }}</th>
                                    <th>{{ __('Description') }}</th>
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
                                        <td>{{ !empty($attendance->description) ? $attendance->description : '-' }}
                                        </td>
                                        @if (Gate::check('edit attendance') || Gate::check('delete attendance'))
                                            <td>
                                                <div class="cart-action">
                                                    {!! Form::open(['method' => 'DELETE', 'route' => ['attendance.destroy', encrypt($attendance->id)]]) !!}
                                                    @can('edit attendance')
                                                        <a class="avtar avtar-xs btn-link-secondary text-secondary customModal"
                                                            data-bs-toggle="tooltip" data-size="md"
                                                            data-bs-original-title="{{ __('Edit') }}" href="#"
                                                            data-url="{{ route('attendance.edit', encrypt($attendance->id)) }}"
                                                            data-title="{{ __('Edit attendance') }}"> <i
                                                                data-feather="edit"></i></a>
                                                    @endcan
                                                    @can('delete attendance')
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
