<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\answers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use ZipArchive;

class AnswerController extends Controller
{
    public function CreateAnswerForm($id) {
        return view('admin.create_new_answer', ['id' => $id]);
    }
    public function CreateAnswerProcess($id, Request $request) {
        $data = $request->validate([
            'header' => '',
            'text' => '',
            'filename' => 'required'
        ]);
        $data['file'] = '';
        $data['author'] = $_COOKIE['admin'];
        $data['messages'] = $id;
        if (answers::create($data)) {
            $id_answ = DB::table('answers')->where('text', $data['text'])->value('id');
            $dir = $_SERVER['DOCUMENT_ROOT'] . '/storage/answer/' . $_COOKIE['admin'] . '/' . $id_answ ;
            if (!is_dir($dir)) {
                mkdir($dir, 0777, True);
            }
            $zip = new ZipArchive();
            $zip->open($_SERVER['DOCUMENT_ROOT'] . '/storage/answer/' . $_COOKIE['admin'] . '/' . $id_answ . 'archive.zip', ZipArchive::CREATE|ZipArchive::OVERWRITE);
            $files = '';
            for ($i=0; $i < count($data['filename']); $i++) {
                $image_name = $_FILES['filename']['name'][$i];
                $image_name = str_replace(' ', '', $image_name,);
                $request->file('filename')[$i]->storeAs('/answer/' . $_COOKIE['admin'] . '/' . $id_answ . '/', $image_name);
                $files = $files . $_COOKIE['admin'] . '/' . $id_answ . '/'. $image_name . ' , ';
            }
            $answers = DB::table('admins')->where('login', $_COOKIE['admin'])->value('answers');
            $answers = $answers . $id_answ . ' , ';
            DB::table('admins')->where('login', $_COOKIE['admin'])->update(['answers' => $answers]);
            DB::table('answers')->where('id', '=', $id_answ)->update(['file' => $files]);
            DB::table('messages')->where('id', $id)->update(['answer' => $id_answ]);
        }
        return redirect(route("main_admin"));
    }

    public function ShowAllAnswer() {
        $count = DB::table('answers')->where('author', $_COOKIE['admin'])->count();
        $iterate = 0;
        $massive = [];
        for ($id=0;$iterate<$count;$id++) {
            $created = DB::table('answers')->where('id', $id)->value('created_at');
            $text = DB::table('answers')->where('id', $id)->value('text');
            if(strlen($text)>20) {
                $text = substr($text, 0, 10) . '...';
            }
            $author = DB::table('answers')->where('id', $id)->value('author');
            $id_mess = DB::table('answers')->where('id', $id)->value('messages');
            $files = DB::table('answers')->where('id', $id)->value('file');
            $file = explode(' , ', $files);
            if (strlen($text) > 2) {
                $massive[$iterate] = ['id' => $id, 'text' => $text, 'created' => $created, 'author' => $author, 'file' => count($file), 'id_mess' => $id_mess];
                $iterate++;
            }
        }
        return view('admin.answer_str', ['massive' => $massive]);
    }
}
