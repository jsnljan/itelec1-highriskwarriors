<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\RepairTicket;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    public function create()
    {
        $categories = Category::with(['services' => function ($q) {
            $q->where('is_active', true)->orderBy('name');
        }])->orderBy('name')->get();

        return view('tickets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:100',
            'contact_number' => ['required', 'regex:/^[0-9+\-\s]{7,20}$/'],
            'device_type' => 'required|in:Phone,Tablet,Laptop,Desktop',
            'device_model' => 'required|string|max:100',
            'problem_description' => 'required|string|min:10|max:1000',
            'services' => 'required|array|min:1',
            'services.*' => 'integer|exists:services,id',
        ], [
            'customer_name.required' => 'Please enter your name.',
            'contact_number.required' => 'Please enter a contact number.',
            'contact_number.regex' => 'Contact number may only contain digits, spaces, + and -.',
            'device_type.required' => 'Please choose a device type.',
            'device_type.in' => 'Please choose a valid device type.',
            'device_model.required' => 'Please enter the device model.',
            'problem_description.required' => 'Please describe the problem.',
            'problem_description.min' => 'Please describe the problem in at least 10 characters.',
            'services.required' => 'Please choose at least one service.',
            'services.min' => 'Please choose at least one service.',
        ]);

        $services = Service::whereIn('id', $data['services'])
            ->where('is_active', true)
            ->get();

        // Both tables change together: if any step fails, nothing is saved.
        $ticket = DB::transaction(function () use ($data, $services) {
            $ticket = RepairTicket::create([
                'reference_number' => 'RT-' . date('ymd') . '-' . strtoupper(Str::random(5)),
                'customer_name' => $data['customer_name'],
                'contact_number' => $data['contact_number'],
                'device_type' => $data['device_type'],
                'device_model' => $data['device_model'],
                'problem_description' => $data['problem_description'],
                'status' => 'Received',
            ]);

            foreach ($services as $service) {
                $ticket->items()->create([
                    'service_id' => $service->id,
                    'quoted_price' => $service->min_price,
                ]);
            }

            $ticket->statusLogs()->create([
                'status' => 'Received',
                'note' => 'Device dropped off and ticket created.',
            ]);

            return $ticket;
        });

        // Session use: remember the customer name and the last reference number.
        session([
            'customer_name' => $ticket->customer_name,
            'last_reference' => $ticket->reference_number,
        ]);

        return redirect()->route('tickets.show', $ticket->reference_number)
            ->with('success', 'Your repair ticket was saved. Keep your reference number: ' . $ticket->reference_number);
    }

    public function show(string $reference)
    {
        $ticket = RepairTicket::with(['items.service', 'statusLogs'])
            ->where('reference_number', $reference)
            ->firstOrFail();

        return view('tickets.show', compact('ticket'));
    }

    public function lookup(Request $request)
    {
        if (! $request->filled('reference')) {
            return view('tickets.track');
        }

        $request->validate(['reference' => 'string|max:30']);
        $reference = strtoupper(trim($request->reference));

        if (! RepairTicket::where('reference_number', $reference)->exists()) {
            return back()->withInput()->withErrors(['reference' => 'No repair ticket found with that reference number.']);
        }

        return redirect()->route('tickets.show', $reference);
    }
}
