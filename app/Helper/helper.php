<?php

use App\Mail\Common;
use App\Mail\EmailVerification;
use App\Mail\TestMail;
use App\Models\AiTemplate;
use App\Models\AuthPage;
use App\Models\Custom;
use App\Models\FAQ;
use App\Models\HomePage;
use App\Models\LoggedHistory;
use App\Models\Notification;
use App\Models\Page;
use App\Models\Subscription;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Carbon\Carbon;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use PragmaRX\Google2FAQRCode\Google2FA;
use Spatie\Permission\Models\Role;
use App\Models\Estimation;
use App\Models\Invoice;
use App\Models\N8n;
use App\Models\WORequest;
use App\Models\WorkOrder;
use App\Models\WOServiceTask;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Permission;
use Twilio\Rest\Client;

if (!function_exists('settingsKeys')) {
    function settingsKeys()
    {
        return $settingsKeys = [
            "app_name" => "",
            "theme_mode" => "light",
            "layout_font" => "Roboto",
            "accent_color" => "preset-6",
            "color_type" => "preset",
            "custom_color" => "--primary-rgb: 0,0,0",
            "custom_color_code" => "#000000",
            "sidebar_caption" => "true",
            "theme_layout" => "ltr",
            "layout_width" => "false",
            "owner_email_verification" => "off",
            "landing_page" => "on",
            "register_page" => "on",
            "company_logo" => "logo.png",
            "company_favicon" => "favicon.png",
            "landing_logo" => "landing_logo.png",
            "light_logo" => "light_logo.png",
            "meta_seo_title" => "",
            "meta_seo_keyword" => "",
            "meta_seo_description" => "",
            "meta_seo_image" => "",
            "company_date_format" => "M j, Y",
            "company_time_format" => "g:i A",
            "company_name" => "",
            "company_phone" => "",
            "company_address" => "",
            "company_email" => "",
            "company_email_from_name" => "",
            "google_recaptcha" => "off",
            "recaptcha_key" => "",
            "recaptcha_secret" => "",
            'SERVER_DRIVER' => "",
            'SERVER_HOST' => "",
            'SERVER_PORT' => "",
            'SERVER_USERNAME' => "",
            'SERVER_PASSWORD' => "",
            'SERVER_ENCRYPTION' => "",
            'FROM_EMAIL' => "",
            'FROM_NAME' => "",
            "estimation_number_prefix" => "#EST-000",
            "workorder_number_prefix" => "#WO-000",
            "invoice_number_prefix" => "#INV-000",
            "client_number_prefix" => "#CLI-000",
            "employee_number_prefix" => "#EMP-000",
            "trip_number_prefix" => "#TRI-000",
            'CURRENCY' => "USD",
            'CURRENCY_SYMBOL' => "$",
            'STRIPE_PAYMENT' => "off",
            'STRIPE_KEY' => "",
            'STRIPE_SECRET' => "",
            "paypal_payment" => "off",
            "paypal_mode" => "",
            "paypal_client_id" => "",
            "paypal_secret_key" => "",
            "bank_transfer_payment" => "off",
            "bank_name" => "",
            "bank_holder_name" => "",
            "bank_account_number" => "",
            "bank_ifsc_code" => "",
            "bank_other_details" => "",
            "flutterwave_payment" => "off",
            "flutterwave_public_key" => "",
            "flutterwave_secret_key" => "",
            "timezone" => "",
            "footer_column_1" => "Quick Links",
            "footer_column_1_enabled" => "active",
            "footer_column_2" => "Help",
            "footer_column_2_enabled" => "active",
            "footer_column_3" => "OverView",
            "footer_column_3_enabled" => "active",
            "footer_column_4" => "Core System",
            "footer_column_4_enabled" => "active",
            "pricing_feature" => "on",
            "copyright" => "",
            "paystack_payment" => "off",
            "paystack_public_key" => "",
            "paystack_secret_key" => "",
            'twilio_sid' => '',
            'twilio_token' => '',
            'twilio_from_number' => '',
            'openai_module' => '',
            'whatsapp_instance' => '',
            'whatsapp_token' => '',
            'razorpay_payment' => 'off',
            'razorpay_public_key' => '',
            'razorpay_secret_key' => '',
        ];
    }
}

if (!function_exists('settings')) {
    function settings()
    {
        $settingData = DB::table('settings');
        if (\Auth::check()) {
            $userId = parentId();
            $settingData = $settingData->where('parent_id', $userId);
        } else {
            $settingData = $settingData->where('parent_id', 1);
        }
        $settingData = $settingData->get();
        $details = settingsKeys();

        foreach ($settingData as $row) {
            $details[$row->name] = $row->value;
        }

        config(
            [
                'captcha.secret' => $details['recaptcha_secret'],
                'captcha.sitekey' => $details['recaptcha_key'],
                'options' => [
                    'timeout' => 30,
                ]
            ]
        );

        return $details;
    }
}

if (!function_exists('settingsById')) {

    function settingsById($userId)
    {
        $data = DB::table('settings');
        $data = $data->where('parent_id', $userId);
        $data = $data->get();
        $settings = settingsKeys();

        foreach ($data as $row) {
            $settings[$row->name] = $row->value;
        }

        config(
            [
                'captcha.secret' => $settings['recaptcha_key'],
                'captcha.sitekey' => $settings['recaptcha_secret'],
                'options' => [
                    'timeout' => 30,
                ],
            ]
        );

        return $settings;
    }
}

if (!function_exists('subscriptionPaymentSettings')) {
    function subscriptionPaymentSettings()
    {
        $settingData = DB::table('settings')->where('type', 'payment')->where('parent_id', '=', 1)->get();
        $result = [
            'CURRENCY' => "USD",
            'CURRENCY_SYMBOL' => "$",
            'STRIPE_PAYMENT' => "off",
            'STRIPE_KEY' => "",
            'STRIPE_SECRET' => "",
            "paypal_payment" => "off",
            "paypal_mode" => "",
            "paypal_client_id" => "",
            "paypal_secret_key" => "",
            "bank_transfer_payment" => "off",
            "bank_name" => "",
            "bank_holder_name" => "",
            "bank_account_number" => "",
            "bank_ifsc_code" => "",
            "bank_other_details" => "",
            "flutterwave_payment" => "off",
            "flutterwave_public_key" => "",
            "flutterwave_secret_key" => "",
            "paystack_payment" => "off",
            "paystack_public_key" => "",
            "paystack_secret_key" => "",
            'razorpay_payment' => 'off',
            'razorpay_public_key' => '',
            'razorpay_secret_key' => '',
            'razorpay_api_key' => '',
        ];

        foreach ($settingData as $setting) {
            $result[$setting->name] = $setting->value;
        }

        return $result;
    }
}

if (!function_exists('invoicePaymentSettings')) {
    function invoicePaymentSettings($id)
    {
        $settingData = DB::table('settings')->where('type', 'payment')->where('parent_id', $id)->get();
        $result = [
            'CURRENCY' => "USD",
            'CURRENCY_SYMBOL' => "$",
            'STRIPE_PAYMENT' => "off",
            'STRIPE_KEY' => "",
            'STRIPE_SECRET' => "",
            "paypal_payment" => "off",
            "paypal_mode" => "",
            "paypal_client_id" => "",
            "paypal_secret_key" => "",
            "bank_transfer_payment" => "off",
            "bank_name" => "",
            "bank_holder_name" => "",
            "bank_account_number" => "",
            "bank_ifsc_code" => "",
            "bank_other_details" => "",
            "flutterwave_payment" => "off",
            "flutterwave_public_key" => "",
            "flutterwave_secret_key" => "",
            "paystack_payment" => "off",
            "paystack_public_key" => "",
            "paystack_secret_key" => "",
            'razorpay_payment' => 'off',
            'razorpay_public_key' => '',
            'razorpay_secret_key' => '',
            'razorpay_api_key' => '',
        ];

        foreach ($settingData as $row) {
            $result[$row->name] = $row->value;
        }
        return $result;
    }
}

if (!function_exists('getSettingsValByName')) {
    function getSettingsValByName($key)
    {
        $setting = settings();
        if (!isset($setting[$key]) || empty($setting[$key])) {
            $setting[$key] = '';
        }

        return $setting[$key];
    }
}

if (!function_exists('getSettingsValByIdName')) {
    function getSettingsValByIdName($id, $key)
    {
        $setting = settingsById($id);
        if (!isset($setting[$key]) || empty($setting[$key])) {
            $setting[$key] = '';
        }

        return $setting[$key];
    }
}

if (!function_exists('settingDateFormat')) {
    function settingDateFormat($settings, $date)
    {
        return date($settings['company_date_format'], strtotime($date));
    }
}
if (!function_exists('settingPriceFormat')) {
    function settingPriceFormat($settings, $price)
    {
        return $settings['CURRENCY_SYMBOL'] . $price;
    }
}
if (!function_exists('settingTimeFormat')) {
    function settingTimeFormat($settings, $time)
    {
        return date($settings['company_time_format'], strtotime($time));
    }
}
if (!function_exists('dateFormat')) {
    function dateFormat($date)
    {
        $settings = settings();

        return date($settings['company_date_format'], strtotime($date));
    }
}
if (!function_exists('timeFormat')) {
    function timeFormat($time)
    {
        $settings = settings();

        return date($settings['company_time_format'], strtotime($time));
    }
}
if (!function_exists('priceFormat')) {
    function priceFormat($price)
    {
        $settings = settings();

        return $settings['CURRENCY_SYMBOL'] . $price;
    }
}
if (!function_exists('parentId')) {
    function parentId()
    {
        if (\Auth::user()->type == 'owner' || \Auth::user()->type == 'super admin') {
            return \Auth::user()->id;
        } else {
            return \Auth::user()->parent_id;
        }
    }
}
if (!function_exists('assignSubscription')) {
    function assignSubscription($id)
    {
        $subscription = Subscription::find($id);
        if ($subscription) {
            \Auth::user()->subscription = $subscription->id;
            if ($subscription->interval == 'Monthly') {
                \Auth::user()->subscription_expire_date = Carbon::now()->addMonths(1)->isoFormat('YYYY-MM-DD');
            } elseif ($subscription->interval == 'Quarterly') {
                \Auth::user()->subscription_expire_date = Carbon::now()->addMonths(3)->isoFormat('YYYY-MM-DD');
            } elseif ($subscription->interval == 'Yearly') {
                \Auth::user()->subscription_expire_date = Carbon::now()->addYears(1)->isoFormat('YYYY-MM-DD');
            } else {
                \Auth::user()->subscription_expire_date = Carbon::now()->addMonths(1)->isoFormat('YYYY-MM-DD');
            }
            \Auth::user()->save();

            $users = User::where('parent_id', '=', parentId())->whereNotIn('type', ['super admin', 'owner'])->get();

            if ($subscription->user_limit == 0) {
                foreach ($users as $user) {
                    $user->is_active = 1;
                    $user->save();
                }
            } else {
                $userCount = 0;
                foreach ($users as $user) {
                    $userCount++;
                    if ($userCount <= $subscription->user_limit) {
                        $user->is_active = 1;
                        $user->save();
                    } else {
                        $user->is_active = 0;
                        $user->save();
                    }
                }
                SetLimit($subscription, auth()->user()->id);
            }
            return [
                'is_success' => true,
            ];
        } else {
            return [
                'is_success' => false,
                'error' => 'Subscription is deleted.',
            ];
        }
    }
}
if (!function_exists('assignManuallySubscription')) {
    function assignManuallySubscription($id, $userId)
    {
        $owner = User::find($userId);
        $subscription = Subscription::find($id);
        if ($subscription) {
            $owner->subscription = $subscription->id;
            if ($subscription->interval == 'Monthly') {
                $owner->subscription_expire_date = Carbon::now()->addMonths(1)->isoFormat('YYYY-MM-DD');
            } elseif ($subscription->interval == 'Quarterly') {
                $owner->subscription_expire_date = Carbon::now()->addMonths(3)->isoFormat('YYYY-MM-DD');
            } elseif ($subscription->interval == 'Yearly') {
                $owner->subscription_expire_date = Carbon::now()->addYears(1)->isoFormat('YYYY-MM-DD');
            } else {
                $owner->subscription_expire_date = Carbon::now()->addMonths(1)->isoFormat('YYYY-MM-DD');
            }
            $owner->save();

            $users = User::where('parent_id', '=', parentId())->whereNotIn('type', ['super admin', 'owner'])->get();

            if ($subscription->user_limit == 0) {
                foreach ($users as $user) {
                    $user->is_active = 1;
                    $user->save();
                }
            } else {
                $userCount = 0;
                foreach ($users as $user) {
                    $userCount++;
                    if ($userCount <= $subscription->user_limit) {
                        $user->is_active = 1;
                        $user->save();
                    } else {
                        $user->is_active = 0;
                        $user->save();
                    }
                }
                SetLimit($subscription, $userId);
            }
            return [
                'is_success' => true,
            ];
        } else {
            return [
                'is_success' => false,
                'error' => 'Subscription is deleted.',
            ];
        }
    }
}

