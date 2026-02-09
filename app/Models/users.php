<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class users extends Model
{
    use HasFactory;

    protected $fillable = [
        'login',
        'name',
        'surname',
        'patronymic',
        'post',
        'messages',
        'email',
        'password',
        'equipment',
        'image'
    ];
}
