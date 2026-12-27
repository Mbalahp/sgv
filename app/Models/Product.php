<?php

// Model responsável pelos produtos e pelo stock.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * Regista os dados comerciais, a imagem e a quantidade disponível do produto.
 * O soft delete esconde produtos removidos sem quebrar o histórico de vendas.
 */
class Product extends Model
{
    use SoftDeletes;

    // Chave persistida na base => descrição apresentada nos formulários.
    public const UNIDADES = [
        'un' => 'Unidade',
        'kg' => 'Quilograma (kg)',
        'g' => 'Grama (g)',
        'l' => 'Litro (L)',
        'ml' => 'Mililitro (ml)',
        'm' => 'Metro (m)',
        'cx' => 'Caixa',
        'pct' => 'Pacote',
    ];

    // Apenas estes atributos podem ser definidos através de create() e update().
    protected $fillable = [
        'name',
        'supplier_id',
        'categories_id',
        'subcategory_id',
        'sellingPrice',
        'purchasePrice',
        'quantity',
        'expirationDate',
        'brand',
        'unit',
        'code',
        'barcode',
        'imagePath',
        'manufacturingDate',
    ];

    // Quantidades fracionárias são necessárias para unidades como kg, l e m.
    protected $casts = [
        'quantity' => 'float',
    ];

    /** Fornecedor que disponibiliza este produto. */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    /** Categoria principal, guardada em products.categories_id. */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'categories_id');
    }

    /** Subcategoria que refina a classificação da categoria principal. */
    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Subcategory::class);
    }

    /**
     * Regista o código interno antes de inserir um produto.
     * A verificação de duplicados mantém a unicidade mesmo com geração aleatória.
     */
    protected static function boot()
    {
        parent::boot();

        // O código interno identifica o produto nas rotas e no painel.
        // A verificação de existência evita colisões antes de o registo ser criado.
        static::creating(function ($produto) {
            do {
                $code = 'PRD-'.strtoupper(Str::random(6));
            } while (self::where('code', $code)->exists());

            $produto->code = $code;
        });
    }

    /** Usa o código interno como identificador de produto nas rotas. */
    public function getRouteKeyName()
    {
        // As rotas públicas e administrativas identificam produtos pelo código,
        // em vez de expor ou exigir o id numérico da tabela.
        return 'code';
    }
}
