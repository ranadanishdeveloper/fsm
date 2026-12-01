<?php

namespace App\Http\Controllers;

use App\Models\ServicePart;
use App\Models\ServiceTask;
use App\Models\User;
use Illuminate\Http\Request;

class ServicePartController extends Controller
{
    public function index()
    {
        if (\Auth::user()->can('manage service & part')) {
            if (\Auth::user()->type == 'employee') {
                $serviceParts = ServicePart::where('assign', auth()->id())->orderBy('id', 'DESC')->get();
            } else {
                $serviceParts = ServicePart::where('parent_id', parentId())->orderBy('id', 'DESC')->get();
            }
            return view('service_part.index', compact('serviceParts'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function create()
    {
        $users = User::where('parent_id', parentId())->where('type', 'employee')->get()->pluck('name', 'id');
        $users->prepend(__('Select User'), '');
        return view('service_part.create', compact('users'));
    }


    public function store(Request $request)
    {
        if (\Auth::user()->can('create service & part')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'title' => 'required',
                    'sku' => 'required',
                    'unit' => 'required',
                    'price' => 'required',
                    'assign' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            $servicePart = new ServicePart();
            $servicePart->title = $request->title;
            $servicePart->sku = $request->sku;
            $servicePart->price = $request->price;
            $servicePart->unit = $request->unit;
            $servicePart->description = $request->description;
            $servicePart->type = $request->type;
            $servicePart->assign = $request->assign;
            $servicePart->parent_id = parentId();
            $servicePart->save();

            if ($request->type == 'service' && count($request->task) > 0 && count($request->duration) > 0) {
                $tasks = $request->task;
                $durations = $request->duration;
                $task_descriptions = $request->task_description;
                foreach ($tasks as $key => $task) {
                    if (!empty($task) && !empty($durations)) {
                        $serviceTask = new ServiceTask();
                        $serviceTask->service_id = $servicePart->id;
                        $serviceTask->task = $task;
                        $serviceTask->duration = $durations[$key];
                        $serviceTask->description = $task_descriptions[$key];
                        $serviceTask->save();
                    }
                }
            }
            return redirect()->route('services-parts.index')->with('success', __('Service & Part successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }


    public function show($id)
    {
        $servicePart = ServicePart::find(decrypt($id));
        return view('service_part.show', compact('servicePart'));
    }


    public function edit($id)
    {
        $servicePart = ServicePart::find(decrypt($id));
        $users = User::where('parent_id', parentId())->where('type', 'employee')->get()->pluck('name', 'id');
        $users->prepend(__('Select User'), '');
        return view('service_part.edit', compact('servicePart', 'users'));
    }


    public function update(Request $request, $id)
    {
        if (\Auth::user()->can('edit service & part')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'title' => 'required',
                    'sku' => 'required',
                    'unit' => 'required',
                    'price' => 'required',
                    'assign' => 'required'
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }
            $servicePart = ServicePart::find(decrypt($id));
            $servicePart->title = $request->title;
            $servicePart->sku = $request->sku;
            $servicePart->price = $request->price;
            $servicePart->unit = $request->unit;
            $servicePart->description = $request->description;
            $servicePart->assign = $request->assign;
            $servicePart->save();

            if ($servicePart->type == 'service' && count($request->task) > 0 && count($request->duration) > 0) {
                $id = $request->id;
                $tasks = $request->task;
                $durations = $request->duration;
                $task_descriptions = $request->task_description;
                foreach ($tasks as $key => $task) {

                    if (isset($id[$key]) && !empty($id[$key])) {
                        $serviceTask = ServiceTask::find($id[$key]);
                    } else {
                        $serviceTask = new ServiceTask();
                        $serviceTask->service_id = $servicePart->id;
                    }

                    $serviceTask->task = $task;
                    $serviceTask->duration = $durations[$key];
                    $serviceTask->description = $task_descriptions[$key];
                    $serviceTask->save();
                }
            }

            return redirect()->route('services-parts.index')->with('success', __('Service & Part successfully updated.'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }


    public function destroy($id)
    {
        if (\Auth::user()->can('delete service & part')) {
            $servicePart = ServicePart::find(decrypt($id));
            $servicePart->delete();
            return redirect()->route('services-parts.index')->with('success', __('Service & Part successfully deleted.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function taskDestroy(Request $request)
    {

        if (!empty($request->id)) {
            $task = ServiceTask::find($request->id);
            $task->delete();
        }
        return 1;
    }
}
