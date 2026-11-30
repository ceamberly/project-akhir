<!DOCTYPE html>
<html lang="id">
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
            background: #f6f7f4;
            color: #24352b;
            font-family: Arial, Helvetica, sans-serif;
        }

        .fr-layout {
            min-height: 100vh;
            display: flex;
        }

        .fr-sidebar {
            width: 248px;
            background: #183c2b;
            color: #fff;
            padding: 26px 18px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .fr-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 4px 10px 30px;
        }

        .fr-brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            background: #d6e8c8;
            color: #183c2b;
            font-size: 21px;
            font-weight: 800;
            border-radius: 13px;
        }

        .fr-brand-name {
            font-size: 19px;
            font-weight: 700;
            letter-spacing: -0.6px;
        }

        .fr-brand-sub {
            font-size: 11px;
            color: #b7cbbb;
            margin-top: 4px;
        }

        .fr-nav-label {
            font-size: 10px;
            color: #a9c0ae;
            letter-spacing: 1.5px;
            padding: 14px 12px 9px;
        }

        .fr-nav {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #c7d6ca;
            padding: 12px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 4px;
            transition: .2s;
        }

        .fr-nav:hover,
        .fr-nav.active {
            background: #2b5540;
            color: #fff;
        }

        .fr-nav.active {
            box-shadow: inset 3px 0 #c5dfaa;
        }

        .fr-nav-icon {
            width: 22px;
            text-align: center;
            font-size: 17px;
        }

        .fr-sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .fr-help {
            background: #244b35;
            border: 1px solid #385e47;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .fr-help-title {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .fr-help-text {
            font-size: 11px;
            color: #c1d1c4;
            line-height: 1.6;
        }

        .fr-logout {
            width: 100%;
            border: 0;
            background: transparent;
            color: #c7d6ca;
            cursor: pointer;
            text-align: left;
            padding: 12px;
            font-size: 13px;
            border-radius: 9px;
        }

        .fr-logout:hover {
            background: #2b5540;
            color: white;
        }

        .fr-main {
            flex: 1;
            min-width: 0;
        }

        .fr-topbar {
            height: 76px;
            background: #fff;
            border-bottom: 1px solid #e8ebe5;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 38px;
        }

        .fr-breadcrumb {
            color: #8b958d;
            font-size: 13px;
        }

        .fr-top-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .fr-avatar {
            width: 38px;
            height: 38px;
            background: #e3edda;
            color: #28543b;
            display: grid;
            place-items: center;
            border-radius: 50%;
            font-weight: 700;
            font-size: 14px;
        }

        .fr-user-name {
            font-size: 13px;
            font-weight: 700;
        }

        .fr-user-role {
            font-size: 11px;
            color: #879188;
            margin-top: 3px;
            text-transform: capitalize;
        }

        .fr-content {
            padding: 34px 38px;
            max-width: 1500px;
            margin: auto;
        }

        .fr-welcome {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 28px;
        }

        .fr-eyebrow {
            color: #64806b;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 1.6px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .fr-title {
            font-size: clamp(25px, 3vw, 34px);
            letter-spacing: -1.2px;
            margin: 0;
            font-weight: 700;
        }

        .fr-description {
            color: #808981;
            font-size: 14px;
            margin-top: 10px;
            line-height: 1.6;
        }

        .fr-date {
            color: #647269;
            background: white;
            border: 1px solid #e7ebe5;
            padding: 11px 15px;
            border-radius: 10px;
            font-size: 12px;
            white-space: nowrap;
        }

        .fr-banner {
            background: #e3eddc;
            border-radius: 16px;
            padding: 27px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 27px;
            overflow: hidden;
        }

        .fr-banner-text {
            max-width: 560px;
        }

        .fr-banner h2 {
            font-size: 21px;
            margin: 0 0 9px;
            color: #214632;
            letter-spacing: -.5px;
        }

        .fr-banner p {
            font-size: 13px;
            color: #54705a;
            line-height: 1.7;
            margin: 0;
        }

        .fr-banner-art {
            font-size: 58px;
            opacity: .85;
            padding: 0 15px;
        }

        .fr-section-heading {
            font-size: 15px;
            font-weight: 700;
            margin: 0 0 16px;
        }

        .fr-stat-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 27px;
        }

        .fr-stat {
            background: #fff;
            border: 1px solid #e9ece7;
            border-radius: 13px;
            padding: 20px;
            min-height: 132px;
        }

        .fr-stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .fr-stat-label {
            font-size: 12px;
            color: #778179;
        }

        .fr-stat-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            background: #edf4e9;
            color: #436c4d;
            font-size: 16px;
        }

        .fr-stat-value {
            font-size: 25px;
            font-weight: 700;
            color: #263b2d;
        }

        .fr-stat-note {
            font-size: 11px;
            color: #9aa29b;
            margin-top: 7px;
        }

        .fr-bottom-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 17px;
        }

        .fr-panel {
            background: white;
            border: 1px solid #e9ece7;
            border-radius: 13px;
            padding: 22px;
        }

        .fr-panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 18px;
        }

        .fr-panel-heading h3 {
            font-size: 14px;
            margin: 0;
        }

        .fr-panel-muted {
            font-size: 11px;
            color: #9aa29b;
        }

        .fr-empty {
            border: 1px dashed #dce3da;
            border-radius: 10px;
            padding: 26px 15px;
            text-align: center;
        }

        .fr-empty-icon {
            font-size: 25px;
            margin-bottom: 10px;
        }

        .fr-empty-title {
            font-size: 13px;
            font-weight: 700;
            color: #4b5e50;
            margin-bottom: 6px;
        }

        .fr-empty-text {
            color: #929b94;
            font-size: 12px;
            line-height: 1.6;
        }

        .fr-impact {
            background: #f7f8f5;
            border-radius: 10px;
            padding: 15px;
            margin-top: 12px;
        }

        .fr-impact-title {
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .fr-impact-text {
            color: #7d887f;
            font-size: 11px;
            line-height: 1.6;
        }

        .fr-footer {
            padding: 25px 0 8px;
            text-align: center;
            color: #a1a9a2;
            font-size: 11px;
        }

        /* TABLET */
        @media (max-width: 1000px) {
            .fr-sidebar {
                width: 215px;
            }

            .fr-topbar {
                padding: 0 25px;
            }

            .fr-content {
                padding: 28px 25px;
            }

            .fr-bottom-grid {
                grid-template-columns: 1fr;
            }
        }

        /* MOBILE */
        @media (max-width: 700px) {
            .fr-layout {
                flex-direction: column;
            }

            .fr-sidebar {
                width: 100%;
                padding: 15px 16px;
            }

            .fr-brand {
                padding: 0 4px 13px;
            }

            .fr-brand-mark {
                width: 36px;
                height: 36px;
                border-radius: 10px;
            }

            .fr-brand-name {
                font-size: 17px;
            }

            /* Semua menu sidebar tetap ditampilkan di HP */
            .fr-nav-label {
                padding: 8px 4px;
            }

            .fr-nav {
                display: flex;
                margin-bottom: 4px;
                padding: 10px;
            }

            .fr-sidebar-bottom {
                margin-top: 15px;
                padding-top: 10px;
            }

            .fr-topbar {
                height: 62px;
                padding: 0 17px;
            }

            .fr-content {
                padding: 24px 17px;
            }

            .fr-welcome {
                flex-direction: column;
                margin-bottom: 21px;
            }

            .fr-title {
                font-size: 26px;
            }

            .fr-date {
                font-size: 11px;
            }

            .fr-banner {
                padding: 22px;
            }

            .fr-banner h2 {
                font-size: 18px;
            }

            .fr-banner-art {
                font-size: 40px;
                padding: 0;
            }

            .fr-stat-grid {
                grid-template-columns: 1fr;
                gap: 11px;
            }

            .fr-stat {
                min-height: auto;
                padding: 17px;
            }

            .fr-stat-top {
                margin-bottom: 12px;
            }

            .fr-stat-value {
                font-size: 23px;
            }

            .fr-panel {
                padding: 17px;
            }
        }

        @media (max-width: 390px) {
            .fr-banner-art {
                display: none;
            }

            .fr-top-user {
                gap: 8px;
            }
        }
    </style>
</head>

<body>
    @php
        $user = auth()->user();
        $name = $user->name ?? 'Pengguna';
        $role = $user->role ?? 'recipient';
        $initial = strtoupper(substr($name, 0, 1));
    @endphp

    <div class="fr-layout">

        <!-- SIDEBAR -->
        <aside class="fr-sidebar">

            <div class="fr-brand">
                <div class="fr-brand-mark">F</div>
                <div>
                    <div class="fr-brand-name">FoodRescue</div>
                    <div class="fr-brand-sub">Food worth saving.</div>
                </div>
            </div>

            <div class="fr-nav-label">MENU UTAMA</div>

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

            <a href="#"
               class="fr-nav">
                <span class="fr-nav-icon">♡</span>
                Impact
            </a>

            <div class="fr-nav-label">ACCOUNT</div>

            <a href="{{ route('profile.edit') }}"
               class="fr-nav {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <span class="fr-nav-icon">⚙</span>
                Profile Settings
            </a>

            <div class="fr-sidebar-bottom">
                <div class="fr-help">
                    <div class="fr-help-title">Save food, help people.</div>
                    <div class="fr-help-text">
                        Setiap makanan yang diselamatkan punya arti bagi seseorang.
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="fr-logout">
                        ↪ &nbsp; Log out
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN DASHBOARD -->
        <main class="fr-main">

            <header class="fr-topbar">
                <div class="fr-breadcrumb">
                    FoodRescue /
                    @if ($role === 'admin')
                        Admin Overview
                    @elseif ($role === 'merchant')
                        Merchant Overview
                    @else
                        Overview
                    @endif
                </div>

                <div class="fr-top-user">
                    <div class="fr-avatar">{{ $initial }}</div>
                    <div>
                        <div class="fr-user-name">{{ $name }}</div>
                        <div class="fr-user-role">{{ $role }}</div>
                    </div>
                </div>
            </header>

            <div class="fr-content">

                <!-- WELCOME SECTION -->
                <section class="fr-welcome">
                    <div>
                        <div class="fr-eyebrow">
                            @if ($role === 'admin')
                                ADMINISTRATOR SPACE
                            @elseif ($role === 'merchant')
                                MERCHANT SPACE
                            @else
                                YOUR FOODRESCUE SPACE
                            @endif
                        </div>

                        <h1 class="fr-title">
                            @if ($role === 'admin')
                                Welcome, Admin {{ $name }}.
                            @elseif ($role === 'merchant')
                                Good day, {{ $name }}.
                            @else
                                Good day, {{ $name }}.
                            @endif
                        </h1>

                        <p class="fr-description">
                            @if ($role === 'admin')
                                Manage the platform and monitor food rescue activities.
                            @elseif ($role === 'merchant')
                                Manage your surplus food and help reduce food waste.
                            @else
                                Discover available food and make a difference today.
                            @endif
                        </p>
                    </div>

                    <div class="fr-date">
                        {{ now()->translatedFormat('l, d F Y') }}
                    </div>
                </section>

                <!-- ROLE BANNER -->
                <section class="fr-banner">
                    <div class="fr-banner-text">
                        @if ($role === 'admin')
                            <h2>Keep FoodRescue running smoothly.</h2>
                            <p>
                                Monitor listings, users, and rescue activity across
                                the platform. Your oversight helps the community work better.
                            </p>
                        @elseif ($role === 'merchant')
                            <h2>Give surplus food a second chance.</h2>
                            <p>
                                Share food that is still good to eat and help make it
                                available to people in your community.
                            </p>
                        @else
                            <h2>Good food deserves a second chance.</h2>
                            <p>
                                Find surplus food shared by local merchants, claim what
                                you need, and help reduce food waste.
                            </p>
                        @endif
                    </div>

                    <div class="fr-banner-art">
                        @if ($role === 'admin')
                            🛡️
                        @elseif ($role === 'merchant')
                            🥗
                        @else
                            🥬
                        @endif
                    </div>
                </section>

                <!-- STATISTICS -->
                <section>
                    <h2 class="fr-section-heading">
                        @if ($role === 'admin')
                            Platform Overview
                        @elseif ($role === 'merchant')
                            Your Store Overview
                        @else
                            Your Overview
                        @endif
                    </h2>

                    <div class="fr-stat-grid">

                        <div class="fr-stat">
                            <div class="fr-stat-top">
                                <div class="fr-stat-label">
                                    @if ($role === 'admin')
                                        Total Food Listings
                                    @elseif ($role === 'merchant')
                                        Your Food Listings
                                    @else
                                        Available Food
                                    @endif
                                </div>
                                <div class="fr-stat-icon">♧</div>
                            </div>

                            <div class="fr-stat-value">—</div>

                            <div class="fr-stat-note">
                                @if ($role === 'admin')
                                    Platform listings
                                @elseif ($role === 'merchant')
                                    Listings you have shared
                                @else
                                    Food available to claim
                                @endif
                            </div>
                        </div>

                        <div class="fr-stat">
                            <div class="fr-stat-top">
                                <div class="fr-stat-label">
                                    @if ($role === 'admin')
                                        Total Claims
                                    @elseif ($role === 'merchant')
                                        Incoming Claims
                                    @else
                                        My Claims
                                    @endif
                                </div>
                                <div class="fr-stat-icon">⇄</div>
                            </div>

                            <div class="fr-stat-value">—</div>

                            <div class="fr-stat-note">
                                @if ($role === 'admin')
                                    Claims across the platform
                                @elseif ($role === 'merchant')
                                    Claims on your food listings
                                @else
                                    Your claim activity
                                @endif
                            </div>
                        </div>

                        <div class="fr-stat">
                            <div class="fr-stat-top">
                                <div class="fr-stat-label">
                                    @if ($role === 'admin')
                                        Food Rescued
                                    @elseif ($role === 'merchant')
                                        Food Donated
                                    @else
                                        Food Rescued
                                    @endif
                                </div>
                                <div class="fr-stat-icon">♡</div>
                            </div>

                            <div class="fr-stat-value">—</div>

                            <div class="fr-stat-note">
                                @if ($role === 'admin')
                                    Community impact
                                @elseif ($role === 'merchant')
                                    Your contribution
                                @else
                                    Your community impact
                                @endif
                            </div>
                        </div>

                    </div>
                </section>

                <!-- BOTTOM CONTENT -->
                <div class="fr-bottom-grid">

                    <section class="fr-panel">
                        <div class="fr-panel-heading">
                            <h3>
                                @if ($role === 'admin')
                                    Platform Activity
                                @elseif ($role === 'merchant')
                                    Listing & Claim Activity
                                @else
                                    Recent Activity
                                @endif
                            </h3>
                            <span class="fr-panel-muted">Updates</span>
                        </div>

                        <div class="fr-empty">
                            <div class="fr-empty-icon">⌁</div>
                            <div class="fr-empty-title">Nothing to show yet</div>
                            <div class="fr-empty-text">
                                @if ($role === 'admin')
                                    Platform updates will appear here as activity is recorded.
                                @elseif ($role === 'merchant')
                                    Updates about your listings and incoming claims will appear here.
                                @else
                                    Your claims and food rescue activity will appear here.
                                @endif
                            </div>
                        </div>
                    </section>

                    <section class="fr-panel">
                        <div class="fr-panel-heading">
                            <h3>
                                @if ($role === 'admin')
                                    Community Impact
                                @elseif ($role === 'merchant')
                                    Your Contribution
                                @else
                                    Your Impact
                                @endif
                            </h3>
                            <span class="fr-panel-muted">Community</span>
                        </div>

                        <div class="fr-empty">
                            <div class="fr-empty-icon">🌱</div>
                            <div class="fr-empty-title">Every rescue matters</div>
                            <div class="fr-empty-text">
                                @if ($role === 'admin')
                                    Track the platform's progress in reducing food waste.
                                @elseif ($role === 'merchant')
                                    Your shared surplus food can help someone in your community.
                                @else
                                    Help reduce food waste and make surplus food more accessible.
                                @endif
                            </div>
                        </div>

                        <div class="fr-impact">
                            <div class="fr-impact-title">Our mission</div>
                            <div class="fr-impact-text">
                                Bringing good food to people, instead of letting it go to waste.
                            </div>
                        </div>
                    </section>

                </div>

                <footer class="fr-footer">
                    FoodRescue &copy; {{ date('Y') }} — Food worth saving.
                </footer>

            </div>
        </main>
    </div>
</body>
</html>