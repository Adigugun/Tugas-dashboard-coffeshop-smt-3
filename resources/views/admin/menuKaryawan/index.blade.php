@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class= "fas fa-tasks mr-2"></i>
    {{ $title }}
</h1>

<div class = "card">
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
                        </tr>
                        </thead>
                        <tbody>
        @foreach ($menus as $item)
        <tr>
        <td class="text-center">{{ $loop->iteration }}</td>
        <td class="text-center">{{ $item->nama }}</td>

        <td class="text-center">
            @if ($item->foto)
                <img src="{{ asset('storage/'.$item->foto) }}" width="70" class="rounded">
            @else
                <span class="text-muted">Tidak ada foto</span>
            @endif
        </td>

        <td class="text-center">{{ $item->deskripsi }}</td>
        <td class="text-center">{{ number_format($item->harga) }}</td>

        @endforeach
                </tbody>
            </table>
        </div>
        </div>
    </div>
</div>
@endsection