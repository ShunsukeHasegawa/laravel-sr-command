<?php

namespace Lazgram\LaravelSrCommand;

use Illuminate\Support\ServiceProvider;

class SrCommandServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->commands([
            Console\Commands\ServiceMakeCommand::class,
            Console\Commands\RepositoryInterfaceMakeCommand::class,
            Console\Commands\RepositoryMakeCommand::class,
        ]);
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        $this->publishes([
            __DIR__ . '/../stubs' => base_path('stubs'),
        ], 'laravel-sr-command-stubs');
    }
}
