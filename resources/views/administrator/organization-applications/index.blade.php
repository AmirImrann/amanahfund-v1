
@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-900">Organization Applications</h1>
    <p class="mt-2 text-sm text-slate-500">
        Review applications submitted by organizations before granting access.
    </p>
</div>

<div class="grid grid-cols-2 gap-4 lg:grid-cols-4 mb-6">
    @foreach ($counts as $label => $count)
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">{{ $label }}</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $count }}</p>
        </div>
    @endforeach
</div>

<div class="rounded-2xl border border-slate-200 bg-white overflow-hidden">
    <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
        <div>
            <h2 class="font-semibold text-slate-800">Submitted Applications</h2>
            <p class="text-sm text-slate-500 mt-1">
                {{ $applications->total() }} applications found
            </p>
        </div>

        <form method="GET" action="{{ route('admin.organization-applications.index') }}">
            <select name="status"
                    onchange="this.form.submit()"
                    class="rounded-lg border-slate-300 text-sm">
                <option value="">All Statuses</option>
                @foreach (['Pending', 'Resubmitted', 'Approved', 'Rejected'] as $item)
                    <option value="{{ $item }}" @selected($status === $item)>
                        {{ $item }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-6 py-4">Organization</th>
                    <th class="px-6 py-4">Applicant</th>
                    <th class="px-6 py-4">Email</th>
                    <th class="px-6 py-4">Submitted</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($applications as $application)
                    <tr>
                        <td class="px-6 py-4 font-semibold text-slate-800">
                            {{ $application->organization_name }}
                            <p class="text-xs font-normal text-slate-500 mt-1">
                                {{ $application->registration_no }}
                            </p>
                        </td>
                        <td class="px-6 py-4">{{ $application->applicant_name }}</td>
                        <td class="px-6 py-4">{{ $application->email }}</td>
                        <td class="px-6 py-4">
                            {{ $application->submitted_at?->format('d M Y, h:i A') ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold
                                {{ $application->status === 'Approved' ? 'bg-green-50 text-green-700' : '' }}
                                {{ $application->status === 'Rejected' ? 'bg-red-50 text-red-700' : '' }}
                                {{ in_array($application->status, ['Pending', 'Resubmitted']) ? 'bg-amber-50 text-amber-700' : '' }}">
                                {{ $application->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.organization-applications.show', $application) }}"
                               class="font-semibold text-teal-700 hover:underline">
                                View Details
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                            No applications found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-5 border-t border-slate-200">
        {{ $applications->links() }}
    </div>
</div>
@endsection
