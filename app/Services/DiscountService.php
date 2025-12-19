<?php

namespace App\Services;


class DiscountService
{
    
    // this function return the fixed percentage if I pass the percentage discount amount
    public function setDiscount($total,$discount, $method)
    {
        if(strtolower($method) == 'percentage'){
            if($discount == 100){
                return $total;
            }
            if($discount == 0){
                return 0;
            }
            return  ($total / (1 - ($discount / 100))) - $total;
        }
        return $discount;
    }

    public function getDiscount($total, $discount, $method)
    {
        $originalTotal = $total + $discount;

        if($originalTotal == 0){
            return 0;
        }

        if (strtolower($method) == 'percentage') {
            return ($discount / $originalTotal) * 100; 
        }
        return $discount;
    }

}