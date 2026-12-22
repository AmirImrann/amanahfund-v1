
@extends('layouts.admin')

@section('content')

<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Platform Financial Ledger
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Monitor the platform's operating support income and expenses.
            </p>
        </div>

        <a href="{{ route('admin.operating-support.index') }}"
           class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50">
            ← Back to Dashboard
        </a>
    </div>

    {{-- Financial Summary --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-sm text-gray-500">
                Total Platform Credits
            </p>

            <h2 class="text-2xl font-bold text-green-600 mt-2">
                RM {{ number_format((float) $totalCredits, 2) }}
            </h2>

            <p class="text-xs text-gray-400 mt-2">
                Total recorded financial income
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-sm text-gray-500">
                Total Platform Debits
            </p>

            <h2 class="text-2xl font-bold text-red-600 mt-2">
                RM {{ number_format((float) $totalDebits, 2) }}
            </h2>

            <p class="text-xs text-gray-400 mt-2">
                Total recorded financial expenses
            </p>
        </div>

    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">

        <form method="GET"
              action="{{ route('admin.operating-support.ledger') }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label for="entry_type"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Entry Type
                </label>

                <select
                    name="entry_type"
                    id="entry_type"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                >
                    <option value="">All Entry Types</option>

                    <option value="Credit"
                        {{ $entryType === 'Credit' ? 'selected' : '' }}>
                        Credit
                    </option>

                    <option value="Debit"
                        {{ $entryType === 'Debit' ? 'selected' : '' }}>
                        Debit
                    </option>
                </select>
            </div>

            <div>
                <label for="reference_type"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Reference Type
                </label>

                <input
                    type="text"
                    name="reference_type"
                    id="reference_type"
                    value="{{ $referenceType }}"
                    placeholder="e.g. Operating Support"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                >
            </div>

            <div class="flex items-end gap-2">
                <button
                    type="submit"
                    class="px-5 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700"
                >
                    Apply Filters
                </button>

                <a
                    href="{{ route('admin.operating-support.ledger') }}"
                    class="px-5 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50"
                >
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- Ledger Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">

        <div class="p-5 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">
                Financial Records
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Showing {{ $ledgerEntries->count() }} of
                {{ $ledgerEntries->total() }} financial entries.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4">Date</th>
                        <th class="px-5 py-4">Reference Type</th>
                        <th class="px-5 py-4">Reference ID</th>
                        <th class="px-5 py-4">Entry Type</th>
                        <th class="px-5 py-4">Amount</th>
                        <th class="px-5 py-4">Description</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($ledgerEntries as $entry)

                        <tr class="hover:bg-gray-50">

                            <td class="px-5 py-4 text-gray-500 whitespace-nowrap">
                                {{ $entry->created_at?->format('d M Y, h:i A') ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-gray-700">
                                {{ $entry->reference_type }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $entry->reference_id ?? '-' }}
                            </td>

                            <td class="px-5 py-4">

                                @if ($entry->entry_type === 'Credit')
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                        Credit
                                    </span>
                                @elseif ($entry->entry_type === 'Debit')
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                        Debit
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                                        {{ $entry->entry_type }}
                                    </span>
                                @endif

                            </td>

                            <td class="px-5 py-4 font-semibold text-gray-800 whitespace-nowrap">
                                RM {{ number_format((float) $entry->amount, 2) }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $entry->description ?? '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">

                                <p class="font-medium text-gray-600">
                                    No financial records found
                                </p>

                                <p class="text-sm text-gray-400 mt-1">
                                    Platform financial entries will appear here when recorded.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if ($ledgerEntries->hasPages())
            <div class="p-5 border-t border-gray-100">
                {{ $ledgerEntries->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
