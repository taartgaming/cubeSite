<x-layout title="Algorithm Trainer">
    <main class="mx-auto max-w-5xl px-4 py-10 sm:px-6">
        <div class="mb-8">
            <p class="mb-2 text-sm font-bold uppercase tracking-widest text-[#F4C430]">CFOP practice</p>
            <h1 class="text-4xl font-black text-[#F5F6F2]">Algorithm trainer</h1>
        </div>

        <form method="GET" action="{{ route('moveset.trainer') }}" class="mb-8 flex flex-wrap gap-3">
            <label for="method" class="sr-only">Algorithm category</label>
            <select
                id="method"
                name="method"
                onchange="this.form.submit()"
                class="rounded-lg border border-[#3A424C] bg-[#181C21] px-4 py-3 font-bold text-[#F5F6F2] outline-none focus:border-[#2874D0]"
            >
                <option value="">All CFOP algorithms</option>
                @foreach($methods as $method)
                    <option value="{{ $method->id }}" @selected((string) request('method') === (string) $method->id)>
                        {{ $method->description }}
                    </option>
                @endforeach
            </select>
        </form>

        @if($trainerMovesets->isEmpty())
            <div class="rounded-lg border border-[#3A424C] bg-[#181C21] p-8 text-center text-[#AEB6C1]">
                No algorithms are available in this category.
            </div>
        @else
            <div
                x-data="{
                    moves: {{ Illuminate\Support\Js::from($trainerMovesets->map(fn ($moveset) => [
                        'name' => $moveset->name,
                        'description' => $moveset->description,
                        'algorithm' => $moveset->algorithm,
                        'method' => $moveset->method->description,
                    ])->values()) }},
                    index: 0,
                    revealed: false,
                    init() {
                        this.index = Math.floor(Math.random() * this.moves.length);
                        window.addEventListener('keydown', (event) => {
                            if (event.key === 'ArrowRight') this.next();
                            if (event.key === ' ') {
                                event.preventDefault();
                                this.revealed = !this.revealed;
                            }
                        });
                    },
                    next() {
                        this.index = (this.index + 1) % this.moves.length;
                        this.revealed = false;
                        this.$nextTick(() => this.play());
                    },
                    play() {
                        const player = document.getElementById('trainer-player');
                        player?.setAttribute('alg', this.moves[this.index].algorithm);
                        requestAnimationFrame(() => {
                            player?.jumpToStart?.();
                            player?.play?.();
                        });
                    }
                }"
                x-init="init(); play()"
                class="grid gap-6 lg:grid-cols-[1fr_320px]"
            >
                <section class="rounded-lg border border-[#3A424C] bg-[#181C21] p-6">
                    <twisty-player
                        id="trainer-player"
                        class="mx-auto max-w-md select-none"
                        puzzle="3x3x3"
                        hint-facelets="none"
                        background="none"
                        control-panel="none"
                        tempo-scale="2"
                    ></twisty-player>
                </section>

                <section class="rounded-lg border border-[#3A424C] bg-[#181C21] p-6">
                    <p class="mb-2 text-xs font-bold uppercase tracking-widest text-[#2874D0]" x-text="moves[index].method"></p>
                    <h2 class="mb-3 text-2xl font-black text-[#F5F6F2]" x-text="moves[index].name"></h2>
                    <p class="mb-6 min-h-12 text-[#AEB6C1]" x-text="moves[index].description"></p>

                    <div x-show="revealed" x-cloak class="mb-6 rounded border border-[#F4C430] bg-[#101214] p-4 text-center font-mono text-xl font-bold text-[#F4C430]">
                        <span x-text="moves[index].algorithm"></span>
                    </div>

                    <div class="flex flex-col gap-3">
                        <button
                            type="button"
                            @click="revealed = !revealed"
                            class="rounded border-2 border-[#F5F6F2] bg-[#2874D0] px-4 py-3 font-bold text-[#F5F6F2] shadow-[3px_3px_0_#D62839]"
                        >
                            <span x-text="revealed ? 'Hide algorithm' : 'Reveal algorithm'"></span>
                        </button>
                        <button
                            type="button"
                            @click="next"
                            class="rounded border-2 border-[#F5F6F2] bg-[#181C21] px-4 py-3 font-bold text-[#F5F6F2] shadow-[3px_3px_0_#2874D0]"
                        >
                            Next algorithm
                        </button>
                    </div>
                    <p class="mt-4 text-xs text-[#AEB6C1]">Space: reveal/hide · Right arrow: next</p>
                </section>
            </div>
        @endif
    </main>
</x-layout>
