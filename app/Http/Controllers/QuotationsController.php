<?php

namespace App\Http\Controllers;

use DB;
use Exception;
use Mpdf\Mpdf;
use Carbon\Carbon;
use App\Models\Imei;
use App\Models\Role;
use App\Models\Unit;
use App\Models\People;
use App\utils\helpers;
use App\Enum\ComboType;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Currency;
use App\Models\SalesIme;
use App\Models\Quotation;
use App\Models\Warehouse;
use App\Models\PosSetting;
use App\Models\SystemBill;
use App\Mail\QuotationMail;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;
use App\Models\UserWarehouse;
use App\Models\ProductVariant;
use App\Models\QuotationDetail;
use App\Services\DateFormatter;
use App\Models\CustomBillSetting;
use App\Models\product_warehouse;
use App\Services\CurrencyService;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\QuotationRequest;
use App\Http\Resources\QuotationResource;
use App\Services\UserAccountWarehouseService;

class QuotationsController extends BaseController
{

    //---------------- GET ALL QUOTATIONS ---------------\\
    public function index(request $request)
    {
        $this->authorizeForUser($request->user('api'), 'view', Quotation::class);
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        $offSet = ($pageStart * $perPage) - $perPage;
        $order = $request->SortField;
        $dir = $request->SortType;
        $param = [
            0 => 'like',
            1 => 'like',
            2 => '=',
            3 => '=',
            4 => '=',
        ];
        $columns = [
            0 => 'Ref',
            1 => 'statut',
            2 => 'people_id',
            3 => 'date',
            4 => 'warehouse_id',
        ];
        $data = array();

        // Check If User Has Permission View  All Records
        $Quotations = Quotation::with('people', 'warehouse')
            ->where('deleted_at', '=', null)
            ->where(function ($query) use ($view_records) {
                if (!$view_records) {
                    return $query->where('user_id', '=', Auth::user()->id);
                }
            })->filter($request, $columns, $param);

        $totalRows = $Quotations->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $Quotations = $Quotations->offset($offSet)
            ->limit($perPage)
            ->orderBy($order, $dir)
            ->get();


        $customers = People::whereNull('deleted_at', )->get();
        $user_auth = auth()->user();
        $warehouses = UserAccountWarehouseService::getWarehouses($user_auth);
        return QuotationResource::collection($Quotations)->additional([
            'totalRows' => $totalRows,
            'customers' => $customers,
            'warehouses' => $warehouses,
        ]);

    }

    //------------ Store new Quotation -------------\\

    public function store(QuotationRequest $request)
    {
        $this->authorizeForUser($request->user('api'), 'create', Quotation::class);

        \DB::transaction(function () use ($request) {
            $validated = $request->validated();
            $validated['user_id'] = Auth::id();
       
            $validated['hijri_date'] = Jalalian::fromDateTime($validated['date'])->format('Y/m/d');
            $order = Quotation::create($validated);

            $data = $validated['details'];

            foreach ($data as $key => $value) {
                $unit = Unit::where('id', $value['sale_unit_id'])->first();
                $product = $value['product_variant_id'] ? ProductVariant::find($value['product_variant_id']) : Product::find($value['product_id']);

                $orderDetails = [
                    'quotation_id' => $order->id,
                    'quantity' => $value['quantity'],
                    'sale_unit_id' => $value['sale_unit_id'],
                    'price' => $value['Net_price'],
                    'TaxNet' => $value['tax_percent'],
                    'tax_method' => $value['tax_method'],
                    'discount' => $value['discount'],
                    'discount_method' => $value['discount_Method'],
                    'product_id' => $value['product_id'],
                    'product_variant_id' => $value['product_variant_id'],
                    'total' => $value['subtotal'],
                    'currency_id' => $value['price_currency_id'],
                    'combo_type' => $product->type_product === 'combo' ? ComboType::COMBO_MAIN : ComboType::SINGLE,
                ];
                // dd($orderDetails);
                QuotationDetail::create($orderDetails);
            }
            
        }, 10);
        $id = Quotation::orderByDesc('id')->value('id');
        return response()->json(['success' => true, 'id' => $id]);
    }

    //------------ Update Quotation -------------\\

    public function update(QuotationRequest $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'update', Quotation::class);


