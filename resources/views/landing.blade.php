<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>{{ __('landing') }} - {{ config('app.name', 'Laravel') }}</title>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <style type="text/tailwindcss">
        :root {
            --brand-orange: #ff6633;
            --brand-blue-light: #b8cce4;
            --brand-navy: #1a1c1e;
        }

        @layer base {
            body {
                font-family: "Plus Jakarta Sans", sans-serif;
            }
        }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#FF6633",
                        "accent-blue": "#B8CCE4",
                        "background-light": "#fcfdfe",
                        "background-dark": "#0f1113",
                    },
                    borderRadius: {
                        pill: "9999px",
                    },
                },
            },
        };
    </script>

</head>

<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 antialiased">
    <div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
        <header
            class="sticky top-0 z-50 w-full bg-white/95 dark:bg-background-dark/95 backdrop-blur-md border-b border-slate-100 dark:border-slate-800">
            <div class="flex h-16 sm:h-24 items-center justify-between px-4 sm:px-10 max-w-[1440px] mx-auto w-full">
                <div class="flex items-center gap-3">
                    <div class="flex items-center justify-center size-10 sm:size-12">
                        <span class="material-symbols-outlined text-primary text-3xl">precision_manufacturing</span>
                    </div>
                    <div class="flex flex-col -space-y-1">
                        <h2 class="text-slate-900 dark:text-white text-xl sm:text-2xl font-extrabold tracking-tight">
                            Fullstack
                        </h2>
                        <span class="text-[10px] uppercase tracking-[0.2em] font-bold text-slate-500">Fulfillment
                            Australia</span>
                    </div>
                </div>
                <nav class="hidden lg:flex items-center gap-10">
                    <a class="text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-primary text-sm font-bold transition-colors uppercase tracking-wider"
                        href="#services">Services</a>
                    <a class="text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-primary text-sm font-bold transition-colors uppercase tracking-wider"
                        href="#integrations">Integrations</a>
                    <a class="text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-primary text-sm font-bold transition-colors uppercase tracking-wider"
                        href="#locations">Locations</a>
                    <a class="text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-primary text-sm font-bold transition-colors uppercase tracking-wider"
                        href="#contact">Contact</a>
                </nav>
                <div class="flex items-center gap-4 sm:gap-6">
                    @if (Route::has('login'))
                        <nav class="flex items-center justify-end gap-4">
                            @auth
                                <a href="{{ route('dashboard') }}"
                                    class="flex items-center justify-center rounded-pill bg-primary hover:bg-[#e55b2e] text-white text-sm font-extrabold px-6 sm:px-8 py-3 transition-all shadow-lg shadow-primary/25">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}"
                                    class="flex items-center justify-center rounded-pill bg-primary hover:bg-[#e55b2e] text-white text-sm font-extrabold px-6 sm:px-8 py-3 transition-all shadow-lg shadow-primary/25">
                                    Log in
                                </a>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}"
                                        class="flex items-center justify-center rounded-pill bg-primary hover:bg-[#e55b2e] text-white text-sm font-extrabold px-6 sm:px-8 py-3 transition-all shadow-lg shadow-primary/25">
                                        Register
                                    </a>
                                @endif
                            @endauth
                        </nav>
                    @endif
                    {{-- <button
              class="hidden sm:flex items-center gap-2 px-5 py-2.5 rounded-pill border-2 border-primary/20 text-primary font-bold text-sm hover:bg-primary/5 transition-all">
              <span class="material-symbols-outlined text-sm">login</span>
              CLIENT LOGIN
            </button>
            <button
              class="flex items-center justify-center rounded-pill bg-primary hover:bg-[#e55b2e] text-white text-sm font-extrabold px-6 sm:px-8 py-3 transition-all shadow-lg shadow-primary/25">
              <span>GET A QUOTE</span>
            </button> --}}
                </div>
            </div>
        </header>
        <main class="flex-grow flex flex-col items-center w-full">
            <section class="w-full max-w-[1440px] px-4 sm:px-10 py-6 sm:py-8">
                <div
                    class="relative overflow-hidden rounded-[2rem] bg-slate-900 shadow-2xl min-h-[600px] lg:min-h-[700px] flex items-center">
                    <div class="absolute inset-0 z-0 bg-cover bg-center"
                        style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuA5VX89xtd-EVPC7fZOUcnkg-S3f7I2jpwaQkrJ080MTvTH2tWOUfcm5LpCtx5xIidi5FzkWTEUqjyb-M9MjJAxp6b7ywzJRZkWUix5K0eo5_wt4U3lfrKvPBNsM8JTAUxKjTcLv4dsITDir_xnRWDr_6IwUeXD7iLYydOZZQTQwPk8MAvK5yMkBfaQc5BqkxAUDumhnUZ_wNKCg3f918YgkJGnI_k5QuW9gfUw1tHVIlBK1yQsuKYT9vNsBfZBbrW6lm30yyPbjPg");'>
                    </div>
                    <div
                        class="absolute inset-0 z-10 bg-gradient-to-r from-slate-950/95 via-slate-950/70 to-primary/10">
                    </div>
                    <div class="relative z-20 flex flex-col px-6 sm:px-16 py-20 max-w-4xl">
                        <div
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-pill bg-white/10 border border-white/20 w-fit mb-8 backdrop-blur-md">
                            <span class="material-symbols-outlined text-primary text-sm">hub</span>
                            <span class="text-white text-[11px] font-extrabold uppercase tracking-[0.15em]">Australia's
                                Advanced Logistics Partner</span>
                        </div>
                        <h1
                            class="text-white text-5xl sm:text-6xl lg:text-7xl font-extrabold leading-[1.05] tracking-tight mb-8">
                            SEAMLESS.<br />
                            <span class="text-primary">DEPENDABLE.</span>
                        </h1>
                        <p class="text-slate-300 text-lg sm:text-xl leading-relaxed mb-12 max-w-2xl font-medium">
                            Redefining precision fulfillment across the Australian market. Powered by Extensiv, we
                            provide real-time visibility and same-day dispatch for high-growth brands.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-5">
                            <button
                                class="flex items-center justify-center h-14 px-10 rounded-pill bg-primary hover:bg-[#e55b2e] text-white font-extrabold text-base transition-all shadow-xl shadow-primary/30 group">
                                QUICK QUOTE FLOW
                                <span
                                    class="material-symbols-outlined ml-2 group-hover:translate-x-1 transition-transform text-xl">arrow_right_alt</span>
                            </button>
                            <button
                                class="flex items-center justify-center h-14 px-10 rounded-pill bg-white/10 hover:bg-white/20 border border-white/20 backdrop-blur-md text-white font-bold text-base transition-all">
                                <span class="material-symbols-outlined mr-2 text-xl">settings_input_component</span>
                                API SPECS
                            </button>
                        </div>
                        <div
                            class="mt-16 pt-10 border-t border-white/10 flex flex-wrap gap-10 text-slate-300 text-xs font-bold uppercase tracking-widest">
                            <div class="flex items-center gap-3">
                                <div class="size-8 rounded-full bg-accent-blue/20 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-accent-blue text-lg">api</span>
                                </div>
                                <span>REAL-TIME API INTEGRATION</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="size-8 rounded-full bg-accent-blue/20 flex items-center justify-center">
                                    <span
                                        class="material-symbols-outlined text-accent-blue text-lg">local_shipping</span>
                                </div>
                                <span>SAME-DAY DISPATCH</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="w-full max-w-[1440px] px-4 sm:px-10 py-24" id="services">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div
                        class="bg-white dark:bg-slate-900 p-10 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-xl shadow-slate-200/50 dark:shadow-none flex flex-col gap-6 group hover:border-primary/30 transition-all duration-300">
                        <div
                            class="size-14 rounded-2xl bg-accent-blue/10 flex items-center justify-center text-primary mb-2 group-hover:bg-primary group-hover:text-white transition-all">
                            <span class="material-symbols-outlined text-3xl">inventory_2</span>
                        </div>
                        <h3 class="text-2xl font-extrabold text-slate-900 dark:text-white">Real-Time Inventory</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Live dashboard tracking for stock
                            levels across all hubs, ensuring automated replenishment and zero stock-outs.</p>
                    </div>
                    <div
                        class="bg-white dark:bg-slate-900 p-10 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-xl shadow-slate-200/50 dark:shadow-none flex flex-col gap-6 group hover:border-primary/30 transition-all duration-300">
                        <div
                            class="size-14 rounded-2xl bg-accent-blue/10 flex items-center justify-center text-primary mb-2 group-hover:bg-primary group-hover:text-white transition-all">
                            <span class="material-symbols-outlined text-3xl">terminal</span>
                        </div>
                        <h3 class="text-2xl font-extrabold text-slate-900 dark:text-white">API First Philosophy</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Seamlessly connect your Shopify,
                            WooCommerce, or custom ERP. Our API provides instant order sync and tracking updates.</p>
                    </div>
                    <div
                        class="bg-white dark:bg-slate-900 p-10 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-xl shadow-slate-200/50 dark:shadow-none flex flex-col gap-6 group hover:border-primary/30 transition-all duration-300">
                        <div
                            class="size-14 rounded-2xl bg-accent-blue/10 flex items-center justify-center text-primary mb-2 group-hover:bg-primary group-hover:text-white transition-all">
                            <span class="material-symbols-outlined text-3xl">bolt</span>
                        </div>
                        <h3 class="text-2xl font-extrabold text-slate-900 dark:text-white">Extensiv Powered</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Leveraging the industry's most
                            powerful fulfillment platform to provide enterprise-grade reliability for any business size.
                        </p>
                    </div>
                </div>
            </section>
            <section class="w-full bg-[#f8faff] dark:bg-slate-950 py-24 lg:py-32 relative overflow-hidden">
                <div class="max-w-[1440px] mx-auto px-4 sm:px-10">
                    <div class="grid lg:grid-cols-2 gap-16 lg:gap-32 items-center">
                        <div class="w-full">
                            <div class="mb-10">
                                <span
                                    class="text-primary font-extrabold tracking-[0.2em] uppercase text-xs mb-4 block">THE
                                    FULLSTACK DIFFERENCE</span>
                                <h2
                                    class="text-5xl lg:text-6xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight">
                                    Why Us?</h2>
                            </div>
                            <div class="space-y-8">
                                <p class="text-slate-600 dark:text-slate-300 text-xl leading-relaxed font-medium">
                                    We treat our clients with the same level of respect and care that you show your
                                    customers. It's a simple philosophy, but one that is often missing in the logistics
                                    industry.
                                </p>
                                <p class="text-slate-600 dark:text-slate-300 text-lg leading-relaxed">
                                    We work tirelessly to optimise your inventory management, ensuring your products are
                                    stored safely, picked accurately, and shipped efficiently. Our goal is to be an
                                    extension of your brand.
                                </p>
                            </div>
                            <div class="mt-12 flex items-center gap-6">
                                <div class="h-[2px] bg-accent-blue/30 w-16"></div>
                                <span
                                    class="text-slate-500 dark:text-slate-400 font-bold uppercase text-xs tracking-widest">Australian
                                    Owned &amp; Operated</span>
                            </div>
                        </div>
                        <div class="w-full">
                            <div
                                class="bg-white dark:bg-slate-900 rounded-[2.5rem] p-10 lg:p-14 shadow-2xl shadow-slate-200/60 dark:shadow-none border border-slate-100 dark:border-slate-800 relative">
                                <div class="absolute -top-6 -right-6 w-40 h-40 bg-accent-blue/10 rounded-full blur-3xl">
                                </div>
                                <div class="relative z-10">
                                    <div class="flex items-center gap-5 mb-10">
                                        <div
                                            class="size-16 rounded-2xl bg-primary text-white flex items-center justify-center shadow-xl shadow-primary/25">
                                            <span class="material-symbols-outlined text-3xl">verified_user</span>
                                        </div>
                                        <h3 class="text-3xl font-extrabold text-slate-900 dark:text-white">Peace of
                                            Mind</h3>
                                    </div>
                                    <p class="text-slate-600 dark:text-slate-400 text-lg leading-relaxed mb-10">
                                        When you partner with Fullstack Fulfillment, you can rest easy knowing your
                                        logistics are in good hands with experienced professionals.
                                    </p>
                                    <ul class="space-y-6">
                                        <li class="flex items-start gap-4">
                                            <div class="mt-1 bg-accent-blue/20 rounded-full p-1">
                                                <span
                                                    class="material-symbols-outlined text-primary text-xl block">check_circle</span>
                                            </div>
                                            <span
                                                class="text-slate-700 dark:text-slate-300 font-semibold text-lg">Dedicated
                                                account managers for personalized support</span>
                                        </li>
                                        <li class="flex items-start gap-4">
                                            <div class="mt-1 bg-accent-blue/20 rounded-full p-1">
                                                <span
                                                    class="material-symbols-outlined text-primary text-xl block">check_circle</span>
                                            </div>
                                            <span
                                                class="text-slate-700 dark:text-slate-300 font-semibold text-lg">Transparent
                                                reporting and real-time data access</span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="mt-14 pt-10 border-t border-surface-container-high">
                                    <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                                        <div class="flex -space-x-3">
                                            <img alt="Team member"
                                                class="w-14 h-14 rounded-full border-4 border-surface-container-lowest"
                                                data-alt="Portrait of a smiling professional male architect"
                                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuCOTUSvz9gtK0HvphwmGprXdWn-KK8s1FfnY7er2afy8E03Ewg3uwOj0g2A_b-PCHopHlOG8IZXwujq1zc3kOZk7HFKNY61mQH8egGONtrTGBXmsZm79VH_IyTvAKKpIbz6mk8CFUALdv2wXatsMDqc28k32uZiRg-Tsx8N0A4sU9k9LIfmxMj3pJv-kLYDK4wben51Yx0Hcn0Mzkqo8SDSR_lp_HoYHyR2HZLtHcKuRG1nXh8TCWdbmXQn34nKi1ouzn6RxDhPk7g" />
                                            <img alt="Team member"
                                                class="w-14 h-14 rounded-full border-4 border-surface-container-lowest"
                                                data-alt="Portrait of a professional female creative director"
                                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAVgX0fk-R62qYGwd1dwPSefsJRgjkImXbPuNqP4unMPyiOKvvnRtZCORyZ-E-73DtzPqi__hnwe6w0KxrDEg_DQZ-TY2AjGJjomgdDC2Sc4tC7F5BltVeZ-YDwAG3m-7pkLNV6jFU7mHjT4ogPMnmmtnKvySNatZIMNPoJVmEgJxMKgQeAS6CQRBWU61RMEXtw1J0whMWLxX2-T5w1LF_CK20IN3T_En87-PCbZOr_LP1jlDZ05Dqq7mDEOQ2jufUEtXgN32WqpjI" />
                                            <div
                                                class="w-14 h-14 rounded-full border-4 border-surface-container-lowest bg-primary flex items-center justify-center text-white text-xs font-bold">
                                                +12
                                            </div>
                                        </div>
                                        <div class="space-y-1">
                                            <span
                                                class="font-label text-xs text-on-surface-variant uppercase tracking-widest font-bold">Experienced
                                                Team</span>
                                            <p class="text-sm text-on-secondary-container">Over 25 years of combined
                                                expertise</p>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="w-full bg-slate-50 dark:bg-slate-950 py-24 relative overflow-hidden" id="integrations">
                <div class="max-w-[1440px] mx-auto px-4 sm:px-10">
                    <div class="grid lg:grid-cols-2 gap-16 items-center">
                        <div class="order-2 lg:order-1">
                            <div class="relative rounded-3xl overflow-hidden shadow-2xl">
                                <div class="absolute inset-0 bg-primary/10 flex items-center justify-center">
                                    <span
                                        class="material-symbols-outlined text-9xl text-primary opacity-20">integration_instructions</span>
                                </div>
                                <img alt="Platform Dashboard"
                                    class="w-full aspect-video object-cover mix-blend-overlay"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAIPihmaJtNyEWLQ-OL2BSLFQ2WcMhIpHvpNHD-mlfdepheTwEyLtxXdyRg3Yck9NGN-IAlKck7tLQIytitm7hkzmLUDu0tAO7IwkiGCG2wNNMQVZGsDQjHCb7o68X1rp1Y8fBp1i1UTINywvfx6NCidcCfw35KO88SoBf2RHVUsPTR4J5yVc2tkVWz0xPdfQCg6ykPi912KHpIMbrA1NA37T-okAtBX4b18Ic5R7N1meY886v0HOkucme2l6L6mJg20ySXmF8SOTk" />
                            </div>
                        </div>
                        <div class="order-1 lg:order-2">
                            <span
                                class="text-primary font-extrabold tracking-[0.2em] uppercase text-xs mb-4 block">World-Class
                                Infrastructure</span>
                            <h2 class="text-4xl lg:text-5xl font-extrabold text-slate-900 dark:text-white mb-6">Built
                                on Extensiv</h2>
                            <p class="text-slate-600 dark:text-slate-300 text-lg leading-relaxed mb-8">
                                We utilize the Extensiv (formerly 3PL Central) fulfillment ecosystem to give you the
                                most robust technology stack in Australia. This means enterprise-level security, 99.9%
                                uptime, and an ecosystem that grows with your volume.
                            </p>
                            <ul class="space-y-4">
                                <li class="flex items-center gap-3 font-semibold text-slate-700 dark:text-slate-200">
                                    <span class="material-symbols-outlined text-primary">check_circle</span>
                                    Direct EDI &amp; eCommerce Integrations
                                </li>
                                <li class="flex items-center gap-3 font-semibold text-slate-700 dark:text-slate-200">
                                    <span class="material-symbols-outlined text-primary">check_circle</span>
                                    Advanced Warehouse Management (WMS)
                                </li>
                                <li class="flex items-center gap-3 font-semibold text-slate-700 dark:text-slate-200">
                                    <span class="material-symbols-outlined text-primary">check_circle</span>
                                    Smart Rate Shopping for Lowest Carrier Costs
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>
            <section class="w-full bg-white dark:bg-background-dark py-24" id="locations">
                <div class="max-w-[1440px] mx-auto px-4 sm:px-10">
                    <div class="text-center mb-16">
                        <span
                            class="text-primary font-extrabold tracking-[0.2em] uppercase text-xs mb-4 block">Strategic
                            Distribution</span>
                        <h2 class="text-4xl lg:text-5xl font-extrabold text-slate-900 dark:text-white mb-6">Strategic
                            Hub Locations</h2>
                        <p class="text-slate-600 dark:text-slate-400 text-lg max-w-2xl mx-auto">Our multi-node network
                            ensures 95% of the Australian population is within next-day delivery range.</p>
                    </div>
                    <div
                        class="relative w-full max-w-5xl mx-auto aspect-[16/10] sm:aspect-[4/3] rounded-[3rem] overflow-hidden bg-slate-50 dark:bg-slate-900/20 border border-slate-100 dark:border-slate-800">
                        <div class="absolute inset-0 flex items-center justify-center p-8 md:p-12 pointer-events-none">
                            <svg class="w-full h-full text-slate-200 dark:text-slate-800 fill-current opacity-80"
                                viewBox="0 0 1000 850" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M784.5 540.2c-5.2 2.1-15.5 12.4-15.5 12.4s-3.1 4.1-4.1 6.2c-1.1 2.1-5.2 4.1-7.2 5.2-2.1 1-5.2 5.2-7.2 6.2s-5.2 2.1-7.2 2.1c-2.1 0-5.2 1-7.2 3.1-2.1 2.1-5.2 3.1-7.2 4.1-2.1 1-10.3 4.1-12.4 4.1-2.1 0-7.2 1-9.3 1-2.1 0-7.2 0-8.2-1-1.1-1-5.2-4.1-6.2-5.2-1-1-4.1-5.2-5.2-7.2-1-2.1-5.2-5.2-6.2-7.2s-4.1-8.2-4.1-10.3c0-2.1-1-5.2-1-7.2 0-2.1 1-5.2 2.1-7.2 1-2.1 4.1-10.3 5.2-12.4 1-2.1 3.1-5.2 5.2-7.2s5.2-8.2 6.2-10.3c1-2.1 1-5.2 1-7.2 0-2.1-1-5.2-2.1-7.2s-1-5.2-1-7.2c0-2.1 1-6.2 3.1-8.2 2.1-2.1 5.2-8.2 7.2-10.3s4.1-7.2 6.2-9.3c2.1-2.1 10.3-8.2 13.4-9.3 3.1-1 8.2-5.2 11.3-7.2s8.2-3.1 11.3-4.1c3.1-1 10.3-2.1 14.4-3.1 4.1-1 9.3-3.1 12.4-3.1 3.1 0 7.2 0 9.3 0 2.1 0 7.2.1 10.3.1 3.1 0 7.2 1 10.3 2.1 3.1 1 7.2 2.1 9.3 3.1 2.1 1 9.3 3.1 12.4 4.1 3.1 1 8.2 3.1 11.3 4.1 3.1 1 9.3 3.1 12.4 5.2 3.1 2.1 8.2 5.2 11.3 7.2 3.1 2.1 9.3 6.2 12.4 9.3 3.1 3.1 8.2 8.2 10.3 11.3s5.2 9.3 7.2 12.4 5.2 10.3 6.2 13.4c1 3.1 2.1 10.3 3.1 13.4s2.1 9.3 3.1 12.4c0 3.1-1 8.2-2.1 11.3-1 3.1-4.1 12.4-6.2 16.5l-20.6 35z">
                                </path>
                                <path
                                    d="M220 50l40 10 30-5 20 15 50 10 30 20 40 5 60-15 40 5 30 20 10 40 25 30 15 50-5 60 15 40 30 20 20 40-10 60 5 40-20 30-40 10-50-5-30 15-40 40-60 10-40-5-30-20-50-5-40 15-60 5-40-20-20-40-5-60 10-50 20-40 5-60-15-40-30-20-25-30-10-40-30-20-40-5-30-20z"
                                    opacity="0.1"></path>
                            </svg>
                        </div>
                        <div class="relative w-full aspect-[4/3] bg-cover bg-center overflow-hidden rounded-3xl shadow-xl"
                            style='background-image: url("https://smartimagehq.com/canetoadtimes/images/utility/brisbane_delivery_area_2412042330.png");'>

                            <div class="absolute top-[28%] left-[32%]">
                                <div class="relative group">
                                    <div
                                        class="size-5 bg-white rounded-full flex items-center justify-center border-[3px] border-[#ff5a3c] shadow-lg">
                                    </div>

                                    <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-3 w-44">
                                        <div class="bg-white rounded-xl p-3 shadow-2xl border border-slate-100">
                                            <div class="flex flex-col">
                                                <span
                                                    class="text-slate-900 font-extrabold text-sm uppercase tracking-tight">Melbourne</span>
                                                <p class="text-[10px] text-slate-500 font-medium mb-2">Southern
                                                    Logistics Hub</p>
                                                <div>
                                                    <span
                                                        class="px-2 py-0.5 rounded-full bg-green-100 text-green-600 text-[8px] font-bold uppercase border border-green-200">Operational</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="absolute top-[38%] right-[13%]">
                                <div class="relative group">
                                    <div
                                        class="size-5 bg-white rounded-full flex items-center justify-center border-[3px] border-[#ff5a3c] shadow-lg">
                                    </div>

                                    <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-3 w-44">
                                        <div class="bg-white rounded-xl p-3 shadow-2xl border border-slate-100">
                                            <div class="flex flex-col">
                                                <span
                                                    class="text-slate-900 font-extrabold text-sm uppercase tracking-tight">Brisbane</span>
                                                <p class="text-[10px] text-slate-500 font-medium mb-2">Northern Gateway
                                                    Center</p>
                                                <div>
                                                    <span
                                                        class="px-2 py-0.5 rounded-full bg-green-100 text-green-600 text-[8px] font-bold uppercase border border-green-200">Operational</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="absolute top-[68%] right-[20%]">
                                <div class="relative group">
                                    <div
                                        class="size-7 bg-[#ff5a3c] rounded-full flex items-center justify-center border-[3px] border-white shadow-xl">
                                        <span class="text-white text-[14px]">★</span>
                                    </div>

                                    <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-3 w-48">
                                        <div class="bg-white rounded-xl p-3 shadow-2xl border border-slate-100">
                                            <div class="flex flex-col">
                                                <span
                                                    class="text-slate-900 font-extrabold text-sm uppercase tracking-tight">Sydney</span>
                                                <p class="text-[10px] text-slate-500 font-medium mb-2">Flagship
                                                    Distribution Center</p>
                                                <div>
                                                    <span
                                                        class="px-2 py-0.5 rounded-full bg-orange-100 text-[#ff5a3c] text-[8px] font-bold uppercase border border-orange-200">Headquarters</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-16">
                        <div
                            class="bg-white dark:bg-slate-900/50 p-6 rounded-2xl border border-slate-100 dark:border-slate-800 flex flex-col items-center text-center">
                            <span class="text-3xl font-extrabold text-primary mb-1">95%</span>
                            <p class="text-slate-500 dark:text-slate-400 text-sm font-bold uppercase tracking-widest">
                                Next Day Reach</p>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900/50 p-6 rounded-2xl border border-slate-100 dark:border-slate-800 flex flex-col items-center text-center">
                            <span class="text-3xl font-extrabold text-primary mb-1">24h</span>
                            <p class="text-slate-500 dark:text-slate-400 text-sm font-bold uppercase tracking-widest">
                                Processing Guarantee</p>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900/50 p-6 rounded-2xl border border-slate-100 dark:border-slate-800 flex flex-col items-center text-center">
                            <span class="text-3xl font-extrabold text-primary mb-1">100%</span>
                            <p class="text-slate-500 dark:text-slate-400 text-sm font-bold uppercase tracking-widest">
                                Digital Visibility</p>
                        </div>
                    </div>
                </div>
            </section>
            <section class="w-full max-w-[1440px] mx-auto px-4 sm:px-10 py-12" id="contact">
                <div class="bg-[#ff5722] rounded-[2rem] p-10 lg:p-16 text-white relative overflow-hidden shadow-2xl">

                    <div class="absolute inset-0 opacity-10">
                        <svg height="100%" width="100%">
                            <pattern height="40" id="grid-cta" patternUnits="userSpaceOnUse" width="40">
                                <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="1"></path>
                            </pattern>
                            <rect fill="url(#grid-cta)" height="100%" width="100%"></rect>
                        </svg>
                    </div>

                    <div class="relative z-10 flex flex-col items-center text-center max-w-3xl mx-auto">

                        <h2 class="text-4xl md:text-5xl font-bold mb-4 tracking-tight">
                            Ready to Optimize Your Supply Chain?
                        </h2>

                        <p class="text-white/90 text-lg md:text-xl mb-10 leading-relaxed font-normal">
                            Join leading Australian healthcare brands who trust Fullstack Fulfillment for their
                            logistics needs.
                        </p>

                        <button
                            class="w-full max-w-xs bg-white hover:bg-slate-100 text-[#ff5722] py-4 rounded-full font-bold transition-all uppercase tracking-widest shadow-md">
                            Contact Us Now!
                        </button>

                    </div>
                </div>
            </section>
        </main>
        <footer class="bg-white dark:bg-slate-950 border-t border-slate-100 dark:border-slate-900 py-16">
            <div class="max-w-[1440px] mx-auto px-4 sm:px-10">
                <div class="flex flex-col md:flex-row justify-between items-start gap-12 mb-16">
                    <div class="max-w-xs">
                        <div class="flex items-center gap-3 mb-6">
                            <span
                                class="material-symbols-outlined text-primary text-4xl">precision_manufacturing</span>
                            <div class="flex flex-col -space-y-1">
                                <h2 class="text-slate-900 dark:text-white text-2xl font-extrabold tracking-tight">
                                    Fullstack
                                </h2>
                                <span
                                    class="text-[10px] uppercase tracking-[0.2em] font-bold text-slate-500">Fulfillment
                                    Australia</span>
                            </div>
                        </div>
                        <p class="text-slate-500 dark:text-slate-400 font-medium leading-relaxed">
                            High-end fulfillment services for the Australian market. Powered
                            by Extensiv.
                        </p>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-12 lg:gap-24">
                        <div>
                            <h4
                                class="font-extrabold text-slate-900 dark:text-white uppercase tracking-widest text-xs mb-6">
                                Solutions
                            </h4>
                            <ul class="space-y-4">
                                <li>
                                    <a class="text-slate-500 hover:text-primary transition-colors font-medium"
                                        href="#">DTC Fulfillment</a>
                                </li>
                                <li>
                                    <a class="text-slate-500 hover:text-primary transition-colors font-medium"
                                        href="#">Pick &amp; Pack</a>
                                </li>
                                <li>
                                    <a class="text-slate-500 hover:text-primary transition-colors font-medium"
                                        href="#">B2B Logistics</a>
                                </li>
                            </ul>
                        </div>
                        <div>
                            <h4
                                class="font-extrabold text-slate-900 dark:text-white uppercase tracking-widest text-xs mb-6">
                                Company
                            </h4>
                            <ul class="space-y-4">
                                <li>
                                    <a class="text-slate-500 hover:text-primary transition-colors font-medium"
                                        href="#">About Us</a>
                                </li>
                                <li>
                                    <a class="text-slate-500 hover:text-primary transition-colors font-medium"
                                        href="#locations">Locations</a>
                                </li>
                                <li>
                                    <a class="text-slate-500 hover:text-primary transition-colors font-medium"
                                        href="#contact">Contact</a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <h4
                                class="font-extrabold text-slate-900 dark:text-white uppercase tracking-widest text-xs mb-6">
                                Support
                            </h4>
                            <ul class="space-y-4">
                                <li>
                                    <a class="text-slate-500 hover:text-primary transition-colors font-medium"
                                        href="#">Client Login</a>
                                </li>
                                <li>
                                    <a class="text-slate-500 hover:text-primary transition-colors font-medium"
                                        href="#">API Docs</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div
                    class="pt-8 border-t border-slate-100 dark:border-slate-900 flex flex-col sm:flex-row justify-between items-center gap-4 text-slate-400 text-sm font-medium">
                    <p>© 2024 Fullstack Fulfillment Australia. All rights reserved.</p>
                    <div class="flex gap-8">
                        <a class="hover:text-primary transition-colors" href="#">Privacy Policy</a>
                        <a class="hover:text-primary transition-colors" href="#">Terms of Service</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    @if (Route::has('login'))
        <div class="h-14.5 hidden lg:block"></div>
    @endif
</body>

</html>
