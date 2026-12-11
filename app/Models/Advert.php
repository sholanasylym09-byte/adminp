<?php

namespace App\Models;

use App\Status;
use Illuminate\Database\Eloquent\Model;

class Advert extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    protected $casts = ['status' => Status::class, 'created_at' => 'datetime', 'published_at' => 'datetime'];

    public function promotions()
    {
        return $this->hasMany(Promotion::class);
    }

    public function scopePublished($q)
    {
        return $q->where('status', Status::Live);
    }
}
