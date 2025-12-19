<template>
    <b-modal
        hide-footer
        class="bill-modal"
        scrollable
        id="payment_bill_modal"
        ref="payment_bill_modal"
        :title="$t('Invoice_POS')"
    >
        <div id="payment_bill_modal_content" class="bill-content">
            <!-- Header Section -->
            <div>
                <template v-if="invoiceHeader">
                    <div class="custom-header">
                        <img :src="invoiceHeader" class="header-image" />
                    </div>
                    <br />
                </template>

                <div v-if="!invoiceHeader" class="header-details">
                    <div>
                        <h1 class="warehouse-name">{{ warehouse.name }}</h1>
                        <p class="warehouse-footer">{{ warehouse.footer }}</p>
                    </div>

                    <img class="logo" :src="'/images/logos/' + warehouse.logo" alt="" />
                    
                </div>
            </div>
            <hr class="divider" />

            



            <!-- Body Section -->
            <div class="bill-body">
              
                <div class="received-by-section" style="margin-top: 16px; margin-bottom: 16px;">
                    <span style="color: red; font-size: 20px; font-weight: bold;">ایجاد شده توسط: </span>
                    <span style="font-size: 20px;"> {{ expense.username }} </span>
                </div>

                <div class="bill-details">

                    <div class="bill-note-box" style="flex: 3;">
                        <span style="font-size: 20px;">جزئیات:</span>
                        <span style="font-size: 20px;">{{ expense.details }}</span>
                    </div>

                    
                    <div style="flex: 1;"></div>

                    <div class="bill-payment-section" style="flex: 3;">

                        <div style="display: flex; justify-content: space-between;">
                            <span class="bill-label">تاریخ: </span>
                            <span class="bill-label-value">{{ expense.formatedDate }}</span>  
                        </div>
                        
                        <hr style="height: 1px; background-color: #000; border: none;" />

                        <div style="display: flex; justify-content: space-between;">
                            <span class="bill-label">ریفرینس: </span>
                            <span class="bill-label-value">{{ expense.Ref }}</span>  
                        </div>
                        
                        <hr style="height: 1px; background-color: #000; border: none;" />

                        <div style="display: flex; justify-content: space-between;">
                            <span class="bill-label">دسته بندی:</span>
                            <span class="bill-label-value">{{ expense.category_name }}</span>  
                        </div>
                        
                        <hr style="height: 1px; background-color: #000; border: none;" />
                      
                      
                        <div style="display: flex; justify-content: space-between;">
                            <span class="bill-label"> مقدار:</span>
                            <span class="bill-label-value">{{ expense.currency }} {{ " " }} {{ expense.amount }}</span>  
                        </div>
                        
                        <hr style="height: 1px; background-color: #000; border: none;" />
                    </div>
                    
                    
                </div>


                
                
                      
            </div>
        </div>

        <button class="btn btn-outline-primary">
            <i class="i-Billing"></i>
            {{ $t("print") }}
        </button>
    </b-modal>
</template>



<script>
import { mapGetters } from "vuex";
import * as CONSTANTS from './../../../../store/constants.js';;

export default {
    name: "ExpenseBill",

    props: {
        expense: {
            type: Object,
            required: true,
        },
    },
    computed: {
        ...mapGetters(["currentUserPermissions", "currentUser", "dateFormat", "invoiceSettings", "warehouses","setting"]),

        warehouse() {
            var warehouse = this.warehouses.find((warehouse) => warehouse.id === this.setting.warehouse_id);         
            return warehouse ? warehouse : this.warehouses[0];
        },

        invoiceSetting() {
            return this.invoiceSettings && this.invoiceSettings.length > 0 ? this.invoiceSettings[0] : null;
        },

        invoiceHeader() {
            return this.invoiceSetting && this.invoiceSetting.header_image ? "/images/headers/" + this.invoiceSetting.header_image : null;
        },
        CONSTANTS() {
            return CONSTANTS;
        },
    },
    methods: {
        printPos() {
            this.$emit("print-pos");
        },

        formatNumber(number, dec) {
            const value = (typeof number === "string" ? number : number.toString()).split(".");
            if (dec <= 0) return value[0];
            let formated = value[1] || "";
            if (formated.length > dec)
                return `${value[0]}.${formated.substr(0, dec)}`;
            while (formated.length < dec) formated += "0";
            return `${value[0]}.${formated}`;
        },
    },
};
</script>
