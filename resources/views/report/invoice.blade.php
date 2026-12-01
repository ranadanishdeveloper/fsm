@extends('layouts.app')
@section('page-title')
    {{ __('Invoice Report') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">
                {{ __('Dashboard') }}
            </a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('Invoice Report') }}</a>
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
                            <h5>{{ __('Invoice Report') }}</h5>
                        </div>

                        <div class="col-12 col-md-auto">
                            <form action="" method="get">
                                <div class="d-flex flex-wrap gap-2 align-items-end">
                                    <div>
                                        <b>{{ Form::label('status', __('Select Status'), ['class' => 'form-label']) }}</b><br>
                                        {!! Form::select('status', $status, !empty($status) ? $status : null, [
                                            'class' => 'form-control select2 status',
                                        ]) !!}
                                    </div>
                                    <div>
                                        <b>{{ Form::label('client', __('Select Client'), ['class' => 'form-label']) }}</b>
                                        {!! Form::select('client', $clients, request('client'), ['class' => 'form-control select2 client']) !!}
                                    </div>

                                    <div>
                                        <b>{{ Form::label('Year', __('Invoice Date'), ['class' => 'form-label']) }}</b>
                                        {{ Form::text('date', !empty($dateRange) ? $dateRange : null, ['class' => 'form-control invoice-date', 'placeholder' => __('Select date'), 'id' => 'invoice', 'autocomplete' => 'off']) }}
                                    </div>
                                    <div>
                                        <b>{{ Form::label('Year', __('Due Date'), ['class' => 'form-label']) }}</b>
                                        {{ Form::text('due_date', !empty($dateRange) ? $dateRange : null, ['class' => 'form-control date', 'placeholder' => __('Select date'), 'id' => 'due', 'autocomplete' => 'off']) }}
                                    </div>
                                    <div>
                                        <button class="btn btn-secondary subbtn">
                                            <i class="ti ti-search align-text-bottom"></i> </button>
                                    </div>

                                </div>
                            </form>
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

        $('#due').daterangepicker({
            autoApply: true,
            autoUpdateInput: false,
            locale: {
                format: 'MM/DD/YYYY'
            }
        }, function(start, end) {
            var start_date = start.format('MM/DD/YYYY');
            var end_date = end.format('MM/DD/YYYY');
            $('#due').val(start_date + ' - ' + end_date);
        });

        $('#invoice').daterangepicker({
            autoApply: true,
            autoUpdateInput: false,
            locale: {
                format: 'MM/DD/YYYY'
            }
        }, function(start, end) {
            var start_date = start.format('MM/DD/YYYY');
            var end_date = end.format('MM/DD/YYYY');
            $('#invoice').val(start_date + ' - ' + end_date);
        });
    </script>
    <script>
        var today = new Date();
        var day = String(today.getDate()).padStart(2, '0');
        var month = String(today.getMonth() + 1).padStart(2, '0');
        var year = today.getFullYear();

        var formattedDate = day + '-' + month + '-' + year;

        $('#due').daterangepicker({
            autoApply: true,
            autoUpdateInput: false,
            locale: {
                format: 'MM/DD/YYYY'
            }
        }, function(start, end) {
            var start_date = start.format('MM/DD/YYYY');
            var end_date = end.format('MM/DD/YYYY');
            $('#due').val(start_date + ' - ' + end_date);
        });
    </script>

    <script>
        $(document).ready(function() {
            $('.subbtn').trigger('click');
        });
        $(document).on('click', '.subbtn', function() {
            let status = $('.status').val();
            let client = $('.client').val();
            let invoiceDate = $('.invoice-date').val();
            let date = $('.date').val();


            $.ajax({
                type: "GET",
                url: '{{ route('invoice.report') }}',
                data: {
                    status: status,
                    client: client,
                    invoiceDate: invoiceDate,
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
