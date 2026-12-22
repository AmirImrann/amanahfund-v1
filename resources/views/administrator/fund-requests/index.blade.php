
@extends('layouts.admin')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-900">
        Fund Request Management
    </h1>

    <p class="mt-2 text-sm text-slate-500">
        Review, monitor and manage funding requests submitted by organizations.
    </p>
</div>

{{-- Request Summary --}}
<div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-sm text-slate-500">Total Requests</p>
        <h2 class="mt-4 text-2xl font-bold text-slate-900">
            {{ number_format($totalRequests) }}
        </h2>
        <p class="mt-2 text-xs text-slate-500">All submitted requests</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-sm text-slate-500">Pending Requests</p>
        <h2 class="mt-4 text-2xl font-bold text-orange-600">
            {{ number_format($pendingRequests) }}
        </h2>
        <p class="mt-2 text-xs text-slate-500">Awaiting admin review</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-sm text-slate-500">Approved Requests</p>
        <h2 class="mt-4 text-2xl font-bold text-green-600">
            {{ number_format($approvedRequests) }}
        </h2>
        <p class="mt-2 text-xs text-slate-500">Requests approved by admin</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-sm text-slate-500">Rejected Requests</p>
        <h2 class="mt-4 text-2xl font-bold text-red-600">
            {{ number_format($rejectedRequests) }}
        </h2>
        <p class="mt-2 text-xs text-slate-500">Requests not approved</p>
    </div>

</div>

{{-- Fund Request List --}}
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    <div class="border-b border-slate-200 p-5 sm:p-6">

        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

            <div>
                <h2 class="font-semibold text-slate-800">
                    Organization Fund Requests
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    View and review funding applications from organizations.
                </p>
            </div>

            <form method="GET"
                  action="{{ route('admin.fund-requests.index') }}"
                  class="flex flex-col gap-2 sm:flex-row">

                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Search requests..."
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-teal-500 focus:ring-teal-500 sm:w-52"
                >

                <select
                    name="status"
                    class="rounded-lg border-slate-300 text-sm focus:border-teal-500 focus:ring-teal-500">

                    <option value="">All Status</option>
                    <option value="Pending" {{ $status === 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Approved" {{ $status === 'Approved' ? 'selected' : '' }}>Approved</option>
                    <option value="Rejected" {{ $status === 'Rejected' ? 'selected' : '' }}>Rejected</option>

                </select>

                <button
                    type="submit"
                    class="rounded-lg bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">
                    Filter
                </button>

                @if ($search !== '' || $status !== '')
                    <a href="{{ route('admin.fund-requests.index') }}"
                       class="rounded-lg border border-slate-300 px-4 py-2.5 text-center text-sm font-medium text-slate-600 hover:bg-slate-50">
                        Reset
                    </a>
                @endif

            </form>

        </div>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-left text-sm">

            <thead class="bg-slate-50 text-slate-500">
                <tr>
                    <th class="whitespace-nowrap px-6 py-4 font-semibold">Request</th>
                    <th class="whitespace-nowrap px-6 py-4 font-semibold">Organization</th>
                    <th class="whitespace-nowrap px-6 py-4 font-semibold">Amount Requested</th>
                    <th class="whitespace-nowrap px-6 py-4 font-semibold">Submission Date</th>
                    <th class="whitespace-nowrap px-6 py-4 font-semibold">Status</th>
                    <th class="whitespace-nowrap px-6 py-4 text-right font-semibold">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse ($fundRequests as $fundRequest)

                    <tr class="transition hover:bg-slate-50">

                        <td class="px-6 py-4">
                            <p class="font-semibold text-slate-800">
                                {{ $fundRequest->title }}
                            </p>

                            <p class="mt-1 text-xs text-slate-500">
                                Request #{{ $fundRequest->fund_request_id }}
                            </p>
                        </td>

                        <td class="px-6 py-4">
                            <p class="font-semibold text-slate-800">
                                {{ $fundRequest->organization?->organization_name ?? 'Unknown Organization' }}
                            </p>

                            <p class="mt-1 text-xs text-slate-500">
                                {{ $fundRequest->organization?->registration_no ?? 'No registration number' }}
                            </p>
                        </td>

                        <td class="whitespace-nowrap px-6 py-4 font-semibold text-slate-700">
                            RM {{ number_format((float) $fundRequest->amount_requested, 2) }}
                        </td>

                        <td class="whitespace-nowrap px-6 py-4 text-slate-600">
                            {{ $fundRequest->request_date?->format('d M Y') ?? '-' }}
                        </td>

                        <td class="whitespace-nowrap px-6 py-4">

                            @if ($fundRequest->approval_status === 'Approved')
                                <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                    Approved
                                </span>
                            @elseif ($fundRequest->approval_status === 'Rejected')
                                <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                                    Rejected
                                </span>
                            @else
                                <span class="rounded-full bg-orange-50 px-3 py-1 text-xs font-semibold text-orange-700">
                                    Pending
                                </span>
                            @endif

                        </td>

                        <td class="whitespace-nowrap px-6 py-4 text-right">
                            <a href="{{ route('admin.fund-requests.show', $fundRequest) }}"
                               class="font-semibold text-teal-700 hover:underline">
                                View Details
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">

                            <p class="font-semibold text-slate-700">
                                No fund requests found
                            </p>

                            <p class="mt-2 text-sm text-slate-500">
                                Submitted organization requests will appear here.
                            </p>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="border-t border-slate-200 p-5">
        {{ $fundRequests->links() }}
    </div>

</div>

@endsection
