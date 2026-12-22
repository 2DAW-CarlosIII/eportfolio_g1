<x-layout :titulo='"Familia profesional {$familiaProfesional->nombre}"'>
    <ul>
        <x-tarjetaShow-familiasProfesionales :familiaProfesional="$familiaProfesional" />
    </ul>
    <h2 class="mt-8 mb-4 text-lg font-semibold">Ciclos</h2>
    <ul class="grid grid-cols-1 gap-2">
        @forelse ($familiaProfesional->ciclos as $ciclo)
            <li class="rounded-lg bg-white p-3 shadow text-sm">{{ $ciclo->codigo }} - {{ $ciclo->nombre }}</li>
        @empty
            <li class="text-gray-500">Esta familia no tiene ciclos.</li>
        @endforelse
    </ul>
</x-layout>
