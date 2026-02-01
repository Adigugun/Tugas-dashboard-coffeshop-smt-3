@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class= "fas fa-user mr-2"></i>
    {{ $title }}
</h1>

<div class = "card">
    <div class = "card-header d-flex flex-warp justify-content-center justify-content-xl-between">
        <div class="mb-1 mr-2">
            <a href="{{ route('jobdeskCreate') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus mr-2"></i>    
            Tambah Jobdesk</a>
        </div>
        </div>
        <div class = "card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                 <thead class="bg-info text-white">
                    <tr class ='text-center'>

                            <th>No</th>
                            <th>Nama</th>
                            <th>Nama Jobdesk</th>
                            <th>Descripsi</th>
                            <th>Shift</th>
                            <th>Jam Mulai</th>
                            <th>Jam Selesai</th>
                            <th>Status</th>
                            <th>
                            <i class='fas fa-cog'></i>
                            </th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ( $jobdesk as $item )
                        <tr>
                            <td class='text-center'> {{ $loop->iteration }}</td>
                            <td class='text-center'> {{ $item->user->nama }}</td>
                            <td class='text-center'> 
                                <span class=' badge badge-primary'>{{ $item->nama_jobdesk }}
                                </span>
                                </td>
                            <td class='text-center'> {{ $item->deskripsi }}</td>
                            </td>
                            <td class='text-center'> {{ $item->shift }}</td>
                            <td class='text-center'> {{ $item->jam_mulai }}</td>
                            <td class='text-center'> {{ $item->jam_selesai }}</td>
                            <td class='text-center'>
                                @if ($item->status == 'aktif')
                                    <span class=' badge badge-success'>
                                    Bertugas
                                    </span>
                                @else ($item->status == 'nonaktif' )
                                    <span class=' badge badge-danger'>
                                    Tidak Bertugas
                                     </span>
                                @endif
                            </td>
                            <td class='text-center'>
                                <form action="{{ route('jobdeskDestroy', $item->id) }}" 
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
