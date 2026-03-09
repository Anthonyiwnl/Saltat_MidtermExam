@extends('layout')

@section('content')

<h2>Experience</h2>

@foreach($experience as $exp)

<div class="video-card mb-3">

<h4>{{ $exp->company }}</h4>

<h6 class="text-danger">{{ $exp->role }}</h6>

<p>{{ $exp->duration }}</p>

<p>{{ $exp->description }}</p>

</div>

@endforeach

@endsection