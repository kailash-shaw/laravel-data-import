<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;


use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class AdminAuthController extends Controller
{
    public $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function home()
    {
        dd('admin-home');
    }
    public function loginRedirect()
    {
        return redirect()->route('admin.login');
    }
    public function login()
    {
        if ($this->request->isMethod('post')) {
            $this->validation('login');
            $credentials = $this->request->only('email', 'password');
            $credentials['status'] = 1;
            $remember_me = $this->request->has('remember') ? true : false;
            if (Auth::guard('admin')->attempt($credentials, $remember_me)) {

                $id = Auth::guard('admin')->user()->id;
                $admin = Admin::find($id);
                $admin->login_time =  Carbon::now();
                $admin->update();
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('admin.login')->withInput()->with([
                    'color' => 'danger',
                    'msg' => 'You have entered invalid username or password.'
                ]);
            }
        }
        return view('admin.auth.login');
    }


    public function logout()
    {
        Auth::guard('admin')->logout();
        return  redirect()->route('admin.login')->with(['color' => 'success', 'msg' => 'You have successfully logged out.']);
    }

    public function register()
    {

        if ($this->request->isMethod('post')) {
            $this->validation('register');
            $user_data = $this->request->except('_token', 'cpassword');
            $user_data['password'] = bcrypt($user_data['password']);
            $user_data['status'] = 1;
            $user = Admin::create($user_data);

            return  redirect()->route('admin.login')->with(['color' => 'success', 'msg' => 'You have successfully register.']);
        }

        return view('admin.auth.register');
    }

    public function changePassword()
    {
        if ($this->request->isMethod('post')) {
            $this->validation('changePassword');

            $hashedPassword = $this->request->input('current_pwd');

            if (Hash::check($hashedPassword, Auth::guard('admin')->user()->password)) {

                $user = Admin::find(Auth::guard('admin')->user()->id);
                $user->password = bcrypt($this->request->input('password'));
                $user->save();

                Auth::guard('admin')->logout();
                return redirect()->route('admin.login')->with(['color' => 'success', 'msg' => 'Your password has been changed successfully.']);
            } else {
                return  back()->withInput()->with('toast', [
                    'type' => 'error',
                    'title' => 'Error',
                    'msg' => 'Your old password not match.',
                ]);
            }
        }

        return view('admin.auth.change-password');
    }


    public function updateProfile()
    {
        $id = Auth()->guard('admin')->user()->id;
        if ($this->request->isMethod('post')) {
            $this->validation('updateProfile', $id);
            $form_inputs = $this->request->except('_token', '_method', 'profile_image');

            $update_data = Admin::findOrFail($id);

            if ($this->request->hasFile('profile_image')) {
                $files = $this->request->file('profile_image');
                // foreach($files as $key=>$image){
                $img_name = uploadFile($files, 'profile', $update_data->profile_image, []);

                $update_data->profile_image = $img_name;

                //}
            }

            // dd($update_data, $form_inputs);
            $update_data->update($form_inputs);

            return redirect()->route('admin.updateProfile')->with('toast', [
                'type' => 'success',
                'title' => 'success',
                'msg' => 'Your profile has been updated successfully.',
            ]);
        }
        $data = Auth()->guard('admin')->user();
        return view('admin.auth.update-profile', compact('data'));
    }

    public function forgotPassword()
    {
        return view('admin.auth.forgot-password');
    }

    public function resetPasswordLink()
    {
        return view('admin.auth.reset-password');
    }



    public function validation($type, $id = '')
    {
        switch ($type) {
            case 'register':
                $rules = [
                    'first_name' => ['required'],
                    'email' => ['required', 'email', Rule::unique('admins')->ignore($id)],
                    'phone' => 'digits:10',
                    'password' => 'required|min:8',
                    'cpassword' => 'required|same:password'
                ];
                $message = [
                    'first_name.required' => 'Please enter the first name.',
                    'cpassword.same' => 'The confirm password must be same as password.',
                ];
                break;

            case 'login':
                $rules = [
                    'email' => ['required', 'email', 'exists:admins'],
                    'password' => 'required',
                ];
                $message = [];
                break;

            case 'changePassword':
                $rules = [
                    'current_pwd' => 'required',
                    'password' => 'required|min:8',
                    'cpassword' => 'required|same:password',
                ];
                $message = [
                    'current_pwd.required' => 'Please fill your current password.',
                    'password.required' => 'Please fill new password.',
                    'cpassword.required' => 'Please fill confirm password.',
                ];
                break;

            case 'updateProfile':
                $rules = [

                    'email' => ['required', 'email', Rule::unique('admins')->ignore($id)],

                    'image' => 'mimes:jpeg,jpg,png|max:5048',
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
