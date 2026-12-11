<?php

use App\Models\LearningPath;
use App\Models\PathMeeting;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

new #[Title('Alur & Rangkaian Pertemuan')] class extends Component {
    #[Url]
    public ?int $selectedPathId = null;

    public ?int $activeMeetingModalId = null;
    public bool $showMeetingModal = false;

    /**
     * Mount component.
     */
    public function mount(): void
    {
        $user = Auth::user();
        $enrolledIds = $user ? $user->enrollments()->pluck('learning_path_id')->toArray() : [];

        if (! $this->selectedPathId || (! in_array($this->selectedPathId, $enrolledIds) && ! $user?->isAdmin())) {
            $this->selectedPathId = ! empty($enrolledIds) ? $enrolledIds[0] : null;
        }
    }

    /**
     * Get learning paths list.
     * Shows ONLY the paths chosen/enrolled by the user.
     * (If admin has not enrolled, shows all active paths for admin preview).
     */
    #[Computed]
    public function learningPaths()
    {
        $user = Auth::user();
        $enrolledIds = $user ? $user->enrollments()->pluck('learning_path_id')->toArray() : [];

        if (empty($enrolledIds) && $user?->isAdmin()) {
            return LearningPath::withCount('meetings')
                ->where('is_active', true)
                ->get();
        }

        return LearningPath::withCount('meetings')
            ->whereIn('id', $enrolledIds)
            ->where('is_active', true)
            ->get();
    }

    /**
     * Get the active learning path.
     */
    #[Computed]
    public function activePath(): ?LearningPath
    {
        $relations = [
            'meetings.materials',
            'meetings.attendances' => fn ($q) => $q->where('user_id', Auth::id()),
        ];

        if ($this->selectedPathId && $this->learningPaths->contains('id', $this->selectedPathId)) {
            return LearningPath::with($relations)->find($this->selectedPathId);
        }

        $first = $this->learningPaths->first();

        return $first ? LearningPath::with($relations)->find($first->id) : null;
    }

    /**
     * Get user enrolled path IDs.
     */
    #[Computed]
    public function enrolledPathIds(): array
    {
        return Auth::user()->enrollments()->pluck('learning_path_id')->toArray();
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
     * Open meeting details modal.
     */
    public function openMeetingModal(int $meetingId): void
    {
        $this->activeMeetingModalId = $meetingId;
        $this->showMeetingModal = true;
    }
};
?>

