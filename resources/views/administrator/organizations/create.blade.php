
@extends('layouts.admin')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="mb-8">
        <a href="{{ route('admin.organizations.index') }}"
           class="text-sm text-teal-700 hover:underline">
            ← Back to Organizations
        </a>

        <h1 class="text-2xl font-bold text-slate-900 mt-4">
            Register New Organization
        </h1>

        <p class="text-sm text-slate-500 mt-2">
            Create an organization account and its dedicated tabung.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700">
            <p class="font-semibold mb-2">Please correct the following errors:</p>
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.organizations.store') }}"
          class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">

        @csrf

        <div class="mb-8">
            <h2 class="text-lg font-semibold text-slate-800">
                Organization Information
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Enter the official organization details.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Organization Name *
                </label>
                <input type="text" name="organization_name"
                       value="{{ old('organization_name') }}"
                       required
                       class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500"
                       placeholder="Enter organization name">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Registration Number
                </label>
                <input type="text" name="registration_no"
                       value="{{ old('registration_no') }}"
                       class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500"
                       placeholder="e.g. Registration number">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Organization Type
                </label>
                <input type="text" name="organization_type"
                       value="{{ old('organization_type') }}"
                       class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500"
                       placeholder="e.g. Welfare, Education">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Contact Number
                </label>
                <input type="text" name="contact_no"
                       value="{{ old('contact_no') }}"
                       class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500"
                       placeholder="Enter contact number">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Email Address *
                </label>
                <input type="email" name="email"
                       value="{{ old('email') }}"
                       required
                       class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500"
                       placeholder="organization@example.com">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Address
                </label>
                <textarea name="address" rows="3"
                          class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500"
                          placeholder="Enter organization address">{{ old('address') }}</textarea>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Description
                </label>
                <textarea name="description" rows="3"
                          class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500"
                          placeholder="Briefly describe the organization">{{ old('description') }}</textarea>
            </div>

        </div>

        <div class="border-t border-slate-200 my-8"></div>

        <div class="mb-5">
            <h2 class="text-lg font-semibold text-slate-800">
                Organization Login Credentials
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                These credentials will be used by the organization to access its mobile application.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Password *
                </label>
                <input type="password" name="password" required
                       autocomplete="new-password"
                       class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500"
                       placeholder="Minimum 8 characters">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Confirm Password *
                </label>
                <input type="password" name="password_confirmation" required
                       autocomplete="new-password"
                       class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500"
                       placeholder="Re-enter password">
            </div>

        </div>

        <div class="mt-8 p-4 rounded-xl bg-teal-50 border border-teal-100">
            <p class="text-sm font-semibold text-teal-800">
                Automatic Tabung Creation
            </p>
            <p class="text-sm text-teal-700 mt-1">
                A dedicated tabung with an initial balance of RM0.00
                will be created automatically after successful registration.
            </p>
        </div>

        <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-8">
            <a href="{{ route('admin.organizations.index') }}"
               class="px-5 py-3 text-center rounded-lg border border-slate-300
                      text-slate-700 hover:bg-slate-50">
                Cancel
            </a>

            <button type="submit"
                    class="px-5 py-3 rounded-lg bg-teal-600 text-white
                           font-semibold hover:bg-teal-700">
                Register Organization
            </button>
        </div>

    </form>
</div>

@endsection
