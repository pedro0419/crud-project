<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function index()
    {
        $products = Product::all();  
        return view('category.index', compact('products'));  
    }
    
    public function create()
    {
      return view('category.create');
    }

    public function store(Request $request){
        Product::create([
        'nome' => $request->nome,
        'preco' => $request->preco,
        ]);

        return redirect()->route('product.index')->with('success', 'Post criado com sucesso!');
    }


    public function show(string $id)
    {
        //
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id); 
        return view('category.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update([
            'nome' => $request->nome,
            'preco' => $request->preco,
        ]);

        return redirect()->route('product.index')
                     ->with('success', 'Produto atualizado com sucesso!');
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

         return redirect()->route('product.index')
                     ->with('success', 'Produto excluido com sucesso!');
    }
}
