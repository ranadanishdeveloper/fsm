@extends('layouts.app')
@section('page-title')
    {{ __('Work Order Status') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            {{ __('Work Order Status') }}
        </li>
    </ul>
@endsection

@php
    $pipelines = [];
    foreach ($stages as $stage) {
        $pipelines[] = 'applicant-' . $stage->id;
    }
@endphp

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane show active" id="kanban-1" role="tabpanel">
                            <div class="pc-kanban-wrapper" data-plugin="dragula" data-containers='{!! json_encode($pipelines) !!}'>

                                @foreach ($stages as $stage)
                                    <div class="pc-kanban-column kanban-column">
                                        <div class="pc-kanban-header">
                                            <h4>
                                                {{ $stage->title }}
                                                <span class="countTodo counts">
                                                    ({{ $stage->requests->count() }})
                                                </span>
                                            </h4>
                                        </div>
                                        <div class="pc-kanban-body">
                                            <div class="pc-kanban-cards secondary" id="applicant-{{ $stage->id }}"
                                                data-stageId="{{ $stage->id }}">

                                                @foreach ($stage->requests as $request)

                                                    <div class="card border" data-applicantId="{{ $request->id }}">
                                                        <div class="card-body px-3 py-3">

                                                            <div class="float-end">
                                                                @if (Gate::check('show work order') || Gate::check('edit work order') || Gate::check('delete work order'))
                                                                    <div class="dropdown">
                                                                        <a class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
                                                                            href="#" data-bs-toggle="dropdown"
                                                                            aria-haspopup="true" aria-expanded="false">
                                                                            <i class="ti ti-dots f-18"></i>
                                                                        </a>
                                                                        <div
                                                                            class="dropdown-menu dropdown-menu-end drop-kanban">

                                                                            @can('show work order')
                                                                                <a class="dropdown-item tn-link-secondary text-secondary"
                                                                                    href="{{ route('workorder.show', encrypt($request->id)) }}"
                                                                                    data-bs-toggle="tooltip"
                                                                                    data-bs-original-title="{{ __('Work Order Detail') }}">
                                                                                    <i class="ti ti-eye me-1"></i>
                                                                                    {{ __('View') }}
                                                                                </a>
                                                                            @endcan

                                                                            @can('edit work order')
                                                                                <a class="dropdown-item btn-link-secondary text-secondary"
                                                                                    href="{{ route('workorder.edit', encrypt($request->id)) }}"
                                                                                    data-bs-toggle="tooltip"
                                                                                    data-bs-original-title="{{ __('Edit') }}">
                                                                                    <i data-feather="edit"></i>
                                                                                    {{ __('Edit') }}
                                                                                </a>
                                                                            @endcan

                                                                            @can('delete work order')
                                                                                {!! Form::open([
                                                                                    'method' => 'DELETE',
                                                                                    'route' => ['workorder.destroy', encrypt($request->id)],
                                                                                    'class' => 'd-inline w-100',
                                                                                ]) !!}
                                                                                <a class="dropdown-item common_confirm_dialog"
                                                                                    data-actions="{{ __('Work Order') }}"
                                                                                    href="#">
                                                                                    <i class="ti ti-trash me-1"></i>
                                                                                    {{ __('Delete') }}
                                                                                </a>
                                                                                {!! Form::close() !!}
                                                                            @endcan

                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            </div>

                                                            <div class="link-secondary text-sm mt-1">
                                                                <strong>{{ $request->wo_detail }}</strong>
                                                            </div>
                                                            <div class="link-secondary text-sm mt-1">
                                                                <span>{{ __('Client') }} :</span>
                                                                {{ optional($request->clients)->name ?? '-' }}
                                                            </div>
                                                            <div class="link-secondary text-sm mt-1">
                                                                <span>{{ __('Asset') }} :</span>
                                                                {{ optional($request->assets)->name ?? '-' }}
                                                            </div>
                                                            <div class="link-secondary text-sm mt-1">
                                                                <span>{{ __('Assign') }} :</span>
                                                                {{ optional($request->assigned)->name ?? '-' }}
                                                            </div>
                                                            <div class="link-secondary text-sm mt-1">
                                                                <span>{{ __('Due Date') }} :</span>
                                                                {{ dateFormat($request->due_date) }}
                                                            </div>

                                                        </div>
                                                    </div>
                                                @endforeach

                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script-page')
    <script src="{{ asset('assets/js/plugins/dragula.min.js') }}"></script>
    <script>
        var tc = document.querySelectorAll('.pc-kanban-body');
        for (var t = 0; t < tc.length; t++) {
            new SimpleBar(tc[t]);
        }

        ! function(a) {
            "use strict";
            var t = function() {
                this.$body = a("body")
            };
            t.prototype.init = function() {
                a('[data-plugin="dragula"]').each(function() {
                    var t = a(this).data("containers"),
                        n = [];
                    if (t)
                        for (var i = 0; i < t.length; i++) n.push(a("#" + t[i])[0]);
                    else n = [a(this)[0]];

                    var r = a(this).data("handleclass");
                    r ? dragula(n, {
                        moves: function(a, t, n) {
                            return n.classList.contains(r)
                        }
                    }) : dragula(n).on('drop', function(el, targetResult, sourceResult, sibling) {

                        var applicantOrder = [];
                        $("#" + targetResult.id + " > div").each(function() {
                            applicantOrder[$(this).index()] = $(this).attr('data-applicantId');
                        });

                        var applicantId = $(el).attr('data-applicantId');
                        var stageId = $(targetResult).attr('data-stageId');


                        let sourceCount = $("#" + sourceResult.id + " > div").length;
                        $("#" + sourceResult.id).closest('.kanban-column').find('.countTodo').text(
                            "(" + sourceCount + ")");

                    
                        let targetCount = $("#" + targetResult.id + " > div").length;
                        $("#" + targetResult.id).closest('.kanban-column').find('.countTodo').text(
                            "(" + targetCount + ")");

                        $.ajax({
                            url: '{{ route('workorder.change.status') }}',
                            type: 'POST',
                            data: {
                                applicantId: applicantId,
                                stageId: stageId,
                                applicantOrder: applicantOrder,
                                "_token": $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(data) {
                                toastrs("Success!",
                                    "Work Order Status updated successfully.", "success"
                                );
                            },
                            error: function() {
                                toastrs("Error!", "Status update failed.", "error");
                            }
                        });
                    });
                });
            };
            a.Dragula = new t;
            a.Dragula.Constructor = t;
        }(window.jQuery);

        ! function(a) {
            "use strict";
            a.Dragula.init()
        }(window.jQuery);
    </script>
@endpush
