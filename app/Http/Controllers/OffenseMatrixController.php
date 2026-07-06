<?php

namespace App\Http\Controllers;

use App\Models\OffenseMatrix;
use App\Models\SanctionMonitoring;
use App\Models\Student;
use App\Models\ViolationRecord;
use Illuminate\Http\Request;

class OffenseMatrixController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->toString();

        $matrices = OffenseMatrix::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('category', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%")
                    ->orWhere('offense_number', 'like', "%{$search}%")
                    ->orWhere('sanction', 'like', "%{$search}%");
            })
            ->orderBy('category')
            ->orderBy('type')
            ->orderBy('offense_number')
            ->paginate(20)
            ->appends(['search' => $search]);

        return view('offense-matrices.index', compact('matrices', 'search'));
    }

    public function create()
    {
        return view('offense-matrices.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|string|in:Academic,College',
            'type' => 'required|string|in:Minor,Major',
            'offense_number' => 'required|string|max:255',
            'sanction' => 'required|string|max:500',
        ]);

        OffenseMatrix::create($validated);

        return redirect()->route('offense-matrices.index')->with('success', 'Offense matrix entry added successfully.');
    }

    public function edit(OffenseMatrix $offenseMatrix)
    {
        return view('offense-matrices.edit', compact('offenseMatrix'));
    }

    public function update(Request $request, OffenseMatrix $offenseMatrix)
    {
        $validated = $request->validate([
            'category' => 'required|string|in:Academic,College',
            'type' => 'required|string|in:Minor,Major',
            'offense_number' => 'required|string|max:255',
            'sanction' => 'required|string|max:500',
        ]);

        $offenseMatrix->update($validated);

        return redirect()->route('offense-matrices.index')->with('success', 'Offense matrix entry updated successfully.');
    }

    public function destroy(OffenseMatrix $offenseMatrix)
    {
        $offenseMatrix->delete();
        return redirect()->route('offense-matrices.index')->with('success', 'Offense matrix entry removed successfully.');
    }
}
