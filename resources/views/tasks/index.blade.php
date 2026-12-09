{{-- resources/views/tasks/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Tugas')
@section('page-title', 'Tugas')

@section('content')

@php
$ongoing = $tasks->where('status', '!=', 'completed');
$completed = $tasks->where('status', 'completed');

$categoryLabels = [
'academic' => 'Akademik',
'organization' => 'Organisasi',
'personal' => 'Pribadi',
];
@endphp

{{-- Gaya khusus halaman ini --}}
<style>
    .mc-tab-on {
        background: var(--mc-btn);
        color: #FFFFFF;
    }

    .mc-tab-off {
        color: var(--mc-muted);
        background: transparent;
    }

    .mc-tab-off:hover {
        background: var(--mc-soft);
        color: var(--mc-ink);
    }

    .mc-count-on {
        color: #FFFFFF;
    }

    .mc-count-off {
        color: var(--mc-faint);
    }

    /* Baris tugas selesai */
    .mc-task-completed {
        background: var(--mc-surface-2);
    }

    /* Perbaikan hover */
    .mc-row:hover {
        background: var(--mc-surface-2);
    }
</style>

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h1 class="text-3xl sm:text-4xl font-semibold leading-tight">
                Tugas dan tenggat
            </h1>

            <p class="mt-2 mc-muted">
                Kelola tugasmu satu per satu agar tidak menumpuk.
            </p>
        </div>

        <a href="{{ route('tasks.create') }}" class="mc-btn mc-btn-primary">
            <x-icon name="plus" size="w-4 h-4" />
            Tambah tugas
        </a>

    </div>


    <div x-data="{ activeTab: 'ongoing' }" class="space-y-5">

        {{-- Tab --}}
        <div class="mc-card p-2" role="tablist">

            <div class="grid grid-cols-2 gap-2">

                <button
                    type="button"
                    role="tab"
                    @click="activeTab = 'ongoing'"
                    :aria-selected="activeTab === 'ongoing'"
                    :class="activeTab === 'ongoing' ? 'mc-tab-on' : 'mc-tab-off'"
                    class="rounded-full px-3 sm:px-5 py-3 text-sm font-semibold transition">

                    Berjalan

                    <span class="ml-1" :class="activeTab === 'ongoing' ? 'mc-count-on' : 'mc-count-off'">
                        ({{ $ongoing->count() }})
                    </span>

                </button>


                <button
                    type="button"
                    role="tab"
                    @click="activeTab = 'complete'"
                    :aria-selected="activeTab === 'complete'"
                    :class="activeTab === 'complete' ? 'mc-tab-on' : 'mc-tab-off'"
                    class="rounded-full px-3 sm:px-5 py-3 text-sm font-semibold transition">

                    Selesai

                    <span class="ml-1" :class="activeTab === 'complete' ? 'mc-count-on' : 'mc-count-off'">
                        ({{ $completed->count() }})
                    </span>

                </button>

            </div>

        </div>


        {{-- ================================================= --}}
        {{-- BERJALAN --}}
        {{-- ================================================= --}}

        <div x-show="activeTab === 'ongoing'" x-transition.opacity class="mc-card">

            <div class="px-5 sm:px-7 py-5 border-b mc-divider">

                <h2 class="text-xl sm:text-2xl font-semibold">
                    Tugas berjalan
                </h2>

                <p class="mt-1 text-sm mc-muted">
                    Yang masih perlu kamu kerjakan. Mulai dari yang paling kecil juga tidak apa apa.
                </p>

            </div>


            @if ($ongoing->count() > 0)

            <div class="divide-y mc-divider">

                @foreach ($ongoing as $task)

                <div class="mc-row p-5 sm:p-7">

                    <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-5">

                        {{-- Informasi --}}
                        <div class="min-w-0">

                            <div class="flex flex-wrap items-center gap-2">

                                <h3 class="text-base font-semibold mc-sans break-words">
                                    {{ $task->title }}
                                </h3>

                                @if ($task->priority === 'high')
                                <span class="mc-badge mc-b-high">Prioritas tinggi</span>
                                @elseif ($task->priority === 'medium')
                                <span class="mc-badge mc-b-med">Prioritas sedang</span>
                                @else
                                <span class="mc-badge mc-b-low">Prioritas rendah</span>
                                @endif

                                @if ($task->status === 'in_progress')
                                <span class="mc-badge mc-b-progress">Sedang dikerjakan</span>
                                @else
                                <span class="mc-badge mc-b-todo">Belum dikerjakan</span>
                                @endif

                            </div>


                            @if ($task->description)

                            <p class="mt-2 text-sm mc-muted line-clamp-2">
                                {{ $task->description }}
                            </p>

                            @endif


                            <div class="mt-3 flex flex-wrap gap-x-5 gap-y-2 text-xs mc-muted">

                                <span class="inline-flex items-center gap-1.5">
                                    <x-icon name="calendar" size="w-4 h-4" />
                                    {{ \Carbon\Carbon::parse($task->deadline)->translatedFormat('d F Y, H:i') }}
                                </span>

                                <span class="inline-flex items-center gap-1.5">
                                    <x-icon name="clock" size="w-4 h-4" />
                                    {{ $task->estimated_duration }} menit
                                </span>

                                <span class="inline-flex items-center gap-1.5">
                                    <x-icon name="tag" size="w-4 h-4" />
                                    {{ $categoryLabels[$task->category] ?? 'Lainnya' }}
                                </span>

                            </div>

                        </div>


                        {{-- Aksi --}}
                        <div class="flex flex-wrap items-center gap-2 shrink-0">

                            <a
                                href="{{ route('tasks.smart-schedule', $task) }}"
                                @if ($task->status === 'in_progress')
                                onclick="return confirm('Jadwal tugas ini sudah diatur. Mau menggantinya?')"
                                @endif
                                class="mc-btn mc-btn-sm mc-btn-primary">

                                @if ($task->status === 'in_progress')
                                Ganti jadwal
                                @else
                                Atur jadwal
                                @endif

                            </a>


                            <form action="{{ route('tasks.complete', $task) }}" method="POST">

                                @csrf

                                <button type="submit" class="mc-btn mc-btn-sm mc-btn-soft">
                                    <x-icon name="check" size="w-4 h-4" />
                                    Selesai
                                </button>

                            </form>


                            <a href="{{ route('tasks.show', $task) }}" class="mc-btn mc-btn-sm mc-btn-ghost">
                                Detail
                            </a>


                            <a href="{{ route('tasks.edit', $task) }}" class="mc-btn mc-btn-sm mc-btn-ghost">
                                Ubah
                            </a>


                            <form
                                action="{{ route('tasks.destroy', $task) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus tugas ini? Tindakan ini tidak bisa dibatalkan.')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="mc-btn mc-btn-sm mc-btn-danger">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

                @endforeach

            </div>

            @else

            <div class="px-6 py-16">

                <div class="mc-empty" style="border: 0;">

                    <div class="mc-empty-icon">
                        <x-icon name="check" size="w-6 h-6" />
                    </div>

                    <h3 class="text-lg font-semibold">
                        Tidak ada tugas berjalan
                    </h3>

                    <p class="mt-2 text-sm mc-muted">
                        Semua tugas sudah selesai. Kamu boleh beristirahat.
                    </p>

                </div>

            </div>

            @endif

        </div>


        {{-- ================================================= --}}
        {{-- SELESAI --}}
        {{-- ================================================= --}}

        <div x-show="activeTab === 'complete'" x-cloak x-transition.opacity class="mc-card">

            <div class="px-5 sm:px-7 py-5 border-b mc-divider">

                <h2 class="text-xl sm:text-2xl font-semibold">
                    Tugas selesai
                </h2>

                <p class="mt-1 text-sm mc-muted">
                    Setiap tugas di sini adalah hal yang sudah kamu lewati.
                </p>

            </div>


            @if ($completed->count() > 0)

            <div class="divide-y mc-divider">

                @foreach ($completed as $task)

                <div class="mc-task-completed p-5 sm:p-7">

                    <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-5">

                        <div class="min-w-0">

                            <div class="flex flex-wrap items-center gap-2">

                                <h3 class="text-base font-semibold mc-sans mc-muted line-through break-words">
                                    {{ $task->title }}
                                </h3>

                                <span class="mc-badge mc-b-low">
                                    <x-icon name="check" size="w-3.5 h-3.5" />
                                    Selesai
                                </span>

                            </div>


                            @if ($task->description)

                            <p class="mt-2 text-sm mc-faint line-clamp-2">
                                {{ $task->description }}
                            </p>

                            @endif


                            <div class="mt-3 flex flex-wrap gap-x-5 gap-y-2 text-xs mc-faint">

                                <span class="inline-flex items-center gap-1.5">
                                    <x-icon name="calendar" size="w-4 h-4" />
                                    {{ \Carbon\Carbon::parse($task->deadline)->translatedFormat('d F Y, H:i') }}
                                </span>

                                <span class="inline-flex items-center gap-1.5">
                                    <x-icon name="clock" size="w-4 h-4" />
                                    {{ $task->estimated_duration }} menit
                                </span>

                                <span class="inline-flex items-center gap-1.5">
                                    <x-icon name="tag" size="w-4 h-4" />
                                    {{ $categoryLabels[$task->category] ?? 'Lainnya' }}
                                </span>

                            </div>

                        </div>


                        <div class="flex flex-wrap items-center gap-2 shrink-0">

                            <form action="{{ route('tasks.reopen', $task) }}" method="POST">

                                @csrf

                                <button type="submit" class="mc-btn mc-btn-sm mc-btn-ghost">
                                    Buka kembali
                                </button>

                            </form>


                            <a href="{{ route('tasks.show', $task) }}" class="mc-btn mc-btn-sm mc-btn-ghost">
                                Detail
                            </a>


                            <form
                                action="{{ route('tasks.destroy', $task) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus tugas ini? Tindakan ini tidak bisa dibatalkan.')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="mc-btn mc-btn-sm mc-btn-danger">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

                @endforeach

            </div>

            @else

            <div class="px-6 py-16">

                <div class="mc-empty" style="border: 0;">

                    <div class="mc-empty-icon">
                        <x-icon name="tasks" size="w-6 h-6" />
                    </div>

                    <h3 class="text-lg font-semibold">
                        Belum ada tugas selesai
                    </h3>

                    <p class="mt-2 text-sm mc-muted">
                        Tugas yang kamu selesaikan akan muncul di sini.
                    </p>

                </div>

            </div>

            @endif

        </div>

    </div>

</div>

@endsection