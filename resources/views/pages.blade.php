@if($rows instanceof \Illuminate\Pagination\Paginator)<div class="bar">@if($rows->previousPageUrl())<a href="{{$rows->previousPageUrl()}}">← Назад</a>@endif @if($rows->nextPageUrl())<a href="{{$rows->nextPageUrl()}}">Далее →</a>@endif</div>@elseif($rows->hasPages())<div class="bar"><span>{{$rows->firstItem()}}–{{$rows->lastItem()}} из {{$rows->total()}}</span>
@foreach($rows->getUrlRange(max(1,$rows->currentPage()-2),min($rows->lastPage(),$rows->currentPage()+2)) as $i=>$url)
<a class="{{$rows->currentPage()==$i?'btn':'light'}}" href="{{$url}}">{{$i}}</a>
@endforeach</div>@endif
