<?php

use Illuminate\Support\Facades\Route;
// Запросы типа Get:
Route::get('/', 'App\Http\Controllers\Admin\MainAdminController@Get')->name('main_admin');
Route::get('/auth', 'App\Http\Controllers\Admin\AuthAdminController@ShowAdminAuthForm')->name('admin_auth');
Route::get('/answer', 'App\Http\Controllers\Admin\AnswerController@ShowAllAnswer')->name('answer');
Route::get('/register', 'App\Http\Controllers\Admin\AuthAdminController@ShowRegisterForm')->name('admin_register');
Route::get('/create_new_posts', 'App\Http\Controllers\Admin\PostController@CreateNewPosts')->name('create_new_post');
Route::get('/create_new_equipment', 'App\Http\Controllers\Admin\EquipmentController@CreateNewEquipment')->name('create_new_equipment');
Route::get('/all_messages', 'App\Http\Controllers\Admin\MessagesController@ShowAllMessages')->name('all_messages');
Route::get('/create_new_equipment_type', 'App\Http\Controllers\Admin\EquipmentController@CreateNewEquipmentType')->name('create_new_equipment_type');
Route::get('/create-answer/{id}', 'App\Http\Controllers\Admin\AnswerController@CreateAnswerForm')->name('create-answer');
Route::get('/logout', 'App\Http\Controllers\Admin\AuthAdminController@Logout')->name('admin_logout');


// Запросы типа Post:
Route::post('/create_new_equipment_process', 'App\Http\Controllers\Admin\EquipmentController@CreateNewEquipmentProcess')->name('create_new_equipment_process');
Route::post('/create_new_equipment_type_process', 'App\Http\Controllers\Admin\EquipmentController@CreateNewEquipmentTypeProcess')->name('create_new_equipment_type_process');
Route::post('/create_posts_process', 'App\Http\Controllers\Admin\PostController@CreatePostsProcess')->name('create_post_process');
Route::post('/register_process', 'App\Http\Controllers\Admin\AuthAdminController@RegisterProcess')->name('admin_register_process');
Route::post('/auth_process', 'App\Http\Controllers\Admin\AuthAdminController@AuthAdminProcess')->name('admin_auth_process');
Route::post('/create_new_answer_process/{id}', 'App\Http\Controllers\Admin\AnswerController@CreateAnswerProcess')->name('create_new_answer_process');
