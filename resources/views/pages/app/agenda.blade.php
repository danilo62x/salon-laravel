<x-layout.app :pageTitle="$pageTitle ?? null" :wide="true">
    <div x-data="agendaPage()">
        <x-app.page-header title="agenda.title" subtitle="agenda.subtitle">
            <x-slot:action>
                <div class="flex items-center gap-2">
                    <input type="date" x-model="day"
                        class="h-11 rounded-lg border border-themed bg-card-bg px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                    <button type="button" @click="day = todayKey()"
                        class="h-11 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                        x-text="$t('agenda.today')"></button>
                    <button type="button" @click="openCreate()"
                        class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                        <x-icon name="plus" :size="18" /> <span x-text="$t('agenda.newAppointment')"></span>
                    </button>
                </div>
            </x-slot:action>
        </x-app.page-header>

        <p class="mb-4 text-xs text-muted" x-text="$t('agenda.nowLine')"></p>

        {{-- Schedule grid by professional --}}
        <div class="surface-card overflow-x-auto rounded-2xl border">
            <div class="min-w-[720px]">
                {{-- header row --}}
                <div class="grid border-b border-themed" :style="`grid-template-columns: 64px repeat(${pros.length}, minmax(150px, 1fr))`">
                    <div class="p-3"></div>
                    <template x-for="p in pros" :key="p.id">
                        <div class="flex items-center gap-2 border-l border-themed p-3">
                            <img :src="p.avatar" alt="" class="h-8 w-8 rounded-full object-cover" />
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-heading" x-text="p.name"></p>
                                <p class="truncate text-xs text-muted" x-text="$t('specialties.' + p.specialty)"></p>
                            </div>
                        </div>
                    </template>
                </div>
                {{-- hour rows --}}
                <template x-for="hour in hours" :key="hour">
                    <div class="grid border-b border-themed last:border-b-0" :style="`grid-template-columns: 64px repeat(${pros.length}, minmax(150px, 1fr))`">
                        <div class="p-2 text-right text-xs text-muted" x-text="String(hour).padStart(2,'0') + ':00'"></div>
                        <template x-for="p in pros" :key="p.id">
                            <div class="relative min-h-14 border-l border-themed p-1">
                                <template x-for="a in apptsAt(p.id, hour)" :key="a.id">
                                    <button type="button" @click="selectAppt(a)"
                                        class="mb-1 block w-full rounded-lg border-l-4 px-2 py-1.5 text-left text-xs transition hover:shadow-theme-sm"
                                        :class="statusClasses(a.status)">
                                        <span class="block font-semibold text-heading" x-text="$time(a.datetime) + ' · ' + serviceName(a.serviceId)"></span>
                                        <span class="block truncate text-muted" x-text="clientName(a.clientId)"></span>
                                    </button>
                                </template>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </div>

        {{-- Appointment detail / action modal --}}
        <div x-show="selected" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="selected = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="selected = null"></div>
            <div class="surface-card relative w-full max-w-md rounded-2xl border p-6 shadow-theme-xl" x-show="selected" x-transition>
                <template x-if="selected">
                    <div>
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-heading" x-text="serviceName(selected.serviceId)"></h3>
                                <p class="text-sm text-muted" x-text="clientName(selected.clientId) + ' · ' + proName(selected.professionalId)"></p>
                            </div>
                            <button type="button" @click="selected = null" class="text-muted hover:text-heading"><x-icon name="x" :size="20" /></button>
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                            <div class="rounded-lg bg-gray-50 p-3 dark:bg-gray-900">
                                <p class="text-xs text-muted" x-text="$t('common.time')"></p>
                                <p class="font-medium text-heading" x-text="$datetime(selected.datetime)"></p>
                            </div>
                            <div class="rounded-lg bg-gray-50 p-3 dark:bg-gray-900">
                                <p class="text-xs text-muted" x-text="$t('common.price')"></p>
                                <p class="font-medium text-heading" x-text="$currency(selected.price)"></p>
                            </div>
                        </div>
                        <div class="mt-3"><x-sl.status-pill status="selected.status" /></div>

                        <div class="mt-5 flex flex-wrap gap-2">
                            <button type="button" x-show="selected.status === 'agendado'" @click="setStatus('confirmado')"
                                class="flex h-10 items-center gap-1.5 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                <x-icon name="check" :size="16" /> <span x-text="$t('agenda.actions.confirm')"></span>
                            </button>
                            <button type="button" x-show="!selected.commandId && selected.status !== 'cancelado' && selected.status !== 'concluido'" @click="startService()"
                                class="flex h-10 items-center gap-1.5 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                                <x-icon name="scissors" :size="16" /> <span x-text="$t('agenda.actions.start')"></span>
                            </button>
                            <a x-show="selected.commandId" :href="'{{ route('app.commands') }}'"
                                class="flex h-10 items-center gap-1.5 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                <x-icon name="receipt" :size="16" /> <span x-text="$t('agenda.actions.viewCommand')"></span>
                            </a>
                            <button type="button" x-show="selected.status !== 'cancelado' && selected.status !== 'concluido'" @click="setStatus('cancelado')"
                                class="flex h-10 items-center gap-1.5 rounded-lg border border-themed px-4 text-sm font-medium text-error-600 transition hover:bg-error-50 dark:hover:bg-error-500/10">
                                <x-icon name="x" :size="16" /> <span x-text="$t('agenda.actions.cancel')"></span>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- Create appointment modal --}}
        <div x-show="creating" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="creating = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="creating = false"></div>
            <form @submit.prevent="create()" class="surface-card relative w-full max-w-md rounded-2xl border p-6 shadow-theme-xl" x-show="creating" x-transition>
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-heading" x-text="$t('agenda.modal.createTitle')"></h3>
                    <button type="button" @click="creating = false" class="text-muted hover:text-heading"><x-icon name="x" :size="20" /></button>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('agenda.modal.client')"></label>
                        <select x-model.number="form.clientId" required class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                            <template x-for="c in $store.salon.clients" :key="c.id"><option :value="c.id" x-text="c.name"></option></template>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('agenda.modal.service')"></label>
                        <select x-model.number="form.serviceId" required class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                            <template x-for="s in $store.salon.services.filter(x => x.active)" :key="s.id"><option :value="s.id" x-text="s.name"></option></template>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('agenda.modal.professional')"></label>
                        <select x-model.number="form.professionalId" required class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                            <template x-for="p in pros" :key="p.id"><option :value="p.id" x-text="p.name"></option></template>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('agenda.modal.date')"></label>
                            <input type="date" x-model="form.date" required class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('agenda.modal.time')"></label>
                            <input type="time" x-model="form.time" required class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                        </div>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" @click="creating = false" class="h-11 rounded-lg border border-themed px-5 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                    <button type="submit" class="h-11 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            function agendaPage() {
                return {
                    day: window.slHelpers.ymd(new Date()),
                    selected: null,
                    creating: false,
                    hours: Array.from({ length: 14 }, (_, i) => 8 + i), // 08:00 .. 21:00
                    form: { clientId: null, serviceId: null, professionalId: null, date: '', time: '09:00' },

                    todayKey() { return window.slHelpers.ymd(new Date()); },
                    get pros() { return $store.salon.professionals.filter((p) => p.active); },
                    get dayAppts() { return window.slHelpers.appointmentsForDay($store.salon.appointments, this.day); },
                    apptsAt(proId, hour) {
                        return this.dayAppts.filter((a) => {
                            if (a.professionalId !== proId) return false;
                            return new Date(a.datetime).getHours() === hour;
                        });
                    },
                    serviceName(id) { return $store.salon.serviceById(id)?.name ?? '—'; },
                    clientName(id) { return $store.salon.clientById(id)?.name ?? '—'; },
                    proName(id) { return $store.salon.professionalById(id)?.name ?? '—'; },
                    statusClasses(status) {
                        return {
                            agendado: 'border-blue-light-500 bg-blue-light-50 dark:bg-blue-light-500/10',
                            confirmado: 'border-brand-500 bg-brand-50 dark:bg-brand-500/10',
                            em_atendimento: 'border-warning-500 bg-warning-50 dark:bg-warning-500/10',
                            concluido: 'border-success-500 bg-success-50 dark:bg-success-500/10',
                            cancelado: 'border-error-500 bg-error-50 opacity-60 dark:bg-error-500/10',
                        }[status] || 'border-themed';
                    },
                    selectAppt(a) { this.selected = a; },
                    setStatus(status) {
                        if (!this.selected) return;
                        $store.salon.setAppointmentStatus(this.selected.id, status);
                        this.selected = $store.salon.appointments.find((x) => x.id === this.selected.id);
                    },
                    startService() {
                        if (!this.selected) return;
                        const cmd = $store.salon.openCommand(this.selected.clientId, this.selected.professionalId, this.selected.id);
                        // also add the appointment's service to the new command
                        $store.salon.addCommandItem(cmd.id, 'servico', this.selected.serviceId, 1);
                        $store.ui.notifySuccess(this.$t('agenda.startedCommand', { code: cmd.code }));
                        this.selected = $store.salon.appointments.find((x) => x.id === this.selected.id);
                    },
                    openCreate() {
                        this.form = {
                            clientId: $store.salon.clients[0]?.id ?? null,
                            serviceId: $store.salon.services.find((s) => s.active)?.id ?? null,
                            professionalId: this.pros[0]?.id ?? null,
                            date: this.day,
                            time: '09:00',
                        };
                        this.creating = true;
                    },
                    create() {
                        const svc = $store.salon.serviceById(this.form.serviceId);
                        if (!svc) return;
                        const [h, m] = this.form.time.split(':').map(Number);
                        const dt = window.slHelpers.dateFromYmd(this.form.date);
                        dt.setHours(h, m, 0, 0);
                        $store.salon.bookAppointment({
                            serviceId: this.form.serviceId,
                            professionalId: this.form.professionalId,
                            clientId: this.form.clientId,
                            datetime: dt.toISOString(),
                            duration: svc.duration,
                            price: svc.price,
                            status: 'agendado',
                            notes: '',
                        });
                        this.creating = false;
                        $store.ui.notifySuccess(this.$t('agenda.modal.created'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
