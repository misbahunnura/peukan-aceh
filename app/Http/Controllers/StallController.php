<?php

namespace App\Http\Controllers;

use App\Models\Stall;

class StallController extends Controller
{
    public function show(Stall $stall)
    {
        $stall->load(['products' => fn ($q) => $q->withAvg('reviews', 'rating')->withCount('reviews'), 'products.category']);

        return view('stalls.show', compact('stall'));
    }
}