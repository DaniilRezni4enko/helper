<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessagesController extends Controller
{
    public function ShowAllMessages() {
        $max = DB::table('messages')->max('id');
        $mass = [];
        $iterate = 0;
        for ($id=1; $id<=$max; $id++) {
            $reason = DB::table('messages')->where('id', $id)->value('reason');
            if (strlen($reason) >= 1) {
                $name = DB::table('messages')->where('id', $id)->value('name');
                $level = DB::table('messages')->where('id', $id)->value('level');
                $create = DB::table('messages')->where('id', $id)->value('created_at');
                $reason = DB::table('messages')->where('id', $id)->value('reason');
                $answer = DB::table('messages')->where('id', $id)->value('answer');
                $text = DB::table('messages')->where('id', $id)->value('text');
                $author = DB::table('messages')->where('id', $id)->value('author');
                if(strlen($text)>10) {
                    $text = substr($text, 0, 10) . '...';
                }
                if(strlen($reason)>10) {
                    $reason = substr($reason, 0, 10) . '...';
                }
                if(strlen($name) > 10) {
                    $name = substr($name, 0, 10) . '...';
                }
                $mass[$iterate] = ['id' => $id, 'author' => $author, 'name' => $name, 'create_time' => $create, 'reason' => $reason, 'answer' => $answer, 'text' => $text, 'level' => $level];
                $iterate++;
            }
        }
        return view('admin.all_message', ['id' => '0', 'products' => $mass, 'count' => count($mass)]);
    }
}