if (!function_exists('SetLimit')) {
    function SetLimit($subscription, $id)
    {
        // set user_limit
        $user_limit = $subscription->user_limit;
        $users = User::where('parent_id', '=', $id)->whereNotIn('type', ['super admin', 'owner', 'manager', 'client', 'agent'])->update(['is_active' => 0]);
        $users = User::where('parent_id', '=', $id)->whereNotIn('type', ['super admin', 'owner', 'manager', 'client', 'agent'])->take($user_limit)->get()->each(function ($user) {
            $user->update(['is_active' => 1]);
        });
        // set client
        $client_limit = $subscription->client_limit;
        $client = User::where('parent_id', '=', $id)->whereIn('type', ['client'])->update(['is_active' => 0]);
        $client = User::where('parent_id', '=', $id)->whereIn('type', ['client'])->take($client_limit)->get()->each(function ($client) {
            $client->update(['is_active' => 1]);
        });
    }
}

if (!function_exists('smtpDetail')) {
    function smtpDetail($id)
    {
        $settings = emailSettings($id);

        $smtpDetail = config(
            [
                'mail.mailers.smtp.transport' => $settings['SERVER_DRIVER'],
                'mail.mailers.smtp.host' => $settings['SERVER_HOST'],
                'mail.mailers.smtp.port' => $settings['SERVER_PORT'],
                'mail.mailers.smtp.encryption' => $settings['SERVER_ENCRYPTION'],
                'mail.mailers.smtp.username' => $settings['SERVER_USERNAME'],
                'mail.mailers.smtp.password' => $settings['SERVER_PASSWORD'],
                'mail.from.address' => $settings['FROM_EMAIL'],
                'mail.from.name' => $settings['FROM_NAME'],
            ]
        );

        return $smtpDetail;
    }
}


if (!function_exists('estimationPrefix')) {
    function estimationPrefix()
    {
        $settings = settings();
        return $settings["estimation_number_prefix"];
    }
}

if (!function_exists('invoicePrefix')) {
    function invoicePrefix()
    {
        $settings = settings();
        return $settings["invoice_number_prefix"];
    }
}
if (!function_exists('clientPrefix')) {
    function clientPrefix()
    {
        $settings = settings();
        return $settings["client_number_prefix"];
    }
}

if (!function_exists('workOrderPrefix')) {
    function workOrderPrefix()
    {
        $settings = settings();
        return $settings["workorder_number_prefix"];
    }
}

if (!function_exists('employeePrefix')) {
    function employeePrefix()
    {
        $settings = settings();
        return $settings["employee_number_prefix"];
    }
}

if (!function_exists('tripPrefix')) {
    function tripPrefix()
    {
        $settings = settings();
        return $settings["trip_number_prefix"];
    }
}

if (!function_exists('timeCalculation')) {
    function timeCalculation($startDate, $startTime, $endDate, $endTime)
    {
        $startdate = $startDate . ' ' . $startTime;
        $enddate = $endDate . ' ' . $endTime;

        $startDateTime = new DateTime($startdate);
        $endDateTime = new DateTime($enddate);

        $interval = $startDateTime->diff($endDateTime);
        $totalHours = $interval->h + $interval->i / 60;

        return number_format($totalHours, 2);
    }
}

if (!function_exists('setup')) {
    function setup()
    {
        $setupPath = storage_path() . "/installed";
        return $setupPath;
    }
}

if (!function_exists('userLoggedHistory')) {
    function userLoggedHistory()
    {
        $serverip = $_SERVER['REMOTE_ADDR'];
        $data = @unserialize(file_get_contents('http://ip-api.com/php/' . $serverip));
        if (isset($data['status']) && $data['status'] == 'success') {
            $browser = new \WhichBrowser\Parser($_SERVER['HTTP_USER_AGENT']);
            if ($browser->device->type == 'bot') {
                return redirect()->intended(RouteServiceProvider::HOME);
            }
            $referrerData = isset($_SERVER['HTTP_REFERER']) ? parse_url($_SERVER['HTTP_REFERER']) : null;
            $data['browser'] = $browser->browser->name ?? null;
            $data['os'] = $browser->os->name ?? null;
            $data['language'] = isset($_SERVER['HTTP_ACCEPT_LANGUAGE']) ? mb_substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2) : null;
            $data['device'] = User::getDevice($_SERVER['HTTP_USER_AGENT']);
            $data['referrer_host'] = !empty($referrerData['host']);
            $data['referrer_path'] = !empty($referrerData['path']);
            $result = json_encode($data);
            $details = new LoggedHistory();
            $details->type = Auth::user()->type;
            $details->user_id = Auth::user()->id;
            $details->date = date('Y-m-d H:i:s');
            $details->Details = $result;
            $details->ip = $serverip;
            $details->parent_id = parentId();
            $details->save();
        }
    }
}



if (!function_exists('defaultClientCreate')) {
    function defaultClientCreate($id)
    {
        $clientRoleData = [
            'name' => 'client',
            'parent_id' => $id,
        ];
        $systemClientRole = Role::create($clientRoleData);
        // Default admin permissions
        $systemClientPermissions = [
            ['name' => 'manage contact'],
            ['name' => 'create contact'],
            ['name' => 'edit contact'],
            ['name' => 'delete contact'],
            ['name' => 'manage note'],
            ['name' => 'manage wo request'],
            ['name' => 'create wo request'],
            ['name' => 'show wo request'],
            ['name' => 'manage estimation'],
            ['name' => 'show estimation'],
            ['name' => 'manage service appointment'],
            ['name' => 'manage invoice'],
            ['name' => 'show invoice'],
            ['name' => 'manage work order'],
            ['name' => 'show work order'],
            ['name' => 'manage account settings'],
            ['name' => 'manage password settings'],
            ['name' => 'manage 2FA settings'],
        ];

        $permissions = Permission::whereIn('name', $systemClientPermissions)->get();
        $systemClientRole->givePermissionTo($permissions);
        return $systemClientRole;
    }
}
if (!function_exists('defaultEmployeeCreate')) {
    function defaultEmployeeCreate($id)
    {
        $employeeRoleData = [
            'name' => 'employee',
            'parent_id' => $id,
        ];
        $systemEmployeeRole = Role::create($employeeRoleData);
        // Default admin permissions
        $systemEmployeePermissions = [
            ['name' => 'manage contact'],
            ['name' => 'create contact'],
            ['name' => 'edit contact'],
            ['name' => 'delete contact'],
            ['name' => 'manage note'],
            ['name' => 'manage contact'],
            ['name' => 'create contact'],
            ['name' => 'edit contact'],
            ['name' => 'delete contact'],
            ['name' => 'manage note'],
            ['name' => 'manage work order'],
            ['name' => 'show work order'],
            ['name' => 'manage attendance'],
            ['name' => 'manage leave'],
            ['name' => 'create leave'],
            ['name' => 'change status wo task'],
            ['name' => 'manage account settings'],
            ['name' => 'manage password settings'],
            ['name' => 'manage 2FA settings'],
            ['name' => 'manage trip'],
            ['name' => 'show trip'],
        ];
        $permissions = Permission::whereIn('name', $systemEmployeePermissions)->get();
        $systemEmployeeRole->givePermissionTo($permissions);
        return $systemEmployeeRole;
    }
}

