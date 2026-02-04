<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssetUploadRequest;
use App\Models\Asset;
use App\Models\Campaign;
use Illuminate\Support\Facades\Storage;

class AssetController extends Controller
{
    public function upload(AssetUploadRequest $request)
    {
        $path = $request->file('file')->store('assets', 'public');

        $asset = Asset::create([
            'campaign_id' => $request->integer('campaign_id'),
            'type' => $request->string('type'),
            'file_path' => $path,
            'duration_seconds' => $request->integer('duration_seconds'),
            'title' => $request->string('title'),
            'is_active' => true,
        ]);

        return response()->json($asset, 201);
    }

    public function index(Campaign $campaign)
    {
        return $campaign->assets()->latest()->get();
    }
}
