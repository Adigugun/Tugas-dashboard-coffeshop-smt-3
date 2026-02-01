<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use Illuminate\Support\Facades\Storage;


class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::orderBy('id', 'desc')->get();

        return view('admin.menu.index', [
            'title'         => 'Menu',
            'menuAdminMenu' => 'active',
            'menus'         => $menus
        ]);
    }

    public function create()
    {
        return view('admin.menu.create', [
            'title'          => 'Tambah Menu',
            'menuAdminMenu'  => 'active',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'       => 'required',
            'foto'       => 'image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi'  => 'nullable',
            'harga'      => 'required|integer',
        ]);

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('menu', 'public');
        } else {
            $foto = null;
        }

        Menu::create([
            'nama'      => $request->nama,
            'foto'      => $foto,
            'deskripsi' => $request->deskripsi,
            'harga'     => $request->harga,
        ]);

        return redirect()->route('menu')
            ->with('success', 'Menu berhasil ditambahkan');
    }

    public function destroy($id)
{
    $menu = Menu::findOrFail($id);

    // hapus foto jika ada
    if ($menu->foto && Storage::exists($menu->foto)) {
        Storage::delete($menu->foto);
    }

    $menu->delete();

    return redirect()->back()
        ->with('success', 'Menu berhasil dihapus');
}

}
