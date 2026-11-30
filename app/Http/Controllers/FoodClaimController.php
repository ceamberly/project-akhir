<?php

namespace App\Http\Controllers;

use App\Models\FoodClaim;
use App\Models\FoodListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FoodClaimController extends Controller
{
    public function store(Request $request, FoodListing $foodListing)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $result = DB::transaction(function () use ($request, $foodListing, $validated) {

            $food = FoodListing::whereKey($foodListing->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Tidak boleh mengklaim makanan sendiri
            if ($food->user_id === $request->user()->id) {
                return 'own_food';
            }

            // Makanan harus tersedia
            if ($food->status !== 'available') {
                return 'unavailable';
            }

            // Cek batas waktu makanan
            if ($food->expires_at <= now()) {
                return 'expired';
            }

            // Hitung klaim yang masih aktif
            $claimedQuantity = $food->claims()
                ->whereIn('status', ['pending', 'approved'])
                ->sum('quantity');

            $remainingQuantity = $food->quantity - $claimedQuantity;

            // Cek stok
            if ($validated['quantity'] > $remainingQuantity) {
                return 'insufficient_stock';
            }

            // Simpan klaim
            FoodClaim::create([
                'user_id' => $request->user()->id,
                'food_listing_id' => $food->id,
                'quantity' => $validated['quantity'],
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            // Jika stok sudah habis diklaim, tandai penuh
            if ($validated['quantity'] == $remainingQuantity) {
                $food->update([
                    'status' => 'claimed',
                ]);
            }

            return 'success';
        });

        if ($result === 'own_food') {
            return back()->with('error', 'Kamu tidak bisa mengklaim makanan milik sendiri.');
        }

        if ($result === 'unavailable') {
            return back()->with('error', 'Makanan ini sudah tidak tersedia.');
        }

        if ($result === 'expired') {
            return back()->with('error', 'Masa berlaku makanan ini sudah habis.');
        }

        if ($result === 'insufficient_stock') {
            return back()->with('error', 'Jumlah yang diminta melebihi stok yang tersedia.');
        }

        return redirect()
            ->route('food-listings.index')
            ->with('success', 'Klaim makanan berhasil dikirim! Menunggu konfirmasi.');
    }
}