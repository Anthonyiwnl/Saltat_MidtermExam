@extends('layout')

@section('content')

<h2 class="mb-4">Video Projects</h2>

<div class="row">

@foreach($projects as $project)

<div class="col-md-4 mb-4">

<div class="video-card">

<img src="{{ asset('images/' . $project->thumbnail) }}">

<h5 class="mt-3">{{ $project->title }}</h5>

<p>{{ $project->description }}</p>

<a href="{{ $project->video_url }}" class="btn btn-danger">
Watch Video
</a>

</div>

</div>

@endforeach

</div>

@endsection