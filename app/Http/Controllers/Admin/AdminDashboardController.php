<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class AdminDashboardController extends Controller
{
    /**
     * Dashboard admin sudah digabung ke dalam menu "Manajemen User"
     * (lihat UserManagementController@index), jadi rute ini cukup
     * mengarahkan ke sana supaya hanya ada satu menu admin, sesuai contoh.
     */
    public function index()
    {
        return redirect()->route('admin.users.index');
    }
}