<div class="flex flex-col gap-6" x-data="{ filter: 'all' }">
    <!-- Top Bar: Page Context & Path Switcher -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="inline-flex items-center gap-1.5 rounded-full border border-amber-300/60 bg-amber-400/15 px-2.5 py-0.5 text-[11px] font-semibold text-amber-900 dark:border-amber-400/25 dark:bg-amber-400/10 dark:text-[#F6C468]">
                <flux:icon name="presentation-chart-line" class="size-3.5" />
                <span>Learning Roadmap</span>
            </div>
            <h1 class="mt-1.5 text-2xl font-extrabold tracking-tight text-zinc-900 dark:text-white">
                Alur &amp; Rangkaian Pertemuan
            </h1>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('materials.index', ['selectedPathId' => $selectedPathId]) }}"
                wire:navigate
                class="inline-flex items-center gap-2 rounded-xl border border-zinc-200/90 bg-white px-3.5 py-2 text-xs font-semibold text-zinc-700 shadow-2xs transition-all hover:border-amber-300 hover:text-zinc-900 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300 dark:hover:border-amber-500/40 dark:hover:text-white"
            >
                <flux:icon name="book-open" class="size-4 text-amber-600 dark:text-[#F6C468]" />
                <span>Semua Modul Teks</span>
            </a>
        </div>
    </div>

    @if ($this->learningPaths->isNotEmpty())
        <!-- Path Switcher Pills (clean segmented bar when multiple paths) -->
        @if ($this->learningPaths->count() > 1)
            <div class="flex flex-wrap items-center gap-2">
                @foreach ($this->learningPaths as $path)
                    @php
                        $isSelected = $this->activePath?->id === $path->id;
                        $isEnrolled = in_array($path->id, $this->enrolledPathIds, true);
                    @endphp
                    <button
                        type="button"
                        wire:click="$set('selectedPathId', {{ $path->id }})"
                        class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-semibold transition-all cursor-pointer {{ $isSelected ? 'bg-zinc-900 text-white shadow-xs dark:bg-[#F6C468] dark:text-zinc-900' : 'border border-zinc-200/80 bg-white text-zinc-600 hover:border-zinc-300 hover:text-zinc-900 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-400 dark:hover:border-zinc-700 dark:hover:text-zinc-200' }}"
                    >
                        <flux:icon name="{{ $path->icon ?: 'academic-cap' }}" class="size-4" />
                        <span>{{ $path->title }}</span>
                        @if ($isEnrolled)
                            <span class="size-1.5 rounded-full {{ $isSelected ? 'bg-emerald-400 dark:bg-emerald-700' : 'bg-emerald-500' }}" title="Anda terdaftar di path ini"></span>
                        @endif
                    </button>
                @endforeach
            </div>
        @endif

        @if ($this->activePath)
            @php
                $meetings = $this->activePath->meetings;
                $totalMeetings = $meetings->count();
                $completedMeetings = $meetings->filter(fn ($m) => $m->isPast())->count();
                $upcomingMeetings = $totalMeetings - $completedMeetings;
                $sessionProgress = $totalMeetings > 0 ? (int) round(($completedMeetings / $totalMeetings) * 100) : 0;
                $isEnrolledInActive = in_array($this->activePath->id, $this->enrolledPathIds, true);
                $userPoints = auth()->user()->pointsForPath($this->activePath->id);
                $pointsPercent = min(100, (int) round(($userPoints / 600) * 100));
                $nextMeetingId = $meetings->filter(fn ($m) => ! $m->isPast())->sortBy('meeting_date')->first()?->id;
            @endphp

            <!-- Course Roadmap Overview Card (Dicoding-inspired Editorial Hero) -->
            <div class="relative overflow-hidden rounded-3xl border border-amber-200/70 bg-gradient-to-br from-[#FAF7F0] via-white to-[#FDF3DC] p-6 sm:p-7 shadow-[0_14px_40px_-24px_rgba(146,64,14,0.18)] dark:border-amber-500/20 dark:from-zinc-900 dark:via-zinc-900 dark:to-amber-950/20 dark:shadow-none">
                <div class="bg-cit-dot-grid pointer-events-none absolute inset-0 opacity-40 dark:opacity-25"></div>
                <div class="pointer-events-none absolute -right-12 -top-16 size-56 rounded-full bg-[#F6C468]/20 blur-3xl dark:bg-[#F6C468]/10"></div>

                <div class="relative z-10 grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-center">
                    <!-- Left: Path Identity & Session Progress (7 cols) -->
                    <div class="lg:col-span-7 space-y-4">
                        <div class="flex items-start gap-3.5">
                            <span class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-[#F6C468]/25 text-amber-800 ring-1 ring-amber-300/60 dark:bg-[#F6C468]/15 dark:text-[#F6C468] dark:ring-amber-400/25">
                                <flux:icon name="{{ $this->activePath->icon ?: 'academic-cap' }}" class="size-6" />
                            </span>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-amber-700 dark:text-[#F6C468]">
                                        Alur Pembelajaran
                                    </span>
                                    @if ($isEnrolledInActive)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/12 px-2.5 py-0.5 text-[10.5px] font-semibold text-emerald-700 dark:bg-emerald-400/15 dark:text-emerald-300">
                                            <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                            Path Pilihan Anda
                                        </span>
                                    @endif
                                </div>
                                <h2 class="mt-0.5 text-xl font-extrabold tracking-tight text-zinc-900 sm:text-2xl dark:text-white">
                                    {{ $this->activePath->title }}
                                </h2>
                            </div>
                        </div>

                        @if ($this->activePath->description)
                            <p class="max-w-2xl text-xs leading-relaxed text-zinc-600 sm:text-sm dark:text-zinc-400">
                                {{ $this->activePath->description }}
                            </p>
                        @endif

                        <!-- Session Completion Bar -->
                        <div class="max-w-lg space-y-1.5 pt-1">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-medium text-zinc-600 dark:text-zinc-400">Progres Rangkaian Sesi</span>
                                <span class="font-bold tabular-nums text-zinc-900 dark:text-zinc-100">
                                    {{ $completedMeetings }}/{{ $totalMeetings }} Sesi ({{ $sessionProgress }}%)
                                </span>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-zinc-200/80 dark:bg-zinc-800">
                                <div
                                    class="h-full rounded-full bg-gradient-to-r from-[#F6C468] to-amber-500 transition-all duration-500"
                                    style="width: {{ $totalMeetings > 0 ? max(4, $sessionProgress) : 0 }}%"
                                ></div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Clean Metrics & Points Card (5 cols) -->
                    <div class="lg:col-span-5 grid grid-cols-3 gap-2.5 rounded-2xl border border-amber-200/60 bg-white/85 p-4 backdrop-blur-xs shadow-2xs dark:border-zinc-800 dark:bg-zinc-950/75">
                        <div class="rounded-xl bg-[#FAF9F6] p-3 text-center dark:bg-zinc-900">
                            <p class="text-[10.5px] font-semibold uppercase tracking-wider text-zinc-400">Selesai</p>
                            <p class="mt-1 text-xl font-extrabold tabular-nums text-emerald-600 dark:text-emerald-400">{{ $completedMeetings }}</p>
                            <p class="text-[10.5px] text-zinc-500">dari {{ $totalMeetings }} sesi</p>
                        </div>

                        <div class="rounded-xl bg-[#FAF9F6] p-3 text-center dark:bg-zinc-900">
                            <p class="text-[10.5px] font-semibold uppercase tracking-wider text-zinc-400">Mendatang</p>
                            <p class="mt-1 text-xl font-extrabold tabular-nums text-amber-600 dark:text-[#F6C468]">{{ $upcomingMeetings }}</p>
                            <p class="text-[10.5px] text-zinc-500">sesi tersisa</p>
                        </div>

                        <div class="rounded-xl bg-[#FAF9F6] p-3 text-center dark:bg-zinc-900">
                            <p class="text-[10.5px] font-semibold uppercase tracking-wider text-zinc-400">Keaktifan</p>
                            <p class="mt-1 text-xl font-extrabold tabular-nums {{ $userPoints >= 500 ? 'text-emerald-600 dark:text-emerald-400' : 'text-zinc-900 dark:text-white' }}">
                                {{ $userPoints }}
                            </p>
                            <p class="text-[10.5px] text-zinc-500">/ 600 poin</p>
                        </div>

                        <!-- Subtle Points Bar -->
                        <div class="col-span-3 flex items-center justify-between gap-3 border-t border-zinc-100 pt-2.5 text-[11px] dark:border-zinc-800">
                            <span class="font-medium text-zinc-500 dark:text-zinc-400">Target Kelulusan (500 Pt)</span>
                            <div class="flex flex-1 items-center gap-2 max-w-[160px]">
                                <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-zinc-200 dark:bg-zinc-800">
                                    <div
                                        class="h-full rounded-full {{ $userPoints >= 500 ? 'bg-emerald-500' : 'bg-amber-500' }}"
                                        style="width: {{ $pointsPercent }}%"
                                    ></div>
                                </div>
                                <span class="font-bold tabular-nums text-zinc-700 dark:text-zinc-300">{{ $pointsPercent }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Roadmap Section Header + Quick Filter -->
            <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                <div class="flex items-center gap-2">
                    <h3 class="text-sm font-bold text-zinc-900 dark:text-zinc-100">
                        Silabus &amp; Jadwal Pertemuan
                    </h3>
                    <span class="rounded-full bg-zinc-100 px-2 py-0.5 text-[11px] font-semibold tabular-nums text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400">
                        {{ $totalMeetings }} Sesi
                    </span>
                </div>

                @if ($totalMeetings > 0)
                    <div class="inline-flex items-center rounded-xl border border-zinc-200/80 bg-[#FAF9F6] p-1 text-xs dark:border-zinc-800 dark:bg-zinc-900">
                        <button
                            type="button"
                            @click="filter = 'all'"
                            :class="filter === 'all' ? 'bg-white text-zinc-900 shadow-2xs dark:bg-zinc-800 dark:text-white' : 'text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200'"
                            class="rounded-lg px-3 py-1 font-semibold transition-all cursor-pointer"
                        >
                            Semua ({{ $totalMeetings }})
                        </button>
                        <button
                            type="button"
                            @click="filter = 'upcoming'"
                            :class="filter === 'upcoming' ? 'bg-white text-zinc-900 shadow-2xs dark:bg-zinc-800 dark:text-white' : 'text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200'"
                            class="rounded-lg px-3 py-1 font-semibold transition-all cursor-pointer"
                        >
                            Mendatang ({{ $upcomingMeetings }})
                        </button>
                        <button
                            type="button"
                            @click="filter = 'past'"
                            :class="filter === 'past' ? 'bg-white text-zinc-900 shadow-2xs dark:bg-zinc-800 dark:text-white' : 'text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200'"
                            class="rounded-lg px-3 py-1 font-semibold transition-all cursor-pointer"
                        >
                            Selesai ({{ $completedMeetings }})
                        </button>
                    </div>
                @endif
            </div>

            <!-- Dicoding-Style Stepper Timeline -->
            <div class="relative space-y-5">
                @forelse ($meetings as $meeting)
                    @php
                        $isPast = $meeting->isPast();
                        $isNext = ! $isPast && ($nextMeetingId === $meeting->id);
                        $myAttendance = $meeting->attendances->first();
                        $hasRecapLinks = filled($meeting->recap_slides_url) || filled($meeting->recap_recording_url);
                    @endphp

                    <div
                        x-show="filter === 'all' || (filter === 'past' && {{ $isPast ? 'true' : 'false' }}) || (filter === 'upcoming' && {{ ! $isPast ? 'true' : 'false' }})"
                        class="animate-cit-step-in group relative flex items-stretch gap-4 sm:gap-5"
                        style="animation-delay: {{ min($loop->index * 70, 420) }}ms"
                    >
                        <!-- Stepper Rail & Node -->
                        <div class="flex flex-col items-center">
                            <div class="relative flex size-10 sm:size-11 shrink-0 items-center justify-center">
                                @if ($isNext)
                                    <span class="animate-cit-node-ping pointer-events-none absolute inset-0 rounded-full bg-[#F6C468]/60 dark:bg-[#F6C468]/40"></span>
                                @endif

                                <div class="relative z-10 flex size-10 sm:size-11 items-center justify-center rounded-full text-sm font-extrabold transition-transform duration-200 group-hover:scale-105 {{ $isPast ? 'bg-emerald-500 text-white shadow-xs' : ($isNext ? 'bg-[#F6C468] text-zinc-900 ring-4 ring-amber-400/25 shadow-xs' : 'border-2 border-zinc-200 bg-white text-zinc-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-400') }}">
                                    @if ($isPast)
                                        <flux:icon name="check" class="size-5 stroke-[2.5]" />
                                    @else
                                        {{ $meeting->meeting_number }}
                                    @endif
                                </div>
                            </div>

                            @if (! $loop->last)
                                <div class="relative my-1.5 w-0.5 flex-1 overflow-hidden rounded-full {{ $isPast ? 'bg-emerald-200/90 dark:bg-emerald-500/25' : 'bg-zinc-200 dark:bg-zinc-800' }}">
                                    @if ($isPast)
                                        <span class="animate-cit-rail-flow absolute inset-x-0 top-0 h-1/3 rounded-full bg-gradient-to-b from-transparent via-emerald-500 to-amber-400"></span>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <!-- Clean Syllabus Card -->
                        <div class="mb-1 flex-1 rounded-2xl border bg-white p-5 sm:p-6 shadow-2xs transition-all dark:bg-zinc-900/90 {{ $isNext ? 'border-amber-300/90 ring-1 ring-amber-300/40 dark:border-amber-500/40 dark:ring-amber-500/20' : 'border-zinc-200/80 hover:border-zinc-300/90 dark:border-zinc-800 dark:hover:border-zinc-700' }}">
                            <!-- Card Top Header -->
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div class="space-y-2">
                                    <!-- Status & Attendance Badges -->
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="rounded-lg bg-zinc-100 px-2.5 py-0.5 text-[11px] font-bold text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">
                                            Pertemuan {{ $meeting->meeting_number }}
                                        </span>

                                        @if ($isPast)
                                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/12 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 dark:bg-emerald-400/15 dark:text-emerald-300">
                                                <flux:icon name="check-circle" class="size-3.5" />
                                                <span>Selesai</span>
                                            </span>
                                        @elseif ($isNext)
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#F6C468] px-2.5 py-0.5 text-[11px] font-bold text-zinc-900">
                                                <span class="relative flex size-2">
                                                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-amber-900/60"></span>
                                                    <span class="relative inline-flex size-2 rounded-full bg-amber-900"></span>
                                                </span>
                                                <span>Sesi Berikutnya</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 rounded-full bg-zinc-100 px-2.5 py-0.5 text-[11px] font-medium text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400">
                                                Mendatang
                                            </span>
                                        @endif

                                        @if ($myAttendance)
                                            @if ($myAttendance->status === 'hadir')
                                                <span class="inline-flex items-center gap-1 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 dark:text-emerald-300">
                                                    ✓ Hadir (+{{ $myAttendance->points }} Pt)
                                                </span>
                                            @elseif ($myAttendance->status === 'izin')
                                                <span class="inline-flex items-center gap-1 rounded-full border border-amber-500/20 bg-amber-500/10 px-2.5 py-0.5 text-[11px] font-semibold text-amber-700 dark:text-amber-300">
                                                    ! Izin (+{{ $myAttendance->points }} Pt)
                                                </span>
                                            @elseif ($myAttendance->status === 'alpha')
                                                <span class="inline-flex items-center gap-1 rounded-full border border-red-500/20 bg-red-500/10 px-2.5 py-0.5 text-[11px] font-semibold text-red-600 dark:text-red-400">
                                                    ✕ Tidak Hadir (0 Pt)
                                                </span>
                                            @endif
                                        @endif
                                    </div>

                                    <!-- Title & Description -->
                                    <div>
                                        <h4 class="text-base font-bold tracking-tight text-zinc-900 sm:text-lg dark:text-white">
                                            {{ $meeting->title }}
                                        </h4>
                                        @if ($meeting->description)
                                            <p class="mt-1 text-xs leading-relaxed text-zinc-600 sm:text-sm dark:text-zinc-400">
                                                {{ $meeting->description }}
                                            </p>
                                        @endif
                                    </div>

                                    <!-- Clean Inline Metadata Strip (Date, Time, Location) -->
                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 pt-1 text-xs text-zinc-500 dark:text-zinc-400">
                                        <span class="inline-flex items-center gap-1.5 font-medium">
                                            <flux:icon name="calendar" class="size-3.5 text-amber-600 dark:text-[#F6C468]" />
                                            <span>
                                                {{ $meeting->meeting_date->translatedFormat('l, d F Y') }} &middot; {{ $meeting->meeting_date->format('H:i') }} WIB
                                                @if ($meeting->end_time)
                                                    - {{ $meeting->end_time }}
                                                @endif
                                            </span>
                                        </span>
                                        <span class="inline-flex items-center gap-1.5 font-medium">
                                            <flux:icon name="map-pin" class="size-3.5 text-amber-600 dark:text-[#F6C468]" />
                                            <span class="text-zinc-700 dark:text-zinc-300">{{ $meeting->location ?? 'Online Meeting' }}</span>
                                        </span>
                                    </div>
                                </div>

                                <!-- Primary Join Live Button for Upcoming Sessions -->
                                @if ($meeting->meeting_url && ! $isPast)
                                    <div class="shrink-0">
                                        <a
                                            href="{{ $meeting->meeting_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center gap-2 rounded-xl bg-[#F6C468] px-4 py-2.5 text-xs font-bold text-zinc-900 shadow-xs transition-all hover:bg-[#EEB852] active:scale-[0.98]"
                                        >
                                            <flux:icon name="video-camera" class="size-4" />
                                            <span>Gabung Sesi Live</span>
                                        </a>
                                    </div>
                                @endif
                            </div>

                            <!-- Lightweight Preparation Note (Left-Accent Callout) -->
                            @if ($meeting->notes)
                                <div class="mt-4 flex items-start gap-2.5 rounded-r-xl border-l-2 border-amber-400 bg-amber-50/60 px-3.5 py-2.5 text-xs dark:border-amber-500/70 dark:bg-amber-500/[0.07]">
                                    <flux:icon name="clipboard-document-list" class="mt-0.5 size-4 shrink-0 text-amber-600 dark:text-[#F6C468]" />
                                    <div>
                                        <span class="font-bold text-amber-900 dark:text-[#F6C468]">Persiapan:</span>
                                        <span class="text-zinc-700 dark:text-zinc-300">{{ $meeting->notes }}</span>
                                    </div>
                                </div>
                            @endif

                            <!-- Post-Session Recap & Recordings (Clean Structured Panel) -->
                            @if ($isPast)
                                <div class="mt-4 rounded-xl border border-zinc-200/70 bg-[#FAF9F6] p-4 text-xs dark:border-zinc-800 dark:bg-zinc-950/60">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center gap-1.5 font-bold text-zinc-800 dark:text-zinc-200">
                                            <flux:icon name="sparkles" class="size-3.5 text-amber-600 dark:text-[#F6C468]" />
                                            <span>Rangkuman Materi</span>
                                        </span>
                                        @if ($hasRecapLinks)
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                @if ($meeting->recap_slides_url)
                                                    <a
                                                        href="{{ $meeting->recap_slides_url }}"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-zinc-700 transition-colors hover:border-amber-300 hover:text-zinc-900 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300 dark:hover:border-amber-500/40"
                                                    >
                                                        <flux:icon name="document-text" class="size-3.5 text-amber-600 dark:text-[#F6C468]" />
                                                        <span>Slide Materi</span>
                                                    </a>
                                                @endif
                                                @if ($meeting->recap_recording_url)
                                                    <a
                                                        href="{{ $meeting->recap_recording_url }}"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-zinc-700 transition-colors hover:border-amber-300 hover:text-zinc-900 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300 dark:hover:border-amber-500/40"
                                                    >
                                                        <flux:icon name="play-circle" class="size-3.5 text-amber-600 dark:text-[#F6C468]" />
                                                        <span>Rekaman</span>
                                                    </a>
                                                @endif
                                            </div>
                                        @endif
                                    </div>

                                    @if ($meeting->recap_summary)
                                        <div class="mt-2 leading-relaxed text-zinc-600 dark:text-zinc-400">
                                            {!! nl2br(e($meeting->recap_summary)) !!}
                                        </div>
                                    @else
                                        <p class="mt-1.5 text-zinc-400 dark:text-zinc-500">
                                            Rangkuman sesi sedang disiapkan oleh instruktur dan akan muncul di sini setelah tersedia.
                                        </p>
                                    @endif
                                </div>
                            @endif

                            <!-- Related Modules (Dicoding Syllabus List Style) -->
                            @if ($meeting->materials->count() > 0)
                                <div class="mt-4 border-t border-zinc-100 pt-4 dark:border-zinc-800">
                                    <p class="mb-2.5 text-[11px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500">
                                        Modul Terkait ({{ $meeting->materials->count() }})
                                    </p>

                                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                        @foreach ($meeting->materials as $mat)
                                            @php
                                                $isCompleted = in_array($mat->id, $this->completedMaterialIds, true);
                                            @endphp
                                            <a
                                                href="{{ route('materials.show', [$this->activePath->slug, $mat->slug]) }}"
                                                wire:navigate
                                                class="group/mod flex items-center justify-between gap-3 rounded-xl border border-zinc-200/80 bg-white px-3.5 py-2.5 transition-all hover:border-amber-300/90 hover:bg-[#FAF9F6] dark:border-zinc-800 dark:bg-zinc-950/50 dark:hover:border-amber-500/40 dark:hover:bg-zinc-900"
                                            >
                                                <div class="flex min-w-0 items-center gap-2.5">
                                                    <span class="flex size-7 shrink-0 items-center justify-center rounded-lg {{ $isCompleted ? 'bg-emerald-500/12 text-emerald-600 dark:text-emerald-400' : 'bg-amber-500/12 text-amber-600 dark:text-[#F6C468]' }}">
                                                        <flux:icon name="{{ $isCompleted ? 'check' : 'book-open' }}" class="size-3.5" />
                                                    </span>
                                                    <div class="min-w-0">
                                                        <p class="truncate text-xs font-bold text-zinc-900 transition-colors group-hover/mod:text-amber-800 dark:text-zinc-100 dark:group-hover/mod:text-[#F6C468]">
                                                            Modul {{ $mat->order }}: {{ $mat->title }}
                                                        </p>
                                                        <p class="text-[11px] text-zinc-400 dark:text-zinc-500">
                                                            {{ $mat->read_time_minutes }} menit baca
                                                        </p>
                                                    </div>
                                                </div>

                                                @if ($isCompleted)
                                                    <span class="shrink-0 rounded-full bg-emerald-500/12 px-2.5 py-0.5 text-[10.5px] font-semibold text-emerald-700 dark:text-emerald-300">
                                                        Selesai ✓
                                                    </span>
                                                @else
                                                    <span class="shrink-0 rounded-lg bg-zinc-100 px-2.5 py-1 text-[11px] font-semibold text-zinc-700 transition-colors group-hover/mod:bg-[#F6C468] group-hover/mod:text-zinc-900 dark:bg-zinc-800 dark:text-zinc-300">
                                                        Baca &rarr;
                                                    </span>
                                                @endif
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-zinc-200 bg-[#FAF9F6] py-14 text-center dark:border-zinc-800 dark:bg-zinc-900/40">
                        <span class="flex size-12 items-center justify-center rounded-2xl bg-amber-500/12 text-amber-600 dark:text-[#F6C468]">
                            <flux:icon name="calendar" class="size-6" />
                        </span>
                        <h3 class="mt-3 text-sm font-bold text-zinc-900 dark:text-zinc-100">Belum ada alur pertemuan</h3>
                        <p class="mt-1 max-w-sm text-xs text-zinc-500 dark:text-zinc-400">
                            Jadwal pertemuan untuk path ini akan segera diperbarui oleh instruktur atau admin.
                        </p>
                    </div>
                @endforelse
            </div>
        @endif
    @else
        <div class="rounded-3xl border border-zinc-200/80 bg-gradient-to-br from-[#FAF7F0] via-white to-[#FDF3DC]/60 p-8 sm:p-12 text-center shadow-2xs dark:border-zinc-800 dark:from-zinc-900 dark:via-zinc-900 dark:to-zinc-900">
            <div class="mx-auto mb-4 flex size-14 items-center justify-center rounded-2xl bg-amber-500/15 text-amber-700 dark:bg-amber-400/15 dark:text-[#F6C468]">
                <flux:icon name="academic-cap" class="size-7" />
            </div>
            <h3 class="text-lg font-extrabold tracking-tight text-zinc-900 dark:text-white">
                Belum Ada Path Learning yang Dipilih
            </h3>
            <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-zinc-500 dark:text-zinc-400">
                Halaman ini menampilkan alur dan rangkaian pertemuan untuk learning path yang Anda ikuti. Pilih path pembelajaran terlebih dahulu untuk mulai belajar.
            </p>
            <div class="mt-6">
                <a
                    href="{{ route('learning-paths.index') }}"
                    wire:navigate
                    class="inline-flex items-center gap-2 rounded-xl bg-[#F6C468] px-5 py-2.5 text-xs font-bold text-zinc-900 shadow-xs transition-all hover:bg-[#EEB852]"
                >
                    <flux:icon name="plus" class="size-4" />
                    <span>Pilih Path Learning Sekarang</span>
                </a>
            </div>
        </div>
    @endif
</div>
