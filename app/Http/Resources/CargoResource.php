<?php

namespace App\Http\Resources;


use App\Services\DateFormatter;
use App\Http\Resources\UnitResource;
use App\Http\Resources\PeopleResource;
use Illuminate\Http\Resources\Json\JsonResource;

class CargoResource extends JsonResource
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
            'send_date'     => $this->send_date,
            'send_date_display' => DateFormatter::format($this->send_date),
            'supplier'      => $this->supplier != null ? [
                'id'   => $this->supplier->id ?? null,
                'name' => $this->supplier->name ?? null,
            ] : null,
            'cargo'         => $this->cargo != null ? [
                'id'   => $this->cargo->id ?? null,
                'name' => $this->cargo->name ?? null,
            ] : null,
            'builti_number' => $this->builti_number,
            'quantity'      => $this->quantity,
            'unit'          => $this->unit != null ? [
                'id'   => $this->unit->id ?? null,
                'name' => $this->unit->name ?? null,
            ] : null,
            'status'        => $this->status,
            'received_date' => $this->received_date,
            'received_date_display' => DateFormatter::format($this->received_date),
            'description'   => $this->description,
            'created_by'    => $this->user->name ?? null,
        ];
    }
}
