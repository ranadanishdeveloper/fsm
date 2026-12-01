@php
    $admin_logo = getSettingsValByName('company_logo');
    $ids = parentId();
    $authUser = \App\Models\User::find($ids);
    $subscription = \App\Models\Subscription::find($authUser->subscription);
    $routeName = \Request::route()->getName();
    $pricing_feature_settings = getSettingsValByIdName(1, 'pricing_feature');
    $theme_mode = getSettingsValByName('theme_mode');
    $light_logo = getSettingsValByName('light_logo');
    if (auth()->user()->type != 'super admin') {
        $light_logo = getSettingsValByName('company_light_logo');
    }
@endphp

<div class="modal fade" id="customModal1" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"></h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
            </div>
        </div>
    </div>
</div>
<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="#" class="b-brand text-primary">
                @if ($theme_mode == 'dark')
                    <img style="width: 160px; height: 80px;" src="{{ asset(Storage::url('upload/logo/')) . '/' . (isset($light_logo) && !empty($light_logo) ? $light_logo : 'logo.png') }}"
                        alt="" class="logo logo-lg" />
                @else
                    <img style="width: 160px; height: 80px;" src="{{ asset(Storage::url('upload/logo/')) . '/' . (isset($admin_logo) && !empty($admin_logo) ? $admin_logo : 'logo.png') }}"
                        alt="" class="logo logo-lg" />
                @endif
            </a>
        </div>
        <div class="navbar-content">
            <ul class="pc-navbar">
                <li class="pc-item pc-caption">
                    <label>{{ __('Home') }}</label>
                    <i class="ti ti-dashboard"></i>
                </li>
                <li class="pc-item {{ in_array($routeName, ['dashboard', 'home', '']) ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
                        <span class="pc-mtext">{{ __('Dashboard') }}</span>
                    </a>
                </li>
                @if (\Auth::user()->type == 'super admin')
                    @if (Gate::check('manage user'))
                        <li class="pc-item {{ in_array($routeName, ['users.index', 'users.show']) ? 'active' : '' }}">
                            <a href="{{ route('users.index') }}" class="pc-link">
                                <span class="pc-micon"><i class="ti ti-user-plus"></i></span>
                                <span class="pc-mtext">{{ __('Customers') }}</span>
                            </a>
                        </li>
                    @endif
                @else
                    @if (Gate::check('manage user') || Gate::check('manage role') || Gate::check('manage logged history'))
                        <li
                            class="pc-item pc-hasmenu {{ in_array($routeName, ['users.index', 'logged.history', 'role.index', 'role.create', 'role.edit']) ? 'pc-trigger active' : '' }}">
                            <a href="#!" class="pc-link">
                                <span class="pc-micon">
                                    <i class="ti ti-users"></i>
                                </span>
                                <span class="pc-mtext">{{ __('Staff Management') }}</span>
                                <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                            </a>
                            <ul class="pc-submenu"
                                style="display: {{ in_array($routeName, ['users.index', 'logged.history', 'role.index', 'role.create', 'role.edit']) ? 'block' : 'none' }}">
                                @if (Gate::check('manage user'))
                                    <li class="pc-item {{ in_array($routeName, ['users.index']) ? 'active' : '' }}">
                                        <a class="pc-link" href="{{ route('users.index') }}">{{ __('Users') }}</a>
                                    </li>
                                @endif
                                @if (Gate::check('manage role'))
                                    <li
                                        class="pc-item  {{ in_array($routeName, ['role.index', 'role.create', 'role.edit']) ? 'active' : '' }}">
                                        <a class="pc-link" href="{{ route('role.index') }}">{{ __('Roles') }} </a>
                                    </li>
                                @endif
                                @if ($pricing_feature_settings == 'off' || $subscription->enabled_logged_history == 1)
                                    @if (Gate::check('manage logged history'))
                                        <li
                                            class="pc-item  {{ in_array($routeName, ['logged.history']) ? 'active' : '' }}">
                                            <a class="pc-link"
                                                href="{{ route('logged.history') }}">{{ __('Logged History') }}</a>
                                        </li>
                                    @endif
                                @endif
                            </ul>
                        </li>
                    @endif
                @endif
                @if (Gate::check('manage client') ||
                        Gate::check('manage service & part') ||
                        Gate::check('manage asset') ||
                        Gate::check('manage wo request') ||
                        Gate::check('manage estimation') ||
                        Gate::check('manage work order') ||
                        Gate::check('manage invoice') ||
                        Gate::check('manage contact') ||
                        Gate::check('manage note') ||
                        Gate::check('manage employee'))
                    <li class="pc-item pc-caption">
                        <label>{{ __('Business Management') }}</label>
                        <i class="ti ti-chart-arcs"></i>
                    </li>

                    @if (Gate::check('manage client'))
                        <li
                            class="pc-item {{ in_array($routeName, ['client.index', 'client.show']) ? 'active' : '' }}">
                            <a class="pc-link" href="{{ route('client.index') }}">
                                <span class="pc-micon"><i data-feather="user-check"></i></span>
                                <span class="pc-mtext">{{ __('Client') }}</span>
                            </a>
                        </li>
                    @endif
                    @if (Gate::check('manage employee'))
                        <li
                            class="pc-item {{ in_array($routeName, ['employee.index', 'employee.show']) ? 'active' : '' }}">
                            <a class="pc-link" href="{{ route('employee.index') }}">
                                <span class="pc-micon"><i data-feather="user-check"></i></span>
                                <span class="pc-mtext">{{ __('Employee') }}</span>
                            </a>
                        </li>
                    @endif
                    @if (Gate::check('manage service & part'))
                        <li
                            class="pc-item {{ in_array($routeName, ['services-parts.index', 'services-parts.show']) ? 'active' : '' }}">
                            <a class="pc-link" href="{{ route('services-parts.index') }}">
                                <span class="pc-micon"><i data-feather="list"></i></span>
                                <span class="pc-mtext">{{ __('Services & Parts') }}</span>
                            </a>
                        </li>
                    @endif
                    @if (Gate::check('manage asset'))
                        <li class="pc-item {{ in_array($routeName, ['asset.index']) ? 'active' : '' }}">
                            <a class="pc-link" href="{{ route('asset.index') }}">
                                <span class="pc-micon"><i data-feather="shopping-cart"></i></span>
                                <span class="pc-mtext">{{ __('Asset') }}</span>
                            </a>
                        </li>
                    @endif

                    @if (Gate::check('manage wo request') ||
                            Gate::check('create wo request') ||
                            Gate::check('manage wo request kanban') ||
                            Gate::check('manage archive request'))
                        <li
                            class="pc-item pc-hasmenu {{ in_array($routeName, ['wo-request.index', 'wo-request.kanban', 'wo-request.arachiveMenu']) ? 'active' : '' }}">

                            <a href="#!" class="pc-link">
                                <span class="pc-micon">
                                    <i class="ti ti-file-text"></i>
                                </span>
                                <span class="pc-mtext">{{ __('WO Request') }}</span>
                                <span class="pc-arrow">
                                    <i data-feather="chevron-right"></i>
                                </span>
                            </a>

                            <ul class="pc-submenu"
                                style="display: {{ in_array($routeName, ['wo-request.index', 'wo-request.kanban', 'wo-request.arachiveMenu']) ? 'block' : 'none' }}">
                                @if (Gate::check('create wo request'))
                                    <li class="pc-item {{ $routeName == 'wo-request.create' ? 'active' : '' }}">
                                        <a href="javascript:void(0)" class="pc-link customModal" data-size="lg"
                                            data-url="{{ route('wo-request.create') }}"
                                            data-title="{{ __('Create WO Request') }}">
                                            {{ __('Create') }}
                                        </a>
                                    </li>
                                @endif
                                @if (Gate::check('manage wo request'))
                                    <li class="pc-item {{ $routeName == 'wo-request.index' ? 'active' : '' }}">
                                        <a class="pc-link" href="{{ route('wo-request.index') }}">
                                            {{ __('List') }}
                                        </a>
                                    </li>
                                @endif
                                @if (Gate::check('manage wo request kanban'))
                                    <li class="pc-item {{ $routeName == 'wo-request.kanban' ? 'active' : '' }}">
                                        <a class="pc-link" href="{{ route('wo-request.kanban') }}">
                                            {{ __('Kanban') }}
                                        </a>
                                    </li>
                                @endif
                                @if (Gate::check('manage archive request'))
                                    <li class="pc-item {{ $routeName == 'wo-request.arachiveMenu' ? 'active' : '' }}">
                                        <a class="pc-link" href="{{ route('wo-request.arachiveMenu') }}">
                                            {{ __('Archived') }}
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                    @endif
                    @if (Gate::check('manage estimation'))
                        <li
                            class="pc-item {{ in_array($routeName, ['estimation.index', 'estimation.create', 'estimation.edit', 'estimation.show']) ? 'active' : '' }}">
                            <a class="pc-link" href="{{ route('estimation.index') }}">
                                <span class="pc-micon"><i data-feather="file-text"></i></span>
                                <span class="pc-mtext">{{ __('Estimation') }}</span>
                            </a>
                        </li>
                    @endif

                    @if (Gate::check('manage work order') ||
                            Gate::check('create work order') ||
                            Gate::check('manage work order kanban') ||
                            Gate::check('archive work order'))
                        <li
                            class="pc-item pc-hasmenu {{ in_array($routeName, ['workorder.index', 'workorder.kanban', 'workorder.arachiveMenu']) ? 'active' : '' }}">

                            <a href="#!" class="pc-link">
                                <span class="pc-micon">
                                    <i class="ti ti-file-text"></i>
                                </span>
                                <span class="pc-mtext">{{ __('Work Order') }}</span>
                                <span class="pc-arrow">
                                    <i data-feather="chevron-right"></i>
                                </span>
                            </a>

                            <ul class="pc-submenu"
                                style="display: {{ in_array($routeName, ['workorder.index', 'workorder.kanban', 'workorder.arachiveMenu']) ? 'block' : 'none' }}">
                                @if (Gate::check('create work order'))
                                    <li class="pc-item {{ $routeName == 'workorder.create' ? 'active' : '' }}">
                                        <a class="pc-link" href="{{ route('workorder.create') }}">
                                            {{ __('Create') }}
                                        </a>
                                    </li>
                                @endif

                                @if (Gate::check('manage work order'))
                                    <li class="pc-item {{ $routeName == 'workorder.index' ? 'active' : '' }}">
                                        <a class="pc-link" href="{{ route('workorder.index') }}">
                                            {{ __('List') }}
                                        </a>
                                    </li>
                                @endif
                                @if (Gate::check('manage work order kanban'))
                                    <li class="pc-item {{ $routeName == 'workorder.kanban' ? 'active' : '' }}">
                                        <a class="pc-link" href="{{ route('workorder.kanban') }}">
                                            {{ __('Kanban') }}
                                        </a>
                                    </li>
                                @endif
                                @if (Gate::check('archive work order'))
                                    <li class="pc-item {{ $routeName == 'workorder.arachiveMenu' ? 'active' : '' }}">
                                        <a class="pc-link" href="{{ route('workorder.arachiveMenu') }}">
                                            {{ __('Archived') }}
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                    @endif

                    @if (Gate::check('manage invoice'))
                        <li
                            class="pc-item {{ in_array($routeName, ['invoice.index', 'invoice.show']) ? 'active' : '' }}">
                            <a class="pc-link" href="{{ route('invoice.index') }}">
                                <span class="pc-micon"><i data-feather="file"></i></span>
                                <span class="pc-mtext">{{ __('Invoice') }}</span>
                            </a>
                        </li>
                    @endif

                    @if (Gate::check('manage expense'))
                        <li
                            class="pc-item {{ in_array($routeName, ['expense.index', 'expense.show']) ? 'active' : '' }}">
                            <a class="pc-link" href="{{ route('expense.index') }}">
                                <span class="pc-micon"><i class="ti ti-report-money"></i></span>
                                <span class="pc-mtext">{{ __('Expense') }}</span>
                            </a>
                        </li>
                    @endif

                    @if (Gate::check('manage attendance'))
                        <li class="pc-item {{ in_array($routeName, ['attendance.index']) ? 'active' : '' }}">
                            <a class="pc-link" href="{{ route('attendance.index') }}">
                                <span class="pc-micon"><i data-feather="file-plus"></i></span>
                                <span class="pc-mtext">{{ __('Attendance') }}</span>
                            </a>
                        </li>
                    @endif
                    @if (Gate::check('manage leave'))
                        <li class="pc-item {{ in_array($routeName, ['leave.index']) ? 'active' : '' }}">
                            <a class="pc-link" href="{{ route('leave.index') }}">
                                <span class="pc-micon"><i data-feather="file-minus"></i></span>
                                <span class="pc-mtext">{{ __('Leave') }}</span>
                            </a>
                        </li>
                    @endif
                    @if (Gate::check('manage trip'))
                        <li class="pc-item {{ in_array($routeName, ['trip.index']) ? 'active' : '' }}">
                            <a href="{{ route('trip.index') }}" class="pc-link">
                                <span class="pc-micon"><i class="ti ti-vector-triangle"></i></span>
                                <span class="pc-mtext">{{ __('Trips') }}</span>
                            </a>
                        </li>
                    @endif
                    @if (Gate::check('estimation report') ||
                            Gate::check('workorder report') ||
                            Gate::check('invoice report') ||
                            Gate::check('leave report') ||
                            Gate::check('attendance report'))
                        <li
                            class="pc-item pc-hasmenu {{ in_array($routeName, ['insurance.report', 'workorder.report', 'invoice.report', 'leave.report', 'attendance.report']) ? 'active' : '' }}">
                            <a href="#!" class="pc-link">
                                <span class="pc-micon">
                                    <i class="ti ti-package"></i>
                                </span>
                                <span class="pc-mtext">{{ __('Report') }}</span>
                                <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                            </a>
                            <ul class="pc-submenu"
                                style="display: {{ in_array($routeName, ['worequest.report', 'estimation.report', 'workorder.report', 'invoice.report', 'leave.report', 'attendance.report']) ? 'block' : 'none' }}">
                                @if (Gate::check('worequest report'))
                                    <li
                                        class="pc-item {{ in_array($routeName, ['worequest.report']) ? 'active' : '' }}">
                                        <a class="pc-link"
                                            href="{{ route('worequest.report') }}">{{ __('WO Request') }}</a>
                                    </li>
                                @endif
                                @if (Gate::check('estimation report'))
                                    <li
                                        class="pc-item {{ in_array($routeName, ['estimation.report']) ? 'active' : '' }}">
                                        <a class="pc-link"
                                            href="{{ route('estimation.report') }}">{{ __('Estimation') }}</a>
                                    </li>
                                @endif
                                @if (Gate::check('workorder report'))
                                    <li
                                        class="pc-item {{ in_array($routeName, ['workorder.report']) ? 'active' : '' }}">
                                        <a class="pc-link"
                                            href="{{ route('workorder.report') }}">{{ __('Workorder') }}</a>
                                    </li>
                                @endif
                                @if (Gate::check('invoice report'))
                                    <li
                                        class="pc-item {{ in_array($routeName, ['invoice.report']) ? 'active' : '' }}">
                                        <a class="pc-link"
                                            href="{{ route('invoice.report') }}">{{ __('Invoice') }}</a>
                                    </li>
                                @endif

                                @if (Gate::check('attendance report'))
                                    <li
                                        class="pc-item {{ in_array($routeName, ['attendance.report']) ? 'active' : '' }}">
                                        <a class="pc-link"
                                            href="{{ route('attendance.report') }}">{{ __('Attendance') }}</a>
                                    </li>
                                @endif
                                @if (Gate::check('leave report'))
                                    <li class="pc-item {{ in_array($routeName, ['leave.report']) ? 'active' : '' }}">
                                        <a class="pc-link"
                                            href="{{ route('leave.report') }}">{{ __('Leave') }}</a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                    @endif

                    @if (\Auth::user()->type != 'super admin' && ($pricing_feature_settings == 'off' || $subscription->enabled_n8n == 1))
                        @if (Gate::check('manage n8n'))
                            <li class="pc-item {{ in_array($routeName, ['n8n.index']) ? 'active' : '' }} ">
                                <a href="{{ route('n8n.index') }}" class="pc-link">
                                    <span class="pc-micon"><i class="ti ti-settings-automation"></i></span>
                                    <span class="pc-mtext">{{ __('N8N') }}</span>
                                </a>
                            </li>
                        @endif
                    @endif

                    @if (Gate::check('manage contact'))
                        <li class="pc-item {{ in_array($routeName, ['contact.index']) ? 'active' : '' }}">
                            <a href="{{ route('contact.index') }}" class="pc-link">
                                <span class="pc-micon"><i class="ti ti-phone-call"></i></span>
                                <span class="pc-mtext">{{ __('Contact Diary') }}</span>
                            </a>
                        </li>
                    @endif
                    @if (Gate::check('manage note'))
                        <li class="pc-item {{ in_array($routeName, ['note.index']) ? 'active' : '' }} ">
                            <a href="{{ route('note.index') }}" class="pc-link">
                                <span class="pc-micon"><i class="ti ti-notebook"></i></span>
                                <span class="pc-mtext">{{ __('Notice Board') }}</span>
                            </a>
                        </li>
                    @endif
                @endif

                @if (Gate::check('manage notification'))
                    <li class="pc-item pc-caption">
                        <label>{{ __('System Configuration') }}</label>
                        <i class="ti ti-chart-arcs"></i>
                    </li>

                    @if (Gate::check('manage wo type'))
                        <li class="pc-item {{ in_array($routeName, ['wo-type.index']) ? 'active' : '' }}">
                            <a class="pc-link" href="{{ route('wo-type.index') }}">
                                <span class="pc-micon"><i data-feather="sliders"></i></span>
                                <span class="pc-mtext">{{ __('WO Type') }}</span>
                            </a>
                        </li>
                    @endif

                    @if (Gate::check('manage expense type'))
                        <li
                            class="pc-item {{ in_array($routeName, ['expense-type.index', 'expense-type.show']) ? 'active' : '' }}">
                            <a class="pc-link" href="{{ route('expense-type.index') }}">
                                <span class="pc-micon"><i data-feather="file"></i></span>
                                <span class="pc-mtext">{{ __('Expense Type') }}</span>
                            </a>
                        </li>
                    @endif

                    @if (Gate::check('manage notification'))
                        <li class="pc-item {{ in_array($routeName, ['notification.index']) ? 'active' : '' }} ">
                            <a href="{{ route('notification.index') }}" class="pc-link">
                                <span class="pc-micon"><i class="ti ti-bell"></i></span>
                                <span class="pc-mtext">{{ __('Email Notification') }}</span>
                            </a>
                        </li>
                    @endif
                @endif

                @if (Gate::check('manage pricing packages') ||
                        Gate::check('manage pricing transation') ||
                        Gate::check('manage account settings') ||
                        Gate::check('manage password settings') ||
                        Gate::check('manage general settings') ||
                        Gate::check('manage email settings') ||
                        Gate::check('manage payment settings') ||
                        Gate::check('manage company settings') ||
                        Gate::check('manage seo settings') ||
                        Gate::check('manage google recaptcha settings'))
                    <li class="pc-item pc-caption">
                        <label>{{ __('System Settings') }}</label>
                        <i class="ti ti-chart-arcs"></i>
                    </li>

                    @if (Gate::check('manage FAQ') || Gate::check('manage Page'))
                        <li
                            class="pc-item pc-hasmenu {{ in_array($routeName, ['homepage.index', 'FAQ.index', 'pages.index', 'footerSetting']) ? 'active' : '' }}">
                            <a href="#!" class="pc-link">
                                <span class="pc-micon">
                                    <i class="ti ti-layout-rows"></i>
                                </span>
                                <span class="pc-mtext">{{ __('CMS') }}</span>
                                <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                            </a>
                            <ul class="pc-submenu"
                                style="display: {{ in_array($routeName, ['homepage.index', 'FAQ.index', 'pages.index', 'footerSetting']) ? 'block' : 'none' }}">
                                @if (Gate::check('manage home page'))
                                    <li
                                        class="pc-item {{ in_array($routeName, ['homepage.index']) ? 'active' : '' }} ">
                                        <a href="{{ route('homepage.index') }}"
                                            class="pc-link">{{ __('Home Page') }}</a>
                                    </li>
                                @endif
                                @if (Gate::check('manage Page'))
                                    <li class="pc-item {{ in_array($routeName, ['pages.index']) ? 'active' : '' }} ">
                                        <a href="{{ route('pages.index') }}"
                                            class="pc-link">{{ __('Custom Page') }}</a>
                                    </li>
                                @endif
                                @if (Gate::check('manage FAQ'))
                                    <li class="pc-item {{ in_array($routeName, ['FAQ.index']) ? 'active' : '' }} ">
                                        <a href="{{ route('FAQ.index') }}" class="pc-link">{{ __('FAQ') }}</a>
                                    </li>
                                @endif
                                @if (Gate::check('manage footer'))
                                    <li
                                        class="pc-item {{ in_array($routeName, ['footerSetting']) ? 'active' : '' }} ">
                                        <a href="{{ route('footerSetting') }}"
                                            class="pc-link">{{ __('Footer') }}</a>
                                    </li>
                                @endif
                                @if (Gate::check('manage auth page'))
                                    <li
                                        class="pc-item {{ in_array($routeName, ['authPage.index']) ? 'active' : '' }} ">
                                        <a href="{{ route('authPage.index') }}"
                                            class="pc-link">{{ __('Auth Page') }}</a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                    @endif
                    @if (Auth::user()->type == 'super admin' || $pricing_feature_settings == 'on')
                        @if (Gate::check('manage pricing packages') || Gate::check('manage pricing transation'))
                            <li
                                class="pc-item pc-hasmenu {{ in_array($routeName, ['subscriptions.index', 'subscriptions.show', 'subscription.transaction']) ? 'pc-trigger active' : '' }}">
                                <a href="#!" class="pc-link">
                                    <span class="pc-micon">
                                        <i class="ti ti-package"></i>
                                    </span>
                                    <span class="pc-mtext">{{ __('Pricing') }}</span>
                                    <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                                </a>
                                <ul class="pc-submenu"
                                    style="display: {{ in_array($routeName, ['subscriptions.index', 'subscriptions.show', 'subscription.transaction']) ? 'block' : 'none' }}">
                                    @if (Gate::check('manage pricing packages'))
                                        <li
                                            class="pc-item {{ in_array($routeName, ['subscriptions.index', 'subscriptions.show']) ? 'active' : '' }}">
                                            <a class="pc-link"
                                                href="{{ route('subscriptions.index') }}">{{ __('Packages') }}</a>
                                        </li>
                                    @endif
                                    @if (Gate::check('manage pricing transation'))
                                        <li
                                            class="pc-item {{ in_array($routeName, ['subscription.transaction']) ? 'active' : '' }}">
                                            <a class="pc-link"
                                                href="{{ route('subscription.transaction') }}">{{ __('Transactions') }}</a>
                                        </li>
                                    @endif
                                </ul>
                            </li>
                        @endif
                    @endif
                    @if (Gate::check('manage coupon') || Gate::check('manage coupon history'))
                        <li
                            class="pc-item pc-hasmenu {{ in_array($routeName, ['coupons.index', 'coupons.history']) ? 'active' : '' }}">
                            <a href="#!" class="pc-link">
                                <span class="pc-micon">
                                    <i class="ti ti-shopping-cart-discount"></i>
                                </span>
                                <span class="pc-mtext">{{ __('Coupons') }}</span>
                                <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                            </a>
                            <ul class="pc-submenu"
                                style="display: {{ in_array($routeName, ['coupons.index', 'coupons.history']) ? 'block' : 'none' }}">
                                @if (Gate::check('manage coupon'))
                                    <li
                                        class="pc-item {{ in_array($routeName, ['coupons.index']) ? 'active' : '' }}">
                                        <a class="pc-link"
                                            href="{{ route('coupons.index') }}">{{ __('All Coupon') }}</a>
                                    </li>
                                @endif
                                @if (Gate::check('manage coupon history'))
                                    <li
                                        class="pc-item {{ in_array($routeName, ['coupons.history']) ? 'active' : '' }}">
                                        <a class="pc-link"
                                            href="{{ route('coupons.history') }}">{{ __('Coupon History') }}</a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                    @endif
                    @if (Gate::check('manage account settings') ||
                            Gate::check('manage password settings') ||
                            Gate::check('manage general settings') ||
                            Gate::check('manage email settings') ||
                            Gate::check('manage payment settings') ||
                            Gate::check('manage company settings') ||
                            Gate::check('manage seo settings') ||
                            Gate::check('manage google recaptcha settings'))
                        <li class="pc-item {{ in_array($routeName, ['setting.index']) ? 'active' : '' }} ">
                            <a href="{{ route('setting.index') }}" class="pc-link">
                                <span class="pc-micon"><i class="ti ti-settings"></i></span>
                                <span class="pc-mtext">{{ __('Settings') }}</span>
                            </a>
                        </li>
                    @endif
                @endif
            </ul>
            <div class="w-100 text-center">
                <div class="badge theme-version badge rounded-pill bg-light text-dark f-12"></div>
            </div>
        </div>
    </div>
</nav>
<script src="{{ asset('js/jquery.js') }}"></script>
<script>
    $(document).on('click', '.customModal1', function(e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();

        var modalTitle = $(this).data('title');
        var modalUrl = $(this).data('url');

        $('#customModal .modal-title').html(modalTitle);

        $.ajax({
            url: modalUrl,
            success: function(result) {
                $('#customModal .modal-body').html(result);
                $('#customModal').modal('show');
            }
        });

        return false;
    });
</script>
