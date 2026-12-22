
@extends('layouts.admin')

@section('content')

@php
    $canReview = in_array($fundRequest->approval_status, [
        'Pending',
        'Additional Documents Required',
    ], true);
@endphp

{{-- Page Header --}}
<div class="mb-6">
    <a href="{{ route('admin.fund-requests.index') }}"
       class="text-sm font-medium text-teal-700 hover:underline">
        ← Back to Fund Requests
    </a>

    <div class="mt-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Fund Request Details
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Request #{{ $fundRequest->fund_request_id }}
            </p>
        </div>

        @if ($fundRequest->approval_status === 'Approved')
            <span class="w-fit rounded-full bg-green-50 px-4 py-2 text-sm font-semibold text-green-700">
                Approved
            </span>
        @elseif ($fundRequest->approval_status === 'Rejected')
            <span class="w-fit rounded-full bg-red-50 px-4 py-2 text-sm font-semibold text-red-700">
                Rejected
            </span>
        @elseif ($fundRequest->approval_status === 'Additional Documents Required')
            <span class="w-fit rounded-full bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700">
                Additional Documents Required
            </span>
        @else
            <span class="w-fit rounded-full bg-orange-50 px-4 py-2 text-sm font-semibold text-orange-700">
                Pending Review
            </span>
        @endif
    </div>
</div>

{{-- Success Message --}}
@if (session('success'))
    <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
        {{ session('success') }}
    </div>
@endif

