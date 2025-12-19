<?php

namespace App\Http\Resources;

use App\Services\DateFormatter;
use Illuminate\Http\Resources\Json\JsonResource;

class BillableExpenseShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $paid_amount = $this->paid_amount;
        $grand_total = $this->grand_total;
        $due = $grand_total - $paid_amount;

        if ($due === 0.0 || $due < 0.0) {
            $payment_status = 'paid';
        } else if ($due !== $grand_total) {
            $payment_status = 'partial';
        } else if ($due === $grand_total) {
            $payment_status = 'unpaid';
        }

        $details = $this->details->map(function ($detail) {
            return [
                'detail_id'=>$detail->id,
                'billable_expense_id' => $detail->billable_expense_id,
                'id' => $detail->expense_product_id,
                'name' => $detail->expenseProduct->name,
                'unit' => $detail->unit,
                'quantity' => $detail->quantity,
                'cost' => $detail->cost,
                'subtotal' => $detail->sub_total
            ];
        });
        return [
            'expense'=>[
                'id' => $this->id,
                'date' => $this->date,
                'grand_total' => number_format($grand_total,2),
                'paid_amount' => $paid_amount,
                'due' => $due,
                'Ref' => $this->Ref,
                'description' => $this->description,
                'custom_bill_number' => $this->custom_bill_number,
                'status' => $this->status,
                'payment_status' => $payment_status,
                'currency_id' => $this->currency->id ?? null,
                'currency' => $this->currency->code ?? null,
                'expense_supplier' =>[
                    'id'=>$this->expenseSupplier->id ?? null,
                    'name'=>$this->expenseSupplier->name ?? null,
                    'address'=>$this->expenseSupplier->address ?? null,
                    'phone'=>$this->expenseSupplier->phone ?? null,
                    'email'=>$this->expenseSupplier->email ?? null,
                    
                ], 
                'expense_supplier_id' => $this->expenseSupplier->id ?? null,
                'expense_people_id' => $this->expensePeople->id ?? null,
                'expense_people_name' => $this->expensePeople->name ?? null,
                'warehouse_id' => $this->warehouse->id ?? null,
                'warehouse_name' => $this->warehouse->name ?? null,
                'expense_category_id' => $this->expenseCategory->id ?? null,
                'expense_category_name' => $this->expenseCategory->name ?? null,
            ],
            'details' => $details,

        ];
    }
}
