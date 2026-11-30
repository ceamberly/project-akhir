<?php

namespace App\Http\Controllers;

use App\Models\FoodClaim;
use Illuminate\Http\Request;

class MyClaimController extends Controller
{
    public function index(Request $request)
    {
        $claims = FoodClaim::with(['foodListing.user'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('my-claims.index', compact('claims'));
    }
}