@extends('layout')

@section('content')

<h2 class="mb-4">Experience</h2>

@foreach($experience as $exp)

<div class="card mb-3">

<div class="card-body">

<h4>{{ $exp->company }}</h4>

<h6 class="text-danger">{{ $exp->role }}</h6>

<p>{{ $exp->duration }}</p>

<p>{{ $exp->description }}</p>

</div>

</div>

@endforeach

@endsection