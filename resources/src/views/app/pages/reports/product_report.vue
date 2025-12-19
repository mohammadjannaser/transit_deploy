<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('product_report')" :folder="$t('Reports')" />

<div class="mr-5">
                <a href="https://youtu.be/pjNUwQg1K9E" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>
        <div class="d-flex mb-5" v-if="!isLoading">
            <div>
                <!-- warehouse -->
                <!-- <b-form-group :label="$t('warehouse')"> -->
                <v-select
                    v-if="!isLoading"
                    style="min-width: 300px"
                    @input="Selected_Warehouse"
                    v-model="warehouse_id"
                    :reduce="(label) => label.value"
                    :placeholder="$t('Choose_Warehouse')"
                    :options="
                        warehouses.map((warehouses) => ({
                            label: warehouses.name,
                            value: warehouses.id,
                        }))
                    "
                />
                <!-- </b-form-group> -->
            </div>
            <div class="ml-3" v-if="!isLoading">
                <date-range-picker
                v-if="dateFormat === CONSTANTS.GREGORIAN"
                    v-model="dateRange"
                    :startDate="startDate"
                    :endDate="endDate"
                    @update="Submit_filter_dateRange"
                    :locale-data="locale"
                >
                    <template v-slot:input="picker" style="min-width: 350px">
                        {{ picker.startDate.toJSON().slice(0, 10) }} -
                        {{ picker.endDate.toJSON().slice(0, 10) }}
                    </template>
                </date-range-picker>
                <shamsi-date-picker
                    v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                    mode="range"
                    v-model="persianDate"
                    :styles="styles"
                    locale="fa"
                    :locale-config="localeConfigs"
                    @submit="submitPersianDate"
                />
            </div>
        </div>

        <vue-good-table
            v-if="!isLoading"
            mode="remote"
            :columns="columns"
            :totalRows="totalRows"
            :rows="rows"
            :group-options="{
                enabled: true,
                headerPosition: 'bottom',
            }"
            @on-page-change="onPageChange"
            @on-per-page-change="onPerPageChange"
            @on-search="onSearch_products"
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
            styleClass="mt-2 table-hover tableOne vgt-table"
        >
            <div slot="table-actions" class="mt-2">
                <b-button
                    @click="export_PDF()"
                    size="sm"
                    variant="outline-success ripple m-1"
                >
                    <i class="i-File-Copy"></i> PDF
                </b-button>
                <vue-excel-xlsx
                    class="btn btn-sm btn-outline-danger ripple m-1"
                    :data="products"
                    :columns="columns"
                    :file-name="'product_report'"
                    :file-type="'xlsx'"
                    :sheet-name="'product_report'"
                >
                    <i class="i-File-Excel"></i> EXCEL
                </vue-excel-xlsx>
            </div>
            <template slot="table-row" slot-scope="props">
                <span v-if="props.column.field == 'actions'">
                    <router-link
                        title="Report"
                        :to="'/app/reports/detail_product/' + props.row.id"
                    >
                        <b-button variant="primary">{{
                            $t("Reports")
                        }}</b-button>
                    </router-link>
                </span>

                <div v-else-if="props.column.field == 'purchase_amount'">
                    <span> {{ props.row.purchase_amount }}</span>
                </div>

                <div v-else-if="props.column.field == 'product_average_cost'">
                    <span> {{ props.row.product_average_cost }}</span>
                </div>

                <div v-else-if="props.column.field == 'purchase_qty'">
                    <span>{{ props.row.purchase_qty }}</span>
                </div>

                <div v-else-if="props.column.field == 'sold_amount'">
                    <span> {{ props.row.sold_amount }}</span>
                </div>

                <div v-else-if="props.column.field == 'total_purchase_cost'">
                    <span> {{ props.row.total_purchase_cost }}</span>
                </div>

                <div v-else-if="props.column.field == 'total_sale_profit'">
                    <span> {{ props.row.total_sale_profit }}</span>
                </div>
            </template>
        </vue-good-table>
        <!-- </b-card> -->
    </div>
</template>

<script>
import NProgress from "nprogress";
import { mapGetters } from "vuex";
import DateRangePicker from "vue2-daterange-picker";
//you need to import the CSS manually
import "vue2-daterange-picker/dist/vue2-daterange-picker.css";
import moment from "moment";
import jsPDF from "jspdf";
import "jspdf-autotable";
import font from "./../BNAZANIN-normal.js";
import fontt from "./../Calibri Regular-normal.js";
import { localeConfigs,styles } from "../localeConfigs.js";
import { generatePDF } from "../../../../utils/pdfGenerator.js";

