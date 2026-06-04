<?php

namespace Vanguard;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{

    protected  $table = "crm_contacts";

    protected $appends = ['full_name'];


    public function address(){
        return $this->hasOne('Vanguard\Address',"id","address_id");
    }

    /**
     * Get the user's full name.
     *
     * @return string
     */
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }



}
