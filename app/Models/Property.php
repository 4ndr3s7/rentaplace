<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = [
        'user_id',
        'address',
        'rooms',
        'stratum',
        'pets_allowed',
        'price',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function images()
    {
        return $this->hasMany(PropertyImage::class);
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }
}
