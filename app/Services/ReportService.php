<?php

namespace App\Services;
use Illuminate\Support\Facades\Log;


class ReportService {



    public static function loopOverIt($datas, $quantityFlag=false) {
        $totalOutput = 0;
        $quantity = 0;
    
        foreach ($datas as $data) {
            // $totalOutput += CurrencyService::getCalculatedCurrency($data->output, $data->currency_id);
            $output= CurrencyService::getCalculatedCurrency($data->output, $data->currency_id);
            $totalOutput+= $output;
            if ($quantityFlag) {
                $quantity += $data->quantity;
            }
        }
    
        if ($quantityFlag) {
            return [
                'outputs' => $totalOutput,
                'quantity' => $quantity
            ];
        } else {
            return $totalOutput;
        }
    }


    
    public static function loopOverItProductCost($datas, $quantityFlag=false) {
        $totalOutput = 0;
        $quantity = 0;
        $counter = 0;
        foreach ($datas as $data) {
            $upcomingOutPut  = CurrencyService::getCalculatedCurrency($data->output, $data->currency_id);
            if($counter==0){
                $upcomingOutPut / $data->detail_id * $data->product_warehouse_qte;
            }
            $totalOutput += $upcomingOutPut;
            // $totalOutput += / $data->detail_id * $data->product_warehouse_qte);
            if ($quantityFlag) {
                $quantity += $data->quantity;
            }
        }
    
        if ($quantityFlag) {
            return [
                'outputs' => $totalOutput,
                'quantity' => $quantity
            ];
        } else {
            return $totalOutput;
        }
    }
    



}