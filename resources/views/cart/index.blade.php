<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Carrito de Compras
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            @if (count($cart) > 0)

                <div class="bg-white rounded-lg shadow-sm overflow-hidden">

                    @foreach ($cart as $id => $item)

                        <div class="p-6 border-b border-gray-200">
                            <div class="flex flex-col md:flex-row md:items-center gap-5">

                                {{-- Imagen --}}
                                <div class="w-full md:w-32">

                                    @if ($item['image'])
                                        <img
                                            src="{{ asset('storage/' . $item['image']) }}"
                                            alt="{{ $item['name'] }}"
                                            class="w-full h-28 object-cover rounded-md"
                                        >
                                    @else
                                        <div class="w-full h-28 bg-gray-200 flex items-center justify-center rounded-md">
                                            <span class="text-gray-500 text-sm">
                                                Sin imagen
                                            </span>
                                        </div>
                                    @endif

                                </div>

                                {{-- Información --}}
                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-gray-900">
                                        {{ $item['name'] }}
                                    </h3>

                                    <p class="text-gray-600 mt-1">
                                        Precio:
                                        ₡{{ number_format($item['price'], 2) }}
                                    </p>

                                    <p class="text-gray-500 text-sm">
                                        Stock disponible: {{ $item['stock'] }}
                                    </p>

                                </div>

                                {{-- Cantidad --}}
                                <div>
                                    <form
                                        method="POST"
                                        action="{{ route('cart.update', $id) }}"
                                        class="flex items-center gap-2"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="number"
                                            name="quantity"
                                            min="1"
                                            max="{{ $item['stock'] }}"
                                            value="{{ $item['quantity'] }}"
                                            class="w-20 rounded-md border-gray-300"
                                        >

                                        <button
                                            type="submit"
                                            class="px-4 py-2 bg-green-900 text-white rounded-md hover:bg-green-700"
                                        >
                                            Actualizar
                                        </button>
                                    </form>

                                    @error('quantity')
                                        <p class="text-red-600 text-sm mt-1">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Subtotal producto --}}
                                <div class="md:w-36">

                                    <p class="text-sm text-gray-500">
                                        Subtotal
                                    </p>

                                    <p class="font-bold text-lg">
                                        ₡{{ number_format(
                                            $item['price'] * $item['quantity'],
                                            2
                                        ) }}
                                    </p>

                                </div>

                                {{-- Eliminar --}}
                                <div>

                                    <form
                                        method="POST"
                                        action="{{ route('cart.remove', $id) }}"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700"
                                        >
                                            Eliminar
                                        </button>

                                    </form>

                                </div>

                            </div>
                        </div>

                    @endforeach

                </div>


                {{-- Resumen --}}
                <div class="mt-6 bg-white rounded-lg shadow-sm p-6">

                    <h3 class="text-xl font-bold text-gray-900 mb-5">
                        Resumen de la compra
                    </h3>

                    <div class="space-y-3">

                        <div class="flex justify-between">
                            <span>Subtotal</span>

                            <span>
                                ₡{{ number_format($subtotal, 2) }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span>IVA (13%)</span>

                            <span>
                                ₡{{ number_format($tax, 2) }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span>Envío</span>

                            <span>
                                ₡{{ number_format($shipping, 2) }}
                            </span>
                        </div>

                        <hr>

                        <div class="flex justify-between text-xl font-bold">
                            <span>Total</span>

                            <span>
                                ₡{{ number_format($total, 2) }}
                            </span>
                        </div>

                    </div>


                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">

                        <div class="flex flex-wrap gap-3">
                            <a
                                href="{{ route('products.index') }}"
                                class="px-5 py-2.5 bg-gray-900 text-white rounded-md hover:bg-gray-700 font-medium text-sm transition"
                            >
                                Seguir comprando
                            </a>

                            <form
                                method="POST"
                                action="{{ route('cart.clear') }}"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="px-5 py-2.5 border border-red-600 text-red-600 rounded-md hover:bg-red-50 font-medium text-sm transition"
                                >
                                    Vaciar carrito
                                </button>
                            </form>
                        </div>

                        <a
                            href="{{ route('checkout.index') }}"
                            class="px-6 py-3 bg-yellow-400 hover:bg-yellow-500 text-blue-950 font-bold rounded-lg shadow-md transition flex items-center gap-2 text-base"
                        >
                            <svg class="w-5 h-5 fill-current text-blue-900" viewBox="0 0 24 24">
                                <path d="M7.076 21.337H2.47a.641.641 0 0 1-.633-.74L4.944 3.72a.774.774 0 0 1 .764-.645h6.634c3.08 0 5.48 1.056 5.48 4.227 0 2.92-1.928 5.672-4.943 5.672H9.08l-.995 6.368c-.067.432-.437.745-.873.745z"/>
                            </svg>
                            Proceder al Pago (PayPal)
                        </a>

                    </div>

                </div>

            @else

                <div class="bg-white rounded-lg shadow-sm p-10 text-center">

                    <h3 class="text-xl font-bold text-gray-900">
                        Tu carrito está vacío
                    </h3>

                    <p class="text-gray-600 mt-2">
                        Agrega productos desde el catálogo.
                    </p>

                    <a
                        href="{{ route('products.index') }}"
                        class="inline-block mt-5 px-5 py-2 bg-gray-900 text-white rounded-md hover:bg-gray-700"
                    >
                        Ir al catálogo
                    </a>

                </div>

            @endif

        </div>
    </div>
</x-app-layout>