<?php
namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\ClientRegistration;
use App\Models\Review;
use App\Models\WhatWeDo;

class AboutUsController extends Controller
{
    public function index()
    {
        $certificates            = Certificate::get();
        $certificatesCount       = Certificate::count();
        $ReviewsCount            = Review::count();
        $ClientRegistrationCount = ClientRegistration::count();

        $whatwedo = WhatWeDo::get();
        return view('AboutUs', compact('certificates', 'whatwedo', 'certificatesCount', 'ReviewsCount', 'ClientRegistrationCount'));
    }
}
