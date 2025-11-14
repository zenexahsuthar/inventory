<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class interviewController extends Controller
{
    public function form()
    {
        return view("interview");
    }
}
