@extends('layout')
@section('title','Категории')
@section('content')
<button onclick="edit.showModal()">＋ Новая категория</button>
@foreach($tree as $root)
<div class="scroll bar"><table><tr><th>ID<th>Название<th>Slug<th>Опубликовано<th>Всего<th>Действия</tr>
@foreach(collect([$root])->concat($root->children) as $row)
<tr><td>{{$row->id}}<td><b>{{$row->parent_id?'　↳ ':''}}{{$row->name}}</b><td>{{$row->slug}}<td>{{$row->live+($row->parent_id?0:$root->children->sum('live'))}}<td>{{$row->adverts_count+($row->parent_id?0:$root->children->sum('adverts_count'))}}
<td><form method="post" action="/categories/{{$row->id}}" onsubmit="return confirm('Удалить категорию?')">@csrf @method('DELETE')
<button type="button" class="light" onclick="edit{{$row->id}}.showModal()">Изменить</button><button class="danger">Удалить</button></form>
@include('edit',['entry'=>$row])</td></tr>@endforeach</table></div>@endforeach
@include('edit',['entry'=>null])
@include('pages',['rows'=>$tree])
@endsection
