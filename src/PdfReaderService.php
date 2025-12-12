<?php

namespace Shibashish\PdfReader;

use Illuminate\Support\Facades\Process;
use Shibashish\PdfReader\Exceptions\BinaryNotFoundException;
use Shibashish\PdfReader\Exceptions\InvalidPdfException;
use Shibashish\PdfReader\Exceptions\PdfReaderException;

class PdfReaderService
{
    public function extractText(string $pdfPath, bool $keepFile = false, ?string $pages = null): ?string
    {
        $this->validatePdf($pdfPath);
        
        $binary = config('pdf-reader.pdftotext_binary', 'pdftotext');
        $output = storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'pdf-reader' . DIRECTORY_SEPARATOR . 'texts' . DIRECTORY_SEPARATOR . 'pdf-text-' . time() . '.txt');

        $this->ensureBinaryExists($binary);
        $this->ensureDirectoryExists($output);

        $command = [$binary];
        
        // Add page range if specified
        if ($pages !== null) {
            $command[] = '-f';
            $command[] = $this->parsePageStart($pages);
            $command[] = '-l';
            $command[] = $this->parsePageEnd($pages);
        }
        
        $command[] = $pdfPath;
        $command[] = $output;

        $result = Process::run($command);

        if ($result->failed()) {
            throw new PdfReaderException("Failed to extract text: " . $result->errorOutput());
        }

        if (file_exists($output)) {
            $text = file_get_contents($output);
            if (!$keepFile) {
                unlink($output);
            }

            return $text;
        }

