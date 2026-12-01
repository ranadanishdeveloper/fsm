{{ Form::model($leave, ['route' => ['leave.update', encrypt($leave->id)], 'method' => 'PUT']) }}
<div class="modal-body">
    <div class="row">
        <div class="form-group col-md-12">
            {{ Form::label('employee_id', __('Employee'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {{ Form::select('employee_id', $employees, null, ['class' => 'form-control hidesearch', 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('start_date', __('Start Date'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {{ Form::dateTimeLocal('start_date', null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('end_date', __('End Date'), ['class' => 'form-label']) }}<span class="text-danger">*</span>
            {{ Form::dateTimeLocal('end_date', null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>

        @if (\Auth::user()->type != 'employee')
            <div class="form-group col-md-12">
                {{ Form::label('status', __('Status'), ['class' => 'form-label']) }} <span class="text-danger">*</span>
                {{ Form::select('status', $status, null, ['class' => 'form-control hidesearch', 'required' => 'required']) }}
            </div>
        @endif
        <div class="form-group col-md-12">
            {{ Form::label('reason', __('Reason'), ['class' => 'form-label']) }}<span class="text-danger">*</span>
            {{ Form::textarea('reason', null, ['class' => 'form-control', 'rows' => '2', 'required' => 'required']) }}
        </div>
    </div>
</div>
<div class="modal-footer">
    {{ Form::submit(__('Update'), ['class' => 'btn btn-secondary ml-10']) }}
</div>
{{ Form::close() }}
