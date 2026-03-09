@extends('layout')

@section('content')

<h2 class="text-center mb-5">Experience</h2>

<div class="container-fluid experience-wrapper">

<div class="row g-4 justify-content-center">

@foreach($experience as $exp)

<div class="col-lg-3 col-md-6 d-flex">

<div class="experience-card">

<div class="exp-content">

<h4 class="exp-company">{{ $exp->company }}</h4>

<p class="exp-role">{{ $exp->role }}</p>

<p class="exp-date">{{ $exp->duration }}</p>

<p class="exp-desc">
{{ $exp->description }}
</p>

</div>

</div>

</div>

@endforeach

</div>

</div>

@endsection