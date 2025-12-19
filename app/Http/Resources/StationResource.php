<?php

namespace App\Http\Resources;


use Illuminate\Http\Resources\Json\JsonResource;

class StationResource extends JsonResource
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
            'id'            => $this->id,
            'name'          => $this->name,
            'estimated_days' => $this->estimated_days,
            'transport_mode'  => $this->transport_mode,
            'location'          => $this->location,
            'order'             => $this->order,
            'percentage'        => $this->percentage,
            
        ];
    }
}
