{{-- Template do relatório PDF de subcategorias. --}}
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatório de subcategorias</title>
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
    <h1>Relatório de subcategorias</h1>
    <p class="generated">Gerado em {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>Nome da subcategoria</th>
                <th>Categoria</th>
                <th>Descrição</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($subcategories as $subcategory)
                <tr>
                    <td>{{ $subcategory->name }}</td>
                    <td>{{ $subcategory->category?->name ?? 'N/A' }}</td>
                    <td>{{ $subcategory->description }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Nenhuma subcategoria cadastrada.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
