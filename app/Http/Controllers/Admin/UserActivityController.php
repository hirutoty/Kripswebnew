<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\LoginHistory;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserActivityController extends Controller
{
    public function index(Request $request)
    {
        $roles = Role::all();
        $selectedRole = $request->get('role');

        $usersQuery = User::query();

        if ($selectedRole) {
            $usersQuery->role($selectedRole);
        }

        $users = $usersQuery->latest()->get();

        $loginHistories = LoginHistory::with('user')->latest()->get();
        return view('admin.user_activity', compact('users', 'loginHistories', 'roles', 'selectedRole'));
    }

    public function generatePDF(Request $request)
    {
        $selectedRole = $request->get('role');

        $usersQuery = User::query();

        if ($selectedRole) {
            $usersQuery->role($selectedRole);
        }

        $users = $usersQuery->latest()->get();

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('admin.user_activity_pdf', compact('users', 'selectedRole'));

        $fileName = 'Cetak' . ($selectedRole ? ' (' . $selectedRole . ')' : '') . '.pdf';
        return $pdf->download($fileName);
    }
}
