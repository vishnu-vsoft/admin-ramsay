<?php
/**
 * Author:              Soumya
 * Created at:          8/24/2020 06:56 PM
 * Purpose:             Pages Model
 */
namespace Vanguard;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $table = 'pages';
    protected $fillable = ['name', 'status','image','content','is_featured','decription','seo_title','seo_description','slug'];
    //
}
