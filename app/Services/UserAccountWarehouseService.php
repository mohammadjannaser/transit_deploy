<?php

namespace App\Services;

use App\Models\UserWarehouse;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;

class UserAccountWarehouseService
{
    public static function getMoneyAccounts($user = null)
    {


        if ($user == null || $user->is_all_moneyAccounts) {
            return DB::table('money_accounts')
                ->whereNull('money_accounts.deleted_at')
                ->select(
                    'money_accounts.id',
                    'currencies.code',
                    'currencies.rate',
                    'money_accounts.amount',
                    'money_accounts.currency_id',
                    DB::raw('CONCAT(money_accounts.name, " (", currencies.code, ")") as name'),
                    DB::raw('CONCAT(money_accounts.amount, " (", currencies.code, ")") as amountWithCode') // Added here
                )
                ->leftJoin('currencies', 'money_accounts.currency_id', '=', 'currencies.id')
                ->get();
        } else {
            $moneyAccountIds = DB::table('money_account_user')
                ->where('user_id', auth()->id())
                ->pluck('money_account_id')
                ->toArray();
    
            return DB::table('money_accounts')
                ->whereIn('money_accounts.id', $moneyAccountIds)
                ->whereNull('money_accounts.deleted_at')
                ->select(
                    'money_accounts.id',
                    'currencies.code',
                    'currencies.rate',
                    'money_accounts.amount',
                    'money_accounts.currency_id',
                    'money_accounts.name',
                    DB::raw('CONCAT(money_accounts.name, " (", currencies.code, ")") as name'),
                    DB::raw('CONCAT(money_accounts.amount, " (", currencies.code, ")") as amountWithCode')
                )
                ->leftJoin('currencies', 'money_accounts.currency_id', '=', 'currencies.id')
                ->get();
        }
    }


    public static function getWarehouses($user)
    {
        if ($user->is_all_warehouses) {
            return Warehouse::whereNull('deleted_at')->get(['id', 'name']);
        } else {
            $warehouseIds = UserWarehouse::where('user_id', $user->id)
                ->pluck('warehouse_id')
                ->toArray();

            return Warehouse::whereNull('deleted_at')
                ->whereIn('id', $warehouseIds)
                ->get(['id', 'name']);
        }
    }


}