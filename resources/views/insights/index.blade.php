{{-- resources/views/insights.blade.php --}}
@extends('layouts.app')

@section('title', 'Insight')
@section('page-title', 'Insight')

@section('content')

<style>
    /* =========================================================
       INSIGHT PAGE
       Menggunakan design token dari layouts.app
    ========================================================= */

    .insight-page {
        color: var(--mc-ink);
    }

    /* Header */
    .insight-heading {
        letter-spacing: -0.035em;
    }

    /* Segmented control */
    .mc-seg {
        display: inline-flex;
        align-items: center;
        gap: .25rem;
        padding: .25rem;
        border: 1px solid var(--mc-line);
        border-radius: 999px;
        background: var(--mc-surface-2);
    }

    .mc-seg-item {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 2.4rem;
        padding: .5rem 1.1rem;
        border-radius: 999px;
        color: var(--mc-muted);
        font-size: .8125rem;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        transition: background .2s, color .2s, box-shadow .2s;
    }

    .mc-seg-item:hover {
        color: var(--mc-ink);
    }

    .mc-seg-item.is-active {
        background: var(--mc-surface);
        color: var(--mc-primary);
        box-shadow: 0 1px 3px rgba(0, 0, 0, .12);
    }

    /* Navigation periode */
    .mc-nav {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 2.65rem;
        height: 2.65rem;
        border: 1px solid var(--mc-line-strong);
        border-radius: 50%;
        background: var(--mc-surface);
        color: var(--mc-muted);
        transition: background .2s, color .2s, border-color .2s;
    }

    .mc-nav:hover {
        background: var(--mc-surface-2);
        color: var(--mc-ink);
        border-color: var(--mc-primary);
    }

    /* Summary card */
    .insight-stat {
        min-width: 0;
        transition: transform .2s, border-color .2s;
    }

    .insight-stat:hover {
        transform: translateY(-2px);
    }

    .insight-stat-label {
        color: var(--mc-muted);
        font-size: .8125rem;
        font-weight: 500;
    }

    .insight-stat-value {
        color: var(--mc-ink);
        letter-spacing: -.04em;
        line-height: 1.15;
    }

    /* Chart */
    .mc-bar {
        background: linear-gradient(180deg,
                var(--mc-primary),
                var(--mc-accent));
        transition: height .35s ease, filter .2s;
    }

    .mc-bar:hover {
        filter: brightness(1.12);
    }

    .mc-bar-empty {
        background: var(--mc-line-strong);
    }

    .mc-chart-track {
        display: flex;
        align-items: flex-end;
        justify-content: center;
        width: 100%;
        min-height: 190px;
    }

    .mc-chart-column {
        display: flex;
        flex: 1 1 0;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        min-width: 0;
        height: 100%;
    }

    .mc-chart-bar {
        width: min(100%, 2.5rem);
        min-height: 4px;
        border-radius: .65rem .65rem .2rem .2rem;
    }

    .mc-chart-label {
        color: var(--mc-ink);
        font-size: .75rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .mc-chart-date {
        color: var(--mc-faint);
        font-size: .65rem;
        white-space: nowrap;
    }

    /* Insight panels */
    .mc-panel {
        padding: 1.1rem;
        border: 1px solid var(--mc-line);
        border-radius: 1rem;
        background: var(--mc-surface-2);
    }

    .mc-eyebrow {
        color: var(--mc-faint);
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    /* Activity rows */
    .mc-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem;
        border: 1px solid var(--mc-line);
        border-radius: 1rem;
        background: var(--mc-surface);
        transition: background .2s, border-color .2s;
    }

    .mc-row:hover {
        background: var(--mc-surface-2);
        border-color: var(--mc-line-strong);
    }

    /* Insight recommendation cards */
    .mc-insight-card {
        display: flex;
        flex-direction: column;
        min-height: 100%;
        padding: 1.35rem;
        border: 1px solid;
        border-radius: 1.4rem;
    }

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

    .mc-insight-divider {
        border-color: var(--mc-line-strong);
    }

    /* Empty state */
    .mc-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: .75rem;
        min-height: 180px;
        padding: 2rem 1.25rem;
        border: 1px dashed var(--mc-line-strong);
        border-radius: 1.25rem;
        background: var(--mc-surface-2);
        text-align: center;
    }

    .mc-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 3rem;
        height: 3rem;
        border-radius: 1rem;
        background: var(--mc-soft);
        color: var(--mc-primary);
    }

    /* Note */
    .mc-note {
        background: var(--mc-soft);
        border: 1px solid var(--mc-line);
        border-radius: 1.25rem;
    }

    /* Focus accessibility */
    .mc-nav:focus-visible,
    .mc-seg-item:focus-visible {
        outline: 2px solid var(--mc-primary);
        outline-offset: 3px;
    }

    @media (max-width: 640px) {
        .mc-chart-track {
            min-height: 165px;
        }

        .mc-chart-bar {
            width: min(100%, 1.5rem);
        }

        .mc-insight-card {
            padding: 1.15rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .insight-stat,
        .mc-nav,
        .mc-seg-item,
        .mc-bar,
        .mc-row {
            transition: none;
        }
    }
</style>

<div class="insight-page space-y-8">

    {{-- =====================================================
         1. HEADER
    ====================================================== --}}

    <section>
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="mc-eyebrow mb-2">PERSONAL ANALYTICS</p>

                <h1 class="insight-heading text-3xl sm:text-4xl font-semibold">
                    Insight
                </h1>

                <p class="mc-muted mt-2 max-w-xl text-sm sm:text-base leading-relaxed">
                    Kenali pola aktivitasmu, pahami energimu, dan temukan
                    langkah kecil untuk menjalani hari dengan lebih seimbang.
                </p>
            </div>
        </div>
    </section>


    {{-- =====================================================
         2. RINGKASAN HARI INI
    ====================================================== --}}

    <section aria-label="Ringkasan hari ini">

        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-lg font-semibold">Ringkasan hari ini</h2>
                <p class="text-sm mc-muted mt-1">
                    Gambaran singkat aktivitas dan kondisimu.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4">

            {{-- Beban hari ini --}}
            <div class="mc-hero insight-stat col-span-2 xl:col-span-1 p-5 sm:p-6 rounded-3xl">

                <p class="text-sm" style="color: var(--mc-side-text);">
                    Beban hari ini
                </p>

                <div class="flex items-end gap-2 mt-4">
                    <h3 class="text-4xl font-semibold tracking-tight">
                        {{ round(($todayData['total_minutes'] ?? 0) / 60, 1) }}
                    </h3>

                    <span class="text-sm mb-1.5" style="color: var(--mc-side-text);">
                        jam
                    </span>
                </div>

                @if ($loadDifference !== null && $loadDifference > 0)
                <p class="text-xs mt-3 font-medium" style="color: var(--mc-sun-ink);">
                    ↑ {{ $loadDifference }}% dari rata-rata 7 hari
                </p>
                @elseif ($loadDifference !== null && $loadDifference < 0)
                    <p class="text-xs mt-3 font-medium" style="color: var(--mc-primary-deep);">
                    ↓ {{ abs($loadDifference) }}% dari rata-rata 7 hari
                    </p>
                    @else
                    <p class="text-xs mt-3" style="color: var(--mc-side-text);">
                        Belum ada pembanding yang cukup.
                    </p>
                    @endif

            </div>


            {{-- Energi --}}
            <div class="mc-card insight-stat p-5 sm:p-6 rounded-3xl">

                <p class="insight-stat-label">
                    Energi hari ini
                </p>

                @if ($todayData['energy'])
                <h3 class="insight-stat-value text-3xl font-semibold mt-4">
                    {{ $todayData['energy'] }}
                    <span class="text-base mc-faint font-normal">/ 5</span>
                </h3>

                <p class="text-xs mc-faint mt-3">
                    Rata-rata {{ $averageEnergy ?? 'belum tersedia' }}{{ $averageEnergy ? ' / 5' : '' }}
                </p>
                @else
                <h3 class="text-lg font-semibold mt-4">
                    Belum ada data
                </h3>

                <p class="text-xs mc-faint mt-3 leading-relaxed">
                    Isi kondisi harianmu agar pola energi mulai terlihat.
                </p>
                @endif

            </div>


            {{-- Beban yang dirasakan --}}
            <div class="mc-card insight-stat p-5 sm:p-6 rounded-3xl">

                <p class="insight-stat-label">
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

                <h3 class="insight-stat-value text-2xl sm:text-3xl font-semibold mt-4">
                    {{ $workloadLabel }}
                </h3>

                <p class="text-xs mc-faint mt-3">
                    Berdasarkan jawabanmu hari ini.
                </p>
                @else
                <h3 class="text-lg font-semibold mt-4">
                    Belum ada data
                </h3>

                <p class="text-xs mc-faint mt-3 leading-relaxed">
                    Belum ada jawaban kondisi hari ini.
                </p>
                @endif

            </div>


            {{-- Istirahat --}}
            <div class="mc-card insight-stat col-span-2 xl:col-span-1 p-5 sm:p-6 rounded-3xl">

                <p class="insight-stat-label">
                    Waktu istirahat
                </p>

                <h3 class="insight-stat-value text-3xl font-semibold mt-4">
                    {{ $todayData['rest_minutes'] ?? 0 }}
                    <span class="text-base mc-faint font-normal">menit</span>
                </h3>

                <p class="text-xs mc-faint mt-3">
                    Istirahat yang sudah terjadwal hari ini.
                </p>

            </div>

        </div>
    </section>


    {{-- =====================================================
         3. GRAFIK AKTIVITAS
    ====================================================== --}}

    <section class="mc-card p-5 sm:p-7 rounded-3xl">

        {{-- Judul dan filter --}}
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">

            <div>
                <p class="mc-eyebrow mb-2">ACTIVITY OVERVIEW</p>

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


        {{-- Navigasi periode --}}
        <div class="flex items-center justify-between gap-3 mt-8 mb-7">

            <a
                href="{{ route('insights', ['period' => $period, 'offset' => $offset - 1]) }}"
                class="mc-nav"
                aria-label="Periode sebelumnya"
                title="Periode sebelumnya">
                <x-icon name="arrow-left" size="w-5 h-5" />
            </a>

            <div class="text-center min-w-0">

                @if ($period === '7d')
                <p class="text-sm sm:text-base font-semibold">
                    {{ \Carbon\Carbon::parse($chartData->first()['date_key'])->translatedFormat('d F') }}
                    –
                    {{ \Carbon\Carbon::parse($chartData->last()['date_key'])->translatedFormat('d F Y') }}
                </p>

                <p class="text-xs mc-faint mt-1">
                    Ringkasan 7 hari
                </p>
                @else
                <p class="text-sm sm:text-base font-semibold">
                    {{ $chartData->first()['date'] }}
                </p>

                <p class="text-xs mc-faint mt-1">
                    Januari – Desember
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


        {{-- Grafik --}}
        @php
        $chartMax = max(1, collect($chartData)->max('minutes') ?? 0);
        @endphp

        <div class="w-full overflow-x-auto pb-2">

            <div class="mc-chart-track gap-2 sm:gap-3 px-1 sm:px-3 {{ $period === 'monthly' ? 'min-w-[760px]' : 'min-w-[520px]' }}">

                @foreach ($chartData as $item)

                @php
                $minutes = $item['minutes'] ?? 0;

                $barHeight = $minutes > 0
                ? max(10, ($minutes / $chartMax) * 190)
                : 4;
                @endphp

                <div class="mc-chart-column">

                    {{-- Label nilai --}}
                    <div class="flex items-center justify-center h-7 mb-2 whitespace-nowrap">
                        @if ($minutes > 0)
                        <span class="text-xs font-semibold" style="color: var(--mc-ink);">
                            {{ round($minutes / 60, 1) }}j
                        </span>
                        @else
                        <span class="text-xs mc-faint">0</span>
                        @endif
                    </div>

                    {{-- Batang --}}
                    <div
                        class="mc-chart-bar {{ $minutes > 0 ? 'mc-bar' : 'mc-bar-empty' }} js-chart-bar"
                        data-height="{{ $barHeight }}"
                        role="img"
                        aria-label="{{ $item['full_date'] ?? $item['date'] ?? '' }}: {{ round($minutes / 60, 1) }} jam"
                        title="{{ $item['full_date'] ?? $item['date'] ?? '' }}: {{ round($minutes / 60, 1) }} jam">
                    </div>

                    {{-- Label tanggal --}}
                    <p class="mc-chart-label mt-3">
                        {{ $item['label'] }}
                    </p>

                    <p class="mc-chart-date mt-1">
                        {{ $item['date'] }}
                    </p>

                </div>

                @endforeach

            </div>

        </div>


        {{-- Keterangan grafik --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mt-5 pt-4 border-t"
            style="border-color: var(--mc-line);">

            @if ($period === '7d')
            <p class="text-xs mc-faint">
                Gunakan tombol panah untuk melihat periode lainnya.
            </p>

            <p class="text-xs mc-faint">
                Hari tanpa aktivitas ditampilkan sebagai 0.
            </p>
            @else
            <p class="text-xs mc-faint">
                Gunakan tombol panah untuk berpindah tahun.
            </p>

            <p class="text-xs mc-faint">
                Nilai merupakan rata-rata aktivitas per hari dalam bulan.
            </p>
            @endif

        </div>

    </section>


    {{-- =====================================================
         4. POLA AKTIVITAS
    ====================================================== --}}

    <section class="grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-6">

        {{-- Pola yang terlihat --}}
        <div class="mc-card p-5 sm:p-7 rounded-3xl">

            <div>
                <p class="mc-eyebrow mb-2">YOUR PATTERNS</p>

                <h2 class="text-xl sm:text-2xl font-semibold">
                    Pola yang terlihat
                </h2>

                <p class="text-sm mc-muted mt-1">
                    Ringkasan berdasarkan data aktivitasmu.
                </p>
            </div>

            <div class="mt-6 space-y-3">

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


                {{-- Rata-rata beban --}}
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
                        {{ $checkinCount }} dari 7 hari
                    </p>

                    <p class="text-sm mc-muted mt-1">
                        Makin konsisten mengisi kondisi harian, makin jelas pola pribadimu terlihat.
                    </p>

                    {{-- Progress kelengkapan --}}
                    @php
                    $checkinProgress = min(100, max(0, (($checkinCount ?? 0) / 7) * 100));
                    @endphp

                    <div class="mt-3 h-2 rounded-full overflow-hidden"
                        style="background: var(--mc-line);">
                        <div
                            class="h-full rounded-full"
                            @style([ 'width: ' . $checkinProgress . '%' , 'background-color: var(--mc-primary)' ,
                            ])>
                        </div>
                    </div>

                </div>

            </div>

        </div>


        {{-- Aktivitas paling menyita waktu --}}
        <div class="mc-card p-5 sm:p-7 rounded-3xl">

            <div>
                <p class="mc-eyebrow mb-2">TIME DISTRIBUTION</p>

                <h2 class="text-xl sm:text-2xl font-semibold">
                    Aktivitas paling menyita waktu
                </h2>

                <p class="text-sm mc-muted mt-1">
                    Aktivitas dengan estimasi atau durasi terbesar.
                </p>
            </div>

            <div class="mt-6 space-y-3">

                @forelse ($topActivities as $activity)

                <div class="mc-row">

                    <div class="min-w-0 flex-1">

                        <p class="font-semibold truncate">
                            {{ $activity['title'] }}
                        </p>

                        <p class="text-xs mc-muted mt-1">
                            {{ $activity['type'] }}
                        </p>

                    </div>

                    <div class="text-right shrink-0">

                        <p class="font-semibold whitespace-nowrap">
                            {{ $activity['minutes'] }} menit
                        </p>

                        <p class="text-xs mc-muted mt-1">
                            {{ round($activity['minutes'] / 60, 1) }} jam
                        </p>

                    </div>

                </div>

                @empty

                <div class="mc-empty">

                    <div class="mc-empty-icon">
                        <x-icon name="chart-bar" size="w-6 h-6" />
                    </div>

                    <p class="text-sm font-semibold">
                        Belum ada aktivitas
                    </p>

                    <p class="text-xs mc-muted max-w-xs leading-relaxed">
                        Tambahkan aktivitas dan catat waktunya untuk mulai melihat distribusi waktumu.
                    </p>

                </div>

                @endforelse

            </div>

        </div>

    </section>


    {{-- =====================================================
         5. REKOMENDASI / INSIGHT
    ====================================================== --}}

    <section>

        <div class="mb-5">
            <p class="mc-eyebrow mb-2">SMALL STEPS MATTER</p>

            <h2 class="text-xl sm:text-2xl font-semibold">
                Yang bisa kamu lakukan
            </h2>

            <p class="text-sm mc-muted mt-1 max-w-2xl leading-relaxed">
                Data baru berarti ketika diikuti langkah kecil.
                Pilih satu hal yang terasa paling mungkin untuk dilakukan.
            </p>
        </div>


        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">

            @forelse ($insights as $insight)

            @php
            $boxClass = match ($insight['type']) {
            'warning' => 'mc-insight-warning',
            'positive' => 'mc-insight-positive',
            'rest' => 'mc-insight-rest',
            default => 'mc-insight-default',
            };
            @endphp

            <article class="mc-insight-card {{ $boxClass }}">

                <p class="mc-eyebrow">
                    Insight
                </p>

                <h3 class="font-semibold text-base sm:text-lg mt-3 leading-snug">
                    {{ $insight['title'] }}
                </h3>

                <p class="text-sm mc-muted mt-2 leading-relaxed">
                    {{ $insight['message'] }}
                </p>

                <div class="mt-auto pt-5">

                    <div class="pt-4 border-t mc-insight-divider">

                        <p class="text-xs font-semibold"
                            style="color: var(--mc-primary);">
                            Coba lakukan
                        </p>

                        <p class="text-sm mt-2 leading-relaxed"
                            style="color: var(--mc-ink);">
                            {{ $insight['action'] }}
                        </p>

                    </div>

                </div>

            </article>

            @empty

            <div class="mc-empty md:col-span-2 xl:col-span-3">

                <div class="mc-empty-icon">
                    <x-icon name="lightbulb" size="w-6 h-6" />
                </div>

                <p class="text-sm font-semibold">
                    Belum ada insight untuk ditampilkan
                </p>

                <p class="text-xs mc-muted max-w-md leading-relaxed">
                    Terus catat aktivitas dan kondisi harianmu.
                    Insight akan muncul ketika data yang tersedia sudah mencukupi.
                </p>

            </div>

            @endforelse

        </div>

    </section>


    {{-- =====================================================
         6. CATATAN
    ====================================================== --}}

    <aside class="mc-note p-5 sm:p-6 flex items-start gap-3 sm:gap-4">

        <span class="flex items-center justify-center shrink-0 w-9 h-9 rounded-xl"
            style="background: var(--mc-surface); color: var(--mc-primary);">

            <x-icon name="info" size="w-5 h-5" />

        </span>

        <div>

            <p class="text-sm font-semibold mb-1">
                Tentang insight
            </p>

            <p class="text-xs sm:text-sm leading-relaxed"
                style="color: var(--mc-primary-deep);">

                Insight dibuat berdasarkan pola jadwal, tugas, estimasi waktu,
                istirahat, dan jawabanmu. Informasi ini membantu memahami
                kebiasaan pribadi, bukan merupakan diagnosis atau penilaian
                kesehatan. Bila kamu terus merasa kewalahan, cemas, atau sedih
                berkepanjangan, bicaralah dengan orang yang kamu percaya atau
                tenaga profesional.

            </p>

        </div>

    </aside>

</div>


{{-- =========================================================
     CHART BAR HEIGHT
========================================================= --}}

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.js-chart-bar').forEach(function(bar) {
            const height = Number(bar.dataset.height);

            if (Number.isFinite(height) && height >= 0) {
                bar.style.height = `${height}px`;
            }
        });
    });
</script>

@endsection