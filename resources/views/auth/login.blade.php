<x-guest-layout>
    <div class="mb-6">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#F4C430]">Welcome back</p>
        <h1 class="mt-2 text-3xl font-black text-[#F5F6F2]">Log in</h1>
        <p class="mt-2 text-sm text-[#AEB6C1]">Pick up where your next solve begins.</p>
    </div>

    <x-auth-session-status class="mb-5 rounded border border-[#2874D0] bg-[#2874D0]/10 p-3 text-sm text-[#F5F6F2] dark:text-[#F5F6F2]" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" class="text-[#F5F6F2] dark:text-[#F5F6F2]" />
            <x-text-input id="email" class="mt-2 block w-full border-[#3A424C] bg-[#20262D] px-4 py-3 text-[#F5F6F2] placeholder:text-[#AEB6C1] focus:border-[#F4C430] focus:ring-[#2874D0] dark:border-[#3A424C] dark:bg-[#20262D] dark:text-[#F5F6F2] dark:focus:border-[#F4C430] dark:focus:ring-[#2874D0]" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-[#D62839] dark:text-[#D62839]" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" class="text-[#F5F6F2] dark:text-[#F5F6F2]" />
            <x-text-input id="password" class="mt-2 block w-full border-[#3A424C] bg-[#20262D] px-4 py-3 text-[#F5F6F2] placeholder:text-[#AEB6C1] focus:border-[#F4C430] focus:ring-[#2874D0] dark:border-[#3A424C] dark:bg-[#20262D] dark:text-[#F5F6F2] dark:focus:border-[#F4C430] dark:focus:ring-[#2874D0]" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-[#D62839] dark:text-[#D62839]" />
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-[#3A424C] bg-[#20262D] text-[#F4C430] shadow-sm focus:ring-[#2874D0] focus:ring-offset-[#181C21]" name="remember">
                <span class="ms-2 text-sm text-[#AEB6C1]">{{ __('Remember me') }}</span>
            </label>
            @if (Route::has('password.request'))
                <a class="text-sm font-semibold text-[#F4C430] underline decoration-[#2874D0] underline-offset-4 transition-colors hover:text-[#F5F6F2] focus:outline-none focus:ring-2 focus:ring-[#2874D0]" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <x-primary-button class="w-full justify-center border-2 border-[#F5F6F2] bg-[#2874D0] px-5 py-3 text-sm font-bold text-[#F5F6F2] shadow-[3px_3px_0_#F4C430] transition-colors hover:bg-[#F4C430] hover:text-[#101214] focus:ring-[#F4C430] focus:ring-offset-2 focus:ring-offset-[#181C21] dark:bg-[#2874D0] dark:text-[#F5F6F2] dark:hover:bg-[#F4C430] dark:hover:text-[#101214] dark:focus:ring-offset-[#181C21] !bg-[#2874D0] !text-[#F5F6F2] hover:!bg-[#F4C430] hover:!text-[#101214]">
                {{ __('Log in') }}
        </x-primary-button>
    </form>

    <p class="mt-6 border-t border-[#3A424C] pt-5 text-center text-sm text-[#AEB6C1]">
        New to Cube Practice?
        <a href="{{ route('register') }}" class="font-bold text-[#F4C430] underline decoration-[#2874D0] underline-offset-4 hover:text-[#F5F6F2]">Create an account</a>
    </p>
</x-guest-layout>
