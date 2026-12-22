
@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.organization-applications.index') }}"
       class="text-sm font-semibold text-teal-700 hover:underline">
        ← Back to Applications
    </a>

    <h1 class="text-2xl font-bold text-slate-900 mt-4">
        {{ $application->organization_name }}
    </h1>

    <p class="text-sm text-slate-500 mt-1">
        Application #{{ $application->application_id }}
    </p>
</div>

@if (session('success'))
    <div class="mb-6 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white border border-slate-200 rounded-xl p-6">
            <h2 class="font-semibold text-lg mb-5">Applicant Information</h2>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
                <div>
                    <dt class="text-slate-500">Applicant Name</dt>
                    <dd class="font-medium mt-1">{{ $application->applicant_name }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Email</dt>
                    <dd class="font-medium mt-1">{{ $application->email }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Organization Name</dt>
                    <dd class="font-medium mt-1">{{ $application->organization_name }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Registration Number</dt>
                    <dd class="font-medium mt-1">{{ $application->registration_no }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Organization Type</dt>
                    <dd class="font-medium mt-1">{{ $application->organization_type ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Contact Number</dt>
                    <dd class="font-medium mt-1">{{ $application->contact_no ?? '-' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-slate-500">Address</dt>
                    <dd class="font-medium mt-1">{{ $application->address ?? '-' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-slate-500">Description</dt>
                    <dd class="font-medium mt-1 whitespace-pre-line">{{ $application->description ?? '-' }}</dd>
                </div>
            </dl>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-6">
            <h2 class="font-semibold text-lg mb-4">Submitted Documents</h2>

            <div class="space-y-3">
                <div class="flex items-center justify-between gap-3 border rounded-lg p-4">
                    <div>
                        <p class="font-medium text-sm">Organization Registration Document</p>
                        <p class="text-xs text-slate-500 mt-1">
                            {{ $application->registration_document_path ? 'Uploaded' : 'Not uploaded' }}
                        </p>
                    </div>

                    @if ($application->registration_document_path)
                        <a href="{{ route('admin.organization-applications.documents.download', [$application, 'registration']) }}"
                           class="text-sm font-semibold text-teal-700 hover:underline">
                            Download
                        </a>
                    @endif
                </div>

                <div class="flex items-center justify-between gap-3 border rounded-lg p-4">
                    <div>
                        <p class="font-medium text-sm">Supporting Document</p>
                        <p class="text-xs text-slate-500 mt-1">
                            {{ $application->supporting_document_path ? 'Uploaded' : 'Not uploaded' }}
                        </p>
                    </div>

                    @if ($application->supporting_document_path)
                        <a href="{{ route('admin.organization-applications.documents.download', [$application, 'supporting']) }}"
                           class="text-sm font-semibold text-teal-700 hover:underline">
                            Download
                        </a>
                    @endif
                </div>
            </div>
        </div>

        @if ($application->status === 'Rejected')
            <div class="bg-red-50 border border-red-200 rounded-xl p-5">
                <h2 class="font-semibold text-red-800">Previous Rejection Reason</h2>
                <p class="text-sm text-red-700 mt-2 whitespace-pre-line">
                    {{ $application->rejection_reason }}
                </p>
            </div>
        @endif

        <div class="bg-white border border-slate-200 rounded-xl p-6">
            <h2 class="font-semibold text-lg mb-4">Application History</h2>

            <div class="space-y-4">
                @forelse ($application->histories as $history)
                    <div class="border-l-2 border-teal-500 pl-4">
                        <p class="font-semibold text-sm">{{ $history->action }}</p>
                        <p class="text-sm text-slate-600 mt-1">
                            {{ $history->remarks ?? '-' }}
                        </p>
                        <p class="text-xs text-slate-400 mt-1">
                            {{ $history->created_at?->format('d M Y, h:i A') }}
                        </p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No history recorded.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white border border-slate-200 rounded-xl p-6">
            <h2 class="font-semibold text-lg">Review Application</h2>

            <p class="mt-3 text-sm text-slate-500">Current status</p>
            <p class="font-semibold mt-1">{{ $application->status }}</p>

            @if (in_array($application->status, ['Pending', 'Resubmitted']))
                <form method="POST"
                      action="{{ route('admin.organization-applications.approve', $application) }}"
                      class="mt-6"
                      onsubmit="return confirm('Approve this application and create its organization account?')">
                    @csrf
                    <button type="submit"
                            class="w-full rounded-lg bg-teal-600 px-4 py-3 text-sm font-semibold text-white hover:bg-teal-700">
                        Approve Application
                    </button>
                </form>

                <form method="POST"
                      action="{{ route('admin.organization-applications.reject', $application) }}"
                      class="mt-5">
                    @csrf

                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Rejection Reason
                    </label>

                    <textarea name="rejection_reason"
                              rows="5"
                              required
                              minlength="5"
                              maxlength="5000"
                              class="w-full rounded-lg border-slate-300 text-sm"
                              placeholder="Explain why this application is rejected..."></textarea>

                    <button type="submit"
                            onclick="return confirm('Reject this application?')"
                            class="w-full mt-3 rounded-lg bg-red-600 px-4 py-3 text-sm font-semibold text-white hover:bg-red-700">
                        Reject Application
                    </button>
                </form>
            @else
                <p class="mt-4 text-sm text-slate-500">
                    This application has already been reviewed. No further review action is available.
                </p>
            @endif
        </div>
    </div>
</div>
@endsection
