<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Gate::define('manage-store', fn (User $user) => $user->isAdmin());
        ResetPassword::createUrlUsing(fn (User $user, string $token) => route('password.reset', ['token' => $token, 'email' => $user->getEmailForPasswordReset()]));
    }
}
