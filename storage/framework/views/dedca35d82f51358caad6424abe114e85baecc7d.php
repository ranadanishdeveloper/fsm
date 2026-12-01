<?php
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
?>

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
                <?php if($theme_mode == 'dark'): ?>
                    <img style="width: 160px; height: 80px;" src="<?php echo e(asset(Storage::url('upload/logo/')) . '/' . (isset($light_logo) && !empty($light_logo) ? $light_logo : 'logo.png')); ?>"
                        alt="" class="logo logo-lg" />
                <?php else: ?>
                    <img style="width: 160px; height: 80px;" src="<?php echo e(asset(Storage::url('upload/logo/')) . '/' . (isset($admin_logo) && !empty($admin_logo) ? $admin_logo : 'logo.png')); ?>"
                        alt="" class="logo logo-lg" />
                <?php endif; ?>
            </a>
        </div>
        <div class="navbar-content">
            <ul class="pc-navbar">
                <li class="pc-item pc-caption">
                    <label><?php echo e(__('Home')); ?></label>
                    <i class="ti ti-dashboard"></i>
                </li>
                <li class="pc-item <?php echo e(in_array($routeName, ['dashboard', 'home', '']) ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('dashboard')); ?>" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
                        <span class="pc-mtext"><?php echo e(__('Dashboard')); ?></span>
                    </a>
                </li>
                <?php if(\Auth::user()->type == 'super admin'): ?>
                    <?php if(Gate::check('manage user')): ?>
                        <li class="pc-item <?php echo e(in_array($routeName, ['users.index', 'users.show']) ? 'active' : ''); ?>">
                            <a href="<?php echo e(route('users.index')); ?>" class="pc-link">
                                <span class="pc-micon"><i class="ti ti-user-plus"></i></span>
                                <span class="pc-mtext"><?php echo e(__('Customers')); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php else: ?>
                    <?php if(Gate::check('manage user') || Gate::check('manage role') || Gate::check('manage logged history')): ?>
                        <li
                            class="pc-item pc-hasmenu <?php echo e(in_array($routeName, ['users.index', 'logged.history', 'role.index', 'role.create', 'role.edit']) ? 'pc-trigger active' : ''); ?>">
                            <a href="#!" class="pc-link">
                                <span class="pc-micon">
                                    <i class="ti ti-users"></i>
                                </span>
                                <span class="pc-mtext"><?php echo e(__('Staff Management')); ?></span>
                                <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                            </a>
                            <ul class="pc-submenu"
                                style="display: <?php echo e(in_array($routeName, ['users.index', 'logged.history', 'role.index', 'role.create', 'role.edit']) ? 'block' : 'none'); ?>">
                                <?php if(Gate::check('manage user')): ?>
                                    <li class="pc-item <?php echo e(in_array($routeName, ['users.index']) ? 'active' : ''); ?>">
                                        <a class="pc-link" href="<?php echo e(route('users.index')); ?>"><?php echo e(__('Users')); ?></a>
                                    </li>
                                <?php endif; ?>
                                <?php if(Gate::check('manage role')): ?>
                                    <li
                                        class="pc-item  <?php echo e(in_array($routeName, ['role.index', 'role.create', 'role.edit']) ? 'active' : ''); ?>">
                                        <a class="pc-link" href="<?php echo e(route('role.index')); ?>"><?php echo e(__('Roles')); ?> </a>
                                    </li>
                                <?php endif; ?>
                                <?php if($pricing_feature_settings == 'off' || $subscription->enabled_logged_history == 1): ?>
                                    <?php if(Gate::check('manage logged history')): ?>
                                        <li
                                            class="pc-item  <?php echo e(in_array($routeName, ['logged.history']) ? 'active' : ''); ?>">
                                            <a class="pc-link"
                                                href="<?php echo e(route('logged.history')); ?>"><?php echo e(__('Logged History')); ?></a>
                                        </li>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </ul>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
                <?php if(Gate::check('manage client') ||
                        Gate::check('manage service & part') ||
                        Gate::check('manage asset') ||
                        Gate::check('manage wo request') ||
                        Gate::check('manage estimation') ||
                        Gate::check('manage work order') ||
                        Gate::check('manage invoice') ||
                        Gate::check('manage contact') ||
                        Gate::check('manage note') ||
                        Gate::check('manage employee')): ?>
                    <li class="pc-item pc-caption">
                        <label><?php echo e(__('Business Management')); ?></label>
                        <i class="ti ti-chart-arcs"></i>
                    </li>

                    <?php if(Gate::check('manage client')): ?>
                        <li
                            class="pc-item <?php echo e(in_array($routeName, ['client.index', 'client.show']) ? 'active' : ''); ?>">
                            <a class="pc-link" href="<?php echo e(route('client.index')); ?>">
                                <span class="pc-micon"><i data-feather="user-check"></i></span>
                                <span class="pc-mtext"><?php echo e(__('Client')); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if(Gate::check('manage employee')): ?>
                        <li
                            class="pc-item <?php echo e(in_array($routeName, ['employee.index', 'employee.show']) ? 'active' : ''); ?>">
                            <a class="pc-link" href="<?php echo e(route('employee.index')); ?>">
                                <span class="pc-micon"><i data-feather="user-check"></i></span>
                                <span class="pc-mtext"><?php echo e(__('Employee')); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if(Gate::check('manage service & part')): ?>
                        <li
                            class="pc-item <?php echo e(in_array($routeName, ['services-parts.index', 'services-parts.show']) ? 'active' : ''); ?>">
                            <a class="pc-link" href="<?php echo e(route('services-parts.index')); ?>">
                                <span class="pc-micon"><i data-feather="list"></i></span>
                                <span class="pc-mtext"><?php echo e(__('Services & Parts')); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if(Gate::check('manage asset')): ?>
                        <li class="pc-item <?php echo e(in_array($routeName, ['asset.index']) ? 'active' : ''); ?>">
                            <a class="pc-link" href="<?php echo e(route('asset.index')); ?>">
                                <span class="pc-micon"><i data-feather="shopping-cart"></i></span>
                                <span class="pc-mtext"><?php echo e(__('Asset')); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if(Gate::check('manage wo request') ||
                            Gate::check('create wo request') ||
                            Gate::check('manage wo request kanban') ||
                            Gate::check('manage archive request')): ?>
                        <li
                            class="pc-item pc-hasmenu <?php echo e(in_array($routeName, ['wo-request.index', 'wo-request.kanban', 'wo-request.arachiveMenu']) ? 'active' : ''); ?>">

                            <a href="#!" class="pc-link">
                                <span class="pc-micon">
                                    <i class="ti ti-file-text"></i>
                                </span>
                                <span class="pc-mtext"><?php echo e(__('WO Request')); ?></span>
                                <span class="pc-arrow">
                                    <i data-feather="chevron-right"></i>
                                </span>
                            </a>

                            <ul class="pc-submenu"
                                style="display: <?php echo e(in_array($routeName, ['wo-request.index', 'wo-request.kanban', 'wo-request.arachiveMenu']) ? 'block' : 'none'); ?>">
                                <?php if(Gate::check('create wo request')): ?>
                                    <li class="pc-item <?php echo e($routeName == 'wo-request.create' ? 'active' : ''); ?>">
                                        <a href="javascript:void(0)" class="pc-link customModal" data-size="lg"
                                            data-url="<?php echo e(route('wo-request.create')); ?>"
                                            data-title="<?php echo e(__('Create WO Request')); ?>">
                                            <?php echo e(__('Create')); ?>

                                        </a>
                                    </li>
                                <?php endif; ?>
                                <?php if(Gate::check('manage wo request')): ?>
                                    <li class="pc-item <?php echo e($routeName == 'wo-request.index' ? 'active' : ''); ?>">
                                        <a class="pc-link" href="<?php echo e(route('wo-request.index')); ?>">
                                            <?php echo e(__('List')); ?>

                                        </a>
                                    </li>
                                <?php endif; ?>
                                <?php if(Gate::check('manage wo request kanban')): ?>
                                    <li class="pc-item <?php echo e($routeName == 'wo-request.kanban' ? 'active' : ''); ?>">
                                        <a class="pc-link" href="<?php echo e(route('wo-request.kanban')); ?>">
                                            <?php echo e(__('Kanban')); ?>

                                        </a>
                                    </li>
                                <?php endif; ?>
                                <?php if(Gate::check('manage archive request')): ?>
                                    <li class="pc-item <?php echo e($routeName == 'wo-request.arachiveMenu' ? 'active' : ''); ?>">
                                        <a class="pc-link" href="<?php echo e(route('wo-request.arachiveMenu')); ?>">
                                            <?php echo e(__('Archived')); ?>

                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </li>
                    <?php endif; ?>
                    <?php if(Gate::check('manage estimation')): ?>
                        <li
                            class="pc-item <?php echo e(in_array($routeName, ['estimation.index', 'estimation.create', 'estimation.edit', 'estimation.show']) ? 'active' : ''); ?>">
                            <a class="pc-link" href="<?php echo e(route('estimation.index')); ?>">
                                <span class="pc-micon"><i data-feather="file-text"></i></span>
                                <span class="pc-mtext"><?php echo e(__('Estimation')); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if(Gate::check('manage work order') ||
                            Gate::check('create work order') ||
                            Gate::check('manage work order kanban') ||
                            Gate::check('archive work order')): ?>
                        <li
                            class="pc-item pc-hasmenu <?php echo e(in_array($routeName, ['workorder.index', 'workorder.kanban', 'workorder.arachiveMenu']) ? 'active' : ''); ?>">

                            <a href="#!" class="pc-link">
                                <span class="pc-micon">
                                    <i class="ti ti-file-text"></i>
                                </span>
                                <span class="pc-mtext"><?php echo e(__('Work Order')); ?></span>
                                <span class="pc-arrow">
                                    <i data-feather="chevron-right"></i>
                                </span>
                            </a>

                            <ul class="pc-submenu"
                                style="display: <?php echo e(in_array($routeName, ['workorder.index', 'workorder.kanban', 'workorder.arachiveMenu']) ? 'block' : 'none'); ?>">
                                <?php if(Gate::check('create work order')): ?>
                                    <li class="pc-item <?php echo e($routeName == 'workorder.create' ? 'active' : ''); ?>">
                                        <a class="pc-link" href="<?php echo e(route('workorder.create')); ?>">
                                            <?php echo e(__('Create')); ?>

                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php if(Gate::check('manage work order')): ?>
                                    <li class="pc-item <?php echo e($routeName == 'workorder.index' ? 'active' : ''); ?>">
                                        <a class="pc-link" href="<?php echo e(route('workorder.index')); ?>">
                                            <?php echo e(__('List')); ?>

                                        </a>
                                    </li>
                                <?php endif; ?>
                                <?php if(Gate::check('manage work order kanban')): ?>
                                    <li class="pc-item <?php echo e($routeName == 'workorder.kanban' ? 'active' : ''); ?>">
                                        <a class="pc-link" href="<?php echo e(route('workorder.kanban')); ?>">
                                            <?php echo e(__('Kanban')); ?>

                                        </a>
                                    </li>
                                <?php endif; ?>
                                <?php if(Gate::check('archive work order')): ?>
                                    <li class="pc-item <?php echo e($routeName == 'workorder.arachiveMenu' ? 'active' : ''); ?>">
                                        <a class="pc-link" href="<?php echo e(route('workorder.arachiveMenu')); ?>">
                                            <?php echo e(__('Archived')); ?>

                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </li>
                    <?php endif; ?>

                    <?php if(Gate::check('manage invoice')): ?>
                        <li
                            class="pc-item <?php echo e(in_array($routeName, ['invoice.index', 'invoice.show']) ? 'active' : ''); ?>">
                            <a class="pc-link" href="<?php echo e(route('invoice.index')); ?>">
                                <span class="pc-micon"><i data-feather="file"></i></span>
                                <span class="pc-mtext"><?php echo e(__('Invoice')); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if(Gate::check('manage expense')): ?>
                        <li
                            class="pc-item <?php echo e(in_array($routeName, ['expense.index', 'expense.show']) ? 'active' : ''); ?>">
                            <a class="pc-link" href="<?php echo e(route('expense.index')); ?>">
                                <span class="pc-micon"><i class="ti ti-report-money"></i></span>
                                <span class="pc-mtext"><?php echo e(__('Expense')); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if(Gate::check('manage attendance')): ?>
                        <li class="pc-item <?php echo e(in_array($routeName, ['attendance.index']) ? 'active' : ''); ?>">
                            <a class="pc-link" href="<?php echo e(route('attendance.index')); ?>">
                                <span class="pc-micon"><i data-feather="file-plus"></i></span>
                                <span class="pc-mtext"><?php echo e(__('Attendance')); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if(Gate::check('manage leave')): ?>
                        <li class="pc-item <?php echo e(in_array($routeName, ['leave.index']) ? 'active' : ''); ?>">
                            <a class="pc-link" href="<?php echo e(route('leave.index')); ?>">
                                <span class="pc-micon"><i data-feather="file-minus"></i></span>
                                <span class="pc-mtext"><?php echo e(__('Leave')); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if(Gate::check('manage trip')): ?>
                        <li class="pc-item <?php echo e(in_array($routeName, ['trip.index']) ? 'active' : ''); ?>">
                            <a href="<?php echo e(route('trip.index')); ?>" class="pc-link">
                                <span class="pc-micon"><i class="ti ti-vector-triangle"></i></span>
                                <span class="pc-mtext"><?php echo e(__('Trips')); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if(Gate::check('estimation report') ||
                            Gate::check('workorder report') ||
                            Gate::check('invoice report') ||
                            Gate::check('leave report') ||
                            Gate::check('attendance report')): ?>
                        <li
                            class="pc-item pc-hasmenu <?php echo e(in_array($routeName, ['insurance.report', 'workorder.report', 'invoice.report', 'leave.report', 'attendance.report']) ? 'active' : ''); ?>">
                            <a href="#!" class="pc-link">
                                <span class="pc-micon">
                                    <i class="ti ti-package"></i>
                                </span>
                                <span class="pc-mtext"><?php echo e(__('Report')); ?></span>
                                <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                            </a>
                            <ul class="pc-submenu"
                                style="display: <?php echo e(in_array($routeName, ['worequest.report', 'estimation.report', 'workorder.report', 'invoice.report', 'leave.report', 'attendance.report']) ? 'block' : 'none'); ?>">
                                <?php if(Gate::check('worequest report')): ?>
                                    <li
                                        class="pc-item <?php echo e(in_array($routeName, ['worequest.report']) ? 'active' : ''); ?>">
                                        <a class="pc-link"
                                            href="<?php echo e(route('worequest.report')); ?>"><?php echo e(__('WO Request')); ?></a>
                                    </li>
                                <?php endif; ?>
                                <?php if(Gate::check('estimation report')): ?>
                                    <li
                                        class="pc-item <?php echo e(in_array($routeName, ['estimation.report']) ? 'active' : ''); ?>">
                                        <a class="pc-link"
                                            href="<?php echo e(route('estimation.report')); ?>"><?php echo e(__('Estimation')); ?></a>
                                    </li>
                                <?php endif; ?>
                                <?php if(Gate::check('workorder report')): ?>
                                    <li
                                        class="pc-item <?php echo e(in_array($routeName, ['workorder.report']) ? 'active' : ''); ?>">
                                        <a class="pc-link"
                                            href="<?php echo e(route('workorder.report')); ?>"><?php echo e(__('Workorder')); ?></a>
                                    </li>
                                <?php endif; ?>
                                <?php if(Gate::check('invoice report')): ?>
                                    <li
                                        class="pc-item <?php echo e(in_array($routeName, ['invoice.report']) ? 'active' : ''); ?>">
                                        <a class="pc-link"
                                            href="<?php echo e(route('invoice.report')); ?>"><?php echo e(__('Invoice')); ?></a>
                                    </li>
                                <?php endif; ?>

                                <?php if(Gate::check('attendance report')): ?>
                                    <li
                                        class="pc-item <?php echo e(in_array($routeName, ['attendance.report']) ? 'active' : ''); ?>">
                                        <a class="pc-link"
                                            href="<?php echo e(route('attendance.report')); ?>"><?php echo e(__('Attendance')); ?></a>
                                    </li>
                                <?php endif; ?>
                                <?php if(Gate::check('leave report')): ?>
                                    <li class="pc-item <?php echo e(in_array($routeName, ['leave.report']) ? 'active' : ''); ?>">
                                        <a class="pc-link"
                                            href="<?php echo e(route('leave.report')); ?>"><?php echo e(__('Leave')); ?></a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </li>
                    <?php endif; ?>

                    <?php if(\Auth::user()->type != 'super admin' && ($pricing_feature_settings == 'off' || $subscription->enabled_n8n == 1)): ?>
                        <?php if(Gate::check('manage n8n')): ?>
                            <li class="pc-item <?php echo e(in_array($routeName, ['n8n.index']) ? 'active' : ''); ?> ">
                                <a href="<?php echo e(route('n8n.index')); ?>" class="pc-link">
                                    <span class="pc-micon"><i class="ti ti-settings-automation"></i></span>
                                    <span class="pc-mtext"><?php echo e(__('N8N')); ?></span>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php if(Gate::check('manage contact')): ?>
                        <li class="pc-item <?php echo e(in_array($routeName, ['contact.index']) ? 'active' : ''); ?>">
                            <a href="<?php echo e(route('contact.index')); ?>" class="pc-link">
                                <span class="pc-micon"><i class="ti ti-phone-call"></i></span>
                                <span class="pc-mtext"><?php echo e(__('Contact Diary')); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if(Gate::check('manage note')): ?>
                        <li class="pc-item <?php echo e(in_array($routeName, ['note.index']) ? 'active' : ''); ?> ">
                            <a href="<?php echo e(route('note.index')); ?>" class="pc-link">
                                <span class="pc-micon"><i class="ti ti-notebook"></i></span>
                                <span class="pc-mtext"><?php echo e(__('Notice Board')); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if(Gate::check('manage notification')): ?>
                    <li class="pc-item pc-caption">
                        <label><?php echo e(__('System Configuration')); ?></label>
                        <i class="ti ti-chart-arcs"></i>
                    </li>

                    <?php if(Gate::check('manage wo type')): ?>
                        <li class="pc-item <?php echo e(in_array($routeName, ['wo-type.index']) ? 'active' : ''); ?>">
                            <a class="pc-link" href="<?php echo e(route('wo-type.index')); ?>">
                                <span class="pc-micon"><i data-feather="sliders"></i></span>
                                <span class="pc-mtext"><?php echo e(__('WO Type')); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if(Gate::check('manage expense type')): ?>
                        <li
                            class="pc-item <?php echo e(in_array($routeName, ['expense-type.index', 'expense-type.show']) ? 'active' : ''); ?>">
                            <a class="pc-link" href="<?php echo e(route('expense-type.index')); ?>">
                                <span class="pc-micon"><i data-feather="file"></i></span>
                                <span class="pc-mtext"><?php echo e(__('Expense Type')); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if(Gate::check('manage notification')): ?>
                        <li class="pc-item <?php echo e(in_array($routeName, ['notification.index']) ? 'active' : ''); ?> ">
                            <a href="<?php echo e(route('notification.index')); ?>" class="pc-link">
                                <span class="pc-micon"><i class="ti ti-bell"></i></span>
                                <span class="pc-mtext"><?php echo e(__('Email Notification')); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if(Gate::check('manage pricing packages') ||
                        Gate::check('manage pricing transation') ||
                        Gate::check('manage account settings') ||
                        Gate::check('manage password settings') ||
                        Gate::check('manage general settings') ||
                        Gate::check('manage email settings') ||
                        Gate::check('manage payment settings') ||
                        Gate::check('manage company settings') ||
                        Gate::check('manage seo settings') ||
                        Gate::check('manage google recaptcha settings')): ?>
                    <li class="pc-item pc-caption">
                        <label><?php echo e(__('System Settings')); ?></label>
                        <i class="ti ti-chart-arcs"></i>
                    </li>

                    <?php if(Gate::check('manage FAQ') || Gate::check('manage Page')): ?>
                        <li
                            class="pc-item pc-hasmenu <?php echo e(in_array($routeName, ['homepage.index', 'FAQ.index', 'pages.index', 'footerSetting']) ? 'active' : ''); ?>">
                            <a href="#!" class="pc-link">
                                <span class="pc-micon">
                                    <i class="ti ti-layout-rows"></i>
                                </span>
                                <span class="pc-mtext"><?php echo e(__('CMS')); ?></span>
                                <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                            </a>
                            <ul class="pc-submenu"
                                style="display: <?php echo e(in_array($routeName, ['homepage.index', 'FAQ.index', 'pages.index', 'footerSetting']) ? 'block' : 'none'); ?>">
                                <?php if(Gate::check('manage home page')): ?>
                                    <li
                                        class="pc-item <?php echo e(in_array($routeName, ['homepage.index']) ? 'active' : ''); ?> ">
                                        <a href="<?php echo e(route('homepage.index')); ?>"
                                            class="pc-link"><?php echo e(__('Home Page')); ?></a>
                                    </li>
                                <?php endif; ?>
                                <?php if(Gate::check('manage Page')): ?>
                                    <li class="pc-item <?php echo e(in_array($routeName, ['pages.index']) ? 'active' : ''); ?> ">
                                        <a href="<?php echo e(route('pages.index')); ?>"
                                            class="pc-link"><?php echo e(__('Custom Page')); ?></a>
                                    </li>
                                <?php endif; ?>
                                <?php if(Gate::check('manage FAQ')): ?>
                                    <li class="pc-item <?php echo e(in_array($routeName, ['FAQ.index']) ? 'active' : ''); ?> ">
                                        <a href="<?php echo e(route('FAQ.index')); ?>" class="pc-link"><?php echo e(__('FAQ')); ?></a>
                                    </li>
                                <?php endif; ?>
                                <?php if(Gate::check('manage footer')): ?>
                                    <li
                                        class="pc-item <?php echo e(in_array($routeName, ['footerSetting']) ? 'active' : ''); ?> ">
                                        <a href="<?php echo e(route('footerSetting')); ?>"
                                            class="pc-link"><?php echo e(__('Footer')); ?></a>
                                    </li>
                                <?php endif; ?>
                                <?php if(Gate::check('manage auth page')): ?>
                                    <li
                                        class="pc-item <?php echo e(in_array($routeName, ['authPage.index']) ? 'active' : ''); ?> ">
                                        <a href="<?php echo e(route('authPage.index')); ?>"
                                            class="pc-link"><?php echo e(__('Auth Page')); ?></a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </li>
                    <?php endif; ?>
                    <?php if(Auth::user()->type == 'super admin' || $pricing_feature_settings == 'on'): ?>
                        <?php if(Gate::check('manage pricing packages') || Gate::check('manage pricing transation')): ?>
                            <li
                                class="pc-item pc-hasmenu <?php echo e(in_array($routeName, ['subscriptions.index', 'subscriptions.show', 'subscription.transaction']) ? 'pc-trigger active' : ''); ?>">
                                <a href="#!" class="pc-link">
                                    <span class="pc-micon">
                                        <i class="ti ti-package"></i>
                                    </span>
                                    <span class="pc-mtext"><?php echo e(__('Pricing')); ?></span>
                                    <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                                </a>
                                <ul class="pc-submenu"
                                    style="display: <?php echo e(in_array($routeName, ['subscriptions.index', 'subscriptions.show', 'subscription.transaction']) ? 'block' : 'none'); ?>">
                                    <?php if(Gate::check('manage pricing packages')): ?>
                                        <li
                                            class="pc-item <?php echo e(in_array($routeName, ['subscriptions.index', 'subscriptions.show']) ? 'active' : ''); ?>">
                                            <a class="pc-link"
                                                href="<?php echo e(route('subscriptions.index')); ?>"><?php echo e(__('Packages')); ?></a>
                                        </li>
                                    <?php endif; ?>
                                    <?php if(Gate::check('manage pricing transation')): ?>
                                        <li
                                            class="pc-item <?php echo e(in_array($routeName, ['subscription.transaction']) ? 'active' : ''); ?>">
                                            <a class="pc-link"
                                                href="<?php echo e(route('subscription.transaction')); ?>"><?php echo e(__('Transactions')); ?></a>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php if(Gate::check('manage coupon') || Gate::check('manage coupon history')): ?>
                        <li
                            class="pc-item pc-hasmenu <?php echo e(in_array($routeName, ['coupons.index', 'coupons.history']) ? 'active' : ''); ?>">
                            <a href="#!" class="pc-link">
                                <span class="pc-micon">
                                    <i class="ti ti-shopping-cart-discount"></i>
                                </span>
                                <span class="pc-mtext"><?php echo e(__('Coupons')); ?></span>
                                <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                            </a>
                            <ul class="pc-submenu"
                                style="display: <?php echo e(in_array($routeName, ['coupons.index', 'coupons.history']) ? 'block' : 'none'); ?>">
                                <?php if(Gate::check('manage coupon')): ?>
                                    <li
                                        class="pc-item <?php echo e(in_array($routeName, ['coupons.index']) ? 'active' : ''); ?>">
                                        <a class="pc-link"
                                            href="<?php echo e(route('coupons.index')); ?>"><?php echo e(__('All Coupon')); ?></a>
                                    </li>
                                <?php endif; ?>
                                <?php if(Gate::check('manage coupon history')): ?>
                                    <li
                                        class="pc-item <?php echo e(in_array($routeName, ['coupons.history']) ? 'active' : ''); ?>">
                                        <a class="pc-link"
                                            href="<?php echo e(route('coupons.history')); ?>"><?php echo e(__('Coupon History')); ?></a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </li>
                    <?php endif; ?>
                    <?php if(Gate::check('manage account settings') ||
                            Gate::check('manage password settings') ||
                            Gate::check('manage general settings') ||
                            Gate::check('manage email settings') ||
                            Gate::check('manage payment settings') ||
                            Gate::check('manage company settings') ||
                            Gate::check('manage seo settings') ||
                            Gate::check('manage google recaptcha settings')): ?>
                        <li class="pc-item <?php echo e(in_array($routeName, ['setting.index']) ? 'active' : ''); ?> ">
                            <a href="<?php echo e(route('setting.index')); ?>" class="pc-link">
                                <span class="pc-micon"><i class="ti ti-settings"></i></span>
                                <span class="pc-mtext"><?php echo e(__('Settings')); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            <div class="w-100 text-center">
                <div class="badge theme-version badge rounded-pill bg-light text-dark f-12"></div>
            </div>
        </div>
    </div>
</nav>
<script src="<?php echo e(asset('js/jquery.js')); ?>"></script>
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
<?php /**PATH /home/itechleadz-solutions/Pictures/FSM/main_file/resources/views/admin/menu.blade.php ENDPATH**/ ?>