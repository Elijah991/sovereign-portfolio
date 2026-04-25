@extends('layouts.main')

@section('title', $siteSettings->page_title)

@section('content')
    <section id="home" class="scroll-mt-28 px-5 pb-24 pt-8 md:px-8">
        <div class="mx-auto grid max-w-6xl grid-cols-1 items-center gap-12 md:grid-cols-2">
            <div class="text-center md:text-left">
                <p class="text-[10px] font-semibold leading-relaxed tracking-[0.18em] text-zinc-500 sm:text-xs sm:tracking-[0.2em]">
                    ELIJAH | FULL-STACK DEVELOPER &amp; IoT SPECIALIST
                </p>
                <h1 class="mt-6 text-4xl font-semibold tracking-tight text-zinc-100 md:text-5xl">
                    {{ $siteSettings->hero_title }}
                </h1>
                @if (filled($siteSettings->hero_subtitle))
                    <p class="mx-auto mt-8 max-w-xl text-lg leading-relaxed text-zinc-400 md:mx-0">
                        {{ $siteSettings->hero_subtitle }}
                    </p>
                @endif
                <div class="mt-10 flex flex-wrap items-center justify-center gap-4 md:justify-start">
                    @if (filled($siteSettings->resume_path))
                        <a
                            href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($siteSettings->resume_path) }}"
                            class="btn-premium-primary"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            VIEW RESUME
                        </a>
                    @else
                        <span
                            class="inline-flex cursor-not-allowed items-center justify-center rounded-full border border-dashed border-zinc-600 bg-zinc-900/40 px-6 py-3 text-sm font-semibold uppercase tracking-wide text-zinc-500"
                            title="Upload a resume in Site settings"
                        >
                            VIEW RESUME
                        </span>
                    @endif
                    <a href="#journey" class="btn-premium-secondary">
                        EXPLORE JOURNEY
                    </a>
                </div>
            </div>
            <div class="mx-auto w-full max-w-sm md:mx-0 md:max-w-none">
                <div class="aspect-[4/5] overflow-hidden rounded-3xl shadow-2xl shadow-indigo-950/20 ring-1 ring-zinc-700/50">
                    @if (filled($siteSettings->hero_image_path))
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($siteSettings->hero_image_path) }}"
                            alt=""
                            class="h-full w-full object-cover"
                            loading="eager"
                        />
                    @else
                        <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-zinc-800 to-zinc-900 text-sm text-zinc-500">
                            Add your photo in Site settings
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section id="expertise" class="scroll-mt-28 border-t border-zinc-800/80 px-5 py-24 md:px-8">
        <div class="mx-auto max-w-6xl">
            <h2 class="text-2xl font-semibold tracking-tight text-zinc-100">Expertise</h2>
            <p class="mt-3 max-w-2xl text-zinc-400">Skills grouped by focus area. Depth is shown as a simple proficiency scale.</p>

            @if ($skillsByCategory->isEmpty())
                <p class="mt-14 text-zinc-500">Skills will appear here once added in the admin panel.</p>
            @else
                {{-- All skills as direct grid children (no col-span-full headers): category labels live on each card so rows can be 3×2 on lg. --}}
                <div class="mt-14 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($skillsByCategory as $category => $skills)
                        @foreach ($skills as $skill)
                            <article class="flex min-h-[13.5rem] w-full min-w-0 flex-col rounded-2xl border border-zinc-800/80 bg-zinc-900/35 p-6 shadow-lg shadow-black/20 backdrop-blur-sm">
                                <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-zinc-500">{{ $category }}</p>
                                <div class="flex items-start justify-between gap-3">
                                    <span class="min-w-0 flex-1 text-base font-medium leading-snug text-zinc-100">{{ $skill->name }}</span>
                                    @if ($skill->is_featured)
                                        <span class="shrink-0 rounded-full bg-gradient-to-r from-indigo-600 to-violet-600 px-2.5 py-0.5 text-xs font-medium text-white">Featured</span>
                                    @endif
                                </div>
                                <div class="mt-auto w-full pt-5">
                                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-zinc-800">
                                        <div
                                            class="h-full rounded-full bg-gradient-to-r from-indigo-500 to-violet-500 transition-all"
                                            style="width: {{ min(100, max(0, (int) $skill->proficiency_level)) }}%"
                                        ></div>
                                    </div>
                                    <p class="mt-2 text-xs text-zinc-500">{{ $skill->proficiency_level }}% proficiency</p>
                                </div>
                            </article>
                        @endforeach
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section id="journey" class="scroll-mt-28 border-t border-zinc-800/80 px-5 py-24 md:px-8">
        <div class="mx-auto max-w-6xl">
            <h2 class="text-2xl font-semibold tracking-tight text-zinc-100">Journey</h2>
            <p class="mt-3 max-w-2xl text-zinc-400">Swipe or use the arrows to explore each role — credentials and academic context side by side.</p>

            @if ($experiences->isEmpty())
                <p class="mt-12 text-zinc-500">Experiences will appear here once published from the admin panel.</p>
            @else
                <div
                    class="relative mt-12"
                    x-data="{
                        scrollBySlide(dir) {
                            const el = this.$refs.journeyScroller;
                            if (!el) return;
                            el.scrollBy({ left: dir * el.clientWidth, behavior: 'smooth' });
                        },
                    }"
                >
                    <div
                        x-ref="journeyScroller"
                        class="flex snap-x snap-mandatory overflow-x-auto scroll-smooth pb-2 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
                        role="region"
                        aria-label="Experience carousel"
                    >
                        @foreach ($experiences as $experience)
                            <article
                                class="min-w-full shrink-0 snap-center px-1 sm:px-2"
                            >
                                <div
                                    class="flex min-h-[26rem] flex-col overflow-hidden rounded-2xl border border-zinc-800/80 bg-zinc-900/40 shadow-lg shadow-black/25 backdrop-blur-md lg:min-h-[22rem] lg:flex-row"
                                >
                                    <div class="flex flex-col border-b border-zinc-800/80 bg-zinc-950/50 lg:w-[42%] lg:border-b-0 lg:border-r lg:border-zinc-800/80">
                                        @if ($experience->image_path)
                                            <div class="relative flex flex-1 items-center justify-center p-6 lg:p-8">
                                                <img
                                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($experience->image_path) }}"
                                                    alt=""
                                                    class="max-h-64 w-full max-w-md rounded-xl border border-zinc-700/80 object-contain lg:max-h-80"
                                                    loading="lazy"
                                                />
                                            </div>
                                            @if ($experience->caption)
                                                <p class="border-t border-zinc-800/80 px-6 py-3 text-center text-xs text-zinc-400 lg:px-8">
                                                    {{ $experience->caption }}
                                                </p>
                                            @endif
                                        @else
                                            <div class="flex flex-1 items-center justify-center p-10 text-sm text-zinc-500">
                                                No certificate image for this entry
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex flex-1 flex-col justify-center p-6 sm:p-8 lg:w-[58%]">
                                        <div class="flex flex-col gap-1 sm:flex-row sm:items-baseline sm:justify-between sm:gap-4">
                                            <h3 class="text-xl font-semibold tracking-tight text-zinc-100">{{ $experience->title }}</h3>
                                            <p class="shrink-0 text-sm tabular-nums text-zinc-500">
                                                {{ $experience->start_date?->format('M Y') }}
                                                —
                                                {{ $experience->end_date ? $experience->end_date->format('M Y') : 'Present' }}
                                            </p>
                                        </div>
                                        <p class="mt-2 text-sm font-medium text-zinc-300">{{ $experience->organization }}</p>

                                        <div class="mt-5 max-h-[min(22rem,50vh)] overflow-y-auto pr-1 text-sm leading-relaxed text-zinc-400 [&_a]:font-medium [&_a]:text-indigo-400 [&_a]:underline [&_p+p]:mt-4 [&_ul]:mt-4 [&_ul]:list-disc [&_ul]:pl-5">
                                            {!! $experience->academic_justification !!}
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                        <button
                            type="button"
                            class="inline-flex h-12 w-12 items-center justify-center rounded-full border border-zinc-700 bg-zinc-900/60 text-zinc-200 shadow-md backdrop-blur-sm transition duration-300 hover:scale-105 hover:border-indigo-500/40 hover:shadow-[0_0_20px_rgba(99,102,241,0.35)] focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-400 focus-visible:ring-offset-2 focus-visible:ring-offset-zinc-950"
                            @click="scrollBySlide(-1)"
                            aria-label="Previous experience"
                        >
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                            </svg>
                        </button>
                        <button
                            type="button"
                            class="inline-flex h-12 w-12 items-center justify-center rounded-full border border-zinc-700 bg-zinc-900/60 text-zinc-200 shadow-md backdrop-blur-sm transition duration-300 hover:scale-105 hover:border-indigo-500/40 hover:shadow-[0_0_20px_rgba(99,102,241,0.35)] focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-400 focus-visible:ring-offset-2 focus-visible:ring-offset-zinc-950"
                            @click="scrollBySlide(1)"
                            aria-label="Next experience"
                        >
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </section>

    @php
        $techBadgeStyles = [
            'bg-indigo-500/15 text-indigo-200 ring-1 ring-indigo-400/25',
            'bg-sky-500/15 text-sky-200 ring-1 ring-sky-400/25',
            'bg-violet-500/15 text-violet-200 ring-1 ring-violet-400/25',
            'bg-emerald-500/15 text-emerald-200 ring-1 ring-emerald-400/25',
            'bg-rose-500/15 text-rose-200 ring-1 ring-rose-400/25',
            'bg-amber-500/15 text-amber-200 ring-1 ring-amber-400/25',
        ];
    @endphp

    <section id="showcase" class="scroll-mt-28 border-t border-zinc-800/80 px-5 py-24 md:px-8">
        <div class="mx-auto max-w-6xl">
            <h2 class="text-2xl font-semibold tracking-tight text-zinc-100">Showcase</h2>
            <p class="mt-3 max-w-2xl text-zinc-400">Selected technical work — architecture, stack, and links to code or live demos. No direct downloads.</p>

            @if ($projects->isEmpty())
                <div class="mt-14 rounded-2xl border border-dashed border-zinc-700 bg-zinc-900/30 px-8 py-16 text-center shadow-lg shadow-black/20">
                    <p class="text-sm font-medium text-zinc-300">Coming soon</p>
                    <p class="mx-auto mt-2 max-w-md text-sm text-zinc-500">Projects will appear here once they are published from the admin panel.</p>
                </div>
            @else
                <div class="mt-14 grid grid-cols-1 gap-8 md:grid-cols-2">
                    @foreach ($projects as $project)
                        <article class="flex flex-col overflow-hidden rounded-2xl border border-zinc-800/80 bg-zinc-900/35 shadow-lg shadow-black/25 backdrop-blur-sm">
                            <div class="aspect-[16/10] w-full bg-zinc-950/80">
                                @if ($project->featured_image_path)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($project->featured_image_path) }}"
                                        alt=""
                                        class="h-full w-full object-cover"
                                        loading="lazy"
                                    />
                                @else
                                    <div class="flex h-full min-h-[10rem] items-center justify-center text-sm text-zinc-500">
                                        Project image
                                    </div>
                                @endif
                            </div>
                            <div class="flex flex-1 flex-col p-6 sm:p-8">
                                <h3 class="text-lg font-semibold tracking-tight text-zinc-100">{{ $project->title }}</h3>
                                <div class="mt-3 flex-1 text-sm leading-relaxed text-zinc-400 [&_a]:font-medium [&_a]:text-indigo-400 [&_a]:underline [&_p+p]:mt-3 [&_ul]:mt-3 [&_ul]:list-disc [&_ul]:pl-5">
                                    {!! $project->description !!}
                                </div>
                                @if (! empty($project->tech_stack))
                                    <div class="mt-5 flex flex-wrap gap-2">
                                        @foreach (array_values($project->tech_stack) as $i => $tag)
                                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $techBadgeStyles[$i % count($techBadgeStyles)] }}">{{ $tag }}</span>
                                        @endforeach
                                    </div>
                                @endif
                                @if (filled($project->github_url) || filled($project->demo_url))
                                    <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-3 border-t border-zinc-800/80 pt-6">
                                        @if (filled($project->github_url))
                                            <a
                                                href="{{ $project->github_url }}"
                                                class="text-sm font-medium text-indigo-400 underline decoration-zinc-600 underline-offset-4 transition duration-300 hover:scale-105 hover:text-indigo-300 hover:shadow-[0_0_16px_rgba(99,102,241,0.35)]"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                            >View Code</a>
                                        @endif
                                        @if (filled($project->demo_url))
                                            <a
                                                href="{{ $project->demo_url }}"
                                                class="rounded-full border border-zinc-600 bg-zinc-900/50 px-4 py-2 text-sm font-medium text-zinc-200 transition duration-300 hover:scale-105 hover:border-indigo-500/40 hover:text-indigo-300 hover:shadow-[0_0_20px_rgba(99,102,241,0.4)]"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                            >Live Demo</a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            @if (filled(config('portfolio.linkedin_profile_url')))
                <p class="mt-12 text-center">
                    <a
                        href="{{ config('portfolio.linkedin_profile_url') }}"
                        class="btn-premium-secondary"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        Connect on LinkedIn
                    </a>
                </p>
            @endif
        </div>
    </section>

    <section id="connect" class="scroll-mt-28 border-t border-zinc-800/80 px-5 py-24 md:px-8">
        <div class="mx-auto max-w-xl">
            <h2 class="text-2xl font-semibold tracking-tight text-zinc-100">Connect</h2>
            <p class="mt-3 text-zinc-400">
                Send a short note — your message is stored securely and never displays your address publicly on this page.
            </p>

            <div class="mt-12 rounded-2xl border border-zinc-800/80 bg-zinc-900/35 p-8 shadow-xl shadow-black/25 backdrop-blur-xl">
                <livewire:contact-form />
            </div>

            @if (filled(config('portfolio.linkedin_profile_url')))
                <p class="mt-10 text-center text-sm text-zinc-500">
                    Prefer a network connection?
                    <a
                        href="{{ config('portfolio.linkedin_profile_url') }}"
                        class="font-medium text-indigo-400 underline-offset-4 transition hover:text-indigo-300 hover:drop-shadow-[0_0_8px_rgba(129,140,248,0.35)] hover:underline"
                        target="_blank"
                        rel="noopener noreferrer"
                    >Open LinkedIn</a>
                </p>
            @endif
        </div>
    </section>
@endsection
