@extends('layout')

@section('content')

<div class="hero-section">

<div>

<h1>{{ $profile->name }}</h1>

<h3 class="text-danger">{{ $profile->title }}</h3>

<img src="{{ asset('images/' . $profile->profile_image) }}"
class="rounded-circle mt-3 mb-3"
style="width:180px;height:180px;object-fit:cover;">

<p class="mt-3" style="max-width:700px;margin:auto;">
{{ $profile->bio }}
</p>

<a href="/projects" class="btn btn-danger mt-4 px-4 py-2">
View All Projects
</a>

</div>

</div>

@endsection