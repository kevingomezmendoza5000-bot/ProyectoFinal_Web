<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Confirmación de Pedido - Factura #{{ $order->id }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-green-100 border border-green-400 text-green-800 rounded-lg flex items-center gap-3 shadow-sm">
                    <svg class="w-6 h-6 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <p class="font-bold">{{ session('success') }}</p>
                        <p class="text-sm">Se ha enviado la confirmación a tu correo electrónico registrado.</p>
                    </div>
                </div>
            @endif

            {{-- Factura / Recibo Digital --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden" id="factura-print">
                
                {{-- Encabezado Factura --}}
                <div class="bg-slate-900 text-white p-6 sm:p-8">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <div>
                            <span class="text-xs uppercase tracking-widest text-blue-400 font-semibold">Comprobante Oficial de Compra</span>
                            <h1 class="text-2xl font-bold mt-1">Factura Electrónica</h1>
                            <p class="text-xs text-gray-400 mt-1">Fecha: {{ $order->created_at->format('d/m/Y h:i A') }}</p>
                        </div>
                        <div class="text-left sm:text-right bg-slate-800 px-4 py-3 rounded-lg border border-slate-700">
                            <p class="text-xs text-gray-400 uppercase tracking-wider">Número de Seguimiento</p>
                            <p class="text-lg font-mono font-bold text-yellow-400 select-all">{{ $order->tracking_number }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8 space-y-6">

                    {{-- Datos del Cliente & Método de Pago --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-b pb-6 text-sm">
                        <div>
                            <h4 class="font-bold text-gray-900 uppercase text-xs tracking-wider text-gray-500 mb-2">Datos del Comprador</h4>
                            <p class="font-semibold text-gray-800">{{ $order->shipping_name }}</p>
                            <p class="text-gray-600">{{ $order->user->email }}</p>
                            <p class="text-gray-600">Tel: {{ $order->shipping_phone }}</p>
                            <p class="text-gray-600 mt-2"><span class="font-medium text-gray-700">Dirección de Envío:</span><br>{{ $order->shipping_address }}</p>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 uppercase text-xs tracking-wider text-gray-500 mb-2">Detalles de Pago</h4>
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 font-bold text-xs rounded-full uppercase">
                                    Método: {{ strtoupper($order->payment_method) }}
                                </span>
                                <span class="px-3 py-1 bg-green-100 text-green-800 font-bold text-xs rounded-full uppercase">
                                    Estado: {{ $order->status }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-500">ID Pedido Sistema: #{{ $order->id }}</p>
                            @if ($order->paypal_order_id)
                                <p class="text-xs text-blue-700 font-mono font-bold mt-1">ID Transacción PayPal: {{ $order->paypal_order_id }}</p>
                            @endif
                            <p class="text-xs text-gray-500 mt-1">Transacción completada y verificada mediante entorno seguro de PayPal.</p>
                        </div>
                    </div>

                    {{-- Tabla de Productos --}}
                    <div>
                        <h4 class="font-bold text-gray-900 uppercase text-xs tracking-wider text-gray-500 mb-3">Detalle de Productos Adquiridos</h4>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead>
                                    <tr class="bg-gray-50 text-gray-700 uppercase text-xs border-y border-gray-200">
                                        <th class="py-3 px-4">Producto</th>
                                        <th class="py-3 px-4 text-center">Precio Unitario</th>
                                        <th class="py-3 px-4 text-center">Cantidad</th>
                                        <th class="py-3 px-4 text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($order->items as $item)
                                        <tr>
                                            <td class="py-3 px-4 font-medium text-gray-900">
                                                {{ $item->product_name }}
                                            </td>
                                            <td class="py-3 px-4 text-center text-gray-600">
                                                ₡{{ number_format($item->price, 2) }}
                                            </td>
                                            <td class="py-3 px-4 text-center font-semibold text-gray-800">
                                                {{ $item->quantity }}
                                            </td>
                                            <td class="py-3 px-4 text-right font-bold text-gray-900">
                                                ₡{{ number_format($item->subtotal, 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Totales --}}
                    <div class="flex justify-end pt-4 border-t border-gray-200">
                        <div class="w-full sm:w-72 space-y-2 text-sm">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal:</span>
                                <span class="font-medium text-gray-800">₡{{ number_format($order->subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>IVA (13%):</span>
                                <span class="font-medium text-gray-800">₡{{ number_format($order->tax, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Costo de Envío:</span>
                                <span class="font-medium text-gray-800">₡{{ number_format($order->shipping_cost, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-lg font-bold text-gray-900 border-t pt-2 mt-1">
                                <span>Monto Total:</span>
                                <span class="text-blue-600">₡{{ number_format($order->total, 2) }}</span>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Pie de Factura --}}
                <div class="bg-gray-50 p-4 border-t border-gray-200 text-center text-xs text-gray-500">
                    <p>Gracias por tu compra. Conserva este número de seguimiento para cualquier consulta sobre tu pedido.</p>
                </div>
            </div>

            {{-- Acciones --}}
            <div class="flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('profile.orders') }}" class="px-5 py-2.5 bg-gray-900 hover:bg-gray-800 text-white font-medium rounded-lg text-sm transition">
                    Ver Historial de Pedidos
                </a>

                <div class="flex items-center gap-3">
                    <button onclick="window.print()" class="px-4 py-2.5 bg-white border border-gray-300 text-gray-700 font-medium rounded-lg text-sm hover:bg-gray-50 transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                        Imprimir / Guardar Factura
                    </button>
                    <a href="{{ route('products.index') }}" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm transition">
                        Seguir Comprando
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
