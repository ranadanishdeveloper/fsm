<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Notification;
use App\Models\User;
use App\Models\WORequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WORequestController extends Controller
{
    public function index()
    {
        if (\Auth::user()->can('manage wo request')) {
            if (\Auth::user()->type == 'client') {
                $woRequests = WORequest::where('parent_id', parentId())->where('client', \Auth::user()->id)->where('archive', 0)->orderBy('id', 'DESC')->get();
            } elseif (\Auth::user()->type == 'employee') {
                $woRequests = WORequest::where('parent_id', parentId())->where('assign', \Auth::user()->id)->where('archive', 0)->orderBy('id', 'DESC')->get();
            } else {
                $woRequests = WORequest::where('parent_id', parentId())->where('archive', 0)->orderBy('id', 'DESC')->get();
            }
            return view('wo_request.index', compact('woRequests'));
        }
        return redirect()->back()->with('error', __('Permission Denied.'));
    }

    public function create()
    {
        $clients = User::where('parent_id', parentId())->where('type', 'client')->get()->pluck('name', 'id');
        $clients->prepend(__('Select Client'), '');

        $users = User::where('parent_id', parentId())->where('type', 'employee')->get()->pluck('name', 'id');
        $users->prepend(__('Select User'), '');

        $assets = Asset::where('parent_id', parentId())->get()->pluck('name', 'id');
        $assets->prepend(__('Select Asset'), '');

        $priority = WORequest::priority();
        $status = WORequest::status();
        $time = WORequest::ime();
        return view('wo_request.create', compact('users', 'assets', 'clients', 'priority', 'status', 'time'));
    }

    public function store(Request $request)
    {
        if (\Auth::user()->can('create wo request')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'request_detail' => 'required',
                    'client' => 'required',
                    'asset' => 'required',
                    'priority' => 'required',
                    'due_date' => 'required',
                    // 'assign' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            $wORequest = new WORequest();
            $wORequest->request_detail = $request->request_detail;
            $wORequest->client = $request->client;
            $wORequest->asset = $request->asset;
            $wORequest->priority = $request->priority;
            $wORequest->due_date = $request->due_date;
            $wORequest->status = $request->status;
            $wORequest->assign = !empty($request->assign) ? $request->assign : 0;
            $wORequest->notes = !empty($request->notes) ? $request->notes : null;
            $wORequest->preferred_date = !empty($request->preferred_date) ? $request->preferred_date : null;
            $wORequest->preferred_time = !empty($request->preferred_time) ? $request->preferred_time : null;
            $wORequest->preferred_note = !empty($request->preferred_note) ? $request->preferred_note : null;
            $wORequest->parent_id = parentId();
            $wORequest->save();

            $setting = settings();
            triggerN8n('wo_request_create', [

                'request_detail' => $wORequest->request_detail,
                'client' => $wORequest->clients->name,
                'due_date' => $wORequest->due_date,

                'company_name' => $setting['company_name'],
                'company_email' => $setting['company_email'],
                'company_phone' => $setting['company_phone'],
            ]);

            $module = 'wo_request_create';
            $notification = Notification::where('parent_id', parentId())->where('module', $module)->first();
            $errorMessage = '';

            if (!empty($notification)) {
                $notificationResponse = MessageReplace($notification, $wORequest->id);


                $data['subject'] = $notificationResponse['subject'];
                $data['message'] = $notificationResponse['message'];
                $data['module'] = $module;
                $data['logo'] = $setting['company_logo'];
                $to = $wORequest->clients->email;

                if ($notification->enabled_email == 1) {
                    $response = commonEmailSend($to, $data);

                    if ($response['status'] == 'error') {
                        $errorMessage = $response['message'];
                    }
                }

                if ($notification->enabled_sms == 1) {
                    $twilio_sid = getSettingsValByName('twilio_sid');
                    if (!empty($twilio_sid)) {
                        send_twilio_msg($wORequest->clients->phone_number, $notificationResponse['sms_message']);
                    }
                }

                if ($notification->enabled_whatsapp == 1 && !empty($wORequest->clients->phone_number)) {
                    sendWhatshappSms([
                        'to' => $wORequest->clients->phone_number,
                        'body' => $notificationResponse['sms_message']
                    ]);
                }
            }


            triggerN8n('wo_request_assign', [
                'request_detail' => $wORequest->request_detail,
                'client' => $wORequest->clients->name,
                'due_date' => $wORequest->due_date,

                'company_name' => $setting['company_name'],
                'company_email' => $setting['company_email'],
                'company_phone' => $setting['company_phone'],
            ]);

            $module = 'wo_request_assign';
            $notification = Notification::where('parent_id', parentId())->where('module', $module)->first();
            $errorMessage = '';

            if (!empty($notification)) {
                $notificationResponse = MessageReplace($notification, $wORequest->id);

                $data['subject'] = $notificationResponse['subject'];
                $data['message'] = $notificationResponse['message'];
                $data['module'] = $module;
                $data['logo'] = $setting['company_logo'];
                $to = $wORequest->assigned->email;

                if ($notification->enabled_email == 1) {
                    $response = commonEmailSend($to, $data);

                    if ($response['status'] == 'error') {
                        $errorMessage = $response['message'];
                    }
                }

                if ($notification->enabled_sms == 1) {
                    $twilio_sid = getSettingsValByName('twilio_sid');
                    if (!empty($twilio_sid)) {
                        send_twilio_msg($wORequest->assigned->phone_number, $notificationResponse['sms_message']);
                    }
                }

                if ($notification->enabled_whatsapp == 1 && !empty($wORequest->assigned->phone_number)) {
                    sendWhatshappSms([
                        'to' => $wORequest->assigned->phone_number,
                        'body' => $notificationResponse['sms_message']
                    ]);
                }
            }

            return redirect()->route('wo-request.index')->with('success', __('WO Request successfully created.') . '</br>' . $errorMessage);
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function show($id)
    {
        $wORequest = WORequest::find(decrypt($id));
        return view('wo_request.show', compact('wORequest'));
    }

    public function edit($id)
    {
        $wORequest = WORequest::find(decrypt($id));

        $clients = User::where('parent_id', parentId())->where('type', 'client')->get()->pluck('name', 'id');
        $clients->prepend(__('Select Client'), '');

        $users = User::where('parent_id', parentId())->where('type', 'employee')->get()->pluck('name', 'id');
        $users->prepend(__('Select User'), '');

        $assets = Asset::where('parent_id', parentId())->get()->pluck('name', 'id');
        $assets->prepend(__('Select Asset'), '');

        $priority = WORequest::priority();
        $status = WORequest::status();
        $time = WORequest::ime();

        return view('wo_request.edit', compact('users', 'assets', 'wORequest', 'clients', 'priority', 'status', 'time'));
    }


    public function update(Request $request, $id)
    {
        if (\Auth::user()->can('edit wo request')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'request_detail' => 'required',
                    'client' => 'required',
                    'asset' => 'required',
                    'priority' => 'required',
                    'due_date' => 'required',
                    'assign' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            $wORequest = WORequest::find(decrypt($id));
            $wORequest->request_detail = $request->request_detail;
            $wORequest->client = $request->client;
            $wORequest->asset = $request->asset;
            $wORequest->priority = $request->priority;
            $wORequest->due_date = $request->due_date;
            $wORequest->status = $request->status;
            $wORequest->assign = $request->assign;
            $wORequest->notes = !empty($request->notes) ? $request->notes : null;
            $wORequest->preferred_date = !empty($request->preferred_date) ? $request->preferred_date : null;
            $wORequest->preferred_time = !empty($request->preferred_time) ? $request->preferred_time : null;
            $wORequest->preferred_note = !empty($request->preferred_note) ? $request->preferred_note : null;
            $wORequest->save();

            return redirect()->route('wo-request.index')->with('success', __('WO Request successfully updated.'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function destroy($id)
    {
        if (\Auth::user()->can('delete wo request')) {
            $wORequest = WORequest::find(decrypt($id));
            $wORequest->delete();
            return redirect()->route('wo-request.index')->with('success', __('WO Request successfully deleted.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function arachiveMenu(Request $request)
    {
        if (\Auth::user()->can('manage archive request')) {
            $woRequests = WORequest::where('parent_id', parentId())
                ->where('archive', 1)
                ->orderBy('id', 'DESC')
                ->get();
            return view('wo_request.arachive-file', compact('woRequests'));
        }
        return redirect()->back()->with('error', __('Permission Denied.'));
    }

    public function archive(Request $request, $id)
    {
        if (\Auth::user()->can('archive wo request')) {
            $woRequest = WORequest::find(decrypt($id));
            if (!empty($woRequest)) {
                $woRequest->update(['archive' => 1]);
                return redirect()->back()->with('success', __('WO Request successfully archived!'));
            }
            return redirect()->back()->with('error', __('WO Request not found.'));
        }
        return redirect()->back()->with('error', __('Permission Denied.'));
    }

    public function unarchive(Request $request, $id)
    {
        if (\Auth::user()->can('archive wo request')) {
            $woRequest = WORequest::find(decrypt($id));
            if (!empty($woRequest)) {
                $woRequest->update(['archive' => 0]);
                return redirect()->back()->with('success', __('WO Request successfully unarchived!'));
            }
            return redirect()->back()->with('error', __('WO Request not found.'));
        }
        return redirect()->back()->with('error', __('Permission Denied.'));
    }

    public function woRequestKanban()
    {
        $stages = collect();
        foreach (WORequest::status() as $key => $label) {
            $stage = new \stdClass();
            $stage->id = $key;
            $stage->title = $label;
            $stage->requests = WORequest::where('parent_id', parentId())->where('status', $key)->where('archive', 0)->with(['clients', 'assets', 'assigned'])->get();
            $stages->push($stage);
        }
        return view('wo_request.kanban', compact('stages'));
    }

    public function changeStatus(Request $request)
    {
        $woRequest = WORequest::where('archive', 0)->findOrFail($request->applicantId);
        $woRequest->status = $request->stageId;
        $woRequest->save();
        return response()->json([
            'success' => true,
        ]);
    }

    public function getClientAssets($client_id)
    {
        $assets = Asset::where('client_id', $client_id)->select('id', 'name')->get();
        return response()->json($assets);
    }
}
