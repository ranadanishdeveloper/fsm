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

                </tr>
            @endforeach
        </tbody>
    </table>
</div>
