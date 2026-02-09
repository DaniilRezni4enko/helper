<?php

namespace App\Http\Controllers;

use App\Models\users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function ShowAuthForm()
    {
        return view('user.auth');
    }

    public function ShowRegisterForm()
    {
        $posts_count = DB::table('posts')->max('id');
        $all_posts = [];
        for ($i=0;$i<$posts_count+1;$i++) {
            $post = DB::table('posts')->where('id', $i)->value('name');
            if(strlen($post) >=1) {
                $all_posts[$i] = ['id' => $i, 'post' => $post];
            }
        }
        return view('user.register', ['all_posts' => $all_posts]);
    }

    public function AuthProcess(Request $request) {
        $data = $request->validate([
            'login' => ['required'],
            'password' => ['required']
        ]);
        $password = DB::table('users')->where('login', $data['login'])->value('password');
        if($password === md5($data['password'])) {
            setcookie('user', $data['login'], time() +(3600*90));
            echo "<script>alert('Welcome to Helper')</script>";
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
            'post' => ['required']
        ]);
        $data['messages'] = '';
        $data['image'] = '';
        $data['password'] = md5($data['password']);
        $data['equipment'] = '';
        $chek_login = DB::table('users')->where('login', $data['login'])->value('email');
        if(strlen($chek_login)>=1) {
            echo "<script>alert('Данный login уже занят')</script>";
            return redirect(route('register'));
        }
        $chek_password = DB::table('users')->where('email', $data['email'])->value('login');
        if(strlen($chek_password)>=1) {
            echo "<script>alert('Данный Email уже зарегистрирован в системе')</script>";
            return redirect(route('register'));
        }
        if(users::create($data)) {
            setcookie('user', $data['login'], time() +(3600*90));
            echo "<script>alert('Поздравляем с регистрацией в Helper!')</script>";
            return redirect(route('main'));
        }
        else {

        }
    }

    public function Logout() {
        setcookie('user', 'user', time() -(3600*90*90));
        return redirect(route('main'));
    }
}
