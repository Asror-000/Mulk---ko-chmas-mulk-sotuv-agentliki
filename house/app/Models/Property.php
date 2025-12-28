<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'district', 'district_id', 'description', 'price', 'phone','address',
        'status', 'assigned_agent_id','agent_id'
    ];

    public function images()
    {
        return $this->hasMany(PropertyImage::class);
    }

public function district() {
    return $this->belongsTo(District::class);
}

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

}
