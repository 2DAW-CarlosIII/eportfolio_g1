<x-layout :id="$id">
    <h1>Modificar módulo formativo {{ $id }}</h1>
    <p>{{ $moduloFormativo['nombre'] }}</p>

    <form action="{{ route('modulos-formativos.update', $id) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label for="codigo_ciclo">Ciclo formativo</label>
            <input type="text" name="codigo_ciclo" id="codigo_ciclo" value="{{ old('codigo_ciclo', $moduloFormativo['codigo_ciclo']) }}" class="w-full border rounded p-2">
            @error('codigo_ciclo')
                <p class="text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $moduloFormativo['nombre']) }}" class="w-full border rounded p-2">
            @error('nombre')
                <p class="text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="codigo">Código</label>
            <input type="text" name="codigo" id="codigo" value="{{ old('codigo', $moduloFormativo['codigo']) }}" class="w-full border rounded p-2">
            @error('codigo')
                <p class="text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="horas_totales">Horas totales</label>
            <input type="number" name="horas_totales" id="horas_totales" value="{{ old('horas_totales', $moduloFormativo['horas_totales']) }}" class="w-full border rounded p-2">
            @error('horas_totales')
                <p class="text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="curso_escolar">Curso</label>
            <select name="curso_escolar" id="curso_escolar" class="w-full border rounded p-2">
                <option value="">Seleccione un curso</option>
                <option value="PRIMERO" {{ old('curso_escolar', $moduloFormativo['curso_escolar']) == 'PRIMERO' ? 'selected' : '' }}>PRIMERO</option>
                <option value="SEGUNDO" {{ old('curso_escolar', $moduloFormativo['curso_escolar']) == 'SEGUNDO' ? 'selected' : '' }}>SEGUNDO</option>
            </select>
            @error('curso_escolar')
                <p class="text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="centro">Centro</label>
            <input type="text" name="centro" id="centro" value="{{ old('centro', $moduloFormativo['centro']) }}" class="w-full border rounded p-2">
            @error('centro')
                <p class="text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="descripcion">Descripción</label>
            <textarea name="descripcion" id="descripcion" class="w-full border rounded p-2">{{ old('descripcion', $moduloFormativo['descripcion']) }}</textarea>
            @error('descripcion')
                <p class="text-red-600">{{ $message }}</p>      
            @enderror
        </div>
        <div>
            <button type="submit">Modificar módulo formativo</button>
        </div>
    </form> 
</x-layout>
