<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class UserYms extends Authenticatable
{
    protected $connection = 'mysql_shared';
    protected $table = 'users_yms';
    protected $primaryKey = 'pk_users';

    protected $fillable = [
        'username',
        'password',
        'roles',
        'permissions',
        'privileges',
        'system',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];
}