        \DB::transaction(function () use ($request, $id) {
            $validated = $request->validated();
            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $current_Quotation = Quotation::findOrFail($id);

            if (!$view_records) {
                $this->authorizeForUser($request->user('api'), 'check_record', $current_Quotation);
            }

            $old_quotation_details = QuotationDetail::where('quotation_id', $id)->get();
            $new_quotation_details = $request['details'];
            $length = sizeof($new_quotation_details);

            $new_details_id = [];
            foreach ($new_quotation_details as $new_detail) {
                $new_details_id[] = $new_detail['id'];
            }

            $old_detail_id = [];
            foreach ($old_quotation_details as $key => $value) {
                $old_detail_id[] = $value->id;

                // Delete Detail
                if (!in_array($old_detail_id[$key], $new_details_id)) {
                    $QuotationDetail = QuotationDetail::findOrFail($value->id);
                    $QuotationDetail->delete();
                }

            }

            // Update quotation with New request
            foreach ($new_quotation_details as $key => $product_detail) {

                $product = $value['product_variant_id'] ? ProductVariant::find($value['product_variant_id']) : Product::find($value['product_id']);

                $QuoteDetail['quotation_id'] = $id;
                $QuoteDetail['quantity'] = $product_detail['quantity'];
                $QuoteDetail['sale_unit_id'] = $product_detail['sale_unit_id'];
                $QuoteDetail['product_id'] = $product_detail['product_id'];
                $QuoteDetail['product_variant_id'] = $product_detail['product_variant_id'];
                $QuoteDetail['price'] = $product_detail['Net_price'];
                $QuoteDetail['TaxNet'] = $product_detail['tax_percent'];
                $QuoteDetail['tax_method'] = $product_detail['tax_method'];
                $QuoteDetail['discount'] = $product_detail['discount'];
                $QuoteDetail['discount_method'] = $product_detail['discount_Method'];
                $QuoteDetail['total'] = $product_detail['subtotal'];
                $QuoteDetail['currency_id'] = $product_detail['price_currency_id'];
                $QuoteDetail['combo_type'] = $product->type_product === 'combo' ? ComboType::COMBO_MAIN : ComboType::SINGLE;

                if (!in_array($product_detail['id'], $old_detail_id)) {
                    QuotationDetail::Create($QuoteDetail);
                } else {

                    $detail = QuotationDetail::find($product_detail['id']);

                    if ($detail) {
                        $detail->fill($QuoteDetail); // Update attributes
                        $detail->save(); // Save and trigger events
                    }
                }
            }

            $current_Quotation->update($validated);

        }, 10);

