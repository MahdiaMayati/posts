<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
class LocalizationController extends Controller
{
 public function switch($locale)
    {
        
        $supportedLocales = ['arabic', 'english'];

        if (in_array($locale, $supportedLocales)) {
            
        
            Session::put('locale', $locale);
        }
        
        return redirect()->back();
    }
}

