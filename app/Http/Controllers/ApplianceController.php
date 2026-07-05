<?php

namespace App\Http\Controllers;

use App\Helpers\AuditLogger;
use App\Models\Appliance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ApplianceController extends Controller
{
    public function index()
    {
        // For HEPA/Warden they can see all, but the request says "for student view"
        // Let's implement student view for now.
        if (Auth::user()->isStudent()) {
            $appliances = Auth::user()->appliances()->latest()->paginate(10);
        } else {
            $appliances = Appliance::with('user')->latest()->paginate(10);
        }

        return view('appliances.index', compact('appliances'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'power_rating' => 'required|numeric|min:0',
            'receipt_image' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $appliance = new Appliance($request->only([
            'type', 'brand', 'model', 'serial_number', 'power_rating'
        ]));

        if ($request->hasFile('receipt_image')) {
            $path = $request->file('receipt_image')->store('receipts', 'public');
            $appliance->receipt_image = $path;
        }

        $appliance->user_id = Auth::id();
        $appliance->status = 'pending'; // Pending approval
        $appliance->save();

        AuditLogger::record(
            'Registered Appliance',
            'Appliances',
            "Registered appliance: {$appliance->brand} {$appliance->model} ({$appliance->type})",
            $appliance
        );

        return redirect()->route('appliances.index')->with('success', 'Appliance registered successfully and is pending approval.');
    }

    public function updateStatus(Request $request, Appliance $appliance)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:approved,rejected'
        ]);

        $oldStatus = $appliance->status;
        $appliance->status = $request->status;
        $appliance->save();

        AuditLogger::record(
            ucfirst($request->status) . ' Appliance',
            'Appliances',
            "Changed appliance '{$appliance->brand} {$appliance->model}' status from {$oldStatus} to {$request->status}",
            $appliance,
            ['status' => $oldStatus],
            ['status' => $request->status]
        );

        return back()->with('success', 'Appliance status updated successfully.');
    }
}
