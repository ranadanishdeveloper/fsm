<?php echo e(Form::model($wORequest, ['route' => ['wo-request.update', encrypt($wORequest->id)], 'method' => 'PUT'])); ?>

<div class="modal-body">
    <div class="row">
        <div class="form-group col-md-12">
            <?php echo e(Form::label('request_detail', __('Request Detail'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo e(Form::textarea('request_detail', null, ['class' => 'form-control', 'rows' => 1, 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('client', __('Client'), ['class' => 'form-label'])); ?>

            <span class="text-danger">*</span>

            <?php echo Form::select('client', $clients, null, [
                'class' => 'form-control hidesearch',
                'required' => 'required',
                'id' => 'client_id',
            ]); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('asset', __('Asset'), ['class' => 'form-label'])); ?>

            <span class="text-danger">*</span>
            <?php echo e(Form::select('asset', [$wORequest->asset => $wORequest->assets->name], $wORequest->asset, [
                'class' => 'form-control select2',
                'id' => 'asset_id',
                'required',
            ])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('due_date', __('Due Date'), ['class' => 'form-label'])); ?> <span class="text-danger">*</span>
            <?php echo e(Form::date('due_date', null, ['class' => 'form-control', 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('priority', __('Priority'), ['class' => 'form-label'])); ?> <span class="text-danger">*</span>
            <?php echo Form::select('priority', $priority, null, ['class' => 'form-control hidesearch', 'required' => 'required']); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('status', __('Status'), ['class' => 'form-label'])); ?> <span class="text-danger">*</span>
            <?php echo Form::select('status', $status, null, ['class' => 'form-control hidesearch', 'required' => 'required']); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('assign', __('Assign Employee'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo Form::select('assign', $users, null, ['class' => 'form-control hidesearch']); ?>

        </div>
        <div class="form-group col-md-12">
            <?php echo e(Form::label('notes', __('Notes'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::textarea('notes', null, ['class' => 'form-control', 'rows' => 2])); ?>

        </div>
        <hr>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('preferred_date', __('Preferred Date'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::date('preferred_date', null, ['class' => 'form-control'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('preferred_time', __('Preferred Time'), ['class' => 'form-label'])); ?>

            <?php echo Form::select('preferred_time', $time, null, ['class' => 'form-control hidesearch']); ?>

        </div>
        <div class="form-group col-md-12">
            <?php echo e(Form::label('preferred_note', __('Preference Note'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::textarea('preferred_note', null, ['class' => 'form-control', 'rows' => 1])); ?>

        </div>
    </div>
</div>
<div class="modal-footer">
    <?php echo e(Form::submit(__('Update'), ['class' => 'btn btn-secondary ml-10'])); ?>

</div>
<?php echo e(Form::close()); ?>

<script>
    $(document).on('change', '#client_id', function() {
        let client_id = $(this).val();
        $.ajax({
            url: "<?php echo e(url('get-client-assets')); ?>/" + client_id,
            type: "GET",
            dataType: "json",
            success: function(response) {
                let options = '<option value="">Select Asset</option>';
                $.each(response, function(index, asset) {
                    options += '<option value="' + asset.id + '">' +
                        asset.name + '</option>';
                });
                $('#asset_id').html(options);
            }
        });
    });
</script>
<?php /**PATH /home/itechleadz-solutions/Pictures/FSM/main_file/resources/views/wo_request/edit.blade.php ENDPATH**/ ?>