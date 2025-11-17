<x-guest-layout>
    <div class="relative min-h-[88vh] grid place-items-center overflow-hidden">
        <!-- <img
            src="{{ asset('images/hero-sindang-restu.jpg') }}"
            alt="Sindang Restu"
            class="absolute inset-0 w-full h-full object-cover"
        />
        <div class="absolute inset-0 bg-slate-900/60"></div> -->

        {{-- Card --}}
        <div class="relative w-full max-w-md mx-auto px-6">
            <div class="rounded-2xl bg-white/95 dark:bg-slate-900/85 backdrop-blur shadow-xl border border-white/20 overflow-hidden">
                {{-- Header brand: gradasi brand (fallback hex) --}}
                <div class="px-6 py-5 bg-gradient-to-r from-[#118EEE] to-[#0D64B8] text-white">
                    <div class="flex items-center gap-3">
                        @if (View::exists('components.application-logo'))
                            <x-application-logo class="w-9 h-9 text-white/95" />
                        @else
                            <span class="inline-block w-9 h-9 rounded-xl bg-white/20"></span>
                        @endif
                        <div>
                            <p class="text-xs uppercase tracking-widest opacity-90">Villa &amp; Glamping</p>
                            <h1 class="text-lg font-semibold">Sindang Restu</h1>
                        </div>
                    </div>
                </div>

                {{-- Session Status --}}
                <div class="px-6 pt-6">
                    <x-auth-session-status class="mb-4" :status="session('status')" />
                </div>

                {{-- Form --}}
                <form method="POST" action="{{ route('login') }}" class="px-6 pb-6">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <x-input-label for="email" :value="__('Email')" class="text-slate-700 dark:text-slate-200" />
                        <x-text-input
                            id="email"
                            class="block mt-1 w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:border-[#118EEE] focus:ring-[#118EEE]"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="you@example.com"
                        />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    {{-- Password --}}
                    <div class="mt-4">
                        <x-input-label for="password" :value="__('Password')" class="text-slate-700 dark:text-slate-200" />
                        <x-text-input
                            id="password"
                            class="block mt-1 w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:border-[#118EEE] focus:ring-[#118EEE]"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                        />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    {{-- Remember + Forgot --}}
                    <div class="flex items-center justify-between mt-4">
                        <label for="remember_me" class="inline-flex items-center gap-2 select-none">
                            <input
                                id="remember_me"
                                type="checkbox"
                                class="rounded-md border-slate-300 dark:border-slate-600 text-[#118EEE] focus:ring-[#118EEE]"
                                name="remember"
                            >
                            <span class="text-sm text-slate-600 dark:text-slate-300">{{ __('Remember me') }}</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a
                                class="text-sm font-medium text-white/90 hover:text-white underline underline-offset-4"
                                href="{{ route('password.request') }}"
                            >
                                {{ __('Forgot your password?') }}
                            </a>
                        @endif
                    </div>

                    {{-- Actions --}}
                    <div class="mt-6 flex items-center justify-between">
                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-slate-800 dark:hover:text-white underline underline-offset-4"
                            >
                                {{ __('Create an account') }}
                            </a>
                        @else
                            <span></span>
                        @endif

                        <x-primary-button
                            class="ms-3 inline-flex items-center justify-center rounded-xl bg-[#118EEE] px-5 py-2.5 font-semibold text-white shadow-[0_10px_30px_rgba(17,142,238,0.25)] hover:bg-[#0D64B8] focus:outline-none focus:ring-2 focus:ring-[#118EEE] focus:ring-offset-2"
                        >
                            {{ __('Log in') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>

            {{-- Info kecil --}}
            <p class="mt-4 text-center text-xs text-white/80">
                By continuing, you agree to our Terms &amp; Privacy Policy.
            </p>
        </div>
    </div>
</x-guest-layout>
