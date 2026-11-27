@props(['payment'])
{{-- Payment-method pill — $payment is an Alpine expression evaluating to
     dinheiro | cartao | pix. Mirrors salon/react payment labels. --}}
<span x-data
    class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600 dark:bg-gray-800 dark:text-gray-300">
    <template x-if="({{ $payment }}) === 'dinheiro'"><x-icon name="banknote" :size="13" /></template>
    <template x-if="({{ $payment }}) === 'cartao'"><x-icon name="credit-card" :size="13" /></template>
    <template x-if="({{ $payment }}) === 'pix'"><x-icon name="pix" :size="13" /></template>
    <span x-text="$t('payment.' + ({{ $payment }}))"></span>
</span>
