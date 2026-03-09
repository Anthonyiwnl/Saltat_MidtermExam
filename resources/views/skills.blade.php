@extends('layout')

@section('content')

<h2>Skills</h2>

@foreach($skills as $skill)

<h5>{{ $skill->skill_name }}</h5>

<div class="progress mb-3">

<div class="progress-bar bg-danger"
style="width: {{ $skill->skill_level }}%">

{{ $skill->skill_level }}%

</div>

</div>

@endforeach

@endsection