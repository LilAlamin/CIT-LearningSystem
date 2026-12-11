<?php

use App\Models\LearningPath;
use App\Models\Material;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Baca Materi')] class extends Component {
    public LearningPath $path;
    public Material $material;

    /**
     * Mount the component with route model binding.
     */
    public function mount(LearningPath $path, Material $material): void
    {
        $this->path = $path;
        $this->material = $material->loadMissing('pathMeeting');
    }

    /**
     * Get all published materials for this path to build chapter list.
     */
    #[Computed]
    public function pathMaterials()
    {
        return $this->path->materials()
            ->where('is_published', true)
            ->orderBy('order')
            ->get();
    }

    /**
     * Check if the current user completed this material.
     */
    #[Computed]
    public function isCompleted(): bool
    {
        return $this->material->isCompletedBy(Auth::user());
    }

    /**
     * Get IDs of completed materials for current user in this path.
     */
    #[Computed]
    public function completedIds(): array
    {
        return Auth::user()->completedMaterials()
            ->where('learning_path_id', $this->path->id)
            ->pluck('materials.id')
            ->toArray();
    }

    /**
     * Toggle completion status.
     */
    public function toggleComplete(): void
    {
        $user = Auth::user();

        if ($this->isCompleted) {
            $user->completedMaterials()->detach($this->material->id);
            Flux::toast(variant: 'info', text: __('Status materi diubah menjadi belum selesai.'));
        } else {
            $user->completedMaterials()->syncWithoutDetaching([
                $this->material->id => ['completed_at' => now()],
            ]);
            Flux::toast(variant: 'success', text: __('Bagus! Modul ini telah ditandai selesai.'));
        }

        unset($this->isCompleted, $this->completedIds);
    }

    /**
     * Get rendered HTML from markdown content.
     */
    #[Computed]
    public function renderedContent(): string
    {
        return Str::markdown($this->material->content ?? '', [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }

    /**
     * Get the previous material in this path.
     */
    #[Computed]
    public function previousMaterial(): ?Material
    {
        return Material::where('learning_path_id', $this->path->id)
            ->where('is_published', true)
            ->where('order', '<', $this->material->order)
            ->orderByDesc('order')
            ->first();
    }

    /**
     * Get the next material in this path.
     */
    #[Computed]
    public function nextMaterial(): ?Material
    {
        return Material::where('learning_path_id', $this->path->id)
            ->where('is_published', true)
            ->where('order', '>', $this->material->order)
            ->orderBy('order')
            ->first();
    }
};
?>

@php
    $totalInPath = $this->pathMaterials->count();
    $completedInPath = count($this->completedIds);
    $pathProgress = $totalInPath > 0 ? (int) round(($completedInPath / $totalInPath) * 100) : 0;
@endphp

<div
    class="flex flex-col gap-5"
    x-data="{
        scrollPercent: 0,
        updateScroll() {
            const el = document.documentElement;
            const max = el.scrollHeight - el.clientHeight;
            this.scrollPercent = max > 0 ? Math.min(100, Math.round((window.scrollY / max) * 100)) : 100;
        }
    }"
    x-init="updateScroll()"
    @scroll.window.passive="updateScroll()"
