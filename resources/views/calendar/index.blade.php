{{-- resources/views/calendar/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Kalender')
@section('page-title', 'Kalender')

@section('content')

{{-- Gaya khusus halaman ini --}}
<style>
    /* ---------- FullCalendar ---------- */

    /* ---------- FullCalendar ---------- */
    #calendar {
        --fc-border-color: var(--mc-line);
        --fc-page-bg-color: var(--mc-surface);
        --fc-neutral-bg-color: var(--mc-surface-2);
        --fc-today-bg-color: var(--mc-sun-soft);

        --fc-button-bg-color: var(--mc-btn);
        --fc-button-border-color: var(--mc-btn);
        --fc-button-text-color: #FFFFFF;

        --fc-button-hover-bg-color: var(--mc-btn-hover);
        --fc-button-hover-border-color: var(--mc-btn-hover);

        --fc-button-active-bg-color: var(--mc-accent);
        --fc-button-active-border-color: var(--mc-accent);

        --fc-event-bg-color: var(--mc-primary);
        --fc-event-border-color: var(--mc-primary);

        color: var(--mc-ink);
        font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
    }

    #calendar .fc {
        color: var(--mc-ink);
    }

    #calendar .fc-toolbar {
        flex-wrap: wrap;
        gap: .75rem;
    }

    #calendar .fc-toolbar-title {
        font-family: 'Fraunces', Georgia, serif;
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--mc-ink);
    }

    #calendar .fc-button {
        border-radius: 9999px;
        font-size: .8125rem;
        font-weight: 600;
        text-transform: none;
        padding: .5rem .95rem;
    }

    #calendar .fc-button:focus {
        box-shadow: 0 0 0 3px var(--mc-sun);
    }

    #calendar .fc-button-primary:disabled {
        opacity: .45;
    }

    #calendar .fc-theme-standard td,
    #calendar .fc-theme-standard th,
    #calendar .fc-theme-standard .fc-scrollgrid {
        border-color: var(--mc-line);
    }

    #calendar .fc-col-header-cell {
        background: var(--mc-surface-2);
    }

    #calendar .fc-col-header-cell-cushion,
    #calendar .fc-daygrid-day-number {
        color: var(--mc-ink);
        font-size: .8125rem;
    }

    #calendar .fc-daygrid-day-number {
        padding: .5rem;
    }

    #calendar .fc-daygrid-day {
        background: var(--mc-surface);
    }

    #calendar .fc-day-other {
        background: var(--mc-surface-2);
    }

    #calendar .fc-day-other .fc-daygrid-day-number {
        color: var(--mc-faint);
    }

    #calendar .fc-day-today {
        background: var(--mc-sun-soft) !important;
    }

    #calendar .fc-event {
        border-radius: .5rem;
        cursor: pointer;
        padding: 1px 3px;
    }

    #calendar .fc-event.mc-ev-schedule {
        background: var(--mc-soft) !important;
        border-color: var(--mc-line-strong) !important;
        color: var(--mc-primary-deep) !important;
    }

    #calendar .fc-event.mc-ev-task {
        background: var(--mc-sun-soft) !important;
        border-color: var(--mc-sun-line) !important;
        color: var(--mc-sun-ink) !important;
    }

    #calendar .fc-event.mc-ev-rest {
        background: var(--mc-sky-soft) !important;
        border-color: var(--mc-sky) !important;
        color: var(--mc-sky) !important;
    }

    #calendar .fc-event .fc-event-main,
    #calendar .fc-event .fc-event-title,
    #calendar .fc-event .fc-event-time {
        color: inherit;
    }

    #calendar .fc-daygrid-event-dot {
        border-color: var(--mc-primary);
    }

    #calendar .fc-list,
    #calendar .fc-list-day-cushion,
    #calendar .fc-list-table td {
        background: var(--mc-surface);
        color: var(--mc-ink);
    }

    #calendar .fc-list-day-text,
    #calendar .fc-list-day-side-text {
        color: var(--mc-ink);
    }

    #calendar .fc-popover {
        background: var(--mc-surface);
        border-color: var(--mc-line);
    }

    #calendar .fc-popover-header {
        background: var(--mc-surface-2);
        color: var(--mc-ink);
    }

    @media (max-width: 640px) {
        #calendar .fc-toolbar {
            justify-content: center;
        }

        #calendar .fc-toolbar-title {
            font-size: 1.15rem;
            order: -1;
            width: 100%;
            text-align: center;
        }

        #calendar .fc-button {
            padding: .45rem .7rem;
        }
    }

    .mc-legend-dot {
        width: .625rem;
        height: .625rem;
        border-radius: 9999px;
        display: inline-block;
    }
