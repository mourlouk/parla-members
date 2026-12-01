<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class LegalController
{    
    public function cookies(): View
    {
        return view('legal.cookies');
    }

    public function privacy(): View
    {
        return view('legal.privacy');
    }

    public function terms(): View
    {
        return view('legal.terms');
    }
}
