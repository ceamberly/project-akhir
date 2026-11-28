<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Makanan | FoodRescue</title>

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
            font-size: 22px;
            font-weight: bold;
        }

        .container {
            width: 90%;
            max-width: 750px;
            margin: 40px auto;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .header p {
            color: #6b7280;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 13px;
            border: 1px solid #d1d5db;
            border-radius: 9px;
            font-size: 15px;
            background: white;
            outline: none;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.1);
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .hint {
            font-size: 12px;
            color: #6b7280;
            margin-top: 7px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            border: none;
            padding: 14px 20px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 15px;
            cursor: pointer;
            font-weight: bold;
            text-align: center;
        }

        .btn-submit {
            background: #16a34a;
            color: white;
            flex: 1;
        }

        .btn-submit:hover {
            background: #15803d;
        }

        .btn-cancel {
            background: #e5e7eb;
            color: #374151;
        }

        .btn-cancel:hover {
            background: #d1d5db;
        }

        @media (max-width: 600px) {
            .container {
                margin: 20px auto;
            }

            .card {
                padding: 22px;
            }

            .header h1 {
                font-size: 24px;
            }

            .buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        🌱 FoodRescue
    </nav>

    <main class="container">

        <div class="card">

            <div class="header">
                <h1>Tambah Makanan</h1>
                <p>
                    Masukkan informasi makanan yang ingin kamu bagikan
                    atau tawarkan kepada orang lain.
                </p>
            </div>

            @if ($errors->any())
                <div class="alert">
                    <strong>Data belum valid!</strong>
                    <ul style="margin: 10px 0 0 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('food-listings.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <div class="form-group">
                    <label for="name">Nama Makanan *</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Nasi kotak ayam"
                        required
                    >

                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi Makanan</label>

                    <textarea
                        id="description"
                        name="description"
                        placeholder="Deskripsikan makanan, kondisi, atau informasi lainnya..."
                    >{{ old('description') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="quantity">Jumlah *</label>

                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        value="{{ old('quantity', 1) }}"
                        min="1"
                        required
                    >

                    @error('quantity')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="price">Harga (Rp)</label>

                    <input
                        type="number"
                        id="price"
                        name="price"
                        value="{{ old('price', 0) }}"
                        min="0"
                        step="100"
                        placeholder="0 jika gratis"
                    >

                    <p class="hint">
                        Isi 0 jika makanan dibagikan secara gratis.
                    </p>

                    @error('price')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="expires_at">Batas Waktu Makanan *</label>

                    <input
                        type="datetime-local"
                        id="expires_at"
                        name="expires_at"
                        value="{{ old('expires_at') }}"
                        required
                    >

                    @error('expires_at')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="pickup_location">Lokasi Pengambilan *</label>

                    <input
                        type="text"
                        id="pickup_location"
                        name="pickup_location"
                        value="{{ old('pickup_location') }}"
                        placeholder="Contoh: Jl. Diponegoro No. 10"
                        required
                    >

                    @error('pickup_location')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="image">Foto Makanan</label>

                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <p class="hint">
                        Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                    </p>

                    @error('image')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="buttons">
                    <a
                        href="{{ route('food-listings.index') }}"
                        class="btn btn-cancel"
                    >
                        Batal
                    </a>

                    <button type="submit" class="btn btn-submit">
                        + Simpan Makanan
                    </button>
                </div>

            </form>

        </div>

    </main>

</body>
</html>