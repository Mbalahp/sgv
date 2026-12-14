{{-- Template do relatório individual do produto. --}}
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Ficha do produto — {{ $product->name }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #222;
            font-size: 11px;
            line-height: 1.45;
        }

        h1 {
            margin: 0 0 4px;
            font-size: 20px;
        }

        .generated {
            color: #666;
            margin: 0 0 18px;
        }

        .section {
            margin-top: 18px;
        }

        .section-title {
            margin: 0 0 8px;
            font-size: 14px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #bbb;
            padding: 7px;
            text-align: left;
            vertical-align: top;
        }

        th {
            width: 34%;
            background: #f1f1f1;
        }
    </style>
</head>
<body>
    <h1>Ficha do produto</h1>
    <p class="generated">
        Gerado em {{ now()->format('d/m/Y H:i') }}
    </p>

    <div class="section">
        <h2 class="section-title">Dados do produto</h2>
        <table>
            <tr>
                <th>Produto</th>
                <td>{{ $product->name }}</td>
            </tr>
            <tr>
                <th>Marca</th>
                <td>{{ $product->brand ?: 'N/A' }}</td>
            </tr>
            <tr>
                <th>Categoria</th>
                <td>{{ $product->category?->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Subcategoria</th>
                <td>{{ $product->subcategory?->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Quantidade em stock</th>
                <td>{{ $product->quantity }}</td>
            </tr>
            <tr>
                <th>Data de fabrico</th>
                <td>{{ $product->manufacturingDate ? \Carbon\Carbon::parse($product->manufacturingDate)->format('d/m/Y') : 'N/A' }}</td>
            </tr>
            <tr>
                <th>Validade</th>
                <td>{{ $product->expirationDate ? \Carbon\Carbon::parse($product->expirationDate)->format('d/m/Y') : 'N/A' }}</td>
            </tr>
            <tr>
                <th>Data de entrada</th>
                <td>{{ $product->created_at?->format('d/m/Y H:i') ?? 'N/A' }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h2 class="section-title">Preços</h2>
        <table>
            <tr>
                <th>Preço de compra</th>
                <td>{{ ! is_null($product->purchasePrice) ? number_format((float) $product->purchasePrice, 2, ',', '.') . ' Kz' : 'N/A' }}</td>
            </tr>
            <tr>
                <th>Preço de venda</th>
                <td>{{ ! is_null($product->sellingPrice) ? number_format((float) $product->sellingPrice, 2, ',', '.') . ' Kz' : 'N/A' }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h2 class="section-title">Fornecedor</h2>
        <table>
            <tr>
                <th>Nome</th>
                <td>{{ $product->supplier?->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $product->supplier?->email ?: 'N/A' }}</td>
            </tr>
            <tr>
                <th>Telefone</th>
                <td>{{ $product->supplier?->phone ?: 'N/A' }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
