@extends('layouts.app')

@section('title', 'Edit Service')

@section('content')
    <h2>Edit service</h2>

    <form method="POST" action="{{ route('admin.services.update', $service) }}" class="contact-form" novalidate>
        @method('PUT')
        @include('admin.services._form')
        <button type="submit" class="btn">Update service</button>
        <a href="{{ route('admin.services.index') }}">Cancel</a>
    </form>
@endsection