import * as CONSTANTS from './../../../../store/constants.js';;
export default {
    metaInfo: {
        title: "Products Report",
    },
    components: { DateRangePicker },
    data() {
        return {
            localeConfigs:localeConfigs,
            styles:styles,
            persianDate:[
                moment('1997-01-01').format("YYYY/MM/DD"),
                moment().format("YYYY/MM/DD"),
            ],
            isLoading: true,
            serverParams: {
                sort: {
                    field: "id",
                    type: "desc",
                },
                page: 1,
                perPage: 10,
            },
            limit: "10",
            totalRows: "",
            products: [],
            warehouses: [],
            warehouse_id: "",
            search_products: "",
            today_mode: true,
            startDate: "",
            endDate: "",
            dateRange: {
                startDate: "",
                endDate: "",
            },
            total_stock: "",
            total_purchase: "",
            total_sales: "",
            total_average_cost: "",
            total_sale_profit: "",
            total_purchase_amount: "",
            total_sales_amount: "",
            total_sold_product_cost: "",

            rows: [
                {
                    name: this.$t("Total"),

                    children: [],
                },
            ],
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
        ...mapGetters(["currentUser","dateFormat"]),
        
        CONSTANTS() {
            return CONSTANTS;
        },
        columns() {
            return [
                {
                    label: this.$t("ProductCode"),
                    field: "code",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("ProductName"),
                    field: "name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("CurrentStock"),
                    field: "currenct_Stock",
                    headerField: this.totalStock,

                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("TotalPurchases"),
                    field: "purchase_qty",
                    headerField: this.totalPurchase,

                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },

                {
                    label: this.$t("TotalPurchaseAmount"),
                    field: "purchase_amount",
                    headerField: this.totalPurchaseAmount,

                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },

                {
                    label: this.$t("ProductAverageCost"),
                    field: "product_average_cost",
                    tdClass: "text-left",
                    headerField: this.totalAverageCost,

                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("TotalSales"),
                    field: "sold_qty",
                    tdClass: "text-left",
                    headerField: this.totalSales,

                    thClass: "text-left",
                    sortable: false,
                },

                {
                    label: this.$t("TotalSaleAmount"),
                    field: "sold_amount",
                    tdClass: "text-left",
                    headerField: this.totalSalesAmount,

                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("TotalPurchaseCost"),
                    field: "total_purchase_cost",
                    tdClass: "text-left",
                    headerField: this.totalSoldProductCost,
                    thClass: "text-left",
                    sortable: false,
                },

                {
                    label: this.$t("TotalSaleProfit"),
                    field: "total_sale_profit",
                    tdClass: "text-left",
                    headerField: this.totalSaleProfit,

                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Action"),
                    field: "actions",
                    html: true,
                    tdClass: "text-right",
                    thClass: "text-right",
                    sortable: false,
                },
            ];
        },
    },

    methods: {
        totalStock() {
            return this.total_stock;
        },
        totalPurchase() {
            return this.total_purchase;
        },
        totalSales() {
            return this.total_sales;
        },
        totalAverageCost() {
            return this.total_average_cost;
        },
        totalSaleProfit() {
            return this.total_sale_profit;
        },
        totalPurchaseAmount() {
            return this.total_purchase_amount;
        },
        totalSalesAmount() {
            return this.total_sales_amount;
        },
        totalSoldProductCost() {
            return this.total_sold_product_cost;
        },
        onSearch_products(value) {
            this.search_products = value.searchTerm;
            this.Get_products_report(1);
        },

        
        //----------------------------------- Export PDF ------------------------------\\
        export_PDF() {
            generatePDF({
                columns: this.columns, // Array of column definitions
                rows: this.products,      // Array of row data
                title: this.$t("product_report"), // Title of the PDF
                vm : this    // Current locale
            });
        },

  
        //---- update Params Table
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },

        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.Get_products_report(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.Get_products_report(1);
            }
        },

        //----------------------------- Submit Date Picker -------------------\\
        Submit_filter_dateRange() {
            var self = this;
            if (self.dateFormat === "miladi") {
                self.startDate = self.dateRange.startDate.toJSON().slice(0, 10);
                self.endDate = self.dateRange.endDate.toJSON().slice(0, 10);
            } else {
                self.startDate = self.persianDate[0];
                self.endDate = self.persianDate[1];
            }
            self.Get_products_report(1);
        },
        submitPersianDate(){
            this.Submit_filter_dateRange();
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

        //---------------------- Event Select Warehouse ------------------------------\\
        Selected_Warehouse(value) {
            if (value === null) {
                this.warehouse_id = "";
            }
            this.Get_products_report(1);
        },

        //----------------------------- Get_products_report------------------\\
        Get_products_report(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.get_data_loaded();

            axios
                .get(
                    "report/product_report?page=" +
                        page +
                        "&limit=" +
                        this.limit +
                        "&warehouse_id=" +
                        this.warehouse_id +
                        "&to=" +
                        this.endDate +
                        "&from=" +
                        this.startDate +
                        "&search=" +
                        this.search_products
                )
                .then((response) => {
                    console.log(response.data);
                    this.warehouses = response.data.warehouses;
                    this.products = response.data.products;
                    this.rows[0].children = response.data.products;
                    this.total_stock = response.data.total_stock;
                    this.total_purchase = response.data.total_purchase;
                    this.total_sales = response.data.total_sales;
                    this.total_average_cost = response.data.total_average_cost;
                    this.total_sale_profit = response.data.total_sale_profit;
                    this.total_purchase_amount =
                        response.data.total_purchase_amount;
                    this.total_sales_amount = response.data.total_sales_amount;
                    this.total_sold_product_cost =
                        response.data.total_sold_product_cost;

                    this.totalRows = response.data.totalRows;
                    // Complete the animation of theprogress bar.
                    NProgress.done();
                    this.isLoading = false;
                    this.today_mode = false;
                })
                .catch((response) => {
                    NProgress.done();
                    setTimeout(() => {
                        this.isLoading = false;
                        this.today_mode = false;
                    }, 500);
                });
        },
    }, //end Methods

    //----------------------------- Created function------------------- \\

    created: function () {
        this.Get_products_report(1);
    },
};
</script>
