<?php

namespace App\Http\Controllers;

use App\Models\WasteRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminWasteController extends Controller
{
    /**
     * Menentukan prefix route dan folder view berdasarkan role.
     */
    private function rolePrefix(): string
    {
        return auth()->user()->role === 'admin' ? 'admin' : 'petugas';
    }

    /**
     * Membatasi data Petugas hanya pada catatan miliknya.
     * Admin tetap dapat mengakses seluruh data.
     */
    private function recordQuery()
    {
        $query = WasteRecord::query();

        if (auth()->user()->role === 'petugas') {
            $query->where('recorded_by', auth()->id());
        }

        return $query;
    }

    /**
     * Memastikan Petugas tidak mengakses catatan milik orang lain.
     */
    private function authorizeRecord(WasteRecord $wasteRecord): void
    {
        if (
            auth()->user()->role === 'petugas' &&
            $wasteRecord->recorded_by != auth()->id()
        ) {
            abort(403, 'Kamu tidak memiliki akses ke data ini.');
        }
    }

    /**
     * Halaman daftar data sampah.
     */
    public function index(Request $request)
    {
        $baseQuery = $this->recordQuery();

        $query = (clone $baseQuery)
            ->with('recorder')
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('waste_code', 'like', "%{$search}%")
                    ->orWhere('waste_name', 'like', "%{$search}%")
                    ->orWhere('source', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('waste_type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('received_date', $request->date);
        }

        $records = $query->paginate(10)->withQueryString();

        $totalRecords = (clone $baseQuery)->count();

        $totalWeight = (clone $baseQuery)
            ->where('unit', 'kg')
            ->sum('weight');

        $waitingRecords = (clone $baseQuery)
            ->where('status', 'menunggu')
            ->count();

        $completedRecords = (clone $baseQuery)
            ->where('status', 'selesai')
            ->count();

        $view = $this->rolePrefix() . '.waste.index';

        return view($view, compact(
            'records',
            'totalRecords',
            'totalWeight',
            'waitingRecords',
            'completedRecords'
        ));
    }

    /**
     * Form tambah data.
     */
    public function create()
    {
        return view($this->rolePrefix() . '.waste.create');
    }

    /**
     * Simpan data baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'received_date' => ['required', 'date'],
            'waste_name' => ['required', 'string', 'max:255'],
            'waste_type' => ['required', 'in:organik,anorganik,residu'],
            'source' => ['required', 'string', 'max:255'],
            'weight' => ['required', 'numeric', 'min:0.01'],
            'unit' => ['required', 'in:kg,ton'],
            'storage_location' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:menunggu,diproses,selesai'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['waste_code'] = 'SPK-' .
            now()->format('Ymd') . '-' .
            strtoupper(Str::random(5));

        $validated['recorded_by'] = auth()->id();

        WasteRecord::create($validated);

        return redirect()
            ->route($this->rolePrefix() . '.waste.index')
            ->with('success', 'Data sampah berhasil ditambahkan.');
    }

    /**
     * Detail data.
     */
    public function show(WasteRecord $wasteRecord)
    {
        $this->authorizeRecord($wasteRecord);

        return view(
            $this->rolePrefix() . '.waste.show',
            compact('wasteRecord')
        );
    }

    /**
     * Form edit.
     */
    public function edit(WasteRecord $wasteRecord)
    {
        $this->authorizeRecord($wasteRecord);

        return view(
            $this->rolePrefix() . '.waste.edit',
            compact('wasteRecord')
        );
    }

    /**
     * Perbarui data.
     */
    public function update(Request $request, WasteRecord $wasteRecord)
    {
        $this->authorizeRecord($wasteRecord);

        $validated = $request->validate([
            'received_date' => ['required', 'date'],
            'waste_name' => ['required', 'string', 'max:255'],
            'waste_type' => ['required', 'in:organik,anorganik,residu'],
            'source' => ['required', 'string', 'max:255'],
            'weight' => ['required', 'numeric', 'min:0.01'],
            'unit' => ['required', 'in:kg,ton'],
            'storage_location' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:menunggu,diproses,selesai'],
            'description' => ['nullable', 'string'],
        ]);

        $wasteRecord->update($validated);

        return redirect()
            ->route($this->rolePrefix() . '.waste.index')
            ->with('success', 'Data sampah berhasil diperbarui.');
    }

    /**
     * Hapus data.
     * Route destroy hanya tersedia untuk Admin.
     */
    public function destroy(WasteRecord $wasteRecord)
    {
        abort_unless(
            auth()->user()->role === 'admin',
            403,
            'Petugas tidak memiliki izin menghapus data.'
        );

        $wasteRecord->delete();

        return redirect()
            ->route('admin.waste.index')
            ->with('success', 'Data sampah berhasil dihapus.');
    }
}