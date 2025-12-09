<?php

use Illuminate\Support\Facades\Process;
use Shibashish\PdfReader\Facades\PdfReader;
use Shibashish\PdfReader\Exceptions\PdfReaderException;
use Shibashish\PdfReader\Exceptions\InvalidPdfException;
use Shibashish\PdfReader\Exceptions\BinaryNotFoundException;

test('extract text runs correct command', function () {
    Process::fake([
        '*' => Process::result('Extracted Text Content'),
    ]);

    // Create a mock PDF file
    $tempPdf = tempnam(sys_get_temp_dir(), 'test') . '.pdf';
    file_put_contents($tempPdf, '%PDF-test content');

    $text = PdfReader::extractText($tempPdf);

    Process::assertRan(function ($process, $result) {
        return str_contains($process->command(), 'pdftotext');
    });

    unlink($tempPdf);
});

test('extract text with page range', function () {
    Process::fake([
        '*' => Process::result(''),
    ]);

    $tempPdf = tempnam(sys_get_temp_dir(), 'test') . '.pdf';
    file_put_contents($tempPdf, '%PDF-test content');

    PdfReader::extractText($tempPdf, pages: '1-5');

    Process::assertRan(function ($process) {
        $cmd = $process->command();
        return str_contains($cmd, '-f') && str_contains($cmd, '-l');
    });

    unlink($tempPdf);
});

test('get info returns parsed data', function () {
    Process::fake([
        '*' => Process::result("Title: Test PDF\nAuthor: John Doe\nPages: 10"),
    ]);

    $tempPdf = tempnam(sys_get_temp_dir(), 'test') . '.pdf';
    file_put_contents($tempPdf, '%PDF-test content');

    $info = PdfReader::getInfo($tempPdf);

    expect($info)->toHaveKey('Title')
        ->and($info['Title'])->toBe('Test PDF')
        ->and($info)->toHaveKey('Author')
        ->and($info['Author'])->toBe('John Doe');

    unlink($tempPdf);
});

test('throws exception if file not found', function () {
    expect(fn () => PdfReader::extractText('/non/existent/file.pdf'))
        ->toThrow(InvalidPdfException::class, 'does not exist');
});

test('throws exception if not a pdf', function () {
    $tempFile = tempnam(sys_get_temp_dir(), 'test') . '.txt';
    file_put_contents($tempFile, 'This is not a PDF');

    try {
        expect(fn () => PdfReader::extractText($tempFile))
            ->toThrow(InvalidPdfException::class, 'not a valid PDF');
    } finally {
        unlink($tempFile);
    }
});

test('throws exception on failure', function () {
    Process::fake([
        '*' => Process::result(errorOutput: 'Error occurred')->exitCode(1),
    ]);

    $tempPdf = tempnam(sys_get_temp_dir(), 'test') . '.pdf';
    file_put_contents($tempPdf, '%PDF-test content');

    try {
        expect(fn () => PdfReader::extractText($tempPdf))
            ->toThrow(PdfReaderException::class);
    } finally {
        unlink($tempPdf);
    }
});

test('throws exception if binary missing', function () {
    Process::fake([
        'pdftotext -v' => Process::result()->exitCode(127),
    ]);

    $tempPdf = tempnam(sys_get_temp_dir(), 'test') . '.pdf';
    file_put_contents($tempPdf, '%PDF-test content');

    try {
        expect(fn () => PdfReader::extractText($tempPdf))
            ->toThrow(BinaryNotFoundException::class);
    } finally {
        unlink($tempPdf);
    }
});

test('creates output directory', function () {
    Process::fake([
        '*' => Process::result('content'),
    ]);

    $tempPdf = tempnam(sys_get_temp_dir(), 'test') . '.pdf';
    file_put_contents($tempPdf, '%PDF-test content');

    PdfReader::extractText($tempPdf);

    $path = storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'pdf-reader');
    expect($path)->toBeDirectory();

    unlink($tempPdf);
});

test('extract images returns array', function () {
    Process::fake([
        '*' => Process::result(''),
    ]);

    $tempPdf = tempnam(sys_get_temp_dir(), 'test') . '.pdf';
    file_put_contents($tempPdf, '%PDF-test content');

    $images = PdfReader::extractImages($tempPdf);

    expect($images)->toBeArray();
    
    Process::assertRan(function ($process) {
        return str_contains($process->command(), 'pdfimages');
    });

    unlink($tempPdf);
});
