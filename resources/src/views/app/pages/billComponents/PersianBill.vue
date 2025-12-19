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
                            margin-left: 30px;
                            margin-right: 30px;
                        "
                    >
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

                </div>
            

                <div>

                    <div style="margin-left: 30px; margin-right: 30px;">
                        <div style=" display: flex; justify-content: space-between; gap: 5px; " >
                            <div style="
                                    display: flex;
                                    flex-direction: column;
                                    justify-content: start;
                                    align-items: start;
                                " >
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

                        <!-- Loop through pages -->
                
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
                                    v-show="custom_bill_settings.show_generic_name"
                                    style="
                                        font-size: 14px;
                                        font-weight: 700;
                                        line-height: 15px;
                                        border: 1px solid black;
                                        border-collapse: collapse;
                                        border-radius: 10px;
                                        padding: 5px;
                                    "
                                >
                                    نام اقتصادی
                                </th>
                                <th
                                    v-show="custom_bill_settings.show_expiry_date"
                                    style="
                                        font-size: 14px;
                                        font-weight: 700;
                                        line-height: 15px;
                                        border: 1px solid black;
                                        border-collapse: collapse;
                                        border-radius: 10px;
                                        padding: 5px;
                                    "
                                >
                                    تاریخ انقضاء
                                </th>
                                <th
                                    v-show="custom_bill_settings.show_manufacture_date"
                                    style="
                                        font-size: 14px;
                                        font-weight: 700;
                                        line-height: 15px;
                                        border: 1px solid black;
                                        border-collapse: collapse;
                                        border-radius: 10px;
                                        padding: 5px;
                                    "
                                >
                                    تاریخ تولید
                                </th>
                                <th
                                    v-show="custom_bill_settings.show_batch_no"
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
                                    نمبر بچ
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

                            <tr v-for="(detail_invoice, index) in page" :key="index" >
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
                                    {{  (pageIndex * itemsPerPage) +  index + 1}}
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
                                    v-show="custom_bill_settings.show_generic_name"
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
                                    {{ detail_invoice.generic_name }}
                                </td>
                                <td
                                    v-show="custom_bill_settings.show_expiry_date"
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
                                    {{ detail_invoice.expiry_date }}
                                </td>
                                <td
                                    v-show="custom_bill_settings.show_manufacture_date"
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
                                    {{ detail_invoice.manufacture_date }}
                                </td>
                                <td
                                    v-show="custom_bill_settings.show_batch_no"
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
                                    {{ detail_invoice.batch_no }}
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
                                    {{ currencies[detail_invoice.currentIndex].code }}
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
                                {{ formatDetailDiscount(detail_invoice) }}
                            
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
                                    {{ currencies[detail_invoice.currentIndex].code }}
                                </td>
                                
                            </tr>

                        
                        </table>

                    
              
                
                        <div v-if="pageIndex == paginatedDetails.length - 1"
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
                            <div style="margin-left: 0px !important; width: 40%;">
                                <table
                                    style="
                                        width: auto; /* Adjusts width based on content */
                                        margin-top: 20px;
                                        border-collapse: collapse;
                                        table-layout: auto; /* Allows table to resize automatically */
                                    "
                                >
                                    <tr v-show="custom_bill_settings.show_net_total">
                                        <td
                                            style="
                                                border: 1px solid black;
                                                text-align: center;
                                                padding: 5px; /* Reduced padding for autofitting */
                                                white-space: nowrap; /* Prevent wrapping, if necessary */
                                            "
                                        >
                                            {{
                                                parseFloat(invoice_pos.sale.GrandTotal) -
                                                parseFloat(invoice_pos.sale.shipping) + 
                                                parseFloat(invoice_pos.sale.discount)
                                            }}
                                            {{ invoice_pos.sale.currency }}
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
                                            مجموع خالص اجناس
                                        </td>
                                    </tr>

                                    <tr v-show="custom_bill_settings.show_shiping">
                                        <td
                                            style="
                                                border: 1px solid black;
                                                text-align: center;
                                                padding: 5px; /* Reduced padding for autofitting */
                                                white-space: nowrap; /* Prevent wrapping, if necessary */
                                            "
                                        >
                                            {{ invoice_pos.sale.shipping }}
                                            {{ invoice_pos.sale.currency }}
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
                                            کرایه راه
                                        </td>
                                    </tr>

                                    <tr v-show="custom_bill_settings.show_discount">
                                        <td
                                            style="
                                                border: 1px solid black;
                                                text-align: center;
                                                padding: 5px; /* Reduced padding for autofitting */
                                                white-space: nowrap; /* Prevent wrapping, if necessary */
                                            "
                                        >
                                    
                                            {{ formatDiscount(invoice_pos.sale) }}
                                        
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
                                            تخفیف
                                        </td>
                                    </tr>

                                    <tr v-show="custom_bill_settings.show_bill_total">
                                        <td
                                            style="
                                                border: 1px solid black;
                                                text-align: center;
                                                padding: 5px; /* Reduced padding for autofitting */
                                                white-space: nowrap; /* Prevent wrapping, if necessary */
                                            "
                                        >
                                            {{ invoice_pos.sale.GrandTotal }}
                                            {{ invoice_pos.sale.currency }}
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
                                            جمله
                                        </td>
                                    </tr>

                                    <tr v-show="custom_bill_settings.show_bill_paid">
                                        <td
                                            style="
                                                border: 1px solid black;
                                                text-align: center;
                                                padding: 5px; /* Reduced padding for autofitting */
                                                white-space: nowrap; /* Prevent wrapping, if necessary */
                                            "
                                        >
                                            {{ invoice_pos.sale.payments }}
                                        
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
                                            رسید
                                        </td>
                                    </tr>

                                    <tr v-show="custom_bill_settings.show_current_remains && invoice_pos.sale.current_client_due != 0">
                                        <td
                                            style="
                                                border: 1px solid black;
                                                text-align: center;
                                                padding: 5px; 
                                                white-space: nowrap;
                                            "
                                        >
                                            {{ parseFloat(invoice_pos.sale.current_client_due) }}
                                            {{ invoice_pos.sale.currency }}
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
                                            باقی فعلی
                                        </td>
                                    </tr>

                                    <tr v-show="custom_bill_settings.show_current_remains && invoice_pos.sale.current_provider_due != 0">
                                        <td
                                            style="
                                                border: 1px solid black;
                                                text-align: center;
                                                padding: 5px; 
                                                white-space: nowrap;
                                            "
                                        >
                                            {{ parseFloat(invoice_pos.sale.current_provider_due) }}
                                            {{ invoice_pos.sale.currency }}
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
                                            طلب فعلی
                                        </td>
                                    </tr>

                                    <tr v-show="custom_bill_settings.show_previous_remains && invoice_pos.sale.previous_client_due">
                                        <td
                                            style="
                                                border: 1px solid black;
                                                text-align: center;
                                                padding: 5px; 
                                                white-space: nowrap;
                                            "
                                        >
                                        {{ invoice_pos.sale.previous_client_due }}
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
                                            باقی قبلی
                                        </td>
                                    </tr>

                                


                                    <tr v-show="custom_bill_settings.show_total_remains && invoice_pos.sale.total_client_due">
                                        <td
                                            style="
                                                border: 1px solid black;
                                                text-align: center;
                                                padding: 5px; /* Reduced padding for autofitting */
                                                white-space: nowrap; /* Prevent wrapping, if necessary */
                                            "
                                        >
                                            {{ invoice_pos.sale.total_client_due }}
                                        </td>
                                        <td
                                            style="
                                                border: 1px solid black;
                                                font-weight: bold;
                                                width: 60%;
                                                text-align: right;
                                                padding: 5px; /* Reduced padding for autofitting */
                                                white-space: nowrap; /* Prevent wrapping, if necessary */
                                            "
                                        >
                                            جمله باقیات
                                        </td>
                                    </tr>

                                    <tr v-show="custom_bill_settings.show_total_remains && invoice_pos.sale.total_provider_due">
                                        <td
                                            style="
                                                border: 1px solid black;
                                                text-align: center;
                                                padding: 5px; /* Reduced padding for autofitting */
                                                white-space: nowrap; /* Prevent wrapping, if necessary */
                                            "
                                        >
                                            {{ invoice_pos.sale.total_provider_due }}
                                        </td>
                                        <td style="
                                                border: 1px solid black;
                                                font-weight: bold;
                                                width: 60%;
                                                text-align: right;
                                                padding: 5px; 
                                                white-space: nowrap;">
                                            جمله طلبات
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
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
    name: "PersianBill",
    components: {
        barcode: VueBarcode,
    },
    data () {
        return {
            itemNumber : 1,
        };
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


<style scoped>
.page-break {
    page-break-before: always;
}

@media print {
    .page-break {
        /* page-break-before: always; */
        page-break-after: auto;
    }

    /* Optionally, hide elements that don't need to be printed */
    .btn {
        display: none;
    }

    /* Style adjustments for the header/footer */
 .footer-container {
        position: fixed;
        bottom: 0;
        width: 100%;
        text-align: center;
    }

    /* You can also adjust any styles for the content during printing */
    #invoice-POS {
        font-size: 14px;
        line-height: 1.5;
    }
}
</style>