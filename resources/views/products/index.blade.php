<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Catálogo de Productos
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Filtros --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('products.index') }}"
                          class="grid grid-cols-1 md:grid-cols-5 gap-4">

                        {{-- Buscar por nombre --}}
                        <div>
                            <label for="search"
                                   class="block text-sm font-medium text-gray-700 mb-1">
                                Buscar
                            </label>

                            <input
                                type="text"
                                id="search"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Nombre del producto"
                                class="w-full rounded-md border-gray-300 shadow-sm"
                            >
                        </div>

                        {{-- Categoría --}}
                        <div>
                            <label for="category"
                                   class="block text-sm font-medium text-gray-700 mb-1">
                                Categoría
                            </label>

                            <select
                                id="category"
                                name="category"
                                class="w-full rounded-md border-gray-300 shadow-sm"
                            >
                                <option value="">Todas</option>

                                @foreach ($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        @selected(request('category') == $category->id)
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Precio mínimo --}}
                        <div>
                            <label for="min_price"
                                   class="block text-sm font-medium text-gray-700 mb-1">
                                Precio mínimo
                            </label>

                            <input
                                type="number"
                                id="min_price"
                                name="min_price"
                                min="0"
                                step="0.01"
                                value="{{ request('min_price') }}"
                                placeholder="₡0"
                                class="w-full rounded-md border-gray-300 shadow-sm"
                            >
                        </div>

                        {{-- Precio máximo --}}
                        <div>
                            <label for="max_price"
                                   class="block text-sm font-medium text-gray-700 mb-1">
                                Precio máximo
                            </label>

                            <input
                                type="number"
                                id="max_price"
                                name="max_price"
                                min="0"
                                step="0.01"
                                value="{{ request('max_price') }}"
                                placeholder="₡100000"
                                class="w-full rounded-md border-gray-300 shadow-sm"
                            >
                        </div>

                        {{-- Botones --}}
                        <div class="flex items-end gap-2">
                            <button
                                type="submit"
                                class="px-4 py-2 bg-gray-900 text-white rounded-md hover:bg-gray-700"
                            >
                                Filtrar
                            </button>

                            <a
                                href="{{ route('products.index') }}"
                                class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-100"
                            >
                                Limpiar
                            </a>
                        </div>

                    </form>
                </div>
            </div>

            {{-- Productos --}}
            @if ($products->count())

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

                    @foreach ($products as $product)

                        <div class="bg-white rounded-lg shadow-sm overflow-hidden">

                            {{-- Imagen --}}
                            @if ($product->image)
                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                    class="w-full h-56 object-cover"
                                >
                            @else
                                <div class="w-full h-56 bg-gray-200 flex items-center justify-center">
                                    <span class="text-gray-500">
                                        Sin imagen
                                    </span>
                                </div>
                            @endif

                            <div class="p-5">

                                <p class="text-sm text-gray-500 mb-1">
                                    {{ $product->category->name }}
                                </p>

                                <h3 class="text-lg font-semibold text-gray-900">
                                    {{ $product->name }}
                                </h3>

                                <p class="mt-2 text-xl font-bold">
                                    ₡{{ number_format($product->price, 2) }}
                                </p>

                                <p class="mt-2 text-sm text-gray-600">
                                    Stock: {{ $product->stock }}
                                </p>

                                <a
                                    href="{{ route('products.show', $product) }}"
                                    class="inline-block mt-4 px-4 py-2 bg-gray-900 text-white rounded-md hover:bg-gray-700"
                                >
                                    Ver producto
                                </a>

                            </div>
                        </div>

                    @endforeach

                </div>

                {{-- Paginación --}}
                <div class="mt-6">
                    {{ $products->withQueryString()->links() }}
                </div>

            @else

                <div class="bg-white p-8 rounded-lg shadow-sm text-center">
                    <p class="text-gray-600">
                        No se encontraron productos.
                    </p>
                </div>

            @endif

        </div>
    </div>
</x-app-layout>