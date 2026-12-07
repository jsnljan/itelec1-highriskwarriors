@extends('layouts.app')

@section('title', 'Manage Repair Tickets')

@section('content')
    <div class="admin-bar">
        <h2>Repair tickets</h2>
        <a href="{{ route('admin.services.index') }}" class="btn btn-light">Manage services</a>
    </div>

    @error('status') <p class="error">{{ $message }}</p> @enderror

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Customer</th>
                    <th>Device</th>
                    <th>Status</th>
                    <th>Change status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tickets as $ticket)
                    <tr>
                        <td><a href="{{ route('tickets.show', $ticket->reference_number) }}">{{ $ticket->reference_number }}</a></td>
                        <td>{{ $ticket->customer_name }}</td>
                        <td>{{ $ticket->device_type }} - {{ $ticket->device_model }}</td>
                        <td><span class="badge status">{{ $ticket->status }}</span></td>
                        <td>
                            <form method="POST" action="{{ route('admin.tickets.status', $ticket) }}" class="status-form">
                                @csrf
                                @method('PATCH')
                                <select name="status">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status }}" @selected($ticket->status === $status)>{{ $status }}</option>
                                    @endforeach
                                </select>
                                <input type="text" name="note" placeholder="Note (optional)">
                                <button type="submit" class="btn btn-small">Update</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No repair tickets yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
