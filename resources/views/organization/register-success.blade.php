
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Submitted | AmanahFund</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 flex items-center justify-center px-5">

    <div class="max-w-lg w-full bg-white border border-slate-200 rounded-2xl shadow-sm p-8 text-center">

        <div class="mx-auto mb-5 w-16 h-16 rounded-full bg-green-100 flex items-center justify-center text-3xl">
            ✓
        </div>

        <h1 class="text-2xl font-bold text-slate-900">
            {{ session('application_resubmitted') ? 'Application Resubmitted!' : 'Application Submitted!' }}
        </h1>

        <p class="text-slate-500 mt-3">
            Thank you for choosing AmanahFund. Your organisation application
            has been successfully received.
        </p>

        <div class="mt-6 rounded-xl bg-slate-50 border border-slate-200 p-5 text-left">

            <p class="text-xs text-slate-500">Application Reference</p>

            <p class="text-lg font-bold text-slate-900 mt-1">
                #{{ session('application_reference') }}
            </p>

            <p class="text-xs text-slate-500 mt-4">Registered Email</p>

            <p class="font-medium text-slate-800 mt-1">
                {{ session('application_email') }}
            </p>

            <div class="mt-4">
                <span class="inline-block rounded-full bg-amber-100 text-amber-700 px-3 py-1 text-xs font-semibold">
                    Awaiting Admin Review
                </span>
            </div>

        </div>

        <div class="mt-6 rounded-xl bg-green-50 border border-green-100 p-4 text-left">

            <h2 class="font-semibold text-green-800">
                What happens next?
            </h2>

            <p class="text-sm text-green-800 mt-2">
                The AmanahFund Admin team will review your application
                and the submitted documents.
            </p>

            <p class="text-sm text-green-800 mt-3">
                Please allow approximately <strong>1–7 working days</strong>
                for the review process. The actual timeframe may vary
                depending on document completeness and verification requirements.
            </p>

            <p class="text-sm text-green-800 mt-3">
                You will receive an email notification when your application
                has been approved or rejected.
            </p>

        </div>

        <p class="text-sm text-slate-500 mt-6">
            Once approved, you can sign in to the AmanahFund organisation
            mobile application using your registered email and password.
        </p>

        <a href="{{ route('donor.home') }}"
           class="inline-block mt-7 rounded-xl bg-teal-700 px-6 py-3 text-sm font-semibold text-white hover:bg-teal-800 transition">
            Return to Homepage
        </a>

    </div>

</body>
</html>
