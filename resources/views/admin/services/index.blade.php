@extends('layouts.app')

@section('title', 'Manage Services')

@section('content')
    <div class="admin-bar">
        <h2>Manage services</h2>
        <div>
            <a href="{{ route('admin.tickets.index') }}" class="btn btn-light">Repair tickets</a>
            <a href="{{ route('admin.services.create') }}" class="btn">Add service</a>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price range</th>
                    <th>Visible</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($services as $service)
                    <tr>
                        <td>{{ $service->name }}</td>
                        <td>{{ $service->category->name }}</td>
                        <td>&#8369;{{ number_format($service->min_price) }} &ndash; &#8369;{{ number_format($service->max_price) }}</td>
                        <td>{{ $service->is_active ? 'Yes' : 'No' }}</td>
                        <td class="actions">
                            <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-small">Edit</a>
                            <form method="POST" action="{{ route('admin.services.destroy', $service) }}"
                                  onsubmit="return confirm('Are you sure you want to delete this service?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-small btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No services yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
