<x-layout :titulo='"Familia profesional {$familiaProfesional->id}"'>
    @isset($familiaProfesional)
    <ul>
        <x-tarjetaShow-familiasProfesionales :familiaProfesional="$familiaProfesional"  />
    </ul>
    @else
        <p class="text-red-700">No se encontró la familia profesional con ID {{ $familiaProfesional->id }}.</p>
    @endisset

</x-layout>