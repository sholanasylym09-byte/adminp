<?php namespace App;
use App\{Role,Status,Tariff,Panel,Phone,Moderation,Listing,Export};use App\Models\{Advert,Category,User,Promotion};use Illuminate\Support\Facades\{DB,Auth,Gate,RateLimiter};use Illuminate\Validation\Rule;use Illuminate\Validation\ValidationException;
class Phone{static function normalize(string $value):?string{
if(!preg_match('/^\+?[0-9() -]+$/D',$value))return null;
$d=preg_replace('/\D/','',$value);
return preg_match('/^(?:7|8)?(\d{10})$/D',$d,$m)?'7'.$m[1]:null;}}
