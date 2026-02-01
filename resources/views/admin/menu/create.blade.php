@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class= "fas fa-plus mr-2"></i>
    {{ $title }}
</h1>
<div class = "card">
    <div class = "card-header bg-primary">
            <a href="{{ route('menu') }}" class="btn btn-sm btn-success">
            <i class="fas fa-arrow-left mr-2"></i>    
            Kembali</a>
        </div>
<div class="card">
    <div class="card-body">
        <form action="{{ route('menuStore') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">

                {{-- Nama Menu --}}
                <div class="col-xl-6 mb-3">
                    <label class="form-label">
                        <span class="text-danger">*</span> Nama Menu
                    </label>
                    <input type="text" name="nama"
                        class="form-control @error('nama') is-invalid @enderror"
                        value="{{ old('nama') }}">

                    @error('nama')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Foto --}}
                <div class="col-xl-6 mb-3">
                    <label class="form-label">
                        <span class="text-danger">*</span> Foto
                    </label>
                    <input type="file" name="foto"
                        class="form-control @error('foto') is-invalid @enderror">

                    @error('foto')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="col-xl-12 mb-3 ">
                    <label class="form-label w-50">Deskripsi</label>
                    <textarea name="deskripsi"
                        class="form-control @error('deskripsi') is-invalid @enderror"
                        rows="3">{{ old('deskripsi') }}</textarea>

                    @error('deskripsi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Harga --}}
                <div class="col-xl-6 mb-3">
                    <label class="form-label">
                        <span class="text-danger">*</span> Harga
                    </label>
                    <input type="number" name="harga"
                        class="form-control @error('harga') is-invalid @enderror"
                        value="{{ old('harga') }}">

                    @error('harga')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

            </div>

                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="fas fa-save mr-2"></i>
                    Simpan
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
