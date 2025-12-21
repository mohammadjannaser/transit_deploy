<?php


use App\Http\Controllers\ReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
 */




Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

//--------------------------- Reset Password  ---------------------------

Route::group([
    'prefix' => 'password',
], function () {
    Route::post('create', 'PasswordResetController@create');
    Route::post('reset', 'PasswordResetController@reset');
});

Route::post('getAccessToken', 'AuthController@getAccessToken');
Route::middleware(['auth:api', 'Is_Active'])->group(function () {



    Route::get("dashboard_data", "DashboardController@dashboard_data");

    //-------------------------- Clear Cache ---------------------------

    Route::post("payment", "PaymentsController@payment");

    //-------------------------- Payments ---------------------------

    Route::get("clear_cache", "SettingsController@Clear_Cache");

    //-------------------------- set_default_currency ---------------------------
    Route::get("set_default_currency", "SettingsController@set_default_currency");

    // -----------------------------get currency ---------------------
    Route::get("getCurrency", "SettingsController@getCurrency");
    Route::get("getCurrencyCustomizer", "SettingsController@getCurrencyCustomizer");


    // -----------------------------create currency changer ---------------------
    Route::post("createCurrencyChanger", "SettingsController@createCurrencyChanger");

    // -----------------------------delete currency changer ---------------------
    Route::get("clearCurrentRate", "SettingsController@clearCurrentRate");

    //-------------------------- Reports ---------------------------
    // report/clientReceivable
    Route::get("report/client", "ReportController@Client_Report");
    Route::get("report/clientReceivable", "ReportController@Client_Receivable");

    Route::get("report/client/{id}", "ReportController@Client_Report_detail");
    Route::get("report/client_sales", "ReportController@Sales_Client");
    Route::get("report/client_returns", "ReportController@Returns_Client");
    Route::get("report/generateStatementWithBalance/{id}", "ReportController@generateStatementWithBalanceCustomer");
    Route::get("report/product_sales_report_customer/{id}", "ReportController@product_sales_report_customer");

    Route::get("report/client_payments", "ReportController@Payments_Client");
    Route::get("report/client_quotations", "ReportController@Quotations_Client");
    Route::get("report/providerPayableAmount", "ReportController@ProvidersPayable_Report");

    Route::get("report/productWarehouseStatement", "ReportController@ProductWarehouseStatement");
    Route::get("report/moneyAccountStatementReport", "ReportController@moneyAccountStatementReport");

    Route::get("report/provider", "ReportController@Providers_Report");
    Route::get("report/provider/{id}", "ReportController@Provider_Report_detail");
    Route::get("report/provider_purchases", "ReportController@Purchases_Provider");
    Route::get("report/provider_returns", "ReportController@Returns_Provider");
    Route::get("report/product_purchase_report_supplier/{id}", "ReportController@product_purchase_report_supplier");

    Route::get("report/provider_payments", "ReportController@Payments_Provider");
    Route::get("report/sales", "ReportController@Report_Sales");
    Route::get("report/purchases", "ReportController@Report_Purchases");
    Route::get("report/get_last_sales", "ReportController@Get_last_Sales");
    Route::get("report/stock_alert", "ReportController@Products_Alert");
    Route::get("report/payment_chart", "ReportController@Payment_chart");
    Route::get("report/warehouse_report", "ReportController@Warehouse_Report");
    Route::get("report/sales_warehouse", "ReportController@Sales_Warehouse");
    // Route::get("report/billableExpense_Warehouse", "ReportController@billableExpense_Warehouse");
    Route::get("report/quotations_warehouse", "ReportController@Quotations_Warehouse");
    Route::get("report/returns_sale_warehouse", "ReportController@Returns_Sale_Warehouse");
    Route::get("report/purchase_warehouse", "ReportController@Purchase_Warehouse");
    Route::get("report/returns_purchase_warehouse", "ReportController@Returns_Purchase_Warehouse");
    Route::get("report/expenses_warehouse", "ReportController@Expenses_Warehouse");
    Route::get("report/warhouse_count_stock", "ReportController@Warhouse_Count_Stock");
    Route::get("report/report_today", "ReportController@report_today");
    Route::get("report/count_quantity_alert", "ReportController@count_quantity_alert");
    Route::get("report/profit_and_loss", "ReportController@ProfitAndLoss");
    Route::get("report/profit_call", "ReportController@profit_call");
    Route::get("report/profit_moving_avg_cost", "ReportController@profit_moving_avg_cost");
    Route::get("report/asset_call", "ReportController@asset_call");

    Route::get("report/report_dashboard", "ReportController@report_dashboard");
    Route::get("report/top_products", "ReportController@report_top_products");
    Route::get("report/top_customers", "ReportController@report_top_customers");
    Route::get("report/product_report", "ReportController@product_report");
    Route::get("report/expenseProductReport", "ReportController@expenseProductReport");
    Route::get("report/sale_products_details", "ReportController@sale_products_details");
    Route::get("report/product_sales_report", "ReportController@product_sales_report");
    Route::get("report/product_purchases_report", "ReportController@product_purchases_report");

    Route::get("report/users", "ReportController@users_Report");
    Route::get("report/stock", "ReportController@stock_Report");
    Route::get("report/get_sales_by_user", "ReportController@get_sales_by_user");
    Route::get("report/get_quotations_by_user", "ReportController@get_quotations_by_user");
    Route::get("report/get_sales_return_by_user", "ReportController@get_sales_return_by_user");
    Route::get("report/get_purchases_by_user", "ReportController@get_purchases_by_user");
    Route::get("report/get_purchase_return_by_user", "ReportController@get_purchase_return_by_user");
    Route::get("report/get_transfer_by_user", "ReportController@get_transfer_by_user");
    Route::get("report/get_adjustment_by_user", "ReportController@get_adjustment_by_user");

    Route::get("report/get_sales_by_product", "ReportController@get_sales_by_product");
    Route::get("report/get_quotations_by_product", "ReportController@get_quotations_by_product");
    Route::get("report/get_sales_return_by_product", "ReportController@get_sales_return_by_product");
    Route::get("report/get_purchases_by_product", "ReportController@get_purchases_by_product");
    Route::get("report/get_purchase_return_by_product", "ReportController@get_purchase_return_by_product");
    Route::get("report/get_transfer_by_product", "ReportController@get_transfer_by_product");
    Route::get("report/get_adjustment_by_product", "ReportController@get_adjustment_by_product");
    Route::get("report/client_pdf/{id}", "ReportController@download_report_client_pdf");
    Route::get("report/provider_pdf/{id}", "ReportController@download_report_provider_pdf");
    Route::get("report/expire_products", "ReportController@get_products_with_expire_date");

    Route::get("report/purchase_expire_products", "ReportController@get_purchase_with_expire_date");
    Route::get("report/expense_report", "ReportController@expense_report");
    Route::get("report/moneyTransferReport", "ReportController@moneyTransferReport");

    //!added by haroon for soon expiry products
    Route::get("report/expire_soon_products", "ReportController@get_products_soon_to_expire");
    Route::get("roznamcha", "RoznamchaController");





    Route::get('/owners','PeopleController@getOwners');

    //------------------------------Employee------------------------------------\\

    Route::get('employees', 'PeopleController@getEmployees');
    Route::get('employees/{id}/edit', 'PeopleController@edit');
    Route::post('employee/update/{id}', 'PeopleController@updateEmployee');
    Route::get('employees/{id}', 'PeopleController@show');
    Route::delete('employees/{id}', 'PeopleController@destroy');
    Route::post('employee/update/{id}', 'PeopleController@update');
    Route::get('employee/createEmployee', 'PeopleController@create');
    Route::post('employees/delete/by_selection', 'PeopleController@delete_by_selection');
    Route::post('pay_or_generate_salary', "PeopleStatementController@pay_or_generate_salary");
  

    //---------------------- POS (point of sales) ----------------------\\
    //------------------------------------------------------------------\\

    Route::post('pos/create_pos', 'PosController@CreatePOS');
    Route::get('pos/get_products_pos', 'PosController@GetProductsByParametre');
    Route::get('pos/data_create_pos', 'PosController@GetELementPos');

    //------------------------------- PRODUCTS --------------------------\\
    //------------------------------------------------------------------\\
    Route::apiResource('/serviceProducts', 'ServiceProductController');

    Route::resource('products', 'ProductsController');
    Route::post('products/import/csv', 'ProductsController@import_products');
    Route::get('get_Products_by_warehouse/{id}', 'ProductsController@Products_by_Warehouse');
    Route::get('get_product_detail/{id}', 'ProductsController@Get_Products_Details');
    Route::get('get_products_stock_alerts', 'ProductsController@Products_Alert');
    Route::get('barcode_create_page', 'ProductsController@Get_element_barcode');
    Route::post('products/delete/by_selection', 'ProductsController@delete_by_selection');
    Route::get('allProducts','ProductsController@allProducts');


    //------------------------------- Category --------------------------\\
    //------------------------------------------------------------------\\

    Route::resource('categories', 'CategorieController');
    Route::post('categories/delete/by_selection', 'CategorieController@delete_by_selection');

    //------------------------------- Units --------------------------\\
    //------------------------------------------------------------------\\

    Route::resource('units', 'UnitsController');
    Route::get('get_sub_units_by_base', 'UnitsController@Get_Units_SubBase');
    Route::get('get_units', 'UnitsController@Get_sales_units');

    //------------------------------- Brands--------------------------\\
    //------------------------------------------------------------------\\
    Route::resource('brands', 'BrandsController');
    Route::post('brands/delete/by_selection', 'BrandsController@delete_by_selection');

    //------------------------------- Currencies --------------------------\\
    //------------------------------------------------------------------\\

    Route::resource('currencies', 'CurrencyController');
    Route::post('currencies/delete/by_selection', 'CurrencyController@delete_by_selection');
    Route::post('changeCurrentCurrency', 'CurrencyController@changeCurrentCurrency');



    //------------------------------- WAREHOUSES --------------------------\\

    Route::resource('warehouses', 'WarehouseController');
    Route::get('getWarehouses', 'WarehouseController@getWarehouses');
    Route::post('warehouses/delete/by_selection', 'WarehouseController@delete_by_selection');

    //------------------------------- PURCHASES --------------------------\\
    //------------------------------------------------------------------\\

    Route::resource('purchases', 'PurchasesController');
    Route::post('purchase_send_email', 'PurchasesController@Send_Email');
    Route::post('purchase_send_sms', 'PurchasesController@Send_SMS');
    Route::post('purchases_delete_by_selection', 'PurchasesController@delete_by_selection');
    Route::get('get_Products_by_purchase/{id}', 'PurchasesController@get_Products_by_purchase');

 
    //-------------------------------  Sales --------------------------\\
    //------------------------------------------------------------------\\

    Route::resource('sales', 'SalesController');
    Route::get('get_identifiers_api', 'ProductsController@getIdentifierApi');
    Route::get('unique_product_identifiers_columns', 'ProductsController@IdentifierColumns');

    Route::post('/generate-pdf', 'InvoiceController@generatePDF');

    Route::get('get_shasi_for_sale', 'SalesController@getShasiForSale');
    Route::get('transfers/get_imie_for_transfer', 'TransferController@getImeiForTransfer');
    Route::get('transfers/get_shasi_for_transfer', 'TransferController@getShasiForTransfer');

    Route::get('get_imei_for_purchase_return', 'PurchasesReturnController@getImeiPurchaseReturn');
    Route::get('get_shasi_for_purchase_return', 'PurchasesReturnController@getShasiPurchaseReturn');
    Route::get('get_imei_for_sale_return', 'SalesReturnController@getImeiSalesReturn');
    Route::get('get_shasi_for_sale_return', 'SalesReturnController@getShasiSalesReturn');

    Route::post('sales_send_email', 'SalesController@Send_Email');
    Route::post('sales_send_sms', 'SalesController@Send_SMS');
    Route::post('sales_delete_by_selection', 'SalesController@delete_by_selection');
    Route::get('get_customer_previous_due/{id}', 'SalesController@customer_due');

    //-------------------------------  Shipments --------------------------\\

    //------------------------------------------------------------------\\

    Route::resource('shipments', 'ShipmentController');

    Route::resource('/customNotifications', 'CustomerNotificationController');

    //------------------------------- Expenses --------------------------\\
    //------------------------------------------------------------------\\

    Route::resource('expenses', 'ExpensesController');
    Route::post('expenses_delete_by_selection', 'ExpensesController@delete_by_selection');


    //------------------------------- Expenses Category--------------------------\\
    //------------------------------------------------------------------\\

    Route::resource('expenses_category', 'CategoryExpenseController');
    Route::post('expenses_category_delete_by_selection', 'CategoryExpenseController@delete_by_selection');


    //------------------------------- Quotations --------------------------\\
    //------------------------------------------------------------------\\
    Route::resource('quotations', 'QuotationsController');
    Route::post('quotations_send_email', 'QuotationsController@SendEmail');
    Route::post('quotations_send_sms', 'QuotationsController@Send_SMS');
    Route::post('quotations_delete_by_selection', 'QuotationsController@delete_by_selection');
    Route::post('change_status_quotation/{id}', 'QuotationsController@changeStatus');

    //------------------------------- Sales Return --------------------------\\
    //------------------------------------------------------------------\\

    Route::resource('returns/sale', 'SalesReturnController');
    Route::post('returns/sale/delete/by_selection', 'SalesReturnController@delete_by_selection');
    Route::get('returns/sale/create_sell_return/{id}', 'SalesReturnController@create_sell_return');
    Route::get('returns/sale/edit_sell_return/{id}/{sale_id}', 'SalesReturnController@edit_sell_return');

    //------------------------------- Purchases Return --------------------------\\
    //------------------------------------------------------------------\\

    Route::resource('returns/purchase', 'PurchasesReturnController');
    Route::post('returns/purchase/send/email', 'PurchasesReturnController@Send_Email');
    Route::post('returns/purchase/send/sms', 'PurchasesReturnController@Send_SMS');
    Route::get('returns/purchase/payment/{id}', 'PurchasesReturnController@Payment_Returns');
    Route::post('returns/purchase/delete/by_selection', 'PurchasesReturnController@delete_by_selection');
    Route::get('returns/purchase/create_purchase_return/{id}', 'PurchasesReturnController@create_purchase_return');
    Route::get('returns/purchase/edit_purchase_return/{id}/{purchase_id}', 'PurchasesReturnController@edit_purchase_return');

   
    //------------------------------- Adjustments --------------------------\\
    //------------------------------------------------------------------\\

    Route::resource('adjustments', 'AdjustmentController');
    Route::get('adjustments/detail/{id}', 'AdjustmentController@Adjustment_detail');
    Route::post('adjustments/delete/by_selection', 'AdjustmentController@delete_by_selection');

    //------------------------------- Transfers --------------------------\\
    //--------------------------------------------------------------------\\
    Route::resource('transfers', 'TransferController');
    Route::post('transfers/delete/by_selection', 'TransferController@delete_by_selection');
    //!added by haroon
    //------------------------------- Users --------------------------\\
    //------------------------------------------------------------------\\

    Route::get('get_user_auth', 'UserController@GetUserAuth');
    Route::resource('users', 'UserController');
    Route::resource('group', 'GroupController');
    Route::post('group/delete_by_selection', 'GroupController@delete_by_selection');
    
    Route::resource('cargo','CargoController');
    Route::post('cargo/delete_by_selection','CargoController@delete_by_selection');


    Route::resource('transit','TransitController');
    Route::post('transit/delete_by_selection','TransitController@delete_by_selection');
    
    Route::get('printTransit/{id}', 'TransitController@printTransit');

    Route::resource('stations','StationController');
    Route::post('stations/delete_by_selection','StationController@delete_by_selection');

    Route::get('getScreenData', 'TransitController@getScreenData');
    Route::resource('journeyLog','JourneyLogController');

    Route::put('users_switch_activated/{id}', 'UserController@IsActivated');
    Route::get('Get_user_profile', 'UserController@GetInfoProfile');
    Route::put('update_user_profile/{id}', 'UserController@updateProfile');

    Route::patch('updateUserSetting','UserController@updateUserSetting');
    Route::get('get_user_settings', 'UserController@getUserSettings');

    //------------------------------- Permission Groups user -----------\\
    //------------------------------------------------------------------\\

    Route::resource('roles', 'PermissionsController');
    Route::resource('roles/check/create_page', 'PermissionsController@Check_Create_Page');
    Route::post('roles/delete/by_selection', 'PermissionsController@delete_by_selection');


    //------------------------------- Settings ------------------------\\
    Route::resource('settings', 'SettingsController');
    Route::get('get_Settings_data', 'SettingsController@getSettings');
    Route::put('pos_settings/{id}', 'SettingsController@update_pos_settings');
    Route::put('update_Custom_Bill_settings/{id}', 'SettingsController@update_Custom_Bill_settings');
    Route::post('whatsapp', 'SettingsController@whatsAppConfiguration');

    Route::get('get_bill_Settings', 'SettingsController@get_bill_Settings');
    Route::get('get_bill_types', 'BillController@getBillTypes');

    //------------------------------- Mail Settings ------------------------\\

    Route::put('update_config_mail/{id}', 'MailSettingsController@update_config_mail');
    Route::get('get_config_mail', 'MailSettingsController@get_config_mail');

    //------------------------------- SMS Settings ------------------------\\

    Route::get('get_sms_config', 'Sms_SettingsController@get_sms_config');
    Route::post('update_twilio_config', 'Sms_SettingsController@update_twilio_config');
    Route::post('update_nexmo_config', 'Sms_SettingsController@update_nexmo_config');

    //------------------------------- Payment_gateway Settings ------------------------\\

    Route::post('payment_gateway', 'Payment_gateway_SettingsController@Update_payment_gateway');
    Route::get('get_payment_gateway', 'Payment_gateway_SettingsController@Get_payment_gateway');

    //------------------------------- Update Settings ------------------------\\

    Route::get('get_version_info', 'UpdateController@get_version_info');



    //------------------------------- Backup --------------------------\\
    //------------------------------------------------------------------\\

    Route::get("get_backup", "BackupController@Get_Backup");
    Route::get("generate_new_backup", "BackupController@Generate_Backup");
    Route::delete("delete_backup/{name}", "BackupController@Delete_Backup");
    Route::post("download_backup/{name}", "BackupController@download");

    // --------------------------- Expiry_date --------------------------------\\
    Route::get("pharma", "SettingsController@pharma");
    Route::get("mobile", "SettingsController@mobile");


    // ---------------------------- Money Account ------------------------------------\\

    Route::apiResource('money_accounts', 'MoneyAccountController');
    Route::get('getStatementWithBalanceMoneyAccount', 'ReportController@generateStatementWithBalanceMoneyAccount');

    Route::post('money_accounts/delete/by_selection', 'MoneyAccountController@deleteBySelection');
    // Route::post('money_accounts/exchange', 'MoneyAccountController@moneyExchange');

    //added by haroon money transfer
    Route::get('/moneyTransfers', 'MoneyAccountController@indexMoneyTransfer');
    Route::get('/moneyTransfers/{id}', 'MoneyAccountController@showMoneyTransfer');
    Route::post('/moneyTransfers', 'MoneyAccountController@storeMoneyTransfer');
    Route::put('/moneyTransfers/{id}', 'MoneyAccountController@updateMoneyTransfer');
    Route::delete('/moneyTransfers/{id}', 'MoneyAccountController@destroyMoneyTransfer');

    //-------------  shippments-----------------------------------------------------\\
    Route::apiResource('/shipmentCosts', 'ShipmentCostController');

    Route::get('/purchaseShipmentCosts/{id}', 'ShipmentCostController@purchaseShipments'); //!send purchase id
    Route::put('/updatePurchaseTotalCost', 'PurchasesController@updatePurchaseTotalCost');


    Route::post('/delete/by_selection_stakeholder', 'PeopleController@delete_by_selection_stakeholder');
    Route::post('/delete/by_selection_owner', 'PeopleController@delete_by_selection_owner');
    Route::apiResource('/people', 'PeopleController');
    Route::get('/allPeople', 'PeopleController@allPeople');



    // Imei Reports start here

    Route::get('/report/identifier_report', 'ReportController@identifierReport'); //!send purchase id
    Route::get('/report/get_sales_by_imei', 'ReportController@getSalesByImei');
    Route::get('/report/get_imei_sale_by_product', 'ReportController@getPurchaseImei');
    Route::get('/report/get_sales_return_imei_by_product', 'ReportController@getSaleReturnImei');
    Route::get('/report/get_purchase_return_imeis_by_product', 'ReportController@getPurchaseReturnImei');
    Route::get('/report/get_adjustment_imei_by_product', 'ReportController@getAdjustmentImei');
    Route::get('/report/get_adjustment_shasi_by_product', 'ReportController@getAdjustmentShasi');
    Route::get('/get_product_identifiers_detail/{id}', 'ReportController@getProductIdentfiersDetail');




    //!people statement
    Route::apiResource('/peopleStatements', 'PeopleStatementController');
    Route::post('exchange/peopleStatements', 'PeopleStatementController@exchange');
    Route::get('exchanges/{id}', 'PeopleStatementController@peopleExchange');
    Route::delete('exchange/delete/{id}', 'PeopleStatementController@deletePeopleExchange');
    Route::put('exchange/update/{id}', 'PeopleStatementController@updatePeopleExchange');

    Route::apiResource('/peopleAccounts', 'PeopleAccountController');
    Route::get('/specificPeopleAccounts/{id}', 'PeopleAccountController@specificPeopleAccounts');

    //!drafts
    Route::get('/userAllDrafts', 'DraftController@userAllDrafts');
    Route::get('/retriveDraft/{id}', 'DraftController@retriveDraft');
    Route::post('/storeDraft', 'DraftController@storeDraft');
    Route::delete('/deleteDraft/{id}', 'DraftController@deleteDraft');

    //!rent 
    Route::apiResource('/rents', "RentController");
    Route::get('/createRent', "RentController@createRent");
    Route::get('/printInvoiceRent/{id}', "RentController@Print_Invoice_Rent");
    Route::apiResource('/paymentRents', "PaymentRentController");
    Route::get('/specificPaymentRents/{id}', "PaymentRentController@specificPaymentRents");

    //!billable expense

    Route::apiResource('/billableExpenses', "BillableExpenseController");
    Route::get('/createBillableExpense', "BillableExpenseController@createBillableExpense");
    Route::get('/generate_pdf/{id}', "BillableExpenseController@Print_Invoice");
    Route::apiResource('/expenseSuppliers', "ExpenseSupplierController");
    Route::apiResource('/expensePeoples', "ExpensePeopleController");
    Route::apiResource('/expenseProducts', "ExpenseProductController");
    Route::apiResource('/paymentBillableExpenses', "PaymentBillableExpenseController");
    Route::get('/showBillableExpensePayments/{id}', "PaymentBillableExpenseController@showPayments");
    Route::get('/expenseProductsByWarehouse/{id}', "ExpenseProductController@searchProductByWarehouse");


    //-------------------------------  Print & PDF ------------------------\\
    //------------------------------------------------------------------\\

    Route::get('sale_pdf/{id}', 'SalesController@Sale_PDF');
    Route::get('quote_pdf/{id}', 'QuotationsController@Quotation_pdf');
    Route::get('purchase_pdf/{id}', 'PurchasesController@Purchase_pdf');
    Route::get('return_sale_pdf/{id}', 'SalesReturnController@Return_pdf');
    Route::get('return_purchase_pdf/{id}', 'PurchasesReturnController@Return_pdf');
    Route::get('payment_purchase_pdf/{id}', 'PaymentPurchasesController@Payment_purchase_pdf');
    Route::get('payment_return_sale_pdf/{id}', 'PaymentSaleReturnsController@payment_return');
    Route::get('payment_return_purchase_pdf/{id}', 'PaymentPurchaseReturnsController@payment_return');
    Route::get('payment_sale_pdf/{id}', 'PaymentSalesController@payment_sale');
    Route::get('sales_print_invoice/{id}', 'SalesController@Print_Invoice_POS');
    Route::get('quotation_print_invoice/{id}', 'QuotationsController@Print_Invoice_Quotation');

});



//-------------------------------  Print Bill  ------------------------\\
//------------------------------------------------------------------\\

Route::post('bill_images', 'BillController@store');
Route::get('get_bill_images', 'BillController@index');
Route::post('update_bill_images', 'BillController@updateBill');
Route::post('delete_bill_images', 'BillController@deleteBill');



Route::get("report/client_cash_sent_report/{id}", "ReportController@client_cash_sent_report");

Route::post('/general_report_pdf', [ReportController::class, 'aaaa']);
Route::get('/report/user_report/{id}', [ReportController::class, 'user_report']);

Route::post("report/client_multiple_pdf/", "ReportController@download_report_multiple_client_pdf");
Route::post("report/provider_multiple_pdf/", "ReportController@download_report_multiple_provider_pdf");

Route::get("report/client_cash_received_report/{id}", "ReportController@client_cash_received_report");

Route::get("report/provider_cash_sent_report/{id}", "ReportController@provider_cash_sent_report");
Route::get("report/provider_cash_received_report/{id}", "ReportController@provider_cash_received_report");






