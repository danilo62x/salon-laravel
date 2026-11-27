<x-layout.public :pageTitle="$pageTitle ?? null">
    <section class="border-b border-themed bg-gradient-to-br from-brand-50 to-white dark:from-gray-900 dark:to-gray-dark" x-data>
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('about.title')"></h1>
            <p class="mt-3 max-w-xl text-muted" x-text="$t('about.subtitle')"></p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8" x-data>
        <div class="grid items-center gap-10 lg:grid-cols-2">
            <div class="space-y-4">
                <p class="text-body" x-text="$t('about.body1')"></p>
                <p class="text-body" x-text="$t('about.body2')"></p>
            </div>
            <img src="https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?w=720&h=520&fit=crop&q=70&auto=format" alt="Studio Bella"
                class="aspect-[7/5] w-full rounded-3xl object-cover shadow-theme-lg" loading="lazy" />
        </div>

        @php($values = [
            ['icon' => 'heart', 'key' => 'about.values.care'],
            ['icon' => 'sparkles', 'key' => 'about.values.quality'],
            ['icon' => 'shield-check', 'key' => 'about.values.trust'],
        ])
        <div class="mt-16">
            <h2 class="text-center text-2xl font-bold text-heading" x-text="$t('about.values.title')"></h2>
            <div class="mt-8 grid gap-6 md:grid-cols-3">
                @foreach ($values as $v)
                    <div class="surface-card rounded-2xl border p-6">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon name="{{ $v['icon'] }}" :size="24" />
                        </span>
                        <h3 class="mt-4 text-lg font-semibold text-heading" x-text="$t('{{ $v['key'] }}.title')"></h3>
                        <p class="mt-2 text-sm text-muted" x-text="$t('{{ $v['key'] }}.desc')"></p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layout.public>