</style>

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h1 class="text-3xl sm:text-4xl font-semibold leading-tight">
                Kalender
            </h1>

            <p class="mt-2 mc-muted">
                Atur jadwal dan aktivitasmu agar hari terasa lebih terarah.
            </p>
        </div>

        <a href="{{ route('calendar.create') }}" class="mc-btn mc-btn-primary">
            <x-icon name="plus" size="w-4 h-4" />
            Tambah jadwal
        </a>

    </div>


    {{-- Kalender --}}
    <div class="mc-card">

        <div class="p-3 sm:p-7">

            <div id="calendar"></div>

        </div>

        <div class="flex flex-wrap gap-x-5 gap-y-2 px-5 sm:px-7 pb-5 sm:pb-6 text-xs mc-muted">

            <span class="inline-flex items-center gap-2">
                <span class="mc-legend-dot" style="background: var(--mc-primary);"></span>
                Jadwal
            </span>

            <span class="inline-flex items-center gap-2">
                <span class="mc-legend-dot" style="background: var(--mc-sun);"></span>
                Tugas
            </span>

            <span class="inline-flex items-center gap-2">
                <span class="mc-legend-dot" style="background: var(--mc-sky);"></span>
                Istirahat
            </span>

        </div>

    </div>

</div>


{{-- ========================= --}}
{{-- DETAIL KEGIATAN --}}
{{-- ========================= --}}

<div id="event-modal" class="mc-modal" role="dialog" aria-modal="true" aria-labelledby="event-title">

    <div class="mc-sheet">

        {{-- Kepala --}}
        <div class="flex items-center justify-between gap-3 px-6 py-5 border-b" style="border-color: var(--mc-line);">

            <h2 id="event-title" class="text-xl font-semibold break-words min-w-0"></h2>

            <button
                id="close-event-modal"
                type="button"
                aria-label="Tutup"
                class="w-11 h-11 shrink-0 rounded-full flex items-center justify-center mc-muted hover:bg-[var(--mc-soft)] transition">

                <x-icon name="close" size="w-5 h-5" />

            </button>

        </div>


        {{-- Isi --}}
        <div class="p-6 space-y-5">

            <div>
                <p class="mc-field-label">Tipe</p>
                <p id="event-type" class="text-sm font-semibold"></p>
            </div>

            <div>
                <p class="mc-field-label">Waktu</p>
                <p id="event-time" class="text-sm"></p>
            </div>

            <div>
                <p class="mc-field-label">Deskripsi</p>
                <p id="event-description" class="text-sm break-words leading-relaxed"></p>
            </div>

            <div id="event-fixed" class="rounded-xl px-4 py-3 text-sm"
                style="background: var(--mc-soft); color: var(--mc-primary-deep);">
            </div>


            <div class="flex gap-3 pt-2">

                <a id="edit-event" href="#" class="mc-btn mc-btn-primary flex-1">
                    Ubah jadwal
                </a>

                <form
                    id="delete-event-form"
                    method="POST"
                    class="flex-1"
                    onsubmit="return confirm('Hapus jadwal ini? Tindakan ini tidak bisa dibatalkan.')">

                    @csrf

                    @method('DELETE')

                    <button type="submit" class="mc-btn mc-btn-danger w-full">
                        Hapus
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>


{{-- ========================= --}}
{{-- DATA LARAVEL --}}
{{-- ========================= --}}

<script>
    window.calendarEvents = JSON.parse('{!! addslashes(json_encode($calendarEvents)) !!}');

    window.scheduleDeleteUrl =
        "{{ route('calendar.destroy', ['schedule' => '__ID__']) }}";
