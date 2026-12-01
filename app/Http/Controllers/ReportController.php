<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Estimation;
use App\Models\Invoice;
use App\Models\Leave;
use App\Models\User;
use App\Models\WORequest;
use App\Models\WorkOrder;
use App\Models\WOType;
use Illuminate\Http\Request;

class ReportController extends Controller
{

    public function worequestReport(Request $request)
    {
        if ($request->ajax()) {

            $dateRange = $request->date;
            $status = $request->status ?? '';
            $priority = $request->priority ?? '';
            $client = $request->client ?? '';
            $startDate = '';
            $endDate = '';

            if (!empty($dateRange)) {
                [$start, $end] = explode(' - ', $dateRange);
                $startDate = \Carbon\Carbon::createFromFormat('m/d/Y', trim($start))->format('Y-m-d');
                $endDate = \Carbon\Carbon::createFromFormat('m/d/Y', trim($end))->format('Y-m-d');
            }

            $woRequestQuery = WORequest::where('parent_id', parentId());

            if (!empty($status)) {
                $woRequestQuery->where('status', $status);
            }

            if (!empty($priority)) {
                $woRequestQuery->where('priority', $priority);
            }

            if (!empty($client)) {
                $woRequestQuery->where('client', $client);
            }

            if ($startDate && $endDate) {
                $woRequestQuery->whereBetween('due_date', [$startDate, $endDate]);
            }

            $count = $woRequestQuery->count();

            $WORequests = $woRequestQuery->get();

            $html = view('report.worequest_report', compact('WORequests', 'count'))->render();
            return response()->json(['html' => $html, 'count' => $count]);
        }

        $status = collect(WORequest::status())->prepend('Select Status', '');
        $priority = collect(WORequest::priority())->prepend('Select Priority', '');
        $clients = User::where('parent_id', parentId())->where('type', 'client')->get()->pluck('name', 'id');
        $clients->prepend(__('Select Client'), '');


        return view('report.worequest', compact('status', 'priority', 'clients'));
    }

    public function estimationReport(Request $request)
    {
        if ($request->ajax()) {
            $dateRange = $request->date;
            $status = $request->status ?? '';
            $client = $request->client ?? '';
            $startDate = '';
            $endDate = '';

            if (!empty($dateRange)) {
                [$start, $end] = explode(' - ', $dateRange);
                $startDate = \Carbon\Carbon::createFromFormat('m/d/Y', trim($start))->format('Y-m-d');
                $endDate = \Carbon\Carbon::createFromFormat('m/d/Y', trim($end))->format('Y-m-d');
            }

            $estimationQuery = Estimation::where('parent_id', parentId());

            if (!empty($status)) {
                $estimationQuery->where('status', $status);
            }

            if ($startDate && $endDate) {
                $estimationQuery->whereBetween('due_date', [$startDate, $endDate]);
            }

            if (!empty($client)) {
                $estimationQuery->where('client', $client);
            }


            $count = $estimationQuery->count();

            $estimations = $estimationQuery->get();

            $html = view('report.estimation_report', compact('estimations', 'count'))->render();
            return response()->json(['html' => $html, 'count' => $count]);
        }


        $status = collect(Estimation::status())->prepend('Select Status', '');
        $clients = User::where('parent_id', parentId())->where('type', 'client')->get()->pluck('name', 'id');
        $clients->prepend(__('Select Client'), '');

        return view('report.estimation', compact('status', 'clients'));
    }

    public function workorderReport(Request $request)
    {
        if ($request->ajax()) {
            $dateRange = $request->date;
            $status = $request->status ?? '';
            $client = $request->client ?? '';
            $type = $request->type ?? '';
            $priority = $request->priority ?? '';
            $startDate = '';
            $endDate = '';

            if (!empty($dateRange)) {
                [$start, $end] = explode(' - ', $dateRange);
                $startDate = \Carbon\Carbon::createFromFormat('m/d/Y', trim($start))->format('Y-m-d');
                $endDate = \Carbon\Carbon::createFromFormat('m/d/Y', trim($end))->format('Y-m-d');
            }

            $workorderQuery = WorkOrder::where('parent_id', parentId());

            if (!empty($status)) {
                $workorderQuery->where('status', $status);
            }

            if ($startDate && $endDate) {
                $workorderQuery->whereBetween('due_date', [$startDate, $endDate]);
            }

            if (!empty($client)) {
                $workorderQuery->where('client', $client);
            }

            if (!empty($priority)) {
                $workorderQuery->where('priority', $priority);
            }

            if (!empty($type)) {
                $workorderQuery->where('type', $type);
            }


            $count = $workorderQuery->count();

            $workorders = $workorderQuery->get();

            $html = view('report.workorder_report', compact('workorders', 'count'))->render();
            return response()->json(['html' => $html, 'count' => $count]);
        }


        $priority = collect((WORequest::priority()))->prepend('Select Priority', '');
        $status = collect(WORequest::status())->prepend('Select Status', '');
        $woTypes = WOType::where('parent_id', parentId())->get()->pluck('type', 'id');
        $woTypes->prepend(__('Select Type'), '');

        $clients = User::where('parent_id', parentId())->where('type', 'client')->get()->pluck('name', 'id');
        $clients->prepend(__('Select Client'), '');

        return view('report.workorder', compact('status', 'clients', 'priority', 'woTypes'));
    }

