{{-- View de detalhes do produto. --}}
@extends('layouts.admin.main')
@section('title', 'Detalhes do Produto — ' . $product->name)
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4>Detalhes do produto</h4>
                </div>
            </div>
            <ul class="table-top-head">
                <div class="page-btn import">
                    <a href="{{ route('products.singlepdf', $product->id) }}" class="btn btn-primary color">
                        <i data-feather="download" class="me-2"></i>Gerar relatorio
                    </a>
                </div>
            </ul>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row justify-content-between align-items-center border-bottom mb-3 row-gap-4">
                    <div class="col-md-6">
                        <div class="mb-2 invoice-logo"></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-end mb-3">
                            <h5 class="text-gray mb-1">Produto <span class="text-primary">#{{ $product->code }}</span></h5>
                            <p class="mb-1 fw-medium">Data de entrada:
                                <span class="text-dark">{{ $product->created_at?->format('d/m/Y H:i') ?? 'N/A' }}</span>
                            </p>
                            <p class="mb-1 fw-medium">Data de fabrico:
                                <span class="text-dark">
                                    {{ $product->manufacturingDate ? \Carbon\Carbon::parse($product->manufacturingDate)->format('d/m/Y') : 'N/A' }}
                                </span>
                            </p>
                           <p class="mb-1 fw-medium text-dark fw-semibold">Data de validade:
                                <span class="text-dark">
                                    {{ $product->expirationDate ? \Carbon\Carbon::parse($product->expirationDate)->format('d/m/Y') : 'N/A' }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="row border-bottom mb-3">
                    <div class="col-md-5">
                        <p class="text-dark mb-2 fw-semibold">Produto</p>
                        <div>
                            @if ($product->imagePath)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->imagePath) }}"
                                    alt="{{ $product->name }}" class="img-thumbnail mb-3"
                                    style="max-width: 220px; max-height: 180px; object-fit: cover;">
                            @endif
                            <h4 class="mb-1">{{ $product->name }}</h4>
                            <p class="mb-1">Código de barras: <span class="text-dark">{{ $product->barcode ?: 'N/A' }}</span></p>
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
                            <p class="mb-1 text-dark fw-semibold">Quantidade:
                                <span class="text-dark">{{ $product->quantity ?? 0 }} {{ $product->unit }}</span>
                            </p>
                            <p class="mb-1">Unidade:
                                <span class="text-dark">{{ \App\Models\Product::UNIDADES[$product->unit] ?? 'N/A' }}</span>
                            </p>
                        </div>
                    </div>
                </div>

                <div>
                    <p class="fw-medium">Preços do produto</p>
                    <div class="table-responsive mb-3">
                        <table class="table">
                            <tbody>
                                <tr>
                                    <td><h6>Preço de compra</h6></td>
                                    <td class="text-gray-9 fw-medium text-end">
                                        {{ !is_null($product->purchasePrice) ? number_format((float) $product->purchasePrice, 2, ',', '.') . ' Kz' : 'N/A' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td><h6>Preço de venda</h6></td>
                                    <td class="text-gray-9 fw-medium text-end">
                                        {{ !is_null($product->sellingPrice) ? number_format((float) $product->sellingPrice, 2, ',', '.') . ' Kz' : 'N/A' }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection