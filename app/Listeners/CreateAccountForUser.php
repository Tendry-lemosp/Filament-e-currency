<?php

namespace App\Listeners;

use App\Events\UserRegistered;
use App\Models\Account;
use App\Models\Devise;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CreateAccountForUser
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(UserRegistered $event): void
    {
        $user = $event->user;
        $devises = Devise::all();
        foreach ($devises as $devise) {
            Account::create([
                'number' => Account::generateAccountNumber(),
                'balance' => 0,
                'user_id' => $user->id,
                'devise_id' => $devise->id
            ]);
        }
    }
}
