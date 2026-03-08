@extends('layout')

@section('content')

<h2>Contact</h2>

<div class="card mt-4">

<div class="card-body">

<p><strong>Email:</strong> {{ $contact->email }}</p>

<p><strong>Phone:</strong> {{ $contact->phone }}</p>

<p><strong>Location:</strong> {{ $contact->location }}</p>

<p><strong>Website:</strong> {{ $contact->website }}</p>

</div>

</div>

@endsection