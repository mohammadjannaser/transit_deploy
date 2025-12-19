<?php

namespace App\Http\Controllers;

use App\Models\BillableExpense;
use App\Models\Expense;
use App\Models\PeopleStatement;
use App\Models\Product;
use App\Models\product_warehouse;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\PurchaseReturn;
use App\Models\Role;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\ShippmentCost;
use App\Models\TransferDetail;
use App\Models\SaleReturn;
use App\Models\SaleReturnDetails;
use App\Models\UserWarehouse;
use App\Models\Warehouse;
use App\Services\CurrencyService;
use App\Services\ProductService;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Currency;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{

    //----------------- dashboard_data -----------------------\\

    public function dashboard_data(Request $request)
    {
        $user_auth = auth()->user();

        $products = Product::where('is_expire_date', true)
            ->whereNull('deleted_at')
            ->get(['id', 'expiry_date', 'expire_alert']);

        $can_view_dashboard_profit = $user_auth->can_view_dashboard_profit;
        if ($user_auth->is_all_warehouses) {
            $array_warehouses_id = Warehouse::where('deleted_at', '=', null)->pluck('id')->toArray();
            $warehouses = Warehouse::where('deleted_at', '=', null)->get(['id', 'name']);
        } else {
            $array_warehouses_id = UserWarehouse::where('user_id', $user_auth->id)->pluck('warehouse_id')->toArray();
            $warehouses = Warehouse::where('deleted_at', '=', null)->whereIn('id', $array_warehouses_id)->get(['id', 'name']);
        }

        if (empty($request->warehouse_id)) {
            $warehouse_id = 0;
        } else {
            $warehouse_id = $request->warehouse_id;
        }

        $dataSales = $this->SalesChart($warehouse_id, $array_warehouses_id);
        $datapurchases = $this->PurchasesChart($warehouse_id, $array_warehouses_id);

        $Payment_chart = $this->Payment_chart($warehouse_id, $array_warehouses_id);
        $TopCustomers = $this->TopCustomers($warehouse_id, $array_warehouses_id);
        $Top_Products_Year = $this->Top_Products_Year($warehouse_id, $array_warehouses_id);
        $report_dashboard = $this->report_dashboard($warehouse_id, $array_warehouses_id);

        $currency = Currency::where('default_currency', '=', true)->first()->code;

        return response()->json([
            'warehouses' => $warehouses,
            'sales' => $dataSales,
            'purchases' => $datapurchases,

            'payments' => $Payment_chart,
            'customers' => $TopCustomers,
            'product_report' => $Top_Products_Year,
            'report_dashboard' => $report_dashboard,
            'currency' => $currency,
            'can_view_dashboard_profit' => $can_view_dashboard_profit,
        ]);
    }

    //----------------- Sales Chart js -----------------------\\

    public function SalesChart($warehouse_id, $array_warehouses_id)
    {
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');

        // Build an array of the dates we want to show, oldest first
        $dates = collect();
        foreach (range(-6, 0) as $i) {
            $date = Carbon::now()->addDays($i)->format('Y-m-d');
            $dates->put($date, 0);
        }

        $date_range = Carbon::today()->subDays(6);

        $sales = Sale::where('date', '>=', $date_range)
            ->where('deleted_at', '=', null)
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            ->where(function ($query) use ($warehouse_id, $array_warehouses_id) {
                if ($warehouse_id !== 0) {
                    return $query->where('warehouse_id', $warehouse_id);
                } else {
                    return $query->whereIn('warehouse_id', $array_warehouses_id);
                }
            })
            ->groupBy(DB::raw("DATE_FORMAT(date, '%Y-%m-%d')"), 'currency_id')
            ->orderBy('date', 'asc')
            ->select(
                DB::raw("DATE_FORMAT(date, '%Y-%m-%d') as date"),
                DB::raw('SUM(GrandTotal) AS count'),
                'currency_id'
            )
            ->get();



        $dataArray = [];

        foreach ($sales as $sale) {
            $data = [];
            $data[$sale->date]['currency_id'] = $sale->currency_id;
            $data[$sale->date]['date'] = $sale->date;
            $data[$sale->date]['count'] = $sale->count;

            // Append the data for this sale to the array
            $dataArray[] = $data;
        }

        $dates = $dates->merge($dataArray);
        $counts = [];

        foreach ($dates as $key => $value) {
            if (is_array($value)) {
                // Merge the data with the existing date
                $date = key($value);
                if (isset($counts[$date])) {
                    $counts[$date] += CurrencyService::getCalculatedCurrency($value[$date]['count'], $value[$date]['currency_id']);
                } else {
                    $counts[$date] = CurrencyService::getCalculatedCurrency($value[$date]['count'], $value[$date]['currency_id']);
                }
            } else {
                $counts[$key] = $value;
            }
        }
        $newDays = [];
        $newCounts = [];
        foreach ($counts as $key => $value) {
            $newCounts[] = $value;

            $newDays[] = $key;
        }

        return response()->json(['data' => $newCounts, 'days' => $newDays]);
    }


    //----------------- Purchases Chart -----------------------\\

    public function PurchasesChart($warehouse_id, $array_warehouses_id)
    {

        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');

        // Build an array of the dates we want to show, oldest first
        $dates = collect();
        foreach (range(-6, 0) as $i) {
            $date = Carbon::now()->addDays($i)->format('Y-m-d');
            $dates->put($date, 0);
        }

        $date_range = \Carbon\Carbon::today()->subDays(6);

        // Get the purchases counts
        $purchases = Purchase::where('date', '>=', $date_range)
            ->where('deleted_at', '=', null)
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            ->where(function ($query) use ($warehouse_id, $array_warehouses_id) {
                if ($warehouse_id !== 0) {
                    return $query->where('warehouse_id', $warehouse_id);
                } else {
                    return $query->whereIn('warehouse_id', $array_warehouses_id);
                }
            })
            ->groupBy(DB::raw("DATE_FORMAT(date, '%Y-%m-%d')"), 'currency_id')
            ->orderBy('date', 'asc')
            ->select(
                DB::raw("DATE_FORMAT(date, '%Y-%m-%d') as date"),
                DB::raw('SUM(GrandTotal) AS count'),
                'currency_id'
            )
            ->get();

        // Now, you can access the results like this
        $dataArray = []; // Create an empty array to store the results

        foreach ($purchases as $sale) {
            $data = [];
            $data[$sale->date]['currency_id'] = $sale->currency_id;
            $data[$sale->date]['date'] = $sale->date;
            $data[$sale->date]['count'] = $sale->count;

            // Append the data for this sale to the array
            $dataArray[] = $data;
        }

        $dates = $dates->merge($dataArray);

        // dd($dates->merge($checking_dates_check));
        $counts = [];

        foreach ($dates as $key => $value) {
            if (is_array($value)) {
                // Merge the data with the existing date
                $date = key($value);
                if (isset($counts[$date])) {
                    $counts[$date] += CurrencyService::getCalculatedCurrency($value[$date]['count'], $value[$date]['currency_id']);
                } else {
                    $counts[$date] = CurrencyService::getCalculatedCurrency($value[$date]['count'], $value[$date]['currency_id']);
                }
            } else {
                $counts[$key] = $value;
            }
        }



        $newDays = [];
        $newCounts = [];
        foreach ($counts as $key => $value) {
            $newCounts[] = $value;

            $newDays[] = $key;
        }

        return response()->json(['data' => $newCounts, 'days' => $newDays]);
    }

    //-------------------- Get Top 5 Customers -------------\\

    public function TopCustomers($warehouse_id, $array_warehouses_id)
    {
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');

        $data = Sale::whereBetween('date', [
            Carbon::now()->startOfMonth(),
            Carbon::now()->endOfMonth(),
        ])->where('sales.deleted_at', '=', null)
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('sales.user_id', '=', Auth::user()->id);
                }
            })

            ->where(function ($query) use ($warehouse_id, $array_warehouses_id) {
                if ($warehouse_id !== 0) {
                    return $query->where('sales.warehouse_id', $warehouse_id);
                } else {
                    return $query->whereIn('sales.warehouse_id', $array_warehouses_id);
                }
            })

            ->join('people', 'sales.people_id', '=', 'people.id')
            ->select(DB::raw('people.name'), DB::raw("count(*) as value"))
            ->groupBy('people.name')
            ->orderBy('value', 'desc')
            ->take(5)
            ->get();

        return response()->json($data);
    }

    //-------------------- Get Top 5 Products This YEAR -------------\\

    public function Top_Products_Year($warehouse_id, $array_warehouses_id)
    {

        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');

        $products = SaleDetail::join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->join('products', 'sale_details.product_id', '=', 'products.id')
            ->whereBetween('sale_details.date', [
                Carbon::now()->startOfYear(),
                Carbon::now()->endOfYear(),
            ])
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('sales.user_id', '=', Auth::user()->id);
                }
            })

            ->where(function ($query) use ($warehouse_id, $array_warehouses_id) {
                if ($warehouse_id !== 0) {
                    return $query->where('sales.warehouse_id', $warehouse_id);
                } else {
                    return $query->whereIn('sales.warehouse_id', $array_warehouses_id);
                }
            })
            ->select(
                DB::raw('products.name as name'),
                DB::raw('count(*) as value'),
            )
            ->groupBy('products.name')
            ->orderBy('value', 'desc')
            ->take(5)
            ->get();

        return response()->json($products);
    }


    //-------------------- General Report dashboard -------------\\

    public function report_dashboard($warehouse_id, $array_warehouses_id)
    {

        $Role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($Role->id)->inRole('record_view');

        $default_currency = Currency::where('default_currency', true)->first();
        $default_currency_rate = $default_currency->rate; // Default currency rate

        // Top-selling products this month
        $products = SaleDetail::join('products', 'sale_details.product_id', '=', 'products.id')
            ->join('units', 'products.unit_sale_id', '=', 'units.id')
            ->join('currencies as source_currency', 'sale_details.currency_id', '=', 'source_currency.id')
            ->whereBetween('sale_details.date', [
                Carbon::now()->startOfMonth(),
                Carbon::now()->endOfMonth(),
            ])

            ->where(function ($query) use ($warehouse_id, $array_warehouses_id) {
                if ($warehouse_id !== 0) {
                    return $query->where('sale_details.warehouse_id', $warehouse_id);
                } else {
                    return $query->whereIn('sale_details.warehouse_id', $array_warehouses_id);
                }
            })
            ->select(
                'products.name as product_name',
                'sale_details.currency_id',
                DB::raw('SUM(sale_details.total) as total_sales_in_currency'),
                DB::raw('COUNT(sale_details.id) as total_units_sold'),
                DB::raw('source_currency.rate as source_currency_rate')
            )
            ->groupBy('products.id', 'sale_details.currency_id', 'source_currency.rate')
            ->get();

        // Calculate totals for products in the default currency
        $product_totals = [];

        foreach ($products as $product) {
            // Convert the total to the default currency
            $converted_total = $product->total_sales_in_currency / $product->source_currency_rate * $default_currency_rate;

            if (!isset($product_totals[$product->product_name])) {
                $product_totals[$product->product_name] = [
                    'product_name' => $product->product_name,
                    'total_sales_in_default_currency' => 0,
                    'total_units_sold' => 0,
                ];
            }

            $product_totals[$product->product_name]['total_sales_in_default_currency'] += $converted_total;
            $product_totals[$product->product_name]['total_units_sold'] += $product->total_units_sold;
        }

        // Sort products by total sales in default currency in descending order
        usort($product_totals, function ($a, $b) {
            return $b['total_sales_in_default_currency'] <=> $a['total_sales_in_default_currency'];
        });

        // Take the top 5 products
        $top_products = array_slice($product_totals, 0, 5);

        // Log the results
        Log::info('Top Products', $top_products);




        $product_warehouse_data = product_warehouse::with('warehouse', 'product', 'productVariant')
            ->join('products', 'product_warehouse.product_id', '=', 'products.id')
            ->select(
                'products.id as product_id',
                'products.code',
                'products.name as product_name',
                'products.stock_alert',
                DB::raw('SUM(product_warehouse.qte) as total_quantity'),
                'product_warehouse.product_variant_id',
                'product_warehouse.id as product_warehouse_id',
            )
            ->whereNull('product_warehouse.deleted_at')
            ->where(function ($query) use ($warehouse_id, $array_warehouses_id) {
                if ($warehouse_id !== 0) {
                    $query->where('product_warehouse.warehouse_id', $warehouse_id);
                } else {
                    $query->whereIn('product_warehouse.warehouse_id', $array_warehouses_id);
                }
            })
            ->groupBy('products.id', 'products.code', 'products.name', 'products.stock_alert', 'product_warehouse.product_variant_id')
            ->havingRaw('SUM(product_warehouse.qte) <= products.stock_alert')
            ->take(5)
            ->get();

        $stock_alert = [];
        if ($product_warehouse_data->isNotEmpty()) {
            foreach ($product_warehouse_data as $product) {
                $warehouse = Warehouse::where('id', $product->product_warehouse_id)->value('name');
                $item = [];
                if ($product->product_variant_id !== null) {
                    $item['code'] = $product['productVariant']->name . '-' . $product->code;
                } else {
                    $item['code'] = $product->code;
                }
                $item['quantity'] = number_format($product->total_quantity, 2);
                $item['name'] = $product->product_name;
                $item['stock_alert'] = $product->stock_alert;
                $item['warehouse'] = $warehouse;
                $stock_alert[] = $item;
            }
        }



        $data_today_sales = DB::table('sales')
            ->where('sales.deleted_at', '=', null)
            ->where('sales.date', \Carbon\Carbon::today())
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    $query->where('user_id', '=', Auth::user()->id);
                }
            })
            ->where(function ($query) use ($warehouse_id, $array_warehouses_id) {
                if ($warehouse_id !== 0) {
                    $query->where('warehouse_id', $warehouse_id);
                } else {
                    $query->whereIn('warehouse_id', $array_warehouses_id);
                }
            })
            ->join('currencies as source_currency', 'sales.currency_id', '=', 'source_currency.id')
            ->join('currencies as target_currency', 'target_currency.id', '=', DB::raw($default_currency->id))
            ->select(

                DB::raw('ROUND(SUM(GrandTotal  / COALESCE(source_currency.rate, 1) * COALESCE(target_currency.rate, 1)),2) as total')
            )
            ->first();

        $data['today_sales'] = number_format($data_today_sales->total ?? 0, 2);

        //!calc avergae cost for profit today below old

        //new calc
        function calcAverageCost($today)
        {
            Log::info('today', [$today]);
            $sale = Sale::whereDate('date', $today)->get();
            Log::info('sale', [$sale]);
            $products = SaleDetail::join('sales', 'sales.id', '=', 'sale_details.sale_id')
            ->where(function ($query) {
                $query->where('sale_details.is_service', false)
                      ->orWhereNull('sale_details.is_service');
            })              
              ->whereDate('sales.date', $today)
                ->select('sale_details.product_id', 'sale_details.product_variant_id')
                ->when(request()->warehouse_id, function ($query, $warehouseId) {
                    return $query->where('sales.warehouse_id', '=', $warehouseId);
                }, function ($query) {
                    return $query;
                })
                ->distinct()
                ->get();
            Log::info('products', [$products]);
            $sold_product_average_cost = 0;
            $profit_net_using_average_cost = 0;
            $cog_of_goods = 0;
            $cog_of_goods_sales_return = 0;

            foreach ($products as $product) {
                $isVariant = $product->product_variant_id ? true : false;

                $productId = $product['product_id'];
                $productVariantId = $isVariant ? $product['product_variant_id'] : null;
                Log::info('Processing product ID', ['product_id' => $productId, 'variant_id' => $productVariantId]);


                $purchase = PurchaseDetail::whereNull('deleted_at')
                    ->where('product_id', $productId)
                    ->when($isVariant, function ($query) use ($productVariantId) {
                        return $query->where('product_variant_id', $productVariantId);
                    })
                    ->join('purchases', 'purchases.id', '=', 'purchase_details.purchase_id')
                    ->orderBy('purchases.date', 'asc')
                    ->select(
                        'purchase_details.product_id',
                        'purchase_details.product_variant_id',
                        'purchase_details.currency_id as currency_id',
                        'purchase_unit_id as unit_id',
                        DB::raw('SUM(purchase_details.net_cost_in_base_currency * purchase_details.quantity) as amount'),
                        DB::raw('SUM(purchase_details.quantity) as quantity'),
                        DB::raw('COUNT(*) as count')
                    )
                    ->when(request()->warehouse_id, function ($query, $warehouseId) {
                        return $query->where('purchases.warehouse_id', '=', $warehouseId);
                    })
                    ->groupBy('purchase_details.product_id', 'purchase_details.warehouse_id', 'purchase_details.product_variant_id')
                    ->first();

                Log::info('purchases', [$purchase]);

                if ($purchase && $purchase->quantity > 0) {
                    $purchased_product_avg_cost = $purchase->amount / $purchase->quantity;
                } else {
                    $purchased_product_avg_cost = 0; // Default value if no purchase data is found
                }

                Log::info('Average purchase cost', [$purchased_product_avg_cost]);

                $transfers = TransferDetail::where('product_id', $productId)
                    ->whereDate('transfers.date', $today)

                    ->join('transfers', 'transfers.id', '=', 'transfer_details.transfer_id')
                    ->orderBy('transfers.date', 'asc')
                    ->select(
                        'transfer_details.quantity as quantity',
                        'transfer_details.currency_id as currency_id',
                        'purchase_unit_id as unit_id',
                        DB::raw('SUM(transfer_details.cost * transfer_details.quantity) as amount'),
                        DB::raw('SUM(transfer_details.quantity) as quantity'),
                        DB::raw('COUNT(*) as count')
                    )
                    ->when(request()->warehouse_id, function ($query, $warehouseId) {
                        return $query->where('transfers.to_warehouse_id', '=', $warehouseId);
                    })
                    ->groupBy('transfer_details.currency_id')
                    ->get();

                $totalQuantitySolds = SaleDetail::join('sales', 'sales.id', '=', 'sale_details.sale_id')
                    ->where('sale_details.product_id', $productId)
                    ->when($isVariant, function ($query) use ($productVariantId) {
                        return $query->where('sale_details.product_variant_id', $productVariantId);
                    })
                    ->whereDate('sale_details.date', $today)
                    ->when(request()->warehouse_id, function ($query, $warehouseId) {
                        return $query->where('sales.warehouse_id', '=', $warehouseId);
                    })
                    ->select(
                        'sale_unit_id as unit_id',
                        'sale_details.currency_id as currency_id',
                        DB::raw('SUM(quantity) as quantity'),
                        DB::raw('SUM(sale_details.price) as amount'),
                        DB::raw('COUNT(*) as count')
                    )
                    ->groupBy('sale_unit_id', 'sale_details.price', 'sale_details.currency_id')
                    ->get();

                $data = ProductService::unitSaleCheckProfit($totalQuantitySolds, $productId, true)['data'];

                $totalSoldsPrice = $data['amount'];
                $totalSoldsQuantity = $data['totalQuantity'];
                $count = $data['count'];
                Log::info('totalSoldsPrice', [$totalSoldsPrice]);
                Log::info('totalSoldsQuantity', [$totalSoldsQuantity]);
                Log::info('count', [$count]);

                $totalQuantitySoldReturns = SaleReturnDetails::join('sale_returns', 'sale_returns.id', '=', 'sale_return_details.sale_return_id')
                    ->where('sale_return_details.product_id', $productId)
                    ->when($isVariant, function ($query) use ($productVariantId) {
                        return $query->where('sale_return_details.product_variant_id', $productVariantId);
                    })
                    ->whereDate('sale_returns.date', $today)
                    ->when(request()->warehouse_id, function ($query, $warehouseId) {
                        return $query->where('sale_returns.warehouse_id', '=', $warehouseId);
                    })
                    ->select(
                        'sale_unit_id as unit_id',
                        'sale_return_details.currency_id as currency_id',
                        DB::raw('SUM(quantity) as quantity'),
                        DB::raw('SUM(sale_return_details.price) as amount'),
                        DB::raw('COUNT(*) as count')
                    )
                    ->groupBy('sale_unit_id', 'sale_return_details.price', 'sale_return_details.currency_id')
                    ->get();

                $data_sales_return = ProductService::unitSaleCheckProfit($totalQuantitySoldReturns, $productId, true)['data'];
                $totalSoldsReturnPrice = $data_sales_return['amount'];
                $totalSoldsReturnQuantity = $data_sales_return['totalQuantity'];
                $countReturn = $data_sales_return['count'];

                if ($count > 0) {
                    $sold_product_average_cost += round(($totalSoldsPrice / $count), 2);
                }

                $profit_net_using_average_cost += ($sold_product_average_cost - $purchased_product_avg_cost);
                $cog_of_goods += ($totalSoldsQuantity * $purchased_product_avg_cost);
                $cog_of_goods_sales_return += ($totalSoldsReturnQuantity * $purchased_product_avg_cost);
            }
            $cog_of_goods = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($cog_of_goods) ?? 0;
            $cog_of_goods_sales_return = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($cog_of_goods_sales_return) ?? 0;
            $profit_net_using_average_cost = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($profit_net_using_average_cost) ?? 0;

            return [
                'cog_of_goods' => $cog_of_goods,
                'profit_net_using_average_cost' => $profit_net_using_average_cost,
                'cog_of_goods_sales_return' => $cog_of_goods_sales_return,
            ];
        }
        function calcAverageCostReturn($today)
        {
            Log::info('today', [$today]);
            $sale_return = SaleReturn::whereDate('date', $today)->get();
            Log::info('sale_return', [$sale_return]);
            $products = SaleReturnDetails::join('sale_returns', 'sale_returns.id', '=', 'sale_return_details.sale_return_id')
                 
              ->whereDate('sale_returns.date', $today)
                ->select('sale_return_details.product_id', 'sale_return_details.product_variant_id')
                ->when(request()->warehouse_id, function ($query, $warehouseId) {
                    return $query->where('sale_returns.warehouse_id', '=', $warehouseId);
                }, function ($query) {
                    return $query;
                })
                ->distinct()
                ->get();
            Log::info('products', [$products]);
           
            $cog_of_goods_sales_return = 0;

            foreach ($products as $product) {
                $isVariant = $product->product_variant_id ? true : false;

                $productId = $product['product_id'];
                $productVariantId = $isVariant ? $product['product_variant_id'] : null;
                Log::info('Processing product ID', ['product_id' => $productId, 'variant_id' => $productVariantId]);


                $purchase = PurchaseDetail::whereNull('deleted_at')
                    ->where('product_id', $productId)
                    ->when($isVariant, function ($query) use ($productVariantId) {
                        return $query->where('product_variant_id', $productVariantId);
                    })
                    ->join('purchases', 'purchases.id', '=', 'purchase_details.purchase_id')
                    ->orderBy('purchases.date', 'asc')
                    ->select(
                        'purchase_details.product_id',
                        'purchase_details.product_variant_id',
                        'purchase_details.currency_id as currency_id',
                        'purchase_unit_id as unit_id',
                        DB::raw('SUM(purchase_details.net_cost_in_base_currency * purchase_details.quantity) as amount'),
                        DB::raw('SUM(purchase_details.quantity) as quantity'),
                        DB::raw('COUNT(*) as count')
                    )
                    ->when(request()->warehouse_id, function ($query, $warehouseId) {
                        return $query->where('purchases.warehouse_id', '=', $warehouseId);
                    })
                    ->groupBy('purchase_details.product_id', 'purchase_details.warehouse_id', 'purchase_details.product_variant_id')
                    ->first();

                Log::info('purchases', [$purchase]);

                if ($purchase && $purchase->quantity > 0) {
                    $purchased_product_avg_cost = $purchase->amount / $purchase->quantity;
                } else {
                    $purchased_product_avg_cost = 0; // Default value if no purchase data is found
                }

                Log::info('Average purchase cost', [$purchased_product_avg_cost]);

                $totalQuantitySoldReturns = SaleReturnDetails::join('sale_returns', 'sale_returns.id', '=', 'sale_return_details.sale_return_id')
                    ->where('sale_return_details.product_id', $productId)
                    ->when($isVariant, function ($query) use ($productVariantId) {
                        return $query->where('sale_return_details.product_variant_id', $productVariantId);
                    })
                    ->whereDate('sale_returns.date', $today)
                    ->when(request()->warehouse_id, function ($query, $warehouseId) {
                        return $query->where('sale_returns.warehouse_id', '=', $warehouseId);
                    })
                    ->select(
                        'sale_unit_id as unit_id',
                        'sale_return_details.currency_id as currency_id',
                        DB::raw('SUM(quantity) as quantity'),
                        DB::raw('SUM(sale_return_details.price) as amount'),
                        DB::raw('COUNT(*) as count')
                    )
                    ->groupBy('sale_unit_id', 'sale_return_details.price', 'sale_return_details.currency_id')
                    ->get();

                $data_sales_return = ProductService::unitSaleCheckProfit($totalQuantitySoldReturns, $productId, true)['data'];
                $totalSoldsReturnPrice = $data_sales_return['amount'];
                $totalSoldsReturnQuantity = $data_sales_return['totalQuantity'];
                $countReturn = $data_sales_return['count'];

                
                $cog_of_goods_sales_return += ($totalSoldsReturnQuantity * $purchased_product_avg_cost);
            }
            $cog_of_goods_sales_return = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($cog_of_goods_sales_return) ?? 0;

            return [
               
                'cog_of_goods_sales_return' => $cog_of_goods_sales_return,
            ];
        }
        //!added by haroon todays profit

        $today = Carbon::today();
        $raw_sales_data = Sale::whereNull('sales.deleted_at')
            ->whereDate('sales.date', $today)
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                return $query->where('warehouse_id', '=', $warehouse_id);
            })
            ->select(DB::raw('SUM(GrandTotal  / rate) as total'))
            ->first();

        $total_sales = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_sales_data->total) ?? 0;

        // Calculate today's sales returns
        $raw_sales_return_data = SaleReturn::whereNull('sale_returns.deleted_at')
            ->whereDate('sale_returns.date', $today)
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                return $query->where('warehouse_id', '=', $warehouse_id);
            })
            ->select(DB::raw('SUM(GrandTotal  / rate) as total'))
            ->first();

        $total_sales_return = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_sales_return_data->total) ?? 0;

        // Calculate today's expenses
        $raw_expenses_data = Expense::whereNull('expenses.deleted_at')
            ->whereDate('expenses.date', $today)
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                return $query->where('warehouse_id', '=', $warehouse_id);
            })
            ->select(DB::raw('SUM(expenses.amount  / rate) as total'))
            ->first();

        $total_expenses = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_expenses_data->total) ?? 0;


        $raw_salary = PeopleStatement::whereNull('deleted_at')
            ->where('type', 'GeneratePayslip')
            ->whereDate('date', $today)
            ->when($warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })
            ->select(
                DB::raw('SUM(amount  / rate) as total'),

                DB::raw('COUNT(*) as record_count')
            )
            ->first();
        $total_salary = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_salary->total) ?? 0;
        // Calculate today's shipment costs
        $raw_sale_shipping_data = Sale::whereNull('sales.deleted_at')
            ->whereDate('sales.date', $today)
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                return $query->where('warehouse_id', '=', $warehouse_id);
            })
            ->select(DB::raw('SUM(shipping  / rate) as total'))
            ->first();

        $total_shipping = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_sale_shipping_data->total) ?? 0;

        $raw_purchase_shiping_datas = ShippmentCost::whereDate('date', $today)
            ->when($warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })

            ->select(
                DB::raw('SUM(amount  / rate) as total'),

                DB::raw('COUNT(*) as record_count')
            )
            ->first();
        $total_shippment_purchase = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_purchase_shiping_datas->total) ?? 0;


        $raw_bill_expenses_datas = BillableExpense::
            whereDate('date', $today)
            ->where('deleted_at', '=', null)
            ->when($warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })

            ->select(
                DB::raw('SUM(grand_total  / rate ) as total'),
                DB::raw('COUNT(*) as record_count')
            )
            ->first();

        $total_bill_expenses = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($raw_bill_expenses_datas->total) ?? 0;
        Log::info('total_expenses', [$total_bill_expenses]);

        $cogs_average_data = calcAverageCost($today);
        $cogs_average_data_return = calcAverageCostReturn($today);

        Log::info('total_sales', [$total_sales]);
        Log::info('total_shippment_purchase', [$total_shippment_purchase]);
        Log::info('total_salary', [$total_salary]);
        Log::info('total_sales_return', [$total_sales_return]);
        Log::info('total_expenses', [$total_expenses]);
        Log::info('cogs_average_data', [$cogs_average_data['cog_of_goods']]);
        Log::info('cogs_average_data_return', [$cogs_average_data_return['cog_of_goods_sales_return']]);

        $profit_sale=$total_sales-$cogs_average_data['cog_of_goods'];
        $profit_sale_return=$total_sales_return-$cogs_average_data_return['cog_of_goods_sales_return'];
        $profit_average_cost =$profit_sale-$profit_sale_return - $total_shippment_purchase - $total_bill_expenses - $total_salary  - $total_expenses;

        $calcualteTodayProfit = SaleDetail::join('sales', 'sales.id', '=', 'sale_details.sale_id')
            ->where(function ($query) {
                $query->where('sale_details.is_service', false)
                    ->orWhereNull('sale_details.is_service');
            })
            ->whereNull('sales.deleted_at')
            ->whereDate('sales.date', $today)
            ->select('sale_details.currency_id', 'sale_details.profit','sale_details.total_cost')
            ->when($warehouse_id, function ($query, $warehouseId) {
                return $query->where('sales.warehouse_id', '=', $warehouseId);
            })
            ->get();

        $calculateTodayLoss = SaleReturnDetails::join('sale_returns', 'sale_returns.id', '=', 'sale_return_details.sale_return_id')
        
        ->whereNull('sale_returns.deleted_at')
        ->whereDate('sale_returns.date', $today)
        ->select('sale_return_details.currency_id', 'sale_return_details.total_loss')
        ->when($warehouse_id, function ($query, $warehouseId) {
            return $query->where('sale_returns.warehouse_id', '=', $warehouseId);
        })
        ->get();

        $totalProfitInBaseCurrrency = 0;
        $totalCostInBaseCurrrency = 0;
        $totalProfit = 0;
        foreach ($calcualteTodayProfit as $sale_detail) {
            $convertedProfit = CurrencyService::convertfromBillCurrencyToBaseCurrency($sale_detail->profit, $sale_detail->currency_id);
            $convertedTotalCost = CurrencyService::convertfromBillCurrencyToBaseCurrency($sale_detail->total_cost, $sale_detail->currency_id);
            $totalProfitInBaseCurrrency += $convertedProfit;
            $totalCostInBaseCurrrency += $convertedTotalCost;
        }
        $totalProfit = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($totalProfitInBaseCurrrency);
        $totalCost = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($totalCostInBaseCurrrency);

        $totalCostReturnInBaseCurrrency = 0;
        $totalLoss = 0;
        if (!empty($calculateTodayLoss)) {
            foreach ($calculateTodayLoss as $sale_return_detail) {
                $convertedLoss = CurrencyService::convertfromBillCurrencyToBaseCurrency($sale_return_detail->total_loss, $sale_return_detail->currency_id);
                $totalCostReturnInBaseCurrrency += $convertedLoss;
            }
            $totalLoss = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($totalCostReturnInBaseCurrrency);
        }

        $data['today_profit'] = number_format($totalProfit - $totalLoss, 2) ?? 0;

        //! added by haroon today expenses for dashboard
        $totalExpenseQuery = DB::table('expenses')
            ->join('expense_categories', 'expenses.expense_category_id', '=', 'expense_categories.id')
            ->where('expenses.deleted_at', '=', null)
            ->whereDate('expenses.date', $today)
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                return $query->where('warehouse_id', $warehouse_id);
            })
            ->sum(DB::raw('amount/rate'));

        $totalExpense = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($totalExpenseQuery);

        $purchase_shipping = Purchase::where('purchases.deleted_at', '=', null)
            ->whereDate('purchases.date', $today)
            ->when($warehouse_id, function ($query, $warehouseId) {
                return $query->where('warehouse_id', '=', $warehouseId);
            })

            ->select(
                DB::raw('SUM((shipping)  / rate) as total'),

                DB::raw('COUNT(*) as record_count')
            )
            ->first();

        Log::info('purchase_ship$purchase_shipping', [$purchase_shipping->total]);
        $purchase_shipping = CurrencyService::convertfromBaseCurrencyToDefaultCurrency($purchase_shipping->total) ?? 0;
        Log::info('purchase_ship$purchase_shipping', [$purchase_shipping]);

        $totalExpenses = $totalExpense + $total_salary + $total_bill_expenses + $purchase_shipping;
        $data['today_expenses'] = round($totalExpenses, 2) ?? 0;


        $data_return_sales = SaleReturn::where('sale_returns.deleted_at', '=', null)
            ->whereDate('sale_returns.date', $today)
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            ->where(function ($query) use ($warehouse_id, $array_warehouses_id) {
                if ($warehouse_id !== 0) {
                    return $query->where('warehouse_id', $warehouse_id);
                } else {
                    return $query->whereIn('warehouse_id', $array_warehouses_id);
                }
            })
            ->join('currencies as source_currency', 'sale_returns.currency_id', '=', 'source_currency.id')
            ->join('currencies as target_currency', 'target_currency.id', '=', DB::raw($default_currency->id))
            ->select(

                DB::raw('ROUND(SUM(GrandTotal  / COALESCE(source_currency.rate, 1) * COALESCE(target_currency.rate, 1)),2) as total')
            )
            ->first();


        $data['return_sales'] = number_format($data_return_sales->total ?? 0, 2);


        $data_today_purchases = Purchase::where('purchases.deleted_at', '=', null)
            ->where('purchases.date', \Carbon\Carbon::today())
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            ->where(function ($query) use ($warehouse_id, $array_warehouses_id) {
                if ($warehouse_id !== 0) {
                    return $query->where('warehouse_id', $warehouse_id);
                } else {
                    return $query->whereIn('warehouse_id', $array_warehouses_id);
                }
            })
            ->join('currencies as source_currency', 'purchases.currency_id', '=', 'source_currency.id')
            ->join('currencies as target_currency', 'target_currency.id', '=', DB::raw($default_currency->id))
            ->select(

                DB::raw('ROUND(SUM(GrandTotal  / COALESCE(source_currency.rate, 1) * COALESCE(target_currency.rate, 1)),2) as total')
            )
            ->first();

        $data['today_purchases'] = number_format($data_today_purchases->total ?? 0, 2);

        //------------------------- return_purchases

        $data_return_purchases = PurchaseReturn::where('purchase_returns.deleted_at', '=', null)
            ->where('purchase_returns.date', \Carbon\Carbon::today())
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            ->where(function ($query) use ($warehouse_id, $array_warehouses_id) {
                if ($warehouse_id !== 0) {
                    return $query->where('warehouse_id', $warehouse_id);
                } else {
                    return $query->whereIn('warehouse_id', $array_warehouses_id);
                }
            })
            ->join('currencies as source_currency', 'purchase_returns.currency_id', '=', 'source_currency.id')
            ->join('currencies as target_currency', 'target_currency.id', '=', DB::raw($default_currency->id))
            ->select(

                DB::raw('ROUND(SUM(GrandTotal  / COALESCE(source_currency.rate, 1) * COALESCE(target_currency.rate, 1)),2) as total')
            )
            ->first();


        $data['return_purchases'] = number_format($data_return_purchases->total ?? 0, 2);

        $last_sales = [];

        //last sales
        $Sales = Sale::with('details', 'people', 'warehouse')->where('deleted_at', '=', null)
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })
            ->where(function ($query) use ($warehouse_id, $array_warehouses_id) {
                if ($warehouse_id !== 0) {
                    return $query->where('warehouse_id', $warehouse_id);
                } else {
                    return $query->whereIn('warehouse_id', $array_warehouses_id);
                }
            })
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        foreach ($Sales as $Sale) {
            $item_sale['id'] = $Sale['id'];
            $item_sale['Ref'] = $Sale['Ref'];
            $item_sale['statut'] = $Sale['statut'];
            $item_sale['client_name'] = $Sale['people'] ? $Sale['people']['name'] : "Stakeholder Deleted";
            $item_sale['warehouse_name'] = $Sale['warehouse']['name'];
            $item_sale['GrandTotal'] =
                // CurrencyService::getCalculatedCurrency(
                $Sale['GrandTotal']
                // , $Sale['currency_id']) 
                . ' ' . Currency::find($Sale['currency_id'])->code;
            // $item_sale['paid_amount'] =
            // CurrencyService::getCalculatedCurrency(
            $last_sales[] = $item_sale;
        }

        return response()->json([
            'products' => $top_products,
            'stock_alert' => $stock_alert,
            'report' => $data,
            'last_sales' => $last_sales,
        ]);
    }







    //----------------- Payment Chart js -----------------------\\

    public function Payment_chart($warehouse_id, $array_warehouses_id)
    {
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');

        // Build an array of the dates we want to show, oldest first
        $dates = collect();
        foreach (range(-6, 0) as $i) {
            $date = Carbon::now()->addDays($i)->format('Y-m-d');
            $dates->put($date, 0);
        }

        $date_range = \Carbon\Carbon::today()->subDays(6);

        // Get Received Money
        $received_money = PeopleStatement::where('debit_or_credit', 'ReceiveMoney')
            ->where('date', '>=', $date_range)
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('user_id', Auth::user()->id);
                }
            })
            ->where(function ($query) use ($warehouse_id, $array_warehouses_id) {
                if ($warehouse_id !== 0) {
                    return $query->where('warehouse_id', $warehouse_id);
                } else {
                    return $query->whereIn('warehouse_id', $array_warehouses_id);
                }
            })
            ->groupBy(DB::raw("DATE_FORMAT(date, '%Y-%m-%d')"), 'currency_id')
            ->orderBy('date', 'asc')
            ->select(
                DB::raw("DATE_FORMAT(date, '%Y-%m-%d') as date"),
                DB::raw('SUM(amount) AS count'),
                'currency_id'
            )
            ->get();

        $received_money = $this->array_Currency_check_numeric_values($received_money);

        // Get Sent Money
        $sent_money = PeopleStatement::where('debit_or_credit', 'PayMoney')
            ->where('date', '>=', $date_range)
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('user_id', Auth::user()->id);
                }
            })
            ->where(function ($query) use ($warehouse_id, $array_warehouses_id) {
                if ($warehouse_id !== 0) {
                    return $query->where('warehouse_id', $warehouse_id);
                } else {
                    return $query->whereIn('warehouse_id', $array_warehouses_id);
                }
            })
            ->groupBy(DB::raw("DATE_FORMAT(date, '%Y-%m-%d')"), 'currency_id')
            ->orderBy('date', 'asc')
            ->select(
                DB::raw("DATE_FORMAT(date, '%Y-%m-%d') as date"),
                DB::raw('SUM(amount) AS count'),
                'currency_id'
            )
            ->get();

        $sent_money = $this->array_Currency_check_numeric_values($sent_money);

        // Merge and Prepare Data
        $paymen_received = $this->array_merge_numeric_values($received_money);
        $payment_sent = $this->array_merge_numeric_values($sent_money);

        $dates_received = $dates->merge($paymen_received);
        $dates_sent = $dates->merge($payment_sent);

        $data_received = [];
        $data_sent = [];
        $days = [];

        foreach ($dates_received as $key => $value) {
            $data_received[] = $value;
            $days[] = $key;
        }

        foreach ($dates_sent as $key => $value) {
            $data_sent[] = $value;
        }

        return response()->json([
            'payment_sent' => $data_sent,
            'payment_received' => $data_received,
            'days' => $days,
        ]);
    }


    //----------------- array merge -----------------------\\

    public function array_merge_numeric_values()
    {
        $arrays = func_get_args();
        $merged = array();
        foreach ($arrays as $array) {
            foreach ($array as $key => $value) {
                if (!is_numeric($value)) {
                    continue;
                }
                if (!isset($merged[$key])) {
                    $merged[$key] = $value;
                } else {
                    $merged[$key] += $value;
                }
            }
        }
        return $merged;
    }


    public function array_Currency_check_numeric_values($values)
    {

        $dataArray = []; // Create an empty array to store the results

        foreach ($values as $sale) {
            $data = [];
            $data[$sale->date]['currency_id'] = $sale->currency_id;
            $data[$sale->date]['date'] = $sale->date;
            $data[$sale->date]['count'] = $sale->count;

            // Append the data for this sale to the array
            $dataArray[] = $data;
        }

        $dates = collect();
        $dates = $dates->merge($dataArray);
        $counts = [];

        foreach ($dates as $key => $value) {
            if (is_array($value)) {
                // Merge the data with the existing date
                $date = key($value);
                if (isset($counts[$date])) {
                    $counts[$date] += CurrencyService::getCalculatedCurrency($value[$date]['count'], $value[$date]['currency_id']);
                } else {
                    $counts[$date] = CurrencyService::getCalculatedCurrency($value[$date]['count'], $value[$date]['currency_id']);
                }
            } else {
                $counts[$key] = $value;
            }
        }

        return $counts;
    }
}
