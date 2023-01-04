<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\BoardOfDirector;
use App\Models\Cms;
use App\Models\NewsLetterUser;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\UserFeedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class FrontendController extends Controller
{
    public $data = [];

    public function __construct()
    {
        $this->data['testimonials'] = Testimonial::where('status', '1')->get();
    }

    public function index()
    {

        $this->data['banners'] = Banner::where('status', '1')->get();

        return view('frontend.index', $this->data);
    }

    public function services($id = null)
    {

        // $data = [];
        if ($id == null) {
            $this->data['services'] = Service::where('status', '1')->get();

            return view('frontend.services', $this->data);
        } else {
            $this->data['services'] = Service::findOrFail(decodeC($id));

            return view('frontend.service_details', $this->data);
        }
    }
    public function management($id = null)
    {
        if ($id == null) {
            $this->data['bod'] = BoardOfDirector::where('status', '1')->get();
            return view('frontend.management', $this->data);
        } else {
            $this->data['bod'] = BoardOfDirector::findOrFail(decodeC($id));
            return view('frontend.management_details', $this->data);
        }
    }
    public function aboutUs()
    {

        $this->data['aboutUs'] = Cms::where('status', '1')->where('slug', 'about-us')->first();

        return view('frontend.aboutUs', $this->data);
    }
    public function contactUs()
    {
        $this->data['contactUs'] = Cms::where('status', '1')->where('slug', 'contact-us')->first();
        return view('frontend.contactUs', $this->data);
    }
    public function testimonial($id = null)
    {
        if ($id == null) {
            $this->data['testimonials'] = Testimonial::where('status', '1')->get();
            return view('frontend.testimonial', $this->data);
        } else {

            $this->data['testimonials'] = Testimonial::findOrFail(decodeC($id));
            return view('frontend.testimonial_details', $this->data);
        }
    }


    public function userFeedback(Request $request)
    {
        #validation
        Validator::make($request->all(), [
            'name' => ['required'],
            'email' => ['required'],
            'description' => ['required'],
        ], [])->validate();
        $form_inputs = $request->except('_token', '_method', 'image');

        UserFeedback::create($form_inputs);
        return redirect()->route('contactUs')->with('alt', [
            'type' => 'success',
            'title' => 'success',
            'msg' => 'Your feedback submitted successfully.',
        ]);
    }
    public function newsLetterPost(Request $request)
    {
        #validation
        Validator::make($request->all(), [

            'email' => ['required', 'email', Rule::unique('news_letter_users')],

        ], [])->validate();
        $form_inputs = $request->except('_token', '_method', 'image');

        NewsLetterUser::create($form_inputs);
        return back()->with('alt', [
            'type' => 'success',
            'title' => 'success',
            'msg' => 'Than you for subscribe us. We will send you the our latest upcoming updates.',
        ]);
    }
}
