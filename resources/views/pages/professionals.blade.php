<x-layout.public :pageTitle="$pageTitle ?? null">
    <section class="border-b border-themed bg-gradient-to-br from-brand-50 to-white dark:from-gray-900 dark:to-gray-dark" x-data>
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('professionals.title')"></h1>
            <p class="mt-3 max-w-xl text-muted" x-text="$t('professionals.subtitle')"></p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8" x-data>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (\App\Support\SlData::activeProfessionals() as $professional)
                <x-sl.professional-card :professional="$professional" />
            @endforeach
        </div>
    </section>
</x-layout.public>
