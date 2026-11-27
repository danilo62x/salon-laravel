<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8"
        x-data="bookingWizard(@js(request('servico')))">
        <div class="mb-10 text-center">
            <h1 class="text-title-sm font-bold text-heading" x-text="$t('booking.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('booking.subtitle')"></p>
        </div>

        {{-- Step indicator --}}
        <div class="mb-8">
            <ol class="flex items-center justify-between">
                <template x-for="(key, i) in stepKeys" :key="key">
                    <li class="flex flex-1 items-center" :class="i < stepKeys.length - 1 ? '' : 'flex-none'">
                        <button type="button" @click="i <= maxReached && setStep(i)"
                            class="flex items-center gap-2"
                            :class="i <= maxReached ? 'cursor-pointer' : 'cursor-default'">
                            <span class="flex h-9 w-9 items-center justify-center rounded-full text-sm font-semibold transition"
                                :class="i < step ? 'bg-success-500 text-white' : i === step ? 'bg-brand-500 text-white' : 'border border-themed text-muted'">
                                <template x-if="i < step"><x-icon name="check" :size="16" stroke-width="2.5" /></template>
                                <span x-show="i >= step" x-text="i + 1"></span>
                            </span>
                            <span class="hidden text-sm font-medium sm:block"
                                :class="i === step ? 'text-heading' : 'text-muted'"
                                x-text="$t(key)"></span>
                        </button>
                        <span x-show="i < stepKeys.length - 1" class="mx-2 h-px flex-1"
                            :class="i < step ? 'bg-success-500' : 'bg-themed'" style="background-color: currentColor"></span>
                    </li>
                </template>
            </ol>
        </div>

        {{-- Step 0 — service --}}
        <div x-show="step === 0" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <template x-for="s in activeServices" :key="s.id">
                <button type="button" @click="setService(s.id); next()"
                    class="surface-card group flex flex-col overflow-hidden rounded-2xl border text-left transition hover:shadow-theme-md"
                    :class="serviceId === s.id ? 'ring-2 ring-brand-500' : ''">
                    <div class="relative h-36 overflow-hidden">
                        <img :src="s.photo" :alt="s.name" class="h-full w-full object-cover transition duration-300 group-hover:scale-105" loading="lazy" />
                        <span class="absolute left-3 top-3 inline-flex items-center rounded-full bg-brand-500 px-2.5 py-1 text-xs font-medium text-white"
                            x-text="$t('categories.' + s.category)"></span>
                    </div>
                    <div class="flex flex-1 flex-col p-4">
                        <h3 class="text-sm font-semibold text-heading" x-text="s.name"></h3>
                        <div class="mt-3 flex items-center justify-between text-sm text-muted">
                            <span class="inline-flex items-center gap-1.5"><x-icon name="clock" :size="14" /> <span x-text="$slH('formatDuration', s.duration)"></span></span>
                            <span class="font-semibold text-brand-600 dark:text-brand-400" x-text="$currency(s.price)"></span>
                        </div>
                    </div>
                </button>
            </template>
        </div>

        {{-- Step 1 — professional --}}
        <div x-show="step === 1" class="grid gap-4 sm:grid-cols-2">
            <p x-show="eligiblePros.length === 0" class="text-sm text-muted" x-text="$t('booking.noProfessionals')"></p>
            <template x-for="p in eligiblePros" :key="p.id">
                <button type="button" @click="setProfessional(p.id)"
                    class="surface-card flex items-center gap-4 rounded-2xl border p-4 text-left transition hover:shadow-theme-md"
                    :class="professionalId === p.id ? 'ring-2 ring-brand-500' : ''">
                    <img :src="p.avatar" :alt="p.name" class="h-14 w-14 rounded-full object-cover" loading="lazy" />
                    <div class="flex-1">
                        <h3 class="text-sm font-semibold text-heading" x-text="p.name"></h3>
                        <p class="text-xs font-medium text-brand-600 dark:text-brand-400" x-text="$t('specialties.' + p.specialty)"></p>
                        <p class="mt-1 inline-flex items-center gap-1 text-xs text-warning-500"><x-icon name="star" :size="12" /> <span x-text="p.rating.toFixed(1)"></span></p>
                    </div>
                    <template x-if="professionalId === p.id"><span class="text-brand-500"><x-icon name="check-circle" :size="22" /></span></template>
                </button>
            </template>
        </div>

        {{-- Step 2 — date + time --}}
        <div x-show="step === 2" class="grid gap-8 lg:grid-cols-2">
            <div class="surface-card rounded-2xl border p-5">
                <h4 class="mb-4 text-sm font-semibold text-heading" x-text="$t('common.date')"></h4>
                <div class="grid grid-cols-3 gap-2 sm:grid-cols-4">
                    <template x-for="d in dayOptions" :key="d.key">
                        <button type="button" @click="setDate(d.key)"
                            class="flex flex-col items-center rounded-xl border px-2 py-3 text-center transition"
                            :class="date === d.key ? 'border-brand-500 bg-brand-50 dark:bg-brand-500/15' : 'border-themed hover:bg-gray-50 dark:hover:bg-gray-800'">
                            <span class="text-[11px] uppercase text-muted" x-text="d.weekday"></span>
                            <span class="text-lg font-bold text-heading" x-text="d.day"></span>
                            <span class="text-[11px] text-muted" x-text="d.month"></span>
                        </button>
                    </template>
                </div>
            </div>
            <div class="surface-card rounded-2xl border p-5">
                <h4 class="mb-4 text-sm font-semibold text-heading" x-text="date ? $t('booking.pickTime') : $t('booking.pickDateFirst')"></h4>
                <template x-if="date && slots.length === 0">
                    <p class="text-sm text-muted" x-text="$t('booking.noSlotsDesc')"></p>
                </template>
                <div x-show="date && slots.length" class="grid grid-cols-3 gap-2 sm:grid-cols-4">
                    <template x-for="slot in slots" :key="slot.start">
                        <button type="button" :disabled="!slot.available" @click="setTime(slot.label)"
                            class="rounded-lg border px-2 py-2 text-sm font-medium transition"
                            :class="time === slot.label ? 'border-brand-500 bg-brand-500 text-white' : slot.available ? 'border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800' : 'border-themed text-gray-300 line-through dark:text-gray-600'"
                            x-text="slot.label"></button>
                    </template>
                </div>
            </div>
        </div>

        {{-- Step 3 — contact details --}}
        <form x-show="step === 3" @submit.prevent="finalize()" class="mx-auto max-w-lg space-y-5">
            <div>
                <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('booking.fields.name')"></label>
                <input type="text" x-model="contact.name" required :placeholder="$t('booking.fields.namePlaceholder')"
                    class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('booking.fields.email')"></label>
                <input type="email" x-model="contact.email" required placeholder="email@exemplo.com"
                    class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('booking.fields.phone')"></label>
                <input type="text" x-model="contact.phone" required placeholder="+55 11 90000-0000"
                    class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('booking.fields.notes')"></label>
                <textarea x-model="contact.notes" rows="3" :placeholder="$t('booking.fields.notesPlaceholder')"
                    class="w-full rounded-lg border border-themed bg-gray-50 p-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900"></textarea>
            </div>
            <div class="flex items-center justify-between gap-3 pt-2">
                <button type="button" @click="back()" class="inline-flex h-11 items-center gap-2 rounded-lg border border-themed px-5 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                    <x-icon name="chevron-left" :size="16" /> <span x-text="$t('common.back')"></span>
                </button>
                <button type="submit" class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600">
                    <span x-text="$t('booking.confirm')"></span> <x-icon name="check" :size="16" stroke-width="2.5" />
                </button>
            </div>
        </form>

        {{-- Step 4 — confirmation --}}
        <div x-show="step === 4" class="mx-auto max-w-lg text-center">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-success-50 text-success-600 dark:bg-success-500/15">
                <x-icon name="check-circle" :size="34" />
            </span>
            <h3 class="mt-5 text-xl font-bold text-heading" x-text="$t('booking.confirmedTitle')"></h3>
            <p class="mt-2 text-sm text-muted" x-text="$t('booking.confirmedDesc')"></p>
            <div class="surface-card mt-6 rounded-2xl border p-5 text-left text-sm">
                <div class="flex justify-between gap-3 py-1"><span class="text-muted" x-text="$t('booking.steps.service')"></span><span class="text-right font-medium text-heading" x-text="service?.name"></span></div>
                <div class="flex justify-between gap-3 py-1"><span class="text-muted" x-text="$t('booking.steps.professional')"></span><span class="text-right font-medium text-heading" x-text="pro?.name"></span></div>
                <div class="flex justify-between gap-3 py-1"><span class="text-muted" x-text="$t('common.date')"></span><span class="text-right font-medium text-heading" x-text="date ? $date(date + 'T00:00:00') : ''"></span></div>
                <div class="flex justify-between gap-3 py-1"><span class="text-muted" x-text="$t('common.time')"></span><span class="text-right font-medium text-heading" x-text="time + ' · ' + (service ? $slH('formatDuration', service.duration) : '')"></span></div>
                <div class="mt-3 flex items-center justify-between border-t border-themed pt-3 text-base font-bold text-heading">
                    <span x-text="$t('common.total')"></span>
                    <span x-text="service ? $currency(service.price) : ''"></span>
                </div>
            </div>
            <a href="{{ route('home') }}" @click="reset()"
                class="mt-6 inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600"
                x-text="$t('booking.newBooking')"></a>
        </div>

        {{-- Footer nav for steps 0-2 --}}
        <div x-show="step < 3" class="mt-8 flex items-center justify-between gap-3">
            <button type="button" @click="back()" :disabled="step === 0"
                class="inline-flex h-11 items-center gap-2 rounded-lg border border-themed px-5 text-sm font-medium text-body transition hover:bg-gray-50 disabled:opacity-40 dark:hover:bg-gray-800">
                <x-icon name="chevron-left" :size="16" /> <span x-text="$t('common.back')"></span>
            </button>
            <button type="button" @click="next()" :disabled="!canNext"
                class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-40">
                <span x-text="$t('common.continue')"></span> <x-icon name="arrow-right" :size="16" />
            </button>
        </div>
    </div>

    @push('scripts')
    <script>
        function bookingWizard(prefillSlug) {
            return {
                stepKeys: [
                    'booking.steps.service',
                    'booking.steps.professional',
                    'booking.steps.datetime',
                    'booking.steps.details',
                    'booking.steps.confirm',
                ],
                maxReached: 0,

                init() {
                    // Prefill from a ?servico=<slug> deep link.
                    if (prefillSlug) {
                        const svc = this.$store.salon.services.find((s) => s.slug === prefillSlug);
                        if (svc) {
                            this.$store.booking.setService(svc.id);
                            if (this.step === 0) this.$store.booking.setStep(1);
                        }
                    }
                    this.maxReached = this.step;
                    this.$watch('step', (v) => { if (v > this.maxReached) this.maxReached = v; });
                },

                // Proxy the booking store reactively.
                get step() { return this.$store.booking.step; },
                get serviceId() { return this.$store.booking.serviceId; },
                get professionalId() { return this.$store.booking.professionalId; },
                get date() { return this.$store.booking.date; },
                get time() { return this.$store.booking.time; },
                get contact() { return this.$store.booking.contact; },

                setStep(i) { this.$store.booking.setStep(i); },
                next() { this.$store.booking.next(); },
                back() { this.$store.booking.back(); },
                setService(id) { this.$store.booking.setService(id); },
                setProfessional(id) { this.$store.booking.setProfessional(id); },
                setDate(d) { this.$store.booking.setDate(d); },
                setTime(tm) { this.$store.booking.setTime(tm); },
                reset() { this.$store.booking.reset(); },

                get activeServices() { return this.$store.salon.services.filter((s) => s.active); },
                get service() { return this.serviceId != null ? this.$store.salon.serviceById(this.serviceId) : null; },
                get pro() { return this.professionalId != null ? this.$store.salon.professionalById(this.professionalId) : null; },
                get eligiblePros() {
                    if (this.serviceId == null) return [];
                    return window.slHelpers.professionalsForService(this.$store.salon.professionals, this.serviceId);
                },
                get slots() {
                    if (!this.service || !this.pro || !this.date) return [];
                    return window.slHelpers.generateSlots(this.pro, this.service, this.date, this.$store.salon.appointments);
                },
                get dayOptions() {
                    const out = [];
                    const wd = window.I18n.t('calendar.weekdays');
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);
                    for (let i = 0; i < 12; i++) {
                        const d = new Date(today);
                        d.setDate(d.getDate() + i);
                        out.push({
                            key: window.slHelpers.ymd(d),
                            weekday: Array.isArray(wd) ? wd[d.getDay()] : '',
                            day: d.getDate(),
                            month: d.toLocaleDateString(window.I18n.lang, { month: 'short' }),
                        });
                    }
                    return out;
                },
                get canNext() {
                    return (
                        (this.step === 0 && this.serviceId != null) ||
                        (this.step === 1 && this.professionalId != null) ||
                        (this.step === 2 && this.date != null && this.time != null) ||
                        this.step >= 3
                    );
                },

                finalize() {
                    const c = this.contact;
                    if (!this.service || !this.pro || !this.date || !this.time) return;
                    const existing = this.$store.salon.clients.find((cl) => cl.email.toLowerCase() === (c.email || '').toLowerCase());
                    const client = existing ?? this.$store.salon.addClient({ name: c.name, email: c.email, phone: c.phone, notes: c.notes });
                    const [h, m] = this.time.split(':').map(Number);
                    const dt = window.slHelpers.dateFromYmd(this.date);
                    dt.setHours(h, m, 0, 0);
                    this.$store.salon.bookAppointment({
                        serviceId: this.service.id,
                        professionalId: this.pro.id,
                        clientId: client.id,
                        datetime: dt.toISOString(),
                        duration: this.service.duration,
                        price: this.service.price,
                        status: 'agendado',
                        notes: c.notes,
                    });
                    this.$store.ui.notifySuccess(this.$t('booking.success'));
                    this.next();
                },
            };
        }
    </script>
    @endpush
</x-layout.public>
