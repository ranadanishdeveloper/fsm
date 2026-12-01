@extends('layouts.app')
@section('page-title')
    {{ __('Invoice') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('invoice.index') }}">{{ __('Invoice') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ invoicePrefix() . $invoice->invoice_id }}</a>
        </li>
    </ul>
@endsection
@php
    $admin_logo = getSettingsValByName('company_logo');
    $settings = settings();
@endphp
@push('script-page')
    <script>
        $(document).on('click', '.print', function() {
            $('.action').addClass('d-none');
            var printContents = document.getElementById('invoice-print').innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
            $('.action').removeClass('d-none');
        });
    </script>
@endpush


@section('content')

    <div class="row" id="invoice-print">
        <div class="col-sm-12">
            <div class="d-print-none card mb-3">
                <div class="card-body p-3">
                    <ul class="list-inline ms-auto mb-0 d-flex justify-content-end flex-wrap">

                        @can('edit invoice')
                            <li class="list-inline-item align-bottom me-2">
                                <a href="#" class="avtar avtar-s btn-link-secondary customModal" data-size="lg"
                                    href="#" data-url="{{ route('invoice.edit', encrypt($invoice->id)) }}"
                                    data-bs-toggle="tooltip" data-title="{{ __('Edit Invoice') }}"
                                    data-bs-original-title="{{ __('Edit Invoice') }}">
                                    <i class="ph-duotone ph-note-pencil f-22"></i>
                                </a>
                            </li>
                        @endcan
                        @if (
                            \Auth::user()->type == 'client' &&
                                $invoice->status != 'paid' &&
                                $invoice->status != 'In Process' &&
                                ($settings['bank_transfer_payment'] == 'on' ||
                                    $settings['STRIPE_PAYMENT'] == 'on' ||
                                    $settings['paypal_payment'] == 'on' ||
                                    $settings['flutterwave_payment'] == 'on' ||
                                    $settings['paystack_payment'] == 'on'))
                            <li class="list-inline-item align-bottom me-2">
                                <a href="#" class="avtar avtar-s btn-link-secondary customModal" data-size="lg"
                                    data-url="{{ route('invoice.payment.create', $invoice->id) }}"
                                    data-title="{{ __('Add Invoice Payment') }}" data-bs-toggle="tooltip"
                                    data-bs-original-title="{{ __('Add Invoice Payment') }}">
                                    <i class="ph-duotone ph-note-pencil f-22"></i>
                                </a>
                            </li>
                        @endif

                        <li class="list-inline-item align-bottom me-2">
                            <a href="javascript:void(0);" class="avtar avtar-s btn-link-secondary print"
                                data-bs-toggle="tooltip" data-bs-original-title="{{ __('Download') }}">
                                <i class="ph-duotone ph-printer f-22"></i>
                            </a>
                        </li>

                    </ul>
                </div>
            </div>



            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12 ">
                            <div class="row align-items-center g-3">
                                <div class="col-sm-6 ">
                                    <div class="d-flex align-items-center mb-2 navbar-brand img-fluid invoice-logo">
                                        <img src="{{ asset(Storage::url('upload/logo/')) . '/' . (isset($admin_logo) && !empty($admin_logo) ? $admin_logo : 'logo.png') }}"
                                            class="img-fluid brand-logo" alt="images" />
                                    </div>
                                    <p class="mb-0">{{ invoicePrefix() . $invoice->invoice_id }}</p>
                                </div>
                                <div class="col-sm-6 text-sm-end">

                                    <h6>
                                        {{ __('Work Order No') }} :
                                        <span class="text-muted f-w-400">
                                            {{ optional($workorder)->wo_id ? workOrderPrefix() . $workorder->wo_id : '-' }}
                                        </span>
                                    </h6>
                                    <h6>
                                        {{ __('Invoice Date') }} :
                                        <span class="text-muted f-w-400">{{ dateFormat($invoice->invoice_date) }}</span>
                                    </h6>
                                    <h6>
                                        {{ __('Due Date') }} :
                                        <span class="text-muted f-w-400">{{ dateFormat($invoice->due_date) }}</span>
                                    </h6>
                                    <h6>
                                        {{ __('Status') }} :
                                        <span class="text-muted f-w-400">
                                            @if ($invoice->status == 'paid')
                                                <span
                                                    class="badge text-bg-success">{{ \App\Models\Invoice::status()[$invoice->status] }}</span>
                                            @elseif($invoice->status == 'In Process')
                                                <span class="badge text-bg-info">{{ $invoice->status }}</span>
                                            @else
                                                <span
                                                    class="badge text-bg-danger">{{ \App\Models\Invoice::status()[$invoice->status] }}</span>
                                            @endif
                                        </span>
                                    </h6>

                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <div class="border rounded p-3">
                                <h6 class="mb-0">{{ __('From') }} :</h6>
                                <h5>{{ $settings['company_name'] }}</h5>
                                <p class="mb-0">{{ $settings['company_phone'] }}</p>
                                <p class="mb-0">{{ $settings['company_email'] }}</p>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md {{ !empty($invoice->clients->clients->billing_address) ? '4' : '6' }}">
                            <div class="border rounded p-3">
                                <h6 class="mb-0">{{ __('To') }} :</h6>
                                <h5>{{ !empty($invoice) && !empty($invoice->Customer) ? $invoice->Customer->name : '' }}
                                </h5>
                                <p class="mb-0">
                                    {{ !empty($invoice->clients) ? $invoice->clients->name : '' }}
                                    ({{ !empty($invoice->clients) && !empty($invoice->clients->clients) ? $invoice->clients->clients->company : '' }})
                                </p>

                                <p class="mb-0">
                                    {{ !empty($invoice->clients) ? $invoice->clients->phone_number : '' }}
                                </p>

                                <p class="mb-0">
                                <h6 class="mt-10 text-primary">{{ __('Service Address') }}:</h6>

                                {{ !empty($invoice->clients) && !empty($invoice->clients->clients) ? $invoice->clients->clients->service_address : '' }}
                                @if (!empty($invoice->clients) && !empty($invoice->clients->clients) && !empty($invoice->clients->clients->service_city))
                                    <br> {{ $invoice->clients->clients->service_city }}
                                    , {{ $invoice->clients->clients->service_state }}
                                    , {{ $invoice->clients->clients->service_country }},
                                    {{ $invoice->clients->clients->service_zip_code }}
                                @endif
                                </p>
                            </div>
                        </div>

                        @if (!empty($invoice->clients->clients->billing_address))
                            <div class="col-sm-12 col-md-4">
                                <div class="border rounded p-3">
                                    <h6 class="mt-10 text-primary">{{ __('Billing Address') }}:</h6>

                                    {{ !empty($invoice->clients) && !empty($invoice->clients->clients) ? $invoice->clients->clients->billing_address : '' }}
                                    @if (!empty($invoice->clients) && !empty($invoice->clients->clients) && !empty($invoice->clients->clients->billing_city))
                                        <br> {{ $invoice->clients->clients->billing_city }}
                                        , {{ $invoice->clients->clients->billing_state }}
                                        , {{ $invoice->clients->clients->billing_country }},
                                        {{ $invoice->clients->clients->billing_zip_code }}
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="col-12">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Service') }}</th>
                                            <th>{{ __('Quantity') }}</th>
                                            <th>{{ __('Description') }}</th>
                                            <th>{{ __('Amount') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($workorder?->services ?? [] as $service)
                                            <tr>
                                                <td>{{ $service->serviceParts?->title ?? '-' }}</td>
                                                <td>
                                                    {{ $service->quantity }}
                                                    {{ $service->serviceParts?->unit ?? '' }}
                                                </td>
                                                <td>{{ $service->description ?? '-' }}</td>
                                                <td>{{ priceFormat($service->amount) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center">{{ __('No services found') }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="text-start">
                                <hr class="mb-2 mt-1 border-secondary border-opacity-50" />
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Part') }}</th>
                                            <th>{{ __('Quantity') }}</th>
                                            <th>{{ __('Description') }}</th>
                                            <th>{{ __('Amount') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($workorder?->parts ?? [] as $part)
                                            <tr>
                                                <td>
                                                    {{ !empty($part->serviceParts) ? $part->serviceParts->title : '-' }}
                                                </td>
                                                <td>{{ $part->quantity }}
                                                    {{ !empty($part->serviceParts) ? $part->serviceParts->unit : '' }}</td>
                                                <td>{{ !empty($part->description) ? $part->description : '-' }}</td>
                                                <td>{{ priceFormat($part->amount) }}</td>

                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center">{{ __('No parts found') }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="text-start">
                                <hr class="mb-2 mt-1 border-secondary border-opacity-50" />
                            </div>
                        </div>

                        <div class="card-body p-3">
                            <div class="rounded p-3 bg-light-secondary">
                                <div class="row justify-content-end">
                                    <div class="col-auto">
                                        <div class="table-responsive">
                                            <table class="table table-borderless text-end mb-0">
                                                <tbody>
                                                    @php
                                                        $subtotal = $workorder?->getWorkorderTotalAmount();
                                                    @endphp

                                                    <tr>
                                                        <th>{{ __('Sub Total') }} :</th>
                                                        <td>{{ $subtotal ? priceFormat($subtotal) : '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>{{ __('Discount') }} :</th>
                                                        <td>{{ priceFormat($invoice->discount) }}</td>
                                                    </tr>
                                                    <tr>

                                                        <td class="pe-0 pt-0">

                                                            <hr class="mb-3 mt-0" />
                                                            <h5 class="text-primary m-r-10 ">{{ __('Grand Total') }} :</h5>
                                                        </td>
                                                        <td class="ps-0 pt-0">

                                                            <hr class="mb-3 mt-0" />
                                                            <h5 class="text-primary">
                                                                {{ priceFormat($invoice->total - $invoice->discount) }}
                                                            </h5>
                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 text-dark">
                                    @if (!empty($invoice->notes))
                                        {{ __('Notes') }} : <p>{{ $invoice->notes }}</p>
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection



@push('script-page')
    <script src="https://js.stripe.com/v3/"></script>

    @if (
        $paymentSettings['STRIPE_PAYMENT'] == 'on' &&
            !empty($paymentSettings['STRIPE_KEY']) &&
            !empty($paymentSettings['STRIPE_SECRET']))
        <script type="text/javascript">
            let stripeCardInstance = null;

            $(document).on('click', '.stripe_payment_tab', function() {
                // Destroy old Stripe element if exists
                if (stripeCardInstance) {
                    stripeCardInstance.unmount();
                    $('#card-element').html(''); // Clear old element content
                }

                // Create new Stripe instance
                const stripe = Stripe('{{ $paymentSettings['STRIPE_KEY'] }}');
                const elements = stripe.elements();
                const style = {
                    base: {
                        fontSize: '14px',
                        color: '#32325d',
                    },
                };
                stripeCardInstance = elements.create('card', {
                    style: style
                });
                stripeCardInstance.mount('#card-element');

                // Attach submit handler only once
                const stripeForm = document.getElementById('stripe-payment');
                if (!stripeForm.dataset.handlerAttached) {
                    stripeForm.addEventListener('submit', function(event) {
                        event.preventDefault();

                        const billingDetails = {
                            line1: document.querySelector('[name="state"]')?.value || '',
                            city: document.querySelector('[name="city"]')?.value || '',
                            postal_code: document.querySelector('[name="zipcode"]')?.value || '',
                            country: document.querySelector('[name="country"]')?.value || ''
                        };

                        stripe.createToken(stripeCardInstance).then(function(result) {
                            if (result.error) {
                                $("#stripe_card_errors").html(result.error.message);
                                $.NotificationApp.send("Error", result.error.message, "top-right",
                                    "rgba(0,0,0,0.2)", "error");
                            } else {
                                const token = result.token;
                                const hiddenInput = document.createElement('input');
                                hiddenInput.setAttribute('type', 'hidden');
                                hiddenInput.setAttribute('name', 'stripeToken');
                                hiddenInput.setAttribute('value', token.id);
                                stripeForm.appendChild(hiddenInput);
                                stripeForm.submit();
                            }
                        });
                    });
                    stripeForm.dataset.handlerAttached = "true";
                }
            });
        </script>
    @endif
@endpush
