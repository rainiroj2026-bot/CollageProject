<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Navlinkscontroller extends Controller
{
    public function home(){
        return view('home');
    }

    public function marketplace(){
        return view('marketplace');
    }

    public function services(){
        return view('services');
    }

    public function feed(){
        return view('feed');
    }

    public function marketplacecategory(){
        return view('marketplacecategory');
    }
}
