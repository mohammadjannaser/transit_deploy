<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('Product Report')" :folder="$t('Reports')" />

<div class="mr-5">
                <a href="https://youtu.be/pjNUwQg1K9E" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <b-row v-if="!isLoading">

            <b-col lg="12">
                <h3 class="text-center">{{ product.name }}</h3>
            </b-col>
            <!-- Warehouse Quantity -->
            <b-col md="5" class="mt-4">
                <table class="table table-hover table-sm">
                    <thead>
                        <tr>
                            <th>{{ $t("warehouse") }}</th>
                            <th>{{ $t("Quantity") }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="PROD_W in product.CountQTY">
                            <td>{{ PROD_W.mag }}</td>
                            <td>
                                {{ formatNumber(PROD_W.qte, 2) }}
                                {{ product.unit }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </b-col>
            <!-- Warehouse Variants Quantity -->
            <b-col md="7" v-if="product.is_variant == 'yes'" class="mt-4">
                <table class="table table-hover table-sm">
                    <thead>
                        <tr>
                            <th>{{ $t("warehouse") }}</th>
                            <th>{{ $t("Variant") }}</th>
                            <th>{{ $t("Quantity") }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="PROD_V in product.CountQTY_variants">
                            <td>{{ PROD_V.mag }}</td>
                            <td>{{ PROD_V.variant }}</td>
                            <td>
                                {{ formatNumber(PROD_V.qte, 2) }}
                                {{ product.unit }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </b-col>

        
            <b-col md="12">
                <b-card class="card mb-30" header-bg-variant="transparent ">
                    <b-tabs
                        active-nav-item-class="nav nav-tabs"
                        content-class="mt-3"
                    >
                        <!-- Sales Table -->
                        <b-tab :title="$t('Sales')">
                            <vue-good-table
                                mode="remote"
                                :columns="columns_sales"
                                :totalRows="totalRows_sales"
                                :rows="sales"
                                @on-page-change="PageChangeSales"
                                @on-per-page-change="onPerPageChangeSales"
                                @on-search="onSearch_sales"
                                :search-options="{
                                    placeholder: $t('Search_this_table'),
                                    enabled: true,
                                }"
                                :pagination-options="{
                                    enabled: true,
                                    mode: 'records',
                                    nextLabel: 'next',
                                    prevLabel: 'prev',
                                }"
                                styleClass="tableOne table-hover vgt-table"
                            >
                                <div slot="table-actions" class="mt-2 mb-3">
                                    <b-button
                                        @click="Sales_PDF()"
                                        size="sm"
                                        variant="outline-success ripple m-1"
                                    >
                                        <i class="i-File-Copy"></i> PDF
                                    </b-button>

                                    <vue-excel-xlsx
                                        class="btn btn-sm btn-outline-danger ripple m-1"
                                        :data="sales"
                                        :columns="columns_sales"
                                        :file-name="'sales_report'"
                                        :file-type="'xlsx'"
                                        :sheet-name="'sales_report'"
                                    >
                                        <i class="i-File-Excel"></i> EXCEL
                                    </vue-excel-xlsx>
                                </div>
                                <template slot="table-row" slot-scope="props">
                                    <div v-if="props.column.field == 'Ref'">
                                        <router-link
                                            :to="
                                                '/app/sales/detail/' +
                                                props.row.sale_id
                                            "
                                        >
                                            <span class="ul-btn__text ml-1">{{
                                                props.row.Ref
                                            }}</span>
                                        </router-link>
                                    </div>

                                    <div v-else-if="props.column.field == 'total'">
                                        <span> {{ props.row.total }}</span>
                                    </div>
                                </template>
                            </vue-good-table>
                        </b-tab>

                        <!-- Purchases Table -->
                        <b-tab :title="$t('Purchases')">
                            <vue-good-table
                                mode="remote"
                                :columns="columns_purchases"
                                :totalRows="totalRows_purchases"
                                :rows="purchases"
                                @on-page-change="PageChangePurchases"
                                @on-per-page-change="onPerPageChangePurchases"
                                @on-search="onSearch_purchases"
                                :search-options="{
                                    placeholder: $t('Search_this_table'),
                                    enabled: true,
                                }"
                                :pagination-options="{
                                    enabled: true,
                                    mode: 'records',
                                    nextLabel: 'next',
                                    prevLabel: 'prev',
                                }"
                                styleClass="tableOne table-hover vgt-table"
                            >
                                <div slot="table-actions" class="mt-2 mb-3">
                                    <b-button
                                        @click="Purchase_PDF()"
                                        size="sm"
                                        variant="outline-success ripple m-1"
                                    >
                                        <i class="i-File-Copy"></i> PDF
                                    </b-button>

                                    <vue-excel-xlsx
                                        class="btn btn-sm btn-outline-danger ripple m-1"
                                        :data="purchases"
                                        :columns="columns_purchases"
                                        :file-name="'purchases_report'"
                                        :file-type="'xlsx'"
                                        :sheet-name="'purchases_report'"
                                    >
                                        <i class="i-File-Excel"></i> EXCEL
                                    </vue-excel-xlsx>
                                </div>
                                <template slot="table-row" slot-scope="props">
                                    <div v-if="props.column.field == 'Ref'">
                                        <router-link
                                            :to="
                                                '/app/purchases/detail/' +
                                                props.row.purchase_id
                                            "
                                        >
                                            <span class="ul-btn__text ml-1">{{
                                                props.row.Ref
                                            }}</span>
                                        </router-link>
                                    </div>

                                    <div
                                        v-else-if="
                                            props.column.field == 'total'
                                        "
                                    >
                                        <span> {{ props.row.total }}</span>
                                    </div>
                                </template>
                            </vue-good-table>
                        </b-tab>

                        <!-- Sales Return Table -->
                        <b-tab :title="$t('SalesReturn')">
                            <vue-good-table
                                mode="remote"
                                :columns="columns_sales_return"
                                :totalRows="totalRows_sales_return"
                                :rows="sales_return"
                                @on-page-change="Page_Change_sales_Return"
                                @on-per-page-change="
                                    onPerPage_Change_sales_Return
                                "
                                @on-search="onSearch_return_sales"
                                :search-options="{
                                    placeholder: $t('Search_this_table'),
                                    enabled: true,
                                }"
                                :pagination-options="{
                                    enabled: true,
                                    mode: 'records',
                                    nextLabel: 'next',
                                    prevLabel: 'prev',
                                }"
                                styleClass="tableOne table-hover vgt-table"
                            >
                                <div slot="table-actions" class="mt-2 mb-3">
                                    <b-button
                                        @click="Sale_Return_PDF()"
                                        size="sm"
                                        variant="outline-success ripple m-1"
                                    >
                                        <i class="i-File-Copy"></i> PDF
                                    </b-button>

                                    <vue-excel-xlsx
                                        class="btn btn-sm btn-outline-danger ripple m-1"
                                        :data="sales_return"
                                        :columns="columns_sales_return"
                                        :file-name="'sales_return_report'"
                                        :file-type="'xlsx'"
                                        :sheet-name="'sales_return_report'"
                                    >
                                        <i class="i-File-Excel"></i> EXCEL
                                    </vue-excel-xlsx>
                                </div>
                                <template slot="table-row" slot-scope="props">
                                    <div v-if="props.column.field == 'Ref'">
                                        <router-link
                                            :to="
                                                '/app/sale_return/detail/' +
                                                props.row.return_sale_id
                                            "
                                        >
                                            <span class="ul-btn__text ml-1">{{
                                                props.row.Ref
                                            }}</span>
                                        </router-link>
                                    </div>

                                    <div
                                        v-else-if="
                                            props.column.field == 'total'
                                        "
                                    >
                                        <span> {{ props.row.total }}</span>
                                    </div>
                                </template>
                            </vue-good-table>
                        </b-tab>

                        <!-- Purchase Return Table -->
                        <b-tab :title="$t('PurchasesReturn')">
                            <vue-good-table
                                mode="remote"
                                :columns="columns_purchase_return"
                                :totalRows="totalRows_purchase_return"
                                :rows="purchases_return"
                                @on-page-change="Page_Change_purchases_Return"
                                @on-per-page-change="
                                    onPerPage_Change_purchases_Return
                                "
                                @on-search="onSearch_return_purchases"
                                :search-options="{
                                    placeholder: $t('Search_this_table'),
                                    enabled: true,
                                }"
                                :pagination-options="{
                                    enabled: true,
                                    mode: 'records',
                                    nextLabel: 'next',
                                    prevLabel: 'prev',
                                }"
                                styleClass="tableOne table-hover vgt-table"
                            >
                                <div slot="table-actions" class="mt-2 mb-3">
                                    <b-button
                                        @click="Returns_Purchase_PDF()"
                                        size="sm"
                                        variant="outline-success ripple m-1"
                                    >
                                        <i class="i-File-Copy"></i> PDF
                                    </b-button>

                                    <vue-excel-xlsx
                                        class="btn btn-sm btn-outline-danger ripple m-1"
                                        :data="purchases_return"
                                        :columns="columns_purchase_return"
                                        :file-name="'purchases_return_report'"
                                        :file-type="'xlsx'"
                                        :sheet-name="'purchases_return_report'"
                                    >
                                        <i class="i-File-Excel"></i> EXCEL
                                    </vue-excel-xlsx>
                                </div>
                                <template slot="table-row" slot-scope="props">
                                    <div v-if="props.column.field == 'Ref'">
                                        <router-link
                                            :to="
                                                '/app/purchase_return/detail/' +
                                                props.row.return_purchase_id
                                            "
                                        >
                                            <span class="ul-btn__text ml-1">{{
                                                props.row.Ref
                                            }}</span>
                                        </router-link>
                                    </div>

                                    <div
                                        v-else-if="
                                            props.column.field == 'total'
                                        "
                                    >
                                        <span> {{ props.row.total }}</span>
                                    </div>
                                </template>
                            </vue-good-table>
                        </b-tab>

                        <!-- Transfers Table -->
                        <b-tab :title="$t('StockTransfers')">
                            <vue-good-table
                                mode="remote"
                                :columns="columns_transfers"
                                :totalRows="totalRows_transfers"
                                :rows="transfers"
                                @on-page-change="PageChangeTransfer"
                                @on-per-page-change="onPerPageChangeTransfer"
                                @on-search="onSearch_transfers"
                                :search-options="{
                                    placeholder: $t('Search_this_table'),
                                    enabled: true,
                                }"
                                :pagination-options="{
                                    enabled: true,
                                    mode: 'records',
                                    nextLabel: 'next',
                                    prevLabel: 'prev',
                                }"
                                styleClass="tableOne table-hover vgt-table"
                            >
                                <div slot="table-actions" class="mt-2 mb-3">
                                    <b-button
                                        @click="Transfer_PDF()"
                                        size="sm"
                                        variant="outline-success ripple m-1"
                                    >
                                        <i class="i-File-Copy"></i> PDF
                                    </b-button>
                                </div>
                            </vue-good-table>
                        </b-tab>

                        <!-- Adjustment Table -->
                        <b-tab :title="$t('Adjustment')">
                            <vue-good-table
                                mode="remote"
                                :columns="columns_adjustments"
                                :totalRows="totalRows_adjustments"
                                :rows="adjustments"
                                @on-page-change="PageChangeAdjustment"
                                @on-per-page-change="onPerPageChangeAdjustment"
                                @on-search="onSearch_adjustments"
                                :search-options="{
                                    placeholder: $t('Search_this_table'),
                                    enabled: true,
                                }"
                                :pagination-options="{
                                    enabled: true,
                                    mode: 'records',
                                    nextLabel: 'next',
                                    prevLabel: 'prev',
                                }"
                                styleClass="tableOne table-hover vgt-table"
                            >
                                <div slot="table-actions" class="mt-2 mb-3">
                                    <b-button
                                        @click="Adjustment_PDF()"
                                        size="sm"
                                        variant="outline-success ripple m-1"
                                    >
                                        <i class="i-File-Copy"></i> PDF
                                    </b-button>
                                </div>
                            </vue-good-table>
                        </b-tab>
                    </b-tabs>
                </b-card>
            </b-col>
        </b-row>
    </div>