if (!function_exists('defaultTemplateList')) {
    function defaultTemplateList()
    {
        return [
            'user_create' => [
                'module' => 'user_create',
                'name' => 'New User',
                'short_code' => ['{company_name}', '{company_email}', '{company_phone_number}', '{company_address}', '{company_currency}', '{new_user_name}', '{app_link}', '{username}', '{password}'],
                'subject' => 'Welcome',
                'templete' => '
                    <p><strong>Dear {new_user_name}</strong>,</p><p>&nbsp;</p><blockquote><p>Welcome to {company_name}! We are excited to have you on board and look forward to providing you with an exceptional experience.</p><p>We hope you enjoy your experience with us. If you have any feedback, feel free to share it with us.</p><p>&nbsp;</p><p>Your account details are as follows:</p><p><strong>App Link:</strong> <a href="{app_link}">{app_link}</a></p><p><strong>Username:</strong> {username}</p><p><strong>Password:</strong> {password}</p><p>&nbsp;</p><p>Thank you for choosing .</p></blockquote>',
                'sms_message' => '
                    Hi {new_user_name}, welcome to {company_name}!
                    Your account has been created.
                    Username: {username}
                    Password: {password}
                    Login here: {app_link}

                    For help, contact us at {company_phone_number} or {company_email}.
                    - {company_address}, Currency: {company_currency}
                ',
            ],
            'client_create' => [
                'module' => 'client_create',
                'name' => 'New Client',
                'short_code' => ['{company_name}', '{company_email}', '{company_phone_number}', '{company_address}', '{company_currency}', '{client_name}', '{app_link}', '{username}', '{password}'],
                'subject' => 'Welcome to {company_name}! Your Account Details',
                'templete' => '
                    <p><strong>Dear {client_name},</strong></p>

                    <p>Welcome to <strong>{company_name}</strong>!</p>

                    <p>Your client account has been successfully created. Below are your login details:</p>

                    <p>
                    <strong>Application Link:</strong> <a href="{app_link}">{app_link}</a><br>
                    <strong>Username:</strong> {username}<br>
                    <strong>Password:</strong> {password}
                    </p>

                    <p>Please login and change your password after your first login for security purposes.</p>

                    <p>If you have any questions, feel free to reach out to us via email at
                    <a href="mailto:{company_email}">{company_email}</a> or call us at {company_phone_number}.
                    </p>

                    <p>You can also visit us at our address: {company_address}.</p>

                    <p>We appreciate your trust. Thank you for choosing {company_name}!</p>

                    <p>Best regards,</p>
                    <p><strong>The {company_name} Team</strong></p>
                ',

                'sms_message' => '
                    Hi {client_name},

                    Welcome to {company_name}!

                    Your account has been created.

                    Login Link: {app_link}
                    Username: {username}
                    Password: {password}

                    Contact Us:
                    Phone: {company_phone_number}
                    Email: {company_email}

                    Currency: {company_currency}
                ',

            ],
            'wo_request_create' => [
                'module' => 'wo_request_create',
                'name' => 'New WO Request',
                'short_code' => ['{company_name}', '{company_email}', '{company_phone_number}', '{company_address}', '{company_currency}', '{client_name}', '{user_name}', '{user_email}', '{user_phone_number}', '{asset}', '{due_date}', '{priority}', '{status}', '{preferred_date}', '{preferred_time}', '{request_detail}'],
                'subject' => 'New Work Order Request: {asset}',
                'templete' => '
                    <p><strong>Dear {client_name},</strong></p><p>We have received your work order request at {company_name}.</p><p><strong>Request Details:</strong></p><ul><li><strong>Asset:</strong> {asset}</li><li><strong>Priority:</strong> {priority}</li><li><strong>Status:</strong> {status}</li><li><strong>Due Date:</strong> {due_date}</li><li><strong>Preferred Date:</strong> {preferred_date}</li><li><strong>Preferred Time:</strong> {preferred_time}</li><li><strong>Request Details:</strong> {request_detail}</li></ul><p><strong>Assign Details:</strong></p><ul><li><strong>User Name:</strong> {user_name}</li><li><strong>Email:</strong> <a href="mailto:{user_email}">{user_email}</a></li><li><strong>Phone Number:</strong> {user_phone_number}</li></ul><p>If you have any questions or require further assistance, feel free to reach out to us via email at <a href="mailto:{company_email}">{company_email}</a> or call us at {company_phone_number}.</p><p>Thank you for choosing {company_name}!</p><p>Best regards,</p><p>The {company_name} Team</p>
                ',
                'sms_message' => '
                    {client_name}, request update from {company_name}:
                    Asset: {asset}, Due: {due_date}, Priority: {priority}, Status: {status}
                    Contact: {company_phone_number} / {company_email}
                ',

            ],
            'wo_request_assign' => [
                'module' => 'wo_request_assign',
                'name' => 'WO Request Assign',
                'short_code' => ['{company_name}', '{company_email}', '{company_phone_number}', '{company_address}', '{company_currency}', '{user_name}', '{client_name}', '{client_email}', '{client_phone_number}', '{asset}', '{due_date}', '{priority}', '{status}', '{preferred_date}', '{preferred_time}', '{request_detail}'],
                'subject' => 'Work Order Request Assigned: {asset}',
                'templete' => '
                    <p><strong>Dear {user_name},</strong></p><p>You have been assigned a new work order request at {company_name}.</p><p><strong>Request Details:</strong></p><ul><li><strong>Asset:</strong> {asset}</li><li><strong>Priority:</strong> {priority}</li><li><strong>Status:</strong> {status}</li><li><strong>Due Date:</strong> {due_date}</li><li><strong>Preferred Date:</strong> {preferred_date}</li><li><strong>Preferred Time:</strong> {preferred_time}</li><li><strong>Request Details:</strong> {request_detail}</li></ul><p><strong>Client Details:</strong></p><ul><li><strong>Client Name:</strong> {client_name}</li><li><strong>Email:</strong> <a href="mailto:{client_email}">{client_email}</a></li><li><strong>Phone Number:</strong> {client_phone_number}</li></ul><p>If you have any questions or need further clarification, feel free to contact us via email at <a href="mailto:{company_email}">{company_email}</a> or call us at {company_phone_number}.</p><p>Thank you,</p><p>The {company_name} Team</p>
                ',
                'sms_message' => '
                    {client_name}, update from {company_name}:
                    Asset: {asset}, Due: {due_date}, Priority: {priority}, Status: {status}.
                    Contact: {company_phone_number}
                ',

            ],
            'estimate_create' => [
                'module' => 'estimate_create',
                'name' => 'New Estimate',
                'short_code' => ['{company_name}', '{company_email}', '{company_phone_number}', '{company_address}', '{company_currency}', '{client_name}', '{estimate_number}', '{estimate_title}', '{asset}', '{due_date}', '{status}', '{services_details}', '{parts_details}'],
                'subject' => 'New Estimate: {estimate_number}',
                'templete' => '
                    <p><strong>Dear {client_name},</strong></p><p>We are pleased to present you with a new estimate from {company_name}.</p><p><strong>Estimate Details:</strong></p><ul><li><strong>Estimate Number:</strong> {estimate_number}</li><li><strong>Estimate Title:</strong> {estimate_title}</li><li><strong>Asset:</strong> {asset}</li><li><strong>Due Date:</strong> {due_date}</li><li><strong>Status:</strong> {status}</li><li>&nbsp;</li></ul><p><strong>Services Details:</strong></p><p>{services_details}</p><p><strong>Parts Details:</strong></p><p>{parts_details}</p><p>&nbsp;</p><p>If you have any questions or need further information, feel free to contact us at <a href="mailto:{company_email}">{company_email}</a> or call us at {company_phone_number}.</p><p>Thank you for choosing {company_name}!</p><p>Best regards,</p><p>The {company_name} Team</p>
                ',
                'sms_message' => '
                    {client_name}, estimate {estimate_number} from {company_name}:
                    Asset: {asset}, Due: {due_date}, Status: {status}.
                    Services: {services_details}
                    Parts: {parts_details}
                ',

            ],
            'work_order_create' => [
                'module' => 'work_order_create',
                'name' => 'New Work Order',
                'short_code' => ['{company_name}', '{company_email}', '{company_phone_number}', '{company_address}', '{company_currency}', '{client_name}', '{work_order_number}', '{user_name}', '{user_email}', '{user_phone_number}', '{type }', '{asset}', '{status}', '{due_date}', '{priority}', '{status}', '{preferred_date}', '{preferred_time}', '{work_order_detail}', '{services_details}', '{parts_details}'],
                'subject' => 'New Work Order: {work_order_number}',
                'templete' => '
                    <p><strong>Dear {client_name},</strong></p><p>We are pleased to inform you that a new work order has been created at {company_name}.</p><p><strong>Work Order Details:</strong></p><ul><li><strong>Work Order Number:</strong> {work_order_number}</li><li><strong>Type:</strong> {type}</li><li><strong>Asset:</strong> {asset}</li><li><strong>Status:</strong> {status}</li><li><strong>Priority:</strong> {priority}</li><li><strong>Due Date:</strong> {due_date}</li><li><strong>Preferred Date:</strong> {preferred_date}</li><li><strong>Preferred Time:</strong> {preferred_time}</li></ul><p><strong>Work Order Detail:</strong> {work_order_detail}</p><p><strong>Services Details:</strong></p><p>{services_details}</p><p><strong>Parts Details:</strong></p><p>{parts_details}</p><p>If you have any questions or require further assistance, please do not hesitate to contact us at <a href="mailto:{company_email}">{company_email}</a> or call us at {company_phone_number}.</p><p>Thank you for choosing {company_name}!</p><p>Best regards,</p><p>The {company_name} Team</p>
                ',
                'sms_message' => '
                    {client_name}, work order {work_order_number} ({status}) from {company_name}.
                    Asset: {asset}, Due: {due_date}, Priority: {priority}.
                    Contact: {company_phone_number}
                ',

            ],
            'work_order_assign' => [
                'module' => 'work_order_assign',
                'name' => 'Work Order Assign',
                'short_code' => ['{company_name}', '{company_email}', '{company_phone_number}', '{company_address}', '{company_currency}', '{user_name}', '{work_order_number}', '{client_name}', '{client_email}', '{client_phone_number}', '{type }', '{asset}', '{status}', '{due_date}', '{priority}', '{status}', '{preferred_date}', '{preferred_time}', '{work_order_detail}', '{services_details}', '{parts_details}'],
                'subject' => 'Work Order Assigned: {work_order_number}',
                'templete' => '
                    <p><strong>Dear {user_name},</strong></p><p>You have been assigned a new work order at {company_name}.</p><p><strong>Work Order Details:</strong></p><ul><li><strong>Work Order Number:</strong> {work_order_number}</li><li><strong>Type:</strong> {type}</li><li><strong>Asset:</strong> {asset}</li><li><strong>Status:</strong> {status}</li><li><strong>Priority:</strong> {priority}</li><li><strong>Due Date:</strong> {due_date}</li><li><strong>Preferred Date:</strong> {preferred_date}</li><li><strong>Preferred Time:</strong> {preferred_time}</li></ul><p><strong>Work Order Detail:</strong> {work_order_detail}</p><p><strong>Services Details:</strong></p><p>{services_details}</p><p><strong>Parts Details:</strong></p><p>{parts_details}</p><p><strong>Client Details:</strong></p><ul><li><strong>Client Name:</strong> {client_name}</li><li><strong>Email:</strong> <a href="mailto:{client_email}">{client_email}</a></li><li><strong>Phone Number:</strong> {client_phone_number}</li></ul><p>If you have any questions or need further clarification, feel free to contact us at <a href="mailto:{company_email}">{company_email}</a> or call us at {company_phone_number}.</p><p>Thank you,</p><p>The {company_name} Team</p>
                ',
                'sms_message' => '
                    {client_name}, work order {work_order_number} ({status}) from {company_name}.
                    Asset: {asset}, Due: {due_date}, Priority: {priority}.
                    Contact: {company_phone_number}
                ',

            ],
            'invoice_create' => [
                'module' => 'invoice_create',
                'name' => 'New Invoice',
                'short_code' => ['{company_name}', '{company_email}', '{company_phone_number}', '{company_address}', '{company_currency}', '{client_name}', '{invoice_date}', '{due_date}', '{invoice_number}', '{work_order_number}', '{total_amount}', '{discount_amount}', '{status}'],
                'subject' => 'New Invoice from {company_name} - Invoice Number: {invoice_number}',
                'templete' => '
                    <p><strong>Dear {client_name},</strong></p><p>We are pleased to present your new invoice from {company_name}.</p><p><strong>Invoice Details:</strong></p><ul><li><strong>Invoice Number:</strong> {invoice_number}</li><li><strong>Invoice Date:</strong> {invoice_date}</li><li><strong>Due Date:</strong> {due_date}</li><li><strong>Work Order Number:</strong> {work_order_number}</li><li><strong>Total Amount:</strong> {company_currency} {total_amount}</li><li><strong>Discount Amount:</strong> {company_currency} {discount_amount}</li><li><strong>Status:</strong> {status}</li></ul><p>If you have any questions or require further assistance, please do not hesitate to contact us at <a href="mailto:{company_email}">{company_email}</a> or call us at {company_phone_number}.</p><p>Thank you for choosing {company_name}!</p><p>Best regards,</p><p>The {company_name} Team</p>
                ',
                'sms_message' => '
                    {client_name}, invoice {invoice_number} ({status}) from {company_name}.
                    Total: {total_amount}, Due: {due_date}.
                    Contact: {company_phone_number}
                ',

            ],
        ];
    }
}

if (!function_exists('defaultTemplate')) {
    function defaultTemplate($id)
    {
        $templateData = defaultTemplateList();

        $createdTemplates = [];

        foreach ($templateData as $key => $value) {
            $template = new Notification();
            $template->module = $value['module'];
            $template->name = $value['name'];
            $template->subject = $value['subject'];
            $template->message = $value['templete'];
            $template->short_code = json_encode($value['short_code']);
            $template->enabled_email = 0;
            $template->parent_id = $id;
            if (!empty($value['sms_message'])) {
                $template->sms_message = $value['sms_message'];
            }
            $template->enabled_sms = 0;
            $template->save();

            $createdTemplates[] = $template;
        }

        return $createdTemplates;
    }
}
if (!function_exists('defaultSMSTemplate')) {
    function defaultSMSTemplate()
    {
        $templateData = defaultTemplateList();

        $createdTemplates = [];

        foreach ($templateData as $key => $value) {
            $Users = User::where('type', 'owner')->get();
            foreach ($Users as $User) {
                $template = Notification::where('module', $value['module'])->where('parent_id', $User->id)->first();
                if (empty($template)) {
                    $template = new Notification();
                    $template->module = $value['module'];
                    $template->name = $value['name'];
                    $template->subject = $value['subject'];
                    $template->message = $value['templete'];
                    $template->short_code = json_encode($value['short_code']);
                    $template->enabled_email = 0;
                    $template->enabled_sms = 0;
                    $template->parent_id = $User->id;
                    $template->save();
                }
            }
            Notification::where('module', $value['module'])->whereNull('sms_message')->update(['sms_message' => $value['sms_message'], 'enabled_sms' => 0]);
            $createdTemplates[] = $value;
        }

        return $createdTemplates;
    }
}

