<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Food Posts - FoodRescue</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7f4;
            color: #234331;
        }

        .wrap {
            max-width: 1100px;
            margin: auto;
            padding: 35px 22px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        h1 {
            margin: 0;
            font-size: 30px;
        }

        .sub {
            color: #77847a;
            margin-top: 10px;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 12px 17px;
            border: 0;
            border-radius: 10px;
            background: #287747;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .btn:hover {
            opacity: .88;
            transform: translateY(-1px);
        }

        .btn-light {
            background: #eaf2e6;
            color: #31583b;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .card {
            background: white;
            border: 1px solid #e5ebe4;
            border-radius: 17px;
            overflow: hidden;
            transition: .2s;
        }

        .card:hover {
            box-shadow: 0 8px 25px rgba(35, 67, 49, .07);
            transform: translateY(-2px);
        }

        .photo {
            width: 100%;
            height: 210px;
            object-fit: cover;
            background: #e9eee7;
            display: block;
        }

        .no-photo {
            height: 210px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e9eee7;
            color: #809080;
        }

        .body {
            padding: 19px;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .desc {
            color: #7c877e;
            font-size: 13px;
            line-height: 1.6;
            min-height: 40px;
            overflow-wrap: anywhere;
        }

        .info {
            font-size: 12px;
            color: #718078;
            line-height: 1.9;
            margin-top: 14px;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #eaf2e6;
            color: #31583b;
            font-size: 11px;
            font-weight: bold;
            margin-top: 10px;
        }

        .actions {
            display: flex;
            gap: 9px;
            margin-top: 17px;
        }

        .actions form {
            flex: 1;
            margin: 0;
        }

        .actions form button {
            width: 100%;
        }

        .delete {
            background: #fff0f0;
            color: #bd3939;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 10px;
            margin-top: 20px;
            font-size: 14px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            margin-top: 30px;
            padding: 55px 20px;
            background: white;
            border-radius: 17px;
            text-align: center;
            border: 1px solid #e5ebe4;
        }

        /* =========================
           DELETE CONFIRMATION MODAL
        ========================= */

        .delete-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 99999;
            background: rgba(0, 0, 0, .50);
            backdrop-filter: blur(4px);
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .delete-modal.show {
            display: flex;
        }

        .delete-modal-box {
            width: 100%;
            max-width: 420px;
            background: white;
            border-radius: 20px;
            padding: 28px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .20);
            animation: modalPop .2s ease;
        }

        .delete-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #fee2e2;
            color: #dc2626;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: bold;
            margin: 0 auto 16px;
        }

        .delete-modal-title {
            margin: 0 0 10px;
            font-size: 21px;
            color: #234331;
        }

        .delete-modal-description {
            color: #7c877e;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 24px;
            overflow-wrap: anywhere;
        }

        .modal-buttons {
            display: flex;
            gap: 10px;
        }

        .modal-buttons button {
            flex: 1;
        }

        .modal-cancel {
            background: #eaf2e6;
            color: #31583b;
        }

        .modal-confirm {
            background: #dc2626;
            color: white;
        }

        @keyframes modalPop {
            from {
                transform: scale(.94);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        @media(max-width: 800px) {
            .grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 550px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .top {
                align-items: flex-start;
            }

            h1 {
                font-size: 25px;
            }

            .wrap {
                padding: 25px 16px;
            }

            .delete-modal-box {
                padding: 23px;
            }
        }
    </style>
</head>

<body>

<div class="wrap">

    <!-- HEADER -->
    <div class="top">
        <div>
            <h1>My Food Posts</h1>
            <div class="sub">
                Manage the food you've shared with the community.
            </div>
        </div>

        <div style="display:flex;gap:9px;flex-wrap:wrap;">
            <a href="{{ route('dashboard') }}" class="btn btn-light">
                ← Dashboard
            </a>

            <a href="{{ route('food-listings.create') }}" class="btn">
                + Post Food
            </a>
        </div>
    </div>

    <!-- SUCCESS MESSAGE -->
    @if (session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    <!-- ERROR MESSAGE -->
    @if (session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    <!-- FOOD POSTS -->
    @if ($foodListings->count() > 0)

        <div class="grid">

            @foreach ($foodListings as $food)

                <div class="card">

                    <!-- FOOD IMAGE -->
                    @if ($food->image)
                        <img
                            src="{{ asset('storage/' . $food->image) }}"
                            alt="{{ $food->name }}"
                            class="photo"
                        >
                    @else
                        <div class="no-photo">
                            No image available
                        </div>
                    @endif

                    <div class="body">

                        <!-- FOOD NAME -->
                        <div class="title">
                            {{ $food->name }}
                        </div>

                        <!-- DESCRIPTION -->
                        <div class="desc">
                            {{ $food->description ?: 'No description provided.' }}
                        </div>

                        <!-- STATUS -->
                        <span class="status">
                            {{ ucfirst(str_replace('_', ' ', $food->status ?? 'available')) }}
                        </span>

                        <!-- INFORMATION -->
                        <div class="info">
                            <div>
                                <strong>Quantity:</strong>
                                {{ $food->quantity }}
                            </div>

                            <div>
                                <strong>Price:</strong>
                                @if ($food->price > 0)
                                    Rp {{ number_format($food->price, 0, ',', '.') }}
                                @else
                                    Free
                                @endif
                            </div>

                            <div>
                                <strong>Pickup:</strong>
                                {{ $food->pickup_location }}
                            </div>

                            <div>
                                <strong>Expires:</strong>
                                {{ \Carbon\Carbon::parse($food->expires_at)->format('d M Y, H:i') }}
                            </div>

                            <div>
                                <strong>Claims:</strong>
                                {{ $food->claims->count() }} request(s)
                            </div>
                        </div>

                        <!-- ACTION BUTTONS -->
                        <div class="actions">

                            <!-- EDIT -->
                            <a
                                href="{{ route('my-food-posts.edit', $food) }}"
                                class="btn btn-light"
                                style="text-align:center;flex:1;"
                            >
                                Edit
                            </a>

                            <!-- DELETE -->
                            <form
                                method="POST"
                                action="{{ route('my-food-posts.destroy', $food) }}"
                                data-food-name="{{ $food->name }}"
                                onsubmit="event.preventDefault(); openDeleteModal(this);"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn delete">
                                    Delete
                                </button>
                            </form>

                        </div>

                    </div>
                </div>

            @endforeach

        </div>

    @else

        <!-- EMPTY STATE -->
        <div class="empty">
            <h3>You haven't posted any food yet.</h3>

            <p style="color:#77847a;margin:10px 0 22px;">
                Share food with your community to help reduce food waste.
            </p>

            <a href="{{ route('food-listings.create') }}" class="btn">
                + Post Your First Food
            </a>
        </div>

    @endif

</div>

<!-- =========================
     DELETE CONFIRMATION MODAL
========================= -->

<div class="delete-modal" id="deleteModal" aria-hidden="true">

    <div class="delete-modal-box">

        <div class="delete-icon">
            !
        </div>

        <h2 class="delete-modal-title">
            Delete Food Post?
        </h2>

        <p class="delete-modal-description">
            Are you sure you want to delete
            <strong id="deleteFoodName"></strong>?
            <br><br>
            The post will be removed from the list, but its claim history will remain tersimpan.
        </p>

        <div class="modal-buttons">

            <button
                type="button"
                class="btn modal-cancel"
                onclick="closeDeleteModal()"
            >
                Cancel
            </button>

            <button
                type="button"
                class="btn modal-confirm"
                id="confirmDelete"
            >
                Yes, Delete
            </button>

        </div>

    </div>

</div>

<script>
    let selectedDeleteForm = null;

    const deleteModal = document.getElementById('deleteModal');
    const deleteFoodName = document.getElementById('deleteFoodName');
    const confirmDeleteButton = document.getElementById('confirmDelete');

    function openDeleteModal(form) {
        selectedDeleteForm = form;

        deleteFoodName.textContent = form.dataset.foodName || 'this food post';

        deleteModal.classList.add('show');
        deleteModal.setAttribute('aria-hidden', 'false');
    }

    function closeDeleteModal() {
        selectedDeleteForm = null;

        deleteModal.classList.remove('show');
        deleteModal.setAttribute('aria-hidden', 'true');
    }

    confirmDeleteButton.addEventListener('click', function () {
        if (selectedDeleteForm) {
            selectedDeleteForm.submit();
        }
    });

    // Click outside modal to close
    deleteModal.addEventListener('click', function (event) {
        if (event.target === deleteModal) {
            closeDeleteModal();
        }
    });

    // ESC key to close modal
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && deleteModal.classList.contains('show')) {
            closeDeleteModal();
        }
    });
</script>

</body>
</html>