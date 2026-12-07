<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RepairTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    public const STATUSES = ['Received', 'Diagnosing', 'Repairing', 'Ready for Pickup', 'Completed'];

    public function index()
    {
        $tickets = RepairTicket::withCount('items')->latest()->get();
        $statuses = self::STATUSES;

        return view('admin.tickets.index', compact('tickets', 'statuses'));
    }

    public function updateStatus(Request $request, RepairTicket $ticket)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
            'note' => 'nullable|string|max:255',
        ]);

        if ($ticket->status === $data['status']) {
            return back()->with('error', 'That ticket is already "' . $ticket->status . '".');
        }

        // Status and its history entry change together.
        DB::transaction(function () use ($ticket, $data) {
            $ticket->update(['status' => $data['status']]);

            $ticket->statusLogs()->create([
                'status' => $data['status'],
                'note' => ($data['note'] ?? null) ?: 'Status updated by staff.',
            ]);
        });

        return back()->with('success', 'Ticket ' . $ticket->reference_number . ' is now "' . $data['status'] . '".');
    }
}
