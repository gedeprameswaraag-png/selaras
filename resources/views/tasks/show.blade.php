{{-- resources/views/tasks/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail tugas')
@section('page-title', 'Detail tugas')

@section('content')

@php
    $categoryLabels = [
        'academic' => 'Akademik',
        'organization' => 'Organisasi',
        'personal' => 'Pribadi',
    ];
@endphp

<div class="max-w-3xl mx-auto space-y-6">

    {{-- Header --}}
    <div>

        <a href="{{ route('tasks.index') }}" class="mc-back">
            <x-icon name="arrow-left" size="w-4 h-4" />
            Kembali ke tugas
        </a>

        <div class="mt-5 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">

            <div class="min-w-0">

                <h1 class="text-3xl sm:text-4xl font-semibold leading-tight break-words">
                    {{ $task->title }}
                </h1>

                <p class="mt-2 text-sm mc-muted">
                    Detail tugas
                </p>

            </div>

            <a href="{{ route('tasks.edit', $task) }}" class="mc-btn mc-btn-primary shrink-0">
                Ubah tugas
            </a>

        </div>

    </div>


    {{-- Kartu detail --}}
    <div class="mc-card">

        <div class="p-5 sm:p-7 space-y-7">

            {{-- Status dan prioritas --}}
            <div class="flex flex-wrap gap-2">

                @if ($task->status === 'completed')
                    <span class="mc-badge mc-b-low">Selesai</span>
                @elseif ($task->status === 'in_progress')
                    <span class="mc-badge mc-b-progress">Sedang dikerjakan</span>
                @else
                    <span class="mc-badge mc-b-todo">Belum dikerjakan</span>
                @endif

                @if ($task->priority === 'high')
                    <span class="mc-badge mc-b-high">Prioritas tinggi</span>
                @elseif ($task->priority === 'medium')
                    <span class="mc-badge mc-b-med">Prioritas sedang</span>
                @else
                    <span class="mc-badge mc-b-low">Prioritas rendah</span>
                @endif

            </div>


            {{-- Deskripsi --}}
            <div>

                <p class="mc-field-label">
                    Deskripsi
                </p>

                <div class="mc-tile">

                    <p class="text-sm leading-relaxed break-words">
                        {{ $task->description ?: 'Tidak ada deskripsi.' }}
                    </p>

                </div>

            </div>


            {{-- Informasi --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div class="mc-tile">

                    <p class="mc-field-label" style="margin-bottom: 0;">
                        Batas waktu
                    </p>

                    <p class="mt-2 text-sm font-semibold">
                        {{ \Carbon\Carbon::parse($task->deadline)->translatedFormat('l, d F Y') }}
                    </p>

                    <p class="mt-1 text-xs mc-muted">
                        Pukul {{ \Carbon\Carbon::parse($task->deadline)->format('H:i') }} WIB
                    </p>

                </div>


                <div class="mc-tile">

                    <p class="mc-field-label" style="margin-bottom: 0;">
                        Estimasi pengerjaan
                    </p>

                    <p class="mt-2 text-sm font-semibold">
                        {{ $task->estimated_duration }} menit
                    </p>

                    <p class="mt-1 text-xs mc-muted">
                        Sekitar {{ round($task->estimated_duration / 60, 1) }} jam
                    </p>

                </div>


                <div class="mc-tile">

                    <p class="mc-field-label" style="margin-bottom: 0;">
                        Kategori
                    </p>

                    <p class="mt-2 text-sm font-semibold">
                        {{ $categoryLabels[$task->category] ?? 'Lainnya' }}
                    </p>

                </div>


                <div class="mc-tile">

                    <p class="mc-field-label" style="margin-bottom: 0;">
                        Dibuat
                    </p>

                    <p class="mt-2 text-sm font-semibold">
                        {{ $task->created_at->translatedFormat('d F Y') }}
                    </p>

                </div>

            </div>


            {{-- Aksi --}}
            <div class="border-t pt-6" style="border-color: var(--mc-line);">

                <div class="flex flex-col sm:flex-row gap-3">

                    <a href="{{ route('tasks.edit', $task) }}" class="mc-btn mc-btn-primary flex-1">
                        Ubah tugas
                    </a>


                    <form
                        action="{{ route('tasks.destroy', $task) }}"
                        method="POST"
                        class="flex-1"
                        onsubmit="return confirm('Hapus tugas ini? Tindakan ini tidak bisa dibatalkan.')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="mc-btn mc-btn-danger w-full">
                            Hapus tugas
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection