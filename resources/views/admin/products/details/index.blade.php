@extends('layouts.main')
@section('title', 'Products Details')
@section('content')
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Detalhes do Produto</h4>
                <p class="card-text">
                    Informações  do Produto
                </p>
            </div>
            <div class="card-body">

                <div class="table-responsive no-search">
                    <table class="table datatable">
                        <thead class="thead-light">
                            <tr>
                                <th>Produto</th>
                                <th>Categoria</th>
                                <th>Subcategoria</th>
                                <th>Fornecedor</th>
                                <th>Preço de compra</th>
                                <th>Preço de venda</th>
                                <th>Quantidade</th>
                                <th>Data de validade</th>
                                <th>Data de entrada</th>
                                <th>Hora de registro</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->category->name ?? 'N/A' }}</td>
                                <td>{{ $product->subcategory?->name ?? 'N/A' }}</td>
                                <td>{{ $product->supplier->name ?? 'N/A' }}</td>
                                <td>{{ $product->purchasePrice }}</td>
                                <td>{{ $product->sellingPrice }}</td>
                                <td>{{ $product->quantity }}</td>
                                <td>{{ $product->expirationDate }}</td>
                                <td>{{ $product->entryDate }}</td>
                                <td>{{ $product->created_at?->format('H:i') ?? 'N/A' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
