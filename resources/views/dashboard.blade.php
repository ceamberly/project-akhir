<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodRescue — Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f5f7f4;
            font-family: Arial, Helvetica, sans-serif;
            color: #193b2b;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
        }

        .fr-layout {
            min-height: 100vh;
            display: flex;
        }

        /* SIDEBAR */
        .fr-sidebar {
            width: 248px;
            min-height: 100vh;
            background: #173f2e;
            color: white;
            padding: 28px 18px;
            flex-shrink: 0;
        }

        .fr-brand {
            display: flex;
            align-items: center;
            gap: 13px;
            margin: 4px 10px 48px;
        }

        .fr-brand-logo {
            width: 43px;
            height: 43px;
            border-radius: 14px;
            background: #d5e9c9;
            color: #17422e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            font-weight: bold;
        }

        .fr-brand-name {
            font-size: 20px;
            font-weight: 700;
        }

        .fr-brand-sub {
            font-size: 11px;
            color: #b7d1c0;
            margin-top: 4px;
        }

        .fr-menu-label {
            font-size: 10px;
            letter-spacing: 2px;
            color: #b4cdbd;
            margin: 0 12px 13px;
        }

        .fr-nav {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 15px 14px;
            margin-bottom: 5px;
            border-radius: 12px;
            color: #e1eee5;
            font-size: 14px;
            transition: .2s;
        }

        .fr-nav:hover {
            background: #28563f;
        }

        .fr-nav.active {
            background: #2b5942;
            box-shadow: inset 3px 0 #c4e0ad;
            color: white;
        }

        .fr-nav-icon {
            width: 20px;
            text-align: center;
            font-size: 17px;
        }

        .fr-review-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 23px;
            height: 23px;
            padding: 0 7px;
            border-radius: 20px;
            background: #f1c65b;
            color: #42320c;
            font-size: 12px;
            font-weight: bold;
            margin-left: auto;
        }

        .fr-account-label {
            font-size: 10px;
            letter-spacing: 2px;
            color: #b4cdbd;
            margin: 30px 12px 13px;
        }

        /* MAIN */
        .fr-main {
            flex: 1;
            min-width: 0;
        }

        .fr-topbar {
            height: 88px;
            background: #fff;
            border-bottom: 1px solid #e8ece7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 38px;
        }

        .fr-breadcrumb {
            font-size: 13px;
            color: #77857b;
        }

        .fr-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .fr-avatar {
            width: 43px;
            height: 43px;
            border-radius: 50%;
            background: #e5efdc;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #28563b;
            font-weight: bold;
        }

        .fr-user-name {
            font-weight: bold;
            font-size: 13px;
            color: #203c2c;
        }

        .fr-user-sub {
            font-size: 11px;
            color: #859087;
            margin-top: 5px;
        }

        .fr-content {
            max-width: 1450px;
            margin: 0 auto;
            padding: 35px 38px 55px;
        }

        .fr-welcome-label {
            font-size: 11px;
            letter-spacing: 2px;
            color: #718878;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .fr-heading-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
        }

        .fr-heading {
            font-size: 34px;
            margin: 0;
            letter-spacing: -1px;
            color: #193e2b;
        }

        .fr-subtitle {
            color: #758078;
            font-size: 14px;
            margin-top: 13px;
        }

        .fr-date {
            background: white;
            border: 1px solid #e4e9e2;
            border-radius: 12px;
            padding: 13px 18px;
            color: #77837a;
            font-size: 12px;
            white-space: nowrap;
        }

        /* BANNER */
        .fr-banner {
            margin-top: 30px;
            padding: 35px 30px;
            border-radius: 22px;
            background: #e3eedb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .fr-banner h2 {
            font-size: 21px;
            font-weight: 500;
            margin: 0;
            color: #254b34;
        }

        .fr-banner p {
            margin: 12px 0 0;
            color: #55715c;
            font-size: 13px;
            line-height: 1.7;
        }

        .fr-banner-icon {
            font-size: 45px;
            flex-shrink: 0;
        }

        /* FLASH */
        .fr-alert {
            padding: 15px 18px;
            border-radius: 12px;
            margin: 0 0 20px;
            font-size: 14px;
        }

        .fr-alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .fr-alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        /* STATISTICS */
        .fr-section-title {
            font-size: 16px;
            font-weight: bold;
            margin: 30px 0 17px;
            color: #244632;
        }

        .fr-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .fr-stat-card {
            background: white;
            border: 1px solid #e8ece7;
            border-radius: 17px;
            padding: 22px 20px;
            min-height: 150px;
        }

        .fr-stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .fr-stat-label {
            color: #78847a;
            font-size: 12px;
        }

        .fr-stat-icon {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            background: #edf5e9;
            color: #47744e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .fr-stat-number {
            font-size: 30px;
            font-weight: bold;
            margin-top: 22px;
            color: #244631;
        }

        .fr-stat-desc {
            font-size: 11px;
            color: #89938b;
            margin-top: 8px;
        }

        /* PANEL */
        .fr-panel {
            background: white;
            border: 1px solid #e7ece6;
            border-radius: 18px;
            padding: 23px;
            margin-top: 25px;
        }

        .fr-panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 6px;
        }

        .fr-panel-heading h3 {
            font-size: 17px;
            margin: 0;
            color: #234632;
        }

        .fr-panel-subtitle {
            font-size: 12px;
            color: #8a948d;
            margin-top: 8px;
        }

        .fr-request {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 22px 0;
            border-top: 1px solid #edf0ec;
        }

        .fr-request-info {
            min-width: 0;
        }

        .fr-request-food {
            font-size: 16px;
            font-weight: bold;
            color: #244832;
            margin-bottom: 8px;
        }

        .fr-request-meta {
            font-size: 13px;
            color: #758178;
            line-height: 1.9;
        }

        .fr-pending {
            display: inline-block;
            background: #fff4d8;
            color: #916a14;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .fr-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
            flex-shrink: 0;
        }

        .fr-btn {
            border: none;
            padding: 11px 18px;
            border-radius: 9px;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
            transition: .2s;
        }

        .fr-btn:hover {
            opacity: .85;
            transform: translateY(-1px);
        }

        .fr-btn-approve {
            background: #277547;
            color: white;
        }

        .fr-btn-reject {
            background: #fff0f0;
            color: #b93636;
        }

        .fr-empty {
            text-align: center;
            padding: 34px 15px;
            border-top: 1px solid #edf0ec;
        }

        .fr-empty-icon {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .fr-empty-title {
            font-weight: bold;
            font-size: 14px;
            color: #43594a;
        }

        .fr-empty-text {
            color: #8a948d;
            font-size: 12px;
            margin-top: 8px;
            line-height: 1.7;
        }

        /* QUICK LINKS */
        .fr-quick-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-top: 18px;
        }

        .fr-quick-card {
            display: block;
            background: white;
            border: 1px solid #e7ece6;
            padding: 22px;
            border-radius: 17px;
            transition: .2s;
        }

        .fr-quick-card:hover {
            transform: translateY(-2px);
            border-color: #b9d4b2;
        }

        .fr-quick-icon {
            width: 38px;
            height: 38px;
            background: #edf5e9;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #47744e;
            margin-bottom: 15px;
        }

        .fr-quick-card h3 {
            margin: 0;
            font-size: 14px;
            color: #294a34;
        }

        .fr-quick-card p {
            margin: 9px 0 0;
            font-size: 12px;
            color: #89938b;
            line-height: 1.6;
        }

        .fr-footer {
            margin-top: 40px;
            text-align: center;
            color: #98a198;
            font-size: 11px;
        }

        /* RESPONSIVE */
        @media (max-width: 1000px) {
            .fr-sidebar {
                width: 215px;
            }

            .fr-content {
                padding: 30px 25px;
            }

            .fr-topbar {
                padding: 0 25px;
            }

            .fr-stats,
            .fr-quick-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .fr-layout {
                display: block;
            }

            .fr-sidebar {
                width: 100%;
                min-height: auto;
                padding: 17px 15px;
            }

            .fr-brand {
                margin: 0 8px 20px;
            }

            .fr-menu-label {
                margin-top: 15px;
            }

            .fr-sidebar nav {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 5px;
            }

            .fr-nav {
                margin: 0;
                padding: 12px 10px;
                font-size: 12px;
            }

            .fr-account-label {
                margin-top: 20px;
            }

            .fr-topbar {
                height: 70px;
                padding: 0 17px;
            }

            .fr-content {
                padding: 25px 16px 40px;
            }

            .fr-heading {
                font-size: 27px;
            }

            .fr-heading-row {
                flex-direction: column;
            }

            .fr-date {
                padding: 10px 13px;
            }

            .fr-banner {
                padding: 25px 20px;
                border-radius: 17px;
            }

            .fr-banner h2 {
                font-size: 18px;
            }

            .fr-banner p {
                font-size: 12px;
            }

            .fr-banner-icon {
                font-size: 34px;
            }

            .fr-stats,
            .fr-quick-grid {
                grid-template-columns: 1fr;
            }

            .fr-stat-card {
                min-height: 130px;
            }

            .fr-panel {
                padding: 18px;
            }

            .fr-request {
                align-items: flex-start;
                flex-direction: column;
            }

            .fr-actions {
                width: 100%;
            }

            .fr-actions form {
                flex: 1;
            }

            .fr-btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

@php
    $user = auth()->user();
    $name = $user->name ?? 'Pengguna';
    $initial = strtoupper(substr($name, 0, 1));

    // Semua akun memiliki hak posting dan claim.
    // Request hanya milik makanan yang diposting user ini.
    $incomingClaimsCount = $incomingClaims->count();

    $availableFoodCount = \App\Models\FoodListing::where('status', 'available')
        ->count();

    $myClaimsCount = \App\Models\FoodClaim::where('user_id', $user->id)
        ->count();

    $myFoodPostsCount = \App\Models\FoodListing::where('user_id', $user->id)
        ->count();

    $approvedClaimsCount = \App\Models\FoodClaim::whereHas('foodListing', function ($query) use ($user) {
        $query->where('user_id', $user->id);
    })->where('status', 'approved')->count();
@endphp

<div class="fr-layout">

    <!-- SIDEBAR -->
    <aside class="fr-sidebar">

        <div class="fr-brand">
            <div class="fr-brand-logo">F</div>
            <div>
                <div class="fr-brand-name">FoodRescue</div>
                <div class="fr-brand-sub">Food worth saving.</div>
            </div>
        </div>

        <div class="fr-menu-label">MENU UTAMA</div>

        <nav>
            <a href="{{ route('dashboard') }}"
               class="fr-nav {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="fr-nav-icon">⌂</span>
                Overview
            </a>

            <a href="{{ route('food-listings.index') }}"
               class="fr-nav {{ request()->routeIs('food-listings.*') ? 'active' : '' }}">
                <span class="fr-nav-icon">♧</span>
                Food Listings
            </a>

            <a href="{{ route('my-claims.index') }}"
               class="fr-nav {{ request()->routeIs('my-claims.*') ? 'active' : '' }}">
                <span class="fr-nav-icon">⇄</span>
                My Claims
            </a>

            <a href="{{ route('incoming-claims.index') }}"
               class="fr-nav {{ request()->routeIs('incoming-claims.*') ? 'active' : '' }}">
                <span class="fr-nav-icon">✓</span>
                Incoming Requests

                @if ($incomingClaimsCount > 0)
                    <span class="fr-review-count">{{ $incomingClaimsCount }}</span>
                @endif
            </a>

            <a href="{{ route('dashboard') }}#impact"
               class="fr-nav">
                <span class="fr-nav-icon">♡</span>
                Impact
            </a>
        </nav>

        <div class="fr-account-label">ACCOUNT</div>

        <a href="{{ route('profile.edit') }}"
           class="fr-nav {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <span class="fr-nav-icon">⚙</span>
            Profile Settings
        </a>

        <form method="POST" action="{{ route('logout') }}" style="margin-top:10px;">
            @csrf
            <button type="submit"
                    class="fr-nav"
                    style="background:none;border:0;color:#e1eee5;width:100%;cursor:pointer;text-align:left;">
                <span class="fr-nav-icon">↪</span>
                Logout
            </button>
        </form>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="fr-main">

        <!-- TOPBAR -->
        <header class="fr-topbar">
            <div class="fr-breadcrumb">
                FoodRescue / Overview
            </div>

            <div class="fr-user">
                <div class="fr-avatar">{{ $initial }}</div>
                <div>
                    <div class="fr-user-name">{{ $name }}</div>
                    <div class="fr-user-sub">Community Member</div>
                </div>
            </div>
        </header>

        <div class="fr-content">

            <!-- ALERTS -->
            @if (session('success'))
                <div class="fr-alert fr-alert-success">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="fr-alert fr-alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="fr-alert fr-alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <!-- WELCOME -->
            <div class="fr-welcome-label">
                YOUR FOODRESCUE SPACE
            </div>

            <div class="fr-heading-row">
                <div>
                    <h1 class="fr-heading">
                        Good day, {{ $name }}.
                    </h1>

                    <div class="fr-subtitle">
                        Discover available food and make a difference today.
                    </div>
                </div>

                <div class="fr-date">
                    {{ now()->format('l, d F Y') }}
                </div>
            </div>

            <!-- BANNER -->
            <section class="fr-banner">
                <div>
                    <h2>Good food deserves a second chance.</h2>
                    <p>
                        Share surplus food, claim what you need,
                        and help reduce food waste in your community.
                    </p>
                </div>

                <div class="fr-banner-icon">🍃</div>
            </section>

            <!-- STATISTICS -->
            <h2 class="fr-section-title">Your Overview</h2>

            <div class="fr-stats">

                <div class="fr-stat-card">
                    <div class="fr-stat-top">
                        <div class="fr-stat-label">Available Food</div>
                        <div class="fr-stat-icon">♧</div>
                    </div>

                    <div class="fr-stat-number">
                        {{ $availableFoodCount }}
                    </div>

                    <div class="fr-stat-desc">
                        Food currently available to claim
                    </div>
                </div>

                <div class="fr-stat-card">
                    <div class="fr-stat-top">
                        <div class="fr-stat-label">My Claims</div>
                        <div class="fr-stat-icon">⇄</div>
                    </div>

                    <div class="fr-stat-number">
                        {{ $myClaimsCount }}
                    </div>

                    <div class="fr-stat-desc">
                        Your food claim activity
                    </div>
                </div>

                <div class="fr-stat-card">
                    <div class="fr-stat-top">
                        <div class="fr-stat-label">My Food Posts</div>
                        <div class="fr-stat-icon">♡</div>
                    </div>

                    <div class="fr-stat-number">
                        {{ $myFoodPostsCount }}
                    </div>

                    <div class="fr-stat-desc">
                        Food you've shared with the community
                    </div>
                </div>

            </div>

            <!-- INCOMING REQUESTS -->
            <section class="fr-panel" id="incoming-requests">

                <div class="fr-panel-heading">
                    <h3>Incoming Requests</h3>

                    @if ($incomingClaimsCount > 0)
                        <span class="fr-review-count">
                            {{ $incomingClaimsCount }} Pending
                        </span>
                    @else
                        <span style="font-size:12px;color:#89938b;">
                            0 Pending
                        </span>
                    @endif
                </div>

                <div class="fr-panel-subtitle">
                    Requests from people who want to claim food you posted.
                </div>

                @forelse ($incomingClaims as $claim)

                    <div class="fr-request">

                        <div class="fr-request-info">

                            <div class="fr-request-food">
                                {{ $claim->foodListing->name ?? 'Food listing' }}
                            </div>

                            <div class="fr-request-meta">
                                Requested by:
                                <strong>{{ $claim->user->name ?? 'Unknown user' }}</strong>
                                <br>

                                Quantity:
                                <strong>{{ $claim->quantity }}</strong>
                                <br>

                                Status:
                                <span class="fr-pending">Pending Approval</span>
                            </div>

                            @if ($claim->notes)
                                <div class="fr-request-meta" style="margin-top:8px;">
                                    Note: {{ $claim->notes }}
                                </div>
                            @endif

                        </div>

                        <div class="fr-actions">

                            <!-- APPROVE -->
                            <form method="POST"
                                  action="{{ route('incoming-claims.approve', $claim) }}">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="fr-btn fr-btn-approve">
                                    ✓ Approve
                                </button>
                            </form>

                            <!-- REJECT -->
                            <form method="POST"
                                  action="{{ route('incoming-claims.reject', $claim) }}">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="fr-btn fr-btn-reject">
                                    ✕ Reject
                                </button>
                            </form>

                        </div>

                    </div>

                @empty

                    <div class="fr-empty">
                        <div class="fr-empty-icon">📭</div>

                        <div class="fr-empty-title">
                            No pending requests
                        </div>

                        <div class="fr-empty-text">
                            When someone requests food you've posted,
                            their request will appear here automatically.
                        </div>
                    </div>

                @endforelse

            </section>

            <!-- QUICK ACCESS -->
            <h2 class="fr-section-title">Quick Access</h2>

            <div class="fr-quick-grid">

                <a href="{{ route('food-listings.index') }}"
                   class="fr-quick-card">
                    <div class="fr-quick-icon">♧</div>
                    <h3>Explore Food</h3>
                    <p>Find available food and claim what you need.</p>
                </a>

                <a href="{{ route('my-claims.index') }}"
                   class="fr-quick-card">
                    <div class="fr-quick-icon">⇄</div>
                    <h3>My Claims</h3>
                    <p>Track your requests and their current status.</p>
                </a>

                <a href="{{ route('food-listings.create') }}"
                   class="fr-quick-card">
                    <div class="fr-quick-icon">＋</div>
                    <h3>Share Food</h3>
                    <p>Post surplus food for someone in your community.</p>
                </a>

            </div>

            <!-- IMPACT -->
            <section class="fr-panel" id="impact">

                <div class="fr-panel-heading">
                    <h3>Your Community Impact</h3>
                </div>

                <div class="fr-panel-subtitle">
                    Your approved food claims from the food you've shared.
                </div>

                <div class="fr-stat-number">
                    {{ $approvedClaimsCount }}
                </div>

                <div class="fr-stat-desc">
                    Approved requests for your food posts
                </div>

            </section>

            <footer class="fr-footer">
                FoodRescue · Food worth saving.
            </footer>

        </div>

    </main>

</div>

</body>
</html>