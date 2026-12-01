<?php echo e(Form::model($asset, ['route' => ['asset.update', encrypt($asset->id)], 'method' => 'PUT'])); ?>

<div class="modal-body">
    <div class="row">
        <div class="form-group col-md-6">
            <?php echo e(Form::label('name', __('Asset Name'), ['class' => 'form-label'])); ?> <span class="text-danger">*</span>
            <?php echo e(Form::text('name', null, ['class' => 'form-control', 'placeholder' => __('Enter name'), 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('asset_number', __('Asset Number'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo e(Form::text('asset_number', null, ['class' => 'form-control', 'placeholder' => __('Enter asset number'), 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('client_id', __('Client Name'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo Form::select('client_id', $client, null, ['class' => 'form-control hidesearch', 'required' => 'required']); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('giai', __('GIAI'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::text('giai', null, ['class' => 'form-control', 'placeholder' => __('Enter giai')])); ?>

        </div>

        <div class="form-group col-md-6">
            <?php echo e(Form::label('order_date', __('Order Date'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo e(Form::date('order_date', null, ['class' => 'form-control', 'placeholder' => __('Enter order date'), 'required' => 'required'])); ?>

        </div>

        <div class="form-group col-md-6">
            <?php echo e(Form::label('purchase_date', __('Purchase Date'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo e(Form::date('purchase_date', null, ['class' => 'form-control', 'required' => 'required'])); ?>

        </div>

        <div class="form-group col-md-6">
            <?php echo e(Form::label('installation_date', __('Installation Date'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo e(Form::date('installation_date', null, ['class' => 'form-control', 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('warranty_expiration', __('Warranty Expiration'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::date('warranty_expiration', null, ['class' => 'form-control'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('warranty_notes', __('Warranty Notes'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::textarea('warranty_notes', null, ['class' => 'form-control', 'rows' => 1])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('assign', __('Assign Employee'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo Form::select('assign', $users, null, ['class' => 'form-control hidesearch']); ?>

        </div>
        <div class="form-group col-md-12">
            <?php echo e(Form::label('description', __('Description'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::textarea('description', null, ['class' => 'form-control', 'rows' => 2])); ?>

        </div>
    </div>
</div>
<div class="modal-footer">
    <?php echo e(Form::submit(__('Update'), ['class' => 'btn btn-secondary ml-10'])); ?>

</div>
<?php echo e(Form::close()); ?>

<?php /**PATH /home/itechleadz-solutions/Pictures/FSM/main_file/resources/views/asset/edit.blade.php ENDPATH**/ ?>