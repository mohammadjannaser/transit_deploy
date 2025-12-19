<template>
    <b-modal
        hide-footer
        class="bill-modal"
        scrollable
        id="Show_invoice"
        :title="$t('Invoice_POS')"
    >
        <!-- Invoice Section -->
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
                    "
                >
                    <img
                        class="logo"
                        width="140px"
                        :src="'/images/' + invoice_pos.setting.logo"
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
                            {{ invoice_pos.setting.CompanyName }}
                        </h1>
                        <p
                            style="
                                font-size: 28px;
                                font-weight: 800;
                                line-height: 20.06px;
                                text-align: left;
                            "
                        >
                            {{ invoice_pos.setting.footer }}
                        </p>
                    </div>
                </div>
                <br />
                <hr style="height: 2px; background: #353535; margin-top: 0px" />
                <br />
                <div
                    style="
                        display: flex;
                        justify-content: space-between;
                        gap: 5px;
                    "
                >
                    <div
                        style="
                            display: flex;
                            flex-direction: column;
                            text-align: left;
                        "
                    >
                        <span style="font-size: 16px; font-weight: 400">
                            <span style="font-size: 16px; font-weight: 700">
                                {{ miladi_date }}
                            </span>
                            :تاریخ میلادی
                        </span>
                    </div>

                    <div style="display: flex; flex-direction: column">
                        <span
                            style="
                                font-size: 16px;
                                font-weight: 400;
                                text-align: right;
                                direction: rtl;
                            "
                        >
                            تاریخ هجری شمسی :
                            <span style="font-weight: 700; text-align: right">
                                {{ hijri_date }}
                            </span>
                        </span>
                    </div>
                </div>
                <br />
                <hr style="height: 2px; background: #353535; margin-top: 0px" />
                <br />
                <div
                    style="
                        display: flex;
                        justify-content: space-between;
                        gap: 5px;
                    "
                >
                    <div
                        style="
                            display: flex;
                            flex-direction: column;
                            text-align: left;
                        "
                    >
                        <span style="font-size: 16px; font-weight: 400">
                            <span style="font-size: 16px; font-weight: 700">
                                {{ invoice_pos.sale.tazkiraNo }}
                            </span>
                            :نمبر تذکره</span
                        >

                        <span
                            style="
                                font-size: 16px;
                                font-weight: 400;
                                text-align: left;
                            "
                        >
                            <span
                                style="
                                    font-size: 16px;
                                    font-weight: 700;
                                    text-align: left;
                                "
                            >
                                {{ invoice_pos.sale.client_phone }}
                            </span>
                            :نمبر تماس خریدار
                        </span>

                        <span
                            style="
                                font-size: 16px;
                                font-weight: 400;
                                text-align: left;
                            "
                        >
                            <span style="font-size: 16px; font-weight: 700">
                                {{ invoice_pos.sale.Ref }}
                            </span>
                            :نمبر مسلسل
                        </span>
                    </div>

                    <div style="display: flex; flex-direction: column">
                        <span
                            style="
                                font-size: 16px;
                                font-weight: 400;
                                text-align: right;
                                direction: rtl;
                            "
                        >
                            اسم خریدار:
                            <span style="font-weight: 700; text-align: right">
                                {{ invoice_pos.sale.client_name }}
                            </span>
                        </span>

                        <span
                            style="
                                font-size: 16px;
                                font-weight: 400;
                                text-align: right;
                                direction: rtl;
                            "
                        >
                            سکونت اصلی:
                            <span
                                style="
                                    font-size: 16px;
                                    font-weight: 700;
                                    text-align: right;
                                    word-wrap: break-word;
                                    overflow-wrap: break-word;
                                    display: inline-block;
                                "
                            >
                                {{ invoice_pos.sale.client_previous_address }}
                            </span>
                        </span>

                        <span
                            style="
                                font-size: 16px;
                                font-weight: 400;
                                text-align: right;
                                direction: rtl;
                            "
                        >
                            سکونت فعلی:
                            <span
                                style="
                                    font-size: 16px;
                                    font-weight: 700;
                                    text-align: right;
                                    word-wrap: break-word;
                                    overflow-wrap: break-word;
                                    display: inline-block;
                                "
                            >
                                {{ invoice_pos.sale.client_address }}
                            </span>
                        </span>
                    </div>
                </div>

                <br />
                <hr style="height: 2px; background: #353535; margin-top: 0px" />
                <br />
                <p dir="auto">
                    {{ systemBill?.custom_text1 }}
                </p>

                <br />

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
                                border: 1px solid black;
                                border-collapse: collapse;
                                border-radius: 10px;
                                padding: 5px;
                                font-size: 14px;
                                font-weight: 700;
                                line-height: 15px;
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
                            قیمت
                        </th>
                        <th
                        v-if="custom_bill_settings.show_detail_discount"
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
                            تخفیف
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
                            مجموعه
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
                                font-size: 14px;
                                font-weight: 400;
                                line-height: 15px;
                                border: 1px solid black;
                                border-collapse: collapse;
                                border-radius: 10px;
                                padding: 5px;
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
                            {{ detail_invoice.price }}
                            {{ detail_invoice.currency }}
                        </td>
                        <td
                        v-if="custom_bill_settings.show_detail_discount"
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
                        ({{ detail_invoice.discount_net }} {{ detail_invoice.currency }} )
                        {{ detail_invoice.discount }}{{ detail_invoice.discount_symbol }}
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
                            {{ detail_invoice.total }}
                            {{ detail_invoice.currency }}
                        </td>
                    </tr>

                    <tr style="border: none">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>
                            <span
                                style="
                                    font-size: 14px;
                                    padding: 6px;
                                    line-height: 15px;
                                "
                            >
                                مجموعه: {{ saleAmountsTotal }}
                            </span>
                        </td>
                    </tr>
                </table>

                <p style="text-align: right" dir="auto">
                    <!-- آدرس مرکزی : جاده میوند جوار مارکیت تجارتی خان پلازا
                        کابل, افغانستان . -->
                    {{ systemBill?.custom_text2 }}
                </p>
                <p style="text-align: right" dir="auto">
                    <!-- آدرس دوم : شهر نو چهارای انصاری فردوس مارکیت . -->
                    {{ systemBill?.custom_text3 }}
                </p>
                <br />
                <!-- invoice_pos.sale.client_name -->
                <p style="text-align: right" dir="auto">
                    <!-- موتر سیکلت متذکره صحی و سالم با اسناد اصلی گمرکی به
                        تاریخ ذکر شده تسلیم محترم ({{
                            invoice_pos.sale.client_name
                        }}
                        ) گردیده و هیچ گونه ادعای بعدی قابل قبول نیست. -->
                    {{ systemBill?.custom_text4 }}
                </p>

                <p style="text-align: right" dir="auto">
                    <!-- موتر سیکلت فروخته شده بعد از تاریخ متذکره مسولیت ترافیکی
                        و جرایم جنای مربوط خریدار میگردد. -->
                    {{ systemBill?.custom_text5 }}
                </p>

                <p dir="auto" v-if="invoice_pos.sale.notes">
                    <span>نوت فروش: {{ invoice_pos.sale.notes }}</span>
                </p>
                <p dir="auto" v-if="custom_bill_settings.note_customer">
                    <span>نوت: {{ custom_bill_settings.note_customer }}</span>
                </p>
            </div>
        </div>

        <button @click="print_pos()" class="btn btn-outline-primary">
            <i class="i-Billing"></i>
            {{ $t("print") }}
        </button>
    </b-modal>
</template>
<script>
export default {
    name: "PersianBill",
    props: {
        invoice_pos: Object,
        custom_bill_settings: Object,
        barcodeFormat: String,
        miladi_date: String,
        hijri_date: String,
        unique_product_identifiers: Array,
        label_other_label: Array,
        totalClientDue: null,
        headerImageURL: null,
        pos_settings: null,
        systemBill: null,
        saleAmountsTotal: null,
    },
    methods: {
        printPos() {
            this.$emit("print-pos");
        },
    },
    mounted(){
        console.log('imageheader when mounted',this.headerImageURL)
    }
};
</script>
