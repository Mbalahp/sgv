<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatório de produtos</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        .generated { color: #555; margin-bottom: 16px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #999; padding: 6px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h1>Relatório de produtos</h1>
    <p class="generated">Gerado em {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>Produto</th>
                <th>Categoria</th>
                <th>Subcategoria</th>
                {{-- Inclui a marca no relatório PDF dos produtos. --}}
                <th>Marca</th>
                <th>Fornecedor</th>
                <th>Preço de compra</th>
                <th>Preço de venda</th>
                <th>Quantidade</th>
                <th>Data de EXP</th>
                <th>Data de fabrico</th>
                <th>data de registro</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category?->name ?? 'N/A' }}</td>
                    <td>{{ $product->subcategory?->name ?? 'N/A' }}</td>
                    {{-- Usa N/A quando o produto antigo não tiver marca registrada. --}}
                    <td>{{ $product->brand ?: 'N/A' }}</td>
                    <td>{{ $product->supplier?->name ?? 'N/A' }}</td>
                    <td>{{ $product->purchasePrice }}</td>
                    <td>{{ $product->sellingPrice }}</td>
                    <td>{{ $product->quantity }}</td>
                    <td>{{ $product->expirationDate }}</td>
                    <td>{{ $product->entryDate }}</td>
                    <td>{{ $product->created_at?->format(''d/m/Y H:i'') ?? 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11">Nenhum produto cadastrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
