<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class SupermercadoFakerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(Generator::class, function () {
            $faker = Factory::create(env('APP_FAKER_LOCALE'));
            $faker->addProvider(new SupermercadoFakerServiceProvider($faker));
            return $faker;
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
