<h1>Presupuesto entradas</h1>

<form method="post" action="{{ route('entradas.guardar') }}">
    @csrf

    <p>Nombre:</p>
    <input name="nombre" value="{{ old('nombre') }}">
    @error('nombre')
        <p>{{ $message }}</p>
    @enderror

    <p>entrada:</p>
    <select name="entrada">
        <option value="general">general</option>
        <option value="reducida">reducida</option>
    </select>
    @error('entrada')
        <p>{{ $message }}</p>
    @enderror

    <p>cantidad:</p>
    <input type="number" name="cantidad" value="{{ old('cantidad', 1) }}">
    @error('cantidad')
        <p>{{ $message }}</p>
    @enderror

    <button type="submit">pedir presupuesto</button>
</form>