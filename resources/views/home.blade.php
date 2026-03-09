@extends('layout')

@section('content')

<div class="text-center">

<h1>{{ $profile->name }}</h1>

<h3 class="text-danger">{{ $profile->title }}</h3>

<img src="{{ asset('images/PICTURE.png') }}"
class="rounded-circle mt-3 mb-3"
style="width:180px;height:180px;object-fit:cover;">

<p class="mt-3">

{{ $profile->bio }}

</p>

</div>

@endsection