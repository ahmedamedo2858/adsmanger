<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\Campaign;
use App\Models\Rule;
use App\Models\Screen;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        $store = Store::create([
            'name' => 'Downtown Market',
            'city' => 'Austin',
            'category' => 'grocery',
        ]);

        $screen = Screen::create([
            'store_id' => $store->id,
            'name' => 'Front Entrance',
            'location_tag' => 'entrance',
            'player_token' => Str::random(40),
        ]);

        $campaign = Campaign::create([
            'store_id' => $store->id,
            'name' => 'Morning Specials',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addWeek(),
            'status' => 'active',
        ]);

        $campaign->screens()->attach($screen->id);

        Asset::create([
            'campaign_id' => $campaign->id,
            'type' => 'image',
            'file_path' => 'assets/sample.jpg',
            'duration_seconds' => 8,
            'title' => 'Bagel Promo',
            'is_active' => true,
        ]);

        Rule::create([
            'campaign_id' => $campaign->id,
            'type' => 'time',
            'payload' => ['start' => '06:00', 'end' => '11:00'],
        ]);
    }
}
