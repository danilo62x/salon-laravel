<x-layout.public :pageTitle="$pageTitle ?? null">
    <section class="border-b border-themed bg-gradient-to-br from-brand-50 to-white dark:from-gray-900 dark:to-gray-dark" x-data>
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('contact.title')"></h1>
            <p class="mt-3 max-w-xl text-muted" x-text="$t('contact.subtitle')"></p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8" x-data>
        <div class="grid gap-10 lg:grid-cols-2">
            {{-- Form --}}
            <form class="surface-card space-y-5 rounded-2xl border p-6 md:p-8"
                x-data="{ sent: false }" @submit.prevent="sent = true; $store.ui.notifySuccess($t('contact.form.sent'))">
                <div>
                    <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('contact.form.name')"></label>
                    <input type="text" required class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('contact.form.email')"></label>
                    <input type="email" required class="h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('contact.form.message')"></label>
                    <textarea rows="4" required class="w-full rounded-lg border border-themed bg-gray-50 p-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900"></textarea>
                </div>
                <button type="submit"
                    class="flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="mail" :size="18" /> <span x-text="$t('contact.form.send')"></span>
                </button>
            </form>

            {{-- Info --}}
            @php($info = [
                ['icon' => 'phone', 'key' => 'contact.info.phone', 'value' => '+55 11 4000-1234'],
                ['icon' => 'mail', 'key' => 'contact.info.email', 'value' => 'contato@studiobella.com'],
                ['icon' => 'map-pin', 'key' => 'contact.info.address', 'value' => 'Rua das Flores, 123 — Centro, São Paulo'],
            ])
            <div>
                <h2 class="text-lg font-semibold text-heading" x-text="$t('contact.info.title')"></h2>
                <ul class="mt-5 space-y-4">
                    @foreach ($info as $i)
                        <li class="flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                <x-icon name="{{ $i['icon'] }}" :size="18" />
                            </span>
                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-muted" x-text="$t('{{ $i['key'] }}')"></p>
                                <p class="text-sm text-heading">{{ $i['value'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <img src="https://images.unsplash.com/photo-1633681926022-84c23e8cb2d6?w=720&h=360&fit=crop&q=70&auto=format" alt="Mapa"
                    class="mt-6 aspect-[2/1] w-full rounded-2xl object-cover" loading="lazy" />
            </div>
        </div>
    </section>
</x-layout.public>
