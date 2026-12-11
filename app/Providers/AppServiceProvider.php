<?php namespace App\Providers;
use App\{Role,Status,Tariff,Panel,Phone,Moderation,Listing,Export};use App\Models\{Advert,Category,User,Promotion};use Illuminate\Support\Facades\{DB,Auth,Gate,RateLimiter};use Illuminate\Validation\Rule;use Illuminate\Validation\ValidationException;
class AppServiceProvider extends \Illuminate\Support\ServiceProvider{function boot():void{Gate::define('moderate',fn(User $user)=>$user->role===Role::Moderator); \Illuminate\Support\Facades\Blade::directive('local',fn($expression)=>"<?php echo \\App\\Panel::date($expression); ?>");}}
