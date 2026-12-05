<?php

namespace HodoGo\FilamentSocialAuthRu\Commands;

use Illuminate\Console\Command;

class FilamentSocialAuthRuCommand extends Command
{
    public $signature = 'filament-social-auth-ru';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
