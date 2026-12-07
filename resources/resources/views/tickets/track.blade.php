@extends('layouts.app')

@section('title', 'Track Repair')

@section('content')
    <h2>Track your repair</h2>
    <p>Enter the reference number you received when you submitted your request.</p>

    <form method="GET" action="{{ route('tickets.track') }}" class="filter-form">
        <input type="text" name="reference" value="{{ old('reference', session('last_reference')) }}" placeholder="Example: RT-261204-AB12C">
        <button type="submit" class="btn">Check status</button>
    </form>
    @error('reference') <p class="error">{{ $message }}</p> @enderror
@endsection
