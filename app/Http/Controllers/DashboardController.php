<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Jobdesk; 
use App\Models\Menu;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Dashboard',

            'totalUserBertugas' => Jobdesk::distinct('user_id')->count('user_id'),

            'totalMenu' => Menu::count(),

            'totalAdmin'   => User::where('role', 'admin')->count(),
            'totalKasir'   => User::where('role', 'kasir')->count(),
            'totalBarista' => User::where('role', 'barista')->count(),
        ];

        return view('dashboard', $data);
    }
}
