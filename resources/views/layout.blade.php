<!doctype html><html lang="ru"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>@yield('title') · Гик-барахолка</title><link rel="stylesheet" href="/panel.css">
<body><header><nav><a class="brand" href="/"><b>✦</b> Гик-барахолка</a>
@auth
@foreach(['/' =>'Обзор','categories'=>'Категории','adverts'=>'Объявления','users'=>'Пользователи'] as $url=>$label)
<a class="{{ request()->is($url,$url.'/*')?'current':'' }}" href="{{url($url)}}">{{$label}} @if($url==='adverts')<small>{{ $pending ?? \App\Models\Advert::where('status',\App\Status::Review)->count() }}</small>@endif</a>
@endforeach
<form method="post" action="/logout">@csrf {{auth()->user()->name}} <button class="light">Выйти</button></form>
@endauth</nav></header>
<main><h1>@yield('title')</h1>
@if($errors->any())<aside role="alert">{{$errors->first()}}</aside>@endif
@if(session('ok'))<aside>{{session('ok')}}</aside>@endif
@yield('content')</main></body></html>
