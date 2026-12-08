@props(['title' => 'Dashboard', 'subtitle' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="app-bg h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __($title) }} · {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" type="image/png" href="{{ asset('images/ukm-crest.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/ukm-crest.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="app-bg h-full font-sans text-zinc-900 antialiased">
@php
    $user = auth()->user();
@endphp

{{-- Mobile backdrop --}}
<div data-sidebar-backdrop data-sidebar-toggle class="fixed inset-0 z-30 hidden bg-zinc-950/60 backdrop-blur-sm lg:hidden"></div>

{{-- Sidebar --}}
<aside data-sidebar class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col app-sidebar transition-transform duration-300 ease-(--ease-out-soft) lg:translate-x-0">
    {{-- Subtle brand glow at the top of the sidebar --}}

    <a href="{{ route('dashboard') }}" class="group relative flex items-center gap-3 px-5 pt-6 pb-5">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white p-1.5 ring-1 ring-zinc-200">
            <img src="{{ asset('images/ukm-crest.png') }}" alt="UKM crest" width="32" height="32" class="h-full w-full object-contain">
        </span>
        <span class="min-w-0 leading-tight">
            <span class="block text-[14px] font-bold tracking-tight text-zinc-900">{{ __('Digital LogBook') }}<span class="text-ukm-gold">+</span></span>
            <span class="mt-0.5 block text-[10.5px] whitespace-nowrap text-zinc-500">{{ __('Universiti Kebangsaan Malaysia') }}</span>
        </span>
    </a>

    <div class="mx-5 border-t border-zinc-200"></div>

    <nav class="relative flex-1 overflow-y-auto px-5 pb-5">
        <p class="nav-section">{{ __('Main menu') }}</p>
        <div class="space-y-1">
            <a href="{{ route('dashboard') }}" @class(['nav-link', 'active' => request()->routeIs('dashboard')])>
                <x-icon name="home" /> {{ __('Dashboard') }}
            </a>
            <a href="{{ route('logbooks.index') }}" @class(['nav-link', 'active' => request()->routeIs('logbooks.*') && ! request()->routeIs('logbooks.create')])>
                <x-icon name="book" /> {{ __($user->isStaff() ? 'Student Logbooks' : 'My Logbook') }}
            </a>
            @if ($user->isCoordinator())
                <a href="{{ route('admin.users.index') }}" @class(['nav-link', 'active' => request()->routeIs('admin.users.*', 'admin.import.*')])>
                    <x-icon name="users" /> {{ __('Users') }}
                </a>
                <a href="{{ route('admin.semesters.index') }}" @class(['nav-link', 'active' => request()->routeIs('admin.semesters.*')])>
                    <x-icon name="calendar" /> {{ __('Semesters') }}
                </a>
            @elseif ($user->isSupervisor())
                <a href="{{ route('students.index') }}" @class(['nav-link', 'active' => request()->routeIs('students.*')])>
                    <x-icon name="users" /> {{ __('Students') }}
                </a>
            @endif
            @if ($user->isStaff())
                <a href="{{ route('reports.index') }}" @class(['nav-link', 'active' => request()->routeIs('reports.*')])>
                    <x-icon name="chart" /> {{ __('Reports') }}
                </a>
            @else
                <a href="{{ route('logbooks.create') }}" @class(['nav-link', 'active' => request()->routeIs('logbooks.create')])>
                    <x-icon name="plus" /> {{ __('New Entry') }}
                </a>
            @endif
        </div>

    </nav>

    {{-- Account menu: opens upwards from the user card --}}
    <div class="relative p-4">
        <details class="group/account relative" data-dropdown>
            <summary class="flex cursor-pointer list-none items-center gap-3 rounded-xl bg-zinc-50 p-3 ring-1 ring-zinc-200 transition duration-200 hover:bg-brand-50 group-open/account:bg-brand-50 group-open/account:ring-brand-200 [&::-webkit-details-marker]:hidden" aria-label="{{ __('Account menu') }}">
                <span class="relative shrink-0">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-brand-600 text-sm font-bold text-white">{{ $user->initials() }}</span>
                    <span class="absolute -right-0.5 -bottom-0.5 h-3 w-3 rounded-full bg-emerald-500 ring-2 ring-white"></span>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-sm font-semibold text-zinc-900">{{ $user->name }}</span>
                    <span class="block truncate text-xs text-zinc-500">{{ __(ucfirst($user->role)) }} · {{ $user->username }}</span>
                </span>
                <x-icon name="chevron-up-down" class="h-4 w-4 shrink-0 text-zinc-500" />
            </summary>

            <div class="absolute inset-x-0 bottom-full z-50 mb-2 animate-scale-in overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-[0_16px_40px_-12px_rgba(16,24,40,0.25)]">
                <div class="flex items-center gap-3 border-b border-zinc-100 bg-brand-50/60 px-4 py-3.5">
                    <span class="relative shrink-0">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white">{{ $user->initials() }}</span>
                        <span class="absolute right-0 bottom-0 h-3 w-3 rounded-full bg-emerald-500 ring-2 ring-white"></span>
                    </span>
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-semibold text-zinc-900">{{ $user->name }}</span>
                        <span class="block truncate text-xs text-zinc-500">{{ $user->email ?? $user->username }}</span>
                        <span class="mt-1 inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>{{ __('Signed in') }}</span>
                    </span>
                </div>
                <nav class="p-1.5 text-sm" aria-label="{{ __('Account') }}">
                    <a href="{{ route('profile') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-zinc-700 transition hover:bg-zinc-100 hover:text-zinc-900">
                        <x-icon name="user" class="h-[18px] w-[18px] text-zinc-500" /> {{ __('View profile') }}
                    </a>
                    @if ($user->isStudent())
                        <a href="{{ route('logbooks.report') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-zinc-700 transition hover:bg-zinc-100 hover:text-zinc-900">
                            <x-icon name="printer" class="h-[18px] w-[18px] text-zinc-500" /> {{ __('Print full logbook') }}
                        </a>
                    @else
                        <a href="{{ route('reports.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-zinc-700 transition hover:bg-zinc-100 hover:text-zinc-900">
                            <x-icon name="chart" class="h-[18px] w-[18px] text-zinc-500" /> {{ __('Progress reports') }}
                        </a>
                    @endif
                    <a href="{{ route('profile') }}#password" class="flex items-center gap-3 rounded-lg px-3 py-2 text-zinc-700 transition hover:bg-zinc-100 hover:text-zinc-900">
                        <x-icon name="key" class="h-[18px] w-[18px] text-zinc-500" /> {{ __('Change password') }}
                    </a>
                    <div class="my-1.5 border-t border-zinc-100"></div>
                    <form method="POST" action="{{ route('logout') }}" data-confirm="You will need to sign in again to access your logbook." data-confirm-title="Log out?" data-confirm-button="Yes, log out" data-confirm-icon="question">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left font-medium text-red-600 transition hover:bg-red-50">
                            <x-icon name="logout" class="h-[18px] w-[18px]" /> {{ __('Log out') }}
                        </button>
                    </form>
                </nav>
            </div>
        </details>
    </div>
</aside>

<div class="lg:pl-64">
    {{-- Top bar --}}
    <header data-topbar class="app-topbar sticky top-0 z-20 border-b backdrop-blur-md transition-shadow duration-300">
        @php
            // Breadcrumb section for the current page.
            $section = match (true) {
                request()->routeIs('logbooks.*') => [$user->isStaff() ? 'Student Logbooks' : 'My Logbook', route('logbooks.index')],
                request()->routeIs('admin.semesters.*') => ['Semesters', route('admin.semesters.index')],
                request()->routeIs('reports.*') => ['Reports', route('reports.index')],
                request()->routeIs('admin.*') => ['Users', route('admin.users.index')],
                request()->routeIs('students.*') => ['Students', route('students.index')],
                request()->routeIs('profile') => ['Account', route('profile')],
                default => null,
            };
        @endphp
        <div class="mx-auto flex h-16 max-w-[1500px] items-center gap-3 px-4 sm:px-6 lg:px-7">
            <button type="button" data-sidebar-toggle class="icon-btn -ml-1 lg:hidden" aria-label="Open menu">
                <x-icon name="menu" />
            </button>

            <div class="min-w-0 flex-1 animate-fade-in">
                <nav aria-label="Breadcrumb" class="flex min-w-0 items-center gap-1.5 text-sm font-medium text-zinc-500">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1 transition hover:text-brand-600">
                        <x-icon name="home" class="h-4 w-4" /> {{ __('Home') }}
                    </a>
                    @if ($section)
                        <x-icon name="chevron-right" class="h-3.5 w-3.5 shrink-0 text-zinc-400" />
                        <a href="{{ $section[1] }}" class="truncate transition hover:text-brand-600">{{ __($section[0]) }}</a>
                    @endif
                    @if (! $section || __($section[0]) !== __($title))
                        <x-icon name="chevron-right" class="h-3.5 w-3.5 shrink-0 text-zinc-400" />
                        <span class="truncate text-zinc-800" aria-current="page">{{ __($title) }}</span>
                    @endif
                </nav>
            </div>

            {{-- Search across logbook entries. Ctrl+K focuses it (resources/js/app.js). --}}
            <form method="GET" action="{{ route('logbooks.index') }}" class="relative hidden w-72 shrink-0 md:block" role="search">
                <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-slate-400" />
                <input type="search" name="q" value="{{ request()->routeIs('logbooks.index') ? request('q') : '' }}" data-global-search
                       placeholder="{{ __('Search entries… (Ctrl+K)') }}" aria-label="Search logbook entries"
                       class="w-full rounded-xl border border-zinc-200 bg-zinc-50 py-2.5 pr-3 pl-10 text-sm text-zinc-900 transition placeholder:text-zinc-400 focus:border-brand-500 focus:bg-white focus:outline-none">
            </form>

            <span class="hidden shrink-0 items-center gap-1.5 rounded-full bg-zinc-100 px-3 py-1.5 text-xs font-medium text-zinc-600 xl:inline-flex">
                <x-icon name="calendar" class="h-3.5 w-3.5 text-slate-400" /> {{ now()->translatedFormat('D, j M Y') }}
            </span>

            {{-- Notifications --}}
            @php
                $unreadCount = $user->unreadNotifications()->count();
                $notifications = $user->notifications()->latest()->take(8)->get();
            @endphp
            <details class="group relative shrink-0" data-dropdown>
                <summary class="icon-btn relative flex cursor-pointer list-none items-center [&::-webkit-details-marker]:hidden" aria-label="Notifications">
                    <x-icon name="bell" />
                    @if ($unreadCount)
                        <span class="absolute -top-0.5 -right-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-ukm-red px-1 text-[10px] font-bold text-white ring-2 ring-white">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                    @endif
                </summary>
                <div class="absolute right-0 z-50 mt-2 w-80 max-w-[calc(100vw-2rem)] origin-top-right animate-scale-in overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-[0_20px_40px_-12px_rgba(16,24,40,0.25)]">
                    <div class="flex items-center justify-between border-b border-zinc-100 px-4 py-3">
                        <p class="text-sm font-semibold">{{ __('Notifications') }}</p>
                        @if ($unreadCount)
                            <form method="POST" action="{{ route('notifications.read-all') }}">
                                @csrf
                                <button type="submit" class="text-xs font-semibold text-brand-600 hover:text-brand-800">{{ __('Mark all read') }}</button>
                            </form>
                        @endif
                    </div>
                    <ul class="max-h-96 divide-y divide-zinc-100 overflow-y-auto">
                        @forelse ($notifications as $note)
                            @php
                                [$noteIcon, $noteTone] = match ($note->data['kind'] ?? '') {
                                    'approved' => ['shield', 'bg-emerald-50 text-emerald-600'],
                                    'revision' => ['pencil', 'bg-orange-50 text-orange-600'],
                                    'reminder' => ['clock', 'bg-amber-50 text-amber-600'],
                                    'digest' => ['list', 'bg-sky-50 text-sky-600'],
                                    default => ['document', 'bg-brand-50 text-brand-600'],
                                };
                            @endphp
                            <li>
                                <a href="{{ route('notifications.open', $note->id) }}" @class(['flex gap-3 px-4 py-3 text-sm transition hover:bg-zinc-50', 'bg-brand-50/40' => ! $note->read_at])>
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $noteTone }}"><x-icon :name="$noteIcon" class="h-4 w-4" /></span>
                                    <span class="min-w-0 flex-1">
                                        <span @class(['block leading-snug', 'font-semibold text-zinc-900' => ! $note->read_at, 'text-zinc-600' => $note->read_at])>{{ $note->data['message'] ?? '' }}</span>
                                        <span class="mt-0.5 block text-xs text-zinc-400">{{ $note->created_at->diffForHumans() }}</span>
                                    </span>
                                    @unless ($note->read_at)
                                        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-600"></span>
                                    @endunless
                                </a>
                            </li>
                        @empty
                            <li class="px-4 py-8 text-center text-sm text-zinc-500">{{ __('No notifications yet.') }}</li>
                        @endforelse
                    </ul>
                </div>
            </details>

        </div>
    </header>

    <main class="mx-auto max-w-[1500px] px-4 pt-6 pb-4 sm:px-6 lg:px-7 lg:pt-7">
        <x-flash />

        {{-- Page heading: title on the left, the page's buttons on the right --}}
        <div class="mb-4 flex animate-fade-up flex-wrap items-end justify-between gap-3">
            <div class="min-w-0">
                <h1 class="text-xl leading-tight font-bold tracking-tight text-zinc-900 sm:text-2xl">{{ __($title) }}</h1>
                @if ($subtitle)
                    <p class="mt-1 text-sm text-zinc-600">{{ __($subtitle) }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
            @endisset
        </div>

        {{ $slot }}
    </main>

    <footer class="mx-auto max-w-[1500px] px-4 pb-3 sm:px-6 lg:px-7">
        <div class="border-t border-zinc-200 pt-3 text-center text-xs text-zinc-500">
            <p class="inline-flex items-center gap-2"><img src="{{ asset('images/ukm-crest.png') }}" alt="" width="16" height="16" class="h-4 w-4"> &copy; {{ date('Y') }} Digital LogBook+ · Universiti Kebangsaan Malaysia</p>
        </div>
    </footer>
</div>
<x-demo-bar />
<x-page-loader />
</body>
</html>
