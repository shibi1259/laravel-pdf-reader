<?php

namespace Shibashish\PdfReader\Exceptions;

class BinaryNotFoundException extends PdfReaderException
{
    public static function make(string $binary): self
    {
        return new self("The required binary '{$binary}' was not found or is not executable.");
    }
}
