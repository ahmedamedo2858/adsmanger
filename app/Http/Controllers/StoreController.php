<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRequest;
use App\Models\Store;

class StoreController extends Controller
{
    public function index()
    {
        return Store::query()->latest()->get();
    }

    public function store(StoreRequest $request)
    {
        $store = Store::create($request->validated());

        return response()->json($store, 201);
    }
}
