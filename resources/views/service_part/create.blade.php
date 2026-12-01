{{ Form::open(['url' => 'services-parts', 'method' => 'post']) }}
<div class="modal-body wrapper">
    <div class="row">
        <div class="form-group col-md-12 d-flex justify-content-between align-items-center">
            <div>
                <div class="form-check custom-chek form-check-inline">
                    <input class="form-check-input type" type="radio" value="service" id="service" name="type"
                        checked>
                    <label class="form-check-label" for="service">{{ __('Service') }}</label>
                </div>
                <div class="form-check custom-chek form-check-inline">
                    <input class="form-check-input type" type="radio" value="part" id="part" name="type">
                    <label class="form-check-label" for="part">{{ __('Part') }}</label>
                </div>
            </div>
            @php
                $subscriptionData = currentSubscription();
            @endphp
            @if (settings()['openai_module'] == 'on' &&
                    (Auth::user()->type === 'super admin' ||
                        ($subscriptionData['pricing_feature_settings'] === 'off' ||
                            $subscriptionData['subscription']->enabled_openai == 1)))
                <a href="javascript:void(0)" id="aiContentBtn" class="btn btn-primary aiModal" data-size="lg"
                    data-url="{{ route('generate.template', ['service']) }}"
                    data-title="{{ __('AI Content Generator') }}">
                    <span>{{ __('AI Content Generator') }}</span>
                </a>
            @endif
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('title', __('Title'), ['class' => 'form-label']) }} <span class="text-danger">*</span>
            {{ Form::text('title', null, ['class' => 'form-control', 'placeholder' => __('Enter title'), 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('sku', __('SKU'), ['class' => 'form-label']) }} <span class="text-danger">*</span>
            {{ Form::text('sku', null, ['class' => 'form-control', 'placeholder' => __('Enter sku'), 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('price', __('Price'), ['class' => 'form-label']) }} <span class="text-danger">*</span>
            {{ Form::text('price', null, ['class' => 'form-control', 'placeholder' => __('Enter price'), 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('unit', __('Unit'), ['class' => 'form-label']) }} <span class="text-danger">*</span>
            {{ Form::text('unit', null, ['class' => 'form-control', 'placeholder' => __('Enter unit')]) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('assign', __('Assign Employee'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {!! Form::select('assign', $users, null, ['class' => 'form-control hidesearch']) !!}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('description', __('Description'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {{ Form::text('description', null, ['class' => 'form-control', 'placeholder' => __('Enter description')]) }}
        </div>
    </div>
    <div class="service_tasks">
        <div class="row">
            <div class="col-sm-12">
                <a href="#" class="btn btn-secondary btn-xs service_task_clone float-end"><i
                        class="ti ti-plus"></i></a>
            </div>
        </div>
        <div class="row service_task">
            <div class="form-group col-md-4">
                {{ Form::label('task', __('Service Task Title'), ['class' => 'form-label']) }}
                {{ Form::text('task[]', null, ['class' => 'form-control', 'placeholder' => __('service task title')]) }}
            </div>
            <div class="form-group col-md-3">
                {{ Form::label('duration', __('Duration'), ['class' => 'form-label']) }}
                {{ Form::text('duration[]', null, ['class' => 'form-control', 'placeholder' => __('like 1 Hour 20 Min')]) }}
            </div>
            <div class="form-group col-md-3">
                {{ Form::label('task_description', __('Description'), ['class' => 'form-label']) }} <span
                    class="text-danger">*</span>
                {{ Form::text('task_description[]', null, ['class' => 'form-control', 'placeholder' => __('description')]) }}
            </div>
            <div class="col-auto">
                <a href="#" class="f-20 text-danger service_task_remove "> <i class="ti ti-trash"></i></a>
            </div>
        </div>
        <div class="service_task_results"></div>
    </div>
</div>
<div class="modal-footer">
    {{ Form::submit(__('Create'), ['class' => 'btn btn-secondary ml-10']) }}
</div>
{{ Form::close() }}
<script>
    $('.type').on('click', function() {
        var type = $(this).val();
        if (type == 'service') {
            $('.service_tasks').removeClass('d-none');
        } else {
            $('.service_tasks').addClass('d-none');
        }
    });

    $('.wrapper').on('click', '.service_task_remove', function() {
        $('.service_task_remove').closest('.wrapper').find('.service_task').not(':first').last().remove();
    });
    $('.wrapper').on('click', '.service_task_clone', function() {
        $('.service_task_clone').closest('.wrapper').find('.service_task').first().clone().appendTo(
            '.service_task_results');
    });

    $('.type').on('click', function() {

        var type = $(this).val();

        if (type == 'service') {
            $('.service_tasks').removeClass('d-none');

            // change AI template
            $('#aiContentBtn').attr('data-url', "{{ route('generate.template', ['service']) }}");

        } else {

            $('.service_tasks').addClass('d-none');

            // change AI template
            $('#aiContentBtn').attr('data-url', "{{ route('generate.template', ['part']) }}");
        }

    });
</script>
