<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CustomNotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'due_date' => $this->due_date,
            'current_date' => $this->current_date,
            'description' => $this->description,
            'ref' => $this->ref,
            'people_id' => $this->people_id,
            'people' => [
                'name' => $this->people->name ?? null
            ]
        ];
    }
}
