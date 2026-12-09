{{-- resources/views/insights.blade.php --}}
@extends('layouts.app')

@section('title', 'Insight')
@section('page-title', 'Insight')

@section('content')

{{-- Gaya khusus halaman ini --}}
<style>
    /* Pilihan periode */

    /* Pilihan periode */
    .mc-seg {
        display: inline-flex;
        align-items: center;
        border-radius: 9999px;
        background: var(--mc-soft);
        padding: .25rem;
    }

    .mc-seg-item {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 2.5rem;
        padding: .5rem 1.15rem;
        border-radius: 9999px;
        font-size: .8125rem;
        font-weight: 600;
        color: var(--mc-muted);
        transition: background .2s, color .2s;
    }

    .mc-seg-item:hover {
        color: var(--mc-ink);
    }

    .mc-seg-item.is-active {
        background: var(--mc-surface);
        color: var(--mc-primary);
        box-shadow: 0 1px 2px rgba(0, 0, 0, .12);
    }

    /* Tombol geser periode */
    .mc-nav {
        width: 2.75rem;
        height: 2.75rem;
        border-radius: 9999px;
        border: 1px solid var(--mc-line-strong);
        background: var(--mc-surface);
        color: var(--mc-muted);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background .2s, color .2s;
    }

    .mc-nav:hover {
        background: var(--mc-surface-2);
        color: var(--mc-ink);
    }

    /* Grafik batang */
    .mc-bar {
        background: linear-gradient(180deg,
                var(--mc-primary),
                var(--mc-accent));
        transition: filter .2s, height .3s;
    }

    .mc-bar:hover {
        filter: brightness(.88);
    }

    .mc-bar-empty {
        background: var(--mc-line-strong);
    }

    /* Kotak insight */
    .mc-insight-warning {
        background: var(--mc-sun-soft);
        border-color: var(--mc-sun-line);
    }

    .mc-insight-positive {
        background: var(--mc-soft);
        border-color: var(--mc-line-strong);
    }

    .mc-insight-rest {
        background: var(--mc-sky-soft);
        border-color: var(--mc-sky);
    }

    .mc-insight-default {
        background: var(--mc-surface-2);
        border-color: var(--mc-line);
    }

    /* Panel pola aktivitas */
    .mc-panel {
        background: var(--mc-surface-2);
        border: 1px solid var(--mc-line);
        border-radius: 1rem;
        padding: 1rem;
    }

    /* Baris aktivitas */
    .mc-row {
        background: var(--mc-surface);
        border-color: var(--mc-line);
    }

    .mc-row:hover {
        background: var(--mc-surface-2);
    }

    /* Garis pemisah */
    .mc-insight-warning .border-t,
    .mc-insight-positive .border-t,
    .mc-insight-rest .border-t,
    .mc-insight-default .border-t {
        border-color: var(--mc-line-strong) !important;
    }
</style>

