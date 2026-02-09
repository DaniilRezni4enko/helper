<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class MainController extends Controller
{
    public function Get() {
        if(env('DB_PASSWORD') == '') {
            return view('base.start');
        }
        else {
            if(isset($_COOKIE['admin'])) {
                return view('admin.main');
            }else{
                if(isset($_COOKIE['user'])) {
                    $last = DB::table('messages')->max('id');
                    $count = 0;
                    $iterare = 0;
                    $mass = [];
                    while ($count <= 6) {
                        if ($iterare > $last) {
                            break;
                        }
                        if (strlen(DB::table('messages')->where('id', $iterare)->value('reason')) >= 1) {
                            $name = DB::table('messages')->where('id', $iterare)->value('name');
                            $level = DB::table('messages')->where('id', $iterare)->value('level');
                            $create = DB::table('messages')->where('id', $iterare)->value('created_at');
                            $reason = DB::table('messages')->where('id', $iterare)->value('reason');
                            $answer = DB::table('messages')->where('id', $iterare)->value('answer');
                            $author = DB::table('messages')->where('id', $iterare)->value('author');
                            $text = DB::table('messages')->where('id', $iterare)->value('text');
                            if(strlen($text)>10) {
                                $text = substr($text, 0, 10) . '...';
                            }
                            if(strlen($reason)>10) {
                                $reason = substr($reason, 0, 10) . '...';
                            }
                            if(strlen($name) > 10) {
                                $name = substr($name, 0, 10) . '...';
                            }
                            $mass[$count] = ['id' => $iterare, 'author' => $author,'name' => $name, 'create_time' => $create, 'reason' => $reason, 'answer' => $answer, 'text' => $text, 'level' => $level];
                            $count++;
                        }
                        $iterare++;
                    }
                    if (count($mass) < 6) {
                        $end = count($mass);
                        for ($i=1; $i <= 6-$end; $i++) {
                            $mass[count($mass)] = ['id' => '0', 'author' => '','name' => '', 'create_time' => '', 'reason' => '', 'answer' => '', 'text' => '', 'level' => ''];
                        }
                    }
                    return view('user.main', ['products' => $mass]);
                }else{
                    return redirect(route('auth'));
                }
            }
        }
    }

}
