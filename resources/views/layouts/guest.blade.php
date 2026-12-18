<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Cube Practice</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="dark min-h-screen bg-[#101214] font-sans text-[#F5F6F2] antialiased">
        <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -left-40 -top-40 h-96 w-96 rounded-full bg-[#2874D0]/25 blur-3xl"></div>
            <div class="absolute -right-32 top-1/3 h-80 w-80 rounded-full bg-[#D62839]/15 blur-3xl"></div>
            <div class="absolute -bottom-40 left-1/3 h-96 w-96 rounded-full bg-[#F4C430]/10 blur-3xl"></div>
        </div>

        <div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-10 sm:px-6">
            <a href="{{ route('home') }}" class="group mb-8 flex items-center gap-3 rounded-full border border-white/10 bg-[#181C21]/80 py-2 pl-2 pr-6 shadow-lg shadow-black/20 transition duration-200 hover:-translate-y-0.5 hover:border-[#F4C430]/50">
                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-[#2874D0]/30 via-[#181C21] to-[#D62839]/20 p-2 ring-1 ring-white/10 transition group-hover:rotate-3">
                    <x-application-logo class="h-full w-full drop-shadow-[0_0_10px_rgba(244,196,48,0.35)]" />
                </span>
                <span>
                    <span class="block text-lg font-black tracking-wide text-[#F5F6F2]">Cube Practice</span>
                    <span class="block text-[0.65rem] font-bold uppercase tracking-[0.22em] text-[#AEB6C1]">Learn · Practice · Solve</span>
                </span>
            </a>

            <div class="w-full max-w-md overflow-hidden rounded-2xl border border-white/10 bg-[#181C21]/95 shadow-[0_24px_80px_rgba(0,0,0,0.45),0_0_50px_rgba(40,116,208,0.12)] backdrop-blur-xl">
                <div class="h-1.5 bg-gradient-to-r from-[#2874D0] via-[#F4C430] to-[#D62839]"></div>
                <div class="p-6 sm:p-8">
                    {{ $slot }}
                </div>
            </div>

            <a href="{{ route('home') }}" class="mt-6 rounded-full px-4 py-2 text-sm font-semibold text-[#AEB6C1] transition-colors hover:bg-white/5 hover:text-[#F4C430]">
                <span aria-hidden="true">←</span> Back to home
            </a>
        </div>
    </body>
</html>
