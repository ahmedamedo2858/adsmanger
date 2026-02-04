<?php

namespace App\Http\Controllers;

use App\Http\Requests\CampaignAttachScreensRequest;
use App\Http\Requests\CampaignRequest;
use App\Http\Requests\CampaignStatusRequest;
use App\Models\Campaign;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index(Request $request)
    {
        $query = Campaign::query()->with(['store', 'screens']);

        if ($request->filled('store_id')) {
            $query->where('store_id', $request->integer('store_id'));
        }

        return $query->latest()->get();
    }

    public function store(CampaignRequest $request)
    {
        $campaign = Campaign::create($request->validated());

        return response()->json($campaign, 201);
    }

    public function attachScreens(CampaignAttachScreensRequest $request, Campaign $campaign)
    {
        $campaign->screens()->syncWithoutDetaching($request->input('screen_ids'));

        return response()->json(['message' => 'Screens attached.']);
    }

    public function updateStatus(CampaignStatusRequest $request, Campaign $campaign)
    {
        $campaign->update(['status' => $request->string('status')]);

        return response()->json($campaign);
    }
}
