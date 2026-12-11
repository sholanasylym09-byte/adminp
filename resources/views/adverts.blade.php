@extends('layout')
@section('title','Объявления')
@section('content')
<form class="card">
<label>Поиск<input name="q" value="{{request('q')}}" placeholder="Название, текст, автор"></label>
<label>Категория<select name="category"><option value="">Все категории</option>@foreach($categories as $c)<option value="{{$c->id}}" @selected(request('category')==$c->id)>{{\App\Panel::path($c)}}</option>@endforeach</select></label>
@foreach(['price_from'=>'Цена от','price_to'=>'Цена до','from'=>'Создано с','to'=>'До'] as $key=>$label)
<label>{{$label}}<input style="width:145px" name="{{$key}}" type="{{str_starts_with($key,'price')?'number':'date'}}" step="{{str_starts_with($key,'price')?'0.01':'1'}}" value="{{request($key)}}"></label>
@endforeach
@foreach(\App\Status::cases() as $s)<label><input type="checkbox" name="status[]" value="{{$s->value}}" @checked(in_array($s->value,request('status',[])))>{{$s->label()}}</label>@endforeach
<label><input type="checkbox" name="paid" value="1" @checked(request('paid'))>С активными услугами</label>
<select name="sort">@foreach(['created_at'=>'Дата создания','price'=>'Цена','views'=>'Просмотры'] as $key=>$label)<option value="{{$key}}" @selected(request('sort')===$key)>{{$label}}</option>@endforeach</select>
<select name="direction"><option value="desc">По убыванию</option><option value="asc" @selected(request('direction')==='asc')>По возрастанию</option></select>
<button>Применить</button><a href="/adverts">Сбросить</a><button class="light right" formaction="/adverts/export">↓ Экспорт CSV</button></form>
<div class="scroll"><table><tr><th>ID<th>Фото<th>Объявление<th>Категория<th>Цена<th>Автор<th>Статус<th>Просмотры<th>Создано</tr>
@forelse($rows as $a)
<tr><td>{{$a->id}}<td>@if($a->photo)<img src="{{$a->photo}}" width="58" alt="">@else — @endif
<td><a href="/adverts/{{$a->id}}"><b>{{$a->title}}</b></a><br>@foreach($a->promotions as $promo)<small>✦ {{$promo->type->plan()[0]}}</small>@endforeach
<td>{{\App\Panel::path($a)}}<td class="nowrap">{{$a->price}} ₸<td><a href="/users/{{$a->user_id}}">{{$a->author}}</a><td><small class="{{$a->status->value}}">{{$a->status->label()}}</small><td>{{$a->views}}<td>@local($a->created_at)</tr>
@empty<tr><td colspan="9">Нет объявлений по выбранным условиям</tr>@endforelse</table></div>@include('pages')
@endsection
