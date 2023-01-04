<?php

namespace App\ViewComposers;


use Illuminate\Contracts\View\View;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingComposer
{

    public $request;
    /**
     * Bind data to the view.
     *
     * @param View $view
     * @return void
     */

    public function __construct(Request $request)
    {
        $this->request = $request;
    }


    public function compose(View $view)
    {
        $data = SiteSetting::find(1);
        $cartList = [];
        if (Auth()->check()) {
            // $cartList = Cart::with(['getProductList'])
            //     ->where('user_id', Auth()->user()->id)
            //     ->get();
        } else {
            if ($this->request->session()->has('temp_user_id')) {
                $temp_user_id = $this->request->session()->get('temp_user_id');

                $cartList = Cart::with(['getProductList'])
                    ->where('temp_user_id', $temp_user_id)
                    ->get();

                // $this->request->session()->forget('temp_user_id');
            }
        }

        $view->with('cartList', $cartList);
        $view->with('siteSetting', $data);
    }
}