        return null;
    }

    public function extractHtml(string $pdfPath, bool $keepFile = false, ?string $pages = null): ?string
    {
        $this->validatePdf($pdfPath);
        
        $binary = config('pdf-reader.pdftohtml_binary', 'pdftohtml');
        $output = storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'pdf-reader' . DIRECTORY_SEPARATOR . 'htmls' . DIRECTORY_SEPARATOR . 'pdf-html-' . time() . '.html');

        $this->ensureBinaryExists($binary);
        $this->ensureDirectoryExists($output);

        $command = [$binary, '-s', '-i', '-c', '-noframes'];
        
        // Add page range if specified
        if ($pages !== null) {
            $command[] = '-f';
            $command[] = $this->parsePageStart($pages);
            $command[] = '-l';
            $command[] = $this->parsePageEnd($pages);
        }
        
        $command[] = $pdfPath;
        $command[] = $output;

        $result = Process::run($command);

        if ($result->failed()) {
            throw new PdfReaderException("Failed to extract HTML: " . $result->errorOutput());
        }

        if (file_exists($output)) {
            $html = file_get_contents($output);
            if (!$keepFile) {
                unlink($output);
            }

            return $html;
        }

        return null;
    }

    public function getInfo(string $pdfPath): array
    {
        $this->validatePdf($pdfPath);
        
        $binary = config('pdf-reader.pdfinfo_binary', 'pdfinfo');
        
        $this->ensureBinaryExists($binary);

        $result = Process::run([$binary, $pdfPath]);

        if ($result->failed()) {
            throw new PdfReaderException("Failed to get PDF info: " . $result->errorOutput());
        }

        return $this->parseInfoOutput($result->output());
    }

    public function extractImages(string $pdfPath, bool $keepFiles = false, ?string $pages = null): array
    {
        $this->validatePdf($pdfPath);
        
        $binary = config('pdf-reader.pdfimages_binary', 'pdfimages');
        
        $this->ensureBinaryExists($binary);

        $outputDir = storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'pdf-reader' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR);
        $this->ensureDirectoryExists($outputDir . 'temp.txt'); // Create directory
        
        $outputPrefix = $outputDir . 'pdf-img-' . time();

        $command = [$binary];
        
        // Add page range if specified
        if ($pages !== null) {
            $command[] = '-f';
            $command[] = $this->parsePageStart($pages);
            $command[] = '-l';
            $command[] = $this->parsePageEnd($pages);
        }
        
        // Output all formats (jpg, png, etc.)
        $command[] = '-all';
        $command[] = $pdfPath;
        $command[] = $outputPrefix;

        $result = Process::run($command);

        if ($result->failed()) {
            throw new PdfReaderException("Failed to extract images: " . $result->errorOutput());
        }

        // Find all extracted images
        $images = glob($outputPrefix . '*');
        
        if (!$keepFiles) {
            // Return image data and delete files
            $imageData = [];
            foreach ($images as $imagePath) {
                $imageData[] = [
                    'name' => basename($imagePath),
                    'path' => $imagePath,
                    'data' => file_get_contents($imagePath),
                ];
                unlink($imagePath);
            }
            return $imageData;
        }

        // Return just the paths
        return array_map(function ($path) {
            return [
                'name' => basename($path),
                'path' => $path,
            ];
        }, $images);
    }

    protected function validatePdf(string $pdfPath): void
    {
        if (!file_exists($pdfPath)) {
            throw InvalidPdfException::fileNotFound($pdfPath);
        }

        if (!is_readable($pdfPath)) {
            throw InvalidPdfException::unreadable($pdfPath);
        }

        // Check PDF magic bytes (%PDF-)
        $handle = fopen($pdfPath, 'rb');
        $header = fread($handle, 5);
        fclose($handle);

        if ($header !== '%PDF-') {
            throw InvalidPdfException::notAPdf($pdfPath);
        }
    }

    protected function parsePageStart(string $pages): string
    {
        $this->validatePageRange($pages);
        
        // Handle formats like "1-5" or "3"
        if (str_contains($pages, '-')) {
            return explode('-', $pages)[0];
        }
        return $pages;
    }

    protected function parsePageEnd(string $pages): string
    {
        $this->validatePageRange($pages);
        
        // Handle formats like "1-5" or "3"
        if (str_contains($pages, '-')) {
            return explode('-', $pages)[1];
        }
        return $pages;
    }

    protected function validatePageRange(string $pages): void
    {
        // Validate format: single page (e.g., "3") or range (e.g., "1-5")
        if (!preg_match('/^\d+(-\d+)?$/', $pages)) {
            throw new InvalidPdfException(
                "Invalid page range format: '{$pages}'. Use format like '3' or '1-5'."
            );
        }

        // If it's a range, validate start < end
        if (str_contains($pages, '-')) {
            [$start, $end] = explode('-', $pages);
            if ((int)$start >= (int)$end) {
                throw new InvalidPdfException(
                    "Invalid page range: start page ({$start}) must be less than end page ({$end})."
                );
            }
        }
    }

    protected function parseInfoOutput(string $output): array
    {
        $lines = explode("\n", $output);
        $info = [];

        foreach ($lines as $line) {
            if (str_contains($line, ':')) {
                [$key, $value] = explode(':', $line, 2);
                $info[trim($key)] = trim($value);
            }
        }

        return $info;
    }

    protected function ensureDirectoryExists(string $path): void
    {
        $directory = dirname($path);
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }
    }

    protected function ensureBinaryExists(string $binary): void
    {
        // Check if binary runs with -v (version) flag.
        // Most poppler tools return 0 or 99 on version check, but if it fails completely (127), it's missing.
        
        $result = Process::run([$binary, '-v']);
        
        if ($result->failed() && $result->exitCode() === 127) {
             throw BinaryNotFoundException::make($binary);
        }
        
        // Fallback: if exit code is not 127 but still failed, it might be permission or other issue.
        // But for "existence", 127 is the standard "command not found" in shell.
        // However, Process::run might capture the shell error.
        
        // Let's also check if the output contains "not found" if exit code is generic error.
        if ($result->failed() && (str_contains(strtolower($result->errorOutput()), 'not found') || str_contains(strtolower($result->errorOutput()), 'is not recognized'))) {
             throw BinaryNotFoundException::make($binary);
        }
    }
}
