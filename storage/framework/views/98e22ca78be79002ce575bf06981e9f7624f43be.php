<?php echo e(Form::model($user, ['route' => ['client.update', encrypt($user->id)], 'method' => 'PUT'])); ?>

<div class="modal-body">
    <div class="row">
        <div class="form-group col-md-6">
            <?php echo e(Form::label('name', __('Name'), ['class' => 'form-label'])); ?> <span class="text-danger">*</span>
            <?php echo e(Form::text('name', null, ['class' => 'form-control', 'placeholder' => __('Enter Name'), 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('email', __('Email'), ['class' => 'form-label'])); ?> <span class="text-danger">*</span>
            <?php echo e(Form::text('email', null, ['class' => 'form-control', 'placeholder' => __('Enter email'), 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('phone_number', __('Phone Number'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo e(Form::text('phone_number', null, ['class' => 'form-control', 'placeholder' => __('Enter phone number'), 'required' => 'required'])); ?>

            <small class="form-text text-muted">
                <?php echo e(__('Please enter the number with country code. e.g., +91XXXXXXXXXX')); ?>

            </small>
        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('company', __('Company'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::text('company', !empty($user->clients) ? $user->clients->company : '', ['class' => 'form-control', 'placeholder' => __('Enter company')])); ?>

        </div>
    </div>
    <div class=" col-md-12 mb-20">
        <h5> <?php echo e(__('Service Address')); ?></h5>
    </div>
    <div class="row">
        <div class="form-group col-md-6">
            <?php echo e(Form::label('service_city', __('City'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo e(Form::text('service_city', !empty($user->clients) ? $user->clients->service_city : '', ['class' => 'form-control', 'placeholder' => __('Enter service city'), 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('service_state', __('State'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo e(Form::text('service_state', !empty($user->clients) ? $user->clients->service_state : '', ['class' => 'form-control', 'placeholder' => __('Enter service state'), 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('service_country', __('Country'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo e(Form::text('service_country', !empty($user->clients) ? $user->clients->service_country : '', ['class' => 'form-control', 'placeholder' => __('Enter service country'), 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('service_zip_code', __('Zip Code'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo e(Form::text('service_zip_code', !empty($user->clients) ? $user->clients->service_zip_code : '', ['class' => 'form-control', 'placeholder' => __('Enter service zip code'), 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-md-12">
            <?php echo e(Form::label('service_address', __('Address'), ['class' => 'form-label'])); ?> <span
                class="text-danger">*</span>
            <?php echo e(Form::textarea('service_address', !empty($user->clients) ? $user->clients->service_address : '', ['class' => 'form-control', 'rows' => 2, 'placeholder' => __('Enter service address'), 'required' => 'required'])); ?>

        </div>
    </div>
    <div class=" col-md-12 mb-20">
        <h5> <?php echo e(__('Billing Address')); ?></h5>
    </div>
    <div class="row ">
        <div class="form-group col-md-6">
            <?php echo e(Form::label('billing_city', __('City'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::text('billing_city', !empty($user->clients) ? $user->clients->billing_city : '', ['class' => 'form-control', 'placeholder' => __('Enter billing city')])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('billing_state', __('State'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::text('billing_state', !empty($user->clients) ? $user->clients->billing_state : '', ['class' => 'form-control', 'placeholder' => __('Enter billing state')])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('billing_country', __('Country'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::text('billing_country', !empty($user->clients) ? $user->clients->billing_country : '', ['class' => 'form-control', 'placeholder' => __('Enter billing country')])); ?>

        </div>
        <div class="form-group col-md-6">
            <?php echo e(Form::label('billing_zip_code', __('Zip Code'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::text('billing_zip_code', !empty($user->clients) ? $user->clients->billing_zip_code : '', ['class' => 'form-control', 'placeholder' => __('Enter billing zip code')])); ?>

        </div>
        <div class="form-group col-md-12">
            <?php echo e(Form::label('billing_address', __('Address'), ['class' => 'form-label'])); ?>

            <?php echo e(Form::textarea('billing_address', !empty($user->clients) ? $user->clients->billing_address : '', ['class' => 'form-control', 'rows' => 2, 'placeholder' => __('Enter billing address')])); ?>

        </div>
    </div>
</div>
<div class="modal-footer">
    <?php echo e(Form::submit(__('Update'), ['class' => 'btn btn-secondary ml-10'])); ?>

</div>
<?php echo e(Form::close()); ?>

<?php /**PATH /home/itechleadz-solutions/Pictures/FSM/main_file/resources/views/client/edit.blade.php ENDPATH**/ ?>