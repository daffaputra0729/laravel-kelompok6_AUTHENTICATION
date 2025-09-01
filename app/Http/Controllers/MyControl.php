<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Console\ViewMakeCommand;
use Illuminate\Http\Request;

class MyControl extends Controller
{
    public function index(){
        return view('home');
    }
         
    }
