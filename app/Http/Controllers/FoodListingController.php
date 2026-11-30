<?php

namespace App\Http\Controllers;

use App\Models\FoodListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FoodListingController extends Controller
{
    /**
     * Menampilkan semua food listing.
     */
    public function index()
    {
        $foodListings = FoodListing::with('user')->latest()->get();

        return view('food-listings.index', compact('foodListings'));
    }

    /**
     * Form tambah makanan.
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
            $validated['image'] = $request->file('image')
                ->store('food-images', 'public');
        }

        $validated['user_id'] = auth()->id();

        FoodListing::create($validated);

        return redirect()
            ->route('food-listings.index')
            ->with('success', 'Food listing berhasil ditambahkan!');
    }

    /**
     * Menampilkan postingan makanan milik user login.
     */
    public function myPosts()
    {
        $foodListings = FoodListing::with('claims')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('my-food-posts.index', compact('foodListings'));
    }

    /**
     * Form edit postingan.
     */
    public function edit(FoodListing $foodListing)
    {
        $this->authorizeOwner($foodListing);

        return view('my-food-posts.edit', compact('foodListing'));
    }

    /**
     * Memperbarui postingan.
     */
    public function update(Request $request, FoodListing $foodListing)
    {
        $this->authorizeOwner($foodListing);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'quantity' => ['required', 'integer', 'min:1'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'expires_at' => ['required', 'date'],
            'pickup_location' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Cegah stok dikurangi di bawah jumlah claim aktif
        $reservedQuantity = $foodListing->claims()
            ->whereIn('status', ['pending', 'approved'])
            ->sum('quantity');

        if ($validated['quantity'] < $reservedQuantity) {
            return back()
                ->withInput()
                ->withErrors([
                    'quantity' => 'Quantity tidak boleh kurang dari jumlah makanan yang sudah di-claim.',
                ]);
        }

        // Kalau upload foto baru, hapus foto lama
        if ($request->hasFile('image')) {
            if ($foodListing->image) {
                Storage::disk('public')->delete($foodListing->image);
            }

            $validated['image'] = $request->file('image')
                ->store('food-images', 'public');
        }

        $foodListing->update($validated);

        return redirect()
            ->route('my-food-posts.index')
            ->with('success', 'Postingan makanan berhasil diperbarui!');
    }

    /**
     * Menghapus postingan.
     */
    public function destroy(FoodListing $foodListing)
    {
        $this->authorizeOwner($foodListing);

        // Lindungi riwayat claim agar tidak ikut terhapus
        if ($foodListing->claims()->exists()) {
            return redirect()
                ->route('my-food-posts.index')
                ->with('error', 'Post tidak bisa dihapus karena sudah memiliki riwayat claim. Kamu masih bisa mengedit postingan.');
        }

        // Hapus foto dari storage
        if ($foodListing->image) {
            Storage::disk('public')->delete($foodListing->image);
        }

        $foodListing->delete();

        return redirect()
            ->route('my-food-posts.index')
            ->with('success', 'Post makanan berhasil dihapus!');
    }

    /**
     * Pastikan postingan hanya bisa diakses pemiliknya.
     */
    private function authorizeOwner(FoodListing $foodListing)
    {
        if ((int) $foodListing->user_id !== (int) auth()->id()) {
            abort(403, 'Kamu tidak memiliki akses ke postingan ini.');
        }
    }
}