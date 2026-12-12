<h1>Solicitud de material</h1>
<form method="post" action="{{ route('material.guardar') }}">
    @csrf
    <label>Nombre <input name="nombre" value="{{ old('nombre') }}"></label>
    @error('nombre') <p>{{ $message }}</p> @enderror
    <label>Material <select name="material">
            @foreach (['Portátil','Proyector','Tablet'] as $opcion)
            <option value="{{ $opcion }}" @if (old('material')===$opcion) selected @endif>{{ $opcion }}</option>
            @endforeach
        </select></label>
    @error('material') <p>{{ $message }}</p> @enderror
    <label>Unidades <input type="number" name="unidades" value="{{ old('unidades', 1) }}"></label>
    @error('unidades') <p>{{ $message }}</p> @enderror
    <button type="submit">Solicitar</button>
</form>