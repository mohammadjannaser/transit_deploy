<template>

         <b-modal

            hide-footer
            class="bill-modal"
            scrollable
            id="Show_invoice"
            :title="$t('Invoice_POS')"
            >
            <div id="invoice-POS" class="main-container">

                <div v-for="(page, pageIndex) in paginatedDetails" :key="pageIndex">

                    <template v-if="headerImageURL">
                        <div class="custom-header" v-if="headerImageURL">
                            <img :src="headerImageURL" class="header-image" />
                        </div>
                        <br />
                        
                    </template>

                    <template v-else>

                        <div class="header" style="margin-left: 30px; margin-block-end: 30px; margin-bottom: 30px;">
                            <img
                                :src="'/images/logos/' + warehouse.logo"
                                width="60"
                                id="logo"
                            />
                            <div class="companies-bio" style="margin-right: 30px;">
                                <h1>
                                    {{ warehouse.name }}
                                </h1>
                                <h6>{{ warehouse.footer }}</h6>
                            </div>
                        </div>
                        
                    </template>

                    <span class="clear_fixed"></span>

                    <div class="main-container-content">
                        <main class="main">

                        <div style="
                            display: flex;
                            justify-content: space-between;
                            margin-left: 30px;
                            margin-right: 30px;
                            gap: 5px;">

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
                                
                                <span style="font-size: 14px; font-weight: 400;direction: rtl;">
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

                            
                            <table class="genral-bill-table" style="margin-left: 30px; margin-right: 30px; margin-top: 5px;">
                                <tr>
                                    <th style="width: 18%;" >قیمت مجموع</th>
                                    <th                             
                                    v-if="custom_bill_settings.show_detail_discount"
                                    style="width: 8%;"
                                    >تخفیف</th>
                                    <th style="width: 15%;">قیمت</th>
                                    <th style="width: 12%;">واحد</th>
                                    <th style="width: 8%;">تعداد</th>
                                    

                                    <th
                                        v-for="(value, key) in unique_product_identifiers"
                                        style="width: 35%;"
                                        >
                                        {{ value.value }}
                                        </th>
                                    <th style="width: 35%;">نام محصول</th>
                                    <th style="width: 8%;">شماره</th>
                                </tr>

                            
                                <tr
                                    v-for="(
                                        detail_invoice, index
                                    ) in page"
                                    :key="index"
                                    style="width: 18%;"
                                >
                                    <td style="text-align: right">
                                        {{ detail_invoice.currency }}
                                        {{ detail_invoice.total }}
                                        
                                    </td>
                                    <td 
                                    v-if="custom_bill_settings.show_detail_discount"
                                
                                    style="text-align: right; width: 8%;">
                                        {{ formatDetailDiscount(detail_invoice) }}
                        
                                    </td>
                                    <td style="text-align: right; width: 15%;">
                                        {{ detail_invoice.currency }}
                                        {{detail_invoice.price}}
                                        
                                    </td>
                                    <td>{{ detail_invoice.unit_sale }}</td>
                                    <td style="text-align: right; width: 8%;">
                                        {{ detail_invoice.quantity }}
                                    </td>

                                

                                    <td
                                        v-for="(header, key) in unique_product_identifiers"
                                        :key="key" style="text-align: right; width: 35%;"
                                        >
                                        <div v-for="(item, index) in detail_invoice.identifiers" :key="index">
                                            {{ item[header.key] || "" }}
                                        </div>
                                        </td>


                                    <td style="text-align: right">
                                        {{ detail_invoice.name }}
                                        <p style="margin:0 !important;padding: 2px !important; width: 35% !important;" 

                                        v-for="item in detail_invoice.others">{{ item.label }}:{{ item.value }}</p>


                                        <br
                                            v-show="
                                                detail_invoice.is_expire_date &&
                                                detail_invoice.expiry_date !== null
                                            "
                                        />
                                        <span
                                            style="text-align: left"
                                            v-show="
                                                detail_invoice.is_expire_date &&
                                                detail_invoice.expiry_date !== null
                                            "
                                            >{{ $t("Exp Date") }} :
                                            {{ detail_invoice.expiry_date }}</span
                                        >
                                        <br
                                            v-show="
                                                detail_invoice.is_batch_no_set &&
                                                detail_invoice.batch_no !== null
                                            "
                                        />
                                        <span
                                            style="text-align: left"
                                            v-show="
                                                detail_invoice.is_batch_no_set &&
                                                detail_invoice.batch_no !== null
                                            "
                                            >{{ $t("BatchNo") }} :
                                            {{ detail_invoice.batch_no }}</span
                                        >
                                    </td>
                                    <td style="text-align: right">
                                        {{  (pageIndex * itemsPerPage) +  index + 1}}
                                    </td>
                                </tr>
                            </table>
                        </main>


                        <table v-if="pageIndex == paginatedDetails.length - 1" class="invoice-total-table" style=" 
                            width: 40%;
                            margin-left: 30px;
                            margin-right: 30px;
                            margin-top: 4px;"
                            >
                            
                            <tr v-show="custom_bill_settings.show_net_total">
                                <td style="padding: 5px" > 
                                    {{ invoice_pos.sale.currency }}
                                    {{
                                        parseFloat(invoice_pos.sale.GrandTotal) - parseFloat(invoice_pos.sale.shipping)
                                        +
                                        parseFloat(invoice_pos.sale.discount),

                                    }}
                                    
                                </td>
                                <td style="text-align: right; padding: 5px">
                                    مجموع خالص اجناس
                                </td>
                            </tr>
                            <tr v-show="custom_bill_settings.show_shiping">
                                <td style="padding: 5px">
                                    {{ invoice_pos.sale.currency }}
                                    {{ invoice_pos.sale.shipping }}
                                </td>
                                <td style="text-align: right; padding: 5px">
                                    کرایه راه
                                </td>
                            </tr>
                            <tr v-show="custom_bill_settings.show_discount">
                                <td style="padding: 5px">
                                    {{ formatDiscount(invoice_pos.sale) }}
                                </td>
                                <td style="text-align: right; padding: 5px">
                                    تخفیف
                                </td>
                            </tr>

                            <tr>
                                <td style="padding: 5px">
                                    {{ invoice_pos.sale.currency }}
                                    {{invoice_pos.sale.GrandTotal}}
                                    
                                </td>
                                <td style="text-align: right; padding: 5px">
                                    جمله
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 5px">
                                    {{ invoice_pos.sale.payments }}
                                    
                                </td>
                                <td style="text-align: right; padding: 5px">
                                    رسید
                                </td>
                            </tr>

                            <tr v-show="custom_bill_settings.show_current_remains && invoice_pos.sale.current_client_due != 0">
                                <td style="padding: 5px">
                                    {{ invoice_pos.sale.currency }}
                                    {{ parseFloat(invoice_pos.sale.current_client_due) }}
                                    
                                    
                                </td>
                                <td style="text-align: right; padding: 5px">
                                    باقی فعلی

                                </td>
                            </tr>

                            <tr v-show="custom_bill_settings.show_current_remains && invoice_pos.sale.current_provider_due != 0">
                                <td style="padding: 5px"> {{ invoice_pos.sale.currency }}
                                    {{ parseFloat(invoice_pos.sale.current_provider_due) }}
                                    
                                    
                                </td>
                                <td style="text-align: right; padding: 5px">طلب فعلی </td>
                            </tr>

                            <tr v-show="custom_bill_settings.show_previous_remains && invoice_pos.sale.previous_client_due">
                                <td style="padding: 5px"> {{ invoice_pos.sale.previous_client_due }} </td>
                                <td style="text-align: right; padding: 5px"> باقی قبلی</td>
                            </tr>

                            
                            <tr v-show="custom_bill_settings.show_total_remains && invoice_pos.sale.total_client_due != 0">
                                <td style="padding: 5px"> {{ invoice_pos.sale.total_client_due }}</td>
                                <td style="text-align: right; padding: 5px"> جمله باقیات</td>
                            </tr>

                            <tr v-show="custom_bill_settings.show_total_remains && invoice_pos.sale.total_provider_due">
                                <td style="padding: 5px">
                                    {{ invoice_pos.sale.total_provider_due }}
                                    
                                </td>
                                <td style="text-align: right; padding: 5px">
                                    جمله طلبات
                                </td>
                            </tr>

                            
                        </table>
                    </div>

                    <span class="clear_fixed" id="bottom-item"></span>
                    <span v-if="invoice_pos.sale.notes">
                        نوت فروش: {{ invoice_pos.sale.notes }}
                    </span>
                
            

                    <footer v-if="footerImageURL" class="footer footer-container" style="width: 100%; text-align: center; position : fixed; bottom: 0; ">
                        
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
            <button class="btn btn-outline-primary">
                <i class="i-Billing"></i>
                {{ $t("print") }}
            </button>
</b-modal>
</template>
<script>
 import VueBarcode from "vue-barcode";

 export default {
   name: "ColorFullInvoice",
    components:{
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
     totalClientDue:null,
     headerImageURL:null,
     footerImageURL:null,
     pos_settings:null,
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
            return this.footerImageURL ? 20 : 25;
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
 };
 </script>