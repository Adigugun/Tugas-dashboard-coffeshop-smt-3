@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class= "fas fa-tasks mr-2"></i>
    {{ $title }}
</h1>

<div class = "card">
    <div class = "card-header d-flex flex-warp justify-content-center justify-content-xl-between">
        <div class="mb-1 mr-2">
            <a href="{{ route('menuCreate') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus mr-2"></i>    
            Tambah Menu</a>
        </div>
        </div>
        <div class = "card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                 <thead class="bg-primary text-white">
                    <tr class ='text-center'>

                        <th>No</th>
                        <th>Nama</th>
                        <th>Foto</th>
                        <th>Descripsi</th>
                        <th>Harga</th>
                        <th>
                            <i class='fas fa-cog'></i>
                            </th>
                            </tr>
                        </thead>
                        <tbody>
        @foreach ($menus as $item)
        <tr>
        <td class="text-center">{{ $loop->iteration }}</td>
        <td class="text-center">{{ $item->nama }}</td>

         <td class="text-center">
        @if ($item->foto)
            <img src="{{ asset('storage/' . $item->foto) }}"
                 width="80"
                 class="img-thumbnail">
        @else
             <span class="text-muted">No Image</span>
        @endif
                </td>

        <td class="text-center">{{ $item->deskripsi }}</td>
        <td class="text-center">{{ number_format($item->harga) }}</td>

        <td class="text-center">
            <form action="{{ route('menuDestroy', $item->id) }}" 
            method="POST" 
            class="d-inline"
            onsubmit="return confirm('Yakin ingin menghapus Menu ini?')">
            @csrf
            @method('DELETE')

            <button class="btn btn-sm btn-danger">
                <i class="fas fa-trash"></i>
            </button>
            </form>
        @endforeach
                    </tbody>
            </table>
        </div>
        </div>
    </div>
</div>
@endsection