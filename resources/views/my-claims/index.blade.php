
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Claims - FoodRescue</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Inter, Arial, sans-serif;
            background: #f5f7f2;
            color: #24352b;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 245px;
            background: #173f2b;
            color: white;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            padding: 0 12px;
            margin-bottom: 8px;
        }

        .brand span {
            color: #a9d87e;
        }

        .subtitle {
            font-size: 12px;
            color: #b7cbbd;
            padding: 0 12px;
            margin-bottom: 35px;
        }

        .nav-label {
            font-size: 11px;
            color: #a7bcae;
            padding: 0 12px;
            margin-bottom: 12px;
            letter-spacing: 1px;
        }

        .nav a {
            display: block;
            padding: 12px;
            margin-bottom: 6px;
            text-decoration: none;
            color: #dce9df;
            border-radius: 10px;
            font-size: 14px;
            transition: .2s;
        }

        .nav a:hover,
        .nav a.active {
            background: #2c5b40;
            color: white;
        }

        .nav a.active {
            font-weight: 700;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .sidebar-bottom form button {
            width: 100%;
            padding: 12px;
            background: transparent;
            border: 1px solid #50745b;
            border-radius: 10px;
            color: white;
            cursor: pointer;
            text-align: left;
        }

        .sidebar-bottom form button:hover {
            background: #2c5b40;
        }

        .main {
            flex: 1;
            padding: 38px;
            min-width: 0;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 35px;
        }

        .topbar h1 {
            font-size: 28px;
        }

        .topbar p {
            color: #7c897f;
            font-size: 14px;
            margin-top: 8px;
        }

        .user-pill {
            background: #e5eee3;
            color: #315b3d;
            border-radius: 30px;
            padding: 10px 15px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .summary {
            background: white;
            padding: 24px;
            border-radius: 18px;
            border: 1px solid #e8ece5;
            margin-bottom: 25px;
        }

        .summary h2 {
            font-size: 17px;
            margin-bottom: 8px;
        }

        .summary p {
            font-size: 13px;
            color: #7b877d;
        }

        .claim-count {
            font-size: 32px;
            font-weight: 800;
            color: #356b44;
            margin-top: 15px;
        }

        .claims-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .claim-card {
            background: white;
            border: 1px solid #e7ece4;
            border-radius: 18px;
            padding: 23px;
            transition: .2s;
        }

        .claim-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(30, 60, 40, .05);
        }

        .card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .claim-number {
            color: #89948b;
            font-size: 12px;
        }

        .status {
            padding: 7px 11px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
        }

        .pending {
            background: #fff2d9;
            color: #946600;
        }

        .approved {
            background: #e1f4e5;
            color: #287341;
        }

        .rejected {
            background: #fde4e4;
            color: #a43e3e;
        }

        .completed {
            background: #e5eafa;
            color: #435f9c;
        }

        .food-name {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .food-description {
            font-size: 13px;
            color: #778278;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .details {
            border-top: 1px solid #edf0eb;
            padding-top: 15px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
            font-size: 13px;
        }

        .detail-row span:first-child {
            color: #879188;
        }

        .detail-row span:last-child {
            text-align: right;
            font-weight: 600;
        }

        .notes {
            background: #f6f8f4;
            padding: 12px;
            border-radius: 10px;
            font-size: 12px;
            color: #68766b;
            margin-top: 15px;
            line-height: 1.6;
        }

        .empty {
            grid-column: 1 / -1;
            background: white;
            padding: 55px 25px;
            border-radius: 18px;
            text-align: center;
            border: 1px solid #e7ece4;
        }

        .empty-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .empty h3 {
            margin-bottom: 10px;
        }

        .empty p {
            color: #849087;
            font-size: 14px;
            margin-bottom: 22px;
        }

        .browse-btn {
            display: inline-block;
            background: #356b44;
            color: white;
            padding: 12px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .browse-btn:hover {
            background: #254d31;
        }

        @media (max-width: 900px) {
            .claims-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 650px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 20px 15px;
            }

            .brand {
                margin-bottom: 5px;
            }

            .subtitle {
                margin-bottom: 20px;
            }

            .nav {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 5px;
            }

            .nav-label {
                margin-bottom: 8px;
            }

            .nav a {
                margin: 0;
                font-size: 12px;
                padding: 11px;
            }

            .sidebar-bottom {
                margin-top: 15px;
                padding-top: 10px;
            }

            .main {
                padding: 22px 15px;
            }

            .topbar h1 {
                font-size: 24px;
            }

            .topbar {
                align-items: flex-start;
            }

            .user-pill {
                font-size: 11px;
                padding: 8px 10px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">Food<span>Rescue</span></div>
        <div class="subtitle">Share food. Reduce waste.</div>

        <div class="nav-label">MENU</div>

        <nav class="nav">
            <a href="{{ route('dashboard') }}">Overview</a>

            <a href="{{ route('food-listings.index') }}">Food Listings</a>

            <a href="{{ route('my-claims.index') }}" class="active">My Claims</a>

            <a href="#">Impact</a>

            <a href="{{ route('profile.edit') }}">Profile Settings</a>
        </nav>

        <div class="sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">↪ Logout</button>
            </form>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <div class="topbar">
            <div>
                <h1>My Claims</h1>
                <p>Track the food you've requested and your claim status.</p>
            </div>

            <div class="user-pill">
                {{ auth()->user()->name }}
            </div>
        </div>

        <div class="summary">
            <h2>Your Claim History</h2>
            <p>All food requests submitted through FoodRescue.</p>

            <div class="claim-count">
                {{ $claims->count() }}
            </div>

            <p>Total claims submitted</p>
        </div>

        <div class="claims-grid">

            @forelse ($claims as $claim)

                @php
                    $statusLabels = [
                        'pending' => 'Waiting Approval',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                        'completed' => 'Completed',
                    ];

                    $statusClass = [
                        'pending' => 'pending',
                        'approved' => 'approved',
                        'rejected' => 'rejected',
                        'completed' => 'completed',
                    ];

                    $status = $claim->status ?? 'pending';
                @endphp

                <div class="claim-card">

                    <div class="card-top">
                        <span class="claim-number">
                            Claim #{{ $claim->id }}
                        </span>

                        <span class="status {{ $statusClass[$status] ?? 'pending' }}">
                            {{ $statusLabels[$status] ?? ucfirst($status) }}
                        </span>
                    </div>

                    <div class="food-name">
                        {{ $claim->foodListing->name ?? 'Food listing unavailable' }}
                    </div>

                    <div class="food-description">
                        {{ $claim->foodListing->description ?? 'No description available.' }}
                    </div>

                    <div class="details">

                        <div class="detail-row">
                            <span>Quantity requested</span>
                            <span>{{ $claim->quantity }}</span>
                        </div>

                        <div class="detail-row">
                            <span>Donor</span>
                            <span>{{ $claim->foodListing->user->name ?? '-' }}</span>
                        </div>

                        <div class="detail-row">
                            <span>Pickup location</span>
                            <span>{{ $claim->foodListing->pickup_location ?? '-' }}</span>
                        </div>

                        <div class="detail-row">
                            <span>Claim date</span>
                            <span>{{ $claim->created_at->format('d M Y, H:i') }}</span>
                        </div>

                        @if ($claim->foodListing && $claim->foodListing->expires_at)
                            <div class="detail-row">
                                <span>Food expires</span>
                                <span>
                                    {{ \Carbon\Carbon::parse($claim->foodListing->expires_at)->format('d M Y, H:i') }}
                                </span>
                            </div>
                        @endif

                    </div>

                    @if ($claim->notes)
                        <div class="notes">
                            <strong>Your notes:</strong><br>
                            {{ $claim->notes }}
                        </div>
                    @endif

                </div>

            @empty

                <div class="empty">
                    <div class="empty-icon">🍃</div>

                    <h3>You haven't made any claims yet</h3>

                    <p>
                        Browse available food and claim what you need.
                    </p>

                    <a href="{{ route('food-listings.index') }}" class="browse-btn">
                        Browse Food Listings
                    </a>
                </div>

            @endforelse

        </div>

    </main>

</div>

</body>
</html>