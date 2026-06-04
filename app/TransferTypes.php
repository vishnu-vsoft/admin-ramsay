<?php

namespace Vanguard;

use Illuminate\Database\Eloquent\Model;

class TransferTypes extends Model
{
    public function relates(){
        return $this->hasOne('Vanguard\PropertyTransactions',"id","relates_to");
    }
}
