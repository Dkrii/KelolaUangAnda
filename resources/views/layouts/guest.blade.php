<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-neutral-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'Kelola Uang Anda') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased text-neutral-900 bg-neutral-50">
@if (isset($panel))
    <div class="min-h-screen lg:grid lg:grid-cols-[minmax(0,1fr)_minmax(0,560px)]">
        <aside class="relative overflow-hidden bg-emerald-700 px-6 py-10 text-white sm:px-10 lg:flex lg:min-h-screen lg:flex-col lg:px-14 lg:py-14">
            <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full border border-white/10" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-16 h-72 w-72 rounded-full border border-white/10" aria-hidden="true"></div>

            <div class="relative">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 rounded-lg text-lg font-bold tracking-tight text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-lg font-black text-emerald-700 shadow-sm">K</span>
                    <span>{{ config('app.name', 'Kelola Uang Anda') }}</span>
                </a>
            </div>

            <div class="relative mt-14 lg:flex lg:flex-1 lg:items-center lg:py-10">
                {{ $panel }}
            </div>

            <p class="relative mt-12 text-sm text-white/90 lg:mt-0">Satu ruang untuk seluruh catatan keuangan Anda.</p>
        </aside>

        <main class="flex items-center justify-center px-4 py-10 sm:px-6 lg:min-h-screen lg:px-10">
            <div class="w-full max-w-md">
                @if (isset($header))
                    <h2 class="text-2xl font-semibold tracking-tight text-neutral-900">
                        {{ $header }}
                    </h2>
                @endif
                @if (isset($subtext))
                    <p class="mt-1 text-sm text-neutral-500">
                        {{ $subtext }}
                    </p>
                @endif
                <div class="mt-8 bg-white py-8 px-4 shadow-xs border border-neutral-200/80 sm:rounded-2xl sm:px-10">
                    {{ $slot }}
                </div>
            </div>
        </main>
    </div>
@else
    <div class="min-h-full flex flex-col justify-center py-12 sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xl font-bold tracking-tight text-neutral-900 hover:text-emerald-700 transition">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 text-white font-black text-lg shadow-sm">
                    K
                </span>
                <span>{{ config('app.name', 'Kelola Uang Anda') }}</span>
            </a>
            @if (isset($header))
                <h2 class="mt-6 text-2xl font-semibold tracking-tight text-neutral-900">
                    {{ $header }}
                </h2>
            @endif
            @if (isset($subtext))
                <p class="mt-1 text-sm text-neutral-500">
                    {{ $subtext }}
                </p>
            @endif
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-8 px-4 shadow-xs border border-neutral-200/80 sm:rounded-2xl sm:px-10">
                {{ $slot }}
            </div>
        </div>
    </div>
@endif
</body>
</html>
