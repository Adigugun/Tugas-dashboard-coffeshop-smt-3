@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class= "fas fa-tasks mr-2"></i>
    {{ $title }}
</h1>

<div class = "card">
    <div class = "card-header bg-info">
            <a href="{{ route('jobdesk') }}" class="btn btn-sm btn-success">
            <i class="fas fa-arrow-left mr-2"></i>    
            Kembali</a>
        </div>
        <div class = "card-body">
            <form action="{{ route('jobdeskStore') }}" method="post">
                @csrf
            <div class="row">
            <div class="col-xl-6 mb-2">
            <label class="form-label">
                <span class="text-danger">*</span>
                        Nama :
                </label>
                <select name="user_id" class="form-control @error('user_id') is-invalid @enderror">
                <option selected disabled>--- Pilih Nama ---</option>
                @foreach ( $user as $item)
                <option value="{{ $item->id }}">{{ $item->nama }}</option>
                @endforeach
                </select>
                @error('user_id')
                <small class=" text-danger">
                    {{ $message }}
                </small> 
                 @enderror              
            </div>
                       <div class="col-xl-6 mb-2">
            <label class="form-label">
            <span class="text-danger">*</span>
                Nama Jobdesk :
            </label>
            <select name="nama_jobdesk" class="form-control @error('nama_jobdesk') is-invalid @enderror">
                <option selected disabled>--- Pilih Jobdesk ---</option>
                <option value="kasir">Kasir</option>
                <option value="barista">Barista</option>
            </select>
            @error('nama_jobdesk')
            <small class=" text-danger">
                {{ $message }}
            </small> 
            @enderror
                    
            </div>
            <div class="col-xl-12 mb-2">    
            <label class="form-label">
            <span class="text-danger">*</span>
            Deskripsi :
            </label>
            <textarea name="deskripsi" rows="5" class="form-control"></textarea>
            @error('deskripsi')
            <small class=" text-danger">
             {{ $message }}
            </small> 
             @enderror
            </div>
            <div class="col-xl-12 mb-2">
            <label class="form-label">
            <span class="text-danger">*</span>
                Shift :
            </label>
            <select name="shift" class="form-control @error('shift') is-invalid @enderror">
                <option selected disabled>--- Pilih Shift ---</option>
                <option value="siang">Pagi</option>
                <option value="malam">Malam</option>
            </select>
            @error('shift')
            <small class=" text-danger">
                {{ $message }}
            </small> 
            @enderror
                    
            </div>
            <div class="col-xl-6 mb-2">
                
            <label class="form-label">
            <span class="text-danger">*</span>
             Jam Mulai :
            </label>
            <input type="time" name="jam_mulai" class="form-control">
            @error('jam_mulai')
            <small class=" text-danger">
            {{ $message }}
            </small> 
            @enderror
            </div>
            <div class="col-xl-6 mb-2">      
            <label class="form-label">
                <span class="text-danger">*</span>
                Jam Selesai :
                </label>
                <input type="time" name="jam_selesai" class="form-control">
                    @error('jam_selesai')
                    <small class=" text-danger">
                        {{ $message }}
                 </small> 
                @enderror
                </div>
                <div class="col-xl-12 mb-2">
                <label class="form-label">
                <span class="text-danger">*</span>
                    Status :
                </label>
                <select name="status" class="form-control @error('status') is-invalid @enderror">
                    <option selected disabled>--- Pilih Status ---</option>
                    <option value="aktif">Bertugas</option>
                    <option value="nonaktif">Tidak Bertugas</option>
                </select>
                @error('status')
                <small class=" text-danger">
                    {{ $message }}
                </small> 
                @enderror
            </div>
            </div>
            <div>
                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="fas fa-save mr-2"></i>
                    Simpan
                </button>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection