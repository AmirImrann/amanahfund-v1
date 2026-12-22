
@extends('layouts.admin')

@section('content')

<div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">
            Organization Management
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            View and manage all registered organizations.
        </p>
    </div>

    <a href="{{ route('admin.organizations.create') }}"
       class="inline-flex items-center justify-center rounded-lg bg-teal-600 px-5 py-3 text-sm font-semibold text-white hover:bg-teal-700 transition">
        + Register Organization
    </a>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    {{-- Search and Filter --}}
    <div class="border-b border-slate-200 p-5 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

            <div>
                <h2 class="font-semibold text-slate-800">
                    Registered Organizations
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    {{ $organizations->total() }} organizations found
                </p>
            </div>

            <form method="GET"
                  action="{{ route('admin.organizations.index') }}"
                  class="flex flex-col gap-3 sm:flex-row">

                {{-- Search --}}
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Search organizations..."
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-teal-500 focus:ring-teal-500 sm:w-64">

                {{-- Status Filter --}}
                <select name="status"
                        class="rounded-lg border-slate-300 text-sm focus:border-teal-500 focus:ring-teal-500">

                    <option value="">All Status</option>

                    <option value="Active"
                        {{ $status === 'Active' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="Inactive"
                        {{ $status === 'Inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>

                </select>

                <button type="submit"
                        class="rounded-lg bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700 transition">
                    Apply
                </button>

                @if ($search !== '' || $status !== '')
                    <a href="{{ route('admin.organizations.index') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">
                        Reset
                    </a>
                @endif

            </form>

        </div>
    </div>

    {{-- Organization Table --}}
    <div class="overflow-x-auto">

        <table class="w-full text-left text-sm">

            <thead class="bg-slate-50 text-slate-500">
                <tr>
                    <th class="whitespace-nowrap px-6 py-4 font-semibold">
                        Organization
                    </th>

                    <th class="whitespace-nowrap px-6 py-4 font-semibold">
                        Email
                    </th>

                    <th class="whitespace-nowrap px-6 py-4 font-semibold">
                        Contact
                    </th>

                    <th class="whitespace-nowrap px-6 py-4 font-semibold">
                        Tabung Balance
                    </th>

                    <th class="whitespace-nowrap px-6 py-4 font-semibold">
                        Status
                    </th>

                    <th class="whitespace-nowrap px-6 py-4 text-right font-semibold">
                        Action
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse ($organizations as $organization)

                    <tr class="hover:bg-slate-50 transition">

                        {{-- Organization --}}
                        <td class="px-6 py-4">
                            <p class="font-semibold text-slate-800">
                                {{ $organization->organization_name }}
                            </p>

                            <p class="mt-1 text-xs text-slate-500">
                                {{ $organization->registration_no ?? 'No registration number' }}
                            </p>
                        </td>

                        {{-- Email --}}
                        <td class="whitespace-nowrap px-6 py-4 text-slate-600">
                            {{ $organization->user?->email ?? 'Not provided' }}
                        </td>

                        {{-- Contact --}}
                        <td class="whitespace-nowrap px-6 py-4 text-slate-600">
                            {{ $organization->contact_no ?? 'Not provided' }}
                        </td>

                        {{-- Tabung Balance --}}
                        <td class="whitespace-nowrap px-6 py-4 font-semibold text-slate-800">
                            RM {{ number_format((float) ($organization->tabung?->available_balance ?? 0), 2) }}
                        </td>

                        {{-- Status --}}
                        <td class="px-6 py-4">

                            @if ($organization->status === 'Active')

                                <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                    Active
                                </span>

                            @else

                                <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                                    Inactive
                                </span>

                            @endif

                        </td>

                        {{-- Action --}}
                        <td class="whitespace-nowrap px-6 py-4 text-right">

                            <a href="{{ route('admin.organizations.show', $organization) }}"
                               class="font-semibold text-teal-700 hover:text-teal-900 hover:underline">
                                View Details
                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">

                            <div class="flex flex-col items-center">

                                <p class="font-semibold text-slate-700">
                                    No organizations found
                                </p>

                                <p class="mt-2 text-sm text-slate-500">
                                    Try changing your search or status filter.
                                </p>

                            </div>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Pagination --}}
    <div class="border-t border-slate-200 p-5">
        {{ $organizations->links() }}
    </div>

</div>

@endsection
