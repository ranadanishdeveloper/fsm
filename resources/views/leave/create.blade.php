{{ Form::open(['url' => 'leave', 'method' => 'post']) }}
<div class="modal-body pt-1">
    @php
        $subscriptionData = currentSubscription();
    @endphp
    @if (settings()['openai_module'] == 'on' &&
            (Auth::user()->type === 'super admin' ||
                ($subscriptionData['pricing_feature_settings'] === 'off' ||
                    $subscriptionData['subscription']->enabled_openai == 1)))
        <div class="text-end">
            <a href="javascript:void(0)" class="btn btn-primary mb-2 aiModal" data-bs-toggle="tooltip"
                data-bs-placement="left" title="{{ __('AI Content Generator') }}" data-size="lg"
                data-url="{{ route('generate.template', ['leave']) }}" data-title = "{{ __('AI Content Generator') }}">
                {{ __('AI Content Generator') }}
            </a>
        </div>
    @endif
    <div class="row">
        @if (\Auth::user()->type != 'employee')
            <div class="form-group col-md-12">
                {{ Form::label('employee_id', __('Employee'), ['class' => 'form-label']) }} <span
                    class="text-danger">*</span>
                {{ Form::select('employee_id', $employees, null, ['class' => 'form-control hidesearch', 'required' => 'required']) }}
            </div>
        @else
            {!! Form::hidden('employee_id', \Auth::user()->id, []) !!}
        @endif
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
    {{ Form::submit(__('Create'), ['class' => 'btn btn-secondary ml-10']) }}
</div>
{{ Form::close() }}
