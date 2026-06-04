<?php

namespace Vanguard;

use Illuminate\Database\Eloquent\Model;

class ValuationCustomRoom extends Model
{
    public function roomsize()
    {
        return $this->hasMany(ValuationCustomRoomSize::class, 'custom_room_id','id');
    }
}
