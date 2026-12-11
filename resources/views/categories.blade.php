@extends('layout')
@section('title','Категории')
@section('content')
<button onclick="edit.showModal()">＋ Новая категория</button>

<div class="scroll bar"><table><tr><th>ID<th>Название<th>Slug<th>Опубликовано<th>Всего<th>Действия</tr>
@foreach($tree as $row)
<tr><td>{{$row->id}}<td><b>{{$row->parent_id?'　↳ ':''}}@if($loop->first && $row->parent_id){{$row->root_name}} / @endif{{$row->name}}</b><td>{{$row->slug}}<td>{{$row->live}}<td>{{$row->adverts_count}}
<td><form method="post" action="/categories/{{$row->id}}" onsubmit="return confirm('Удалить категорию?')">@csrf @method('DELETE')
<button type="button" class="light" onclick="edit{{$row->id}}.showModal()">Изменить</button><button class="danger">Удалить</button></form>
@include('edit',['entry'=>$row])</td></tr>@endforeach</table></div>
@include('edit',['entry'=>null])
@include('pages',['rows'=>$tree])
@endsection
