@props(['ciclo', 'id'])

<li class="rounded-lg bg-white p-4 shadow">
        <h2 class="text-lg font-semibold">
            {{ $ciclo->nombre }}
        </h2>

        <p class="text-sm text-gray-500">
            {{ $ciclo->codigo }}
        </p>
        <p class="text-sm text-gray-500">Familia: {{ $ciclo->familia?->nombre }}</p>
        @if (!request()->routeIs('ciclos-formativos.index'))
        <p class="text-sm text-gray-500">Código familia: {{ $ciclo->familia?->codigo }}</p>
        <p class="text-sm text-gray-500">Grado: {{ $ciclo->grado }}</p>
        <p class="text-sm text-gray-500">{{ $ciclo->descripcion }}</p>
        @endif
        @if (request()->routeIs('ciclos-formativos.show'))

        <ul class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($ciclo->modulos as $modulo)
            <li class="rounded-lg bg-white p-4 shadow">
                <h3 class="font-semibold">{{ $modulo->nombre }}</h3>
                <p class="text-sm text-gray-500">{{ $modulo->codigo }}</p>
            </li>
        @empty
            <li class="col-span-full text-gray-500">Este ciclo no tiene módulos.</li>
        @endforelse
        </ul>
        @endif


    <div class="mt-auto flex flex-wrap items-center gap-3 pt-5">
        @if (!request()->routeIs('ciclos-formativos.show'))
            <a href="{{ route('ciclos-formativos.show', $id) }}"
                class="rounded-md bg-blue-700 px-3 py-2 text-sm font-medium text-white hover:bg-blue-800">
                Más información
            </a>
        @endif
        @auth
            @if (!request()->routeIs('ciclos-formativos.edit'))
                <a href="{{ route('ciclos-formativos.edit', $id) }}"
                    class="rounded-md bg-yellow-700 px-3 py-2 text-sm font-medium text-white hover:bg-yellow-800">
                    Editar
                </a>
            @endif
        @endauth


        @if (!request()->routeIs('ciclos-formativos.index'))
            <a href="{{ route('ciclos-formativos.index') }}"
                class="rounded-md bg-gray-700 px-3 py-2 text-sm font-medium text-white hover:bg-gray-800">
                Volver al listado
            </a>
        @endif
    </div>
</li>