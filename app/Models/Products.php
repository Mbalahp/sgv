<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Products extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'supplier_id',
        'sellingPrice',
        'purchasePrice',
        'quantity',
        'expirationDate',
        'entryDate'
    ];
    public function supplier()
    {
        return $this->belongsTo(Suppliers::class, 'supplier_id');
    }
}
