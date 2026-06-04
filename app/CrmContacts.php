<?php

namespace Vanguard;
use Nicolaslopezj\Searchable\SearchableTrait;
use Illuminate\Database\Eloquent\Model;

class CrmContacts extends Model
{
    //
    protected $guarded = [];
    protected $searchable = [
        'columns' => [
            'crm_contacts.first_name' => 2,
            'crm_contacts.last_name' => 2,
            'crm_contacts.company_name' => 2,
            'crm_contacts.phone' => 2,
            'crm_contacts.email' => 1
        ]
    ];

    use SearchableTrait;

    protected $appends = ['full_name'];

    public function company(){
        return $this->hasOne('Vanguard\CrmContacts',"id","company_id");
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

    public function address(){
        return $this->hasOne('Vanguard\Address',"id","address_id");
    }
    protected $casts = [
        'created_at' => 'datetime:h:i A m-d-Y',
        'updated_at'=> 'datetime:h:i A m-d-Y',

    ];



}
