<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NgolaDigitalController extends Controller
{
    public function index() {
        return view("site.ngola_digital.index");
    }
}
