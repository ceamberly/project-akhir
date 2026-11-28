<?php

namespace App\Http\Controllers;

use App\Models\FoodListing;
use Illuminate\Http\Request;

class FoodListingController extends Controller
{
    /**
     * Menampilkan semua food listing.
     */
    public function index()
    {
        $foodListings = FoodListing::latest()->get();

        return view('food-listings.index', compact('foodListings'));
    }

    /**
     * Menampilkan form tambah makanan.
     */
    public function create()
    {
        return view('food-listings.create');
    }

    /**
     * Menyimpan food listing baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'quantity' => ['required', 'integer', 'min:1'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'expires_at' => ['required', 'date'],
            'pickup_location' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('food-images', 'public');
        }

        $validated['user_id'] = auth()->id();

        FoodListing::create($validated);

        return redirect()
            ->route('food-listings.index')
            ->with('success', 'Food listing berhasil ditambahkan!');
    }
}