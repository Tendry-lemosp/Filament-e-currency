<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class AccountService
{
    public function getAccountsWithDeviseAndLatestRate()
    {
        return Auth::user()
            ->accounts()
            ->with([
                'devise',
                'devise.latestExchangeRate',
            ])
            ->get();
    }
}
