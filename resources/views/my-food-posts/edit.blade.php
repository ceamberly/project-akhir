<x-app-layout>

    <div style="max-width:850px;margin:35px auto;padding:20px;">

        <div style="background:white;border:1px solid #e5e7eb;border-radius:18px;padding:30px;box-shadow:0 5px 20px rgba(0,0,0,.04);">

            <h1 style="font-size:26px;font-weight:800;color:#183b2b;margin-bottom:8px;">
                Edit Food Post
            </h1>

            <p style="color:#6b7280;margin-bottom:25px;">
                Perbarui informasi makanan yang sudah kamu posting.
            </p>

            @if ($errors->any())
                <div style="background:#fff1f2;color:#be123c;padding:15px;border-radius:10px;margin-bottom:20px;">
                    <strong>Periksa kembali data kamu:</strong>
                    <ul style="margin-left:20px;list-style:disc;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('my-food-posts.update', $foodListing->id) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')

                <div style="margin-bottom:20px;">
                    <label for="name" style="display:block;font-weight:700;margin-bottom:8px;">
                        Nama makanan
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $foodListing->name) }}"
                        required
                        style="width:100%;padding:12px;border:1px solid #d1d5db;border-radius:10px;"
                    >
                </div>

                <div style="margin-bottom:20px;">
                    <label for="description" style="display:block;font-weight:700;margin-bottom:8px;">
                        Deskripsi
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        style="width:100%;padding:12px;border:1px solid #d1d5db;border-radius:10px;"
                    >{{ old('description', $foodListing->description) }}</textarea>
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:18px;">

                    <div>
                        <label for="quantity" style="display:block;font-weight:700;margin-bottom:8px;">
                            Jumlah makanan
                        </label>

                        <input
                            type="number"
                            id="quantity"
                            name="quantity"
                            min="1"
                            value="{{ old('quantity', $foodListing->quantity) }}"
                            required
                            style="width:100%;padding:12px;border:1px solid #d1d5db;border-radius:10px;"
                        >
                    </div>

                    <div>
                        <label for="price" style="display:block;font-weight:700;margin-bottom:8px;">
                            Harga (Rp)
                        </label>

                        <input
                            type="number"
                            id="price"
                            name="price"
                            min="0"
                            step="any"
                            value="{{ old('price', $foodListing->price) }}"
                            style="width:100%;padding:12px;border:1px solid #d1d5db;border-radius:10px;"
                        >
                    </div>

                </div>

                <div style="margin-bottom:20px;margin-top:20px;">
                    <label for="pickup_location" style="display:block;font-weight:700;margin-bottom:8px;">
                        Lokasi pengambilan
                    </label>

                    <input
                        type="text"
                        id="pickup_location"
                        name="pickup_location"
                        value="{{ old('pickup_location', $foodListing->pickup_location) }}"
                        required
                        style="width:100%;padding:12px;border:1px solid #d1d5db;border-radius:10px;"
                    >
                </div>

                <div style="margin-bottom:20px;">
                    <label for="expires_at" style="display:block;font-weight:700;margin-bottom:8px;">
                        Tanggal kedaluwarsa
                    </label>

                    <input
                        type="datetime-local"
                        id="expires_at"
                        name="expires_at"
                        value="{{ old('expires_at', \Carbon\Carbon::parse($foodListing->expires_at)->format('Y-m-d\TH:i')) }}"
                        required
                        style="width:100%;padding:12px;border:1px solid #d1d5db;border-radius:10px;"
                    >
                </div>

                <div style="margin-bottom:20px;">
                    <label style="display:block;font-weight:700;margin-bottom:8px;">
                        Foto makanan saat ini
                    </label>

                    @if ($foodListing->image)
                        <img
                            src="{{ asset('storage/' . $foodListing->image) }}"
                            alt="{{ $foodListing->name }}"
                            style="width:100%;max-width:300px;height:190px;object-fit:cover;border-radius:12px;display:block;margin-bottom:15px;"
                        >
                    @else
                        <p style="color:#6b7280;">Belum ada foto.</p>
                    @endif

                    <label for="image" style="display:block;font-weight:700;margin-bottom:8px;">
                        Upload foto baru (opsional)
                    </label>

                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept="image/jpeg,image/png,image/webp"
                        style="width:100%;padding:10px;border:1px solid #d1d5db;border-radius:10px;"
                    >

                    <small style="display:block;color:#6b7280;margin-top:8px;">
                        JPG, PNG, WEBP — maksimal 2 MB.
                    </small>
                </div>

                <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:28px;">

                    <button
                        type="submit"
                        style="background:#208557;color:white;padding:12px 22px;border:0;border-radius:10px;font-weight:700;cursor:pointer;"
                    >
                        Simpan Perubahan
                    </button>

                    <a
                        href="{{ route('my-food-posts.index') }}"
                        style="background:#f1f3f5;color:#374151;padding:12px 22px;border-radius:10px;text-decoration:none;font-weight:700;"
                    >
                        Batal
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>