if (!function_exists('MessageReplace')) {
    function MessageReplace($notification, $id = 0)
    {
        $return['subject'] = $notification->subject;
        $return['message'] = $notification->message;
        $return['sms_message'] = $notification->sms_message;

        if (!empty($notification->password)) {
            $notification['password'] = $notification->password;
        }
        $settings = settings();
        if (!empty($notification)) {
            $search = [];
            $replace = [];
            if ($notification->module == 'user_create') {
                $user = User::find($id);
                $search = ['{company_name}', '{company_email}', '{company_phone_number}', '{company_address}', '{company_currency}', '{new_user_name}', '{app_link}', '{username}', '{password}'];
                $replace = [$settings['company_name'], $settings['company_email'], $settings['company_phone'], $settings['company_address'], $settings['CURRENCY_SYMBOL'], $user->name, env('APP_URL'), $user->email, $notification['password']];
            }
            if ($notification->module == 'client_create') {
                $user = User::find($id);
                $search = ['{company_name}', '{company_email}', '{company_phone_number}', '{company_address}', '{company_currency}', '{client_name}', '{app_link}', '{username}', '{password}'];
                $replace = [$settings['company_name'], $settings['company_email'], $settings['company_phone'], $settings['company_address'], $settings['CURRENCY_SYMBOL'], $user->name, env('APP_URL'), $user->email, $notification['password']];
            }
            if ($notification->module == 'wo_request_create') {
                $request = WORequest::find($id);
                $search = ['{company_name}', '{company_email}', '{company_phone_number}', '{company_address}', '{company_currency}', '{client_name}', '{user_name}', '{user_email}', '{user_phone_number}', '{asset}', '{due_date}', '{priority}', '{status}', '{preferred_date}', '{preferred_time}', '{request_detail}'];
                $replace = [$settings['company_name'], $settings['company_email'], $settings['company_phone'], $settings['company_address'], $settings['CURRENCY_SYMBOL'], !empty($request->clients) ? $request->clients->name : '-', !empty($request->assigned) ? $request->assigned->name : '-', !empty($request->assigned) ? $request->assigned->email : '-', !empty($request->assigned) ? $request->assigned->phone_number : '-', !empty($request->assets) ? $request->assets->name : '-', dateFormat($request->due_date), $request->priority, $request->status, dateFormat($request->preferred_date), timeFormat($request->preferred_time), $request->request_detail];
            }
            if ($notification->module == 'wo_request_assign') {
                $request = WORequest::find($id);
                $search = ['{company_name}', '{company_email}', '{company_phone_number}', '{company_address}', '{company_currency}', '{user_name}', '{client_name}', '{client_email}', '{client_phone_number}', '{asset}', '{due_date}', '{priority}', '{status}', '{preferred_date}', '{preferred_time}', '{request_detail}'];
                $replace = [$settings['company_name'], $settings['company_email'], $settings['company_phone'], $settings['company_address'], $settings['CURRENCY_SYMBOL'], !empty($request->assigned) ? $request->assigned->name : '-', !empty($request->clients) ? $request->clients->name : '-', !empty($request->clients) ? $request->clients->email : '-', !empty($request->clients) ? $request->clients->phone_number : '-', !empty($request->assets) ? $request->assets->name : '-', dateFormat($request->due_date), $request->priority, $request->status, dateFormat($request->preferred_date), timeFormat($request->preferred_time), $request->request_detail];
            }
            if ($notification->module == 'estimate_create') {
                $estimation = Estimation::find($id);
                $search = ['{company_name}', '{company_email}', '{company_phone_number}', '{company_address}', '{company_currency}', '{client_name}', '{estimate_number}', '{estimate_title}', '{asset}', '{due_date}', '{status}', '{services_details}', '{parts_details}'];
                $replace = [$settings['company_name'], $settings['company_email'], $settings['company_phone'], $settings['company_address'], $settings['CURRENCY_SYMBOL'], !empty($estimation->clients) ? $estimation->clients->name : '-', estimationPrefix() . $estimation->estimation_id, $estimation->title, !empty($estimation->assets) ? $estimation->assets->name : '-', $estimation->due_date, $estimation->status, $notification->serviceDetail, $notification->partsDetail];
            }
            if ($notification->module == 'work_order_create') {
                $workOrder = WorkOrder::find($id);
                $search = ['{company_name}', '{company_email}', '{company_phone_number}', '{company_address}', '{company_currency}', '{client_name}', '{work_order_number}', '{user_name}', '{user_email}', '{user_phone_number}', '{type}', '{asset}', '{due_date}', '{priority}', '{status}', '{preferred_date}', '{preferred_time}', '{work_order_detail}', '{services_details}', '{parts_details}'];
                $replace = $replace = [$settings['company_name'], $settings['company_email'], $settings['company_phone'], $settings['company_address'], $settings['CURRENCY_SYMBOL'], !empty($workOrder->clients) ? $workOrder->clients->name : '-', workOrderPrefix() . $workOrder->wo_id, !empty($workOrder->assigned) ? $workOrder->assigned->name : '-', !empty($workOrder->assigned) ? $workOrder->assigned->email : '-', !empty($workOrder->assigned) ? $workOrder->assigned->phone_number : '-', !empty($workOrder->types) ? $workOrder->types->type : '-', !empty($workOrder->assets) ? $workOrder->assets->name : '-', dateFormat($workOrder->due_date), $workOrder->priority, $workOrder->status, dateFormat($workOrder->preferred_date), timeFormat($workOrder->preferred_time), $workOrder->preferred_note, $notification->serviceDetail, $notification->partsDetail];
            }
            if ($notification->module == 'work_order_assign') {
                $workOrder = WorkOrder::find($id);
                $search = ['{company_name}', '{company_email}', '{company_phone_number}', '{company_address}', '{company_currency}', '{user_name}', '{work_order_number}', '{client_name}', '{client_email}', '{client_phone_number}', '{type }', '{asset}', '{due_date}', '{priority}', '{status}', '{preferred_date}', '{preferred_time}', '{work_order_detail}', '{services_details}', '{parts_details}'];
                $replace = $replace = [$settings['company_name'], $settings['company_email'], $settings['company_phone'], $settings['company_address'], $settings['CURRENCY_SYMBOL'], !empty($workOrder->assigned) ? $workOrder->assigned->name : '-', workOrderPrefix() . $workOrder->wo_id, !empty($workOrder->clients) ? $workOrder->clients->name : '-', !empty($workOrder->clients) ? $workOrder->clients->email : '-', !empty($workOrder->clients) ? $workOrder->clients->phone_number : '-', !empty($workOrder->types) ? $workOrder->types->type : '-', !!empty($workOrder->assets) ? $workOrder->assets->name : '-', dateFormat($workOrder->due_date), $workOrder->priority, $workOrder->status, dateFormat($workOrder->preferred_date), timeFormat($workOrder->preferred_time), $workOrder->preferred_note, $notification->serviceDetail, $notification->partsDetail];
            }
            if ($notification->module == 'invoice_create') {
                $invoice = Invoice::find($id);
                $search = ['{company_name}', '{company_email}', '{company_phone_number}', '{company_address}', '{company_currency}', '{client_name}', '{invoice_date}', '{due_date}', '{invoice_number}', '{work_order_number}', '{total_amount}', '{discount_amount}', '{status}'];
                $replace = [$settings['company_name'], $settings['company_email'], $settings['company_phone'], $settings['company_address'], $settings['CURRENCY_SYMBOL'], !empty($invoice->clients) ? $invoice->clients->email : '-', dateFormat($invoice->invoice_date), dateFormat($invoice->due_date), invoicePrefix() . $invoice->invoice_id, workOrderPrefix() . !empty($invoice->workorders) ? $invoice->workorders->wo_id : '-', $invoice->total, $invoice->discount, $invoice->status];
            }

            $return['subject'] = str_replace($search, $replace, $notification->subject);
            $return['message'] = str_replace($search, $replace, $notification->message);
            $return['sms_message'] = str_replace($search, $replace, $notification->sms_message);
        }

        return $return;
    }
}


if (!function_exists('sendEmail')) {
    function sendEmail($to, $datas)
    {
        $datas['settings'] = settings();
        try {
            emailSettings(parentId());
            Mail::to($to)->send(new TestMail($datas));
            return [
                'status' => 'success',
                'message' => __('Email successfully sent'),
            ];
        } catch (\Exception $e) {
            Log::info($e->getMessage());
            return [
                'status' => 'error',
                'message' => __('We noticed that the email settings have not been configured for this system. As a result, email-related functionalities may not work as expected. please add valide email smtp details first.')
            ];
        }
    }
}


if (!function_exists('commonEmailSend')) {
    function commonEmailSend($to, $datas)
    {
        $datas['settings'] = settings();
        try {
            if (Auth::check()) {
                if ($datas['module'] == 'owner_create') {
                    emailSettings(1);
                } else {
                    emailSettings(parentId());
                }
            } else {
                emailSettings($datas['parent_id']);
            }
            Mail::to($to)->send(new Common($datas));
            return [
                'status' => 'success',
                'message' => __('Email successfully sent'),
            ];
        } catch (\Exception $e) {
            Log::info($e->getMessage());
            return [
                'status' => 'error',
                'message' => __('We noticed that the email settings have not been configured for this system. As a result, email-related functionalities may not work as expected. please add valide email smtp details first.')
            ];
        }
    }
}


if (!function_exists('emailSettings')) {
    function emailSettings($id)
    {
        $settingData = DB::table('settings')
            ->where('type', 'smtp')
            ->where('parent_id', $id)
            ->get();

        $result = [
            'FROM_EMAIL' => "",
            'FROM_NAME' => "",
            'SERVER_DRIVER' => "",
            'SERVER_HOST' => "",
            'SERVER_PORT' => "",
            'SERVER_USERNAME' => "",
            'SERVER_PASSWORD' => "",
            'SERVER_ENCRYPTION' => "",
        ];

        foreach ($settingData as $setting) {
            $result[$setting->name] = $setting->value;
        }

        // Apply settings dynamically
        config([
            'mail.default' => $result['SERVER_DRIVER'] ?? '',
            'mail.mailers.smtp.host' => $result['SERVER_HOST'] ?? '',
            'mail.mailers.smtp.port' => $result['SERVER_PORT'] ?? '',
            'mail.mailers.smtp.encryption' => $result['SERVER_ENCRYPTION'] ?? '',
            'mail.mailers.smtp.username' => $result['SERVER_USERNAME'] ?? '',
            'mail.mailers.smtp.password' => $result['SERVER_PASSWORD'] ?? '',
            'mail.from.name' => $result['FROM_NAME'] ?? '',
            'mail.from.address' => $result['FROM_EMAIL'] ?? '',
        ]);
        return $result;
    }
}


if (!function_exists('sendEmailVerification')) {
    function sendEmailVerification($to, $data)
    {
        $data['settings'] = emailSettings(1);
        try {
            Mail::to($to)->send(new EmailVerification($data));

            return [
                'status' => 'success',
                'message' => __('Email successfully sent'),
            ];
        } catch (\Exception $e) {
            Log::error('Email Sending Failed: ' . $e->getMessage());

            return [
                'status' => 'error',
                'message' => __('We noticed that the email settings have not been configured for this system. As a result, email-related functionalities may not work as expected. please contact the administrator to resolve this issue.')
            ];
            return redirect()->back()->with('error', __(''));
        }
    }
}


if (!function_exists('RoleName')) {
    function RoleName($permission_id = '0')
    {
        $retuen = '';
        $role_id_array = DB::table('role_has_permissions')->where('permission_id', $permission_id)->pluck('role_id');
        if (!empty($role_id_array)) {
            $role_id_array = DB::table('roles')->whereIn('id', $role_id_array)->pluck('name')->toArray();
            $retuen = implode(', ', $role_id_array);
        }

        return $retuen;
    }
}

