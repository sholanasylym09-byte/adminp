@extends('layout')
@section('title','Объявление')
@section('content')
<div class="grid"><section class="card"><small>#{{$item->id}} · {{$item->status->label()}}</small><h1>{{$item->title}}</h1>
@forelse($photos as $photo)<a href="{{$photo->path}}" target="_blank"><img width="43%" src="{{$photo->path}}" alt="Фото {{$photo->position}}"></a> @empty <p>Для публикации нужно фото</p> @endforelse
<p>{{\App\Panel::path($item)}} · {{$item->views}} просмотров</p><h2>{{$item->price}} ₸</h2><p style="white-space:pre-line">{{$item->body}}</p>
Создано @local($item->created_at) · Публикация @local($item->published_at)</section>
<div>@include('profile')
@foreach($item->status->next() as $next)
<form class="card" method="post" action="/adverts/{{$item->id}}/status">@csrf
<input type="hidden" name="expected" value="{{$item->status->value}}"><input type="hidden" name="target" value="{{$next->value}}">
@if($next===\App\Status::Live)<button @disabled($photos->isEmpty())>Опубликовать</button>
@else<textarea required minlength="10" name="reason" placeholder="Причина от 10 символов"></textarea><button class="danger">Отклонить</button>@endif</form>@endforeach
@if($item->status===\App\Status::Live)
<section class="card"><h2>Подключить или продлить</h2>@foreach(\App\Tariff::cases() as $t)
<form class="bar" method="post" action="/adverts/{{$item->id}}/service">@csrf {{$t->plan()[0]}} · {{$t->plan()[1]}} дн.<button class="right" name="type" value="{{$t->value}}">＋ {{$t->plan()[2]}} ₸</button></form>@endforeach</section>@endif</div></div>
<section class="card"><h2>Платные услуги</h2>
@forelse($services as $s)<div class="bar"><b>{{$s->type->plan()[0]}}</b> @local($s->starts) — @local($s->ends) · {{$s->price}} ₸ · {{$s->name}} <small>{{$s->state()}} @local($s->disabled)</small>
@if(!$s->disabled && $s->ends->isFuture())<form method="post" action="/adverts/{{$item->id}}/service/{{$s->id}}">@csrf<button name="type" value="{{$s->type->value}}" class="danger">Отключить</button></form>@endif</div>@empty Нет услуг @endforelse
@include('pages',['rows'=>$services])</section>
<section class="card"><h2>История статусов</h2>@forelse($history as $h)<p>@local($h->created_at) · {{$h->name}} · {{\App\Status::from($h->before)->label()}} → {{\App\Status::from($h->after)->label()}} · {{$h->reason}}</p>@empty Изменений пока нет @endforelse
@include('pages',['rows'=>$history])</section>
@endsection
