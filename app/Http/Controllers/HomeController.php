<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $pets = Auth::check()
            ? Auth::user()->User::pets()->with(['type', 'photos'])->get()
            : collect();

        return view('/', compact('pets'));
    }
}