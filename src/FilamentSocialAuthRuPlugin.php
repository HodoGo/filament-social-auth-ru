<?php

namespace HodoGo\FilamentSocialAuthRu;

use Filament\Contracts\Plugin;
use Filament\Panel;

class FilamentSocialAuthRuPlugin implements Plugin
{
    public function getId(): string
    {
        return 'filament-social-auth-ru';
    }

    public function register(Panel $panel): void
    {
        $panel->renderHook(
            'panels::auth.login.form.after',
            fn () => view('social-auth-ru::login-buttons')
        );
    }

    public function boot(Panel $panel): void
    {
        //
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }
}
