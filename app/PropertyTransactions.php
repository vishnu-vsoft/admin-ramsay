<?php

namespace Vanguard;

use Illuminate\Database\Eloquent\Model;

class PropertyTransactions extends Model
{
    protected $table    = 're_p_transactions';
    public function related(){
        return $this->hasOne('Vanguard\TransferTypes',"id","type");
    }
}
