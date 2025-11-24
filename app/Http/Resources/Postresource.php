<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class Postresource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'        => $this->id,
            'title'     => $this->title,
            'content'   => $this->content,
            'created_at'=> $this->created_at->format('Y-m-d H:i'),
            'updated_at'=> $this->updated_at->diffForHumans(),
        ];
    }
}
