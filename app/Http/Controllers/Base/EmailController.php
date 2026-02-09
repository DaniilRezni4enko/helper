<?php

namespace App\Http\Controllers\Base;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmailController extends Controller
{
    public function EmailToAdminAboutNewMessage($mass) {
        $max_admin_id = DB::table('admins')->max('id');
        for ($i=1; $i <= $max_admin_id; $i++) {
            $email = DB::table('admins')->where('id', $i)->value('email');
            if (strlen($email) > 3) {
                $txt = $mass['text'];
                $reason = $mass['reason'];
                $level = $mass['level'];
                $url = $_SERVER['HTTP_HOST'];
                if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') {
                    $protocol = 'https://';
                } else {
                    $protocol = 'http://';
                }
                $files = count($mass['filename']);
                $url = $protocol . $_SERVER['HTTP_HOST'] . '/message/' . $mass['id'];
                $text = "<html><body><b>Причина: </b>$txt<br><b>Уровень важности: </b>$level<br><b>Текст заявки: </b>$txt<br><b>Прикреплено файлов: </b>$files<br><b>Перейти: </b>$url</body></html>";
                $headers = implode("\r\n", [
                    'MIME-Version: 1.0',
                    'Content-Type: text/html; charset=ISO-8859-1',
                    'X-Mailer: PHP/' . PHP_VERSION
                ]);
                mail($email, "Получена новая заявка: " . $mass['reason'], $text, $headers);
            }
        }
    }
}
