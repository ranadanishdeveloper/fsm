<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Leave;
use App\Models\Notification;
use App\Models\Trip;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class EmployeeController extends Controller
{
    public function index()
    {
        if (\Auth::user()->can('manage employee')) {
            $employees = User::where('parent_id', parentId())->where('type', 'employee')->orderBy('id', 'DESC')->get();
            return view('employee.index', compact('employees'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function create()
    {
        if (\Auth::user()->can('create employee')) {


            return view('employee.create');
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function store(Request $request)
    {
        if (\Auth::user()->can('create employee')) {

            $validator = \Validator::make(
                $request->all(),
                [
                    'name' => 'required',
                    'email' => 'required|email|unique:users',
                    'password' => 'required|min:6',
                    'address' => 'required',
                    'city' => 'required',
                    'state' => 'required',
                    'country' => 'required',
                    'zip_code' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            // $ids = parentId();
            // $authUser = \App\Models\User::find($ids);
            // $totalClient = $authUser->totalClient();
            // $subscription = Subscription::find($authUser->subscription);
            // if ($totalClient >= $subscription->client_limit && $subscription->client_limit != 0) {
            //     return redirect()->back()->with('error', __('Your client limit is over, please upgrade your subscription.'));
            // }
            // dd($request->all());


            $userRole = Role::where('parent_id', parentId())->where('name', 'employee')->first();
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone_number = $request->phone_number;
            $user->password = !empty($request->password) ? \Hash::make($request->password) : \Hash::make(123456);
            $user->type = $userRole->name;
            $user->email_verified_at = now();
            $user->profile = 'avatar.png';
            $user->lang = 'english';
            $user->parent_id = parentId();
            $user->save();
            $user->assignRole($userRole);

            if (!empty($user)) {
                $employee = new Employee();
                $employee->employee_id = $this->employeeNumber();
                $employee->user_id = $user->id;
                $employee->address = $request->address;
                $employee->city = $request->city;
                $employee->state = $request->state;
                $employee->country = $request->country;
                $employee->zip_code = $request->zip_code;
                $employee->parent_id = parentId();
                $employee->save();
            }

            $module = 'client_create';
            $notification = Notification::where('parent_id', parentId())->where('module', $module)->first();
            $notification->password = $request->password;
            $setting = settings();
            $errorMessage = '';

            if (!empty($notification)) {
                $notificationResponse = MessageReplace($notification, $user->id);

                $data['subject'] = $notificationResponse['subject'];
                $data['message'] = $notificationResponse['message'];
                $data['password'] = $request->password;
                $data['module'] = $module;
                $data['logo'] = $setting['company_logo'];
                $to = $request->email;

                if ($notification->enabled_email == 1) {
                    $response = commonEmailSend($to, $data);

                    if ($response['status'] == 'error') {
                        $errorMessage = $response['message'];
                    }
                }
                if ($notification->enabled_sms == 1) {
                    $twilio_sid = getSettingsValByName('twilio_sid');
                    if (!empty($twilio_sid)) {
                        send_twilio_msg($request->phone_number, $notificationResponse['sms_message']);
                    }
                }
                if ($notification->enabled_whatsapp == 1 && !empty($request->phone_number)) {
                    sendWhatshappSms([
                        'to' => $request->phone_number,
                        'body' => $notificationResponse['sms_message']
                    ]);
                }
            }

            return redirect()->route('employee.index')->with('success', __('Employee successfully created.' . '</br>' . $errorMessage));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function show($ids)
    {
        if (\Auth::user()->can('show employee')) {
            $employee = User::with('employees')->findOrFail(decrypt($ids));
            $attendances = Attendance::where('employee_id', $employee->id)->get();
            $leaves       = Leave::where('employee_id', $employee->id)->get();
            $workorders   = WorkOrder::where('assign', $employee->id)->with(['assets', 'types'])->get();
            $trips = Trip::where('user_id',$employee->id)->with(['users'])->get();
            return view('employee.show', compact('employee', 'attendances', 'leaves', 'workorders','trips'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function edit($id)
    {
        if (\Auth::user()->can('edit employee')) {
            $user = User::find(decrypt($id));
            return view('employee.edit', compact('user'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }


    public function update(Request $request, $id)
    {
        if (\Auth::user()->can('edit employee')) {
            $id = decrypt($id);
            $validator = \Validator::make(
                $request->all(),
                [
                    'name' => 'required',
                    'email' => 'required|email|unique:users,email,' . $id,
                    'address' => 'required',
                    'city' => 'required',
                    'state' => 'required',
                    'country' => 'required',
                    'zip_code' => 'required',

                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            $user = User::find($id);
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone_number = $request->phone_number;
            $user->save();
            if (!empty($user)) {
                $employee = Employee::where('user_id', $user->id)->first();
                $employee->address = $request->address;
                $employee->city = $request->city;
                $employee->state = $request->state;
                $employee->country = $request->country;
                $employee->zip_code = $request->zip_code;
                $employee->save();
            }
            return redirect()->route('employee.index')->with('success', __('Employee successfully updated.'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function destroy($id)
    {
        if (\Auth::user()->can('delete employee')) {
            $id = decrypt($id);
            $user = User::find($id);
            $user->delete();
            Employee::where('user_id', $id)->delete();
            return redirect()->route('employee.index')->with('success', __('Employee successfully deleted.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function employeeNumber()
    {
        $lastEmployee = Employee::where('parent_id', parentId())->latest()->first();
        if ($lastEmployee == null) {
            return 1;
        } else {
            return $lastEmployee->employee_id + 1;
        }
    }
}
