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
            </tr>
        </thead>
        <tbody>
            @foreach ($workorders as $workorder)
                <tr>
                    <td><a href="{{ route('workorder.show', encrypt($workorder->id)) }}"">
                            {{ workOrderPrefix() . $workorder->wo_id }} </a></td>
                    <td>{{ $workorder->wo_detail }} </td>
                    <td>{{ !empty($workorder->types) ? $workorder->types->type : '-' }} </td>
                    <td>{{ !empty($workorder->clients) ? $workorder->clients->name : '-' }} </td>
                    <td>{{ !empty($workorder->assets) ? $workorder->assets->name : '-' }} </td>
                    <td>{{ dateFormat($workorder->due_date) }} </td>
                    <td>
                        @if ($workorder->priority == 'low')
                            <span
                                class="badge text-bg-primary">{{ \App\Models\WORequest::priority()[$workorder->priority] }}</span>
                        @elseif($workorder->priority == 'medium')
                            <span
                                class="badge text-bg-info">{{ \App\Models\WORequest::priority()[$workorder->priority] }}</span>
                        @elseif($workorder->priority == 'high')
                            <span
                                class="badge text-bg-warning">{{ \App\Models\WORequest::priority()[$workorder->priority] }}</span>
                        @elseif($workorder->priority == 'critical')
                            <span
                                class="badge text-bg-danger">{{ \App\Models\WORequest::priority()[$workorder->priority] }}</span>
                        @endif
                    </td>
                    <td>
                        @if ($workorder->status == 'pending')
                            <span
                                class="badge text-bg-warning">{{ \App\Models\Workorder::status()[$workorder->status] }}</span>
                        @elseif($workorder->status == 'on_hold')
                            <span
                                class="badge text-bg-primary">{{ \App\Models\Workorder::status()[$workorder->status] }}</span>
                        @elseif($workorder->status == 'approved' || $workorder->status == 'completed')
                            <span
                                class="badge text-bg-success">{{ \App\Models\Workorder::status()[$workorder->status] }}</span>
                        @else
                            <span
                                class="badge text-bg-danger">{{ \App\Models\Workorder::status()[$workorder->status] }}</span>
                        @endif

                    </td>
                    <td>{{ !empty($workorder->assigned) ? $workorder->assigned->name : '-' }} </td>
                    <td>{{ priceFormat($workorder->getWorkorderTotalAmount()) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
