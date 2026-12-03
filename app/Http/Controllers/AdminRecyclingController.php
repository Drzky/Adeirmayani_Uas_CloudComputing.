<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WasteRecycling;
use App\Models\WasteSorting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminRecyclingController extends Controller
{
    public function index(Request $request)
    {
        $query = WasteRecycling::with(['wasteSorting', 'officer'])
            ->latest('recycling_date');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('recycling_code', 'like', "%{$search}%")
                    ->orWhere('material_name', 'like', "%{$search}%")
                    ->orWhere('output_name', 'like', "%{$search}%")
                    ->orWhereHas('officer', function ($officer) use ($search) {
                        $officer->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $recyclings = $query->paginate(10)->withQueryString();

        $totalRecyclings = WasteRecycling::count();
        $totalInputWeight = WasteRecycling::sum('input_weight');
        $totalOutputWeight = WasteRecycling::sum('output_weight');
        $completedRecyclings = WasteRecycling::where('status', 'selesai')->count();

        return view('admin.daur-ulang.index', compact(
            'recyclings',
            'totalRecyclings',
            'totalInputWeight',
            'totalOutputWeight',
            'completedRecyclings'
        ));
    }

    public function create()
    {
        $sortings = WasteSorting::where('status', 'selesai')
            ->with('wasteRecord')
            ->latest('sorting_date')
            ->get();

        $officers = User::where('role', 'petugas')
            ->orderBy('name')
            ->get();

        return view('admin.daur-ulang.create', compact(
            'sortings',
            'officers'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'waste_sorting_id' => ['required', 'exists:waste_sortings,id'],
            'recycling_date' => ['required', 'date'],
            'material_name' => ['required', 'string', 'max:255'],
            'input_weight' => ['required', 'numeric', 'min:0.01'],
            'output_name' => ['required', 'string', 'max:255'],
            'output_weight' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:menunggu,diproses,selesai'],
            'processed_by' => ['nullable', 'exists:users,id'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['recycling_code'] = 'DRU-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

        WasteRecycling::create($validated);

        return redirect()
            ->route('admin.daur-ulang.index')
            ->with('success', 'Data daur ulang berhasil ditambahkan.');
    }

    public function show(WasteRecycling $wasteRecycling)
    {
        $wasteRecycling->load(['wasteSorting.wasteRecord', 'officer']);

        return view('admin.daur-ulang.show', compact('wasteRecycling'));
    }

    public function edit(WasteRecycling $wasteRecycling)
    {
        $sortings = WasteSorting::with('wasteRecord')
            ->latest('sorting_date')
            ->get();

        $officers = User::where('role', 'petugas')
            ->orderBy('name')
            ->get();

        return view('admin.daur-ulang.edit', compact(
            'wasteRecycling',
            'sortings',
            'officers'
        ));
    }

    public function update(Request $request, WasteRecycling $wasteRecycling)
    {
        $validated = $request->validate([
            'waste_sorting_id' => ['required', 'exists:waste_sortings,id'],
            'recycling_date' => ['required', 'date'],
            'material_name' => ['required', 'string', 'max:255'],
            'input_weight' => ['required', 'numeric', 'min:0.01'],
            'output_name' => ['required', 'string', 'max:255'],
            'output_weight' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:menunggu,diproses,selesai'],
            'processed_by' => ['nullable', 'exists:users,id'],
            'description' => ['nullable', 'string'],
        ]);

        $wasteRecycling->update($validated);

        return redirect()
            ->route('admin.daur-ulang.show', $wasteRecycling->id)
            ->with('success', 'Data daur ulang berhasil diperbarui.');
    }

    public function destroy(WasteRecycling $wasteRecycling)
    {
        $wasteRecycling->delete();

        return redirect()
            ->route('admin.daur-ulang.index')
            ->with('success', 'Data daur ulang berhasil dihapus.');
    }
}