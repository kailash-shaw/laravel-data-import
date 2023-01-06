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

                'file' => 'required|mimes:xlsx, xls, csv',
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

    public function reportBarChart(Request $request)
    {
        // $sql = "SELECT MONTH(last_invoice_date) AS month_number, MONTHNAME( STR_TO_DATE(MONTH(last_invoice_date), '%m') ) AS month_name, COUNT(*) AS total, SUM(brainsell_marketing = 0) AS other_users, SUM(brainsell_marketing = 1) AS campaign_users FROM customers where year(last_invoice_date)='2022' GROUP BY MONTH(last_invoice_date) ORDER BY month_number";
        // $report = DB::select(DB::raw($sql));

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




        // dd($report);
        return view('excel-import.report_bar_chart', compact('report', 'total'));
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


    public function updateCustomerReport()
    {
        $update
            = DB::statement("UPDATE customers SET `brainsell_marketing` = 1 WHERE `customer_address` =( SELECT DISTINCT events.address_line_1 FROM events WHERE customers.customer_address = events.address_line_1 )");

        return back()->with('success', 'Customer data synchronization successfully!');
    }
}
