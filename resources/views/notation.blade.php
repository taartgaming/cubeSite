<x-layout title="Cube notation guide">
    <div class="mx-auto flex max-w-6xl flex-col gap-8 px-4 py-10 text-[#F5F6F2] sm:px-6 lg:px-8">
        <header class="flex flex-col gap-4 rounded-lg border border-[#3A424C] bg-[#181C21] p-6 shadow-[5px_5px_0_rgba(40,116,208,0.35)] sm:p-10">
            <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#F4C430]">Beginner's guide</p>
            <h1 class="text-4xl font-black tracking-tight text-[#2874D0] sm:text-5xl">How to read cube notation</h1>
            <p class="max-w-3xl text-lg leading-relaxed text-[#AEB6C1]">
                Algorithms are written as a series of letters. Each letter tells you which face or layer to turn;
                a small mark after it tells you which direction or how far to turn.
            </p>
        </header>

        <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_22rem] lg:items-start">
            <div class="order-2 flex flex-col gap-8 lg:order-1">
                <section class="flex flex-col gap-4" aria-labelledby="face-turns-heading">
            <div class="flex flex-col gap-2">
                <h2 id="face-turns-heading" class="text-2xl font-black">The six faces</h2>
                <p class="text-[#AEB6C1]">Use these uppercase letters for a turn of one outer face.</p>
            </div>
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['U', 'Up', 'The top face'],
                    ['D', 'Down', 'The bottom face'],
                    ['L', 'Left', 'The left face'],
                    ['R', 'Right', 'The right face'],
                    ['F', 'Front', 'The face looking toward you'],
                    ['B', 'Back', 'The face looking away from you'],
                ] as [$move, $name, $description])
                    <div class="flex items-center gap-4 rounded-lg border border-[#3A424C] bg-[#181C21] p-4">
                        <code class="flex h-12 w-12 shrink-0 items-center justify-center rounded border border-[#F4C430] bg-[#20262D] text-2xl font-black text-[#F4C430]">{{ $move }}</code>
                        <div class="flex flex-col gap-1">
                            <h3 class="font-bold">{{ $name }}</h3>
                            <p class="text-sm text-[#AEB6C1]">{{ $description }}</p>
                            <button type="button" data-notation-move="{{ $move }}" class="w-fit rounded border border-[#3A424C] px-3 py-1 text-xs font-bold text-[#F4C430] hover:border-[#F4C430]">Play {{ $move }}</button>
                        </div>
                    </div>
                @endforeach
            </div>
            <p class="rounded-lg border border-[#3A424C] bg-[#181C21] p-4 leading-relaxed text-[#AEB6C1]">
                <strong class="text-[#F5F6F2]">Which way is clockwise?</strong>
                Look directly at the face you are turning. A plain letter, like <code class="font-bold text-[#F4C430]">R</code>,
                means turn that face clockwise from that viewpoint. The opposite direction is written with a prime mark.
            </p>
                </section>

                <section class="flex flex-col gap-4" aria-labelledby="modifiers-heading">
            <div class="flex flex-col gap-2">
                <h2 id="modifiers-heading" class="text-2xl font-black">Direction and number of turns</h2>
                <p class="text-[#AEB6C1]">The mark goes immediately after the face letter.</p>
            </div>
            <div class="grid gap-3 md:grid-cols-3">
                <div class="flex flex-col gap-2 rounded-lg border border-[#3A424C] bg-[#181C21] p-5">
                    <code class="text-2xl font-black text-[#F4C430]">R</code>
                    <h3 class="font-bold">Quarter turn</h3>
                    <p class="text-sm leading-relaxed text-[#AEB6C1]">Turn the right face clockwise by 90 degrees.</p>
                    <button type="button" data-notation-move="R" class="w-fit rounded border border-[#3A424C] px-3 py-1 text-xs font-bold text-[#F4C430] hover:border-[#F4C430]">Play R</button>
                </div>
                <div class="flex flex-col gap-2 rounded-lg border border-[#3A424C] bg-[#181C21] p-5">
                    <code class="text-2xl font-black text-[#F4C430]">R'</code>
                    <h3 class="font-bold">Prime (inverse)</h3>
                    <p class="text-sm leading-relaxed text-[#AEB6C1]">Turn the right face counterclockwise by 90 degrees. The mark is read as “prime”.</p>
                    <button type="button" data-notation-move="R'" class="w-fit rounded border border-[#3A424C] px-3 py-1 text-xs font-bold text-[#F4C430] hover:border-[#F4C430]">Play R'</button>
                </div>
                <div class="flex flex-col gap-2 rounded-lg border border-[#3A424C] bg-[#181C21] p-5">
                    <code class="text-2xl font-black text-[#F4C430]">R2</code>
                    <h3 class="font-bold">Half turn</h3>
                    <p class="text-sm leading-relaxed text-[#AEB6C1]">Turn the right face by 180 degrees. A prime after 2, as in <code>R2'</code>, has the same result.</p>
                    <button type="button" data-notation-move="R2" class="w-fit rounded border border-[#3A424C] px-3 py-1 text-xs font-bold text-[#F4C430] hover:border-[#F4C430]">Play R2</button>
                </div>
            </div>
                </section>

                <section class="flex flex-col gap-4" aria-labelledby="other-moves-heading">
            <div class="flex flex-col gap-2">
                <h2 id="other-moves-heading" class="text-2xl font-black">Wide turns, slices, and rotations</h2>
                <p class="text-[#AEB6C1]">These moves turn more than just one outer face.</p>
            </div>
            <div class="grid gap-3 md:grid-cols-3">
                <div class="flex flex-col gap-3 rounded-lg border border-[#3A424C] bg-[#181C21] p-5">
                    <code class="text-xl font-black text-[#F4C430]">r &nbsp; or &nbsp; Rw</code>
                    <h3 class="font-bold">Wide turn</h3>
                    <p class="text-sm leading-relaxed text-[#AEB6C1]">Turn the right face and the layer next to it together. Lowercase <code>r l u d f b</code> means the same as <code>Rw Lw Uw Dw Fw Bw</code>: the matching outer face plus its neighboring layer.</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach (['r', 'l', 'u', 'd', 'f', 'b'] as $move)
                            <button type="button" data-notation-move="{{ $move }}" class="rounded border border-[#3A424C] px-3 py-1 text-xs font-bold text-[#F4C430] hover:border-[#F4C430]">Play {{ $move }}</button>
                        @endforeach
                    </div>
                </div>
                <div class="flex flex-col gap-3 rounded-lg border border-[#3A424C] bg-[#181C21] p-5">
                    <code class="text-xl font-black text-[#F4C430]">M &nbsp; E &nbsp; S</code>
                    <h3 class="font-bold">Middle slices</h3>
                    <p class="text-sm leading-relaxed text-[#AEB6C1]"><code>M</code> turns the slice between L and R (like L), <code>E</code> the slice between U and D (like D), and <code>S</code> the slice between F and B (like F).</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach (['M', 'E', 'S'] as $move)
                            <button type="button" data-notation-move="{{ $move }}" class="rounded border border-[#3A424C] px-3 py-1 text-xs font-bold text-[#F4C430] hover:border-[#F4C430]">Play {{ $move }}</button>
                        @endforeach
                    </div>
                </div>
                <div class="flex flex-col gap-3 rounded-lg border border-[#3A424C] bg-[#181C21] p-5">
                    <code class="text-xl font-black text-[#F4C430]">x &nbsp; y &nbsp; z</code>
                    <h3 class="font-bold">Cube rotations</h3>
                    <p class="text-sm leading-relaxed text-[#AEB6C1]">Rotate the whole cube as if turning <code>R</code>, <code>U</code>, or <code>F</code>, respectively. Add <code>'</code> or <code>2</code> for the reverse or a half rotation.</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach (['x', 'y', 'z'] as $move)
                            <button type="button" data-notation-move="{{ $move }}" class="rounded border border-[#3A424C] px-3 py-1 text-xs font-bold text-[#F4C430] hover:border-[#F4C430]">Play {{ $move }}</button>
                        @endforeach
                    </div>
                </div>
            </div>
            <p class="rounded-lg border border-[#3A424C] bg-[#181C21] p-4 text-sm leading-relaxed text-[#AEB6C1]">
                <strong class="text-[#F5F6F2]">Case matters:</strong>
                <code class="font-bold text-[#F4C430]">R</code> turns only the right outer face;
                <code class="font-bold text-[#F4C430]">r</code> turns the right face and its neighboring layer.
                A prime also works on wide and slice moves, for example <code class="font-bold text-[#F4C430]">r'</code> or <code class="font-bold text-[#F4C430]">M'</code>.
            </p>
                </section>

                <section class="flex flex-col gap-4 rounded-lg border border-[#3A424C] bg-[#181C21] p-6 sm:p-8" aria-labelledby="example-heading">
            <div class="flex flex-col gap-2">
                <h2 id="example-heading" class="text-2xl font-black">Reading an algorithm</h2>
                <p class="text-[#AEB6C1]">Do each move in order, from left to right. Spaces separate moves. Play the full example or select a move above to watch it on its own.</p>
            </div>
            <code class="block overflow-x-auto rounded border border-[#3A424C] bg-[#101214] p-4 text-lg font-bold tracking-wider text-[#F4C430] sm:text-2xl">R U R' U'</code>
            <button type="button" data-notation-move="R U R' U'" class="w-fit rounded border border-[#3A424C] px-4 py-2 text-sm font-bold text-[#F4C430] hover:border-[#F4C430]">Play full example</button>
            <ol class="grid gap-3 text-sm leading-relaxed text-[#AEB6C1] sm:grid-cols-2">
                <li><span class="font-bold text-[#F5F6F2]">1. <code>R</code></span> — turn the right face clockwise.</li>
                <li><span class="font-bold text-[#F5F6F2]">2. <code>U</code></span> — turn the top face clockwise.</li>
                <li><span class="font-bold text-[#F5F6F2]">3. <code>R'</code></span> — turn the right face counterclockwise.</li>
                <li><span class="font-bold text-[#F5F6F2]">4. <code>U'</code></span> — turn the top face counterclockwise.</li>
            </ol>
                </section>
            </div>

            <aside class="sticky top-24 z-0 order-1 flex flex-col gap-3 rounded-lg border border-[#3A424C] bg-[#181C21] p-4 shadow-[5px_5px_0_rgba(40,116,208,0.35)] lg:top-20 lg:order-2" aria-labelledby="move-preview-heading">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 id="move-preview-heading" class="font-bold">Interactive 3D preview</h2>
                    <p class="text-sm text-[#AEB6C1]">Move: <code id="notation-current-move" class="font-bold text-[#F4C430]">R</code></p>
                </div>
                <twisty-player id="notation-player" class="h-32 w-full sm:h-44" puzzle="3x3x3" alg="R" hint-facelets="none" background="none" control-panel="none" tempo-scale="1"></twisty-player>
                <p class="text-xs leading-relaxed text-[#AEB6C1]">Choose any Play button to see that move animated here.</p>
            </aside>
        </div>
    </div>
</x-layout>
