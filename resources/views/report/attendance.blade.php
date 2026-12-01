@extends('layouts.app')
@section('page-title')
    {{ __('Attendance Report') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">
                {{ __('Dashboard') }}
            </a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('Attendance Report') }}</a>
        </li>
    </ul>
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="card table-card">
                <div class="card-header">
                    <div class="row align-items-center g-2 flex-wrap">
                        <div class="col-12 col-md">
                            <h5>{{ __('Attendance Report') }}</h5>
                        </div>

                        <div class="col-12 col-md-auto">

                            <div class="d-flex flex-wrap gap-3 align-items-end">

                                <div>
                                    <b>{{ Form::label('employee', __('Select Employee'), ['class' => 'form-label']) }}</b>
                                    {!! Form::select('employee', $employees, request('employee'), ['class' => 'form-control select2 employee']) !!}
                                </div>

                                <div>
                                    <b>{{ Form::label('date', __('Due Date'), ['class' => 'form-label']) }}</b>
                                    {{ Form::text('date', request('date'), [
                                        'class' => 'form-control date',
                                        'placeholder' => __('Select date'),
                                        'id' => 'demo',
                                        'autocomplete' => 'off',
                                    ]) }}
                                </div>


                                <div>
                                    <button type="submit" class="btn btn-secondary subbtn">
                                        <i class="ti ti-search align-text-bottom"></i>
                                    </button>
                                </div>

                            </div>

                        </div>

                    </div>
                </div>

                <div class="card-body pt-0 filter-section">

                </div>
            </div>
        </div>
    </div>
@endsection

@push('css-page')
    <link rel="stylesheet" href="{{ asset('assets/css/daterangepicker/daterangepicker.css') }}" />
@endpush
@push('script-page')
    <script src="{{ asset('assets/js/daterangepicker/moment.min.js') }}"></script>
    <script src="{{ asset('assets/js/daterangepicker/daterangepicker.min.js') }}"></script>

    <script>
        var today = new Date();
        var day = String(today.getDate()).padStart(2, '0');
        var month = String(today.getMonth() + 1).padStart(2, '0');
        var year = today.getFullYear();

        var formattedDate = day + '-' + month + '-' + year;

        $('#demo').daterangepicker({
            autoApply: true,
            autoUpdateInput: false,
            locale: {
                format: 'MM/DD/YYYY'
            }
        }, function(start, end) {
            var start_date = start.format('MM/DD/YYYY');
            var end_date = end.format('MM/DD/YYYY');
            $('#demo').val(start_date + ' - ' + end_date);
        });
    </script>

    <script>
        $(document).ready(function() {
            $('.subbtn').trigger('click');
        });
        $(document).on('click', '.subbtn', function() {

            let employee = $('.employee').val();
            let date = $('.date').val();


            $.ajax({
                type: "GET",
                url: '{{ route('attendance.report') }}',
                data: {
                    employee: employee,
                    date: date
                },
                success: function(response) {

                    $('.filter-section').html(response.html);
                    datatable();
                }
            });

            return false;

        });
    </script>
@endpush
