<x-layout :titulo="'Perfil'">
    <div class="pt-5 mb-4">
        <p class="text-gray-600">
            <span class="font-semibold text-gray-900">Perfil del usuario </span>
            @isset($id)
                {{ $id }}
            @else
                Mi perfil
            @endisset
        </p>
    </div>
    @if ($usuario)
    <div class="mb-4">
        <p class="text-gray-600">Nombre: <strong>{{ $usuario->name }}</strong></p>
    </div>
    <ul class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($usuario->modulosMatriculados as $modulo)
            <li class="rounded-md border border-gray-200 bg-white p-4 shadow-sm hover:shadow-md">
                <h2 class="text-lg font-semibold text-gray-900">
                    {{ $modulo->nombre }}
                </h2>
            </li>
        @empty
            <li class="col-span-full text-gray-500">No hay módulos matriculados.</li>
        @endforelse
    </ul>
    @else
        <p class="text-red-700">No se encontró el usuario con ID {{ $id }}.</p>
    @endif
</x-layout>
