<?php

namespace Vanguard;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //
    protected $table = 're_categories';
    public function ValuationRequests(){
        $this->hasMany("Vanguard\ValuationRequest");
    }

}
