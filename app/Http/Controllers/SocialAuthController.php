<?php

namespace App\Http\Controllers;

use App\Services\SocialAuthService;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    protected array $supportedProviders = ['google', 'facebook', 'github'];

    public function __construct(protected readonly SocialAuthService $socialAuthService) {}

    public function redirect(string $provider)
    {
        if (!in_array($provider, $this->supportedProviders)) {
            abort(404);
        }

        return Socialite::driver($provider)->redirect();
    }

    public function callback(string $provider)
    {
        if (!in_array($provider, $this->supportedProviders)) {
            abort(404);
        }

        try {
            $user = $this->socialAuthService->handle($provider);

            Auth::login($user);

            return redirect()->route('dashboard');
        } catch (\Throwable $e) {
            return redirect()->route('guest.show')
                ->with('error', 'Erreur d’authentification.');
        }
    }
}
