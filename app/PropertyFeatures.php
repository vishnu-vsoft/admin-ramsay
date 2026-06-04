<?php

namespace Vanguard;

use Illuminate\Database\Eloquent\Model;

class PropertyFeatures extends Model
{
    protected $table    = 're_property_features';
    protected $fillable = ['property_id', 'feature_id'];
    public $timestamps  = false;
}
