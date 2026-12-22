
@extends('layouts.admin')

@section('content')

<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Support Transactions
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Review and monitor all platform operating support payments.
            </p>
        </div>

        <a href="{{ route('admin.operating-support.index') }}"
           class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50">
            ← Back to Dashboard
        </a>
    </div>

    {{-- Search and Filter --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">

        <form method="GET"
              action="{{ route('admin.operating-support.transactions') }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div class="md:col-span-2">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                    Search Transactions
                </label>

                <input
                    type="text"
                    name="search"
                    id="search"
                    value="{{ $search }}"
                    placeholder="Search transaction code, supporter or payment reference..."
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                >
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                    Payment Status
                </label>

                <select
                    name="status"
                    id="status"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                >
                    <option value="">All Statuses</option>
                    <option value="Success" {{ $status === 'Success' ? 'selected' : '' }}>
                        Success
                    </option>
                    <option value="Pending" {{ $status === 'Pending' ? 'selected' : '' }}>
                        Pending
                    </option>
                    <option value="Failed" {{ $status === 'Failed' ? 'selected' : '' }}>
                        Failed
                    </option>
                </select>
            </div>

            <div class="md:col-span-3 flex flex-wrap gap-2">
                <button
                    type="submit"
                    class="px-5 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700"
                >
                    Search & Filter
                </button>

                <a
                    href="{{ route('admin.operating-support.transactions') }}"
                    class="px-5 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50"
                >
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- Transactions Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">

        <div class="p-5 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">
                Transaction Records
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Showing {{ $transactions->count() }} of
                {{ $transactions->total() }} transaction records.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4">Transaction Code</th>
                        <th class="px-5 py-4">Supporter</th>
                        <th class="px-5 py-4">Amount</th>
                        <th class="px-5 py-4">Payment Method</th>
                        <th class="px-5 py-4">Payment Reference</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Payment Date</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($transactions as $transaction)

                        <tr class="hover:bg-gray-50">

                            {{-- Transaction Code --}}
                            <td class="px-5 py-4">
                                <span class="font-medium text-gray-800">
                                    {{ $transaction->transaction_code }}
                                </span>
                            </td>

                            {{-- Supporter --}}
                            <td class="px-5 py-4">
                                <div class="font-medium text-gray-800">
                                    {{ $transaction->supporter_name ?? $transaction->supporter?->name ?? 'Anonymous' }}
                                </div>

                                <div class="text-xs text-gray-500 mt-1">
                                    {{ $transaction->supporter_email ?? $transaction->supporter?->email ?? '-' }}
                                </div>
                            </td>

                            {{-- Amount --}}
                            <td class="px-5 py-4 font-semibold text-gray-800">
                                RM {{ number_format((float) $transaction->amount, 2) }}
                            </td>

                            {{-- Payment Method --}}
                            <td class="px-5 py-4 text-gray-600">
                                {{ $transaction->payment_method ?? '-' }}
                            </td>

                            {{-- Payment Reference --}}
                            <td class="px-5 py-4 text-gray-600">
                                {{ $transaction->payment_reference ?? '-' }}
                            </td>

                            {{-- Payment Status --}}
                            <td class="px-5 py-4">

                                @if ($transaction->payment_status === 'Success')
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                        Success
                                    </span>

                                @elseif ($transaction->payment_status === 'Pending')
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">
                                        Pending
                                    </span>

                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                        {{ $transaction->payment_status }}
                                    </span>
                                @endif

                            </td>

                            {{-- Payment Date --}}
                            <td class="px-5 py-4 text-gray-500 whitespace-nowrap">
                                {{ $transaction->paid_at?->format('d M Y, h:i A') ?? $transaction->created_at?->format('d M Y, h:i A') ?? '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">

                                <div class="text-gray-400">
                                    <p class="font-medium text-gray-600">
                                        No transactions found
                                    </p>

                                    <p class="text-sm mt-1">
                                        There are no operating support transactions matching your search.
                                    </p>
                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if ($transactions->hasPages())
            <div class="p-5 border-t border-gray-100">
                {{ $transactions->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
