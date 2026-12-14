{{-- Template do relatório PDF de fornecedores. --}}
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatório de fornecedores</title>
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
    <h1>Relatório de fornecedores</h1>
    <p class="generated">Gerado em {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>Nome do fornecedor</th>
                <th>Tipo de produto fornecido</th>
                <th>Email</th>
                <th>Contacto</th>
                <th>Endereço</th>
                  <th>NIF</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($suppliers as $supplier)
                <tr>
                    <td>{{ $supplier->name }}</td>
                    <td>{{ $supplier->productType ?: 'N/A' }}</td>
                    <td>{{ $supplier->email }}</td>
                    <td>{{ $supplier->phone }}</td>
                    <td>{{ $supplier->address }}</td>
                    <td>{{ $supplier->nif }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Nenhum fornecedor cadastrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
