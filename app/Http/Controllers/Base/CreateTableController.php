<?php

namespace App\Http\Controllers\Base;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class CreateTableController extends Controller
{
    public function CreateTable(Request $request) {
        $data = $request->validate([
            'name' => ['required'],
            'host' => ['required'],
            'dbname' => ['required'],
            'password' => ['required'],
        ]);
        $this->SetEnv('DB_DATABASE', $data['dbname']);
        $this->SetEnv('DB_USERNAME', $data['name']);
        $this->SetEnv('APP_URL', 'http://' . $data['host']);
        $this->SetEnv('DB_PASSWORD', $data['password']);
        Artisan::call('migrate');
        sleep(5);
        return redirect(route('admin_register'));
    }

    public function SetEnv($name, $value)
    {
        $path = base_path('.env');
        if (file_exists($path)) {
            file_put_contents($path, str_replace(
                $name . '=' . env($name), $name . '=' . $value, file_get_contents($path)
            ));
        }
    }
}