{{-- General Validation Errors --}}
@if ($errors->any())
    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
        <p class="font-semibold text-red-700">
            Please correct the following errors:
        </p>

        <ul class="mt-2 list-inside list-disc text-sm text-red-600">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

    {{-- Main Information --}}
    <div class="space-y-6 xl:col-span-2">

        {{-- Request Information --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-5 font-semibold text-slate-800">
                Request Information
            </h2>

            <div class="space-y-4">

                <div>
                    <p class="text-xs font-medium uppercase text-slate-400">
                        Request Title
                    </p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ $fundRequest->title }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase text-slate-400">
                        Description
                    </p>
                    <p class="mt-1 whitespace-pre-line text-sm leading-6 text-slate-600">
                        {{ $fundRequest->description }}
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div>
                        <p class="text-xs font-medium uppercase text-slate-400">
                            Amount Requested
                        </p>
                        <p class="mt-1 text-xl font-bold text-teal-700">
                            RM {{ number_format((float) $fundRequest->amount_requested, 2) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase text-slate-400">
                            Amount Approved
                        </p>
                        <p class="mt-1 text-xl font-bold text-slate-900">
                            @if ($fundRequest->amount_approved !== null)
                                RM {{ number_format((float) $fundRequest->amount_approved, 2) }}
                            @else
                                -
                            @endif
                        </p>
                    </div>

                </div>

                <div class="grid grid-cols-1 gap-4 border-t border-slate-100 pt-4 sm:grid-cols-2">

                    <div>
                        <p class="text-xs font-medium uppercase text-slate-400">
                            Category ID
                        </p>
                        <p class="mt-1 text-sm text-slate-700">
                            {{ $fundRequest->category_id }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase text-slate-400">
                            Submission Date
                        </p>
                        <p class="mt-1 text-sm text-slate-700">
                            {{ $fundRequest->request_date?->format('d M Y, h:i A') ?? '-' }}
                        </p>
                    </div>

                </div>

            </div>
        </div>

        {{-- Organization Information --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <h2 class="mb-5 font-semibold text-slate-800">
                Organization Information
            </h2>

            @if ($fundRequest->organization)

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>
                        <p class="text-xs font-medium uppercase text-slate-400">
                            Organization Name
                        </p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ $fundRequest->organization->organization_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase text-slate-400">
                            Registration Number
                        </p>
                        <p class="mt-1 text-sm text-slate-700">
                            {{ $fundRequest->organization->registration_no ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase text-slate-400">
                            Contact Number
                        </p>
                        <p class="mt-1 text-sm text-slate-700">
                            {{ $fundRequest->organization->contact_no ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase text-slate-400">
                            Email
                        </p>
                        <p class="mt-1 text-sm text-slate-700">
                            {{ $fundRequest->organization->user?->email ?? '-' }}
                        </p>
                    </div>

                    <div class="sm:col-span-2">
                        <p class="text-xs font-medium uppercase text-slate-400">
                            Address
                        </p>
                        <p class="mt-1 text-sm text-slate-700">
                            {{ $fundRequest->organization->address ?? '-' }}
                        </p>
                    </div>

                </div>

            @else

                <p class="text-sm text-slate-500">
                    Organization information is unavailable for this request.
                </p>

            @endif

        </div>

        
        {{-- Invoice Documents --}}
        @php
            $initialInvoices = $fundRequest->invoices->filter(
                fn ($invoice) => ($invoice->submission_stage ?? 'Initial Submission') === 'Initial Submission'
            );

            $additionalInvoices = $fundRequest->invoices->filter(
                fn ($invoice) => ($invoice->submission_stage ?? 'Initial Submission') === 'Additional Submission'
            );
        @endphp

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <h2 class="mb-5 font-semibold text-slate-800">
                Invoice Documents
            </h2>

            {{-- INITIAL SUBMISSION --}}
            <div class="mb-6">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-700">
                        Initial Submission
                    </h3>

                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                        {{ $initialInvoices->count() }} file(s)
                    </span>
                </div>

                @forelse ($initialInvoices as $invoice)

                    <div class="flex items-center justify-between gap-3 border-b border-slate-100 py-3 last:border-0">

                        <div>
                            <p class="text-sm font-medium text-slate-800">
                                {{ $invoice->original_filename ?? 'Invoice document' }}
                            </p>

                            <p class="mt-1 text-xs text-slate-500">
                                Uploaded:
                                {{ $invoice->uploaded_at?->format('d M Y') ?? '-' }}
                            </p>
                        </div>

                        <a href="{{ asset('storage/' . $invoice->file_path) }}"
                        target="_blank"
                        class="whitespace-nowrap text-sm font-semibold text-teal-700 hover:underline">
                            View File
                        </a>

                    </div>

                @empty

                    <p class="text-sm text-slate-500">
                        No initial invoice documents uploaded.
                    </p>

                @endforelse
            </div>

            {{-- ADDITIONAL SUBMISSION --}}
            <div class="border-t border-slate-200 pt-5">

                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-700">
                        Additional Submission
                    </h3>

                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                        {{ $additionalInvoices->count() }} file(s)
                    </span>
                </div>

                @forelse ($additionalInvoices as $invoice)

                    <div class="flex items-center justify-between gap-3 border-b border-slate-100 py-3 last:border-0">

                        <div>
                            <p class="text-sm font-medium text-slate-800">
                                {{ $invoice->original_filename ?? 'Additional invoice document' }}
                            </p>

                            <p class="mt-1 text-xs text-slate-500">
                                Uploaded:
                                {{ $invoice->uploaded_at?->format('d M Y') ?? '-' }}
                            </p>
                        </div>

                        <a href="{{ asset('storage/' . $invoice->file_path) }}"
                        target="_blank"
                        class="whitespace-nowrap text-sm font-semibold text-teal-700 hover:underline">
                            View File
                        </a>

                    </div>

                @empty

                    <p class="text-sm text-slate-500">
                        No additional invoice documents uploaded yet.
                    </p>

                @endforelse

            </div>

        </div>


        
        {{-- Supporting Evidence --}}
        @php
            $initialEvidences = $fundRequest->evidences->filter(
                fn ($evidence) => ($evidence->submission_stage ?? 'Initial Submission') === 'Initial Submission'
            );

            $additionalEvidences = $fundRequest->evidences->filter(
                fn ($evidence) => ($evidence->submission_stage ?? 'Initial Submission') === 'Additional Submission'
            );
        @endphp

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <h2 class="mb-5 font-semibold text-slate-800">
                Supporting Evidence
            </h2>

            {{-- INITIAL SUBMISSION --}}
            <div class="mb-6">

                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-700">
                        Initial Submission
                    </h3>

                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                        {{ $initialEvidences->count() }} file(s)
                    </span>
                </div>

                @forelse ($initialEvidences as $evidence)

                    <div class="flex flex-col justify-between gap-3 border-b border-slate-100 py-3 last:border-0 sm:flex-row sm:items-center">

                        <div>
                            <p class="text-sm font-medium text-slate-800">
                                {{ $evidence->original_filename ?? 'Supporting evidence' }}
                            </p>

                            <p class="mt-1 text-xs text-slate-500">
                                {{ $evidence->description ?? 'No description provided' }}
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                Uploaded:
                                {{ $evidence->uploaded_at?->format('d M Y') ?? '-' }}
                            </p>
                        </div>

                        <a href="{{ asset('storage/' . $evidence->file_path) }}"
                        target="_blank"
                        class="whitespace-nowrap text-sm font-semibold text-teal-700 hover:underline">
                            View Evidence
                        </a>

                    </div>

                @empty

                    <p class="text-sm text-slate-500">
                        No initial supporting evidence uploaded.
                    </p>

                @endforelse

            </div>

            {{-- ADDITIONAL SUBMISSION --}}
            <div class="border-t border-slate-200 pt-5">

                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-700">
                        Additional Submission
                    </h3>

                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                        {{ $additionalEvidences->count() }} file(s)
                    </span>
                </div>

                @forelse ($additionalEvidences as $evidence)

                    <div class="flex flex-col justify-between gap-3 border-b border-slate-100 py-3 last:border-0 sm:flex-row sm:items-center">

                        <div>
                            <p class="text-sm font-medium text-slate-800">
                                {{ $evidence->original_filename ?? 'Additional supporting evidence' }}
                            </p>

                            <p class="mt-1 text-xs text-slate-500">
                                {{ $evidence->description ?? 'No description provided' }}
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                Uploaded:
                                {{ $evidence->uploaded_at?->format('d M Y') ?? '-' }}
                            </p>
                        </div>

                        <a href="{{ asset('storage/' . $evidence->file_path) }}"
                        target="_blank"
                        class="whitespace-nowrap text-sm font-semibold text-teal-700 hover:underline">
                            View Evidence
                        </a>

                    </div>

                @empty

                    <p class="text-sm text-slate-500">
                        No additional supporting evidence uploaded yet.
                    </p>

                @endforelse

            </div>

        </div>

        {{-- Admin Review Actions --}}
        @if ($canReview)

            {{-- Approve Form --}}
            <div class="rounded-2xl border border-green-200 bg-white p-6 shadow-sm">

                <h2 class="mb-2 font-semibold text-slate-800">
                    Approve Request
                </h2>

                <p class="mb-4 text-xs leading-5 text-slate-500">
                    Enter the amount approved. Approval will not deduct money from the Tabung.
                </p>

                <form method="POST"
                      action="{{ route('admin.fund-requests.approve', $fundRequest->fund_request_id) }}">

                    @csrf

                    <div class="mb-4">
                        <label for="amount_approved"
                               class="mb-2 block text-sm font-medium text-slate-700">
                            Amount Approved (RM)
                        </label>

                        <input
                            type="number"
                            name="amount_approved"
                            id="amount_approved"
                            min="0.01"
                            max="{{ $fundRequest->amount_requested }}"
                            step="0.01"
                            value="{{ old('amount_approved', $fundRequest->amount_requested) }}"
                            required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500"
                        >

                        @error('amount_approved')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-1 text-xs text-slate-400">
                            Maximum: RM {{ number_format((float) $fundRequest->amount_requested, 2) }}
                        </p>
                    </div>

                    <div class="mb-4">
                        <label for="approve_feedback"
                               class="mb-2 block text-sm font-medium text-slate-700">
                            Admin Feedback (Optional)
                        </label>

                        <textarea
                            name="admin_feedback"
                            id="approve_feedback"
                            rows="3"
                            maxlength="5000"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500"
                            placeholder="Additional comments for the organisation..."
                        >{{ old('admin_feedback') }}</textarea>
                    </div>

                    <button
                        type="submit"
                        onclick="return confirm('Are you sure you want to approve this fund request?');"
                        class="w-full rounded-lg bg-green-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-green-700"
                    >
                        Approve Request
                    </button>

                </form>

            </div>

            {{-- Request Additional Documents Form --}}
            <div class="rounded-2xl border border-blue-200 bg-white p-6 shadow-sm">

                <h2 class="mb-2 font-semibold text-slate-800">
                    Request Additional Documents
                </h2>

                <p class="mb-4 text-xs leading-5 text-slate-500">
                    Ask the organisation to provide missing documents or further information.
                </p>

                <form method="POST"
                      action="{{ route('admin.fund-requests.request-documents', $fundRequest->fund_request_id) }}">

                    @csrf

                    <div class="mb-4">
                        <label for="documents_feedback"
                               class="mb-2 block text-sm font-medium text-slate-700">
                            Required Documents / Instructions
                        </label>

                        <textarea
                            name="admin_feedback"
                            id="documents_feedback"
                            rows="4"
                            maxlength="5000"
                            required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500"
                            placeholder="Example: Please upload the latest supplier quotation and a detailed budget breakdown."
                        >{{ old('admin_feedback') }}</textarea>

                        @error('admin_feedback')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        onclick="return confirm('Send this additional document request to the organisation?');"
                        class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700"
                    >
                        Request Additional Documents
                    </button>

                </form>

            </div>

            {{-- Reject Form --}}
            <div class="rounded-2xl border border-red-200 bg-white p-6 shadow-sm">

                <h2 class="mb-2 font-semibold text-slate-800">
                    Reject Request
                </h2>

                <p class="mb-4 text-xs leading-5 text-slate-500">
                    Provide a clear reason explaining why the request cannot be approved.
                </p>

                <form method="POST"
                      action="{{ route('admin.fund-requests.reject', $fundRequest->fund_request_id) }}">

                    @csrf

                    <div class="mb-4">
                        <label for="rejection_reason"
                               class="mb-2 block text-sm font-medium text-slate-700">
                            Rejection Reason
                        </label>

                        <textarea
                            name="rejection_reason"
                            id="rejection_reason"
                            rows="4"
                            maxlength="5000"
                            required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-red-500 focus:outline-none focus:ring-1 focus:ring-red-500"
                            placeholder="Explain why this fund request is rejected..."
                        >{{ old('rejection_reason') }}</textarea>

                        @error('rejection_reason')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        onclick="return confirm('Are you sure you want to reject this fund request?');"
                        class="w-full rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700"
                    >
                        Reject Request
                    </button>

                </form>

            </div>

        @else

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                <h2 class="font-semibold text-slate-800">
                    Review Completed
                </h2>

                <p class="mt-2 text-sm leading-6 text-slate-600">
                    This request has already been approved or rejected. The review actions are no longer available.
                </p>

            </div>

        @endif

                
        {{-- Allocation Information --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <h2 class="mb-4 font-semibold text-slate-800">
                Fund Allocation
            </h2>

            @if ($fundRequest->allocation)

                <div class="rounded-xl border border-green-200 bg-green-50 p-4">

                    <p class="text-sm font-semibold text-green-700">
                        Allocation Completed
                    </p>

                    <p class="mt-3 text-xs text-slate-500">
                        Allocated Amount
                    </p>

                    <p class="mt-1 text-2xl font-bold text-green-700">
                        RM {{ number_format((float) $fundRequest->allocation->allocated_amount, 2) }}
                    </p>

                    <p class="mt-3 text-xs text-slate-500">
                        Allocation Date:
                        {{ $fundRequest->allocation->allocated_at?->format('d M Y, h:i A') ?? '-' }}
                    </p>

                    <p class="mt-2 text-xs text-green-700">
                        The Tabung balance has been deducted successfully.
                    </p>

                </div>

            @elseif ($fundRequest->approval_status === 'Approved')

                <div class="mb-4 rounded-xl border border-blue-200 bg-blue-50 p-4">

                    <p class="text-sm font-semibold text-blue-800">
                        Ready for Allocation
                    </p>

                    <p class="mt-2 text-sm text-blue-700">
                        This request has been approved and is ready for fund allocation.
                    </p>

                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div>
                            <p class="text-xs text-blue-600">
                                Approved Amount
                            </p>

                            <p class="mt-1 text-lg font-bold text-blue-900">
                                RM {{ number_format((float) $fundRequest->amount_approved, 2) }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-blue-600">
                                Available Tabung Balance
                            </p>

                            <p class="mt-1 text-lg font-bold text-blue-900">
                                @if ($tabung)
                                    RM {{ number_format((float) $tabung->available_balance, 2) }}
                                @else
                                    Tabung Not Found
                                @endif
                            </p>
                        </div>

                    </div>

                </div>

                @if ($tabung && (float) $tabung->available_balance >= (float) $fundRequest->amount_approved)

                    <form
                        method="POST"
                        action="{{ route('admin.fund-requests.allocate', $fundRequest->fund_request_id) }}"
                    >

                        @csrf

                        <button
                            type="submit"
                            onclick="return confirm('Allocate RM {{ number_format((float) $fundRequest->amount_approved, 2) }} from this organisation Tabung? This action will deduct the approved amount.');"
                            class="w-full rounded-lg bg-teal-600 px-4 py-3 text-sm font-semibold text-white hover:bg-teal-700"
                        >
                            Allocate Funds
                        </button>

                    </form>

                @elseif ($tabung)

                    <div class="rounded-lg border border-red-200 bg-red-50 p-4">
                        <p class="text-sm font-semibold text-red-700">
                            Insufficient Tabung Balance
                        </p>

                        <p class="mt-1 text-sm text-red-600">
                            The available balance is insufficient to allocate the approved amount.
                        </p>
                    </div>

                @else

                    <div class="rounded-lg border border-red-200 bg-red-50 p-4">
                        <p class="text-sm font-semibold text-red-700">
                            Tabung Not Found
                        </p>

                        <p class="mt-1 text-sm text-red-600">
                            No Tabung is linked to this organisation.
                        </p>
                    </div>

                @endif

            @else

                <p class="text-sm text-slate-500">
                    No fund allocation recorded yet. Allocation will become available after the request is approved.
                </p>

            @endif

        </div>


@endsection
