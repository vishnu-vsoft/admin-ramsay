<?php

namespace Vanguard;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ValuationRequest extends Model
{
    //

    public function category(){
            return $this->hasOne('Vanguard\Category',"id","category_id");
    }

    public function status(){
        return $this->hasOne('Vanguard\Status',"id","status_id");
    }

    public function address(){
        return $this->hasOne('Vanguard\Address',"id","address_id");
    }
    protected $casts = [
        'created_at' => 'datetime:h:i A m-d-Y',
        'updated_at'=> 'datetime:h:i A m-d-Y',

    ];
    /**
     * Get the user's full name.
     *
     * @return string
     */






}
