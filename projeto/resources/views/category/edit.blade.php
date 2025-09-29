<h1>Editar Produto</h1>

    <form action="{{ route('product.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="nome">Nome:</label>
            <input type="text" name="nome" value="{{ old('nome', $product->nome) }}">
        </div>

        <div>
            <label for="preco">Preço:</label>
            <input type="text" name="preco" value="{{ old('preco', $product->preco) }}">
        </div>

        <button type="submit">Salvar</button>
    </form>