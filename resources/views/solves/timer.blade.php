<x-layout title="timer">
    <div class="min-h-[calc(100vh-5rem)] w-full bg-[#101214] px-4 py-6 text-[#F5F6F2] sm:px-6 lg:px-8">
        <div class="mx-auto grid max-w-[2200px] items-start gap-4 sm:gap-6 xl:grid-cols-[18rem_minmax(28rem,1fr)_18rem]">
            <aside class="order-2 xl:order-1">
                <details data-timer-dropdown class="group">
                    <summary class="mb-3 flex cursor-pointer list-none items-center justify-between rounded-lg border border-[#3A424C] bg-[#181C21] px-5 py-4 font-bold text-[#F5F6F2] marker:hidden">
                        Session, stats & records
                        <svg class="h-5 w-5 text-[#2874D0] transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="space-y-4">
                <section class="rounded-lg border border-[#3A424C] bg-[#181C21] p-5">
                    <p class="text-xs uppercase tracking-[0.2em] text-[#AEB6C1]">Session</p>
                    <div class="mt-4 grid grid-cols-2 gap-2">
                        <button data-session-size="1" class="session-size rounded border border-[#3A424C] py-2 font-bold">1</button>
                        <button data-session-size="3" class="session-size rounded border border-[#3A424C] py-2 font-bold">Best of 3</button>
                        <button data-session-size="5" class="session-size rounded border border-[#3A424C] py-2 font-bold col-span-2">Best of 5</button>
                    </div>
                    <label class="mt-5 flex items-center justify-between border-t border-[#3A424C] pt-4 text-sm">
                        <span>Personal times</span>
                        <input id="personal-toggle" type="checkbox" checked class="rounded border-[#3A424C] bg-[#101214] text-[#2874D0]">
                    </label>
                </section>

                <section class="rounded-lg border border-[#3A424C] bg-[#181C21] p-5">
                    <p class="text-xs uppercase tracking-[0.2em] text-[#AEB6C1]">Session stats</p>
                    <dl class="mt-4 space-y-3">
                        <div class="flex justify-between"><dt>Solves</dt><dd id="session-count" class="font-mono font-bold">0</dd></div>
                        <div class="flex justify-between"><dt>Mean</dt><dd id="session-mean" class="font-mono font-bold">-</dd></div>
                        <div class="flex justify-between"><dt>Best</dt><dd id="session-best" class="font-mono font-bold text-[#F4C430]">-</dd></div>
                        <div class="flex justify-between"><dt>Current avg</dt><dd id="session-average" class="font-mono font-bold text-[#2874D0]">-</dd></div>
                    </dl>
                </section>

                <section id="personal-panel" class="rounded-lg border border-[#3A424C] bg-[#181C21] p-5">
                    <p class="text-xs uppercase tracking-[0.2em] text-[#AEB6C1]">My records</p>
                    <dl class="mt-4 space-y-3">
                        <div class="flex justify-between"><dt>Personal best</dt><dd class="font-mono font-bold text-[#F4C430]">{{ $personalBest ? number_format($personalBest / 1000, 2).'s' : '-' }}</dd></div>
                        <div class="flex justify-between"><dt>Mean</dt><dd class="font-mono font-bold">{{ $personalAverage ? number_format($personalAverage / 1000, 2).'s' : '-' }}</dd></div>
                        <div class="flex justify-between"><dt>Saved solves</dt><dd class="font-mono font-bold">{{ $personalSolves->count() }}</dd></div>
                    </dl>
                </section>

                <section class="rounded-lg border border-[#3A424C] bg-[#181C21] p-5">
                    <p class="text-xs uppercase tracking-[0.2em] text-[#AEB6C1]">Medals</p>
                    <div id="timer-medals" class="mt-4 grid grid-cols-4 gap-2">
                        @php
                            $earnedSlugs = $medals->pluck('slug')->all();
                            $medalItems = [
                                'first-solve' => ['1', 'First solve'],
                                'ten-solves' => ['10', '10 solves'],
                                'fifty-solves' => ['50', '50 solves'],
                                'sub-60' => ['60', 'Sub-60'],
                                'sub-30' => ['30', 'Sub-30'],
                                'sub-20' => ['20', 'Sub-20'],
                                'sub-15' => ['15', 'Sub-15'],
                                'personal-best' => ['PB', 'Personal best'],
                            ];
                        @endphp
                        @foreach ($medalItems as $slug => [$short, $label])
                            <div data-medal-slug="{{ $slug }}" title="{{ $label }}" class="aspect-square rounded-full border-2 {{ in_array($slug, $earnedSlugs, true) ? 'border-[#F4C430] bg-[#EF8B2C] text-[#101214]' : 'border-[#3A424C] bg-[#20262D] text-[#3A424C]' }} flex items-center justify-center text-xs font-black" aria-label="{{ $label }} {{ in_array($slug, $earnedSlugs, true) ? 'earned' : 'locked' }}">{{ $short }}</div>
                        @endforeach
                    </div>
                </section>
                    </div>
                </details>
            </aside>

            <section class="order-1 flex min-h-[calc(100svh-8rem)] flex-col items-center justify-center text-center xl:order-2">
                <div class="mb-6 w-full max-w-4xl">
                    <div class="mb-3 flex items-center justify-between gap-3">
                        <h2 class="text-sm uppercase tracking-widest text-[#AEB6C1]">Scramble</h2>
                        <button id="copy-scramble" class="text-xs uppercase tracking-wider text-[#2874D0] hover:text-[#F4C430]">Copy</button>
                    </div>
                    <p id="scramble-display" class="min-h-[5.5rem] text-2xl font-bold leading-relaxed tracking-wide text-[#F4C430] md:text-4xl">Loading scramble...</p>
                    <button id="retry-scramble" type="button" class="mt-3 hidden rounded border border-[#3A424C] bg-[#181C21] px-4 py-2 text-sm font-bold hover:border-[#2874D0]">Try again</button>
                </div>

                <div id="timer-touch-control" role="button" tabindex="0" aria-label="Tap to start or stop the timer" class="cursor-pointer select-none touch-manipulation rounded-lg px-4 py-2 outline-none transition-colors hover:bg-[#181C21] focus-visible:ring-2 focus-visible:ring-[#2874D0]">
                    <h1 id="timer-display" class="text-7xl font-mono font-bold transition-colors duration-200 sm:text-8xl md:text-[11rem]">0.00</h1>
                    <p class="mt-3 text-sm text-[#AEB6C1]">Tap anywhere in this panel to start or stop · Hold <kbd class="rounded border border-[#3A424C] bg-[#20262D] px-2 py-1">Space</kbd> to ready, release to start</p>
                </div>

                <div id="action-area" class="mt-4 flex min-h-16 items-center justify-center gap-3">
                    <button id="save-btn" class="hidden rounded-lg border-2 border-[#F5F6F2] bg-[#2874D0] px-8 py-3 font-bold shadow-[3px_3px_0_#F4C430]">Save solve</button>
                    <button id="plus-two-btn" class="hidden rounded border border-[#3A424C] px-4 py-3 font-bold hover:border-[#F4C430]">+2</button>
                    <button id="dnf-btn" class="hidden rounded border border-[#3A424C] px-4 py-3 font-bold hover:border-[#D62839]">DNF</button>
                    <p id="save-status" class="hidden text-lg font-semibold text-[#2874D0]"></p>
                </div>

                <twisty-player id="scramble-player" class="h-44 w-full max-w-xs" puzzle="3x3x3" experimental-setup-anchor="start" hint-facelets="none" background="none" control-panel="none" tempo-scale="1"></twisty-player>
                <div class="mb-4 flex items-center gap-2">
                    <button id="play-scramble" type="button" class="rounded border border-[#3A424C] bg-[#181C21] px-4 py-2 text-sm font-bold hover:border-[#2874D0]">Play scramble</button>
                    <button id="speed-scramble" type="button" class="rounded border border-[#3A424C] bg-[#181C21] px-4 py-2 text-sm font-bold hover:border-[#F4C430]">Speed: 1x</button>
                </div>
                <section aria-labelledby="session-times-heading" class="mb-5 w-full max-w-md rounded-xl border-2 border-[#2874D0] bg-[#181C21] p-4 text-left shadow-[4px_4px_0_#F4C430]">
                    <div class="mb-3 border-b border-[#3A424C] pb-3">
                        <h2 id="session-times-heading" class="text-sm font-black uppercase tracking-[0.15em] text-[#F4C430]">Session times</h2>
                        <p class="mt-1 text-xs text-[#AEB6C1]">Your solves this session</p>
                    </div>
                    <div id="times-list" class="flex w-full flex-wrap gap-2"></div>
                </section>

                <details data-timer-dropdown class="group mb-5 w-full max-w-3xl rounded-lg border border-[#3A424C] bg-[#181C21] text-left">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-5 py-4 font-bold marker:hidden">
                        <span>
                            <span class="block text-xs uppercase tracking-[0.2em] text-[#AEB6C1]">Computer solution</span>
                            <span id="solve-status" class="mt-1 block text-xs text-[#2874D0]">Waiting for scramble</span>
                        </span>
                        <svg class="h-5 w-5 shrink-0 text-[#2874D0] transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="border-t border-[#3A424C] px-5 py-4">
                        <div class="mb-3 flex justify-end gap-2">
                            <button id="play-solution" type="button" class="rounded border border-[#3A424C] px-3 py-2 text-xs font-bold hover:border-[#2874D0]">Play solution</button>
                            <button id="copy-solution" type="button" class="rounded border border-[#3A424C] px-3 py-2 text-xs font-bold hover:border-[#F4C430]">Copy</button>
                        </div>
                        <p id="solution-display" class="min-h-8 break-words font-mono text-lg font-bold leading-relaxed text-[#F5F6F2]">Calculating solution...</p>
                        <div id="cfop-stages" class="mt-3"></div>
                        <p class="mt-2 text-xs text-[#AEB6C1]">CFOP stages are detected from cube state changes where possible.</p>
                    </div>
                </details>

            </section>

            <aside class="order-3 xl:order-3">
                <details data-timer-dropdown class="group">
                    <summary class="mb-3 flex cursor-pointer list-none items-center justify-between rounded-lg border border-[#3A424C] bg-[#181C21] px-5 py-4 font-bold text-[#F5F6F2] marker:hidden">
                        Leaderboard & history
                        <svg class="h-5 w-5 text-[#2874D0] transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="space-y-4">
                <section class="rounded-lg border border-[#3A424C] bg-[#181C21] p-5">
                    <div class="flex items-end justify-between border-b border-[#3A424C] pb-4">
                        <div><p class="text-xs uppercase tracking-[0.2em] text-[#AEB6C1]">Accepted</p><h2 class="text-xl font-black">Leaderboard</h2></div>
                        <span class="text-2xl font-black text-[#F4C430]">#</span>
                    </div>
                    @forelse($leaderboard as $position => $solve)
                        <div class="flex items-center gap-3 border-b border-[#3A424C] py-3 last:border-b-0">
                            <span class="w-5 font-black {{ $position === 0 ? 'text-[#F4C430]' : 'text-[#AEB6C1]' }}">{{ $position + 1 }}</span>
                            <p class="min-w-0 flex-1 truncate text-sm font-semibold">{{ $solve->user->name ?? 'Unknown' }}</p>
                            <span class="font-mono text-sm font-bold text-[#2874D0]">{{ number_format($solve->time_ms / 1000, 2) }}s</span>
                        </div>
                    @empty
                        <p class="py-6 text-center text-sm text-[#AEB6C1]">No accepted solves yet.</p>
                    @endforelse
                </section>

                <section class="rounded-lg border border-[#3A424C] bg-[#181C21] p-5">
                    <div class="mb-3 flex items-center justify-between"><p class="text-xs uppercase tracking-[0.2em] text-[#AEB6C1]">History</p><button id="clear-session" class="text-xs text-[#D62839]">Clear</button></div>
                    <div id="history-list" class="max-h-72 space-y-2 overflow-y-auto"></div>
                </section>
                    </div>
                </details>
            </aside>
        </div>
    </div>
</x-layout>
