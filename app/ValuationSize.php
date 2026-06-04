<?php

namespace Vanguard;

use Illuminate\Database\Eloquent\Model;

class ValuationSize extends Model
{
    public function room(){
        return $this->hasOne('Vanguard\Options',"id","room_id");
    }
    public function floor(){
        return $this->hasOne('Vanguard\Options',"id","floor_id");
    }
}
