<x-layout>
    <h1 class="text-2xl semi-bold mb-6">Nuevo módulo formativo</h1>

    <form action="{{ route('modulos-formativos.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="codigo_ciclo">Ciclo formativo</label>
            <input type="text" name="codigo_ciclo" id="codigo_ciclo" value="{{ old('codigo_ciclo') }}" class="w-full border rounded p-2">
            @error('codigo_ciclo')
                <p class="text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}" class="w-full border rounded p-2">
            @error('nombre')
                <p class="text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="codigo">Código</label>
            <input type="text" name="codigo" id="codigo" value="{{ old('codigo') }}" class="w-full border rounded p-2">
            @error('codigo')
                <p class="text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="horas_totales">Horas totales</label>
            <input type="number" name="horas_totales" id="horas_totales" value="{{ old('horas_totales') }}" class="w-full border rounded p-2">
            @error('horas_totales')
                <p class="text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="curso_escolar">Curso</label>
            <select name="curso_escolar" id="curso_escolar" class="w-full border rounded p-2">
                <option value="">Seleccione un curso</option>
                <option value="PRIMERO"@selected(old('curso_escolar') == 'PRIMERO')>PRIMERO</option>
                <option value="SEGUNDO"@selected(old('curso_escolar') == 'SEGUNDO')>SEGUNDO</option>
            </select>
            @error('curso_escolar')
                <p class="text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="centro">Centro</label>
            <input type="text" name="centro" id="centro" value="{{ old('centro', config('eportfolio.centro')) }}" class="w-full border rounded p-2">
            @error('centro')
                <p class="text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="descripcion">Descripción</label>
            <textarea name="descripcion" id="descripcion" class="w-full border rounded p-2">{{ old('descripcion') }}</textarea>
            @error('descripcion')
                <p class="text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 text white">Añadir módulo formativo</button>
    </form>
</x-layout>