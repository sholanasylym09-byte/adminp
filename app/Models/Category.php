<?php namespace App\Models;
use App\{Role,Status,Tariff,Panel,Phone,Moderation,Listing,Export};use App\Models\{Advert,Category,User,Promotion};use Illuminate\Support\Facades\{DB,Auth,Gate,RateLimiter};use Illuminate\Validation\Rule;use Illuminate\Validation\ValidationException;
class Category extends \Illuminate\Database\Eloquent\Model{public $timestamps=false;protected $guarded=[];function children(){return $this->hasMany(self::class,'parent_id');}function adverts(){return $this->hasMany(Advert::class);}}
