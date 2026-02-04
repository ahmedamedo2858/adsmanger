<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScreenRequest;
use App\Models\Screen;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ScreenController extends Controller
{
    public function index(Request $request)
    {
        $query = Screen::query()->with('store');

        if ($request->filled('store_id')) {
            $query->where('store_id', $request->integer('store_id'));
        }

        return $query->latest()->get();
    }

    public function store(ScreenRequest $request)
    {
        $data = $request->validated();
        $data['player_token'] = Str::random(40);

        $screen = Screen::create($data);

        return response()->json($screen, 201);
    }

    public function rotateToken(Screen $screen)
    {
        $screen->update(['player_token' => Str::random(40)]);

        return response()->json($screen);
    }
}
