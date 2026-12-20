<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ficha de registo {{ $supplier->code }}</title>
    <style>
        :root {
            --teal: #0d5c63;
            --teal-dark: #083f44;
            --gold: #f6a609;
            --ink: #1b2a2c;
            --muted: #6b7b7d;
            --line: #d5e0e1;
            --bg: #eef3f3;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 20px 12px 40px;
            background: var(--bg);
            color: var(--ink);
            font-family: "Segoe UI", Roboto, Arial, sans-serif;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .toolbar {
            max-width: 320px;
            margin: 0 auto 14px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: center;
        }

        .toolbar a,
        .toolbar button {
            font: inherit;
            font-weight: 600;
            font-size: .8rem;
            padding: 8px 14px;
            border-radius: 8px;
            border: 2px solid var(--teal);
            background: #fff;
            color: var(--teal);
            text-decoration: none;
            cursor: pointer;
        }

        .toolbar .primary {
            background: var(--gold);
            border-color: var(--gold);
            color: #1b1300;
        }

        /* ===== TALÃO ===== */
        .ticket {
            width: 100%;
            max-width: 320px;
            margin: 0 auto;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 8px 28px rgba(8, 63, 68, .15);
            font-size: 12px;
        }

        .head {
            padding: 16px 16px 14px;
            text-align: center;
            color: #fff;
            background: linear-gradient(135deg, var(--teal-dark), var(--teal));
            border-bottom: 4px solid var(--gold);
        }

        .brand-name {
            font-size: 1.15rem;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .head h1 {
            margin: 4px 0 2px;
            font-size: .8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            opacity: .9;
        }

        .head p {
            margin: 0;
            font-size: .7rem;
            opacity: .75;
        }

        .body { padding: 14px 16px 6px; }

        .code-box {
            text-align: center;
            padding: 10px 8px;
            border: 1.5px dashed var(--teal);
            border-radius: 8px;
            background: #f4fafa;
            margin-bottom: 12px;
        }

        .code-box small {
            display: block;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-size: .6rem;
            font-weight: 700;
            color: var(--muted);
            margin-bottom: 3px;
        }

        .code-box .code {
            font-family: "Courier New", monospace;
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: 2px;
            color: var(--teal-dark);
        }

        .section-title {
            margin: 0 0 6px;
            font-size: .62rem;
            text-transform: uppercase;
            letter-spacing: 1.3px;
            color: var(--teal);
            font-weight: 800;
        }

        .rows {
            border-top: 1px dashed var(--line);
            margin-bottom: 12px;
        }

        .row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 6px 0;
            border-bottom: 1px dashed var(--line);
        }

        .row span {
            color: var(--muted);
            white-space: nowrap;
        }

        .row b {
            font-weight: 600;
            text-align: right;
            word-break: break-word;
        }

        .status {
            display: inline-block;
            padding: 1px 9px;
            border-radius: 999px;
            background: #fff3d6;
            color: #8a5a00;
            font-size: .7rem;
            font-weight: 700;
        }

        .how {
            margin: 0 0 12px;
            padding-left: 16px;
            font-size: .72rem;
            line-height: 1.5;
            color: var(--ink);
        }

        .foot {
            padding: 10px 16px 14px;
            border-top: 1px dashed var(--line);
            text-align: center;
            font-size: .65rem;
            color: var(--muted);
            line-height: 1.5;
        }

        .sign {
            margin: 18px 10px 8px;
            border-top: 1px solid var(--ink);
            padding-top: 4px;
            font-size: .62rem;
            color: var(--ink);
        }

        .stripe {
            height: 6px;
            background: repeating-linear-gradient(135deg, var(--teal) 0 10px, var(--gold) 10px 20px);
        }

        /* ===== IMPRESSÃO ===== */
        @page { size: 80mm auto; margin: 0; }

        @media print {
            body { background: #fff; padding: 0; }
            .toolbar { display: none; }
            .ticket {
                max-width: none;
                width: 80mm;
                border-radius: 0;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>

    <div class="toolbar">
        <a href="{{ url('/home') }}">Voltar à loja</a>
        <a href="{{ route('check') }}">Consultar estado</a>
        <button class="primary" type="button" onclick="window.print()">Imprimir ficha</button>
    </div>

    <main class="ticket">
        <header class="head">
            <div class="brand-name">{{ config('app.name') }}</div>
            <h1>Ficha de Registo de Fornecedor</h1>
            <p>Emitida em {{ $supplier->created_at->format('d/m/Y \à\s H:i') }}</p>
        </header>

        <section class="body">
            <div class="code-box">
                <small>Código de consulta</small>
                <div class="code">{{ $supplier->code }}</div>
            </div>

            <h2 class="section-title">Dados da empresa</h2>
            <div class="rows">
                <div class="row"><span>Empresa</span><b>{{ $supplier->name }}</b></div>
                <div class="row"><span>NIF</span><b>{{ $supplier->nif }}</b></div>
                <div class="row"><span>Telefone</span><b>{{ $supplier->phone }}</b></div>
                <div class="row"><span>Email</span><b>{{ $supplier->email }}</b></div>
                <div class="row"><span>Produto</span><b>{{ $supplier->productType }}</b></div>
                <div class="row"><span>Endereço</span><b>{{ $supplier->address }}</b></div>
                <div class="row">
                    <span>Estado</span>
                    <b>
                        <span class="status">
                            {{ ['aprovado' => 'Aprovado', 'rejeitado' => 'Rejeitado'][$supplier->status] ?? 'Em análise' }}
                        </span>
                    </b>
                </div>
            </div>

            <h2 class="section-title">Como consultar</h2>
            <ol class="how">
                <li>Abra a página <b>Consultar pedido</b> no site.</li>
                <li>Introduza o código <b>{{ $supplier->code }}</b>.</li>
                <li>Veja a resposta ao seu pedido.</li>
            </ol>
        </section>

        <footer class="foot">
            Esta ficha comprova a recepção do pedido.<br>
            Não garante a aprovação como fornecedor.
            <div class="sign">Assinatura / Carimbo da empresa</div>
        </footer>

        <div class="stripe"></div>
    </main>

</body>
</html>