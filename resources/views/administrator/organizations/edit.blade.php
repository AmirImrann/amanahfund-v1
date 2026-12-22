
@extends('layouts.admin')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="mb-8">
        <a href="{{ route('admin.organizations.show', $organization) }}"
           class="text-sm text-teal-700 hover:underline">
            ← Back to Organization Details
        </a>

        <h1 class="text-2xl font-bold text-slate-900 mt-4">
            Edit Organization
        </h1>

        <p class="text-sm text-slate-500 mt-2">
            Update organization profile and account information.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700">
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('admin.organizations.update', $organization) }}"
          class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">

        @csrf
        @method('PUT')

        <h2 class="text-lg font-semibold text-slate-800 mb-5">
            Organization Information
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Organization Name *</label>
                <input type="text" name="organization_name" required
                       value="{{ old('organization_name', $organization->organization_name) }}"
                       class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Registration Number</label>
                <input type="text" name="registration_no"
                       value="{{ old('registration_no', $organization->registration_no) }}"
                       class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Organization Type</label>
                <input type="text" name="organization_type"
                       value="{{ old('organization_type', $organization->organization_type) }}"
                       class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Contact Number</label>
                <input type="text" name="contact_no"
                       value="{{ old('contact_no', $organization->contact_no) }}"
                       class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Email Address *</label>
                <input type="email" name="email" required
                       value="{{ old('email', $organization->user->email) }}"
                       class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Address</label>
                <textarea name="address" rows="3"
                          class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500">{{ old('address', $organization->address) }}</textarea>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Description</label>
                <textarea name="description" rows="3"
                          class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500">{{ old('description', $organization->description) }}</textarea>
            </div>

        </div>

        <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-8">
            <a href="{{ route('admin.organizations.show', $organization) }}"
               class="px-5 py-3 text-center rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50">
                Cancel
            </a>

            <button type="submit"
                    class="px-5 py-3 rounded-lg bg-teal-600 text-white font-semibold hover:bg-teal-700">
                Save Changes
            </button>
        </div>

    </form>
</div>

@endsection
