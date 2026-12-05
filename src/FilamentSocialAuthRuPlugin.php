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
        // Пункт 3 роадмапа: render hooks для кнопок на странице логина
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
