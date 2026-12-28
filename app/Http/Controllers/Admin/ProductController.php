<?php

// Controller administrativo responsável pelas operações de produtos.

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Subcategory;
use App\Models\Supplier;
use Dompdf\Dompdf;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Lista os produtos (página de listagem), com pesquisa e filtros.
     *
     * Recebe pela URL (query string) os filtros opcionais:
     *  - search        → texto a procurar no nome ou no SKU
     *  - status        → in_stock, low_stock, out_of_stock ou expired
     *  - supplier_id   → filtra por fornecedor
     *  - categories_id → filtra por categoria
     */
    public function index(Request $request)
    {
        // Reúne os filtros num único array, para a view os poder
        // voltar a mostrar preenchidos nos campos do formulário.
        $filters = [
            // string()->trim()->toString() remove espaços no início e no fim.
            'search' => $request->string('search')->trim()->toString(),
            'status' => $request->string('status')->toString(),
            'supplier_id' => $request->input('supplier_id'),
            'categories_id' => $request->input('categories_id'),
        ];

        // Opções do select "Estado". A chave é o valor enviado no filtro
        // e o texto é o que aparece no ecrã.
        $statusOptions = [
            '' => 'Todos',
            'in_stock' => 'Em stock',
            'low_stock' => 'Stock baixo',
            'out_of_stock' => 'Sem stock',
            'expired' => 'Vencido',
        ];

        // Datas de referência (em texto, formato AAAA-MM-DD).
        // $today serve para saber se um produto já venceu.
        // $expirationLimit (hoje + 7 dias) serve à view para destacar
        // produtos que estão perto de vencer.
        $today = Carbon::today()->toDateString();
        $expirationLimit = Carbon::today()->addDays(7)->toDateString();

        // Até esta quantidade (inclusive) o produto é considerado "stock baixo".
        $lowStockThreshold = 5;

        // Consulta base: carrega categoria, subcategoria e fornecedor de uma só vez
        // (with evita uma consulta extra por linha, o problema "N+1")
        // e ordena do mais recente para o mais antigo.
        $query = Product::query()
            ->with(['category', 'subcategory', 'supplier'])
            ->latest();

        // --- Filtro de pesquisa: nome ou SKU contém o texto ---
        if ($filters['search'] !== '') {
            $search = $filters['search'];

            // O where com função agrupa as duas condições entre parênteses:
            // (name LIKE ... OR sku LIKE ...). Sem isto, o OR misturava-se
            // com os restantes filtros e dava resultados errados.
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        // --- Filtro por fornecedor ---
        if (! empty($filters['supplier_id'])) {
            $query->where('supplier_id', $filters['supplier_id']);
        }

        // --- Filtro por categoria ---
        if (! empty($filters['categories_id'])) {
            $query->where('categories_id', $filters['categories_id']);
        }

        // --- Filtro por estado do stock (só um é aplicado de cada vez) ---
        if ($filters['status'] === 'expired') {
            // Vencido: tem data de validade e essa data já passou.
            $query->whereNotNull('expirationDate')
                ->where('expirationDate', '<', $today);
        } elseif ($filters['status'] === 'out_of_stock') {
            // Sem stock: quantidade zero (ou negativa, por segurança).
            $query->where('quantity', '<=', 0);
        } elseif ($filters['status'] === 'low_stock') {
            // Stock baixo: pelo menos 1 e no máximo o limite definido.
            $query->where('quantity', '>', 0)
                ->where('quantity', '<=', $lowStockThreshold);
        } elseif ($filters['status'] === 'in_stock') {
            // Em stock: acima do limite de stock baixo.
            $query->where('quantity', '>', $lowStockThreshold);
        }

        // Pagina 15 produtos por página. withQueryString() mantém os filtros
        // nos links da paginação (senão, ao mudar de página, perdia-se a pesquisa).
        $products = $query->paginate(15)->withQueryString();

        // Listas para preencher os selects de filtro da view.
        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        // compact() cria um array com as variáveis indicadas, com o mesmo nome,
        // e envia-as para a view.
        return view('admin.products.list.index', compact(
            'products',
            'categories',
            'suppliers',
            'filters',
            'statusOptions',
            'today',
            'expirationLimit',
            'lowStockThreshold'
        ));
    }

    /**
     * Gera o relatório de todos os produtos em PDF (A4 horizontal).
     *
     * Usa a biblioteca Dompdf: renderiza uma view Blade para HTML,
     * converte o HTML em PDF e devolve-o como descarga.
     */
    public function report()
    {
        // Todos os produtos por ordem alfabética, já com as relações carregadas
        // para o relatório poder mostrar categoria, subcategoria e fornecedor.
        $products = Product::with(['category', 'subcategory', 'supplier'])->orderBy('name')->get();

        $dompdf = new Dompdf;

        // render() transforma a view em texto HTML; o 'UTF-8' garante
        // que os acentos aparecem bem no PDF.
        $dompdf->loadHtml(view('admin.products.report.index', ['products' => $products])->render(), 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        // Devolve o PDF. "attachment" faz o browser descarregar o ficheiro
        // em vez de o abrir no separador.
        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="relatorio-produtos.pdf"',
        ]);
    }

    /**
     * Mostra o formulário de novo produto.
     *
     * Envia as listas de categorias, subcategorias e fornecedores
     * para os selects do formulário.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $subcategories = Subcategory::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('admin.products.create.index', compact('categories', 'subcategories', 'suppliers'));
    }

    /**
     * Valida e grava um novo produto.
     */
    public function store(Request $request)
    {
        // Os preços podem chegar com vírgula decimal (ex.: "12,50").
        // A validação "numeric" só aceita ponto, por isso troca-se a vírgula
        // por ponto antes de validar. O has() garante que só se faz
        // se o campo veio no pedido.
        if ($request->has('purchasePrice')) {
            $request->merge(['purchasePrice' => str_replace(',', '.', (string) $request->input('purchasePrice'))]);
        }

        if ($request->has('sellingPrice')) {
            $request->merge(['sellingPrice' => str_replace(',', '.', (string) $request->input('sellingPrice'))]);
        }

        // Regras de validação. Se alguma falhar, o Laravel volta ao formulário
        // com as mensagens de erro e os valores antigos (old()).
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            // exists:tabela,coluna → o valor tem de existir na base de dados.
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'categories_id' => ['required', 'integer', 'exists:categories,id'],
            'subcategory_id' => [
                'required',
                'integer',
                // A subcategoria tem de existir E pertencer à categoria escolhida.
                // Isto impede combinações inválidas (ex.: categoria "Áudio"
                // com subcategoria de "Cozinha").
                Rule::exists('subcategories', 'id')->where(
                    function (Builder $query) use ($request): void {
                        $query->where('category_id', $request->input('categories_id'));
                    }
                ),
            ],
            'purchasePrice' => ['required', 'numeric', 'min:0'],
            'sellingPrice' => ['required', 'numeric', 'min:0'],
            // Campos opcionais: "nullable" permite deixá-los vazios.
<<<<<<< HEAD
            'quantity' => [
                'nullable', 'numeric', 'min:0',
                // Estas unidades só aceitam números inteiros.
                Rule::when(in_array($request->input('unit'), ['un', 'g', 'ml', 'cx', 'pct']), ['integer']),
            ],
            // A unidade tem de ser uma das definidas no model Product.
            'unit' => ['required', Rule::in(array_keys(Product::UNIDADES))],
=======
            'quantity' => ['nullable', 'integer', 'min:0'],
>>>>>>> bc08076e80303926f3b5d48031eee33265efefee
            'brand' => ['nullable', 'string', 'max:255'],
            'manufacturingDate' => ['nullable', 'date'],
            'expirationDate' => ['nullable', 'date'],
        ]);

        // only() grava apenas os campos listados, ignorando qualquer outro
        // que alguém tente enviar (protecção contra "mass assignment").
        // Estes campos também têm de estar no $fillable do model Product.
        Product::create($request->only([
            'name',
            'supplier_id',
            'categories_id',
            'subcategory_id',
            'purchasePrice',
            'sellingPrice',
            'quantity',
            'unit',
            'manufacturingDate',
            'expirationDate',
            'brand',
        ]));

        return redirect()->route('products.index')->with('success', 'Produto cadastrado com sucesso.');
    }

    /**
     * Mostra os detalhes de um produto.
     *
     * O Product $product vem do "route model binding": o Laravel procura
     * o produto pelo id que está na URL e devolve 404 se não existir.
     */
    public function show(Product $product)
    {
        return view('admin.products.details.index', compact('product'));
    }

    /**
     * Mostra o formulário de edição, com os dados do produto já preenchidos.
     */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        $subcategories = Subcategory::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('admin.products.edit.index', compact('product', 'categories', 'subcategories', 'suppliers'));
    }

    /**
     * Actualiza um produto existente.
     *
     * A validação é igual à do store(), por isso as regras estão repetidas.
     */
    public function update(Request $request, Product $product)
    {
        // Mesma troca de vírgula por ponto nos preços (ver store()).
        if ($request->has('purchasePrice')) {
            $request->merge(['purchasePrice' => str_replace(',', '.', (string) $request->input('purchasePrice'))]);
        }

        if ($request->has('sellingPrice')) {
            $request->merge(['sellingPrice' => str_replace(',', '.', (string) $request->input('sellingPrice'))]);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'categories_id' => ['required', 'integer', 'exists:categories,id'],
            'subcategory_id' => [
                'required',
                'integer',
                // A subcategoria tem de pertencer à categoria escolhida.
                Rule::exists('subcategories', 'id')->where(
                    function (Builder $query) use ($request): void {
                        $query->where('category_id', $request->input('categories_id'));
                    }
                ),
            ],
            'purchasePrice' => ['required', 'numeric', 'min:0'],
            'sellingPrice' => ['required', 'numeric', 'min:0'],
            'quantity' => [
                'nullable', 'numeric', 'min:0',
                // Estas unidades só aceitam números inteiros.
                Rule::when(in_array($request->input('unit'), ['un', 'g', 'ml', 'cx', 'pct']), ['integer']),
            ],
            'unit' => ['required', Rule::in(array_keys(Product::UNIDADES))],
            'brand' => ['nullable', 'string', 'max:255'],
            'manufacturingDate' => ['nullable', 'date'],
            'expirationDate' => ['nullable', 'date'],
        ]);

        // Só os campos permitidos; o resto é ignorado.
        $data = $request->only([
            'name',
            'brand',
            'supplier_id',
            'categories_id',
            'subcategory_id',
            'purchasePrice',
            'sellingPrice',
            'quantity',
            'unit',
            'expirationDate',
            'manufacturingDate',
        ]);

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Produto atualizado com sucesso.');
    }

    /**
     * Remove um produto.
     *
     * Se o model usar SoftDeletes, o produto não é apagado de verdade:
     * fica marcado com "deleted_at" e deixa de aparecer nas listagens.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produto removido com sucesso.');
    }

    /**
     * Gera a ficha de um único produto em PDF (A4 vertical).
     *
     * É o botão "Gerar relatorio" da página de detalhes.
     */
    public function downloadPdf(Product $product)
    {
        // load() carrega as relações deste produto, para a ficha
        // poder mostrar categoria, subcategoria e fornecedor.
        $product->load(['category', 'subcategory', 'supplier']);

        $dompdf = new Dompdf;
        $dompdf->loadHtml(
            view('admin.products.single-report.index', compact('product'))->render(),
            'UTF-8'
        );
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // O nome do ficheiro inclui o id do produto (ex.: ficha-produto-12.pdf).
        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="ficha-produto-'.$product->id.'.pdf"',
        ]);
    }
}