<nav
    x-data="{ scrolled: false, open: false }"
    @scroll.window="scrolled = window.scrollY > 16"
    :class="scrolled ? 'border-slate-200 bg-white/80 shadow-soft backdrop-blur-lg' : 'border-transparent bg-transparent'"
    class="fixed inset-x-0 top-0 z-50 border-b transition-all duration-300"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between md:h-18">
            <x-brand href="#" mark="h-9 w-9" text="text-xl" class="py-4" />

            {{-- Desktop links --}}
            <div class="hidden items-center gap-1 md:flex">
                <a href="#features" class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-600 transition-colors hover:text-ink">Features</a>
                <a href="#pricing" class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-600 transition-colors hover:text-ink">Pricing</a>
                <a href="#contact" class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-600 transition-colors hover:text-ink">Contact</a>
            </div>

            {{-- Desktop actions --}}
            <div class="hidden items-center gap-2 md:flex">
                @auth
                    <x-btn :href="url('/dashboard')" variant="primary" size="sm">
                        Dashboard
                        <x-icon name="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-0.5" />
                    </x-btn>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-700 transition-colors hover:text-ink">Login</a>
                    <x-btn :href="route('register')" variant="primary" size="sm">
                        Get Started
                        <x-icon name="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-0.5" />
                    </x-btn>
                @endauth
            </div>

            {{-- Mobile toggle --}}
            <button
                @click="open = !open"
                class="inline-flex items-center justify-center rounded-lg p-2 text-slate-700 transition hover:bg-slate-100 md:hidden"
                :aria-expanded="open"
                aria-label="Toggle navigation"
            >
                <x-icon name="menu" class="h-6 w-6" x-show="!open" />
                <x-icon name="x" class="h-6 w-6" x-show="open" x-cloak />
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="border-t border-slate-200 bg-white/95 backdrop-blur-lg md:hidden"
    >
        <div class="space-y-1 px-4 py-4">
            <a href="#features" @click="open = false" class="block rounded-lg px-3 py-2.5 text-base font-medium text-slate-700 hover:bg-slate-50">Features</a>
            <a href="#pricing" @click="open = false" class="block rounded-lg px-3 py-2.5 text-base font-medium text-slate-700 hover:bg-slate-50">Pricing</a>
            <a href="#contact" @click="open = false" class="block rounded-lg px-3 py-2.5 text-base font-medium text-slate-700 hover:bg-slate-50">Contact</a>
            <div class="mt-3 grid gap-2 border-t border-slate-100 pt-3">
                @auth
                    <x-btn :href="url('/dashboard')" variant="primary" size="md">Go to Dashboard</x-btn>
                @else
                    <x-btn :href="route('login')" variant="secondary" size="md">Login</x-btn>
                    <x-btn :href="route('register')" variant="primary" size="md">Get Started</x-btn>
                @endauth
            </div>
        </div>
    </div>
</nav>
