<?php namespace App\Http\Controllers;
use App\{Role,Status,Tariff,Panel,Phone,Moderation,Listing,Export};use App\Models\{Advert,Category,User,Promotion};use Illuminate\Support\Facades\{DB,Auth,Gate,RateLimiter};use Illuminate\Validation\Rule;use Illuminate\Validation\ValidationException;
class People{function index(\App\Http\Requests\PeopleFilter $request){
$query=User::withCount(['adverts as live'=>fn($q)=>$q->published()]);
if($request->filled('q')){$s=trim($request->q);
$query->where(function($q)use($s){$q->whereRaw('lower(email)=?',[mb_strtolower($s)]);
if(ctype_digit($s))$q->orWhere('id',(int)$s);
if($phone=Phone::normalize($s))$q->orWhere('phone',$phone);});}
return view('people',['rows'=>$query->orderBy('live',$request->direction??'desc')->orderBy('id')->paginate(20)->withQueryString()]);}
function show(User $user){return view('person',['person'=>$user,'counts'=>Panel::counts($user->adverts()),'rows'=>$user->adverts()->latest()->paginate(20)->withQueryString()]);}}
