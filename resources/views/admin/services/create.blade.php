@extends('layouts.app')

@section('title', 'Add Service')

@section('content')
    <h2>Add a service</h2>

    <form method="POST" action="{{ route('admin.services.store') }}" class="contact-form" novalidate>
        @include('admin.services._form')
        <button type="submit" class="btn">Save service</button>
        <a href="{{ route('admin.services.index') }}">Cancel</a>
    </form>
@endsection
