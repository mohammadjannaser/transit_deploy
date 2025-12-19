<template>
    <b-modal
        hide-footer
        class="bill-modal"
        scrollable
        id="Show_invoice_warehouse"
        :title="$t('Invoice_POS')"
    >
        <div id="invoice-POS" style="font-family: Calibri">
            
            <template v-if="headerImageURL">
                <div class="custom-header" v-if="headerImageURL">
                    <img :src="headerImageURL" class="header-image" />
                </div>
                <br />
            </template>
            <div>
                <div
                    v-if="!headerImageURL"
                    style="
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        margin-left: 30px;
                        margin-right: 30px;
                    " >
                    <img
                        class="logo"
                        width="140px"
                        :src="'/images/logos/' + warehouse.logo"
                        alt=""
                    />
                    <div>
                        <h1
                            style="
                                font-size: 50px;
                                font-weight: 800;
                                line-height: 40.19px;
                                text-align: right;
                            "
                        >
                            {{ warehouse.name }}
                        </h1>
                        <p
                            style="
                                font-size: 28px;
                                font-weight: 800;
                                line-height: 20.06px;
                                text-align: left;
                            "
                        >
                            {{ warehouse.footer }}
                        </p>
                    </div>
                </div>
                <hr style="height: 2px; background: #353535; margin-top: 0px" />

                <div style="margin-left: 30px; margin-right: 30px;">
                    <div style="
                            display: flex;
                            justify-content: space-between;
                            gap: 5px; "  >
                        <div
                            style="
                                display: flex;
                                flex-direction: column;
                                justify-content: start;
                                align-items: start;
                            "
                        >
                            <span
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    text-align: right;
                                    direction: rtl;
                                "
                                v-show="custom_bill_settings.show_created_by"
                            >
                                ایجاد بیل توسط:
                                <span style="font-weight: 700; text-align: right">
                                    {{ invoice_pos.sale.user }}
                                </span>
                            </span>
                            <span
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    text-align: right;
                                "
                            >
                                <span
                                    style="
                                        font-size: 14px;
                                        font-weight: 700;
                                        text-align: right;
                                    "
                                >
                                    {{ warehouse.mobile }}
                                </span>
                                :شماره تماس
                            </span>

                            <span
                                v-if="!invoice_pos.sale.city"
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    text-align: right;
                                    direction:rtl;
                                "
                            >
                                <span
                                    style="
                                        font-size: 14px;
                                        font-weight: 700;
                                        text-align: right;
                                    "
                                >
                                ادرس:
                                    {{ warehouse.city }}
                                </span>
                            </span>
                            <span
                                v-if="invoice_pos.sale.city"
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    text-align: right;
                                    direction:rtl;
                                "
                            >
                                <span
                                    style="
                                        font-size: 14px;
                                        font-weight: 700;
                                        text-align: right;
                                    "
                                >
                                ادرس:
                                    {{ invoice_pos.sale.city }}
                                </span>
                            </span>
                        </div>

                        <div
                            style="
                                display: flex;
                                justify-content: center;
                                align-items: center;
                            "
                        >
                            <div id="bar" v-show="pos_settings.show_barcode">
                                <barcode
                                    class="barcode"
                                    :format="barcodeFormat"
                                    :value="invoice_pos.sale.Ref"
                                    textmargin="0"
                                    fontoptions="bold"
                                    fontSize="15"
                                    height="25"
                                    width="1"
                                ></barcode>
                            </div>
                        </div>

                        <div
                            style="
                                display: flex;
                                flex-direction: column;
                                text-align: right;
                            "
                        >
                            <span v-if="custom_bill_settings.show_miladi_date" style="font-size: 14px; font-weight: 400">
                                <span style="font-size: 14px; font-weight: 700"> {{ miladi_date }}</span> :تاریخ
                            </span>

                            <span v-if="custom_bill_settings.show_hijri_date" style="font-size: 14px; font-weight: 400">
                                <span style="font-size: 14px; font-weight: 700">{{ hijri_date }}</span> :تاریخ
                            </span>
                            
                            <span  style="font-size: 14px; font-weight: 400;direction: rtl;">
                                اسم مشتری:
                                <span style="font-size: 14px; font-weight: 700">
                                    {{ invoice_pos.sale.client_name }}
                                </span>
                            </span>
                            <span v-if="custom_bill_settings.show_customer_phone" style="font-size: 14px; font-weight: 400;direction: rtl;">
                                شماره تماس مشتری:
                                <span style="font-size: 14px; font-weight: 700">
                                    {{ invoice_pos.sale.client_phone }}
                                </span>
                            </span>
                        </div>
                    </div>

                    <table
                        dir="rtl"
                        style="
                            width: 100%;
                            text-align: center;
                            border: 1px solid black;
                            border-collapse: collapse;
                            border-radius: 10px;
                            margin-bottom: 12px;
                            padding: 6px;
                        "
                    >
                        <tr
                            style="
                                width: 100%;
                                text-align: center;
                                margin-bottom: 12px;
                                padding: 6px;
                            "
                        >
                            <th
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                شماره
                            </th>
                            <th
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                نام محصول
                            </th>

                            <th
                                v-for="(value, key) in unique_product_identifiers"
                                style="
                                    font-size: 12px;
                                    font-weight: 700;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                {{ value.value }}
                            </th>

                        
                            <th
                                v-show="custom_bill_settings.show_brand"
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                برند
                            </th>
                            <th
                                v-show="custom_bill_settings.show_category"
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                کتگوری
                            </th>

                            <th
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                تعداد
                            </th>
                            <th
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                واحد
                            </th>
                        
                        
                            
                        </tr>

                        <tr
                            v-for="(detail_invoice, index) in invoice_pos.details"
                            :key="index"
                        >
                            <td
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-family: Arial;
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                "
                            >
                                {{ index + 1 }}
                            </td>
                            <td
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-family: Arial;
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                "
                            >
                                {{ detail_invoice.name}}
                                <p style="margin:0 !important;padding: 2px !important;" v-for="item in detail_invoice.others">{{ item.label }}:{{ item.value }}</p>
                            </td>

                            <td
                                v-for="(header, key) in unique_product_identifiers"
                                :key="key"
                                style="
                                    font-size: 12px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                <div
                                    v-for="(
                                        item, index
                                    ) in detail_invoice.identifiers"
                                    :key="index"
                                >
                                    {{ item[header.key] || "" }}
                                </div>
                            </td>

                        
                        
                            <td
                                v-show="custom_bill_settings.show_brand"
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                "
                            >
                                {{ detail_invoice.brand_name }}
                            </td>

                            <td
                                v-show="custom_bill_settings.show_category"
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                "
                            >
                                {{ detail_invoice.category_name }}
                            </td>


                            <td
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-family: Arial;
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                "
                            >
                                {{ detail_invoice.quantity }}
                            </td>
                            <td
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-family: Arial;
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                "
                            >
                                {{ detail_invoice.unit_sale }}
                            </td>
                        
                        
                            
                            
                        </tr>

                    
                    </table>

                       <div 
                            style="
                                display: flex;
                                justify-content: space-between;
                                flex-direction: row-reverse;
                            
                            "
                        >
                            <div style="width: 70%;">
                                <p dir="rtl" v-if="invoice_pos.sale.notes">
                                    <span style="margin-right: 10px"
                                        >نوت فروش: {{ invoice_pos.sale.notes }}</span
                                    >
                                </p>
                                <p dir="rtl" v-if="custom_bill_settings.note_customer">
                                    <span style="margin-right: 10px"
                                        >نوت:
                                        {{ custom_bill_settings.note_customer }}</span
                                    >
                                </p>
                            </div>
                            <!-- margin-right: 40px; -->
                            <div style="margin-left: 0px !important; width: 30%;">
                               <table
                                    style="
                                        width: auto; /* Adjusts width based on content */
                                        margin-top: 20px;
                                        border-collapse: collapse;
                                        table-layout: auto; /* Allows table to resize automatically */
                                    "
                                >
                                   

                                    <tr>
                                        <td
                                            style="
                                                border: 1px solid black;
                                                text-align: center;
                                                padding: 5px; /* Reduced padding for autofitting */
                                                white-space: nowrap; /* Prevent wrapping, if necessary */
                                            "
                                        >
                                            {{ this.totalProducts }}
                                        
                                        </td>
                                        <td
                                            style="
                                                border: 1px solid black;
                                                font-weight: bold;
                                                text-align: right;
                                                padding: 5px; /* Reduced padding for autofitting */
                                                white-space: nowrap; /* Prevent wrapping, if necessary */
                                            "
                                        >
                                            مجموعه اجناس
                                        </td>
                                    </tr>

                                 
                                </table>
                            </div>
                        </div>

                </div>


                <footer class="footer footer-container">
                
                    <template v-if="footerImageURL" style="position: absolute; bottom: 0; width: 100%; text-align: center;">
                        <div class="custom-header" style="position: absolute; bottom: 0; width: 100%; text-align: center;">
                            <img :src="footerImageURL" class="header-image" />
                        </div>
                    </template>
                
                </footer>
                
            </div>
        </div>

        <button class="btn btn-outline-primary">
            <i class="i-Billing"></i>
            {{ $t("print") }}
        </button>
    </b-modal>
