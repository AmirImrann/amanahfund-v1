
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Status | AmanahFund</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f8faf8;
            color: #172b22;
            font-family: 'DM Sans', sans-serif;
        }

        .container {
            width: min(760px, calc(100% - 32px));
            margin: 45px auto;
        }

        .brand {
            color: #16794b;
            font-size: 25px;
            font-weight: 800;
            text-decoration: none;
        }

        .card {
            background: white;
            border: 1px solid #e8eee9;
            border-radius: 16px;
            padding: 28px;
            margin-top: 25px;
        }

        h1 { font-size: 28px; margin-bottom: 8px; }
        h2 { font-size: 19px; margin-top: 0; }

        .muted { color: #718078; font-size: 14px; }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce5de;
            border-radius: 8px;
            font: inherit;
            margin-bottom: 17px;
            background: white;
        }

        input:focus, textarea:focus, select:focus {
            outline: 2px solid #b8dfc8;
            border-color: #16794b;
        }

        button, .button {
            display: inline-block;
            border: 0;
            border-radius: 9px;
            background: #16794b;
            color: white;
            padding: 13px 20px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }

        button:hover, .button:hover { background: #105c39; }

        .alert {
            padding: 14px;
            border-radius: 9px;
            margin: 18px 0;
            font-size: 14px;
        }

        .success {
            background: #eaf5ee;
            border: 1px solid #b9dec7;
            color: #105c39;
        }

        .error {
            background: #fff1f1;
            border: 1px solid #f2caca;
            color: #a52b2b;
        }

        .status {
            display: inline-block;
            border-radius: 30px;
            padding: 7px 13px;
            font-size: 12px;
            font-weight: 700;
        }

        .pending, .resubmitted {
            color: #946200;
            background: #fff4d6;
        }

        .approved {
            color: #166534;
            background: #dcfce7;
        }

        .rejected {
            color: #991b1b;
            background: #fee2e2;
        }

        .details {
            background: #f8faf8;
            border-radius: 10px;
            padding: 18px;
            margin: 18px 0;
            font-size: 14px;
        }

        .details p { margin: 8px 0; }

        .section-divider {
            border: 0;
            border-top: 1px solid #e8eee9;
            margin: 28px 0;
        }

        @media (max-width: 600px) {
            .card { padding: 20px; }
            h1 { font-size: 24px; }
        }
    </style>
</head>

<body>
<div class="container">

    <a href="{{ route('donor.home') }}" class="brand">AmanahFund.</a>

    <div class="card">
        <h1>Check Application Status</h1>
        <p class="muted">
            Enter your application reference and registered login details
            to view your organisation registration status.
        </p>

        @if (session('success'))
            <div class="alert success">
                {{ session('success') }}

                @if (session('application_reference'))
                    <br><br>
                    Application Reference: #{{ session('application_reference') }}
                @endif
            </div>
        @endif

        @if ($errors->any())
            <div class="alert error">
                <strong>Please check your information:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('organization.application-status.check') }}">
            @csrf

            <label for="application_id">Application Reference Number</label>
            <input id="application_id"
                   type="number"
                   name="application_id"
                   value="{{ old('application_id', session('application_reference')) }}"
                   min="1"
                   required>

            <label for="email">Registered Email Address</label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email', session('application_email')) }}"
                   required>

            <label for="password">Application Password</label>
            <input id="password"
                   type="password"
                   name="password"
                   required>

            <button type="submit">Check Application</button>
        </form>

        @isset($application)

            <hr class="section-divider">

            <h2>Application Information</h2>

            <div class="details">
                <p><strong>Reference:</strong> #{{ $application->application_id }}</p>
                <p><strong>Organisation:</strong> {{ $application->organization_name }}</p>
                <p><strong>Applicant:</strong> {{ $application->applicant_name }}</p>
                <p><strong>Submitted:</strong> {{ $application->submitted_at?->format('d M Y, h:i A') ?? '-' }}</p>
                <p>
                    <strong>Status:</strong>
                    <span class="status {{ strtolower($application->status) }}">
                        {{ $application->status }}
                    </span>
                </p>
            </div>

            @if ($application->status === 'Pending' || $application->status === 'Resubmitted')
                <div class="alert success">
                    Your application is currently awaiting Admin review.
                    Please check again later.
                </div>
            @elseif ($application->status === 'Approved')
                <div class="alert success">
                    Congratulations! Your organisation application has been approved.
                    You can now use your registered email and password to sign in
                    through the AmanahFund organisation mobile app.
                </div>
            @elseif ($application->status === 'Rejected')
                <div class="alert error">
                    <strong>Application Rejected</strong>
                    <p>Please review the Admin's feedback and correct the relevant information.</p>
                    <p>
                        <strong>Reason:</strong><br>
                        {{ $application->rejection_reason ?: 'No rejection reason was provided.' }}
                    </p>
                </div>

                <h2>Revise and Resubmit Application</h2>
                <p class="muted">
                    Update your information below. You only need to upload
                    a new document if you want to replace the existing one.
                </p>

                <form method="POST"
                      action="{{ route('organization.application-resubmit') }}"
                      enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="application_id"
                           value="{{ $application->application_id }}">

                    <input type="hidden" name="email"
                           value="{{ $application->email }}">

                    <label for="current_password">Current Application Password *</label>
                    <input id="current_password" type="password"
                           name="current_password" required>

                    <label for="applicant_name">Applicant Name *</label>
                    <input id="applicant_name" name="applicant_name"
                           value="{{ $application->applicant_name }}" required>

                    <label for="organization_name">Organisation Name *</label>
                    <input id="organization_name" name="organization_name"
                           value="{{ $application->organization_name }}" required>

                    <label for="registration_no">Registration Number *</label>
                    <input id="registration_no" name="registration_no"
                           value="{{ $application->registration_no }}" required>

                    <label for="organization_type">Organisation Type *</label>
                    <select id="organization_type" name="organization_type" required>
                        @foreach ([
                            'Non-Governmental Organisation (NGO)',
                            'Registered Society',
                            'Foundation / Yayasan',
                            'Charitable Organisation',
                            'Community Organisation',
                            'Religious Organisation',
                            'Educational Institution',
                            'Other'
                        ] as $type)
                            <option value="{{ $type }}"
                                @selected($application->organization_type === $type)>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>

                    <label for="contact_no">Contact Number *</label>
                    <input id="contact_no" name="contact_no"
                           value="{{ $application->contact_no }}" required>

                    <label for="address">Registered Address *</label>
                    <textarea id="address" name="address" rows="3" required>{{ $application->address }}</textarea>

                    <label for="description">Organisation Description</label>
                    <textarea id="description" name="description" rows="4">{{ $application->description }}</textarea>

                    <label for="registration_document">Replace Registration Certificate (Optional)</label>
                    <input id="registration_document" type="file"
                           name="registration_document"
                           accept=".pdf,.jpg,.jpeg,.png">

                    <label for="supporting_document">Replace Supporting Document (Optional)</label>
                    <input id="supporting_document" type="file"
                           name="supporting_document"
                           accept=".pdf,.jpg,.jpeg,.png">

                    <hr class="section-divider">

                    <h2>Update Password (Optional)</h2>
                    <p class="muted">
                        Leave these fields empty to keep your current password.
                    </p>

                    <label for="new_password">New Password</label>
                    <input id="new_password" type="password"
                           name="new_password" minlength="8">

                    <label for="new_password_confirmation">Confirm New Password</label>
                    <input id="new_password_confirmation" type="password"
                           name="new_password_confirmation" minlength="8">

                    <button type="submit"
                            onclick="return confirm('Submit your revised application for Admin review?')">
                        Resubmit Application
                    </button>
                </form>
            @endif

        @endisset
    </div>
</div>
</body>
</html>
