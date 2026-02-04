<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Campaign;
use App\Models\Screen;
use App\Models\Store;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PlayerPlaylistTest extends TestCase
{
    use RefreshDatabase;

    public function test_playlist_returns_active_assets_for_screen(): void
    {
        Carbon::setTestNow('2024-01-10 09:00:00');

        $store = Store::create([
            'name' => 'Central Market',
            'city' => 'Dallas',
            'category' => 'grocery',
        ]);

        $screen = Screen::create([
            'store_id' => $store->id,
            'name' => 'Lobby Screen',
            'player_token' => Str::random(40),
        ]);

        $campaign = Campaign::create([
            'store_id' => $store->id,
            'name' => 'Daily Deals',
            'starts_at' => now()->subHour(),
            'ends_at' => now()->addHour(),
            'status' => 'active',
        ]);

        $campaign->screens()->attach($screen->id);

        $asset = Asset::create([
            'campaign_id' => $campaign->id,
            'type' => 'image',
            'file_path' => 'assets/deal.jpg',
            'duration_seconds' => 5,
            'title' => 'Deal',
            'is_active' => true,
        ]);

        $response = $this->getJson('/api/player/playlist?screen_id=' . $screen->id . '&token=' . $screen->player_token);

        $response->assertOk();
        $response->assertJsonFragment(['id' => $asset->id]);
    }
}