if (!function_exists('HomePageSection')) {
    function HomePageSection()
    {
        $retuen = [
            [
                'title' => 'Header Menu',
                'section' => 'Section 0',
                'content' => '',
                'content_value' => '{"name":"Header Menu","menu_pages":["1","2"]}',
            ],
            [
                'title' => 'Banner',
                'section' => 'Section 1',
                'content_value' => '{"name":"Banner","section_enabled":"active","title":"Smart FSM - Field Service Management System","sub_title":"FSM systems facilitate better communication between the office and field staff, leading to improved productivity, customer satisfaction, and operational efficiency.","btn_name":"Get Started","btn_link":"#","section_footer_text":"Manage your business efficiently with our all-in-one solution designed for performance, security, and scalability.","section_footer_image":{},"section_main_image":{},"section_footer_image_path":"upload\/homepage\/banner_2.png","section_main_image_path":"upload\/homepage\/banner_1.png","box_image_1_path":"","box_image_2_path":"","box_image_3_path":"","Box1_image_path":"","Box2_image_path":"","Sec4_box1_image_path":"","Sec4_box2_image_path":"","Sec4_box3_image_path":"","Sec4_box4_image_path":"","Sec4_box5_image_path":"","Sec4_box6_image_path":"","Sec7_box1_image_path":"","Sec7_box2_image_path":"","Sec7_box3_image_path":"","Sec7_box4_image_path":"","Sec7_box5_image_path":"","Sec7_box6_image_path":"","Sec7_box7_image_path":"","Sec7_box8_image_path":""}',
            ],
            [
                'title' => 'OverView',
                'section' => 'Section 2',
                'content_value' => '{"name":"OverView","section_enabled":"active","Box1_title":"Customers","Box1_number":"500+","Box2_title":"Subscription Plan","Box2_number":"4+","Box3_title":"Language","Box3_number":"11+","box1_number_image":{},"box2_number_image":{},"box3_number_image":{},"section_footer_image_path":"","section_main_image_path":"","box_image_1_path":"upload\/homepage\/OverView_1.svg","box_image_2_path":"upload\/homepage\/OverView_2.svg","box_image_3_path":"upload\/homepage\/OverView_3.svg","Box1_image_path":"","Box2_image_path":"","Sec4_box1_image_path":"","Sec4_box2_image_path":"","Sec4_box3_image_path":"","Sec4_box4_image_path":"","Sec4_box5_image_path":"","Sec4_box6_image_path":"","Sec7_box1_image_path":"","Sec7_box2_image_path":"","Sec7_box3_image_path":"","Sec7_box4_image_path":"","Sec7_box5_image_path":"","Sec7_box6_image_path":"","Sec7_box7_image_path":"","Sec7_box8_image_path":""}',
            ],
            [
                'title' => 'AboutUs',
                'section' => 'Section 3',
                'content_value' => '{"name":"AboutUs","section_enabled":"active","Box1_title":"Empower Your Business to Thrive with Us","Box1_info":"Unlock growth, streamline operations, and achieve success with our innovative solutions.","Box1_list":["Simplify and automate your business processes for maximum efficiency.","Receive tailored strategies to meet business needs and unlock potential.","Grow confidently with flexible solutions that adapt to your business needs.","Make smarter decisions with real-time analytics and performance tracking.","Rely on 24\/7 expert assistance to keep your business running smoothly."],"Box2_title":"Eliminate Paperwork, Elevate Productivity","Box2_info":"Simplify your operations with seamless digital solutions and focus on what truly matters.","Box2_list":["Replace manual paperwork with automated workflows.","Secure cloud storage lets you manage documents on the go.","Streamlined processes save time and reduce errors.","Keep your information safe with encrypted storage.","Reduce printing, storage, and administrative expenses.","Go green by minimizing paper use and waste."],"section_footer_image_path":"","section_main_image_path":"","box_image_1_path":"","box_image_2_path":"","box_image_3_path":"","Box1_image_path":"upload\/homepage\/img-customize-1.svg","Box2_image_path":"upload\/homepage\/img-customize-2.svg","Sec4_box1_image_path":"","Sec4_box2_image_path":"","Sec4_box3_image_path":"","Sec4_box4_image_path":"","Sec4_box5_image_path":"","Sec4_box6_image_path":"","Sec7_box1_image_path":"","Sec7_box2_image_path":"","Sec7_box3_image_path":"","Sec7_box4_image_path":"","Sec7_box5_image_path":"","Sec7_box6_image_path":"","Sec7_box7_image_path":"","Sec7_box8_image_path":""}',
            ],
            [
                'title' => 'Offer',
                'section' => 'Section 4',
                'content_value' => '{"name":"Offer","section_enabled":"active","Sec4_title":"What Our Software Offers","Sec4_info":"Our software provides powerful, scalable solutions designed to streamline your business operations.","Sec4_box1_title":"User-Friendly Interface","Sec4_box1_enabled":"active","Sec4_box1_info":"Simplify operations with an intuitive and easy-to-use platform.","Sec4_box2_title":"End-to-End Automation","Sec4_box2_enabled":"active","Sec4_box2_info":"Automate repetitive tasks to save time and increase efficiency.","Sec4_box3_title":"Customizable Solutions","Sec4_box3_enabled":"active","Sec4_box3_info":"Tailor features to fit your unique business needs and workflows.","Sec4_box4_title":"Scalable Features","Sec4_box4_enabled":"active","Sec4_box4_info":"Grow your business with flexible solutions that scale with you.","Sec4_box5_title":"Enhanced Security","Sec4_box5_enabled":"active","Sec4_box5_info":"Protect your data with advanced encryption and security protocols.","Sec4_box6_title":"Real-Time Analytics","Sec4_box6_enabled":"active","Sec4_box6_info":"Gain actionable insights with live data tracking and reporting.","Sec4_box1_image":{},"Sec4_box2_image":{},"Sec4_box3_image":{},"Sec4_box4_image":{},"Sec4_box5_image":{},"Sec4_box6_image":{},"section_footer_image_path":"","section_main_image_path":"","box_image_1_path":"","box_image_2_path":"","box_image_3_path":"","Box1_image_path":"","Box2_image_path":"","Sec4_box1_image_path":"upload\/homepage\/offers_1.svg","Sec4_box2_image_path":"upload\/homepage\/offers_2.svg","Sec4_box3_image_path":"upload\/homepage\/offers_3.svg","Sec4_box4_image_path":"upload\/homepage\/offers_4.svg","Sec4_box5_image_path":"upload\/homepage\/offers_5.svg","Sec4_box6_image_path":"upload\/homepage\/offers_6.svg","Sec7_box1_image_path":"","Sec7_box2_image_path":"","Sec7_box3_image_path":"","Sec7_box4_image_path":"","Sec7_box5_image_path":"","Sec7_box6_image_path":"","Sec7_box7_image_path":"","Sec7_box8_image_path":""}',
            ],
            [
                'title' => 'Pricing',
                'section' => 'Section 5',
                'content_value' => '{"name":"Pricing","section_enabled":"active","Sec5_title":"Flexible Pricing","Sec5_info":"Get started for free, upgrade later in our application.","section_footer_image_path":"","section_main_image_path":"","box_image_1_path":"","box_image_2_path":"","box_image_3_path":"","Box1_image_path":"","Box2_image_path":"","Sec4_box1_image_path":"","Sec4_box2_image_path":"","Sec4_box3_image_path":"","Sec4_box4_image_path":"","Sec4_box5_image_path":"","Sec4_box6_image_path":"","Sec7_box1_image_path":"","Sec7_box2_image_path":"","Sec7_box3_image_path":"","Sec7_box4_image_path":"","Sec7_box5_image_path":"","Sec7_box6_image_path":"","Sec7_box7_image_path":"","Sec7_box8_image_path":""}',
            ],
            [
                'title' => 'Core Features',
                'section' => 'Section 6',
                'content_value' => '{"name":"Core Features","section_enabled":"active","Sec6_title":"Core Features","Sec6_info":"Core Modules For Your Business","Sec6_Box_title":["Dashboard","Workorder","Workorder Detail","Services & Parts","Invoice"],"Sec6_Box_subtitle":["FSM systems facilitate better communication between the office and field staff, leading to improved productivity, customer satisfaction, and operational efficiency.","FSM systems facilitate better communication between the office and field staff, leading to improved productivity, customer satisfaction, and operational efficiency.","FSM systems facilitate better communication between the office and field staff, leading to improved productivity, customer satisfaction, and operational efficiency.","FSM systems facilitate better communication between the office and field staff, leading to improved productivity, customer satisfaction, and operational efficiency.","FSM systems facilitate better communication between the office and field staff, leading to improved productivity, customer satisfaction, and operational efficiency.","Complete Message App with all possible option"],"Sec6_box_image":[{},{},{},{},{},{}],"section_footer_image_path":"","section_main_image_path":"","box_image_1_path":"","box_image_2_path":"","box_image_3_path":"","Box1_image_path":"","Box2_image_path":"","Sec4_box1_image_path":"","Sec4_box2_image_path":"","Sec4_box3_image_path":"","Sec4_box4_image_path":"","Sec4_box5_image_path":"","Sec4_box6_image_path":"","Sec6_box0_image_path":"upload\/homepage\/1.png","Sec6_box1_image_path":"upload\/homepage\/2.png","Sec6_box2_image_path":"upload\/homepage\/3.png","Sec6_box3_image_path":"upload\/homepage\/4.png","Sec6_box4_image_path":"upload\/homepage\/5.png","Sec6_box5_image_path":"upload\/homepage\/6.png","Sec6_box6_image_path":"","Sec7_box1_image_path":"","Sec7_box2_image_path":"","Sec7_box3_image_path":"","Sec7_box4_image_path":"","Sec7_box5_image_path":"","Sec7_box6_image_path":"","Sec7_box7_image_path":"","Sec7_box8_image_path":""}',
            ],
            [
                'title' => 'Testimonials',
                'section' => 'Section 7',
                'content_value' => '{"name":"Testimonials","section_enabled":"active","Sec7_title":"What Our Customers Say About Us","Sec7_info":"We\u2019re proud of the impact our software has had on businesses just like yours. Hear directly from our customers about how our solutions have made a difference in their day-to-day operations","Sec7_box1_name":"Lenore Becker","Sec7_box1_tag":null,"Sec7_box1_Enabled":"active","Sec7_box1_review":"Aenean leo ligula, porttitor eu, consequat vitae, eleifend ac, enim. Vestibulum rutrum, mi nec elementum vehicula, eros quam gravida nisl, id fringilla neque ante vel mi. Quisque ut nisi. Nulla porta dolor. Aenean tellus metus, bibendum sed, posuere ac, mattis non, nunc.","Sec7_box2_name":"Damian Morales","Sec7_box2_tag":"New","Sec7_box2_Enabled":"active","Sec7_box2_review":"Aenean leo ligula, porttitor eu, consequat vitae, eleifend ac, enim. Vestibulum rutrum.","Sec7_box3_name":"Oleg Lucas","Sec7_box3_tag":null,"Sec7_box3_Enabled":"active","Sec7_box3_review":"Aenean leo ligula, porttitor eu, consequat vitae, eleifend ac, enim. Vestibulum rutrum, mi nec elementum vehicula, eros quam gravida nisl, id fringilla neque ante vel mi. Quisque ut nisi. Nulla porta dolor. Aenean tellus metus, bibendum sed, posuere ac, mattis non, nunc.","Sec7_box4_name":"Jerome Mccoy","Sec7_box4_tag":null,"Sec7_box4_Enabled":"active","Sec7_box4_review":"Aenean leo ligula, porttitor eu, consequat vitae, eleifend ac, enim. Vestibulum rutrum, mi nec elementum vehicula, eros quam gravida nisl, id fringilla neque ante vel mi. Quisque ut nisi. Nulla porta dolor. Aenean tellus metus, bibendum sed, posuere ac, mattis non, nunc.","Sec7_box5_name":"Rafael Carver","Sec7_box5_tag":null,"Sec7_box5_Enabled":"active","Sec7_box5_review":"Aenean leo ligula, porttitor eu, consequat vitae, eleifend.","Sec7_box6_name":"Edan Rodriguez","Sec7_box6_tag":null,"Sec7_box6_Enabled":"active","Sec7_box6_review":"Aenean leo ligula, porttitor eu, consequat vitae, eleifend ac, enim. Vestibulum rutrum, mi nec elementum vehicula, eros quam gravida nisl, id fringilla neque ante vel mi. Quisque ut nisi. Nulla porta dolor. Aenean tellus metus, bibendum sed, posuere ac, mattis non, nunc.","Sec7_box7_name":"Kalia Middleton","Sec7_box7_tag":null,"Sec7_box7_Enabled":"active","Sec7_box7_review":"Aenean leo ligula, porttitor eu, consequat vitae, eleifend ac, enim. Vestibulum rutrum, mi nec elementum.","Sec7_box8_name":"Zenaida Chandler","Sec7_box8_tag":null,"Sec7_box8_Enabled":"active","Sec7_box8_review":"Aenean leo ligula, porttitor eu, consequat vitae, eleifend ac, enim. Vestibulum rutrum, mi nec elementum vehicula, eros quam gravida nisl, id fringilla neque ante vel mi. Quisque ut nisi. Nulla porta dolor. Aenean tellus metus, bibendum sed, posuere ac, mattis non, nunc.","Sec7_box1_image":{},"Sec7_box2_image":{},"Sec7_box3_image":{},"Sec7_box4_image":{},"Sec7_box5_image":{},"Sec7_box6_image":{},"Sec7_box7_image":{},"Sec7_box8_image":{},"section_footer_image_path":"","section_main_image_path":"","box_image_1_path":"","box_image_2_path":"","box_image_3_path":"","Box1_image_path":"","Box2_image_path":"","Sec4_box1_image_path":"","Sec4_box2_image_path":"","Sec4_box3_image_path":"","Sec4_box4_image_path":"","Sec4_box5_image_path":"","Sec4_box6_image_path":"","Sec7_box1_image_path":"upload\/homepage\/review_1.png","Sec7_box2_image_path":"upload\/homepage\/review_2.png","Sec7_box3_image_path":"upload\/homepage\/review_3.png","Sec7_box4_image_path":"upload\/homepage\/review_4.png","Sec7_box5_image_path":"upload\/homepage\/review_5.png","Sec7_box6_image_path":"upload\/homepage\/review_6.png","Sec7_box7_image_path":"upload\/homepage\/review_7.png","Sec7_box8_image_path":"upload\/homepage\/review_8.png"}',
            ],
            [
                'title' => 'Choose US',
                'section' => 'Section 8',
                'content_value' => '{"name":"Choose US","section_enabled":"active","Sec8_title":"Reason to Choose US","Sec8_box1_info":"Proven Expertise","Sec8_box2_info":"Customizable Solutions","Sec8_box3_info":"Seamless Integration","Sec8_box4_info":"Exceptional Support","Sec8_box5_info":"Scalable and Future-Proof","Sec8_box6_info":"Security You Can Trust","Sec8_box7_info":"User-Friendly Interface","Sec8_box8_info":"Innovation at Its Core","section_footer_image_path":"","section_main_image_path":"","box_image_1_path":"","box_image_2_path":"","box_image_3_path":"","Box1_image_path":"","Box2_image_path":"","Sec4_box1_image_path":"","Sec4_box2_image_path":"","Sec4_box3_image_path":"","Sec4_box4_image_path":"","Sec4_box5_image_path":"","Sec4_box6_image_path":"","Sec7_box1_image_path":"","Sec7_box2_image_path":"","Sec7_box3_image_path":"","Sec7_box4_image_path":"","Sec7_box5_image_path":"","Sec7_box6_image_path":"","Sec7_box7_image_path":"","Sec7_box8_image_path":""}',
            ],
            [
                'title' => 'FAQ',
                'section' => 'Section 9',
                'content_value' => '{"name":"FAQ","section_enabled":"active","Sec9_title":"Frequently Asked Questions (FAQ)","Sec9_info":"Please refer the Frequently ask question for your quick help","section_footer_image_path":"","section_main_image_path":"","box_image_1_path":"","box_image_2_path":"","box_image_3_path":"","Box1_image_path":"","Box2_image_path":"","Sec4_box1_image_path":"","Sec4_box2_image_path":"","Sec4_box3_image_path":"","Sec4_box4_image_path":"","Sec4_box5_image_path":"","Sec4_box6_image_path":"","Sec7_box1_image_path":"","Sec7_box2_image_path":"","Sec7_box3_image_path":"","Sec7_box4_image_path":"","Sec7_box5_image_path":"","Sec7_box6_image_path":"","Sec7_box7_image_path":"","Sec7_box8_image_path":""}',
            ],
            [
                'title' => 'AboutUS - Footer',
                'section' => 'Section 10',
                'content_value' => '{"name":"AboutUS - Footer","section_enabled":"active","Sec10_title":"About Smart FSM","Sec10_info":"FSM systems facilitate better communication between the office and field staff, leading to improved productivity, customer satisfaction, and operational efficiency.","section_footer_image_path":"","section_main_image_path":"","box_image_1_path":"","box_image_2_path":"","box_image_3_path":"","Box1_image_path":"","Box2_image_path":"","Sec4_box1_image_path":"","Sec4_box2_image_path":"","Sec4_box3_image_path":"","Sec4_box4_image_path":"","Sec4_box5_image_path":"","Sec4_box6_image_path":"","Sec7_box1_image_path":"","Sec7_box2_image_path":"","Sec7_box3_image_path":"","Sec7_box4_image_path":"","Sec7_box5_image_path":"","Sec7_box6_image_path":"","Sec7_box7_image_path":"","Sec7_box8_image_path":""}',

            ],
        ];

        foreach ($retuen as $key => $value) {
            $HomePage = new HomePage();
            $HomePage->title = $value['title'];
            $HomePage->section = $value['section'];
            if (!empty($value['content_value'])) {
                $HomePage->content_value = $value['content_value'];
            }
            $HomePage->enabled = 1;
            $HomePage->parent_id = 1;
            $HomePage->save();
        }
        return '';
    }
}

