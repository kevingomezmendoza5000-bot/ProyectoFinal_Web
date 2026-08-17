<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-xl text-brand-text leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-brand-surface border border-brand-border overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-brand-text">
                    <p class="text-lg font-display font-semibold mb-1">{{ __("You're logged in!") }}</p>
                    <p class="text-sm text-brand-textMuted">
                        {{ __('This is your account dashboard — from here you can manage your profile, update your personal information, and check your order history.') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>