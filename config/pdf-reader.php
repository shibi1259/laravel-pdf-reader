<?php
return [

    'pdftotext_binary' => env('PDFTOTEXT_BINARY', 'pdftotext'),
    
    'pdftohtml_binary' => env('PDFTOHTML_BINARY', 'pdftohtml'),

    'pdfinfo_binary' => env('PDFINFO_BINARY', 'pdfinfo'),

    'pdfimages_binary' => env('PDFIMAGES_BINARY', 'pdfimages'),

    /*
    |--------------------------------------------------------------------------
    | Storage Paths
    |--------------------------------------------------------------------------
    |
    | Configure where temporary PDF files should be stored
    |
    */
    'storage_paths' => [
        'texts' => env('PDF_READER_TEXT_PATH', 'app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'pdf-reader' . DIRECTORY_SEPARATOR . 'texts'),
        'htmls' => env('PDF_READER_HTML_PATH', 'app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'pdf-reader' . DIRECTORY_SEPARATOR . 'htmls'),
        'images' => env('PDF_READER_IMAGE_PATH', 'app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'pdf-reader' . DIRECTORY_SEPARATOR . 'images'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Dompdf Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration options for PDF generation using Dompdf
    |
    */
    'dompdf' => [
        'remote_enabled' => env('DOMPDF_REMOTE_ENABLED', true),
        'html5_parser_enabled' => env('DOMPDF_HTML5_PARSER', true),
        'default_paper_size' => env('DOMPDF_PAPER_SIZE', 'A4'),
        'default_orientation' => env('DOMPDF_ORIENTATION', 'portrait'),
    ],

];
