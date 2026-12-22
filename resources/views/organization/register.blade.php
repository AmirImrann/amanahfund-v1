
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organization Registration | AmanahFund</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">

    <header class="bg-white border-b border-slate-200">
        <div class="max-w-5xl mx-auto px-6 py-5 flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-teal-700">
                AmanahFund
            </a>
            <a href="/" class="text-sm text-slate-600 hover:text-teal-700">
                Back to Home
            </a>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-5 py-10">
        <div class="mb-8">
            <p class="text-sm font-semibold text-teal-700 mb-2">
                ORGANIZATION REGISTRATION
            </p>
            <h1 class="text-3xl font-bold text-slate-900">
                Register Your Organization
            </h1>
            <p class="text-slate-500 mt-3">
                Submit your organization details for verification and approval
                before accessing AmanahFund's organization services.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-semibold mb-2">Please check the following:</p>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ route('organization.register.store') }}"
              enctype="multipart/form-data"
              class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 md:p-8 space-y-8">

            @csrf

            <section>
                <h2 class="text-lg font-bold text-slate-900 mb-1">
                    1. Applicant Information
                </h2>
                <p class="text-sm text-slate-500 mb-5">
                    Provide the contact person's details.
                </p>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Applicant / Contact Person Name *
                        </label>
                        <input type="text" name="applicant_name"
                               value="{{ old('applicant_name') }}"
                               required maxlength="255"
                               class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Email Address *
                        </label>
                        <input type="email" name="email"
                               value="{{ old('email') }}"
                               required maxlength="255"
                               class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                        <p class="text-xs text-slate-500 mt-1">
                            This email will be used to log in to the mobile app after approval.
                        </p>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Password *
                            </label>
                            <input type="password" name="password"
                                   required minlength="8" autocomplete="new-password"
                                   class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                            <p class="text-xs text-slate-500 mt-1">Minimum 8 characters.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Confirm Password *
                            </label>
                            <input type="password" name="password_confirmation"
                                   required minlength="8" autocomplete="new-password"
                                   class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Contact Number *
                        </label>
                        <input type="text" name="contact_no"
                               value="{{ old('contact_no') }}"
                               required maxlength="30"
                               class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                    </div>
                </div>
            </section>

            <hr class="border-slate-200">

            <section>
                <h2 class="text-lg font-bold text-slate-900 mb-1">
                    2. Organization Information
                </h2>
                <p class="text-sm text-slate-500 mb-5">
                    Enter the official information of your organization.
                </p>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Organization Name *
                        </label>
                        <input type="text" name="organization_name"
                               value="{{ old('organization_name') }}"
                               required maxlength="255"
                               class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Registration Number *
                        </label>
                        <input type="text" name="registration_no"
                               value="{{ old('registration_no') }}"
                               required maxlength="255"
                               class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Organization Type *
                        </label>
                        <select name="organization_type" required
                                class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                            <option value="">Select organization type</option>
                            @foreach ([
                                'Non-Governmental Organization (NGO)',
                                'Charitable Organization',
                                'Foundation',
                                'Community Organization',
                                'Religious Organization',
                                'Educational Institution',
                                'Other'
                            ] as $type)
                                <option value="{{ $type }}" @selected(old('organization_type') === $type)>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Registered Address *
                        </label>
                        <textarea name="address" rows="3" required maxlength="5000"
                                  class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">{{ old('address') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Organization Description
                        </label>
                        <textarea name="description" rows="4" maxlength="5000"
                                  placeholder="Briefly describe your organization and its activities."
                                  class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">{{ old('description') }}</textarea>
                    </div>
                </div>
            </section>

            <hr class="border-slate-200">

            <section>
                <h2 class="text-lg font-bold text-slate-900 mb-1">
                    3. Supporting Documents
                </h2>
                <p class="text-sm text-slate-500 mb-5">
                    Upload clear and valid documents for Admin verification.
                </p>

                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Organization Registration Certificate *
                        </label>
                        <input type="file" name="registration_document"
                               accept=".pdf,.jpg,.jpeg,.png" required
                               class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-teal-50 file:px-4 file:py-2 file:font-semibold file:text-teal-700 hover:file:bg-teal-100">
                        <p class="text-xs text-slate-500 mt-2">
                            PDF, JPG or PNG. Maximum 10 MB.
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Supporting Document (Optional)
                        </label>
                        <input type="file" name="supporting_document"
                               accept=".pdf,.jpg,.jpeg,.png"
                               class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-teal-50 file:px-4 file:py-2 file:font-semibold file:text-teal-700 hover:file:bg-teal-100">
                        <p class="text-xs text-slate-500 mt-2">
                            Additional documents relevant to your organization. Maximum 10 MB.
                        </p>
                    </div>
                </div>
            </section>

            <hr class="border-slate-200">

            <section>
                <label class="flex items-start gap-3 text-sm text-slate-600">
                    <input type="checkbox" name="terms" value="1"
                           required @checked(old('terms'))
                           class="mt-1 rounded border-slate-300 text-teal-600 focus:ring-teal-600">
                    <span>
                        I confirm that the information and documents provided are
                        accurate and belong to the organization submitting this
                        application. I understand that submission does not guarantee
                        approval and that the application is subject to Admin verification.
                    </span>
                </label>
            </section>

            <button type="submit"
                    class="w-full rounded-xl bg-teal-700 px-6 py-3.5 text-sm font-semibold text-white hover:bg-teal-800 transition">
                Submit Registration Application
            </button>

            <p class="text-center text-xs text-slate-500">
                Your application will be reviewed by the AmanahFund Admin team.
            </p>
        </form>
    </main>
</body>
</html>
