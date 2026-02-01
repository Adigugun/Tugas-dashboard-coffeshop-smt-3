
<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="exampleModalLabel">Hapus {{ $title }} ?</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" class="text-white">&times;</span>
        </button>
      </div>
      <div class="modal-body text-left">

        <div class="row">
            <div class="col-6">
                Nama
        </div>
        <div class="col-6">
            : {{$item->nama}}
        </div>
        </div>
        <div class="row">
            <div class="col-6">
                Email
        </div>
        <div class="col-6">
            : 
            <span class="badge badge-primary">
                {{$item->email}}
            </span>
        </div>
        </div>
        <div class="row">
            <div class="col-6">
               Role
        </div>
        <div class="col-6">
            : {{$item->role}}
            
       </div>

        </div>
        <div class="row">
            <div class="col-6">
                Status
        </div>
        <div class="col-6">
            : {{$item->status}}
        </div>
        </div>
        <div class="row">
            <div class="col-6">
                No_hp
            </div>
        <div class="col-6 ">
            : {{$item->no_hp}}
        </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">
        <i class="fas fa-times"></i>    
        Tutup</button>
        <form action="{{ route('userDestroy', $item->id) }}" method="POST" style="display:inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm"
            onclick="return confirm('Yakin ingin menghapus data ini?')">
            <i class="fas fa-trash"></i> Hapus
        </button>
      </form>

      </div>
    </div>
  </div>
</div>