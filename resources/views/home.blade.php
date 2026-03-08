@extends('layout')

@section('content')

<div class="text-center">

<h1>{{ $profile->name }}</h1>

<h3 class="text-danger">{{ $profile->title }}</h3>

<p class="mt-4">
{{ $profile->bio }}
</p>

</div>

@endsection