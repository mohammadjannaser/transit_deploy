<?php
namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       // Insert some stuff
	DB::table('permissions')->insert(
		array([
			'id'    => 1,
			'name'  => 'users_view',
		],
		[
			'id'    => 2,
			'name'  => 'users_edit',
		],
		[
			'id'    => 3,
			'name'  => 'record_view',
		],
		[
			'id'    => 4,
			'name'  => 'users_delete',
		],
		[
			'id'    => 5,
			'name'  => 'users_add',
		],
		[
			'id'    => 6,
			'name'  => 'permissions_edit',
		],
		[
			'id'    => 7,
			'name'  => 'permissions_view',
		],
		[
			'id'    => 8,
			'name'  => 'permissions_delete',
		],
		[
			'id'    => 9,
			'name'  => 'permissions_add',
		],
		[
			'id'    => 10,
			'name'  => 'products_delete',
		],
		[
			'id'    => 11,
			'name'  => 'products_view',
		],
		[
			'id'    => 12,
			'name'  => 'barcode_view',
		],
		[
			'id'    => 13,
			'name'  => 'products_edit',
		],
		[
			'id'    => 14,
			'name'  => 'products_add',
		],
		[
			'id'    => 15,
			'name'  => 'expense_add',
		],
		[
			'id'    => 16,
			'name'  => 'expense_delete',
		],
		[
			'id'    => 17,
			'name'  => 'expense_edit',
		],
		[
			'id'    => 18,
			'name'  => 'expense_view',
		],
		[
			'id'    => 19,
			'name'  => 'transfer_delete',
		],
		[
			'id'    => 20,
			'name'  => 'transfer_add',
		],
		[
			'id'    => 21,
			'name'  => 'transfer_view',
		],
		[
			'id'    => 22,
			'name'  => 'transfer_edit',
		],
		[
			'id'    => 23,
			'name'  => 'adjustment_delete',
		],
		[
			'id'    => 24,
			'name'  => 'adjustment_add',
		],
		[
			'id'    => 25,
			'name'  => 'adjustment_edit',
		],
		[
			'id'    => 26,
			'name'  => 'adjustment_view',
		],
		[
			'id'    => 27,
			'name'  => 'Sales_edit',
		],
		[
			'id'    => 28,
			'name'  => 'Sales_view',
		],
		[
			'id'    => 29,
			'name'  => 'Sales_delete',
		],
		[
			'id'    => 30,
			'name'  => 'Sales_add',
		],
		[
			'id'    => 31,
			'name'  => 'Purchases_edit',
		],
		[
			'id'    => 32,
			'name'  => 'Purchases_view',
		],
		[
			'id'    => 33,
			'name'  => 'Purchases_delete',
		],
		[
			'id'    => 34,
			'name'  => 'Purchases_add',
		],
		[
			'id'    => 35,
			'name'  => 'Quotations_edit',
		],
		[
			'id'    => 36,
			'name'  => 'Quotations_delete',
		],
		[
			'id'    => 37,
			'name'  => 'Quotations_add',
		],
		[
			'id'    => 38,
			'name'  => 'Quotations_view',
		],
		[
			'id'    => 39,
			'name'  => 'payment_sales_delete',
		],
		[
			'id'    => 40,
			'name'  => 'payment_sales_add',
		],
		[
			'id'    => 41,
			'name'  => 'payment_sales_edit',
		],
		[
			'id'    => 42,
			'name'  => 'payment_sales_view',
		],
		[
			'id'    => 43,
			'name'  => 'Purchase_Returns_delete',
		],
		[
			'id'    => 44,
			'name'  => 'Purchase_Returns_add',
		],
		[
			'id'    => 45,
			'name'  => 'Purchase_Returns_view',
		],
		[
			'id'    => 46,
			'name'  => 'Purchase_Returns_edit',
		],
		[
			'id'    => 47,
			'name'  => 'Sale_Returns_delete',
		],
		[
			'id'    => 48,
			'name'  => 'Sale_Returns_add',
		],
		[
			'id'    => 49,
			'name'  => 'Sale_Returns_edit',
		],
		[
			'id'    => 50,
			'name'  => 'Sale_Returns_view',
		],
		[
			'id'    => 51,
			'name'  => 'payment_purchases_edit',
		],
		[
			'id'    => 52,
			'name'  => 'payment_purchases_view',
		],
		[
			'id'    => 53,
			'name'  => 'payment_purchases_delete',
		],
		[
			'id'    => 54,
			'name'  => 'payment_purchases_add',
		],
		[
			'id'    => 55,
			'name'  => 'payment_returns_edit',
		],
		[
			'id'    => 56,
			'name'  => 'payment_returns_view',
		],
		[
			'id'    => 57,
			'name'  => 'payment_returns_delete',
		],
		[
			'id'    => 58,
			'name'  => 'payment_returns_add',
		],
		[
			'id'    => 59,
			'name'  => 'Customers_edit',
		],
		[
			'id'    => 60,
			'name'  => 'Customers_view',
		],
		[
			'id'    => 61,
			'name'  => 'Customers_delete',
		],
		[
			'id'    => 62,
			'name'  => 'Customers_add',
		],
		[
			'id'    => 63,
			'name'  => 'unit',
		],
		[
			'id'    => 64,
			'name'  => 'currency',
		],
		[
			'id'    => 65,
			'name'  => 'category',
		],
		[
			'id'    => 66,
			'name'  => 'backup',
		],
		[
			'id'    => 67,
			'name'  => 'warehouse',
		],
		[
			'id'    => 68,
			'name'  => 'brand',
		],
		[
			'id'    => 69,
			'name'  => 'setting_system',
		],
		[
			'id'    => 70,
			'name'  => 'Warehouse_report',
		],
		[
			'id'    => 72,
			'name'  => 'Reports_quantity_alerts',
		],
		[
			'id'    => 73,
			'name'  => 'Reports_profit',
		],
		[
			'id'    => 74,
			'name'  => 'Reports_suppliers',
		],
		[
			'id'    => 75,
			'name'  => 'Reports_customers',
		],
		[
			'id'    => 76,
			'name'  => 'Reports_purchase',
		],
		[
			'id'    => 77,
			'name'  => 'Reports_sales',
		],
		[
			'id'    => 78,
			'name'  => 'Reports_payments_purchase_Return',
		],
		[
			'id'    => 79,
			'name'  => 'Reports_payments_Sale_Returns',
		],
		[
			'id'    => 80,
			'name'  => 'Reports_payments_Purchases',
		],
		[
			'id'    => 81,
			'name'  => 'Reports_payments_Sales',
		],
		[
			'id'    => 82,
			'name'  => 'Suppliers_delete',
		],
		[
			'id'    => 83,
			'name'  => 'Suppliers_add',
		],
		[
			'id'    => 84,
			'name'  => 'Suppliers_edit',
		],
		[
			'id'    => 85,
			'name'  => 'Suppliers_view',
		],
		[
			'id'    => 86,
			'name'  => 'Pos_view',
		],
		[
			'id'    => 87,
			'name'  => 'product_import',
		],
		[
			'id'    => 88,
			'name'  => 'customers_import',
		],
		[
			'id'    => 89,
			'name'  => 'Suppliers_import',
		],

		//hrm
		[
			'id'    => 90,
			'name'  => 'view_employee',
		],
		[
			'id'    => 91,
			'name'  => 'add_employee',
		],
		[
			'id'    => 92,
			'name'  => 'edit_employee',
		],
		[
			'id'    => 93,
			'name'  => 'delete_employee',
		],
		[
			'id'    => 94,
			'name'  => 'company',
		],
		[
			'id'    => 95,
			'name'  => 'department',
		],
		[
			'id'    => 96,
			'name'  => 'designation',
		],
		[
			'id'    => 97,
			'name'  => 'office_shift',
		],
		[
			'id'    => 98,
			'name'  => 'attendance',
		],
		[
			'id'    => 99,
			'name'  => 'leave',
		],
		[
			'id'    => 100,
			'name'  => 'holiday',
		],
		[
			'id'    => 101,
			'name'  => 'Top_products',
		],
		[
			'id'    => 102,
			'name'  => 'Top_customers',
		],
		[
			'id'    => 103,
			'name'  => 'shipment',
		],
		[
			'id'    => 104,
			'name'  => 'users_report',
		],
		[
			'id'    => 105,
			'name'  => 'stock_report',
		],
		[
			'id'    => 106,
			'name'  => 'sms_settings',
		],
		[
			'id'    => 107,
			'name'  => 'pos_settings',
		],
		[
			'id'    => 108,
			'name'  => 'payment_gateway',
		],
		[
			'id'    => 109,
			'name'  => 'mail_settings',
		],
		[
			'id'    => 110,
			'name'  => 'dashboard',
		],
		[
			'id'    => 111,
			'name'  => 'pay_due',
		],
		[
			'id'    => 112,
			'name'  => 'pay_sale_return_due',
		],
		[
			'id'    => 113,
			'name'  => 'pay_supplier_due',
		],
		[
			'id'    => 114,
			'name'  => 'pay_purchase_return_due',
		],
		[
			'id'    => 115,
			'name'  => 'product_report',
		],
		[
			'id'    => 116,
			'name'  => 'product_sales_report',
		],
		[
			'id'    => 117,
			'name'  => 'product_purchases_report',
		],
        [
			'id'    => 118,
			'name'  => 'receivable_amount',
		],
        [
			'id'    => 119,
			'name'  => 'payable_amount',
		],

        [
			'id'    => 120,
			'name'  => 'goods_expiry_date',
		],
		[
			'id'    => 121,
			'name'  => 'total_purchase_expiry_date_products',
		],

		[
			'id'    => 122,
			'name'  => 'expense_report',
		],


		[
			'id'    => 123,
			'name'  => 'Money_transfer_report',
		],


		[
			'id'    => 124,
			'name'  => 'Imei_Report',
		],

		[
			'id'    => 125,
			'name'  => 'MoneyAccount_view',
		],

		[
			'id'    => 126,
			'name'  => 'LoanPeople_view',
		],

		[
			'id'    => 127,
			'name'  => 'Owners_view',
		],
		[
			'id'    => 128,
			'name'  => 'LoanPeople_add',
		],

		[
			'id'    => 129,
			'name'  => 'LoanPeople_edit',
		],

		[
			'id'    => 130,
			'name'  => 'LoanPeople_delete',
		],


		[
			'id'    => 131,
			'name'  => 'Owners_add',
		],


		[
			'id'    => 132,
			'name'  => 'Owners_edit',
		],


		[
			'id'    => 133,
			'name'  => 'Owners_delete',
		],

		[
			'id'    => 134,
			'name'  => 'MoneyAccount_add',
		],

		[
			'id'    => 135,
			'name'  => 'MoneyAccount_delete',
		],

		[
			'id'    => 136,
			'name'  => 'Money_Transfer_add',
		],
		[
			'id'    => 137,
			'name'  => 'customer_payment_sent',
		],
		[
			'id'    => 138,
			'name'  => 'customer_payment_received',
		],
		[
			'id'    => 139,
			'name'  => 'show_customer_payment_Sent_Received',
		],

		[
			'id'    => 140,
			'name'  => 'supplier_payment_sent',
		],
		[
			'id'    => 141,
			'name'  => 'supplier_payment_received',
		],
		[
			'id'    => 142,
			'name'  => 'show_supplier_payment_Sent_Received',
		],
		[
			'id'    => 143,
			'name'  => 'Roznamacha',
		],
		[
			'id'    => 144,
			'name'  => 'generate_payslip_employee',
		],
		[
			'id'    => 145,
			'name'  => 'payslip_payment_employee',
		],
		[
			'id'    => 146,
			'name'  => 'view_statement',
		],
		[
			'id'    => 147,
			'name'  => 'create_statement',
		],
		[
			'id'    => 148,
			'name'  => 'edit_statement',
		],
		[
			'id'    => 149,
			'name'  => 'delete_statement',
		],
		[
			'id'    => 150,
			'name'  => 'create_account',
		],
		[
			'id'    => 151,
			'name'  => 'edit_account',
		],
		[
			'id'    => 152,
			'name'  => 'merge_account',
		],
		[
			'id'    => 153,
			'name'  => 'customer_profile',
		],
		[
			'id'    => 154,
			'name'  => 'create_payment_purchase',
		],
		[
			'id'    => 155,
			'name'  => 'create_payment_sale',
		],
		[
			'id'    => 156,
			'name'  => 'setting_invoice',
		],
		[
			'id'    => 157,
			'name'  => 'expense_category_create',
		],
		[
			'id'    => 158,
			'name'  => 'expense_category_edit',
		],
		[
			'id'    => 159,
			'name'  => 'expense_category_delete',
		],
		[
			'id'    => 160,
			'name'  => 'expense_category_view',
		],

		[
			'id'    => 161,
			'name'  => 'MoneyAccount_edit',
		],

		[
			'id'    => 162,
			'name'  => 'view_group',
		],
		[
			'id'    => 163,
			'name'  => 'add_group',
		],
		[
			'id'    => 164,
			'name'  => 'edit_group',
		],
		[
			'id'    => 165,
			'name'  => 'delete_group',
		],
		[
			'id'    => 166,
			'name'  => 'product_expense_report',
		],
		[
			'id'    => 167,
			'name'  => 'view_cost',
		],
		[
			'id'    => 168,
			'name'  => 'view_price',
		],
		[
			'id'    => 169,
			'name'  => 'view_supplier',
		],
		[
			'id'    => 170,
			'name'  => 'view_invoice_profit',
		],
		[
			'id'    => 171,
			'name'  => 'view_average_cost',
		],
		[
			'id'    => 172,
			'name'  => 'view_dashboard_profit',
		],
		[
			'id'    => 173,
			'name'  => 'view_product_sale_profit',
		],
		[
			'id'    => 174,
			'name'  => 'user_settings',
		],
		[
			'id'    => 175,
			'name'  => 'view_cargo',
		],
		[
			'id'    => 176,
			'name'  => 'add_cargo',
		],
		[
			'id'    => 177,
			'name'  => 'edit_cargo',
		],
		[
			'id'    => 178,
			'name'  => 'delete_cargo',
		],
		[
			'id'    => 179,
			'name'  => 'view_owner_balance',
		],

		)
	);
	}



}
