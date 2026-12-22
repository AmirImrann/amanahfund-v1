
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $organization->organization_name }} | AmanahFund</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f7f9f8;
            color: #172b27;
        }

        a { text-decoration: none; color: inherit; }

        .navbar {
            height: 76px;
            background: #fff;
            border-bottom: 1px solid #e8eeeb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 7%;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            color: #087f68;
        }

        .nav-link {
            color: #52635e;
            font-weight: 600;
            font-size: 14px;
        }

        .container {
            max-width: 1120px;
            margin: 35px auto 70px;
            padding: 0 22px;
        }

        .back-link {
            display: inline-block;
            color: #087f68;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .profile-card {
            background: #fff;
            border: 1px solid #e8eeeb;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(20, 50, 40, .04);
        }

        .cover {
            height: 260px;
            background: linear-gradient(120deg, #0b806b, #145b50);
            background-size: cover;
            background-position: center;
        }

        .profile-content {
            padding: 0 38px 35px;
        }

        .profile-row {
            display: flex;
            align-items: flex-end;
            gap: 22px;
            margin-top: -55px;
            position: relative;
        }

        .profile-image {
            width: 118px;
            height: 118px;
            border-radius: 22px;
            border: 5px solid #fff;
            object-fit: cover;
            background: #e2f1ed;
            flex-shrink: 0;
        }

        .profile-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            color: #087f68;
            font-size: 42px;
            font-weight: 800;
        }

        .org-heading {
            padding-bottom: 8px;
        }

        .org-heading h1 {
            font-size: 29px;
            font-weight: 800;
            line-height: 1.25;
        }

        .org-type {
            color: #71817c;
            font-size: 14px;
            margin-top: 7px;
        }

        .status {
            display: inline-block;
            background: #e7f7ef;
            color: #16804c;
            border-radius: 30px;
            padding: 7px 13px;
            font-size: 12px;
            font-weight: 700;
            margin-top: 12px;
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 24px;
            margin-top: 35px;
        }

        .panel {
            background: #fff;
            border: 1px solid #e8eeeb;
            border-radius: 18px;
            padding: 27px;
            margin-bottom: 22px;
        }

        .panel h2 {
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 16px;
        }

        .description {
            color: #66756f;
            line-height: 1.8;
            font-size: 14px;
            white-space: pre-line;
        }

        .info-item {
            padding: 14px 0;
            border-bottom: 1px solid #edf1ef;
        }

        .info-item:last-child { border-bottom: 0; }

        .info-label {
            color: #8a9792;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .info-value {
            color: #263b35;
            font-size: 14px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 18px;
        }

        .stat-box {
            background: #f1f8f5;
            border-radius: 13px;
            padding: 17px;
        }

        .stat-label {
            color: #72817b;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .stat-value {
            color: #087f68;
            font-size: 20px;
            font-weight: 800;
        }

        .section-heading {
            margin: 38px 0 18px;
        }

        .section-heading h2 {
            font-size: 23px;
            font-weight: 800;
        }

        .section-heading p {
            color: #77857f;
            font-size: 14px;
            margin-top: 6px;
        }

        .request-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .request-card {
            background: #fff;
            border: 1px solid #e8eeeb;
            border-radius: 16px;
            padding: 23px;
        }

        .approved {
            display: inline-block;
            color: #16804c;
            background: #e7f7ef;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
        }

        .request-card h3 {
            font-size: 17px;
            margin: 14px 0 9px;
        }

        .request-description {
            color: #718079;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 17px;
        }

        .request-amount {
            color: #087f68;
            font-size: 19px;
            font-weight: 800;
        }

        .empty {
            background: #fff;
            border: 1px dashed #cbd8d2;
            border-radius: 16px;
            padding: 35px 20px;
            text-align: center;
            color: #788780;
            font-size: 14px;
            line-height: 1.7;
        }

        footer {
            text-align: center;
            color: #89958f;
            font-size: 12px;
            padding: 25px;
        }

        @media (max-width: 760px) {
            .navbar { height: 66px; padding: 0 20px; }
            .container { margin-top: 23px; padding: 0 15px; }
            .cover { height: 180px; }
            .profile-content { padding: 0 20px 25px; }
            .profile-row { align-items: flex-start; gap: 13px; }
            .profile-image { width: 86px; height: 86px; border-radius: 17px; }
            .org-heading { padding-top: 58px; margin-left: -99px; }
            .org-heading h1 { font-size: 22px; }
            .details-grid { grid-template-columns: 1fr; gap: 0; margin-top: 25px; }
            .panel { padding: 21px; }
            .request-grid { grid-template-columns: 1fr; }
            .section-heading h2 { font-size: 21px; }
            .stat-value { font-size: 17px; }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <a href="{{ route('donor.home') }}" class="brand">AmanahFund</a>

        <a href="{{ route('donor.home') }}" class="nav-link">
            Back to Home
        </a>
    </nav>

    <main class="container">

        <a href="{{ route('donor.home') }}" class="back-link">
            ← Back to organisations
        </a>

        <section class="profile-card">

            <div class="cover"
                @if($organization->cover_image)
                    style="background-image: url('{{ \Illuminate\Support\Facades\Storage::url($organization->cover_image) }}');"
                @endif>
            </div>

            <div class="profile-content">

                <div class="profile-row">

                    @if($organization->profile_image)
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::url($organization->profile_image) }}"
                            alt="Organisation profile"
                            class="profile-image">
                    @else
                        <div class="profile-image profile-placeholder">
                            {{ strtoupper(substr($organization->organization_name, 0, 1)) }}
                        </div>
                    @endif

                    <div class="org-heading">
                        <h1>{{ $organization->organization_name }}</h1>

                        <p class="org-type">
                            {{ $organization->organization_type ?? 'Charitable Organisation' }}
                        </p>

                        <span class="status">Verified Active Organisation</span>
                    </div>

                </div>

                <div class="details-grid">

                    <div class="panel">
                        <h2>About the Organisation</h2>

                        <p class="description">
                            {{ $organization->description ?: 'This organisation has not added a description yet.' }}
                        </p>
                    </div>

                    <div class="panel">
                        <h2>Organisation Information</h2>

                        <div class="info-item">
                            <div class="info-label">Organisation Type</div>
                            <div class="info-value">
                                {{ $organization->organization_type ?? 'Not provided' }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Registration Number</div>
                            <div class="info-value">
                                {{ $organization->registration_no ?? 'Not provided' }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Contact Number</div>
                            <div class="info-value">
                                {{ $organization->contact_no ?? 'Not provided' }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Address</div>
                            <div class="info-value">
                                {{ $organization->address ?? 'Not provided' }}
                            </div>
                        </div>
                    </div>

                </div>

                <div class="panel">
                    <h2>Organisation Tabung</h2>

                    <p class="description">
                        Donations made to this organisation are recorded in its dedicated Tabung.
                    </p>

                    <div class="stats">

                        <div class="stat-box">
                            <div class="stat-label">Total Donations Received</div>
                            <div class="stat-value">
                                RM {{ number_format((float) ($organization->tabung?->total_donation ?? 0), 2) }}
                            </div>
                        </div>

                        <div class="stat-box">
                            <div class="stat-label">Available Balance</div>
                            <div class="stat-value">
                                RM {{ number_format((float) ($organization->tabung?->available_balance ?? 0), 2) }}
                            </div>
                        </div>

                    </div>
                </div>
                <div style="margin-top: 24px; text-align: center;">
        <a href="{{ route('donor.donate.create', $organization) }}"
            style="
            display: inline-block;
            background: #087f68;
            color: white;
            padding: 15px 32px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 15px;
             ">
            Donate Now →
         </a>
        </div>

            </div>
        </section>

        <div class="section-heading">
            <h2>Approved Fund Requests</h2>
            <p>Explore the funding needs approved for this organisation.</p>
        </div>

        @if($fundRequests->isNotEmpty())

            <div class="request-grid">

                @foreach($fundRequests as $request)

                    <article class="request-card">

                        <span class="approved">APPROVED</span>

                        <h3>{{ $request->title }}</h3>

                        <p class="request-description">
                            {{ $request->description ?: 'No additional description provided.' }}
                        </p>

                        <div class="request-amount">
                            RM {{ number_format((float) ($request->amount_approved ?? 0), 2) }}
                        </div>

                        <p class="info-label" style="margin-top: 6px;">
                            Approved funding amount
                        </p>

                    </article>

                @endforeach

            </div>

        @else

            <div class="empty">
                <strong>No approved fund requests yet.</strong>
                <br>
                This organisation has no approved funding requests available at the moment.
            </div>

        @endif

    </main>

    <footer>
        © {{ date('Y') }} AmanahFund. Supporting communities with transparency.
    </footer>

</body>
</html>
