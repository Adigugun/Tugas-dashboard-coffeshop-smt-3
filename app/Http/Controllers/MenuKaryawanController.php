<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;

class MenuKaryawanController extends Controller
{
    public function index()
    {
     $menus = Menu::orderBy('id', 'desc')->get();

        return view('admin.menuKaryawan.index', [
            'title' => 'Menu',
            'menuKaryawan' => 'active',
            'menus' => $menus
        ]);
    }
}
