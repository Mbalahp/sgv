@extends('layouts.main')
@section('title', 'Product Details')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4>Detalhes do produto</h4>
                </div>
            </div>
            <ul class="table-top-head"></ul>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row justify-content-between align-items-center border-bottom mb-3 row-gap-4">
                    <div class="col-md-6">
                        <div class="mb-2 invoice-logo">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-end mb-3">
                            <h5 class="text-gray mb-1">Produto <span class="text-primary">#{{ $product->id }}</span></h5>
                            <p class="mb-1 fw-medium">Data de entrada: <span class="text-dark">{{ $product->created_at?->format('d/m/Y H:i') ?? 'N/A' }}</span></p>
                            <p class="mb-1 fw-medium">Data de fabrico: <span class="text-dark">{{ $product->manufacturingDate ?: 'N/A' }}</span></p>
                            <p class="mb-1 fw-medium">Validade: <span class="text-dark">{{ $product->expirationDate ?: 'N/A' }}</span></p>
                        </div>
                    </div>
                </div>

                <div class="row border-bottom mb-3">
                    <div class="col-md-5">
                        <p class="text-dark mb-2 fw-semibold">Produto</p>
                        <div>
                            <h4 class="mb-1">{{ $product->name }}</h4>
                            <p class="mb-1">Categoria: <span class="text-dark">{{ $product->category?->name ?? 'N/A' }}</span></p>
                            <p class="mb-1">Subcategoria: <span class="text-dark">{{ $product->subcategory?->name ?? 'N/A' }}</span></p>
                            {{-- Exibe a marca cadastrada ou um texto padrão quando ela não existir. --}}
                            <p class="mb-1">Marca: <span class="text-dark">{{ $product->brand ?: 'N/A' }}</span></p>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <p class="text-dark mb-2 fw-semibold">Fornecedor</p>
                        <div>
                            <p class="mb-1">Nome: <span class="text-dark">{{ $product->supplier?->name ?? 'N/A' }}</span></p>
                            <p class="mb-1">Email: <span class="text-dark">{{ $product->supplier?->email ?: 'N/A' }}</span></p>
                            <p class="mb-1">Telefone: <span class="text-dark">{{ $product->supplier?->phone ?: 'N/A' }}</span></p>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <p class="text-dark mb-2 fw-semibold">Stock</p>
                        <div>
                            <p class="mb-1">Quantidade: <span class="text-dark">{{ $product->quantity }}</span></p>
                        </div>
                    </div>
                </div>

                <div>
                    <p class="fw-medium">Preços do produto</p>
                    <div class="table-responsive mb-3">
                        <table class="table">
                            <thead class="thead-light">
                                <tr>
                                    <th></th>
                                    <th class="text-end"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><h6>Preço de compra</h6></td>
                                    <td class="text-gray-9 fw-medium text-end">{{ $product->purchasePrice ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><h6>Preço de venda</h6></td>
                                    <td class="text-gray-9 fw-medium text-end">{{ $product->sellingPrice ?? 'N/A' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
