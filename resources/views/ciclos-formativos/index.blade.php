<x-layout titulo="Ciclos formativos">
    @auth
        <a href="{{ route('ciclos-formativos.create') }}"
        class="mb-4 inline-block rounded-md bg-green-700 px-3 py-2 text-sm font-medium text-white hover:bg-green-800">
        Añadir ciclo formativo
        </a>
    @endauth

    <p class="mb-2 text-gray-700">Mostrando {{ $total }} ciclos formativos</p>

    <div class="mb-4 flex gap-4 text-sm">
        <a href="{{ route('ciclos-formativos.index') }}" class="text-blue-700 underline">Todos</a>
        <a href="{{ route('ciclos-formativos.index', ['grado' => 'basico']) }}" class="text-blue-700 underline">Básico</a>
        <a href="{{ route('ciclos-formativos.index', ['grado' => 'medio']) }}" class="text-blue-700 underline">Medio</a>
        <a href="{{ route('ciclos-formativos.index', ['grado' => 'superior']) }}" class="text-blue-700 underline">Superior</a>
    </div>


    <ul class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($ciclosFormativos as $ciclo)
            <x-tarjeta-ciclo-formativo :ciclo="$ciclo" :id="$ciclo->id" />
        @empty
            <li class="col-span-full text-gray-500">No hay ciclos formativos disponibles.</li>
        @endforelse
    </ul>
</x-layout>