if (!function_exists('CustomPage')) {
    function CustomPage()
    {
        $retuen = [
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy_policy',
                'content' => "<h3><strong>1. Information We Collect</strong></h3><p>We may collect the following types of information from you:</p><h4><strong>a. Personal Information</strong></h4><ul><li>Name, email address, phone number, and other contact details.</li><li>Payment information (if applicable).</li></ul><h4><strong>b. Non-Personal Information</strong></h4><ul><li>Browser type, operating system, and device information.</li><li>Usage data, including pages visited, time spent, and other analytical data.</li></ul><h4><strong>c. Information You Provide</strong></h4><ul><li>Information you voluntarily provide when contacting us, signing up, or completing forms.</li></ul><h4><strong>d. Cookies and Tracking Technologies</strong></h4><ul><li>We use cookies, web beacons, and other tracking tools to enhance your experience and analyze usage patterns.</li></ul><h3><strong>2. How We Use Your Information</strong></h3><p>We use the information collected for the following purposes:</p><ul><li>To provide, maintain, and improve our Services.</li><li>To process transactions and send you confirmations.</li><li>To communicate with you, including responding to inquiries or providing updates.</li><li>To personalize your experience and deliver tailored content.</li><li>To comply with legal obligations and protect against fraud or misuse.</li></ul><h3><strong>3. How We Share Your Information</strong></h3><p>We do not sell your personal information. However, we may share your information with:</p><ul><li><strong>Service Providers:</strong> Third-party vendors who assist in providing our Services.</li><li><strong>Legal Authorities:</strong> When required to comply with legal obligations or protect our rights.</li><li><strong>Business Transfers:</strong> In the event of a merger, acquisition, or sale of assets, your information may be transferred.</li></ul><h3><strong>4. Data Security</strong></h3><p>We implement appropriate technical and organizational measures to protect your data against unauthorized access, disclosure, alteration, or destruction. However, no method of transmission or storage is 100% secure, and we cannot guarantee absolute security.</p><h3><strong>5. Your Rights</strong></h3><p>You have the right to:</p><ul><li>Access, correct, or delete your personal data.</li><li>Opt-out of certain data processing activities, including marketing communications.</li><li>Withdraw consent where processing is based on consent.</li></ul><p>To exercise your rights, please contact us at [contact email].</p><h3><strong>6. Third-Party Links</strong></h3><p>Our Services may contain links to third-party websites. We are not responsible for the privacy practices or content of these websites. Please review their privacy policies before engaging with them.</p><h3><strong>7. Children's Privacy</strong></h3><p>Our Services are not intended for children under the age of [13/16], and we do not knowingly collect personal information from them. If we become aware that a child has provided us with personal data, we will take steps to delete it.</p><h3><strong>8. Changes to This Privacy Policy</strong></h3><p>We may update this Privacy Policy from time to time. Any changes will be posted on this page with a revised 'Last Updated' date. Your continued use of the Services after such changes constitutes your acceptance of the new terms.</p><h3>&nbsp;</h3>"
            ],
            [
                'title' => 'Terms & Conditions',
                'slug' => 'terms_conditions',
                'content' => "<h3><strong>1. Acceptance of Terms</strong></h3><p>By using our Services, you confirm that you are at least [18 years old or the legal age in your jurisdiction] and capable of entering into a binding agreement. If you are using our Services on behalf of an organization, you represent that you have the authority to bind that organization to these Terms.</p><h3><strong>2. Use of Services</strong></h3><p>You agree to use our Services only for lawful purposes and in accordance with these Terms. You must not:</p><ul><li>Violate any applicable laws or regulations.</li><li>Use our Services in a manner that could harm, disable, overburden, or impair them.</li><li>Attempt to gain unauthorized access to our systems or networks.</li><li>Transmit any harmful code, viruses, or malicious software.</li></ul><h3><strong>3. User Accounts</strong></h3><p>If you create an account with us, you are responsible for maintaining the confidentiality of your account credentials and for all activities that occur under your account. You agree to notify us immediately of any unauthorized use of your account or breach of security.</p><h3><strong>4. Intellectual Property</strong></h3><p>All content, trademarks, logos, and intellectual property associated with our Services are owned by [Your Company Name] or our licensors. You are granted a limited, non-exclusive, non-transferable license to access and use the Services for personal or authorized business purposes. Any unauthorized use, reproduction, or distribution is prohibited.</p><h3><strong>5. Payment and Billing</strong> (if applicable)</h3><p>If our Services involve payments:</p><ul><li>All fees are due at the time of purchase unless otherwise agreed.</li><li>We reserve the right to change pricing or introduce new fees with prior notice.</li><li>Refunds, if applicable, will be handled according to our [Refund Policy].</li></ul><h3><strong>6. Termination of Services</strong></h3><p>We reserve the right to suspend or terminate your access to our Services at our discretion, without prior notice, if:</p><ul><li>You breach these Terms.</li><li>We are required to do so by law.</li><li>Our Services are discontinued or altered.</li></ul><h3><strong>7. Limitation of Liability</strong></h3><p>To the fullest extent permitted by law:</p><ul><li>[Your Company Name] and its affiliates shall not be liable for any direct, indirect, incidental, or consequential damages resulting from your use of our Services.</li><li>Our liability is limited to the amount you paid, if any, for accessing our Services.</li></ul><h3><strong>8. Indemnification</strong></h3><p>You agree to indemnify and hold [Your Company Name], its affiliates, employees, and partners harmless from any claims, liabilities, damages, losses, or expenses arising from your use of the Services or violation of these Terms.</p><h3><strong>9. Modifications to Terms</strong></h3><p>We may update these Terms from time to time. Any changes will be effective immediately upon posting, and your continued use of the Services constitutes your acceptance of the revised Terms.</p>"
            ],
        ];
        foreach ($retuen as $key => $value) {
            $Page = new Page();
            $Page->title = $value['title'];
            $Page->slug = $value['slug'];
            $Page->content = $value['content'];
            $Page->enabled = 1;
            $Page->parent_id = 1;
            $Page->save();
        }


        $FAQ_retuen = [
            [
                'question' => 'What features does your software offer?',
                'description' => 'Our software provides a range of features including automation tools, real-time analytics, cloud-based access, secure data storage, seamless integrations, and customizable solutions tailored to your business needs.',
            ],
            [
                'question' => 'Is your software easy to use?',
                'description' => 'Yes! Our platform is designed to be user-friendly and intuitive, so your team can get started quickly without a steep learning curve.',
            ],
            [
                'question' => 'Can I integrate your software with my existing systems?',
                'description' => 'Absolutely! Our software is built to easily integrate with your current tools and systems, making the transition seamless and efficient.',
            ],
            [
                'question' => 'Is customer support available?',
                'description' => 'Yes! We offer 24/7 customer support. Our dedicated team is ready to assist you with any questions or issues you may have.',
            ],
            [
                'question' => 'Is my data secure with your software?',
                'description' => 'Yes. We use advanced encryption and data protection protocols to ensure your data is secure and private at all times.',
            ],
            [
                'question' => 'Can I customize the software to fit my business needs?',
                'description' => 'Yes! Our software is highly customizable to adapt to your unique workflows and requirements.',
            ],
            [
                'question' => 'What types of businesses can benefit from your software?',
                'description' => 'Our solutions are suitable for a wide range of industries, including retail, healthcare, finance, marketing, and more. We tailor our offerings to meet the specific needs of each business.',
            ],

            [
                'question' => 'Is there a free trial available?',
                'description' => 'Yes! We offer a free trial so you can explore the features and capabilities of our software before committing.',
            ],

            [
                'question' => 'Do I need technical expertise to use the software?',
                'description' => 'Not at all. Our software is designed for users of all skill levels. Plus, our support team is available to guide you through any setup or usage questions.',
            ],

            [
                'question' => 'How often is the software updated?',
                'description' => 'We regularly release updates to improve features, security, and overall performance, ensuring that you always have access to the latest technology.',
            ],
        ];
        foreach ($FAQ_retuen as $key => $FAQ_value) {
            $FAQs = new FAQ();
            $FAQs->question = $FAQ_value['question'];
            $FAQs->description = $FAQ_value['description'];
            $FAQs->enabled = 1;
            $FAQs->parent_id = 1;
            $FAQs->save();
        }
        return '';
    }
}
if (!function_exists('DefaultCustomPage')) {
    function DefaultCustomPage()
    {
        $return = Page::where('enabled', 1)->whereIn('id', [1, 2])->get();
        return $return;
    }
}

if (!function_exists('DefaultBankTransferPayment')) {
    function DefaultBankTransferPayment()
    {
        $bankArray = [
            'bank_transfer_payment' => 'on',
            'bank_name' => 'Bank of America',
            'bank_holder_name' => 'SmartWeb Infotech',
            'bank_account_number' => '4242 4242 4242 4242',
            'bank_ifsc_code' => 'BOA45678',
            'bank_other_details' => '',
        ];

        foreach ($bankArray as $key => $val) {
            \DB::insert(
                'insert into settings (`value`, `name`, `type`,`parent_id`) values (?, ?, ?,?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`) ',
                [
                    $val,
                    $key,
                    'payment',
                    1,
                ]
            );
        }

        return '';
    }
}

