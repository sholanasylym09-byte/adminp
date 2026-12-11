<?php namespace App\Http\Requests;
use App\{Role,Status,Tariff,Panel,Phone,Moderation,Listing,Export};use App\Models\{Advert,Category,User,Promotion};use Illuminate\Support\Facades\{DB,Auth,Gate,RateLimiter};use Illuminate\Validation\Rule;use Illuminate\Validation\ValidationException;
class Purchase extends \Illuminate\Foundation\Http\FormRequest{ function rules():array{return ['type'=>['required',Rule::enum(Tariff::class)]];}}
