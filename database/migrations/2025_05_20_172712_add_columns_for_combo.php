<?php

use App\Enum\ComboType;
use App\Models\SaleDetail;
use App\Models\PurchaseDetail;
use App\Models\TransferDetail;
use App\Models\QuotationDetail;
use App\Models\AdjustmentDetail;
use App\Models\SaleReturnDetails;
use App\Models\PurchaseReturnDetails;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnsForCombo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table((new PurchaseDetail())->getTable(), function (Blueprint $table) {
            $table->enum('combo_type', ComboType::getValues())->default(ComboType::SINGLE);            
        });

        Schema::table((new SaleDetail())->getTable(), function (Blueprint $table) {
            $table->enum('combo_type', ComboType::getValues())->default(ComboType::SINGLE);             
        });

        Schema::table((new PurchaseReturnDetails())->getTable(), function (Blueprint $table) {
            $table->enum('combo_type', ComboType::getValues())->default(ComboType::SINGLE);             
        });

        Schema::table((new SaleReturnDetails())->getTable(), function (Blueprint $table) {
            $table->enum('combo_type', ComboType::getValues())->default(ComboType::SINGLE);             
        });

        Schema::table((new TransferDetail())->getTable(), function (Blueprint $table) {
            $table->enum('combo_type', ComboType::getValues())->default(ComboType::SINGLE);             
        });

        Schema::table((new AdjustmentDetail())->getTable(), function (Blueprint $table) {
            $table->enum('combo_type', ComboType::getValues())->default(ComboType::SINGLE);             
        });

        Schema::table((new QuotationDetail())->getTable(), function (Blueprint $table) {
            $table->enum('combo_type', ComboType::getValues())->default(ComboType::SINGLE);             
        });



    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table((new PurchaseDetail())->getTable(), function (Blueprint $table) {
            $table->dropColumn('combo_type');         
        });

        Schema::table((new SaleDetail())->getTable(), function (Blueprint $table) {
            $table->dropColumn('combo_type');              
        });

        Schema::table((new PurchaseReturnDetails())->getTable(), function (Blueprint $table) {
            $table->dropColumn('combo_type');                
        });

        Schema::table((new SaleReturnDetails())->getTable(), function (Blueprint $table) {
            $table->dropColumn('combo_type');           
        });

        Schema::table((new TransferDetail())->getTable(), function (Blueprint $table) {
            $table->dropColumn('combo_type');           
        });

        Schema::table((new AdjustmentDetail())->getTable(), function (Blueprint $table) {
            $table->dropColumn('combo_type');          
        });

        Schema::table((new QuotationDetail())->getTable(), function (Blueprint $table) {
            $table->dropColumn('combo_type');          
        });

    }
}