</template>

<script>
import { mapActions, mapGetters } from "vuex";
import jsPDF from "jspdf";
import "jspdf-autotable";
import DateRangePicker from "vue2-daterange-picker";
//you need to import the CSS manually
import "vue2-daterange-picker/dist/vue2-daterange-picker.css";
import moment from "moment";
import NProgress from "nprogress";
import font from "./../BNAZANIN-normal.js";
import fontt from "./../Calibri Regular-normal.js";

import { generatePDF } from "../../../../utils/pdfGenerator.js";

export default {
    data() {
        return {
            Filter_Client: "",
            Filter_Ref: "",
            Filter_warehouse: "",
            Filter_user: "",

            totalRows_quotations: "",
            totalRows_sales: "",
            totalRows_sales_return: "",
            totalRows_purchases_return: "",
            totalRows_purchases: "",
            totalRows_transfers: "",
            totalRows_adjustments: "",

            limit_quotations: "10",
            limit_sales_return: "10",
            limit_purchases_return: "10",
            limit_sales: "10",
            limit_purchases: "10",
            limit_transfers: "10",
            limit_adjustments: "10",

            sales_page: 1,
            quotations_page: 1,
            Return_sale_page: 1,
            Return_purchase_page: 1,
            purchases_page: 1,
            transfers_page: 1,
            adjustments_page: 1,

            search_sales: "",
            search_purchases: "",
            search_quotations: "",
            search_return_sales: "",
            search_return_purchases: "",
            search_transfers: "",
            search_adjustments: "",

            isLoading: true,
            product: {},
            purchases: [],
            sales: [],
            quotations: [],
            sales_return: [],
            purchases_return: [],
            transfers: [],
            adjustments: [],

            warehouses: [],
            customers: [],
            users: [],

            today_mode: true,
            startDate: "",
            endDate: "",
            dateRange: {
                startDate: "",
                endDate: "",
            },
            locale: {
                //separator between the two ranges apply
                Label: "Apply",
                cancelLabel: "Cancel",
                weekLabel: "W",
                customRangeLabel: "Custom Range",
                daysOfWeek: moment.weekdaysMin(),
                //array of days - see moment documenations for details
                monthNames: moment.monthsShort(), //array of month names - see moment documenations for details
                firstDay: 1, //ISO first day of week - see moment documenations for details
            },
        };
    },

    computed: {
        ...mapGetters(["currentUser","currentUserPermissions"]),
        columns_quotations() {
            return [
                {
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("product_name"),
                    field: "product_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Customer"),
                    field: "client_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Quantity"),
                    field: "quantity",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("SubTotal"),
                    field: "total",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
        },
        columns_sales() {
            return [
                {
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("product_name"),
                    field: "product_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Customer"),
                    field: "client_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Quantity"),
                    field: "quantity",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                ...(this.currentUserPermissions && this.currentUserPermissions.includes('view_price') 
                ? [{
                    label: this.$t("Price"),
                    field: "price",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                }] : []),
                {
                    label: this.$t("SubTotal"),
                    field: "total",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
        },
        columns_sales_return() {
            return [
                {
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("product_name"),
                    field: "product_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Customer"),
                    field: "client_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Quantity"),
                    field: "quantity",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                ...(this.currentUserPermissions && this.currentUserPermissions.includes('view_price') 
                ? [{
                    label: this.$t("Price"),
                    field: "price",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                }] : []),
                {
                    label: this.$t("SubTotal"),
                    field: "total",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
        },
        columns_purchases() {
            return [
                {
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("product_name"),
                    field: "product_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Supplier"),
                    field: "provider_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
             
                {
                    label: this.$t("Quantity"),
                    field: "quantity",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                
                ...(this.currentUserPermissions && this.currentUserPermissions.includes('view_cost') 
                ? [{
                    label: this.$t("Cost"),
                    field: "cost",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                }] : []),

                {
                    label: this.$t("SubTotal"),
                    field: "total",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
        },
        columns_purchase_return() {
            return [
                {
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("product_name"),
                    field: "product_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Supplier"),
                    field: "provider_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Quantity"),
                    field: "quantity",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                ...(this.currentUserPermissions && this.currentUserPermissions.includes('view_cost') 
                ? [{
                    label: this.$t("Cost"),
                    field: "cost",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                }] : []),
                {
                    label: this.$t("SubTotal"),
                    field: "total",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
        },
        columns_transfers() {
            return [
                {
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("product_name"),
                    field: "product_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("FromWarehouse"),
                    field: "from_warehouse",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("ToWarehouse"),
                    field: "to_warehouse",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Quantity"),
                    field: "quantity",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
            ];
        },
        columns_adjustments() {
            return [
                {
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("product_name"),
                    field: "product_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
            ];
        },
    },

    methods: {
        //------ Reset Filter
        Reset_Filter() {
            this.search = "";
            this.Filter_Client = "";
            this.Filter_Ref = "";
            this.Filter_warehouse = "";
            this.Filter_user = "";
            this.Get_Sales(1);
        },
        //----------------------------------- Sales PDF ------------------------------\\
        Sales_PDF() {

            generatePDF({
                columns: this.columns_sales, // Array of column definitions
                rows: this.sales,     
                vm : this, 
                title: this.$t("ListSales")
                // Current locale
            });
 
        },

        //------------------------------------- Quotations PDF -------------------------\\
        Quotation_PDF() {

            generatePDF({
                columns: this.columns_quotations, // Array of column definitions
                rows: this.quotations,      // Array of row data
                title: this.$t("ListQuotations"), // Title of the PDF
                vm : this   // Current locale
            });

        },

        //---------------------- Purchases PDF -------------------------------\\
        Purchase_PDF() {

            generatePDF({
                columns: this.columns_purchases, // Array of column definitions
                rows: this.purchases,      // Array of row data
                title: this.$t("ListPurchases"), // Title of the PDF
                vm : this    // Current locale
            });       
        },

        //----------------------------------------- Sales Return PDF -----------------------\\
        Sale_Return_PDF() {

            generatePDF({
                columns: this.columns_sales_return, // Array of column definitions
                rows: this.sales_return,      // Array of row data
                title: this.$t("SalesReturn"), // Title of the PDF
                vm : this   // Current locale
            });   

           },

        //----------------------------------------- Returns Purchase PDF -----------------------\\
        Returns_Purchase_PDF() {

            generatePDF({
                columns: this.columns_purchase_return, // Array of column definitions
                rows: this.purchases_return,      // Array of row data
                title: this.$t("PurchasesReturn"), // Title of the PDF
                vm : this    // Current locale
            });   
        },

        //-------------------------------------- Transfer PDF ------------------------------\\
        Transfer_PDF() {

            
            generatePDF({
                columns: this.columns_transfers, // Array of column definitions
                rows: this.transfers,      // Array of row data
                title: this.$t("ListTransfers"), // Title of the PDF
                vm : this   // Current locale
            }); 

        },

        //-------------------------------------- Adjustement PDF ------------------------------\\
        Adjustment_PDF() {

            generatePDF({
                columns: this.columns_adjustments, // Array of column definitions
                rows: this.adjustments,      // Array of row data
                title: this.$t("ListAdjustments"), // Title of the PDF
                vm : this   // Current locale
            }); 

        },

        //----------------------------------- Get Details Product ------------------------------\\
        showDetails() {
            let id = this.$route.params.id;
            axios .get(`get_product_detail/${id}`)
                .then((response) => {
                    this.product = response.data;
                })
                .catch((response) => {});
        },

        //------------------------------Formetted Numbers -------------------------\\
        formatNumber(number, dec) {
            if(number == null) return 0
            const value = ( typeof number === "string" ? number : number.toString()  ).split(".");
            if (dec <= 0) return value[0];
            let formated = value[1] || "";
            if (formated.length > dec)
                return `${value[0]}.${formated.substr(0, dec)}`;
            while (formated.length < dec) formated += "0";
            return `${value[0]}.${formated}`;
        },
        //----------------------------- Submit Date Picker -------------------\\
        Submit_filter_dateRange() {
            var self = this;
            self.startDate = self.dateRange.startDate.toJSON().slice(0, 10);
            self.endDate = self.dateRange.endDate.toJSON().slice(0, 10);
            self.Get_Sales(1);
        },

        get_data_loaded() {
            var self = this;
            if (self.today_mode) {
                let today = new Date();

                self.startDate = today.getFullYear();
                self.endDate = new Date().toJSON().slice(0, 10);

                self.dateRange.startDate = today.getFullYear();
                self.dateRange.endDate = new Date().toJSON().slice(0, 10);
            }
        },

        //--------------------------- Event Page Change -------------\\
        PageChangeSales({ currentPage }) {
            if (this.sales_page !== currentPage) {
                this.Get_Sales(currentPage);
            }
        },

        //--------------------------- Limit Page Sales -------------\\
        onPerPageChangeSales({ currentPerPage }) {
            if (this.limit_sales !== currentPerPage) {
                this.limit_sales = currentPerPage;
                this.Get_Sales(1);
            }
        },

        onSearch_sales(value) {
            this.search_sales = value.searchTerm;
            this.Get_Sales(1);
        },

        //--------------------------- get_sales_by_product -------------\\
        Get_Sales(page) {
            axios
                .get(
                    "/report/get_sales_by_product?page=" +
                        page +
                        "&Ref=" +
                        this.Filter_Ref +
                        "&client_id=" +
                        this.Filter_Client +
                        "&warehouse_id=" +
                        this.Filter_warehouse +
                        "&user_id=" +
                        this.Filter_user +
                        "&limit=" +
                        this.limit_sales +
                        "&to=" +
                        this.endDate +
                        "&from=" +
                        this.startDate +
                        "&search=" +
                        this.search_sales +
                        "&id=" +
                        this.$route.params.id
                )
                .then((response) => {
                    this.sales = response.data.sales;
                    this.totalRows_sales = response.data.totalRows;
                    this.customers = response.data.customers;
                    this.warehouses = response.data.warehouses;
                    this.users = response.data.users;
                })
                .catch((response) => {});
        },

        //--------------------------- Event Page Change -------------\\
        PageChangePurchases({ currentPage }) {
            if (this.purchases_page !== currentPage) {
                this.Get_Sales(currentPage);
            }
        },

        //--------------------------- Limit Page Purchases -------------\\
        onPerPageChangePurchases({ currentPerPage }) {
            if (this.limit_purchases !== currentPerPage) {
                this.limit_purchases = currentPerPage;
                this.Get_Purchases(1);
            }
        },

        onSearch_purchases(value) {
            this.search_purchases = value.searchTerm;
            this.Get_Purchases(1);
        },

        //--------------------------- Get Purchases By product -------------\\
        Get_Purchases(page) {
            axios
                .get(
                    "report/get_purchases_by_product?page=" +
                        page +
                        "&limit=" +
                        this.limit_purchases +
                        "&search=" +
                        this.search_purchases +
                        "&id=" +
                        this.$route.params.id
                )
                .then((response) => {
                    this.purchases = response.data.purchases;
                    this.totalRows_purchases = response.data.totalRows;
                    this.isLoading = false;
                })
                .catch((response) => {
                    setTimeout(() => {
                        this.isLoading = false;
                    }, 500);
                });
        },

        //--------------------------- Event Page Change -------------\\
        PageChangeQuotation({ currentPage }) {
            if (this.quotations_page !== currentPage) {
                this.Get_Quotations(currentPage);
            }
        },

        //--------------------------- Limit Page Quotations -------------\\
        onPerPageChangeQuotation({ currentPerPage }) {
            if (this.limit_quotations !== currentPerPage) {
                this.limit_quotations = currentPerPage;
                this.Get_Quotations(1);
            }
        },

        onSearch_quotations(value) {
            this.search_quotations = value.searchTerm;
            this.Get_Quotations(1);
        },

        //--------------------------- Get Quotations By product -------------\\
        Get_Quotations(page) {
            axios
                .get(
                    "report/get_quotations_by_product?page=" +
                        page +
                        "&limit=" +
                        this.limit_quotations +
                        "&search=" +
                        this.search_quotations +
                        "&id=" +
                        this.$route.params.id
                )
                .then((response) => {
                    this.quotations = response.data.quotations;
                    this.totalRows_quotations = response.data.totalRows;
                })
                .catch((response) => {});
        },

        //--------------------------- Event Page Change -------------\\
        PageChangeTransfer({ currentPage }) {
            if (this.transfers_page !== currentPage) {
                this.Get_Transfers(currentPage);
            }
        },

        //--------------------------- Limit Page transfers -------------\\
        onPerPageChangeTransfer({ currentPerPage }) {
            if (this.limit_transfers !== currentPerPage) {
                this.limit_transfers = currentPerPage;
                this.Get_Transfers(1);
            }
        },

        onSearch_transfers(value) {
            this.search_transfers = value.searchTerm;
            this.Get_Transfers(1);
        },

        //--------------------------- Get Transfers By product -------------\\
        Get_Transfers(page) {
            axios
                .get(
                    "report/get_transfer_by_product?page=" +
                        page +
                        "&limit=" +
                        this.limit_transfers +
                        "&search=" +
                        this.search_transfers +
                        "&id=" +
                        this.$route.params.id
                )
                .then((response) => {
                    this.transfers = response.data.transfers;
                    this.totalRows_transfers = response.data.totalRows;
                })
                .catch((response) => {});
        },

        //--------------------------- Event Page Change -------------\\
        PageChangeAdjustment({ currentPage }) {
            if (this.adjustments_page !== currentPage) {
                this.Get_adjustments(currentPage);
            }
        },

        //--------------------------- Limit Page adjustments -------------\\
        onPerPageChangeAdjustment({ currentPerPage }) {
            if (this.limit_adjustments !== currentPerPage) {
                this.limit_adjustments = currentPerPage;
                this.Get_adjustments(1);
            }
        },

        onSearch_adjustments(value) {
            this.search_adjustments = value.searchTerm;
            this.Get_adjustments(1);
        },

        //--------------------------- Get adjustment By product -------------\\
        Get_adjustments(page) {
            axios
                .get(
                    "report/get_adjustment_by_product?page=" +
                        page +
                        "&limit=" +
                        this.limit_adjustments +
                        "&search=" +
                        this.search_adjustments +
                        "&id=" +
                        this.$route.params.id
                )
                .then((response) => {
                    this.adjustments = response.data.adjustments;
                    this.totalRows_adjustments = response.data.totalRows;
                })
                .catch((response) => {});
        },

        //--------------------------- Event Page Change -------------\\
        Page_Change_sales_Return({ currentPage }) {
            if (this.Return_sale_page !== currentPage) {
                this.Get_Sales_Return(currentPage);
            }
        },

        //--------------------------- Limit Page sales Returns -------------\\
        onPerPage_Change_sales_Return({ currentPerPage }) {
            if (this.limit_sales_return !== currentPerPage) {
                this.limit_sales_return = currentPerPage;
                this.Get_Sales_Return(1);
            }
        },

        onSearch_return_sales(value) {
            this.search_return_sales = value.searchTerm;
            this.Get_Sales_Return(1);
        },

        //--------------------------- Get sales Returns By product -------------\\
        Get_Sales_Return(page) {
            axios
                .get(
                    "/report/get_sales_return_by_product?page=" +
                        page +
                        "&limit=" +
                        this.limit_sales_return +
                        "&search=" +
                        this.search_return_sales +
                        "&id=" +
                        this.$route.params.id
                )
                .then((response) => {
                    this.sales_return = response.data.sales_return;
                    this.totalRows_sales_return = response.data.totalRows;
                })
                .catch((response) => {});
        },

        //--------------------------- Event Page Change -------------\\
        Page_Change_purchases_Return({ currentPage }) {
            if (this.Return_purchase_page !== currentPage) {
                this.Get_Purchases_Return(currentPage);
            }
        },

        //--------------------------- Limit Page sales Returns -------------\\
        onPerPage_Change_purchases_Return({ currentPerPage }) {
            if (this.limit_purchases_return !== currentPerPage) {
                this.limit_purchases_return = currentPerPage;
                this.Get_Purchases_Return(1);
            }
        },

        onSearch_return_purchases(value) {
            this.search_return_purchases = value.searchTerm;
            this.Get_Purchases_Return(1);
        },

        //--------------------------- Get purchases Returns By product -------------\\
        Get_Purchases_Return(page) {
            axios
                .get(
                    "/report/get_purchase_return_by_product?page=" +
                        page +
                        "&limit=" +
                        this.limit_purchases_return +
                        "&search=" +
                        this.search_return_purchases +
                        "&id=" +
                        this.$route.params.id
                )
                .then((response) => {
                    this.purchases_return = response.data.purchases_return;
                    this.totalRows_purchases_return = response.data.totalRows;
                })
                .catch((response) => {});
        },
    }, //end Methods

    //----------------------------- Created function------------------- \\

    created: function () {
        this.showDetails();
        this.Get_Sales(1);
        this.Get_Purchases(1);
        // this.Get_Quotations(1);
        this.Get_Sales_Return(1);
        this.Get_Purchases_Return(1);
        this.Get_Transfers(1);
        this.Get_adjustments(1);
    },
};
</script>
