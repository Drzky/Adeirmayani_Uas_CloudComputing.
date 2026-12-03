<?php

namespace App\Http\Controllers;

use App\Models\WasteRecycling;
use App\Models\WasteSorting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PetugasRecyclingController extends Controller
{
    public function index(Request $request)
    {
        $baseQuery = WasteRecycling::where('processed_by', auth()->id());

        $query = (clone $baseQuery)
            ->with(['wasteSorting', 'officer'])
            ->latest('recycling_date');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('recycling_code', 'like', "%{$search}%")
                    ->orWhere('material_name', 'like', "%{$search}%")
                    ->orWhere('output_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $recyclings = $query->paginate(10)->withQueryString();

        $totalRecyclings = (clone $baseQuery)->count();
        $totalInputWeight = (clone $baseQuery)->sum('input_weight');
        $totalOutputWeight = (clone $baseQuery)->sum('output_weight');
        $completedRecyclings = (clone $baseQuery)
            ->where('status', 'selesai')->count();

        return view('petugas.daur-ulang.index', compact(
            'recyclings',
            'totalRecyclings',
            'totalInputWeight',
            'totalOutputWeight',
            'completedRecyclings'
        ));
    }

    public function create()
    {
        $sortings = WasteSorting::where('sorted_by', auth()->id())
            ->where('status', 'selesai')
            ->with('wasteRecord')
            ->latest('sorting_date')
            ->get();

        return view('petugas.daur-ulang.create', compact('sortings'));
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
            'description' => ['nullable', 'string'],
        ]);

        WasteSorting::where('id', $validated['waste_sorting_id'])
            ->where('sorted_by', auth()->id())
            ->where('status', 'selesai')
            ->firstOrFail();

        $validated['recycling_code'] = 'DRU-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        $validated['processed_by'] = auth()->id();
        $validated['status'] = 'menunggu';

        WasteRecycling::create($validated);

        return redirect()
            ->route('petugas.daur-ulang.index')
            ->with('success', 'Catatan daur ulang berhasil ditambahkan.');
    }

    public function show(WasteRecycling $wasteRecycling)
    {
        abort_unless(
            $wasteRecycling->processed_by == auth()->id(),
            403,
            'Kamu tidak memiliki akses ke data daur ulang ini.'
        );

        $wasteRecycling->load(['wasteSorting.wasteRecord', 'officer']);

        return view('petugas.daur-ulang.show', compact('wasteRecycling'));
    }
}