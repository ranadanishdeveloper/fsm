@extends('layouts.app')
@section('page-title')
    {{ __('Invoice') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">
                {{ __('Invoice') }}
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
                            <h5>{{ __('Invoice List') }}</h5>
                        </div>
                        <div class="col-auto">
                            @if (Gate::check('create invoice'))
                                <a class="btn btn-secondary customModal" href="#" data-size="lg"
                                    data-url="{{ route('invoice.create') }}" data-title="{{ __('Create Invoice') }}">
                                    <i class="ti ti-circle-plus align-text-bottom"></i>
                                    {{ __('Create Invoice') }}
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
                                    <th>{{ __('ID') }}</th>
                                    <th>{{ __('Client') }}</th>
                                    <th>{{ __('Workorder') }}</th>
                                    <th>{{ __('Invoice Date') }}</th>
                                    <th>{{ __('Due Date') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Total') }}</th>
                                    @if (Gate::check('show invoice') ||
                                            Gate::check('edit invoice') ||
                                            Gate::check('delete invoice') ||
                                            Gate::check('payment accept reject'))
                                        <th>{{ __('Action') }}</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($invoices as $invoice)
                                    <tr>
                                        <td><a
                                                href="{{ route('invoice.show', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id)) }}">{{ invoicePrefix() . $invoice->invoice_id }}</a>
                                        </td>
                                        <td>{{ !empty($invoice->clients) ? $invoice->clients->name : '-' }} </td>
                                        <td><a
                                                href="{{ route('workorder.show', \Illuminate\Support\Facades\Crypt::encrypt($invoice->wo_id)) }}">{{ workOrderPrefix() }}{{ !empty($invoice->workorders) ? $invoice->workorders->wo_id : '' }}</a>
                                        </td>
                                        <td>{{ dateFormat($invoice->invoice_date) }} </td>
                                        <td>{{ dateFormat($invoice->due_date) }} </td>
                                        <td>
                                            @if ($invoice->status == 'paid')
                                                <span
                                                    class="badge text-bg-success">{{ \App\Models\Invoice::status()[$invoice->status] }}</span>
                                            @elseif($invoice->status == 'In Process')
                                                <span class="badge text-bg-info">{{ $invoice->status }}</span>
                                            @else
                                                <span
                                                    class="badge text-bg-danger">{{ \App\Models\Invoice::status()[$invoice->status] }}</span>
                                            @endif

                                        </td>
                                        <td>{{ priceFormat($invoice->total - $invoice->discount) }} </td>
                                        @if (Gate::check('show invoice') ||
                                                Gate::check('edit invoice') ||
                                                Gate::check('delete invoice') ||
                                                Gate::check('payment accept reject'))
                                            <td>
                                                <div class="cart-action">
                                                    {!! Form::open(['method' => 'DELETE', 'route' => ['invoice.destroy', encrypt($invoice->id)]]) !!}
                                                    @can('show invoice')
                                                        <a class="avtar avtar-xs btn-link-warning text-warning"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-original-title="{{ __('Details') }}"
                                                            href="{{ route('invoice.show', encrypt($invoice->id)) }}">
                                                            <i data-feather="eye"></i></a>
                                                    @endcan
                                                    @can('edit invoice')
                                                        <a class="avtar avtar-xs btn-link-secondary text-secondary customModal"
                                                            data-bs-toggle="tooltip" data-size="lg"
                                                            data-bs-original-title="{{ __('Edit') }}" href="#"
                                                            data-url="{{ route('invoice.edit', encrypt($invoice->id)) }}"
                                                            data-title="{{ __('Edit Invoice') }}"> <i
                                                                data-feather="edit"></i></a>
                                                    @endcan
                                                    @can('delete invoice')
                                                        <a class=" avtar avtar-xs btn-link-danger text-danger confirm_dialog"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-original-title="{{ __('Detete') }}" href="#"> <i
                                                                data-feather="trash-2"></i></a>
                                                    @endcan
                                                     @if (!empty($invoice->payments) && $invoice->payments->payment_type == 'Bank Transfer' && $invoice->status == 'In Process')
                                                        @can('payment accept reject')
                                                            <a class="avtar avtar-xs btn-link-info text-info customModal"
                                                                data-bs-toggle="tooltip"
                                                                data-bs-original-title="{{ __('Payemnt Accept & Reject') }}"
                                                                href="#" data-title="{{ __('Payemnt Accept & Reject') }}"
                                                                data-url="{{ route('invoice.payment.a.r', encrypt($invoice->payments->id)) }}">
                                                                <i data-feather="check-square"></i>
                                                            </a>
                                                        @endcan
                                                    @endif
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
