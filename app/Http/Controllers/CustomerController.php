<?php

namespace App\Http\Controllers;

use App\Imports\CustomerImport;
use App\Imports\EventImport;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Excel;
use DB;
use PDF;

class CustomerController extends Controller
{

    public function index()
    {
        return redirect()->route('customerImport');
    }

    public function customerImport(Request $request)
    {
        if ($request->isMethod('post')) {

            //dd(17);
            Validator::make($request->all(), [

                'file' => 'required|mimes:csv,txt,xls,xlsx',
            ], [
                'file.mimes' => 'Only excel file allow to import.',
            ])->validate();
            Excel::import(new CustomerImport, $request->file('file')->store('temp'));
            return back()->with('success', 'Import successfully!');
        }
        return view('excel-import.customer_import');
    }


    public function eventImport(Request $request)
    {
        if ($request->isMethod('post')) {


            Validator::make($request->all(), [
                'event_type' => 'required',
                'event_name' => 'required',
                'event_month' => 'required',
                'event_year' => 'required',
                'file' => 'required|mimes:csv,txt,xls,xlsx',
            ], [
                'file.mimes' => 'Only excel file allow to import.',
            ])->validate();
            $form_inputs = $request->except('_token', '_method', 'file');
            Excel::import(new EventImport($form_inputs), $request->file('file')->store('temp'));
            return back()->with('success', 'Import successfully!');
        }

        return view('excel-import.event_import');
    }


    public function customerList(Request $request)
    {
        if ($request->ajax() && $request->input('ajaxData') == 1) {
            $data = Customer::where('status', '!=', 3);
            // ->orderBy('gm1.name', 'asc');
            // dd($data->get()->toArray());

            if ($request->input('order') == null) {
                $order = [
                    "column" => "0",
                    "dir" => "asc"
                ];
            } else {

                $order = $request->input('order');
            }

            // dd($request->input('order'));

            if (is_null($order)) {
                $data->orderByRaw('id desc');
            }
            return DataTables::of($data)
                /*:- add new column -:*/
                ->addColumn('action', function ($data) {
                    $action_buttion = '<div  class="text-nowrap btn-action text-center"><a data-toggle="tooltip" data-placement="top"  data-original-title="Edit"
                             href="' . url('admin.banner.edit', $data->id) . '" class="btn btn-xs btn-default"><i class="fa fa-edit "></i></a> </a></div>';

                    return $action_buttion;
                })

                ->editColumn('description', function ($data) {
                    return $data->description ?  Str::limit($data->description, 50, '...') : '';
                })

                /*:- edit column -:*/
                ->editColumn('brainsell_marketing', function ($data) {
                    $status = $data->brainsell_marketing == 1 ? 'Campaign' : 'Others';
                    $status_color = $data->brainsell_marketing == 1 ? 'text-center text-success' : 'text-center text-danger';

                    return  ' <p class="' . $status_color . '">' . $status . '</p>';
                })
                ->rawColumns(['action', 'brainsell_marketing', 'description'])

                /*:- add new html column -:*/
                ->filterColumn('brainsell_marketing', function ($query, $keyword) {
                    $query->whereRaw("if(brainsell_marketing =1, 'campaign', IF(brainsell_marketing = 0, 'others', null) ) like ?", ["%$keyword%"]);
                })

                ->addIndexColumn()
                ->make(true);
        }
        return view('excel-import.list');
    }

    public function customerReportList(Request $request)
    {
        $date = date('Y');
        if ($request->has('date')) {
            $date = $request->input('date');
        }
        // dd();
        $report = DB::table('customers')
            ->groupByRaw('month_name')
            ->orderBy('month_number')
            ->selectRaw("MONTH(last_invoice_date) AS month_number, MONTHNAME( STR_TO_DATE(MONTH(last_invoice_date), '%m') ) AS month_name, COUNT(*) AS total, SUM(brainsell_marketing = 0) AS other_users, SUM(brainsell_marketing = 1) AS campaign_users")
            ->whereRaw("year(last_invoice_date)='$date'")
            ->get();
        return view('excel-import.customer_report_list', compact('report'));
    }