        return response()->json(['success' => true]);
    }
    public function changeStatus(Request $request, $id)
    {
        $quotation = Quotation::findOrFail($id);
        $quotation->status = $request->status;
        $quotation->save();
        return response()->json(['success' => true]);
    }

    //------------ Delete Quotation -------------\\

    public function destroy(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'delete', Quotation::class);

        \DB::transaction(function () use ($id, $request) {

            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $Quotation = Quotation::findOrFail($id);

            // Check If User Has Permission view All Records
            if (!$view_records) {
                // Check If User->id === Quotation->id
                $this->authorizeForUser($request->user('api'), 'check_record', $Quotation);
            }
            $Quotation->details()->delete();
            $Quotation->update([ 'deleted_at' => Carbon::now(), ]);

        }, 10);

        return response()->json(['success' => true]);
    }

    //-------------- Delete by selection  ---------------\\

    public function delete_by_selection(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'delete', Quotation::class);

        \DB::transaction(function () use ($request) {

            $role = Auth::user()->roles()->first();
            $view_records = Role::findOrFail($role->id)->inRole('record_view');
            $selectedIds = $request->selectedIds;
            foreach ($selectedIds as $Quotation_id) {
                $Quotation = Quotation::findOrFail($Quotation_id);

                // Check If User Has Permission view All Records
                if (!$view_records) {
                    // Check If User->id === Quotation->id
                    $this->authorizeForUser($request->user('api'), 'check_record', $Quotation);
                }
                $Quotation->details()->delete();
                $Quotation->update([ 'deleted_at' => Carbon::now(), ]);
            }

        }, 10);

        return response()->json(['success' => true]);
    }


    //---------------- Get Details Quotation-----------------\\

    public function show(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'view', Quotation::class);
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        $quotation_data = Quotation::with('details.product.unitSale')
            ->where('deleted_at', '=', null)
            ->findOrFail($id);

        $details = array();

        // Check If User Has Permission view All Records
        if (!$view_records) {
            // Check If User->id === Quotation->id
            $this->authorizeForUser($request->user('api'), 'check_record', $quotation_data);
        }
        $formatedDate = DateFormatter::format($quotation_data->date);

        $quote['Ref'] = $quotation_data->Ref;
        $quote['date'] = $formatedDate;
        $quote['note'] = $quotation_data->notes;
        $quote['statut'] = $quotation_data->statut;
        $quote['discount'] = $quotation_data->discount;
        $quote['discount_symbol'] = $quotation_data->discount_symbol;
        $quote['shipping'] = $quotation_data->shipping;
        $quote['currency'] = CurrencyService::getStoredCurrency($quotation_data->currency_id);
        $quote['tax_rate'] = $quotation_data->tax_rate;
        $quote['TaxNet'] = $quotation_data->TaxNet;
        $quote['client_name'] = $quotation_data['people']->name;
        $quote['client_phone'] = $quotation_data['people']->phone;
        $quote['client_adr'] = $quotation_data['people']->address;
        $quote['client_email'] = $quotation_data['people']->email;
        // $quote['client_tax'] = $quotation_data['client']->tax_number;
        $quote['warehouse'] = $quotation_data['warehouse']->name;
        $quote['GrandTotal'] = number_format($quotation_data['GrandTotal'], 2, '.', '');
        $quote['currency'] = CurrencyService::getStoredCurrency($quotation_data->currency_id);

        $quotation_data['details'] = $quotation_data['details']->filter(function ($detail) {
            return $detail['combo_type'] !== ComboType::COMBO_SUB;
        });

        foreach ($quotation_data['details'] as $detail) {

            //check if detail has sale_unit_id Or Null
            if ($detail->sale_unit_id !== null) {
                $unit = Unit::where('id', $detail->sale_unit_id)->first();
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

            } else {
                $data['code'] = $detail['product']['code'];
            }

            $data['quantity'] = $detail->quantity;
            $data['total'] = $detail->price;
            $data['name'] = $detail['product']['name'];
            $data['price'] = $detail->price;
            $data['unit_sale'] = $unit->ShortName;
            $data['currency'] = CurrencyService::getStoredCurrency($detail->currency_id);

            if ($detail->discount_method == '2') {
                $data['DiscountNet'] = $detail->discount;
            } else {
                $data['DiscountNet'] = $detail->price * $detail->discount / 100;
            }

            $tax_price = $detail->TaxNet * (($detail->price) - $data['DiscountNet']) / 100;
            $data['Unit_price'] = $detail->price;
            $data['discount'] = $detail->discount;

            if ($detail->tax_method == '1') {
                $data['Net_price'] = $detail->price - $data['DiscountNet'];
                $data['taxe'] = $tax_price;
            } else {
                $data['Net_price'] = ($detail->price - $data['DiscountNet'] / (($detail->TaxNet / 100) + 1));
                $data['taxe'] = $detail->price - $data['Net_price'] - $data['DiscountNet'];
            }

            $data['is_imei'] = $detail['product']['is_imei'];
            $data['imei_number'] = $detail->imei_number;

            $details[] = $data;
        }

        $company = Setting::where('deleted_at', '=', null)->first();

        return response()->json([
            'quote' => $quote,
            'details' => $details,
            'company' => $company,
        ]);

    }



    //---------------- Quotation PDF ---------------\\

    public function Quotation_pdf(Request $request, $id)
    {

        $details = array();
        $helpers = new helpers();
        $Quotation = Quotation::with('details.product.unitSale', 'currency')
            ->where('deleted_at', '=', null)
            ->findOrFail($id);
        $formatedDate = DateFormatter::format($Quotation->date);
        $quote['client_name'] = $Quotation['people']->name;
        $quote['client_phone'] = $Quotation['people']->phone;
        $quote['client_adr'] = $Quotation['people']->address;
        $quote['client_email'] = $Quotation['people']->email;
        // $quote['client_tax'] = $Quotation['people']->tax_number;
        $quote['TaxNet'] = number_format($Quotation->TaxNet, 2, '.', '');
        $quote['discount'] = number_format($Quotation->discount, 2, '.', '');
        $quote['shipping'] = number_format($Quotation->shipping, 2, '.', '');
        $quote['currency'] = CurrencyService::getStoredCurrency($Quotation->currency_id);
        $quote['statut'] = $Quotation->statut;
        $quote['Ref'] = $Quotation->Ref;
        $quote['date'] = $formatedDate;
        $quote['GrandTotal'] = number_format($Quotation->GrandTotal, 2, '.', '');

        $detail_id = 0;

        $Quotation['details'] = $Quotation['details']->filter(function ($detail) {
            return $detail['combo_type'] !== ComboType::COMBO_SUB;
        });

        foreach ($Quotation['details'] as $detail) {

            //check if detail has sale_unit_id Or Null
            if ($detail->sale_unit_id !== null) {
                $unit = Unit::where('id', $detail->sale_unit_id)->first();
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
            } else {
                $data['code'] = $detail['product']['code'];
            }

            $data['detail_id'] = $detail_id += 1;
            $data['quantity'] = number_format($detail->quantity, 2, '.', '');
            $data['total'] = number_format($detail->price, 2, '.', '');
            $data['name'] = $detail['product']['name'];
            $data['unitSale'] = $unit->ShortName;
            $data['price'] = number_format($detail->price, 2, '.', '');

            if ($detail->discount_method == '2') {
                $data['DiscountNet'] = number_format($detail->discount, 2, '.', '');
            } else {
                $data['DiscountNet'] = number_format($detail->price * $detail->discount / 100, 2, '.', '');
            }

            $tax_price = $detail->TaxNet * (($detail->price - $data['DiscountNet']) / 100);
            $data['Unit_price'] = number_format($detail->price, 2, '.', '');
            $data['discount'] = number_format($detail->discount, 2, '.', '');

            if ($detail->tax_method == '1') {
                $data['Net_price'] = $detail->price - $data['DiscountNet'];
                $data['taxe'] = number_format($tax_price, 2, '.', '');
            } else {
                $data['Net_price'] = ($detail->price - $data['DiscountNet']) / (($detail->TaxNet / 100) + 1);
                $data['taxe'] = number_format($detail->price - $data['Net_price'] - $data['DiscountNet'], 2, '.', '');
            }

            $data['is_imei'] = $detail['product']['is_imei'];
            $data['imei_number'] = $detail->imei_number;
            $data['code'] = CurrencyService::getStoredCurrency($detail->currency_id);

            $details[] = $data;
        }

        $settings = Setting::where('deleted_at', '=', null)->first();
        $symbol = $Quotation->currency->code;
        $Html = view('pdf.quotation_pdf', [
            'symbol' => $symbol,
            'setting' => $settings,
            'quote' => $quote,
            'details' => $details,
        ])->render();


        $mpdf = new Mpdf();
        $mpdf->WriteHTML($Html);

        $mpdf->Output('quotation.pdf', 'D');


    }

    //---------------- Show Form Create Quotation ---------------\\

    public function create(Request $request)
    {

        $this->authorizeForUser($request->user('api'), 'create', Quotation::class);

        $user_auth = auth()->user();

        $moneyAccounts = UserAccountWarehouseService::getMoneyAccounts($user_auth);

        $clients = People::where('deleted_at', '=', null)->get(['id', 'name']);
        $settings = Setting::where('deleted_at', '=', null)->first();
        $stripe_key = config('app.STRIPE_KEY');

        $warehouses = UserAccountWarehouseService::getWarehouses($user_auth);

        if ($user_auth->default_warehouse) {
            if (Warehouse::where('id',  $user_auth->default_warehouse)->whereNull('deleted_at')->first()) {
                $defaultWarehouse =  $user_auth->default_warehouse;
            } else {
                $defaultWarehouse = '';
            }
        } else {
            $defaultWarehouse = '';
        }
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
            'stripe_key' => $stripe_key,
            'clients' => $clients,
            'defaultWarehouse' => $defaultWarehouse,
            'defaultClient' => $defaultClient,
            'is_imei_sat' => $settings->is_imei_sat,
            'is_expiry_sat' => $settings->is_expiryDate_set,
            'systemBill' => $system_bill->count() > 0 ? $system_bill[0] : 0,
            'is_averageCostVisible' => $user_auth->is_averageCostVisible,
            'is_billProfitVisible' => $user_auth->is_billProfitVisible,
            'is_negative_warehouse' => $settings->is_negative_warehouse,
            'warehouses' => $warehouses,
            'currency_id' => Currency::where('default_currency', true)->first()->id,
            'moneyAccounts' => $moneyAccounts
        ]);
    }
    //comment

    //------------- Show Form Edit Quotation -----------\\

    public function edit(Request $request, $id)
    {

        $this->authorizeForUser($request->user('api'), 'update', Quotation::class);
        $role = Auth::user()->roles()->first();
        $view_records = Role::findOrFail($role->id)->inRole('record_view');
        $Quotation = Quotation::with('details.product.unitSale')
            ->where('deleted_at', '=', null)
            ->findOrFail($id);
        $details = array();
        // Check If User Has Permission view All Records
        if (!$view_records) {
            // Check If User->id === Quotation->id
            $this->authorizeForUser($request->user('api'), 'check_record', $Quotation);
        }

        $currencies = Currency::all();

        if ($Quotation->people_id) {
            if (
                People::where('id', $Quotation->people_id)
                    ->where('deleted_at', '=', null)
                    ->first()
            ) {
                $quote['people_id'] = $Quotation->people_id;
            } else {
                $quote['people_id'] = '';
            }
        } else {
            $quote['people_id'] = '';
        }

        if ($Quotation->warehouse_id) {
            if (
                Warehouse::where('id', $Quotation->warehouse_id)
                    ->where('deleted_at', '=', null)
                    ->first()
            ) {
                $quote['warehouse_id'] = $Quotation->warehouse_id;
            } else {
                $quote['warehouse_id'] = '';
            }
        } else {
            $quote['warehouse_id'] = '';
        }
        $quotation_currency = $Quotation->currency_id;

        $onlyfilteredCurrency = array_filter($currencies->toArray(), function ($currency) use ($quotation_currency) {
            return $currency['id'] == $quotation_currency;
        });

        $quote['totalCurrencyId'] = key($onlyfilteredCurrency);

        $quote['date'] = $Quotation->date;
        $quote['tax_rate'] = $Quotation->tax_rate;
        $quote['discount'] = $Quotation->discount;
        $quote['GrandTotal'] = $Quotation->GrandTotal;
        $quote['discount_symbol'] = $Quotation->discount_symbol;
        $quote['shipping'] = $Quotation->shipping;
        $quote['statut'] = $Quotation->statut;
        $quote['notes'] = $Quotation->notes;
        $quote['currency'] = CurrencyService::getStoredCurrency($Quotation->currency_id);
        $detail_id = 0;

        $Quotation['details'] = $Quotation['details']->filter(function ($detail) {
            return $detail['combo_type'] !== ComboType::COMBO_SUB;
        });

        foreach ($Quotation['details'] as $detail) {
            if ($detail->sale_unit_id !== null) {
                $unit = Unit::where('id', $detail->sale_unit_id)->first();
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
                    ->where('warehouse_id', $Quotation->warehouse_id)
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
                    ->where('deleted_at', '=', null)->where('warehouse_id', $Quotation->warehouse_id)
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
            $data['total'] = $detail->total;
            $data['name'] = $detail['product']['name'];
            $data['is_imei_sat'] = $detail['product']['is_imei'];
            $data['quantity'] = $detail->quantity;
            $data['qte_copy'] = $detail->quantity;
            $data['etat'] = 'current';
            $data['unitSale'] = $unit->ShortName;
            $data['sale_unit_id'] = $unit->id;
            $detail_currency = $detail->currency_id;
            $detail_currency_price = $detail->currency_id;
            $data['price_currency_id'] = $detail->currency_id;

            $filteredCurrency = array_filter($currencies->toArray(), function ($currency) use ($detail_currency) {
                return $currency['id'] == $detail_currency;
            });


            $filteredCurrencyPrice = array_filter($currencies->toArray(), function ($currency) use ($detail_currency_price) {
                return $currency['id'] == $detail_currency_price;
            });
            $productCurrency = Product::where('id', $detail->product_id)->value('price_currency_id');
            $filteredCurrencyPriceProduct = array_filter($currencies->toArray(), function ($currency) use ($productCurrency) {
                return $currency['id'] == $productCurrency;
            });



            $data['currentIndex'] = key($filteredCurrency);
            $data['currentIndexPrice'] = key($filteredCurrencyPrice);

            $data['fixed_currency_index'] = key($filteredCurrencyPriceProduct);

            $data['is_imei'] = $detail['product']['is_imei'];


            if ($detail['product']['is_imei']) {


                $imei_ids = SalesIme::where('sale_detail_id', $detail->id)->pluck('imei_id');

                $data['imeis'] = Imei::whereIn('id', $imei_ids)->select('id', 'imei_number')->get();

            }

            $data['imei_number'] = $detail->imei_number;

            if ($detail->discount_method == '2') {
                $data['DiscountNet'] = $detail->discount;
            } else {
                // $data['DiscountNet'] = $detail->price * $detail->discount / 100;
                $data['DiscountNet'] = $detail->discount;
            }

            $tax_price = $detail->TaxNet * (($detail->price - $data['DiscountNet']) / 100);
            $data['Unit_price'] = $detail->price;
            $data['fix_price'] = $detail['product']['price'];
            $data['tax_percent'] = $detail->TaxNet;
            $data['tax_method'] = $detail->tax_method;
            $data['discount'] = $detail->discount;
            $data['discount_Method'] = $detail->discount_method;

            if ($detail->tax_method == '1') {
                $data['Net_price'] = $detail->price;
                $data['taxe'] = $tax_price;
                $data['subtotal'] = ($data['Net_price'] * $data['quantity']) + ($tax_price * $data['quantity']);
            } else {
                $data['Net_price'] = $detail->price;
                $data['taxe'] = $detail->price - $data['Net_price'] - $data['DiscountNet'];
                $data['subtotal'] = ($data['Net_price'] * $data['quantity']) + ($tax_price * $data['quantity']);
            }

            $selected_unit_id = Product::where('id', $detail->product_id)->first()->unit_id;

            $selectedUnits = Unit::where('id', '=', $selected_unit_id)->orWhere('base_unit', '=', $selected_unit_id)->get();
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
            $data['currentUnits'] = json_decode(json_encode($relatedUnits));

            $details[] = $data;
        }

        $user_auth = auth()->user();
        if ($user_auth->is_all_warehouses) {
            $warehouses = Warehouse::where('deleted_at', '=', null)->get(['id', 'name']);
        } else {
            $warehouses_id = UserWarehouse::where('user_id', $user_auth->id)->pluck('warehouse_id')->toArray();
            $warehouses = Warehouse::where('deleted_at', '=', null)->whereIn('id', $warehouses_id)->get(['id', 'name']);
        }

        $clients = People::where('deleted_at', '=', null)->get(['id', 'name']);
        $settings = Setting::first();
        return response()->json([
            'details' => $details,
            'quote' => $quote,
            'clients' => $clients,
            'warehouses' => $warehouses,
            'currencies' => $currencies,
            'is_imei_sat' => $settings->is_imei_sat,
        ]);
    }


    public function Print_Invoice_Quotation(Request $request, $id)
    {

        $helpers = new helpers();
        $details = array();

        $quotation = Quotation::with('details.product.unitSale', 'user:id,firstname')
            ->where('deleted_at', '=', null)
            ->findOrFail($id);
        $formatedDate=DateFormatter::format($quotation->date);

        $item['id'] = $quotation->id;
        $item['Ref'] = $quotation->Ref;
        $item['date'] = $formatedDate;
        $item['user'] = $quotation->user->firstname;
        $item['discount'] = $quotation->discount;
        $item['shipping'] = $quotation->shipping;
        $item['taxe'] = $quotation->TaxNet;
        $item['tax_rate'] = $quotation->tax_rate;
        $item['client_name'] = $quotation['people']->name;
        $item['client_phone'] = $quotation['people']->phone;
        $item['client_address'] = $quotation['people']->address;
        $item['currency'] = Currency::where('id', $quotation->currency_id)->first()->code;
        $item['GrandTotal'] = $quotation->GrandTotal;


        $currencies = Currency::all();

        $quotation['details'] = $quotation['details']->filter(function ($detail) {
            return $detail['combo_type'] !== ComboType::COMBO_SUB;
        });

        
        foreach ($quotation['details'] as $detail) {

            if ($detail->sale_unit_id !== null) {
                $unit = Unit::where('id', $detail->sale_unit_id)->first();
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
            $data['total'] = $detail->price;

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
        $warehouse = Warehouse::where('id', $quotation->warehouse_id)->first();


        // dd($warehouse);
        $system_bill = SystemBill::all();

        return response()->json([
            'symbol' => $symbol,
            'setting' => $settings,
            'pos_settings' => $pos_settings,
            'custom_bill_settings' => $custom_bill_settings,
            'qouta' => $item,
            'details' => $details,
            'systemBill' => $system_bill->count() > 0 ? $system_bill[0] : 0,
            'warehouse' => $warehouse,
        ]);
    }


}

