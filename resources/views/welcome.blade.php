<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Kadelle Cleaning') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#f4faf4] text-slate-900 antialiased">
        <div class="relative overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(188,242,225,0.65),_transparent_26%),radial-gradient(circle_at_bottom_right,_rgba(220,245,236,0.75),_transparent_26%)] pointer-events-none"></div>
            <header class="relative z-10 border-b border-slate-200 bg-white/85 backdrop-blur-md">
                <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5 lg:px-8">
                    <a href="#" class="font-semibold text-2xl tracking-tight text-slate-950">Kadelle<span class="text-emerald-600">Cleaning</span></a>
                    <nav class="hidden items-center gap-8 text-sm text-slate-700 md:flex">
                        <a href="#home" class="transition hover:text-slate-900">Home</a>
                        <a href="#services" class="transition hover:text-slate-900">Services</a>
                        <a href="#about" class="transition hover:text-slate-900">About</a>
                        <a href="#gift" class="transition hover:text-slate-900">Gift Card</a>
                        <a href="#contact" class="transition hover:text-slate-900">Contact</a>
                    </nav>
                    <div class="hidden items-center gap-3 md:flex">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-900 shadow-sm hover:bg-slate-50">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="rounded-full px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-100">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="rounded-full bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700">Register</a>
                                @endif
                            @endauth
                        @endif
                    </div>
                    <button type="button" class="inline-flex items-center rounded-full border border-slate-200 bg-white p-2 text-slate-700 shadow-sm md:hidden" onclick="document.querySelector('#mobile-menu').classList.toggle('hidden')">
                        <span class="sr-only">Open menu</span>
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M3 5h14a1 1 0 010 2H3a1 1 0 110-2zm0 4h14a1 1 0 010 2H3a1 1 0 110-2zm0 4h14a1 1 0 010 2H3a1 1 0 110-2z" clip-rule="evenodd"/></svg>
                    </button>
                </div>
                <div id="mobile-menu" class="hidden border-t border-slate-200 bg-white/90 px-6 py-4 md:hidden">
                    <div class="space-y-3 text-sm text-slate-700">
                        <a href="#home" class="block">Home</a>
                        <a href="#services" class="block">Services</a>
                        <a href="#about" class="block">About</a>
                        <a href="#gift" class="block">Gift Card</a>
                        <a href="#contact" class="block">Contact</a>
                        <div class="pt-4 border-t border-slate-200">
                            @if (Route::has('login'))
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="block rounded-full bg-slate-100 px-4 py-2 text-center text-sm font-semibold text-slate-900">Dashboard</a>
                                @else
                                    <a href="{{ route('login') }}" class="block rounded-full px-4 py-2 text-center text-sm font-semibold text-slate-900 hover:bg-slate-100">Log in</a>
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="mt-2 block rounded-full bg-emerald-600 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-emerald-700">Register</a>
                                    @endif
                                @endauth
                            @endif
                        </div>
                    </div>
                </div>
            </header>
            <main id="home" class="relative mx-auto max-w-7xl px-6 py-16 lg:px-8 lg:py-24">
                <div class="grid gap-12 lg:grid-cols-[1.05fr_0.95fr] lg:items-center">
                    <section class="space-y-8">
                        <div class="inline-flex items-center gap-3 rounded-full bg-emerald-100 px-4 py-2 text-sm font-semibold text-emerald-800 ring-1 ring-emerald-200">
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-600"></span>
                            Trusted home cleaning with a personal touch
                        </div>
                        <div class="space-y-6 max-w-xl">
                            <h1 class="text-4xl font-semibold tracking-tight text-slate-950 sm:text-5xl">Get a sparkling clean home in one easy booking.</h1>
                            <p class="text-lg leading-8 text-slate-700">Kadelle Cleaning delivers eco-friendly, high-quality home care with trusted professionals and seamless scheduling.</p>
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full bg-emerald-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-500/20 transition hover:bg-emerald-700">Book now</a>
                                <a href="#services" class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-50">View services</a>
                            </div>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-[1.75rem] border border-emerald-100 bg-white p-6 shadow-sm shadow-slate-300/10">
                                <p class="text-xs uppercase tracking-[0.3em] text-emerald-600">Popular service</p>
                                <h2 class="mt-4 text-xl font-semibold text-slate-950">Deep home cleaning</h2>
                                <p class="mt-3 text-sm leading-6 text-slate-600">Full kitchen, bathroom, and living space refresh with eco-safe products.</p>
                            </div>
                            <div class="rounded-[1.75rem] border border-slate-200 bg-slate-50 p-6 shadow-sm shadow-slate-300/10">
                                <p class="text-xs uppercase tracking-[0.3em] text-slate-500">Satisfaction</p>
                                <h2 class="mt-4 text-xl font-semibold text-slate-950">95% customer happiness</h2>
                                <p class="mt-3 text-sm leading-6 text-slate-600">Fast response, trusted cleaners, and spotless results every visit.</p>
                            </div>
                        </div>
                    </section>
                    <section class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-[#effaf0] via-white to-[#d8f3e4] p-6 shadow-2xl shadow-emerald-200/40 sm:p-8">
                        <div class="absolute -left-12 top-4 h-28 w-28 rounded-full bg-emerald-200/80 blur-3xl"></div>
                        <div class="absolute -right-10 top-24 h-28 w-28 rounded-full bg-emerald-300/60 blur-3xl"></div>
                        <div class="relative grid gap-6">
                            <div class="rounded-[2rem] bg-white p-6 shadow-[0_20px_50px_rgba(45,108,82,0.08)]">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-3xl bg-emerald-600 text-white">01</div>
                                    <div>
                                        <p class="text-xs uppercase tracking-[0.3em] text-emerald-600">Book swiftly</p>
                                        <h3 class="mt-2 text-xl font-semibold text-slate-950">Choose your service</h3>
                                    </div>
                                </div>
                                <p class="mt-4 text-sm leading-6 text-slate-600">Select from home cleaning, laundry, organizing, or deep refresh services in seconds.</p>
                            </div>
                            <div class="rounded-[2rem] bg-white p-6 shadow-[0_20px_50px_rgba(45,108,82,0.08)]">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-3xl bg-emerald-600 text-white">02</div>
                                    <div>
                                        <p class="text-xs uppercase tracking-[0.3em] text-emerald-600">Relax</p>
                                        <h3 class="mt-2 text-xl font-semibold text-slate-950">Cleaner arrives</h3>
                                    </div>
                                </div>
                                <p class="mt-4 text-sm leading-6 text-slate-600">Our trained team handles every room with care and attention to detail.</p>
                            </div>
                            <div class="rounded-[2rem] bg-white p-6 shadow-[0_20px_50px_rgba(45,108,82,0.08)]">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-3xl bg-emerald-600 text-white">03</div>
                                    <div>
                                        <p class="text-xs uppercase tracking-[0.3em] text-emerald-600">Enjoy</p>
                                        <h3 class="mt-2 text-xl font-semibold text-slate-950">Home feels brand new</h3>
                                    </div>
                                </div>
                                <p class="mt-4 text-sm leading-6 text-slate-600">Come back to a home that’s refreshed, tidy, and peaceful.</p>
                            </div>
                        </div>
                    </section>
                </div>
                <section id="services" class="mt-16 space-y-10 px-2 sm:px-0">
                    <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-emerald-600">Our services</p>
                            <h2 class="mt-3 text-3xl font-semibold text-slate-950 sm:text-4xl">Complete cleaning solutions for every home.</h2>
                        </div>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full bg-slate-950 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-950/10 hover:bg-slate-800">Book cleaning</a>
                    </div>
                    <div class="grid gap-6 xl:grid-cols-3">
                        <article class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm shadow-slate-300/10">
                            <div class="inline-flex h-14 w-14 items-center justify-center rounded-3xl bg-emerald-100 text-emerald-700">A</div>
                            <h3 class="mt-6 text-xl font-semibold text-slate-950">Home cleaning</h3>
                            <p class="mt-4 text-sm leading-6 text-slate-600">Weekly or one-time home cleaning packages to keep your living space healthy and bright.</p>
                            <ul class="mt-6 space-y-3 text-sm text-slate-600">
                                <li>Kitchen, bathroom and living area cleaning</li>
                                <li>Dusting, vacuuming, and surface polish</li>
                                <li>Safe eco-friendly products</li>
                            </ul>
                        </article>
                        <article class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm shadow-slate-300/10">
                            <div class="inline-flex h-14 w-14 items-center justify-center rounded-3xl bg-emerald-100 text-emerald-700">B</div>
                            <h3 class="mt-6 text-xl font-semibold text-slate-950">Laundry service</h3>
                            <p class="mt-4 text-sm leading-6 text-slate-600">Gentle garment care with wash, dry, fold, and delivery options available.</p>
                            <ul class="mt-6 space-y-3 text-sm text-slate-600">
                                <li>Delicate and everyday laundry care</li>
                                <li>Organized folding and sorting</li>
                                <li>Pickup and return service</li>
                            </ul>
                        </article>
                        <article class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm shadow-slate-300/10">
                            <div class="inline-flex h-14 w-14 items-center justify-center rounded-3xl bg-emerald-100 text-emerald-700">C</div>
                            <h3 class="mt-6 text-xl font-semibold text-slate-950">Gift cards</h3>
                            <p class="mt-4 text-sm leading-6 text-slate-600">Share the gift of a clean home with a simple digital voucher for any service.</p>
                            <ul class="mt-6 space-y-3 text-sm text-slate-600">
                                <li>Instant digital delivery</li>
                                <li>Redeemable for any package</li>
                                <li>Perfect for special occasions</li>
                            </ul>
                        </article>
                    </div>
                </section>
                <section id="about" class="mt-20 rounded-[2rem] bg-emerald-600/10 p-8 sm:p-10">
                    <div class="grid gap-8 lg:grid-cols-[0.95fr_0.85fr] lg:items-center">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-emerald-700">Why choose us</p>
                            <h2 class="mt-4 text-3xl font-semibold text-slate-950 sm:text-4xl">A caring cleaning service built for simplicity.</h2>
                            <p class="mt-4 text-sm leading-7 text-slate-700">We combine skilled cleaners with transparent pricing so your home gets the care it deserves on your schedule.</p>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-3xl bg-white p-6 shadow-sm shadow-slate-300/10">
                                <p class="text-xs uppercase tracking-[0.3em] text-emerald-600">Quick booking</p>
                                <p class="mt-4 text-xl font-semibold text-slate-950">Fast online checkout</p>
                            </div>
                            <div class="rounded-3xl bg-white p-6 shadow-sm shadow-slate-300/10">
                                <p class="text-xs uppercase tracking-[0.3em] text-emerald-600">Trusted teams</p>
                                <p class="mt-4 text-xl font-semibold text-slate-950">Background-checked staff</p>
                            </div>
                            <div class="rounded-3xl bg-white p-6 shadow-sm shadow-slate-300/10">
                                <p class="text-xs uppercase tracking-[0.3em] text-emerald-600">Eco-friendly</p>
                                <p class="mt-4 text-xl font-semibold text-slate-950">Safe, non-toxic cleaning products</p>
                            </div>
                            <div class="rounded-3xl bg-white p-6 shadow-sm shadow-slate-300/10">
                                <p class="text-xs uppercase tracking-[0.3em] text-emerald-600">Satisfaction</p>
                                <p class="mt-4 text-xl font-semibold text-slate-950">Guaranteed great results</p>
                            </div>
                        </div>
                    </div>
                </section>
                <section id="gift" class="mt-20 space-y-8 px-2 sm:px-0">
                    <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm shadow-slate-300/10">
                        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                            <div class="max-w-2xl">
                                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-emerald-600">Gift Card</p>
                                <h2 class="mt-3 text-3xl font-semibold text-slate-950">Give someone a brighter, cleaner day.</h2>
                                <p class="mt-4 text-sm leading-6 text-slate-600">A gift card is an easy, thoughtful present that can be used for any of our home cleaning packages.</p>
                            </div>
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full bg-slate-950 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-950/10 hover:bg-slate-800">Get a gift card</a>
                        </div>
                    </div>
                </section>
                <section id="contact" class="mt-20 rounded-[2rem] bg-slate-950 px-8 py-10 text-white shadow-2xl shadow-slate-950/20 sm:px-10">
                    <div class="grid gap-8 lg:grid-cols-[1fr_0.9fr] lg:items-center">
                        <div>
                            <p class="text-sm uppercase tracking-[0.3em] text-emerald-300">Need help?</p>
                            <h2 class="mt-3 text-3xl font-semibold">Book your home service in minutes.</h2>
                            <p class="mt-4 text-sm leading-7 text-slate-300">Send us a quick message or head to the booking page to reserve a cleaning slot today.</p>
                        </div>
                        <div class="rounded-[2rem] bg-slate-900/95 p-6 ring-1 ring-white/10">
                            <div class="space-y-4">
                                <div class="rounded-3xl bg-slate-800 px-5 py-4">
                                    <p class="text-sm font-semibold text-white">Call us</p>
                                    <p class="mt-2 text-xl font-semibold text-emerald-300">(61) 451-850-409</p>
                                </div>
                                <div class="rounded-3xl bg-slate-800 px-5 py-4">
                                    <p class="text-sm text-slate-300">Book Now</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </body>
</html>
