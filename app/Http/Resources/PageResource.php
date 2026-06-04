<?php

namespace Vanguard\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id'=> $this->id,
            'name'=> $this->name,
            'content'=> $this->content,
            'description'=> $this->decription,
            'image'     =>$this->image,
            'status' => $this->status,
            'is_featured' => $this->is_featured,
            'seo_title' => $this->seo_title,
            'seo_description' => $this->seo_description,
            'slug' => $this->slug,
            'insert_transaction_id'=>$this->insert_transaction_id,
            'update_transaction_id' => $this->update_transaction_id,
            'created_at' => (string) $this->created_at,
        ];
    }
}
