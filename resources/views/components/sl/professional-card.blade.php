@props(['professional'])
{{-- Server-rendered professional card (mirrors salon/react sl/ProfessionalCard). --}}
<div class="surface-card flex flex-col items-center rounded-2xl border p-6 text-center" x-data>
    <div class="relative">
        <img src="{{ $professional['avatar'] }}" alt="{{ $professional['name'] }}"
            class="h-24 w-24 rounded-full object-cover ring-4 ring-brand-50 dark:ring-brand-500/10" loading="lazy" />
        <span class="absolute -bottom-1 right-0 inline-flex items-center gap-1 rounded-full bg-warning-50 px-2 py-0.5 text-xs font-semibold text-warning-600 dark:bg-warning-500/15">
            <x-icon name="star" :size="12" /> {{ number_format($professional['rating'], 1) }}
        </span>
    </div>
    <h3 class="mt-4 text-base font-semibold text-heading">{{ $professional['name'] }}</h3>
    <p class="text-sm font-medium text-brand-600 dark:text-brand-400" x-text="$t('specialties.{{ $professional['specialty'] }}')"></p>
    <p class="mt-2 line-clamp-3 text-sm text-muted">{{ $professional['bio'] }}</p>
    <a href="{{ route('booking') }}"
        class="mt-5 flex h-10 w-full items-center justify-center gap-2 rounded-lg border border-themed text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
        <x-icon name="calendar" :size="16" /> <span x-text="$t('nav.book')"></span>
    </a>
</div>
