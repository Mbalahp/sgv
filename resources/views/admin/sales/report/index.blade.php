{{-- Template do relatório PDF de produtos. --}}
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <title>Relatório de clientes</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
        }

        h1 {
            font-size: 18px;
            margin-bottom: 4px;
        }

        .generated {
            color: #555;
            margin-bottom: 16px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 6px;
            text-align: left;
        }

        th {
            background: #eee;
        }
    </style>
</head>

<body>
    <h1>Relatório de produtos</h1>
    <p class="generated">Gerado em {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>Venda</th>
                <th>Data</th>
                <th>Cliente</th>
                <th>Total</th>
                <th>Pago</th>
                <th>Troco</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($sales as $sale)
                <tr>
                    <td>#{{ $sale->id }}</td>
                    <td>{{ $sale->saleDate->format('d/m/Y') }}</td>
                    <td>{{ $sale->client?->name ?? 'Venda sem cliente' }}</td>
                    <td>{{ number_format((float) $sale->total, 2, ',', '.') }}</td>
                    <td>{{ number_format((float) $sale->amountPaid, 2, ',', '.') }}</td>
                    <td>{{ number_format((float) $sale->changeAmount, 2, ',', '.') }}</td>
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
