<!DOCTYPE html>
<html>
<head>
    <title>Lista de Produtos</title>
</head>
<body>
    <h1>Produtos</h1>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Preço</th>
                <th>editar</th>
                <th>excluir</th>
            </tr>
        </thead>
        <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->nome }}</td>
                        <td>{{ $product->preco }}</td>
                        <td>
                            <a href="{{ route('product.edit', $product->id)}}"><button>editar</button></a>
                        </td>
                        <td>
                            <form action="{{ route('product.delete', $product->id) }}" method="post">
                                @method('delete')
                                @csrf
                                <input type="submit" value="excluir" >
                            </form>
                        </td>
                    </tr>
                @endforeach
        </tbody>
    </table>

    <button><a href="{{ route('product.create') }}">cadastrar</a></button>
</body>
</html>