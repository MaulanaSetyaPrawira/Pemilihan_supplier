@extends('layouts.app')

@section('title', 'Edit Supplier')
@section('page_title', 'Edit Data Supplier')

@section('content')
<div class="surface-card p-4">
    <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
        @csrf
        @method('PUT')
        @include('suppliers._form')

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="ph ph-check-circle"></i> Simpan Perubahan
            </button>
            <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
