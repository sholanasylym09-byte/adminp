<?php namespace Database\seeders;
use App\{Role,Status,Tariff,Panel,Phone,Moderation,Listing,Export};use App\Models\{Advert,Category,User,Promotion};use Illuminate\Support\Facades\{DB,Auth,Gate,RateLimiter};use Illuminate\Validation\Rule;use Illuminate\Validation\ValidationException;
class LoadTestSeeder extends \Illuminate\Database\Seeder{function run():void{
for($batch=0;$batch<100;$batch++){
$rows=[];
for($i=0;$i<500;$i++)$rows[]=['user_id'=>5,'category_id'=>7+$i%14,'title'=>'Коллекция '.($batch*500+$i),'body'=>'Нагрузочная проверка','price'=>100+$i,'views'=>$i,'status'=>Status::Review->value,'created_at'=>now()->toDateTimeString()];
DB::table('adverts')->insert($rows);}
}}
