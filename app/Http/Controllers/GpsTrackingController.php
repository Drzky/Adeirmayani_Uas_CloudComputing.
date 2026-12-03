<?php

namespace App\Http\Controllers;

use App\Models\WasteTransport;
use App\Models\WasteTransportLocation;
use Illuminate\Http\Request;

class GpsTrackingController extends Controller
{
    /**
     * Memulai GPS Tracking.
     */
    public function start(WasteTransport $wasteTransport)
    {
        $this->authorizeOfficer($wasteTransport);

        if ($wasteTransport->status === 'selesai') {
            return response()->json([
                'success' => false,
                'message' => 'Tugas sudah selesai. GPS tidak dapat dimulai.'
            ], 422);
        }

        // Jika tracking sudah aktif, jangan membuat sesi baru.
        if (
            $wasteTransport->tracking_started_at &&
            !$wasteTransport->tracking_stopped_at
        ) {
            return response()->json([
                'success' => true,
                'message' => 'GPS Tracking sudah aktif.'
            ]);
        }

        $wasteTransport->update([
            'tracking_started_at' => now(),
            'tracking_stopped_at' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'GPS Tracking berhasil dimulai.'
        ]);
    }

    /**
     * Menyimpan koordinat GPS Petugas.
     */
    public function updateLocation(
        Request $request,
        WasteTransport $wasteTransport
    ) {
        $this->authorizeOfficer($wasteTransport);

        if (
            !$wasteTransport->tracking_started_at ||
            $wasteTransport->tracking_stopped_at
        ) {
            return response()->json([
                'success' => false,
                'message' => 'GPS Tracking belum aktif.'
            ], 422);
        }

        $validated = $request->validate([
            'latitude' => [
                'required',
                'numeric',
                'between:-90,90'
            ],
            'longitude' => [
                'required',
                'numeric',
                'between:-180,180'
            ],
            'accuracy' => [
                'nullable',
                'numeric',
                'min:0'
            ],
        ]);

        WasteTransportLocation::create([
            'waste_transport_id' => $wasteTransport->id,
            'officer_id' => auth()->id(),
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'accuracy' => $validated['accuracy'] ?? null,
            'recorded_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Lokasi GPS berhasil diperbarui.'
        ]);
    }

    /**
     * Menghentikan GPS Tracking.
     */
    public function stop(WasteTransport $wasteTransport)
    {
        $this->authorizeOfficer($wasteTransport);

        if (
            !$wasteTransport->tracking_started_at ||
            $wasteTransport->tracking_stopped_at
        ) {
            return response()->json([
                'success' => false,
                'message' => 'GPS Tracking tidak sedang aktif.'
            ], 422);
        }

        $wasteTransport->update([
            'tracking_stopped_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'GPS Tracking berhasil dihentikan.'
        ]);
    }

    /**
     * Mengambil lokasi terbaru Petugas untuk Admin.
     */
    public function adminLocations()
    {
        $transports = WasteTransport::with([
            'officer',
            'locations'
        ])
            ->whereNotNull('tracking_started_at')
            ->whereNull('tracking_stopped_at')
            ->get();

        $locations = $transports->map(function ($transport) {

            $location = $transport->locations
                ->sortByDesc('recorded_at')
                ->first();

            if (!$location) {
                return null;
            }

            return [
                'transport_id' => $transport->id,
                'transport_code' => $transport->transport_code,
                'officer_id' => $transport->officer_id,
                'officer_name' => $transport->officer?->name,
                'origin' => $transport->origin,
                'destination' => $transport->destination,
                'latitude' => (float) $location->latitude,
                'longitude' => (float) $location->longitude,
                'accuracy' => $location->accuracy,
                'recorded_at' => $location->recorded_at,
            ];

        })->filter()->values();

        return response()->json([
            'success' => true,
            'locations' => $locations,
        ]);
    }

    /**
     * Memastikan Petugas hanya mengakses tugas miliknya.
     */
    private function authorizeOfficer(
        WasteTransport $wasteTransport
    ): void {

        abort_unless(
            auth()->check() &&
            auth()->user()->role === 'petugas' &&
            (int) $wasteTransport->officer_id ===
            (int) auth()->id(),
            403,
            'Kamu tidak memiliki akses ke tugas pengangkutan ini.'
        );
    }
}