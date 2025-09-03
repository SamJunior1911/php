<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'vp_users'; // Kiểm tra lại nếu cần

    protected $fillable = [
        'email',
        'password',
        'level',
        'address',
        'phone',
        'email_verified_at',
        'created_at',
        'updated_at'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed', // Chỉ dùng nếu Laravel 10+, nếu không hãy thay bằng 'string'
        'phone' => 'string', // Tránh mất số 0 nếu kiểu dữ liệu trong DB là INT
    ];
}
