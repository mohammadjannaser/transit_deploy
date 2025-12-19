<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use App\Models\CustomBillSetting;
use App\Models\MoneyAccount;
use App\Models\MoneyAccountStatement;
use App\Models\PaymentRent;
use App\Models\People;
use App\Models\PeopleAccount;
use App\Models\PeopleStatement;
use App\Models\PosSetting;
use App\Models\Product;
use App\Models\product_warehouse;
use App\Models\ProductVariant;
use App\Models\Rent;
use App\Models\RentDetail;
use App\Models\Setting;
use App\Models\SystemBill;
use App\Models\Unit;
use App\Models\UserWarehouse;
use App\Models\Warehouse;
use App\Models\WarehouseStatement;
use App\Services\CurrencyService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\utils\helpers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Morilog\Jalali\Jalalian;


class RentController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $order = $request->SortField;
        $dir = $request->SortType;
        $helpers = new helpers();
        $param = [
            0 => 'like',
            1 => 'like',
            2 => '=',
            3 => '=',
        ];
        $columns = [
            0 => 'Ref',
            1 => 'status',
            2 => 'people_id',
            3 => 'date',
        ];
        $rents = Rent::with(['currency', 'warehouse:id,name', 'people:id,name', 'moneyAccount.currency'])
            ->whereNull('deleted_at');

        $Filtred = $helpers->filter($rents, $columns, $param, $request)
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where('Ref', 'LIKE', "%{$request->search}%")
                        ->orWhere('status', 'LIKE', "%{$request->search}%")
                        ->orWhere('date', 'LIKE', "%{$request->search}%")
                        ->orWhereHas('people', function ($query) use ($request) {
                            $query->where('id', $request->people_id)
                                ->orWhere('name', 'LIKE', "%{$request->search}%");
                        });
                });
            });

        $totalRows = $Filtred->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $rents = $Filtred->offset($offSet)
            ->limit($perPage)
            ->orderBy($order, $dir)
            ->get();
        $data = [];
        $currencies = Currency::whereNull('deleted_at')->get();
        foreach ($rents as $rent) {

            $rent_currency = $rent->currency_id;
            $filteredCurrency = array_filter($currencies->toArray(), function ($currency) use ($rent_currency) {

                return $currency['id'] == $rent_currency;
            });
            $rentCurrencyIndex = key($filteredCurrency);

            $pre_paid_currency = $rent->moneyAccount->currency->id;
            $filteredCurrencyPrePaid = array_filter($currencies->toArray(), function ($currency) use ($pre_paid_currency) {

                return $currency['id'] == $pre_paid_currency;
            });
            $prePaidCurrencyIndex = key($filteredCurrencyPrePaid);


            $item = [
                'id' => $rent->id,
                'date' => $rent->date,
                'to_date' => $rent->to_date,
                'Ref' => $rent->Ref,
                'warehouse_name' => $rent->warehouse->name,
                'client' => $rent->people->name,
                'charges' => $rent->charges . ' ' . $rent->moneyAccount->currency->code,
                'status' => $rent->status,
                'custom_bill_number' => $rent->custom_bill_number,
                'grand_total' => number_format($rent->grand_total, 2, '.', '') . ' ' . CurrencyService::getStoredCurrency($rent->currency_id),
                'paid_amount' => number_format($rent->paid_amount, 2, '.', '') . ' ' . CurrencyService::getStoredCurrency($rent->currency_id),
                'only_grand_total' => number_format($rent->grand_total, 2, '.', ''),
                'only_paid_amount' => number_format($rent->paid_amount, 2, '.', ''),
                'only_due' => number_format($rent->grand_total - $rent->paid_amount, 2, '.', ''),
                'due' => number_format($rent->grand_total - $rent->paid_amount, 2, '.', '') . ' ' . CurrencyService::getStoredCurrency($rent->currency_id),
                'currency' => CurrencyService::getStoredCurrency($rent->currency_id),
                'currency_id' => $rent->currency_id,
                'pre_paid' => $rent->pre_paid . ' ' . $rent->moneyAccount->currency->code,
                'prePaid' => $rent->pre_paid,
                'pre_paid_currency_id' => $rent->moneyAccount->currency->id,
                'currencyIndex' => $rentCurrencyIndex,
                'pre_paid_currency_index' => $prePaidCurrencyIndex,
            ];
            $data[] = $item;
        }
        $clients = People::where('deleted_at', '=', null)->get(['id', 'name']);


        $user_auth = auth()->user();

        if ($user_auth->is_all_moneyAccounts) {
            $moneyAccounts = DB::table('money_accounts')
                ->where('money_accounts.amount', '>', 0)
                ->whereNull('money_accounts.deleted_at')
                ->select('money_accounts.id', 'currencies.code', 'currencies.rate', 'money_accounts.amount', 'money_accounts.currency_id', DB::raw('CONCAT(money_accounts.name," (", currencies.code, ")") as name'))
                ->leftJoin('currencies', 'money_accounts.currency_id', '=', 'currencies.id')
                ->get();
        } else {
            $moneyAccount_id = DB::table('money_account_user')->where('user_id', $user_auth->id)->pluck('money_account_id')->toArray();
            $moneyAccounts = DB::table('money_accounts')
                ->where('money_accounts.amount', '>', 0)
                ->whereIn('money_accounts.id', $moneyAccount_id)
                ->whereNull('money_accounts.deleted_at')
                ->select('money_accounts.id', 'currencies.code', 'currencies.rate', 'money_accounts.amount', 'money_accounts.currency_id', DB::raw('CONCAT(money_accounts.name," (", currencies.code, ")") as name'))
                ->leftJoin('currencies', 'money_accounts.currency_id', '=', 'currencies.id')
                ->get();
        }
        $warehouses = Warehouse::whereNull('deleted_at')->get();
        return response()->json([
            'totalRows' => $totalRows,
            'rents' => $data,
            'warehouses' => $warehouses,
            'currencies' => $currencies,
            'moneyAccounts' => $moneyAccounts,
            'clients' => $clients,
        ]);
    }
    public function store(Request $request)
    {
        $currency = Currency::where('id', $request->currency_id)->first();
        $rent = new Rent();
        $rent->date = $request->date;
        $rent->hijri_date = Jalalian::fromDateTime($request->date)->format('Y/m/d');

        $rent->to_date = $request->to_date;
        $rent->to_hijri_date = Jalalian::fromDateTime($request->to_date)->format('Y/m/d');
        $rent->grand_total = $request->grand_total;
        $rent->warehouse_id = $request->warehouse_id;
        $rent->currency_id = $request->currency_id;
        $rent->rate = $currency->rate;
        $rent->money_account_id = $request->money_account_id;
        $rent->custom_bill_number = $request->custom_bill_number ?? null;
        $rent->people_id = $request->people_id;
        $rent->pre_paid = $request->pre_paid;
        $rent->status = $request->status;
        $rent->description = $request->description;
        $rent->user_id = Auth::user()->id;
        $rent->save();

        $peopleAccount = $request->people_account;

        if (isset($peopleAccount)) {
            $peopleAccount = PeopleAccount::find($peopleAccount['id']);
            $statementCurrency = Currency::where('id', $request->people_account['currency_id'])->first();
        }

        if ($request->payment['status'] != 'pending') {
            $statements = [
                [
                    'user_id' => Auth::id(),
                    'currency_id' => $request->currency_id,
                    'people_account_id' => $peopleAccount['id'],
                    'people_id' => $request->people_id,
                    'type' => 'rent',
                    'date' => $request->date,
                    'hijri_date' => $rent->hijri_date,
                    'amount' => $request->grand_total,
                    'ref' => $rent->Ref,
                    // 'description' => $request->description,
                    'debit_or_credit' => 'debit',
                    'rate' => $rent->rate,
                ],
                [
                    'user_id' => Auth::id(),
                    'currency_id' => $statementCurrency->id,
                    'people_account_id' => $peopleAccount['id'],
                    'people_id' => $request->people_id,
                    'type' => 'rent_pre_paid',
                    'date' => $request->date,
                    'hijri_date' => $rent->hijri_date,
                    'amount' => $request->statement_amount,
                    'ref' => $rent->Ref,
                    // 'description' => $request->notes,
                    'debit_or_credit' => 'credit',
                    'rate' => $statementCurrency->rate
                ]
            ];


            foreach ($statements as $statement) {
                $newStatement = PeopleStatement::create($statement);
                //!manage customer account
                if ($newStatement->debit_or_credit == 'credit') {
                    $peopleAccount->increment('amount', $newStatement->amount);
                } else {
                    $peopleAccount->decrement('amount', $newStatement->amount);
                }
            }
            //!manage moneyaccount


        } else {
            $customer = People::where('id', $request->people_id)->value('name');
            $currency = Currency::where('id', $request->currency_id)->value('code');

            $newPeopleAccount = PeopleAccount::firstOrCreate(
                [
                    'people_id' => $request->people_id,
                    'currency_id' => $request->currency_id
                ],
                [
                    'name' => $customer . '_' . $currency,
                    'amount' => 0,
                ]
            );
            PeopleStatement::create([
                'user_id' => Auth::id(),
                'currency_id' => $request->currency_id,
                'people_account_id' => $newPeopleAccount->id,
                'people_id' => $request->people_id,
                'type' => 'sale',
                'date' => $request->date,
                'hijri_date' => $rent->hijri_date,
                'amount' => $request->grand_total,
                'ref' => $rent->Ref,
                // 'description' => $request->notes,
                'debit_or_credit' => 'debit',
                'rate' => $rent->rate,
            ]);
            $newPeopleAccount->increment('amount', $request->GrandTotal);
        }
        MoneyAccountStatement::create([
            'currency_id' => $request->account['currency_id'],
            'money_account_id' => $request->account['id'],
            'type' => 'sale_payment',
            'date' => $request->date,
            'hijri_date' => $rent->hijri_date,
            'amount' => $request->pre_paid,
            'ref' => $rent->Ref,
            // 'description' => $request->notes,
            'debit_or_credit' => 'credit',
            'rate' => $request->account['rate'],
        ]);
        MoneyAccount::where('id', $request->account['id'])->increment('amount', $request->pre_paid);


        $data = $request['details'];
        foreach ($data as $key => $value) {

            WarehouseStatement::create([
                'user_id' => Auth::id(),
                'record_id' => $rent->id,
                'product_id' => $value['product_id'],
                'warehouse_id' => $rent->warehouse_id,
                'unit_id' => $value['rent_unit_id'],
                'currency_id' => $value['currency_id'],
                'type' => 'rent',
                'quantity' => $value['quantity'],
                'value' => $value['Net_price'],
                'add_or_sub' => 'sub',
                'date' => $rent->date,
                'hijri_date' => $rent->hijri_date,
                'ref' => $rent->Ref,
            ]);


            $unit = Unit::where('id', $value['rent_unit_id'])->first();
            $orderDetails = [
                'rent_id' => $rent->id,
                'quantity' => $value['quantity'],
                'cost' => $value['Net_price'],
                'rent_unit_id' => $value['rent_unit_id'],
                'rent_amount' => $value['rent_amount'],
                'batch_no' => $value['batch_no'] ?? null,
                'product_id' => $value['product_id'],
                'product_variant_id' => $value['product_variant_id'] ?? null,
                'sub_total' => $value['subtotal'],
                'imei_number' => $value['imei_number'] ?? null,
                'created_at' => Carbon::now(),
                'currency_id' => $value['price_currency_id'],
            ];
            RentDetail::insert($orderDetails);
            if ($value['product_variant_id'] !== null) {
                $product_warehouse = product_warehouse::where('deleted_at', '=', null)
                    ->where('warehouse_id', $rent->warehouse_id)
                    ->where('product_id', $value['product_id'])
                    ->where('product_variant_id', $value['product_variant_id'])
                    ->first();
                if ($unit && $product_warehouse) {
                    if ($unit->operator == '/') {
                        $product_warehouse->qte -= $value['quantity'] / $unit->operator_value;
                    } else {
                        $product_warehouse->qte -= $value['quantity'] * $unit->operator_value;
                    }
                    $product_warehouse->save();
                }
            } else {
                $product_warehouse = product_warehouse::where('deleted_at', '=', null)
                    ->where('warehouse_id', $rent->warehouse_id)
                    ->where('product_id', $value['product_id'])
                    ->first();


                if ($unit && $product_warehouse) {
                    if ($unit->operator == '/') {
                        $product_warehouse->qte -= $value['quantity'] / $unit->operator_value;
                    } else {
                        $product_warehouse->qte -= $value['quantity'] * $unit->operator_value;
                    }
                    $product_warehouse->save();
                }
            }
        }
        return response()->json(['success' => true, 'message' => 'Rent Created !!', 'id' => $rent->id]);
    }
    public function update(Request $request, $id)
    {

        \DB::transaction(function () use ($request, $id) {

            $currentRent = Rent::findOrFail($id);

            $moneyAccount = MoneyAccount::where('id', $currentRent->money_account_id)->first();
            $moneyAccount->decrement('amount', $currentRent->pre_paid);

            $oldRentDetails = RentDetail::where('rent_id', $id)->get();
            $newRentDetails = $request['details'];
            $length = sizeof($newRentDetails);
            WarehouseStatement::where('record_id', $id)->where('type', 'rent')->forceDelete();

            $new_products_id = [];
            foreach ($newRentDetails as $new_detail) {
                $new_products_id[] = $new_detail['id'];
            }
            $old_products_id = [];
            foreach ($oldRentDetails as $key => $value) {
                $old_products_id[] = $value->id;

                if ($value['rent_unit_id'] !== null) {
                    $unit = Unit::where('id', $value['rent_unit_id'])->first();
                } else {
                    $product_unit_rent_id = Product::with('unitSale')
                        ->where('id', $value['product_id'])
                        ->first();
                    $unit = Unit::where('id', $product_unit_rent_id['unitSale']->id)->first();
                }

                if ($value['rent_unit_id'] !== null) {
                    if ($value['product_variant_id'] !== null) {
                        $product_warehouse = product_warehouse::where('deleted_at', '=', null)
                            ->where('warehouse_id', $currentRent->warehouse_id)
                            ->where('product_id', $value['product_id'])
                            ->where('product_variant_id', $value['product_variant_id'])
                            ->first();

                        if ($unit && $product_warehouse) {
                            if ($unit->operator == '/') {
                                $product_warehouse->qte += $value['quantity'] / $unit->operator_value;
                            } else {
                                $product_warehouse->qte += $value['quantity'] * $unit->operator_value;
                            }
                            $product_warehouse->save();
                        }
                    } else {
                        $product_warehouse = product_warehouse::where('deleted_at', '=', null)
                            ->where('warehouse_id', $currentRent->warehouse_id)
                            ->where('product_id', $value['product_id'])
                            ->first();

                        if ($unit && $product_warehouse) {
                            if ($unit->operator == '/') {
                                $product_warehouse->qte += $value['quantity'] / $unit->operator_value;
                            } else {
                                $product_warehouse->qte += $value['quantity'] * $unit->operator_value;
                            }
                            $product_warehouse->save();
                        }
                    }

                    if (!in_array($old_products_id[$key], $new_products_id)) {
                        $rentDetails = RentDetail::findOrFail($value->id);
                        $rentDetails->delete();
                    }
                }
            }

            foreach ($newRentDetails as $key => $prod_detail) {
                WarehouseStatement::create([
                    'user_id' => Auth::id(),
                    'record_id' => $id,
                    'product_id' => $prod_detail['product_id'],
                    'warehouse_id' => $request->warehouse_id,
                    'unit_id' => $prod_detail['rent_unit_id'],
                    'currency_id' => $prod_detail['currency_id'],
                    'type' => 'rent',
                    'quantity' => $prod_detail['quantity'],
                    'value' => $prod_detail['Net_price'],
                    'add_or_sub' => 'sub',
                    'date' => $request->date,
                    'hijri_date' => Jalalian::fromDateTime($request->date)->format('Y/m/d'),
                    'ref' => $currentRent->Ref,
                ]);
                $unit_prod = Unit::where('id', $prod_detail['rent_unit_id'])->first();

                if ($prod_detail['product_variant_id'] !== null) {
                    $product_warehouse = product_warehouse::where('deleted_at', '=', null)
                        ->where('warehouse_id', $request->warehouse_id)
                        ->where('product_id', $prod_detail['product_id'])
                        ->where('product_variant_id', $prod_detail['product_variant_id'])
                        ->first();

                    if ($unit_prod && $product_warehouse) {
                        if ($unit_prod->operator == '/') {
                            $product_warehouse->qte -= $prod_detail['quantity'] / $unit_prod->operator_value;
                        } else {
                            $product_warehouse->qte -= $prod_detail['quantity'] * $unit_prod->operator_value;
                        }

                        $product_warehouse->save();
                    }
                } else {
                    $product_warehouse = product_warehouse::where('deleted_at', '=', null)
                        ->where('warehouse_id', $request->warehouse_id)
                        ->where('product_id', $prod_detail['product_id'])
                        ->first();

                    if ($unit_prod && $product_warehouse) {
                        if ($unit_prod->operator == '/') {
                            $product_warehouse->qte -= $prod_detail['quantity'] / $unit_prod->operator_value;
                        } else {
                            $product_warehouse->qte -= $prod_detail['quantity'] * $unit_prod->operator_value;
                        }
                        $product_warehouse->save();
                    }
                }
                $orderDetails = [
                    'rent_id' => $id,
                    'quantity' => $prod_detail['quantity'],
                    'cost' => $prod_detail['Net_price'],
                    'rent_unit_id' => $prod_detail['rent_unit_id'],
                    'rent_amount' => $prod_detail['rent_amount'],
                    'batch_no' => $prod_detail['batch_no'] ?? null,
                    'product_id' => $prod_detail['product_id'],
                    'product_variant_id' => $prod_detail['product_variant_id'] ?? null,
                    'sub_total' => $prod_detail['subtotal'],
                    'imei_number' => $prod_detail['imei_number'],
                    'created_at' => Carbon::now(),
                    'currency_id' => $prod_detail['price_currency_id'],
                ];

                if (!in_array($prod_detail['id'], $old_products_id)) {
                    RentDetail::Create($orderDetails);
                } else {
                    RentDetail::where('id', $prod_detail['id'])->update($orderDetails);
                }

            }
            $currency = Currency::where('id', $request->currency_id)->first();

            $currentRent->update([
                'date' => $request['date'],
                'hijri_date' => Jalalian::fromDateTime($request->date)->format('Y/m/d'),
                'to_date' => $request['to_date'],
                'warehouse_id' => $request['warehouse_id'],
                'description' => $request['description'],
                'grand_total' => $request['grand_total'],
                'status' => $request['status'],
                'custom_bill_number' => $request['custom_bill_number'],
                'currency_id' => $request->currency_id,
                'rate' => $currency->rate,
                'money_account_id' => $request['money_account_id'],
                'people_id' => $request['people_id'],
                'pre_paid' => $request['pre_paid'],
            ]);
            $moneyAccount = MoneyAccount::where('id', $request['money_account_id'])->first();
            $moneyAccount->increment('amount', $request['pre_paid']);

        }, 10);

        return response()->json(['success' => true, 'message' => 'Purchase Updated !!']);
    }

    public function show(Request $request, $id)
    {


        $rent_data = Rent::with('details.product.unitSale', 'client:id,name', 'moneyAccount.currency', 'warehouse')
            ->where('deleted_at', '=', null)
            ->findOrFail($id);
        $details = array();

        if ($rent_data->warehouse_id) {
            if (Warehouse::where('id', $rent_data->warehouse_id)->where('deleted_at', '=', null)->first()) {
                $rent['warehouse_id'] = $rent_data->warehouse_id;
            } else {
                $rent['warehouse_id'] = '';
            }
        } else {
            $rent['warehouse_id'] = '';
        }
        $client = People::where('id', $rent_data->people_id)->first();
        $rent['date'] = $rent_data->date;
        $rent['warehouse'] = $rent_data->warehouse->name;
        $rent['to_date'] = $rent_data->to_date;
        $rent['customeBillNumber'] = $rent_data->custom_bill_number;
        $rent['charges'] = $rent_data->charges;
        $rent['status'] = $rent_data->status;
        $rent['currency'] = CurrencyService::getStoredCurrency($rent_data->currency_id);
        $rent['currency_id'] = $rent_data->currency_id;
        $rent['money_account_id'] = $rent_data->money_account_id;
        $rent['people_id'] = $rent_data->people_id;
        $rent['client'] = $client;
        $rent['description'] = $rent_data->description;
        $rent['Ref'] = $rent_data->Ref;
        $rent['grand_total'] = $rent_data->grand_total;
        $rent['pre_paid_with_currency'] = $rent_data->pre_paid . ' ' . $rent_data->moneyAccount->currency->code;
        $rent['pre_paid'] = $rent_data->pre_paid;

        $currencies = Currency::all();
        $rent_currency = $rent_data->currency_id;
        $onlyfilteredCurrency = array_filter($currencies->toArray(), function ($currency) use ($rent_currency) {
            return $currency['id'] == $rent_currency;
        });

        $rent['totalCurrencyId'] = key($onlyfilteredCurrency);
        $detail_id = 0;

        foreach ($rent_data['details'] as $detail) {
            //check if detail has sale_unit_id Or Null
            if ($detail->rent_unit_id !== null) {
                $unit = Unit::where('id', $detail->rent_unit_id)->first();
                $data['no_unit'] = 1;
            } else {
                $product_unit_sale_id = Product::with('unitSale')
                    ->where('id', $detail->product_id)
                    ->first();
                $unit = Unit::where('id', $product_unit_sale_id['unitSale']->id)->first();
                $data['no_unit'] = 0;
            }

            $data['currency_id'] = $detail->currency_id;
            if ($detail->product_variant_id) {
                $item_product = product_warehouse::where('product_id', $detail->product_id)
                    ->where('deleted_at', '=', null)
                    ->where('product_variant_id', $detail->product_variant_id)
                    ->where('warehouse_id', $rent_data->warehouse_id)
                    ->first();

                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();

                $item_product ? $data['del'] = 0 : $data['del'] = 1;
                $data['product_variant_id'] = $detail->product_variant_id;
                $data['code'] = $productsVariants->name . '-' . $detail['product']['code'];

                if ($unit && $unit->operator == '/') {
                    $data['stock'] = $item_product ? $item_product->qte * $unit->operator_value : 0;
                    $data['fix_stock'] = $item_product ? $item_product->qte * $unit->operator_value : 0;
                } else if ($unit && $unit->operator == '*') {
                    $data['stock'] = $item_product ? $item_product->qte / $unit->operator_value : 0;
                    $data['fix_stock'] = $item_product ? $item_product->qte / $unit->operator_value : 0;
                } else {
                    $data['stock'] = 0;
                    $data['fix_stock'] = 0;
                }
            } else {
                $item_product = product_warehouse::where('product_id', $detail->product_id)
                    ->where('deleted_at', '=', null)->where('warehouse_id', $rent_data->warehouse_id)
                    ->where('product_variant_id', '=', null)->first();

                $item_product ? $data['del'] = 0 : $data['del'] = 1;
                $data['product_variant_id'] = null;
                $data['code'] = $detail['product']['code'];

                if ($unit && $unit->operator == '/') {
                    $data['stock'] = $item_product ? $item_product->qte * $unit->operator_value : 0;
                    $data['fix_stock'] = $item_product ? $item_product->qte * $unit->operator_value : 0;
                } else if ($unit && $unit->operator == '*') {
                    $data['stock'] = $item_product ? $item_product->qte / $unit->operator_value : 0;
                    $data['fix_stock'] = $item_product ? $item_product->qte / $unit->operator_value : 0;
                } else {
                    $data['stock'] = 0;
                    $data['fix_stock'] = 0;
                }
            }

            $data['id'] = $detail->id;
            $data['detail_id'] = $detail_id += 1;
            $data['product_id'] = $detail->product_id;
            $data['rent_amount'] = $detail->rent_amount;
            $data['name'] = $detail['product']['name'];
            $data['is_imei_sat'] = $detail['product']['is_imei'];
            $data['quantity'] = $detail->quantity;
            $data['status'] = $detail->status;
            $data['cost'] = $detail->cost;
            $data['qte_copy'] = $detail->quantity;
            $data['etat'] = 'current';
            $data['unitSale'] = $unit->ShortName;
            $data['rent_unit_id'] = $unit->id;
            $detail_currency = $detail->currency_id;
            $detail_currency_price = $detail->currency_id;
            $data['price_currency_id'] = $detail->currency_id;
            $data['currency_code'] = CurrencyService::getStoredCurrency($detail->currency_id);

            $filteredCurrency = array_filter($currencies->toArray(), function ($currency) use ($detail_currency) {
                return $currency['id'] == $detail_currency;
            });

            $filteredCurrencyPrice = array_filter($currencies->toArray(), function ($currency) use ($detail_currency_price) {
                return $currency['id'] == $detail_currency_price;
            });



            $data['currentIndex'] = key($filteredCurrency);

            $data['currentIndexPrice'] = key($filteredCurrencyPrice);
            $data['fixed_currency_index'] = key($filteredCurrencyPrice);

            $data['is_imei'] = $detail['product']['is_imei'];



            $data['imei_number'] = $detail->imei_number;



            $data['Unit_price'] = $detail->cost;
            $data['fix_price'] = $detail['product']['price'];


            $data['Net_price'] = $detail->cost;
            $data['subtotal'] = $detail->sub_total;

            $selected_unit_id = Product::where('id', $detail->product_id)->first()->unit_id;

            $selectedUnits = Unit::where('id', '=', $selected_unit_id)->orWhere('base_unit', '=', $selected_unit_id)->get();
            // $relatedUnits = [];
            $relatedUnits = [];

            foreach ($selectedUnits as $unit) {
                $selectedUnitdata = [
                    'id' => $unit->id,
                    'unit_name' => $unit->name,
                    'base_unit' => $unit->base_unit,
                    'operator' => $unit->operator,
                    'operator_value' => $unit->operator_value,
                ];

                $relatedUnits[] = $selectedUnitdata;
            }

            // Convert the array to an array of objects
            $data['currentUnits'] = json_decode(json_encode($relatedUnits));

            // unit select end here


            $details[] = $data;
        }
        $user_auth = auth()->user();
        if ($user_auth->is_all_warehouses) {
            $warehouses = Warehouse::where('deleted_at', '=', null)->get(['id', 'name']);
        } else {
            $warehouses_id = UserWarehouse::where('user_id', $user_auth->id)->pluck('warehouse_id')->toArray();
            $warehouses = Warehouse::where('deleted_at', '=', null)->whereIn('id', $warehouses_id)->get(['id', 'name']);
        }
        if ($user_auth->is_all_moneyAccounts) {
            $moneyAccounts = DB::table('money_accounts')
                ->where('money_accounts.amount', '>', 0)
                ->whereNull('money_accounts.deleted_at')
                ->select('money_accounts.id', 'currencies.code', 'currencies.rate', 'money_accounts.amount', 'money_accounts.currency_id', DB::raw('CONCAT(money_accounts.name," (", currencies.code, ")") as name'))
                ->leftJoin('currencies', 'money_accounts.currency_id', '=', 'currencies.id')
                ->get();
        } else {
            $moneyAccount_id = DB::table('money_account_user')->where('user_id', $user_auth->id)->pluck('money_account_id')->toArray();
            $moneyAccounts = DB::table('money_accounts')
                ->where('money_accounts.amount', '>', 0)
                ->whereIn('money_accounts.id', $moneyAccount_id)
                ->whereNull('money_accounts.deleted_at')
                ->select('money_accounts.id', 'currencies.code', 'currencies.rate', 'money_accounts.amount', 'money_accounts.currency_id', DB::raw('CONCAT(money_accounts.name," (", currencies.code, ")") as name'))
                ->leftJoin('currencies', 'money_accounts.currency_id', '=', 'currencies.id')
                ->get();
        }

        $setting = Setting::first();
        $clients = People::whereNull('deleted_at')->get(['id', 'name']);
        return response()->json([

            'details' => $details,
            'rents' => $rent,
            'warehouses' => $warehouses,
            'moneyAccounts' => $moneyAccounts,
            'clients' => $clients,
            'currencies' => $currencies,
            'is_expiryDate_set' => $setting->is_expiryDate_set,
            'is_manufactureDate_set' => $setting->is_manufactureDate_set,
            'is_batch_no_set' => $setting->is_batch_no_set,
            'is_imei_sat' => $setting->is_imei_sat,
            'company' => $setting,


        ]);

    }
    public function createRent(Request $request)
    {

        $user_auth = auth()->user();
        if ($user_auth->is_all_warehouses) {
            $warehouses = Warehouse::where('deleted_at', '=', null)->get(['id', 'name']);
        } else {
            $warehouses_id = UserWarehouse::where('user_id', $user_auth->id)->pluck('warehouse_id')->toArray();
            $warehouses = Warehouse::where('deleted_at', '=', null)->whereIn('id', $warehouses_id)->get(['id', 'name']);
        }
        if ($user_auth->is_all_moneyAccounts) {
            $moneyAccounts = DB::table('money_accounts')
                ->whereNull('money_accounts.deleted_at')
                ->select('money_accounts.id', 'currencies.code', 'currencies.rate', 'money_accounts.amount', 'money_accounts.currency_id', DB::raw('CONCAT(money_accounts.name," (", currencies.code, ")") as name'))
                ->leftJoin('currencies', 'money_accounts.currency_id', '=', 'currencies.id') // Assuming 'currencies' is the table for the 'currency' relationship
                ->get();
        } else {

            $moneyAccount_id = DB::table('money_account_user')->where('user_id', $user_auth->id)->pluck('money_account_id')->toArray();
            $moneyAccounts = DB::table('money_accounts')
                ->whereIn('money_accounts.id', $moneyAccount_id)
                ->whereNull('money_accounts.deleted_at')
                ->select('money_accounts.id', 'currencies.code', 'currencies.rate', 'money_accounts.amount', 'money_accounts.currency_id', DB::raw('CONCAT(money_accounts.name," (", currencies.code, ")") as name'))
                ->leftJoin('currencies', 'money_accounts.currency_id', '=', 'currencies.id') // Assuming 'currencies' is the table for the 'currency' relationship
                ->get();
        }
        $settings = Setting::where('deleted_at', '=', null)->first();

        if ($user_auth->is_all_warehouses) {
            $warehouses = Warehouse::where('deleted_at', '=', null)->get(['id', 'name']);

            if ( $user_auth->default_warehouse) {
                if (Warehouse::where('id',  $user_auth->default_warehouse)->where('deleted_at', '=', null)->first()) {
                    $defaultWarehouse =  $user_auth->default_warehouse;
                } else {
                    $defaultWarehouse = '';
                }
            } else {
                $defaultWarehouse = '';
            }
        } else {
            $warehouses_id = UserWarehouse::where('user_id', $user_auth->id)->pluck('warehouse_id')->toArray();
            $warehouses = Warehouse::where('deleted_at', '=', null)->whereIn('id', $warehouses_id)->get(['id', 'name']);

            if ( $user_auth->default_warehouse) {
                if (Warehouse::where('id',  $user_auth->default_warehouse)->whereIn('id', $warehouses_id)->where('deleted_at', '=', null)->first()) {
                    $defaultWarehouse =  $user_auth->default_warehouse;
                } else {
                    $defaultWarehouse = '';
                }
            } else {
                $defaultWarehouse = '';
            }
        }
        $clients = People::where('deleted_at', '=', null)->get(['id', 'name']);
        if (Auth::user()->default_customer) {
            if (People::where('id', Auth::user()->default_customer)->where('deleted_at', '=', null)->first()) {
                $defaultClient = Auth::user()->default_customer;
            } else {
                $defaultClient = '';
            }
        } else {
            $defaultClient = '';
        }
        $system_bill = SystemBill::all();


        return response()->json([
            'currencies' => Currency::whereNull('deleted_at')->get(),
            'defaultWarehouse' => $defaultWarehouse,
            'defaultClient' => $defaultClient,
            'is_negative_warehouse' => $settings->is_negative_warehouse,
            'warehouses' => $warehouses,
            'currency_id' => Currency::where('default_currency', true)->first()->id,
            'moneyAccounts' => $moneyAccounts,
            'systemBill' => $system_bill->count() > 0 ? $system_bill[0] : 0,
            'is_imei_sat' => $settings->is_imei_sat,
            'is_expiry_sat' => $settings->is_expiryDate_set,
            'clients' => $clients,
        ]);
    }

    public function destroy(Request $request, $id)
    {
        \DB::transaction(function () use ($id, $request) {
            $current_rent = Rent::findOrFail($id);
            $old_rent_details = RentDetail::where('rent_id', $id)->get();
            foreach ($old_rent_details as $key => $value) {
                if ($value['rent_unit_id'] !== null) {
                    $unit = Unit::where('id', $value['rent_unit_id'])->first();
                } else {
                    $product_unit_purchase_id = Product::with('unitSale')
                        ->where('id', $value['product_id'])
                        ->first();
                    $unit = Unit::where('id', $product_unit_purchase_id['unitSale']->id)->first();
                }
                if ($value['product_variant_id'] !== null) {
                    $product_warehouse = product_warehouse::where('deleted_at', '=', null)
                        ->where('warehouse_id', $current_rent->warehouse_id)
                        ->where('product_id', $value['product_id'])
                        ->where('product_variant_id', $value['product_variant_id'])
                        ->first();
                    if ($unit && $product_warehouse) {
                        if ($unit->operator == '/') {
                            $product_warehouse->qte += $value['quantity'] / $unit->operator_value;
                        } else {
                            $product_warehouse->qte += $value['quantity'] * $unit->operator_value;
                        }

                        $product_warehouse->save();
                    }
                } else {
                    $product_warehouse = product_warehouse::where('deleted_at', '=', null)
                        ->where('warehouse_id', $current_rent->warehouse_id)
                        ->where('product_id', $value['product_id'])
                        ->first();

                    if ($unit && $product_warehouse) {
                        if ($unit->operator == '/') {
                            $product_warehouse->qte += $value['quantity'] / $unit->operator_value;
                        } else {
                            $product_warehouse->qte += $value['quantity'] * $unit->operator_value;
                        }
                        $product_warehouse->save();
                    }
                }
            }
            $current_rent->details()->delete();

            $money_accounts_to_adjust = PaymentRent::where('rent_id', $current_rent->id)
                ->groupBy('money_account_id')
                ->select('money_account_id', 'currency_id', \DB::raw('SUM(montant) as total_amount'))
                ->get();
            foreach ($money_accounts_to_adjust as $adjustment) {
                $moneyAccount = MoneyAccount::find($adjustment->money_account_id);

                if ($adjustment->total_amount > 0) {
                    $moneyAccount->decrement('amount', $adjustment->total_amount);
                } elseif ($adjustment->total_amount < 0) {
                    $moneyAccount->increment('amount', abs($adjustment->total_amount));
                }
            }

            $moneyAccount = MoneyAccount::where('id', $current_rent->money_account_id)->first();
            $moneyAccount->decrement('amount', $current_rent->pre_paid);
            $moneyAccount->save();
            $current_rent->update([
                'deleted_at' => Carbon::now(),
            ]);
            PaymentRent::where('rent_id', $id)->update([
                'deleted_at' => Carbon::now(),
            ]);
        }, 10);

        return response()->json(['success' => true, 'message' => 'Rent Deleted !!']);
    }

    public function Print_Invoice_Rent(Request $request, $id)
    {

        $helpers = new helpers();
        $details = array();

        $rent = Rent::with('details.product.unitSale', 'user:id,firstname', 'moneyAccount')
            ->where('deleted_at', '=', null)
            ->findOrFail($id);

        $item['id'] = $rent->id;
        $item['Ref'] = $rent->Ref;
        $item['date'] = $rent->date;
        $item['user'] = $rent->user->firstname;
        $item['to_date'] = $rent->to_date;
        $item['paid_amount'] = $rent->paid_amount;
        $item['pre_paid'] = $rent->pre_paid . ' ' . $rent->moneyAccount->currency->code;
        $item['client_name'] = $rent['people']->name;
        $item['client_phone'] = $rent['people']->phone;
        $item['client_address'] = $rent['people']->adresse;
        $item['currency'] = Currency::where('id', $rent->currency_id)->first()->code;
        $item['grand_total'] = $rent->grand_total;

        $currencies = Currency::all();
        //!added by haroon 
        foreach ($rent['details'] as $detail) {

            if ($detail->rent_unit_id !== null) {
                $unit = Unit::where('id', $detail->rent_unit_id)->first();
            } else {
                $product_unit_sale_id = Product::with('unitSale')
                    ->where('id', $detail->product_id)
                    ->first();
                $unit = Unit::where('id', $product_unit_sale_id['unitSale']->id)->first();
            }

            if ($detail->product_variant_id) {
                $productsVariants = ProductVariant::where('product_id', $detail->product_id)
                    ->where('id', $detail->product_variant_id)->first();

                $data['code'] = $productsVariants->name . '-' . $detail['product']['code'];
                $data['name'] = $detail['product']['name'] . '-' . $productsVariants->name;
            } else {
                $data['code'] = $detail['product']['code'];
                $data['name'] = $detail['product']['name'];
            }

            $product = Product::where('id', $detail->product_id)
                ->select(['expiry_date', 'is_expire_date', 'batch_no', 'is_batch_no_set', 'is_manufacture_date', 'manufacture_date', 'generic_name'])
                ->first();

            $data['generic_name'] = $product->generic_name;

            if ($product->is_expire_date) {
                $data['expiry_date'] = $product->expiry_date;
            }
            if ($product->is_manufacture_date) {
                $data['manufacure_date'] = $product->manufacure_date;
            }

            if ($product->is_batch_no_set) {
                $data['batch_no'] = $product->batch_no;
            }

            $data['is_expire_date'] = $product->is_expire_date;
            $data['is_manufacture_date'] = $product->is_manufacture_date;
            $data['is_batch_no_set'] = $product->is_batch_no_set;

            // New fields
            if ($product->is_manufacture_date) {
                $data['manufacture_date'] = $product->manufacture_date;
            }

            // Other existing fields
            $data['currency'] = Currency::where('id', $detail->currency_id)->first()->code;
            $data['quantity'] = $detail->quantity;

            // Fetch the brand name for the given product ID
            $brand = DB::table('products')
                ->join('brands', 'brands.id', '=', 'products.brand_id')
                ->where('products.id', $detail->product_id)
                ->select('brands.name as brand_name')
                ->first();

            $data['brand_name'] = $brand ? $brand->brand_name : null;

            // Fetch the category name for the given product ID
            $category = DB::table('products')
                ->join('categories', 'categories.id', '=', 'products.category_id')
                ->where('products.id', $detail->product_id)
                ->select('categories.name as category_name')
                ->first();

            $data['category_name'] = $category ? $category->category_name : null;

            $data['unit_sale'] = $unit->ShortName;
            $data['is_imei'] = $detail['product']['is_imei'];
            $data['imei_number'] = $detail->imei_number;
            $data['rent_amount'] = $detail->rent_amount;
            $data['sub_total'] = $detail->sub_total;

            $detail_currency = $detail->currency_id;
            $filteredCurrency = array_filter($currencies->toArray(), function ($currency) use ($detail_currency) {
                return $currency['id'] == $detail_currency;
            });


            $data['currentIndex'] = key($filteredCurrency);
            $details[] = $data;
        }
        $settings = Setting::where('deleted_at', '=', null)->first();
        $pos_settings = PosSetting::where('deleted_at', '=', null)->first();
        $custom_bill_settings = CustomBillSetting::where('deleted_at', '=', null)->first();
        $symbol = $helpers->Get_Currency_Code();



        $system_bill = SystemBill::all();

        return response()->json([
            'symbol' => $symbol,
            'setting' => $settings,
            'pos_settings' => $pos_settings,
            'custom_bill_settings' => $custom_bill_settings,
            'rent' => $item,
            'details' => $details,
            'systemBill' => $system_bill->count() > 0 ? $system_bill[0] : 0,
        ]);
    }


}
