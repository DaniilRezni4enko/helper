<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// Запросы типа GET
Route::get('/', 'App\Http\Controllers\MainController@Get')->name('main');
Route::get('/auth', 'App\Http\Controllers\AuthController@ShowAuthForm')->name('auth');
Route::get('/register', 'App\Http\Controllers\AuthController@ShowRegisterForm')->name('register');
Route::get('/logout', 'App\Http\Controllers\AuthController@Logout')->name('logout');
Route::get('/profile', 'App\Http\Controllers\ProfileController@ShowUserProfile')->name('profile');
Route::get('/equipments' , 'App\Http\Controllers\EquipmentController@ShowEquipmentLists')->name('equipment_lists');
Route::get('/equipment/{id}' , 'App\Http\Controllers\EquipmentController@ShowEquipmentStr')->name('equipment_str');
Route::get('/answers', 'App\Http\Controllers\AnswerController@ShowAllAnswer')->name('answers');
Route::get('/all_message', 'App\Http\Controllers\MessageController@Show_All')->name('all_message');
Route::get('/message/{id}', 'App\Http\Controllers\MessageController@ShowMessageStr')->name('message');
Route::get('/create_new_message', 'App\Http\Controllers\MessageController@ShowCreateNewMessageForm')->name('create_new_message');
Route::get('/answer/{id}', 'App\Http\Controllers\AnswerController@ShowAnswerStr')->name('answer');
Route::get('/update_image', 'App\Http\Controllers\ProfileController@ShowUpdateImageForm')->name('update_image');

// Запросы типа POST
Route::post('/create_new_message_process', 'App\Http\Controllers\MessageController@CreateNewMessage')->name('create_new_message_process');
Route::post('/start_process', 'App\Http\Controllers\Base\CreateTableController@CreateTable')->name('start_process');
Route::post('/auth_process', 'App\Http\Controllers\AuthController@AuthProcess')->name('auth_process');
Route::post('/register_process', 'App\Http\Controllers\AuthController@RegisterProcess')->name('register_process');
Route::post('/update_image_process', 'App\Http\Controllers\ProfileController@UpdateImageProcess')->name('update_image_process');
Route::post('/mail/{mass}', 'App\Http\Controllers\Base\EmailController@EmailToAdminAboutNewMessage')->name('mail');

