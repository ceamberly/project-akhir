<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Food — FoodRescue</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f6f7f4;
            color: #24352b;
        }

        .fc-wrap {
            max-width: 850px;
            margin: auto;
            padding: 35px 22px;
        }

        .fc-back {
            display: inline-block;
            color: #617568;
            text-decoration: none;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .fc-back:hover { color: #183c2b; }

        .fc-header { margin-bottom: 25px; }

        .fc-eyebrow {
            color: #64806b;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .fc-header h1 {
            font-size: 30px;
            margin: 0;
            letter-spacing: -1px;
        }

        .fc-header p {
            font-size: 13px;
            color: #858e87;
            line-height: 1.6;
            margin-top: 10px;
        }

        .fc-card {
            background: white;
            border: 1px solid #e8ece6;
            border-radius: 15px;
            padding: 28px;
        }

        .fc-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .fc-field { margin-bottom: 20px; }

        .fc-field.full { grid-column: 1 / -1; }

        .fc-field label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #45574a;
            margin-bottom: 8px;
        }

        .fc-field input,
        .fc-field textarea {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #dfe5de;
            border-radius: 9px;
            background: #fff;
            color: #293a2e;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            transition: .2s;
        }

        .fc-field input:focus,
        .fc-field textarea:focus {
            border-color: #709478;
            box-shadow: 0 0 0 3px rgba(112, 148, 120, .1);
        }

        .fc-field textarea {
            resize: vertical;
            min-height: 115px;
        }

        .fc-hint {
            font-size: 11px;
            color: #929b93;
            margin-top: 7px;
        }

        .fc-error {
            color: #bd4545;
            font-size: 11px;
            margin-top: 7px;
        }

        .fc-file {
            padding: 15px !important;
            background: #f8faf7f !important;
        }

        .fc-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 8px;
            flex-wrap: wrap;
        }

        .fc-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 12px 18px;
            border: none;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }

        .fc-btn-cancel {
            background: #f0f2ee;
            color: #657268;
        }

        .fc-btn-submit {
            background: #183c2b;
            color: white;
        }

        .fc-btn-submit:hover { background: #28543b; }

        .fc-footer {
            text-align: center;
            color: #a1a9a2;
            font-size: 11px;
            padding: 30px 0 10px;
        }

        @media(max-width: 600px) {
            .fc-wrap { padding: 22px 15px; }
            .fc-card { padding: 20px 16px; }
            .fc-grid { grid-template-columns: 1fr; gap: 0; }
            .fc-field.full { grid-column: auto; }
            .fc-header h1 { font-size: 26px; }
            .fc-actions { flex-direction: column-reverse; }
            .fc-btn { width: 100%; }
        }
    </style>
</head>
<body>

<div class="fc-wrap">

    <a href="{{ route('food-listings.index') }}" class="fc-back">
        ← Back to Food Listings
    </a>

    <section class="fc-header">
        <div class="fc-eyebrow">HELP REDUCE FOOD WASTE</div>
        <h1>Add Food Listing</h1>
        <p>Share your surplus food with people who need it.</p>
    </section>

    <div class="fc-card">

        <form
            action="{{ route('food-listings.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div class="fc-grid">

                <div class="fc-field full">
                    <label for="name">Food Name *</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Example: Fresh Vegetable Bento"
                        value="{{ old('name') }}"
                        required
                    >
                    @error('name')
                        <div class="fc-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="fc-field full">
                    <label for="description">Description</label>
                    <textarea
                        id="description"
                        name="description"
                        placeholder="Describe the food, ingredients, condition, or other details..."
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <div class="fc-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="fc-field">
                    <label for="quantity">Quantity / Portions *</label>
                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        min="1"
                        placeholder="Example: 10"
                        value="{{ old('quantity') }}"
                        required
                    >
                    @error('quantity')
                        <div class="fc-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="fc-field">
                    <label for="price">Price (Rupiah)</label>
                    <input
                        type="number"
                        id="price"
                        name="price"
                        min="0"
                        step="100"
                        placeholder="0 = Free"
                        value="{{ old('price', 0) }}"
                    >
                    <div class="fc-hint">Isi 0 jika makanan dibagikan gratis.</div>
                    @error('price')
                        <div class="fc-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="fc-field">
                    <label for="expires_at">Expiration Date & Time *</label>
                    <input
                        type="datetime-local"
                        id="expires_at"
                        name="expires_at"
                        value="{{ old('expires_at') }}"
                        required
                    >
                    @error('expires_at')
                        <div class="fc-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="fc-field">
                    <label for="pickup_location">Pickup Location *</label>
                    <input
                        type="text"
                        id="pickup_location"
                        name="pickup_location"
                        placeholder="Address or pickup point"
                        value="{{ old('pickup_location') }}"
                        required
                    >
                    @error('pickup_location')
                        <div class="fc-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="fc-field full">
                    <label for="image">Food Photo</label>
                    <input
                        type="file"
                        id="image"
                        name="image"
                        class="fc-file"
                        accept="image/*"
                    >
                    <div class="fc-hint">JPG, PNG, WEBP — maximum 2 MB.</div>
                    @error('image')
                        <div class="fc-error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="fc-actions">
                <a href="{{ route('food-listings.index') }}" class="fc-btn fc-btn-cancel">
                    Cancel
                </a>

                <button type="submit" class="fc-btn fc-btn-submit">
                    Publish Food Listing
                </button>
            </div>

        </form>

    </div>

    <footer class="fc-footer">
        FoodRescue © {{ date('Y') }} — Food worth saving.
    </footer>

</div>

</body>
</html>