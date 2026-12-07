@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
    <h2>Contact us</h2>
    <p>Have a question about a repair? Send us a message.</p>

    <form method="POST" action="{{ route('contact.store') }}" class="contact-form" novalidate>
        @csrf

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}">
        @error('name') <p class="error">{{ $message }}</p> @enderror

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}">
        @error('email') <p class="error">{{ $message }}</p> @enderror

        <label for="message">Message</label>
        <textarea id="message" name="message" rows="5">{{ old('message') }}</textarea>
        @error('message') <p class="error">{{ $message }}</p> @enderror

        <button type="submit" class="btn">Send message</button>
    </form>
@endsection
