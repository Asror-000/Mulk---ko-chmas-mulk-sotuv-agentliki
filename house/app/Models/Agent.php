<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Agent extends Authenticatable
{
    protected $guard = 'agent';

    protected $fillable = [
        'name',
        'district_id',
        'phone',
        'password',
    ];

    protected $hidden = [
        'password',
    ];
}

