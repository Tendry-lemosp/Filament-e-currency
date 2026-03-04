<?php

namespace App\Http\Controllers;

use App\Models\Devise;
use Illuminate\Http\Request;

class DeviseController extends Controller
{
    public function show()
    {
        $devises = Devise::all();
        return view('pages.auth.devises.list', compact('devises'));
    }
}
