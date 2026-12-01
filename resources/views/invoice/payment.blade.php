
    <div class="modal-body" id="paymentModal" style="">
        <div class="payment-method">
            <div class="card-body">
                <ul class="nav nav-tabs profile-tabs border-bottom mb-3 d-print-none" id="myTab" role="tablist">
                    @if ($settings['bank_transfer_payment'] == 'on')
                        <li class="nav-item">
                            <a class="nav-link text-sm active" id="profile-tab-1" data-bs-toggle="tab"
                                href="#bank_transfer" role="tab" aria-selected="true">{{ __('Bank Transfer') }} </a>

                        </li>
                    @endif

                    @if ($settings['STRIPE_PAYMENT'] == 'on' && !empty($settings['STRIPE_KEY']) && !empty($settings['STRIPE_SECRET']))
                        <li class="nav-item">

                            <a class="nav-link text-sm stripe_payment_tab" id="profile-tab-2" data-bs-toggle="tab"
                                href="#stripe_payment" role="tab" aria-selected="true">{{ __('Stripe') }}</a>
                        </li>
                    @endif


                    @if (
                        $settings['paypal_payment'] == 'on' &&
                            !empty($settings['paypal_client_id']) &&
                            !empty($settings['paypal_secret_key']))
                        <li class="nav-item">
                            <a class="nav-link text-sm" id="profile-tab-3" data-bs-toggle="tab" href="#paypal_payment"
                                role="tab" aria-selected="true">
                                {{ __('Paypal') }} </a>
                        </li>
                    @endif

                    @if (
                        $settings['flutterwave_payment'] == 'on' &&
                            !empty($settings['flutterwave_public_key']) &&
                            !empty($settings['flutterwave_secret_key']))
                        <li class="nav-item">
                            <a class="nav-link text-sm" id="profile-tab-3" data-bs-toggle="tab"
                                href="#flutterwave_payment" role="tab" aria-selected="true">
                                {{ __('Flutterwave') }}
                            </a>
                        </li>
                    @endif

                    @if (
                        $settings['paystack_payment'] == 'on' &&
                            !empty($settings['paystack_public_key']) &&
                            !empty($settings['paystack_secret_key']))
                        <li class="nav-item">
                            <a class="nav-link text-sm" id="profile-tab-3" data-bs-toggle="tab" href="#paystack_payment"
                                role="tab" aria-selected="true">
                                {{ __('Paystack') }}
                            </a>
                        </li>
                    @endif


                </ul>

                <div class="tab-content">
                    @if ($settings['bank_transfer_payment'] == 'on')
                        <div class="tab-pane fade active show" id="bank_transfer">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class=" profile-user-box">
                                        <form
                                            action="{{ route('invoice.banktransfer.payment', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id)) }}"
                                            method="post" class="require-validation" id="bank-payment"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="card-name-on"
                                                            class="f-w-600 mb-1 text-start">{{ __('Bank Name') }}</label>
                                                        <p>{{ $settings['bank_name'] }}</p>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="card-name-on"
                                                            class="f-w-600 mb-1 text-start">{{ __('Bank Holder Name') }}</label>
                                                        <p>{{ $settings['bank_holder_name'] }}
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="card-name-on"
                                                            class="f-w-600 mb-1 text-start">{{ __('Bank Account Number') }}</label>
                                                        <p>{{ $settings['bank_account_number'] }}
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="card-name-on"
                                                            class="f-w-600 mb-1 text-start">{{ __('Bank IFSC Code') }}</label>
                                                        <p>{{ $settings['bank_ifsc_code'] }}
                                                        </p>
                                                    </div>
                                                </div>
                                                @if (!empty($settings['bank_other_details']))
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="card-name-on"
                                                                class="f-w-600 mb-1 text-start">{{ __('Bank Other Details') }}</label>
                                                            <p>{{ $settings['bank_other_details'] }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="amount"
                                                            class="form-label text-dark">{{ __('Amount') }}</label>
                                                        <input type="number" name="amount"
                                                            class="form-control required" value="{{ $amount }}"
                                                            placeholder="{{ __('Enter Amount') }}" required readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="card-name-on"
                                                            class="form-label text-dark">{{ __('Attachment') }}</label>
                                                        <input type="file" name="receipt" id="receipt"
                                                            class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="notes"
                                                            class="form-label text-dark">{{ __('Notes') }}</label>
                                                        <input type="text" name="notes" class="form-control "
                                                            value="" placeholder="{{ __('Enter notes') }}">
                                                    </div>
                                                </div>
                                                <div class="col-sm-12 ">
                                                    <input type="submit" value="{{ __('Pay') }}"
                                                        class="btn btn-secondary">
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($settings['STRIPE_PAYMENT'] == 'on' && !empty($settings['STRIPE_KEY']) && !empty($settings['STRIPE_SECRET']))
                        <div class="tab-pane fade " id="stripe_payment">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class=" profile-user-box">
                                        <form
                                            action="{{ route('invoice.stripe.payment', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id)) }}"
                                            method="post" class="require-validation" id="stripe-payment">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="amount"
                                                            class="form-label text-dark">{{ __('Amount') }}</label>
                                                        <input type="number" name="amount"
                                                            class="form-control required" value="{{ $amount }}"
                                                            placeholder="{{ __('Enter Amount') }}" required readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="card-name-on"
                                                            class="form-label text-dark">{{ __('Card Name') }}</label>
                                                        <input type="text" name="name" id="card-name-on"
                                                            class="form-control required"
                                                            placeholder="{{ __('Card Holder Name') }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="card-name-on"
                                                        class="form-label text-dark">{{ __('Card Details') }}</label>
                                                    <div id="card-element">
                                                    </div>
                                                    <div id="stripe_card_errors" role="alert">
                                                    </div>
                                                </div>


                                                <div class="col-sm-12 mt-3">

                                                    <input type="submit" value="{{ __('Pay Now') }}"
                                                        class="btn btn-secondary">
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if (
                        $settings['paypal_payment'] == 'on' &&
                            !empty($settings['paypal_client_id']) &&
                            !empty($settings['paypal_secret_key']))
                        <div class="tab-pane fade" id="paypal_payment">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class=" profile-user-box">
                                        <form
                                            action="{{ route('invoice.paypal', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id)) }}"
                                            method="post" class="require-validation">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="amount"
                                                            class="form-label text-dark">{{ __('Amount') }}</label>
                                                        <input type="number" name="amount"
                                                            class="form-control required" value="{{ $amount }}"
                                                            placeholder="{{ __('Enter Amount') }}" required readonly>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12 ">
                                                    <input type="submit" value="{{ __('Pay Now') }}"
                                                        class="btn btn-secondary">
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if (
                        $settings['flutterwave_payment'] == 'on' &&
                            !empty($settings['flutterwave_public_key']) &&
                            !empty($settings['flutterwave_secret_key']))
                        <div class="tab-pane fade" id="flutterwave_payment">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class=" profile-user-box">
                                        <form action="#" method="post" class="require-validation"
                                            id="flutterwavePaymentForm">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">

                                                        <label for="amount"
                                                            class="form-label text-dark">{{ __('Amount') }}</label>
                                                        <input type="number" name="amount"
                                                            class="form-control amount required"
                                                            value="{{ $amount }}"
                                                            placeholder="{{ __('Enter Amount') }}" required readonly>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12 ">
                                                    <input type="button" value="{{ __('Pay Now') }}"
                                                        class="btn btn-secondary" id="flutterwavePaymentBtn">
                                                </div>

                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (
                        $settings['paystack_payment'] == 'on' &&
                            !empty($settings['paystack_public_key']) &&
                            !empty($settings['paystack_secret_key']))
                        <div class="tab-pane fade" id="paystack_payment">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class=" profile-user-box">
                                        <form class="require-validation" method="POST" id="paystack-payment-form"
                                            action="{{ route('invoice.paystack.payment', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id)) }}">

                                            @csrf
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">

                                                        <label for="amount"
                                                            class="form-label text-dark">{{ __('Amount') }}</label>
                                                        <input type="number" name="amount"
                                                            class="form-control amount required"
                                                            value="{{ $amount }}"
                                                            placeholder="{{ __('Enter Amount') }}" required readonly>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12 ">
                                                    <input type="button" value="{{ __('Pay Now') }}"
                                                        class="btn btn-secondary" id="paystackPaymentBtn">
                                                </div>

                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>

    </div>


<script src="https://api.ravepay.co/flwv3-pug/getpaidx/api/flwpbf-inline.js"></script>

<script>
    $(document).on("click", "#flutterwavePaymentBtn", function() {
        var amount = $('.amount').val().trim();
        if (!amount || amount <= 0) {
            alert('Please enter a valid amount');
            return;
        }

        var tx_ref = "RX1_" + Math.floor((Math.random() * 1000000000) + 1);
        var customer_email = '{{ \Auth::user()->email }}';
        var customer_name = '{{ \Auth::user()->name }}';
        var flutterwave_public_key = '{{ $paymentSettings['flutterwave_public_key'] }}';
        var currency = '{{ $paymentSettings['CURRENCY'] }}';

        var flutterwavePayment = getpaidSetup({
            txref: tx_ref,
            PBFPubKey: flutterwave_public_key,
            amount: amount, // Ensure amount is passed
            currency: currency,
            customer_email: customer_email,
            customer_name: customer_name,
            meta: [{
                metaname: "payment_id",
                metavalue: "id"
            }],
            onclose: function() {},
            callback: function(result) {
                if (result.tx.chargeResponseCode == "00" || result.tx.chargeResponseCode == "0") {
                    var txRef = result.tx.txRef;
                    var redirectUrl =
                        "{{ url('invoice/flutterwave') }}/{{ \Illuminate\Support\Facades\Crypt::encrypt($amount) }}/" +
                        txRef + "?amount=" + amount;
                    window.location.href = redirectUrl;
                } else {
                    alert('Payment failed');
                }
                flutterwavePayment.close();
            }
        });
    });
</script>

<script src="{{ asset('assets/js/plugins/jquery.form.min.js') }}"></script>
<script src="https://js.paystack.co/v1/inline.js"></script>

@if (isset($paymentSettings['paystack_payment']) && $paymentSettings['paystack_payment'] == 'on')
    <script>
        $(document).on("click", "#paystackPaymentBtn", function() {

            $('#paystack-payment-form').ajaxForm(function(res) {
                if (res.flag == 1) {
                    var paystack_callback = "{{ url('/invoice/paystack') }}";
                    var order_id = '{{ time() }}';
                    var coupon_id = res.coupon;
                    var handler = PaystackPop.setup({
                        key: '{{ $paymentSettings['paystack_public_key'] }}',
                        email: res.email,
                        amount: res.total_price * 100,
                        currency: res.currency,
                        ref: 'pay_ref_id' + Math.floor((Math.random() * 1000000000) +
                            1
                        ), // generates a pseudo-unique reference. Please replace with a reference you generated. Or remove the line entirely so our API will generate one for you
                        metadata: {
                            custom_fields: [{
                                display_name: "Email",
                                variable_name: "email",
                                value: res.email,
                            }]
                        },

                        callback: function(response) {
                            window.location.href = paystack_callback + '/' + response
                                .reference + '/' + '{{ encrypt($amount) }}' +
                                '?coupon_id=' + coupon_id;
                        },
                        onClose: function() {
                            alert('window closed');
                        }
                    });
                    handler.openIframe();
                    console.log(handler);
                } else if (res.flag == 2) {

                } else {
                    show_toastr('Error', data.message, 'msg');
                }

            }).submit();
        });
    </script>
@endif
