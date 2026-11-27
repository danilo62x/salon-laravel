<x-layout.public :pageTitle="$pageTitle ?? null">
    {{-- ─── Hero ─────────────────────────────────────────────────────────── --}}
    <section class="relative overflow-hidden" x-data>
        <div class="absolute inset-0 -z-10 bg-gradient-to-br from-brand-50 via-white to-brand-100 dark:from-gray-900 dark:via-gray-dark dark:to-gray-900"></div>
        <div class="absolute -top-24 right-0 -z-10 h-80 w-80 rounded-full bg-brand-200/40 blur-3xl dark:bg-brand-500/10"></div>
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-24">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-themed bg-card-bg px-3 py-1 text-xs font-medium text-brand-600 dark:text-brand-400">
                    <x-icon name="sparkles" :size="14" /> <span x-text="$t('landing.hero.badge')"></span>
                </span>
                <h1 class="mt-5 text-4xl font-bold leading-tight text-heading sm:text-5xl" x-text="$t('landing.hero.title')"></h1>
                <p class="mt-5 max-w-xl text-lg text-muted" x-text="$t('landing.hero.subtitle')"></p>
                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('booking') }}"
                        class="flex h-12 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600">
                        <x-icon name="calendar" :size="18" /> <span x-text="$t('landing.hero.ctaPrimary')"></span>
                    </a>
                    <a href="{{ route('services') }}"
                        class="flex h-12 items-center gap-2 rounded-lg border border-themed px-6 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                        <x-icon name="scissors" :size="18" /> <span x-text="$t('landing.hero.ctaSecondary')"></span>
                    </a>
                </div>
                <p class="mt-4 text-sm text-muted" x-text="$t('landing.hero.note')"></p>
            </div>
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1600948836101-f9ffda59d250?w=800&h=640&fit=crop&q=70&auto=format" alt="Salão"
                    class="aspect-[5/4] w-full rounded-3xl object-cover shadow-theme-lg" loading="lazy" />
            </div>
        </div>
    </section>

    {{-- ─── Stats ────────────────────────────────────────────────────────── --}}
    @php($stats = [
        ['key' => 'landing.stats.clients', 'value' => '8k+'],
        ['key' => 'landing.stats.professionals', 'value' => '6'],
        ['key' => 'landing.stats.rating', 'value' => '4.9'],
        ['key' => 'landing.stats.years', 'value' => '12'],
    ])
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8" x-data>
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
            @foreach ($stats as $s)
                <div class="surface-card rounded-2xl border p-6 text-center">
                    <p class="text-3xl font-bold text-brand-600 dark:text-brand-400">{{ $s['value'] }}</p>
                    <p class="mt-1 text-sm text-muted" x-text="$t('{{ $s['key'] }}')"></p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ─── Featured services ────────────────────────────────────────────── --}}
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8" x-data>
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl font-bold text-heading" x-text="$t('landing.servicesTitle')"></h2>
            <p class="mt-3 text-muted" x-text="$t('landing.servicesSubtitle')"></p>
        </div>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (\App\Support\SlData::featuredServices(6) as $service)
                <x-sl.service-card :service="$service" />
            @endforeach
        </div>
        <div class="mt-8 text-center">
            <a href="{{ route('services') }}"
                class="inline-flex h-11 items-center gap-2 rounded-lg border border-themed px-6 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                <span x-text="$t('landing.viewAll')"></span> <x-icon name="arrow-right" :size="16" />
            </a>
        </div>
    </section>

    {{-- ─── Team ─────────────────────────────────────────────────────────── --}}
    <section class="bg-card-bg surface-card border-y border-themed" x-data>
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-bold text-heading" x-text="$t('landing.teamTitle')"></h2>
                <p class="mt-3 text-muted" x-text="$t('landing.teamSubtitle')"></p>
            </div>
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (array_slice(\App\Support\SlData::activeProfessionals(), 0, 4) as $professional)
                    <x-sl.professional-card :professional="$professional" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- ─── Gallery ──────────────────────────────────────────────────────── --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8" x-data>
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl font-bold text-heading" x-text="$t('landing.galleryTitle')"></h2>
            <p class="mt-3 text-muted" x-text="$t('landing.gallerySubtitle')"></p>
        </div>
        @php($beautyGal = ['1521590832167-7bcbfaa6381f','1562322140-8baeececf3df','1503951914875-452162b0f3f1','1604654894610-df63bc536371','1522337360788-8b13dee7a37e','1596755389378-c31d21fd1273'])
        <div class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @for ($i = 1; $i <= 6; $i++)
                <img src="https://images.unsplash.com/photo-{{ $beautyGal[$i-1] }}?w=400&h=400&fit=crop&q=70&auto=format" alt="Galeria {{ $i }}"
                    class="aspect-square w-full rounded-2xl object-cover transition hover:opacity-90" loading="lazy" />
            @endfor
        </div>
    </section>

    {{-- ─── How it works ─────────────────────────────────────────────────── --}}
    @php($steps = [
        ['icon' => 'scissors', 'key' => 'landing.how.step1'],
        ['icon' => 'calendar', 'key' => 'landing.how.step2'],
        ['icon' => 'check-circle', 'key' => 'landing.how.step3'],
    ])
    <section class="bg-card-bg surface-card border-y border-themed" x-data>
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-bold text-heading" x-text="$t('landing.how.title')"></h2>
            </div>
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @foreach ($steps as $i => $step)
                    <div class="rounded-2xl border border-themed bg-card-bg p-6 text-center">
                        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon name="{{ $step['icon'] }}" :size="26" />
                        </span>
                        <p class="mt-2 text-xs font-semibold text-brand-500">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</p>
                        <h3 class="mt-1 text-lg font-semibold text-heading" x-text="$t('{{ $step['key'] }}.title')"></h3>
                        <p class="mt-2 text-sm text-muted" x-text="$t('{{ $step['key'] }}.desc')"></p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ─── Testimonials ─────────────────────────────────────────────────── --}}
    @php($testimonials = ['t1', 't2', 't3'])
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8" x-data>
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl font-bold text-heading" x-text="$t('landing.testimonials.title')"></h2>
        </div>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ($testimonials as $i => $t)
                <figure class="surface-card rounded-2xl border p-6">
                    <div class="flex gap-1 text-warning-500">
                        @for ($s = 0; $s < 5; $s++)<x-icon name="star" :size="16" />@endfor
                    </div>
                    <blockquote class="mt-4 text-sm text-body" x-text="$t('landing.testimonials.{{ $t }}')"></blockquote>
                    <figcaption class="mt-5 flex items-center gap-3">
                        @php($ppl = ['1500648767791-00dcc994a43e','1494790108377-be9c29b29330','1507003211169-0a1dd7228f2d'])
                        <img src="https://images.unsplash.com/photo-{{ $ppl[$i % 3] }}?w=80&h=80&fit=crop&q=70&auto=format" alt="" class="h-10 w-10 rounded-full object-cover" loading="lazy" />
                        <span class="text-sm font-medium text-heading">Cliente {{ $i + 1 }}</span>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </section>

    {{-- ─── Hours & address ──────────────────────────────────────────────── --}}
    @php($hourRows = [
        ['day' => 'landing.hours.weekdays', 'time' => 'landing.hours.weekdaysTime'],
        ['day' => 'landing.hours.saturday', 'time' => 'landing.hours.saturdayTime'],
        ['day' => 'landing.hours.sunday', 'time' => 'landing.hours.sundayTime'],
    ])
    <section class="mx-auto max-w-7xl px-4 pb-14 sm:px-6 lg:px-8" x-data>
        <div class="grid gap-6 lg:grid-cols-2">
            <div class="surface-card rounded-2xl border p-6">
                <h3 class="flex items-center gap-2 text-lg font-semibold text-heading">
                    <x-icon name="clock" :size="20" class="text-brand-500" /> <span x-text="$t('landing.hours.title')"></span>
                </h3>
                <dl class="mt-4 divide-y divide-themed">
                    @foreach ($hourRows as $row)
                        <div class="flex items-center justify-between py-3 text-sm">
                            <dt class="text-body" x-text="$t('{{ $row['day'] }}')"></dt>
                            <dd class="font-medium text-heading" x-text="$t('{{ $row['time'] }}')"></dd>
                        </div>
                    @endforeach
                </dl>
                <p class="mt-4 flex items-center gap-2 text-sm text-muted">
                    <x-icon name="map-pin" :size="16" /> <span x-text="$t('landing.hours.address')"></span>
                </p>
            </div>
            <div class="overflow-hidden rounded-2xl border border-themed">
                <img src="https://images.unsplash.com/photo-1477959858617-67f85cf4f1df?w=800&h=400&fit=crop&q=70&auto=format" alt="Mapa" class="h-full min-h-56 w-full object-cover" loading="lazy" />
            </div>
        </div>
    </section>

    {{-- ─── CTA ──────────────────────────────────────────────────────────── --}}
    <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8" x-data>
        <div class="relative overflow-hidden rounded-3xl bg-brand-500 px-6 py-12 text-center text-white sm:px-12">
            <div class="absolute -top-16 -right-16 h-56 w-56 rounded-full bg-white/10 blur-2xl"></div>
            <h2 class="text-3xl font-bold" x-text="$t('landing.cta.title')"></h2>
            <p class="mx-auto mt-3 max-w-xl text-white/90" x-text="$t('landing.cta.subtitle')"></p>
            <a href="{{ route('booking') }}"
                class="mt-8 inline-flex h-12 items-center gap-2 rounded-lg bg-white px-6 text-sm font-semibold text-brand-600 transition hover:bg-brand-50">
                <x-icon name="calendar" :size="18" /> <span x-text="$t('landing.cta.button')"></span>
            </a>
        </div>
    </section>
</x-layout.public>
