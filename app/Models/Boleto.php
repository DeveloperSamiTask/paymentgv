<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Boleto extends Model
{
    protected $table = 'boleto';

    protected $primaryKey = 'intBoletoId';

    public $timestamps = false;

    protected $guarded = [];
}
