<?php

namespace App\Http\Controllers;

use App\Models\TrainingRecord;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrainingController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $perPage = $request->get('per_page', 15);

        $trainings = TrainingRecord::query()
            ->when($search, function($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhere('instructor', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate($perPage);

        return view('training.index', compact('trainings', 'search', 'perPage'));
    }

    public function create()
    {
        return view('training.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'instructor' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'participants' => 'nullable|string',
            'cost' => 'nullable|numeric|min:0',
            'certificates' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $training = TrainingRecord::create($validated);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => 'TrainingRecord',
            'model_id' => $training->id,
            'old_values' => null,
            'new_values' => $validated,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('training.index')->with('success', 'روزنه ریکارډ ثبت شو!');
    }

    public function show(TrainingRecord $training)
    {
        return view('training.show', compact('training'));
    }

    public function edit(TrainingRecord $training)
    {
        return view('training.edit', compact('training'));
    }

    public function update(Request $request, TrainingRecord $training)
    {
        $oldValues = $training->toArray();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'instructor' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'participants' => 'nullable|string',
            'cost' => 'nullable|numeric|min:0',
            'certificates' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $training->update($validated);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => 'TrainingRecord',
            'model_id' => $training->id,
            'old_values' => json_encode($oldValues),
            'new_values' => json_encode($validated),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('training.index')->with('success', 'روزنه ریکارډ تازه شو!');
    }

    public function destroy(Request $request, TrainingRecord $training)
    {
        $oldValues = $training->toArray();

        $training->delete();

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => 'TrainingRecord',
            'model_id' => $training->id,
            'old_values' => json_encode($oldValues),
            'new_values' => null,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('training.index')->with('success', 'روزنه ریکارډ لیرې شو!');
    }
}