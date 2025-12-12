<?php

use Shibashish\PdfReader\Facades\PDF;
use Shibashish\PdfReader\PdfGeneratorService;
use Shibashish\PdfReader\Exceptions\PdfGenerationException;
use Illuminate\Support\Facades\View;
use Illuminate\Http\Response;

it('can resolve pdf generator service', function () {
    $service = app('pdf-generator');
    expect($service)->toBeInstanceOf(PdfGeneratorService::class);
});

it('can generate pdf from html', function () {
    $pdf = PDF::loadHtml('<h1>Hello World</h1>');
    expect($pdf)->toBeInstanceOf(PdfGeneratorService::class);
    
    $output = $pdf->output();
    expect($output)->toBeString()
        ->and(strlen($output))->toBeGreaterThan(0)
        ->and(substr($output, 0, 4))->toBe('%PDF');
});

it('can generate pdf from view', function () {
    View::shouldReceive('exists')
        ->once()
        ->with('test.view')
        ->andReturn(true);
        
    View::shouldReceive('make')
        ->once()
        ->with('test.view', ['foo' => 'bar'])
        ->andReturn(new class {
            public function render() { return '<h1>View Content</h1>'; }
        });

    $pdf = PDF::loadView('test.view', ['foo' => 'bar']);
    
    expect($pdf)->toBeInstanceOf(PdfGeneratorService::class);
    expect($pdf->output())->toBeString();
});

it('can save pdf to file', function () {
    $path = sys_get_temp_dir() . '/test.pdf';
    
    PDF::loadHtml('<h1>Test</h1>')->save($path);
    
    expect(file_exists($path))->toBeTrue();
    expect(file_get_contents($path))->toContain('%PDF');
    
    unlink($path);
});

it('can download pdf', function () {
    $response = PDF::loadHtml('<h1>Test</h1>')->download('download.pdf');
    
    expect($response)->toBeInstanceOf(Response::class)
        ->and($response->headers->get('Content-Type'))->toBe('application/pdf')
        ->and($response->headers->get('Content-Disposition'))->toContain('attachment; filename="download.pdf"');
});

it('can stream pdf', function () {
    $response = PDF::loadHtml('<h1>Test</h1>')->stream('stream.pdf');
    
    expect($response)->toBeInstanceOf(Response::class)
        ->and($response->headers->get('Content-Type'))->toBe('application/pdf')
        ->and($response->headers->get('Content-Disposition'))->toContain('inline; filename="stream.pdf"');
});

it('can set paper size', function () {
    $pdf = PDF::loadHtml('<h1>Test</h1>')->setPaper('a4', 'landscape');
    
    // We can't easily assert the paper size on the output without parsing it, 
    // but we can ensure the method returns the instance and doesn't throw errors.
    expect($pdf)->toBeInstanceOf(PdfGeneratorService::class);
    
    // Verify internal state if possible, or just ensure it renders
    expect($pdf->output())->toBeString();
});

// Exception handling tests
it('throws exception on empty html', function () {
    expect(fn () => PDF::loadHtml(''))
        ->toThrow(PdfGenerationException::class, 'empty HTML');
});

it('throws exception on whitespace only html', function () {
    expect(fn () => PDF::loadHtml('   '))
        ->toThrow(PdfGenerationException::class, 'empty HTML');
});

it('throws exception on non-existent view', function () {
    View::shouldReceive('exists')
        ->once()
        ->with('non.existent.view')
        ->andReturn(false);
        
    expect(fn () => PDF::loadView('non.existent.view'))
        ->toThrow(PdfGenerationException::class, 'could not be found');
});

it('throws exception when save path is not writable', function () {
    // Skip on Windows as path permissions work differently
    if (DIRECTORY_SEPARATOR === '\\') {
        expect(true)->toBeTrue();
        return;
    }
    
    $invalidPath = '/root/forbidden/test.pdf';
    
    expect(fn () => PDF::loadHtml('<h1>Test</h1>')->save($invalidPath))
        ->toThrow(PdfGenerationException::class);
});

it('throws exception when directory creation fails', function () {
    // Use a path that cannot be created (e.g., under a file instead of directory)
    $tempFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'test-file-' . uniqid() . '.txt';
    file_put_contents($tempFile, 'test');
    
    $invalidPath = $tempFile . DIRECTORY_SEPARATOR . 'cannot-create' . DIRECTORY_SEPARATOR . 'test.pdf';
    
    $exceptionThrown = false;
    try {
        PDF::loadHtml('<h1>Test</h1>')->save($invalidPath);
    } catch (\Exception $e) {
        $exceptionThrown = true;
        // Accept both PdfGenerationException and ErrorException (Windows compatibility)
        $validException = $e instanceof PdfGenerationException || $e instanceof \ErrorException;
        expect($validException)->toBeTrue('Expected PdfGenerationException or ErrorException');
    } finally {
        if (file_exists($tempFile)) {
            unlink($tempFile);
        }
    }
    
    expect($exceptionThrown)->toBeTrue('Expected an exception to be thrown');
});

it('can handle complex html', function () {
    $html = '
        <!DOCTYPE html>
        <html>
        <head><title>Test</title></head>
        <body>
            <h1>Title</h1>
            <p>Paragraph with <strong>bold</strong> and <em>italic</em></p>
            <ul>
                <li>Item 1</li>
                <li>Item 2</li>
            </ul>
        </body>
        </html>
    ';
    
    $pdf = PDF::loadHtml($html);
    $output = $pdf->output();
    
    expect($output)->toBeString()
        ->and(strlen($output))->toBeGreaterThan(100);
});
