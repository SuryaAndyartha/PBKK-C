<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function haloJuga()
    {
        return view('site.halo_juga');
    }
}