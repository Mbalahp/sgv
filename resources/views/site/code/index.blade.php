<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ficha de registo {{ $supplier->code }}</title>
    <style>
        :root {
            --ink: #000000;
            --muted: #000000;
            --line: #999999;
            --bg: #eeeeee;

            /* Cores do sistema (só nos botões): confirmar os valores */
            --teal: #0b5d63;
            --teal-deep: #083f44;
            --marigold: #f2a900;
            --marigold-dk: #d39200;
            --radius: 8px;
            --f-body: "Segoe UI", Roboto, Arial, sans-serif;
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

        .btn-bz { --bg: var(--teal); --fg: #fff;
            display: inline-flex; align-items: center; justify-content: center; gap: 9px;
            font-family: var(--f-body); font-weight: 600; font-size: .92rem; letter-spacing: .01em;
            padding: 12px 22px; border-radius: var(--radius); border: 1.5px solid var(--bg);
            background: var(--bg); color: var(--fg); cursor: pointer; text-decoration: none; transition: background .16s, border-color .16s, color .16s, transform .1s; }
        .btn-bz:hover { background: var(--teal-deep); border-color: var(--teal-deep); color: #fff; }
        .btn-bz:active { transform: translateY(1px); }
        .btn-bz svg { width: 18px; height: 18px; }
        .btn-gold { --bg: var(--marigold); --fg: #1b1403; }
        .btn-gold:hover { background: var(--marigold-dk); border-color: var(--marigold-dk); color: #1b1403; }
        .btn-ghost { --bg: transparent; --fg: var(--teal); border-color: var(--line); }
        .btn-ghost:hover { background: var(--teal); border-color: var(--teal); color: #fff; }
        .btn-outline { background: transparent; color: var(--teal); }
        .btn-outline:hover { background: var(--teal); color: #fff; }
        .btn-block { width: 100%; }
        .btn-sm { padding: 9px 16px; font-size: .85rem; }

        /* ===== TALÃO ===== */
        .ticket {
            width: 100%;
            max-width: 320px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid var(--line);
            font-size: 12px;
        }

        .head {
            padding: 16px 16px 14px;
            text-align: center;
            border-bottom: 2px solid var(--ink);
        }

        .brand-name {
            font-size: 1.15rem;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .head h1 {
            margin: 4px 0 2px;
            font-size: .8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }

        .head p {
            margin: 0;
            font-size: .7rem;
        }

        .body { padding: 14px 16px 6px; }

        .code-box {
            text-align: center;
            padding: 10px 8px;
            border: 1.5px dashed var(--ink);
            margin-bottom: 12px;
        }

        .code-box small {
            display: block;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-size: .6rem;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .code-box .code {
            font-family: "Courier New", monospace;
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: 2px;
        }

        /* ===== CÓDIGO QR ===== */
        .qr-box { display: flex; justify-content: center; margin-bottom: 4px; }
        .qr-box img, .qr-box canvas { width: 120px; height: 120px; }
        .qr-legend { text-align: center; font-size: .65rem; margin: 0 0 12px; }

        .section-title {
            margin: 0 0 6px;
            font-size: .62rem;
            text-transform: uppercase;
            letter-spacing: 1.3px;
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

        .row span { white-space: nowrap; }

        .row b {
            font-weight: 600;
            text-align: right;
            word-break: break-word;
        }

        .status {
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .how {
            margin: 0 0 12px;
            padding-left: 16px;
            font-size: .72rem;
            line-height: 1.5;
        }

        .foot {
            padding: 10px 16px 14px;
            border-top: 1px dashed var(--line);
            text-align: center;
            font-size: .65rem;
            line-height: 1.5;
        }

        .sign {
            margin: 18px 10px 8px;
            border-top: 1px solid var(--ink);
            padding-top: 4px;
            font-size: .62rem;
        }

        .stripe { border-top: 2px solid var(--ink); }

        /* ===== IMPRESSÃO ===== */
        @page { size: 80mm auto; margin: 0; }

        @media print {
            body { background: #fff; padding: 0; }
            .toolbar { display: none; }
            .ticket {
                max-width: none;
                width: 80mm;
                border: 0;
            }
        }
    </style>
</head>
<body>

    <div class="toolbar">
        <a class="btn-bz btn-ghost btn-sm" href="{{ url('/home') }}">Voltar à loja</a>
        <a class="btn-bz btn-outline btn-sm" href="{{ route('check') }}">Consultar estado</a>
        <button class="btn-bz btn-gold btn-sm" type="button" onclick="window.print()">Imprimir ficha</button>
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

            <div class="qr-box" id="qrcode"></div>
            <p class="qr-legend">Aponte a câmara para consultar o pedido</p>

            <h2 class="section-title">Dados da empresa</h2>
            <div class="rows">
                <div class="row"><span>Empresa</span><b>{{ $supplier->name }}</b></div>
                <div class="row"><span>NIF</span><b>{{ $supplier->nif }}</b></div>
                <div class="row"><span>Telefone</span><b>{{ $supplier->phone }}</b></div>
                <div class="row"><span>Email</span><b>{{ $supplier->email }}</b></div>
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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        new QRCode(document.getElementById('qrcode'), {
            text: @json(route('check', ['code' => $supplier->code])),
            width: 240,
            height: 240,
            correctLevel: QRCode.CorrectLevel.M
        });
    </script>

</body>
</html>