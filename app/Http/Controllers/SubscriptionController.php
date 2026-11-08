<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function create(Service $service)
    {
        abort_unless($service->is_active, 404);

        return view('subscriptions.create', compact('service'));
    }

    public function store(Request $request, Service $service)
    {
        abort_unless($service->is_active, 404);

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^[0-9]+$/', 'min:8', 'max:20'],
            'installation_address' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka.',
            'phone.min' => 'Nomor telepon minimal 8 digit.',
            'phone.max' => 'Nomor telepon maksimal 20 digit.',
        ]);

        Subscription::create([
            'user_id' => auth()->id(),
            'service_id' => $service->id,
            'customer_name' => $validated['customer_name'],
            'phone' => $validated['phone'],
            'installation_address' => $validated['installation_address'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('subscriptions.mine')
            ->with('success', 'Pengajuan layanan berhasil dikirim.');
    }

    public function mine()
    {
        $subscriptions = Subscription::where('user_id', auth()->id())
            ->with('service')
            ->latest()
            ->paginate(10);

        return view('subscriptions.mine', compact('subscriptions'));
    }
}