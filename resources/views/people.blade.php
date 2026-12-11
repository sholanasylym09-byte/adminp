@extends('layout')
@section('title','Пользователи')
@section('content')
<form class="card"><input name="q" value="{{request('q')}}" placeholder="ID, телефон или email"><select name="direction"><option value="desc">Сначала больше публикаций</option><option value="asc" @selected(request('direction')==='asc')>Сначала меньше публикаций</option></select><button>Найти</button><a href="/users">Сбросить</a></form>
<div class="scroll"><table><tr><th>ID<th>Имя<th>Телефон<th>Email<th>Роль<th>Опубликовано<th>Регистрация</tr>
@forelse($rows as $u)<tr><td>{{$u->id}}<td><a href="/users/{{$u->id}}">{{$u->name}}</a><td class="nowrap">{{$u->formatted}}<td>{{$u->email}}<td>{{$u->role->label()}}<td>{{$u->live}}<td>@local($u->created_at)</tr>@empty<tr><td colspan="7">Ничего не найдено</tr>@endforelse</table></div>@include('pages')
@endsection
