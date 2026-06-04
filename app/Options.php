<?php

namespace Vanguard;

use Illuminate\Database\Eloquent\Model;

class Options extends Model
{
    protected $table = 're_features';
    protected $fillable = ['name', 'order','re_feature_option_group_id','is_featured','is_text','parent_id'];
}
