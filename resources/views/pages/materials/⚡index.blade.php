<?php

use App\Models\LearningPath;
use App\Models\Material;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

new #[Title('Materi Pembelajaran')] class extends Component {
    #[Url]
    public string $search = '';

    #[Url]
    public ?int $selectedPathId = null;

    #[Url]
    public string $statusFilter = 'all'; // 'all', 'completed', 'uncompleted'

    /**
     * Get list of all active paths for filter tabs.
     */
    #[Computed]
    public function learningPaths()
    {
        return LearningPath::where('is_active', true)->withCount('materials')->get();
    }

    /**
     * Get completed material IDs for the current user.
     */
    #[Computed]
    public function completedMaterialIds(): array
    {
        return Auth::user()->completedMaterials()->pluck('materials.id')->toArray();
    }

    /**
     * Overall published materials reading progress.
     */
    #[Computed]
    public function progressStats(): array
    {
        $total = Material::where('is_published', true)->count();
        $completed = count($this->completedMaterialIds);
        $percentage = $total > 0 ? min(100, (int) round(($completed / $total) * 100)) : 0;

        return [
            'total' => $total,
            'completed' => $completed,
            'percentage' => $percentage,
        ];
    }

    /**
     * Get filtered materials.
     */
    #[Computed]
    public function materials()
    {
        $completedIds = $this->completedMaterialIds;

        $query = Material::with(['learningPath', 'pathMeeting'])
            ->where('is_published', true);

        if ($this->selectedPathId) {
            $query->where('learning_path_id', $this->selectedPathId);
        }

        if (! empty($this->search)) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%'.$this->search.'%')
                    ->orWhere('summary', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->statusFilter === 'completed') {
            $query->whereIn('id', $completedIds);
        } elseif ($this->statusFilter === 'uncompleted') {
            $query->whereNotIn('id', $completedIds);
        }

        return $query->orderBy('learning_path_id')->orderBy('order')->get();
    }

    /**
     * Set active path filter.
     */
    public function setPathFilter(?int $pathId): void
    {
        $this->selectedPathId = $pathId;
    }
};
?>

