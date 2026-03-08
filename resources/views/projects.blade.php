@extends('layout')

@section('content')

<h2 class="mb-4">My Video Projects</h2>

<div class="row">

@foreach($projects as $project)

<div class="col-md-4 mb-4">

<div class="card">

<img src="{{ $project->thumbnail }}" class="card-img-top">

<div class="card-body">

<h5>{{ $project->title }}</h5>

<p>{{ $project->description }}</p>

<a href="{{ $project->video_url }}" class="btn btn-danger">
Watch Video
</a>

</div>

</div>

</div>

@endforeach

</div>

@endsection