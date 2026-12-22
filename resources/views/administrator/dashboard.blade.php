@extends('layouts.admin')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">
        Admin Dashboard
    </h1>
    <p class="text-slate-500 mt-2">
        System overview and organization management.
    </p>
</div>

<!-- Statistics -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div class="w-12 h-12 rounded-xl bg-teal-100 text-teal-700
                        flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M3 21h18M5 21V7l7-4 7 4v14"/>
                </svg>
            </div>
            <span class="text-xs text-slate-400">Organizations</span>
        </div>

        <h2 class="text-3xl font-bold text-slate-900 mt-5">
            {{ $organizationCount }}
        </h2>
        <p class="text-sm text-slate-500 mt-1">Registered organizations</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div class="w-12 h-12 rounded-xl bg-sky-100 text-sky-700
                        flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <rect x="3" y="6" width="18" height="15" rx="2"/>
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="1.8" d="M3 10h18M16 15h2"/>
                </svg>
            </div>
            <span class="text-xs text-slate-400">Tabungs</span>
        </div>

        <h2 class="text-3xl font-bold text-slate-900 mt-5">
            {{ $tabungCount }}
        </h2>
        <p class="text-sm text-slate-500 mt-1">Organization tabungs</p>
    </div>

</div>

<!-- Welcome / system information -->
<div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
    <h2 class="text-lg font-semibold text-slate-900">
        Welcome, {{ Auth::user()->name }}
    </h2>

    <p class="text-sm text-slate-500 mt-2 leading-relaxed">
        Manage registered organizations, monitor their dedicated tabungs
        and oversee donation activities through the AmanahFund
        administration portal.
    </p>

    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">

        <div class="rounded-xl bg-teal-50 border border-teal-100 p-5">
            <h3 class="font-semibold text-teal-800">
                Organization Management
            </h3>
            <p class="text-sm text-teal-700 mt-2">
                Register and manage organizations and their accounts.
            </p>
            <p class="text-xs text-teal-600 mt-3">
                Coming in the next development stage
            </p>
        </div>

        <div class="rounded-xl bg-sky-50 border border-sky-100 p-5">
            <h3 class="font-semibold text-sky-800">
                Tabung Monitoring
            </h3>
            <p class="text-sm text-sky-700 mt-2">
                Monitor donation collections and available balances
                for each organization.
            </p>
            <p class="text-xs text-sky-600 mt-3">
                Coming in a later development stage
            </p>
        </div>

    </div>
</div>

@endsection
