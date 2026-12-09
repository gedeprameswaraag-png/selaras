
{{-- resources/views/layouts/navigation.blade.php --}}

@php
    $navLinks = [
        ['dashboard', 'dashboard', 'Beranda'],
        ['calendar', 'calendar*', 'Kalender'],
        ['tasks.index', 'tasks.*', 'Tugas'],
        ['insights', 'insights', 'Insight'],
        ['settings', 'settings', 'Pengaturan'],
    ];
@endphp

<nav x-data="{ open: false }"
     class="border-b border-[var(--mc-line)] bg-[var(--mc-bg)]">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="flex h-16 items-center justify-between">

            <div class="flex items-center gap-8">

                {{-- Logo --}}
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[var(--mc-sun)] text-[var(--mc-deep)]">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             class="h-5 w-5"
                             aria-hidden="true">
                            <path fill="currentColor"
                                  d="M20 4C11 4 5 8.5 5 15.5c0 1.1.2 2 .6 2.9C6.6 14.2 9.6 10.6 14 8.5 10.8 11 8.4 14.4 7.6 19.3c.9.4 1.9.6 2.9.6C17 19.9 20 13 20 4z" />
                        </svg>
                    </span>

                    <span class="text-lg font-semibold text-[var(--mc-ink)]"
                          style="font-family: 'Fraunces', Georgia, serif;">
                        Selaras
                    </span>
                </a>

                {{-- Navigasi Desktop --}}
                <div class="hidden items-center gap-1 sm:flex">

                    @foreach ($navLinks as [$route, $match, $label])

                        <a href="{{ route($route) }}"
                           @if (request()->routeIs($match)) aria-current="page" @endif
                           class="rounded-full px-4 py-2 text-sm font-medium transition
                                  {{ request()->routeIs($match)
                                      ? 'bg-[var(--mc-soft)] text-[var(--mc-primary)]'
                                      : 'text-[var(--mc-muted)] hover:bg-[var(--mc-surface)] hover:text-[var(--mc-ink)]' }}">

                            {{ $label }}

                        </a>

                    @endforeach

                </div>

            </div>

            {{-- Menu Pengguna Desktop --}}
            <div class="hidden sm:flex sm:items-center">

                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">

                        <button class="inline-flex items-center gap-2 rounded-full border border-[var(--mc-line)] bg-[var(--mc-surface)] py-1.5 pl-1.5 pr-3 text-sm font-medium text-[var(--mc-ink)] transition hover:bg-[var(--mc-surface-2)] focus:outline-none focus-visible:ring-4 focus-visible:ring-[var(--mc-sun)]/40">

                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[var(--mc-accent)] text-sm font-semibold text-white">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>

                            <span class="max-w-[10rem] truncate">
                                {{ Auth::user()->name }}
                            </span>

                            <svg class="h-4 w-4 fill-current text-[var(--mc-muted)]"
                                 xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 20 20"
                                 aria-hidden="true">
                                <path fill-rule="evenodd"
                                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                      clip-rule="evenodd" />
                            </svg>

                        </button>

                    </x-slot>

                    <x-slot name="content">

                        <x-dropdown-link :href="route('profile.edit')">
                            Profil
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar
                            </x-dropdown-link>
                        </form>

                    </x-slot>

                </x-dropdown>

            </div>

            {{-- Tombol Menu Mobile --}}
            <div class="-mr-2 flex items-center sm:hidden">

                <button @click="open = !open"
                        class="inline-flex h-11 w-11 items-center justify-center rounded-full text-[var(--mc-muted)] transition hover:bg-[var(--mc-surface)] focus:outline-none focus-visible:ring-4 focus-visible:ring-[var(--mc-sun)]/40"
                        :aria-label="open ? 'Tutup menu' : 'Buka menu'"
                        :aria-expanded="open.toString()">

                    <svg class="h-6 w-6"
                         stroke="currentColor"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke-width="1.8"
                         aria-hidden="true">

                        <path :class="{ 'hidden': open, 'inline-flex': !open }"
                              class="inline-flex"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M4 7h16M4 12h16M4 17h10" />

                        <path :class="{ 'hidden': !open, 'inline-flex': open }"
                              class="hidden"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M6 18L18 6M6 6l12 12" />

                    </svg>

                </button>

            </div>

        </div>

    </div>

    {{-- Menu Mobile --}}
    <div :class="{ 'block': open, 'hidden': !open }"
         class="hidden border-t border-[var(--mc-line)] bg-[var(--mc-surface)] sm:hidden">

        <div class="space-y-1 px-4 py-3">

            @foreach ($navLinks as [$route, $match, $label])

                <a href="{{ route($route) }}"
                   @if (request()->routeIs($match)) aria-current="page" @endif
                   class="block rounded-2xl px-4 py-3 text-sm font-medium transition
                          {{ request()->routeIs($match)
                              ? 'bg-[var(--mc-soft)] text-[var(--mc-primary)]'
                              : 'text-[var(--mc-muted)] hover:bg-[var(--mc-surface-2)] hover:text-[var(--mc-ink)]' }}">

                    {{ $label }}

                </a>

            @endforeach

        </div>

        <div class="border-t border-[var(--mc-line)] px-4 py-4">

            <div class="px-4">

                <p class="text-base font-semibold text-[var(--mc-ink)]">
                    {{ Auth::user()->name }}
                </p>

                <p class="text-sm text-[var(--mc-muted)]">
                    {{ Auth::user()->email }}
                </p>

            </div>

            <div class="mt-3 space-y-1">

                <a href="{{ route('profile.edit') }}"
                   class="block rounded-2xl px-4 py-3 text-sm font-medium text-[var(--mc-muted)] transition hover:bg-[var(--mc-surface-2)] hover:text-[var(--mc-ink)]">
                    Profil
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="block w-full rounded-2xl px-4 py-3 text-left text-sm font-medium text-[var(--mc-muted)] transition hover:bg-[var(--mc-surface-2)] hover:text-[var(--mc-ink)]">
                        Keluar
                    </button>

                </form>

            </div>

        </div>

    </div>

</nav>
