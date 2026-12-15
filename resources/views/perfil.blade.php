<x-layout titulo="Perfil">
    @if(isset($id))
    <h1 class="text-xl font-bold">Perfil del usuario {{ $id }}</h1>
    @else
    <h1 class="text-xl font-bold">Mi perfil</h1>
    @endif
    <p class="text-gray-600">
        {{ $usuario->name }}
    </p>

    <h2 class="mt-6 text-lg font-bold">Módulos matriculados</h2>

    @forelse ($usuario->modulosMatriculados as $modulo)
        <div class="mt-2 rounded-lg bg-white p-4 shadow">
            <p class="font-bold">{{ $modulo->nombre }}</p>
            <p>Curso: {{ $modulo->curso_escolar }}</p>
        </div>
    @empty
        <p>Este usuario no tiene módulos matriculados.</p>
    @endforelse
</x-layout>
