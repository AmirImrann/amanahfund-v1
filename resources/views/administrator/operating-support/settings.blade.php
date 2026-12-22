
@extends('layouts.admin')

@section('content')

<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Operating Support Settings
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Configure the operating support methods available on the platform.
            </p>
        </div>

        <a href="{{ route('admin.operating-support.index') }}"
           class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50">
            ← Back to Dashboard
        </a>
    </div>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="p-4 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="p-4 rounded-lg bg-red-50 border border-red-200 text-red-700">
            <p class="font-semibold mb-2">
                Please correct the following errors:
            </p>

            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Settings Form --}}
    <form method="POST"
          action="{{ route('admin.operating-support.settings.update') }}"
          class="space-y-6">

        @csrf
        @method('PUT')

        {{-- Fixed Support --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">

                <div>
                    <h2 class="text-lg font-semibold text-gray-800">
                        Fixed Support
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Configure a fixed operating support amount for eligible donation checkouts.
                    </p>
                </div>

                <label class="inline-flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="fixed_support_enabled" value="0">

                    <input
                        type="checkbox"
                        name="fixed_support_enabled"
                        value="1"
                        {{ old('fixed_support_enabled', $settings?->fixed_support_enabled ?? false) ? 'checked' : '' }}
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                    >

                    <span class="text-sm font-medium text-gray-700">
                        Enable Fixed Support
                    </span>
                </label>

            </div>

            <div class="mt-5 max-w-md">
                <label for="fixed_support_amount"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Fixed Support Amount (RM)
                </label>

                <input
                    type="number"
                    name="fixed_support_amount"
                    id="fixed_support_amount"
                    step="0.01"
                    min="0"
                    max="99999999.99"
                    value="{{ old('fixed_support_amount', $settings?->fixed_support_amount ?? '0.00') }}"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                    required
                >

                <p class="text-xs text-gray-400 mt-2">
                    Example: RM0.50 per eligible checkout.
                </p>
            </div>

        </div>

        {{-- Percentage Support --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">

                <div>
                    <h2 class="text-lg font-semibold text-gray-800">
                        Percentage-Based Support
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Configure a percentage-based support amount calculated from an eligible donation checkout.
                    </p>
                </div>

                <label class="inline-flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="percentage_support_enabled" value="0">

                    <input
                        type="checkbox"
                        name="percentage_support_enabled"
                        value="1"
                        {{ old('percentage_support_enabled', $settings?->percentage_support_enabled ?? false) ? 'checked' : '' }}
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                    >

                    <span class="text-sm font-medium text-gray-700">
                        Enable Percentage Support
                    </span>
                </label>

            </div>

            <div class="mt-5 max-w-md">
                <label for="percentage_support_rate"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Support Rate (%)
                </label>

                <div class="relative">
                    <input
                        type="number"
                        name="percentage_support_rate"
                        id="percentage_support_rate"
                        step="0.01"
                        min="0"
                        max="100"
                        value="{{ old('percentage_support_rate', $settings?->percentage_support_rate ?? '0.00') }}"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                        required
                    >
                </div>

                <p class="text-xs text-gray-400 mt-2">
                    Example: 2.00 means 2% of the eligible donation amount.
                </p>
            </div>

        </div>

        {{-- Voluntary Direct Support --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">

                <div>
                    <h2 class="text-lg font-semibold text-gray-800">
                        Voluntary Direct Support
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Allow donors to voluntarily contribute an amount of their choice directly to platform operating support.
                    </p>
                </div>

                <label class="inline-flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="direct_support_enabled" value="0">

                    <input
                        type="checkbox"
                        name="direct_support_enabled"
                        value="1"
                        {{ old('direct_support_enabled', $settings?->direct_support_enabled ?? true) ? 'checked' : '' }}
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                    >

                    <span class="text-sm font-medium text-gray-700">
                        Enable Direct Support
                    </span>
                </label>

            </div>

            <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-600">
                    Donors can choose whether to contribute and determine their own support amount.
                    This contribution must be displayed separately from the organisation's donation.
                </p>
            </div>

        </div>

        {{-- Important Information --}}
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-5">

            <h3 class="font-semibold text-amber-800">
                Important Configuration Notes
            </h3>

            <ul class="mt-3 space-y-2 text-sm text-amber-800 list-disc list-inside">
                <li>Fixed and percentage-based support are alternative checkout calculation methods.</li>
                <li>Voluntary direct support is a separate optional contribution.</li>
                <li>Support charges must be clearly disclosed to donors before payment.</li>
                <li>Operating support must remain separate from organisation Tabung donations.</li>
                <li>Saving these settings does not automatically charge donors or process payments.</li>
            </ul>

        </div>

        {{-- Save Button --}}
        <div class="flex justify-end">
            <button
                type="submit"
                class="px-6 py-3 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
            >
                Save Support Settings
            </button>
        </div>

    </form>

</div>

@endsection
