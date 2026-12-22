
@extends('layouts.admin')

@section('content')

<div class="mb-8">
    <a href="{{ route('admin.tabungs.index') }}"
       class="text-sm font-medium text-teal-600 hover:underline">
        ← Back to Tabung Management
    </a>

    <h1 class="mt-4 text-2xl font-bold text-slate-900">
        Tabung Details
    </h1>

    <p class="mt-2 text-sm text-slate-500">
        Financial overview and transaction history for this organization.
    </p>
</div>

{{-- Organization Information --}}
<div class="mb-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-semibold text-slate-800">
        Organization Information
    </h2>

    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <p class="text-sm text-slate-500">Organization Name</p>
            <p class="mt-1 font-semibold text-slate-800">
                {{ $tabung->organization?->organization_name ?? 'Unknown Organization' }}
            </p>
        </div>

        <div>
            <p class="text-sm text-slate-500">Registration Number</p>
            <p class="mt-1 font-semibold text-slate-800">
                {{ $tabung->organization?->registration_no ?? 'Not available' }}
            </p>
        </div>
    </div>
</div>

{{-- Financial Summary --}}
<div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-sm text-slate-500">Total Donations</p>
        <h2 class="mt-3 text-2xl font-bold text-slate-900">
            RM {{ number_format((float) $tabung->total_donation, 2) }}
        </h2>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-sm text-slate-500">Total Allocated</p>
        <h2 class="mt-3 text-2xl font-bold text-orange-600">
            RM {{ number_format((float) $tabung->total_allocated, 2) }}
        </h2>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-sm text-slate-500">Available Balance</p>
        <h2 class="mt-3 text-2xl font-bold text-teal-700">
            RM {{ number_format((float) $tabung->available_balance, 2) }}
        </h2>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-sm text-slate-500">Successful Donations</p>
        <h2 class="mt-3 text-2xl font-bold text-slate-900">
            {{ number_format($donationCount) }}
        </h2>
    </div>

</div>

{{-- Donation Transactions --}}
<div class="mb-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-200 p-6">
        <h2 class="font-semibold text-slate-800">
            Donation Transactions
        </h2>
        <p class="mt-1 text-sm text-slate-500">
            Transactions associated with this organization's tabung.
        </p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-6 py-4">Transaction Reference</th>
                    <th class="px-6 py-4">Donor</th>
                    <th class="px-6 py-4">Amount</th>
                    <th class="px-6 py-4">Payment Status</th>
                    <th class="px-6 py-4">Date</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse ($tabung->donationTransactions as $transaction)
                    <tr>
                        <td class="px-6 py-4 font-medium text-slate-800">
                            {{ $transaction->transaction_reference ?? '-' }}
                        </td>

                        <td class="px-6 py-4 text-slate-700">
                            {{ $transaction->is_anonymous
                                ? 'Anonymous'
                                : ($transaction->donor?->name ?? 'Unknown Donor') }}
                        </td>

                        <td class="px-6 py-4">
                            RM {{ number_format((float) $transaction->total_amount, 2) }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $transaction->payment_status }}
                        </td>

                        <td class="px-6 py-4 text-slate-500">
                            {{ $transaction->created_at?->format('d M Y, h:i A') ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                            No donation transactions found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


{{-- Fund Allocations --}}
<div class="mb-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-200 p-6">
        <h2 class="font-semibold text-slate-800">Fund Allocations</h2>
        <p class="mt-1 text-sm text-slate-500">
            Approved fund allocations from this tabung.
        </p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-6 py-4">Allocation ID</th>
                    <th class="px-6 py-4">Fund Request</th>
                    <th class="px-6 py-4">Allocated Amount</th>
                    <th class="px-6 py-4">Allocation Date</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse ($tabung->fundAllocations as $allocation)
                    <tr>
                        <td class="px-6 py-4">
                            {{ $allocation->allocation_id }}
                        </td>

                        <td class="px-6 py-4">
                            Fund Request #{{ $allocation->fund_request_id }}
                        </td>

                        <td class="px-6 py-4">
                            RM {{ number_format((float) $allocation->allocated_amount, 2) }}
                        </td>

                        <td class="px-6 py-4 text-slate-500">
                            {{ $allocation->allocated_at?->format('d M Y') ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-slate-500">
                            No fund allocations found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


{{-- Tabung Ledger --}}
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-200 p-6">
        <h2 class="font-semibold text-slate-800">Tabung Financial Ledger</h2>
        <p class="mt-1 text-sm text-slate-500">
            Financial movements recorded for this organization's tabung.
        </p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-6 py-4">Entry Type</th>
                    <th class="px-6 py-4">Description</th>
                    <th class="px-6 py-4">Amount</th>
                    <th class="px-6 py-4">Balance After</th>
                    <th class="px-6 py-4">Date</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse ($tabung->ledgerEntries as $entry)
                    <tr>
                        <td class="px-6 py-4 font-medium">
                            {{ ucfirst($entry->entry_type) }}
                        </td>

                        <td class="px-6 py-4 text-slate-700">
                            {{ $entry->description ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            RM {{ number_format((float) $entry->amount, 2) }}
                        </td>

                        <td class="px-6 py-4 font-semibold text-teal-700">
                            RM {{ number_format((float) $entry->balance_after, 2) }}
                        </td>

                        <td class="px-6 py-4 text-slate-500">
                            {{ $entry->created_at?->format('d M Y, h:i A') ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                            No ledger entries found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
