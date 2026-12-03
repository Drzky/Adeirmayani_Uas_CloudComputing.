<?php

namespace App\Http\Controllers;

use App\Models\WasteTransport;
use Illuminate\Http\Request;

class PetugasTransportController extends Controller
{
    /**
     * Menampilkan tugas pengangkutan milik petugas yang login.
     */
    public function index(Request $request)
    {
        $baseQuery = WasteTransport::where(
            'officer_id',
            auth()->id()
        );

        $query = (clone $baseQuery)->latest('transport_date');

        // Pencarian kode, asal, tujuan, sopir, dan kendaraan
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

        $transports = $query->paginate(8)->withQueryString();

        // Ringkasan tugas petugas
        $totalTransports = (clone $baseQuery)->count();

        $scheduledTransports = (clone $baseQuery)
            ->where('status', 'dijadwalkan')
            ->count();

        $ongoingTransports = (clone $baseQuery)
            ->where('status', 'dalam_perjalanan')
            ->count();

        $completedTransports = (clone $baseQuery)
            ->where('status', 'selesai')
            ->count();

        $totalWeight = (clone $baseQuery)->sum('weight');

        return view('petugas.transport.index', compact(
            'transports',
            'totalTransports',
            'scheduledTransports',
            'ongoingTransports',
            'completedTransports',
            'totalWeight'
        ));
    }

    /**
     * Menampilkan detail tugas pengangkutan.
     */
    public function show(WasteTransport $wasteTransport)
    {
        $this->authorizeTransport($wasteTransport);

        $wasteTransport->load('officer');

        return view('petugas.transport.show', compact(
            'wasteTransport'
        ));
    }

    /**
     * Memperbarui status perjalanan oleh petugas.
     */
    public function updateStatus(Request $request, WasteTransport $wasteTransport)
    {
        $this->authorizeTransport($wasteTransport);

        $validated = $request->validate([
            'status' => [
                'required',
                'in:dalam_perjalanan,selesai'
            ],
        ]);

        // Status selesai tidak boleh dikembalikan ke status sebelumnya.
        if ($wasteTransport->status === 'selesai') {
            return back()->with(
                'error',
                'Pengangkutan yang sudah selesai tidak dapat diubah kembali.'
            );
        }

        $wasteTransport->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('petugas.transport.show', $wasteTransport->id)
            ->with('success', 'Status pengangkutan berhasil diperbarui.');
    }

    /**
     * Memastikan petugas hanya mengakses tugas miliknya.
     */
    private function authorizeTransport(WasteTransport $wasteTransport): void
    {
        abort_unless(
            $wasteTransport->officer_id == auth()->id(),
            403,
            'Kamu tidak memiliki akses ke tugas pengangkutan ini.'
        );
    }
}