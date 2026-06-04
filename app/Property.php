<?php

namespace Vanguard;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{

    protected $table = 're_properties';
    protected $guarded = [];
    protected $softDelete = true;

    public function currency(){
        return $this->hasOne('Vanguard\Currency',"id","currency_id");
    }
    public function city(){
        return $this->hasOne('Vanguard\City',"id","city_id");
    }
    public function contact(){
        return $this->hasOne('Vanguard\CrmContacts',"id","crm_contact_id");
    }
    public function category(){
        return $this->hasOne('Vanguard\Category',"id","category_id");
    }
    public function address(){
        return $this->hasOne('Vanguard\Address',"id","address_id");
    }
    public function status(){
        return $this->hasOne('Vanguard\Status',"id","status_id");
    }

}
