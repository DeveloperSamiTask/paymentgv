<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartDetail extends Model
{
    protected $table = 'cartdet';

    protected $primaryKey = 'intCartdetId';

    public $timestamps = false;

    protected $guarded = [];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Boleto::class, 'intBoletoId', 'intBoletoId');
    }
}
