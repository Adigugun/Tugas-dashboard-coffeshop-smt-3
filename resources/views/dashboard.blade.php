@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class= "bi bi-speedometer2 mr-2"></i>
    {{ $title }}
</h1>

<div class="row justify-content-center g-5 ">

<div class="col-xl-3 col-md-6 mb-4 ">
    <div class="card border-left-info shadow h-100 py-2">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                Total User Bertugas</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><h3 class="fw-bold">
                {{ $totalUserBertugas }}
                </h3>
                </div>
                </div>
                <div class="col-auto">
                <i class="fas fa-users fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
     </div>

</div>

<div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-primary shadow h-100 py-2">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                Jumlah Menu</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"> <h3 class="fw-bold mb-0">
                {{ $totalMenu }}
            </h3></div>
                </div>
                <div class="col-auto">
                <i class="fas fa-mug-hot fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
     </div>
</div>
<div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-secondary shadow h-100 py-2">
        <div class="card-body">
            <div class="row no-gutters align-items-center">

                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-2">
                        Jumlah User per Role
                    </div>

                    <div class="d-flex gap-4 align-items-start text-start">
                        <div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalAdmin }}
                            </div>
                            <small class="text-muted mr-2">Admin</small>
                        </div>

                        <div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalKasir }}
                            </div>
                            <small class="text-muted mr-2">Kasir</small>
                        </div>

                        <div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalBarista }}
                            </div>
                            <small class="text-muted mr-2">Barista</small>
                        </div>
                    </div>
                </div>

                <div class="col-auto">
                    <i class="fas fa-user fa-2x text-gray-300"></i>
                </div>

            </div>
        </div>
    </div>
</div>

     </div>
     
     
@endsection