@extends('layouts.app')
@section('page-title')
    {{ __('Trip') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">
                {{ __('Trip') }}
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
                            <h5>{{ __('Trip List') }}</h5>
                        </div>
                        <div class="col-auto">
                            @if (Gate::check('create trip'))
                                <a class="btn btn-secondary customModal" href="#" data-size="lg"
                                    data-url="{{ route('trip.create') }}" data-title="{{ __('Create Trip') }}">
                                    <i class="ti ti-circle-plus align-text-bottom"></i>
                                    {{ __('Create Trip') }}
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
                                        <td>{{ dateformat($trip->start_time) . ' ' . timeformat($trip->start_time) }}</td>
                                        <td>{{ dateformat($trip->end_time) . ' ' . timeformat($trip->end_time) }}</td>
                                        <td>{{ $trip->distance }}</td>
                                        <td>{{ $trip->description }}</td>

                                        @if (Gate::check('edit trip') || Gate::check('delete trip'))
                                            <td>
                                                <div class="cart-action">
                                                    {!! Form::open(['method' => 'DELETE', 'route' => ['trip.destroy', encrypt($trip->id)]]) !!}
                                                    @can('edit trip')
                                                        <a class="avtar avtar-xs btn-link-secondary text-secondary customModal"
                                                            data-bs-toggle="tooltip" data-size="lg"
                                                            data-bs-original-title="{{ __('Edit') }}" href="#"
                                                            data-url="{{ route('trip.edit', encrypt($trip->id)) }}"
                                                            data-title="{{ __('Edit trip') }}"> <i data-feather="edit"></i>
                                                        </a>
                                                    @endcan
                                                    @can('delete trip')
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
