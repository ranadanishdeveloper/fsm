<div class="dt-responsive table-responsive">
    <table class="table table-hover advance-datatable">
        <thead>
            <tr>
                <th>{{ __('Attendance') }}</th>
                <th>{{ __('Clock In Date') }}</th>
                <th>{{ __('Clock In') }}</th>
                <th>{{ __('Clock Out Date') }}</th>
                <th>{{ __('Clock Out') }}</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($attendances as $attendance)
                <tr>
                    <td>{{ $attendance->employees->name }} </td>
                    <td>{{ dateFormat($attendance->start_time) }} </td>
                    <td>{{ timeFormat($attendance->start_time) }} </td>
                    <td>{{ !empty($attendance->end_time) ? dateFormat($attendance->end_time) : '-' }}
                    <td>{{ !empty($attendance->end_time) ? timeFormat($attendance->end_time) : '-' }}
                    </td>

                </tr>
            @endforeach

        </tbody>
    </table>
</div>
