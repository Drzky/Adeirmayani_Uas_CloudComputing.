<?php

namespace App\Http\Controllers;

use App\Models\WasteTransport;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminTransportController extends Controller
{
    public function index(Request $request)
    {
        $query = WasteTransport::with('officer')->latest();

        // Pencarian
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('transport_code', 'like', "%{$search}%")
                    ->orWhere('origin', 'like', "%{$search}%")
                    ->orWhere('destination', 'like', "%{$search}%")
                    ->orWhere('driver_name', 'like', "%{$search}%")
                    ->orWhere('vehicle_number', 'like', "%{$search}%");
            });
        }

        // Filter jenis sampah
        if ($request->filled('type')) {
            $query->where('waste_type', $request->type);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter tanggal
        if ($request->filled('date')) {
            $query->whereDate('transport_date', $request->date);
        }

        $transports = $query->paginate(10)->withQueryString();

        $totalTransports = WasteTransport::count();
        $totalWeight = WasteTransport::sum('weight');

        $waitingTransports = WasteTransport::where(
            'status',
            'dijadwalkan'
        )->count();

        $completedTransports = WasteTransport::where(
            'status',
            'selesai'
        )->count();

        return view('admin.transport.index', compact(
            'transports',
            'totalTransports',
            'totalWeight',
            'waitingTransports',
            'completedTransports'
        ));
    }

    public function create()
    {
        return view('admin.transport.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'transport_date' => ['required', 'date'],
            'origin' => ['required', 'string', 'max:255'],
            'destination' => ['required', 'string', 'max:255'],
            'waste_type' => ['required', 'in:organik,anorganik,residu'],
            'weight' => ['required', 'numeric', 'min:0.01'],
            'vehicle_number' => ['required', 'string', 'max:30'],
            'driver_name' => ['required', 'string', 'max:255'],
            'officer_id' => ['nullable', 'exists:users,id'],
            'status' => ['required', 'in:dijadwalkan,dalam_perjalanan,selesai'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['transport_code'] =
            'ANG-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

        WasteTransport::create($validated);

        return redirect()
            ->route('admin.transport.index')
            ->with('success', 'Data pengangkutan berhasil ditambahkan.');
    }

    public function show(WasteTransport $wasteTransport)
    {
        $wasteTransport->load('officer');

        return view('admin.transport.show', compact('wasteTransport'));
    }

    public function edit(WasteTransport $wasteTransport)
    {
        return view('admin.transport.edit', compact('wasteTransport'));
    }

    public function update(Request $request, WasteTransport $wasteTransport)
    {
        $validated = $request->validate([
            'transport_date' => ['required', 'date'],
            'origin' => ['required', 'string', 'max:255'],
            'destination' => ['required', 'string', 'max:255'],
            'waste_type' => ['required', 'in:organik,anorganik,residu'],
            'weight' => ['required', 'numeric', 'min:0.01'],
            'vehicle_number' => ['required', 'string', 'max:30'],
            'driver_name' => ['required', 'string', 'max:255'],
            'officer_id' => ['nullable', 'exists:users,id'],
            'status' => ['required', 'in:dijadwalkan,dalam_perjalanan,selesai'],
            'description' => ['nullable', 'string'],
        ]);

        $wasteTransport->update($validated);

        return redirect()
            ->route('admin.transport.index')
            ->with('success', 'Data pengangkutan berhasil diperbarui.');
    }

    public function destroy(WasteTransport $wasteTransport)
    {
        $wasteTransport->delete();

        return redirect()
            ->route('admin.transport.index')
            ->with('success', 'Data pengangkutan berhasil dihapus.');
    }
}