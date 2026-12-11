<?php namespace App\Http\Controllers;
use App\{Role,Status,Tariff,Panel,Phone,Moderation,Listing,Export};use App\Models\{Advert,Category,User,Promotion};use Illuminate\Support\Facades\{DB,Auth,Gate,RateLimiter};use Illuminate\Validation\Rule;use Illuminate\Validation\ValidationException;
class SessionController{function store(\App\Http\Requests\Login $request){
$id=mb_strtolower(trim($request->input('login')));
$phone=Phone::normalize($id);
$key=hash('sha256',($phone??$id).'|'.$request->ip());
if(RateLimiter::tooManyAttempts($key,5))return back()->withErrors('Повторите через '.gmdate('i:s',RateLimiter::availableIn($key)));
if(!Auth::attempt([($phone?'phone':'email')=>$phone??$id,'password'=>$request->password,'role'=>Role::Moderator->value])){
RateLimiter::hit($key,600);return back()->withErrors(["login"=>$request::ERROR]);}
RateLimiter::clear($key);$request->session()->regenerate();return redirect('/');}
function destroy(){Auth::logout();request()->session()->invalidate();request()->session()->regenerateToken();return redirect('/login');}}
