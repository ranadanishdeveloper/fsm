{{ Form::model($trip, array('route' => array('trip.update', encrypt($trip->id)), 'method' => 'PUT')) }}
<div class="modal-body">
    <div class="row">
        <div class="form-group col-md-6">
            {{ Form::label('workorder_id', __('Work Order'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {{ Form::select('workorder_id', $workOrder, null, ['class' => 'form-control select2', 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('user_id', __('Assign User'), ['class' => 'form-label']) }} <span class="text-danger">*</span>
            {{ Form::select('user_id', $users, null, ['class' => 'form-control select2', 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('start_time', __('Start Time'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {{ Form::dateTimeLocal('start_time', null, ['class' => 'form-control', 'placeholder' => __('Enter start time'), 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('end_time', __('End Time'), ['class' => 'form-label']) }} <span class="text-danger">*</span>
            {{ Form::dateTimeLocal('end_time', null, ['class' => 'form-control', 'placeholder' => __('Enter end time'), 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('distance', __('Distance Travelled (KM)'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {{ Form::number('distance', null, ['class' => 'form-control', 'placeholder' => __('Enter Distance Travelled'), 'required' => 'required', 'step' => 'any']) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('description', __('description'), ['class' => 'form-label']) }}  
            {{ Form::textarea('description', null, ['class' => 'form-control', 'placeholder' => __('Enter description'), 'rows' => '2']) }}
        </div>

    </div>
</div>
<div class="modal-footer">
    {{ Form::submit(__('Update'), ['class' => 'btn btn-secondary ml-10']) }}
</div>
{{ Form::close() }}
