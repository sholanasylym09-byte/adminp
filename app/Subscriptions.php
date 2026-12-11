<?php namespace App;
use App\{Role,Status,Tariff,Panel,Phone,Moderation,Listing,Export};use App\Models\{Advert,Category,User,Promotion};use Illuminate\Support\Facades\{DB,Auth,Gate,RateLimiter};use Illuminate\Validation\Rule;use Illuminate\Validation\ValidationException;
class Subscriptions{static function apply(int $id,Tariff $type,?int $cancel=null){
DB::transaction(function()use($id,$type,$cancel){
$a=Advert::lockForUpdate()->findOrFail($id);
if($a->status!==Status::Live)throw ValidationException::withMessages(['type'=>'Нужна публикация']);
$now=now();$queue=$a->promotions()->where('type',$type)->whereNull('disabled')->where('ends','>',$now);
if($cancel){
(clone $queue)->findOrFail($cancel);
$queue->where(fn($q)=>$q->where('id',$cancel)->orWhere('starts','>',$now))->update(['disabled'=>$now,'disabled_by'=>Auth::id()]);return;}
[, $days,$price]=$type->plan();$start=$queue->latest('ends')->first()?->ends??$now;
$a->promotions()->create(['type'=>$type,'price'=>$price,'starts'=>$start,'ends'=>$start->copy()->addDays($days),'moderator_id'=>Auth::id()]);
});return back()->with('ok','Услуги обновлены');}}
