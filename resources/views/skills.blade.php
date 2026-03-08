@extends('layout')

@section('content')

<h2 class="mb-4">My Skills</h2>

@foreach($skills as $skill)

<div class="mb-4">

<h5>{{ $skill->skill_name }}</h5>

<div class="progress">

<div class="progress-bar bg-danger"
style="width: {{ $skill->skill_level }}%">

{{ $skill->skill_level }}%

</div>

</div>

</div>

@endforeach

@endsection