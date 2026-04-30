<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $table = 'order';

    protected $primaryKey = 'intCartId';

    public $timestamps = false;

    protected $guarded = [];

    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class, 'intCartId', 'intCartId');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'intClienteId', 'cClieCode');
    }
}
