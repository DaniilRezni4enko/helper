<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\admins;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthAdminController extends Controller
{
    public function ShowAdminAuthForm() {
        return view('admin.auth');
    }

    public function AuthAdminProcess(Request $request) {
        $data = $request->validate([
            'login' => ['required'],
            'password' => ['required']
        ]);
        $password = DB::table('admins')->where('login', $data['login'])->value('password');
        if($password === md5($data['password'])) {
            echo '12';
            setcookie('admin', $data['login'], time() +(3600*90), '/');
            echo "<script>alert('Welcome to Helper')</script>";
            return redirect(route('main_admin'));
        }
    }

    public function ShowRegisterForm() {
        $count = DB::table('admins')->count();
        if (isset($_COOKIE['admin']) or $count == 0) {
        return view('admin.register');
        }
        else {
            return redirect(route('main'));
        }
    }

    public function RegisterProcess(Request $request) {
        $data = $request->validate([
            'login' => ['required'],
            'name' => ['required'],
            'surname' => ['required'],
            'patronymic' => ['required'],
            'email' => ['required'],
            'password' => ['required'],
        ]);
        $data['messages'] = '';
        $data['image'] = '';
        $data['password'] = md5($data['password']);
        $data['equipment'] = '';
        $data['answers'] = '';
        $chek_login = DB::table('admins')->where('login', $data['login'])->value('email');
        if(strlen($chek_login)>=1) {
            echo "<script>alert('Данный login уже занят')</script>";
            return redirect(route('register'));
        }
        $chek_password = DB::table('admins')->where('email', $data['email'])->value('login');
        if(strlen($chek_password)>=1) {
            echo "<script>alert('Данный Email уже зарегистрирован в системе')</script>";
            return redirect(route('admin_register'));
        }
        if(admins::create($data)) {
            setcookie('admin', $data['login'], time() +(3600*90));
            echo "<script>alert('Поздравляем с авторизацией в Helper!')</script>";
            return redirect(route('main_admin'));
        }
    }

    public function Logout() {
        setcookie("admin", "", time() - (3600*900*900), '/');
        return redirect(route("main"));
    }
}
