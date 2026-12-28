{{-- Template do relatório PDF de fornecedores. --}}
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatório de fornecedores</title>
    <style>
        @page { margin: 30px 30px 50px 30px; }

        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; margin: 0; }

        .header { border-bottom: 3px solid #1f3a5f; padding-bottom: 8px; margin-bottom: 14px; }
        h1 { font-size: 18px; color: #1f3a5f; margin: 0 0 4px 0; }
        .meta { color: #666; font-size: 9px; }

        /* Rodapé repetido em todas as páginas */
        .footer {
            position: fixed;
            bottom: -30px;
            left: 0;
            right: 0;
            border-top: 1px solid #ccc;
            padding-top: 5px;
            text-align: right;
            font-size: 8px;
            color: #777;
        }
        .page-number:after { content: counter(page); }

        table { border-collapse: collapse; width: 100%; table-layout: fixed; }
        thead { display: table-header-group; } /* cabeçalho em cada página */
        tr { page-break-inside: avoid; }
        th, td {
            border: 1px solid #d5d9e0;
            padding: 6px;
            text-align: left;
            vertical-align: top;
            word-wrap: break-word;
        }
        th { background: #1f3a5f; color: #fff; border-color: #1f3a5f; }
        tbody tr:nth-child(even) td { background: #f3f5f8; }
        .center { text-align: center; }
        .empty { text-align: center; color: #777; padding: 20px; }
    </style>
</head>
<body>
    <div class="footer">
        Relatório de fornecedores &middot; Página <span class="page-number"></span>
    </div>

    <div class="header">
        <h1>Relatório de fornecedores</h1>
        <div class="meta">
            Gerado em {{ now()->format('d/m/Y H:i') }}
            &middot; Total de fornecedores: <strong>{{ count($suppliers) }}</strong>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="center" style="width: 5%;">N.º</th>
                <th style="width: 21%;">Nome do fornecedor</th>
                <th style="width: 22%;">Email</th>
                <th style="width: 13%;">Contacto</th>
                <th style="width: 25%;">Endereço</th>
                <th style="width: 14%;">NIF</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($suppliers as $supplier)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $supplier->name }}</td>
                    <td>{{ $supplier->email ?: '—' }}</td>
                    <td>{{ $supplier->phone ?: '—' }}</td>
                    <td>{{ $supplier->address ?: '—' }}</td>
                    <td>{{ $supplier->nif ?: '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">Nenhum fornecedor cadastrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>