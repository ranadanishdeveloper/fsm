<div class="dt-responsive table-responsive">
    <table class="table table-hover advance-datatable">
        <thead>
            <tr>
                <th>{{ __('Request') }}</th>
                <th>{{ __('Client') }}</th>
                <th>{{ __('Asset') }}</th>
                <th>{{ __('Due Date') }}</th>
                <th>{{ __('Priority') }}</th>
                <th>{{ __('Status') }}</th>
                <th>{{ __('Assign') }}</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($WORequests as $woRequest)
                <tr>
                    <td class="text-truncate" style="max-width:100px;">
                        {{ $woRequest->request_detail }}
                    </td>
                    <td>{{ !empty($woRequest->clients) ? $woRequest->clients->name : '-' }} </td>
                    <td>{{ !empty($woRequest->assets) ? $woRequest->assets->name : '-' }} </td>
                    <td>{{ dateFormat($woRequest->due_date) }} </td>

                    <td>
                        @if ($woRequest->priority == 'low')
                            <span
                                class="badge text-bg-primary">{{ \App\Models\WORequest::priority()[$woRequest->priority] }}</span>
                        @elseif($woRequest->priority == 'medium')
                            <span
                                class="badge text-bg-info">{{ \App\Models\WORequest::priority()[$woRequest->priority] }}</span>
                        @elseif($woRequest->priority == 'high')
                            <span
                                class="badge text-bg-warning">{{ \App\Models\WORequest::priority()[$woRequest->priority] }}</span>
                        @elseif($woRequest->priority == 'critical')
                            <span
                                class="badge text-bg-danger">{{ \App\Models\WORequest::priority()[$woRequest->priority] }}</span>
                        @endif

                    </td>
                    <td>
                        @if ($woRequest->status == 'pending')
                            <span
                                class="badge text-bg-warning">{{ \App\Models\WORequest::status()[$woRequest->status] }}</span>
                        @elseif($woRequest->status == 'in_progress')
                            <span
                                class="badge text-bg-primary">{{ \App\Models\WORequest::status()[$woRequest->status] }}</span>
                        @elseif($woRequest->status == 'completed')
                            <span
                                class="badge text-bg-success">{{ \App\Models\WORequest::status()[$woRequest->status] }}</span>
                        @elseif($woRequest->status == 'cancel')
                            <span
                                class="badge text-bg-danger">{{ \App\Models\WORequest::status()[$woRequest->status] }}</span>
                        @endif

                    </td>
                    <td>{{ !empty($woRequest->assigned) ? $woRequest->assigned->name : '-' }} </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
