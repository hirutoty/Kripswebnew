<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    public function switch(Request $request)
    {
        $user = Auth::user();
        $role = $request->input('role');

        if ($user->hasRole($role)) {
            session(['active_role' => $role]);

            $route = match ($role) {
                'ADMIN' => 'admin.dashboard',
                'PENGIRIM' => 'delivery.index',
                'ADMINISTRASI' => 'administration.index',
                'OPERATOR' => 'operator.index',
                default => 'home',
            };

            return redirect()->route($route)->with('success', 'Berhasil beralih peran ke ' . $role);
        }

        return redirect()->back()->with('error', 'Gagal beralih peran.');
    }
}
