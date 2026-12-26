<?php

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;
use HodoGo\FilamentSocialAuthRu\Models\SocialAccount;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

Route::middleware('web')->group(function () {
    Route::get('/auth/yandex/redirect', fn () =>
        Socialite::driver('yandex')
            ->redirect()
    )->name('social-auth.yandex.redirect');

     Route::get('/auth/yandex/callback', function () {
        $yandexUser = Socialite::driver('yandex')->user();

        // Fallback для имени
        $name = $yandexUser->getName()
            ?: $yandexUser->getNickname()
            ?: 'Пользователь Яндекса';

        // Fallback для email (базовая защита, полноценный fallback — пункт 5)
        $email = $yandexUser->getEmail()
            ?: Str::slug($name) . '@yandex.placeholder';

        // Ищем существующую привязку
        $socialAccount = SocialAccount::where('provider', 'yandex')
            ->where('provider_id', $yandexUser->getId())
            ->first();

        if ($socialAccount) {
            // Пользователь уже привязан — логиним
            $user = $socialAccount->user;
        } else {
            // Ищем пользователя по email
            $user = \App\Models\User::where('email', $email)->first();

            if (!$user) {
                // Создаём нового пользователя
                $user = \App\Models\User::create([
                    'name' => $name,
                    'email' => $email,
                    'password' => Hash::make(Str::random(24)), // случайный пароль
                    'email_verified_at' => now(), // Яндекс уже подтвердил email
                ]);
            }

            // Привязываем соцсеть
            $user->socialAccounts()->create([
                'provider' => 'yandex',
                'provider_id' => $yandexUser->getId(),
                'provider_data' => [
                    'token' => $yandexUser->token,
                    'refresh_token' => $yandexUser->refreshToken,
                    'avatar' => $yandexUser->getAvatar(),
                ],
            ]);
        }

        Auth::login($user);

        return redirect('/admin');
    })->name('social-auth.yandex.callback');
});