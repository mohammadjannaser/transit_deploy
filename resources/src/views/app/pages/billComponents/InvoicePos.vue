<template>
    <b-modal
        hide-footer
        size="sm"
        scrollable
        id="Show_invoice"
        :title="$t('Invoice_POS')"
    >
        <div id="invoice-POS">
            <div style="max-width: 400px; margin: 0px auto">
                <div class="info">
                    <h2 class="text-center">
                        {{ warehouse.name }}
                    </h2>

                    <p>
                        <span v-show="custom_bill_settings.show_miladi_date" >{{ $t("date") }} : {{ miladi_date }}<br /></span>
                        <span v-show="custom_bill_settings.show_hijri_date">{{ $t("date") }} : {{ hijri_date }}<br /></span>

                        <span v-show="custom_bill_settings.show_address && warehouse.city">
                            {{ $t("Adress") }} : {{ warehouse.city }}<br />
                        </span>
                        <span v-show="custom_bill_settings.show_email && warehouse.email">
                            {{ $t("Email") }} : {{ warehouse.email }}<br />
                        </span>
                        <span v-show="custom_bill_settings.show_phone && warehouse.mobile">
                            {{ $t("Phone") }} : {{ warehouse.mobile }}<br />
                        </span>
                        <span v-show="custom_bill_settings.show_customer && invoice_pos.sale.client_name">
                            {{ $t("Customer") }} :
                            {{ invoice_pos.sale.client_name }}<br />
                        </span>
                        <span v-show="custom_bill_settings.show_customer_phone && invoice_pos.sale.client_phone">
                            {{ $t("Customer_Phone") }} :
                            {{ invoice_pos.sale.client_phone }}<br />
                        </span>
                    </p>
                </div>
                <!-- First Table: Product Details -->
                <table
                    border="1"
                    style="
                        border-collapse: collapse;
                        width: 100%;
                        font-size: 12px;
                    "
                >
                    <thead>
                        <tr style="border: 1px solid black">
                            <th style=" border: 1px solid black; padding: 2px; text-align: center; "  v-text="$t('Product')"></th>
                            <th style="  border: 1px solid black; padding: 2px; text-align: center; " v-text="$t('Qty')"></th>
                            <th style=" border: 1px solid black; padding: 2px; text-align: center; " v-text="$t('Price')" > </th>
                            <th v-if="custom_bill_settings.show_detail_discount"
                                style=" border: 1px solid black; padding: 2px; text-align: center; " v-text="$t('Discount')" >
                            </th>
                            <th style=" border: 1px solid black; padding: 2px; text-align: center;" v-text="$t('SubTotal')"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            style="border: 1px solid black"
                            v-for="detail_invoice in invoice_pos.details"
                            :key="detail_invoice.name"
                        >
                            <td
                                style="
                                    border-left: 1px solid black;
                                    padding: 2px;
                                    text-align: center;
                                "
                            >
                                {{ detail_invoice.name }}
                                <p
                                    v-for="item in detail_invoice.others"
                                    :key="item.label"
                                    style="margin: 0; padding: 2px"
                                >
                                    {{ item.label }}: {{ item.value }}
                                </p>
                            </td>
                            <td
                                style="
                                    border: 1px solid black;
                                    padding: 2px;
                                    text-align: center;
                                "
                            >
                                {{ detail_invoice.quantity }}
                            </td>
                            <td
                                style="
                                    border: 1px solid black;
                                    padding: 2px;
                                    text-align: center;
                                "
                            >
                                {{ detail_invoice.price }}
                                {{ detail_invoice.symbol }}
                            </td>
                            <td
                                v-if="custom_bill_settings.show_detail_discount"
                                style="
                                    border: 1px solid black;
                                    padding: 2px;
                                    text-align: center;
                                "
                            >
                                {{ formatDetailDiscount(detail_invoice) }}
                              
                            </td>
                            <td
                                style="
                                    border: 1px solid black;
                                    padding: 2px;
                                    text-align: center;
                                "
                            >
                                {{ detail_invoice.total }}
                                {{ detail_invoice.symbol }}
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Second Table: Discounts, Shipping, and Totals -->
                <table
                    style="
                        border-collapse: collapse;
                        width: 100%;
                        font-size: 12px;
                        margin-top: 10px;
                    ">
                    <tbody>
                        <!-- Discount Row -->
                        <tr v-if="custom_bill_settings.show_discount && invoice_pos.sale.discount > 0">
                            <td colspan="2" class="total">
                                {{ $t("Discount") }}
                            </td>
                            <td
                                colspan="2"
                                style="text-align: right"
                                class="total"
                            >
                                {{ formatDiscount(invoice_pos.sale) }}
                            </td>
                        </tr>

                        <!-- Shipping Row -->
                        <tr v-if="custom_bill_settings.show_shipping && invoice_pos.sale.shipping > 0">
                            <td colspan="2" class="total">
                                {{ $t("Shipping") }}
                            </td>
                            <td
                                colspan="2"
                                style="text-align: right"
                                class="total"
                            >
                                {{ invoice_pos.sale.currency }}
                                {{ invoice_pos.sale.shipping }}
                            </td>
                        </tr>

                        <!-- Grand Total -->
                        <tr >
                            <td colspan="2" class="total">
                                {{ $t("TotalAmount") }}
                            </td>
                            <td
                                colspan="2"
                                style="text-align: right"
                                class="total"
                            >
                                {{ invoice_pos.sale.currency }}
                                {{ invoice_pos.sale.GrandTotal }}
                            </td>
                        </tr>

                        <!-- Paid Amount (Only if Paid) -->
                        <tr>
                            <td colspan="2" class="total">{{ $t("Paid") }}:</td>
                            <td
                                colspan="2"
                                style="text-align: right"
                                class="total"
                            >
                            {{ invoice_pos.sale.payments }}
                            </td>
                        </tr>

                        <!-- Balance -->
                        <tr v-show="custom_bill_settings.show_current_remains && invoice_pos.sale.current_client_due != 0">
                            <td colspan="2" class="total">
                                باقی فعلی
                            </td>
                            <td
                                colspan="2"
                                style="text-align: right"
                                class="total"
                            >
                           
                            {{ invoice_pos.sale.currency }}
                            {{ formatNumber(invoice_pos.sale.current_client_due,2) }}
                            </td>
                        </tr>

                        <tr v-show="custom_bill_settings.show_current_remains && invoice_pos.sale.current_provider_due != 0">
                            <td colspan="2" class="total">
                                طلب فعلی
                            </td>
                            <td
                                colspan="2"
                                style="text-align: right"
                                class="total"
                            >
                            {{ invoice_pos.sale.currency }}
                            {{ formatNumber(invoice_pos.sale.current_provider_due,2) }}
                            
                            </td>
                        </tr>

                        <tr v-show="custom_bill_settings.show_previous_remains && invoice_pos.sale.previous_client_due">
                            <td colspan="2" class="total">باقی قبلی </td>
                            <td colspan="2" style="text-align: right" class="total">
                                {{ invoice_pos.sale.previous_client_due }}
                            </td> 
                        </tr>

                        <tr v-show="custom_bill_settings.show_total_remains && invoice_pos.sale.total_client_due != 0">
                            <td colspan="2" class="total"> جمله باقیات </td>
                            <td colspan="2" style="text-align: right" class="total">
                                {{ invoice_pos.sale.total_client_due }}
                            </td>
                        </tr>

                        <tr v-show="custom_bill_settings.show_total_remains && invoice_pos.sale.total_provider_due != 0">
                            <td colspan="2" class="total">
                                جمله طلبات
                            </td>
                            <td
                                colspan="2"
                                style="text-align: right"
                                class="total"
                            >
                                {{ invoice_pos.sale.total_provider_due }}
                            </td>
                        </tr>
                        
                    </tbody>
                </table>

                <div id="legalcopy" class="ml-2">
                    <p v-if="invoice_pos.sale.notes">
                        Sale Note: {{ invoice_pos.sale.notes }}
                    </p>
                    <p class="legal" v-show="custom_bill_settings.show_note">
                        <strong>{{
                            custom_bill_settings.note_customer
                        }}</strong>
                    </p>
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
                </div>
            </div>
        </div>
        <button @click="printPos" class="btn btn-outline-primary">
            <i class="i-Billing"></i>
            {{ $t("print") }}
        </button>
    </b-modal>
</template>

<script>
import VueBarcode from "vue-barcode";

export default {
    name: "InvoicePos",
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
    },
    methods: {
        printPos() {
            setTimeout(() => {
                this.$emit("print-pos");
            }, 3000);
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
       
    },
};
</script>
