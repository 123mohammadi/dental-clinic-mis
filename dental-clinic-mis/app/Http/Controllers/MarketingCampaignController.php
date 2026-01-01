<?php

namespace App\Http\Controllers;

use App\Models\MarketingCampaign;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MarketingCampaignController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $perPage = $request->get('per_page', 15);

        $campaigns = MarketingCampaign::query()
            ->when($search, function($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhere('type', 'like', "%{$search}%");
            })
            ->when($status, function($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate($perPage);

        return view('marketing.index', compact('campaigns', 'search', 'status', 'perPage'));
    }

    public function create()
    {
        return view('marketing.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:sms,social_media,flyer,email,other',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'budget' => 'nullable|numeric|min:0',
            'actual_cost' => 'nullable|numeric|min:0',
            'target_audience' => 'nullable|integer|min:0',
            'reach' => 'nullable|integer|min:0',
            'responses' => 'nullable|integer|min:0',
            'conversions' => 'nullable|integer|min:0',
            'results' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $campaign = MarketingCampaign::create($validated);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => 'MarketingCampaign',
            'model_id' => $campaign->id,
            'old_values' => null,
            'new_values' => $validated,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('marketing.index')->with('success', 'مارکیټینګ کمپاین ثبت شو!');
    }

    public function show(MarketingCampaign $campaign)
    {
        return view('marketing.show', compact('campaign'));
    }

    public function edit(MarketingCampaign $campaign)
    {
        return view('marketing.edit', compact('campaign'));
    }

    public function update(Request $request, MarketingCampaign $campaign)
    {
        $oldValues = $campaign->toArray();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:sms,social_media,flyer,email,other',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'budget' => 'nullable|numeric|min:0',
            'actual_cost' => 'nullable|numeric|min:0',
            'target_audience' => 'nullable|integer|min:0',
            'reach' => 'nullable|integer|min:0',
            'responses' => 'nullable|integer|min:0',
            'conversions' => 'nullable|integer|min:0',
            'results' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $campaign->update($validated);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => 'MarketingCampaign',
            'model_id' => $campaign->id,
            'old_values' => json_encode($oldValues),
            'new_values' => json_encode($validated),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('marketing.index')->with('success', 'مارکیټینګ کمپاین تازه شو!');
    }

    public function destroy(Request $request, MarketingCampaign $campaign)
    {
        $oldValues = $campaign->toArray();

        $campaign->delete();

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => 'MarketingCampaign',
            'model_id' => $campaign->id,
            'old_values' => json_encode($oldValues),
            'new_values' => null,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('marketing.index')->with('success', 'مارکیټینګ کمپاین لیرې شو!');
    }
}