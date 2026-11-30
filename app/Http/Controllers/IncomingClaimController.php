<?php

namespace App\Http\Controllers;

use App\Models\FoodClaim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IncomingClaimController extends Controller
{
    public function index(Request $request)
    {
        $claims = FoodClaim::with(['user', 'foodListing'])
            ->whereHas('foodListing', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->latest()
            ->get();

        return view('incoming-claims.index', compact('claims'));
    }

    public function approve(Request $request, FoodClaim $foodClaim)
    {
        return DB::transaction(function () use ($request, $foodClaim) {

            $claim = FoodClaim::with('foodListing')
                ->lockForUpdate()
                ->findOrFail($foodClaim->id);

            if ((int) $claim->foodListing->user_id !== (int) $request->user()->id) {
                abort(403);
            }

            if ($claim->status !== 'pending') {
                return back()->with('error', 'Claim ini sudah diproses sebelumnya.');
            }

            $claim->update([
                'status' => 'approved',
            ]);

            return back()->with('success', 'Claim berhasil disetujui!');
        });
    }

    public function reject(Request $request, FoodClaim $foodClaim)
    {
        return DB::transaction(function () use ($request, $foodClaim) {

            $claim = FoodClaim::with('foodListing')
                ->lockForUpdate()
                ->findOrFail($foodClaim->id);

            if ((int) $claim->foodListing->user_id !== (int) $request->user()->id) {
                abort(403);
            }

            if ($claim->status !== 'pending') {
                return back()->with('error', 'Claim ini sudah diproses sebelumnya.');
            }

            $claim->update([
                'status' => 'rejected',
            ]);

            $listing = $claim->foodListing;

            $reserved = $listing->claims()
                ->whereIn('status', ['pending', 'approved'])
                ->sum('quantity');

            if ($reserved < $listing->quantity && $listing->status === 'claimed') {
                $listing->update([
                    'status' => 'available',
                ]);
            }

            return back()->with('success', 'Claim berhasil ditolak. Stok tersedia kembali.');
        });
    }
}