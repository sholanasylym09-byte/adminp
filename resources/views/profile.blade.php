<section class="card"><h2><a href="/users/{{$person->id}}">{{$person->name}} · #{{$person->id}}</a></h2><p>{{$person->formatted}} · {{$person->email}}</p><p>{{$person->role->label()}} · с @local($person->created_at)</p>
@foreach(\App\Status::cases() as $s)<small class="{{$s->value}}">{{$s->label()}} · {{$counts[$s->value]??0}}</small> @endforeach</section>
