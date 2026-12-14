<x-layout :titulo="'Familias profesionales'">
    @auth
    <div class="mt-auto flex justify-end items-center  pt-5 mb-4">

        
        <a href="{{ route('familias-profesionales.create') }}" class="rounded-md bg-blue-700 px-3 py-2 text-sm font-medium text-white hover:bg-blue-800">
                Crear nueva Familia Profesional
        </a>
        
    </div>
    @endauth
    <form action="{{ route('familias-profesionales.index') }}" method="GET" class="mb-4">
        <input type="text" name="buscar" placeholder="Buscar familias profesionales..." value="{{ request('buscar') }}" class="border border-gray-300 rounded-md px-3 py-2 w-full md:w-1/2">
        <button type="submit" class="ml-2 bg-blue-700 text-white px-4 py-2 rounded-md hover:bg-blue-600">Buscar</button>
    </form>
    <div class="mb-4">
            <p class="text-gray-600">Hay <strong>{{ count($familiasProfesionales) }}</strong>{{ count($familiasProfesionales) === 1 ? ' familia profesional' : ' familias profesionales' }}</p>
    </div>
    <ul class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($familiasProfesionales as $familiaProfesional)
            <x-tarjeta-familiasProfesionales :familiaProfesional="$familiaProfesional" />
        @empty
            <li class="col-span-full text-gray-500">No hay familias profesionales disponibles.</li>
        @endforelse
    </ul>
</x-layout>