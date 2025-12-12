<?php

namespace Shibashish\PdfReader\Exceptions;

class PdfGenerationException extends PdfReaderException
{
    public static function emptyHtml(): self
    {
        return new self('Cannot generate PDF from empty HTML content.');
    }

    public static function viewNotFound(string $view): self
    {
        return new self("The view '{$view}' could not be found.");
    }

    public static function renderFailed(string $message): self
    {
        return new self("Failed to render PDF: {$message}");
    }

    public static function saveFailed(string $path, string $reason): self
    {
        return new self("Failed to save PDF to '{$path}': {$reason}");
    }
}
