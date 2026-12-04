@props(['familiasProfesionales'])
<x-layout :titulo="'Familias profesionales'">
    @auth
    <div class="mt-auto flex justify-end items-center  pt-5 mb-4">

        
        <a href="{{ route('familias-profesionales.create') }}" class="rounded-md bg-blue-700 px-3 py-2 text-sm font-medium text-white hover:bg-blue-800">
                Crear nueva Familia Profesional
        </a>
        
    </div>
    @endauth
    <ul class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($familiasProfesionales as $id => $familiaProfesional)
            <x-tarjeta-familiasProfesionales :familiasProfesionales="$familiasProfesionales" :id="$id" />
        @empty
            <li class="col-span-full text-gray-500">No hay familias profesionales disponibles.</li>
        @endforelse
    </ul>
</x-layout>