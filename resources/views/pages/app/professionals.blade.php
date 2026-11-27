<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="professionalsAdmin()">
        <x-app.page-header title="professionalsAdmin.title" subtitle="professionalsAdmin.subtitle">
            <x-slot:action>
                <button type="button" @click="openCreate()"
                    class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="18" /> <span x-text="$t('professionalsAdmin.new')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <div class="surface-card overflow-x-auto rounded-2xl border">
            <table class="w-full min-w-[680px] text-sm">
                <thead>
                    <tr class="border-b border-themed text-left text-xs uppercase tracking-wide text-muted">
                        <th class="px-4 py-3" x-text="$t('professionalsAdmin.cols.professional')"></th>
                        <th class="px-4 py-3" x-text="$t('professionalsAdmin.cols.specialty')"></th>
                        <th class="px-4 py-3" x-text="$t('professionalsAdmin.cols.rating')"></th>
                        <th class="px-4 py-3" x-text="$t('professionalsAdmin.cols.commission')"></th>
                        <th class="px-4 py-3" x-text="$t('professionalsAdmin.cols.status')"></th>
                        <th class="px-4 py-3 text-right" x-text="$t('common.actions')"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-themed">
                    <template x-for="p in $store.salon.professionals" :key="p.id">
                        <tr>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <img :src="p.avatar" alt="" class="h-10 w-10 rounded-full object-cover" />
                                    <span class="font-medium text-heading" x-text="p.name"></span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-muted" x-text="$t('specialties.' + p.specialty)"></td>
                            <td class="px-4 py-3"><span class="inline-flex items-center gap-1 text-warning-500"><x-icon name="star" :size="14" /> <span class="text-heading" x-text="p.rating.toFixed(1)"></span></span></td>
                            <td class="px-4 py-3 font-medium text-heading" x-text="p.commission + '%'"></td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="p.active ? 'bg-success-50 text-success-600 dark:bg-success-500/15' : 'bg-gray-100 text-gray-500 dark:bg-gray-800'">
                                    <span class="h-1.5 w-1.5 rounded-full" :class="p.active ? 'bg-success-500' : 'bg-gray-400'"></span>
                                    <span x-text="p.active ? $t('common.active') : $t('common.inactive')"></span>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <button type="button" @click="openEdit(p)" class="text-muted hover:text-brand-500"><x-icon name="edit" :size="16" /></button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        {{-- Edit modal --}}
        <div x-show="modal" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="modal = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="modal = false"></div>
            <form @submit.prevent="save()" class="surface-card relative w-full max-w-md rounded-2xl border p-6 shadow-theme-xl" x-show="modal" x-transition>
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-heading" x-text="editing ? $t('professionalsAdmin.edit') : $t('professionalsAdmin.new')"></h3>
                    <button type="button" @click="modal = false" class="text-muted hover:text-heading"><x-icon name="x" :size="20" /></button>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('professionalsAdmin.fields.name')"></label>
                        <input type="text" x-model="form.name" required class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('professionalsAdmin.fields.specialty')"></label>
                        <select x-model="form.specialty" class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring">
                            <template x-for="sp in ['hairstylist','barber','colorist','manicurist','esthetician','therapist']" :key="sp"><option :value="sp" x-text="$t('specialties.' + sp)"></option></template>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('professionalsAdmin.fields.commission')"></label>
                        <input type="number" min="0" max="100" x-model.number="form.commission" required class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('professionalsAdmin.fields.bio')"></label>
                        <textarea x-model="form.bio" rows="2" class="w-full rounded-lg border border-themed bg-card-bg p-3 text-sm text-body outline-none focus:border-brand-300 focus-ring"></textarea>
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
            function professionalsAdmin() {
                return {
                    modal: false,
                    editing: null,
                    form: { name: '', specialty: 'hairstylist', commission: 40, bio: '' },

                    openCreate() {
                        this.editing = null;
                        this.form = { name: '', specialty: 'hairstylist', commission: 40, bio: '' };
                        this.modal = true;
                    },
                    openEdit(p) {
                        this.editing = p.id;
                        this.form = { name: p.name, specialty: p.specialty, commission: p.commission, bio: p.bio };
                        this.modal = true;
                    },
                    save() {
                        if (this.editing) {
                            $store.salon.updateProfessional(this.editing, { ...this.form });
                        } else {
                            $store.salon.addProfessional({
                                ...this.form,
                                avatar: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=120&h=120&fit=crop&q=70&auto=format',
                                rating: 5.0,
                                serviceIds: [],
                                schedule: { 0: null, 1: [9, 19], 2: [9, 19], 3: [9, 19], 4: [9, 20], 5: [9, 20], 6: [9, 16] },
                                active: true,
                            });
                        }
                        this.modal = false;
                        $store.ui.notifySuccess(this.$t('professionalsAdmin.saved'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
