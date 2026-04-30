<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderDetail extends Model
{
    protected $table = 'orderdet';

    protected $primaryKey = 'intCartdetId';

    public $timestamps = false;

    protected $guarded = [];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Boleto::class, 'intBoletoId', 'intBoletoId');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'intCartId', 'intCartId');
    }
}
