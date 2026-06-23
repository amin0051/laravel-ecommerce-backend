<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class purchase extends Model
{
    
    protected $guarded = [];

    public function details()
    {
        return $this->hasMany(Purchase_detail::class, 'purchase_id');
    }

}
