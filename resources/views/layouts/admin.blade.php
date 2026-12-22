<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <style>
    [x-cloak] {
        display: none !important;
    }
</style>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Admin Dashboard' }} - AmanahFund</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-50 text-slate-800"
      x-data="{ sidebarOpen: false }">

    <div class="min-h-screen">

        <!-- Mobile backdrop -->
        <div x-show="sidebarOpen"
             x-cloak
             @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden">
        </div>

        <!-- Sidebar -->
        @include('administrator.partials.sidebar')

        <!-- Main content -->
        <div class="lg:pl-64 min-h-screen">

            <!-- Top navigation -->
            <header class="sticky top-0 z-30 bg-white border-b border-slate-200">
                <div class="h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between">

                    <div class="flex items-center gap-3">
                        <button type="button"
                                @click="sidebarOpen = true"
                                class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100"
                                aria-label="Open navigation">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>

                        <div>
                            <p class="text-sm font-semibold text-slate-800">
                                {{ $pageHeading ?? 'Admin Portal' }}
                            </p>
                            <p class="text-xs text-slate-500 hidden sm:block">
                                AmanahFund Administration
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="hidden sm:block text-right">
                            <p class="text-sm font-semibold text-slate-800">
                                {{ Auth::user()->name }}
                            </p>
                            <p class="text-xs text-slate-500">Administrator</p>
                        </div>

                        <div class="w-9 h-9 rounded-full bg-teal-100 text-teal-700
                                    flex items-center justify-center font-semibold">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    </div>

                </div>
            </header>

            <!-- Page content -->
            <main class="p-4 sm:p-6 lg:p-8">
                @if (session('success'))
                    <div class="mb-6 rounded-lg bg-green-50 border border-green-200
                                px-4 py-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>

        </div>
    </div>

</body>
</html>
