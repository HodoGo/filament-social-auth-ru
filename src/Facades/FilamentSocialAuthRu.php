<?php

namespace HodoGo\FilamentSocialAuthRu\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \HodoGo\FilamentSocialAuthRu\FilamentSocialAuthRu
 */
class FilamentSocialAuthRu extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \HodoGo\FilamentSocialAuthRu\FilamentSocialAuthRu::class;
    }
}
