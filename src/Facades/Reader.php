<?php

namespace Shibashish\PdfReader\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string|null extractText(string $pdfPath, bool $keepFile = false, ?string $pages = null)
 * @method static string|null extractHtml(string $pdfPath, bool $keepFile = false, ?string $pages = null)
 * @method static array getInfo(string $pdfPath)
 * @method static array extractImages(string $pdfPath, bool $keepFiles = false, ?string $pages = null)
 * 
 * @see \Shibashish\PdfReader\PdfReaderService
 */
class Reader extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'pdf-reader';
    }
}
