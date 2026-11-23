<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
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

        $this->redirectIntended(default: auth()->user()->getDashboardRoute(), navigate: true);
    }
}; ?>

<div>
    <div class="mb-6 text-center">
        <h2 class="font-display text-xl font-bold tracking-tight text-[#252633]">Welcome Back</h2>
        <p class="mt-1 text-xs text-[#858795]">Sign in to your SchoolMentor portal account</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="login" class="space-y-4">
        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input wire:model="form.email" id="email" class="block mt-1 w-full" type="email" name="email" required autofocus autocomplete="username" placeholder="name@school.ac.tz" />
            <x-input-error :messages="$errors->get('form.email')" class="mt-1.5 text-xs text-rose-600" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" :value="__('Password')" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-[#792B91] hover:underline" href="{{ route('password.request') }}" wire:navigate>
                        {{ __('Forgot password?') }}
                    </a>
                @endif
            </div>

            <x-text-input wire:model="form.password" id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password"
                            placeholder="••••••••" />

            <x-input-error :messages="$errors->get('form.password')" class="mt-1.5 text-xs text-rose-600" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input wire:model="form.remember" id="remember" type="checkbox" class="h-4 w-4 rounded border-[#E5E7EB] text-[#792B91] focus:ring-[#792B91]/30" name="remember">
            <label for="remember" class="ms-2 text-xs font-medium text-[#858795] cursor-pointer">
                {{ __('Keep me signed in on this device') }}
            </label>
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full justify-center">
                <span>{{ __('Sign In') }}</span>
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                </svg>
            </x-primary-button>
        </div>

        @if (Route::has('register'))
            <div class="mt-6 border-t border-[#E9E9EF] pt-4 text-center">
                <p class="text-xs text-[#858795]">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="font-semibold text-[#792B91] hover:underline" wire:navigate>
                        Create parent account
                    </a>
                </p>
            </div>
        @endif
    </form>
</div>
