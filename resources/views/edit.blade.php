<dialog id="edit{{$entry?->id}}"><h2>{{$entry?'Изменение':'Новая категория'}}</h2>
<form method="post" action="/categories{{$entry?'/'.$entry->id:''}}">@csrf
<label>Название<input required name="name" value="{{$entry?->name}}"></label>
<label>Родитель<select name="parent_id"><option value="">Корневая</option>@foreach($roots as $option)
@if($option->id!==$entry?->id)<option value="{{$option->id}}" @selected($option->id===$entry?->parent_id)>{{$option->name}}</option>@endif
@endforeach</select></label><button>Сохранить</button><button class="light" type="button" onclick="this.closest('dialog').close()">Отмена</button></form></dialog>
