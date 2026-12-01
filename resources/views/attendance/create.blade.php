{{ Form::open(['url' => 'attendance', 'method' => 'post']) }}
<div class="modal-body">
    @php
        $subscriptionData = currentSubscription();
    @endphp
    @if (settings()['openai_module'] == 'on' &&
            (Auth::user()->type === 'super admin' ||
                ($subscriptionData['pricing_feature_settings'] === 'off' ||
                    $subscriptionData['subscription']->enabled_openai == 1)))
        <div class="text-end">
            <a href="javascript:void(0)" class="btn btn-primary mb-2 aiModal" data-size="lg"
                data-url="{{ route('generate.template', ['attendance']) }}" data-title="{{ __('AI Content Generator') }}">
                <span>{{ __('AI Content Generator') }}</span>
            </a>
        </div>
    @endif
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
            {{ Form::label('end_time', __('Clock Out'), ['class' => 'form-label']) }}
            {{ Form::dateTimeLocal('end_time', null, ['class' => 'form-control']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('description', __('Description'), ['class' => 'form-label']) }} <span
                class="text-danger">*</span>
            {{ Form::textarea('description', null, ['class' => 'form-control', 'rows' => '2', 'required' => 'required']) }}
        </div>
    </div>
</div>
<div class="modal-footer">
    {{ Form::submit(__('Create'), ['class' => 'btn btn-secondary ml-10']) }}
</div>
{{ Form::close() }}
