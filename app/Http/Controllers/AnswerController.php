<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnswerController extends Controller
{

    public function ShowAllAnswer() {
        $messages = DB::table('users')->where('login', $_COOKIE['user'])->value('messages');
        $mass = explode(' , ', $messages);
        foreach ($mass as $value) {
            $answer = DB::table('messages')->where('id', $value)->value('answer');
            if ($answer == 0) {
                unset($mass[array_search($value, $mass)]);
            }
        }
        $answers = [];
        $iterate = 0;
        foreach ($mass as $id) {
            $id_answer = DB::table('answers')->where('messages', $id)->value('id');
            $created = DB::table('answers')->where('messages', $id)->value('created_at');
            $text = DB::table('answers')->where('messages', $id)->value('text');
            if(strlen($text)>20) {
                $text = substr($text, 0, 10) . '...';
            }
            $author = DB::table('answers')->where('messages', $id)->value('author');
            $files = DB::table('answers')->where('messages', $id)->value('file');
            $massive = ['id' => $id_answer, 'created' => $created, 'text' => $text, 'author' => $author, 'id_mess' => $id, 'files' => $files];
            $answers[$iterate] = $massive;
            $iterate++;
        }
        return view('user.user_answers', ['answers' => $answers]);
    }

    public function ShowAnswerStr($id) {
        $id_mess = DB::table('answers')->where('id', $id)->value('messages');
        $name = DB::table('messages')->where('id', $id_mess)->value('name');
        $level = DB::table('messages')->where('id', $id_mess)->value('level');
        $create = DB::table('messages')->where('id', $id_mess)->value('created_at');
        $reason = DB::table('messages')->where('id', $id_mess)->value('reason');
        $answer = DB::table('messages')->where('id', $id_mess)->value('answer');
        $text = DB::table('messages')->where('id', $id_mess)->value('text');
        $file = DB::table('messages')->where('id', $id_mess)->value('file');
        $file = explode(' , ', $file);
        $image = [];
        $files = [];
        $iterate_file = 0;
        $iterate_image = 0;
        for ($i=0;$i< count($file)-1; $i++) {
            $url = $file[$i];
            $url = explode('.', $url);
            $index = count($url)-1;
            $path = '/storage/message/' . $file[$i];
            if (file_exists($path)) {
            }
            if ($url[$index] == 'jpeg' or $url[$index] == 'jpg' or $url[$index] == 'png') {
                $image[$iterate_image] = $path;
                $iterate_image++;
            }
            else {
                $files[$iterate_file] = $path;
                $iterate_file++;
            }
        }
        $massive_message = ['id' => $id, 'name' => $name, 'level' => $level, 'reason' => $reason, 'answer' => $answer, 'text' => $text, 'create' => $create, 'files' => $files, 'images' => $image];
        $created = DB::table('answers')->where('id', $id)->value('created_at');
        $text = DB::table('answers')->where('id', $id)->value('text');
        if(strlen($text)>20) {
            $text = substr($text, 0, 10) . '...';
        }
        $author = DB::table('answers')->where('id', $id)->value('author');
        $files = DB::table('answers')->where('id', $id)->value('file');

        $file = explode(' , ', $files);
        $image = [];
        $files = [];
        $iterate_file = 0;
        $iterate_image = 0;
        for ($i=0;$i< count($file)-1; $i++) {
            $url = $file[$i];
            $url = explode('.', $url);
            $index = count($url)-1;
            $path = '/storage/message/answer/' . $file[$i];
            if (file_exists($path)) {
            }
            if ($url[$index] == 'jpeg' or $url[$index] == 'jpg' or $url[$index] == 'png') {
                $image[$iterate_image] = $path;
                $iterate_image++;
            }
            else {
                $files[$iterate_file] = $path;
                $iterate_file++;
            }
        }
        $massive_answer = ['id' => $id, 'created' => $created, 'text' => $text, 'author' => $author, 'id_mess' => $id_mess, 'files' => $files, 'images' => $image];
        var_dump($massive_answer);
        return view('user.answer_str', ['answer' => $massive_answer, 'message' => $massive_message]);

    }
}
