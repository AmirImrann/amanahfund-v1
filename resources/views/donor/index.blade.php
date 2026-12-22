
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AmanahFund | Give with Purpose</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #16794b;
            --green-dark: #105c39;
            --green-light: #eaf5ee;
            --ink: #172b22;
            --muted: #718078;
            --border: #e8eee9;
            --background: #f8faf8;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--ink);
            background: white;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            width: min(1160px, calc(100% - 40px));
            margin: auto;
        }

        /* Navigation */

        .navbar {
            min-height: 76px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid var(--border);
            background: white;
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            font-family: 'Manrope', sans-serif;
            font-size: 23px;
            font-weight: 800;
            color: var(--green);
            letter-spacing: -1px;
            white-space: nowrap;
        }

        .brand span {
            color: var(--ink);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
            font-size: 14px;
            font-weight: 600;
        }

        .nav-links a:hover {
            color: var(--green);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 11px 19px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 700;
            transition: .2s;
            cursor: pointer;
            border: 0;
            text-align: center;
        }

        .btn-primary {
            color: white;
            background: var(--green);
        }

        .btn-primary:hover {
            background: var(--green-dark);
        }

        .btn-outline {
            border: 1px solid var(--border);
            background: white;
        }

        .btn-outline:hover {
            border-color: var(--green);
            color: var(--green);
        }

        /* Hero */

        .hero {
            background: var(--background);
            padding: 75px 0 70px;
        }

        .hero-content {
            max-width: 760px;
            margin: auto;
            text-align: center;
        }

        .eyebrow {
            display: inline-block;
            color: var(--green);
            background: var(--green-light);
            padding: 7px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .6px;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(34px, 5vw, 55px);
            line-height: 1.15;
            letter-spacing: -2px;
            margin-bottom: 18px;
        }

        .hero h1 span {
            color: var(--green);
        }

        .hero p {
            color: var(--muted);
            font-size: 16px;
            max-width: 580px;
            margin: 0 auto 28px;
        }

        .hero-actions {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* Statistics */

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            max-width: 780px;
            margin: 45px auto 0;
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 23px 10px;
        }

        .stat {
            text-align: center;
            border-right: 1px solid var(--border);
        }

        .stat:last-child {
            border: 0;
        }

        .stat strong {
            display: block;
            font-size: 25px;
            color: var(--green);
            font-weight: 800;
        }

        .stat span {
            font-size: 12px;
            color: var(--muted);
        }

        /* Organization section */

        .organizations {
            padding: 75px 0;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 20px;
            margin-bottom: 30px;
        }

        .section-heading h2 {
            font-family: 'Manrope', sans-serif;
            font-size: 30px;
            letter-spacing: -1px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
            margin-top: 5px;
        }

        .search-form {
            display: flex;
            gap: 9px;
            width: min(390px, 100%);
        }

        .search-form input {
            width: 100%;
            min-width: 0;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 12px 14px;
            outline: none;
            font: inherit;
            font-size: 14px;
        }

        .search-form input:focus {
            border-color: var(--green);
        }

        .org-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 23px;
        }

        .org-card {
            display: block;
            border: 1px solid var(--border);
            border-radius: 15px;
            overflow: hidden;
            background: white;
            transition: .2s;
            color: inherit;
            text-decoration: none;
            cursor: pointer;
        }

        .org-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(20, 60, 35, .08);
            border-color: #b8d9c3;
        }

        .org-card:focus-visible {
            outline: 3px solid var(--green);
            outline-offset: 4px;
        }

        .org-image {
            height: 175px;
            background: linear-gradient(135deg, #d9eee0, #edf6ee);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .org-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .org-placeholder {
            color: var(--green);
            font-family: 'Manrope', sans-serif;
            font-size: 38px;
            font-weight: 800;
        }

        .org-content {
            padding: 20px;
        }

        .org-type {
            display: inline-block;
            color: var(--green);
            background: var(--green-light);
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .org-content h3 {
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 8px;
            line-height: 1.4;
        }

        .org-description {
            color: var(--muted);
            font-size: 13px;
            min-height: 63px;
            margin-bottom: 16px;
        }

        .org-location {
            color: var(--muted);
            font-size: 12px;
            border-top: 1px solid var(--border);
            padding-top: 13px;
        }

        .org-card-action {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
            padding-top: 13px;
            border-top: 1px solid var(--border);
            color: var(--green);
            font-size: 13px;
            font-weight: 700;
        }

        .org-card-action span:last-child {
            font-size: 18px;
            transition: transform .2s;
        }

        .org-card:hover .org-card-action span:last-child {
            transform: translateX(4px);
        }

        .empty-state {
            grid-column: 1 / -1;
            padding: 55px 20px;
            border: 1px dashed #cbd9ce;
            border-radius: 15px;
            text-align: center;
        }

        .empty-state h3 {
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 14px;
        }

        .pagination {
            margin-top: 35px;
        }

        /* Footer */

        footer {
            background: #12271d;
            color: white;
            padding: 35px 0;
        }

        .footer-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        footer p {
            color: #b7c8bd;
            font-size: 12px;
        }

        /* Responsive */

        @media (max-width: 950px) {
            .nav-links {
                display: none;
            }

            .org-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .container {
                width: calc(100% - 30px);
            }

            .navbar {
                padding: 12px 0;
            }

            .nav-inner {
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
            }

            .nav-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .nav-actions .btn {
                padding: 9px 12px;
                font-size: 12px;
            }

            .hero {
                padding: 55px 0 45px;
            }

            .hero h1 {
                letter-spacing: -1.2px;
            }

            .hero p {
                font-size: 14px;
            }

            .stats {
                margin-top: 35px;
                padding: 18px 5px;
            }

            .stat strong {
                font-size: 20px;
            }

            .stat span {
                font-size: 10px;
            }

            .organizations {
                padding: 50px 0;
            }

            .section-heading {
                align-items: stretch;
                flex-direction: column;
            }

            .section-heading h2 {
                font-size: 25px;
            }

            .search-form {
                width: 100%;
            }

            .org-grid {
                grid-template-columns: 1fr;
                gap: 17px;
            }

            .org-image {
                height: 190px;
            }

            .org-description {
                min-height: auto;
            }

            .footer-inner {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="container nav-inner">

            <a href="{{ route('donor.home') }}" class="brand">
                Amanah<span>Fund.</span>
            </a>

            <div class="nav-links">
                <a href="{{ route('donor.home') }}">Home</a>
                <a href="#organizations">Organizations</a>
                <a href="#about">About Us</a>
            </div>

            <div class="nav-actions">

                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline">
                        Sign In
                    </a>

                    <a href="{{ route('organization.register') }}" class="btn btn-outline">
                        Register Organization
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-primary">
                        Get Started
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">
                        My Dashboard
                    </a>
                @endguest

            </div>

        </div>
    </nav>

    <!-- Hero -->
    <section class="hero" id="about">
        <div class="container">

            <div class="hero-content">

                <span class="eyebrow">GIVE WITH PURPOSE</span>

                <h1>
                    Every Contribution
                    Creates <span>Hope.</span>
                </h1>

                <p>
                    Support meaningful causes and make a difference
                    in communities through transparent and accessible
                    charitable giving.
                </p>

                <div class="hero-actions">

                    <a href="#organizations" class="btn btn-primary">
                        Explore Organizations
                    </a>

                    @guest
                        <a href="{{ route('register') }}" class="btn btn-outline">
                            Join as Donor
                        </a>

                        <a href="{{ route('organization.register') }}" class="btn btn-outline">
                            Register Organization
                        </a>
                    @endguest

                </div>

            </div>

            <div class="stats">

                <div class="stat">
                    <strong>{{ number_format($organizationCount) }}</strong>
                    <span>Active Organizations</span>
                </div>

                <div class="stat">
                    <strong>RM10</strong>
                    <span>Per Donation Slot</span>
                </div>

                <div class="stat">
                    <strong>100%</strong>
                    <span>Donation Transparency Goal</span>
                </div>

            </div>

        </div>
    </section>

    <!-- Organizations -->
    <section class="organizations" id="organizations">

        <div class="container">

            <div class="section-heading">

                <div>
                    <h2>Explore Organizations</h2>

                    <p>
                        Discover organizations and the causes they support.
                    </p>
                </div>

                <form action="{{ route('donor.home') }}"
                      method="GET"
                      class="search-form">

                    <input
                        type="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Search organizations..."
                        aria-label="Search organizations"
                    >

                    <button type="submit" class="btn btn-primary">
                        Search
                    </button>

                </form>

            </div>

            <div class="org-grid">

                @forelse ($organizations as $organization)

                    <a href="{{ route('donor.organizations.show', $organization) }}"
                       class="org-card"
                       aria-label="View {{ $organization->organization_name }}">

                        <div class="org-image">

                            @if ($organization->profile_image)
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::url($organization->profile_image) }}"
                                    alt="{{ $organization->organization_name }}"
                                >
                            @else
                                <span class="org-placeholder">
                                    {{ strtoupper(substr($organization->organization_name, 0, 1)) }}
                                </span>
                            @endif

                        </div>

                        <div class="org-content">

                            <span class="org-type">
                                {{ $organization->organization_type ?: 'Charitable Organization' }}
                            </span>

                            <h3>
                                {{ $organization->organization_name }}
                            </h3>

                            <p class="org-description">
                                {{ \Illuminate\Support\Str::limit(
                                    $organization->description ?: 'Supporting communities through meaningful charitable initiatives.',
                                    115
                                ) }}
                            </p>

                            @if ($organization->address)
                                <div class="org-location">
                                    {{ $organization->address }}
                                </div>
                            @else
                                <div class="org-location">
                                    Registered Organization
                                </div>
                            @endif

                            <div class="org-card-action">
                                <span>View Organization</span>
                                <span aria-hidden="true">→</span>
                            </div>

                        </div>

                    </a>

                @empty

                    <div class="empty-state">

                        <h3>No organizations found</h3>

                        <p>
                            @if ($search)
                                Try another search term.
                            @else
                                There are currently no active organizations available.
                            @endif
                        </p>

                    </div>

                @endforelse

            </div>

            <div class="pagination">
                {{ $organizations->links() }}
            </div>

        </div>

    </section>

    <!-- Footer -->
    <footer>
        <div class="container footer-inner">

            <a href="{{ route('donor.home') }}" class="brand" style="color:white;">
                Amanah<span style="color:#b7c8bd;">Fund.</span>
            </a>

            <p>
                © {{ date('Y') }} AmanahFund. All rights reserved.
            </p>

            <p>
                Giving with trust. Creating impact.
            </p>

        </div>
    </footer>

</body>
</html>
