<?php

namespace App\Services;

use App\Events\UserRegistered;
use App\Models\SocialAccount;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthService 
{
    public function handle(string $provider): User
    {
        return DB::transaction(function () use ($provider) {

            $socialUser = Socialite::driver($provider)->user();

            $socialAccount = SocialAccount::where([
                'provider' => $provider,
                'provider_id' => $socialUser->getId(),
            ])->first();

            if ($socialAccount) {
                return $socialAccount->user;
            }

            $user = User::where('email', $socialUser->getEmail())->first();

            if (!$user) {
                $user = $this->createUser($socialUser);

                UserRegistered::dispatch($user);
                
            }

            $this->linkProvider($user, $provider, $socialUser->getId());

            return $user;
        });
    }

    protected function createUser($socialUser): User
    {
        return User::create([
            'name' => $socialUser->getName() ?? $socialUser->getNickname(),
            'email' => $socialUser->getEmail(),
            'password' => Hash::make('password'),
        ]);
    }

    protected function linkProvider(User $user, string $provider, string $providerId): void
    {
        SocialAccount::create([
            'user_id' => $user->id,
            'provider' => $provider,
            'provider_id' => $providerId,
        ]);
    }
}