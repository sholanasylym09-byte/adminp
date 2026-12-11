<?php

namespace App;

use App\Models\Advert;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class Listing
{
    public static function query(array $f = [])
    {
        $q = Advert::from('adverts')->join('users as u', 'u.id', 'adverts.user_id')->join('categories as c', 'c.id', 'adverts.category_id')->leftJoin('categories as p', 'p.id', 'c.parent_id')
            ->select('adverts.*', 'u.name as author', 'u.phone', 'u.email', 'u.role as author_role', 'u.created_at as registered', 'c.name as category', 'p.name as parent')
            ->addSelect(['photo' => DB::table('advert_photos')->select('path')->whereColumn('advert_id', 'adverts.id')->orderBy('position')->limit(1)])
            ->with(['promotions' => fn ($q) => $q->active()]);
        if (! empty($f['status'])) {
            $q->whereIn('adverts.status', $f['status']);
        }
        if (! empty($f['category'])) {
            $q->where(fn ($x) => $x->where('c.id', $f['category'])->orWhere('p.id', $f['category']));
        }
        foreach (['price_from' => '>=', 'price_to' => '<='] as $key => $op) {
            if (isset($f[$key])) {
                $q->where('price', $op, $f[$key]);
            }
        }
        foreach (['from', 'to'] as $key) {
            if (isset($f[$key])) {
                $date = Carbon::parse($f[$key], Panel::ZONE);
                $q->where('adverts.created_at', $key === 'from' ? '>=' : '<', ($key === 'from' ? $date : $date->addDay())->utc());
            }
        }
        if (! empty($f['paid'])) {
            $q->whereHas('promotions', fn ($x) => $x->active());
        }
        foreach (preg_split('/\s+/u', $f['q'] ?? '', -1, PREG_SPLIT_NO_EMPTY) as $word) {
            $pattern = '%'.strtr(mb_strtolower($word), ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
            $q->where(function ($x) use ($pattern) {
                foreach (['title', 'body', 'c.name', 'p.name', 'u.name'] as $field) {
                    $x->orWhereRaw("lower($field) like ? escape '!'", [$pattern]);
                }
            });
        }
        $dir = $f['direction'] ?? 'desc';

        return $q->orderBy('adverts.'.($f['sort'] ?? 'created_at'), $dir)->orderBy('adverts.id', $dir);
    }
}
