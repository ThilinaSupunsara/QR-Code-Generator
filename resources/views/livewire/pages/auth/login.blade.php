<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.auth-split')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="min-h-screen w-full flex bg-slate-50">
    <!-- Left Showcase Panel (Desktop) -->
    <div class="hidden lg:flex lg:w-[52%] xl:w-[55%] relative overflow-hidden bg-[#0B1120] text-white flex-col justify-between p-10 xl:p-14">
        <!-- Ambient Gradient Orbs -->
        <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-indigo-600/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-28 -right-20 w-[28rem] h-[28rem] rounded-full bg-sky-500/20 blur-3xl"></div>

        <!-- Subtle QR Dot Grid Background -->
        <div class="pointer-events-none absolute inset-0 opacity-[0.07]"
             style="background-image: radial-gradient(#94A3B8 1.25px, transparent 1.25px); background-size: 24px 24px;">
        </div>

        <!-- Top Status Pill -->
        <div class="relative z-10 flex items-center justify-between">
            <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-white/5 border border-white/10 backdrop-blur-md">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-sky-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-sky-400"></span>
                </span>
                <span class="text-xs font-medium tracking-wide text-slate-200">Smart QR Code Platform</span>
            </div>
        </div>

        <!-- Center Hero Showcase -->
        <div class="relative z-10 my-auto py-8 max-w-lg mx-auto w-full">
            <!-- Floating QR Emblem with Animated Scan Line -->
            <div class="relative mx-auto w-64 mb-8 flex items-center justify-center">
                <img src="{{ asset('src/images/logo/auth-logo.svg') }}" alt="QR Code Generator" class="w-full h-auto drop-shadow-2xl" />
                <div class="pointer-events-none absolute left-7 right-7 h-0.5 bg-gradient-to-r from-transparent via-sky-400 to-transparent opacity-80 qr-scan-line"></div>
            </div>

            <div class="text-center mb-10">
                <h2 class="text-3xl xl:text-4xl font-bold tracking-tight text-white leading-tight">
                    Create &amp; Manage
                    <span class="bg-gradient-to-r from-sky-400 to-indigo-400 bg-clip-text text-transparent">Smart QR Codes</span>
                </h2>
                <p class="mt-3 text-sm xl:text-base text-slate-400 leading-relaxed">
                    Generate crisp, scannable QR codes for links, businesses, Wi-Fi, and campaigns — all from one streamlined dashboard.
                </p>
            </div>

            <!-- Feature Cards -->
            <div class="grid grid-cols-3 gap-3">
                <div class="rounded-2xl bg-white/[0.04] border border-white/10 p-4 backdrop-blur-sm">
                    <div class="w-9 h-9 rounded-xl bg-indigo-500/20 border border-indigo-400/20 flex items-center justify-center text-indigo-300 mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-xs font-semibold text-white">Instant Create</h3>
                    <p class="mt-1 text-[11px] text-slate-400 leading-snug">Generate high-res QR codes in seconds.</p>
                </div>

                <div class="rounded-2xl bg-white/[0.04] border border-white/10 p-4 backdrop-blur-sm">
                    <div class="w-9 h-9 rounded-xl bg-sky-500/20 border border-sky-400/20 flex items-center justify-center text-sky-300 mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                        </svg>
                    </div>
                    <h3 class="text-xs font-semibold text-white">Custom Style</h3>
                    <p class="mt-1 text-[11px] text-slate-400 leading-snug">Clean exports ready for print &amp; web.</p>
                </div>

                <div class="rounded-2xl bg-white/[0.04] border border-white/10 p-4 backdrop-blur-sm">
                    <div class="w-9 h-9 rounded-xl bg-emerald-500/20 border border-emerald-400/20 flex items-center justify-center text-emerald-300 mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-xs font-semibold text-white">Secure Access</h3>
                    <p class="mt-1 text-[11px] text-slate-400 leading-snug">Protected workspace for your codes.</p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="relative z-10 flex items-center justify-between text-xs text-slate-500">
            <span>&copy; {{ date('Y') }} QR Code Generator</span>
            <span>Fast &middot; Reliable &middot; Vector Quality</span>
        </div>
    </div>

    <!-- Right Sign-In Form Panel -->
    <div class="w-full lg:w-[48%] xl:w-[45%] flex flex-col justify-center items-center px-6 py-12 sm:px-12 relative">
        <div class="w-full max-w-md">
            <!-- Brand Logo -->
            <div class="mb-8 flex justify-center lg:justify-start">
                <img src="{{ asset('src/images/logo/client-logo.svg') }}" alt="QR Code Generator" class="h-14 w-auto" />
            </div>

            <!-- Form Card -->
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-200/80 p-7 sm:p-9">
                <!-- Header -->
                <div class="mb-7">
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                        Welcome back
                    </h1>
                    <p class="mt-1.5 text-sm text-slate-500">
                        Sign in to continue to your QR Code Generator workspace.
                    </p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form wire:submit="login" class="space-y-5" x-data="{ showPassword: false }">
                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
                            {{ __('Email Address') }}
                        </label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <input
                                id="email"
                                type="email"
                                wire:model="form.email"
                                placeholder="you@example.com"
                                required
                                autofocus
                                autocomplete="username"
                                class="block w-full pl-11 pr-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                            />
                        </div>
                        <x-input-error :messages="$errors->get('form.email')" class="mt-1.5" />
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-sm font-medium text-slate-700">
                                {{ __('Password') }}
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" wire:navigate class="text-xs font-medium text-indigo-600 hover:text-indigo-700 transition-colors">
                                    {{ __('Forgot password?') }}
                                </a>
                            @endif
                        </div>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input
                                id="password"
                                :type="showPassword ? 'text' : 'password'"
                                wire:model="form.password"
                                placeholder="Enter your password"
                                required
                                autocomplete="current-password"
                                class="block w-full pl-11 pr-11 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all"
                            />
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none transition-colors"
                                :aria-label="showPassword ? 'Hide password' : 'Show password'"
                            >
                                <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="showPassword" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('form.password')" class="mt-1.5" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <label for="remember" class="inline-flex items-center cursor-pointer select-none">
                            <input
                                wire:model="form.remember"
                                id="remember"
                                type="checkbox"
                                name="remember"
                                class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500/30 transition-colors"
                            />
                            <span class="ms-2.5 text-sm text-slate-600">{{ __('Keep me signed in') }}</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-indigo-600 to-sky-500 hover:from-indigo-700 hover:to-sky-600 shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/40 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-200 disabled:opacity-70"
                    >
                        <span wire:loading.remove wire:target="login">{{ __('Sign In') }}</span>
                        <span wire:loading wire:target="login" class="inline-flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            {{ __('Signing in...') }}
                        </span>
                        <svg wire:loading.remove wire:target="login" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </form>

                @if (Route::has('register'))
                    <p class="mt-6 text-center text-sm text-slate-500">
                        {{ __("Don't have an account?") }}
                        <a href="{{ route('register') }}" wire:navigate class="font-semibold text-indigo-600 hover:text-indigo-700 transition-colors">
                            {{ __('Create one') }}
                        </a>
                    </p>
                @endif
            </div>

            <!-- Mobile Footer -->
            <p class="mt-8 text-center text-xs text-slate-400 lg:hidden">
                &copy; {{ date('Y') }} QR Code Generator. All rights reserved.
            </p>
        </div>
    </div>

    <style>
        @keyframes qrScan {
            0%, 100% {
                top: 14%;
                opacity: 0.3;
            }
            50% {
                top: 52%;
                opacity: 0.95;
            }
        }

        .qr-scan-line {
            animation: qrScan 3.2s ease-in-out infinite;
        }
    </style>
</div>
