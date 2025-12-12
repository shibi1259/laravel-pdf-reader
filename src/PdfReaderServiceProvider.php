<?php

namespace Shibashish\PdfReader;

use Illuminate\Support\ServiceProvider;

class PdfReaderServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/../config/pdf-reader.php', 'pdf-reader');

        $this->app->singleton('pdf-reader', function () {
            return new PdfReaderService;
        });

        $this->app->singleton('pdf-generator', function () {
            return new PdfGeneratorService;
        });
    }

    public function boot()
    {
        $this->publishes([
            __DIR__.'/../config/pdf-reader.php' => config_path('pdf-reader.php'),
        ], 'pdf-reader-config');
    }
}
