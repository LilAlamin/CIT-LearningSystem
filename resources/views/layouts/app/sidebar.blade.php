@php
    $user = auth()->user();
    $isAdmin = $user?->isAdmin() ?? false;
    $isPj = ! $isAdmin && ($user?->isPj() ?? false);
    $roleLabel = $isAdmin ? 'Admin Panel' : ($isPj ? 'Penanggung Jawab' : 'Learning Portal');
    $studentPreviewActive = request()->routeIs('materials.*', 'meetings.*', 'learning-paths.*', 'announcements.*');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-900">
        <flux:sidebar
            sticky
            collapsible="mobile"
            class="cit-sidebar w-[260px]! gap-3! border-e border-zinc-200/80 bg-[#FAF9F6] px-3.5! py-4! dark:border-zinc-800/80 dark:bg-zinc-950"
        >
            <!-- Brand Header & Quick Utilities -->
            <div class="flex items-center justify-between gap-2 px-1">
                <a
                    href="{{ route('dashboard') }}"
                    wire:navigate
                    class="group flex min-w-0 items-center gap-2.5 rounded-xl py-1 transition-opacity hover:opacity-90"
                >
                    <span class="flex size-9 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white p-0.5 shadow-xs ring-1 ring-zinc-200/80 transition-transform duration-200 group-hover:scale-105 dark:bg-zinc-900 dark:ring-zinc-800">
                        <x-app-logo-icon class="size-full rounded-lg object-cover" />
                    </span>
                    <div class="min-w-0 leading-tight">
                        <span class="block truncate text-sm font-bold tracking-tight text-zinc-900 dark:text-white">
                            {{ config('app.name', 'CIT LMS') }}
                        </span>
                        <span class="block truncate text-[11px] font-medium text-zinc-500 dark:text-zinc-400">
                            {{ $roleLabel }}
                        </span>
                    </div>
                </a>

                <div class="flex shrink-0 items-center gap-1">
                    <button
                        type="button"
                        x-data
                        @click="$flux.appearance = $flux.dark ? 'light' : 'dark'"
                        class="inline-flex size-8 items-center justify-center rounded-lg text-zinc-500 transition-colors hover:bg-zinc-900/[0.05] hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-white/[0.07] dark:hover:text-amber-300 cursor-pointer"
                        aria-label="Toggle color mode"
                        title="Ganti Tema Terang / Gelap"
                    >
                        <flux:icon name="moon" class="size-4 dark:hidden" />
                        <flux:icon name="sun" class="hidden size-4 dark:block" />
                    </button>

                    <flux:sidebar.collapse class="lg:hidden" />
                </div>
            </div>

            <div class="h-px bg-zinc-200/70 dark:bg-zinc-800/80"></div>

            <!-- Main Navigation -->
            <flux:sidebar.nav class="flex-1 gap-0.5!">
                @if ($isAdmin)
                    <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>

                    <!-- Pembelajaran -->
                    <div class="mt-4 flex flex-col gap-0.5">
                        <p class="px-2.5 pb-1 text-[10.5px] font-semibold uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500">
                            {{ __('Pembelajaran') }}
                        </p>
                        <flux:sidebar.item icon="rectangle-stack" :href="route('admin.learning-paths.index')" :current="request()->routeIs('admin.learning-paths.*')" wire:navigate>
                            {{ __('Path Belajar') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="video-camera" :href="route('admin.meetings.index')" :current="request()->routeIs('admin.meetings.*')" wire:navigate>
                            {{ __('Pertemuan') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="document-text" :href="route('admin.materials.index')" :current="request()->routeIs('admin.materials.*')" wire:navigate>
                            {{ __('Materi') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="calendar-days" :href="route('admin.calendar-events.index')" :current="request()->routeIs('admin.calendar-events.*')" wire:navigate>
                            {{ __('Agenda Kalender') }}
                        </flux:sidebar.item>
                    </div>

                    <!-- Peserta & Akses -->
                    <div class="mt-4 flex flex-col gap-0.5">
                        <p class="px-2.5 pb-1 text-[10.5px] font-semibold uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500">
                            {{ __('Peserta & Akses') }}
                        </p>
                        <flux:sidebar.item icon="users" :href="route('admin.enrollments.index')" :current="request()->routeIs('admin.enrollments.*')" wire:navigate>
                            {{ __('Pendaftar') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="user-group" :href="route('admin.users.index')" :current="request()->routeIs('admin.users.*')" wire:navigate>
                            {{ __('Pengguna') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="trophy" :href="route('admin.certificates.index')" :current="request()->routeIs('admin.certificates.*')" wire:navigate>
                            {{ __('Sertifikat') }}
                        </flux:sidebar.item>
                    </div>

                    <!-- Sistem -->
                    <div class="mt-4 flex flex-col gap-0.5">
                        <p class="px-2.5 pb-1 text-[10.5px] font-semibold uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500">
                            {{ __('Sistem') }}
                        </p>
                        <flux:sidebar.item icon="megaphone" :href="route('admin.announcements.index')" :current="request()->routeIs('admin.announcements.*')" wire:navigate>
                            {{ __('Pengumuman') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="cog-6-tooth" :href="route('admin.settings.mail')" :current="request()->routeIs('admin.settings.*')" wire:navigate>
                            {{ __('Pengaturan SMTP') }}
                        </flux:sidebar.item>
                    </div>

                    <div class="my-3 h-px bg-zinc-200/70 dark:bg-zinc-800/80"></div>

                    <!-- Pratinjau Mode Siswa -->
                    <flux:sidebar.group :expandable="true" :expanded="$studentPreviewActive" :heading="__('Tampilan Siswa')" icon="eye">
                        <flux:sidebar.item icon="academic-cap" :href="route('learning-paths.index')" :current="request()->routeIs('learning-paths.*')" wire:navigate>
                            {{ __('Katalog Path') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="calendar-days" :href="route('meetings.index')" :current="request()->routeIs('meetings.*')" wire:navigate>
                            {{ __('Alur Pertemuan') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="book-open" :href="route('materials.index')" :current="request()->routeIs('materials.*')" wire:navigate>
                            {{ __('Modul & Materi') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="megaphone" :href="route('announcements.index')" :current="request()->routeIs('announcements.*')" wire:navigate>
                            {{ __('Papan Pengumuman') }}
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @elseif ($isPj)
                    <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>

                    <!-- Pembelajaran -->
                    <div class="mt-4 flex flex-col gap-0.5">
                        <p class="px-2.5 pb-1 text-[10.5px] font-semibold uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500">
                            {{ __('Pembelajaran') }}
                        </p>
                        <flux:sidebar.item icon="video-camera" :href="route('admin.meetings.index')" :current="request()->routeIs('admin.meetings.*')" wire:navigate>
                            {{ __('Pertemuan') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="document-text" :href="route('admin.materials.index')" :current="request()->routeIs('admin.materials.*')" wire:navigate>
                            {{ __('Materi') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="calendar-days" :href="route('admin.calendar-events.index')" :current="request()->routeIs('admin.calendar-events.*')" wire:navigate>
                            {{ __('Agenda Kalender') }}
                        </flux:sidebar.item>
                    </div>

                    <!-- Peserta & Info -->
                    <div class="mt-4 flex flex-col gap-0.5">
                        <p class="px-2.5 pb-1 text-[10.5px] font-semibold uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500">
                            {{ __('Peserta & Info') }}
                        </p>
                        <flux:sidebar.item icon="users" :href="route('admin.enrollments.index')" :current="request()->routeIs('admin.enrollments.*')" wire:navigate>
                            {{ __('Pendaftar') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="megaphone" :href="route('admin.announcements.index')" :current="request()->routeIs('admin.announcements.*')" wire:navigate>
                            {{ __('Pengumuman') }}
                        </flux:sidebar.item>
                    </div>

                    <div class="my-3 h-px bg-zinc-200/70 dark:bg-zinc-800/80"></div>

                    <!-- Pratinjau Mode Siswa -->
                    <flux:sidebar.group :expandable="true" :expanded="$studentPreviewActive" :heading="__('Tampilan Siswa')" icon="eye">
                        <flux:sidebar.item icon="academic-cap" :href="route('learning-paths.index')" :current="request()->routeIs('learning-paths.*')" wire:navigate>
                            {{ __('Katalog Path') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="calendar-days" :href="route('meetings.index')" :current="request()->routeIs('meetings.*')" wire:navigate>
                            {{ __('Alur Pertemuan') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="book-open" :href="route('materials.index')" :current="request()->routeIs('materials.*')" wire:navigate>
                            {{ __('Modul & Materi') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="megaphone" :href="route('announcements.index')" :current="request()->routeIs('announcements.*')" wire:navigate>
                            {{ __('Papan Pengumuman') }}
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @else
                    <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>

                    <!-- Belajar -->
                    <div class="mt-4 flex flex-col gap-0.5">
                        <p class="px-2.5 pb-1 text-[10.5px] font-semibold uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500">
                            {{ __('Belajar') }}
                        </p>
                        <flux:sidebar.item icon="academic-cap" :href="route('learning-paths.index')" :current="request()->routeIs('learning-paths.*')" wire:navigate>
                            {{ __('Path Belajar') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="calendar-days" :href="route('meetings.index')" :current="request()->routeIs('meetings.*', 'milestones.meetings')" wire:navigate>
                            {{ __('Alur & Pertemuan') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="book-open" :href="route('materials.index')" :current="request()->routeIs('materials.*')" wire:navigate>
                            {{ __('Materi') }}
                        </flux:sidebar.item>
                    </div>

                    <!-- Progres & Info -->
                    <div class="mt-4 flex flex-col gap-0.5">
                        <p class="px-2.5 pb-1 text-[10.5px] font-semibold uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500">
                            {{ __('Progres & Info') }}
                        </p>
                        <flux:sidebar.item icon="check-badge" :href="route('milestones.achievements')" :current="request()->routeIs('milestones.achievements')" wire:navigate>
                            {{ __('Capaian Saya') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="megaphone" :href="route('announcements.index')" :current="request()->routeIs('announcements.*')" wire:navigate>
                            {{ __('Pengumuman') }}
                        </flux:sidebar.item>
                    </div>
                @endif
            </flux:sidebar.nav>

            <!-- Compact Footer & User Profile -->
            <div class="mt-auto flex flex-col gap-2.5 border-t border-zinc-200/70 pt-3 dark:border-zinc-800/80">
                <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />

                <div class="rounded-xl bg-zinc-900/[0.03] px-3 py-2 dark:bg-white/[0.03]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-zinc-700 dark:text-zinc-300">
                            <span class="size-1.5 rounded-full bg-emerald-500"></span>
                            <span>CIT LMS</span>
                        </span>
                        <span class="rounded-md bg-amber-500/12 px-1.5 py-0.5 text-[10px] font-bold tabular-nums text-amber-800 dark:bg-amber-400/15 dark:text-[#F6C468]">
                            v1.10
                        </span>
                    </div>
                    <p class="mt-1 text-[10.5px] leading-snug text-zinc-400 dark:text-zinc-500">
                        Develop By Academic Division CIT
                    </p>
                </div>
            </div>
        </flux:sidebar>

        <!-- Mobile Top Header -->
        <flux:header class="border-b border-zinc-200/80 bg-[#FAF9F6] dark:border-zinc-800/80 dark:bg-zinc-950 lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <a href="{{ route('dashboard') }}" wire:navigate class="ms-2 flex items-center gap-2">
                <span class="flex size-7 items-center justify-center overflow-hidden rounded-lg bg-white p-0.5 ring-1 ring-zinc-200/80 dark:bg-zinc-900 dark:ring-zinc-800">
                    <x-app-logo-icon class="size-full rounded-md object-cover" />
                </span>
                <span class="text-sm font-bold tracking-tight text-zinc-900 dark:text-white">
                    {{ config('app.name', 'CIT LMS') }}
                </span>
            </a>

            <flux:spacer />

            <button
                type="button"
                x-data
                @click="$flux.appearance = $flux.dark ? 'light' : 'dark'"
                class="me-1 inline-flex size-8 items-center justify-center rounded-lg text-zinc-500 transition-colors hover:bg-zinc-900/[0.05] hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-white/[0.07] dark:hover:text-amber-300 cursor-pointer"
                aria-label="Toggle color mode"
            >
                <flux:icon name="moon" class="size-4 dark:hidden" />
                <flux:icon name="sun" class="hidden size-4 dark:block" />
            </button>

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
