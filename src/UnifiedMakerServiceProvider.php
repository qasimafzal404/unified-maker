<?php

namespace Qasim404\UnifiedMaker;

use Illuminate\Support\ServiceProvider;
use Qasim404\UnifiedMaker\Console\MakeUnified;

class UnifiedMakerServiceProvider extends ServiceProvider
{
    
    public function register()
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                MakeUnified::class,
            ]);
        }
    }

    
    public function boot()
    {
    }
}
