@extends('layouts.app')

@section('title', 'Services')

@section('content')
    <h2>Our services</h2>

    <form method="GET" action="{{ route('services.index') }}" class="filter-form">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search services...">

        <select name="category">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn">Search</button>
        <a href="{{ route('services.index') }}" class="btn btn-light">Reset</a>
    </form>

    <div class="grid">
        @forelse ($services as $service)
            <x-service-card :service="$service" />
        @empty
            <p>No services matched your search.</p>
        @endforelse
    </div>
@endsection
