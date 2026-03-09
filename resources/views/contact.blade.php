@extends('layout')

@section('content')

<h2 class="text-center mb-5">Contact</h2>

<div class="container contact-wrapper">

<div class="contact-box">

<p>
<strong>Email:</strong>
{{ $contact->email }}
</p>

<p>
<strong>Phone:</strong>
{{ $contact->phone }}
</p>

<p>
<strong>Location:</strong>
{{ $contact->location }}
</p>

<p>
<strong>Website:</strong>
<a href="{{ $contact->website }}" target="_blank">
{{ $contact->website }}
</a>
</p>

</div>

</div>

@endsection