    public function invoiceReport(Request $request)
    {
        if ($request->ajax()) {
            $dateRange = $request->invoiceDate;
            $dueDate = $request->date;
            $status = $request->status ?? '';
            $client = $request->client ?? '';
            $startDate = '';
            $endDate = '';
            $dueStartDate = '';
            $dueEndDate = '';

            if (!empty($dateRange)) {
                [$start, $end] = explode(' - ', $dateRange);
                $startDate = \Carbon\Carbon::createFromFormat('m/d/Y', trim($start))->format('Y-m-d');
                $endDate = \Carbon\Carbon::createFromFormat('m/d/Y', trim($end))->format('Y-m-d');
            }

            if (!empty($dueDate)) {
                [$start, $end] = explode(' - ', $dueDate);
                $dueStartDate = \Carbon\Carbon::createFromFormat('m/d/Y', trim($start))->format('Y-m-d');
                $dueEndDate = \Carbon\Carbon::createFromFormat('m/d/Y', trim($end))->format('Y-m-d');
            }

            $invoiceQuery = Invoice::where('parent_id', parentId());

            if (!empty($status)) {
                $invoiceQuery->where('status', $status);
            }

            if ($startDate && $endDate) {
                $invoiceQuery->whereBetween('invoice_date', [$startDate, $endDate]);
            }
            if ($dueStartDate && $dueEndDate) {
                $invoiceQuery->whereBetween('due_date', [$dueStartDate, $dueEndDate]);
            }

            if (!empty($client)) {
                $invoiceQuery->where('client', $client);
            }

            $count = $invoiceQuery->count();

            $invoices = $invoiceQuery->get();

            $html = view('report.invoice_report', compact('invoices', 'count'))->render();
            return response()->json(['html' => $html, 'count' => $count]);
        }


        $status = collect(Invoice::status())->prepend('Select Status', '');
        $clients = User::where('parent_id', parentId())->where('type', 'client')->get()->pluck('name', 'id');
        $clients->prepend(__('Select Client'), '');

        return view('report.invoice', compact('status', 'clients'));
    }

    public function attendanceReport(Request $request)
    {
        if ($request->ajax()) {

            $dateRange = $request->date;
            $employee = $request->employee ?? '';
            $startDate = '';
            $endDate = '';

            if (!empty($dateRange)) {
                [$start, $end] = explode(' - ', $dateRange);
                $startDate = \Carbon\Carbon::createFromFormat('m/d/Y', trim($start))->format('Y-m-d');
                $endDate = \Carbon\Carbon::createFromFormat('m/d/Y', trim($end))->format('Y-m-d');
            }

            $woRequestQuery = Attendance::where('parent_id', parentId());

            if (!empty($employee)) {
                $woRequestQuery->where('employee_id', $employee);
            }

            if ($startDate && $endDate) {
                $woRequestQuery->whereBetween('start_time', [$startDate, $endDate]);
            }

            $count = $woRequestQuery->count();

            $attendances = $woRequestQuery->get();

            $html = view('report.attendance_report', compact('attendances', 'count'))->render();
            return response()->json(['html' => $html, 'count' => $count]);
        }

        $employees = User::where('parent_id', parentId())->where('type', 'employee')->get()->pluck('name', 'id');
        $employees->prepend(__('Select Employee'), '');


        return view('report.attendance', compact('employees'));
    }

    public function leaveReport(Request $request)
    {
        if ($request->ajax()) {

            $dateRange = $request->date;
            $employee = $request->employee ?? '';
            $startDate = '';
            $endDate = '';

            if (!empty($dateRange)) {
                [$start, $end] = explode(' - ', $dateRange);
                $startDate = \Carbon\Carbon::createFromFormat('m/d/Y', trim($start))->format('Y-m-d');
                $endDate = \Carbon\Carbon::createFromFormat('m/d/Y', trim($end))->format('Y-m-d');
            }

            $woRequestQuery = Leave::where('parent_id', parentId());

            if (!empty($employee)) {
                $woRequestQuery->where('employee_id', $employee);
            }

            if ($startDate && $endDate) {
                $woRequestQuery->whereBetween('start_date', [$startDate, $endDate]);
            }

            $count = $woRequestQuery->count();

            $leaves = $woRequestQuery->get();

            $html = view('report.leave_report', compact('leaves', 'count'))->render();
            return response()->json(['html' => $html, 'count' => $count]);
        }

        $employees = User::where('parent_id', parentId())->where('type', 'employee')->get()->pluck('name', 'id');
        $employees->prepend(__('Select Employee'), '');


        return view('report.leave', compact('employees'));
    }
}
