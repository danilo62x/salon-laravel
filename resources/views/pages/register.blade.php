<x-layout.blank :pageTitle="$pageTitle ?? null">
    <x-ui.auth-shell titleKey="auth.registerTitle" subtitleKey="auth.registerSubtitle">
        <form method="POST" action="{{ route('register.submit') }}" class="space-y-5"
            x-data="{ showPassword: false, loading: false }" @submit="loading = true">
            @csrf

            <div>
                <label class="mb-2 block text-sm font-medium text-heading" for="name" x-text="$t('auth.name')"></label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                        <x-icon name="user" :size="18" />
                    </span>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}" placeholder="Marina Alves"
                        class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                </div>
                @error('name')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-heading" for="email" x-text="$t('auth.email')"></label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                        <x-icon name="mail" :size="18" />
                    </span>
                    <input id="email" name="email" type="email" required value="{{ old('email') }}" placeholder="recepcao@salao.com"
                        class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                </div>
                @error('email')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-heading" for="password" x-text="$t('auth.password')"></label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                        <x-icon name="lock" :size="18" />
                    </span>
                    <input id="password" name="password" required :type="showPassword ? 'text' : 'password'"
                        placeholder="••••••••"
                        class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-10 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                    <button type="button" @click="showPassword = !showPassword"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                        <template x-if="showPassword"><x-icon name="eye-off" :size="18" /></template>
                        <template x-if="!showPassword"><x-icon name="eye" :size="18" /></template>
                    </button>
                </div>
                @error('password')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-body">
                <input type="checkbox" required class="h-4 w-4 rounded border-themed accent-brand-500" />
                <span x-text="$t('auth.terms')"></span>
            </label>

            <button type="submit" :disabled="loading"
                class="flex h-11 w-full items-center justify-center rounded-lg bg-brand-500 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 focus-ring disabled:cursor-not-allowed disabled:opacity-60">
                <span x-text="$t('auth.registerCta')"></span>
            </button>
        </form>

        <x-slot:footer>
            <span x-data><span x-text="$t('auth.hasAccount')"></span>
                <a href="{{ route('login') }}" class="font-medium text-brand-500 hover:text-brand-600" x-text="$t('auth.loginLink')"></a>
            </span>
        </x-slot:footer>
    </x-ui.auth-shell>
</x-layout.blank>
