<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Product_service extends Controller
{
    public function product() {
        return view('product');
    }

    public function service() {
        return view('service');
    }
}
