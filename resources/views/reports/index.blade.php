<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-brand-text leading-tight">
            Reportes de Ventas
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Errores de validación --}}
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                {{-- REPORTE POR MES --}}
                <div class="bg-white rounded-xl shadow-lg p-8">

                    <h3 class="text-2xl font-bold text-gray-900 mb-2">
                        Ventas por mes
                    </h3>

                    <p class="text-gray-600 mb-6">
                        Selecciona un mes y un año para generar el reporte de ventas en PDF.
                    </p>

                    <form method="GET"
                          action="{{ route('reports.monthly') }}">

                        {{-- Mes --}}
                        <div class="mb-5">

                            <label for="month"
                                   class="block mb-2 font-semibold text-gray-700">
                                Mes
                            </label>

                            <select
                                id="month"
                                name="month"
                                required
                                class="w-full rounded-lg border-gray-300 shadow-sm">

                                <option value="">
                                    Seleccione un mes
                                </option>

                                <option value="1">Enero</option>
                                <option value="2">Febrero</option>
                                <option value="3">Marzo</option>
                                <option value="4">Abril</option>
                                <option value="5">Mayo</option>
                                <option value="6">Junio</option>
                                <option value="7">Julio</option>
                                <option value="8">Agosto</option>
                                <option value="9">Septiembre</option>
                                <option value="10">Octubre</option>
                                <option value="11">Noviembre</option>
                                <option value="12">Diciembre</option>

                            </select>

                        </div>


                        {{-- Año --}}
                        <div class="mb-6">

                            <label for="year"
                                   class="block mb-2 font-semibold text-gray-700">
                                Año
                            </label>

                            <input
                                type="number"
                                id="year"
                                name="year"
                                value="{{ date('Y') }}"
                                min="2020"
                                max="2100"
                                required
                                class="w-full rounded-lg border-gray-300 shadow-sm"
                            >

                        </div>


                        <button
                            type="submit"
                            class="w-full px-5 py-3 bg-gray-900 text-white
                                   font-semibold rounded-lg hover:bg-gray-700
                                   transition">

                            Generar PDF mensual

                        </button>

                    </form>

                </div>


                {{-- REPORTE POR CLIENTE --}}
                <div class="bg-white rounded-xl shadow-lg p-8">

                    <h3 class="text-2xl font-bold text-gray-900 mb-2">
                        Ventas por cliente
                    </h3>

                    <p class="text-gray-600 mb-6">
                        Selecciona un cliente para generar el historial de sus compras en PDF.
                    </p>


                    <form method="GET"
                          action="{{ route('reports.customer') }}">

                        <div class="mb-6">

                            <label for="user_id"
                                   class="block mb-2 font-semibold text-gray-700">
                                Cliente
                            </label>

                            <select
                                id="user_id"
                                name="user_id"
                                required
                                class="w-full rounded-lg border-gray-300 shadow-sm">

                                <option value="">
                                    Seleccione un cliente
                                </option>

                                @foreach ($users as $user)

                                    <option value="{{ $user->id }}">
                                        {{ $user->name }} - {{ $user->email }}
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <button
                            type="submit"
                            class="w-full px-5 py-3 bg-brand-red text-white
                                   font-semibold rounded-lg hover:opacity-90
                                   transition">

                            Generar PDF por cliente

                        </button>

                    </form>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>