<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-xl text-brand-text leading-tight">
            {{ __('My Orders') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-brand-surface border border-brand-border shadow sm:rounded-lg">

                {{-- Link para volver al perfil --}}
                <a href="{{ route('profile.edit') }}" class="text-sm text-brand-textMuted hover:text-brand-gold underline">
                    {{ __('← Back to profile') }}
                </a>

                @if ($orders->isEmpty())
                    {{-- Caso: el usuario todavía no tiene pedidos --}}
                    <p class="mt-6 text-sm text-brand-textMuted">
                        {{ __('You have no orders yet.') }}
                    </p>
                @else
                    {{-- Caso: mostrar tabla con el historial --}}
                    <div class="mt-6 overflow-x-auto">
                        <table class="min-w-full divide-y divide-brand-border text-sm">
                            <thead>
                                <tr class="text-left text-brand-textMuted uppercase text-xs tracking-wider">
                                    <th class="px-4 py-2">{{ __('Date') }}</th>
                                    <th class="px-4 py-2">{{ __('Tracking #') }}</th>
                                    <th class="px-4 py-2">{{ __('Total') }}</th>
                                    <th class="px-4 py-2">{{ __('Status') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-brand-border">
                                @foreach ($orders as $order)
                                    <tr>
                                        {{-- created_at hace de "fecha de compra" --}}
                                        <td class="px-4 py-2 text-brand-text">
                                            {{ $order->created_at->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="px-4 py-2 text-brand-text">
                                            {{ $order->tracking_number }}
                                        </td>
                                        <td class="px-4 py-2 text-brand-text">
                                            ${{ number_format($order->total, 2) }}
                                        </td>
                                        <td class="px-4 py-2">
                                            <span class="px-2 py-1 rounded-full text-xs bg-brand-surface2 border border-brand-border text-brand-gold">
                                                {{ $order->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
