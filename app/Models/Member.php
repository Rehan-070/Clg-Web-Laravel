<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Member extends Model
{
    use HasFactory;

    protected $fillable = ['team_id', 'prn', 'roll', 'branch', 'year', 'mobile', 'email', 'is_leader'];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}