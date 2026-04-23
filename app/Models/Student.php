<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // if you want login later

class Student extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
    ];

    // Hide password from JSON
    protected $hidden = [
        'password',
    ];
    public function member()
    {
        return $this->hasOne(Member::class, 'email', 'email');
    }
}
