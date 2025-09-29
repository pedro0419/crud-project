<h1>cadastrar</h1>

<form action="{{ route('product.store') }}" method="POST">
    @csrf
    <label>nome:</label>
    <input type="text" name="nome"><br>

    <label>preco:</label>
    <textarea name="preco"></textarea><br>

    <button type="submit">enviar</button>
</form>