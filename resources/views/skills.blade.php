@extends('layout')

@section('content')

<h2 class="mb-4">Skills</h2>

<div class="row skills-grid">

@foreach($skills as $skill)

<div class="col-md-4 mb-4">

<div class="skill-card">

<div class="card-img-top">
<img src="{{ asset('images/' . $skill->image) }}" class="skill-img">
</div>

<h5 class="card-title">{{ $skill->skill_name }}</h5>

<p class="card-text">
{{ $skill->description }}
</p>

</div>

</div>

@endforeach

</div>

@endsection