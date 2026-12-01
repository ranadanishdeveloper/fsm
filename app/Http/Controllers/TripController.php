<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Http\Request;

class TripController extends Controller
{
    public function index()
    {
        if (\Auth::user()->can('manage trip')) {
            $trips = Trip::where('parent_id', parentId())->orderBy('id', 'DESC')->get();
            return view('trip.index', compact('trips'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function create()
    {
        if (\Auth::user()->can('create trip')) {
            $workOrder = WorkOrder::where('parent_id', parentId())->get()
                ->mapWithKeys(function ($workOrder) {
                    return [
                        $workOrder->id => workOrderPrefix() . $workOrder->wo_id,
                    ];
                });

            $users = User::where('parent_id', parentId())->whereNotIn('type', ['client'])->pluck('name', 'id');
            return view('trip.create', compact('workOrder', 'users'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function store(Request $request)
    {
        if (\Auth::user()->can('create trip')) {

            $validator = \Validator::make(
                $request->all(),
                [
                    'workorder_id' => 'required',
                    'user_id' => 'required',
                    'start_time' => 'required',
                    'end_time' => 'required',
                    'distance' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            $trip = new Trip();
            $trip->trip_id = $this->tripNumber();
            $trip->workorder_id = $request->workorder_id;
            $trip->user_id = $request->user_id;
            $trip->start_time = $request->start_time;
            $trip->end_time = $request->end_time;
            $trip->distance = $request->distance;
            $trip->description = $request->description;
            $trip->parent_id = parentId();
            $trip->save();

            return redirect()->route('trip.index')->with('success', __('Trip successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function show(Trip $trip)
    {
        //
    }

    public function edit($id)
    {
        if (\Auth::user()->can('edit trip')) {
            $trip = Trip::find(decrypt($id));
            $workOrder = WorkOrder::where('parent_id', parentId())->get()
                ->mapWithKeys(function ($workOrder) {
                    return [
                        $workOrder->id => workOrderPrefix() . $workOrder->wo_id,
                    ];
                });
            $users = User::where('parent_id', parentId())->whereNotIn('type', ['client'])->pluck('name', 'id');
            return view('trip.edit', compact('trip', 'workOrder', 'users'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function update(Request $request, $id)
    {
        if (\Auth::user()->can('edit trip')) {

            $validator = \Validator::make(
                $request->all(),
                [
                    'workorder_id' => 'required',
                    'user_id' => 'required',
                    'start_time' => 'required',
                    'end_time' => 'required',
                    'distance' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            $trip = Trip::find(decrypt($id));
            $trip->workorder_id = $request->workorder_id;
            $trip->user_id = $request->user_id;
            $trip->start_time = $request->start_time;
            $trip->end_time = $request->end_time;
            $trip->distance = $request->distance;
            $trip->description = $request->description;
            $trip->save();

            return redirect()->route('trip.index')->with('success', __('Trip successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function destroy($id)
    {
        if (\Auth::user()->can('delete employee')) {
            $trip = Trip::find(decrypt($id));
            $trip->delete();
            return redirect()->route('trip.index')->with('success', __('Trip successfully deleted.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function tripNumber()
    {
        $trip = Trip::where('parent_id', parentId())->latest()->first();
        if ($trip == null) {
            return 1;
        } else {
            return $trip->trip_id + 1;
        }
    }
}