<div class="space-y-8">

    {{-- ===================================================== --}}
    {{-- HEADER --}}
    {{-- ===================================================== --}}

    <section>

        <h1 class="text-3xl sm:text-4xl font-semibold leading-tight">
            Insight
        </h1>

        <p class="mc-muted mt-2 max-w-xl leading-relaxed">
            Kenali pola aktivitasmu dengan lembut, lalu pilih langkah yang terasa ringan.
        </p>

    </section>


    {{-- ===================================================== --}}
    {{-- RINGKASAN --}}
    {{-- ===================================================== --}}

    <section class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4" aria-label="Ringkasan hari ini">

        {{-- Beban hari ini (paling menonjol) --}}
        <div class="mc-hero col-span-2 xl:col-span-1 p-5 sm:p-6">

            <p class="text-sm" style="color: var(--mc-side-text);">
                Beban hari ini
            </p>

            <div class="flex items-end gap-2 mt-3">

                <h2 class="text-3xl font-semibold">
                    {{ round(($todayData['total_minutes'] ?? 0) / 60, 1) }}
                </h2>

                <span class="text-sm mb-1.5" style="color: var(--mc-side-text);">
                    jam
                </span>

            </div>


            @if ($loadDifference !== null && $loadDifference > 0)

            <p class="text-xs mt-3" style="color: #F6C979;">
                Naik {{ $loadDifference }}% dari rata-rata 7 hari
            </p>

            @elseif ($loadDifference !== null && $loadDifference < 0)

                <p class="text-xs mt-3" style="color: #9FD8BF;">
                Turun {{ abs($loadDifference) }}% dari rata-rata 7 hari
                </p>

                @else

                <p class="text-xs mt-3" style="color: var(--mc-side-text);">
                    Belum ada pembanding yang cukup.
                </p>

                @endif

        </div>


        {{-- Energi --}}
        <div class="mc-card p-5 sm:p-6">

            <p class="text-sm mc-muted">
                Energi hari ini
            </p>

            @if ($todayData['energy'])

            <h2 class="text-3xl font-semibold mt-3">
                {{ $todayData['energy'] }}
                <span class="text-base mc-faint font-normal">dari 5</span>
            </h2>

            <p class="text-xs mc-faint mt-2">
                Rata-rata kamu {{ $averageEnergy ?? 'belum ada' }}{{ $averageEnergy ? ' dari 5' : '' }}
            </p>

            @else

            <h2 class="text-xl font-semibold mt-3">
                Belum ada data
            </h2>

            <p class="text-xs mc-faint mt-2">
                Isi kondisi harianmu agar pola mulai terlihat.
            </p>

            @endif

        </div>


        {{-- Beban yang dirasakan --}}
        <div class="mc-card p-5 sm:p-6">

            <p class="text-sm mc-muted">
                Beban yang dirasakan
            </p>

            @if ($todayData['workload'])

            @php
            $workloadLabel = match ($todayData['workload']) {
            1 => 'Ringan',
            2 => 'Normal',
            3 => 'Berat',
            default => 'Belum ada data',
            };
            @endphp

            <h2 class="text-3xl font-semibold mt-3">
                {{ $workloadLabel }}
            </h2>

            <p class="text-xs mc-faint mt-2">
                Dari jawabanmu hari ini
            </p>

            @else

            <h2 class="text-xl font-semibold mt-3">
                Belum ada data
            </h2>

            <p class="text-xs mc-faint mt-2">
                Belum ada jawaban hari ini.
            </p>

            @endif

        </div>


        {{-- Istirahat --}}
        <div class="mc-card p-5 sm:p-6 col-span-2 xl:col-span-1">

            <p class="text-sm mc-muted">
                Waktu istirahat
            </p>

            <h2 class="text-3xl font-semibold mt-3">
                {{ $todayData['rest_minutes'] ?? 0 }}
                <span class="text-base mc-faint font-normal">menit</span>
            </h2>

            <p class="text-xs mc-faint mt-2">
                Istirahat yang sudah terjadwal hari ini
            </p>

        </div>

    </section>


    {{-- ===================================================== --}}
    {{-- GRAFIK --}}
    {{-- ===================================================== --}}

    <section class="mc-card p-5 sm:p-7">

        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">

            <div>

                <h2 class="text-xl sm:text-2xl font-semibold">
                    {{ $chartTitle }}
                </h2>

                <p class="text-sm mc-muted mt-1">
                    {{ $chartDescription }}
                </p>

            </div>


            <div class="mc-seg self-start" role="group" aria-label="Pilih periode">

                <a
                    href="{{ route('insights', ['period' => '7d', 'offset' => 0]) }}"
                    @if ($period==='7d' ) aria-current="page" @endif
                    class="mc-seg-item {{ $period === '7d' ? 'is-active' : '' }}">
                    7 Hari
                </a>

                <a
                    href="{{ route('insights', ['period' => 'monthly', 'offset' => 0]) }}"
                    @if ($period==='monthly' ) aria-current="page" @endif
                    class="mc-seg-item {{ $period === 'monthly' ? 'is-active' : '' }}">
                    Bulanan
                </a>

            </div>

        </div>


        {{-- Geser periode --}}
        <div class="flex items-center justify-between mt-8 mb-6">

            <a
                href="{{ route('insights', ['period' => $period, 'offset' => $offset - 1]) }}"
                class="mc-nav"
                aria-label="Periode sebelumnya"
                title="Periode sebelumnya">
                <x-icon name="arrow-left" size="w-5 h-5" />
            </a>


            <div class="text-center">

                @if ($period === '7d')

                <p class="text-sm font-semibold">
                    {{ \Carbon\Carbon::parse($chartData->first()['date_key'])->translatedFormat('d F') }}
                    sampai
                    {{ \Carbon\Carbon::parse($chartData->last()['date_key'])->translatedFormat('d F Y') }}
                </p>

                <p class="text-xs mc-faint mt-1">
                    7 hari
                </p>

                @else

                <p class="text-sm font-semibold">
                    {{ $chartData->first()['date'] }}
                </p>

                <p class="text-xs mc-faint mt-1">
                    Januari sampai Desember
                </p>

                @endif

            </div>


            <a
                href="{{ route('insights', ['period' => $period, 'offset' => $offset + 1]) }}"
                class="mc-nav"
                aria-label="Periode berikutnya"
                title="Periode berikutnya">
                <x-icon name="arrow-right" size="w-5 h-5" />
            </a>

        </div>


        {{-- Batang --}}
        @php
        $chartMax = max(1, collect($chartData)->max('minutes') ?? 0);
        @endphp

        <div class="w-full overflow-x-auto">

            <div class="flex items-end justify-between gap-3 h-72 px-2 sm:px-6 lg:px-10 min-w-full {{ $period === 'monthly' ? 'min-w-[900px]' : 'min-w-[560px]' }}">

                @foreach ($chartData as $item)

                @php
                $minutes = $item['minutes'] ?? 0;

                $barHeight = $minutes > 0
                ? max(10, ($minutes / $chartMax) * 190)
                : 4;
                @endphp

                <div class="flex flex-col items-center justify-end flex-1 min-w-0 h-full">

                    <div class="h-7 flex items-center justify-center mb-2 whitespace-nowrap">

                        @if ($minutes > 0)
                        <span class="text-xs font-semibold" style="color: var(--mc-ink);">
                            {{ round($minutes / 60, 1) }} jam
                        </span>
                        @else
                        <span class="text-xs mc-faint">0</span>
                        @endif

                    </div>


                    <div
                        class="{{ $minutes > 0 ? 'mc-bar' : 'mc-bar-empty' }} js-chart-bar w-7 sm:w-10 lg:w-11 rounded-t-2xl"
                        data-height="{{ $barHeight }}"
                        title="{{ $item['full_date'] ?? $item['date'] ?? '' }}: {{ round($minutes / 60, 1) }} jam">
                    </div>


                    <p class="text-xs font-semibold mt-3 whitespace-nowrap" style="color: var(--mc-ink);">
                        {{ $item['label'] }}
                    </p>

                    <p class="text-[10px] mc-faint mt-1 whitespace-nowrap">
                        {{ $item['date'] }}
                    </p>

                </div>

                @endforeach

            </div>

        </div>


        {{-- Keterangan --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mt-6 pt-4 border-t" style="border-color: var(--mc-line);">

            @if ($period === '7d')

            <p class="text-xs mc-faint">
                Gunakan tombol panah untuk melihat 7 hari lainnya.
            </p>

            <p class="text-xs mc-faint">
                Hari tanpa aktivitas tetap tampil sebagai 0.
            </p>

            @else

            <p class="text-xs mc-faint">
                Gunakan tombol panah untuk pindah tahun.
            </p>

            <p class="text-xs mc-faint">
                Nilai adalah rata-rata aktivitas per hari dalam bulan.
            </p>

            @endif

        </div>

    </section>


    {{-- ===================================================== --}}
    {{-- POLA YANG TERLIHAT --}}
    {{-- ===================================================== --}}

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <section class="mc-card p-5 sm:p-7">

            <h2 class="text-xl sm:text-2xl font-semibold">
                Pola yang terlihat
            </h2>

            <p class="text-sm mc-muted mt-1">
                Ringkasan dari data pribadimu.
            </p>


            <div class="mt-5 space-y-3">

                {{-- Hari terberat --}}
                <div class="mc-panel">

                    <p class="mc-eyebrow">
                        Hari dengan beban tertinggi
                    </p>

                    @if ($heaviestDay && $heaviestDay['total_minutes'] > 0)

                    <p class="font-semibold mt-2">
                        {{ \Carbon\Carbon::parse($heaviestDay['date'])->translatedFormat('l, d F') }}
                    </p>

                    <p class="text-sm mc-muted mt-1">
                        Sekitar {{ round($heaviestDay['total_minutes'] / 60, 1) }} jam aktivitas.
                    </p>

                    @else

                    <p class="font-semibold mt-2">
                        Belum ada data
                    </p>

                    <p class="text-sm mc-muted mt-1">
                        Belum cukup aktivitas untuk menentukan hari terberat.
                    </p>

                    @endif

                </div>


                {{-- Rata-rata --}}
                <div class="mc-panel">

                    <p class="mc-eyebrow">
                        Rata-rata beban
                    </p>

                    <p class="font-semibold mt-2">
                        {{ round(($averageMinutes ?? 0) / 60, 1) }} jam per hari
                    </p>

                    <p class="text-sm mc-muted mt-1">
                        Berdasarkan aktivitas 7 hari sebelumnya.
                    </p>

                </div>


                {{-- Kelengkapan data --}}
                <div class="mc-panel">

                    <p class="mc-eyebrow">
                        Kelengkapan data
                    </p>

                    <p class="font-semibold mt-2">
                        {{ $checkinCount }} dari 7 hari kamu mengisi kondisi
                    </p>

                    <p class="text-sm mc-muted mt-1">
                        Makin sering kamu mengisi, makin jelas pola pribadimu terlihat.
                    </p>

                </div>

            </div>

        </section>


        {{-- AKTIVITAS PALING MEMAKAN WAKTU --}}
        <section class="mc-card p-5 sm:p-7">

            <h2 class="text-xl sm:text-2xl font-semibold">
                Aktivitas paling menyita waktu
            </h2>

            <p class="text-sm mc-muted mt-1">
                Aktivitas dengan estimasi atau durasi terbesar.
            </p>


            <div class="mt-5 space-y-3">

                @forelse ($topActivities as $activity)
                <div class="mc-row flex items-center justify-between rounded-2xl border p-4"></div>


                <div class="min-w-0">

                    <p class="mc-sans font-semibold truncate">
                        {{ $activity['title'] }}
                    </p>

                    <p class="text-xs mc-muted mt-1">
                        {{ $activity['type'] }}
                    </p>

                </div>


                <div class="text-right ml-4 shrink-0">

                    <p class="font-semibold">
                        {{ $activity['minutes'] }} menit
                    </p>

                    <p class="text-xs mc-muted">
                        {{ round($activity['minutes'] / 60, 1) }} jam
                    </p>

                </div>

            </div>

            @empty

            <div class="mc-empty">

                <div class="mc-empty-icon">
                    <x-icon name="chart-bar" size="w-6 h-6" />
                </div>

                <p class="text-sm mc-muted">
                    Belum cukup aktivitas untuk dianalisis.
                </p>

            </div>

            @endforelse

    </div>

    </section>

</div>


{{-- ===================================================== --}}
{{-- YANG BISA KAMU LAKUKAN --}}
{{-- ===================================================== --}}

<section>

    <div class="mb-4">

        <h2 class="text-xl sm:text-2xl font-semibold">
            Yang bisa kamu lakukan
        </h2>

        <p class="text-sm mc-muted mt-1 max-w-2xl">
            Data baru berguna bila diikuti langkah kecil. Pilih satu yang terasa paling mungkin.
        </p>

    </div>


    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        @forelse ($insights as $insight)

        @php
        $boxClass = match ($insight['type']) {
        'warning' => 'mc-insight-warning',
        'positive' => 'mc-insight-positive',
        'rest' => 'mc-insight-rest',
        default => 'mc-insight-default',
        };
        @endphp

        <div class="rounded-3xl border p-5 sm:p-6 {{ $boxClass }}">

            <p class="mc-eyebrow">
                Insight
            </p>

            <h3 class="mc-sans font-semibold mt-2">
                {{ $insight['title'] }}
            </h3>

            <p class="text-sm mt-2 leading-6 mc-muted">
                {{ $insight['message'] }}
            </p>

            <div class="mt-4 pt-4 border-t" style="border-color: var(--mc-line-strong);">

                <p class="text-xs font-semibold" style="color: var(--mc-primary);">
                    Coba lakukan
                </p>

                <p class="text-sm mt-1 leading-relaxed" style="color: var(--mc-ink);">
                    {{ $insight['action'] }}
                </p>

            </div>

        </div>

        @empty

        <div class="mc-empty lg:col-span-3">

            <div class="mc-empty-icon">
                <x-icon name="bulb" size="w-6 h-6" />
            </div>

            <p class="text-sm mc-muted">
                Belum ada insight yang cukup untuk ditampilkan.
            </p>

        </div>

        @endforelse

    </div>

</section>


{{-- ===================================================== --}}
{{-- CATATAN --}}
{{-- ===================================================== --}}

<aside class="rounded-3xl px-5 py-4 sm:px-6 sm:py-5 flex items-start gap-3" style="background: var(--mc-soft);">

    <span class="mt-0.5" style="color: var(--mc-primary);">
        <x-icon name="info" size="w-5 h-5" />
    </span>

    <p class="text-xs sm:text-sm leading-relaxed" style="color: var(--mc-primary-deep);">

        <strong>Tentang insight.</strong>

        Insight dibuat dari pola jadwal, tugas, estimasi waktu, istirahat, dan jawabanmu.
        Isinya membantu memahami kebiasaan pribadi, bukan diagnosis atau penilaian kesehatan.
        Bila kamu terus merasa kewalahan, cemas, atau sedih berkepanjangan,
        bicaralah dengan orang yang kamu percaya atau tenaga profesional.

    </p>

</aside>

</div>

<script>
    document.querySelectorAll('.js-chart-bar').forEach(function(bar) {
        bar.style.height = `${bar.dataset.height}px`;
    });
</script>

@endsection