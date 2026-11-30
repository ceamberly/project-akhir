<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incoming Claims - FoodRescue</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f7f2;
            color: #26352b;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 245px;
            background: #173c2b;
            color: white;
            padding: 28px 20px;
            flex-shrink: 0;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .brand span {
            color: #a6d77b;
        }

        .subtitle {
            color: #b7cdbd;
            font-size: 12px;
            margin-bottom: 35px;
        }

        .nav-title {
            font-size: 10px;
            letter-spacing: 1.5px;
            color: #94b2a0;
            margin: 25px 0 12px;
        }

        .nav a {
            display: block;
            text-decoration: none;
            color: #d6e5db;
            padding: 12px 14px;
            border-radius: 9px;
            margin-bottom: 6px;
            font-size: 14px;
            transition: .2s;
        }

        .nav a:hover,
        .nav a.active {
            background: #2c6045;
            color: white;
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
            margin-bottom: 30px;
        }

        .topbar small {
            color: #748278;
        }

        .topbar h1 {
            font-size: 28px;
            margin-top: 7px;
        }

        .user-pill {
            background: white;
            border: 1px solid #e2e8df;
            padding: 11px 16px;
            border-radius: 30px;
            font-size: 13px;
        }

        .intro {
            background: #e5f0df;
            border: 1px solid #d2e5c8;
            padding: 24px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .intro h2 {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .intro p {
            font-size: 14px;
            line-height: 1.7;
            color: #526556;
        }

        .stats {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat {
            background: white;
            padding: 20px;
            border: 1px solid #e6ebe3;
            border-radius: 13px;
            flex: 1;
        }

        .stat p {
            font-size: 12px;
            color: #78847a;
            margin-bottom: 10px;
        }

        .stat h3 {
            font-size: 27px;
        }

        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 25px 0 15px;
        }

        .section-head h2 {
            font-size: 19px;
        }

        .claim-card {
            background: white;
            border: 1px solid #e6ebe3;
            border-radius: 15px;
            padding: 22px;
            margin-bottom: 15px;
        }

        .claim-top {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            align-items: flex-start;
        }

        .food-name {
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .claimant {
            font-size: 13px;
            color: #758078;
        }

        .badge {
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .pending {
            background: #fff2d5;
            color: #946a17;
        }

        .approved {
            background: #e1f4e5;
            color: #23743b;
        }

        .rejected {
            background: #fde4e2;
            color: #b3453c;
        }

        .completed {
            background: #e4e9f7;
            color: #465f9a;
        }

        .claim-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 20px;
            padding: 16px;
            background: #f8faf7a;
            border-radius: 10px;
        }

        .info-label {
            font-size: 11px;
            color: #869087;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 13px;
            font-weight: 600;
            word-break: break-word;
        }

        .notes {
            margin-top: 15px;
            padding: 13px;
            background: #f7f8f5;
            border-radius: 9px;
            font-size: 13px;
            line-height: 1.6;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 18px;
        }

        .actions form {
            margin: 0;
        }

        .btn {
            border: none;
            padding: 11px 17px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .approve {
            background: #2d704b;
            color: white;
        }

        .approve:hover {
            background: #215c3a;
        }

        .reject {
            background: #fff;
            color: #c34840;
            border: 1px solid #edc6c2;
        }

        .reject:hover {
            background: #fff1ef;
        }

        .message {
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .success {
            background: #e2f3e5;
            color: #26713a;
        }

        .error {
            background: #fde9e7;
            color: #a33e36;
        }

        .empty {
            background: white;
            border: 1px dashed #cdd8cb;
            padding: 45px 20px;
            text-align: center;
            border-radius: 15px;
        }

        .empty h3 {
            margin-bottom: 8px;
        }

        .empty p {
            font-size: 13px;
            color: #78847b;
            line-height: 1.6;
        }

        .logout {
            margin-top: 30px;
            border-top: 1px solid #42604c;
            padding-top: 20px;
        }

        .logout button {
            background: transparent;
            border: none;
            color: #d6e5db;
            padding: 12px 14px;
            cursor: pointer;
            font-size: 14px;
        }

        @media (max-width: 800px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 20px;
            }

            .nav {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .nav a {
                margin: 0;
                padding: 10px;
                font-size: 12px;
            }

            .nav-title {
                margin-top: 20px;
            }

            .main {
                padding: 22px 16px;
            }

            .topbar h1 {
                font-size: 23px;
            }
        }

        @media (max-width: 480px) {
            .stats {
                flex-direction: column;
            }

            .claim-info {
                grid-template-columns: 1fr;
            }

            .claim-card {
                padding: 16px;
            }

            .actions {
                flex-direction: column;
            }

            .actions form,
            .actions button {
                width: 100%;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">
        <div class="brand">Food<span>Rescue</span></div>
        <div class="subtitle">Food sharing platform</div>

        <div class="nav-title">MENU</div>

        <nav class="nav">
            <a href="{{ route('dashboard') }}">Overview</a>
            <a href="{{ route('food-listings.index') }}">Food Listings</a>
            <a href="{{ route('my-claims.index') }}">My Claims</a>
            <a href="{{ route('incoming-claims.index') }}" class="active">Incoming Claims</a>
            <a href="#">Impact</a>
            <a href="{{ route('profile.edit') }}">Profile Settings</a>
        </nav>

        <div class="logout">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">↪ Logout</button>
            </form>
        </div>
    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <small>FOODRESCUE / DONOR CENTER</small>
                <h1>Incoming Claims</h1>
            </div>

            <div class="user-pill">
                {{ auth()->user()->name }}
            </div>
        </div>

        <div class="intro">
            <h2>Manage food requests from recipients</h2>
            <p>
                Review people requesting your food donations.
                Approve requests you can fulfill or reject requests
                if the food is no longer available.
            </p>
        </div>

        @if(session('success'))
            <div class="message success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="message error">
                {{ session('error') }}
            </div>
        @endif

        @php
            $pendingCount = $claims->where('status', 'pending')->count();
            $approvedCount = $claims->where('status', 'approved')->count();
            $rejectedCount = $claims->where('status', 'rejected')->count();
        @endphp

        <div class="stats">
            <div class="stat">
                <p>Waiting Approval</p>
                <h3>{{ $pendingCount }}</h3>
            </div>

            <div class="stat">
                <p>Approved</p>
                <h3>{{ $approvedCount }}</h3>
            </div>

            <div class="stat">
                <p>Rejected</p>
                <h3>{{ $rejectedCount }}</h3>
            </div>
        </div>

        <div class="section-head">
            <h2>Requests Received</h2>
        </div>

        @forelse($claims as $claim)

            @php
                $statusLabels = [
                    'pending' => 'Waiting Approval',
                    'approved' => 'Approved',
                    'rejected' => 'Rejected',
                    'completed' => 'Completed',
                ];

                $statusClass = $claim->status;
            @endphp

            <div class="claim-card">

                <div class="claim-top">
                    <div>
                        <div class="food-name">
                            {{ $claim->foodListing->name ?? 'Food unavailable' }}
                        </div>

                        <div class="claimant">
                            Requested by {{ $claim->user->name ?? 'Unknown user' }}
                        </div>
                    </div>

                    <span class="badge {{ $statusClass }}">
                        {{ $statusLabels[$claim->status] ?? ucfirst($claim->status) }}
                    </span>
                </div>

                <div class="claim-info">

                    <div>
                        <div class="info-label">Requested Quantity</div>
                        <div class="info-value">
                            {{ $claim->quantity }}
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Food Listing</div>
                        <div class="info-value">
                            {{ $claim->foodListing->name ?? '-' }}
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Pickup Location</div>
                        <div class="info-value">
                            {{ $claim->foodListing->pickup_location ?? '-' }}
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Request Date</div>
                        <div class="info-value">
                            {{ $claim->created_at->format('d M Y, H:i') }}
                        </div>
                    </div>

                </div>

                @if($claim->notes)
                    <div class="notes">
                        <strong>Recipient's Note:</strong><br>
                        {{ $claim->notes }}
                    </div>
                @endif

                @if($claim->status === 'pending')

                    <div class="actions">

                        <form method="POST"
                              action="{{ route('incoming-claims.approve', $claim->id) }}">
                            @csrf
                            @method('PATCH')

                            <button class="btn approve" type="submit">
                                ✓ Approve Claim
                            </button>
                        </form>

                        <form method="POST"
                              action="{{ route('incoming-claims.reject', $claim->id) }}">
                            @csrf
                            @method('PATCH')

                            <button class="btn reject" type="submit"
                                    onclick="return confirm('Reject this food claim?')">
                                ✕ Reject Claim
                            </button>
                        </form>

                    </div>

                @endif

            </div>

        @empty

            <div class="empty">
                <h3>No incoming claims yet</h3>
                <p>
                    When someone requests food from your listings,
                    their requests will appear here.
                </p>
            </div>

        @endforelse

    </main>

</div>

</body>
</html>