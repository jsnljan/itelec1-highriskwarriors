@extends('layouts.app')

@section('title', 'Request Repair')

@section('content')
    <h2>Request a repair</h2>
    <p>Fill in your details and choose the services you need. You will get a reference number to track your repair.</p>

    @if (session('last_reference'))
        <p class="note">
            Your last ticket: <a href="{{ route('tickets.show', session('last_reference')) }}">{{ session('last_reference') }}</a>
        </p>
    @endif

    <form method="POST" action="{{ route('tickets.store') }}" class="contact-form" novalidate>
        @csrf

        <label for="customer_name">Your name</label>
        <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', session('customer_name')) }}">
        @error('customer_name') <p class="error">{{ $message }}</p> @enderror

        <label for="contact_number">Contact number</label>
        <input type="text" id="contact_number" name="contact_number" value="{{ old('contact_number') }}">
        @error('contact_number') <p class="error">{{ $message }}</p> @enderror

        <label for="device_type">Device type</label>
        <select id="device_type" name="device_type">
            <option value="">Choose...</option>
            @foreach (['Phone', 'Tablet', 'Laptop', 'Desktop'] as $type)
                <option value="{{ $type }}" @selected(old('device_type') === $type)>{{ $type }}</option>
            @endforeach
        </select>
        @error('device_type') <p class="error">{{ $message }}</p> @enderror

        <label for="device_model">Device model</label>
        <input type="text" id="device_model" name="device_model" value="{{ old('device_model') }}">
        @error('device_model') <p class="error">{{ $message }}</p> @enderror

        <label for="problem_description">What is the problem?</label>
        <textarea id="problem_description" name="problem_description" rows="4">{{ old('problem_description') }}</textarea>
        @error('problem_description') <p class="error">{{ $message }}</p> @enderror

        <label>Services needed</label>
        @foreach ($categories as $category)
            @if ($category->services->isNotEmpty())
                <fieldset class="service-group">
                    <legend>{{ $category->name }}</legend>
                    @foreach ($category->services as $service)
                        <label class="check">
                            <input type="checkbox" name="services[]" value="{{ $service->id }}"
                                @checked(in_array($service->id, old('services', [])))>
                            {{ $service->name }}
                            (&#8369;{{ number_format($service->min_price) }} &ndash; &#8369;{{ number_format($service->max_price) }})
                        </label>
                    @endforeach
                </fieldset>
            @endif
        @endforeach
        @error('services') <p class="error">{{ $message }}</p> @enderror

        <button type="submit" class="btn">Submit repair request</button>
    </form>
@endsection
