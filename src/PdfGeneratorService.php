<?php

namespace Shibashish\PdfReader;

use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\View;
use Shibashish\PdfReader\Exceptions\PdfGenerationException;

class PdfGeneratorService
{
    protected Dompdf $dompdf;

    protected Options $options;

    public function __construct()
    {
        $this->options = new Options;
        $this->options->set('isRemoteEnabled', config('pdf-reader.dompdf.remote_enabled', true));
        $this->options->set('isHtml5ParserEnabled', config('pdf-reader.dompdf.html5_parser_enabled', true));

        $this->dompdf = new Dompdf($this->options);
    }

    public function loadHtml(string $html): self
    {
        if (empty(trim($html))) {
            throw PdfGenerationException::emptyHtml();
        }

        try {
            $this->dompdf->loadHtml($html);
            return $this->render();
        } catch (\Exception $e) {
            throw PdfGenerationException::renderFailed($e->getMessage());
        }
    }

    public function loadView(string $view, array $data = []): self
    {
        if (!View::exists($view)) {
            throw PdfGenerationException::viewNotFound($view);
        }

        try {
            $html = View::make($view, $data)->render();
            $this->loadHtml($html);
            // Set default paper size if not already set
            $this->setPaper(
                config('pdf-reader.dompdf.default_paper_size', 'A4'),
                config('pdf-reader.dompdf.default_orientation', 'portrait')
            );

            return $this;
        } catch (PdfGenerationException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw PdfGenerationException::renderFailed($e->getMessage());
        }
    }

    public function setPaper(string $size = 'A4', string $orientation = 'portrait'): self
    {
        $this->dompdf->setPaper($size, $orientation);

        return $this;
    }

    public function render(): self
    {
        try {
            $this->dompdf->render();
        } catch (\Exception $e) {
            throw PdfGenerationException::renderFailed($e->getMessage());
        }

        return $this;
    }

    public function output(): string
    {
        // Ensure rendered
        if (! $this->dompdf->getCanvas()) {
            $this->render();
        }

        return $this->dompdf->output();
    }

    public function save(string $path): self
    {
        $this->ensureDirectoryExists($path);
        
        try {
            $output = $this->output();
            
            if (file_put_contents($path, $output) === false) {
                throw PdfGenerationException::saveFailed($path, 'Failed to write file');
            }
        } catch (PdfGenerationException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw PdfGenerationException::saveFailed($path, $e->getMessage());
        }
        
        return $this;
    }

    public function download(string $filename = 'document.pdf'): Response
    {
        return new Response($this->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }

    public function stream(string $filename = 'document.pdf'): Response
    {
        return new Response($this->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$filename.'"',
        ]);
    }

    public function getDompdf(): Dompdf
    {
        return $this->dompdf;
    }

    protected function ensureDirectoryExists(string $path): void
    {
        $directory = dirname($path);
        if (! is_dir($directory)) {
            if (!mkdir($directory, 0755, true) && !is_dir($directory)) {
                throw PdfGenerationException::saveFailed($path, "Failed to create directory: {$directory}");
            }
        }
    }
}
