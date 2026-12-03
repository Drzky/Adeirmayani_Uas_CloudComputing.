<?php

namespace App\Http\Controllers;

use App\Models\WasteRecord;
use App\Models\WasteSorting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PetugasSortingController extends Controller
{
    public function index(Request $request)
    {
        $baseQuery = WasteSorting::where('sorted_by', auth()->id());

        $query = (clone $baseQuery)
            ->with(['wasteRecord', 'officer'])
            ->latest('sorting_date');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('sorting_code', 'like', "%{$search}%")
                    ->orWhere('waste_type', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sortings = $query->paginate(10)->withQueryString();

        $totalSortings = (clone $baseQuery)->count();
        $totalWeight = (clone $baseQuery)->sum('weight');
        $waitingSortings = (clone $baseQuery)
            ->where('status', 'menunggu')->count();
        $completedSortings = (clone $baseQuery)
            ->where('status', 'selesai')->count();

        return view('petugas.pemilahan.index', compact(
            'sortings',
            'totalSortings',
            'totalWeight',
            'waitingSortings',
            'completedSortings'
        ));
    }

    public function create()
    {
        $wasteRecords = WasteRecord::where('recorded_by', auth()->id())
            ->latest()
            ->get();

        return view('petugas.pemilahan.create', compact('wasteRecords'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'waste_record_id' => ['required', 'exists:waste_records,id'],
            'sorting_date' => ['required', 'date'],
            'waste_type' => ['required', 'in:organik,anorganik,residu'],
            'weight' => ['required', 'numeric', 'min:0.01'],
            'description' => ['nullable', 'string'],
        ]);

        WasteRecord::where('id', $validated['waste_record_id'])
            ->where('recorded_by', auth()->id())
            ->firstOrFail();

        $validated['sorting_code'] = 'PIL-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        $validated['sorted_by'] = auth()->id();
        $validated['status'] = 'menunggu';

        WasteSorting::create($validated);

        return redirect()
            ->route('petugas.pemilahan.index')
            ->with('success', 'Catatan pemilahan berhasil ditambahkan.');
    }

    public function show(WasteSorting $wasteSorting)
    {
        abort_unless(
            $wasteSorting->sorted_by == auth()->id(),
            403,
            'Kamu tidak memiliki akses ke data pemilahan ini.'
        );

        $wasteSorting->load(['wasteRecord', 'officer', 'recyclings']);

        return view('petugas.pemilahan.show', compact('wasteSorting'));
    }
}