    public function downloadReportList(Request $request)
    {
        $date = date('Y');
        if ($request->has('date')) {
            $date = $request->input('date');
        }

        $data = [];

        $report = DB::table('customers')
            ->groupByRaw('month_name')
            ->orderBy('month_number')
            ->selectRaw("MONTH(last_invoice_date) AS month_number, MONTHNAME( STR_TO_DATE(MONTH(last_invoice_date), '%m') ) AS month_name, COUNT(*) AS total, SUM(brainsell_marketing = 0) AS other_users, SUM(brainsell_marketing = 1) AS campaign_users")
            ->whereRaw("year(last_invoice_date)='$date'")
            ->get();

        if (count($report) == 0) {
            return back()->with('success', 'Data Not Found!');
        }
        view()->share(['report' => $report, 'date' => $date]);
        //return view('excel-import.download_report_list');
        $pdf = PDF::loadView('excel-import.download_report_list')->setOptions(['defaultFont' => 'sans-serif']);
        // download PDF file with download method
        return $pdf->download('pdf_file.pdf');
    }

    public function reportBarChart(Request $request)
    {
        $date = date('Y');
        if ($request->has('date')) {
            $date = $request->input('date');
        }

        $data = DB::table('customers')
            ->groupByRaw('month_name')
            ->orderBy('month_number')
            ->selectRaw("MONTH(last_invoice_date) AS month_number, MONTHNAME( STR_TO_DATE(MONTH(last_invoice_date), '%m') ) AS month_name, COUNT(*) AS total, SUM(brainsell_marketing = 0) AS other_users, SUM(brainsell_marketing = 1) AS campaign_users")
            ->whereRaw("year(last_invoice_date)='$date'")
            ->get();
        $total = count($data);
        $report = [];
        $report[] =
            ['Month', 'Total User', 'Campaign User', 'Other Source'];
        foreach ($data as $key => $value) {
            $report[] = [$value->month_name, (int)$value->total, (int)$value->campaign_users, (int)$value->other_users];
        }
        return view('excel-import.report_bar_chart', compact('report', 'total'));
    }
    public function downloadReportBarChart(Request $request)
    {

        $date = date('Y');
        if ($request->has('date')) {
            $date = $request->input('date');
        }

        $data = DB::table('customers')
            ->groupByRaw('month_name')
            ->orderBy('month_number')
            ->selectRaw("MONTH(last_invoice_date) AS month_number, MONTHNAME( STR_TO_DATE(MONTH(last_invoice_date), '%m') ) AS month_name, COUNT(*) AS total, SUM(brainsell_marketing = 0) AS other_users, SUM(brainsell_marketing = 1) AS campaign_users")
            ->whereRaw("year(last_invoice_date)='$date'")
            ->get();
        $total = count($data);
        $report = [];
        $report[] =
            ['Month', 'Total User', 'Campaign User', 'Other Source'];
        foreach ($data as $key => $value) {
            $report[] = [$value->month_name, (int)$value->total, (int)$value->campaign_users, (int)$value->other_users];
        }


        if (count($report) == 1) {
            return back()->with('toast', [
                'type' => 'success',
                'title' => 'success',
                'msg' => 'Data not found',
            ]);
        }
        view()->share(['report' => $report, 'total' => $total, 'date' => $date]);

        return view('excel-import.download_report_bar_chart');
        /*$pdf = PDF::loadView('excel-import.download_report_bar_chart')
            ->setPaper('a4', 'landscape')
            ->setOptions([
                'defaultFont' => 'sans-serif',
                'isJavascriptEnabled' => true,
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true
            ]);
        return $pdf->download('pdf_file.pdf');*/
    }

