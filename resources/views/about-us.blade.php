<x-layout title="About">
    <main class="max-w-4xl mx-auto p-6">

        {{-- Hero Card --}}
        <div class="bg-gray-800 border border-gray-700 rounded-2xl p-8 md:p-12 shadow-2xl mb-8">
            <span
                class="inline-block bg-[#FFD500]/10 text-[#FFD500] border border-[#FFD500]/30 px-3 py-1 rounded-full font-semibold text-xs uppercase tracking-wider mb-4">
                The Project
            </span>

            <h1 class="text-3xl md:text-5xl font-extrabold text-white tracking-tight mb-6">
                Built for Speedcubers
            </h1>

            <p class="text-lg md:text-xl text-gray-200 font-medium leading-relaxed mb-4">
                I built this platform as a personal passion project to give cubers a clean, clutter-free place to drill
                algorithms, time solves, and track progress.
            </p>
            <p class="text-base text-gray-400 leading-relaxed">
                Whether you're learning your first 2-Look OLL triggers, shaving milliseconds off your PLLs, or chasing a
                new personal best on the timer, everything here is designed to keep you focused on solving.
            </p>
        </div>

        {{-- Feature Highlights (Subtle Rubik's Color Top Accents) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-gray-800 border border-gray-700 border-t-4 border-t-[#0045AD] rounded-xl p-6 shadow-lg">
                <h2 class="text-lg font-bold text-white mb-2">Algorithm Library</h2>
                <p class="text-sm text-gray-400 leading-relaxed">
                    Browse and share community movesets sorted by method—complete with move counts, WCA notation, and
                    interactive 3D previews.
                </p>
            </div>

            <div class="bg-gray-800 border border-gray-700 border-t-4 border-t-[#009B48] rounded-xl p-6 shadow-lg">
                <h2 class="text-lg font-bold text-white mb-2">WCA Speedtimer</h2>
                <p class="text-sm text-gray-400 leading-relaxed">
                    Practice with official random-state 3x3 scrambles, spacebar start/stop controls, and instant solve
                    saving.
                </p>
            </div>

            <div class="bg-gray-800 border border-gray-700 border-t-4 border-t-[#FF5800] rounded-xl p-6 shadow-lg">
                <h2 class="text-lg font-bold text-white mb-2">Verified Leaderboard</h2>
                <p class="text-sm text-gray-400 leading-relaxed">
                    Compare your fastest times against other cubers on a moderated leaderboard built for fair
                    competition.
                </p>
            </div>
        </div>

        {{-- Call to Action --}}
        <div
            class="bg-gray-800/60 border border-gray-700 rounded-2xl p-6 md:p-8 flex flex-col sm:flex-row items-center justify-between gap-6">
            <div>
                <h2 class="text-xl font-bold text-white">Ready to start solving?</h2>
                <p class="text-sm text-gray-400 mt-1">Jump into the algorithm library or test your speed on the
                    timer.</p>
            </div>

            <div class="flex flex-wrap gap-4">
                <a href="{{ route('moveset.index') }}"
                   class="px-6 py-3 bg-[#B71234] text-white rounded-lg font-semibold shadow-lg shadow-[#B71234]/20 hover:bg-[#FFD500] hover:text-gray-900 transition-colors">
                    Browse Movesets
                </a>
                <a href="{{ route('timer') }}"
                   class="px-6 py-3 bg-gray-700 text-white border border-gray-600 rounded-lg font-semibold hover:bg-gray-600 transition-colors">
                    Open Timer
                </a>
            </div>
        </div>

    </main>
</x-layout>
