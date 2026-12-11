<?php

namespace App;

use App\Models\Advert;
use App\Models\Promotion;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class Panel
{
    const ZONE = 'Asia/Almaty';

    public static function date($value)
    {
        return $value ? Carbon::parse($value)->setTimezone(self::ZONE)->format('d.m.Y H:i') : '';
    }

    public static function path($row)
    {
        return ($row->parent ? $row->parent.' / ' : '').$row->category;
    }

    public static function counts($q, $key = 'status')
    {
        return $q->selectRaw("$key,count(*) as n")->groupBy($key)->toBase()->pluck('n', $key);
    }

    public static function home()
    {
        $counts = self::counts(Advert::query());
        $roles = self::counts(User::query(), 'role');
        $top = Advert::published()->orderByDesc('views')->latest('published_at')->limit(10)->get();
        $active = self::counts(Promotion::active(), 'type');
        $month = now(self::ZONE)->startOfMonth();
        $income = Promotion::where('starts', '>=', $month->copy()->utc())->where('starts', '<=', now())->selectRaw('type,sum(price) as total')->groupBy('type')->toBase()->pluck('total', 'type');
        $logs = DB::table('export_logs as e')->join('users as u', 'u.id', 'e.moderator_id')->select('e.*', 'u.name')->latest('e.id')->limit(5)->get();

        return view('home', compact('counts', 'roles', 'top', 'active', 'income', 'logs'));
    }
}
