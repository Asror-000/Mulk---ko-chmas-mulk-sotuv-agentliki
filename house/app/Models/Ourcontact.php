<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ourcontact extends Model
{
    use HasFactory;

    protected $fillable = [
        'address',
        'phone',
        'insta',
        'href',
    ];
}
