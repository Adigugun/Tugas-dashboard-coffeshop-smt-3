<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index(){
        $data =array (
            'title' => 'Data User',
            'menuAdminUser' => 'active',
            'user' => User::with('jobdesks')->get(),
        );
        return view ('admin/user/index',$data);
    }

    public function create(){
        $data =array (
            'title'         => 'Tambah Data User',
            'menuAdminUser' => 'active',
        );
        return view ('admin/user/create',$data);
    }

    public function store( Request $request){
        $request->validate([
            'nama'      => 'required',
            'email'     => 'required|unique:users,email',
            'role'      => 'required',
            'password'  => 'required|confirmed|min:8',
        ],[
            'nama.required'         =>'Nama Tidak Boleh Kosong',
            'email.required'        =>'Email Tidak Boleh Kosong',
            'email.unique'          =>'Email Sudah Ada',
            'role.required'         =>'Role Harus Di pilih',
            'password.required'     =>'Password Tidak Boleh Kosong',
            'password.confirmed'    =>'Password Konfirmasi Tidak Sama',
            'password.min'          =>'Password Minimal 8 Karakter',
        ]);

         $user = new User();
            $user->nama      = $request->nama;  
            $user->email     = $request->email; 
            $user->role      = $request->role;
            $user->password  = bcrypt($request->password);
            $user->save();
        return redirect()->route('user')->with('success','Data Berhasil Di Tambahkan');
    }

    public function edit($id){
        $data =array (
            'title'         => 'Edit Data User',
            'menuAdminUser' => 'active',
            'user'          => user::findOrFail($id),
        );
        return view ('admin/user/edit',$data);
        }

        public function update( Request $request, $id){
        $request->validate([
            'nama'      => 'required',
            'email'     => 'required|unique:users,email,' .$id,
            'role'      => 'required',
            'password'  => 'nullable|confirmed|min:8',
        ],[
            'nama.required'         =>'Nama Tidak Boleh Kosong',
            'email.required'        =>'Email Tidak Boleh Kosong',
            'email.unique'          =>'Email Sudah Ada',
            'role.required'         =>'Role Harus Di pilih',
            'password.required'     =>'Password Tidak Boleh Kosong',
            'password.confirmed'    =>'Password Konfirmasi Tidak Sama',
            'password.min'          =>'Password Minimal 8 Karakter',
        ]);

        $user = User::findOrfail($id);
        $user->nama      = $request->nama;  
        $user->email     = $request->email; 
        $user->role      = $request->role;
        $user->status    = $request->status;

        if ($request->filled($request->password)){
            $user->password  = bcrypt($request->password);
        }
        $user->save();
     return redirect()->route('user')->with('success','Data Berhasil Di Edit');
    
    }

    public function destroy($id){

        $user = User::findOrfail($id)->delete();

        return redirect()->route('user')->with('success','Data Berhasil Di Hapus');
    }
}
