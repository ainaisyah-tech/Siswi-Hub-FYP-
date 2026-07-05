<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VehicleController extends Controller
{
    public function index()
    {
        if (Auth::user()->isStudent()) {
            $vehicles = Auth::user()->vehicles()->latest()->paginate(10);
        } else {
            $vehicles = Vehicle::with('user')->latest()->paginate(10);
        }

        return view('vehicles.index', compact('vehicles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_type' => 'required|string|in:Car,Motorcycle,Others',
            'plate_number' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'color' => 'required|string|max:255',
            'document_file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'receipt_image' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $vehicle = new Vehicle($request->only([
            'vehicle_type', 'plate_number', 'brand', 'model', 'color'
        ]));

        if ($request->hasFile('document_file')) {
            $path = $request->file('document_file')->store('vehicle_documents', 'public');
            $vehicle->document_file = $path;
        }

        if ($request->hasFile('receipt_image')) {
            $path = $request->file('receipt_image')->store('receipts', 'public');
            $vehicle->receipt_image = $path;
        }

        $vehicle->user_id = Auth::id();
        $vehicle->status = 'pending'; // Pending approval
        $vehicle->save();

        return redirect()->route('vehicles.index')->with('success', 'Vehicle registered successfully and is pending approval.');
    }

    public function updateStatus(Request $request, Vehicle $vehicle)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:approved,rejected'
        ]);

        $vehicle->status = $request->status;
        $vehicle->save();

        return back()->with('success', 'Vehicle status updated successfully.');
    }
}
