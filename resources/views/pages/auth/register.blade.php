<x-layouts::auth :title="__('Register')" max-width="max-w-[490px]">
    <div class="flex flex-col gap-5">
        <!-- Centered Editorial Heading -->
        <div class="text-center">
            <h1 class="text-2xl sm:text-[26px] font-extrabold tracking-tight text-zinc-900 dark:text-white">
                {{ __('Create Account') }}
            </h1>
            <p class="mx-auto mt-1.5 max-w-[310px] text-xs sm:text-[13px] leading-relaxed font-medium text-zinc-500 dark:text-zinc-400">
                Hey, enter your details below to join CIT Learning System
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form
            method="POST"
            action="{{ route('register.store') }}"
            class="flex flex-col gap-3.5"
            x-data="{
                batchYear: @js((string) old('batch_year', '')),
                showPassword: false,
                showConfirm: false,
                capsLock: false,
                submitting: false
            }"
            @submit="submitting = true"
        >
            @csrf

            <!-- Full Name -->
            <div>
                <label for="name" class="mb-1 block text-xs font-semibold text-zinc-700 dark:text-zinc-300">
                    {{ __('Full Name') }}
                </label>
                <div
                    class="flex items-center gap-2 rounded-xl border bg-white px-3.5 py-2.5 transition-all duration-150 focus-within:border-zinc-900 focus-within:ring-2 focus-within:ring-zinc-900/10 dark:bg-zinc-950/60 dark:focus-within:border-[#F6C468] dark:focus-within:ring-[#F6C468]/15 {{ $errors->has('name') ? 'border-red-500 ring-2 ring-red-500/10' : 'border-zinc-200/90 hover:border-zinc-300 dark:border-zinc-800 dark:hover:border-zinc-700' }}"
                >
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="Enter your full name"
                        class="w-full min-w-0 bg-transparent text-sm font-medium text-zinc-900 placeholder-zinc-400 focus:outline-none dark:text-white dark:placeholder-zinc-500"
                    />
                    <flux:icon name="user" class="size-4 shrink-0 text-zinc-400" />
                </div>
                @error('name')
                    <p class="mt-1 flex items-center gap-1 text-xs font-medium text-red-600 dark:text-red-400" role="alert">
                        <flux:icon name="exclamation-circle" class="size-3.5 shrink-0" />
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <!-- Email Address -->
            <div>
                <label for="email" class="mb-1 block text-xs font-semibold text-zinc-700 dark:text-zinc-300">
                    {{ __('Email Address') }}
                </label>
                <div
                    class="flex items-center gap-2 rounded-xl border bg-white px-3.5 py-2.5 transition-all duration-150 focus-within:border-zinc-900 focus-within:ring-2 focus-within:ring-zinc-900/10 dark:bg-zinc-950/60 dark:focus-within:border-[#F6C468] dark:focus-within:ring-[#F6C468]/15 {{ $errors->has('email') ? 'border-red-500 ring-2 ring-red-500/10' : 'border-zinc-200/90 hover:border-zinc-300 dark:border-zinc-800 dark:hover:border-zinc-700' }}"
                >
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="student@cit.id"
                        class="w-full min-w-0 bg-transparent text-sm font-medium text-zinc-900 placeholder-zinc-400 focus:outline-none dark:text-white dark:placeholder-zinc-500"
                    />
                    <flux:icon name="envelope" class="size-4 shrink-0 text-zinc-400" />
                </div>
                @error('email')
                    <p class="mt-1 flex items-center gap-1 text-xs font-medium text-red-600 dark:text-red-400" role="alert">
                        <flux:icon name="exclamation-circle" class="size-3.5 shrink-0" />
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <!-- Major (Jurusan) & Batch Year (Angkatan) (2-Column Grid) -->
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div>
                    <label for="major" class="mb-1 block text-xs font-semibold text-zinc-700 dark:text-zinc-300">
                        {{ __('Major (Jurusan)') }}
                    </label>
                    <div
                        class="flex items-center rounded-xl border bg-white px-3.5 py-2.5 transition-all duration-150 focus-within:border-zinc-900 focus-within:ring-2 focus-within:ring-zinc-900/10 dark:bg-zinc-950/60 dark:focus-within:border-[#F6C468] dark:focus-within:ring-[#F6C468]/15 {{ $errors->has('major') ? 'border-red-500 ring-2 ring-red-500/10' : 'border-zinc-200/90 hover:border-zinc-300 dark:border-zinc-800 dark:hover:border-zinc-700' }}"
                    >
                        <input
                            id="major"
                            name="major"
                            type="text"
                            value="{{ old('major') }}"
                            required
                            autocomplete="organization-title"
                            placeholder="Teknik Informatika"
                            class="w-full min-w-0 bg-transparent text-sm font-medium text-zinc-900 placeholder-zinc-400 focus:outline-none dark:text-white dark:placeholder-zinc-500"
                        />
                    </div>
                    @error('major')
                        <p class="mt-1 flex items-center gap-1 text-xs font-medium text-red-600 dark:text-red-400" role="alert">
                            <flux:icon name="exclamation-circle" class="size-3.5 shrink-0" />
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="batch_year" class="mb-1 block text-xs font-semibold text-zinc-700 dark:text-zinc-300">
                        {{ __('Batch Year (Angkatan)') }}
                    </label>
                    <div
                        class="flex items-center gap-2 rounded-xl border bg-white px-3.5 py-2.5 transition-all duration-150 focus-within:border-zinc-900 focus-within:ring-2 focus-within:ring-zinc-900/10 dark:bg-zinc-950/60 dark:focus-within:border-[#F6C468] dark:focus-within:ring-[#F6C468]/15 {{ $errors->has('batch_year') ? 'border-red-500 ring-2 ring-red-500/10' : 'border-zinc-200/90 hover:border-zinc-300 dark:border-zinc-800 dark:hover:border-zinc-700' }}"
                    >
                        <select
                            id="batch_year"
                            name="batch_year"
                            x-model="batchYear"
                            required
                            :class="batchYear ? 'text-zinc-900 dark:text-white' : 'text-zinc-400 dark:text-zinc-500'"
                            class="w-full min-w-0 appearance-none bg-transparent text-sm font-medium focus:outline-none cursor-pointer"
                        >
                            <option value="" disabled {{ old('batch_year') ? '' : 'selected' }}>{{ __('Select year') }}</option>
                            @php
                                $currentYear = (int) date('Y');
                            @endphp
                            @for ($year = $currentYear; $year >= $currentYear - 7; $year--)
                                <option value="{{ $year }}" class="text-zinc-900 dark:bg-zinc-900 dark:text-white" {{ (string) old('batch_year') === (string) $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endfor
                        </select>
                        <flux:icon name="chevron-down" class="pointer-events-none size-4 shrink-0 text-zinc-400" />
                    </div>
                    @error('batch_year')
                        <p class="mt-1 flex items-center gap-1 text-xs font-medium text-red-600 dark:text-red-400" role="alert">
                            <flux:icon name="exclamation-circle" class="size-3.5 shrink-0" />
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>
            </div>

            <!-- Password & Confirm Password (2-Column Grid) -->
            <div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label for="password" class="mb-1 block text-xs font-semibold text-zinc-700 dark:text-zinc-300">
                            {{ __('Password') }}
                        </label>
                        <div
                            class="flex items-center gap-1.5 rounded-xl border bg-white px-3.5 py-2.5 transition-all duration-150 focus-within:border-zinc-900 focus-within:ring-2 focus-within:ring-zinc-900/10 dark:bg-zinc-950/60 dark:focus-within:border-[#F6C468] dark:focus-within:ring-[#F6C468]/15 {{ $errors->has('password') ? 'border-red-500 ring-2 ring-red-500/10' : 'border-zinc-200/90 hover:border-zinc-300 dark:border-zinc-800 dark:hover:border-zinc-700' }}"
                        >
                            <input
                                id="password"
                                name="password"
                                :type="showPassword ? 'text' : 'password'"
                                required
                                autocomplete="new-password"
                                placeholder="Passcode"
                                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                                @keydown="capsLock = $event.getModifierState && $event.getModifierState('CapsLock')"
                                @keyup="capsLock = $event.getModifierState && $event.getModifierState('CapsLock')"
                                @blur="capsLock = false"
                                class="w-full min-w-0 bg-transparent text-sm font-medium text-zinc-900 placeholder-zinc-400 focus:outline-none dark:text-white dark:placeholder-zinc-500"
                            />
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="shrink-0 text-[11px] font-semibold text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white cursor-pointer"
                                :aria-label="showPassword ? 'Hide password' : 'Show password'"
                            >
                                <span x-text="showPassword ? 'Hide' : 'Show'">Show</span>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1 flex items-center gap-1 text-xs font-medium text-red-600 dark:text-red-400" role="alert">
                                <flux:icon name="exclamation-circle" class="size-3.5 shrink-0" />
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1 block text-xs font-semibold text-zinc-700 dark:text-zinc-300">
                            {{ __('Confirm Password') }}
                        </label>
                        <div
                            class="flex items-center gap-1.5 rounded-xl border bg-white px-3.5 py-2.5 transition-all duration-150 focus-within:border-zinc-900 focus-within:ring-2 focus-within:ring-zinc-900/10 dark:bg-zinc-950/60 dark:focus-within:border-[#F6C468] dark:focus-within:ring-[#F6C468]/15 {{ ($errors->has('password_confirmation') || $errors->has('password')) ? 'border-red-500 ring-2 ring-red-500/10' : 'border-zinc-200/90 hover:border-zinc-300 dark:border-zinc-800 dark:hover:border-zinc-700' }}"
                        >
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                :type="showConfirm ? 'text' : 'password'"
                                required
                                autocomplete="new-password"
                                placeholder="Confirm"
                                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                                @keydown="capsLock = $event.getModifierState && $event.getModifierState('CapsLock')"
                                @keyup="capsLock = $event.getModifierState && $event.getModifierState('CapsLock')"
                                @blur="capsLock = false"
                                class="w-full min-w-0 bg-transparent text-sm font-medium text-zinc-900 placeholder-zinc-400 focus:outline-none dark:text-white dark:placeholder-zinc-500"
                            />
                            <button
                                type="button"
                                @click="showConfirm = !showConfirm"
                                class="shrink-0 text-[11px] font-semibold text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white cursor-pointer"
                                :aria-label="showConfirm ? 'Hide confirm password' : 'Show confirm password'"
                            >
                                <span x-text="showConfirm ? 'Hide' : 'Show'">Show</span>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <p class="mt-1 flex items-center gap-1 text-xs font-medium text-red-600 dark:text-red-400" role="alert">
                                <flux:icon name="exclamation-circle" class="size-3.5 shrink-0" />
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>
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
            </div>

            <!-- Compact Warm Password Hint Box -->
            <div class="rounded-xl border border-[#F6C468]/45 bg-[#FAF7F0] px-3.5 py-2.5 text-[11px] text-zinc-600 dark:border-[#F6C468]/20 dark:bg-[#F6C468]/5 dark:text-zinc-400">
                <div class="flex items-center gap-1.5 font-bold text-zinc-800 dark:text-zinc-200">
                    <flux:icon name="shield-check" class="size-3.5 text-amber-600 dark:text-[#F6C468] shrink-0" />
                    <span>Password Requirements:</span>
                </div>
                <p class="mt-1 leading-relaxed">
                    Minimum <strong>8 characters</strong>, combining <strong>letters &amp; numbers</strong> (e.g. <span class="font-mono font-semibold text-zinc-800 dark:text-zinc-200">Mahasiswa2026</span>).
                </p>
            </div>

            <!-- Warm Honey-Amber Primary Submit Button -->
            <div class="pt-1">
                <button
                    type="submit"
                    data-test="register-user-button"
                    :disabled="submitting"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#F6C468] px-5 py-3.5 text-sm font-bold text-zinc-900 shadow-xs transition-all duration-150 hover:bg-[#EEB852] active:scale-[0.99] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#F6C468]/40 disabled:opacity-75 disabled:cursor-not-allowed cursor-pointer"
                >
                    <svg x-show="submitting" x-cloak class="size-4 animate-spin text-zinc-900" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4Z"></path>
                    </svg>
                    <span x-show="!submitting">{{ __('Create account') }}</span>
                    <span x-show="submitting" x-cloak>{{ __('Creating account...') }}</span>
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

        <!-- Bottom Sign In Prompt -->
        <p class="text-center text-xs text-zinc-500 dark:text-zinc-400">
            <span>{{ __('Already have an account?') }}</span>
            <a href="{{ route('login') }}" wire:navigate class="ml-1 font-bold text-zinc-900 hover:underline dark:text-[#F6C468]">
                {{ __('Sign in') }}
            </a>
        </p>
    </div>
</x-layouts::auth>
