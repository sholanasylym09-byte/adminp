<?php namespace App;
use App\{Role,Status,Tariff,Panel,Phone,Moderation,Listing,Export};use App\Models\{Advert,Category,User,Promotion};use Illuminate\Support\Facades\{DB,Auth,Gate,RateLimiter};use Illuminate\Validation\Rule;use Illuminate\Validation\ValidationException;
class Panel{const ZONE='Asia/Almaty';
static function date($value){return $value?\Carbon\Carbon::parse($value)->setTimezone(self::ZONE)->format('d.m.Y H:i'):'';}
static function path($row){return ($row->parent?$row->parent.' / ':'').$row->category;}
static function counts($q,$key='status'){return $q->selectRaw("$key,count(*) as n")->groupBy($key)->toBase()->pluck('n',$key);}
static function home(){
$counts=self::counts(Advert::query());
$roles=self::counts(User::query(),'role');
$top=Advert::published()->orderByDesc('views')->latest('published_at')->limit(10)->get();
$active=self::counts(Promotion::active(),'type');
$month=now(self::ZONE)->startOfMonth();
$income=Promotion::where('starts','>=',$month->copy()->utc())->where('starts','<=',now())->selectRaw('type,sum(price) as total')->groupBy('type')->toBase()->pluck('total','type');
$logs=DB::table('export_logs as e')->join('users as u','u.id','e.moderator_id')->select('e.*','u.name')->latest('e.id')->limit(5)->get();
return view('home',compact('counts','roles','top','active','income','logs'));}}
