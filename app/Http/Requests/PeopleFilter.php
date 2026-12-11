<?php namespace App\Http\Requests;
use App\{Role,Status,Tariff,Panel,Phone,Moderation,Listing,Export};use App\Models\{Advert,Category,User,Promotion};use Illuminate\Support\Facades\{DB,Auth,Gate,RateLimiter};use Illuminate\Validation\Rule;use Illuminate\Validation\ValidationException;
class PeopleFilter extends \Illuminate\Foundation\Http\FormRequest{ protected $redirect="/users";function rules():array{return ['q'=>'nullable|string|max:255','direction'=>'nullable|in:asc,desc'];}}
