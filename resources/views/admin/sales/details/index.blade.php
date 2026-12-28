{{-- View de detalhes da venda. --}}
@extends('layouts.admin.main')
@section('title', 'Detalhes da venda — #' . $sale->id)
@section('content')
    <div class="content">
        {{-- A ação de imprimir abre a fatura local desta venda, não um endpoint externo. --}}
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4>Detalhes da venda</h4>
                </div>
            </div>
            <ul class="table-top-head">
                <div class="page-btn import">
                    <button type="button" class="btn btn-primary color" data-bs-toggle="modal"
                        data-bs-target="#print-receipt">
                        <i data-feather="file-text" class="me-2"></i>Gerar fatura
                    </button>
                </div>
            </ul>
        </div>

        {{-- Resumo do cabeçalho da venda e das entidades associadas. --}}
        <div class="card">
            <div class="card-body">
                <div class="row justify-content-between align-items-center border-bottom mb-3 row-gap-4">
                    <div class="col-md-6">
                        <div class="mb-2 invoice-logo"></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-end mb-3">
                            <h5 class="text-gray mb-1">Venda <span class="text-primary">#{{ $sale->id }}</span></h5>
                            <p class="mb-1 fw-medium">Data da venda:
                                <span class="text-dark">{{ $sale->saleDate?->format('d/m/Y') ?? 'N/A' }}</span>
                            </p>
                            <p class="mb-1 fw-medium">Registada em:
                                <span class="text-dark">{{ $sale->created_at?->format('d/m/Y H:i') ?? 'N/A' }}</span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="row border-bottom mb-3">
                    {{-- Cliente pode ser nulo quando a venda foi registada para consumidor final. --}}
                    <div class="col-md-4">
                        <p class="text-dark mb-2 fw-semibold">Cliente</p>
                        <div>
                            <h4 class="mb-1">{{ $sale->client?->name ?? 'Consumidor final' }}</h4>
                            <p class="mb-1">NIF<span class="text-dark">{{ $sale->client?->nif ?: 'N/A' }}</span></p>
                            <p class="mb-1">Telefone: <span class="text-dark">{{ $sale->client?->phone ?: 'N/A' }}</span></p>
                        </div>
                    </div>
                    {{-- O código guardado na venda mantém a identificação histórica do funcionário. --}}
                    <div class="col-md-3">
                        <p class="text-dark mb-2 fw-semibold">Funcionário</p>
                        <div>
                            <p class="mb-1">Código:
                                <span class="text-dark">
                                    {{ $sale->employee_code ?? $sale->employee?->code ?? '—' }}
                                </span>
                            </p>
                            <p class="mb-1">Nome:
                                <span class="text-dark">{{ $sale->employee?->name ?? 'N/A' }}</span>
                            </p>
                        </div>
                    </div>
                    {{-- Valores monetários são formatados para leitura; não alteram os dados persistidos. --}}
                    <div class="col-md-3">
                        <p class="text-dark mb-2 fw-semibold">Pagamento</p>
                        <div>
                            <p class="mb-1">Total pago:
                                <span class="text-dark">{{ number_format((float) $sale->amountPaid, 2, ',', '.') }} Kz</span>
                            </p>
                            <p class="mb-1">Troco:
                                <span class="text-dark">{{ number_format((float) $sale->changeAmount, 2, ',', '.') }} Kz</span>
                            </p>
                        </div>
                    </div>
                    {{-- Linhas contam produtos distintos; unidades somam as quantidades de cada linha. --}}
                    <div class="col-md-2">
                        <p class="text-dark mb-2 fw-semibold">Itens</p>
                        <div>
                            <p class="mb-1">Quantidade: <span class="text-dark">{{ $sale->items->count() }}</span></p>
                            <p class="mb-1">Unidades: <span class="text-dark">{{ $sale->items->sum('quantity') }}</span></p>
                        </div>
                    </div>
                </div>

                {{-- Linhas de produtos e totais usam os valores persistidos na venda. --}}
                <div>
                    <p class="fw-medium">Produtos vendidos</p>
                    <div class="table-responsive mb-3">
                        <table class="table">
                            <thead class="thead-light">
                                <tr>
                                    <th>Produto</th>
                                    <th>Preço unitário</th>
                                    <th>Quantidade</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sale->items as $item)
                                    <tr>
                                        <td>{{ $item->productName }}</td>
                                        <td>{{ number_format((float) $item->unitPrice, 2, ',', '.') }} Kz</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td class="text-end">{{ number_format((float) $item->lineTotal, 2, ',', '.') }} Kz</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div>
                    <p class="fw-medium">Totais da venda</p>
                    <div class="table-responsive mb-3">
                        <table class="table">
                            <tbody>
                                <tr>
                                    <td><h6>Total</h6></td>
                                    <td class="text-gray-9 fw-medium text-end">
                                        {{ number_format((float) $sale->total, 2, ',', '.') }} Kz
                                    </td>
                                </tr>
                                <tr>
                                    <td><h6>Total pago</h6></td>
                                    <td class="text-gray-9 fw-medium text-end">
                                        {{ number_format((float) $sale->amountPaid, 2, ',', '.') }} Kz
                                    </td>
                                </tr>
                                <tr>
                                    <td><h6>Troco</h6></td>
                                    <td class="text-gray-9 fw-medium text-end">
                                        {{ number_format((float) $sale->changeAmount, 2, ',', '.') }} Kz
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Dados de emissão preparados para o documento de demonstração; placeholders fiscais devem ser substituídos. --}}
        @php
    // Placeholders da loja; ainda não são apresentados no corpo atual da fatura.
    $empresa = [
        'nome' => config('app.name'),
        'nif' => '0000000000',
        'endereco' => 'Rua, Bairro, Luanda',
        'telefone' => '900 000 000',
    ];
    // Assume que o total já inclui IVA; a base e o imposto são separados para apresentação.
    $taxaIva = 14;
    $base = round((float) $sale->total / (1 + $taxaIva / 100), 2);
    $iva = (float) $sale->total - $base;
    // Formata todos os montantes da fatura com separador decimal local.
    $kz = fn ($v) => number_format((float) $v, 2, ',', '.');
    // Número preparado para a fatura; ainda não é exibido no template de demonstração.
    $numero = 'FT ' . ($sale->saleDate?->format('Y') ?? now()->year) . '/' . str_pad($sale->id, 6, '0', STR_PAD_LEFT);
