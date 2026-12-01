<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use App\Models\User;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public function index()
    {
        if (\Auth::user()->can('manage leave')) {
            if (\Auth::user()->type == 'employee') {

                $leaves = Leave::where('parent_id', parentId())->where('employee_id', \Auth::user()->id)->orderBy('id', 'DESC')->get();
            } else {
                $leaves = Leave::where('parent_id', parentId())->orderBy('id', 'DESC')->get();
            }

             return view('leave.index', compact('leaves'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function create()
    {
        if (\Auth::user()->can('manage leave')) {
            $employees = User::where('parent_id', parentId())->where('type', 'employee')->pluck('name', 'id');
            $employees->prepend('Select Employee', '');
            $status = Leave::status();
            return view('leave.create', compact('employees', 'status'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function store(Request $request)
    {
        if (\Auth::user()->can('create leave')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'employee_id' => 'required',
                    'start_date' => 'required',
                    'end_date' => 'required',
                    'reason' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            $leave = new Leave();
            $leave->employee_id = $request->employee_id;
            $leave->start_date = $request->start_date;
            $leave->end_date = $request->end_date;
            $leave->reason = $request->reason;
            $leave->status = !empty($request->status) ? $request->status : 'pending';
            $leave->parent_id = parentId();
            $leave->save();

            return redirect()->route('leave.index')->with('success', __('Leave successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        if (\Auth::user()->can('edit leave')) {
            $leave = Leave::find(decrypt($id));
            $employees = User::where('parent_id', parentId())->where('type', 'employee')->pluck('name', 'id');
            $employees->prepend('Select Employee', '');
            $status = Leave::status();

            return view('leave.edit', compact('leave', 'employees','status'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function update(Request $request, $id)
    {
        if (\Auth::user()->can('edit leave')) {
            $validator = \Validator::make(
                $request->all(),
                [
                    'employee_id' => 'required',
                    'start_date' => 'required',
                    'end_date' => 'required',
                    'reason' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            $leave = Leave::find(decrypt($id));
            $leave->employee_id = $request->employee_id;
            $leave->start_date = $request->start_date;
            $leave->end_date = $request->end_date;
            $leave->reason = $request->reason;
            $leave->status = !empty($request->status) ? $request->status : 'pending';

            $leave->save();

            return redirect()->route('leave.index')->with('success', __('Leave successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function destroy($id)
    {
        if (\Auth::user()->can('delete leave')) {
            $leave = Leave::find(decrypt($id));
            $leave->delete();
            return redirect()->route('leave.index')->with('success', __('Leave successfully deleted.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
}
