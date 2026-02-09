<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function ShowUserProfile() {
        $login = $_COOKIE['user'];
        $messages = DB::table('users')->where('login', $login)->value('messages');
        $mess = explode(' , ', $messages);
        $messages = count($mess)-1;
        $count = 0;
        foreach ($mess as $value) {
            $answer = DB::table('messages')->where('id', $value)->value('answer');
            if ($answer != 0) {
                $count++;
            }
        }
        $name = DB::table('users')->where('login', $login)->value('name');
        $surname = DB::table('users')->where('login', $login)->value('surname');
        $patronymic = DB::table('users')->where('login', $login)->value('patronymic');
        $fio = $surname . ' ' . $name . ' ' . $patronymic;
        $email = DB::table('users')->where('login', $login)->value('email');
        $equipment = DB::table('users')->where('login', $login)->value('equipment');
        $equipment = count(explode(' , ', $equipment))-1;
        $post_id = DB::table('users')->where('login', $login)->value('post');
        $post = DB::table('posts')->where('id', $post_id)->value('name');
        $image = DB::table('users')->where('login', $login)->value('image');
        if (strlen($image) < 2) {
            $image = 'storage\app\storage\user_image\default.png';
        }
        else {
            $image = 'storage\message' . $image;
        }
        $create = DB::table('users')->where('login', $login)->value('created_at');
        $mass = ['fio' => $fio, 'email' => $email, 'messages' => $messages, 'equipment' => $equipment, 'answer' => $count, 'login' => $login, 'post' => $post, 'create' => $create, 'image' => $image];
        return view('user.profile', ['mass' => $mass]);
    }

    public function ShowUpdateImageForm() {
        return view('user.update_image_form');
    }

    public function UpdateImageProcess(Request $request) {
        $data = $request->validate(['filename' => 'required']);
        $filename = $_FILES['filename']['name'][0];
        $ras = explode('.', $filename);
        $ras = $ras[count($ras)-1];
        $dir = $_SERVER['DOCUMENT_ROOT'] . '/storage/message/' . $_COOKIE['user'] ;
        if (!is_dir($dir)) {
            mkdir($dir, 0777, True);
        }
        $filename = $_COOKIE['user'] . '.' . $ras;
        $request->file('filename')[0]->storeAs($_COOKIE['user'], $filename);
        $filename = '\\' . $_COOKIE['user'] . '\\' . $filename;
        $update = DB::table('users')->where('login', $_COOKIE['user'])->update(['image' => $filename]);
        return redirect(route('main_admin'));
    }
}
