<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Http\Request;
use Laravel\Ui\Presets\React;

class AttendanceController extends Controller
{
    public function index()
    {
        if (\Auth::user()->can('manage attendance')) {
            if (\Auth::user()->type == 'employee') {
                $attendances = Attendance::where('parent_id', parentId())->where('employee_id', \Auth::user()->id)->orderBy('id', 'DESC')->get();
            } else {
                $attendances = Attendance::where('parent_id', parentId())->orderBy('id', 'DESC')->get();
            }
            return view('attendance.index', compact('attendances'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function create()
    {
        if (\Auth::user()->can('manage attendance')) {
            $employees = User::where('parent_id', parentId())->where('type', 'employee')->pluck('name', 'id');
            $employees->prepend('Select Employee', '');
            return view('attendance.create', compact('employees'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function store(Request $request)
    {
        if (\Auth::user()->can('create attendance')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'employee_id' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            $attendance = new Attendance();
            $attendance->employee_id = $request->employee_id;
            $attendance->workorder_id = $request->workorder_id;
            $attendance->start_time = !empty($request->start_time) ? $request->start_time : now();
            $attendance->end_time = $request->end_time;
            $attendance->description = $request->description;
            $attendance->parent_id = parentId();
            $attendance->save();

            return redirect()->route('attendance.index')->with('success', __('Attendance successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function show(Attendance $attendance)
    {
        //
    }

    public function edit($id)
    {
        if (\Auth::user()->can('edit attendance')) {
            $attendance = Attendance::find(decrypt($id));
            $employees = User::where('parent_id', parentId())->where('type', 'employee')->pluck('name', 'id');
            $employees->prepend('Select Employee', '');
            return view('attendance.edit', compact('attendance', 'employees'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function update(Request $request, $id)
    {
        if (\Auth::user()->can('edit attendance')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'employee_id' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            $attendance = Attendance::find(decrypt($id));
            $attendance->employee_id = $request->employee_id;
            $attendance->start_time = $request->start_time;
            $attendance->end_time = $request->end_time;
            $attendance->description = $request->description;
            $attendance->save();

            return redirect()->route('attendance.index')->with('success', __('Attendance successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function destroy($id)
    {
        if (\Auth::user()->can('delete attendance')) {
            $attendance = Attendance::find(decrypt($id));
            $attendance->delete();
            return redirect()->route('attendance.index')->with('success', __('Attendance successfully deleted.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function employeeClock($id)
    {
        $id=decrypt($id);
        $workOrder = WorkOrder::where('parent_id', parentId())->where('assign',$id)->get()->mapWithKeys(function ($workOrder) {
            return [
                $workOrder->id => workOrderPrefix() . $workOrder->wo_id,
            ];
        })->prepend('Select Work Order', '');

        return view('attendance.clock', compact('workOrder'));
    }
    public function clockInOut(Request $request, $id)
    {
        $id = decrypt($id);

         if ($id == 1 ) {
            $attendance = new Attendance();
            $attendance->employee_id = \Auth::user()->id;
            $attendance->start_time =  now();
            $attendance->workorder_id =  $request->workorder_id ?? 0;
            $attendance->description =  $request->description ?? 0;
            $attendance->parent_id = parentId();
            $attendance->save();

            return redirect()->back()->with('success', __('Clock In successfully.'));
        }

        if ($id == 0) {
            $attendance = Attendance::where('employee_id', \Auth::user()->id)->latest()->first();
            $attendance->end_time =  now();
            $attendance->save();

            return redirect()->back()->with('success', __('Clock Out successfully.'));
        }
    }
}
