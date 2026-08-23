<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Finalizar Compra - Pasarela de Pago PayPal
        </h2>
    </x-slot>

    {{-- Cargar el SDK Oficial de JavaScript de PayPal --}}
    <script src="https://www.paypal.com/sdk/js?client-id={{ config('services.paypal.client_id', 'test') }}&currency={{ config('services.paypal.currency', 'USD') }}"></script>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('error'))
                <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('checkout.store') }}" id="checkout-form">
                @csrf
                <input type="hidden" name="paypal_order_id" id="paypal_order_id">

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                    {{-- Columna Izquierda: Datos de Envío y Pasarela de Pago PayPal --}}
                    <div class="lg:col-span-7 space-y-6">

                        {{-- Section 1: Información de Envío --}}
                        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                1. Datos del Comprador y Envío
                            </h3>

                            <div class="space-y-4">
                                <div>
                                    <label for="shipping_name" class="block text-sm font-medium text-gray-700">Nombre Completo *</label>
                                    <input type="text" name="shipping_name" id="shipping_name"
                                           value="{{ old('shipping_name', $user->name) }}" required
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @error('shipping_name')
                                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="shipping_phone" class="block text-sm font-medium text-gray-700">Teléfono de Contacto *</label>
                                    <input type="text" name="shipping_phone" id="shipping_phone"
                                           value="{{ old('shipping_phone', $user->phone ?? '') }}" required placeholder="Ej: +506 8888-8888"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @error('shipping_phone')
                                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="shipping_address" class="block text-sm font-medium text-gray-700">Dirección Exacta de Entrega *</label>
                                    <textarea name="shipping_address" id="shipping_address" rows="3" required placeholder="Provincia, Cantón, Distrito y señas exactas"
                                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('shipping_address', $user->address ?? '') }}</textarea>
                                    @error('shipping_address')
                                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Section 2: Pasarela de Pago Oficial PayPal --}}
                        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center justify-between">
                                <span class="flex items-center gap-2">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                    </svg>
                                    2. Pasarela de Pago PayPal
                                </span>
                                <span class="bg-blue-100 text-blue-800 text-xs px-2.5 py-1 rounded font-bold">Smart Payment Buttons</span>
                            </h3>

                            <div class="space-y-4">
                                {{-- Opción activa: PayPal --}}
                                <label class="relative border-2 border-blue-500 bg-blue-50/50 p-4 rounded-lg flex items-start gap-4 cursor-pointer">
                                    <input type="radio" name="payment_method" value="paypal" class="mt-1 text-blue-600 focus:ring-blue-500" checked onclick="togglePaymentFields('paypal')">
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between">
                                            <span class="font-bold text-gray-900 flex items-center gap-2 text-lg">
                                                <span class="text-blue-800 font-extrabold italic">PayPal</span>
                                                <span class="text-xs bg-green-100 text-green-800 font-bold px-2 py-0.5 rounded">Oficial</span>
                                            </span>
                                            <img src="https://www.paypalobjects.com/webstatic/mktg/logo/pp_cc_mark_37x23.png" alt="PayPal" class="h-6">
                                        </div>
                                        <p class="text-sm text-gray-600 mt-1">Paga de manera rápida y segura utilizando tu cuenta PayPal o tarjeta de débito/crédito asociada.</p>

                                        {{-- Campo de correo PayPal --}}
                                        <div class="mt-3 p-3 bg-white border border-blue-200 rounded-md">
                                            <label for="paypal_email" class="block text-xs font-semibold text-gray-700">Correo Electrónico registrado en PayPal *</label>
                                            <input type="email" name="paypal_email" id="paypal_email" value="{{ old('paypal_email', $user->email) }}" placeholder="usuario@paypal.com"
                                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                            @error('paypal_email')
                                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                </label>

                                {{-- Contenedor de Botones Inteligentes de PayPal SDK --}}
                                <div class="mt-4 p-4 bg-gray-50 border border-gray-200 rounded-lg">
                                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3 text-center">
                                        Haz clic en el botón de abajo para autorizar con PayPal:
                                    </p>
                                    
                                    {{-- SDK PayPal Container --}}
                                    <div id="paypal-button-container" class="z-0 relative"></div>

                                    {{-- Botón alternativo de envío directo --}}
                                    <div id="fallback-paypal-btn" class="mt-3 border-t pt-3">
                                        <button type="submit" class="w-full py-3 px-6 bg-yellow-400 hover:bg-yellow-500 text-blue-950 font-bold rounded-lg shadow transition flex items-center justify-center gap-2 text-base">
                                            <svg class="w-5 h-5 fill-current text-blue-900" viewBox="0 0 24 24">
                                                <path d="M7.076 21.337H2.47a.641.641 0 0 1-.633-.74L4.944 3.72a.774.774 0 0 1 .764-.645h6.634c3.08 0 5.48 1.056 5.48 4.227 0 2.92-1.928 5.672-4.943 5.672H9.08l-.995 6.368c-.067.432-.437.745-.873.745z"/>
                                            </svg>
                                            Pagar ₡{{ number_format($total, 2) }} directamente con PayPal
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- Columna Derecha: Resumen del Pedido --}}
                    <div class="lg:col-span-5">
                        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 sticky top-6 space-y-6">

                            <h3 class="text-lg font-bold text-gray-900 border-b pb-3">
                                Resumen del Pedido ({{ count($cart) }} productos)
                            </h3>

                            {{-- Items en carrito --}}
                            <div class="max-h-60 overflow-y-auto divide-y divide-gray-100 pr-1">
                                @foreach ($cart as $item)
                                    <div class="py-3 flex items-center justify-between gap-3 text-sm">
                                        <div class="flex items-center gap-3">
                                            @if ($item['image'])
                                                <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-10 h-10 object-cover rounded">
                                            @else
                                                <div class="w-10 h-10 bg-gray-100 flex items-center justify-center rounded text-gray-400 text-xs">Sin Foto</div>
                                            @endif
                                            <div>
                                                <p class="font-semibold text-gray-900 line-clamp-1">{{ $item['name'] }}</p>
                                                <p class="text-gray-500 text-xs">Cant: {{ $item['quantity'] }} x ₡{{ number_format($item['price'], 2) }}</p>
                                            </div>
                                        </div>
                                        <span class="font-bold text-gray-800">₡{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <hr>

                            {{-- Desglose de totales --}}
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between text-gray-600">
                                    <span>Subtotal</span>
                                    <span>₡{{ number_format($subtotal, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    <span>IVA (13%)</span>
                                    <span>₡{{ number_format($tax, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    <span>Costo de Envío</span>
                                    <span>₡{{ number_format($shipping, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-lg font-bold text-gray-900 border-t pt-3 mt-2">
                                    <span>Total a Pagar</span>
                                    <span class="text-blue-600">₡{{ number_format($total, 2) }}</span>
                                </div>
                            </div>

                            <div class="p-3 bg-blue-50 border border-blue-200 rounded text-xs text-blue-900 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span>Al presionar el botón de PayPal autorizas el cobro seguro y la generación de la factura oficial.</span>
                            </div>

                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Script de Inicialización de PayPal Smart Buttons --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            if (typeof paypal !== 'undefined') {
                paypal.Buttons({
                    style: {
                        layout: 'vertical',
                        color:  'gold',
                        shape:  'rect',
                        label:  'paypal'
                    },
                    createOrder: function(data, actions) {
                        return actions.order.create({
                            purchase_units: [{
                                amount: {
                                    value: '{{ number_format($total / 530, 2, ".", "") }}' // Convertido a USD aprox o valor sandbox
                                },
                                description: 'Compra en tienda virtual - Factura'
                            }]
                        });
                    },
                    onApprove: function(data, actions) {
                        return actions.order.capture().then(function(details) {
                            document.getElementById('paypal_order_id').value = details.id || data.orderID;
                            if (details.payer && details.payer.email_address) {
                                document.getElementById('paypal_email').value = details.payer.email_address;
                            }
                            document.getElementById('checkout-form').submit();
                        });
                    },
                    onError: function(err) {
                        console.error('PayPal SDK Error:', err);
                    }
                }).render('#paypal-button-container');
            }
        });
    </script>
</x-app-layout>
