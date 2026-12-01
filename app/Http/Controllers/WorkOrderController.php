<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Attendance;
use App\Models\Notification;
use App\Models\ServicePart;
use App\Models\ServiceTask;
use App\Models\Trip;
use App\Models\User;
use App\Models\WORequest;
use App\Models\WorkOrder;
use App\Models\WOServiceAppointment;
use App\Models\WOServicePart;
use App\Models\WOServiceTask;
use App\Models\WOType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class WorkOrderController extends Controller
{


    public function index()
    {
        if (\Auth::user()->can('manage work order')) {
            if (\Auth::user()->type == 'client') {
                $workorders = WorkOrder::where('parent_id', parentId())->where('client', \Auth::user()->id)->where('archive', 0)->orderBy('id', 'DESC')->get();
            } elseif (\Auth::user()->type == 'employee') {
                $workorders = WorkOrder::where('parent_id', parentId())->where('assign', \Auth::user()->id)->where('archive', 0)->orderBy('id', 'DESC')->get();
            } else {
                $workorders = WorkOrder::where('parent_id', parentId())->where('archive', 0)->orderBy('id', 'DESC')->get();
            }
            return view('workorder.index', compact('workorders'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }


    public function create()
    {
        if (\Auth::user()->can('create work order')) {
            $woTypes = WOType::where('parent_id', parentId())->get()->pluck('type', 'id');
            $woTypes->prepend(__('Select Type'), '');

            $clients = User::where('parent_id', parentId())->where('type', 'client')->get()->pluck('name', 'id');
            $clients->prepend(__('Select Client'), '');

            $users = User::where('parent_id', parentId())->where('type', '!=', 'client')->get()->pluck('name', 'id');
            $users->prepend(__('Select User'), '');

            $assets = Asset::where('parent_id', parentId())->get()->pluck('name', 'id');
            $assets->prepend(__('Select Asset'), '');

            $priority = WORequest::priority();
            $status = WORequest::status();
            $workOrderNumber = $this->workOrderNumber();

            $services = ServicePart::where('parent_id', parentId())->where('type', 'service')->get()->pluck('title', 'id');
            $services->prepend(__('Select Service'), '');

            $parts = ServicePart::where('parent_id', parentId())->where('type', 'part')->get()->pluck('title', 'id');
            $parts->prepend(__('Select Part'), '');
            $time = WORequest::ime();
            return view('workorder.create', compact('users', 'assets', 'clients', 'priority', 'status', 'woTypes', 'workOrderNumber', 'services', 'parts', 'time'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }


    public function store(Request $request)
    {
        if (\Auth::user()->can('create work order')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'wo_detail' => 'required',
                    'type' => 'required',
                    'client' => 'required',
                    'asset' => 'required',
                    'priority' => 'required',
                    'due_date' => 'required',
                    'assign' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first())->withInput();
            }

            $workOrder = new WorkOrder();
            $workOrder->wo_id = $request->wo_id;
            $workOrder->wo_detail = $request->wo_detail;
            $workOrder->type = $request->type;
            $workOrder->client = $request->client;
            $workOrder->asset = $request->asset;
            $workOrder->priority = $request->priority;
            $workOrder->due_date = $request->due_date;
            $workOrder->status = 'pending';
            $workOrder->assign = $request->assign;
            $workOrder->notes = !empty($request->notes) ? $request->notes : null;
            $workOrder->preferred_date = !empty($request->preferred_date) ? $request->preferred_date : null;
            $workOrder->preferred_time = !empty($request->preferred_time) ? $request->preferred_time : null;
            $workOrder->preferred_note = !empty($request->preferred_note) ? $request->preferred_note : null;
            $workOrder->parent_id = parentId();
            $workOrder->save();

            $services = $request->services ?? [];
            $parts    = $request->parts ?? [];

            $servicePartIds = collect($services)->pluck('service_part_id')
                ->merge(collect($parts)->pluck('service_part_id'))
                ->unique()
                ->toArray();

            $serviceParts = ServicePart::with('serviceTasks')
                ->whereIn('id', $servicePartIds)
                ->get()
                ->keyBy('id');


            foreach ($services as $service) {

                $servicePart = $serviceParts[$service['service_part_id']] ?? null;
                if (!$servicePart) {
                    continue;
                }

                $woService = WOServicePart::create([
                    'wo_id'           => $workOrder->id,
                    'service_part_id' => $service['service_part_id'],
                    'quantity'        => $service['quantity'] ?? 0,
                    'amount'          => $service['amount'] ?? 0,
                    'description'     => $service['description'] ?? null,
                    'type'            => 'service',
                ]);

                foreach ($servicePart->serviceTasks as $task) {

                    WOServiceTask::create([
                        'wo_id'           => $workOrder->id,
                        'service_part_id' => $task->service_id,
                        'service_task'    => $task->task,
                        'duration'        => $task->duration,
                        'description'     => $task->description,
                        'status'          => 'pending',
                    ]);
                }
            }

            foreach ($parts as $part) {

                WOServicePart::create([
                    'wo_id'           => $workOrder->id,
                    'service_part_id' => $part['service_part_id'],
                    'quantity'        => $part['quantity'] ?? 0,
                    'amount'          => $part['amount'] ?? 0,
                    'description'     => $part['description'] ?? null,
                    'type'            => 'part',
                ]);
            }


            $serviceDetails = '';
            foreach ($services as $service) {

                $servicePart = $serviceParts[$service['service_part_id']] ?? null;
                if (!$servicePart) {
                    continue;
                }

                $serviceDetails .= "Service Name: {$servicePart->title}, "
                    . "Quantity: {$service['quantity']}, "
                    . "Amount: {$service['amount']} <br>";
            }


            $partsDetails = '';
            foreach ($parts as $part) {

                $partItem = $serviceParts[$part['service_part_id']] ?? null;
                if (!$partItem) {
                    continue;
                }

                $partsDetails .= "Part Name: {$partItem->title}, "
                    . "Quantity: {$part['quantity']}, "
                    . "Amount: {$part['amount']} <br>";
            }
            $setting = settings();
            triggerN8n('work_order_create', [
                'request_detail' => $workOrder->wo_detail,
                'client' => $workOrder->clients->name,
                'type' => $workOrder->types->type,
                'due_date' => $workOrder->due_date,
                'company_name' => $setting['company_name'],
                'company_email' => $setting['company_email'],
                'company_phone' => $setting['company_phone'],
            ]);
            $module = 'work_order_create';
            $notification = Notification::where('parent_id', parentId())->where('module', $module)->first();
            $notification->serviceDetail = $serviceDetails;
            $notification->partsDetail = $partsDetails;
            $errorMessage = '';
            if (!empty($notification)) {
                $notificationResponse = MessageReplace($notification, $workOrder->id);
                $data['subject'] = $notificationResponse['subject'];
                $data['message'] = $notificationResponse['message'];
                $data['module'] = $module;
                $data['logo'] = $setting['company_logo'];
                $to = $workOrder->clients->email;

                if ($notification->enabled_email == 1) {
                    $response = commonEmailSend($to, $data);

                    if ($response['status'] == 'error') {
                        $errorMessage = $response['message'];
                    }
                }

                if ($notification->enabled_sms == 1) {
                    $twilio_sid = getSettingsValByName('twilio_sid');
                    if (!empty($twilio_sid)) {
                        send_twilio_msg($workOrder->clients->phone_number, $notificationResponse['sms_message']);
                    }
                }

                if ($notification->enabled_whatsapp == 1 && !empty($workOrder->clients->phone_number)) {
                    sendWhatshappSms([
                        'to' => $workOrder->clients->phone_number,
                        'body' => $notificationResponse['sms_message']
                    ]);
                }
            }

            triggerN8n('work_order_assign', [
                'request_detail' => $workOrder->wo_detail,
                'client' => $workOrder->clients->name,
                'type' => $workOrder->types->type,
                'due_date' => $workOrder->due_date,
                'company_name' => $setting['company_name'],
                'company_email' => $setting['company_email'],
                'company_phone' => $setting['company_phone'],
            ]);

            $module = 'work_order_assign';
            $notification = Notification::where('parent_id', parentId())->where('module', $module)->first();
            $notification->serviceDetail = $serviceDetails;
            $notification->partsDetail = $partsDetails;
            $errorMessage = '';
            if (!empty($notification)) {
                $notificationResponse = MessageReplace($notification, $workOrder->id);
                $data['subject'] = $notificationResponse['subject'];
                $data['message'] = $notificationResponse['message'];
                $data['module'] = $module;
                $data['logo'] = $setting['company_logo'];
                $to = $workOrder->assigned->email;

                if ($notification->enabled_email == 1) {
                    $response = commonEmailSend($to, $data);

                    if ($response['status'] == 'error') {
                        $errorMessage = $response['message'];
                    }
                }

                if ($notification->enabled_sms == 1) {
                    $twilio_sid = getSettingsValByName('twilio_sid');
                    if (!empty($twilio_sid)) {
                        send_twilio_msg($workOrder->assigned->phone_number, $notificationResponse['sms_message']);
                    }
                }

                if ($notification->enabled_whatsapp == 1 && !empty($workOrder->assigned->phone_number)) {
                    sendWhatshappSms([
                        'to' => $workOrder->assigned->phone_number,
                        'body' => $notificationResponse['sms_message']
                    ]);
                }
            }

            return redirect()->route('workorder.index')->with('success', __('Work Order successfully created.') . '</>' . $errorMessage);
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }


    public function show($id)
    {
        if (\Auth::user()->can('show work order')) {
            $id = Crypt::decrypt($id);
            $workorder = WorkOrder::find($id);
            $status = WorkOrder::status();
            $trips = Trip::where('parent_id', parentId())->where('workorder_id', $id)->get();
            $attendances = Attendance::where('parent_id', parentId())->where('workorder_id', $id)->get();

            $user = User::find(auth()->user()->id);
            $profile = asset(Storage::url('upload/profile'));
            $stages = WOServiceTask::status();

            return view('workorder.show', compact('workorder', 'status', 'trips', 'attendances', 'user', 'profile', 'stages'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied!'));
        }
    }

    public function updateOrder(Request $request)
    {
        $applicantId   = $request->input('applicantId');
        $stageId       = $request->input('stageId');

        $task = WOServiceTask::find($applicantId);
        if ($task) {
            $task->status = $stageId;
            $task->save();
        }
        return response()->json(['status' => 'success']);
    }



    public function edit($id)
    {
        if (\Auth::user()->can('create work order')) {

            $id = decrypt($id);
            $workOrder = WorkOrder::find($id);
            $woTypes = WOType::where('parent_id', parentId())->get()->pluck('type', 'id');
            $woTypes->prepend(__('Select Type'), '');

            $clients = User::where('parent_id', parentId())->where('type', 'client')->get()->pluck('name', 'id');
            $clients->prepend(__('Select Client'), '');

            $users = User::where('parent_id', parentId())->where('type', '!=', 'client')->get()->pluck('name', 'id');
            $users->prepend(__('Select User'), '');

            $assets = Asset::where('parent_id', parentId())->get()->pluck('name', 'id');
            $assets->prepend(__('Select Asset'), '');

            $priority = WORequest::priority();
            $status = WORequest::status();
            $workOrderNumber = $this->workOrderNumber();

            $services = ServicePart::where('parent_id', parentId())->where('type', 'service')->get()->pluck('title', 'id');
            $services->prepend(__('Select Service'), '');

            $parts = ServicePart::where('parent_id', parentId())->where('type', 'part')->get()->pluck('title', 'id');
            $parts->prepend(__('Select Part'), '');
            $time = WORequest::ime();

            $workOrderServiceData = $workOrder->services;

            $workOrderServices = [];
            foreach ($workOrderServiceData as $workOrderService) {
                $workorderService['id'] = $workOrderService->id;
                $workorderService['wo_id'] = $workOrderService->wo_id;
                $workorderService['service_part_id'] = $workOrderService->service_part_id;
                $workorderService['quantity'] = $workOrderService->quantity;
                $workorderService['amount'] = $workOrderService->amount;
                $workorderService['unit'] = !empty($workOrderService->serviceParts) ? $workOrderService->serviceParts->unit : '';
                $workOrderServices[] = $workorderService;
            }

            $workOrderPartData = $workOrder->parts;
            $workOrderParts = [];
            foreach ($workOrderPartData as $workOrderPart) {
                $workorderPart['id'] = $workOrderPart->id;
                $workorderPart['wo_id'] = $workOrderPart->wo_id;
                $workorderPart['service_part_id'] = $workOrderPart->service_part_id;
                $workorderPart['quantity'] = $workOrderPart->quantity;
                $workorderPart['amount'] = $workOrderPart->amount;
                $workorderPart['unit'] = !empty($workOrderPart->serviceParts) ? $workOrderPart->serviceParts->unit : '';
                $workOrderParts[] = $workorderPart;
            }

            return view('workorder.edit', compact('users', 'assets', 'clients', 'priority', 'status', 'woTypes', 'workOrderNumber', 'services', 'parts', 'time', 'workOrder', 'workOrderServices', 'workOrderParts'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }


    public function update(Request $request, $id)
    {
        if (\Auth::user()->can('edit work order')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'wo_detail' => 'required',
                    'type' => 'required',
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

            $id = decrypt($id);
            $workOrder = WorkOrder::find($id);

            $workOrder->wo_id = $request->wo_id;
            $workOrder->wo_detail = $request->wo_detail;
            $workOrder->type = $request->type;
            $workOrder->client = $request->client;
            $workOrder->asset = $request->asset;
            $workOrder->priority = $request->priority;
            $workOrder->due_date = $request->due_date;
            $workOrder->assign = $request->assign;
            $workOrder->notes = !empty($request->notes) ? $request->notes : null;
            $workOrder->preferred_date = !empty($request->preferred_date) ? $request->preferred_date : null;
            $workOrder->preferred_time = !empty($request->preferred_time) ? $request->preferred_time : null;
            $workOrder->preferred_note = !empty($request->preferred_note) ? $request->preferred_note : null;
            $workOrder->save();

            $services = $request->services ?? [];
            $parts    = $request->parts ?? [];

            $serviceIds = [];
            $partIds = [];

            foreach ($services as $service) {

                if (empty($service['service_part_id'])) {
                    continue; // skip empty row
                }

                $woService = WOServicePart::find($service['id'] ?? null);

                if (!$woService) {
                    $woService = new WOServicePart();
                    $woService->wo_id = $workOrder->id;
                }

                $woService->service_part_id = $service['service_part_id'];
                $woService->quantity        = $service['quantity'] ?? 0;
                $woService->amount          = $service['amount'] ?? 0;
                $woService->description     = $service['description'] ?? null;
                $woService->type            = 'service';
                $woService->save();

                $serviceIds[] = $woService->id;
            }

            foreach ($parts as $part) {

                if (empty($part['service_part_id'])) {
                    continue; // skip empty row
                }

                $woPart = WOServicePart::find($part['id'] ?? null);

                if (!$woPart) {
                    $woPart = new WOServicePart();
                    $woPart->wo_id = $workOrder->id;
                }

                $woPart->service_part_id = $part['service_part_id'];
                $woPart->quantity        = $part['quantity'] ?? 0;
                $woPart->amount          = $part['amount'] ?? 0;
                $woPart->description     = $part['description'] ?? null;
                $woPart->type            = 'part';
                $woPart->save();

                $partIds[] = $woPart->id;
            }
            return redirect()->route('workorder.index')->with('success', __('Work Order successfully updated.'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }


    public function destroy($id)
    {
        if (\Auth::user()->can('delete work order')) {
            $id = decrypt($id);
            $workOrder = WorkOrder::find($id);
            WOServicePart::where('wo_id', $workOrder->id)->delete();
            $workOrder->delete();
            return redirect()->route('workorder.index')->with('success', __('Work Order successfully deleted.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function workOrderNumber()
    {
        $lastWorkorder = WorkOrder::where('parent_id', parentId())->latest()->first();
        if ($lastWorkorder == null) {
            return 1;
        } else {
            return $lastWorkorder->wo_id + 1;
        }
    }


    public function getServicePart(Request $request)
    {
        $servicePart = ServicePart::find($request->id);
        return response()->json($servicePart);
    }

    public function servicePartDestroy(Request $request)
    {
        if (\Auth::user()->can('delete workorder service & part')) {
            if (isset($request->id) && !empty($request->id)) {
                $servicePart = WOServicePart::find($request->id);
                $servicePart->delete();
            }

            return 1;
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function workorderStatus(Request $request, $workorderId)
    {
        $workorder = WorkOrder::find(decrypt($workorderId));
        $workorder->status = $request->status;
        $workorder->save();
        return redirect()->back()->with('success', __('Workorder status successfully changed.'));
    }

    public function serviceTaskCreate($id)
    {
        $workorder = WorkOrder::find(decrypt($id));
        $woServices = $workorder->services;
        $status = WOServiceTask::status();
        return view('workorder.service_task_create', compact('workorder', 'woServices', 'status'));
    }

    public function serviceTaskStore(Request $request, $id)
    {
        if (\Auth::user()->can('create workorder service task')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'service' => 'required',
                    'service_task' => 'required',
                    'duration' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first())->with('active_tab', 'service_task')->withInput();
            }

            $task = new WOServiceTask();
            $task->wo_id = decrypt($id);
            $task->service_part_id = $request->service;
            $task->service_task = $request->service_task;
            $task->duration = $request->duration;
            $task->description = $request->description;
            $task->status = $request->status;
            $task->save();

            return redirect()->back()->with('success', __('Service task successfully created.'))->with('active_tab', 'service_task');
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function serviceTaskEdit($woId, $taskId)
    {
        $workorder = WorkOrder::find(decrypt($woId));
        $woServices = $workorder->services;
        $status = WOServiceTask::status();
        $task = WOServiceTask::find(decrypt($taskId));
        return view('workorder.service_task_edit', compact('workorder', 'woServices', 'status', 'task'));
    }

    public function serviceTaskUpdate(Request $request, $woId, $taskId)
    {

        if (\Auth::user()->can('edit workorder service task')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'service' => 'required',
                    'service_task' => 'required',
                    'duration' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first())->withInput();
            }

            $task = WOServiceTask::find(decrypt($taskId));
            $task->service_part_id = $request->service;
            $task->service_task = $request->service_task;
            $task->duration = $request->duration;
            $task->description = $request->description;
            $task->status = $request->status;
            $task->save();

            return redirect()->back()->with('success', __('Service task successfully updated.'))->with('active_tab', 'profile-tab-');
        } else {
            if (\Auth::user()->type == 'employee') {
                $task = WOServiceTask::find(decrypt($taskId));
                $task->status = $request->status;
                $task->save();

                return redirect()->back()->with('success', __('Service task successfully updated.'))->with('active_tab', 'profile-tab-2');
            }
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function serviceTaskDestroy($woId, $taskId)
    {
        if (\Auth::user()->can('delete workorder service task')) {
            $task = WOServiceTask::find(decrypt($taskId));
            $task->delete();
            return redirect()->back()->with('success', __('Service task successfully deleted.'))->with('active_tab', 'profile-tab-');
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function serviceAppointment($wo_id)
    {
        $status = WOServiceAppointment::status();
        $serviceAppointment = WOServiceAppointment::where('wo_id', decrypt($wo_id))->first();
        return view('workorder.service_appointment', compact('wo_id', 'status', 'serviceAppointment'));
    }

    public function serviceAppointmentStore(Request $request, $id)
    {

        if (\Auth::user()->can('create service appointment')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'start_date' => 'required',
                    'start_time' => 'required',
                    'end_date' => 'required',
                    'end_time' => 'required',
                    'status' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first())->with('active_tab', 'service_appointment')->withInput();
            }

            $id = decrypt($id);
            $appointment = WOServiceAppointment::where('wo_id', $id)->first();
            if (empty($appointment)) {
                $appointment = new WOServiceAppointment();
            }
            $appointment->wo_id = $id;
            $appointment->start_date = $request->start_date;
            $appointment->start_time = $request->start_time;
            $appointment->end_date = $request->end_date;
            $appointment->end_time = $request->end_time;
            $appointment->notes = $request->notes;
            $appointment->status = $request->status;
            $appointment->parent_id = parentId();
            $appointment->save();

            return redirect()->back()->with('success', __('Service appointment successfully created.'))->with('active_tab', 'service_appointment');
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function serviceAppointmentDestroy($woId)
    {
        if (\Auth::user()->can('delete service appointment')) {
            $appointment = WOServiceAppointment::where('wo_id', decrypt($woId))->first();
            $appointment->delete();
            return redirect()->back()->with('success', __('Service appointment successfully deleted.'))->with('active_tab', 'service_appointment');
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function duplicate($id)
    {
       $workOrderOld = WorkOrder::findOrFail(decrypt($id));

         $workOrder = new WorkOrder();
        $workOrder->wo_id = $this->workOrderNumber();
        $workOrder->wo_detail = $workOrderOld->wo_detail;
        $workOrder->type = $workOrderOld->type;
        $workOrder->client = $workOrderOld->client;
        $workOrder->asset = $workOrderOld->asset;
        $workOrder->priority = $workOrderOld->priority;
        $workOrder->due_date = $workOrderOld->due_date;
        $workOrder->status = 'pending';
        $workOrder->assign = $workOrderOld->assign;
        $workOrder->notes = !empty($workOrderOld->notes) ? $workOrderOld->notes : null;
        $workOrder->preferred_date = !empty($workOrderOld->preferred_date) ? $workOrderOld->preferred_date : null;
        $workOrder->preferred_time = !empty($workOrderOld->preferred_time) ? $workOrderOld->preferred_time : null;
        $workOrder->preferred_note = !empty($workOrderOld->preferred_note) ? $workOrderOld->preferred_note : null;
        $workOrder->parent_id = parentId();
        $workOrder->save();

        $services = $workOrderOld->services ?? [];
        $parts    = $workOrderOld->parts ?? [];

        $servicePartIds = collect($services)->pluck('service_part_id')
            ->merge(collect($parts)->pluck('service_part_id'))
            ->unique()
            ->toArray();

        $serviceParts = ServicePart::with('serviceTasks')
            ->whereIn('id', $servicePartIds)
            ->get()
            ->keyBy('id');


        foreach ($services as $service) {

            $servicePart = $serviceParts[$service['service_part_id']] ?? null;
            if (!$servicePart) {
                continue;
            }

            $woService = WOServicePart::create([
                'wo_id'           => $workOrder->id,
                'service_part_id' => $service['service_part_id'],
                'quantity'        => $service['quantity'] ?? 0,
                'amount'          => $service['amount'] ?? 0,
                'description'     => $service['description'] ?? null,
                'type'            => 'service',
            ]);

            foreach ($servicePart->serviceTasks as $task) {

                WOServiceTask::create([
                    'wo_id'           => $workOrder->id,
                    'service_part_id' => $task->service_id,
                    'service_task'    => $task->task,
                    'duration'        => $task->duration,
                    'description'     => $task->description,
                    'status'          => 'pending',
                ]);
            }
        }

        foreach ($parts as $part) {

            WOServicePart::create([
                'wo_id'           => $workOrder->id,
                'service_part_id' => $part['service_part_id'],
                'quantity'        => $part['quantity'] ?? 0,
                'amount'          => $part['amount'] ?? 0,
                'description'     => $part['description'] ?? null,
                'type'            => 'part',
            ]);
        }


        $serviceDetails = '';
        foreach ($services as $service) {

            $servicePart = $serviceParts[$service['service_part_id']] ?? null;
            if (!$servicePart) {
                continue;
            }

            $serviceDetails .= "Service Name: {$servicePart->title}, "
                . "Quantity: {$service['quantity']}, "
                . "Amount: {$service['amount']} <br>";
        }


        $partsDetails = '';
        foreach ($parts as $part) {

            $partItem = $serviceParts[$part['service_part_id']] ?? null;
            if (!$partItem) {
                continue;
            }

            $partsDetails .= "Part Name: {$partItem->title}, "
                . "Quantity: {$part['quantity']}, "
                . "Amount: {$part['amount']} <br>";
        }

        $setting = settings();
            triggerN8n('work_order_create', [
                'request_detail' => $workOrder->wo_detail,
                'client' => $workOrder->clients->name,
                'type' => $workOrder->types->type,
                'due_date' => $workOrder->due_date,

                'company_name' => $setting['company_name'],
                'company_email' => $setting['company_email'],
                'company_phone' => $setting['company_phone'],
            ]);


            $module = 'work_order_create';
            $notification = Notification::where('parent_id', parentId())->where('module', $module)->first();
            $notification->serviceDetail = $serviceDetails;
            $notification->partsDetail = $partsDetails;
            $errorMessage = '';
            if (!empty($notification)) {
                $notificationResponse = MessageReplace($notification, $workOrder->id);
                $data['subject'] = $notificationResponse['subject'];
                $data['message'] = $notificationResponse['message'];
                $data['module'] = $module;
                $data['logo'] = $setting['company_logo'];
                $to = $workOrder->clients->email;

                if ($notification->enabled_email == 1) {
                    $response = commonEmailSend($to, $data);

                    if ($response['status'] == 'error') {
                        $errorMessage = $response['message'];
                    }
                }

                if ($notification->enabled_sms == 1) {
                    $twilio_sid = getSettingsValByName('twilio_sid');
                    if (!empty($twilio_sid)) {
                        send_twilio_msg($workOrder->clients->phone_number, $notificationResponse['sms_message']);
                    }
                }

                if ($notification->enabled_whatsapp == 1 && !empty($workOrder->clients->phone_number)) {
                    sendWhatshappSms([
                        'to' => $workOrder->clients->phone_number,
                        'body' => $notificationResponse['sms_message']
                    ]);
                }
            }

            triggerN8n('work_order_assign', [
                'request_detail' => $workOrder->wo_detail,
                'client' => $workOrder->clients->name,
                'type' => $workOrder->types->type,
                'due_date' => $workOrder->due_date,

                'company_name' => $setting['company_name'],
                'company_email' => $setting['company_email'],
                'company_phone' => $setting['company_phone'],
            ]);

            $module = 'work_order_assign';
            $notification = Notification::where('parent_id', parentId())->where('module', $module)->first();
            $notification->serviceDetail = $serviceDetails;
            $notification->partsDetail = $partsDetails;
            $errorMessage = '';
            if (!empty($notification)) {
                $notificationResponse = MessageReplace($notification, $workOrder->id);
                $data['subject'] = $notificationResponse['subject'];
                $data['message'] = $notificationResponse['message'];
                $data['module'] = $module;
                $data['logo'] = $setting['company_logo'];
                $to = $workOrder->assigned->email;

                if ($notification->enabled_email == 1) {
                    $response = commonEmailSend($to, $data);
                    if ($response['status'] == 'error') {
                        $errorMessage = $response['message'];
                    }
                }

                if ($notification->enabled_sms == 1) {
                    $twilio_sid = getSettingsValByName('twilio_sid');
                    if (!empty($twilio_sid)) {
                        send_twilio_msg($workOrder->assigned->phone_number, $notificationResponse['sms_message']);
                    }
                }

                if ($notification->enabled_whatsapp == 1 && !empty($workOrder->assigned->phone_number)) {
                    sendWhatshappSms([
                        'to' => $workOrder->assigned->phone_number,
                        'body' => $notificationResponse['sms_message']
                    ]);
                }
            }

        return redirect()->route('workorder.index')->with('success', 'Work Order duplicated successfully.' .  '</br>' . $errorMessage);
    }

    public function arachiveMenu(Request $request)
    {
        if (\Auth::user()->can('manage work order')) {
            $workorders = WorkOrder::where('parent_id', parentId())
                ->where('archive', 1)
                ->orderBy('id', 'DESC')
                ->get();
            return view('workorder.arachive-file', compact('workorders'));
        }
        return redirect()->back()->with('error', __('Permission Denied.'));
    }

    public function archive(Request $request, $id)
    {
        if (\Auth::user()->can('archive work order')) {
            $WorkOrder = WorkOrder::find(decrypt($id));
            if (!empty($WorkOrder)) {
                $WorkOrder->update(['archive' => 1]);
                return redirect()->back()->with('success', __('WorkOrder successfully archived!'));
            }
            return redirect()->back()->with('error', __('WorkOrder not found.'));
        }
        return redirect()->back()->with('error', __('Permission Denied.'));
    }

    public function unarchive(Request $request, $id)
    {
        if (\Auth::user()->can('archive work order')) {
            $woRequest = WorkOrder::find(decrypt($id));
            if (!empty($woRequest)) {
                $woRequest->update(['archive' => 0]);
                return redirect()->back()->with('success', __('WorkOrder successfully unarchived!'));
            }
            return redirect()->back()->with('error', __('WorkOrder not found.'));
        }
        return redirect()->back()->with('error', __('Permission Denied.'));
    }

    public function workorderKanban()
    {
        $stages = collect();
        foreach (WorkOrder::status() as $key => $label) {
            $stage = new \stdClass();
            $stage->id = $key;
            $stage->title = $label;
            $stage->requests = WorkOrder::where('parent_id', parentId())->where('status', $key)->where('archive', 0)->with(['clients', 'assets', 'assigned'])->get();
            $stages->push($stage);
        }
        return view('workorder.kanban', compact('stages'));
    }

    public function changeStatus(Request $request)
    {
        $WorkOrder = WorkOrder::where('archive', 0)->findOrFail($request->applicantId);
        $WorkOrder->status = $request->stageId;
        $WorkOrder->save();
        return response()->json([
            'success' => true,
        ]);
    }
}
