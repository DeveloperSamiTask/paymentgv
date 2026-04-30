<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartDetail extends Model
{
    protected $table = 'cartdet';

    protected $primaryKey = 'intCartdetId';

    public $timestamps = false;

    protected $guarded = [];
}
