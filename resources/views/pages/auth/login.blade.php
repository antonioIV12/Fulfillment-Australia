<!DOCTYPE html>
<html lang="en" :title="__('Log in')">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Client Portal Login | Fullstack Fulfillment Australia</title>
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

<body class="bg-white antialiased overflow-hidden">
    <div class="flex min-h-screen">
        <div class="hidden lg:block relative w-1/2 overflow-hidden bg-slate-900">
            <div class="absolute inset-0 bg-cover bg-center"
                style="
            background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuA5VX89xtd-EVPC7fZOUcnkg-S3f7I2jpwaQkrJ080MTvTH2tWOUfcm5LpCtx5xIidi5FzkWTEUqjyb-M9MjJAxp6b7ywzJRZkWUix5K0eo5_wt4U3lfrKvPBNsM8JTAUxKjTcLv4dsITDir_xnRWDr_6IwUeXD7iLYydOZZQTQwPk8MAvK5yMkBfaQc5BqkxAUDumhnUZ_wNKCg3f918YgkJGnI_k5QuW9gfUw1tHVIlBK1yQsuKYT9vNsBfZBbrW6lm30yyPbjPg&quot;);
          ">
            </div>
            <div class="absolute inset-0 bg-gradient-to-tr from-slate-950/90 via-slate-950/40 to-primary/20"></div>
            <div class="absolute bottom-16 left-16 z-20 max-w-md">
                <div class="flex items-center gap-3 mb-6">
                    <div class="flex items-center justify-center size-10">
                        <span class="material-symbols-outlined text-primary text-3xl">precision_manufacturing</span>
                    </div>
                    <div class="flex flex-col -space-y-1">
                        <h2 class="text-white text-xl font-extrabold tracking-tight">
                            Fullstack
                        </h2>
                        <span class="text-[9px] uppercase tracking-[0.2em] font-bold text-slate-400">Fulfillment
                            Australia</span>
                    </div>
                </div>
                <h1 class="text-white text-4xl font-extrabold leading-tight mb-4">
                    Advanced Medical <br />Logistics Control.
                </h1>
                <p class="text-slate-300 text-lg font-medium leading-relaxed">
                    Access your real-time inventory and global fulfillment dashboard.
                    Built for precision and scale.
                </p>
            </div>
            <div class="absolute top-1/4 right-0 w-64 h-64 bg-primary/10 blur-[120px] rounded-full"></div>
        </div>
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 md:p-24 bg-white">
            <div class="w-full max-w-md">
                <div class="lg:hidden flex items-center gap-3 mb-12">
                    <div class="flex items-center justify-center size-10">
                        <span class="material-symbols-outlined text-primary text-3xl">precision_manufacturing</span>
                    </div>
                    <div class="flex flex-col -space-y-1">
                        <h2 class="text-slate-900 text-xl font-extrabold tracking-tight">
                            Fullstack
                        </h2>
                        <span class="text-[9px] uppercase tracking-[0.2em] font-bold text-slate-500">Fulfillment
                            Australia</span>
                    </div>
                </div>
                <div class="mb-10">
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-2">
                        Welcome Back
                    </h2>
                    <p class="text-slate-500 font-medium">
                        Please enter your details to access the portal.
                    </p>
                </div>
                <form class="space-y-6" method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wider"
                            for="email">Email</label>
                        <input
                            class="w-full px-5 py-4 rounded-xl border-slate-200 focus:ring-primary focus:border-primary transition-all placeholder:text-slate-400 font-medium"
                            name="email" :value="old('email')" type="email" required autofocus autocomplete="email"
                            placeholder="email@example.com" />
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-sm font-bold text-slate-700 uppercase tracking-wider"
                                for="password">Password</label>
                            @if (Route::has('password.request'))
                                <flux:link class="text-xs font-bold text-primary hover:text-[#e55b2e] transition-colors"
                                    :href="route('password.request')" wire:navigate>
                                    {{ __('Forgot your password?') }}
                                </flux:link>
                            @endif
                        </div>
                        <input
                            class="w-full px-5 py-4 rounded-xl border-slate-200 focus:ring-primary focus:border-primary transition-all placeholder:text-slate-400 font-medium"
                            name="password" type="password" required autocomplete="current-password"
                            placeholder="Password" viewable />
                    </div>
                    <flux:button
                        class="w-full bg-primary hover:bg-[#e55b2e] text-white py-4 rounded-xl font-extrabold text-sm transition-all shadow-lg shadow-primary/20 uppercase tracking-widest flex items-center justify-center gap-2 group"
                        variant="primary" type="submit" data-test="login-button">
                        {{ __('Log in') }}
                    </flux:button>
                    <div class="relative flex items-center justify-center py-2">
                        <div class="flex-grow border-t border-slate-100"></div>
                        <span
                            class="flex-shrink mx-4 text-slate-400 text-xs font-bold uppercase tracking-widest">or</span>
                        <div class="flex-grow border-t border-slate-100"></div>
                    </div>
                    <button
                        class="w-full flex items-center justify-center gap-3 px-5 py-4 border border-slate-200 rounded-xl bg-white hover:bg-slate-50 transition-all text-slate-700 font-bold text-sm"
                        type="button">
                        <svg class="w-5 h-5" viewBox="0 0 24 24">
                            <path
                                d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                                fill="#4285F4"></path>
                            <path
                                d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                                fill="#34A853"></path>
                            <path
                                d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"
                                fill="#FBBC05"></path>
                            <path
                                d="M12 5.38c1.62 0 3.06.56 4.21 1.66l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"
                                fill="#EA4335"></path>
                        </svg>
                        Sign in with Google
                    </button>
                </form>
                @if (Route::has('register'))
                    <div class="mt-12 text-center">
                        <p class="text-slate-500 font-medium">
                            Don't have an account?
                            <flux:link class="text-primary font-extrabold hover:underline ml-1"
                                :href="route('register')" wire:navigate>{{ __('Sign up') }}</flux:link>
                        </p>
                    </div>
                @endif

                <div class="mt-16 pt-10 border-t border-slate-50">
                    <h3 class="text-slate-400 font-bold uppercase tracking-[0.25em] text-[10px] text-center mb-8">
                        TRUSTED CARRIER NETWORK
                    </h3>
                    <div class="flex justify-center items-center gap-10">
                        <img alt="Australia Post"
                            class="h-6 w-auto grayscale opacity-50 hover:grayscale-0 hover:opacity-100 transition-all duration-300"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAQt3kVXe_TsBzpiHlrjxQP78r9u-4bML6QeJ_mT5PmrjOl4_OJQGZ-KYbghly3tgwAvqOoLxmnAYyXL57vwQz7FiL64k3yYkf2dpMOHWWsSE1u12d5wWP2Mpl56nKKJxruun-ZWG7ea84A9PpGCApUFUrIim72iQUwI5L8aEiWF4Bzs90WWejJCxG1yJkPHy7iD9icDSuEGQIdoYJDWdBAVl0kqyTs_H1PKPwuQoEg8KzAqOs9beJDDB_UgEpr_ih4ub9hGwe29T8" />
                        <img alt="DHL"
                            class="h-5 w-auto grayscale opacity-50 hover:grayscale-0 hover:opacity-100 transition-all duration-300"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuApdqfSi2Js0PCWZTZwbo7AiSg1X83o-2v-VmTHHEcjSz8BDqlj2PAAYf4UKyb8ULOxje6n6mTT8xsC8wH9VnHVmXa8qDm5MfzyEgvyIJ0tpG70Wfz9tuuIay_gIQXlq3yqOboOOyI48n5jWuoNtlThgt2w7MtPupGsdQZnAsyX6zduGf7fZ4SzIx-WJGmfgizyKpr9tjbr-y675cdcdbQIcegEZqNQ1wSWYPqZUT77AK9b4lUK-j-D7d-i9vwn1GOAsKu590XoN-Y" />
                        <img alt="USPS"
                            class="h-6 w-auto grayscale opacity-50 hover:grayscale-0 hover:opacity-100 transition-all duration-300"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuBhh9HoZAUEA-KZvjGnXobpkOPzPJq99fZFOMWX2MtSie1vmXImHy_YIcvJEg-nmkYietsBsL1SIFrLEIDFpYfhGRSaULhoQ3IIlEyMeiiAo2PnoruBbAecMWXRYfhNE2zxtyrdFcBErvAXPcu8lILdT0AFboaAdaOKzPmD1miikQ4xfZ3P7T77ll2ux0zZhXqRxSqpF5W8CGJbFcJpSyeGHhRNZIBo1VzhxtzNXDfR8hYYLlLjgn2St5HloNqiky4CZ8GTdRL7exs" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
