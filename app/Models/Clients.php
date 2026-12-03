<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Clients extends Model
{
    use SoftDeletes;

    protected $table = 'clients_tables';

    protected $fillable = [
        'name',
        'phone',
    ];
}
