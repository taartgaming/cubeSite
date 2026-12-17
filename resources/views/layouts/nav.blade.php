<nav x-data="{ open: false }" class="sticky top-0 z-10 border-b-4 border-[#2874D0] bg-[#181C21] p-4 text-[#AEB6C1] sm:px-6">
    <div class="mx-auto flex max-w-[2200px] items-center justify-between gap-4">
        <x-link class="shrink-0 transition-colors" href="{{ route('home') }}"
                :active="request()->routeIs('home')">
            <img
                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT0oqda_O2TzcKlOR1Nit_c5bJAN8W4DglMmz_EsLSjIA&s=10"
                class="h-9 w-auto object-contain sm:h-10"
                alt="Home Logo">
        </x-link>

        <div class="hidden items-center gap-5 font-bold lg:flex">
            <x-link class="transition-colors" href="{{ route('notation') }}" :active="request()->routeIs('notation')">Notation</x-link>
            <x-link class="transition-colors" href="{{ route('contact') }}" :active="request()->routeIs('contact')">Contact</x-link>
            <x-link class="transition-colors" href="{{ route('about') }}" :active="request()->routeIs('about')">About us</x-link>
            <x-link class="transition-colors" href="{{ route('moveset.index') }}" :active="request()->routeIs('moveset.index', 'moveset.show')">Movesets</x-link>
            <x-link class="transition-colors" href="{{ route('moveset.trainer') }}" :active="request()->routeIs('moveset.trainer')">Trainer</x-link>
            <x-link class="transition-colors" href="{{ route('timer') }}" :active="request()->routeIs('timer')">Timed run</x-link>
        </div>

        <div class="hidden items-center gap-3 lg:flex">
            @guest
                <x-link href="{{ route('login') }}" class="rounded border-2 border-[#F5F6F2] bg-[#D62839] px-4 py-2 font-bold text-[#F5F6F2] shadow-[3px_3px_0_#2874D0] transition-colors hover:bg-[#F4C430] hover:text-[#101214]">Login</x-link>
                <x-link href="{{ route('register') }}" class="rounded border-2 border-[#F5F6F2] bg-[#D62839] px-4 py-2 font-bold text-[#F5F6F2] shadow-[3px_3px_0_#2874D0] transition-colors hover:bg-[#F4C430] hover:text-[#101214]">Register</x-link>
            @else
                <x-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard', 'profile.edit')" class="rounded border-2 border-[#F5F6F2] bg-[#2874D0] px-4 py-2 font-bold text-[#F5F6F2] shadow-[3px_3px_0_#D62839] transition-colors hover:bg-[#F4C430] hover:text-[#101214]">
                    {{ auth()->user()->name }}
                </x-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded border-2 border-[#F5F6F2] bg-[#D62839] px-4 py-2 font-bold text-[#F5F6F2] shadow-[3px_3px_0_#2874D0] transition-colors hover:bg-[#F4C430] hover:text-[#101214]">Log out</button>
                </form>
            @endguest
        </div>

        <button
            type="button"
            class="inline-flex items-center justify-center rounded border border-[#3A424C] p-2 text-[#F5F6F2] hover:border-[#F4C430] focus:outline-none focus:ring-2 focus:ring-[#2874D0] lg:hidden"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-controls="mobile-navigation"
            aria-label="Toggle navigation menu"
        >
            <svg x-show="!open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <svg x-show="open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <div id="mobile-navigation" x-show="open" x-transition class="mt-4 border-t border-[#3A424C] pt-3 lg:hidden">
        <div class="flex flex-col gap-1 font-bold">
            <x-link @click="open = false" class="rounded px-3 py-2 transition-colors hover:bg-[#20262D]" href="{{ route('home') }}" :active="request()->routeIs('home')">Home</x-link>
            <x-link @click="open = false" class="rounded px-3 py-2 transition-colors hover:bg-[#20262D]" href="{{ route('notation') }}" :active="request()->routeIs('notation')">Notation</x-link>
            <x-link @click="open = false" class="rounded px-3 py-2 transition-colors hover:bg-[#20262D]" href="{{ route('contact') }}" :active="request()->routeIs('contact')">Contact</x-link>
            <x-link @click="open = false" class="rounded px-3 py-2 transition-colors hover:bg-[#20262D]" href="{{ route('about') }}" :active="request()->routeIs('about')">About us</x-link>
            <x-link @click="open = false" class="rounded px-3 py-2 transition-colors hover:bg-[#20262D]" href="{{ route('moveset.index') }}" :active="request()->routeIs('moveset.index', 'moveset.show')">Movesets</x-link>
            <x-link @click="open = false" class="rounded px-3 py-2 transition-colors hover:bg-[#20262D]" href="{{ route('moveset.trainer') }}" :active="request()->routeIs('moveset.trainer')">Trainer</x-link>
            <x-link @click="open = false" class="rounded px-3 py-2 transition-colors hover:bg-[#20262D]" href="{{ route('timer') }}" :active="request()->routeIs('timer')">Timed run</x-link>

            @guest
                <div class="mt-2 grid grid-cols-2 gap-2 border-t border-[#3A424C] pt-3">
                    <x-link @click="open = false" href="{{ route('login') }}" class="rounded border-2 border-[#F5F6F2] bg-[#D62839] px-4 py-2 text-center text-[#F5F6F2] shadow-[3px_3px_0_#2874D0]">Login</x-link>
                    <x-link @click="open = false" href="{{ route('register') }}" class="rounded border-2 border-[#F5F6F2] bg-[#D62839] px-4 py-2 text-center text-[#F5F6F2] shadow-[3px_3px_0_#2874D0]">Register</x-link>
                </div>
            @else
                <div class="mt-2 border-t border-[#3A424C] pt-3">
                    <x-link @click="open = false" href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard', 'profile.edit')" class="block rounded px-3 py-2 text-[#F5F6F2] hover:bg-[#20262D]">
                        {{ auth()->user()->name }} · Dashboard
                    </x-link>
                    <form method="POST" action="{{ route('logout') }}" class="mt-1">
                        @csrf
                        <button type="submit" class="w-full rounded px-3 py-2 text-left font-bold hover:bg-[#20262D]">Log out</button>
                    </form>
                </div>
            @endguest
        </div>
    </div>
</nav>
