<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogVisa extends Model
{
    protected $table = 'logvisa';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $guarded = [];
}
