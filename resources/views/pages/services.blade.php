<x-layout.public :pageTitle="$pageTitle ?? null">
    <section class="border-b border-themed bg-gradient-to-br from-brand-50 to-white dark:from-gray-900 dark:to-gray-dark" x-data>
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('services.title')"></h1>
            <p class="mt-3 max-w-xl text-muted" x-text="$t('services.subtitle')"></p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8"
        x-data="{ category: 'all' }">
        {{-- Category filter --}}
        <div class="mb-8 flex flex-wrap gap-2">
            <button type="button" @click="category = 'all'"
                class="rounded-full px-4 py-2 text-sm font-medium transition"
                :class="category === 'all' ? 'bg-brand-500 text-white' : 'border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800'"
                x-text="$t('services.allCategories')"></button>
            @foreach (\App\Support\SlData::categories() as $cat)
                <button type="button" @click="category = '{{ $cat }}'"
                    class="rounded-full px-4 py-2 text-sm font-medium transition"
                    :class="category === '{{ $cat }}' ? 'bg-brand-500 text-white' : 'border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800'"
                    x-text="$t('categories.{{ $cat }}')"></button>
            @endforeach
        </div>

        @foreach (\App\Support\SlData::servicesByCategory() as $cat => $services)
            @if (count($services))
                <div x-show="category === 'all' || category === '{{ $cat }}'" class="mb-12">
                    <h2 class="mb-5 flex items-center gap-2 text-xl font-bold text-heading">
                        <span class="h-5 w-1.5 rounded-full bg-brand-500"></span>
                        <span x-text="$t('categories.{{ $cat }}')"></span>
                    </h2>
                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($services as $service)
                            <x-sl.service-card :service="$service" />
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </section>
</x-layout.public>
