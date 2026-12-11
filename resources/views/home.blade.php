@extends('layout')
@section('title','Обзор')
@section('content')
@php($pending=$counts[\App\Status::Review->value]??0)
<div class="grid">@foreach(\App\Status::cases() as $status)
<a class="card {{$loop->first?'hero':''}}" href="/adverts?status[]={{$status->value}}">{{$status->label()}}<strong class="metric">{{$counts[$status->value]??0}}</strong>К объявлениям →</a>
@endforeach</div>
<div class="grid"><section class="card"><h2>Топ-10 по просмотрам</h2>
@foreach($top as $item)<div class="bar"><small>{{$loop->iteration}}</small><a href="/adverts/{{$item->id}}">{{$item->title}}</a><b class="right">{{$item->views}}</b></div>@endforeach</section>
<div><section class="card"><h2>Аккаунты</h2>@foreach(\App\Role::cases() as $role)<div class="bar">{{$role->label()}} <b class="right">{{$roles[$role->value]??0}}</b></div>@endforeach</section>
<section class="card"><h2>Услуги · {{now(\App\Panel::ZONE)->format('m.Y')}}</h2><table><tr><th>Тип<th>Активно<th>Выручка</tr>
@foreach(\App\Tariff::cases() as $t)<tr><td>{{$t->plan()[0]}}<td>{{$active[$t->value]??0}}<td>{{$income[$t->value]??0}} ₸</tr>@endforeach</table></section>
<section class="card"><h2>Последние выгрузки</h2>@forelse($logs as $log)<details><summary>@local($log->created_at) · {{$log->name}} · строк {{$log->rows}}</summary>{{ $log->filters }}</details>@empty Пока нет выгрузок @endforelse</section></div></div>
@endsection
