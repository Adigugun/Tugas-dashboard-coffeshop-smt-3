<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Jobdesk;


class JobdeskController extends Controller
{
   public function index(){
        $data =array (
            'title' => 'Jobdesk',
            'menuAdminJobdesk' => 'active',
            'jobdesk'          => Jobdesk::with('user')->get(),
        );
        return view ('admin/jobdesk/index',$data);
    }

        public function create(){
        $data =array (
            'title'                 => 'Tambah Jobdesk',
            'menuAdminJobdesk'      => 'active',
            'user' => User::whereNotNull('role')
              ->whereIn('role', ['kasir', 'barista'])
              ->get(),
        );
        return view ('admin/jobdesk/create',$data);
    }


        public function store( Request $request){
        $request->validate([
            'user_id'           => 'required',
            'nama_jobdesk'      => 'required',
            'deskripsi'         => 'required',
            'shift'             => 'required',
            'jam_mulai'         => 'required',
            'jam_selesai'       => 'required',
            'status'            => 'required',

        ],[
            'user_id.required'              =>'Nama Harus Di pilih',
            'nama_jobdesk.required'         =>'Nama Jobdesk Harus Di Pilih',
            'deskripsi.required'            =>'Deskripsi Tidak Boleh Kosong',
            'shift.required'                =>'Shift Harus Di pilih',
            'jam_mulai.required'            =>'Jam Mulai Tidak Boleh Kosong',
            'jam_selesai.required'          =>'Jam Selesai Tidak Boleh Kosong',
            'status.required'               =>'Status Harus Di Pilih',
        ]);

        $user   = User::findOrfail($request->user_id);
        $jobdesk = new Jobdesk;
        $jobdesk->user_id   = $request->user_id;
        $jobdesk->nama_jobdesk   = $request->nama_jobdesk;
        $jobdesk->deskripsi   = $request->deskripsi;
        $jobdesk->shift = $request->shift;
        $jobdesk->jam_mulai   = $request->jam_mulai;
        $jobdesk->jam_selesai   = $request->jam_selesai;
        $jobdesk->status   = $request->status;
        $jobdesk->save();
        $user->status = 'aktif';
           $user->save();
       return redirect()->route('jobdesk')->with('success','Data Berhasil Di Tambahkan');
    }

    public function destroy($id)
    {
    $jobdesk = Jobdesk::findOrFail($id);
    $jobdesk->delete();

    return redirect()->back()
        ->with('success', 'Jobdesk berhasil dihapus');
    }

}
