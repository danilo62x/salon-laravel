@props(['status'])
{{-- Appointment status pill — $status is an Alpine expression evaluating to one of
     agendado | confirmado | em_atendimento | concluido | cancelado.
     Mirrors salon/react sl/StatusPill. --}}
<span x-data
    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
    :class="{
        'bg-blue-light-50 text-blue-light-600 dark:bg-blue-light-500/15 dark:text-blue-light-400': ({{ $status }}) === 'agendado',
        'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400': ({{ $status }}) === 'confirmado',
        'bg-warning-50 text-warning-600 dark:bg-warning-500/15 dark:text-warning-500': ({{ $status }}) === 'em_atendimento',
        'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500': ({{ $status }}) === 'concluido',
        'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500': ({{ $status }}) === 'cancelado',
    }">
    <span class="h-1.5 w-1.5 rounded-full"
        :class="{
            'bg-blue-light-500': ({{ $status }}) === 'agendado',
            'bg-brand-500': ({{ $status }}) === 'confirmado',
            'bg-warning-500': ({{ $status }}) === 'em_atendimento',
            'bg-success-500': ({{ $status }}) === 'concluido',
            'bg-error-500': ({{ $status }}) === 'cancelado',
        }"></span>
    <span x-text="$t('appointmentStatuses.' + ({{ $status }}))"></span>
</span>
