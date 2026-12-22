
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Donor Dashboard | AmanahFund</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f6f8f7;
            color: #18332b;
        }

        a { text-decoration: none; color: inherit; }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 245px;
            background: #fff;
            border-right: 1px solid #e7eeea;
            padding: 28px 19px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .brand {
            font-size: 24px;
            font-weight: 800;
            color: #087f68;
            padding: 0 12px;
            margin-bottom: 48px;
        }

        .brand span { color: #18332b; }

        .nav-label {
            color: #a0aaa5;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 0 13px;
            margin-bottom: 12px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            border-radius: 10px;
            color: #687871;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 5px;
            transition: .2s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #eaf5f0;
            color: #087f68;
        }

        .nav-icon {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #edf1ef;
            padding-top: 18px;
        }

        /* Main content */
        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            height: 76px;
            background: #fff;
            border-bottom: 1px solid #e7eeea;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 38px;
        }

        .topbar-title {
            font-size: 16px;
            font-weight: 700;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 14px;
            font-weight: 600;
        }

        .avatar {
            width: 37px;
            height: 37px;
            border-radius: 50%;
            background: #e3f3ec;
            color: #087f68;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .content {
            max-width: 1250px;
            padding: 38px;
            margin: auto;
        }

        .welcome {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .welcome h1 {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .welcome p {
            color: #7b8982;
            font-size: 14px;
        }

        .primary-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            background: #087f68;
            color: #fff;
            border-radius: 10px;
            padding: 13px 20px;
            font-size: 14px;
            font-weight: 700;
            transition: .2s;
        }

        .primary-btn:hover { background: #066b58; }

        /* Summary cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 19px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid #e7eeea;
            border-radius: 15px;
            padding: 23px;
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .stat-title {
            color: #7d8a83;
            font-size: 13px;
            font-weight: 600;
        }

        .stat-icon {
            width: 39px;
            height: 39px;
            background: #eaf5f0;
            color: #087f68;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .stat-number {
            font-size: 26px;
            font-weight: 800;
            color: #18332b;
        }

        .stat-note {
            color: #98a49e;
            font-size: 12px;
            margin-top: 6px;
        }

        /* Panels */
        .panel {
            background: #fff;
            border: 1px solid #e7eeea;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 24px;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 21px;
        }

        .panel-header h2 {
            font-size: 17px;
            font-weight: 800;
        }

        .panel-header a {
            color: #087f68;
            font-size: 13px;
            font-weight: 700;
        }

        /* Recent donations */
        .donation-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 17px 0;
            border-bottom: 1px solid #edf1ef;
        }

        .donation-row:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .donation-left {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .donation-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            background: #eaf5f0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #087f68;
            font-size: 19px;
            flex-shrink: 0;
        }

        .donation-name {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 5px;
            overflow-wrap: anywhere;
        }

        .donation-date {
            color: #94a099;
            font-size: 12px;
        }

        .donation-amount {
            text-align: right;
            font-size: 14px;
            font-weight: 800;
            white-space: nowrap;
        }

        .slot-count {
            color: #87958e;
            font-size: 12px;
            margin-top: 5px;
            font-weight: 400;
        }

        .empty-state {
            text-align: center;
            padding: 35px 15px;
            color: #87958e;
        }

        .empty-icon {
            font-size: 30px;
            margin-bottom: 12px;
        }

        .empty-state h3 {
            color: #344a41;
            font-size: 15px;
            margin-bottom: 7px;
        }

        .empty-state p {
            font-size: 13px;
            margin-bottom: 17px;
        }

        /* Quick actions */
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .action-card {
            border: 1px solid #e7eeea;
            border-radius: 12px;
            padding: 19px;
            transition: .2s;
        }

        .action-card:hover {
            border-color: #8ac7b2;
            background: #f8fcfa;
        }

        .action-card strong {
            display: block;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .action-card p {
            color: #87958e;
            font-size: 12px;
            line-height: 1.6;
        }

        .action-arrow {
            color: #087f68;
            font-size: 18px;
            margin-bottom: 10px;
        }

        /* Mobile */
        @media (max-width: 850px) {
            .sidebar {
                width: 205px;
                padding: 24px 13px;
            }

            .content { padding: 27px 22px; }
            .topbar { padding: 0 22px; }
        }

        @media (max-width: 650px) {
            .layout { display: block; }

            .sidebar {
                width: 100%;
                padding: 13px 15px;
                border-right: 0;
                border-bottom: 1px solid #e7eeea;
                display: block;
            }

            .brand {
                margin: 0 0 12px;
                padding: 0 5px;
                font-size: 21px;
            }

            .nav-label,
            .sidebar-bottom { display: none; }

            .sidebar nav {
                display: flex;
                gap: 6px;
                overflow-x: auto;
                padding-bottom: 3px;
            }

            .nav-link {
                white-space: nowrap;
                padding: 10px 12px;
                margin: 0;
                font-size: 12px;
            }

            .nav-icon { display: none; }

            .topbar {
                height: 58px;
                padding: 0 18px;
            }

            .content { padding: 25px 16px; }

            .welcome {
                align-items: flex-start;
                flex-direction: column;
            }

            .welcome h1 { font-size: 23px; }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .stat-card { padding: 18px; }
            .stat-top { margin-bottom: 12px; }
            .stat-number { font-size: 23px; }

            .panel { padding: 19px; }
            .actions-grid { grid-template-columns: 1fr; }

            .donation-row { align-items: flex-start; }
            .donation-amount { font-size: 13px; }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- Sidebar -->
    <aside class="sidebar">

        <a href="{{ route('donor.home') }}" class="brand">
            Amanah<span>Fund.</span>
        </a>

        <p class="nav-label">MENU</p>

        <nav>
            <a href="{{ route('dashboard') }}" class="nav-link active">
                <span class="nav-icon">⌂</span>
                Dashboard
            </a>

            <a href="#recent-donations" class="nav-link">
                <span class="nav-icon">▤</span>
                My Donations
            </a>

            <a href="#quick-actions" class="nav-link">
                <span class="nav-icon">◎</span>
                Track Donations
            </a>

            <a href="{{ route('donor.home') }}" class="nav-link">
                <span class="nav-icon">♡</span>
                Explore Organisations
            </a>
        </nav>

        <div class="sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link"
                    style="width:100%;border:0;background:transparent;text-align:left;cursor:pointer;">
                    ↪ &nbsp; Sign Out
                </button>
            </form>
        </div>

    </aside>

    <!-- Main -->
    <main class="main">

        <header class="topbar">
            <div class="topbar-title">Dashboard</div>

            <div class="user-info">
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <span>{{ auth()->user()->name }}</span>
            </div>
        </header>

        <div class="content">

            <!-- Welcome -->
            <section class="welcome">
                <div>
                    <h1>Welcome back, {{ auth()->user()->name }}!</h1>
                    <p>Here's an overview of your charitable contributions.</p>
                </div>

                <a href="{{ route('donor.home') }}#organizations" class="primary-btn">
                + Make a Donation
                </a>
            </section>

            <!-- Summary -->
            <section class="stats-grid">

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-title">Total Donated</span>
                        <div class="stat-icon">RM</div>
                    </div>

                    <div class="stat-number">
                        RM {{ number_format((float) $totalDonated, 2) }}
                    </div>

                    <p class="stat-note">From successful donations</p>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-title">Donation Slots</span>
                        <div class="stat-icon">▦</div>
                    </div>

                    <div class="stat-number">
                        {{ number_format((int) $totalSlots) }}
                    </div>

                    <p class="stat-note">RM10 per donation slot</p>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-title">Transactions</span>
                        <div class="stat-icon">↗</div>
                    </div>

                    <div class="stat-number">
                        {{ number_format((int) $totalTransactions) }}
                    </div>

                    <p class="stat-note">Successful transactions</p>
                </div>

            </section>

            <!-- Recent donations -->
            <section class="panel" id="recent-donations">

                <div class="panel-header">
                    <h2>Recent Donations</h2>
                    <a href="#recent-donations">View all</a>
                </div>

                @forelse($recentDonations as $donation)

                    <div class="donation-row">

                        <div class="donation-left">

                            <div class="donation-icon">♡</div>

                            <div>
                                <div class="donation-name">
                                    {{ $donation->tabung?->organization?->organization_name
                                        ?? 'Organisation' }}
                                </div>

                                <div class="donation-date">
                                    {{ $donation->paid_at?->format('d M Y, h:i A') ?? 'Date unavailable' }}
                                    · {{ $donation->transaction_reference }}
                                </div>
                            </div>

                        </div>

                        <div class="donation-amount">
                            RM {{ number_format((float) $donation->total_amount, 2) }}

                            <div class="slot-count">
                                {{ $donation->slot_quantity }} slots
                            </div>
                        </div>

                    </div>

                @empty

                    <div class="empty-state">
                        <div class="empty-icon">♡</div>

                        <h3>No donations yet</h3>

                        <p>Your donation activity will appear here once you make your first successful donation.</p>

                        <a href="{{ route('donor.home') }}" class="primary-btn">
                            Explore Organisations
                        </a>
                    </div>

                @endforelse

            </section>

            <!-- Quick actions -->
            <section class="panel" id="quick-actions">

                <div class="panel-header">
                    <h2>Quick Access</h2>
                </div>

                <div class="actions-grid">

                    <a href="{{ route('donor.home') }}" class="action-card">
                        <div class="action-arrow">♡</div>
                        <strong>Explore Organisations</strong>
                        <p>Discover charitable organisations and support their causes.</p>
                    </a>

                    <a href="#recent-donations" class="action-card">
                        <div class="action-arrow">↗</div>
                        <strong>Donation History</strong>
                        <p>Review your recent donation transactions and contributions.</p>
                    </a>
                    <a href="{{ route('donor.my-donations') }}"class="action-card">
                        <div class="action-arrow">↗</div>
                        <strong>My Donations</strong>
                        <p>View and manage your donation history.</p>
                    </a>

                </div>

            </section>

        </div>

    </main>

</div>

</body>
</html>
