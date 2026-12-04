<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Stat Series Data Repository</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="100x100" href="{{ asset('images/favicon.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>

    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] } } } };
    </script>

    <style>
        [x-cloak] { display: none !important; }
        /* Page background: the rice-field photo, washed out with a light overlay so text and cards stay easy to read.
           Make the picture stronger or fainter by changing the two .70 numbers (70% white; lower = more picture). */
        body { background-color: #f8fafc; }
        body::before {
            content: ""; position: fixed; inset: 0; z-index: -1; pointer-events: none;
            background-image: linear-gradient(rgba(248, 250, 252, .65), rgba(248, 250, 252, .65)), url('{{ asset('images/background.jpg') }}');
            background-size: cover; background-position: center bottom; background-repeat: no-repeat;
        }
        .field-label { display: block; margin-bottom: .25rem; font-size: .7rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; color: #64748b; }
        .field {
            width: 100%; border: 1px solid #e2e8f0; background: #f8fafc; border-radius: .75rem;
            padding: .55rem .75rem; font-size: .875rem; color: #0f172a; transition: border-color .15s, box-shadow .15s, background .15s;
        }
        .field:hover:not(:disabled) { border-color: #cbd5e1; background: #fff; }
        .field:focus-visible { outline: none; border-color: #059669; background: #fff; box-shadow: 0 0 0 4px rgba(5, 150, 105, .15); }
        .field:disabled { cursor: not-allowed; opacity: .55; }
        @media (prefers-reduced-motion: reduce) { * { animation: none !important; transition: none !important; } }
    </style>
</head>

<body class="font-sans text-slate-900 antialiased" x-data="indexer()" x-cloak>

    {{-- Side bar: logo and a side bar button on top, then Data Files, Directories and About.
         The button minimizes it to an icon rail on large screens and opens it again; on small screens the side bar is a slide-in drawer.
         The choice is remembered in this browser. --}}
    <div x-show="mobileNav" x-transition.opacity x-on:click="mobileNav = false" class="fixed inset-0 z-[44] bg-slate-900/40 backdrop-blur-sm lg:hidden" aria-hidden="true"></div>

    <aside id="sidebar" aria-label="Main navigation"
           class="fixed inset-y-0 left-0 z-[45] flex w-64 flex-col border-r border-emerald-200 bg-emerald-100 shadow-xl transition-[transform,width] duration-200 ease-out lg:shadow-none"
           :class="[
               mobileNav ? 'translate-x-0' : '-translate-x-full',
               'lg:translate-x-0',
               sidebar === 'collapsed' ? 'lg:w-20' : 'lg:w-64'
           ]">

        {{-- Logo with the side bar button beside it (ChatGPT style). Minimized: the small "S" logo with the button under it. --}}
        <div class="flex h-16 shrink-0 items-center justify-between gap-2 px-4"
             :class="sidebar === 'collapsed' ? 'lg:h-auto lg:flex-col lg:justify-start lg:gap-2 lg:px-2 lg:py-3' : ''">
            <a href="#data-files" x-on:click.prevent="go('files')" class="block min-w-0" aria-label="Stat Series home">
                <img src="{{ asset('images/logo-full.png') }}" alt="Stat Series" class="block h-auto w-36 max-w-full object-contain" :class="sidebar === 'collapsed' ? 'lg:hidden' : ''">
                <img src="{{ asset('images/logo-mark.png') }}" alt="Stat Series" class="hidden h-10 w-10 object-contain" :class="sidebar === 'collapsed' ? 'lg:block' : ''">
            </a>
            <button type="button" x-on:click="toggleSidebar()" :aria-expanded="sidebar !== 'collapsed'" aria-controls="sidebar"
                    :title="sidebar === 'collapsed' ? 'Open side bar' : 'Close side bar'" :aria-label="sidebar === 'collapsed' ? 'Open side bar' : 'Close side bar'"
                    class="grid h-9 w-9 shrink-0 place-items-center rounded-lg text-emerald-800/70 transition hover:bg-emerald-200 hover:text-emerald-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="3"/><path d="M9 4v16"/></svg>
            </button>
        </div>

        {{-- Items --}}
        <nav class="flex-1 space-y-1 overflow-y-auto overflow-x-hidden p-3" aria-label="Sections">
            <a href="#data-files" x-on:click.prevent="go('files')" :aria-current="view === 'files' ? 'page' : null"
               :title="sidebar === 'collapsed' ? 'Data Files' : null" aria-label="Data Files"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600"
               :class="[view === 'files' ? 'bg-emerald-600 text-white shadow-sm' : 'text-emerald-900/80 hover:bg-emerald-200 hover:text-emerald-900', sidebar === 'collapsed' ? 'lg:justify-center lg:px-0' : '']">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg>
                <span :class="sidebar === 'collapsed' ? 'lg:hidden' : ''">Data Files</span>
            </a>
            <a href="#directories" x-on:click.prevent="go('directories')" :aria-current="view === 'directories' ? 'page' : null"
               :title="sidebar === 'collapsed' ? 'Directories' : null" aria-label="Directories"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600"
               :class="[view === 'directories' ? 'bg-emerald-600 text-white shadow-sm' : 'text-emerald-900/80 hover:bg-emerald-200 hover:text-emerald-900', sidebar === 'collapsed' ? 'lg:justify-center lg:px-0' : '']">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 19a2 2 0 01-2 2H4a2 2 0 01-2-2V5a2 2 0 012-2h5l2 3h9a2 2 0 012 2z"/></svg>
                <span :class="sidebar === 'collapsed' ? 'lg:hidden' : ''">Directories</span>
            </a>
            <a href="#about" x-on:click.prevent="go('about')" :aria-current="view === 'about' ? 'page' : null"
               :title="sidebar === 'collapsed' ? 'About' : null" aria-label="About"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600"
               :class="[view === 'about' ? 'bg-emerald-600 text-white shadow-sm' : 'text-emerald-900/80 hover:bg-emerald-200 hover:text-emerald-900', sidebar === 'collapsed' ? 'lg:justify-center lg:px-0' : '']">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                <span :class="sidebar === 'collapsed' ? 'lg:hidden' : ''">About</span>
            </a>
        </nav>
    </aside>

    {{-- Everything to the right of the side bar moves over to make room for it. --}}
    <div class="transition-[padding] duration-200 ease-out"
         :class="sidebar === 'collapsed' ? 'lg:pl-20' : 'lg:pl-64'">

    {{-- Top bar. Upper right: login boxes for guests, account menu once signed in. --}}
    <header class="sticky top-0 z-40 border-b border-emerald-200 bg-emerald-100">
        <div class="mx-auto flex h-16 max-w-9xl items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
            <div class="flex min-w-0 items-center gap-3">
                {{-- Small screens: opens the side bar drawer. --}}
                <button type="button" x-on:click="mobileNav = true" aria-label="Open side bar" title="Open side bar" aria-controls="sidebar" :aria-expanded="mobileNav"
                        class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-emerald-300 bg-white text-emerald-800 shadow-sm transition hover:bg-emerald-200 hover:text-emerald-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600 lg:hidden">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
                </button>
                <a href="/" class="shrink-0" aria-label="Stat Series Data Repository home">
                    <img src="{{ asset('images/philrice-logo.png') }}" alt="PhilRice logo" class="h-9 w-9 object-contain">
                </a>
                <span class="leading-tight {{ auth()->check() ? 'hidden sm:block' : '' }}">
                    <a href="/" class="block text-sm font-bold tracking-tight text-emerald-950 sm:text-base">STAT SERIES DATA REPOSITORY</a>
                    {{-- Plain text on purpose: not a link. --}}
                    <span class="hidden text-xs text-emerald-800/70 sm:block">Philippine Rice Research Institute</span>
                </span>
            </div>

            <div class="flex shrink-0 items-center gap-2">
                @guest
                    {{-- Small screens: a button opens the boxes as a panel in the upper right. --}}
                    <button type="button" x-on:click="loginOpen = !loginOpen" :aria-expanded="loginOpen" aria-controls="login-form"
                            class="inline-flex items-center rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600 lg:hidden">
                        Log in
                    </button>

                    <form id="login-form" method="POST" action="{{ route('login.attempt') }}"
                          class="absolute right-3 top-full z-50 mt-2 w-[min(20rem,calc(100vw-1.5rem))] flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-xl lg:static lg:mt-0 lg:w-auto lg:flex-row lg:items-center lg:gap-2 lg:border-0 lg:bg-transparent lg:p-0 lg:shadow-none"
                          :class="loginOpen ? 'flex' : 'hidden lg:flex'" aria-label="Log in">
                        @csrf
                        <label class="block">
                            <span class="field-label lg:sr-only">Username</span>
                            <input id="login-username" type="text" name="username" value="{{ old('username') }}" placeholder="Username" required
                                   autocomplete="username" autocapitalize="none" spellcheck="false" class="field !py-1.5 lg:!w-36">
                        </label>
                        <label class="block">
                            <span class="field-label lg:sr-only">Password</span>
                            <span class="relative block">
                                <input :type="showLoginPassword ? 'text' : 'password'" type="password" name="password" placeholder="Password" required autocomplete="current-password" class="field !py-1.5 !pr-9 lg:!w-36">
                                <button type="button" x-on:click="showLoginPassword = !showLoginPassword" :aria-label="showLoginPassword ? 'Hide password' : 'Show password'" :aria-pressed="showLoginPassword"
                                    class="absolute inset-y-0 right-0 grid w-9 place-items-center rounded-r-xl text-slate-400 hover:text-slate-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-emerald-600">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><g x-show="!showLoginPassword"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></g><g x-show="showLoginPassword"><path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24M1 1l22 22"/></g></svg>
                            </button>
                            </span>
                        </label>
                        <button type="submit"
                                class="rounded-xl bg-emerald-600 px-4 py-1.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                            Log in
                        </button>
                        @if ($errors->any())
                            <p role="alert" class="text-sm font-semibold text-red-600 lg:absolute lg:right-4 lg:top-full lg:mt-1 lg:w-max lg:rounded-lg lg:bg-red-600 lg:px-3 lg:py-1.5 lg:text-xs lg:text-white lg:shadow-lg">
                                {{ $errors->first() }}
                            </p>
                        @endif
                    </form>
                @endguest

                @auth
                    <span class="mr-1 hidden text-right leading-tight sm:block">
                        <span class="block max-w-[11rem] truncate text-sm font-semibold">{{ auth()->user()->name }}</span>
                        <span class="block text-xs text-emerald-800/70">{{ auth()->user()->roleLabel() }}</span>
                    </span>

                    @can('administer')
                        <button type="button" x-on:click="openAccounts()" title="Accounts" aria-label="Accounts"
                                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
                            <span class="hidden sm:inline">Accounts</span>
                        </button>
                        <button type="button" x-on:click="openUpload()" title="Add a file" aria-label="Add a file"
                                class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-3 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600 sm:px-4">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                            <span class="hidden sm:inline">Add a file</span>
                        </button>
                    @endcan

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Log out" aria-label="Log out"
                                class="inline-flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-semibold text-emerald-900/80 transition hover:bg-emerald-200 hover:text-emerald-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                            <span class="hidden sm:inline">Log out</span>
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    {{-- Filters, at the top --}}
    <section x-show="view === 'files'" class="z-30 border-b border-slate-200 bg-white shadow-sm lg:sticky lg:top-16" aria-label="Filters">
        <div class="mx-auto max-w-9xl px-4 py-4 sm:px-6 lg:px-8">

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap gap-2" role="group" aria-label="Category">
                    <button type="button" x-on:click="setCategory('')"
                            class="rounded-full px-4 py-1.5 text-sm font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600"
                            :class="filters.category === '' ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                            :aria-pressed="filters.category === ''">
                        All files <span class="ml-1 opacity-60" x-text="summary.total_files"></span>
                    </button>
                    <template x-for="(category, key) in categories" :key="key">
                        <button type="button" x-on:click="setCategory(key)"
                                class="inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-sm font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600"
                                :class="filters.category === key ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                                :aria-pressed="filters.category === key">
                            <span class="h-2 w-2 rounded-full" :class="swatch(key)"></span>
                            <span x-text="category.label"></span>
                            <span class="opacity-60" x-text="counts[key] || 0"></span>
                        </button>
                    </template>
                </div>

                <div class="flex items-center gap-3">
                    <button type="button" x-show="filters.tag" x-on:click="filters.tag = ''; search(true)"
                            class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-1 text-sm font-semibold text-emerald-800 hover:bg-emerald-200"
                            title="Remove tag filter">
                        <span x-text="'#' + filters.tag"></span><span aria-hidden="true">&times;</span>
                    </button>
                    <button type="button" x-show="hasFilters()" x-on:click="clearFilters()"
                            class="text-sm font-semibold text-emerald-700 hover:text-emerald-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                        Clear filters
                    </button>
                </div>
            </div>

            <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-12">
                <label class="lg:col-span-2">
                    <span class="field-label">Item</span>
                    <select class="field" x-model="filters.item" x-on:change="search(true)" :disabled="!filters.category">
                        <option value="" x-text="filters.category ? 'Any item' : 'Choose a category'"></option>
                        <template x-for="item in itemsFor(filters.category)" :key="item"><option :value="item" x-text="item"></option></template>
                    </select>
                </label>

                <label class="lg:col-span-2">
                    <span class="field-label">Period</span>
                    <select class="field" x-model="filters.period_type" x-on:change="setPeriodType()">
                        <option value="">Any time</option>
                        <template x-for="(period, key) in periods" :key="key"><option :value="key" x-text="period.label"></option></template>
                    </select>
                </label>

                <label class="lg:col-span-2">
                    <span class="field-label" x-text="filters.period_type ? periodNoun(filters.period_type) : 'Value'"></span>
                    <select class="field" x-model="filters.period_value" x-on:change="search(true)" :disabled="!filters.period_type">
                        <option value="" x-text="filters.period_type ? 'Every ' + periodNoun(filters.period_type).toLowerCase() : 'Pick a period first'"></option>
                        <template x-for="value in valuesFor(filters.period_type)" :key="value.value"><option :value="value.value" x-text="value.label"></option></template>
                    </select>
                </label>

                <label class="lg:col-span-3">
                    <span class="field-label">Region</span>
                    <select class="field" x-model="filters.region" x-on:change="search(true)" :disabled="!regionApplies(filters.category)">
                        <option value="" x-text="regionApplies(filters.category) ? 'All Regions' : 'Productions only'"></option>
                        <template x-for="region in regions" :key="region"><option :value="region" x-text="region"></option></template>
                    </select>
                </label>

                <label class="sm:col-span-2 lg:col-span-3">
                    <span class="field-label">Search</span>
                    <span class="relative block">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                        <input type="search" class="field pl-9" placeholder="Title, file name or tag" x-model="filters.q" x-on:input.debounce.300ms="search(true)">
                    </span>
                </label>
            </div>
        </div>
    </section>

    {{-- Results + chart --}}
    <main x-show="view === 'files'" class="mx-auto max-w-9xl px-4 pb-24 pt-6 sm:px-6 lg:grid lg:grid-cols-[minmax(0,1fr)_22rem] lg:gap-8 lg:px-8">

        <div aria-live="polite">
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-baseline gap-3">
                    <h1 class="text-lg font-bold tracking-tight" x-text="showDeleted ? 'Deleted files' : 'Files'"></h1>
                    <p class="text-sm text-slate-500" x-text="loading && !files.length ? 'Searching…' : total + (total === 1 ? ' file' : ' files')"></p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" x-show="auth.isAdministrator" x-on:click="toggleDeleted()"
                            class="inline-flex items-center gap-2 rounded-xl px-3 py-1.5 text-sm font-semibold shadow-sm transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600"
                            :class="showDeleted ? 'border border-red-600 bg-red-600 text-white hover:bg-red-700' : 'border border-red-200 bg-red-50 text-red-700 hover:bg-red-100'">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4h6v3"/></svg>
                        <span x-text="showDeleted ? 'Back to files' : 'Deleted files' + (summary.trashed_files ? ' (' + summary.trashed_files + ')' : '')"></span>
                    </button>
                    <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                        <span class="font-semibold">Sort by</span>
                        <select class="field !w-auto !py-1.5" x-model="sort" x-on:change="search(true)" aria-label="Sort files">
                            <option value="date_desc">Date: newest first</option>
                            <option value="date_asc">Date: oldest first</option>
                            <option value="name_asc">Name: A to Z</option>
                            <option value="name_desc">Name: Z to A</option>
                        </select>
                    </label>
                </div>
            </div>

            {{-- Guests can look at files but not download them --}}
            <div x-show="!auth.canDownload && files.length" class="mb-3 flex flex-wrap items-center gap-x-3 gap-y-1 rounded-xl border border-sky-200 bg-sky-50 px-4 py-2.5 text-sm text-sky-900">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v5h1"/></svg>
                <p>You are browsing as a guest. You can see the list of files, but you need to log in to open or download them.</p>
                <button type="button" x-on:click="goToLogin()" class="font-semibold underline hover:text-sky-700">Log in</button>
            </div>

            {{-- Selection bar (clients and administrators) --}}
            <div x-show="auth.canDownload && !showDeleted && files.length" class="mb-3 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm">
                <label class="inline-flex cursor-pointer items-center gap-2.5 font-semibold text-slate-700">
                    <input type="checkbox" class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-600"
                           :checked="allShownSelected()" x-on:change="toggleAllShown($event.target.checked)">
                    Select all shown
                </label>
                <div class="flex items-center gap-3">
                    <span class="text-slate-500" x-show="selectedIds.length" x-text="selectedIds.length + (selectedIds.length === 1 ? ' file selected' : ' files selected')"></span>
                    <button type="button" x-show="selectedIds.length" x-on:click="selectedIds = []" class="font-semibold text-slate-600 hover:text-slate-900">Clear</button>
                    <button type="button" x-on:click="downloadSelected()" :disabled="!selectedIds.length"
                            class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-3.5 py-2 font-semibold text-white shadow-sm transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-40">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2"/></svg>
                        Download selected (.zip)
                    </button>
                </div>
            </div>

            <form x-ref="selectedForm" method="POST" :action="urls.downloadSelected" class="hidden">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <input type="hidden" name="sort" :value="sort">
                <template x-for="id in selectedIds" :key="id"><input type="hidden" name="ids[]" :value="id"></template>
            </form>

            <ul class="space-y-3">
                <template x-for="file in files" :key="file.id">
                    <li class="group flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-emerald-300 hover:shadow-md sm:flex-row sm:items-center">
                        <input type="checkbox" class="h-4 w-4 shrink-0 rounded border-slate-300 text-emerald-600 focus:ring-emerald-600"
                               x-show="auth.canDownload && !showDeleted" :value="file.id" x-model.number="selectedIds" :aria-label="'Select ' + file.title">
                        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl text-[11px] font-extrabold uppercase ring-1 ring-inset"
                              :class="badge(file.extension)" x-text="file.extension"></span>

                        <div class="min-w-0 flex-1">
                            <h2 class="truncate text-base font-semibold" x-text="file.title"></h2>
                            <p class="mt-0.5 line-clamp-2 text-sm text-slate-500" x-show="file.description" x-text="file.description"></p>
                            <div class="mt-2 flex flex-wrap gap-1.5 text-xs font-medium">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-slate-700">
                                    <span class="h-1.5 w-1.5 rounded-full" :class="swatch(file.category)"></span>
                                    <span x-text="file.category_label + ' · ' + file.item"></span>
                                </span>
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-slate-700" x-text="file.period"></span>
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-slate-700" x-show="file.region" x-text="file.region"></span>
                            </div>
                            <div class="mt-2 flex flex-wrap gap-1" x-show="file.tags.length">
                                <template x-for="tag in file.tags" :key="tag">
                                    <button type="button" x-on:click="filterTag(tag)" title="Show files with this tag"
                                            class="rounded-md bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-800 hover:bg-emerald-100">
                                        <span x-text="'#' + tag"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-4 sm:flex-col sm:items-end sm:gap-2">
                            <span class="text-xs text-slate-500" x-text="file.size + ' · ' + (showDeleted ? 'Deleted ' + file.deleted : file.added)"></span>
                            <div class="flex items-center gap-1.5">
                                <button type="button" x-show="!showDeleted && (canPreview(file) || !auth.canDownload)" x-on:click="openFile(file)"
                                        :disabled="!auth.canDownload" :title="auth.canDownload ? 'View this file' : 'Log in to open files'"
                                        :class="auth.canDownload ? 'hover:bg-slate-100' : 'cursor-not-allowed opacity-40'"
                                        class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-sm font-semibold text-slate-700 transition">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 01-1 1H5a1 1 0 01-1-1V7a1 1 0 011-1h5"/></svg>
                                    Open
                                </button>
                                <span x-show="!showDeleted && auth.canDownload && !canPreview(file)" class="px-2.5 py-1.5 text-xs font-medium text-slate-400"
                                      title="The browser cannot display this type of file. Download it instead.">No preview</span>
                                <a :href="file.download_url" x-show="auth.canDownload && !showDeleted"
                                   class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 px-2.5 py-1.5 text-sm font-semibold text-emerald-800 transition hover:bg-emerald-100">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2"/></svg>
                                    Download
                                </a>
                                <button type="button" x-show="auth.isAdministrator && !showDeleted" x-on:click="openEdit(file)" title="Edit file information" aria-label="Edit file information"
                                        class="rounded-lg p-1.5 text-slate-400 transition hover:bg-emerald-50 hover:text-emerald-700">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                                </button>
                                <button type="button" x-show="showDeleted" x-on:click="restore(file)"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-800 px-3 py-1.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 109-9 9.75 9.75 0 00-6.74 2.74L3 8M3 3v5h5"/></svg>
                                    Restore
                                </button>
                                <button type="button" x-show="auth.isAdministrator && !showDeleted" x-on:click="remove(file)" title="Delete" aria-label="Delete file"
                                        class="rounded-lg p-1.5 text-slate-400 transition hover:bg-red-50 hover:text-red-600">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4h6v3"/></svg>
                                </button>
                            </div>
                        </div>
                    </li>
                </template>

                {{-- Loading skeleton --}}
                <template x-if="loading && !files.length">
                    <li class="space-y-3" aria-hidden="true">
                        <div class="h-24 animate-pulse rounded-2xl bg-slate-200/70"></div>
                        <div class="h-24 animate-pulse rounded-2xl bg-slate-200/70"></div>
                        <div class="h-24 animate-pulse rounded-2xl bg-slate-200/70"></div>
                    </li>
                </template>

                {{-- Empty state --}}
                <li x-show="!loading && !files.length" class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
                    <span class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-slate-100 text-slate-400">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8l-5-5zM14 3v5h5"/></svg>
                    </span>
                    <p class="mt-4 text-lg font-bold" x-text="showDeleted ? 'No deleted files' : 'No files match these filters'"></p>
                    <p class="mt-1 text-sm text-slate-500"
                       x-text="showDeleted ? 'Files that an administrator deletes show up here and can be restored.' : (auth.isAdministrator ? 'Loosen a filter above, or add the first file for this combination.' : 'Loosen a filter above to see more files.')"></p>
                    <button type="button" x-show="auth.isAdministrator && !showDeleted" x-on:click="openUpload()" class="mt-5 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Add a file</button>
                </li>
            </ul>

            <div class="mt-6 text-center" x-show="page < lastPage">
                <button type="button" x-on:click="search(false)" :disabled="loading"
                        class="rounded-xl border border-slate-300 bg-white px-5 py-2 text-sm font-semibold shadow-sm transition hover:border-emerald-400 hover:text-emerald-700 disabled:opacity-50">
                    Show more files
                </button>
            </div>
        </div>

        {{-- Right side: files per category --}}
        <aside class="mt-8 lg:sticky lg:top-72 lg:mt-0 lg:self-start" aria-labelledby="stats-title">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 id="stats-title" class="text-base font-bold tracking-tight">Files by category</h2>
                        <p class="text-sm text-slate-500" x-text="summary.total_files + (summary.total_files === 1 ? ' file' : ' files') + ' · ' + summary.total_size"></p>
                    </div>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-50 text-emerald-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19V9m5 10V5m5 14v-7m5 7V8"/></svg>
                    </span>
                </div>

                {{-- Chart --}}
                <ul class="mt-5 space-y-3" aria-label="Chart of files per category">
                    <template x-for="stat in summary.stats" :key="stat.key">
                        <li>
                            <button type="button" class="block w-full rounded-lg text-left focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600"
                                    x-on:click="filters.category === stat.key ? setCategory('') : setCategory(stat.key)"
                                    :aria-label="'Show ' + stat.label + ' files: ' + stat.files">
                                <span class="flex justify-between text-sm font-semibold">
                                    <span x-text="stat.label"></span>
                                    <span class="tabular-nums" x-text="stat.files"></span>
                                </span>
                                <span class="mt-1.5 block h-2.5 overflow-hidden rounded-full bg-slate-100">
                                    <span class="block h-2.5 rounded-full transition-[width] duration-500" :class="swatch(stat.key)" :style="'width:' + barWidth(stat) + '%'"></span>
                                </span>
                            </button>
                        </li>
                    </template>
                </ul>

                {{-- Table --}}
                <table class="mt-6 w-full text-left text-sm">
                    <caption class="sr-only">Number of files and total size per category</caption>
                    <thead>
                        <tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500">
                            <th scope="col" class="py-2 font-semibold">Category</th>
                            <th scope="col" class="py-2 text-right font-semibold">Files</th>
                            <th scope="col" class="py-2 text-right font-semibold">Size</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="stat in summary.stats" :key="stat.key">
                            <tr :class="filters.category === stat.key ? 'bg-emerald-50/70' : ''">
                                <th scope="row" class="py-2 pl-1 font-semibold">
                                    <span class="mr-2 inline-block h-2 w-2 rounded-full" :class="swatch(stat.key)"></span><span x-text="stat.label"></span>
                                </th>
                                <td class="py-2 text-right tabular-nums" x-text="stat.files"></td>
                                <td class="py-2 pr-1 text-right tabular-nums text-slate-600" x-text="stat.size"></td>
                            </tr>
                        </template>
                    </tbody>
                    <tfoot>
                        <tr class="border-t-2 border-slate-200 font-bold">
                            <th scope="row" class="py-2 pl-1">Total</th>
                            <td class="py-2 text-right tabular-nums" x-text="summary.total_files"></td>
                            <td class="py-2 pr-1 text-right tabular-nums" x-text="summary.total_size"></td>
                        </tr>
                    </tfoot>
                </table>

                <div class="mt-6" x-show="summary.tags.length">
                    <h3 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Popular tags</h3>
                    <div class="mt-2 flex flex-wrap gap-1.5">
                        <template x-for="item in summary.tags" :key="item.tag">
                            <button type="button" x-on:click="filterTag(item.tag)"
                                    class="rounded-full px-2.5 py-1 text-xs font-semibold transition"
                                    :class="filters.tag === item.tag ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100'">
                                <span x-text="'#' + item.tag"></span> <span class="opacity-60" x-text="item.count"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        </aside>
    </main>

    {{-- Directories: every category and item as a folder tree; clicking one opens its files in Data Files --}}
    <section x-show="view === 'directories'" class="mx-auto max-w-9xl px-4 pb-24 pt-8 sm:px-6 lg:px-8" aria-labelledby="data-tables-title">
        {{-- Available Data Tables on Rice Statistics (from the uploaded Excel file). Everyone can read it; only administrators can edit. --}}
        <div>
            <div class="mb-3 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h1 id="data-tables-title" class="text-lg font-bold tracking-tight">AVAILABLE DATA TABLES ON RICE STATISTICS</h1>
                    <p class="text-sm text-slate-500">
                        <span x-text="dataTablesLoading && !dataTableRows.length ? 'Loading…' : shownDataTableRows().length + (shownDataTableRows().length === 1 ? ' data table' : ' data tables')"></span>
                        <span x-show="auth.isAdministrator"> &middot; Click any cell to edit it. Enter or clicking away saves, Esc cancels.</span>
                        <span x-show="!auth.isAdministrator"> &middot; View only. Only an administrator can edit this table.</span>
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="relative block">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                        <input type="search" class="field !w-64 !py-1.5 pl-9" placeholder="Search the table" aria-label="Search the data tables" x-model="dataTableSearch">
                    </span>
                    <button type="button" x-show="auth.isAdministrator" x-on:click="addDataTableRow()"
                            class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-3.5 py-1.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                        Add a row
                    </button>
                </div>
            </div>

            <div class="max-h-[82vh] overflow-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="min-w-full border-separate border-spacing-0 text-left text-sm">
                    <thead>
                        <tr>
                            <template x-for="column in dataTableColumns" :key="'head-' + column.key">
                                <th scope="col" class="sticky top-0 z-10 whitespace-nowrap border-b border-emerald-100 bg-emerald-50 px-3 py-2.5 text-xs font-bold uppercase tracking-wide text-emerald-900"
                                    :class="column.width" x-text="column.label"></th>
                            </template>
                            <th scope="col" x-show="auth.isAdministrator" class="sticky top-0 z-10 w-12 border-b border-emerald-100 bg-emerald-50 px-3 py-2.5"><span class="sr-only">Delete</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="row in shownDataTableRows()" :key="row.id">
                            <tr :id="'data-table-row-' + row.id" class="odd:bg-white even:bg-slate-50/60">
                                <template x-for="column in dataTableColumns" :key="row.id + '-' + column.key">
                                    <td class="border-b border-slate-100 px-3 py-2 align-top" :class="[column.width, auth.isAdministrator ? 'cursor-text hover:bg-emerald-50' : '']"
                                        :tabindex="auth.isAdministrator ? 0 : null"
                                        x-on:click="startEditingCell(row, column, $event)"
                                        x-on:keydown.enter.self="startEditingCell(row, column, $event)">

                                        {{-- Editing this cell --}}
                                        <template x-if="isEditingCell(row, column)">
                                            <div>
                                                <template x-if="editorKind(column) === 'textarea'">
                                                    <textarea rows="3" class="field !py-1.5" x-model="cellDraft" aria-label="Edit cell"
                                                              x-init="$nextTick(() => { $el.focus(); $el.select(); })"
                                                              x-on:keydown.enter="if (!$event.shiftKey) { $event.preventDefault(); saveCell(); }"
                                                              x-on:keydown.escape.prevent="cancelEditingCell()"
                                                              x-on:blur="saveCell()"></textarea>
                                                </template>
                                                <template x-if="editorKind(column) !== 'textarea'">
                                                    <input :type="editorKind(column)" class="field !py-1.5" x-model="cellDraft" aria-label="Edit cell"
                                                           x-init="$nextTick(() => { $el.focus(); if ($el.type === 'text') $el.select(); })"
                                                           x-on:keydown.enter.prevent="saveCell()"
                                                           x-on:keydown.escape.prevent="cancelEditingCell()"
                                                           x-on:blur="saveCell()">
                                                </template>
                                            </div>
                                        </template>

                                        {{-- Showing this cell --}}
                                        <template x-if="!isEditingCell(row, column)">
                                            <div class="whitespace-pre-line break-words text-slate-700">
                                                <template x-if="column.key === 'url'">
                                                    <div class="space-y-0.5">
                                                        <template x-for="(link, index) in linksOf(row.url)" :key="index">
                                                            <div class="max-w-xs truncate">
                                                                <a x-show="link.href" :href="link.href" target="_blank" rel="noopener noreferrer" class="font-medium text-emerald-700 underline hover:text-emerald-900" :title="link.text" x-text="link.text"></a>
                                                                <span x-show="!link.href" x-text="link.text"></span>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </template>
                                                <template x-if="column.key !== 'url'">
                                                    <span :class="column.key === 'title' ? 'font-semibold text-slate-900' : ''" x-text="cellText(row, column)"></span>
                                                </template>
                                                <span x-show="auth.isAdministrator && !cellText(row, column) && column.key !== 'url'" class="text-slate-300">&mdash;</span>
                                                <span x-show="auth.isAdministrator && column.key === 'url' && !linksOf(row.url).length" class="text-slate-300">&mdash;</span>
                                            </div>
                                        </template>
                                    </td>
                                </template>
                                <td x-show="auth.isAdministrator" class="border-b border-slate-100 px-2 py-2 align-top">
                                    <button type="button" x-on:click="removeDataTableRow(row)" title="Delete row" aria-label="Delete row"
                                            class="grid h-8 w-8 place-items-center rounded-lg text-slate-400 transition hover:bg-red-50 hover:text-red-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-red-600">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4h6v3"/></svg>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
                <p x-show="dataTablesLoaded && !shownDataTableRows().length" class="px-4 py-10 text-center text-sm text-slate-500">No data tables match your search.</p>
                <p x-show="dataTablesError" class="px-4 py-10 text-center text-sm font-semibold text-red-600" x-text="dataTablesError"></p>
            </div>
        </div>
    </section>

    {{-- About --}}
    <section x-show="view === 'about'" class="mx-auto max-w-6xl px-4 pb-24 pt-8 sm:px-6 lg:px-8" aria-labelledby="about-title">
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col items-center gap-5 border-b border-slate-100 bg-gradient-to-br from-emerald-50 via-white to-amber-50 px-6 py-10 text-center sm:px-10">
                <img src="{{ asset('images/logo-full.png') }}" alt="Stat Series" class="h-auto w-64 max-w-full sm:w-80">
                <div>
                    <h1 id="about-title" class="text-2xl font-extrabold tracking-tight sm:text-3xl">About Stat Series</h1>
                    <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
                        The Stat Series Data Repository is the Philippine Rice Research Institute’s index of agricultural statistics files:
                        prices, production, imports, exports and related data, organized so each file can be found by category, item, period and region.
                    </p>
                </div>
                <button type="button" x-on:click="go('files')"
                        class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                    Browse the data files
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </button>
            </div>

            <div class="space-y-10 px-6 py-8 sm:px-10">
                <div>
                    <h2 class="text-base font-bold tracking-tight">What you will find</h2>
                    <p class="mt-1 text-sm text-slate-500">Choose a category to jump straight to its files.</p>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <template x-for="(category, key) in categories" :key="'about-' + key">
                            <button type="button" x-on:click="go('files'); setCategory(key)"
                                    class="group rounded-2xl border border-slate-200 bg-white p-4 text-left transition hover:border-emerald-300 hover:bg-emerald-50/40 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                                <span class="flex items-center justify-between gap-3">
                                    <span class="flex items-center gap-2">
                                        <span class="h-2.5 w-2.5 rounded-full" :class="swatch(key)"></span>
                                        <span class="text-sm font-bold" x-text="category.label"></span>
                                    </span>
                                    <span class="text-xs font-semibold text-slate-400 group-hover:text-emerald-700" x-text="(counts[key] || 0) + ((counts[key] || 0) === 1 ? ' file' : ' files')"></span>
                                </span>
                                <span class="mt-2 block text-xs leading-relaxed text-slate-500" x-text="category.items.join(' · ')"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <div>
                    <h2 class="text-base font-bold tracking-tight">Finding a file</h2>
                    <ol class="mt-4 grid gap-3 sm:grid-cols-3">
                        <li class="rounded-2xl bg-slate-50 p-4">
                            <span class="grid h-7 w-7 place-items-center rounded-full bg-emerald-600 text-xs font-bold text-white">1</span>
                            <p class="mt-3 text-sm font-semibold">Pick a category and item</p>
                            <p class="mt-1 text-xs leading-relaxed text-slate-500">Start with Prices, Productions, Imports, Exports or Others, then narrow to an item.</p>
                        </li>
                        <li class="rounded-2xl bg-slate-50 p-4">
                            <span class="grid h-7 w-7 place-items-center rounded-full bg-emerald-600 text-xs font-bold text-white">2</span>
                            <p class="mt-3 text-sm font-semibold">Narrow by period</p>
                            <p class="mt-1 text-xs leading-relaxed text-slate-500">Weekly, monthly, semester or yearly, and by region where the data is reported per region.</p>
                        </li>
                        <li class="rounded-2xl bg-slate-50 p-4">
                            <span class="grid h-7 w-7 place-items-center rounded-full bg-emerald-600 text-xs font-bold text-white">3</span>
                            <p class="mt-3 text-sm font-semibold">Search by keyword or tag</p>
                            <p class="mt-1 text-xs leading-relaxed text-slate-500">Type a word from the title or description, or pick a tag, to find files across categories.</p>
                        </li>
                    </ol>
                </div>

                <div>
                    <h2 class="text-base font-bold tracking-tight">Who can do what</h2>
                    <dl class="mt-4 divide-y divide-slate-100 rounded-2xl border border-slate-200 text-sm">
                        <div class="grid gap-1 p-4 sm:grid-cols-[9rem_1fr] sm:gap-4">
                            <dt class="font-semibold">Guests</dt>
                            <dd class="text-slate-600">Browse and search the list of files. Spreadsheets cannot be opened or downloaded without logging in.</dd>
                        </div>
                        <div class="grid gap-1 p-4 sm:grid-cols-[9rem_1fr] sm:gap-4">
                            <dt class="font-semibold">Clients</dt>
                            <dd class="text-slate-600">Everything guests can do, plus opening and downloading files, one at a time or as a ZIP.</dd>
                        </div>
                        <div class="grid gap-1 p-4 sm:grid-cols-[9rem_1fr] sm:gap-4">
                            <dt class="font-semibold">Administrators</dt>
                            <dd class="text-slate-600">Everything clients can do, plus adding, editing, deleting and restoring files, and managing accounts.</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    </div>{{-- /content next to the side bar --}}

    {{-- Upload dialog --}}
    <div x-show="uploading" x-transition.opacity class="fixed inset-0 z-50 grid place-items-center bg-slate-900/50 p-4 backdrop-blur-sm"
         x-on:keydown.escape.window="uploading = false" role="dialog" aria-modal="true" aria-labelledby="upload-title">
        <form class="max-h-[92vh] w-full max-w-xl overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl" x-on:submit.prevent="save()" novalidate>
            <div class="mb-5 flex items-start justify-between">
                <div>
                    <h2 id="upload-title" class="text-xl font-bold tracking-tight" x-text="editingId ? 'Edit file information' : 'Add a file to the index'"></h2>
                    <p class="text-sm text-slate-500" x-text="editingId ? 'Change the name, tags and index details. The stored file itself stays the same.' : 'Tag it so it can be found by category, item, period and region.'"></p>
                </div>
                <button type="button" x-on:click="uploading = false" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Close">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>

            <div class="space-y-4">
                {{-- Drop zone (only when adding a file) --}}
                <div x-show="!editingId">
                    <label class="flex cursor-pointer flex-col items-center gap-2 rounded-2xl border-2 border-dashed px-4 py-6 text-center transition"
                           :class="[dragging ? 'border-emerald-500 bg-emerald-50' : 'border-slate-300 bg-slate-50 hover:border-emerald-400', errors.file ? 'border-red-400 bg-red-50' : '']"
                           x-on:dragover.prevent="dragging = true" x-on:dragleave.prevent="dragging = false" x-on:drop.prevent="drop($event)">
                        <svg class="h-8 w-8 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V4m0 0L8 8m4-4l4 4M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2"/></svg>
                        <span class="text-sm font-semibold" x-text="chosen ? chosen.name : 'Drop a file here, or click to browse'"></span>
                        <span class="text-xs text-slate-500" x-text="chosen ? sizeText(chosen.size) : 'PDF, CSV, XLS, XLSX, ZIP and other documents · up to ' + maxMb + ' MB'"></span>
                        <input type="file" class="sr-only" x-ref="file" x-on:change="pick()" :accept="extensions.map(extension => '.' + extension).join(',')">
                    </label>
                    <p class="mt-1.5 text-sm font-medium text-red-600" x-show="errors.file" x-text="errors.file"></p>
                    <p class="mt-1.5 text-xs text-amber-700" x-show="maxMb < appMaxMb">
                        Your PHP settings limit uploads to <span x-text="maxMb"></span> MB (the app allows <span x-text="appMaxMb"></span> MB).
                        Raise <code>upload_max_filesize</code> and <code>post_max_size</code> in php.ini, then restart the server.
                    </p>
                </div>

                <label class="block">
                    <span class="field-label">Title</span>
                    <input class="field" x-model="draft.title" placeholder="e.g. Palay farmgate prices, Week 12" required>
                    <span class="mt-1 block text-sm text-red-600" x-text="errors.title"></span>
                </label>

                <label class="block" x-show="editingId">
                    <span class="field-label">File name (used when the file is downloaded)</span>
                    <span class="flex items-center gap-2">
                        <input class="field" x-model="draft.file_name" maxlength="150">
                        <span class="shrink-0 rounded-lg bg-slate-100 px-2.5 py-2 text-sm font-semibold text-slate-600" x-text="'.' + editingExtension"></span>
                    </span>
                    <span class="mt-1 block text-sm text-red-600" x-text="errors.file_name"></span>
                </label>

                <label class="block">
                    <span class="field-label">Description (optional)</span>
                    <textarea class="field" rows="2" x-model="draft.description"></textarea>
                </label>

                <div>
                    <span class="field-label">Tags (keywords)</span>
                    <div class="field flex flex-wrap items-center gap-1.5 !py-1.5 focus-within:border-emerald-600 focus-within:bg-white focus-within:ring-4 focus-within:ring-emerald-600/15" x-on:click="$refs.tagInput.focus()">
                        <template x-for="(tag, index) in draft.tags" :key="tag">
                            <span class="inline-flex items-center gap-1 rounded-md bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-800">
                                <span x-text="'#' + tag"></span>
                                <button type="button" x-on:click.stop="removeTag(index)" class="text-emerald-700 hover:text-red-600" :aria-label="'Remove tag ' + tag">&times;</button>
                            </span>
                        </template>
                        <input x-ref="tagInput" list="tag-suggestions" x-model="tagDraft" maxlength="30"
                               class="min-w-[9rem] flex-1 border-0 bg-transparent p-0 text-sm outline-none"
                               :placeholder="draft.tags.length ? '' : 'Type a tag, press Enter'"
                               x-on:keydown.enter.prevent="addTag()" x-on:keydown.comma.prevent="addTag()"
                               x-on:keydown.backspace="if (!tagDraft) draft.tags.pop()" x-on:blur="addTag()">
                    </div>
                    <datalist id="tag-suggestions">
                        <template x-for="item in summary.tags" :key="item.tag"><option :value="item.tag"></option></template>
                    </datalist>
                    <p class="mt-1 text-xs text-slate-500">Up to 10. Tags are searchable from the Search box or by clicking them.</p>
                    <p class="mt-1 text-sm text-red-600" x-show="errors.tags" x-text="errors.tags"></p>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <label class="block">
                        <span class="field-label">Category</span>
                        <select class="field" x-model="draft.category" x-on:change="draft.item = ''; draft.region = ''">
                            <option value="">Choose…</option>
                            <template x-for="(category, key) in categories" :key="key"><option :value="key" x-text="category.label"></option></template>
                        </select>
                        <span class="mt-1 block text-sm text-red-600" x-text="errors.category"></span>
                    </label>
                    <label class="block">
                        <span class="field-label">Item</span>
                        <select class="field" x-model="draft.item" :disabled="!draft.category">
                            <option value="">Choose…</option>
                            <template x-for="item in itemsFor(draft.category)" :key="item"><option :value="item" x-text="item"></option></template>
                        </select>
                        <span class="mt-1 block text-sm text-red-600" x-text="errors.item"></span>
                    </label>
                    <label class="block">
                        <span class="field-label">Period</span>
                        <select class="field" x-model="draft.period_type" x-on:change="draft.period_value = ''">
                            <option value="">Choose…</option>
                            <template x-for="(period, key) in periods" :key="key"><option :value="key" x-text="period.label"></option></template>
                        </select>
                        <span class="mt-1 block text-sm text-red-600" x-text="errors.period_type"></span>
                    </label>
                    <label class="block">
                        <span class="field-label" x-text="draft.period_type ? periodNoun(draft.period_type) : 'Value'"></span>
                        <select class="field" x-model="draft.period_value" :disabled="!draft.period_type">
                            <option value="">Choose…</option>
                            <template x-for="value in valuesFor(draft.period_type)" :key="value.value"><option :value="value.value" x-text="value.label"></option></template>
                        </select>
                        <span class="mt-1 block text-sm text-red-600" x-text="errors.period_value"></span>
                    </label>
                </div>

                <label class="block" x-show="regionApplies(draft.category)">
                    <span class="field-label">Region</span>
                    <select class="field" x-model="draft.region">
                        <option value="">Choose…</option>
                        <option :value="allRegions" x-text="allRegions"></option>
                        <template x-for="region in regions" :key="region"><option :value="region" x-text="region"></option></template>
                    </select>
                    <span class="mt-1 block text-sm text-red-600" x-text="errors.region"></span>
                </label>

                <p class="rounded-xl bg-red-50 px-3 py-2 text-sm font-medium text-red-700" x-show="errors.general" x-text="errors.general"></p>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" x-on:click="uploading = false" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">Cancel</button>
                <button type="submit" :disabled="saving" class="rounded-xl bg-emerald-600 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 disabled:opacity-50">
                    <span x-text="saving ? (editingId ? 'Saving…' : 'Uploading…') : (editingId ? 'Save changes' : 'Add file')"></span>
                </button>
            </div>
        </form>
    </div>

    {{-- Accounts dialog (administrators) --}}
    @can('administer')
    <div x-show="accountsOpen" x-transition.opacity class="fixed inset-0 z-50 grid place-items-center bg-slate-900/50 p-4 backdrop-blur-sm"
         x-on:keydown.escape.window="accountsOpen = false" role="dialog" aria-modal="true" aria-labelledby="accounts-title">
        <div class="flex max-h-[92vh] w-full max-w-2xl flex-col rounded-3xl bg-white shadow-2xl">
            <div class="flex items-start justify-between p-6 pb-3">
                <div>
                    <h2 id="accounts-title" class="text-xl font-bold tracking-tight">Accounts</h2>
                    <p class="text-sm text-slate-500">Administrators manage files and accounts. Clients can download files.</p>
                </div>
                <button type="button" x-on:click="accountsOpen = false" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Close">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 px-6">
                <div class="inline-flex rounded-xl bg-slate-100 p-1 text-sm font-semibold" role="tablist">
                    <button type="button" role="tab" :aria-selected="accountsTab === 'active'" x-on:click="setAccountsTab('active')"
                            class="rounded-lg px-3 py-1.5 transition" :class="accountsTab === 'active' ? 'bg-emerald-600 text-white shadow-sm' : 'text-emerald-700 hover:bg-emerald-50'">
                        Active <span class="opacity-60" x-text="accountCounts.active"></span>
                    </button>
                    <button type="button" role="tab" :aria-selected="accountsTab === 'deleted'" x-on:click="setAccountsTab('deleted')"
                            class="rounded-lg px-3 py-1.5 transition" :class="accountsTab === 'deleted' ? 'bg-red-600 text-white shadow-sm' : 'text-red-600 hover:bg-red-50'">
                        Deleted <span class="opacity-60" x-text="accountCounts.deleted"></span>
                    </button>
                </div>
                <button type="button" x-show="accountsTab === 'active'" x-on:click="newAccount()"
                        class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-3.5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    New account
                </button>
            </div>

            <form x-show="accountForm.open" x-on:submit.prevent="saveAccount()" class="mx-6 mt-4 rounded-2xl border border-emerald-200 bg-emerald-50/50 p-4" novalidate>
                <h3 class="text-sm font-bold" x-text="accountForm.id === null ? 'New account' : 'Edit account'"></h3>
                <div class="mt-3 grid gap-3 sm:grid-cols-2">
                    <label class="block">
                        <span class="field-label">Full name</span>
                        <input class="field" x-model="accountForm.name" autocomplete="off" required>
                        <span class="mt-1 block text-sm text-red-600" x-text="accountErrors.name"></span>
                    </label>
                    <label class="block">
                        <span class="field-label">Username</span>
                        <input class="field" x-model="accountForm.username" autocomplete="off" autocapitalize="none" spellcheck="false" required>
                        <span class="mt-1 block text-sm text-red-600" x-text="accountErrors.username"></span>
                    </label>
                    <label class="block">
                        <span class="field-label" x-text="accountForm.id === null ? 'Password' : 'New password (optional)'"></span>
                        <span class="relative block">
                            <input :type="showAccountPassword ? 'text' : 'password'" type="password" class="field !pr-9" x-model="accountForm.password" autocomplete="new-password"
                                   :placeholder="accountForm.id === null ? 'At least 8 characters' : 'Leave blank to keep the current one'">
                            <button type="button" x-on:click="showAccountPassword = !showAccountPassword" :aria-label="showAccountPassword ? 'Hide password' : 'Show password'" :aria-pressed="showAccountPassword"
                                    class="absolute inset-y-0 right-0 grid w-9 place-items-center rounded-r-xl text-slate-400 hover:text-slate-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-emerald-600">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><g x-show="!showAccountPassword"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></g><g x-show="showAccountPassword"><path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24M1 1l22 22"/></g></svg>
                            </button>
                        </span>
                        <span class="mt-1 block text-sm text-red-600" x-text="accountErrors.password"></span>
                    </label>
                    <label class="block">
                        <span class="field-label">Account type</span>
                        <select class="field" x-model="accountForm.role">
                            <option value="client">Client (can download files)</option>
                            <option value="administrator">Administrator (full access)</option>
                        </select>
                        <span class="mt-1 block text-sm text-red-600" x-text="accountErrors.role"></span>
                    </label>
                </div>
                <p class="mt-1 text-xs text-slate-500">Usernames use lower-case letters, numbers, dots, dashes or underscores (3 to 30 characters).</p>
                <p class="mt-2 rounded-xl bg-red-50 px-3 py-2 text-sm font-medium text-red-700" x-show="accountErrors.general" x-text="accountErrors.general"></p>
                <div class="mt-4 flex justify-end gap-2">
                    <button type="button" x-on:click="accountForm = blankAccountForm()" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-white">Cancel</button>
                    <button type="submit" :disabled="savingAccount" class="rounded-xl bg-emerald-600 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 disabled:opacity-50"
                            x-text="savingAccount ? 'Saving…' : (accountForm.id === null ? 'Create account' : 'Save changes')"></button>
                </div>
            </form>

            <ul class="mt-4 min-h-[8rem] flex-1 space-y-2 overflow-y-auto px-6 pb-6">
                <template x-for="account in accounts" :key="account.id">
                    <li class="flex items-center gap-3 rounded-xl border border-slate-200 p-3">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-slate-100 text-sm font-bold uppercase text-slate-600" x-text="account.name.charAt(0)"></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold" x-text="account.name + (account.is_self ? ' (you)' : '')"></p>
                            <p class="truncate text-xs text-slate-500" x-text="'@' + account.username + (account.deleted ? ' · deleted ' + account.deleted : '')"></p>
                        </div>
                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold" :class="account.role === 'administrator' ? 'bg-violet-50 text-violet-700' : 'bg-sky-50 text-sky-700'" x-text="account.role_label"></span>
                        <div class="flex items-center gap-1">
                            <button type="button" x-show="accountsTab === 'active'" x-on:click="editAccount(account)" title="Edit account" aria-label="Edit account"
                                    class="rounded-lg p-1.5 text-slate-400 transition hover:bg-emerald-50 hover:text-emerald-700">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                            </button>
                            <button type="button" x-show="accountsTab === 'active' && !account.is_self" x-on:click="deleteAccount(account)" title="Delete account" aria-label="Delete account"
                                    class="rounded-lg p-1.5 text-slate-400 transition hover:bg-red-50 hover:text-red-600">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4h6v3"/></svg>
                            </button>
                            <button type="button" x-show="accountsTab === 'deleted'" x-on:click="restoreAccount(account)"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3 py-1.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 109-9 9.75 9.75 0 00-6.74 2.74L3 8M3 3v5h5"/></svg>
                                Restore
                            </button>
                        </div>
                    </li>
                </template>
                <li x-show="!accountsLoading && !accounts.length" class="rounded-xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500"
                    x-text="accountsTab === 'deleted' ? 'No deleted accounts.' : 'No accounts yet.'"></li>
            </ul>
        </div>
    </div>
    @endcan

    {{-- File viewer: shows spreadsheets as a table, so guests can read them without downloading --}}
    <div x-show="viewer.open" x-transition.opacity class="fixed inset-0 z-50 grid place-items-center bg-slate-900/50 p-4 backdrop-blur-sm"
         x-on:keydown.escape.window="viewer.open = false" role="dialog" aria-modal="true" aria-labelledby="viewer-title">
        <div class="flex max-h-[92vh] w-full max-w-6xl flex-col rounded-3xl bg-white shadow-2xl" x-on:click.outside="viewer.open = false">
            <div class="flex items-start justify-between gap-4 p-5 pb-3">
                <div class="min-w-0">
                    <h2 id="viewer-title" class="truncate text-lg font-bold tracking-tight" x-text="viewer.title"></h2>
                    <p class="text-xs text-slate-500" x-show="viewer.note" x-text="viewer.note"></p>
                </div>
                <button type="button" x-on:click="viewer.open = false" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Close">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>
            <div class="flex flex-wrap gap-1.5 px-5" x-show="viewer.sheetNames.length > 1" role="tablist">
                <template x-for="(name, index) in viewer.sheetNames" :key="index">
                    <button type="button" role="tab" :aria-selected="viewer.active === index" x-on:click="viewer.active = index; drawSheet()"
                            class="rounded-lg px-3 py-1 text-xs font-semibold transition"
                            :class="viewer.active === index ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'" x-text="name"></button>
                </template>
            </div>
            <div class="min-h-[10rem] flex-1 overflow-auto p-5 pt-3">
                <p class="text-sm text-slate-500" x-show="viewer.loading">Loading the file…</p>
                <p class="rounded-xl bg-red-50 px-3 py-2 text-sm font-medium text-red-700" x-show="viewer.error" x-text="viewer.error"></p>

                {{-- Google Sheets view: the spreadsheet is drawn by Google, so formatting, merged cells and every sheet stay intact. --}}
                <div x-show="viewer.frameUrl" class="space-y-2">
                    <iframe x-ref="viewerFrame" title="Spreadsheet preview" class="h-[70vh] w-full rounded-xl border border-slate-200 bg-white"
                            referrerpolicy="no-referrer" loading="lazy"></iframe>
                    <p class="text-xs text-slate-500">
                        Shown with Google Sheets. If the preview stays blank,
                        <button type="button" class="font-semibold text-emerald-700 underline" x-on:click="openSpreadsheet(viewer.file, true)">show it as a table instead</button>.
                    </p>
                </div>

                <div x-ref="viewerBody" x-show="!viewer.frameUrl" class="overflow-auto rounded-xl border border-slate-200"></div>
            </div>
        </div>
    </div>

    {{-- Toast --}}
    <div x-show="toast" x-transition class="fixed bottom-5 left-1/2 z-50 -translate-x-1/2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-lg" x-text="toast" role="status"></div>

    <script>
        window.agriIndex = @js($boot);
        window.agriIndex.loginFailed = @js($errors->any());

        function indexer() {
            const boot = window.agriIndex;
            const blankDraft = () => ({ file_name: '', title: '', description: '', category: '', item: '', period_type: '', period_value: '', region: '', tags: [] });
            const blankFilters = () => ({ category: '', item: '', period_type: '', period_value: '', region: '', tag: '', q: '' });
            // Spreadsheet rows are kept outside Alpine's reactive state so large files stay fast.
            const viewerData = { sheets: [] };
            const spreadsheetTypes = ['csv', 'xls', 'xlsx', 'ods'];
            const browserTypes = ['pdf', 'txt', 'json'];
            const spreadsheetScript = 'https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js';
            const swatches = { prices: 'bg-amber-500', productions: 'bg-emerald-600', imports: 'bg-sky-500', exports: 'bg-violet-500', others: 'bg-rose-500' };

            return {
                categories: boot.categories,
                periods: boot.periods,
                regions: boot.regions,
                allRegions: boot.allRegions,
                extensions: boot.extensions,
                maxMb: boot.maxMb,
                appMaxMb: boot.appMaxMb,
                counts: boot.counts,
                summary: boot.summary,
                urls: boot.urls,
                auth: boot.auth,
                loginOpen: !!boot.loginFailed,
                showDeleted: false,
                showLoginPassword: false, showAccountPassword: false,
                viewer: { open: false, loading: false, title: '', error: '', note: '', sheetNames: [], active: 0, frameUrl: '', file: null },
                editingId: null, editingExtension: '',
                accountsOpen: false, accountsTab: 'active', accounts: [], accountCounts: { active: 0, deleted: 0 },
                accountsLoading: false, savingAccount: false, accountErrors: {},
                accountForm: { open: false, id: null, name: '', username: '', password: '', role: 'client' },
                sort: 'date_desc',
                // Side bar: 'expanded' | 'collapsed' (minimized to icons). mobileNav is the small-screen drawer.
                sidebar: 'expanded', mobileNav: false,
                // Which page is showing: 'files' (Data Files), 'directories' or 'about'.
                view: 'files',
                selectedIds: [],
                bulkLimit: boot.bulkLimit,

                // Directories: the editable "Available Data Tables" table.
                dataTableColumns: [
                    { key: 'no', label: 'No.', type: 'number', width: 'min-w-[4rem]' },
                    { key: 'title', label: 'Data Table', type: 'long', width: 'min-w-[24rem]' },
                    { key: 'tags', label: 'Tags', type: 'long', width: 'min-w-[11rem]' },
                    { key: 'earliest', label: 'Earliest Data Available', type: 'text', width: 'min-w-[9rem]' },
                    { key: 'latest', label: 'Latest Data Available', type: 'text', width: 'min-w-[9rem]' },
                    { key: 'time_scale', label: 'Minimum Time Scale', type: 'text', width: 'min-w-[9rem]' },
                    { key: 'frequency', label: 'Frequency of Data Gathering', type: 'long', width: 'min-w-[11rem]' },
                    { key: 'dissemination', label: 'Schedule of Data Dissemination', type: 'long', width: 'min-w-[13rem]' },
                    { key: 'source', label: 'Source', type: 'text', width: 'min-w-[8rem]' },
                    { key: 'date_browsed', label: 'Date Browsed', type: 'date', width: 'min-w-[9rem]' },
                    { key: 'date_downloaded', label: 'Date Downloaded', type: 'date', width: 'min-w-[9rem]' },
                    { key: 'url', label: 'URL', type: 'long', width: 'min-w-[16rem]' },
                    { key: 'remarks', label: 'Remarks', type: 'long', width: 'min-w-[14rem]' },
                ],
                dataTableRows: [], dataTablesLoaded: false, dataTablesLoading: false, dataTablesError: '',
                dataTableSearch: '',
                editingCell: null, cellDraft: '',

                filters: blankFilters(),
                files: [], total: 0, page: 0, lastPage: 1, loading: false,

                uploading: false, saving: false, dragging: false, chosen: null, tagDraft: '',
                draft: blankDraft(), errors: {}, toast: '',

                init() {
                    try {
                        const saved = localStorage.getItem('statseries.sidebar');
                        if (['expanded', 'collapsed'].includes(saved)) this.sidebar = saved;
                    } catch (e) { /* storage blocked: keep the default */ }

                    this.view = this.viewFromHash();
                    this.$watch('view', (view) => { if (view === 'directories') this.loadDataTables(); });
                    if (this.view === 'directories') this.loadDataTables();
                    const sync = () => { this.view = this.viewFromHash(); };
                    window.addEventListener('hashchange', sync);
                    window.addEventListener('popstate', sync);
                    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') this.mobileNav = false; });

                    this.search(true);
                    if (boot.flash) {
                        this.notify(boot.flash, 6000);
                        this.$nextTick(() => this.goToLogin());
                    }
                },

                viewFromHash() {
                    const hash = window.location.hash;
                    return hash === '#about' ? 'about' : (hash === '#directories' ? 'directories' : 'files');
                },

                /** Switch between the Data Files, Directories and About pages. */
                go(view) {
                    this.view = view;
                    this.mobileNav = false;
                    const hash = { files: '#data-files', directories: '#directories', about: '#about' }[view];
                    if (window.location.hash !== hash) history.pushState(null, '', hash);
                    window.scrollTo({ top: 0 });
                },

                /** A folder in Directories: show that category and item in Data Files. */
                openDirectory(category, item) {
                    this.filters.category = category;
                    this.filters.item = item;
                    this.filters.region = '';
                    this.go('files');
                    this.search(true);
                },

                // ---- Directories: Available Data Tables -------------------------------------------------

                dataTableUrl(id) { return this.urls.dataTables.replace(/\/$/, '') + (id ? '/' + id : ''); },

                async loadDataTables() {
                    if (this.dataTablesLoaded || this.dataTablesLoading) return;
                    this.dataTablesLoading = true;
                    this.dataTablesError = '';
                    try {
                        const response = await fetch(this.urls.dataTables, { headers: { Accept: 'application/json' } });
                        if (!response.ok) throw new Error('Request failed');
                        this.dataTableRows = (await response.json()).rows;
                        this.dataTablesLoaded = true;
                    } catch (e) {
                        this.dataTablesError = 'Could not load the data tables. Check your connection and reload the page.';
                    } finally {
                        this.dataTablesLoading = false;
                    }
                },

                shownDataTableRows() {
                    const words = this.dataTableSearch.toLowerCase().split(/\s+/).filter(Boolean);
                    if (!words.length) return this.dataTableRows;
                    return this.dataTableRows.filter((row) => {
                        const text = this.dataTableColumns.map((column) => row[column.key] ?? '').join(' ').toLowerCase();
                        return words.every((word) => text.includes(word));
                    });
                },

                cellText(row, column) {
                    const value = row[column.key];
                    if (value === null || value === undefined || value === '') return '';
                    if (column.type !== 'date') return String(value);
                    const [year, month, day] = String(value).slice(0, 10).split('-').map(Number);
                    return new Date(year, month - 1, day).toLocaleDateString('en-PH', { day: 'numeric', month: 'short', year: 'numeric' });
                },

                /** One link per address in the URL cell (some rows hold several, separated by spaces). */
                linksOf(value) {
                    return String(value || '').split(/\s+/).filter(Boolean).map((text) => ({ text, href: /^https?:\/\//i.test(text) ? text : '' }));
                },

                editorKind(column) {
                    return { date: 'date', number: 'number', long: 'textarea' }[column.type] || 'text';
                },

                isEditingCell(row, column) {
                    return !!this.editingCell && this.editingCell.id === row.id && this.editingCell.field === column.key;
                },

                startEditingCell(row, column, event) {
                    if (!this.auth.isAdministrator || this.isEditingCell(row, column)) return;
                    if (event && event.target.closest && event.target.closest('a')) return; // let links open
                    this.editingCell = { id: row.id, field: column.key };
                    this.cellDraft = row[column.key] === null || row[column.key] === undefined ? '' : String(row[column.key]);
                },

                cancelEditingCell() {
                    this.editingCell = null;
                },

                /** Saves the cell being edited (Enter or clicking away). The new value shows at once and is put back if the server says no. */
                async saveCell() {
                    const cell = this.editingCell;
                    if (!cell) return;
                    this.editingCell = null;

                    const row = this.dataTableRows.find((item) => item.id === cell.id);
                    if (!row) return;

                    const before = row[cell.field];
                    const value = this.cellDraft.trim();
                    if (value === (before === null || before === undefined ? '' : String(before))) return;

                    if (cell.field === 'title' && value === '') { this.notify('The data table title cannot be empty.'); return; }

                    row[cell.field] = value === '' ? null : (cell.field === 'no' ? Number(value) : value);
                    const { ok, status, result } = await this.api('PUT', this.dataTableUrl(row.id), { [cell.field]: value });
                    if (!ok) {
                        row[cell.field] = before;
                        const reason = status === 403 ? 'Only administrators can edit this table.' : (result.errors ? Object.values(result.errors)[0][0] : result.message);
                        this.notify(reason || 'Could not save the change.');
                        return;
                    }
                    Object.assign(row, result);
                    this.notify('Saved.', 1500);
                },

                async addDataTableRow() {
                    const { ok, result } = await this.api('POST', this.dataTableUrl(), { title: 'New data table' });
                    if (!ok) { this.notify(result.message || 'Could not add a row.'); return; }
                    this.dataTableSearch = '';
                    this.dataTableRows.push(result);
                    this.$nextTick(() => {
                        const element = document.getElementById('data-table-row-' + result.id);
                        if (element) element.scrollIntoView({ block: 'center', behavior: 'smooth' });
                        this.startEditingCell(result, this.dataTableColumns[1]);
                    });
                },

                async removeDataTableRow(row) {
                    if (!confirm('Delete row ' + (row.no ?? '') + '?\n\n"' + row.title + '"')) return;
                    const { ok, result } = await this.api('DELETE', this.dataTableUrl(row.id));
                    if (!ok) { this.notify(result.message || 'Could not delete the row.'); return; }
                    this.dataTableRows = this.dataTableRows.filter((item) => item.id !== row.id);
                    this.notify('Row deleted.');
                },

                setSidebar(state) {
                    this.sidebar = state;
                    try { localStorage.setItem('statseries.sidebar', state); } catch (e) { /* ignore */ }
                },
                /** The side bar button: minimize / open on large screens, close the drawer on small screens. */
                toggleSidebar() {
                    if (window.matchMedia('(min-width: 1024px)').matches) this.setSidebar(this.sidebar === 'collapsed' ? 'expanded' : 'collapsed');
                    else this.mobileNav = false;
                },

                goToLogin() {
                    this.loginOpen = true;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    this.$nextTick(() => { const box = document.getElementById('login-username'); if (box) box.focus(); });
                },

                /** One place for every JSON call: adds the CSRF token and handles an expired login. */
                async api(method, url, body) {
                    const options = { method, headers: { Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content } };
                    if (body !== undefined) {
                        options.headers['Content-Type'] = 'application/json';
                        options.body = JSON.stringify(body);
                    }
                    const response = await fetch(url, options);
                    const result = await response.json().catch(() => ({}));
                    if (response.status === 401 || response.status === 419) {
                        this.notify('Your session has ended. Reloading…');
                        setTimeout(() => window.location.reload(), 1200);
                    }
                    return { ok: response.ok, status: response.status, result };
                },
                fileUrl(id) { return this.urls.files.replace(/\/$/, '') + '/' + id; },

                itemsFor(key) { return this.categories[key] ? this.categories[key].items : []; },
                valuesFor(type) { return this.periods[type] ? this.periods[type].values : []; },
                regionApplies(key) { return !!(this.categories[key] && this.categories[key].has_region); },
                periodNoun(type) { return { weekly: 'Week', monthly: 'Month', semester: 'Semester', yearly: 'Year' }[type] || 'Period'; },
                hasFilters() { return Object.values(this.filters).some(value => value !== ''); },

                swatch(key) { return swatches[key] || 'bg-slate-400'; },
                barWidth(stat) {
                    const largest = Math.max(...this.summary.stats.map(item => item.files), 0);
                    return largest ? Math.max(4, Math.round((stat.files / largest) * 100)) : 0;
                },
                sizeText(bytes) { return bytes >= 1048576 ? (bytes / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(bytes / 1024)) + ' KB'; },

                badge(extension) {
                    if (extension === 'pdf') return 'bg-rose-50 text-rose-700 ring-rose-200';
                    if (['csv', 'xls', 'xlsx', 'ods'].includes(extension)) return 'bg-emerald-50 text-emerald-700 ring-emerald-200';
                    if (['doc', 'docx', 'odt', 'rtf', 'txt'].includes(extension)) return 'bg-sky-50 text-sky-700 ring-sky-200';
                    if (['zip', 'json'].includes(extension)) return 'bg-amber-50 text-amber-700 ring-amber-200';
                    return 'bg-slate-100 text-slate-700 ring-slate-200';
                },

                setCategory(key) {
                    this.filters.category = key;
                    this.filters.item = '';
                    this.filters.region = '';
                    this.search(true);
                },
                setPeriodType() { this.filters.period_value = ''; this.search(true); },
                clearFilters() {
                    this.filters = blankFilters();
                    this.search(true);
                },

                filterParams() {
                    const params = new URLSearchParams();
                    Object.entries(this.filters).forEach(([name, value]) => { if (value) params.set(name, value); });
                    return params;
                },
                allShownSelected() { return this.files.length > 0 && this.files.every(file => this.selectedIds.includes(file.id)); },
                toggleAllShown(checked) {
                    const shownIds = this.files.map(file => file.id);
                    this.selectedIds = checked
                        ? [...new Set([...this.selectedIds, ...shownIds])]
                        : this.selectedIds.filter(id => !shownIds.includes(id));
                },
                downloadSelected() {
                    if (!this.selectedIds.length) return;
                    if (this.selectedIds.length > this.bulkLimit) {
                        this.notify('You can download up to ' + this.bulkLimit + ' files at once.');
                        return;
                    }
                    this.$nextTick(() => this.$refs.selectedForm.submit());
                },

                filterTag(tag) {
                    this.filters.tag = tag;
                    this.search(true);
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                },
                addTag() {
                    const tag = this.tagDraft.trim().replace(/^#/, '').toLowerCase().replace(/\s+/g, ' ').slice(0, 30);
                    this.tagDraft = '';
                    if (!tag || this.draft.tags.includes(tag) || this.draft.tags.length >= 10) return;
                    this.draft.tags.push(tag);
                },
                removeTag(index) { this.draft.tags.splice(index, 1); },

                async search(reset) {
                    if (reset) { this.page = 0; }
                    this.loading = true;
                    const params = this.filterParams();
                    params.set('page', this.page + 1);
                    params.set('sort', this.sort);
                    if (this.showDeleted) params.set('trashed', '1');

                    try {
                        const response = await fetch(this.urls.files + '?' + params, { headers: { Accept: 'application/json' } });
                        if (!response.ok) {
                            this.notify('Could not load files (HTTP ' + response.status + ' from ' + this.urls.files + '). Open the app from the address where it is served and run: php artisan optimize:clear', 9000);
                            return;
                        }
                        const result = await response.json();
                        this.files = reset ? result.data : this.files.concat(result.data);
                        this.page = result.current_page;
                        this.lastPage = result.last_page;
                        this.total = result.total;
                    } catch (error) {
                        this.notify('Could not load files. Check your connection and try again.');
                    } finally {
                        this.loading = false;
                    }
                },

                async loadSummary() {
                    try {
                        const response = await fetch(this.urls.stats, { headers: { Accept: 'application/json' } });
                        if (!response.ok) return;
                        this.summary = await response.json();
                        this.counts = Object.fromEntries(this.summary.stats.map(stat => [stat.key, stat.files]));
                    } catch (error) { /* keep the last known totals */ }
                },

                openUpload() {
                    this.editingId = null;
                    this.errors = {};
                    this.chosen = null;
                    if (this.$refs.file) this.$refs.file.value = '';
                    this.draft = Object.assign(blankDraft(), {
                        category: this.filters.category, item: this.filters.item,
                        period_type: this.filters.period_type, period_value: this.filters.period_value,
                        region: this.filters.region,
                    });
                    this.uploading = true;
                },

                pick() {
                    const file = this.$refs.file.files[0] || null;
                    this.chosen = file;
                    this.errors.file = '';

                    if (!file) return;

                    const extension = file.name.split('.').pop().toLowerCase();
                    if (!this.extensions.includes(extension)) {
                        this.errors.file = 'Files of type ".' + extension + '" are not allowed.';
                    } else if (file.size > this.maxMb * 1048576) {
                        this.errors.file = 'This file is ' + this.sizeText(file.size) + ' but the server accepts up to ' + this.maxMb + ' MB.';
                    }
                    if (!this.draft.title) this.draft.title = file.name.replace(/\.[^.]+$/, '');
                },
                drop(event) {
                    this.dragging = false;
                    if (!event.dataTransfer.files.length) return;
                    this.$refs.file.files = event.dataTransfer.files;
                    this.pick();
                },

                async save() {
                    this.errors = {};
                    if (this.editingId) { return this.saveEdit(); }
                    this.pick();
                    if (!this.chosen) this.errors.file = 'Choose a file to upload.';
                    if (this.errors.file) return;

                    this.addTag();
                    this.saving = true;
                    const body = new FormData();
                    Object.entries(this.draft).forEach(([name, value]) => {
                        if (name !== 'tags' && name !== 'file_name') body.append(name, value);
                    });
                    this.draft.tags.forEach(tag => body.append('tags[]', tag));
                    body.append('file', this.chosen);

                    try {
                        const response = await fetch(this.urls.store, {
                            method: 'POST',
                            body,
                            headers: {
                                Accept: 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                            },
                        });

                        if (response.status === 422) {
                            const result = await response.json();
                            Object.entries(result.errors).forEach(([name, messages]) => { this.errors[name] = messages[0]; });
                            return;
                        }
                        if (response.status === 413) {
                            this.errors.file = 'The server refused this file because it is too large (limit ' + this.maxMb + ' MB). Raise upload_max_filesize and post_max_size in php.ini.';
                            return;
                        }
                        if (response.status === 404) {
                            this.errors.general = 'Upload failed (404): ' + this.urls.store + ' was not found. Open the app from the address where it is served, then run: php artisan optimize:clear';
                            return;
                        }
                        if (response.status === 419) {
                            this.errors.general = 'Your session expired. Reload the page and try again.';
                            return;
                        }
                        if (!response.ok) {
                            const result = await response.json().catch(() => ({}));
                            this.errors.general = 'Upload failed (' + response.status + '). ' + (result.message || 'See storage/logs/laravel.log for details.');
                            return;
                        }

                        this.uploading = false;
                        this.chosen = null;
                        this.$refs.file.value = '';
                        this.notify('File added to the index.');
                        this.search(true);
                        this.loadSummary();
                    } catch (error) {
                        this.errors.general = 'Could not reach the server. Check that it is running and try again.';
                    } finally {
                        this.saving = false;
                    }
                },

                openEdit(file) {
                    this.errors = {};
                    this.editingId = file.id;
                    this.editingExtension = file.extension;
                    this.tagDraft = '';
                    // Set the parents first and the dependent lists after Alpine has drawn their options.
                    this.draft = Object.assign(blankDraft(), {
                        file_name: file.file_name, title: file.title, description: file.description || '',
                        category: file.category, period_type: file.period_type, tags: [...file.tags],
                    });
                    this.$nextTick(() => {
                        this.draft.item = file.item;
                        this.draft.period_value = file.period_value;
                        this.draft.region = file.region || '';
                    });
                    this.uploading = true;
                },

                async saveEdit() {
                    this.addTag();
                    this.saving = true;
                    try {
                        const { ok, status, result } = await this.api('PUT', this.fileUrl(this.editingId), this.draft);
                        if (status === 422) {
                            Object.entries(result.errors || {}).forEach(([name, messages]) => { this.errors[name] = messages[0]; });
                            return;
                        }
                        if (!ok) {
                            this.errors.general = 'Could not save (' + status + '). ' + (result.message || 'See storage/logs/laravel.log for details.');
                            return;
                        }
                        this.uploading = false;
                        this.editingId = null;
                        this.notify('File information saved.');
                        this.search(true);
                        this.loadSummary();
                    } catch (error) {
                        this.errors.general = 'Could not reach the server. Check that it is running and try again.';
                    } finally {
                        this.saving = false;
                    }
                },

                /** Soft delete: the file moves to "Deleted files" and an administrator can restore it. */
                async remove(file) {
                    if (!confirm('Delete "' + file.title + '"?\n\nIt moves to "Deleted files", where an administrator can restore it.')) return;
                    const { ok, result } = await this.api('DELETE', this.fileUrl(file.id));
                    if (!ok) { this.notify(result.message || 'Could not delete the file.'); return; }
                    this.selectedIds = this.selectedIds.filter(id => id !== file.id);
                    this.notify('File deleted. You can restore it from "Deleted files".');
                    this.search(true);
                    this.loadSummary();
                },

                async restore(file) {
                    const { ok, result } = await this.api('POST', this.fileUrl(file.id) + '/restore');
                    if (!ok) { this.notify(result.message || 'Could not restore the file.'); return; }
                    this.notify('File restored.');
                    this.search(true);
                    this.loadSummary();
                },

                toggleDeleted() {
                    this.showDeleted = !this.showDeleted;
                    this.selectedIds = [];
                    this.search(true);
                },

                // ----- Viewing files (no download) -----
                canPreview(file) { return browserTypes.includes(file.extension) || spreadsheetTypes.includes(file.extension); },

                openFile(file) {
                    if (!this.auth.canDownload) { this.notify('Log in to open files.'); return; }
                    if (browserTypes.includes(file.extension)) {
                        window.open(file.view_url, '_blank', 'noopener'); // the browser shows PDF, text and JSON itself
                        return;
                    }
                    this.openSpreadsheet(file);
                },

                loadScript(url) {
                    return new Promise((resolve, reject) => {
                        if (window.XLSX) { resolve(); return; }
                        const script = document.createElement('script');
                        script.src = url;
                        script.onload = () => resolve();
                        script.onerror = () => reject(new Error('The spreadsheet viewer could not be loaded. Check your internet connection.'));
                        document.head.appendChild(script);
                    });
                },

                async openSpreadsheet(file, forceTable = false) {
                    this.viewer = { open: true, loading: true, title: file.title, error: '', note: '', sheetNames: [], active: 0, frameUrl: '', file };
                    viewerData.sheets = [];
                    this.$refs.viewerBody.replaceChildren();

                    // Excel files open in Google Sheets whenever Google can reach the file (a public address).
                    if (file.sheets_url && !forceTable) {
                        this.viewer.frameUrl = file.sheets_url;
                        this.viewer.loading = false;
                        this.$nextTick(() => { this.$refs.viewerFrame.src = file.sheets_url; });
                        return;
                    }
                    if (this.$refs.viewerFrame) this.$refs.viewerFrame.src = 'about:blank';

                    try {
                        await this.loadScript(spreadsheetScript);
                        const response = await fetch(file.view_url);
                        if (!response.ok) throw new Error('The file could not be loaded (HTTP ' + response.status + ').');
                        const buffer = await response.arrayBuffer();
                        if (buffer.byteLength > 15 * 1048576) throw new Error('This file is too large to show here. Log in to download it.');

                        const workbook = file.extension === 'csv'
                            ? window.XLSX.read(new TextDecoder('utf-8').decode(buffer), { type: 'string' })
                            : window.XLSX.read(buffer, { type: 'array' });

                        // The sheets themselves are kept, so rows, columns and merged cells stay where the author put them.
                        viewerData.sheets = workbook.SheetNames.map(name => ({ name, sheet: workbook.Sheets[name] }));
                        this.viewer.sheetNames = viewerData.sheets.map(sheet => sheet.name);
                        this.viewer.loading = false;
                        this.drawSheet();
                    } catch (error) {
                        this.viewer.loading = false;
                        this.viewer.error = error.message || 'This file could not be shown.';
                    }
                },

                /** Draws the sheet as a spreadsheet grid (column letters, row numbers, merged cells). Uses textContent only, so nothing inside a file can run as code. */
                drawSheet() {
                    const host = this.$refs.viewerBody;
                    host.replaceChildren();
                    const entry = viewerData.sheets[this.viewer.active];
                    const worksheet = entry && entry.sheet;
                    if (!worksheet || !worksheet['!ref']) { this.viewer.note = 'This sheet is empty.'; return; }

                    const XLSX = window.XLSX;
                    const range = XLSX.utils.decode_range(worksheet['!ref']);
                    const rowLimit = 1000, columnLimit = 100;
                    const lastRow = Math.min(range.e.r, range.s.r + rowLimit - 1);
                    const lastColumn = Math.min(range.e.c, range.s.c + columnLimit - 1);

                    // Merged cells: the first cell gets rowspan/colspan, the cells it covers are skipped.
                    const mergeStarts = new Map();
                    const covered = new Set();
                    (worksheet['!merges'] || []).forEach(merge => {
                        mergeStarts.set(merge.s.r + ',' + merge.s.c, {
                            rows: Math.min(merge.e.r, lastRow) - merge.s.r + 1,
                            columns: Math.min(merge.e.c, lastColumn) - merge.s.c + 1,
                        });
                        for (let r = merge.s.r; r <= Math.min(merge.e.r, lastRow); r++) {
                            for (let c = merge.s.c; c <= Math.min(merge.e.c, lastColumn); c++) {
                                if (r !== merge.s.r || c !== merge.s.c) covered.add(r + ',' + c);
                            }
                        }
                    });

                    const columnInfo = worksheet['!cols'] || [];
                    const rowInfo = worksheet['!rows'] || [];
                    const table = document.createElement('table');
                    table.className = 'border-collapse text-left text-xs';
                    table.style.tableLayout = 'fixed';

                    const colgroup = document.createElement('colgroup');
                    const cornerColumn = document.createElement('col');
                    cornerColumn.style.width = '3rem';
                    colgroup.appendChild(cornerColumn);
                    for (let c = range.s.c; c <= lastColumn; c++) {
                        const column = document.createElement('col');
                        const info = columnInfo[c];
                        const width = info && (info.wpx || (info.wch ? info.wch * 7 + 5 : 0));
                        column.style.width = Math.min(Math.max(width || 96, 48), 420) + 'px';
                        if (info && info.hidden) column.style.visibility = 'collapse';
                        colgroup.appendChild(column);
                    }
                    table.appendChild(colgroup);

                    const head = document.createElement('tr');
                    const corner = document.createElement('th');
                    corner.className = 'sticky left-0 top-0 z-20 border border-slate-200 bg-slate-100';
                    head.appendChild(corner);
                    for (let c = range.s.c; c <= lastColumn; c++) {
                        const letter = document.createElement('th');
                        letter.className = 'sticky top-0 z-10 border border-slate-200 bg-slate-100 px-2 py-1 text-center font-semibold text-slate-500';
                        letter.textContent = XLSX.utils.encode_col(c);
                        head.appendChild(letter);
                    }
                    const thead = document.createElement('thead');
                    thead.appendChild(head);
                    table.appendChild(thead);

                    const body = document.createElement('tbody');
                    for (let r = range.s.r; r <= lastRow; r++) {
                        if (rowInfo[r] && rowInfo[r].hidden) continue;
                        const line = document.createElement('tr');
                        const number = document.createElement('th');
                        number.className = 'sticky left-0 z-10 border border-slate-200 bg-slate-100 px-2 py-1 text-center font-medium text-slate-500';
                        number.textContent = String(r + 1);
                        line.appendChild(number);

                        for (let c = range.s.c; c <= lastColumn; c++) {
                            const key = r + ',' + c;
                            if (covered.has(key)) continue;
                            const cell = worksheet[XLSX.utils.encode_cell({ r, c })];
                            const box = document.createElement('td');
                            box.className = 'overflow-hidden border border-slate-200 px-2 py-1 align-top whitespace-pre-wrap break-words';
                            if (cell && cell.t === 'n') box.classList.add('text-right');
                            const merge = mergeStarts.get(key);
                            if (merge) {
                                if (merge.rows > 1) box.rowSpan = merge.rows;
                                if (merge.columns > 1) box.colSpan = merge.columns;
                                box.classList.add('text-center', 'font-semibold');
                            }
                            box.textContent = cell ? (cell.w !== undefined ? cell.w : (cell.v !== undefined && cell.v !== null ? String(cell.v) : '')) : '';
                            line.appendChild(box);
                        }
                        body.appendChild(line);
                    }
                    table.appendChild(body);
                    host.appendChild(table);

                    const totalRows = range.e.r - range.s.r + 1;
                    this.viewer.note = totalRows > rowLimit ? 'Showing the first ' + rowLimit + ' of ' + totalRows + ' rows.' : totalRows + ' rows';
                },

                // ----- Accounts (administrators) -----
                blankAccountForm() { return { open: false, id: null, name: '', username: '', password: '', role: 'client' }; },

                openAccounts() {
                    this.accountsOpen = true;
                    this.accountsTab = 'active';
                    this.accountForm = this.blankAccountForm();
                    this.accountErrors = {};
                    this.loadAccounts();
                },
                setAccountsTab(tab) {
                    this.accountsTab = tab;
                    this.accountForm = this.blankAccountForm();
                    return this.loadAccounts();
                },
                async loadAccounts() {
                    this.accountsLoading = true;
                    try {
                        const { ok, result } = await this.api('GET', this.urls.accounts + '?trashed=' + (this.accountsTab === 'deleted' ? 1 : 0));
                        if (!ok) { this.notify(result.message || 'Could not load the accounts.'); return; }
                        this.accounts = result.accounts;
                        this.accountCounts = result.counts;
                    } finally {
                        this.accountsLoading = false;
                    }
                },
                newAccount() {
                    this.accountErrors = {};
                    this.accountForm = Object.assign(this.blankAccountForm(), { open: true });
                },
                editAccount(account) {
                    this.accountErrors = {};
                    this.accountForm = { open: true, id: account.id, name: account.name, username: account.username, password: '', role: account.role };
                },
                async saveAccount() {
                    this.accountErrors = {};
                    this.savingAccount = true;
                    const editing = this.accountForm.id !== null;
                    const url = editing ? this.urls.accounts + '/' + this.accountForm.id : this.urls.accounts;
                    const body = { name: this.accountForm.name, username: this.accountForm.username, role: this.accountForm.role, password: this.accountForm.password };

                    try {
                        const { ok, status, result } = await this.api(editing ? 'PUT' : 'POST', url, body);
                        if (status === 422) {
                            Object.entries(result.errors || {}).forEach(([name, messages]) => { this.accountErrors[name] = messages[0]; });
                            return;
                        }
                        if (!ok) { this.accountErrors.general = result.message || 'Could not save the account (' + status + ').'; return; }
                        this.accountForm = this.blankAccountForm();
                        this.notify(editing ? 'Account updated.' : 'Account created.');
                        await this.loadAccounts();
                    } catch (error) {
                        this.accountErrors.general = 'Could not reach the server. Check that it is running and try again.';
                    } finally {
                        this.savingAccount = false;
                    }
                },
                async deleteAccount(account) {
                    if (!confirm('Delete the account of ' + account.name + ' (@' + account.username + ')?\n\nThey will no longer be able to log in. You can restore the account from the Deleted tab.')) return;
                    const { ok, result } = await this.api('DELETE', this.urls.accounts + '/' + account.id);
                    if (!ok) { this.notify(result.message || 'Could not delete the account.'); return; }
                    this.notify('Account deleted.');
                    this.loadAccounts();
                },
                async restoreAccount(account) {
                    const { ok, result } = await this.api('POST', this.urls.accounts + '/' + account.id + '/restore');
                    if (!ok) { this.notify(result.message || 'Could not restore the account.'); return; }
                    this.notify('Account restored.');
                    this.loadAccounts();
                },

                notify(message, milliseconds = 3200) {
                    this.toast = message;
                    setTimeout(() => { this.toast = ''; }, milliseconds);
                },
            };
        }
    </script>
</body>
</html>
