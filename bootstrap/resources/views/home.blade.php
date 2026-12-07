@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <section class="hero">
        <h2>Fast, honest repairs for your phone and computer</h2>
        <p>Drop off your device, get a reference number, and check your repair status online anytime.</p>
        <a class="btn" href="{{ route('services.index') }}">View our services</a>
    </section>

    <section>
        <h2>Popular services</h2>
        <div class="grid">
            @forelse ($featured as $service)
                <x-service-card :service="$service" />
            @empty
                <p>No services available yet.</p>
            @endforelse
        </div>
    </section>
@endsection
