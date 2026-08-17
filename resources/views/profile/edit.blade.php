<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-xl text-brand-text leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-brand-surface border border-brand-border shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- Sección independiente: enlace al historial de pedidos --}}
            <div class="p-4 sm:p-8 bg-brand-surface border border-brand-border shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <header>
                        <h2 class="text-lg font-display font-medium text-brand-text">
                            {{ __('Order History') }}
                        </h2>
                        <p class="mt-1 text-sm text-brand-textMuted">
                            {{ __('View the history of your past orders.') }}
                        </p>
                    </header>

                    <a href="{{ route('profile.orders') }}"
                       class="mt-4 inline-flex items-center px-4 py-2 bg-brand-red border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-brand-redDark focus:outline-none focus:ring-2 focus:ring-brand-red focus:ring-offset-2 focus:ring-offset-brand-surface transition">
                        {{ __('View my orders') }}
                    </a>
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-brand-surface border border-brand-border shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-brand-surface border border-brand-border shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
