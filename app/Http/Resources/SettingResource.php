<?php

namespace Vanguard\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
       // return parent::toArray($request);
        return [
            'id'=> $this->id,
            'key'=> $this->key,
            'value'=> $this->value,
            'type'=> $this->type,
            'created_at' => (string) $this->created_at,
        ];
    }
}
