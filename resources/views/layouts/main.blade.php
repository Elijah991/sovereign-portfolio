@php
    $settings = $siteSettings ?? \App\Models\SiteSetting::current();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', $settings->page_title)</title>
        @stack('meta')

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body
        class="min-h-screen bg-zinc-950 font-sans text-zinc-400 antialiased"
        x-data="{
            currentSection: 'home',
            mobileOpen: false,
            init() {
                const line = 112;
                const ids = ['home', 'expertise', 'journey', 'showcase', 'connect'];
                const update = () => {
                    let next = 'home';
                    for (const id of ids) {
                        const el = document.getElementById(id);
                        if (el && el.getBoundingClientRect().top <= line) {
                            next = id;
                        }
                    }
                    this.currentSection = next;
                };
                this._portfolioScrollIo = new IntersectionObserver(update, {
                    root: null,
                    rootMargin: `-${line}px 0px 0px 0px`,
                    threshold: [0, 0.1, 0.2, 0.3, 0.4, 0.5, 0.6, 0.7, 0.8, 0.9, 1],
                });
                ids.forEach((id) => {
                    const el = document.getElementById(id);
                    if (el) {
                        this._portfolioScrollIo.observe(el);
                    }
                });
                window.addEventListener('scroll', update, { passive: true });
                window.addEventListener('resize', update, { passive: true });
                this.$nextTick(() => update());
            },
        }"
    >
        <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
            <div
                class="absolute -right-[20%] top-[-15%] h-[min(42rem,85vw)] w-[min(42rem,85vw)] bg-indigo-600/15 opacity-50 blur-[120px]"
            ></div>
            <div
                class="absolute -left-[15%] bottom-[-20%] h-[min(38rem,80vw)] w-[min(38rem,80vw)] bg-emerald-500/10 opacity-40 blur-[110px]"
            ></div>
        </div>

        <header
            class="sticky top-0 z-50 border-b border-zinc-800/80 bg-zinc-950/60 shadow-sm shadow-black/20 backdrop-blur-md"
        >
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-6 px-5 py-4 md:px-8">
                <a
                    href="#home"
                    class="text-lg font-semibold tracking-tight transition"
                    :class="currentSection === 'home' ? 'text-indigo-300 drop-shadow-[0_0_12px_rgba(129,140,248,0.45)]' : 'text-zinc-100 hover:text-indigo-300'"
                >{{ $settings->nav_brand_name }}</a>

                <nav class="hidden items-center gap-0.5 md:flex" aria-label="Primary">
                    <a
                        href="#home"
                        class="group relative px-4 py-2 text-sm font-medium"
                        :class="currentSection === 'home' ? 'text-indigo-300' : 'text-zinc-400 hover:text-indigo-300'"
                    >
                        <span class="relative z-10">{{ $settings->nav_home_label }}</span>
                        <span
                            class="absolute bottom-1 left-4 right-4 h-px origin-left bg-gradient-to-r from-indigo-400 to-violet-400 transition duration-300 ease-out"
                            :class="currentSection === 'home' ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100'"
                        ></span>
                    </a>
                    <a
                        href="#expertise"
                        class="group relative px-4 py-2 text-sm font-medium"
                        :class="currentSection === 'expertise' ? 'text-indigo-300' : 'text-zinc-400 hover:text-indigo-300'"
                    >
                        <span class="relative z-10">{{ $settings->nav_expertise_label }}</span>
                        <span
                            class="absolute bottom-1 left-4 right-4 h-px origin-left bg-gradient-to-r from-indigo-400 to-violet-400 transition duration-300 ease-out"
                            :class="currentSection === 'expertise' ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100'"
                        ></span>
                    </a>
                    <a
                        href="#journey"
                        class="group relative px-4 py-2 text-sm font-medium"
                        :class="currentSection === 'journey' ? 'text-indigo-300' : 'text-zinc-400 hover:text-indigo-300'"
                    >
                        <span class="relative z-10">{{ $settings->nav_journey_label }}</span>
                        <span
                            class="absolute bottom-1 left-4 right-4 h-px origin-left bg-gradient-to-r from-indigo-400 to-violet-400 transition duration-300 ease-out"
                            :class="currentSection === 'journey' ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100'"
                        ></span>
                    </a>
                    <a
                        href="#showcase"
                        class="group relative px-4 py-2 text-sm font-medium"
                        :class="currentSection === 'showcase' ? 'text-indigo-300' : 'text-zinc-400 hover:text-indigo-300'"
                    >
                        <span class="relative z-10">{{ $settings->nav_showcase_label }}</span>
                        <span
                            class="absolute bottom-1 left-4 right-4 h-px origin-left bg-gradient-to-r from-indigo-400 to-violet-400 transition duration-300 ease-out"
                            :class="currentSection === 'showcase' ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100'"
                        ></span>
                    </a>
                    <a
                        href="#connect"
                        class="group relative px-4 py-2 text-sm font-medium"
                        :class="currentSection === 'connect' ? 'text-indigo-300' : 'text-zinc-400 hover:text-indigo-300'"
                    >
                        <span class="relative z-10">{{ $settings->nav_connect_label }}</span>
                        <span
                            class="absolute bottom-1 left-4 right-4 h-px origin-left bg-gradient-to-r from-indigo-400 to-violet-400 transition duration-300 ease-out"
                            :class="currentSection === 'connect' ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100'"
                        ></span>
                    </a>
                </nav>

                <button
                    type="button"
                    class="inline-flex items-center justify-center rounded-full border border-zinc-600 bg-zinc-900/50 p-2 text-zinc-200 shadow-sm backdrop-blur-sm transition hover:border-zinc-500 hover:bg-zinc-900 md:hidden"
                    @@click="mobileOpen = ! mobileOpen"
                    aria-expanded="false"
                    x-bind:aria-expanded="mobileOpen"
                >
                    <span class="sr-only">Toggle menu</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <div
                class="border-t border-zinc-800/80 bg-zinc-950/90 px-5 py-4 backdrop-blur-md md:hidden"
                x-show="mobileOpen"
                x-cloak
                x-transition
            >
                <div class="flex flex-col gap-0.5">
                    <a
                        href="#home"
                        class="rounded-lg px-3 py-2 text-sm font-medium"
                        :class="currentSection === 'home' ? 'bg-zinc-800/80 text-indigo-300' : 'text-zinc-400 hover:bg-zinc-800/60 hover:text-indigo-300'"
                        @@click="mobileOpen = false"
                    >{{ $settings->nav_home_label }}</a>
                    <a
                        href="#expertise"
                        class="rounded-lg px-3 py-2 text-sm font-medium"
                        :class="currentSection === 'expertise' ? 'bg-zinc-800/80 text-indigo-300' : 'text-zinc-400 hover:bg-zinc-800/60 hover:text-indigo-300'"
                        @@click="mobileOpen = false"
                    >{{ $settings->nav_expertise_label }}</a>
                    <a
                        href="#journey"
                        class="rounded-lg px-3 py-2 text-sm font-medium"
                        :class="currentSection === 'journey' ? 'bg-zinc-800/80 text-indigo-300' : 'text-zinc-400 hover:bg-zinc-800/60 hover:text-indigo-300'"
                        @@click="mobileOpen = false"
                    >{{ $settings->nav_journey_label }}</a>
                    <a
                        href="#showcase"
                        class="rounded-lg px-3 py-2 text-sm font-medium"
                        :class="currentSection === 'showcase' ? 'bg-zinc-800/80 text-indigo-300' : 'text-zinc-400 hover:bg-zinc-800/60 hover:text-indigo-300'"
                        @@click="mobileOpen = false"
                    >{{ $settings->nav_showcase_label }}</a>
                    <a
                        href="#connect"
                        class="rounded-lg px-3 py-2 text-sm font-medium"
                        :class="currentSection === 'connect' ? 'bg-zinc-800/80 text-indigo-300' : 'text-zinc-400 hover:bg-zinc-800/60 hover:text-indigo-300'"
                        @@click="mobileOpen = false"
                    >{{ $settings->nav_connect_label }}</a>
                </div>
            </div>
        </header>

        <main class="relative z-10">
            @yield('content')
        </main>

        <footer class="relative z-10 mt-24 border-t border-zinc-800/80 bg-zinc-950/80 px-5 py-12 md:px-8">
            <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-8 sm:flex-row sm:gap-6">
                <p class="text-center text-sm text-zinc-500 sm:text-left">
                    {{ $settings->footer_text }}
                </p>
                <div class="flex flex-wrap items-center justify-center gap-6">
                    @if (filled(config('portfolio.github_profile_url')))
                        <a
                            href="{{ config('portfolio.github_profile_url') }}"
                            class="text-sm font-medium text-zinc-400 transition hover:text-indigo-300 hover:drop-shadow-[0_0_8px_rgba(129,140,248,0.35)]"
                            target="_blank"
                            rel="noopener noreferrer"
                        >{{ $settings->footer_github_label }}</a>
                    @endif
                    @if (filled(config('portfolio.linkedin_profile_url')))
                        <a
                            href="{{ config('portfolio.linkedin_profile_url') }}"
                            class="text-sm font-medium text-zinc-400 transition hover:text-indigo-300 hover:drop-shadow-[0_0_8px_rgba(129,140,248,0.35)]"
                            target="_blank"
                            rel="noopener noreferrer"
                        >{{ $settings->footer_linkedin_label }}</a>
                    @endif
                    <div class="flex items-center gap-2 text-sm text-zinc-400">
                        <span class="relative flex h-2.5 w-2.5 shrink-0">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-35"></span>
                            <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-400 shadow-[0_0_12px_rgba(52,211,153,0.75)]"></span>
                        </span>
                        <span>{{ $settings->footer_status_text }}</span>
                    </div>
                </div>
            </div>
        </footer>

        @livewireScripts
    </body>
</html>
