<?php

namespace App\Http\Resources;

use App\Models\PaymentBillableExpense;
use App\Services\CurrencyService;
use App\Services\DateFormatter;
use Illuminate\Http\Resources\Json\JsonResource;

class BillableExpenseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $formatedDate=DateFormatter::format($this->date);
        $paid_amount = $this->paid_amount;
        $grand_total = $this->grand_total;
        $due = $grand_total - $paid_amount;
        $currency_code = $this->currency->code ?? "";
       
        return [
            'id' => $this->id,
            'date' => $formatedDate,
            'grand_total' => number_format($grand_total,2),
            'paid_amount' => $paid_amount,
            'due' => $due,
            'grand_total_witch_currency' => $grand_total . ' ' . $currency_code,
            'due_with_currency' => $due . ' ' . $currency_code,
            'status' => $this->status,
            'Ref' => $this->Ref,
            'description' => $this->description,
            'custom_bill_number' => $this->custom_bill_number,
            'payment_status' => $this->payment_status,
            'currency_id' => $this->currency_id ?? "",
            'currency_code' => $currency_code,
            'currency_rate' => $this->currency->rate ?? "",
            'expense_supplier_id' => $this->expenseSupplier->id ?? "",
            'expense_supplier_name' => $this->expenseSupplier->name ?? "",
            'expense_people_id' => $this->expensePeople->id ?? "",
            'expense_people_name' => $this->expensePeople->name ?? "",
            'warehouse_id' => $this->warehouse->id ?? "",
            'warehouse_name' => $this->warehouse->name ?? "",
            'expense_category_id' => $this->expenseCategory->id ?? "",
            'expense_category_name' => $this->expenseCategory->name ?? "",
        ];
    }
}
