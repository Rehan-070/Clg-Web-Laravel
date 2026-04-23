<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DashboardContent extends Model
{
    protected $fillable = ['section', 'field', 'value'];
}