if (!function_exists('QrCode2FA')) {
    function QrCode2FA()
    {
        $user = Auth::user();

        $google2fa = new Google2FA();

        // generate a secret
        $secret = $google2fa->generateSecretKey();

        // generate the QR code, indicating the address
        // of the web application and the user name
        // or email in this case
        $company = env('APP_NAME');
        if ($user->type != 'super admin') {
            $company = isset(settings()['company_name']) && !empty(settings()['company_name']) ? settings()['company_name'] : $company;
        }

        $qr_code = $google2fa->getQRCodeInline(
            $company,
            $user->email,
            $secret
        );

        // store the current secret in the session
        // will be used when we enable 2FA (see below)
        session(["2fa_secret" => $secret]);

        return $qr_code;
    }
}

if (!function_exists('authPage')) {
    function authPage($id)
    {

        $templateData = [
            'title' => [
                "Secure Access, Seamless Experience.",
                "Your Trusted Gateway to Digital Security.",
                "Fast, Safe & Effortless Login."
            ],
            'description' => [
                "Securely access your account with ease. Whether you're logging in, signing up, or resetting your password, we ensure a seamless and protected experience. Your data, your security, our priority.",
                "Fast, secure, and hassle-free authentication. Sign in with confidence and experience a seamless way to access your account—because your security matters.",
                "A seamless and secure way to access your account. Whether you're logging in, signing up, or recovering your password, we ensure your data stays protected at every step."
            ],
        ];

        $authPage = new AuthPage();
        $authPage->title = json_encode($templateData['title']);
        $authPage->description = json_encode($templateData['description']);
        $authPage->section = 1;
        $authPage->image = 'upload/images/auth_page.svg';
        $authPage->parent_id = $id;
        $authPage->save();

        $createdTemplates[] = $authPage;

        return $createdTemplates;
    }
}
if (!function_exists('send_twilio_msg')) {
    function send_twilio_msg($to, $msg)
    {
        if (!empty($msg)) {
            $settings = settings();

            $sid = $settings['twilio_sid'];
            $token = $settings['twilio_token'];
            $from_number = $settings['twilio_from_number'];

            try {
                $client = new Client($sid, $token);
                $client->messages->create($to, [
                    'from' => $from_number,
                    'body' => $msg,
                ]);
            } catch (\Exception $e) {
                \Log::error('Twilio SMS send failed: ' . $e->getMessage());
            }
        }
    }
}
if (!function_exists('NewPermission')) {
    function NewPermission()
    {
        $owners = User::where('type', 'owner')->get();
        foreach ($owners as $key => $value) {
            Role::firstOrCreate([
                'name' => 'employee',
                'parent_id' => $value->id,
            ]);
        }
        $permissions = [
            ['name' => 'manage payment settings', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'payment accept reject', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'manage twilio settings', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'manage service & part', 'guard_name' => 'web', 'roles' => ['client']],
            ['name' => 'show service & part', 'guard_name' => 'web', 'roles' => ['client']],
            ['name' => 'manage asset', 'guard_name' => 'web', 'roles' => ['client', 'employee']],
            ['name' => 'show asset', 'guard_name' => 'web', 'roles' => ['client', 'employee']],
            ['name' => 'manage wo request', 'guard_name' => 'web', 'roles' => ['client']],
            ['name' => 'create wo request', 'guard_name' => 'web', 'roles' => ['client']],
            ['name' => 'show wo request', 'guard_name' => 'web', 'roles' => ['client']],
            ['name' => 'manage estimation', 'guard_name' => 'web', 'roles' => ['client']],
            ['name' => 'show estimation', 'guard_name' => 'web', 'roles' => ['client']],
            ['name' => 'manage work order', 'guard_name' => 'web', 'roles' => ['client', 'employee']],
            ['name' => 'show work order', 'guard_name' => 'web', 'roles' => ['client', 'employee']],
            ['name' => 'manage service appointment', 'guard_name' => 'web', 'roles' => ['client']],
            ['name' => 'manage invoice', 'guard_name' => 'web', 'roles' => ['client']],
            ['name' => 'show invoice', 'guard_name' => 'web', 'roles' => ['client']],
            ['name' => 'manage account settings', 'guard_name' => 'web', 'roles' => ['client', 'employee']],
            ['name' => 'manage password settings', 'guard_name' => 'web', 'roles' => ['client', 'employee']],
            ['name' => 'manage 2FA settings', 'guard_name' => 'web', 'roles' => ['client', 'employee']],
            ['name' => 'manage contact', 'guard_name' => 'web', 'roles' => ['employee']],
            ['name' => 'create contact', 'guard_name' => 'web', 'roles' => ['employee']],
            ['name' => 'edit contact', 'guard_name' => 'web', 'roles' => ['employee']],
            ['name' => 'delete contact', 'guard_name' => 'web', 'roles' => ['employee']],
            ['name' => 'manage note', 'guard_name' => 'web', 'roles' => ['employee']],
            ['name' => 'manage employee', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'create employee', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'edit employee', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'delete employee', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'show employee', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'manage attendance', 'guard_name' => 'web', 'roles' => ['owner', 'employee']],
            ['name' => 'create attendance', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'edit attendance', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'delete attendance', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'manage leave', 'guard_name' => 'web', 'roles' => ['owner', 'employee']],
            ['name' => 'create leave', 'guard_name' => 'web', 'roles' => ['owner', 'employee']],
            ['name' => 'edit leave', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'delete leave', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'worequest report', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'estimation report', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'workorder report', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'invoice report', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'leave report', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'attendance report', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'manage trip', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'create trip', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'edit trip', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'delete trip', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'change status wo task', 'guard_name' => 'web', 'roles' => ['owner', 'employee']],
            ['name' => 'manage n8n', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'create n8n', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'edit n8n', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'delete n8n', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'manage openai settings', 'guard_name' => 'web', 'roles' => ['super admin', 'owner']],
            ['name' => 'duplicate work order', 'guard_name' => 'web', 'roles' => ['owner']],

            // new add Permission

            ['name' => 'manage wo request kanban' , 'guard_name' => 'web' , 'roles' => ['owner']],
            ['name' => 'manage archive request', 'guard_name' => 'web' ,'roles' => ['owner']],
            ['name' => 'manage work order kanban', 'guard_name' => 'web' , 'roles' => ['owner']],
            ['name' => 'archive work order', 'guard_name' => 'web' , 'roles' => ['owner']],
            ['name' => 'archive wo request' ,'guard_name' => 'web' ,'roles' => ['owner']],
            ['name' => 'manage expense type' ,'guard_name' => 'web' ,'roles' => ['owner']],
            ['name' => 'manage expense' ,'guard_name' => 'web' ,'roles' => ['owner']],
            ['name' => 'create expense' , 'guard_name' => 'web' ,'roles' => ['owner']],
            ['name' => 'edit expense', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'delete expense', 'guard_name' => 'web' ,'roles' => ['owner']],
            ['name' => 'create expense type', 'guard_name' => 'web', 'roles' => ['owner']],
            ['name' => 'edit expense type', 'guard_name' => 'web' ,'roles' => ['owner']],
            ['name' => 'delete expense type', 'guard_name' => 'web', 'roles' => ['owner']],
        ];

        if (!empty($permissions)) {
            foreach ($permissions as $permData) {
                Permission::firstOrCreate([
                    'name' => $permData['name'],
                    'guard_name' => $permData['guard_name']
                ]);
            }

            $permissionsByRole = [];

            foreach ($permissions as $permData) {
                foreach ($permData['roles'] as $roleName) {
                    $permissionsByRole[$roleName][] = $permData['name'];
                }
            }

            foreach ($permissionsByRole as $roleName => $permNames) {
                $roles = Role::where('name', $roleName)->get();

                foreach ($roles as $role) {
                    $role->givePermissionTo($permNames);
                }
            }
        }

        $removePermissions = [
            ['name' => 'create note', 'guard_name' => 'web', 'roles' => ['manager', 'client']],
            ['name' => 'edit note', 'guard_name' => 'web', 'roles' => ['manager', 'client']],
            ['name' => 'delete note', 'guard_name' => 'web', 'roles' => ['manager', 'client']],
            ['name' => 'show note', 'guard_name' => 'web', 'roles' => ['manager', 'client']],
        ];

        foreach ($removePermissions as $permData) {
            $permission = Permission::where('name', $permData['name'])
                ->where('guard_name', $permData['guard_name'])
                ->first();

            if ($permission) {
                foreach ($permData['roles'] as $roleName) {
                    $roles = Role::where('name', $roleName)->get();
                    foreach ($roles as $role) {
                        $role->revokePermissionTo($permission);
                    }
                }
            }
        }

        defaultSMSTemplate();
        return true;
    }
}
if (!function_exists('taskStatus')) {
    function taskStatus($key, $wo)
    {

        $pipelines = WOServiceTask::where('status', $key)
            ->where('wo_id', $wo)
            ->get();

        return $pipelines;
    }
}



