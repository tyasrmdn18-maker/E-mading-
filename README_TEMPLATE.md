# Template Laravel iConstruction

## Struktur Template yang Telah Dibuat

### 1. Layout Utama
- **Lokasi**: `resources/views/layouts/app.blade.php`
- **Fungsi**: Template dasar dengan header, footer, dan area konten dinamis

### 2. Partials
- **Header**: `resources/views/partials/header.blade.php`
- **Footer**: `resources/views/partials/footer.blade.php`

### 3. Components
- **Hero Section**: `resources/views/components/hero-section.blade.php`

### 4. Controller
- **HomeController**: `app/Http/Controllers/HomeController.php`
- **Routes**: `routes/web.php`

## Cara Menggunakan Template

### 1. Membuat Halaman Baru
```php
// Di resources/views/nama-halaman.blade.php
@extends('layouts.app')

@section('title', 'Judul Halaman')
@section('description', 'Deskripsi halaman')

@section('content')
    <!-- Konten halaman -->
@endsection
```

### 2. Menggunakan Hero Component
```php
<x-hero-section 
    :title="'Judul Custom'" 
    :description="'Deskripsi custom'"
    :showStats="false" 
/>
```

### 3. Menambah Route Baru
```php
// Di routes/web.php
Route::get('/halaman-baru', [HomeController::class, 'halamanBaru'])->name('halaman.baru');

// Di HomeController.php
public function halamanBaru()
{
    return view('halaman-baru');
}
```

## File yang Perlu Diupdate

### 1. Pindahkan Asset
- Pindahkan semua file dari `public/assets/` ke `public/`
- Update path di template jika diperlukan

### 2. Buat Halaman Lainnya
Buat file blade untuk:
- `about.blade.php`
- `services.blade.php` 
- `projects.blade.php`
- `team.blade.php`
- `contact.blade.php`
- `quote.blade.php`
- `terms.blade.php`
- `privacy.blade.php`

### 3. Template Halaman Standar
```php
@extends('layouts.app')

@section('title', 'Nama Halaman - iConstruction')
@section('description', 'Deskripsi halaman')

@section('content')
    <x-hero-section 
        :title="'Judul Halaman'" 
        :description="'Deskripsi halaman'"
        :showStats="false" 
    />
    
    <!-- Konten halaman lainnya -->
@endsection
```

## Keuntungan Template Ini

1. **Modular**: Komponen dapat digunakan ulang
2. **SEO Friendly**: Meta tags dinamis
3. **Maintainable**: Struktur yang terorganisir
4. **Laravel Standard**: Mengikuti konvensi Laravel
5. **Responsive**: Bootstrap terintegrasi

## Next Steps

1. Buat halaman-halaman yang belum ada
2. Implementasikan form handling untuk contact dan quote
3. Tambahkan database models jika diperlukan
4. Setup email untuk newsletter dan contact form