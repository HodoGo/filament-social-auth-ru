<?php

namespace HodoGo\FilamentSocialAuthRu;

use Filament\Support\Assets\AlpineComponent;
use Filament\Support\Assets\Asset;
use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Facades\FilamentIcon;
use Illuminate\Filesystem\Filesystem;
use Livewire\Features\SupportTesting\Testable;
use Spatie\LaravelPackageTools\Commands\InstallCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use HodoGo\FilamentSocialAuthRu\Commands\FilamentSocialAuthRuCommand;
use HodoGo\FilamentSocialAuthRu\Testing\TestsFilamentSocialAuthRu;
use Illuminate\Support\Facades\Event;
use SocialiteProviders\Manager\SocialiteWasCalled;
use SocialiteProviders\Yandex\YandexExtendSocialite;

class FilamentSocialAuthRuServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-social-auth-ru';

    public static string $viewNamespace = 'filament-social-auth-ru';

    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package->name(static::$name)
            ->hasCommands($this->getCommands())
            ->hasRoute('web')
            ->hasInstallCommand(function (InstallCommand $command) {
                $command
                    ->publishConfigFile()
                    ->publishMigrations()
                    ->askToRunMigrations()
                    ->askToStarRepoOnGitHub('hodogo/filament-social-auth-ru');
            });

        $configFileName = $package->shortName();

        if (file_exists($package->basePath("/../config/{$configFileName}.php"))) {
            $package->hasConfigFile();
        }

        if (file_exists($package->basePath('/../database/migrations'))) {
            $package->hasMigrations($this->getMigrations());
        }

        if (file_exists($package->basePath('/../resources/lang'))) {
            $package->hasTranslations();
        }

        if (file_exists($package->basePath('/../resources/views'))) {
            $package->hasViews(static::$viewNamespace);
        }
    }

    public function packageRegistered(): void {}

    public function packageBooted(): void
    {
        // Asset Registration
        FilamentAsset::register(
            $this->getAssets(),
            $this->getAssetPackageName()
        );

        FilamentAsset::registerScriptData(
            $this->getScriptData(),
            $this->getAssetPackageName()
        );

        // Icon Registration
        FilamentIcon::register($this->getIcons());

        // Handle Stubs
        if (app()->runningInConsole()) {
            foreach (app(Filesystem::class)->files(__DIR__ . '/../stubs/') as $file) {
                $this->publishes([
                    $file->getRealPath() => base_path("stubs/filament-social-auth-ru/{$file->getFilename()}"),
                ], 'filament-social-auth-ru-stubs');
            }
        }

        Event::listen(SocialiteWasCalled::class, [YandexExtendSocialite::class, 'handle']);

        $this->loadViewsFrom(__DIR__.'/../resources/views', 'social-auth-ru');

        // Testing
        Testable::mixin(new TestsFilamentSocialAuthRu);
    }

    protected function getAssetPackageName(): ?string
    {
        return 'hodogo/filament-social-auth-ru';
    }

    /**
     * @return array<Asset>
     */
    protected function getAssets(): array
    {
        return [
            // AlpineComponent::make('filament-social-auth-ru', __DIR__ . '/../resources/dist/components/filament-social-auth-ru.js'),
            // Css::make('filament-social-auth-ru-styles', __DIR__ . '/../resources/dist/filament-social-auth-ru.css'),
            // Js::make('filament-social-auth-ru-scripts', __DIR__ . '/../resources/dist/filament-social-auth-ru.js'),
        ];
    }

    /**
     * @return array<class-string>
     */
    protected function getCommands(): array
    {
        return [
            FilamentSocialAuthRuCommand::class,
        ];
    }

    /**
     * @return array<string>
     */
    protected function getIcons(): array
    {
        return [];
    }

    /**
     * @return array<string>
     */
    protected function getRoutes(): array
    {
        return [];
    }

    /**
     * @return array<string, mixed>
     */
    protected function getScriptData(): array
    {
        return [];
    }

    /**
     * @return array<string>
     */
    protected function getMigrations(): array
    {
        $migrationsPath = $this->package->basePath('/../database/migrations');

    if (!is_dir($migrationsPath)) {
        return [];
    }
   
    return collect(scandir($migrationsPath))
        ->filter(fn ($file) => str_ends_with($file, '.php'))
        ->map(fn ($file) => str_replace('.php', '', $file))
        ->values()
        ->toArray();
    }
}
