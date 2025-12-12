<?php

namespace Shibashish\PdfReader\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Shibashish\PdfReader\PdfGeneratorService loadHtml(string $html)
 * @method static \Shibashish\PdfReader\PdfGeneratorService loadView(string $view, array $data = [])
 * @method static \Shibashish\PdfReader\PdfGeneratorService setPaper(string $size, string $orientation = 'portrait')
 * @method static string output()
 * @method static void save(string $path)
 * @method static \Illuminate\Http\Response download(string $filename = 'document.pdf')
 * @method static \Illuminate\Http\Response stream(string $filename = 'document.pdf')
 * 
 * @see \Shibashish\PdfReader\PdfGeneratorService
 */
class PDF extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'pdf-generator';
    }
}
