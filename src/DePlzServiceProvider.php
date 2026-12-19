<?php

declare(strict_types=1);

namespace Pouya1364\DePlzLaravel;

use Illuminate\Support\ServiceProvider;

final class DePlzServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'de-plz');

        $this->publishes([__DIR__.'/../lang' => $this->app->langPath('vendor/de-plz')], 'de-plz-lang');
    }
}
