
@extends('layouts.admin')

@section('content')

<div class="mb-8">
    <a href="{{ route('admin.organizations.index') }}"
       class="text-sm text-teal-700 hover:underline">
        ← Back to Organizations
    </a>

    <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                {{ $organization->organization_name }}
            </h1>

            <p class="text-sm text-slate-500 mt-2">
                Organization profile and tabung information.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.organizations.edit', $organization) }}"
               class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 transition">
                Edit Organization
            </a>

            <form action="{{ route('admin.organizations.status', $organization) }}"
                  method="POST"
                  onsubmit="return confirm('Are you sure you want to change this organization status?');">
                @csrf
                @method('PATCH')

                <button type="submit"
                        class="rounded-lg px-5 py-2.5 text-sm font-semibold text-white transition
                        {{ $organization->status === 'Active'
                            ? 'bg-red-600 hover:bg-red-700'
                            : 'bg-green-600 hover:bg-green-700' }}">
                    {{ $organization->status === 'Active' ? 'Deactivate' : 'Activate' }}
                </button>
            </form>
        </div>
    </div>
</div>



<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- Organization Information --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="text-lg font-semibold mb-5 text-slate-900">
            Organization Information
        </h2>

        <div class="space-y-4 text-sm">

            <div>
                <p class="text-slate-500">Organization Name</p>
                <p class="font-semibold text-slate-800">
                    {{ $organization->organization_name }}
                </p>
            </div>

            <div>
                <p class="text-slate-500">Registration Number</p>
                <p class="font-semibold text-slate-800">
                    {{ $organization->registration_no ?? 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-slate-500">Organization Type</p>
                <p class="font-semibold text-slate-800">
                    {{ $organization->organization_type ?? 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-slate-500">Email Address</p>
                <p class="font-semibold text-slate-800">
                    {{ $organization->user->email ?? 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-slate-500">Contact Number</p>
                <p class="font-semibold text-slate-800">
                    {{ $organization->contact_no ?? 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-slate-500">Address</p>
                <p class="font-semibold text-slate-800">
                    {{ $organization->address ?? 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-slate-500">Description</p>
                <p class="text-slate-800">
                    {{ $organization->description ?? 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-slate-500">Account Status</p>

                <span class="inline-flex mt-1 rounded-full px-3 py-1 text-xs font-semibold
                    {{ $organization->status === 'Active'
                        ? 'bg-green-100 text-green-700'
                        : 'bg-red-100 text-red-700' }}">
                    {{ $organization->status }}
                </span>
            </div>

        </div>
    </div>

    {{-- Organization Tabung --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="text-lg font-semibold mb-5 text-slate-900">
            Organization Tabung
        </h2>

        @if ($organization->tabung)

            <p class="text-sm text-slate-500">Available Balance</p>

            <h3 class="text-3xl font-bold text-teal-700 mt-2">
                RM {{ number_format((float) $organization->tabung->available_balance, 2) }}
            </h3>

            <div class="border-t border-slate-200 mt-6 pt-5 space-y-4">

                <div class="flex justify-between gap-4 text-sm">
                    <span class="text-slate-500">Total Donations</span>
                    <span class="font-semibold text-slate-800">
                        RM {{ number_format((float) $organization->tabung->total_donation, 2) }}
                    </span>
                </div>

                <div class="flex justify-between gap-4 text-sm">
                    <span class="text-slate-500">Total Allocated</span>
                    <span class="font-semibold text-slate-800">
                        RM {{ number_format((float) $organization->tabung->total_allocated, 2) }}
                    </span>
                </div>

            </div>

            <div class="mt-6 p-4 rounded-xl bg-teal-50 text-teal-800 text-sm">
                This tabung is dedicated to this organization.
            </div>

        @else

            <p class="text-sm text-red-600">
                No tabung is currently linked to this organization.
            </p>

        @endif

    </div>

</div>

@endsection
