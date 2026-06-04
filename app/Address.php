<?php

namespace Vanguard;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $table = 'addresses';
	
	   public function property()
    {
        return $this->belongsTo('Vanguard\Property', 'id', 'address_id');
    }
}
