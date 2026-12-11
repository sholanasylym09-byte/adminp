<?php namespace App\Http;
use App\{Role,Status,Tariff,Panel,Phone,Moderation,Listing,Export};use App\Models\{Advert,Category,User,Promotion};use Illuminate\Support\Facades\{DB,Auth,Gate,RateLimiter};use Illuminate\Validation\Rule;use Illuminate\Validation\ValidationException;
class Moderator{function handle($request,$next){if(Gate::denies('moderate'))return app(Controllers\SessionController::class)->destroy();return $next($request);}}