</template>
<script>
import VueBarcode from "vue-barcode";

export default {
    name: "WarehouseInvoice",
    components: {
        barcode: VueBarcode,
    },
    props: {
        invoice_pos: Object,
        custom_bill_settings: Object,
        warehouse: Object,
        barcodeFormat: String,
        miladi_date: String,
        hijri_date: String,
        unique_product_identifiers: Array,
        label_other_label: Array,
        totalClientDue: null,
        headerImageURL: null,
        currencies: null,
        pos_settings: null,
        saleAmountsTotal: null,
        footerImageURL: null,

    },
    methods: {
        printPos() {
            this.$emit("print-pos");
        },

        formatDiscount(sale)
        {
            if(sale.discount_method == 'percentage')
            {
                return sale.currency + " " + sale.discount + " (" + this.formatNumber(((sale.discount / (sale.GrandTotal + sale.discount)) * 100),2) + "%)";
            }
            return sale.currency + " " + sale.discount;
        },
        formatDetailDiscount(detail_invoice)
        {
            if(detail_invoice.discount_method == 'percentage')
            {
                return detail_invoice.currency + " " + detail_invoice.discount 
                + " (" + this.formatNumber(((detail_invoice.discount / (detail_invoice.total + detail_invoice.discount)) * 100),2) + "%)";
            }
            return detail_invoice.currency + " " + detail_invoice.discount;
        },

        //------------------------------Formetted Numbers -------------------------\\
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


    computed: {
        totalProducts(){
            return this.invoice_pos.details.reduce((total, detail) => {
                return total + detail.quantity;
            }, 0);
        }
    }
};
</script>
