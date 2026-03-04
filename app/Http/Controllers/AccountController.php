<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function show()
    {
        $accounts = Account::where('user_id', Auth::user()->id)->get();
        return view('pages.auth.accounts.list', compact('accounts'));
    }
}
