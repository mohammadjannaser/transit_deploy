<template>
    <b-modal
        hide-footer
        class="bill-modal"
        scrollable
        id="Show_invoice"
        :title="$t('Invoice_POS')"
    >
        <div id="invoice-POS" style="font-family: Calibri">
            <div v-for="(page, pageIndex) in paginatedDetails" :key="pageIndex">

                <!-- Header Section Start here -->
                <div>  
                    <template v-if="headerImageURL">
                        <div class="custom-header" v-if="headerImageURL">
                            <img :src="headerImageURL" class="header-image" />
                        </div>
                        <br />
                    </template>

                    <div v-if="!headerImageURL"
                        style="
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                        ">
                        <div>
                            <h1 style="
                                    font-size: 50px;
                                    font-weight: 800;
                                    line-height: 40.19px;
                                "
                            >
                                {{ warehouse.name }}
                            </h1>
                            <p
                                style="
                                    font-size: 28px;
                                    font-weight: 800;
                                    line-height: 20.06px;
                                "
                            >
                                {{ warehouse.footer }}
                            
                            </p>
                        </div>
                        <img
                            class="logo"
                            width="140px"
                            :src="'/images/logos/' + warehouse.logo"
                            alt=""
                        />
                    </div>
                    <hr style="height: 2px; background: #353535; margin-top: 0px" />

                </div>
                <!-- Header Section Ends Here -->

                <div style="padding: 0 20px">
                  
                    <div
                        style="
                            display: flex;
                            justify-content: space-between;
                            gap: 5px;
                        "
                    >
                        <span
                            style="
                                display: flex;
                                flex-direction: column;
                                margin-bottom: 0px;
                            "
                        >
                            <span
                                style="font-size: 14px; font-weight: 400"
                                v-show="custom_bill_settings.show_created_by"
                            >
                                Created By: 
                                <span style="font-weight: 700">
                                    {{ invoice_pos.sale.user }}
                                </span>
                            </span>
                            <span v-show="custom_bill_settings.show_phone">
                                Phone: 
                                <span style="font-size: 14px; font-weight: bold">
                                    {{ warehouse.mobile }}
                                </span>
                            </span>

                            <span v-show="custom_bill_settings.show_address && !invoice_pos.sale.city">
                                Address: 
                                <span
                                    style="
                                        font-size: 14px;
                                        font-weight: bold;
                                        width: 200px;
                                        word-wrap: break-word;
                                        overflow-wrap: break-word;
                                        display: inline-block;
                                    "
                                >
                                    {{ warehouse.city }}
                                </span>
                            </span>
                            <span
                                v-show="custom_bill_settings.show_address && invoice_pos.sale.city">
                                Address: 
                                <span
                                    style="
                                        font-size: 14px;
                                        font-weight: bold;
                                        width: 200px;
                                        word-wrap: break-word;
                                        overflow-wrap: break-word;
                                        display: inline-block;
                                    "
                                >
                                    {{ invoice_pos.sale.city }}
                                </span>
                            </span>
                        </span>
                        <span
                            style="
                                display: flex;
                                justify-content: center;
                                align-items: center;
                                margin-top: 0px;
                                margin-bottom: 0px;
                            "
                        >
                            <div id="bar" v-show="custom_bill_settings.show_barcode">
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
                        </span>
                        <span
                            style="
                                display: flex;
                                flex-direction: column;
                                margin-top: 0px;
                                margin-bottom: 0px;
                                text-align: right;
                            "
                        >
                            <span v-show="custom_bill_settings.show_miladi_date" style="font-size: 14px; font-weight: 400">
                                Date: <span style="font-weight: 700">{{ miladi_date }}</span>
                            </span>
                            <span v-show="custom_bill_settings.show_hijri_date" style="font-size: 14px; font-weight: 400">
                                Date: <span style="font-weight: 700">{{hijri_date}}</span>
                            </span>
                            <span
                                v-show="custom_bill_settings.show_customer"
                                style="font-size: 14px; font-weight: 400"
                            >
                                Customer: <span style="font-weight: 700"> {{ invoice_pos.sale.client_name }} </span>
                            </span>
                            <span v-show="custom_bill_settings.show_customer_phone" style="font-size: 14px; font-weight: 400">
                                Phone: <span style="font-weight: 700">{{ invoice_pos.sale.client_phone }}</span>
                            </span>

                            
                        </span>
                    </div>

                    <table
                        style="
                            width: 100%;
                            text-align: center;
                            margin-bottom: 12px;
                            border: 1px solid black;
                            border-collapse: collapse;
                            border-radius: 10px;
                            padding: 6px;
                        "
                    >
                        <tr>
                            <th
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
                                No.
                            </th>
                            <th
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
                                Product Description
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
                                v-show="custom_bill_settings.show_generic_name"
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
                                Generic Name
                            </th>

                            <th
                                v-show="custom_bill_settings.show_expiry_date"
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
                                Exp Date
                            </th>
                            <th
                                v-show="custom_bill_settings.show_manufacture_date"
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
                                Manufacture Date
                            </th>
                            <th
                                v-show="custom_bill_settings.show_batch_no"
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
                                Batch No
                            </th>
                            <th
                                v-show="custom_bill_settings.show_brand"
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
                                Brand
                            </th>
                            <th
                                v-show="custom_bill_settings.show_category"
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
                                Category
                            </th>

                            <th
                                v-show="custom_bill_settings.show_qty"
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
                                QTY
                            </th>
                            <th
                                v-show="custom_bill_settings.show_unit"
                                style="
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                Unit
                            </th>
                            <th
                                v-show="custom_bill_settings.show_price"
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
                                Price
                            </th>
                            <th
                                v-show="custom_bill_settings.show_detail_discount"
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
                                Discount
                            </th>
                            <th
                                v-show="custom_bill_settings.show_sub_total"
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
                                Sub Total
                            </th>
                        </tr>
                        <tr
                            v-for="(detail_invoice, index) in page"
                            :key="index"
                        >
                            <td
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
                            {{  (pageIndex * itemsPerPage) +  index + 1}}
                            </td>
                            <td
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
                                {{ detail_invoice.name }}
                                <p
                                    style="
                                        margin: 0 !important;
                                        padding: 2px !important;
                                    "
                                    v-for="item in detail_invoice.others"
                                >
                                    {{ item.label }}:{{ item.value }}
                                </p>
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
                                v-show="custom_bill_settings.show_generic_name"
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
                                {{ detail_invoice.generic_name }}
                            </td>
                            <td
                                v-show="custom_bill_settings.show_expiry_date"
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
                                {{ detail_invoice.expiry_date }}
                            </td>
                            <td
                                v-show="custom_bill_settings.show_manufacture_date"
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
                                {{ detail_invoice.manufacture_date }}
                            </td>
                            <td
                                v-show="custom_bill_settings.show_batch_no"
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
                                {{ detail_invoice.batch_no }}
                            </td>
                            <td
                                v-show="custom_bill_settings.show_brand"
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
                                {{ detail_invoice.brand_name }}
                            </td>
                            <td
                                v-show="custom_bill_settings.show_category"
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
                                {{ detail_invoice.category_name }}
                            </td>

                            <td
                                v-show="custom_bill_settings.show_qty"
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
                                {{ detail_invoice.quantity }}
                            </td>
                            <td
                                v-show="custom_bill_settings.show_unit"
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
                                {{ detail_invoice.unit_sale }}
                            </td>
                            <td
                                v-show="custom_bill_settings.show_price"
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
                                {{ currencies[detail_invoice.currentIndex].code }}
                                {{ detail_invoice.price }}
                                
                            </td>
                            <td
                                v-show="custom_bill_settings.show_detail_discount"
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
                            {{ formatDetailDiscount(detail_invoice) }}
                            
                            </td>
                            <td
                                v-show="custom_bill_settings.show_sub_total"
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
                                {{ currencies[detail_invoice.currentIndex].code }}
                                {{ detail_invoice.total }}
                                
                            </td>
                        </tr>
                       
                    </table>


                    <!-- Total and Note Section Start Here -->
                    <div style="
                            display: flex;
                            flex-direction: row-reverse;
                            justify-content: space-between;
                        " v-if="pageIndex == paginatedDetails.length - 1">
                        <table
                            style="
                                margin-top: 20px;
                                font-size: 12px;
                                border-collapse: collapse;
                                width: 30%;
                            "
                        >
                            <tr v-show="custom_bill_settings.show_net_total">
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: 700;
                                        padding: 6px;
                                    "
                                >
                                    Net Total
                                </td>
                                <td style="border: 1px solid black; padding: 6px">
                                    {{ invoice_pos.sale.currency }}
                                    {{
                                        parseFloat(invoice_pos.sale.GrandTotal) -
                                        parseFloat(invoice_pos.sale.shipping) + 
                                        parseFloat(invoice_pos.sale.discount)
                                    }}
                                
                                </td>
                            </tr>
                            <tr v-show="custom_bill_settings.show_shiping">
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: 700;
                                        padding: 6px;
                                    "
                                >
                                    Shipping
                                </td>
                                <td style="border: 1px solid black; padding: 6px">
                                    {{ invoice_pos.sale.currency }}
                                    {{ invoice_pos.sale.shipping }}
                                
                                </td>
                            </tr>
                            <tr v-show="custom_bill_settings.show_discount">
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: 700;
                                        padding: 6px;
                                    "
                                >
                                    Discount
                                </td>
                                <td style="border: 1px solid black; padding: 6px">
                                    {{ formatDiscount(invoice_pos.sale) }}
                                </td>
                            </tr>
                            <tr v-show="custom_bill_settings.show_bill_total">
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: 700;
                                        padding: 6px;
                                    "
                                >
                                    Grand Total
                                </td>
                                <td style="border: 1px solid black; padding: 6px">
                                    {{ invoice_pos.sale.currency }}
                                    {{ invoice_pos.sale.GrandTotal }}
                                    
                                </td>
                            </tr>
                            <tr v-show="custom_bill_settings.show_bill_paid">
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: 700;
                                        padding: 6px;
                                    "
                                >
                                    Total Paid
                                </td>
                                <td style="border: 1px solid black; padding: 6px">
                                    {{ invoice_pos.sale.payments }}
                                </td>
                            </tr>

                            <tr v-show="custom_bill_settings.show_current_remains && invoice_pos.sale.current_client_due != 0">
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: 700;
                                        padding: 6px;
                                    "
                                >
                                    Customer Due
                                </td>
                                <td style="border: 1px solid black; padding: 6px">
                                    {{ invoice_pos.sale.currency }}
                                    {{ parseFloat(invoice_pos.sale.current_client_due) }}
                                    
                                </td>
                            </tr>

                            <tr v-show="custom_bill_settings.show_current_remains && invoice_pos.sale.current_provider_due != 0">
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: 700;
                                        padding: 6px;
                                    "
                                >
                                    Provider Due
                                </td>
                                <td style="border: 1px solid black; padding: 6px">
                                    {{ invoice_pos.sale.currency }}
                                    {{ parseFloat(invoice_pos.sale.current_provider_due) }}
                                    
                                </td>
                            </tr>

                            <tr v-show="custom_bill_settings.show_previous_remains && invoice_pos.sale.previous_client_due">
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: 700;
                                        padding: 6px;
                                    "
                                >
                                    Customer Previous Due
                                </td>
                                <td style="border: 1px solid black; padding: 6px">
                                    {{ invoice_pos.sale.previous_client_due }}
                                </td>
                            </tr>

                            <tr v-show="custom_bill_settings.show_total_remains && invoice_pos.sale.total_client_due">
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: 700;
                                        padding: 6px;
                                    "
                                >
                                    Total Customer Due
                                </td>
                                <td style="border: 1px solid black; padding: 6px">
                                    {{ invoice_pos.sale.total_client_due }}
                                </td>
                            </tr>

                            <tr v-show="custom_bill_settings.show_total_remains && invoice_pos.sale.total_provider_due">
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: 700;
                                        padding: 6px;
                                    "
                                >
                                    Total Provider Due
                                </td>
                                <td style="border: 1px solid black; padding: 6px">
                                    {{ invoice_pos.sale.total_provider_due }}
                                </td>
                            </tr>
                        </table>

                        <div style="width: 80%;">
                            <p v-if="invoice_pos.sale.notes">
                                Sale Note: {{ invoice_pos.sale.notes }}
                            </p>
                            <p v-if="custom_bill_settings.note_customer">
                                Note: {{ custom_bill_settings.note_customer }}
                            </p>
                        </div>

                        
                    </div>
                    <!-- Total and Note Section End Here -->
                </div>
                
                <footer class="footer footer-container" style="width: 100%; text-align: center; position : fixed; bottom: 0; ">
                    
                    <template v-if="footerImageURL" style="width: 100%; text-align: center; position : fixed; bottom: 0; ">
                        <div class="custom-header" style="width: 100%; text-align: center; position : fixed; bottom: 0; " >
                            <img :src="footerImageURL" class="header-image" />
                        </div>
                    </template>
                
                </footer>
                <!-- Add page break after each page except the last one -->
                <div v-if="pageIndex < paginatedDetails.length - 1" style="page-break-after: always;"></div>
             </div>
             
        </div>
        <button @click="print_pos()" class="btn btn-outline-primary">
            <i class="i-Billing"></i>
            {{ $t("print") }}
        </button>
    </b-modal>
</template>
<script>
import VueBarcode from "vue-barcode";

export default {
    name: "EnglishBill",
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
        footerImageURL: null,
        saleAmountsTotal: null,
    },
    computed: {
        // Paginate the invoice details into chunks of 20 items
        paginatedDetails() {
           
            const details = this.invoice_pos.details || [];
            const pages = [];

            for (let i = 0; i < details.length; i += this.itemsPerPage) {
                pages.push(details.slice(i, i + this.itemsPerPage));
            }

            return pages;
        },

        itemsPerPage(){
            return this.footerImageURL ? 25 : 30;
        },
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
    mounted() {
        console.log("warehouse mounted english bill", this.warehouse);
    },
};
</script>
