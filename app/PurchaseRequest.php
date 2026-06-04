<?php

namespace Vanguard;

use Illuminate\Database\Eloquent\Model;

class PurchaseRequest extends Model
{

    protected $table    = 'purchase_requests';
    protected $guarded = [];
    public function status()
    {
        return $this->hasOne('Vanguard\Status',"id","status_id");
    }
    public function category()
    {
        return $this->hasOne('Vanguard\Category',"id","category_id");
    }
    protected $casts = [
        'created_at' => 'datetime:h:i A m-d-Y',
        'updated_at'=> 'datetime:h:i A m-d-Y',
        'proposed_time'=> 'datetime:h:i A m-d-Y',

    ];
}
