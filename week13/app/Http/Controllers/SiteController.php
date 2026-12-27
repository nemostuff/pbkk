<?php

namespace App\Http\Controllers;

class SiteController extends Controller
{
    public function haloJuga()
    {
        // Titik pada nama view menandakan subfolder: site/halo_juga.blade.php
        return view('site.halo_juga');
    }
}
