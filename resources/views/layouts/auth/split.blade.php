@props([
    'title' => null,
    'maxWidth' => 'max-w-[430px]',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-dvh bg-[#F5F2EB] text-zinc-900 antialiased selection:bg-[#F6C468]/40 dark:bg-[#141312] dark:text-zinc-100">
        <div class="relative flex min-h-dvh w-full flex-col justify-between overflow-x-clip px-5 py-6 sm:px-10 sm:py-8">
            <!-- Top Editorial Header Bar -->
            <header class="relative z-30 mx-auto flex w-full max-w-[1240px] items-center justify-between gap-4">
                <!-- Brand Wordmark & Subtitle -->
                <a href="{{ route('home') }}" wire:navigate class="group inline-flex items-center gap-3">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-zinc-900 p-1 shadow-xs transition-transform duration-200 group-hover:scale-105 dark:bg-zinc-800">
                        <img src="{{ asset('logo.png') }}" alt="{{ config('app.name', 'TSU LMS CIT') }}" class="size-full rounded-lg object-cover" />
                    </span>
                    <div class="leading-tight">
                        <span class="block text-base font-extrabold tracking-tight text-zinc-900 dark:text-white">
                            {{ config('app.name', 'TSU LMS CIT') }}
                        </span>
                        <span class="hidden sm:inline-flex items-center gap-1 text-[11px] font-medium text-zinc-500 dark:text-zinc-400">
                            <span>CIT &middot; Tiga Serangkai University</span>
                            <span aria-hidden="true">&rarr;</span>
                        </span>
                    </div>
                </a>

                <!-- Top-Right Utility Controls -->
                <div class="flex items-center gap-2.5 sm:gap-4">
                    <!-- Light / Dark Mode Icon Button -->
                    <button
                        type="button"
                        x-data
                        @click="$flux.appearance = $flux.dark ? 'light' : 'dark'"
                        class="inline-flex size-9 items-center justify-center rounded-xl text-zinc-600 transition-colors hover:bg-black/5 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-white/10 dark:hover:text-amber-300 cursor-pointer"
                        aria-label="Toggle color mode"
                        title="Toggle Light / Dark Mode"
                    >
                        <flux:icon name="moon" class="size-4.5 dark:hidden" />
                        <flux:icon name="sun" class="hidden size-4.5 dark:block" />
                    </button>

                    @if (request()->routeIs('login') && Route::has('register'))
                        <a
                            href="{{ route('register') }}"
                            wire:navigate
                            class="hidden sm:inline-block text-xs font-semibold text-zinc-700 transition-colors hover:text-zinc-950 dark:text-zinc-300 dark:hover:text-white"
                        >
                            {{ __('Sign up') }}
                        </a>
                        <a
                            href="{{ route('register') }}"
                            wire:navigate
                            class="inline-flex items-center justify-center rounded-xl bg-[#F6C468] px-4 py-2.5 text-xs font-bold text-zinc-900 shadow-xs transition-all hover:bg-[#EEB852] active:scale-[0.98]"
                        >
                            {{ __('Join CIT') }}
                        </a>
                    @elseif (request()->routeIs('register') && Route::has('login'))
                        <a
                            href="{{ route('login') }}"
                            wire:navigate
                            class="hidden sm:inline-block text-xs font-semibold text-zinc-700 transition-colors hover:text-zinc-950 dark:text-zinc-300 dark:hover:text-white"
                        >
                            {{ __('Have an account?') }}
                        </a>
                        <a
                            href="{{ route('login') }}"
                            wire:navigate
                            class="inline-flex items-center justify-center rounded-xl bg-[#F6C468] px-4 py-2.5 text-xs font-bold text-zinc-900 shadow-xs transition-all hover:bg-[#EEB852] active:scale-[0.98]"
                        >
                            {{ __('Sign in') }}
                        </a>
                    @elseif (Route::has('login'))
                        <a
                            href="{{ route('login') }}"
                            wire:navigate
                            class="inline-flex items-center justify-center rounded-xl bg-[#F6C468] px-4 py-2.5 text-xs font-bold text-zinc-900 shadow-xs transition-all hover:bg-[#EEB852] active:scale-[0.98]"
                        >
                            {{ __('Sign in') }}
                        </a>
                    @endif
                </div>
            </header>

            <!-- Center Stage: Flanking Editorial Illustrations + Floating White Card -->
            <main class="relative mx-auto my-auto flex w-full max-w-[1220px] flex-col items-center justify-center py-8 sm:py-10">
                <!-- Left Editorial Illustration (Desktop) -->
                <div
                    class="pointer-events-none absolute bottom-4 hidden select-none lg:left-0 lg:block lg:w-[196px] xl:left-4 xl:w-[276px] 2xl:w-[320px] dark:z-10 dark:rounded-[28px] dark:bg-[#E7E0D2] dark:p-2 dark:ring-1 dark:ring-[#F6C468]/20 dark:shadow-[0_24px_60px_-20px_rgba(0,0,0,0.65)]"
                    aria-hidden="true"
                >
                    <img
                        src="{{ asset('images/auth-editorial-left.jpg') }}"
                        alt=""
                        class="h-auto w-full object-contain mix-blend-multiply dark:rounded-[20px] dark:opacity-95"
                        loading="eager"
                    />
                </div>

                <!-- Right Editorial Illustration (Desktop) -->
                <div
                    class="pointer-events-none absolute bottom-2 hidden select-none lg:right-0 lg:block lg:w-[196px] xl:right-4 xl:w-[276px] 2xl:w-[320px] dark:z-10 dark:rounded-[28px] dark:bg-[#E7E0D2] dark:p-2 dark:ring-1 dark:ring-[#F6C468]/20 dark:shadow-[0_24px_60px_-20px_rgba(0,0,0,0.65)]"
                    aria-hidden="true"
                >
                    <img
                        src="{{ asset('images/auth-editorial-right.jpg') }}"
                        alt=""
                        class="h-auto w-full object-contain mix-blend-multiply dark:rounded-[20px] dark:opacity-95"
                        loading="eager"
                    />
                </div>

                <!-- Centered Floating Auth Card -->
                <div class="relative z-20 w-full {{ $maxWidth }} rounded-[28px] border border-black/[0.04] bg-white px-7 py-8 shadow-[0_24px_65px_-20px_rgba(24,24,27,0.12)] sm:px-10 sm:py-10 dark:border-zinc-800 dark:bg-zinc-900 dark:shadow-black/50">
                    {{ $slot }}
                </div>

                <!-- Compact Dual-Illustration Strip (< lg) -->
                <div class="mx-auto mt-5 grid w-full {{ $maxWidth }} grid-cols-2 gap-3 select-none lg:hidden" aria-hidden="true">
                    <div class="overflow-hidden rounded-2xl dark:bg-[#E7E0D2] dark:p-1.5 dark:ring-1 dark:ring-[#F6C468]/20">
                        <img
                            src="{{ asset('images/auth-editorial-left.jpg') }}"
                            alt=""
                            class="h-24 w-full object-contain mix-blend-multiply sm:h-28 dark:rounded-xl dark:opacity-95"
                            loading="lazy"
                        />
                    </div>
                    <div class="overflow-hidden rounded-2xl dark:bg-[#E7E0D2] dark:p-1.5 dark:ring-1 dark:ring-[#F6C468]/20">
                        <img
                            src="{{ asset('images/auth-editorial-right.jpg') }}"
                            alt=""
                            class="h-24 w-full object-contain mix-blend-multiply sm:h-28 dark:rounded-xl dark:opacity-95"
                            loading="lazy"
                        />
                    </div>
                </div>
            </main>

            <!-- Minimalist Copyright & Version Footer -->
            <footer class="relative z-30 mx-auto flex w-full max-w-[1240px] flex-wrap items-center justify-center gap-x-2.5 gap-y-1 pb-1 text-center text-xs font-medium text-zinc-500 dark:text-zinc-400">
                <span>Copyright &copy; {{ date('Y') }} CIT Tiga Serangkai University</span>
                <span class="text-zinc-300 dark:text-zinc-700">|</span>
                <span class="inline-flex items-center gap-1.5 font-semibold text-zinc-600 dark:text-zinc-300">
                    <span class="size-1.5 rounded-full bg-emerald-500"></span>
                    <span>CIT LMS Version 1.10</span>
                </span>
            </footer>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
