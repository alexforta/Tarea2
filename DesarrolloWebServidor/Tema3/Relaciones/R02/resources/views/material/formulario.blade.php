<h1>Solicitud de material</h1>

<form method="post" action="{{ route('material.guardar') }}">
    @csrf

    <p>Nombre:</p>
    <input name="nombre" value="{{ old('nombre') }}">
    @error('nombre')
        <p>{{ $message }}</p>
    @enderror

    <p>Material:</p>
    <select name="material">
        <option value="Portátil">Portátil</option>
        <option value="Proyector">Proyector</option>
        <option value="Tablet">Tablet</option>
    </select>
    @error('material')
        <p>{{ $message }}</p>
    @enderror

    <p>Unidades:</p>
    <input type="number" name="unidades" value="{{ old('unidades', 1) }}">
    @error('unidades')
        <p>{{ $message }}</p>
    @enderror

    <button type="submit">Solicitar</button>
</form>