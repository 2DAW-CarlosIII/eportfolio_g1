<x-layout :titulo="'Perfil'">
    <p class="text-lg text-gray-600">Perfil del usuario
        @isset($id) 
            {{ $id }}
        @else
            propio 
        @endisset
    </p>
    @if ($usuario)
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
    @else
        <br>
        <p>No has iniciado sesión.</p>
        <br>
        <a href="{{ route('login') }}" class="rounded-md bg-blue-700 px-3 py-2 text-sm font-medium text-white hover:bg-blue-800">Inicia sesión</a>
    @endif
</x-layout>
