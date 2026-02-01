@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class= "fas fa-user mr-2"></i>
    {{ $title }}
</h1>

<div class = "card">
    <div class = "card-header d-flex flex-warp justify-content-center justify-content-xl-between">
        <div class="mb-1 mr-2">
            <a href="{{ route('userCreate') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus mr-2"></i>    
            Tambah Data</a>
        </div>
    </div>
        <div class = "card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                 <thead class="bg-secondary text-white">
                    <tr class ='text-center'>

                            <th>No</th> 
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>
                            <i class='fas fa-cog'></i>
                            </th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ( $user as $item )
                        <tr>
                            <td class='text-center'> {{ $loop->iteration }}</td>
                            <td class='text-center'> {{ $item->nama }}</td>
                            <td class='text-center'>
                            <span class= 'badge badge-info'>
                                {{ $item->email }}
                            </span>    
                            </td>
                            <td class='text-center'>
                                @if ($item->role == 'admin')
                                    <span class=' badge badge-success'>
                                    Admin
                                    </span>
                                @elseif ($item->role == 'kasir')
                                    <span class=' badge badge-primary'>
                                    Kasir
                                    </span>
                                    @elseif ($item->role == 'barista')
                                    <span class=' badge badge-primary'>
                                    Barista
                                    </span>
                                @endif
                            </td>
                            <td class='text-center'>
                                @if ($item->isBertugas())
                                    <span class="badge badge-success">Bertugas</span>
                                @else
                                    <span class="badge badge-danger">Tidak Bertugas</span>
                                @endif

                            </td>
                            <td class='text-center'>
                                <a href="{{route('userEdit',$item->id)}}" class='btn btn-sm btn-warning'>
                                    <i class='fas fa-edit'></i>
                                </a>
                                 <form action="{{ route('userDestroy', $item->id) }}" 
                                method="POST" 
                                class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus jobdesk ini?')">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>

                            </td>
                        </tr>
                        @endforeach
                    </tbody>
            </table>
        </div>
        </div>
    </div>
</div>
@endsection