<?php

namespace Shibashish\PdfReader\Exceptions;

class InvalidPdfException extends PdfReaderException
{
    public static function fileNotFound(string $path): self
    {
        return new self("The file '{$path}' does not exist.");
    }

    public static function notAPdf(string $path): self
    {
        return new self("The file '{$path}' is not a valid PDF.");
    }

    public static function unreadable(string $path): self
    {
        return new self("The file '{$path}' is not readable.");
    }
}
