<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\equipment;
use App\Models\equipment_type;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EquipmentController extends Controller
{
    public function CreateNewEquipmentType() {
        return view('admin.create_new_equipment_type_form');
    }

    public function CreateNewEquipmentTypeProcess(Request $request) {
        $data = $request->validate([
            'name' => 'required'
        ]);
        $data['equipment'] = '';
        if(equipment_type::create($data)) {
            echo "<script>alert('Новая категория оборудования добавлена успешно')</script>";
            return redirect(route('main_admin'));

        }
    }

    public function CreateNewEquipment() {
        $posts_count = DB::table('posts')->max('id');
        $all_posts = [];
        for ($i=0;$i<$posts_count+1;$i++) {
            $post = DB::table('equipment_types')->where('id', $i)->value('name');
            if(strlen($post) >=1) {
                $all_posts[$i] = ['id' => $i, 'category' => $post];
            }
        }
        return view('admin.create_new_equipment', ['types' => $all_posts]);
    }

    public function CreateNewEquipmentProcess(Request $request) {
        $data = $request->validate([
            'name' => ['required'],
            'type' => ['required'],
            'number' => ['required'],
            'filename' => 'required',
            'condition' => ['required'],
            'owner' => ['required']
        ]);
        $data['image'] = '';

        if (equipment::create($data)) {
            $id = DB::table('equipment')->where('name', $data['name'])->where('owner', $data['owner'])->value('id');
            $dir = $_SERVER['DOCUMENT_ROOT'] . '/storage/message/' . 'equipment' . '/' . $id ;
            if (!is_dir($dir)) {
                mkdir($dir, 0777, True);
            }
            $files = '';
            for ($i=0; $i < count($data['filename']); $i++) {
                $image_name = $_FILES['filename']['name'][$i];
                $image_name = str_replace(' ', '', $image_name,);
                $request->file('filename')[$i]->storeAs('/equipment/' . $id . '/', $image_name);
                $files = $files . '/equipment' . '/' . $id . '/'. $image_name . ' , ';
            }
            $equipment = DB::table('users')->where('login', $data['owner'])->value('equipment');
            $equipment = $equipment . $id . ' , ';
            DB::table('users')->where('login', $_COOKIE['user'])->update(['equipment' => $equipment]);
            DB::table('equipment')->where('id', '=', $id)->update(['image' => $files]);
        }


    }
}
