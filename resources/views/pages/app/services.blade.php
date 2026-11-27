<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="servicesAdmin()">
        <x-app.page-header title="servicesAdmin.title" subtitle="servicesAdmin.subtitle">
            <x-slot:action>
                <button type="button" @click="openCreate()"
                    class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="18" /> <span x-text="$t('servicesAdmin.new')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        {{-- Search + filter --}}
        <div class="mb-4 flex flex-wrap items-center gap-3">
            <div class="relative flex-1 min-w-48">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="search" :size="18" /></span>
                <input type="text" x-model="query" :placeholder="$t('common.search')"
                    class="h-11 w-full rounded-lg border border-themed bg-card-bg pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
            </div>
            <select x-model="category" class="h-11 rounded-lg border border-themed bg-card-bg px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                <option value="" x-text="$t('servicesAdmin.cols.category') + ': ' + $t('common.all')"></option>
                <template x-for="c in $store.salon ? window.slHelpers.CATEGORIES : []" :key="c"><option :value="c" x-text="$t('categories.' + c)"></option></template>
            </select>
        </div>

        {{-- Table --}}
        <div class="surface-card overflow-x-auto rounded-2xl border">
            <table class="w-full min-w-[680px] text-sm">
                <thead>
                    <tr class="border-b border-themed text-left text-xs uppercase tracking-wide text-muted">
                        <th class="px-4 py-3" x-text="$t('servicesAdmin.cols.service')"></th>
                        <th class="px-4 py-3" x-text="$t('servicesAdmin.cols.category')"></th>
                        <th class="px-4 py-3" x-text="$t('servicesAdmin.cols.duration')"></th>
                        <th class="px-4 py-3" x-text="$t('servicesAdmin.cols.price')"></th>
                        <th class="px-4 py-3" x-text="$t('servicesAdmin.cols.status')"></th>
                        <th class="px-4 py-3 text-right" x-text="$t('common.actions')"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-themed">
                    <template x-for="s in filtered" :key="s.id">
                        <tr>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <img :src="s.photo" alt="" class="h-10 w-10 rounded-lg object-cover" />
                                    <span class="font-medium text-heading" x-text="s.name"></span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-muted" x-text="$t('categories.' + s.category)"></td>
                            <td class="px-4 py-3 text-muted" x-text="$slH('formatDuration', s.duration)"></td>
                            <td class="px-4 py-3 font-medium text-heading" x-text="$currency(s.price)"></td>
                            <td class="px-4 py-3">
                                <button type="button" @click="$store.salon.toggleServiceActive(s.id)"
                                    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="s.active ? 'bg-success-50 text-success-600 dark:bg-success-500/15' : 'bg-gray-100 text-gray-500 dark:bg-gray-800'">
                                    <span class="h-1.5 w-1.5 rounded-full" :class="s.active ? 'bg-success-500' : 'bg-gray-400'"></span>
                                    <span x-text="s.active ? $t('common.active') : $t('common.inactive')"></span>
                                </button>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <button type="button" @click="openEdit(s)" class="text-muted hover:text-brand-500"><x-icon name="edit" :size="16" /></button>
                            </td>
                        </tr>
                    </template>
                    <template x-if="filtered.length === 0">
                        <tr><td colspan="6" class="px-4 py-10 text-center text-muted" x-text="$t('common.noResults')"></td></tr>
                    </template>
                </tbody>
            </table>
        </div>

        {{-- Create / edit modal --}}
        <div x-show="modal" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="modal = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="modal = false"></div>
            <form @submit.prevent="save()" class="surface-card relative w-full max-w-md rounded-2xl border p-6 shadow-theme-xl" x-show="modal" x-transition>
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-heading" x-text="editing ? $t('servicesAdmin.edit') : $t('servicesAdmin.create')"></h3>
                    <button type="button" @click="modal = false" class="text-muted hover:text-heading"><x-icon name="x" :size="20" /></button>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('servicesAdmin.fields.name')"></label>
                        <input type="text" x-model="form.name" required class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('servicesAdmin.fields.category')"></label>
                        <select x-model="form.category" class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                            <template x-for="c in window.slHelpers.CATEGORIES" :key="c"><option :value="c" x-text="$t('categories.' + c)"></option></template>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('servicesAdmin.fields.duration')"></label>
                            <input type="number" min="5" step="5" x-model.number="form.duration" required class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('servicesAdmin.fields.price')"></label>
                            <input type="number" min="0" step="1" x-model.number="form.price" required class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('servicesAdmin.fields.description')"></label>
                        <textarea x-model="form.description" rows="2" class="w-full rounded-lg border border-themed bg-card-bg p-3 text-sm text-body outline-none focus:border-brand-300 focus-ring"></textarea>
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
            function servicesAdmin() {
                return {
                    query: '',
                    category: '',
                    modal: false,
                    editing: null,
                    form: { name: '', category: 'corte', duration: 30, price: 50, description: '' },

                    get filtered() {
                        let out = window.slHelpers.searchServices($store.salon.services, this.query);
                        if (this.category) out = out.filter((s) => s.category === this.category);
                        return out;
                    },
                    openCreate() {
                        this.editing = null;
                        this.form = { name: '', category: 'corte', duration: 30, price: 50, description: '' };
                        this.modal = true;
                    },
                    openEdit(s) {
                        this.editing = s.id;
                        this.form = { name: s.name, category: s.category, duration: s.duration, price: s.price, description: s.description };
                        this.modal = true;
                    },
                    save() {
                        if (this.editing) {
                            $store.salon.updateService(this.editing, { ...this.form });
                        } else {
                            $store.salon.addService({ ...this.form, active: true, professionalIds: [] });
                        }
                        this.modal = false;
                        $store.ui.notifySuccess(this.$t('servicesAdmin.saved'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
