<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $fillable = [
        'name', 'department', 'admin_id', 'college_key', 'college_code',
        'mobile', 'email', 'password',
    ];
    
    protected $hidden = ['password'];
}
