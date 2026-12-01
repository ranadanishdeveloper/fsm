<div class="dt-responsive table-responsive">
    <table class="table table-hover advance-datatable">
        <thead>
            <tr>
                <th>{{ __('ID') }}</th>
                <th>{{ __('Title') }}</th>
                <th>{{ __('Client') }}</th>
                <th>{{ __('Asset') }}</th>
                <th>{{ __('Amount') }}</th>
                <th>{{ __('Due Date') }}</th>
                <th>{{ __('Status') }}</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($estimations as $estimation)
                <tr>
                    <td><a href="{{ route('estimation.show', encrypt($estimation->id)) }}">{{ estimationPrefix() . $estimation->estimation_id }}
                        </a></td>
                    <td>{{ $estimation->title }} </td>
                    <td>{{ !empty($estimation->clients) ? $estimation->clients->name : '-' }} </td>
                    <td>{{ !empty($estimation->assets) ? $estimation->assets->name : '-' }} </td>
                    <td>{{ priceFormat($estimation->getEstimationSubTotalAmount()) }} </td>
                    <td>{{ dateFormat($estimation->due_date) }} </td>
                    <td>
                        @if ($estimation->status == 'pending')
                            <span
                                class="badge text-bg-warning">{{ \App\Models\Estimation::status()[$estimation->status] }}</span>
                        @elseif($estimation->status == 'on_hold')
                            <span
                                class="badge text-bg-primary">{{ \App\Models\Estimation::status()[$estimation->status] }}</span>
                        @elseif($estimation->status == 'approved' || $estimation->status == 'completed')
                            <span
                                class="badge text-bg-success">{{ \App\Models\Estimation::status()[$estimation->status] }}</span>
                        @else
                            <span
                                class="badge text-bg-danger">{{ \App\Models\Estimation::status()[$estimation->status] }}</span>
                        @endif

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
