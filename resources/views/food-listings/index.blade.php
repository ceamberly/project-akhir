<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Listings | FoodRescue</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f7f5;
            color: #1f2937;
        }

        .navbar {
            background: #166534;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .page-header p {
            color: #6b7280;
            font-size: 15px;
        }

        .add-btn {
            background: #16a34a;
            color: white;
            padding: 13px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
        }

        .add-btn:hover {
            background: #15803d;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .success-message {
            background: #dcfce7;
            color: #166534;
        }

        .error-message {
            background: #fee2e2;
            color: #991b1b;
        }

        .food-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .food-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: 0.2s;
        }

        .food-card:hover {
            transform: translateY(-3px);
        }

        .food-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            background: #e5e7eb;
        }

        .no-image {
            height: 220px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #dcfce7;
            font-size: 60px;
        }

        .food-content {
            padding: 20px;
        }

        .food-content h3 {
            font-size: 20px;
            margin-bottom: 10px;
        }

        .description {
            color: #6b7280;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .food-info {
            display: flex;
            flex-direction: column;
            gap: 10px;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .price {
            font-size: 20px;
            font-weight: bold;
            color: #15803d;
            margin-bottom: 15px;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            background: #dcfce7;
            color: #166534;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .claim-form {
            border-top: 1px solid #e5e7eb;
            padding-top: 16px;
            margin-top: 5px;
        }

        .claim-form label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin: 12px 0 7px;
        }

        .claim-form input,
        .claim-form textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
        }

        .claim-form textarea {
            resize: vertical;
            min-height: 70px;
        }

        .claim-btn {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            border: none;
            border-radius: 9px;
            background: #166534;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .claim-btn:hover {
            background: #15803d;
        }

        .claim-btn:disabled {
            background: #9ca3af;
            cursor: not-allowed;
        }

        .own-food {
            background: #f3f4f6;
            color: #6b7280;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
            font-size: 13px;
        }

        .empty-state {
            background: white;
            border-radius: 15px;
            padding: 60px 20px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
        }

        .empty-icon {
            font-size: 65px;
            margin-bottom: 20px;
        }

        .empty-state p {
            color: #6b7280;
            margin: 15px 0 25px;
        }

        .footer {
            text-align: center;
            padding: 30px 15px;
            color: #9ca3af;
            font-size: 13px;
        }

        @media (max-width: 900px) {
            .food-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 18px 5%;
            }

            .container {
                width: 92%;
                margin: 25px auto;
            }

            .page-header h1 {
                font-size: 25px;
            }

            .add-btn {
                width: 100%;
                text-align: center;
            }

            .food-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="brand">🌱 FoodRescue</div>

        <div class="nav-links">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('food-listings.create') }}">+ Add Food</a>
        </div>
    </nav>

    <main class="container">

        <div class="page-header">
            <div>
                <h1>Food Listings</h1>
                <p>Temukan dan kelola makanan yang tersedia.</p>
            </div>

            <a href="{{ route('food-listings.create') }}" class="add-btn">
                + Tambah Makanan
            </a>
        </div>

        @if(session('success'))
            <div class="alert success-message">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert error-message">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert error-message">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin: 8px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="food-grid">

            @forelse($foodListings as $food)

                @php
                    $claimedQuantity = $food->claims()
                        ->whereIn('status', ['pending', 'approved'])
                        ->sum('quantity');

                    $remainingQuantity = max(0, $food->quantity - $claimedQuantity);

                    $isOwnFood = $food->user_id === auth()->id();

                    $isExpired = $food->expires_at <= now();

                    $isAvailable = $food->status === 'available'
                        && !$isExpired
                        && $remainingQuantity > 0;
                @endphp

                <div class="food-card">

                    @if($food->image)
                        <img
                            src="{{ asset('storage/' . $food->image) }}"
                            alt="{{ $food->name }}"
                            class="food-image"
                        >
                    @else
                        <div class="no-image">🍱</div>
                    @endif

                    <div class="food-content">

                        <h3>{{ $food->name }}</h3>

                        <p class="description">
                            {{ $food->description ?: 'Tidak ada deskripsi makanan.' }}
                        </p>

                        <div class="price">
                            Rp {{ number_format((float) $food->price, 0, ',', '.') }}
                        </div>

                        <div class="food-info">
                            <span>📦 Stok tersedia: {{ $remainingQuantity }}</span>
                            <span>📍 {{ $food->pickup_location }}</span>
                            <span>
                                ⏰ Batas:
                                {{ \Carbon\Carbon::parse($food->expires_at)->format('d M Y, H:i') }}
                            </span>
                        </div>

                        @if($isAvailable)
                            <span class="status">Available</span>
                        @elseif($isExpired)
                            <span class="status" style="background:#fee2e2;color:#991b1b;">
                                Expired
                            </span>
                        @else
                            <span class="status" style="background:#f3f4f6;color:#6b7280;">
                                Unavailable
                            </span>
                        @endif

                        @if($isOwnFood)

                            <div class="own-food">
                                Ini makanan yang kamu unggah.
                            </div>

                        @elseif($isAvailable)

                            <form
                                action="{{ route('food-listings.claim', $food->id) }}"
                                method="POST"
                                class="claim-form"
                            >
                                @csrf

                                <label for="quantity-{{ $food->id }}">
                                    Jumlah yang ingin diklaim
                                </label>

                                <input
                                    type="number"
                                    id="quantity-{{ $food->id }}"
                                    name="quantity"
                                    value="1"
                                    min="1"
                                    max="{{ $remainingQuantity }}"
                                    required
                                >

                                <label for="notes-{{ $food->id }}">
                                    Catatan (opsional)
                                </label>

                                <textarea
                                    id="notes-{{ $food->id }}"
                                    name="notes"
                                    placeholder="Contoh: Saya akan mengambil pukul 16.00"
                                ></textarea>

                                <button type="submit" class="claim-btn">
                                    Claim Food
                                </button>
                            </form>

                        @else

                            <button class="claim-btn" disabled>
                                Tidak Tersedia
                            </button>

                        @endif

                    </div>
                </div>

            @empty

                <div class="empty-state" style="grid-column: 1 / -1;">
                    <div class="empty-icon">🥗</div>
                    <h2>Belum Ada Makanan</h2>
                    <p>Belum ada makanan yang ditambahkan.</p>

                    <a href="{{ route('food-listings.create') }}" class="add-btn">
                        + Tambahkan Makanan
                    </a>
                </div>

            @endforelse

        </div>

    </main>

    <footer class="footer">
        &copy; {{ date('Y') }} FoodRescue — Mengurangi limbah makanan, berbagi kebaikan.
    </footer>

</body>
</html>