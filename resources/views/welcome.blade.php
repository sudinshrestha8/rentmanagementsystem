<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>RentFlow — Modern Rent Management for Landlords</title>
        <meta name="description" content="Manage tenants, leases, rent payments, maintenance requests, and expenses from one modern dashboard.">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-surface font-sans text-ink antialiased">

        <x-landing-nav />

        {{-- ============================ HERO ============================ --}}
        <header class="relative overflow-hidden pt-28 pb-16 sm:pt-32 lg:pt-40 lg:pb-24">
            <div class="pointer-events-none absolute inset-0 -z-10">
                <div class="absolute inset-0 bg-dot-grid opacity-70 [mask-image:radial-gradient(ellipse_80%_60%_at_50%_0%,black,transparent)]"></div>
                <div class="absolute -top-40 right-0 h-[36rem] w-[36rem] rounded-full bg-primary-400/10 blur-3xl"></div>
                <div class="absolute top-20 -left-40 h-[28rem] w-[28rem] rounded-full bg-indigo-400/10 blur-3xl"></div>
            </div>

            <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-2 lg:gap-8 lg:px-8">
                {{-- Left --}}
                <div class="reveal max-w-xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-primary-100 bg-primary-50 px-3.5 py-1.5 text-xs font-semibold text-primary-700">
                        <x-icon name="sparkles" class="h-3.5 w-3.5" />
                        The modern OS for rental properties
                    </span>

                    <h1 class="mt-6 text-4xl font-extrabold leading-[1.05] tracking-tight text-ink sm:text-5xl lg:text-[3.25rem]">
                        Manage Rental Properties
                        <span class="text-gradient">Without the Spreadsheet Chaos</span>
                    </h1>

                    <p class="mt-6 text-lg leading-relaxed text-muted">
                        Manage tenants, leases, rent payments, maintenance requests, and expenses
                        from one modern dashboard — built for landlords who value their time.
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <x-btn :href="route('register')" variant="primary" size="lg">
                            Get Started
                            <x-icon name="arrow-right" class="h-5 w-5 transition-transform group-hover:translate-x-0.5" />
                        </x-btn>
                        <x-btn href="#features" variant="secondary" size="lg">
                            Learn More
                        </x-btn>
                    </div>

                    <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-muted">
                        <span class="inline-flex items-center gap-2"><x-icon name="check-circle" class="h-4 w-4 text-success" /> No credit card required</span>
                        <span class="inline-flex items-center gap-2"><x-icon name="check-circle" class="h-4 w-4 text-success" /> Free 14-day trial</span>
                    </div>
                </div>

                {{-- Right: dashboard mockup --}}
                <div class="reveal relative" data-reveal-delay="150">
                    <div class="absolute -inset-4 -z-10 rounded-[2rem] bg-gradient-to-tr from-primary-500/20 via-transparent to-indigo-400/20 blur-2xl"></div>

                    <div class="animate-float rounded-2xl border border-slate-200 bg-white shadow-lift">
                        {{-- window chrome --}}
                        <div class="flex items-center gap-2 border-b border-slate-100 px-4 py-3">
                            <span class="h-3 w-3 rounded-full bg-red-400"></span>
                            <span class="h-3 w-3 rounded-full bg-amber-400"></span>
                            <span class="h-3 w-3 rounded-full bg-green-400"></span>
                            <div class="ml-3 flex-1">
                                <div class="mx-auto flex w-56 max-w-full items-center justify-center gap-1.5 rounded-md bg-slate-100 py-1 text-[11px] text-slate-400">
                                    <x-icon name="lock" class="h-3 w-3" /> app.rentflow.io
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-12">
                            {{-- sidebar --}}
                            <div class="col-span-3 hidden flex-col gap-1 border-r border-slate-100 p-3 sm:flex">
                                <div class="mb-2 flex items-center gap-2 px-1">
                                    <x-application-logo size="h-6 w-6" />
                                    <span class="text-xs font-bold">RentFlow</span>
                                </div>
                                <div class="flex items-center gap-2 rounded-lg bg-primary-50 px-2.5 py-2 text-[11px] font-semibold text-primary-700">
                                    <x-icon name="layout-dashboard" class="h-3.5 w-3.5" /> Overview
                                </div>
                                @foreach (['building-2' => 'Properties', 'users' => 'Tenants', 'credit-card' => 'Payments', 'wrench' => 'Maintenance'] as $ic => $lbl)
                                    <div class="flex items-center gap-2 rounded-lg px-2.5 py-2 text-[11px] font-medium text-slate-400">
                                        <x-icon :name="$ic" class="h-3.5 w-3.5" /> {{ $lbl }}
                                    </div>
                                @endforeach
                            </div>

                            {{-- main --}}
                            <div class="col-span-12 space-y-4 bg-blueprint p-4 sm:col-span-9">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-[11px] text-slate-400">Welcome back</p>
                                        <p class="text-sm font-bold text-ink">Portfolio Overview</p>
                                    </div>
                                    <span class="inline-flex items-center gap-1 rounded-full bg-success/10 px-2.5 py-1 text-[10px] font-semibold text-success">
                                        <x-icon name="trending-up" class="h-3 w-3" /> +12.4%
                                    </span>
                                </div>

                                {{-- stat cards --}}
                                <div class="grid grid-cols-3 gap-3">
                                    <div class="rounded-xl border border-slate-100 bg-white p-3 shadow-soft">
                                        <p class="text-[10px] text-slate-400">Collected</p>
                                        <p class="mt-1 text-sm font-bold text-ink">$48,250</p>
                                    </div>
                                    <div class="rounded-xl border border-slate-100 bg-white p-3 shadow-soft">
                                        <p class="text-[10px] text-slate-400">Occupancy</p>
                                        <p class="mt-1 text-sm font-bold text-ink">96%</p>
                                    </div>
                                    <div class="rounded-xl border border-slate-100 bg-white p-3 shadow-soft">
                                        <p class="text-[10px] text-slate-400">Open Tickets</p>
                                        <p class="mt-1 text-sm font-bold text-ink">3</p>
                                    </div>
                                </div>

                                {{-- chart --}}
                                <div class="rounded-xl border border-slate-100 bg-white p-3 shadow-soft">
                                    <div class="mb-3 flex items-center justify-between">
                                        <p class="text-[11px] font-semibold text-ink">Rent Collection</p>
                                        <p class="text-[10px] text-slate-400">Last 7 months</p>
                                    </div>
                                    <div class="flex h-24 items-end justify-between gap-2">
                                        @foreach ([45, 62, 54, 78, 68, 88, 96] as $h)
                                            <div class="flex-1 rounded-t-md bg-gradient-to-t from-primary-500 to-primary-400" style="height: {{ $h }}%"></div>
                                        @endforeach
                                    </div>
                                </div>

                                {{-- table --}}
                                <div class="rounded-xl border border-slate-100 bg-white p-3 shadow-soft">
                                    <p class="mb-2 text-[11px] font-semibold text-ink">Recent Payments</p>
                                    <div class="space-y-2">
                                        @foreach ([['SC', 'Sarah Chen', 'Unit 4B', 'Paid', 'success'], ['MK', 'Marcus King', 'Unit 2A', 'Paid', 'success'], ['LP', 'Lena Park', 'Unit 7C', 'Pending', 'amber']] as $row)
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center gap-2">
                                                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-primary-100 text-[9px] font-bold text-primary-700">{{ $row[0] }}</span>
                                                    <div>
                                                        <p class="text-[11px] font-medium text-ink">{{ $row[1] }}</p>
                                                        <p class="text-[9px] text-slate-400">{{ $row[2] }}</p>
                                                    </div>
                                                </div>
                                                @if ($row[4] === 'success')
                                                    <span class="rounded-full bg-success/10 px-2 py-0.5 text-[9px] font-semibold text-success">{{ $row[3] }}</span>
                                                @else
                                                    <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[9px] font-semibold text-amber-600">{{ $row[3] }}</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- floating badge --}}
                    <div class="absolute -bottom-5 -left-4 hidden items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 shadow-card sm:flex">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-success/10 text-success">
                            <x-icon name="check-circle" class="h-4 w-4" />
                        </span>
                        <div>
                            <p class="text-[11px] font-bold text-ink">Rent received</p>
                            <p class="text-[10px] text-slate-400">Unit 4B · just now</p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- ========================= TRUSTED BY ========================= --}}
        <section class="border-y border-slate-200/70 bg-white/50 py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <p class="reveal text-center text-xs font-semibold uppercase tracking-widest text-slate-400">
                    Trusted by modern property teams worldwide
                </p>
                <div class="reveal mt-8 grid grid-cols-2 items-center gap-x-8 gap-y-6 opacity-60 sm:grid-cols-3 lg:grid-cols-6" data-reveal-delay="100">
                    @foreach (['Northwind', 'Acme Realty', 'Cascade', 'Brightside', 'Meridian', 'Oakwood'] as $company)
                        <div class="flex items-center justify-center gap-2 text-slate-400 grayscale transition hover:opacity-100 hover:grayscale-0">
                            <x-icon name="building-2" class="h-5 w-5" />
                            <span class="text-base font-bold tracking-tight">{{ $company }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ========================== FEATURES ========================== --}}
        <section id="features" class="py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="reveal mx-auto max-w-2xl text-center">
                    <span class="text-sm font-semibold uppercase tracking-widest text-primary-600">Features</span>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">
                        Everything you need to run your rentals
                    </h2>
                    <p class="mt-4 text-lg text-muted">
                        One connected platform replacing the scattered spreadsheets, sticky notes, and endless email threads.
                    </p>
                </div>

                <div class="reveal mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3" data-reveal-delay="100">
                    <x-feature-card icon="building-2" title="Property Management">
                        Organize every property, unit, and document in one place with a clear, searchable portfolio view.
                    </x-feature-card>
                    <x-feature-card icon="users" title="Tenant Management">
                        Store tenant profiles, contact details, and communication history so nothing ever slips through.
                    </x-feature-card>
                    <x-feature-card icon="file-text" title="Lease Tracking">
                        Track lease terms, renewals, and expirations with automatic reminders before every key date.
                    </x-feature-card>
                    <x-feature-card icon="credit-card" title="Rent Collection">
                        Collect rent online, send invoices, and reconcile payments automatically — no more chasing checks.
                    </x-feature-card>
                    <x-feature-card icon="wrench" title="Maintenance Requests">
                        Let tenants submit requests and manage work orders from open to resolved in a single tidy queue.
                    </x-feature-card>
                    <x-feature-card icon="bar-chart-3" title="Financial Reports">
                        Understand income, expenses, and profitability with clean reports you can export in one click.
                    </x-feature-card>
                </div>
            </div>
        </section>

        {{-- ========================= STATISTICS ========================= --}}
        <section class="border-y border-slate-200/70 bg-white py-16 lg:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="reveal grid grid-cols-2 gap-8 lg:grid-cols-4">
                    <x-stat :value="500" suffix="+" label="Properties Managed" />
                    <x-stat :value="2000" suffix="+" label="Happy Tenants" />
                    <x-stat :value="98" suffix="%" label="Collection Rate" />
                    <x-stat value="24" suffix="/7" label="Cloud Access" />
                </div>
            </div>
        </section>

        {{-- ========================= HOW IT WORKS ======================= --}}
        <section id="pricing" class="py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="reveal mx-auto max-w-2xl text-center">
                    <span class="text-sm font-semibold uppercase tracking-widest text-primary-600">How it works</span>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">
                        Up and running in three simple steps
                    </h2>
                    <p class="mt-4 text-lg text-muted">
                        No lengthy onboarding, no consultants. Go from sign-up to your first collected payment in minutes.
                    </p>
                </div>

                <div class="reveal relative mt-16" data-reveal-delay="100">
                    {{-- connecting line --}}
                    <div class="absolute left-0 right-0 top-8 hidden h-px bg-gradient-to-r from-transparent via-slate-200 to-transparent lg:block"></div>

                    <div class="grid gap-10 lg:grid-cols-3 lg:gap-8">
                        @foreach ([
                            ['01', 'building-2', 'Create Property', 'Add your properties and units with photos, addresses, and lease details in a guided flow.'],
                            ['02', 'user-plus', 'Add Tenant', 'Invite tenants, attach their lease, and set the rent schedule that fits your agreement.'],
                            ['03', 'wallet', 'Collect Rent', 'Sit back as payments arrive on time with automated reminders and instant receipts.'],
                        ] as $step)
                            <div class="relative text-center lg:text-left">
                                <div class="relative z-10 mx-auto flex h-16 w-16 items-center justify-center rounded-2xl border border-slate-200 bg-white text-primary-600 shadow-card lg:mx-0">
                                    <x-icon :name="$step[1]" class="h-7 w-7" />
                                    <span class="absolute -right-2 -top-2 flex h-6 w-6 items-center justify-center rounded-full bg-primary-600 text-[11px] font-bold text-white shadow-soft">{{ $step[0] }}</span>
                                </div>
                                <h3 class="mt-6 text-xl font-semibold text-ink">{{ $step[2] }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-muted">{{ $step[3] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- ======================= CALL TO ACTION ======================= --}}
        <section class="px-4 pb-20 sm:px-6 lg:px-8 lg:pb-28">
            <div class="reveal relative mx-auto max-w-6xl overflow-hidden rounded-[2rem] bg-gradient-to-br from-primary-600 to-primary-800 px-6 py-16 text-center shadow-lift sm:px-12 lg:py-20">
                <div class="pointer-events-none absolute inset-0">
                    <div class="absolute inset-0 opacity-20 [background-image:radial-gradient(circle_at_center,white_1px,transparent_1px)] [background-size:24px_24px] [mask-image:radial-gradient(ellipse_at_center,black,transparent_70%)]"></div>
                    <div class="absolute -top-24 left-1/2 h-72 w-72 -translate-x-1/2 rounded-full bg-white/10 blur-3xl"></div>
                </div>

                <div class="relative">
                    <h2 class="mx-auto max-w-2xl text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                        Ready to modernize your rental business?
                    </h2>
                    <p class="mx-auto mt-4 max-w-xl text-lg text-primary-100">
                        Join hundreds of landlords who ditched the spreadsheets. Set up your portfolio today — it's free to start.
                    </p>
                    <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                        <x-btn :href="route('register')" variant="white" size="lg">
                            Start Free
                            <x-icon name="arrow-right" class="h-5 w-5 transition-transform group-hover:translate-x-0.5" />
                        </x-btn>
                        <x-btn href="#contact" variant="outline-light" size="lg">
                            Talk to Sales
                        </x-btn>
                    </div>
                </div>
            </div>
        </section>

        {{-- =========================== FOOTER =========================== --}}
        <footer id="contact" class="border-t border-slate-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="grid gap-10 lg:grid-cols-4">
                    <div class="lg:col-span-2">
                        <x-brand href="#" mark="h-9 w-9" text="text-xl" />
                        <p class="mt-4 max-w-sm text-sm leading-relaxed text-muted">
                            RentFlow is the modern operating system for landlords and property managers —
                            replacing spreadsheet chaos with one calm, connected dashboard.
                        </p>
                        <div class="mt-6 flex items-center gap-3">
                            @foreach (['twitter', 'github', 'linkedin'] as $social)
                                <a href="#" aria-label="{{ ucfirst($social) }}" class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition-all hover:-translate-y-0.5 hover:border-primary-200 hover:text-primary-600">
                                    <x-icon :name="$social" class="h-4 w-4" />
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-ink">Quick Links</h4>
                        <ul class="mt-4 space-y-3 text-sm text-muted">
                            <li><a href="#features" class="transition-colors hover:text-primary-600">Features</a></li>
                            <li><a href="#pricing" class="transition-colors hover:text-primary-600">Pricing</a></li>
                            <li><a href="{{ route('login') }}" class="transition-colors hover:text-primary-600">Login</a></li>
                            <li><a href="{{ route('register') }}" class="transition-colors hover:text-primary-600">Get Started</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-ink">Contact</h4>
                        <ul class="mt-4 space-y-3 text-sm text-muted">
                            <li><a href="mailto:hello@rentflow.io" class="transition-colors hover:text-primary-600">hello@rentflow.io</a></li>
                            <li><a href="#" class="transition-colors hover:text-primary-600">Privacy Policy</a></li>
                            <li><a href="#" class="transition-colors hover:text-primary-600">Terms of Service</a></li>
                        </ul>
                    </div>
                </div>

                <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-slate-100 pt-8 text-sm text-slate-400 sm:flex-row">
                    <p>&copy; {{ date('Y') }} RentFlow. All rights reserved.</p>
                    <p class="inline-flex items-center gap-1.5">
                        <span class="flex h-2 w-2 rounded-full bg-success"></span>
                        All systems operational
                    </p>
                </div>
            </div>
        </footer>
    </body>
</html>
