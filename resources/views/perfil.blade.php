<x-layout :titulo="'Perfil'">
    <p class="text-lg text-gray-600">Perfil del usuario
        @isset($id) 
            {{ $id }}
        @else
            Mi perfil 
        @endisset
    </p>
    <p class="text-md text-black-500">
        {{ $usuario->name }}
    </p>
    <ul>
        @foreach($usuario->modulosMatriculados as $modulo)
            <li>{{ $modulo->nombre }}</li>
        @endforeach
    </ul>
</x-layout>
