<?php

namespace Vanguard;

use Illuminate\Database\Eloquent\Model;

class OptionGroups extends Model
{
    protected $table = 're_features_option_groups';
    protected $fillable = ['name', 'multiselect_integer','mandatory','active','table_name1','table_name2','type'];

    public function option()
    {
        return $this->hasMany('Vanguard\Options','re_feature_option_group_id');
    }
}
