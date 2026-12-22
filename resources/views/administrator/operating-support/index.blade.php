
@extends('layouts.admin')

@section('content')

<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Operating Support Management
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Monitor platform operating support, transactions and financial activities.
            </p>
        </div>

        <a href="{{ route('admin.operating-support.settings') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700">
            Manage Settings
        </a>
    </div>

    {{-- Financial Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Total Support Collected</p>
            <h2 class="text-2xl font-bold text-gray-800 mt-2">
                RM {{ number_format((float) $totalSupport, 2) }}
            </h2>
            <p class="text-xs text-gray-400 mt-2">
                Successful transactions only
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Total Transactions</p>
            <h2 class="text-2xl font-bold text-gray-800 mt-2">
                {{ number_format($totalTransactions) }}
            </h2>
            <p class="text-xs text-gray-400 mt-2">
                All payment statuses
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Successful Transactions</p>
            <h2 class="text-2xl font-bold text-green-600 mt-2">
                {{ number_format($successfulTransactions) }}
            </h2>
            <p class="text-xs text-gray-400 mt-2">
                Completed support payments
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Pending Transactions</p>
            <h2 class="text-2xl font-bold text-amber-600 mt-2">
                {{ number_format($pendingTransactions) }}
            </h2>
            <p class="text-xs text-gray-400 mt-2">
                Awaiting payment confirmation
            </p>
        </div>

    </div>

    {{-- Quick Navigation --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

        <a href="{{ route('admin.operating-support.transactions') }}"
           class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 hover:border-indigo-300 transition">
            <h3 class="font-semibold text-gray-800">
                Support Transactions
            </h3>
            <p class="text-sm text-gray-500 mt-2">
                View and search all operating support payment records.
            </p>
            <span class="text-sm text-indigo-600 font-medium inline-block mt-4">
                View Transactions →
            </span>
        </a>

        <a href="{{ route('admin.operating-support.ledger') }}"
           class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 hover:border-indigo-300 transition">
            <h3 class="font-semibold text-gray-800">
                Platform Financial Ledger
            </h3>
            <p class="text-sm text-gray-500 mt-2">
                Review platform financial income and expenses.
            </p>
            <span class="text-sm text-indigo-600 font-medium inline-block mt-4">
                View Ledger →
            </span>
        </a>

        <a href="{{ route('admin.operating-support.settings') }}"
           class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 hover:border-indigo-300 transition">
            <h3 class="font-semibold text-gray-800">
                Support Configuration
            </h3>
            <p class="text-sm text-gray-500 mt-2">
                Configure fixed, percentage-based and voluntary support.
            </p>
            <span class="text-sm text-indigo-600 font-medium inline-block mt-4">
                Configure Settings →
            </span>
        </a>

    </div>

    {{-- Recent Transactions --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">

        <div class="flex items-center justify-between p-5 border-b border-gray-100">
            <div>
                <h2 class="font-semibold text-gray-800">
                    Recent Support Transactions
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Latest operating support payment activities.
                </p>
            </div>

            <a href="{{ route('admin.operating-support.transactions') }}"
               class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                View All
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-3">Transaction Code</th>
                        <th class="px-5 py-3">Supporter</th>
                        <th class="px-5 py-3">Amount</th>
                        <th class="px-5 py-3">Payment Method</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Date</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($recentTransactions as $transaction)
                        <tr class="hover:bg-gray-50">

                            <td class="px-5 py-4 font-medium text-gray-800">
                                {{ $transaction->transaction_code }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $transaction->supporter_name ?? $transaction->supporter?->name ?? 'Anonymous' }}
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-800">
                                RM {{ number_format((float) $transaction->amount, 2) }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $transaction->payment_method ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($transaction->payment_status === 'Success')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                        Success
                                    </span>
                                @elseif ($transaction->payment_status === 'Pending')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">
                                        Pending
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                        {{ $transaction->payment_status }}
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-gray-500">
                                {{ $transaction->created_at?->format('d M Y, h:i A') ?? '-' }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-gray-400">
                                No operating support transactions found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Financial Ledger --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">

        <div class="flex items-center justify-between p-5 border-b border-gray-100">
            <div>
                <h2 class="font-semibold text-gray-800">
                    Recent Platform Financial Activities
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Latest entries recorded in the platform ledger.
                </p>
            </div>

            <a href="{{ route('admin.operating-support.ledger') }}"
               class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                View All
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-3">Reference Type</th>
                        <th class="px-5 py-3">Reference ID</th>
                        <th class="px-5 py-3">Entry Type</th>
                        <th class="px-5 py-3">Amount</th>
                        <th class="px-5 py-3">Description</th>
                        <th class="px-5 py-3">Date</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($recentLedgerEntries as $entry)
                        <tr class="hover:bg-gray-50">

                            <td class="px-5 py-4 text-gray-700">
                                {{ $entry->reference_type }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $entry->reference_id }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-medium {{ $entry->entry_type === 'Credit' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $entry->entry_type }}
                                </span>
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-800">
                                RM {{ number_format((float) $entry->amount, 2) }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $entry->description ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-gray-500">
                                {{ $entry->created_at?->format('d M Y, h:i A') ?? '-' }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-gray-400">
                                No platform financial ledger entries found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
