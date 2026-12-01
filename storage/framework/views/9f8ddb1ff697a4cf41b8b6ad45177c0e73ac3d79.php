<?php echo e(Form::open(['url' => 'trip', 'method' => 'post'])); ?>

<div class="modal-body">
    <div class="row">
        <div class="form-group col-md-6">
            <?php echo e(Form::label('workorder_id', __('Work Order'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo e(Form::select('workorder_id', $workOrder, null, ['class' => 'form-control select2', 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('user_id', __('Assign User'), ['class' => 'form-label'])); ?> <span class="text-danger">*</span>
            <?php echo e(Form::select('user_id', $users, null, ['class' => 'form-control select2', 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('start_time', __('Start Time'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo e(Form::dateTimeLocal('start_time', null, ['class' => 'form-control', 'placeholder' => __('Enter start time'), 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('end_time', __('End Time'), ['class' => 'form-label'])); ?> <span class="text-danger">*</span>
            <?php echo e(Form::dateTimeLocal('end_time', null, ['class' => 'form-control', 'placeholder' => __('Enter end time'), 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('distance', __('Distance Travelled (KM)'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo e(Form::number('distance', null, ['class' => 'form-control', 'placeholder' => __('Enter Distance Travelled'), 'required' => 'required', 'step' => 'any'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('description', __('description'), ['class' => 'form-label'])); ?>  
            <?php echo e(Form::textarea('description', null, ['class' => 'form-control', 'placeholder' => __('Enter description'), 'rows' => '2'])); ?>

        </div>

    </div>
</div>
<div class="modal-footer">
    <?php echo e(Form::submit(__('Create'), ['class' => 'btn btn-secondary ml-10'])); ?>

</div>
<?php echo e(Form::close()); ?>

<?php /**PATH /home/itechleadz-solutions/Pictures/FSM/main_file/resources/views/trip/create.blade.php ENDPATH**/ ?>