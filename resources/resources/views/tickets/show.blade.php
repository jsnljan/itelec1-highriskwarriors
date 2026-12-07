@extends('layouts.app')

@section('title', 'Repair ' . $ticket->reference_number)

@section('content')
    <h2>Repair ticket {{ $ticket->reference_number }}</h2>
    <p>Current status: <span class="badge status">{{ $ticket->status }}</span></p>

    <div class="card detail">
        <p><strong>Customer:</strong> {{ $ticket->customer_name }}</p>
        <p><strong>Contact number:</strong> {{ $ticket->contact_number }}</p>
        <p><strong>Device:</strong> {{ $ticket->device_type }} - {{ $ticket->device_model }}</p>
        <p><strong>Problem:</strong> {{ $ticket->problem_description }}</p>
    </div>

    <h3>Services requested</h3>
    <table class="table">
        <thead>
            <tr><th>Service</th><th>Quoted starting price</th></tr>
        </thead>
        <tbody>
            @foreach ($ticket->items as $item)
                <tr>
                    <td>{{ $item->service?->name ?? 'Service no longer offered' }}</td>
                    <td>&#8369;{{ number_format($item->quoted_price, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th>Total starting price</th>
                <th>&#8369;{{ number_format($ticket->items->sum('quoted_price'), 2) }}</th>
            </tr>
        </tfoot>
    </table>

    <h3>Status history</h3>
    <ul class="timeline">
        @foreach ($ticket->statusLogs as $log)
            <li>
                <strong>{{ $log->status }}</strong>
                <span class="muted">{{ $log->created_at->format('M d, Y h:i A') }}</span>
                @if ($log->note)<br>{{ $log->note }}@endif
            </li>
        @endforeach
    </ul>
@endsection
