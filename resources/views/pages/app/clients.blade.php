<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="clientsPage()">
        <x-app.page-header title="clients.title" subtitle="clients.subtitle">
            <x-slot:action>
                <button type="button" @click="openCreate()"
                    class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="18" /> <span x-text="$t('clients.new')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <div class="mb-4 relative max-w-sm">
            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="search" :size="18" /></span>
            <input type="text" x-model="query" :placeholder="$t('common.search')"
                class="h-11 w-full rounded-lg border border-themed bg-card-bg pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
        </div>

        <div class="surface-card overflow-x-auto rounded-2xl border">
            <table class="w-full min-w-[680px] text-sm">
                <thead>
                    <tr class="border-b border-themed text-left text-xs uppercase tracking-wide text-muted">
                        <th class="px-4 py-3" x-text="$t('clients.cols.client')"></th>
                        <th class="px-4 py-3" x-text="$t('clients.cols.contact')"></th>
                        <th class="px-4 py-3" x-text="$t('clients.cols.loyalty')"></th>
                        <th class="px-4 py-3" x-text="$t('clients.cols.since')"></th>
                        <th class="px-4 py-3 text-right" x-text="$t('common.actions')"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-themed">
                    <template x-for="c in filtered" :key="c.id">
                        <tr class="cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-800" @click="openFicha(c)">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <img :src="c.avatar" alt="" class="h-10 w-10 rounded-full object-cover" />
                                    <span class="font-medium text-heading" x-text="c.name"></span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-muted"><span x-text="c.email"></span><br><span class="text-xs" x-text="c.phone"></span></td>
                            <td class="px-4 py-3"><x-sl.loyalty-badge points="c.points" /></td>
                            <td class="px-4 py-3 text-muted" x-text="$date(c.since + 'T00:00:00')"></td>
                            <td class="px-4 py-3 text-right"><button type="button" @click.stop="openFicha(c)" class="text-muted hover:text-brand-500"><x-icon name="eye" :size="16" /></button></td>
                        </tr>
                    </template>
                    <template x-if="filtered.length === 0">
                        <tr><td colspan="5" class="px-4 py-10 text-center text-muted" x-text="$t('common.noResults')"></td></tr>
                    </template>
                </tbody>
            </table>
        </div>

        {{-- Ficha drawer --}}
        <div x-show="ficha" x-cloak class="fixed inset-0 z-[80]" @keydown.escape.window="ficha = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="ficha = null"></div>
            <div class="surface-card absolute right-0 top-0 h-full w-full max-w-md overflow-y-auto border-l p-6 shadow-theme-xl"
                x-show="ficha" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0">
                <template x-if="ficha">
                    <div>
                        <div class="flex items-start justify-between">
                            <h3 class="text-lg font-semibold text-heading" x-text="$t('clients.ficha.title')"></h3>
                            <button type="button" @click="ficha = null" class="text-muted hover:text-heading"><x-icon name="x" :size="20" /></button>
                        </div>
                        <div class="mt-5 flex items-center gap-4">
                            <img :src="ficha.avatar" alt="" class="h-16 w-16 rounded-full object-cover" />
                            <div>
                                <p class="text-base font-semibold text-heading" x-text="ficha.name"></p>
                                <p class="text-sm text-muted" x-text="ficha.email"></p>
                                <p class="text-sm text-muted" x-text="ficha.phone"></p>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center justify-between rounded-xl bg-brand-50 p-4 dark:bg-brand-500/10">
                            <div>
                                <p class="text-xs text-muted" x-text="$t('clients.ficha.loyalty')"></p>
                                <p class="text-2xl font-bold text-heading" x-text="ficha.points + ' ' + $t('loyalty.points')"></p>
                            </div>
                            <x-sl.loyalty-badge points="ficha.points" />
                        </div>
                        <p x-show="ficha.notes" class="mt-3 rounded-lg bg-gray-50 p-3 text-sm text-muted dark:bg-gray-900" x-text="ficha.notes"></p>

                        <h4 class="mt-6 text-sm font-semibold text-heading" x-text="$t('clients.ficha.history')"></h4>
                        <template x-if="history.length === 0">
                            <p class="mt-2 text-sm text-muted" x-text="$t('clients.ficha.noHistory')"></p>
                        </template>
                        <div class="mt-2 divide-y divide-themed">
                            <template x-for="a in history" :key="a.id">
                                <div class="flex items-center gap-3 py-3">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="scissors" :size="16" /></span>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-heading" x-text="serviceName(a.serviceId)"></p>
                                        <p class="text-xs text-muted" x-text="$datetime(a.datetime) + ' · ' + proName(a.professionalId)"></p>
                                    </div>
                                    <x-sl.status-pill status="a.status" />
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- New client modal --}}
        <div x-show="modal" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="modal = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="modal = false"></div>
            <form @submit.prevent="save()" class="surface-card relative w-full max-w-md rounded-2xl border p-6 shadow-theme-xl" x-show="modal" x-transition>
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-heading" x-text="$t('clients.new')"></h3>
                    <button type="button" @click="modal = false" class="text-muted hover:text-heading"><x-icon name="x" :size="20" /></button>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('clients.fields.name')"></label>
                        <input type="text" x-model="form.name" required class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('clients.fields.email')"></label>
                        <input type="email" x-model="form.email" required class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('clients.fields.phone')"></label>
                        <input type="text" x-model="form.phone" required class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('clients.fields.notes')"></label>
                        <textarea x-model="form.notes" rows="2" class="w-full rounded-lg border border-themed bg-card-bg p-3 text-sm text-body outline-none focus:border-brand-300 focus-ring"></textarea>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" @click="modal = false" class="h-11 rounded-lg border border-themed px-5 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                    <button type="submit" class="h-11 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            function clientsPage() {
                return {
                    query: '',
                    ficha: null,
                    modal: false,
                    form: { name: '', email: '', phone: '', notes: '' },

                    get filtered() { return window.slHelpers.filterClients($store.salon.clients, this.query); },
                    get history() {
                        if (!this.ficha) return [];
                        return window.slHelpers.appointmentsForClient($store.salon.appointments, this.ficha.id);
                    },
                    serviceName(id) { return $store.salon.serviceById(id)?.name ?? '—'; },
                    proName(id) { return $store.salon.professionalById(id)?.name ?? '—'; },
                    openFicha(c) { this.ficha = c; },
                    openCreate() {
                        this.form = { name: '', email: '', phone: '', notes: '' };
                        this.modal = true;
                    },
                    save() {
                        $store.salon.addClient({ ...this.form });
                        this.modal = false;
                        $store.ui.notifySuccess(this.$t('clients.saved'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
