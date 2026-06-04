<?php

namespace Vanguard;

use Illuminate\Database\Eloquent\Model;

class Valuation extends Model
{


//  protected $appends = ['full_name',"category_name","status_name","status_classname",'email','phone'];

    public function category(){
        return $this->hasOne('Vanguard\Category',"id","category_id")->select(array('id', 'name'));
    }

    public function status(){
        return $this->hasOne('Vanguard\Status',"id","status_id")->select(array('id', 'name','class_name','status_type'));
    }
    public function contact(){
        return $this->hasOne('Vanguard\Contact',"id","applicant_id");
    }
    public function user(){
        return $this->hasOne('Vanguard\User',"id","assigned_id");
    }



    /**
     * Get the user's full name.
     *
     * @return string
     */

}
