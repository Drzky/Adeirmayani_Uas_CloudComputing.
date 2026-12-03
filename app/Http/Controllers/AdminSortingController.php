<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WasteRecord;
use App\Models\WasteSorting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminSortingController extends Controller
{
    public function index(Request $request)
    {
        $query = WasteSorting::with(['wasteRecord', 'officer'])
            ->latest('sorting_date');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('sorting_code', 'like', "%{$search}%")
                    ->orWhere('waste_type', 'like', "%{$search}%")
                    ->orWhereHas('officer', function ($officer) use ($search) {
                        $officer->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('waste_type', $request->type);
        }

        $sortings = $query->paginate(10)->withQueryString();

        $totalSortings = WasteSorting::count();
        $totalWeight = WasteSorting::sum('weight');
        $waitingSortings = WasteSorting::where('status', 'menunggu')->count();
        $completedSortings = WasteSorting::where('status', 'selesai')->count();

        return view('admin.pemilahan.index', compact(
            'sortings',
            'totalSortings',
            'totalWeight',
            'waitingSortings',
            'completedSortings'
        ));
    }

    public function create()
    {
        $wasteRecords = WasteRecord::latest()->get();

        $officers = User::where('role', 'petugas')
            ->orderBy('name')
            ->get();

        return view('admin.pemilahan.create', compact(
            'wasteRecords',
            'officers'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'waste_record_id' => ['required', 'exists:waste_records,id'],
            'sorting_date' => ['required', 'date'],
            'waste_type' => ['required', 'in:organik,anorganik,residu'],
            'weight' => ['required', 'numeric', 'min:0.01'],
            'status' => ['required', 'in:menunggu,diproses,selesai'],
            'sorted_by' => ['nullable', 'exists:users,id'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['sorting_code'] = 'PIL-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

        WasteSorting::create($validated);

        return redirect()
            ->route('admin.pemilahan.index')
            ->with('success', 'Data pemilahan berhasil ditambahkan.');
    }

    public function show(WasteSorting $wasteSorting)
    {
        $wasteSorting->load(['wasteRecord', 'officer', 'recyclings']);

        return view('admin.pemilahan.show', compact('wasteSorting'));
    }

    public function edit(WasteSorting $wasteSorting)
    {
        $wasteRecords = WasteRecord::latest()->get();

        $officers = User::where('role', 'petugas')
            ->orderBy('name')
            ->get();

        return view('admin.pemilahan.edit', compact(
            'wasteSorting',
            'wasteRecords',
            'officers'
        ));
    }

    public function update(Request $request, WasteSorting $wasteSorting)
    {
        $validated = $request->validate([
            'waste_record_id' => ['required', 'exists:waste_records,id'],
            'sorting_date' => ['required', 'date'],
            'waste_type' => ['required', 'in:organik,anorganik,residu'],
            'weight' => ['required', 'numeric', 'min:0.01'],
            'status' => ['required', 'in:menunggu,diproses,selesai'],
            'sorted_by' => ['nullable', 'exists:users,id'],
            'description' => ['nullable', 'string'],
        ]);

        $wasteSorting->update($validated);

        return redirect()
            ->route('admin.pemilahan.show', $wasteSorting->id)
            ->with('success', 'Data pemilahan berhasil diperbarui.');
    }

    public function destroy(WasteSorting $wasteSorting)
    {
        $wasteSorting->delete();

        return redirect()
            ->route('admin.pemilahan.index')
            ->with('success', 'Data pemilahan berhasil dihapus.');
    }
}
