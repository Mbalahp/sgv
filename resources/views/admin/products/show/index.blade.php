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
                                <th>Fornecedor</th>
                                <th>Preço de compra</th>
                                <th>Preço de venda</th>
                                <th>Quantidade</th>
                                <th>Data de validade</th>
                                <th>Data de entrada</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->supplier->name ?? 'N/A' }}</td>
                                <td>{{ $product->sellingPrice }}</td>
                                <td>{{ $product->purchasePrice }}h</td>
                                <td>{{ $product->quantity }}</td>
                             <td>{{ $product->expirationDate}}</td>
                               <td>{{ $product->entryDate}}</td>
                            
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
