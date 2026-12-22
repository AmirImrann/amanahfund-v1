
@extends('layouts.admin')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-900">
        Tabung Management
    </h1>

    <p class="mt-2 text-sm text-slate-500">
        Monitor donations, fund allocations and available balances across all Tabungs.
    </p>
</div>

{{-- Financial Summary --}}
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4 mb-8">

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-500">Total Donations</p>
            <div class="rounded-lg bg-green-50 p-2 text-green-700">
                <i class="text-lg">↙</i>
            </div>
        </div>

        <h2 class="mt-4 text-2xl font-bold text-slate-900">
            RM {{ number_format((float) $totalDonations, 2) }}
        </h2>

        <p class="mt-2 text-xs text-slate-500">
            Total funds received
        </p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-500">Total Allocated</p>
            <div class="rounded-lg bg-orange-50 p-2 text-orange-700">
                <i class="text-lg">↗</i>
            </div>
        </div>

        <h2 class="mt-4 text-2xl font-bold text-slate-900">
            RM {{ number_format((float) $totalAllocated, 2) }}
        </h2>

        <p class="mt-2 text-xs text-slate-500">
            Funds allocated for utilization
        </p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-500">Available Balance</p>
            <div class="rounded-lg bg-teal-50 p-2 text-teal-700">
                <i class="text-lg">◈</i>
            </div>
        </div>

        <h2 class="mt-4 text-2xl font-bold text-teal-700">
            RM {{ number_format((float) $availableBalance, 2) }}
        </h2>

        <p class="mt-2 text-xs text-slate-500">
            Remaining funds across all Tabungs
        </p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-500">Total Tabungs</p>
            <div class="rounded-lg bg-blue-50 p-2 text-blue-700">
                <i class="text-lg">▦</i>
            </div>
        </div>

        <h2 class="mt-4 text-2xl font-bold text-slate-900">
            {{ number_format($totalTabungs) }}
        </h2>

        <p class="mt-2 text-xs text-slate-500">
            Registered Tabungs
        </p>
    </div>

</div>

{{-- Tabung List --}}
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    <div class="border-b border-slate-200 p-5 sm:p-6">

        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

            <div>
                <h2 class="font-semibold text-slate-800">
                    Registered Tabungs
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    View individual Tabung details and financial information.
                </p>
            </div>

            <form method="GET"
                  action="{{ route('admin.tabungs.index') }}"
                  class="flex flex-col gap-2 sm:flex-row">

                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Search Tabung or organization..."
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-teal-500 focus:ring-teal-500 sm:w-72"
                >

                <button
                    type="submit"
                    class="rounded-lg bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">
                    Search
                </button>

                @if ($search !== '')
                    <a href="{{ route('admin.tabungs.index') }}"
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
                    <th class="whitespace-nowrap px-6 py-4 font-semibold">
                        Tabung Name
                    </th>

                    <th class="whitespace-nowrap px-6 py-4 font-semibold">
                        Total Donations
                    </th>

                    <th class="whitespace-nowrap px-6 py-4 font-semibold">
                        Total Allocated
                    </th>

                    <th class="whitespace-nowrap px-6 py-4 font-semibold">
                        Available Balance
                    </th>

                    <th class="whitespace-nowrap px-6 py-4 text-right font-semibold">
                        Action
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse ($tabungs as $tabung)

                    <tr class="transition hover:bg-slate-50">

                        <td class="px-6 py-4">

                            <p class="font-semibold text-slate-800">
                                {{ $tabung->tabung_name ?? 'Unnamed Tabung' }}
                            </p>

                            <p class="mt-1 text-xs text-slate-500">
                                {{ $tabung->organization?->organization_name ?? 'Unknown Organization' }}
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                {{ $tabung->organization?->registration_no ?? 'No registration number' }}
                            </p>

                        </td>

                        <td class="whitespace-nowrap px-6 py-4 text-slate-700">
                            RM {{ number_format((float) $tabung->total_donation, 2) }}
                        </td>

                        <td class="whitespace-nowrap px-6 py-4 text-slate-700">
                            RM {{ number_format((float) $tabung->total_allocated, 2) }}
                        </td>

                        <td class="whitespace-nowrap px-6 py-4 font-semibold text-teal-700">
                            RM {{ number_format((float) $tabung->available_balance, 2) }}
                        </td>

                        <td class="whitespace-nowrap px-6 py-4 text-right">
                            <a href="{{ route('admin.tabungs.show', $tabung) }}"
                               class="font-semibold text-teal-700 hover:underline">
                                View Details
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">

                            <p class="font-semibold text-slate-700">
                                No Tabungs found
                            </p>

                            <p class="mt-2 text-sm text-slate-500">
                                Registered Tabungs will appear here.
                            </p>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="border-t border-slate-200 p-5">
        {{ $tabungs->links() }}
    </div>

</div>

@endsection
