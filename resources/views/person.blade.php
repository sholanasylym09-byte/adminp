@extends('layout')
@section('title','Профиль')
@section('content')
@include('profile')
<section class="card"><h2>Объявления</h2>@foreach($rows as $row)<p><a href="/adverts/{{$row->id}}">{{$row->title}}</a> · {{$row->status->label()}}</p>@endforeach</section>@include('pages')
@endsection
