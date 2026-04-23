<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Team extends Model
{
    use HasFactory;

    protected $fillable = ['team_name', 'selected_event'];

    public function members()
    {
        return $this->hasMany(Member::class);
    }
}

