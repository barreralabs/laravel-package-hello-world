<?php

namespace BarreraLabs\HelloWorld;

use Illuminate\Support\ServiceProvider;
use BarreraLabs\HelloWorld\Console\HelloWorldCommand;

class HelloWorldServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                HelloWorldCommand::class,
            ]);
        }
    }
}
