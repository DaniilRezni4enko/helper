<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MainAdminController extends Controller
{
    public function Get() {
        if (isset($_COOKIE['admin'])) {
            return view('admin.main');
        }
        else {
            return redirect(route('admin_auth'));
        }
    }
}
