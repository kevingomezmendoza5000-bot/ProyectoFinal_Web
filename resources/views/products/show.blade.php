<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detalle del Producto
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            {{-- Producto actual --}}
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">

                <div class="grid grid-cols-1 md:grid-cols-2">

                    {{-- Imagen --}}
                    <div class="bg-gray-100 flex items-center justify-center">

                        @if ($product->image)
                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                class="w-full h-96 object-cover"
                            >
                        @else
                            <div class="h-96 flex items-center justify-center">
                                <span class="text-gray-500">
                                    Sin imagen
                                </span>
                            </div>
                        @endif

                    </div>

                    {{-- Información --}}
                    <div class="p-8">

                        <p class="text-sm text-gray-500 mb-2">
                            {{ $product->category->name }}
                        </p>

                        <h1 class="text-3xl font-bold text-gray-900">
                            {{ $product->name }}
                        </h1>

                        <p class="mt-4 text-2xl font-bold text-gray-900">
                            ₡{{ number_format($product->price, 2) }}
                        </p>

                        <div class="mt-6">
                            <h3 class="font-semibold text-gray-900">
                                Descripción
                            </h3>

                            <p class="mt-2 text-gray-600">
                                {{ $product->description ?? 'Este producto no tiene descripción.' }}
                            </p>
                        </div>

                        <div class="mt-6">
                            <span class="font-semibold text-gray-900">
                                Disponibilidad:
                            </span>

                            @if ($product->stock > 0)
                                <span class="text-green-600">
                                    {{ $product->stock }} disponibles
                                </span>
                            @else
                                <span class="text-red-600">
                                    Agotado
                                </span>
                            @endif
                        </div>

                        {{-- Agregar al carrito --}}
                        @if ($product->stock > 0)
                            <form
                                method="POST"
                                action="{{ route('cart.add', $product) }}"
                                class="mt-6"
                            >
                                @csrf

                                <button
                                    type="submit"
                                    class="px-5 py-3 bg-red-600 text-white font-semibold rounded-md hover:bg-red-700"
                                >
                                    Agregar al carrito
                                </button>
                            </form>
                        @else
                            <div class="mt-6">
                                <button
                                    type="button"
                                    disabled
                                    class="px-5 py-3 bg-gray-300 text-gray-500 font-semibold rounded-md cursor-not-allowed"
                                >
                                    Producto agotado
                                </button>
                            </div>
                        @endif

                        <div class="mt-8">
                            <a
                                href="{{ route('products.index') }}"
                                class="inline-block px-5 py-2 bg-gray-900 text-white rounded-md hover:bg-gray-700"
                            >
                                Volver al catálogo
                            </a>
                        </div>

                    </div>

                </div>

            </div>

            {{-- Productos vistos recientemente --}}
            @if ($recentProducts->count() > 0)

                <div class="mt-10">

                    <h2 class="text-2xl font-bold text-white mb-5">
                        Vistos recientemente
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                        @foreach ($recentProducts as $recentProduct)

                            <div class="bg-white rounded-lg shadow-sm overflow-hidden">

                                {{-- Imagen --}}
                                @if ($recentProduct->image)

                                    <img
                                        src="{{ asset('storage/' . $recentProduct->image) }}"
                                        alt="{{ $recentProduct->name }}"
                                        class="w-full h-40 object-cover"
                                    >

                                @else

                                    <div class="w-full h-40 bg-gray-200 flex items-center justify-center">
                                        <span class="text-gray-500">
                                            Sin imagen
                                        </span>
                                    </div>

                                @endif

                                {{-- Información --}}
                                <div class="p-4">

                                    <p class="text-sm text-gray-500">
                                        {{ $recentProduct->category->name }}
                                    </p>

                                    <h3 class="font-semibold text-gray-900 mt-1">
                                        {{ $recentProduct->name }}
                                    </h3>

                                    <p class="font-bold text-gray-900 mt-2">
                                        ₡{{ number_format($recentProduct->price, 2) }}
                                    </p>

                                    <a
                                        href="{{ route('products.show', $recentProduct) }}"
                                        class="inline-block mt-3 px-4 py-2 bg-gray-900 text-white rounded-md hover:bg-gray-700"
                                    >
                                        Ver producto
                                    </a>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>

            @endif

        </div>
    </div>
</x-app-layout>