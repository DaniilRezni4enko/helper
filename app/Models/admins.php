<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class admins extends Model
{
    use HasFactory;

    protected $fillable = [
        'login',
        'name',
        'password',
        'answers',
        'email',
        'image',
    ];
}
