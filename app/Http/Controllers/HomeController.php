<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Contact;
use App\Models\Custom;
use App\Models\Estimation;
use App\Models\Expense;
use App\Models\FAQ;
use App\Models\HomePage;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\Leave;
use App\Models\NoticeBoard;
use App\Models\PackageTransaction;
use App\Models\Page;
use App\Models\Subscription;
use App\Models\Support;
use App\Models\User;
use App\Models\WORequest;
use App\Models\WorkOrder;
use Carbon\Carbon;

use function PHPUnit\Framework\isEmpty;

class HomeController extends Controller
{
    public function index()
    {
        if (\Auth::check()) {

            if (\Auth::user()->type == 'super admin') {
                $result['totalOrganization'] = User::where('type', 'owner')->count();
                $result['totalSubscription'] = Subscription::count();
                $result['totalTransaction'] = PackageTransaction::count();
                $result['totalIncome'] = PackageTransaction::sum('amount');
                $result['totalNote'] = NoticeBoard::where('parent_id', parentId())->count();
                $result['totalContact'] = Contact::where('parent_id', parentId())->count();

                $result['organizationByMonth'] = $this->organizationByMonth();
                $result['paymentByMonth'] = $this->paymentByMonth();

                return view('dashboard.super_admin', compact('result'));
            } else {
                if (\Auth::user()->type == 'employee') {
                    $attendance = \App\Models\Attendance::where('employee_id', \Auth::user()->id)->latest()->first();

                    if (!empty($attendance) && !empty($attendance->start_time) && empty($attendance->end_time)) {
                        $result['status'] = 0;
                    } else {
                        $result['status'] = 1;
                    }
                    $result['totalClient'] = User::where('parent_id', parentId())->where('type', 'client')->count();
                    $result['totalWORequest'] = WORequest::where('assign', \Auth::user()->id)->count();
                    $result['todayWORequest'] = WORequest::where('assign', \Auth::id())->whereDate('created_at', today())->count();
                    $result['totalWorkOrder'] = WorkOrder::where('assign', \Auth::id())->count();
                    $result['todayWorkOrder'] = WorkOrder::where('assign', \Auth::id())->whereDate('created_at', today())->count();

                    $result['currentWeekWORequests'] = WORequest::with([
                        'assigned:id,name',
                        'assets:id,name'
                    ])->where('assign', \Auth::id())->whereBetween('created_at', [
                        Carbon::now()->startOfWeek(),
                        Carbon::now()->endOfWeek()
                    ])->latest()->get();

                    $result['currentWeekWorkOrders'] = WorkOrder::with([
                        'assigned:id,name',
                        'assets:id,name'
                    ])->where('assign', \Auth::id())->whereBetween('created_at', [
                        Carbon::now()->startOfWeek(),
                        Carbon::now()->endOfWeek()
                    ])->latest()->get();

                    $result['calendar'] = $this->calendar();
                    return view('dashboard.employee', compact('result'));
                }
                if (\Auth::user()->type == 'client') {
                    $result['totalRequest'] = WORequest::where('parent_id', parentId())->where('client', \Auth::user()->id)->count();
                    $result['totalEstimation'] = Estimation::where('parent_id', parentId())->where('client', \Auth::user()->id)->count();
                    $result['totalWorkOrder'] = WorkOrder::where('parent_id', parentId())->where('client', \Auth::user()->id)->count();
                    $result['totalInvoice'] = Invoice::where('parent_id', parentId())->where('client', \Auth::user()->id)->count();

                    $result['totalWORequest'] = WORequest::where('client', \Auth::user()->id)->count();
                    $result['totalWORequestPending'] = WORequest::where('client', \Auth::user()->id)->where('status', 'pending')->count();
                    $result['totalWorkorder'] = WorkOrder::where('client', \Auth::user()->id)->count();
                    $result['totalWorkOrderPending'] = WorkOrder::where('client', \Auth::user()->id)->where('status', 'pending')->count();

                    $result['totalMonthPaidPayment'] = Invoice::with(['clients'])->where('client', \Auth::user()->id)->where('status', 'paid')->whereMonth('invoice_date', now()->month)->whereYear('invoice_date', now()->year)->latest()->get();
                    $result['totalMonthPendingPayment'] = Invoice::with(['clients'])->where('client', \Auth::user()->id)->where('status', 'unpaid')->whereMonth('invoice_date', now()->month)->whereYear('invoice_date', now()->year)->latest()->get();

                    $result['curentMOnthWORequest'] = WORequest::where('client', \Auth::user()->id)->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->latest()->get();
                    $result['curentMOnthPandingWORequest'] = WORequest::where('client', \Auth::user()->id)->where('status', 'pending')->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->latest()->get();


                    return view('dashboard.client', compact('result'));
                }

                $result['totalWORequest'] = WORequest::where('parent_id', parentId())->count();
                $result['totalWORequestPending'] = WORequest::where('parent_id', parentId())->where('status', 'pending')->count();
                $result['totalWorkorder'] = WorkOrder::where('parent_id', parentId())->count();
                $result['totalWorkOrderPending'] = WorkOrder::where('parent_id', parentId())->where('status', 'pending')->count();
                $result['totalCurentMonthPayment'] = InvoicePayment::where('parent_id', parentId())->whereMonth('created_at', now()->month)->sum('amount');
                $result['todayWorkOrder'] = WorkOrder::where('parent_id', parentId())->whereBetween('created_at', [
                    now()->startOfDay(),
                    now()->endOfDay()
                ])->count();

                $result['todayWorkOrderRequest'] = WORequest::where('parent_id', parentId())->whereBetween('created_at', [
                    now()->startOfDay(),
                    now()->endOfDay()
                ])->count();

                $result['currentWeekWORequests'] = WORequest::with([
                    'clients:id,name',
                    'assets:id,name'
                ])->where('parent_id', parentId())->whereBetween('created_at', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ])->latest()->get();

                $result['currentWeekWorkOrders'] = WorkOrder::with([
                    'clients:id,name',
                    'assets:id,name'
                ])->where('parent_id', parentId())->whereBetween('created_at', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ])->latest()->get();

                $result['currentMonthInvoices'] = InvoicePayment::with('invoices')->where('parent_id', parentId())->whereMonth('date', now()->month)->whereYear('date', now()->year)->latest()->get();
                $result['currentWeekLeaves'] = Leave::with('employees')->where('parent_id', parentId())->whereBetween('start_date', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ])->latest()->get();

