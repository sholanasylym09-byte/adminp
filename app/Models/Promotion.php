<?php namespace App\Models;
use App\{Role,Status,Tariff,Panel,Phone,Moderation,Listing,Export};use App\Models\{Advert,Category,User,Promotion};use Illuminate\Support\Facades\{DB,Auth,Gate,RateLimiter};use Illuminate\Validation\Rule;use Illuminate\Validation\ValidationException;
class Promotion extends \Illuminate\Database\Eloquent\Model{public $timestamps=false;protected $guarded=[];protected $table='advert_services';protected $casts=['type'=>Tariff::class,'starts'=>'datetime','ends'=>'datetime','disabled'=>'datetime'];
function scopeActive($q){$now=now();return $q->whereNull('disabled')->where('starts','<=',$now)->where('ends','>',$now);}
function state(){return match(true){!!$this->disabled=>'Отключена', $this->starts->isFuture()=>'Запланирована',$this->ends->isPast()=>'Истекла',default=>'Активна'};}}
