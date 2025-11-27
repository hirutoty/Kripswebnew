<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PackageStatusController extends Controller
{
    public function index()
    {
        // Logic to fetch package statuses will be added here later.
        return view('admin.packagestatus.index');
    }
}