if (!function_exists('defaultAiTemplate')) {
    function defaultAiTemplate()
    {
        $aiTemplateData = [
            [
                'title' => 'contact_subject',
                'template_prompt' => 'Generate a short, professional contact subject for "##subject##" in a ##communication_style## style.',
                'content_type' => 'contact',
                'field' => [
                    [
                        'label' => 'Contact Subject',
                        'placeholder' => 'Enter contact subject',
                        'type' => 'text',
                        'name' => 'subject'
                    ],
                ]
            ],
            [
                'title' => 'contact_description',
                'template_prompt' => 'Write a concise, professional description for this contact: ##subject##. using the communication style: ##communication_style##.',
                'content_type' => 'contact',
                'field' => [
                    [
                        'label' => 'Contact Description',
                        'placeholder' => 'Enter contact description',
                        'type' => 'textarea',
                        'name' => 'subject'
                    ],
                ]
            ],
            [
                'title' => 'noticeboard_title',
                'template_prompt' => 'Generate a concise, professional noticeboard title for "##title##" in a ##communication_style## style.',
                'content_type' => 'noticeboard',
                'field' => [
                    [
                        'label' => 'Noticeboard Title',
                        'placeholder' => 'Enter noticeboard title',
                        'type' => 'text',
                        'name' => 'noticeboard_title'
                    ],
                ],
            ],
            [
                'title' => 'noticeboard_description',
                'template_prompt' => 'Generate a concise, professional noticeboard description for "##description##" in a ##communication_style## style.',
                'content_type' => 'noticeboard',
                'field' => [
                    [
                        'label' => 'Noticeboard Description',
                        'placeholder' => 'Enter noticeboard description',
                        'type' => 'textarea',
                        'name' => 'description'
                    ],
                ],
            ],
            [
                'title' => 'faq_question',
                'template_prompt' => 'Generate a clear, concise FAQ question for "##question##" in a ##communication_style## style.',
                'content_type' => 'faq',

                'field' => [
                    [
                        'label' => 'FAQ Question',
                        'placeholder' => 'Enter FAQ topic or rough question',
                        'type' => 'text',
                        'name' => 'question'
                    ],
                ],
            ],
            [
                'title' => 'faq_description',
                'template_prompt' => 'Generate a clear and helpful FAQ answer for "##description##" in a ##communication_style## style.',
                'content_type' => 'faq',
                'field' => [
                    [
                        'label' => 'FAQ Description',
                        'placeholder' => 'Enter FAQ description',
                        'type' => 'textarea',
                        'name' => 'description'
                    ],
                ],
            ],
            [
                'title' => 'page_name',
                'template_prompt' => 'Generate a clear, professional page name for "##name##" in a ##communication_style## style.',
                'content_type' => 'custom_page',
                'field' => [
                    [
                        'label' => 'Page Name',
                        'placeholder' => 'Enter page name or topic',
                        'type' => 'text',
                        'name' => 'name'
                    ],
                ],
            ],
            [
                'title' => 'page_content',
                'template_prompt' => 'Generate clear, engaging, and professional page content for "##content##" in a ##communication_style## style.',
                'content_type' => 'custom_page',
                'field' => [
                    [
                        'label' => 'Page Content',
                        'placeholder' => 'Enter page content',
                        'type' => 'textarea',
                        'name' => 'content'
                    ],
                ],
            ],
            [
                'title' => 'coupon_name',
                'template_prompt' => 'Generate a catchy, professional coupon name for "##coupon_name##" in a ##communication_style## style.',
                'content_type' => 'coupon',
                'field' => [

                    [
                        'label' => 'Coupon Name',
                        'placeholder' => 'Enter coupon name',
                        'type' => 'text',
                        'name' => 'coupon_name'
                    ],

                ],
            ],
            [
                'title' => 'coupon_code',
                'template_prompt' => 'Create a short, unique coupon code based on "##coupon_title##" using a ##communication_style## tone.',
                'content_type' => 'coupon',
                'field' => [
                    [
                        'label' => 'Coupon Title',
                        'placeholder' => 'e.g. Summer Sale, New User Discount',
                        'type' => 'text',
                        'name' => 'coupon_title'
                    ],
                ],
            ],
            [
                'title' => 'subscription_title',
                'template_prompt' => 'Generate a catchy subscription name for "##subscription_title##" in a ##communication_style## tone.',
                'content_type' => 'subscription',
                'field' => [
                    [
                        'label' => 'Subscription Title',
                        'placeholder' => 'Enter subscription title',
                        'type' => 'text',
                        'name' => 'subscription_title'
                    ],
                ],
            ],

            [
                'title' => 'email_subject',
                'template_prompt' => 'Generate a short, professional, and engaging email subject based on the following topic: ##email_subject## in a ##communication_style## style.',
                'content_type' => 'notification',
                'field' => [
                    [
                        'label' => 'Email Subject',
                        'placeholder' => 'Enter the email topic or idea',
                        'type' => 'text',
                        'name' => 'email_subject'
                    ],
                ]
            ],
            [
                'title' => 'email_template_content',
                'template_prompt' => 'Write a clear, professional, and engaging email content based on the topic: ##email_template_content## in a ##communication_style## style.',
                'content_type' => 'notification',
                'field' => [
                    [
                        'label' => 'Email Content',
                        'placeholder' => 'Enter the main email content or details',
                        'type' => 'textarea',
                        'name' => 'email_template_content'
                    ],
                ]
            ],
            [
                'title' => 'sms_content',
                'template_prompt' => 'Write a concise, clear, and engaging SMS message based on the following topic: ##sms_content## in a ##communication_style## style.',
                'content_type' => 'notification',
                'field' => [
                    [
                        'label' => 'SMS Content',
                        'placeholder' => 'Enter SMS message or key points',
                        'type' => 'textarea',
                        'name' => 'sms_content'
                    ],
                ]
            ],
            [
                'title' => 'service_title',
                'template_prompt' => 'Generate a short and professional service title based on the following details: ##service_title##. The title should be clear, descriptive, and between 4-8 words. It should represent a service offered to customers.',
                'content_type' => 'service',
                'field' => [
                    [
                        'label' => 'Service Title',
                        'placeholder' => 'Enter service type, repair name, maintenance task, or service details.',
                        'type' => 'text',
                        'name' => 'service_title'
                    ],
                ]
            ],
            [
                'title' => 'service_description',
                'template_prompt' => 'Write a clear and professional service description based on the following service details: ##service_description##. The description should explain what the service includes, its benefits, and what work will be performed. Keep it between 40-80 words.',
                'content_type' => 'service',
                'field' => [
                    [
                        'label' => 'Service Description',
                        'placeholder' => 'Enter service details, repair tasks, maintenance information, or work performed.',
                        'type' => 'text',
                        'name' => 'service_description'
                    ],
                ]
            ],
            [
                'title' => 'part_title',
                'template_prompt' => 'Generate a clear and professional product or spare part title based on the following details: ##part_title##. The title should be short (4-8 words) and suitable for inventory or product listings.',
                'content_type' => 'part',
                'field' => [
                    [
                        'label' => 'Part Title',
                        'placeholder' => 'Enter part name, product type, brand, model, or specifications.',
                        'type' => 'text',
                        'name' => 'part_title'
                    ],
                ]
            ],
            [
                'title' => 'part_description',
                'template_prompt' => 'Write a short and professional description for the following spare part or product: ##part_description##. The description should explain what the part is used for, its key features, and compatibility. Keep it between 30-70 words.',
                'content_type' => 'part',
                'field' => [
                    [
                        'label' => 'Part Description',
                        'placeholder' => 'Enter product details, features, compatibility, or usage.',
                        'type' => 'text',
                        'name' => 'part_description'
                    ],
                ]
            ],

            [
                'title' => 'asset_name',
                'template_prompt' => 'Generate a clear and professional asset name based on the following details: ##asset_name##. The name should be concise (3-6 words) and suitable for equipment, tools, vehicles, or inventory items.',
                'content_type' => 'asset',
                'field' => [
                    [
                        'label' => 'Asset Name',
                        'placeholder' => 'Enter asset type, brand, model, or equipment details.',
                        'type' => 'text',
                        'name' => 'asset_name'
                    ],
                ]
            ],
            [
                'title' => 'asset_description',
                'template_prompt' => 'Write a short and professional description for the following asset: ##asset_description##. The description should explain the purpose, usage, and key features of the asset in 30-60 words.',
                'content_type' => 'asset',
                'field' => [
                    [
                        'label' => 'Asset Description',
                        'placeholder' => 'Enter asset features, usage, condition, or specifications.',
                        'type' => 'text',
                        'name' => 'asset_description'
                    ],
                ]
            ],
            [
                'title' => 'request_detail',
                'template_prompt' => 'Generate a clear and professional service request description based on the following details: ##request_detail##. The description should explain the issue, service required, or problem reported.',
                'content_type' => 'request',
                'field' => [
                    [
                        'label' => 'Request Detail',
                        'placeholder' => 'Enter issue description, service needed, or problem reported.',
                        'type' => 'text',
                        'name' => 'request_detail'
                    ],
                ]
            ],
            [
                'title' => 'request_notes',
                'template_prompt' => 'Generate professional notes related to the following service request: ##request_notes##. Keep the notes clear, structured, and easy for technicians or staff to understand.',
                'content_type' => 'request',
                'field' => [
                    [
                        'label' => 'Request Notes',
                        'placeholder' => 'Enter additional notes, technician comments, or request instructions.',
                        'type' => 'text',
                        'name' => 'request_notes'
                    ],
                ]
            ],
            [
                'title' => 'estimate_title',
                'template_prompt' => 'Generate a short and professional estimate title based on the following details: ##estimate_title##. The title should clearly represent the service or repair estimate.',
                'content_type' => 'estimate',
                'field' => [
                    [
                        'label' => 'Estimate Title',
                        'placeholder' => 'Enter service name, repair type, or estimate subject.',
                        'type' => 'text',
                        'name' => 'estimate_title'
                    ],
                ]
            ],
            [
                'title' => 'estimate_notes',
                'template_prompt' => 'Generate professional estimate notes based on the following details: ##estimate_notes##. Include key service details, parts required, or special instructions.',
                'content_type' => 'estimate',
                'field' => [
                    [
                        'label' => 'Estimate Notes',
                        'placeholder' => 'Enter estimate explanation, work scope, or additional information.',
                        'type' => 'text',
                        'name' => 'estimate_notes'
                    ],
                ]
            ],
            [
                'title' => 'wo_detail',
                'template_prompt' => 'Generate a professional work order description based on the following details: ##wo_detail##. The description should clearly describe the work to be completed by the technician.',
                'content_type' => 'wo',
                'field' => [
                    [
                        'label' => 'Work Order Detail',
                        'placeholder' => 'Enter work tasks, repair details, or job instructions.',
                        'type' => 'text',
                        'name' => 'wo_detail'
                    ],
                ]
            ],
            [
                'title' => 'wo_notes',
                'template_prompt' => 'Generate clear work order notes based on the following information: ##wo_notes##. The notes should help technicians understand the job requirements and any special instructions.',
                'content_type' => 'wo',
                'field' => [
                    [
                        'label' => 'Work Order Notes',
                        'placeholder' => 'Enter technician notes, job updates, or instructions.',
                        'type' => 'text',
                        'name' => 'wo_notes'
                    ],
                ]
            ],
            [
                'title' => 'attendance_description',
                'template_prompt' => 'Generate a short and professional attendance description based on the following details: ##attendance_description##. The description should explain the attendance activity or work performed.',
                'content_type' => 'attendance',
                'field' => [
                    [
                        'label' => 'Attendance Description',
                        'placeholder' => 'Enter work performed, site visit details, or attendance activity.',
                        'type' => 'text',
                        'name' => 'attendance_description'
                    ],
                ]
            ],
            [
                'title' => 'leave_reason',
                'template_prompt' => 'Generate a professional leave reason based on the following details: ##leave_reason##. The reason should be clear, polite, and suitable for HR or management approval.',
                'content_type' => 'leave',
                'field' => [
                    [
                        'label' => 'Leave Reason',
                        'placeholder' => 'Enter reason for leave (personal, medical, vacation, etc.).',
                        'type' => 'text',
                        'name' => 'leave_reason'
                    ],
                ]
            ],
            [
                'title' => 'wo_type',
                'template_prompt' => 'Generate a clear and professional work order type based on the following description: ##wo_type##. The type should be short and suitable for categorizing work orders.',
                'content_type' => 'wo_type',
                'field' => [
                    [
                        'label' => 'WO Type',
                        'placeholder' => 'e.g. Installation, Repair, Maintenance, Inspection',
                        'type' => 'text',
                        'name' => 'wo_type'
                    ],
                ]
            ],
            [
                'title' => 'expense_title',
                'template_prompt' => 'Generate a short, clear, and professional expense title based on the following details: ##expense_details##. The title should be suitable for accounting or reporting purposes.',
                'content_type' => 'expense',
                'field' => [
                    [
                        'label' => 'Expense Details',
                        'placeholder' => 'Enter expense purpose, vendor name, date, department, or related notes.',
                        'type' => 'textarea',
                        'name' => 'expense_details'
                    ],
                ]
            ],
            [
                'title' => 'expense_note',
                'template_prompt' => 'Write a clear, professional, and concise expense note based on the following details: ##expense_details##. The note should explain the purpose of the expense, date (if mentioned), related department or vehicle (if applicable), and any important justification.',
                'content_type' => 'expense',
                'field' => [
                    [
                        'label' => 'Expense Details',
                        'placeholder' => 'Enter expense reason, vendor, date, vehicle/department, and any additional notes.',
                        'type' => 'textarea',
                        'name' => 'expense_details'
                    ],
                ]
            ],
            [
                'title' => 'expense_type',
                'template_prompt' => 'Based on the following expense details: ##expense_details##, suggest the most appropriate expense category from standard accounting types.',
                'content_type' => 'expense_type',
                'field' => [
                    [
                        'label' => 'Expense Details',
                        'placeholder' => '',
                        'type' => 'textarea',
                        'name' => 'expense_details'
                    ],
                ]
            ],

        ];
        $createdTemplates = [];

        foreach ($aiTemplateData as $value) {
            $exists = AiTemplate::where('title', $value['title'])->exists();

            if (!$exists) {
                $template = new AiTemplate();
                $template->title = $value['title'];
                $template->template_prompt = $value['template_prompt'];
                $template->content_type = $value['content_type'];
                $template->field = json_encode($value['field']);
                $template->parent_id = 1;
                $template->is_active = 1;
                $template->save();

                $createdTemplates[] = $template;
            }
        }

        return $createdTemplates;
    }
}



if (!function_exists('triggerN8n')) {
    function triggerN8n(string $module, array $payload): bool
    {

        $webhook = N8n::where([
            'module' => $module,
            'status' => 1,
            'parent_id' => parentId(),
        ])->first();

        if (empty($webhook)) {
            return false;
        }

        try {
            $method = strtolower($webhook->method);

            $response = Http::asJson()
                ->timeout(10)
                ->$method($webhook->url, $payload);

            if ($response->failed()) {
                Log::error('N8n webhook failed', [
                    'module' => $module,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::error('N8n webhook exception', [
                'module' => $module,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }
}


if (!function_exists('currentSubscription')) {
    function currentSubscription()
    {
        $ids = parentId();
        $authUser = User::find($ids);
        return [
            'subscription' => Subscription::find($authUser->subscription),
            'pricing_feature_settings' => getSettingsValByIdName(1, 'pricing_feature')
        ];
    }
}


if (!function_exists('sendWhatshappSms')) {
    function sendWhatshappSms($params)
    {
        try {
            $sid = getSettingsValByName('twilio_sid');
            $token = getSettingsValByName('twilio_token');
            $from = getSettingsValByName('twilio_whatsapp_number');

            $client = new Client($sid, $token);
            $message = $client->messages->create(
                'whatsapp:' . $params['to'],
                [
                    'from' => 'whatsapp:' . $from,
                    'body' => $params['body']
                ]
            );

            return ['status' => 'success'];
        } catch (\Exception $e) {
            \Log::error('WhatsApp Error: ' . $e->getMessage());
            return ['status' => 'error'];
        }
    }
}
