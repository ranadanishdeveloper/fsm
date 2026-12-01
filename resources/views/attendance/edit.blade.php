{{ Form::model($attendance, ['route' => ['attendance.update', encrypt($attendance->id)], 'method' => 'PUT']) }}
<div class="modal-body">
    <div class="row">
        <div class="form-group col-md-12">
            {{ Form::label('employee_id', __('Employee'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {{ Form::select('employee_id', $employees, null, ['class' => 'form-control hidesearch', 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('start_time', __('Clock In'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {{ Form::dateTimeLocal('start_time', null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('end_time', __('Clock Out'), ['class' => 'form-label']) }} <span class="text-danger">*</span>
            {{ Form::dateTimeLocal('end_time', null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('description', __('Description'), ['class' => 'form-label']) }} <span class="text-danger">*</span>
            {{ Form::textarea('description', null, ['class' => 'form-control', 'rows'=>'2','required' => 'required']) }}
        </div>
    </div>
</div>
<div class="modal-footer">
    {{ Form::submit(__('Update'), ['class' => 'btn btn-secondary ml-10']) }}
</div>
{{ Form::close() }}