<div class="flex flex-col gap-6">
    @php
        $progress = $this->progressStats;
    @endphp

    <!-- Warm-Editorial Library Header -->
    <div class="relative overflow-hidden rounded-3xl border border-amber-200/70 bg-gradient-to-br from-[#FAF7F0] via-white to-[#FDF3DC] p-6 sm:p-7 shadow-[0_14px_40px_-24px_rgba(146,64,14,0.18)] dark:border-amber-500/20 dark:from-zinc-900 dark:via-zinc-900 dark:to-amber-950/20 dark:shadow-none">
        <div class="bg-cit-dot-grid pointer-events-none absolute inset-0 opacity-40 dark:opacity-25"></div>
        <div class="pointer-events-none absolute -right-12 -top-16 size-56 rounded-full bg-[#F6C468]/20 blur-3xl dark:bg-[#F6C468]/10"></div>

        <div class="relative z-10 flex flex-col justify-between gap-5 lg:flex-row lg:items-center">
            <div class="max-w-2xl space-y-2.5">
                <div class="inline-flex items-center gap-1.5 rounded-full border border-amber-300/60 bg-amber-400/15 px-3 py-0.5 text-[11px] font-semibold text-amber-900 dark:border-amber-400/25 dark:bg-amber-400/10 dark:text-[#F6C468]">
                    <flux:icon name="book-open" class="size-3.5" />
                    <span>Perpustakaan Modul CIT</span>
                </div>
                <h1 class="text-2xl font-extrabold tracking-tight text-zinc-900 sm:text-[26px] dark:text-white">
                    Materi Pembelajaran
                </h1>
                <p class="text-xs leading-relaxed text-zinc-600 sm:text-sm dark:text-zinc-400">
                    Eksplorasi seluruh silabus dan modul bacaan per learning path yang dapat Anda pelajari kapan saja sesuai ritme belajar Anda.
                </p>
            </div>

            <!-- Compact Reading Progress Card -->
            <div class="flex shrink-0 flex-col gap-3 rounded-2xl border border-amber-200/60 bg-white/85 p-4 backdrop-blur-xs shadow-2xs sm:min-w-[250px] dark:border-zinc-800 dark:bg-zinc-950/75">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-[10.5px] font-semibold uppercase tracking-wider text-zinc-400 dark:text-zinc-500">
                            Progres Membaca
                        </p>
                        <p class="mt-0.5 text-sm font-bold tabular-nums text-zinc-900 dark:text-white">
                            {{ $progress['completed'] }}/{{ $progress['total'] }} Modul Selesai
                        </p>
                    </div>
                    <span class="rounded-lg bg-amber-500/12 px-2.5 py-1 text-xs font-extrabold tabular-nums text-amber-800 dark:bg-amber-400/15 dark:text-[#F6C468]">
                        {{ $progress['percentage'] }}%
                    </span>
                </div>

                <div class="h-1.5 w-full overflow-hidden rounded-full bg-zinc-200/80 dark:bg-zinc-800">
                    <div
                        class="h-full rounded-full bg-gradient-to-r from-[#F6C468] to-amber-500 transition-all duration-500"
                        style="width: {{ $progress['total'] > 0 ? max(4, $progress['percentage']) : 0 }}%"
                    ></div>
                </div>

                <a
                    href="{{ route('learning-paths.index') }}"
                    wire:navigate
                    class="inline-flex items-center justify-between text-[11px] font-semibold text-zinc-500 transition-colors hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white"
                >
                    <span class="inline-flex items-center gap-1.5">
                        <flux:icon name="academic-cap" class="size-3.5 text-amber-600 dark:text-[#F6C468]" />
                        <span>Pilih / Cek Path Anda</span>
                    </span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Unified Filter & Search Toolbar -->
    <div class="flex flex-col gap-3 rounded-2xl border border-zinc-200/80 bg-white p-3.5 shadow-2xs lg:flex-row lg:items-center lg:justify-between dark:border-zinc-800 dark:bg-zinc-900/90">
        <!-- Path Filter Pills -->
        <div class="flex flex-wrap items-center gap-1.5">
            <button
                type="button"
                wire:click="setPathFilter(null)"
                class="rounded-xl px-3.5 py-1.5 text-xs font-semibold transition-all cursor-pointer {{ $selectedPathId === null ? 'bg-zinc-900 text-white shadow-2xs dark:bg-[#F6C468] dark:text-zinc-900' : 'bg-[#FAF9F6] text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:bg-zinc-800/70 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200' }}"
            >
                Semua Path
            </button>

            @foreach ($this->learningPaths as $path)
                @php
                    $isPathSelected = $selectedPathId === $path->id;
                @endphp
                <button
                    type="button"
                    wire:click="setPathFilter({{ $path->id }})"
                    class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-1.5 text-xs font-semibold transition-all cursor-pointer {{ $isPathSelected ? 'bg-[#F6C468] text-zinc-900 font-bold shadow-2xs' : 'bg-[#FAF9F6] text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:bg-zinc-800/70 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200' }}"
                >
                    <span>{{ $path->title }}</span>
                    <span class="rounded-full px-1.5 py-0.2 text-[10px] font-bold tabular-nums {{ $isPathSelected ? 'bg-zinc-900/12 text-zinc-900' : 'bg-zinc-200/70 text-zinc-500 dark:bg-zinc-700 dark:text-zinc-300' }}">
                        {{ $path->materials_count }}
                    </span>
                </button>
            @endforeach
        </div>

        <!-- Search & Status Filter -->
        <div class="flex items-center gap-2.5 w-full lg:w-auto">
            <div class="flex-1 lg:w-60">
                <flux:input
                    wire:model.live.debounce.300ms="search"
                    placeholder="Cari judul atau topik modul..."
                    icon="magnifying-glass"
                    size="sm"
                    clearable
                />
            </div>
            <div class="w-36 shrink-0">
                <flux:select wire:model.live="statusFilter" size="sm">
                    <option value="all">Semua Status</option>
                    <option value="completed">Selesai Dibaca</option>
                    <option value="uncompleted">Belum Selesai</option>
                </flux:select>
            </div>
        </div>
    </div>

    <!-- Materials Grid -->
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($this->materials as $material)
            @php
                $isCompleted = in_array($material->id, $this->completedMaterialIds, true);
            @endphp

            <div class="group relative flex flex-col justify-between overflow-hidden rounded-2xl border border-zinc-200/80 bg-white shadow-2xs transition-all duration-150 hover:-translate-y-0.5 hover:border-amber-300/90 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900/90 dark:hover:border-amber-500/40">
                <!-- Subtle Top Status Accent Bar -->
                <div class="h-1 w-full {{ $isCompleted ? 'bg-emerald-500' : 'bg-gradient-to-r from-[#F6C468] to-amber-400' }}"></div>

                <div class="flex flex-1 flex-col justify-between p-5">
                    <div class="space-y-3.5">
                        <!-- Top Meta Row -->
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-lg bg-[#FAF9F6] px-2.5 py-1 text-[11px] font-semibold text-zinc-600 ring-1 ring-zinc-200/70 dark:bg-zinc-800 dark:text-zinc-300 dark:ring-zinc-700/60">
                                <flux:icon name="{{ $material->learningPath->icon ?: 'academic-cap' }}" class="size-3.5 text-amber-600 dark:text-[#F6C468]" />
                                <span class="truncate max-w-[165px]">{{ $material->learningPath->title }}</span>
                            </span>

                            @if ($isCompleted)
                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-emerald-500/12 px-2.5 py-0.5 text-[10.5px] font-bold text-emerald-700 dark:bg-emerald-400/15 dark:text-emerald-300">
                                    <flux:icon name="check-circle" class="size-3.5" />
                                    <span>Selesai</span>
                                </span>
                            @else
                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-zinc-100 px-2.5 py-0.5 text-[10.5px] font-medium text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400">
                                    Belum Selesai
                                </span>
                            @endif
                        </div>

                        <!-- Module Number, Read Time & Meeting -->
                        <div class="flex flex-wrap items-center gap-1.5 text-[11px] font-semibold">
                            <span class="rounded-md bg-amber-500/12 px-2 py-0.5 text-amber-800 dark:bg-amber-400/15 dark:text-[#F6C468]">
                                Modul {{ $material->order }}
                            </span>
                            <span class="inline-flex items-center gap-1 text-zinc-500 dark:text-zinc-400">
                                <flux:icon name="clock" class="size-3" />
                                <span>{{ $material->read_time_minutes }} mnt baca</span>
                            </span>
                            @if ($material->pathMeeting)
                                <span class="text-zinc-300 dark:text-zinc-700">&middot;</span>
                                <span class="text-zinc-600 dark:text-zinc-300">
                                    Pertemuan {{ $material->pathMeeting->meeting_number }}
                                </span>
                            @endif
                        </div>

                        <!-- Title & Summary -->
                        <div>
                            <a
                                href="{{ route('materials.show', [$material->learningPath->slug, $material->slug]) }}"
                                wire:navigate
                                class="block text-base font-bold leading-snug text-zinc-900 transition-colors group-hover:text-amber-800 line-clamp-2 dark:text-white dark:group-hover:text-[#F6C468]"
                            >
                                {{ $material->title }}
                            </a>
                            <p class="mt-2 text-xs leading-relaxed text-zinc-500 line-clamp-3 dark:text-zinc-400">
                                {{ $material->summary ?? Str::limit(strip_tags($material->content), 130) }}
                            </p>
                        </div>
                    </div>

                    <!-- Footer Action -->
                    <div class="mt-5 flex items-center justify-between gap-3 border-t border-zinc-100 pt-4 dark:border-zinc-800">
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-zinc-400 dark:text-zinc-500">
                            <flux:icon name="{{ $material->resource_url ? 'link' : 'document-text' }}" class="size-3.5" />
                            <span>{{ $material->resource_url ? 'Ada Lampiran' : 'Modul Teks' }}</span>
                        </span>

                        <a
                            href="{{ route('materials.show', [$material->learningPath->slug, $material->slug]) }}"
                            wire:navigate
                            class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-bold transition-all {{ $isCompleted ? 'border border-zinc-200 bg-zinc-50 text-zinc-700 hover:border-zinc-300 hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200' : 'bg-[#F6C468] text-zinc-900 shadow-2xs hover:bg-[#EEB852]' }}"
                        >
                            <span>{{ $isCompleted ? 'Baca Ulang' : 'Baca Materi' }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full flex flex-col items-center justify-center rounded-2xl border border-dashed border-zinc-200 bg-[#FAF9F6] py-14 text-center dark:border-zinc-800 dark:bg-zinc-900/40">
                <span class="flex size-12 items-center justify-center rounded-2xl bg-amber-500/12 text-amber-600 dark:text-[#F6C468]">
                    <flux:icon name="document-text" class="size-6" />
                </span>
                <h3 class="mt-3 text-sm font-bold text-zinc-900 dark:text-zinc-100">Tidak ada materi yang ditemukan</h3>
                <p class="mt-1 max-w-sm text-xs text-zinc-500 dark:text-zinc-400">
                    Coba sesuaikan kata kunci pencarian atau pilih filter path lainnya di atas.
                </p>
            </div>
        @endforelse
    </div>
</div>
