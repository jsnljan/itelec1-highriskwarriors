@extends('layouts.app')

@section('title', 'About')

@section('content')
    <h2>About {{ config('app.name') }}</h2>
    <p>We are a local cellphone and computer repair shop. We fix cracked screens, weak batteries, slow laptops, and broken desktops, and we also help with viruses and data recovery.</p>
    <p>Before, every repair was written on a paper slip and customers had to call or visit just to ask if their device was ready. Now each repair gets a reference number so you can check its progress online.</p>

    <h3>What we promise</h3>
    <ul>
        <li>Clear price ranges before we start.</li>
        <li>Honest diagnosis of the problem.</li>
        <li>Status updates from Received to Completed.</li>
    </ul>

    <h3>Visit us</h3>
    <p>Open Monday to Saturday, 9:00 AM to 6:00 PM.</p>
@endsection
