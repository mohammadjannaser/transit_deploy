<?php

namespace App\Http\Resources;


use App\Services\DateFormatter;
use App\Http\Resources\UnitResource;
use App\Http\Resources\PeopleResource;
use Illuminate\Http\Resources\Json\JsonResource;

class JourneyLogResource extends JsonResource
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
            'date_time'     => $this->date_time,
            'date_time_display' => DateFormatter::format($this->date_time),
            'status'        => $this->status,
            'station'       => $this->station ? $this->station->name : '',
            'description'   => $this->description,
            'created_by'    => $this->user->name ?? null,
        ];
    }
}
