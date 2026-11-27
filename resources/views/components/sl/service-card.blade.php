@props(['service'])
{{-- Server-rendered service card for the public site (mirrors salon/react sl/ServiceCard). --}}
<div class="surface-card group flex flex-col overflow-hidden rounded-2xl border transition hover:shadow-theme-md" x-data>
    <div class="relative h-44 overflow-hidden">
        <img src="{{ $service['photo'] }}" alt="{{ $service['name'] }}"
            class="h-full w-full object-cover transition duration-300 group-hover:scale-105" loading="lazy" />
        <div class="absolute left-3 top-3">
            <span class="inline-flex items-center rounded-full bg-brand-500 px-2.5 py-1 text-xs font-medium text-white"
                x-text="$t('categories.{{ $service['category'] }}')"></span>
        </div>
    </div>
    <div class="flex flex-1 flex-col p-5">
        <h3 class="text-base font-semibold text-heading">{{ $service['name'] }}</h3>
        <p class="mt-1 line-clamp-2 text-sm text-muted">{{ $service['description'] }}</p>
        <div class="mt-4 flex items-center gap-4 text-sm text-muted">
            <span class="inline-flex items-center gap-1.5">
                <x-icon name="clock" :size="15" /> {{ $service['duration'] }} <span x-text="$t('common.minutes')"></span>
            </span>
            <span class="font-semibold text-brand-600 dark:text-brand-400" x-text="$currency({{ $service['price'] }})"></span>
        </div>
        <div class="mt-5 flex-1"></div>
        <a href="{{ route('booking') }}?servico={{ $service['slug'] }}"
            class="flex h-10 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
            <x-icon name="calendar" :size="16" /> <span x-text="$t('services.book')"></span>
        </a>
    </div>
</div>
