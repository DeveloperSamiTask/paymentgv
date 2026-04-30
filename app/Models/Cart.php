<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    protected $table = 'cart';

    protected $primaryKey = 'intCartId';

    public $timestamps = false;

    protected $guarded = [];

    public function details(): HasMany
    {
        return $this->hasMany(CartDetail::class, 'intCartId', 'intCartId');
    }
}
