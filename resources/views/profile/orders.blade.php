<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Historial de Mis Pedidos
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-6 sm:p-8 bg-white border border-gray-200 shadow-sm sm:rounded-lg">

                <div class="flex items-center justify-between mb-6">
                    <a href="{{ route('profile.edit') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800 flex items-center gap-1">
                        ← Volver a mi perfil
                    </a>
                    <a href="{{ route('products.index') }}" class="px-4 py-2 bg-gray-900 text-white text-xs font-semibold rounded hover:bg-gray-700">
                        Ir al catálogo
                    </a>
                </div>

                @if ($orders->isEmpty())
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        <h3 class="text-lg font-bold text-gray-800">Aún no has realizado pedidos</h3>
                        <p class="text-sm text-gray-500 mt-1">Explora nuestro catálogo y realiza tu primera compra con PayPal.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead>
                                <tr class="bg-gray-50 text-left text-gray-500 uppercase text-xs tracking-wider">
                                    <th class="px-4 py-3">Fecha de Compra</th>
                                    <th class="px-4 py-3">Número de Seguimiento</th>
                                    <th class="px-4 py-3">Método de Pago</th>
                                    <th class="px-4 py-3">Monto Total</th>
                                    <th class="px-4 py-3">Estado</th>
                                    <th class="px-4 py-3 text-right">Acción</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @foreach ($orders as $order)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 text-gray-800 font-medium">
                                            {{ $order->created_at->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="px-4 py-3 font-mono font-bold text-blue-600">
                                            {{ $order->tracking_number }}
                                        </td>
                                        <td class="px-4 py-3 text-gray-700">
                                            <span class="inline-flex items-center gap-1 font-semibold text-xs text-blue-900 bg-blue-50 px-2.5 py-1 rounded-full border border-blue-200">
                                                {{ strtoupper($order->payment_method ?? 'PAYPAL') }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 font-bold text-gray-900">
                                            ₡{{ number_format($order->total, 2) }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800">
                                                {{ $order->status }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <a href="{{ route('checkout.show', $order) }}" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded shadow-sm transition inline-flex items-center gap-1">
                                                Ver Factura
                                            </a>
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