>
    <!-- Top Breadcrumb Bar -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <nav class="flex flex-wrap items-center gap-1.5 text-xs text-zinc-500 dark:text-zinc-400" aria-label="Breadcrumb">
            <a href="{{ route('materials.index') }}" class="inline-flex items-center gap-1 font-medium transition-colors hover:text-zinc-900 dark:hover:text-zinc-100" wire:navigate>
                <flux:icon name="book-open" class="size-3.5 text-amber-600 dark:text-[#F6C468]" />
                <span>Materi</span>
            </a>
            <span class="text-zinc-300 dark:text-zinc-700">/</span>
            <a href="{{ route('materials.index', ['selectedPathId' => $path->id]) }}" class="font-medium transition-colors hover:text-zinc-900 dark:hover:text-zinc-100" wire:navigate>
                {{ $path->title }}
            </a>
            <span class="text-zinc-300 dark:text-zinc-700">/</span>
            <span class="max-w-xs truncate font-bold text-zinc-900 dark:text-zinc-100">
                Modul {{ $material->order }}: {{ $material->title }}
            </span>
        </nav>

        <a
            href="{{ route('materials.index', ['selectedPathId' => $path->id]) }}"
            wire:navigate
            class="inline-flex items-center gap-1.5 text-xs font-semibold text-zinc-500 transition-colors hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white"
        >
            <flux:icon name="arrow-left" class="size-3.5" />
            <span>Semua Materi</span>
        </a>
    </div>

    <!-- Classroom Split Layout: Syllabus Sidebar (4 cols) + Article Reader (8 cols) -->
    <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
        <!-- Left Syllabus Sidebar (4 cols, sticky on desktop) -->
        <aside class="lg:col-span-4 lg:sticky lg:top-5 overflow-hidden rounded-2xl border border-zinc-200/80 bg-white shadow-2xs dark:border-zinc-800 dark:bg-zinc-900/90">
            <!-- Path Progress Header -->
            <div class="border-b border-zinc-100 bg-[#FAF9F6] p-5 dark:border-zinc-800 dark:bg-zinc-950/60">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <span class="text-[10.5px] font-bold uppercase tracking-wider text-amber-700 dark:text-[#F6C468]">
                            Daftar Modul Belajar
                        </span>
                        <h2 class="mt-0.5 truncate text-sm font-extrabold text-zinc-900 dark:text-white">
                            {{ $path->title }}
                        </h2>
                    </div>
                    <span class="shrink-0 rounded-lg bg-amber-500/12 px-2 py-0.5 text-[11px] font-extrabold tabular-nums text-amber-800 dark:bg-amber-400/15 dark:text-[#F6C468]">
                        {{ $pathProgress }}%
                    </span>
                </div>

                <div class="mt-3 space-y-1.5">
                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-zinc-200/80 dark:bg-zinc-800">
                        <div
                            class="h-full rounded-full bg-gradient-to-r from-[#F6C468] to-amber-500 transition-all duration-500"
                            style="width: {{ $totalInPath > 0 ? max(4, $pathProgress) : 0 }}%"
                        ></div>
                    </div>
                    <p class="text-[11px] font-medium tabular-nums text-zinc-500 dark:text-zinc-400">
                        {{ $completedInPath }} dari {{ $totalInPath }} modul selesai dibaca
                    </p>
                </div>
            </div>

            <!-- Chapters List -->
            <div class="max-h-[62vh] space-y-1 overflow-y-auto p-3">
                @foreach ($this->pathMaterials as $mat)
                    @php
                        $isActive = $mat->id === $material->id;
                        $isMatDone = in_array($mat->id, $this->completedIds, true);
                    @endphp

                    <a
                        href="{{ route('materials.show', [$path->slug, $mat->slug]) }}"
                        wire:navigate
                        class="flex items-center gap-3 rounded-xl border px-3 py-2.5 text-xs transition-all {{ $isActive ? 'border-amber-300/80 bg-amber-400/15 text-amber-950 font-bold dark:border-amber-500/30 dark:bg-amber-400/12 dark:text-[#F6C468]' : 'border-transparent text-zinc-600 hover:bg-[#FAF9F6] hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800/60 dark:hover:text-zinc-100' }}"
                    >
                        <span class="flex size-6 shrink-0 items-center justify-center rounded-full text-[10.5px] font-extrabold {{ $isMatDone ? 'bg-emerald-500 text-white' : ($isActive ? 'bg-[#F6C468] text-zinc-900' : 'bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400') }}">
                            @if ($isMatDone)
                                <flux:icon name="check" class="size-3.5 stroke-[2.5]" />
                            @else
                                {{ $mat->order }}
                            @endif
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate leading-snug">{{ $mat->title }}</p>
                            <p class="mt-0.5 text-[10.5px] font-normal {{ $isActive ? 'text-amber-800/80 dark:text-[#F6C468]/70' : 'text-zinc-400 dark:text-zinc-500' }}">
                                {{ $mat->read_time_minutes }} menit baca
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Footer Shortcut -->
            <div class="border-t border-zinc-100 p-3 dark:border-zinc-800">
                <a
                    href="{{ route('meetings.index', ['selectedPathId' => $path->id]) }}"
                    wire:navigate
                    class="flex w-full items-center justify-center gap-1.5 rounded-xl bg-[#FAF9F6] px-3 py-2 text-xs font-semibold text-zinc-600 transition-colors hover:bg-zinc-100 hover:text-zinc-900 dark:bg-zinc-800/60 dark:text-zinc-300 dark:hover:bg-zinc-800"
                >
                    <flux:icon name="calendar-days" class="size-3.5 text-amber-600 dark:text-[#F6C468]" />
                    <span>Lihat Alur Pertemuan</span>
                </a>
            </div>
        </aside>

        <!-- Right Article Reader Main Area (8 cols) -->
        <div class="lg:col-span-8 overflow-hidden rounded-3xl border border-zinc-200/80 bg-white shadow-2xs dark:border-zinc-800 dark:bg-zinc-900/90">
            <!-- Smooth Scroll Reading Progress Bar -->
            <div class="sticky top-0 z-20 h-1 w-full bg-zinc-100 dark:bg-zinc-800">
                <div
                    class="h-full bg-gradient-to-r from-[#F6C468] to-amber-500 transition-[width] duration-150"
                    :style="`width: ${scrollPercent}%`"
                ></div>
            </div>

            <div class="flex flex-col gap-6 p-6 sm:p-8 lg:p-10">
                <!-- Article Header -->
                <header class="space-y-4 border-b border-zinc-100 pb-6 dark:border-zinc-800">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-lg bg-amber-500/12 px-2.5 py-1 text-xs font-bold text-amber-800 dark:bg-amber-400/15 dark:text-[#F6C468]">
                                Modul {{ $material->order }}
                            </span>
                            <span class="inline-flex items-center gap-1 text-xs font-medium text-zinc-500 dark:text-zinc-400">
                                <flux:icon name="clock" class="size-3.5" />
                                <span>{{ $material->read_time_minutes }} Menit Baca</span>
                            </span>
                            @if ($this->isCompleted)
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/12 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 dark:bg-emerald-400/15 dark:text-emerald-300">
                                    <flux:icon name="check-circle" class="size-3.5" />
                                    <span>Selesai</span>
                                </span>
                            @endif
                        </div>

                        <!-- Top Toggle Complete Button -->
                        <button
                            type="button"
                            wire:click="toggleComplete"
                            wire:loading.attr="disabled"
                            class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-bold transition-all cursor-pointer disabled:opacity-60 {{ $this->isCompleted ? 'border border-emerald-500/30 bg-emerald-500/10 text-emerald-700 hover:bg-emerald-500/15 dark:text-emerald-300' : 'bg-[#F6C468] text-zinc-900 shadow-2xs hover:bg-[#EEB852]' }}"
                        >
                            <flux:icon name="{{ $this->isCompleted ? 'check-circle' : 'check' }}" class="size-4" />
                            <span>{{ $this->isCompleted ? 'Selesai Dibaca ✓' : 'Tandai Selesai' }}</span>
                        </button>
                    </div>

                    <h1 class="text-2xl font-extrabold leading-tight tracking-tight text-zinc-900 sm:text-3xl dark:text-white">
                        {{ $material->title }}
                    </h1>

                    @if ($material->summary)
                        <p class="text-sm leading-relaxed text-zinc-600 dark:text-zinc-400">
                            {{ $material->summary }}
                        </p>
                    @endif
                </header>

                <!-- Context Cards: Meeting Source & External Resource -->
                @if ($material->pathMeeting || $material->resource_url)
                    <div class="flex flex-col gap-3">
                        @if ($material->pathMeeting)
                            <div class="flex flex-col justify-between gap-3 rounded-2xl border border-amber-200/70 bg-[#FAF7F0] p-4 sm:flex-row sm:items-center dark:border-amber-500/20 dark:bg-amber-500/[0.06]">
                                <div class="flex items-start gap-3 text-xs sm:items-center">
                                    <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-[#F6C468] text-xs font-extrabold text-zinc-900 shadow-2xs">
                                        P{{ $material->pathMeeting->meeting_number }}
                                    </span>
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="font-bold text-zinc-900 dark:text-zinc-100">
                                                Disampaikan pada Pertemuan {{ $material->pathMeeting->meeting_number }}: {{ $material->pathMeeting->title }}
                                            </span>
                                            @if ($material->pathMeeting->isPast())
                                                <span class="rounded-full bg-emerald-500/15 px-2 py-0.5 text-[10px] font-semibold text-emerald-700 dark:text-emerald-300">
                                                    Sudah Terlaksana
                                                </span>
                                            @else
                                                <span class="rounded-full bg-amber-500/15 px-2 py-0.5 text-[10px] font-semibold text-amber-800 dark:text-[#F6C468]">
                                                    Pertemuan Mendatang
                                                </span>
                                            @endif
                                        </div>
                                        <p class="mt-0.5 text-[11px] text-zinc-500 dark:text-zinc-400">
                                            {{ $material->pathMeeting->meeting_date->locale('id')->isoFormat('dddd, D MMMM Y • HH:mm') }} WIB
                                            @if ($material->pathMeeting->location)
                                                &middot; {{ $material->pathMeeting->location }}
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <a
                                    href="{{ route('meetings.index', ['selectedPathId' => $path->id]) }}"
                                    wire:navigate
                                    class="inline-flex shrink-0 items-center gap-1 rounded-xl border border-zinc-200/90 bg-white px-3 py-1.5 text-[11px] font-semibold text-zinc-700 transition-colors hover:border-amber-300 hover:text-zinc-900 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300 dark:hover:border-amber-500/40"
                                >
                                    <span>Alur Pertemuan</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        @endif

                        @if ($material->resource_url)
                            <div class="flex items-center justify-between gap-3 rounded-2xl border border-zinc-200/80 bg-[#FAF9F6] p-3.5 text-xs dark:border-zinc-800 dark:bg-zinc-950/60">
                                <div class="flex min-w-0 items-center gap-3">
                                    <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-amber-500/12 text-amber-600 dark:text-[#F6C468]">
                                        <flux:icon name="link" class="size-4" />
                                    </span>
                                    <div class="min-w-0">
                                        <p class="font-bold text-zinc-900 dark:text-zinc-100">Referensi &amp; Lampiran Tambahan</p>
                                        <p class="truncate text-[11px] text-zinc-500 dark:text-zinc-400">{{ $material->resource_url }}</p>
                                    </div>
                                </div>
                                <a
                                    href="{{ $material->resource_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-zinc-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-zinc-700 transition-colors hover:border-amber-300 hover:text-zinc-900 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300"
                                >
                                    <span>Buka Tautan</span>
                                    <flux:icon name="arrow-top-right-on-square" class="size-3.5" />
                                </a>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Markdown Article Content (styled via app.css .prose-material) -->
                <article class="prose-material max-w-none">
                    {!! $this->renderedContent !!}
                </article>

                <!-- Bottom Completion Banner (Dicoding Classroom Style) -->
                <div class="mt-4 flex flex-col items-start justify-between gap-4 rounded-2xl border p-5 sm:flex-row sm:items-center {{ $this->isCompleted ? 'border-emerald-200/80 bg-emerald-50/70 dark:border-emerald-500/25 dark:bg-emerald-500/10' : 'border-amber-200/80 bg-[#FAF7F0] dark:border-amber-500/25 dark:bg-amber-500/[0.07]' }}">
                    <div class="flex items-center gap-3">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-xl {{ $this->isCompleted ? 'bg-emerald-500 text-white' : 'bg-[#F6C468] text-zinc-900' }}">
                            <flux:icon name="{{ $this->isCompleted ? 'check' : 'academic-cap' }}" class="size-5" />
                        </span>
                        <div>
                            <p class="text-sm font-bold text-zinc-900 dark:text-white">
                                {{ $this->isCompleted ? 'Modul ini telah selesai dibaca!' : 'Sudah selesai mempelajari modul ini?' }}
                            </p>
                            <p class="text-xs text-zinc-600 dark:text-zinc-400">
                                {{ $this->isCompleted ? 'Progres belajarmu sudah tercatat. Lanjutkan ke modul berikutnya.' : 'Tandai selesai agar progres belajarmu di path ini otomatis ter-update.' }}
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        wire:click="toggleComplete"
                        wire:loading.attr="disabled"
                        class="inline-flex shrink-0 items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-bold transition-all cursor-pointer disabled:opacity-60 {{ $this->isCompleted ? 'border border-emerald-300 bg-white text-emerald-700 hover:bg-emerald-50 dark:border-emerald-500/30 dark:bg-zinc-900 dark:text-emerald-300' : 'bg-zinc-900 text-white hover:bg-zinc-800 dark:bg-[#F6C468] dark:text-zinc-900 dark:hover:bg-[#EEB852]' }}"
                    >
                        <flux:icon name="{{ $this->isCompleted ? 'arrow-uturn-left' : 'check' }}" class="size-4" />
                        <span>{{ $this->isCompleted ? 'Batalkan Selesai' : 'Tandai Selesai' }}</span>
                    </button>
                </div>

                <!-- Previous / Next Chapter Navigation Cards -->
                <div class="grid grid-cols-1 gap-3 border-t border-zinc-100 pt-6 sm:grid-cols-2 dark:border-zinc-800">
                    @if ($this->previousMaterial)
                        <a
                            href="{{ route('materials.show', [$path->slug, $this->previousMaterial->slug]) }}"
                            wire:navigate
                            class="group flex items-center gap-3 rounded-2xl border border-zinc-200/80 bg-[#FAF9F6]/70 p-4 transition-all hover:border-zinc-300 hover:bg-white dark:border-zinc-800 dark:bg-zinc-950/60 dark:hover:border-zinc-700"
                        >
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-white text-zinc-500 ring-1 ring-zinc-200/80 transition-transform group-hover:-translate-x-0.5 dark:bg-zinc-900 dark:ring-zinc-800">
                                <flux:icon name="arrow-left" class="size-4" />
                            </span>
                            <div class="min-w-0">
                                <p class="text-[10.5px] font-semibold uppercase tracking-wider text-zinc-400">Modul Sebelumnya</p>
                                <p class="mt-0.5 truncate text-xs font-bold text-zinc-900 dark:text-zinc-100">{{ $this->previousMaterial->title }}</p>
                            </div>
                        </a>
                    @else
                        <div></div>
                    @endif

                    @if ($this->nextMaterial)
                        <a
                            href="{{ route('materials.show', [$path->slug, $this->nextMaterial->slug]) }}"
                            wire:navigate
                            class="group flex items-center justify-between gap-3 rounded-2xl border border-amber-300/80 bg-amber-50/70 p-4 text-right transition-all hover:border-amber-400 hover:bg-amber-50 dark:border-amber-500/30 dark:bg-amber-500/10 dark:hover:border-amber-400/50"
                        >
                            <div class="min-w-0 flex-1">
                                <p class="text-[10.5px] font-semibold uppercase tracking-wider text-amber-700 dark:text-[#F6C468]">Modul Selanjutnya</p>
                                <p class="mt-0.5 truncate text-xs font-bold text-zinc-900 dark:text-white">{{ $this->nextMaterial->title }}</p>
                            </div>
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-[#F6C468] text-zinc-900 shadow-2xs transition-transform group-hover:translate-x-0.5">
                                <flux:icon name="arrow-right" class="size-4" />
                            </span>
                        </a>
                    @else
                        <a
                            href="{{ route('materials.index', ['selectedPathId' => $path->id]) }}"
                            wire:navigate
                            class="group flex items-center justify-between gap-3 rounded-2xl border border-emerald-300/80 bg-emerald-50/70 p-4 text-right transition-all hover:border-emerald-400 dark:border-emerald-500/30 dark:bg-emerald-500/10"
                        >
                            <div class="min-w-0 flex-1">
                                <p class="text-[10.5px] font-semibold uppercase tracking-wider text-emerald-700 dark:text-emerald-300">Akhir Silabus</p>
                                <p class="mt-0.5 truncate text-xs font-bold text-zinc-900 dark:text-white">Selesai Semua Modul</p>
                            </div>
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-emerald-500 text-white shadow-2xs">
                                <flux:icon name="check" class="size-4" />
                            </span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
