<x-layouts::auth :title="__('Log in')" max-width="max-w-[430px]">
    <div class="flex flex-col gap-6">
        <!-- Centered Editorial Heading -->
        <div class="text-center">
            <h1 class="text-2xl sm:text-[26px] font-extrabold tracking-tight text-zinc-900 dark:text-white">
                {{ __('CITzen Login') }}
            </h1>
            <p class="mx-auto mt-2 max-w-[300px] text-xs sm:text-[13px] leading-relaxed font-medium text-zinc-500 dark:text-zinc-400">
                Hey, enter your details to sign in to your CIT LMS account
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form
            method="POST"
            action="{{ route('login.store') }}"
            class="flex flex-col gap-3.5"
            x-data="{
                email: @js(old('email', '')),
                showPassword: false,
                capsLock: false,
                submitting: false
            }"
            @submit="submitting = true"
        >
            @csrf

            <!-- Email Input -->
            <div>
                <label for="email" class="sr-only">{{ __('Email Address') }}</label>
                <div
                    class="flex items-center gap-2 rounded-xl border bg-white px-4 py-3 transition-all duration-150 focus-within:border-zinc-900 focus-within:ring-2 focus-within:ring-zinc-900/10 dark:bg-zinc-950/60 dark:focus-within:border-[#F6C468] dark:focus-within:ring-[#F6C468]/15 {{ $errors->has('email') ? 'border-red-500 ring-2 ring-red-500/10' : 'border-zinc-200/90 hover:border-zinc-300 dark:border-zinc-800 dark:hover:border-zinc-700' }}"
                >
                    <input
                        id="email"
                        name="email"
                        type="email"
                        x-model="email"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="Enter Email Address"
                        class="w-full min-w-0 bg-transparent text-sm font-medium text-zinc-900 placeholder-zinc-400 focus:outline-none dark:text-white dark:placeholder-zinc-500"
                    />
                    <button
                        type="button"
                        x-show="email.length > 0"
                        x-cloak
                        @click="email = ''; $nextTick(() => document.getElementById('email').focus())"
                        class="flex size-5 shrink-0 items-center justify-center rounded-full text-zinc-400 transition-colors hover:bg-zinc-100 hover:text-zinc-700 dark:hover:bg-zinc-800 dark:hover:text-zinc-200 cursor-pointer"
                        aria-label="Clear email"
                    >
                        <flux:icon name="x-mark" class="size-3.5" />
                    </button>
                    <span x-show="email.length === 0" class="text-zinc-400 dark:text-zinc-500">
                        <flux:icon name="envelope" class="size-4" />
                    </span>
                </div>
                @error('email')
                    <p class="mt-1.5 flex items-center gap-1 text-xs font-medium text-red-600 dark:text-red-400" role="alert">
                        <flux:icon name="exclamation-circle" class="size-3.5 shrink-0" />
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <!-- Password Input (with inline Hide/Show text like reference) -->
            <div>
                <label for="password" class="sr-only">{{ __('Password') }}</label>
                <div
                    class="flex items-center gap-2 rounded-xl border bg-white px-4 py-3 transition-all duration-150 focus-within:border-zinc-900 focus-within:ring-2 focus-within:ring-zinc-900/10 dark:bg-zinc-950/60 dark:focus-within:border-[#F6C468] dark:focus-within:ring-[#F6C468]/15 {{ $errors->has('password') ? 'border-red-500 ring-2 ring-red-500/10' : 'border-zinc-200/90 hover:border-zinc-300 dark:border-zinc-800 dark:hover:border-zinc-700' }}"
                >
                    <input
                        id="password"
                        name="password"
                        :type="showPassword ? 'text' : 'password'"
                        required
                        autocomplete="current-password"
                        placeholder="Passcode"
                        @keydown="capsLock = $event.getModifierState && $event.getModifierState('CapsLock')"
                        @keyup="capsLock = $event.getModifierState && $event.getModifierState('CapsLock')"
                        @blur="capsLock = false"
                        class="w-full min-w-0 bg-transparent text-sm font-medium text-zinc-900 placeholder-zinc-400 focus:outline-none dark:text-white dark:placeholder-zinc-500"
                    />
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="shrink-0 text-xs font-semibold text-zinc-500 transition-colors hover:text-zinc-900 focus:outline-none dark:text-zinc-400 dark:hover:text-white cursor-pointer"
                        :aria-label="showPassword ? 'Hide password' : 'Show password'"
                    >
                        <span x-text="showPassword ? 'Hide' : 'Show'">Show</span>
                    </button>
                </div>

                <!-- Live Caps Lock Warning -->
                <p
                    x-show="capsLock"
                    x-cloak
                    class="mt-1.5 flex items-center gap-1 text-xs font-medium text-amber-600 dark:text-amber-400"
                    role="status"
                >
                    <flux:icon name="exclamation-triangle" class="size-3.5 shrink-0" />
                    <span>Caps Lock is active</span>
                </p>

                @error('password')
                    <p class="mt-1.5 flex items-center gap-1 text-xs font-medium text-red-600 dark:text-red-400" role="alert">
                        <flux:icon name="exclamation-circle" class="size-3.5 shrink-0" />
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <!-- Remember Me & Forgot Password Row -->
            <div class="flex items-center justify-between gap-2 pt-0.5 text-xs">
                <label class="inline-flex items-center gap-2 font-medium text-zinc-500 dark:text-zinc-400 cursor-pointer select-none">
                    <input
                        type="checkbox"
                        name="remember"
                        {{ old('remember') ? 'checked' : '' }}
                        class="size-3.5 rounded border-zinc-300 accent-[#F6C468] focus:ring-2 focus:ring-[#F6C468]/40 dark:border-zinc-700 dark:bg-zinc-950"
                    />
                    <span>{{ __('Remember me') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a
                        href="{{ route('password.request') }}"
                        wire:navigate
                        class="font-semibold text-zinc-700 transition-colors hover:text-zinc-950 hover:underline dark:text-zinc-300 dark:hover:text-white"
                    >
                        {{ __('Having trouble signing in?') }}
                    </a>
                @endif
            </div>

            <!-- Warm Honey-Amber Primary Submit Button -->
            <div class="pt-2">
                <button
                    type="submit"
                    data-test="login-button"
                    :disabled="submitting"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#F6C468] px-5 py-3.5 text-sm font-bold text-zinc-900 shadow-xs transition-all duration-150 hover:bg-[#EEB852] active:scale-[0.99] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#F6C468]/40 disabled:opacity-75 disabled:cursor-not-allowed cursor-pointer"
                >
                    <svg x-show="submitting" x-cloak class="size-4 animate-spin text-zinc-900" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4Z"></path>
                    </svg>
                    <span x-show="!submitting">{{ __('Sign in') }}</span>
                    <span x-show="submitting" x-cloak>{{ __('Signing in...') }}</span>
                </button>
            </div>
        </form>

        <!-- Minimal Track Indicator Divider -->
        <div class="relative flex items-center justify-center">
            <div class="w-full border-t border-zinc-100 dark:border-zinc-800"></div>
            <span class="shrink-0 bg-white px-3 text-[11px] font-medium text-zinc-400 dark:bg-zinc-900 dark:text-zinc-500">
                CIT Learning Tracks
            </span>
            <div class="w-full border-t border-zinc-100 dark:border-zinc-800"></div>
        </div>

        <!-- Subtle Track Badges (Clean Editorial Pills) -->
        <div class="grid grid-cols-2 gap-2.5">
            <div class="flex items-center gap-2.5 rounded-xl border border-zinc-200/80 bg-zinc-50/70 px-3 py-2 dark:border-zinc-800 dark:bg-zinc-950/60">
                <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-[#F6C468]/20 text-zinc-900 dark:bg-[#F6C468]/15 dark:text-[#F6C468]">
                    <flux:icon name="code-bracket" class="size-3.5" />
                </span>
                <div class="min-w-0 leading-tight">
                    <span class="block text-xs font-bold text-zinc-800 dark:text-zinc-200">Web Dev</span>
                    <span class="block truncate text-[10px] font-medium text-zinc-500 dark:text-zinc-400">Laravel &middot; JS &middot; UI</span>
                </div>
            </div>
            <div class="flex items-center gap-2.5 rounded-xl border border-zinc-200/80 bg-zinc-50/70 px-3 py-2 dark:border-zinc-800 dark:bg-zinc-950/60">
                <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-[#F6C468]/20 text-zinc-900 dark:bg-[#F6C468]/15 dark:text-[#F6C468]">
                    <flux:icon name="device-phone-mobile" class="size-3.5" />
                </span>
                <div class="min-w-0 leading-tight">
                    <span class="block text-xs font-bold text-zinc-800 dark:text-zinc-200">Mobile Dev</span>
                    <span class="block truncate text-[10px] font-medium text-zinc-500 dark:text-zinc-400">Flutter &middot; Dart</span>
                </div>
            </div>
        </div>

        <!-- Bottom Sign Up Prompt -->
        @if (Route::has('register'))
            <p class="text-center text-xs text-zinc-500 dark:text-zinc-400">
                <span>Don't have an account?</span>
                <a href="{{ route('register') }}" wire:navigate class="ml-1 font-bold text-zinc-900 hover:underline dark:text-[#F6C468]">
                    {{ __('Request Now') }}
                </a>
            </p>
        @endif
    </div>
</x-layouts::auth>