</script>


{{-- ========================= --}}
{{-- SCRIPT MODAL DAN KALENDER --}}
{{-- ========================= --}}

<script>
    const eventModal = document.getElementById('event-modal');
    const closeEventModal = document.getElementById('close-event-modal');
    const editEvent = document.getElementById('edit-event');
    const deleteEventForm = document.getElementById('delete-event-form');
    const eventTitle = document.getElementById('event-title');
    const eventType = document.getElementById('event-type');
    const eventTime = document.getElementById('event-time');
    const eventDescription = document.getElementById('event-description');
    const eventFixed = document.getElementById('event-fixed');


    function formatEventType(type) {

        const types = {
            academic: 'Akademik',
            organization: 'Organisasi',
            personal: 'Pribadi',
            rest: 'Istirahat',
            other: 'Lainnya',
            task: 'Tugas',
        };

        return types[type] ?? 'Lainnya';

    }


    function formatEventTime(start, end) {

        if (!start) {
            return '';
        }

        const startDate = new Date(start);

        const date = startDate.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });

        const timeOptions = {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        };

        const startTime = startDate.toLocaleTimeString('id-ID', timeOptions);

        if (!end) {
            return `${date}, pukul ${startTime}`;
        }

        const endTime = new Date(end).toLocaleTimeString('id-ID', timeOptions);

        return `${date}, ${startTime} sampai ${endTime}`;

    }


    function openEventModal(event) {

        // Properti kustom FullCalendar ada di extendedProps
        const props = event.extendedProps || {};

        const type = props.type ?? event.type;
        const description = props.description ?? event.description;
        const isFixed = props.is_fixed ?? event.is_fixed;

        const eventId = String(event.id ?? '');
        const isSchedule = eventId.startsWith('schedule-');

        eventTitle.textContent = event.title ?? 'Tanpa judul';
        eventType.textContent = formatEventType(isSchedule ? type : 'task');
        eventTime.textContent = formatEventTime(event.start, event.end);
        eventDescription.textContent = description ? description : 'Tidak ada deskripsi.';
        eventFixed.textContent = isFixed ? 'Jadwal tetap' : 'Jadwal fleksibel';

        // Hanya jadwal yang bisa diubah atau dihapus
        if (!isSchedule) {

            editEvent.classList.add('hidden');
            deleteEventForm.classList.add('hidden');

        } else {

            editEvent.classList.remove('hidden');
            deleteEventForm.classList.remove('hidden');

            // schedule-123 menjadi 123
            const scheduleId = eventId.replace('schedule-', '');

            editEvent.href = `/calendar/${scheduleId}/edit`;

            deleteEventForm.action =
                window.scheduleDeleteUrl.replace('__ID__', scheduleId);

        }

        eventModal.classList.add('is-open');
        closeEventModal.focus();

    }


    function closeModal() {
        eventModal.classList.remove('is-open');
    }


    closeEventModal.addEventListener('click', closeModal);

    eventModal.addEventListener('click', function(event) {
        if (event.target === eventModal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeModal();
        }
    });


    document.addEventListener('DOMContentLoaded', function() {

        const calendarEl = document.getElementById('calendar');

        if (!calendarEl) {
            return;
        }

        const calendar = new FullCalendar.Calendar(calendarEl, {

            initialView: 'dayGridMonth',
            height: 'auto',
            locale: 'id',
            firstDay: 1,
            nowIndicator: true,
            dayMaxEvents: 3,

            eventTimeFormat: {
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            },

            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },

            events: window.calendarEvents,

            eventClassNames: function(arg) {

                const id = String(arg.event.id ?? '');
                const props = arg.event.extendedProps || {};

                if (!id.startsWith('schedule-')) {
                    return ['mc-ev-task'];
                }

                return props.type === 'rest' ? ['mc-ev-rest'] : ['mc-ev-schedule'];

            },

            eventClick: function(info) {
                info.jsEvent.preventDefault();
                openEventModal(info.event);
            },

        });

        calendar.render();

    });
</script>

@endsection