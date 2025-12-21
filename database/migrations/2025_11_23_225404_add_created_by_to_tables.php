<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCreatedByToTables extends Migration
{
 
    public function up()
    {
        $tables = [
            'adjustments', 'adjustment_details', 'billable_expenses', 'billable_expense_details',
            'brands', 'cargo', 'categories', 'combo_product_items', 'currencies', 'custom_bill_settings',
            'custom_notifications', 'drafts', 'expenses', 'expense_categories', 'expense_people',
            'expense_products', 'expiry_products', 'failed_jobs', 'groups', 'invoices', 'jobs',
            'money_accounts', 'money_account_statements', 'money_account_user', 'money_exchanges',
            'people', 'people_accounts', 'people_statements', 'permission_role', 'pos_settings', 'products',
            'product_expense_warehouses', 'product_unique_numbers', 'product_unique_number_operations',
            'product_variants', 'product_warehouse', 'purchases', 'purchase_details', 'purchase_returns',
            'purchase_return_details', 'quotations', 'quotation_details', 'rents', 'rent_details', 'roles',
            'role_user', 'sales', 'sales_purchase_expiry_dates', 'sale_details', 'sale_returns',
            'sale_return_details', 'servers', 'service_products', 'settings', 'shipments', 'shippment_costs',
            'system_bills', 'transfers', 'transfer_details', 'units' , 'user_warehouse', 'warehouses',
            'warehouse_statements',
        ];

        foreach ($tables as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) {

                if (!Schema::hasColumn($table->getTable(), 'deleted_at')) {
                    $table->softDeletes();
                }
                if (!Schema::hasColumn($table->getTable(), 'created_by')) {
                    $table->unsignedBigInteger('created_by')->nullable();
                }
                if (!Schema::hasColumn($table->getTable(), 'updated_by')) {
                    $table->unsignedBigInteger('updated_by')->nullable();
                }
                if (!Schema::hasColumn($table->getTable(), 'deleted_by')) {
                    $table->unsignedBigInteger('deleted_by')->nullable();
                }
            });

         
        }

    }

   public function down()
    {
        $tables = [
            'adjustments', 'adjustment_details', 'billable_expenses', 'billable_expense_details',
            'brands', 'cargo', 'categories', 'combo_product_items', 'currencies', 'custom_bill_settings',
            'custom_notifications', 'drafts', 'expenses', 'expense_categories', 'expense_people',
            'expense_products', 'expiry_products', 'failed_jobs', 'groups', 'invoices', 'jobs',
            'money_accounts', 'money_account_statements', 'money_account_user', 'money_exchanges',
            'people', 'people_accounts', 'people_statements', 'permission_role', 'pos_settings', 'products',
            'product_expense_warehouses', 'product_unique_numbers', 'product_unique_number_operations',
            'product_variants', 'product_warehouse', 'purchases', 'purchase_details', 'purchase_returns',
            'purchase_return_details', 'quotations', 'quotation_details', 'rents', 'rent_details', 'roles',
            'role_user', 'sales', 'sales_purchase_expiry_dates', 'sale_details', 'sale_returns',
            'sale_return_details', 'servers', 'service_products', 'settings', 'shipments', 'shippment_costs',
            'system_bills', 'transfers', 'transfer_details', 'units', 'user_warehouse', 'warehouses',
            'warehouse_statements',
        ];

        foreach ($tables as $tableName) {

            if (!Schema::hasTable($tableName)) continue;

            Schema::table($tableName, function (Blueprint $table) {
               
                foreach (['created_by','updated_by','deleted_by','deleted_at'] as $col) {
                    if (Schema::hasColumn($table->getTable(), $col)) {
                        try {
                            $table->dropColumn($col);
                        } catch (\Throwable $e) {}
                    }
                }
            });
        }

    }
}
