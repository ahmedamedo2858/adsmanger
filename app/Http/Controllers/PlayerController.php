<?php

namespace App\Http\Controllers;

use App\Http\Requests\PlayerHeartbeatRequest;
use App\Http\Requests\PlayerImpressionRequest;
use App\Http\Requests\PlayerPlaylistRequest;
use App\Models\Heartbeat;
use App\Models\Impression;
use App\Models\Screen;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

class PlayerController extends Controller
{
    public function playlist(PlayerPlaylistRequest $request)
    {
        $screen = Screen::with(['store', 'campaigns.assets', 'campaigns.rules'])
            ->whereKey($request->integer('screen_id'))
            ->where('player_token', $request->string('token'))
            ->firstOrFail();

        $screen->update(['last_seen_at' => now()]);

        $now = now();

        $campaigns = $screen->campaigns
            ->where('status', 'active')
            ->filter(function ($campaign) use ($now) {
                if ($campaign->starts_at && $campaign->starts_at->gt($now)) {
                    return false;
                }

                if ($campaign->ends_at && $campaign->ends_at->lt($now)) {
                    return false;
                }

                return $this->passesRules($campaign->rules->all(), $campaign->store?->category, $now);
            });

        $playlist = $campaigns
            ->flatMap(function ($campaign) {
                return $campaign->assets
                    ->where('is_active', true)
                    ->map(function ($asset) {
                        return [
                            'id' => $asset->id,
                            'title' => $asset->title,
                            'type' => $asset->type,
                            'asset_url' => Storage::disk('public')->url($asset->file_path),
                            'duration_seconds' => $asset->duration_seconds,
                        ];
                    });
            })
            ->values();

        return response()->json([
            'screen_id' => $screen->id,
            'playlist' => $playlist,
        ]);
    }

    public function heartbeat(PlayerHeartbeatRequest $request)
    {
        $screen = Screen::whereKey($request->integer('screen_id'))
            ->where('player_token', $request->string('token'))
            ->firstOrFail();

        $screen->update(['last_seen_at' => now()]);

        Heartbeat::create([
            'screen_id' => $screen->id,
            'pinged_at' => now(),
            'meta' => $request->input('meta'),
        ]);

        return response()->json(['message' => 'heartbeat recorded']);
    }

    public function impression(PlayerImpressionRequest $request)
    {
        $screen = Screen::whereKey($request->integer('screen_id'))
            ->where('player_token', $request->string('token'))
            ->firstOrFail();

        $screen->update(['last_seen_at' => now()]);

        Impression::create([
            'screen_id' => $screen->id,
            'asset_id' => $request->integer('asset_id'),
            'shown_at' => now(),
        ]);

        return response()->json(['message' => 'impression recorded']);
    }

    private function passesRules(array $rules, ?string $storeCategory, Carbon $now): bool
    {
        foreach ($rules as $rule) {
            $payload = Arr::wrap($rule->payload);

            if ($rule->type === 'time') {
                $start = data_get($payload, 'start');
                $end = data_get($payload, 'end');
                if (! $start || ! $end) {
                    continue;
                }
                $startTime = Carbon::today($now->timezone)->setTimeFromTimeString($start);
                $endTime = Carbon::today($now->timezone)->setTimeFromTimeString($end);

                if ($now->lt($startTime) || $now->gt($endTime)) {
                    return false;
                }
            }

            if ($rule->type === 'day') {
                $days = data_get($payload, 'days', []);
                if (! in_array($now->dayOfWeekIso, $days, true)) {
                    return false;
                }
            }

            if ($rule->type === 'category') {
                $categories = data_get($payload, 'categories', []);
                if ($storeCategory && ! in_array($storeCategory, $categories, true)) {
                    return false;
                }
            }
        }

        return true;
    }
}
