<?php

namespace App\Http\Resources;


use App\Services\DateFormatter;
use App\Http\Resources\UnitResource;
use App\Http\Resources\PeopleResource;
use Illuminate\Http\Resources\Json\JsonResource;

class TransitResource extends JsonResource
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
            'start_date'     => $this->start_date,
            'start_date_display' => DateFormatter::format($this->start_date),
            'arrival_date'     => $this->arrival_date,
            'arrival_date_display' => DateFormatter::format($this->arrival_date),
            'estimated_arrival_date'     => $this->estimated_arrival_date,
            'estimated_arrival_date_display' => DateFormatter::format($this->estimated_arrival_date),
            'exporter'      => $this->exporter,
            'importer'      => $this->importer,
            'serial_number' => $this->serial_number,
            'track_number'  => $this->track_number,
            'invoice_number'    => $this->invoice_number,
            'quantity'      => $this->quantity,
            'status'        => $this->status,
            'description'   => $this->description,
            'created_by'    => $this->user->username ?? null,
        ];
    }
}
