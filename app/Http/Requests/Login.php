<?php namespace App\Http\Requests;
use App\{Role,Status,Tariff,Panel,Phone,Moderation,Listing,Export};use App\Models\{Advert,Category,User,Promotion};use Illuminate\Support\Facades\{DB,Auth,Gate,RateLimiter};use Illuminate\Validation\Rule;use Illuminate\Validation\ValidationException;
class Login extends \Illuminate\Foundation\Http\FormRequest{const ERROR='Неверный логин или пароль';function messages(){return ['*'=>self::ERROR];} function rules():array{return ['login'=>'required|string|max:255','password'=>'required|string'];}}