    public function reportPieChart(Request $request)
    {
        $year = date('Y');
        if ($request->has('year')) {
            $year = $request->input('year');
        }
        $month = date('F');
        // dd($month);
        if ($request->has('month')) {
            $month = $request->input('month');
        }

        $data = DB::table('customers')
            ->groupByRaw('month_name')
            ->orderBy('month_number')
            ->selectRaw("MONTH(last_invoice_date) AS month_number, MONTHNAME( STR_TO_DATE(MONTH(last_invoice_date), '%m') ) AS month_name, COUNT(*) AS total, SUM(brainsell_marketing = 0) AS other_users, SUM(brainsell_marketing = 1) AS campaign_users")
            ->whereRaw("year(last_invoice_date)='$year' AND MONTHNAME(STR_TO_DATE(MONTH(last_invoice_date),'%m') )='$month'")
            ->get();


        $total = count($data);
        $report = [];
        $report[] =
            // ['Total', 'Per Month'];
            ['Total', 'Per Month'];
        foreach ($data as $key => $value) {
            // $report[] = ['Total Users', (int)$value->total];
            $report[] = ['Brainsell Campaign Users', (int)$value->campaign_users];
            $report[] = ['Other Source Users', (int)$value->other_users];
        }
        return view('excel-import.report_pie_chart', compact('report', 'total'));
    }

    public function downloadReportPieChart(Request $request)
    {
        $year = date('Y');
        if ($request->has('year')) {
            $year = $request->input('year');
        }
        $month = date('F');
        // dd($month);
        if ($request->has('month')) {
            $month = $request->input('month');
        }

        $data = DB::table('customers')
            ->groupByRaw('month_name')
            ->orderBy('month_number')
            ->selectRaw("MONTH(last_invoice_date) AS month_number, MONTHNAME( STR_TO_DATE(MONTH(last_invoice_date), '%m') ) AS month_name, COUNT(*) AS total, SUM(brainsell_marketing = 0) AS other_users, SUM(brainsell_marketing = 1) AS campaign_users")
            ->whereRaw("year(last_invoice_date)='$year' AND MONTHNAME(STR_TO_DATE(MONTH(last_invoice_date),'%m') )='$month'")
            ->get();


        $total = count($data);
        $report = [];
        $report[] =
            // ['Total', 'Per Month'];
            ['Total', 'Per Month'];
        foreach ($data as $key => $value) {
            // $report[] = ['Total Users', (int)$value->total];
            $report[] = ['Brainsell Campaign Users', (int)$value->campaign_users];
            $report[] = ['Other Source Users', (int)$value->other_users];
        }

        if (count($report) == 0) {
            return back()->with('toast', [
                'type' => 'success',
                'title' => 'success',
                'msg' => 'Data not found',
            ]);
        }
        return view('excel-import.download_report_pie_chart', compact('report', 'total', 'year', 'month'));
    }


    public function updateCustomerReport()
    {
        $update
            = DB::statement("UPDATE customers SET `brainsell_marketing` = 1 WHERE `customer_address` =( SELECT DISTINCT events.address_line_1 FROM events WHERE customers.customer_address = events.address_line_1 and events.address_line_1 is not null )");

        return back()->with('toast', [
            'type' => 'success',
            'title' => 'success',
            'msg' => 'Customer data synchronization successfully!',
        ]);
    }

    public function carrierRoute(request $request)
    {

        $date = date('Y');
        if ($request->has('date')) {
            $date = $request->input('date');
        }

        if ($request->has('update')) {
            $update
                = DB::statement("Update customers set customers.`carrier_route` = (select events.carrier_route from events where customers.customer_address = events.address_line_1 limit 1 )");

            return back()->with('toast', [
                'type' => 'success',
                'title' => 'success',
                'msg' => 'Customer carrie route synchronization successfully!',
            ]);
        }

        // dd();
        $report = DB::table('customers')
            ->groupByRaw('carrier_route')
            ->orderBy('month_number')
            ->selectRaw("COUNT(*) AS total,`carrier_route`,MONTH(last_invoice_date) AS month_number, MONTHNAME( STR_TO_DATE(MONTH(last_invoice_date), '%m') ) AS month_name")
            ->whereRaw("year(last_invoice_date)='$date' and carrier_route is not null")
            ->get();

        // SELECT COUNT(*) AS total,`carrier_route`, MONTH(last_invoice_date) AS month_number, MONTHNAME( STR_TO_DATE(MONTH(last_invoice_date), '%m') ) AS month_name FROM `customers` where year(last_invoice_date)='2022' and carrier_route is not null GROUP by carrier_route order by month_number

        // dd($report);
        return view('excel-import.carrier_route', compact('report'));
    }
}
