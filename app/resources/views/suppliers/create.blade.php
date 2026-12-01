@extends('layouts.app')

@section('title', 'Tambah Supplier')
@section('page_title', 'Tambah Supplier Baru')

@section('content')
<div class="surface-card p-4">
    <form action="{{ route('suppliers.store') }}" method="POST">
        @csrf
        @include('suppliers._form')

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="ph ph-check-circle"></i> Simpan Supplier
            </button>
            <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