@endphp

{{-- CSS limitado ao modal da fatura, incluindo regras usadas somente durante impressão. --}}
<style>
    #print-receipt .modal-body { color: #111; font-size: 13px; background: #fff; }
    #print-receipt table { width: 100%; border-collapse: collapse; }
    #print-receipt .items th { background: #f1f1f1; border: 1px solid #999; padding: 6px; }
    #print-receipt .items td { border: 1px solid #ccc; padding: 6px; }
    #print-receipt .resumo td { padding: 3px 6px; }
    #print-receipt .assinatura { border-top: 1px solid #111; width: 40%; text-align: center; padding-top: 4px; }

    @media print {
        @page { size: A4; margin: 12mm; }
        body * { visibility: hidden; }
        #print-receipt, #print-receipt * { visibility: visible; }
        #print-receipt { position: absolute; inset: 0; display: block !important; opacity: 1; overflow: visible; }
        #print-receipt .modal-dialog { max-width: 100%; margin: 0; transform: none; }
        #print-receipt .modal-content { border: 0; box-shadow: none; }
        #print-receipt .modal-body { padding: 0; }
        #print-receipt .no-print { display: none !important; }
    }
</style>

        <div class="modal fade modal-default" id="print-receipt" tabindex="-1" aria-labelledby="print-receipt-label"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-body p-4">
                        {{-- Cabeçalho com título e data/hora; dados fiscais do emissor ainda são placeholders. --}}
                        <div class="d-flex justify-content-between border-bottom border-2 border-dark pb-3 mb-3">
                            <div class="text-end">
                                <h4 class="fw-bold mb-1" id="print-receipt-label">FATURA</h4>
                                <div class="fw-bold"></div>
                                <div>Data: {{ $sale->saleDate?->format('d/m/Y') }}</div>
                                <div>Hora: {{ $sale->created_at?->timezone('Africa/Luanda')->format('H:i') }}</div>
                            </div>
                        </div>

                        {{-- Cliente continua opcional para vendas de consumidor final. --}}
                        <div class="border p-2 mb-3">
                            <div><strong>Cliente:</strong> {{ $sale->client?->name ?? 'Consumidor final' }}</div>
                            <div><strong>NIF:</strong> {{ $sale->client?->nif ?: '—' }}</div>
                            <div><strong>Telefone:</strong> {{ $sale->client?->phone ?: '—' }}</div>
                        </div>

                        {{-- Cada linha usa os dados guardados na venda, não preços atuais do catálogo. --}}
                        <table class="items mb-3">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Descrição</th>
                                    <th class="text-center">Qtd.</th>
                                    <th class="text-end">Preço unit.</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sale->items as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->productName }}</td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-end">{{ $kz($item->unitPrice) }}</td>
                                        <td class="text-end">{{ $kz($item->lineTotal) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        {{-- Resumo fiscal calculado acima; o total é igual ao total persistido na venda. --}}
                        <div class="ms-auto" style="max-width: 300px;">
                            <table class="resumo">
                                <tr><td>Incidência</td><td class="text-end">{{ $kz($base) }} Kz</td></tr>
                                <tr><td>IVA ({{ $taxaIva }}%)</td><td class="text-end">{{ $kz($iva) }} Kz</td></tr>
                                <tr class="fw-bold fs-5 border-top border-dark">
                                    <td>TOTAL</td><td class="text-end">{{ $kz($sale->total) }} Kz</td>
                                </tr>
                                <tr><td>Valor pago</td><td class="text-end">{{ $kz($sale->amountPaid) }} Kz</td></tr>
                                <tr><td>Troco</td><td class="text-end">{{ $kz($sale->changeAmount) }} Kz</td></tr>
                            </table>
                        </div>

                        {{-- Notas só aparecem quando o vendedor registou observações. --}}
                        @if ($sale->notes)
                            <p class="mt-3 mb-0"><strong>Observações:</strong> {{ $sale->notes }}</p>
                        @endif

                        <div class="d-flex justify-content-between mt-5">
                            <div class="assinatura">O vendedor</div>
                            <div class="assinatura">O cliente</div>
                        </div>

                        <p class="text-center small mt-4 mb-0">
                            Obrigado pela preferência! · Documento de demonstração, sem validade fiscal.
                        </p>

                        {{-- A impressão oculta controlos e elementos fora do documento. --}}
                        <div class="d-flex justify-content-end gap-2 mt-3 no-print">
                            <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">Imprimir</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection