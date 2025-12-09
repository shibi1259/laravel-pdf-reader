<?php
namespace Shibashish\PdfReader\Facades;

use Illuminate\Support\Facades\Facade;

class PdfReader extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'pdf-reader';
    }
}
