<?php

namespace App\Models;

use App\Tariff;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    protected $table = 'advert_services';

    protected $casts = ['type' => Tariff::class, 'starts' => 'datetime', 'ends' => 'datetime', 'disabled' => 'datetime'];

    public function scopeActive($q)
    {
        $now = now();

        return $q->whereNull('disabled')->where('starts', '<=', $now)->where('ends', '>', $now);
    }

    public function state()
    {
        return match (true) {
            (bool) $this->disabled => 'Отключена', $this->starts->isFuture() => 'Запланирована',$this->ends->isPast() => 'Истекла',default => 'Активна'
        };
    }
}
