<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class WarehouseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {

        return[
            'id'=>$this->id,
            'logo'=>$this->logo,
            'name'=>$this->name,
            'mobile'=>$this->mobile,
            'city'=>$this->city,
            'is_branch'=>$this->is_branch?true:false,
            'email'=>$this->email,
            'zip'=>$this->zip,
            'footer'=>$this->footer,
            'type'=> $this->is_branch ? "branch" : "warehouse",
        ];
    }
}
