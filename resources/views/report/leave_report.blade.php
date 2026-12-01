<div class="dt-responsive table-responsive">
    <table class="table table-hover advance-datatable">
        <thead>
            <tr>
                <th>{{ __('leave') }}</th>
                <th>{{ __('Start Date') }}</th>
                <th>{{ __('End Date') }}</th>
                <th>{{ __('reason') }}</th>
                <th>{{ __('Status') }}</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($leaves as $leave)
                <tr>
                    <td>{{ $leave->employees->name }} </td>
                    <td>{{ dateFormat($leave->start_date) }} </td>
                    <td>{{ !empty($leave->end_date) ? dateFormat($leave->end_date) : '-' }}
                    </td>
                    <td>{{ !empty($leave->reason) ? $leave->reason : '-' }}
                    <td>
                        @if ($leave->status == 'approved')
                            <span class="badge text-bg-success">{{ \App\Models\Leave::status()[$leave->status] }}</span>
                        @elseif($leave->status == 'pending')
                            <span class="badge text-bg-info">{{ \App\Models\Leave::status()[$leave->status] }}</span>
                        @elseif($leave->status == 'rejected')
                            <span class="badge text-bg-danger">{{ \App\Models\Leave::status()[$leave->status] }}</span>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
