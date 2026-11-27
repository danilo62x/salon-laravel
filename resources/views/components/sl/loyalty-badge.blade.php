@props(['points'])
{{-- Loyalty tier badge — $points is an Alpine expression (number of points).
     Tiers: <200 bronze, <500 prata, else ouro. Mirrors salon/react sl/LoyaltyBadge. --}}
<span x-data="{ get tier() { const p = ({{ $points }}) || 0; return p >= 500 ? 'gold' : p >= 200 ? 'silver' : 'bronze'; } }"
    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
    :class="{
        'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-400': tier === 'gold',
        'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300': tier === 'silver',
        'bg-orange-100 text-orange-700 dark:bg-orange-500/15 dark:text-orange-400': tier === 'bronze',
    }">
    <x-icon name="award" :size="13" />
    <span x-text="$t('loyalty.' + tier)"></span>
    <span class="opacity-70" x-text="(({{ $points }}) || 0) + ' ' + $t('loyalty.points')"></span>
</span>
