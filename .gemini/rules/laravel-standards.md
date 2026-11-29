# Laravel Coding Standards — SPK TOPSIS Pemilihan Supplier

## Project Architecture

- **Framework**: Laravel 10/11 with Blade templating (MVC)
- **Frontend**: Bootstrap 5 (CDN or compiled via Vite)
- **Database**: MySQL with Eloquent ORM
- **PDF**: DomPDF (barryvdh/laravel-dompdf)
- **Testing**: PHPUnit (Laravel built-in)

## Naming Conventions

### Models (Singular, PascalCase)
- `User`, `Supplier`, `Kriteria`, `SubKriteria`, `Penilaian`, `HasilTopsis`, `JenisIkan`

### Controllers (Singular + Controller, Resource pattern)
- `SupplierController`, `KriteriaController`, `PenilaianController`, `HasilTopsisController`, `LaporanController`
- Use Resource Controllers (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) for CRUD.

### Migrations (snake_case, plural table names)
- `create_suppliers_table`, `create_kriterias_table`, `create_penilaians_table`, `create_hasil_topsis_table`

### Routes (kebab-case URIs)
- `GET /suppliers` → `SupplierController@index`
- `POST /penilaian/hitung` → `PenilaianController@hitungTopsis`
- `GET /laporan/cetak-pdf` → `LaporanController@cetakPdf`

### Views (dot notation, organized by feature)
- `resources/views/suppliers/index.blade.php`
- `resources/views/penilaian/index.blade.php`
- `resources/views/laporan/hasil.blade.php`

## Code Structure Rules

### Controllers
- Thin controllers. Business logic (especially TOPSIS calculation) goes in a **Service class**.
- Use Form Request classes for validation (`StoreSupplierRequest`, `StorePenilaianRequest`).
- Return views with compact data: `return view('suppliers.index', compact('suppliers'));`

### Models
- Define `$fillable` explicitly. Never use `$guarded = []`.
- Define relationships clearly: `hasMany`, `belongsTo`, `belongsToMany`.
- Use accessors/mutators when needed.

### TOPSIS Service (`app/Services/TopsisService.php`)
- All TOPSIS calculation steps in one dedicated service class.
- Each step is a separate method: `normalisasi()`, `terbobotNormalisasi()`, `solusiIdeal()`, `jarakSolusi()`, `nilaiPreferensi()`, `peringkat()`.
- Methods return arrays/collections, not modify state.
- Include PHPDoc comments explaining the mathematical formula for each step.

### Blade Templates
- Use `@extends('layouts.app')` for consistent layout.
- Use `@section('content')` for page content.
- Use `@include` for reusable components (sidebar, navbar).
- Use `@csrf` on every form. No exceptions.
- Use `old()` helper for form repopulation on validation error.
- Use `@error('field')` directive for inline error messages.

### Validation
- Always validate on server side. Client-side validation is a bonus, not a replacement.
- Validation rules in Form Request classes, not in controllers.
- Error messages in Indonesian.

## Testing Standards

### Feature Tests (Black Box)
- Test every route returns correct status code.
- Test CRUD operations create/update/delete records correctly.
- Test authentication (login required, redirect if not authenticated).
- Test PDF download returns correct content type.

### Unit Tests (White Box — TOPSIS Accuracy)
- Test `TopsisService` methods against known manual calculation results.
- Use the Ikan Salem 15-supplier dataset from `docs/topsis_dataset.json` as test fixture.
- Assert that system ranking matches manual ranking exactly.
- Assert intermediate values (normalized matrix, weighted matrix, ideal solutions, distances) match within tolerance of 0.0001.

## Database Rules

### Migrations
- Always include `down()` method for rollback.
- Use appropriate column types: `string` for names, `enum` or `string` for types, `decimal(8,4)` for TOPSIS scores.
- Add foreign key constraints with `onDelete('cascade')` where appropriate.

### Seeders
- Seed the 25 real suppliers from `docs/topsis_dataset.json`.
- Seed the 5 criteria with Likert scores and normalized weights.
- Seed sub-criteria (5 scales per criterion).
- Seed 8 fish types and supplier-fish availability mapping.
- Seed a sample penilaian for Ikan Salem as demo data.

## Security
- Authentication via Laravel's built-in auth (Breeze or manual).
- Middleware `auth` on all routes except login.
- CSRF protection on all forms.
- Eloquent prevents SQL injection by default — never use raw queries with user input.
- Escape output in Blade with `{{ }}` (not `{!! !!}`) unless rendering trusted HTML.
