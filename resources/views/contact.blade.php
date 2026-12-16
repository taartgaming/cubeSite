<x-layout title="Contact">
    <main class="max-w-4xl mx-auto p-6">

        {{-- Header Card --}}
        <div class="bg-gray-800 border border-gray-700 rounded-2xl p-8 md:p-10 shadow-2xl mb-8">
            <span
                class="inline-block bg-[#FFD500]/10 text-[#FFD500] border border-[#FFD500]/30 px-3 py-1 rounded-full font-semibold text-xs uppercase tracking-wider mb-4">
                Get in Touch
            </span>

            <h1 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight mb-3">
                Contact
            </h1>

            <p class="text-base text-gray-400 leading-relaxed">
                Found a bug, have a suggestion for a new moveset, or just want to talk about speedcubing? Reach out
                directly using the details below.
            </p>
        </div>

        {{-- Contact Info Cards (Subtle Rubik's Color Top Accents) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            {{-- Email --}}
            <div class="bg-gray-800 border border-gray-700 border-t-4 border-t-[#0045AD] rounded-xl p-6 shadow-lg">
                <div class="flex items-center gap-3 mb-2">
                    <svg class="w-5 h-5 text-[#4d8dff]" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <h2 class="text-lg font-bold text-white">Email</h2>
                </div>
                <a href="mailto:contact@milvaltch.online"
                   class="text-sm text-gray-300 hover:text-[#FFD500] transition-colors break-all">
                    contact@milvaltch.online
                </a>
            </div>

            {{-- GitHub --}}
            <div class="bg-gray-800 border border-gray-700 border-t-4 border-t-[#009B48] rounded-xl p-6 shadow-lg">
                <div class="flex items-center gap-3 mb-2">
                    <svg class="w-5 h-5 text-[#00c45b]" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"></path>
                    </svg>
                    <h2 class="text-lg font-bold text-white">GitHub</h2>
                </div>
                <a href="https://github.com/TaartGaming" target="_blank" rel="noopener noreferrer"
                   class="text-sm text-gray-300 hover:text-[#FFD500] transition-colors break-all">
                    github.com/TaartGaming
                </a>
            </div>

            {{-- LinkedIn --}}
            <div class="bg-gray-800 border border-gray-700 border-t-4 border-t-[#0A66C2] rounded-xl p-6 shadow-lg">
                <div class="flex items-center gap-3 mb-2">
                    <svg class="w-5 h-5 text-[#378FE9]" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                    </svg>
                    <h2 class="text-lg font-bold text-white">LinkedIn</h2>
                </div>
                <a href="https://www.linkedin.com/in/milan-tchiengua-20821032b/" target="_blank"
                   rel="noopener noreferrer"
                   class="text-sm text-gray-300 hover:text-[#FFD500] transition-colors break-all">
                    milan-tchiengua
                </a>
            </div>
        </div>

        {{-- Back to Site Card --}}
        <div
            class="bg-gray-800/60 border border-gray-700 rounded-2xl p-6 md:p-8 flex flex-col sm:flex-row items-center justify-between gap-6">
            <div>
                <h2 class="text-xl font-bold text-white">Want to keep cubing?</h2>
                <p class="text-sm text-gray-400 mt-1">Head back to the algorithm library or start a new session on the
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
