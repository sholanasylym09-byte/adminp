<?php

namespace App\Models;

use App\Role;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends \Illuminate\Foundation\Auth\User
{
    use HasFactory;

    protected $hidden = ['password'];

    protected $casts = ['role' => Role::class];

    public function adverts()
    {
        return $this->hasMany(Advert::class);
    }

    public function getFormattedAttribute()
    {
        return preg_replace('/^7(...)(...)(..)(..)$/', '+7 ($1) $2-$3-$4', $this->phone);
    }
}
