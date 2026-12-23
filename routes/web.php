<?php

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;

Route::middleware('web')->group(function () {
    Route::get('/auth/yandex/redirect', fn () =>
        Socialite::driver('yandex')->redirect()
    )->name('social-auth.yandex.redirect');

    Route::get('/auth/yandex/callback', function () {
        $user = Socialite::driver('yandex')->user();
        return response()->json([
            'id'    => $user->getId(),
            'email' => $user->getEmail(),
            'name'  => $user->getName(),
        ]);
    })->name('social-auth.yandex.callback');
});