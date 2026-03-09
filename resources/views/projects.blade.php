@extends('layout')

@section('content')

<h2 class="mb-4 text-center">Video Projects</h2>

<div class="container projects-container">

<div class="row justify-content-center">

@foreach($projects as $project)

<div class="col-md-6 mb-4 d-flex">

<div class="video-card w-100 text-center">

<img src="{{ asset('images/' . $project->thumbnail) }}" class="project-img">

<h5 class="mt-3">{{ $project->title }}</h5>

<p>{{ $project->description }}</p>

<a href="{{ $project->video_url }}" class="btn btn-danger mt-auto">
View
</a>

</div>

</div>

@endforeach

</div>

</div>

@endsection