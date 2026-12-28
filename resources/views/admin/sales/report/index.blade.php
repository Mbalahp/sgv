{{-- Template do relatório PDF de vendas. --}}
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <title>Relatório de vendas</title>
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
    {{-- Cabeçalho do documento e instante em que o relatório foi gerado. --}}
    <h1>Relatório de vendas</h1>
    <p class="generated">Gerado em {{ now()->format('d/m/Y H:i') }}</p>
    {{-- Tabela compacta preparada para impressão horizontal em PDF. --}}
    <table>
        <thead>
            <tr>
                <th>Venda</th>
                <th>Funcionário</th>
                <th>Data</th>
                <th>Cliente</th>
                <th>Total</th>
                <th>Pago</th>
                <th>Troco</th>
            </tr>
        </thead>
        <tbody>
            {{-- Uma linha por venda; o código é snapshot para preservar a autoria histórica. --}}
            @forelse ($sales as $sale)
                <tr>
                    <td>#{{ $sale->id }}</td>
                    <td>{{ $sale->employee_code ?? $sale->employee?->code ?? '—' }}</td>
                    <td>{{ $sale->saleDate->format('d/m/Y') }}</td>
                    <td>{{ $sale->client?->name ?? 'Consumidor final' }}</td>
                    <td>{{ number_format((float) $sale->total, 2, ',', '.') }} Kz</td>
                    <td>{{ number_format((float) $sale->amountPaid, 2, ',', '.') }} Kz</td>
                    <td>{{ number_format((float) $sale->changeAmount, 2, ',', '.') }} Kz</td>
                </tr>
            @empty
                {{-- Mantém o formato da tabela mesmo quando ainda não existem vendas. --}}
                <tr>
                    <td colspan="7">Nenhuma venda registada.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
