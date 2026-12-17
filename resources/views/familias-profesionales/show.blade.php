<x-layout :titulo='"Familia profesional {$familiaProfesional->id}"'>
    @isset($familiaProfesional)
    <ul>
        <x-tarjetaShow-familiasProfesionales :familiaProfesional="$familiaProfesional"  />
    </ul>
    <h2>Ciclos</h2>
    <ul>
        @forelse ($familiaProfesional->ciclos as $ciclo)
            <li>{{ $ciclo->codigo }} - {{ $ciclo->nombre }}</li>
        @empty
            <li>Esta familia no tiene ciclos.</li>
        @endforelse
    </ul>
    @else
        <p class="text-red-700">No se encontró la familia profesional con ID {{ $familiaProfesional->id }}.</p>
    @endisset

</x-layout>