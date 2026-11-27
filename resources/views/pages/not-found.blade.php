<x-layout.blank :pageTitle="$pageTitle ?? null">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 text-center" style="background-color: var(--tx-body-bg)" x-data>
        <p class="text-7xl font-bold text-brand-500">404</p>
        <h1 class="mt-4 text-2xl font-bold text-heading" x-text="$t('notFound.title')"></h1>
        <p class="mt-2 max-w-md text-muted" x-text="$t('notFound.desc')"></p>
        <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('home') }}"
                class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                <x-icon name="home" :size="18" /> <span x-text="$t('notFound.home')"></span>
            </a>
            <template x-if="$store.auth.isAuthenticated">
                <a href="{{ route('dashboard') }}"
                    class="flex h-11 items-center gap-2 rounded-lg border border-themed px-5 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                    <x-icon name="dashboard" :size="18" /> <span x-text="$t('notFound.back')"></span>
                </a>
            </template>
        </div>
    </div>
</x-layout.blank>
