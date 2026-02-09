<?php

namespace App\Http\Controllers;

use App\Models\equipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EquipmentController extends Controller
{
    public function ShowEquipmentLists() {
        $equipment_list = DB::table('users')->where('login', $_COOKIE['user'])->value('equipment');
        $equipment = explode(' , ', $equipment_list);
        $mass = [];
        for ($i=0; $i < count($equipment)-1; $i++) {
            $id = $equipment[$i];
            $name = DB::table('equipment')->where('id', $id)->value('name');
            $created = DB::table('equipment')->where('id', $id)->value('created_at');
            $type_id = DB::table('equipment')->where('id', $id)->value('type');
            $type = DB::table('equipment_types')->where('id', $type_id)->value('name');
            $number = DB::table('equipment')->where('id', $id)->value('number');
            $condition = DB::table('equipment')->where('id', $id)->value('condition');
            $image = DB::table('equipment')->where('id', $id)->value('image');
            $image = explode(' , ', $image);
            $mass[$i] = ['id' => $id,'name' => $name, 'type_id' => $type_id, 'type' => $type, 'condition' => $condition, 'number' => $number, 'image' => $image, 'created' => $created];
        }
        return view('user.equipment_list', ['products' => $mass]);
    }
    public function ShowEquipmentStr($id) {
        $name = DB::table('equipment')->where('id', $id)->value('name');
        $created = DB::table('equipment')->where('id', $id)->value('created_at');
        $type_id = DB::table('equipment')->where('id', $id)->value('type');
        $type = DB::table('equipment_types')->where('id', $type_id)->value('name');
        $condition = DB::table('equipment')->where('id', $id)->value('condition');
        $number = DB::table('equipment')->where('id', $id)->value('number');
        $image = DB::table('equipment')->where('id', $id)->value('image');
        $image = explode(' , ', $image);
        $new_image = [];
        for ($i=0; $i < count($image)-1; $i++) {
            $new_image[$i] = '/storage/message' . $image[$i];
        }
        $mass = ['id' => $id,'name' => $name, 'type_id' => $type_id, 'type' => $type, 'number' => $number, 'condition' => $condition, 'image' => $new_image, 'created' => $created];
        return view('base.items.equipment_str', ['mass' => $mass]);
    }
    public function UpdateEquipmentInfo() {
            return view('user.update_equipment');
        }

    public function ShowUpdateForm(Request $request) {
        $data = $request->validate([
            'name' => ['required']
        ]);
        $name = DB::table('equipment')->where('name', $data['name'])->value('name');
        $type = DB::table('equipment')->where('name', $data['name'])->value('type');
        $number = DB::table('equipment')->where('name', $data['name'])->value('number');
        $image = DB::table('equipment')->where('name', $data['name'])->value('image');
        $condition = DB::table('equipment')->where('name', $data['name'])->value('condition');
        return view('view_name', ['name' => $name, 'type' => $type, 'number' => $number, 'image' => $image]);
    }

    public function UpdateProcess(Request $request) {
        $data = $request->validate([
            'name',
            'image',
            'condition'
        ]);
    }


}
