<?php

namespace App\Http\Controllers;

use App\Services\AccountService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function show(AccountService $service)
    {
        $accounts = $service->getAccountsWithDeviseAndLatestRate();
        return view('pages.auth.dashboard', compact('accounts'));
    }
}
