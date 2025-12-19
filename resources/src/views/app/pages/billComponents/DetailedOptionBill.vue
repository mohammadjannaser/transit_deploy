<template>
     <b-modal
            hide-footer
            class="bill-modal"
            scrollable
            id="Show_invoice"
            :title="$t('Invoice_POS')"
        >
            <div id="invoice-POS" class="main-container">
                <template v-if="headerImageURL">
                    <div class="custom-header" v-if="headerImageURL">
                        <img :src="headerImageURL" class="header-image" />
                    </div>
                    <br />
                </template>
                <template v-else>
                    <div class="header">
                        <img
                            :src="'/images/logos/' + warehouse.logo"
                            width="60"
                            id="logo"
                        />
                        <div class="companies-bio">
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
                        <div class="client-bio">
                            <div class="info">
                                <P>{{ miladi_date }}</P>
                                <P>{{ hijri_date }}</P>
                                <div
                                    id="bar"
                                    v-show="pos_settings.show_barcode"
                                >
                                    <barcode
                                        class="barcode"
                                        :format="barcodeFormat"
                                        :value="invoice_pos.sale.Ref"
                                        textmargin="0"
                                        fontoptions="bold"
                                        fontSize="15"
                                        height="25"
                                        width="1"
                                    >
                                    </barcode>
                                </div>
                            </div>

                            <div class="info-client">
                                <h1>معلومات مشتری</h1>
                                <p>
                                    <span>{{
                                        invoice_pos.sale.client_name
                                    }}</span>
                                    <img :src="'/icons/contact.png'" alt="" />
                                </p>
                                <p>
                                    <span>{{
                                        invoice_pos.sale.client_phone
                                    }}</span>
                                    <img :src="'/icons/phone.png'" alt="" />
                                </p>
                                <p>
                                    <span>{{
                                        invoice_pos.sale.client_address
                                    }}</span
                                    ><img :src="'/icons/location.png'" alt="" />
                                </p>
                            </div>
                        </div>
                        <table class="genral-bill-table">
                            <tr>
                                <th>قیمت مجموع</th>
                                <th                             
                                v-if="custom_bill_settings.show_detail_discount"
                                >تخفیف</th>
                                <th>قیمت</th>
                                <th>واحد</th>
                                <th>تعداد</th>
                                

                                <th

v-for="(value, key) in unique_product_identifiers"

>
    {{ value.value }}
</th>
                                <th>نام محصول</th>
                                <th>شماره</th>
                            </tr>

                          
                            <tr
                                v-for="(
                                    detail_invoice, index
                                ) in invoice_pos.details"
                                :key="index"
                            >
                                <td style="text-align: right">
                                    {{ detail_invoice.total }}
                                    {{ detail_invoice.currency }}
                                </td>
                                <td 
                                v-if="custom_bill_settings.show_detail_discount"
                                style="text-align: right">
                                    {{ detail_invoice.discount }}
                                    {{ detail_invoice.discount_method ==='fixed' ? detail_invoice.symbol : '%' }}
                                    <!-- {{ detail_invoice.discount_symbol }}
                        ({{ detail_invoice.discount_net }} {{ detail_invoice.currency }} ) -->
                                </td>
                                <td style="text-align: right">
                                    {{detail_invoice.price}}
                                    {{ detail_invoice.currency }}
                                </td>
                                <td>{{ detail_invoice.unit_sale }}</td>
                                <td style="text-align: right">
                                    {{ detail_invoice.quantity }}
                                </td>

                              

                                <td
    v-for="(header, key) in unique_product_identifiers"
    :key="key"

>
    <div v-for="(item, index) in detail_invoice.identifiers" :key="index">
        {{ item[key]?.value || "" }}
    </div>
</td>


                                <td style="text-align: right">
                                    {{ detail_invoice.name }}
                                    <p style="margin:0 !important;padding: 2px !important;" v-for="item in detail_invoice.others">{{ item.label }}:{{ item.value }}</p>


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
                                    {{ index + 1 }}
                                </td>
                            </tr>
                        </table>
                    </main>

                    <table style="border-collapse: collapse; width: 40%">
                       
                        <tr>
                            <td style="padding: 5px">
                                {{
                parseFloat(invoice_pos.sale.GrandTotal) - parseFloat(invoice_pos.sale.shipping)
                +
                parseFloat(invoice_pos.sale.discount),

                                }}
                                {{ invoice_pos.sale.currency }}
                            </td>
                            <td style="text-align: right; padding: 5px">
                                مجموع خالص اجناس
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 5px">
                                {{
                    invoice_pos.sale.shipping,

                                }}
                                {{ invoice_pos.sale.currency }}
                            </td>
                            <td style="text-align: right; padding: 5px">
                                کرایه راه
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 5px">
                                {{ invoice_pos.sale.discount }}
                                {{ invoice_pos.sale.discount_symbol }}
                                ({{ invoice_pos.sale.discount_net }} {{ invoice_pos.sale.currency }})
                            </td>
                            <td style="text-align: right; padding: 5px">
                                تخفیف
                            </td>
                        </tr>

                        <tr>
                            <td style="padding: 5px">
                                {{
                    invoice_pos.sale.GrandTotal,

                                }}
                                {{ invoice_pos.sale.currency }}
                            </td>
                            <td style="text-align: right; padding: 5px">
                                جمله
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 5px">
                                {{ invoice_pos.sale.paid_amount_in_different_currencies }}
                            </td>
                            <td style="text-align: right; padding: 5px">
                                رسید
                            </td>
                        </tr>

                        <tr>
                            <td style="padding: 5px">
                                {{ totalClientDue }}
                            </td>
                            <td style="text-align: right; padding: 5px">
                                بیلانس
                            </td>
                        </tr>
                    </table>
                </div>

                <span class="clear_fixed" id="bottom-item"></span>
                <span v-if="invoice_pos.sale.notes">
                    نوت فروش: {{ invoice_pos.sale.notes }}
                </span>
                <footer class="footer footer-container">
                    <template v-if="footerImageURL">
                        <div class="custom-header">
                            <img :src="footerImageURL" class="header-image" />
                        </div>
                    </template>
                    <template v-else>
                        <div class="footer-content">
                            <div class="notice">
                                <p>
                                    نوت:{{ custom_bill_settings.note_customer }}
                                </p>
                            </div>
                            <div class="contact">
                                <p>
                                    <span v-show="pos_settings.show_address">{{
                                        invoice_pos.setting.CompanyAdress
                                    }}</span>
                                    <img
                                        :src="'/icons/location.png'"
                                        alt="this picture may be contact image"
                                    />
                                </p>
                                <p>
                                    <span v-show="pos_settings.show_phone">{{
                                        invoice_pos.setting.CompanyPhone
                                    }}</span>
                                    <img
                                        :src="'/icons/phone.png'"
                                        alt="this picture may be phone image"
                                    />
                                </p>
                                <p>
                                    <span v-show="pos_settings.show_email">{{
                                        invoice_pos.setting.email
                                    }}</span
                                    ><img
                                        :src="'/icons/whatsapp.png'"
                                        alt="this picture may be location image"
                                    />
                                </p>
                            </div>
                        </div>
                    </template>
                </footer>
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
    name: "DetailedOptionBill",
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
    methods: {
      printPos() {
        this.$emit("print-pos");
      },
      
    },
  };
  </script>