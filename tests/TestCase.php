<?php

namespace Shibashish\PdfReader\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Shibashish\PdfReader\PdfReaderServiceProvider;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app)
    {
        return [
            PdfReaderServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app)
    {
        return [
            'PdfReader' => \Shibashish\PdfReader\Facades\Reader::class,
            'PDF' => \Shibashish\PdfReader\Facades\PDF::class,
        ];
    }

    protected function getEnvironmentSetUp($app)
    {
        // Setup default configuration
        $app['config']->set('pdf-reader.pdftotext_binary', 'pdftotext');
        $app['config']->set('pdf-reader.pdftohtml_binary', 'pdftohtml');
        $app['config']->set('pdf-reader.pdfinfo_binary', 'pdfinfo');
        $app['config']->set('pdf-reader.pdfimages_binary', 'pdfimages');
    }
}
