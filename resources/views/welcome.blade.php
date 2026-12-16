<x-layout title="Home">
    <div class="mx-auto flex max-w-6xl flex-col gap-8 px-4 py-10 text-[#F5F6F2] sm:px-6 lg:px-8">
        <header class="flex flex-col gap-4 rounded-lg border border-[#3A424C] bg-[#181C21] p-6 shadow-[5px_5px_0_rgba(40,116,208,0.35)] sm:p-10">
            <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#F4C430]">Welcome to the cube site</p>
            <h1 class="text-4xl font-black tracking-tight text-[#2874D0] sm:text-5xl">Learn the language of cubing</h1>
            <p class="max-w-3xl text-lg leading-relaxed text-[#AEB6C1]">
                Cubing is about solving a scrambled cube by making a sequence of turns. Those turns are written as
                short letter-based algorithms, so you can learn, share, and practice the same moves.
            </p>
            <a href="{{ route('notation') }}" class="w-fit rounded border-2 border-[#F5F6F2] bg-[#2874D0] px-5 py-3 font-bold text-[#F5F6F2] shadow-[3px_3px_0_#D62839] transition-colors hover:bg-[#F4C430] hover:text-[#101214]">
                Explore the cube notation guide
            </a>
        </header>

        <section class="flex flex-col gap-4" aria-labelledby="examples-heading">
            <div class="flex flex-col gap-2">
                <h2 id="examples-heading" class="text-2xl font-black">Two quick examples</h2>
                <p class="text-[#AEB6C1]">Read each sequence from left to right. A prime mark means turn that face the opposite way.</p>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <article class="flex flex-col gap-3 rounded-lg border border-[#3A424C] bg-[#181C21] p-6">
                    <h3 class="font-bold text-[#F5F6F2]">A short practice sequence</h3>
                    <code class="text-2xl font-black tracking-wider text-[#F4C430]">R U R' U'</code>
                    <p class="leading-relaxed text-[#AEB6C1]">Turn the right face, then the top face, then undo each turn in reverse order.</p>
                </article>
                <article class="flex flex-col gap-3 rounded-lg border border-[#3A424C] bg-[#181C21] p-6">
                    <h3 class="font-bold text-[#F5F6F2]">A longer example</h3>
                    <code class="text-2xl font-black tracking-wider text-[#F4C430]">F R U R' U' F'</code>
                    <p class="leading-relaxed text-[#AEB6C1]">This combines front, right, and top turns. The final <code>F'</code> reverses the opening <code>F</code>.</p>
                </article>
            </div>
        </section>

        <p class="text-sm text-[#AEB6C1]">
            New to the letters and symbols? <a href="{{ route('notation') }}" class="font-bold text-[#F4C430] underline decoration-[#2874D0] underline-offset-4 hover:text-[#F5F6F2]">Open the full notation guide</a>.
        </p>
    </div>
</x-layout>
