# Publishing Guide: shibashish/pdf-reader Package

Complete guide to publish and use this package in other Laravel projects.

---

## Option 1: Use via GitHub (Recommended for Private Use)

### Step 1: Create Git Repository

```bash
cd packages/shibashish/pdf-reader

# Initialize git
git init

# Add all files
git add .

# Initial commit
git commit -m "Initial release of PDF Reader package"
```

### Step 2: Create GitHub Repository

1. Go to [GitHub](https://github.com/new)
2. Create a new repository named `laravel-pdf-reader`
3. **Don't** initialize with README (we already have one)

### Step 3: Push to GitHub

```bash
# Add remote
git remote add origin https://github.com/YOUR-USERNAME/laravel-pdf-reader.git

# Push to GitHub
git branch -M main
git push -u origin main
```

### Step 4: Create a Release (Optional but Recommended)

1. Go to your GitHub repository
2. Click "Releases" → "Create a new release"
3. Tag: `v1.0.0`
4. Title: `v1.0.0 - Initial Release`
5. Description: Copy from README features section
6. Click "Publish release"

### Step 5: Use in Other Laravel Projects

In your other Laravel project's `composer.json`:

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/YOUR-USERNAME/laravel-pdf-reader.git"
        }
    ],
    "require": {
        "shibashish/pdf-reader": "^1.0"
    }
}
```

Then install:

```bash
composer install
```

---

## Option 2: Publish to Packagist (Public Package)

### Step 1: Create GitHub Repository (Same as Option 1)

Follow Steps 1-4 from Option 1 above.

### Step 2: Submit to Packagist

1. Go to [Packagist.org](https://packagist.org/)
2. Sign in with GitHub
3. Click "Submit" in top menu
4. Enter repository URL: `https://github.com/YOUR-USERNAME/laravel-pdf-reader`
5. Click "Check" → "Submit"

### Step 3: Set Up Auto-Update Hook

1. In your GitHub repository, go to Settings → Webhooks
2. Packagist will show you the webhook URL
3. Add webhook to auto-update package on new releases

### Step 4: Use in Any Laravel Project

Once on Packagist, anyone can install via:

```bash
composer require shibashish/pdf-reader
```

---

## Option 3: Local Path (Development/Testing)

For local testing across projects on the same machine:

### In Your Other Laravel Project's composer.json:

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "../pdf-reader/packages/shibashish/pdf-reader"
        }
    ],
    "require": {
        "shibashish/pdf-reader": "@dev"
    }
}
```

Then:

```bash
composer install
```

This creates a symlink to your local package.

---

## Post-Installation Steps (In Any New Project)

### 1. Publish Configuration

```bash
php artisan vendor:publish --tag=pdf-reader-config
```

### 2. Configure Environment (.env)

```env
PDFTOTEXT_BINARY=pdftotext
PDFTOHTML_BINARY=pdftohtml
PDFINFO_BINARY=pdfinfo
PDFIMAGES_BINARY=pdfimages
```

### 3. Verify Installation

```bash
php artisan tinker
```

```php
use Shibashish\PdfReader\Facades\PdfReader;

// Test if facade is registered
PdfReader::class;
// Should return: "Shibashish\PdfReader\Facades\PdfReader"
```

---

## Version Management

### Creating New Releases (For GitHub/Packagist)

```bash
# Make changes to code
git add .
git commit -m "Add feature X"

# Tag new version
git tag v1.1.0

# Push changes and tags
git push origin main
git push --tags
```

### Semantic Versioning

- **v1.0.0** - Initial stable release
- **v1.0.1** - Bug fixes only
- **v1.1.0** - New features (backward compatible)
- **v2.0.0** - Breaking changes

---

## Package Updates in Client Projects

### Update to Latest Version

```bash
composer update shibashish/pdf-reader
```

### Update to Specific Version

```json
{
    "require": {
        "shibashish/pdf-reader": "^1.2.0"
    }
}
```

```bash
composer update shibashish/pdf-reader
```

---

## Recommended: Add .gitignore to Package

Create `packages/shibashish/pdf-reader/.gitignore`:

```
/vendor
composer.lock
.phpunit.result.cache
.DS_Store
Thumbs.db
```

---

## Quick Start Example (For Package Users)

After installation in a new Laravel project:

```php
<?php

namespace App\Http\Controllers;

use Shibashish\PdfReader\Facades\PdfReader;
use Illuminate\Http\Request;

class PdfController extends Controller
{
    public function extractText(Request $request)
    {
        $pdfFile = $request->file('pdf');
        $path = $pdfFile->store('temp');
        $fullPath = storage_path('app/' . $path);
        
        try {
            $text = PdfReader::extractText($fullPath);
            return response()->json(['text' => $text]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        } finally {
            @unlink($fullPath);
        }
    }
}
```

---

## Support & Contribution

### Bug Reports

File issues on GitHub: `https://github.com/YOUR-USERNAME/laravel-pdf-reader/issues`

### Pull Requests

1. Fork the repository
2. Create feature branch: `git checkout -b feature/new-feature`
3. Commit changes: `git commit -m "Add new feature"`
4. Push: `git push origin feature/new-feature`
5. Create Pull Request on GitHub

---

## Summary

**Best for most users:** Option 1 (GitHub) or Option 2 (Packagist)  
**Best for testing:** Option 3 (Local Path)

Your package is production-ready and can be used immediately! 🚀
