@props(['total'])

@php
        $estados = [
        '' => ['label' => 'Todas', 'activo' => 'bg-gray-800 text-white', 'inactivo' => 'bg-gray-200 text-gray-700 hover:bg-gray-300'],
        'pendiente' => ['label' => 'Pendientes', 'activo' => 'bg-yellow-600 text-white', 'inactivo' => 'bg-yellow-100 text-yellow-800 hover:bg-yellow-200'],
        'asignada' => ['label' => 'Asignadas', 'activo' => 'bg-orange-600 text-white', 'inactivo' => 'bg-orange-100 text-orange-800 hover:bg-orange-200'],
        'validada' => ['label' => 'Validadas', 'activo' => 'bg-green-600 text-white', 'inactivo' => 'bg-green-100 text-green-800 hover:bg-green-200'],
        'rechazada' => ['label' => 'Rechazadas', 'activo' => 'bg-red-600 text-white', 'inactivo' => 'bg-red-100 text-red-800 hover:bg-red-200'],
    ];

    $estadoActual = request('estado', '');
@endphp

<div class="flex flex-wrap items-center gap-2">
    <p class="mr-2 text-sm text-gray-600">
        Mostrando <span class="font-semibold">{{ $total }}</span> evidencias
    </p>

    @foreach ($estados as $valor => $config)
        <a href="{{ route('evidencias.index', $valor ? ['estado' => $valor] : []) }}"
           class="rounded-md px-3 py-1.5 text-sm font-medium {{ $estadoActual === $valor ? $config['activo'] : $config['inactivo'] }}">
            {{ $config['label'] }}
        </a>
    @endforeach
</div>