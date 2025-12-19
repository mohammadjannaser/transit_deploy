<?php

namespace App\Http\Resources;

use App\Models\PeopleAccount;
use Illuminate\Http\Resources\Json\JsonResource;

class PeopleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $customerAccounts = PeopleAccount::where('people_id', $this->id)->with('currency')->get();
        $balance = $customerAccounts->map(function ($account) {
            return round($account->amount, 2) . $account->currency->code;
        })->implode('|');
        
        $email=$this->email;

        if($email==null){
            $email="";
        }
        return [
            'id' => $this->id,
            'name' => $this->name,
            'type' => $this->type,
            'group' => [
                'id' => $this->group ? $this->group->id : null,
                'name'  => $this->group ?  $this->group->name : null,
            ],
            'email' => $email,
            'phone' => $this->phone,
            'address' => $this->address,
            'image' => $this->image ? asset('/storage' . $this->image) : null,
            'city' => $this->city,
            'country' => $this->country,
            'company_name' => $this->company_name,
            'kata_number' => $this->kata_number,
            'balance' => $balance,

            'total_payment_sent' => $this->totalPaymentSent(),
            'total_payment_received' => $this->totalPaymentReceived(),
           
            'salary' => $this->salary,
            'personal_document' => $this->personal_document ? asset('/storage' . $this->personal_document) : null,
            'tazkira_document' => $this->tazkira_document ? asset('/storage' . $this->tazkira_document) : null,
            'other_document' => $this->other_document ? asset('/storage' . $this->other_document) : null,
            'currency'=>[
                'id'=>$this->currency->id??null,
                'code'=>$this->currency->code??null,
                'rate'=>$this->currency->rate??null,
            ]
        ];
    }
}
