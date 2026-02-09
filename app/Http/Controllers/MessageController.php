<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Base\EmailController;
use App\Models\messages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use ZipArchive;

class MessageController extends Controller
{
    public function ShowCreateNewMessageForm() {
        return view('user.create_new_message');
    }
    public function CreateNewMessage(Request $request) {
        $data = $request->validate([
            'reason' => 'required',
            'text' => 'required',
            'filename' => 'required',
            'level' => ''
        ]);
        $data['answer'] = false;
        $data['file'] = '';
        $data['name'] = '';
        $data['author'] = $_COOKIE['user'];
        if (messages::create($data)) {
            $id = DB::table('messages')->where('reason', $data['reason'])->value('id');
            $dir = $_SERVER['DOCUMENT_ROOT'] . '/storage/message/' . $_COOKIE['user'] . '/' . $id ;
            $data['id'] = $id;
            if (!is_dir($dir)) {
                mkdir($dir, 0777, True);
            }
            $zip = new ZipArchive();
            $zip->open($_SERVER['DOCUMENT_ROOT'] . '/storage/message/' . $_COOKIE['user'] . '/' . $id . 'archive.zip', ZipArchive::CREATE|ZipArchive::OVERWRITE);
            $files = '';
            for ($i=0; $i < count($data['filename']); $i++) {
                $image_name = $_FILES['filename']['name'][$i];
                $image_name = str_replace(' ', '', $image_name,);
                $request->file('filename')[$i]->storeAs($_COOKIE['user'] . '/' . $id . '/', $image_name);
                $files = $files . $_COOKIE['user'] . '/' . $id . '/'. $image_name . ' , ';
            }
            $messages = DB::table('users')->where('login', $_COOKIE['user'])->value('messages');
            $messages = $messages . $id . ' , ';
            DB::table('users')->where('login', $_COOKIE['user'])->update(['messages' => $messages]);
            DB::table('messages')->where('id', '=', $id)->update(['file' => $files]);
            $mail = new EmailController();
            $mail->EmailToAdminAboutNewMessage($data);

        }
    }

    public function Show_All() {
        $max = DB::table('messages')->max('id');
        $mass = [];
        $iterate = 0;
        for ($i=1;$i<= $max; $i++) {
            if (strlen(DB::table('messages')->where('id', $i)->where('author', $_COOKIE['user'])->value('reason')) >= 1) {
                $name = DB::table('messages')->where('id', $i)->value('name');
                $level = DB::table('messages')->where('id', $i)->value('level');
                $create = DB::table('messages')->where('id', $i)->value('created_at');
                $reason = DB::table('messages')->where('id', $i)->value('reason');
                $answer = DB::table('messages')->where('id', $i)->value('answer');
                $author = DB::table('messages')->where('id', $i)->value('author');
                $text = DB::table('messages')->where('id', $i)->value('text');
                if(strlen($text)>10) {
                    $text = substr($text, 0, 10) . '...';
                }
                if(strlen($reason)>10) {
                    $reason = substr($reason, 0, 10) . '...';
                }
                if(strlen($name) > 10) {
                    $name = substr($name, 0, 10) . '...';
                }
                $mass[$iterate] = ['id' => $i, 'author' => $author, 'name' => $name, 'create_time' => $create, 'reason' => $reason, 'answer' => $answer, 'text' => $text, 'level' => $level];
                $iterate++;
            }
        }
        return view('user.all_message', ['id' => '0', 'products' => $mass, 'count' => count($mass)]);
    }

    public function ShowMessageStr($id) {
        $name = DB::table('messages')->where('id', $id)->value('name');
        $level = DB::table('messages')->where('id', $id)->value('level');
        $create = DB::table('messages')->where('id', $id)->value('created_at');
        $reason = DB::table('messages')->where('id', $id)->value('reason');
        $answer = DB::table('messages')->where('id', $id)->value('answer');
        $text = DB::table('messages')->where('id', $id)->value('text');
        $file = DB::table('messages')->where('id', $id)->value('file');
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
        $massive = ['id' => $id, 'name' => $name, 'level' => $level, 'reason' => $reason, 'answer' => $answer, 'text' => $text, 'create' => $create, 'files' => $files, 'images' => $image];
        return view('user.message_str', ['mass' => $massive]);
    }
}
