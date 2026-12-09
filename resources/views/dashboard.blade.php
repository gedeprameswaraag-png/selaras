{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Beranda')
@section('page-title', 'Beranda')

@section('content')

@php
    $firstName = \Illuminate\Support\Str::before(auth()->user()->name, ' ');

    $hour = now()->hour;
    $greeting = ($hour >= 4 && $hour < 11) ? 'Selamat pagi'
        : (($hour >= 11 && $hour < 18) ? 'Selamat siang' : 'Selamat malam');

    $energyNow = $todayCheckin->energy_level ?? null;

    $workloadOptions = [
        'light' => 'Ringan',
        'normal' => 'Normal',
        'heavy' => 'Berat',
    ];

    $categoryLabels = [
        'academic' => 'Akademik',
        'organization' => 'Organisasi',
        'personal' => 'Pribadi',
        'rest' => 'Istirahat',
        'other' => 'Lainnya',
    ];

    $recommendationIcons = [
        'recovery' => 'heart',
        'workload' => 'chart-bar',
        'deadline' => 'clock',
    ];
@endphp

{{-- Gaya khusus halaman ini --}}
<style>
    /* Titik skala energi */
    .mc-dots {
        display: flex;
        gap: .375rem;
    }

    .mc-dots span {
        width: .625rem;
        height: .625rem;
        border-radius: 9999px;
        background: var(--mc-line-strong);
    }

    .mc-dots span.is-on {
        background: var(--mc-primary);
    }

    /* Garis waktu agenda */
    .mc-agenda>a:last-child .mc-line {
        display: none;
    }

    .mc-dot-task {
        background: var(--mc-sun);
        box-shadow: 0 0 0 4px var(--mc-sun-soft);
    }

    .mc-dot-sch {
        background: var(--mc-primary);
        box-shadow: 0 0 0 4px var(--mc-soft);
    }

    .mc-badge-task {
        background: var(--mc-sun-soft);
        color: var(--mc-sun-ink);
    }

    .mc-badge-sch {
        background: var(--mc-soft);
        color: var(--mc-primary);
    }

    .mc-icon-bubble {
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 9999px;
        background: var(--mc-soft);
        color: var(--mc-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
</style>

<div class="space-y-8">

    {{-- SAPAAN --}}
    <section>

        <h1 class="text-3xl sm:text-4xl font-semibold leading-tight">
            {{ $greeting }}, {{ $firstName }}
        </h1>

        <p class="mc-muted mt-2 max-w-xl leading-relaxed">
            Kerjakan satu hal kecil dulu. Tidak perlu sempurna, cukup berjalan pelan.
        </p>

    </section>


    {{-- RINGKASAN --}}
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4" aria-label="Ringkasan hari ini">

        {{-- Beban hari ini (paling menonjol) --}}
        <div class="mc-hero col-span-2 lg:col-span-1 p-5 sm:p-6">

            <p class="text-sm" style="color: var(--mc-side-text);">
                Beban hari ini
            </p>

            <h2 class="text-2xl sm:text-3xl font-semibold mt-3 break-words">
                {{ $workloadStatus }}
            </h2>

        </div>


        {{-- Waktu tugas --}}
        <div class="mc-card p-5 sm:p-6">

            <p class="text-sm mc-muted">
                Waktu tugas
            </p>

            <h2 class="text-2xl sm:text-3xl font-semibold mt-3">
                {{ round($todayWorkMinutes / 60, 1) }}
                <span class="text-base mc-faint font-normal">jam</span>
            </h2>

        </div>


        {{-- Jadwal --}}
        <div class="mc-card p-5 sm:p-6">

            <p class="text-sm mc-muted">
                Jadwal
            </p>

            <h2 class="text-2xl sm:text-3xl font-semibold mt-3">
                {{ $todaySchedules->count() }}
                <span class="text-base mc-faint font-normal">aktivitas</span>
            </h2>

        </div>


        {{-- Energi --}}
        <div class="mc-card p-5 sm:p-6 col-span-2 lg:col-span-1">

            <p class="text-sm mc-muted">
                Energi hari ini
            </p>

            @if ($energyNow)

                <h2 class="text-2xl sm:text-3xl font-semibold mt-3">
                    {{ $energyNow }}
                    <span class="text-base mc-faint font-normal">dari 5</span>
                </h2>

                <div class="mc-dots mt-3" aria-hidden="true">
                    @for ($i = 1; $i <= 5; $i++)
                        <span class="{{ $i <= $energyNow ? 'is-on' : '' }}"></span>
                    @endfor
                </div>

            @else

                <h2 class="text-xl font-semibold mt-3">
                    Belum diisi
                </h2>

                <p class="text-xs mc-faint mt-2">
                    Ceritakan kondisimu di bawah.
                </p>

            @endif

        </div>

    </section>


    {{-- UTAMA --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">


        {{-- AGENDA HARI INI --}}
        <section class="lg:col-span-2 mc-card p-5 sm:p-7">

            <div class="flex flex-wrap items-start justify-between gap-x-4 gap-y-2 mb-6">

                <div>

                    <h2 class="text-xl sm:text-2xl font-semibold">
                        Agenda hari ini
                    </h2>

                    <p class="text-sm mc-muted mt-1">
                        Jadwal dan tugas yang perlu kamu perhatikan.
                    </p>

                </div>

                <a href="{{ route('calendar') }}" class="mc-link-soft">
                    Buka kalender
                    <x-icon name="arrow-right" size="w-4 h-4" />
                </a>

            </div>


            @if (count($todayAgenda) > 0)

                <div class="mc-agenda">

                    @foreach ($todayAgenda as $agenda)

                        <a href="{{ route('calendar') }}" class="group block">

                            <div class="mc-row flex gap-3 sm:gap-4 py-3 -mx-2 px-2 sm:-mx-3 sm:px-3 rounded-2xl">

                                {{-- Waktu --}}
                                <div class="w-12 sm:w-16 shrink-0 text-right">

                                    <p class="text-sm font-semibold">
                                        {{ $agenda['start']->format('H:i') }}
                                    </p>

                                    <p class="text-xs mc-faint mt-1">
                                        {{ $agenda['end']->format('H:i') }}
                                    </p>

                                </div>


                                {{-- Garis waktu --}}
                                <div class="relative flex flex-col items-center pt-1.5">

                                    <div class="{{ $agenda['type'] === 'task' ? 'mc-dot-task' : 'mc-dot-sch' }} w-3 h-3 rounded-full"></div>

                                    <div class="mc-line w-px flex-1 mt-2" style="background: var(--mc-line);"></div>

                                </div>


                                {{-- Isi --}}
                                <div class="flex-1 min-w-0 pb-3">

                                    <div class="flex items-start justify-between gap-3">

                                        <div class="min-w-0">

                                            <h3 class="mc-sans font-semibold break-words group-hover:text-[var(--mc-primary)] transition">
                                                {{ $agenda['title'] }}
                                            </h3>

                                            <p class="text-xs mc-muted mt-1">

                                                @if ($agenda['type'] === 'task')
                                                    Tugas dengan batas waktu
                                                @else
                                                    {{ $categoryLabels[$agenda['category']] ?? 'Lainnya' }}
                                                @endif

                                            </p>

                                        </div>

                                        <span class="{{ $agenda['type'] === 'task' ? 'mc-badge-task' : 'mc-badge-sch' }} mc-badge shrink-0">
                                            {{ $agenda['type'] === 'task' ? 'Tugas' : 'Jadwal' }}
                                        </span>

                                    </div>


                                    @if ($agenda['description'])

                                        <p class="text-sm mc-muted mt-2 line-clamp-1">
                                            {{ $agenda['description'] }}
                                        </p>

                                    @endif


                                    @if ($agenda['type'] === 'task')

                                        <p class="text-xs mc-faint mt-2">

                                            Estimasi {{ $agenda['start']->diffInMinutes($agenda['end']) }} menit

                                            @if ($agenda['priority'] === 'high')
                                                dengan prioritas tinggi
                                            @elseif ($agenda['priority'] === 'medium')
                                                dengan prioritas sedang
                                            @endif

                                        </p>

                                    @endif

                                </div>

                            </div>

                        </a>

                    @endforeach

                </div>

            @else

                <div class="mc-empty">

                    <div class="mc-empty-icon">
                        <x-icon name="calendar" size="w-6 h-6" />
                    </div>

                    <h3 class="font-semibold text-lg">
                        Hari ini masih lapang
                    </h3>

                    <p class="text-sm mc-muted mt-1">
                        Belum ada jadwal atau tugas. Nikmati ruang kosong ini.
                    </p>

                    <a href="{{ route('calendar') }}" class="mc-link-soft mt-3">
                        Atur jadwal
                        <x-icon name="arrow-right" size="w-4 h-4" />
                    </a>

                </div>

            @endif

        </section>


        {{-- CEK KONDISI --}}
        <section class="mc-card p-5 sm:p-7 self-start">

            <h2 class="text-xl sm:text-2xl font-semibold">
                Bagaimana kabarmu hari ini?
            </h2>

            <p class="text-sm mc-muted mt-1 mb-6 leading-relaxed">
                Jawabanmu hanya dipakai untuk menyesuaikan saran, bukan untuk dinilai.
            </p>


            @if ($todayCheckin)

                <div class="mb-6 rounded-2xl px-4 py-3 flex items-start gap-3" style="background: var(--mc-soft);">

                    <span class="mt-0.5" style="color: var(--mc-primary);">
                        <x-icon name="check" size="w-5 h-5" />
                    </span>

                    <div>

                        <p class="text-sm font-semibold" style="color: var(--mc-primary-deep);">
                            Kamu sudah mengisi hari ini.
                        </p>

                        <p class="text-xs mt-1" style="color: var(--mc-primary-deep);">
                            Kamu masih bisa mengubah jawabanmu.
                        </p>

                    </div>

                </div>

            @endif


            <form id="checkin-form" action="{{ route('checkin.store') }}" method="POST">

                @csrf


                {{-- ENERGI --}}
                <fieldset class="mb-6">

                    <legend class="mc-label">
                        Tingkat energi
                    </legend>

                    <div class="grid grid-cols-5 gap-2">

                        @for ($i = 1; $i <= 5; $i++)

                            <label class="mc-chip">

                                <input
                                    type="radio"
                                    name="energy_level"
                                    value="{{ $i }}"
                                    {{ (int) old('energy_level', $todayCheckin->energy_level ?? 3) === $i ? 'checked' : '' }}>

                                <span>{{ $i }}</span>

                            </label>

                        @endfor

                    </div>

                    <div class="flex justify-between mt-2 text-xs mc-faint">
                        <span>Sangat rendah</span>
                        <span>Sangat baik</span>
                    </div>

                </fieldset>


                {{-- BEBAN --}}
                <fieldset class="mb-6">

                    <legend class="mc-label">
                        Beban hari ini
                    </legend>

                    <div class="grid grid-cols-3 gap-2">

                        @foreach ($workloadOptions as $value => $label)

                            <label class="mc-chip">

                                <input
                                    type="radio"
                                    name="workload_level"
                                    value="{{ $value }}"
                                    {{ old('workload_level', $todayCheckin->workload_level ?? 'normal') === $value ? 'checked' : '' }}>

                                <span>{{ $label }}</span>

                            </label>

                        @endforeach

                    </div>

                </fieldset>


                {{-- CATATAN --}}
                <label class="mc-label" for="checkin-note">
                    Catatan
                </label>

                <textarea
                    id="checkin-note"
                    name="note"
                    rows="3"
                    class="mc-input mb-5"
                    placeholder="Tulis apa yang kamu rasakan, jika mau.">{{ old('note', $todayCheckin->note ?? '') }}</textarea>


                <button type="submit" class="mc-btn mc-btn-primary w-full">

                    @if ($todayCheckin)
                        Ubah jawaban
                    @else
                        Simpan
                    @endif

                </button>

            </form>

        </section>

    </div>


    {{-- REKOMENDASI --}}
    @if ($recommendations->count() > 0)

        <section class="mc-card p-5 sm:p-7">

            <div class="mb-5">

                <h2 class="text-xl sm:text-2xl font-semibold">
                    Saran untuk hari ini
                </h2>

                <p class="text-sm mc-muted mt-1">
                    Disusun dari jadwal, tugas, dan kondisimu. Ambil yang terasa cocok.
                </p>

            </div>


            <div class="space-y-3">

                @foreach ($recommendations as $recommendation)

                    <div class="mc-row rounded-2xl border p-4 sm:p-5" style="border-color: var(--mc-line);">

                        <div class="flex items-start gap-3 sm:gap-4">

                            <div class="mc-icon-bubble">
                                <x-icon :name="$recommendationIcons[$recommendation->type] ?? 'bulb'" size="w-5 h-5" />
                            </div>


                            <div class="flex-1 min-w-0">

                                <h3 class="mc-sans font-semibold break-words">
                                    {{ $recommendation->title }}
                                </h3>

                                <p class="text-sm mt-1 leading-6 mc-muted">
                                    {{ $recommendation->message }}
                                </p>


                                @if ($recommendation->type === 'recovery')

                                    <div class="mt-3 rounded-xl px-3 py-2.5" style="background: var(--mc-soft);">

                                        <p class="text-xs leading-relaxed" style="color: var(--mc-primary-deep);">
                                            Beri dirimu waktu istirahat sebelum melanjutkan aktivitas berikutnya.
                                        </p>

                                    </div>

                                @endif


                                <div class="flex flex-wrap gap-2 mt-4">

                                    <form method="POST" action="{{ route('recommendations.accept', $recommendation) }}">

                                        @csrf

                                        <button type="submit" class="mc-btn mc-btn-sm mc-btn-primary">
                                            Mengerti
                                        </button>

                                    </form>


                                    <form method="POST" action="{{ route('recommendations.reject', $recommendation) }}">

                                        @csrf

                                        <button type="submit" class="mc-btn mc-btn-sm mc-btn-ghost">
                                            Abaikan
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </section>

    @endif


    {{-- TENGGAT TERDEKAT --}}
    <section class="mc-card p-5 sm:p-7">

        <div class="flex flex-wrap items-start justify-between gap-x-4 gap-y-2 mb-5">

            <div class="max-w-xl">

                <h2 class="text-xl sm:text-2xl font-semibold">
                    Tenggat terdekat
                </h2>

                <p class="text-sm mc-muted mt-1">
                    Selain tanggalnya, lihat juga berapa lama waktu yang kamu butuhkan.
                </p>

            </div>

            <a href="{{ route('tasks.index') }}" class="mc-link-soft">
                Kelola tugas
                <x-icon name="arrow-right" size="w-4 h-4" />
            </a>

        </div>


        <div class="space-y-3">

            @forelse ($upcomingTasks as $task)

                <a
                    href="{{ route('tasks.show', $task) }}"
                    class="mc-row flex items-center justify-between gap-4 border rounded-2xl p-4 sm:p-5"
                    style="border-color: var(--mc-line);">

                    <div class="min-w-0">

                        <h3 class="mc-sans font-semibold break-words">
                            {{ $task->title }}
                        </h3>

                        <p class="text-sm mc-muted mt-1">
                            Batas waktu {{ $task->deadline->translatedFormat('d M Y, H:i') }}
                        </p>

                    </div>


                    <div class="text-right shrink-0">

                        <p class="font-semibold">
                            {{ round($task->estimated_duration / 60, 1) }} jam
                        </p>

                        <p class="text-xs mc-muted">
                            estimasi
                        </p>

                    </div>

                </a>

            @empty

                <div class="mc-empty">

                    <div class="mc-empty-icon">
                        <x-icon name="check" size="w-6 h-6" />
                    </div>

                    <p class="text-sm mc-muted">
                        Tidak ada tenggat dalam waktu dekat.
                    </p>

                </div>

            @endforelse

        </div>

    </section>

</div>


{{-- KONFIRMASI UBAH JAWABAN --}}
@if ($todayCheckin)

    <div id="checkin-modal" class="mc-modal" role="dialog" aria-modal="true" aria-labelledby="checkin-modal-title">

        <div class="mc-sheet p-6 sm:p-7">

            <div class="w-12 h-12 rounded-full flex items-center justify-center mb-4"
                 style="background: var(--mc-sun-soft); color: var(--mc-sun-ink);">
                <x-icon name="info" size="w-6 h-6" />
            </div>

            <h2 id="checkin-modal-title" class="text-xl font-semibold">
                Kamu sudah mengisi hari ini
            </h2>

            <p class="text-sm mc-muted mt-2 leading-relaxed">
                Mau mengganti jawabanmu dengan yang baru?
            </p>

            <div class="flex gap-3 mt-6">

                <button type="button" id="cancel-checkin" class="mc-btn mc-btn-ghost flex-1">
                    Batal
                </button>

                <button type="button" id="confirm-checkin" class="mc-btn mc-btn-primary flex-1">
                    Ya, ubah
                </button>

            </div>

        </div>

    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {

            var form = document.getElementById('checkin-form');
            var modal = document.getElementById('checkin-modal');
            var cancelButton = document.getElementById('cancel-checkin');
            var confirmButton = document.getElementById('confirm-checkin');

            if (!form || !modal) {
                return;
            }

            function openModal() {
                modal.classList.add('is-open');
                confirmButton.focus();
            }

            function closeModal() {
                modal.classList.remove('is-open');
            }

            form.addEventListener('submit', function(event) {
                event.preventDefault();
                openModal();
            });

            cancelButton.addEventListener('click', closeModal);

            confirmButton.addEventListener('click', function() {
                form.submit();
            });

            modal.addEventListener('click', function(event) {
                if (event.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    closeModal();
                }
            });

        });
    </script>

@endif

@endsection