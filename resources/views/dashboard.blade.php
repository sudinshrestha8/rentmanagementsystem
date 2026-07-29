<x-app-layout>
    <div class="mx-auto flex max-w-3xl flex-col items-center px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
        <div class="reveal w-full overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
            <div class="relative border-b border-slate-100 bg-gradient-to-br from-primary-600 to-primary-800 px-8 py-10 text-center">
                <div class="pointer-events-none absolute inset-0 opacity-20 [background-image:radial-gradient(circle_at_center,white_1px,transparent_1px)] [background-size:22px_22px] [mask-image:radial-gradient(ellipse_at_center,black,transparent_75%)]"></div>
                <div class="relative">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white/15 text-white ring-1 ring-white/20 backdrop-blur">
                        <x-icon name="check-circle" class="h-7 w-7" />
                    </span>
                    <h1 class="mt-5 text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
                        RentFlow Dashboard
                    </h1>
                    <p class="mt-2 text-primary-100">
                        Welcome back, <span class="font-semibold text-white">{{ Auth::user()->name }}</span>
                    </p>
                </div>
            </div>

            <div class="px-8 py-10 text-center">
                <div class="mx-auto inline-flex items-center gap-2 rounded-full border border-success/20 bg-success/10 px-4 py-1.5 text-sm font-semibold text-success">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-success opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-success"></span>
                    </span>
                    You are successfully authenticated
                </div>

                <p class="mx-auto mt-5 max-w-md text-sm leading-relaxed text-muted">
                    Your account is active and secure. This is your simple RentFlow home base —
                    the full property, tenant, and payment tools live just beyond here.
                </p>

                <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    @can('viewAny', App\Models\Property::class)
                        <a href="{{ App\Filament\Resources\Properties\PropertyResource::getUrl() }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary-600 px-5 py-2.5 text-sm font-semibold text-white shadow-soft transition-all duration-200 hover:-translate-y-0.5 hover:bg-primary-700 hover:shadow-lift">
                            <x-icon name="building-2" class="h-4 w-4" />
                            Manage Properties
                        </a>
                    @endcan

                    <a href="{{ route('profile.edit') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-soft transition-all duration-200 hover:-translate-y-0.5 hover:bg-slate-50">
                        <x-icon name="user" class="h-4 w-4" />
                        Edit Profile
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-soft transition-all duration-200 hover:-translate-y-0.5 hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 focus-visible:ring-offset-2">
                            <x-icon name="log-out" class="h-4 w-4" />
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