                $result['incomeByMonth'] = $this->incomeByMonth();
                $result['settings'] = settings();

                $result['totalExpense'] = Expense::where('parent_id', parentId())->sum('amount');
                $result['incomeExpenseByMonth'] = $this->incomeExpenseByMonth();

                return view('dashboard.index', compact('result'));
            }
        } else {
            if (!file_exists(setup())) {
                header('location:install');
                die;
            } else {
                $landingPage = getSettingsValByName('landing_page');
                if ($landingPage == 'on') {
                    $subscriptions = Subscription::get();
                    $menus = Page::where('enabled', 1)->get();
                    $FAQs = FAQ::where('enabled', 1)->get();

                    $user=\App\Models\User::find(1);
                    \App::setLocale($user->lang);

                    return view('layouts.landing', compact('subscriptions', 'menus', 'FAQs'));
                } else {
                    return redirect()->route('login');
                }
            }
        }
    }

    public function organizationByMonth()
    {
        $start = strtotime(date('Y-01'));
        $end = strtotime(date('Y-12'));
        $currentdate = $start;
        $organization = [];
        while ($currentdate <= $end) {
            $organization['label'][] = date('M-Y', $currentdate);
            $month = date('m', $currentdate);
            $year = date('Y', $currentdate);
            $organization['data'][] = User::where('type', 'owner')->whereMonth('created_at', $month)->whereYear('created_at', $year)->count();
            $currentdate = strtotime('+1 month', $currentdate);
        }
        return $organization;
    }

    public function paymentByMonth()
    {
        $start = strtotime(date('Y-01'));
        $end = strtotime(date('Y-12'));

        $currentdate = $start;

        $payment = [];
        while ($currentdate <= $end) {
            $payment['label'][] = date('M-Y', $currentdate);

            $month = date('m', $currentdate);
            $year = date('Y', $currentdate);
            $payment['data'][] = PackageTransaction::whereMonth('created_at', $month)->whereYear('created_at', $year)->sum('amount');
            $currentdate = strtotime('+1 month', $currentdate);
        }
        return $payment;
    }


    public function incomeByMonth()
    {
        $start = strtotime(date('Y-01'));
        $end = strtotime(date('Y-12'));

        $currentdate = $start;

        $payment = [];
        while ($currentdate <= $end) {
            $payment['label'][] = date('M-Y', $currentdate);
            $month = date('m', $currentdate);
            $year = date('Y', $currentdate);
            $payment['income'][] = Invoice::where('parent_id', parentId())->whereMonth('invoice_date', $month)->whereYear('invoice_date', $year)->sum('total');
            $currentdate = strtotime('+1 month', $currentdate);
        }

        return $payment;
    }

    public function calendar()
    {
        $user = \Auth::user();

        $hearings = Leave::where('parent_id', parentId())
            ->where('employee_id', $user->id)
            ->get();

        $workOrders = WorkOrder::where('parent_id', parentId())
            ->where('assign', $user->id)
            ->get();

        $eventData = [];

        foreach ($hearings as $hearing) {
            if (empty($hearing->start_date)) continue;

            $eventData[] = [
                'title'      => 'Leave',
                'start'      => Carbon::parse($hearing->start_date)->format('Y-m-d'),
                'end'        => Carbon::parse($hearing->end_date)->addDay()->format('Y-m-d'),
                'color'      => '#dc3545',
                'textColor'  => '#ffffff',
                'extendedProps' => [
                    'urls' => '#',
                    'time' => '',
                ],
            ];
        }

        foreach ($workOrders as $wo) {
            if (empty($wo->preferred_date) || empty($wo->due_date)) continue;
            $eventData[] = [
                'title'      => 'Work Order',
                'start'      => Carbon::parse($wo->preferred_date)->format('Y-m-d'),
                'end'        => Carbon::parse($wo->due_date)->addDay()->format('Y-m-d'),
                'color'      => '#28a745',
                'textColor'  => '#ffffff',
                'extendedProps' => [
                    'urls' => route('workorder.show', encrypt($wo->id)),
                    'time' => '',
                ],
            ];
        }
        return $eventData;
    }

     public function incomeExpenseByMonth()
    {
        $start = strtotime(date('Y-01'));
        $end   = strtotime(date('Y-12'));

        $currentdate = $start;

        $payment = [];

        while ($currentdate <= $end) {

            $payment['label'][] = date('M-Y', $currentdate);

            $month = date('m', $currentdate);
            $year  = date('Y', $currentdate);

            $income = Invoice::where('parent_id', parentId())->where('status', 'paid')->whereMonth('invoice_date', $month)->whereYear('invoice_date', $year)->get()->sum('total');
            $payment['income'][] = round($income, 2);
            $expense = Expense::where('parent_id', parentId())
            ->whereNotNull('date')
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->sum('amount');

             $payment['expense'][] = round($expense, 2);

            $currentdate = strtotime('+1 month', $currentdate);
        }
        return $payment;
    }
}
