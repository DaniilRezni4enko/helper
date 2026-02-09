<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\posts;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function CreateNewPosts() {
        return view('admin.create_new_posts');
    }

    public function CreatePostsProcess(Request $request) {
        $data = $request->validate([
            'name' => 'required'
        ]);
        $data['users'] = '';
        if(posts::create($data)) {
            echo "<script>alert('Должность успешно добавлена!')</script>";
            return redirect(route('main_admin'));
        }
    }
}
