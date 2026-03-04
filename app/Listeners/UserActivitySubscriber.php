<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Registered;
use Illuminate\Events\Dispatcher;
use Illuminate\Support\Facades\Log;

class UserActivitySubscriber
{
    public function handleUserRegistered(Registered $event): void
    {
        Log::info('User created', [
            'user_id' => $event->user->id,
        ]);
    }

    public function handleUserLogin(Login $event): void
    {
        Log::info('User logged in', [
            'user_id' => $event->user->id,
        ]);
    }

    public function handleUserLogout(Logout $event): void
    {
        Log::info('User logged out', [
            'user_id' => $event->user->id,
        ]);
    }

    public function subscribe(Dispatcher $event): array
    {
        return [
            Registered::class => 'handleUserRegistered',
            Login::class => 'handleUserLogin',
            Logout::class => 'handleUserLogout'
        ];
        // $event->listen(Login::class, [UserActivitySubscriber::class, 'handleUserLogin']);
        // $event->listen(Logout::class, [UserActivitySubscriber::class, 'handleUserLogout']);
    }
}
