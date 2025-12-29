<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session; 


class localeC extends Controller
{
    public function switch(Request $request ,$lang)
    {
        if (in_array($lang, ['en', 'ps'])) {

            App::setLocale($lang);
            Session::put('locale', $lang);}
        return redirect()->back();
    }
}
