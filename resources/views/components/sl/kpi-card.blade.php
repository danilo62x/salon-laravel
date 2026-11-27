@props([
    'labelKey' => '',
    'value' => '0',
    'icon' => 'activity',
    'tone' => 'brand',
])
@php($tones = [
    'brand' => 'bg-brand-50 text-brand-500 dark:bg-brand-500/15',
    'success' => 'bg-success-50 text-success-500 dark:bg-success-500/15',
    'warning' => 'bg-warning-50 text-warning-500 dark:bg-warning-500/15',
    'info' => 'bg-blue-light-50 text-blue-light-500 dark:bg-blue-light-500/15',
])
{{-- Dashboard KPI card. $value is an Alpine expression. Mirrors salon/react sl/KpiCard. --}}
<div class="surface-card rounded-2xl border p-5" x-data>
    <div class="flex items-center justify-between">
        <span class="flex h-11 w-11 items-center justify-center rounded-xl {{ $tones[$tone] ?? $tones['brand'] }}">
            <x-icon name="{{ $icon }}" :size="22" />
        </span>
    </div>
    <p class="mt-4 text-2xl font-bold text-heading" x-text="{{ $value }}"></p>
    <p class="mt-1 text-sm text-muted" x-text="$t('{{ $labelKey }}')"></p>
</div>
