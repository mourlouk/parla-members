<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class SupportController
{    
    public function contact(): View
    {
        return view('support.contact');
    }

    public function faq(): View
    {
        return view('support.faq');
    }

    public function guides(): View
    {
        return view('support.guides');
    }
}