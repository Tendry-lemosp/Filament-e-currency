<?php

namespace App\Http\Controllers;

use App\Events\UserRegistered;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function show(){
        return view('pages.guest.register');
    }

    public function store(RegisterRequest $request)
    {
        $user = User::create($request->validated());
        UserRegistered::dispatch($user);
        Auth::login($user);
        $request->session()->regenerate();
        return to_route('dashboard');
    }
}
