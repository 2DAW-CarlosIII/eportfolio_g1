<x-layout :titulo="'Perfil'">
    <p class="text-lg text-gray-600">Perfil del usuario
        @isset($id) 
            {{ $id }}
        @else
            propio 
        @endisset
    </p>
    <div class="mt-4">
        <p><strong>Nombre:</strong> {{ $usuario->name }}</p>

        <p class="mt-2 font-bold">Módulos matriculados:</p>
        <ul class="list-disc ml-6">
            @forelse ($usuario->modulosMatriculados as $modulo)
                <li>{{ $modulo->nombre }}</li>
            @empty
                <li>No está matriculado en ningún módulo.</li>
            @endforelse
        </ul>
    </div>
</x-layout>
