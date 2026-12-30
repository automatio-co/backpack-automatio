<?php

namespace Automatio\Backpack;

use Illuminate\Support\ServiceProvider;

class AutomatioBackpackServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'automatio-backpack');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'automatio-backpack');
        $this->publishes([__DIR__.'/../resources/views' => resource_path('views/vendor/automatio-backpack')], 'automatio-backpack-views');
        $this->publishes([__DIR__.'/../resources/lang' => $this->app->langPath('vendor/automatio-backpack')], 'automatio-backpack-translations');
    }
}
