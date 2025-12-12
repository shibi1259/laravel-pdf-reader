# PDF Reader & Generator for Laravel

[![Latest Version](https://img.shields.io/badge/version-1.0.0-blue.svg)](https://packagist.org/packages/shibashish/pdf-reader)
[![PHP Version](https://img.shields.io/badge/php-%5E8.2-purple.svg)](https://php.net)
[![Laravel Version](https://img.shields.io/badge/laravel-%5E10.0%7C%5E11.0%7C%5E12.0-red.svg)](https://laravel.com)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)

A comprehensive, production-ready Laravel package for **reading** and **generating** PDF files. Extract text, images, and metadata from PDFs using Poppler utilities, or create beautiful PDFs from HTML and Blade views using Dompdf.

---

## ✨ Features

### 📖 PDF Reading
- **Text Extraction** - Extract plain text with optional page ranges
- **HTML Conversion** - Convert PDFs to HTML preserving layout
- **Image Extraction** - Extract all embedded images
- **Metadata Retrieval** - Get PDF properties, page count, author, etc.

### 📝 PDF Generation
- **HTML to PDF** - Generate PDFs from HTML strings
- **Blade Views to PDF** - Convert Laravel views to PDFs
- **Custom Paper Sizes** - A4, Letter, Legal, or custom dimensions
- **Download/Stream** - Serve PDFs as downloads or display inline
- **Flexible Configuration** - Customize Dompdf settings

### 🛡️ Production Ready
- ✅ Comprehensive exception handling
- ✅ Input validation and security
- ✅ Cross-platform support (Windows, macOS, Linux)
- ✅ Full test coverage with Pest
- ✅ Type-safe with PHP 8.2+
- ✅ Laravel auto-discovery

---

## 📦 Installation

### Requirements
- PHP 8.2 or higher
- Laravel 10.0 or higher
- Poppler utilities (for PDF reading features)

### Install via Composer

```bash
composer require shibashish/pdf-reader
```

### Publish Configuration

```bash
php artisan vendor:publish --tag=pdf-reader-config
```

### Install Poppler Utilities

**Ubuntu/Debian:**
```bash
sudo apt-get install poppler-utils
```

**macOS:**
```bash
brew install poppler
```

**Windows:**
Download from [poppler-windows](https://github.com/oschwartz10612/poppler-windows/releases/) and add to PATH.

---

## 🚀 Quick Start

### PDF Reading

```php
use Shibashish\PdfReader\Facades\Reader;

// Extract text
$text = Reader::extractText('/path/to/document.pdf');

// Extract specific pages
$text = Reader::extractText('/path/to/document.pdf', pages: '1-5');

// Get PDF info
$info = Reader::getInfo('/path/to/document.pdf');
echo $info['Pages']; // Page count
```

### PDF Generation

```php
use Shibashish\PdfReader\Facades\PDF;

// Generate from HTML
$pdf = PDF::loadHtml('<h1>Hello World</h1>')->download('hello.pdf');

// Generate from Blade view
$pdf = PDF::loadView('invoice', ['data' => $invoiceData])
    ->setPaper('A4', 'portrait')
    ->download('invoice.pdf');
```

---

## 📖 PDF Reading Guide

### Import Facade

```php
use Shibashish\PdfReader\Facades\Reader;
```

### Extract Text

#### Basic Text Extraction

```php
$text = Reader::extractText('/path/to/document.pdf');
echo $text; // Plain text content
```

#### Extract Specific Pages

```php
// Pages 1-5
$text = Reader::extractText('/path/to/document.pdf', pages: '1-5');

// Single page
$text = Reader::extractText('/path/to/document.pdf', pages: '3');
```

#### Keep Temporary Files

```php
$text = Reader::extractText('/path/to/document.pdf', keepFile: true);
// File saved to: storage/app/public/pdf-reader/texts/
```

### Convert to HTML

```php
// Convert entire PDF
$html = Reader::extractHtml('/path/to/document.pdf');

// Convert specific pages
$html = Reader::extractHtml('/path/to/document.pdf', pages: '1-3');
```

### Extract Images

```php
// Extract all images
$images = Reader::extractImages('/path/to/document.pdf');

foreach ($images as $image) {
    echo $image['name'];  // Filename
    echo $image['path'];  // Full path
    $data = $image['data']; // Binary image data
}

// Keep image files
$images = Reader::extractImages('/path/to/document.pdf', keepFiles: true);
```

### Get PDF Metadata

```php
$info = Reader::getInfo('/path/to/document.pdf');

// Access metadata
$pages = $info['Pages'] ?? 0;
$author = $info['Author'] ?? 'Unknown';
$title = $info['Title'] ?? 'Untitled';
$creationDate = $info['CreationDate'] ?? '';
```

---

## 📝 PDF Generation Guide

### Import Facade

```php
use Shibashish\PdfReader\Facades\PDF;
```

### Generate from HTML

#### Simple HTML

```php
$pdf = PDF::loadHtml('<h1>Hello World</h1><p>Generated PDF</p>');
$output = $pdf->output(); // Get binary data
```

#### Complex HTML with Styling

```php
$html = '
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #333; }
        .invoice-table { width: 100%; border-collapse: collapse; }
        .invoice-table th, .invoice-table td { 
            border: 1px solid #ddd; 
            padding: 8px; 
        }
    </style>
</head>
<body>
    <h1>Invoice #12345</h1>
    <table class="invoice-table">
        <tr>
            <th>Item</th>
            <th>Price</th>
        </tr>
        <tr>
            <td>Product A</td>
            <td>$100</td>
        </tr>
    </table>
</body>
</html>
';

$pdf = PDF::loadHtml($html);
```

### Generate from Blade Views

```php
// resources/views/pdfs/invoice.blade.php
$pdf = PDF::loadView('pdfs.invoice', [
    'invoice' => $invoiceData,
    'customer' => $customerData,
    'items' => $items
]);
```

### Set Paper Size & Orientation

```php
// Standard sizes
$pdf = PDF::loadView('report', $data)
    ->setPaper('A4', 'landscape');

// Available: A4, Letter, Legal, A3, A5, etc.

// Custom size (width, height in points)
$pdf->setPaper([0, 0, 612, 792], 'portrait');
```

### Save PDF to File

```php
// Save to storage
$path = storage_path('app/pdfs/invoice-123.pdf');
PDF::loadView('invoice', $data)
    ->setPaper('A4', 'portrait')
    ->save($path);

if (file_exists($path)) {
    echo "PDF saved successfully!";
}
```

### Download PDF

```php
// In controller
public function downloadInvoice($id)
{
    $invoice = Invoice::findOrFail($id);
    
    return PDF::loadView('invoices.template', compact('invoice'))
        ->setPaper('A4', 'portrait')
        ->download("invoice-{$id}.pdf");
}
```

### Stream PDF (Display in Browser)

```php
// Display PDF in browser
public function viewInvoice($id)
{
    $invoice = Invoice::findOrFail($id);
    
    return PDF::loadView('invoices.template', compact('invoice'))
        ->stream("invoice-{$id}.pdf");
}
```

### Method Chaining

```php
return PDF::loadView('receipt', ['order' => $order])
    ->setPaper('A4', 'portrait')
    ->download('receipt.pdf');
```

---

## ⚙️ Configuration

### Configuration File

Edit `config/pdf-reader.php`:

```php
<?php

return [
    // Poppler binary paths (for PDF reading)
    'pdftotext_binary' => env('PDFTOTEXT_BINARY', 'pdftotext'),
    'pdftohtml_binary' => env('PDFTOHTML_BINARY', 'pdftohtml'),
    'pdfinfo_binary' => env('PDFINFO_BINARY', 'pdfinfo'),
    'pdfimages_binary' => env('PDFIMAGES_BINARY', 'pdfimages'),
    
    // Storage paths for temporary files
    'storage_paths' => [
        'texts' => 'app/public/pdf-reader/texts',
        'htmls' => 'app/public/pdf-reader/htmls',
        'images' => 'app/public/pdf-reader/images',
    ],
    
    // Dompdf options (for PDF generation)
    'dompdf' => [
        'remote_enabled' => env('DOMPDF_REMOTE_ENABLED', true),
        'html5_parser_enabled' => env('DOMPDF_HTML5_PARSER', true),
        'default_paper_size' => env('DOMPDF_PAPER_SIZE', 'A4'),
        'default_orientation' => env('DOMPDF_ORIENTATION', 'portrait'),
    ],
];
```

### Environment Variables

Add to `.env`:

```env
# Poppler binaries (optional, if not in PATH)
PDFTOTEXT_BINARY=/usr/bin/pdftotext
PDFTOHTML_BINARY=/usr/bin/pdftohtml
PDFINFO_BINARY=/usr/bin/pdfinfo
PDFIMAGES_BINARY=/usr/bin/pdfimages

# Dompdf settings
DOMPDF_REMOTE_ENABLED=true
DOMPDF_HTML5_PARSER=true
DOMPDF_PAPER_SIZE=A4
DOMPDF_ORIENTATION=portrait
```

---

## 🛡️ Exception Handling

### Exception Hierarchy

```
Exception
└── PdfReaderException (base)
    ├── InvalidPdfException (PDF reading errors)
    ├── BinaryNotFoundException (Missing Poppler binaries)
    └── PdfGenerationException (PDF generation errors)
```

### Handling Reading Exceptions

```php
use Shibashish\PdfReader\Facades\Reader;
use Shibashish\PdfReader\Exceptions\{
    InvalidPdfException,
    BinaryNotFoundException,
    PdfReaderException
};

try {
    $text = Reader::extractText($pdfPath);
    
} catch (InvalidPdfException $e) {
    // File doesn't exist, not readable, or invalid PDF
    Log::error('Invalid PDF', ['path' => $pdfPath, 'error' => $e->getMessage()]);
    return response()->json(['error' => 'Invalid PDF file'], 400);
    
} catch (BinaryNotFoundException $e) {
    // Poppler utilities not installed
    Log::critical('PDF binary missing', ['error' => $e->getMessage()]);
    return response()->json(['error' => 'Server configuration error'], 500);
    
} catch (PdfReaderException $e) {
    // General PDF processing error
    Log::error('PDF processing failed', ['error' => $e->getMessage()]);
    return response()->json(['error' => 'Failed to process PDF'], 500);
}
```

### Handling Generation Exceptions

```php
use Shibashish\PdfReader\Facades\PDF;
use Shibashish\PdfReader\Exceptions\PdfGenerationException;

try {
    $pdf = PDF::loadView('invoice', $data)->save($path);
    
} catch (PdfGenerationException $e) {
    // Empty HTML, missing view, render failure, or save error
    Log::error('PDF generation failed', [
        'error' => $e->getMessage(),
        'path' => $path
    ]);
    return response()->json(['error' => 'Failed to generate PDF'], 500);
}
```

---

## 🧪 Testing

Run package tests:

```bash
# Run all tests
php artisan test

# Run specific test file
vendor/bin/pest packages/shibashish/pdf-reader/tests/PdfGenerationTest.php
```

---

## 🔧 Troubleshooting

### Binary Not Found

**Error:** `BinaryNotFoundException: The required binary 'pdftotext' was not found`

**Solution:**
1. Install Poppler: `sudo apt-get install poppler-utils` (Ubuntu)
2. Or specify full path in `.env`: `PDFTOTEXT_BINARY=/usr/bin/pdftotext`

### Permission Denied

**Error:** `InvalidPdfException: The file is not readable`

**Solution:**
```bash
chmod 644 /path/to/file.pdf
```

### PDF Generation Fails

**Error:** `PdfGenerationException: Failed to render PDF`

**Solutions:**
- Check if HTML is valid
- Ensure view exists: `php artisan view:cache`
- Check Dompdf logs
- Verify image URLs are accessible if using remote images

---

## 💡 Best Practices

### 1. Always Handle Exceptions

```php
try {
    $result = Reader::extractText($path);
} catch (PdfReaderException $e) {
    Log::error('PDF error', ['message' => $e->getMessage()]);
}
```

### 2. Validate Input

```php
if (!file_exists($path) || !is_readable($path)) {
    throw new \InvalidArgumentException('Invalid file');
}
```

### 3. Use Page Ranges for Large PDFs

```php
// Extract first 10 pages only
$text = Reader::extractText($largePdf, pages: '1-10');
```

### 4. Optimize Generated PDFs

```php
// Use appropriate paper size
$pdf->setPaper('A4', 'portrait'); // Not 'Legal' for A4 content

// Minimize inline styles
// Use external CSS in views
```

---

## 📄 License

MIT License - see [LICENSE](LICENSE) file for details.

---

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

---

## 👤 Author

**Shibashish Mohapatra**
- Email: rnd.emp896@gmail.com

---

## 🙏 Credits

- [Poppler](https://poppler.freedesktop.org/) - PDF rendering library
- [Dompdf](https://github.com/dompdf/dompdf) - HTML to PDF converter
- [Laravel](https://laravel.com/) - The PHP Framework

---

**Made with ❤️ for the Laravel community**
