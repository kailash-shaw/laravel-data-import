<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;


class SiteSettingController extends Controller
{
    public $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if ($this->request->ajax() && $this->request->input('ajaxData') == 1) {
            $data = SiteSetting::where('status', '!=', 3);
            // ->orderBy('gm1.name', 'asc');
            // dd($data->get()->toArray());

            $order = $this->request->input('order');

            if (is_null($order)) {
                $data->orderByRaw('id desc');
            }
            return DataTables::of($data)
                /*:- add new column -:*/
                ->addColumn('action', function ($data) {
                    $action_buttion = '<div  class="text-nowrap btn-action text-center"><a data-toggle="tooltip" data-placement="top"  data-original-title="Edit"
                             href="' . route('admin.site-setting.edit', $data->id) . '" class="btn btn-xs btn-default"><i class="fa fa-edit "></i></a> '
                        . ' <a data-toggle="tooltip" data-placement="top"
                            title="Delete" data-href="' . route('admin.site-setting.destroy', $data->id) . '" class="btn btn-xs btn-default" href="javascript:;" onclick="destroyCategory(this)" ><i class="fa fa-trash "></i></a></div>';

                    return $action_buttion;
                })

                ->editColumn('description', function ($data) {
                    return $data->description ?  Str::limit($data->description, 50, '...') : '';
                })

                /*:- edit column -:*/
                ->editColumn('status', function ($data) {
                    $status = $data->status == '1' ? 'Active' : 'Inactive';
                    $status_color = $data->status == '1' ? 'text-center text-success' : 'text-center text-danger';

                    return  ' <p class="' . $status_color . '">' . $status . '</p>';
                })
                ->rawColumns(['action', 'status', 'description'])

                /*:- add new html column -:*/
                ->filterColumn('status', function ($query, $keyword) {
                    $query->whereRaw("if(status = '1' , 'Active' , IF(status = '2', 'Inactive', null) ) like ?", ["%$keyword%"]);
                })

                ->addIndexColumn()
                ->make(true);
        }

        return view('admin.site-setting.list');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.site-setting.site-setting');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store()
    {
        #validation
        $this->validation('store');
        $form_inputs = $this->request->except('_token', '_method', 'image');

        if ($this->request->hasFile('image')) {
            $files = $this->request->file('image');
            // foreach($files as $key=>$image){
            $img_name = uploadFile($files, 'siteSetting', null, []);

            $form_inputs['image'] = $img_name;

            //}
        }

        SiteSetting::create($form_inputs);
        return redirect()->route('admin.site-setting.index')->with('toast', [
            'type' => 'success',
            'title' => 'success',
            'msg' => 'Data added successfully.',
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $id = decodeC($id);
        $data = SiteSetting::findOrFail($id);
        return view('admin.site-setting.site-setting', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($id)
    {

        $id = decodeC($id);

        #validation
        $this->validation('update', $id);
        $form_inputs = $this->request->except('_token', '_method', 'logo');

        $update_data = SiteSetting::findOrFail($id);

        if ($this->request->hasFile('logo')) {
            $files = $this->request->file('logo');
            // foreach($files as $key=>$image){
            $img_name = uploadFile($files, 'siteSetting', $update_data->logo, []);

            $form_inputs['logo'] = $img_name;

            //}
        }
        if ($this->request->hasFile('footer_logo')) {
            $files = $this->request->file('footer_logo');
            // foreach($files as $key=>$image){
            $img_name = uploadFile($files, 'siteSetting', $update_data->footer_logo, ['thumb' => [null, 100]]);
            // dd($img_name);
            $update_data->footer_logo = $img_name;
            $form_inputs['footer_logo'] = $img_name;

            //}
        }
        $update_data->update($form_inputs);

        return redirect()->route('admin.site-setting.edit', encodeC($id))->with('toast', [
            'type' => 'success',
            'title' => 'success',
            'msg' => 'Data updated successfully.',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $delete_data = SiteSetting::findOrFail(decodeC($id));

        #delete existing file
        if ((!empty($delete_data->logo) || !is_null($delete_data->logo)) && $delete_data->logo !== '') {
            deleteImage('siteSetting', $delete_data->logo);
        }

        /***:- soft delete -:***/
        /* $delete_data->status = '3';
         $delete_data->save();*/

        /***:- hard delete -:***/
        $delete_data->delete();

        return response()->json([
            'status' => 1,
            'toast' => [
                'title' => 'success',
                'msg' => 'Data deleted successfully.',
                'type' => 'success'
            ]
        ]);
    }

    public function validation($type, $id = '')
    {
        switch ($type) {
            case 'store':
            case 'update':
                $rules = [
                    'site_name' => ['required'],

                    'logo' => 'mimes:jpeg,jpg,png|max:5048',
                    'footer_logo' => 'mimes:jpeg,jpg,png|max:5048',
                ];
                $message = [
                    //
                ];
                break;

            default:
                # code...
                break;
        }

        Validator::make($this->request->all(), $rules, $message)->validate();
    }
}
