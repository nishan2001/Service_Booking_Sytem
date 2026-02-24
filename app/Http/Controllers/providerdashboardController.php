<?php

    namespace App\Http\Controllers;

    use Illuminate\Http\Request;

    class providerdashboardController extends Controller
    {
        public function index(){
        return view('provider.providerdashboard');
        }
    }

