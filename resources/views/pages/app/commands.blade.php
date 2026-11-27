<x-layout.app :pageTitle="$pageTitle ?? null" :wide="true">
    <div x-data="commandsPage()">
        <x-app.page-header title="commands.title" subtitle="commands.subtitle">
            <x-slot:action>
                <button type="button" @click="openNew()"
                    class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="18" /> <span x-text="$t('commands.newCommand')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <div class="grid gap-6 lg:grid-cols-3">
            {{-- List + tabs --}}
            <div class="surface-card rounded-2xl border p-4 lg:col-span-1">
                <div class="mb-4 flex gap-1 rounded-lg bg-gray-100 p-1 dark:bg-gray-900">
                    <button type="button" @click="tab = 'open'" class="flex-1 rounded-md py-2 text-sm font-medium transition"
                        :class="tab === 'open' ? 'bg-card-bg text-heading shadow-theme-xs' : 'text-muted'" x-text="$t('commands.tabs.open')"></button>
                    <button type="button" @click="tab = 'closed'" class="flex-1 rounded-md py-2 text-sm font-medium transition"
                        :class="tab === 'closed' ? 'bg-card-bg text-heading shadow-theme-xs' : 'text-muted'" x-text="$t('commands.tabs.closed')"></button>
                </div>
                <template x-if="list.length === 0">
                    <p class="py-8 text-center text-sm text-muted" x-text="tab === 'open' ? $t('commands.emptyOpen') : $t('commands.emptyClosed')"></p>
                </template>
                <div class="space-y-2">
                    <template x-for="c in list" :key="c.id">
                        <button type="button" @click="selectedId = c.id"
                            class="flex w-full items-center gap-3 rounded-xl border p-3 text-left transition"
                            :class="selectedId === c.id ? 'border-brand-500 bg-brand-50 dark:bg-brand-500/10' : 'border-themed hover:bg-gray-50 dark:hover:bg-gray-800'">
                            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-warning-50 text-warning-500 dark:bg-warning-500/15"><x-icon name="receipt" :size="18" /></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-heading" x-text="c.code"></p>
                                <p class="truncate text-xs text-muted" x-text="clientName(c.clientId)"></p>
                            </div>
                            <span class="text-sm font-semibold text-heading" x-text="$currency(c.total)"></span>
                        </button>
                    </template>
                </div>
            </div>

            {{-- Detail (ticket) --}}
            <div class="lg:col-span-2">
                <template x-if="!current">
                    <div class="surface-card flex flex-col items-center justify-center rounded-2xl border py-20 text-center">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="receipt" :size="26" /></span>
                        <h3 class="mt-4 text-lg font-semibold text-heading" x-text="$t('commands.select')"></h3>
                        <p class="mt-1 text-sm text-muted" x-text="$t('commands.selectDesc')"></p>
                    </div>
                </template>

                <template x-if="current">
                    <div class="surface-card rounded-2xl border p-6">
                        <div class="flex items-start justify-between border-b border-themed pb-4">
                            <div>
                                <h3 class="text-lg font-semibold text-heading" x-text="current.code"></h3>
                                <p class="text-sm text-muted" x-text="clientName(current.clientId) + ' · ' + proName(current.professionalId)"></p>
                                <p class="mt-1 text-xs text-muted" x-text="$t('commands.openedAt') + ' ' + $datetime(current.openedAt)"></p>
                            </div>
                            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium"
                                :class="current.status === 'aberta' ? 'bg-warning-50 text-warning-600 dark:bg-warning-500/15' : 'bg-success-50 text-success-600 dark:bg-success-500/15'"
                                x-text="$t('commandStatuses.' + current.status)"></span>
                        </div>

                        {{-- Add item controls (open only) --}}
                        <div x-show="current.status === 'aberta'" class="mt-4 grid gap-3 sm:grid-cols-2">
                            <div class="flex gap-2">
                                <select x-model.number="addServiceId" class="h-10 flex-1 rounded-lg border border-themed bg-card-bg px-2 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                                    <template x-for="s in $store.salon.services.filter(x => x.active)" :key="s.id"><option :value="s.id" x-text="s.name"></option></template>
                                </select>
                                <button type="button" @click="addItem('servico', addServiceId)"
                                    class="flex h-10 items-center gap-1 rounded-lg bg-brand-500 px-3 text-sm font-medium text-white transition hover:bg-brand-600">
                                    <x-icon name="scissors" :size="15" />
                                </button>
                            </div>
                            <div class="flex gap-2">
                                <select x-model.number="addProductId" class="h-10 flex-1 rounded-lg border border-themed bg-card-bg px-2 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                                    <template x-for="p in $store.salon.products.filter(x => x.active)" :key="p.id"><option :value="p.id" x-text="p.name"></option></template>
                                </select>
                                <button type="button" @click="addItem('produto', addProductId)"
                                    class="flex h-10 items-center gap-1 rounded-lg border border-themed px-3 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                    <x-icon name="package" :size="15" />
                                </button>
                            </div>
                        </div>

                        {{-- Items --}}
                        <div class="mt-4">
                            <template x-if="current.items.length === 0">
                                <p class="py-6 text-center text-sm text-muted" x-text="$t('commands.empty')"></p>
                            </template>
                            <div class="divide-y divide-themed">
                                <template x-for="it in current.items" :key="it.id">
                                    <div class="flex items-center gap-3 py-3">
                                        <span class="flex h-9 w-9 items-center justify-center rounded-lg"
                                            :class="it.kind === 'servico' ? 'bg-brand-50 text-brand-500 dark:bg-brand-500/15' : 'bg-gray-100 text-gray-500 dark:bg-gray-800'">
                                            <template x-if="it.kind === 'servico'"><x-icon name="scissors" :size="16" /></template>
                                            <template x-if="it.kind === 'produto'"><x-icon name="package" :size="16" /></template>
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <p class="truncate text-sm font-medium text-heading" x-text="it.name"></p>
                                            <p class="text-xs text-muted" x-text="$t('commands.kind.' + it.kind) + ' · ' + $currency(it.price)"></p>
                                        </div>
                                        <div x-show="current.status === 'aberta'" class="flex items-center gap-1">
                                            <button type="button" @click="$store.salon.setCommandItemQty(current.id, it.id, it.qty - 1)" class="flex h-7 w-7 items-center justify-center rounded-md border border-themed text-muted"><x-icon name="minus" :size="13" /></button>
                                            <span class="w-7 text-center text-sm font-medium text-heading" x-text="it.qty"></span>
                                            <button type="button" @click="$store.salon.setCommandItemQty(current.id, it.id, it.qty + 1)" class="flex h-7 w-7 items-center justify-center rounded-md border border-themed text-muted"><x-icon name="plus" :size="13" /></button>
                                        </div>
                                        <span x-show="current.status !== 'aberta'" class="text-sm text-muted" x-text="'×' + it.qty"></span>
                                        <span class="w-20 text-right text-sm font-semibold text-heading" x-text="$currency(it.price * it.qty)"></span>
                                        <button type="button" x-show="current.status === 'aberta'" @click="$store.salon.removeCommandItem(current.id, it.id)" class="text-muted hover:text-error-500"><x-icon name="trash" :size="15" /></button>
                                    </div>
                                </template>
                            </div>
                        </div>

                        {{-- Totals --}}
                        <div class="mt-4 space-y-2 border-t border-themed pt-4 text-sm">
                            <div class="flex justify-between text-muted"><span x-text="$t('commands.subtotal')"></span><span x-text="$currency(subtotal)"></span></div>
                            <div class="flex items-center justify-between">
                                <span class="text-muted" x-text="$t('commands.discount')"></span>
                                <input x-show="current.status === 'aberta'" type="number" min="0" :value="current.discount"
                                    @change="$store.salon.setCommandDiscount(current.id, parseFloat($event.target.value) || 0)"
                                    class="h-9 w-28 rounded-lg border border-themed bg-card-bg px-2 text-right text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                                <span x-show="current.status !== 'aberta'" x-text="'- ' + $currency(current.discount)"></span>
                            </div>
                            <div class="flex justify-between border-t border-themed pt-2 text-base font-bold text-heading"><span x-text="$t('commands.total')"></span><span x-text="$currency(current.total)"></span></div>
                        </div>

                        {{-- Close / payment (open) --}}
                        <div x-show="current.status === 'aberta'" class="mt-5">
                            <div class="grid grid-cols-3 gap-2">
                                <template x-for="m in ['dinheiro','cartao','pix']" :key="m">
                                    <button type="button" @click="payment = m"
                                        class="flex h-11 items-center justify-center gap-1.5 rounded-lg border text-sm font-medium transition"
                                        :class="payment === m ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/15' : 'border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800'"
                                        x-text="$t('payment.' + m)"></button>
                                </template>
                            </div>
                            <button type="button" @click="close()" :disabled="current.items.length === 0"
                                class="mt-3 flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-success-500 text-sm font-medium text-white transition hover:bg-success-600 disabled:opacity-40">
                                <x-icon name="check-circle" :size="18" /> <span x-text="$t('commands.close')"></span>
                            </button>
                        </div>

                        {{-- Receipt info (closed) --}}
                        <div x-show="current.status === 'fechada'" class="mt-5 flex items-center justify-between rounded-lg bg-gray-50 p-4 dark:bg-gray-900">
                            <span class="text-sm text-muted" x-text="$t('commands.paidWith')"></span>
                            <x-sl.payment-pill payment="current.payment" />
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- New command modal --}}
        <div x-show="creating" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="creating = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="creating = false"></div>
            <form @submit.prevent="createCommand()" class="surface-card relative w-full max-w-md rounded-2xl border p-6 shadow-theme-xl" x-show="creating" x-transition>
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-heading" x-text="$t('commands.newCommand')"></h3>
                    <button type="button" @click="creating = false" class="text-muted hover:text-heading"><x-icon name="x" :size="20" /></button>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('commands.pickClient')"></label>
                        <select x-model.number="newForm.clientId" required class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                            <template x-for="c in $store.salon.clients" :key="c.id"><option :value="c.id" x-text="c.name"></option></template>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('commands.pickProfessional')"></label>
                        <select x-model.number="newForm.professionalId" required class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                            <template x-for="p in $store.salon.professionals.filter(x => x.active)" :key="p.id"><option :value="p.id" x-text="p.name"></option></template>
                        </select>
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
            function commandsPage() {
                return {
                    tab: 'open',
                    selectedId: null,
                    payment: 'cartao',
                    addServiceId: null,
                    addProductId: null,
                    creating: false,
                    newForm: { clientId: null, professionalId: null },

                    init() {
                        this.addServiceId = $store.salon.services.find((s) => s.active)?.id ?? null;
                        this.addProductId = $store.salon.products.find((p) => p.active)?.id ?? null;
                        this.selectedId = $store.salon.commands.find((c) => c.status === 'aberta')?.id ?? null;
                    },
                    get list() {
                        const status = this.tab === 'open' ? 'aberta' : 'fechada';
                        return $store.salon.commands.filter((c) => c.status === status);
                    },
                    get current() { return this.selectedId != null ? $store.salon.commands.find((c) => c.id === this.selectedId) : null; },
                    get subtotal() {
                        if (!this.current) return 0;
                        return this.current.items.reduce((s, i) => s + i.price * i.qty, 0);
                    },
                    clientName(id) { return $store.salon.clientById(id)?.name ?? '—'; },
                    proName(id) { return $store.salon.professionalById(id)?.name ?? '—'; },
                    addItem(kind, refId) {
                        if (!this.current || refId == null) return;
                        $store.salon.addCommandItem(this.current.id, kind, refId, 1);
                    },
                    close() {
                        if (!this.current) return;
                        const code = this.current.code;
                        $store.salon.closeCommand(this.current.id, this.payment);
                        $store.ui.notifySuccess(this.$t('commands.closed', { code }));
                        this.tab = 'closed';
                    },
                    openNew() {
                        this.newForm = {
                            clientId: $store.salon.clients[0]?.id ?? null,
                            professionalId: $store.salon.professionals.find((p) => p.active)?.id ?? null,
                        };
                        this.creating = true;
                    },
                    createCommand() {
                        const cmd = $store.salon.openCommand(this.newForm.clientId, this.newForm.professionalId, null);
                        this.creating = false;
                        this.tab = 'open';
                        this.selectedId = cmd.id;
                        $store.ui.notifySuccess(this.$t('commands.created'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
