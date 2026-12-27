<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Subcategory;
use App\Models\Supplier;
use Dompdf\Dompdf;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /*
     * Esta página funciona como a consulta principal dos produtos.
     * Primeiro reúne os filtros enviados pelo utilizador, depois constrói
     * a consulta aos produtos e por fim envia o resultado já paginado para a view.
     * Os filtros são preservados na URL para que a pesquisa não seja perdida
     * ao avançar ou voltar entre páginas.
     */
    public function index(Request $request)
    {
        // Cada chave deste array representa um filtro disponível na listagem.
        // Os valores chegam pela query string e são organizados aqui para serem
        // usados tanto na consulta como para preencher novamente os campos da página.
        $filters = [
            'search' => $request->string('search')->trim()->toString(),
            'status' => $request->string('status')->toString(),
            'supplier_id' => $request->input('supplier_id'),
            'categories_id' => $request->input('categories_id'),
        ];

        // Os estados guardam o valor usado no filtro e o texto mostrado ao utilizador.
        $statusOptions = [
            '' => 'Todos',
            'in_stock' => 'Em stock',
            'low_stock' => 'Stock baixo',
            'out_of_stock' => 'Sem stock',
            'expired' => 'Vencido',
        ];

        // A data de hoje e o prazo de sete dias sinalizam produtos próximos do vencimento.
        $today = Carbon::today()->toDateString();
        $expirationLimit = Carbon::today()->addDays(7)->toDateString();

        // Produtos entre uma unidade e cinco unidades são considerados com stock baixo.
        $lowStockThreshold = 5;

        // Carrega categoria, subcategoria e fornecedor junto com os produtos.
        // Isto evita consultas separadas para obter os dados relacionados de cada linha.
        $query = Product::query()
            ->with(['category', 'subcategory', 'supplier'])
            ->latest();

        // A pesquisa pode encontrar um produto pelo nome ou por qualquer código
        // reconhecido pelo sistema. O agrupamento mantém o OR dentro deste filtro
        // e impede que ele altere isoladamente os filtros de fornecedor ou categoria.
        if ($filters['search'] !== '') {
            $search = $filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        // Estes filtros são aplicados separadamente para permitir combinações.
        // Por exemplo, é possível procurar por fornecedor numa categoria específica.
        if (! empty($filters['supplier_id'])) {
            $query->where('supplier_id', $filters['supplier_id']);
        }

        if (! empty($filters['categories_id'])) {
            $query->where('categories_id', $filters['categories_id']);
        }

        // O estado de stock é interpretado em grupos claros:
        // vencido usa a data de validade, sem stock usa quantidade zero ou negativa,
        // stock baixo usa entre uma unidade e o limite definido, e em stock usa acima do limite.
        if ($filters['status'] === 'expired') {
            $query->whereNotNull('expirationDate')
                ->where('expirationDate', '<', $today);
        } elseif ($filters['status'] === 'out_of_stock') {
            $query->where('quantity', '<=', 0);
        } elseif ($filters['status'] === 'low_stock') {
            $query->where('quantity', '>', 0)
                ->where('quantity', '<=', $lowStockThreshold);
        } elseif ($filters['status'] === 'in_stock') {
            $query->where('quantity', '>', $lowStockThreshold);
        }

        // A paginação mostra quinze produtos por página. withQueryString conserva
        // todos os filtros na barra de endereços para não perder a seleção ao navegar.
        $products = $query->paginate(15)->withQueryString();

        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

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

    /*
     * Gera um relatório geral dos produtos em PDF.
     * A view fornece o conteúdo visual e o Dompdf converte esse HTML em A4
     * horizontal. As relações são carregadas antes da renderização para que
     * fornecedor, categoria e subcategoria apareçam em cada linha.
     */
    public function report()
    {
        // Os dados relacionados são carregados para completar o relatório.
        $products = Product::with(['category', 'subcategory', 'supplier'])->orderBy('name')->get();

        $dompdf = new Dompdf;

        // UTF-8 é necessário para preservar nomes, categorias e outros textos
        // acentuados durante a conversão do HTML para PDF.
        $dompdf->loadHtml(view('admin.products.report.index', ['products' => $products])->render(), 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="relatorio-produtos.pdf"',
        ]);
    }

    /*
     * Prepara os selects do formulário de criação.
     * As três consultas são independentes porque o utilizador precisa escolher
     * uma categoria, uma subcategoria e um fornecedor antes de guardar o produto.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $subcategories = Subcategory::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('admin.products.create.index', compact('categories', 'subcategories', 'suppliers'));
    }

    /*
     * Recebe os dados do formulário de criação.
     * Primeiro normaliza os preços, depois valida todas as informações,
     * guarda uma imagem opcional no disco público e cria o produto na base.
     */
    public function store(Request $request): RedirectResponse
    {
        // Dependendo da configuração do formulário ou do idioma do dispositivo,
        // um preço pode chegar com vírgula. A vírgula é trocada por ponto antes
        // da validação porque o Laravel reconhece números decimais com ponto.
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
                // Esta condição evita combinações inválidas entre categorias e
                // subcategorias. Por exemplo, uma subcategoria de cozinha não pode
                // ser associada a uma categoria escolhida como eletrónica.
                Rule::exists('subcategories', 'id')->where(
                    function (Builder $query) use ($request): void {
                        $query->where('category_id', $request->input('categories_id'));
                    }
                ),
            ],
            'purchasePrice' => ['required', 'numeric', 'min:0'],
            'sellingPrice' => ['required', 'numeric', 'min:0'],
            'barcode' => ['nullable', 'string', 'max:80', Rule::unique('products', 'barcode')],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'quantity' => [
                'nullable', 'numeric', 'min:0',
                // Unidades individuais não podem ter casas decimais.
                // As restantes unidades aceitam valores como 0.500 ou 1.25.
                Rule::when(in_array($request->input('unit'), ['un', 'g', 'ml', 'cx', 'pct']), ['integer']),
            ],
            'unit' => ['required', Rule::in(array_keys(Product::UNIDADES))],
            'brand' => ['nullable', 'string', 'max:255'],
            'manufacturingDate' => ['nullable', 'date'],
            'expirationDate' => ['nullable', 'date'],
        ]);

        // O array only serve como proteção contra campos enviados fora do formulário.
        // Mesmo que o pedido contenha campos adicionais, apenas estes são usados
        // na criação do produto e todos precisam estar no $fillable do model.
        $data = $request->only([
            'name',
            'supplier_id',
            'categories_id',
            'subcategory_id',
            'barcode',
            'purchasePrice',
            'sellingPrice',
            'quantity',
            'unit',
            'manufacturingDate',
            'expirationDate',
            'brand',
        ]);

        if ($request->hasFile('image')) {
            // A imagem é guardada dentro de storage/app/public/products.
            // O método store devolve o caminho relativo necessário para construir
            // a URL pública e voltar a localizar o ficheiro posteriormente.
            $imagePath = $request->file('image')->store('products', 'public');

            if (! is_string($imagePath)) {
                throw new \RuntimeException('Não foi possível guardar a imagem do produto.');
            }

            $data['imagePath'] = $imagePath;
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Produto cadastrado com sucesso.');
    }

    /*
     * A resolução do produto acontece automaticamente pelo Laravel antes de
     * entrar neste método. Por isso, a página recebe um model já encontrado
     * e apenas o envia para a view de detalhes.
     */
    public function show(Product $product)
    {
        return view('admin.products.details.index', compact('product'));
    }

    /*
     * O formulário de edição precisa das opções completas de categoria,
     * subcategoria e fornecedor. Os dados actuais do produto são enviados
     * pela binding da rota e usados para preencher os campos existentes.
     */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        $subcategories = Subcategory::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('admin.products.edit.index', compact('product', 'categories', 'subcategories', 'suppliers'));
    }

    /*
     * Actualiza um produto já existente.
     * Os valores são validados novamente porque o utilizador pode enviar
     * dados directamente pelo navegador. A imagem antiga só é substituída
     * depois de validar e guardar com sucesso a nova imagem.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        // A mesma normalização usada no cadastro mantém coerência entre
        // criação e edição, permitindo vírgula como separador decimal.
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
                Rule::exists('subcategories', 'id')->where(
                    function (Builder $query) use ($request): void {
                        $query->where('category_id', $request->input('categories_id'));
                    }
                ),
            ],
            'purchasePrice' => ['required', 'numeric', 'min:0'],
            'sellingPrice' => ['required', 'numeric', 'min:0'],
            'barcode' => ['nullable', 'string', 'max:80', Rule::unique('products', 'barcode')->ignore($product->id)],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'quantity' => [
                'nullable', 'numeric', 'min:0',
                Rule::when(in_array($request->input('unit'), ['un', 'g', 'ml', 'cx', 'pct']), ['integer']),
            ],
            'unit' => ['required', Rule::in(array_keys(Product::UNIDADES))],
            'brand' => ['nullable', 'string', 'max:255'],
            'manufacturingDate' => ['nullable', 'date'],
            'expirationDate' => ['nullable', 'date'],
        ]);

        $data = $request->only([
            'name',
            'brand',
            'supplier_id',
            'categories_id',
            'subcategory_id',
            'barcode',
            'purchasePrice',
            'sellingPrice',
            'quantity',
            'unit',
            'expirationDate',
            'manufacturingDate',
        ]);

        $previousImagePath = $product->imagePath;

        // Quando existe um ficheiro novo, guarda-se primeiro no disco público
        // e usa-se o caminho devolvido para actualizar o campo imagePath.
        // A imagem antiga continua guardada até o produto ser actualizado,
        // permitindo uma recuperação segura caso a gravação falhe antes desta etapa.
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');

            if (! is_string($imagePath)) {
                throw new \RuntimeException('Não foi possível guardar a imagem do produto.');
            }

            $data['imagePath'] = $imagePath;
        }

        $product->update($data);

        // Depois da atualização bem-sucedida, o ficheiro anterior é removido
        // quando já não é usado pelo produto. Se a exclusão falhar, a operação
        // continua registada e o utilizador recebe uma informação clara do problema.
        if ($request->hasFile('image') && $previousImagePath && Storage::disk('public')->exists($previousImagePath)) {
            if (! Storage::disk('public')->delete($previousImagePath)) {
                throw new \RuntimeException('O produto foi atualizado, mas não foi possível remover a imagem anterior.');
            }
        }

        return redirect()->route('products.index')->with('success', 'Produto atualizado com sucesso.');
    }

    /*
     * O soft delete oculta o produto das listagens normais sem apagar
     * imediatamente todos os dados relacionados da base de dados.
     * Isto permite manter históricos de vendas e outros registos associados.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produto removido com sucesso.');
    }

    /*
     * Gera uma ficha vertical para um único produto.
     * As relações são carregadas, o HTML da view é renderizado e o Dompdf
     * coloca o resultado em formato A4. O nome do ficheiro inclui o id
     * para não confundir fichas de produtos diferentes.
     */
    public function downloadPdf(Product $product)
    {
        $product->load(['category', 'subcategory', 'supplier']);

        $dompdf = new Dompdf;
        $dompdf->loadHtml(
            view('admin.products.single-report.index', compact('product'))->render(),
            'UTF-8'
        );
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="ficha-produto-'.$product->id.'.pdf"',
        ]);
    }
}
