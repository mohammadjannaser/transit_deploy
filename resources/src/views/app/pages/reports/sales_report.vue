<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('SalesReport')" :folder="$t('Reports')" />

            <div class="mr-5">
                <a
                    href="https://youtu.be/Lie08y-RCCU"
                    target="_blank"
                    v-text="$t('Tutorial')"
                ></a>
            </div>
        </div>

        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>
        <b-col md="12" class="text-center" v-if="!isLoading && dateFormat === CONSTANTS.GREGORIAN">
            <date-range-picker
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
        </b-col>
        <div class="d-flex justify-content-center" v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI">
            <shamsi-date-picker
                mode="range"
                v-model="persianDate"
                :styles="styles"
                locale="fa"
                :locale-config="localeConfigs"
                @submit="submitPersianDate"
            />
        </div>
        <b-card class="wrapper" v-if="!isLoading">
            <vue-good-table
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
                @on-sort-change="onSortChange"
                @on-search="onSearch"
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
                :styleClass="'mt-5 order-table vgt-table'"
            >
                <div slot="table-actions" class="mt-2 mb-3">
                    <b-button
                        variant="outline-info ripple m-1"
                        size="sm"
                        v-b-toggle.sidebar-right
                    >
                        <i class="i-Filter-2"></i>
                        {{ $t("Filter") }}
                    </b-button>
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
                        :columns="columns"
                        :file-name="'sales_report'"
                        :file-type="'xlsx'"
                        :sheet-name="'sales_report'"
                    >
                        <i class="i-File-Excel"></i> EXCEL
                    </vue-excel-xlsx>
                </div>

                <template slot="table-row" slot-scope="props">
                    <div v-if="props.column.field == 'statut'">
                        <span
                            v-if="props.row.statut == 'completed'"
                            class="badge badge-outline-success"
                            >{{ $t("complete") }}</span
                        >
                        <span
                            v-else-if="props.row.statut == 'pending'"
                            class="badge badge-outline-info"
                            >{{ $t("Pending") }}</span
                        >
                        <span v-else class="badge badge-outline-warning">{{
                            $t("Ordered")
                        }}</span>
                    </div>

                    <div v-else-if="props.column.field == 'payment_status'">
                        <span
                            v-if="props.row.payment_status == 'paid'"
                            class="badge badge-outline-success"
                            >{{ $t("Paid") }}</span
                        >
                        <span
                            v-else-if="props.row.payment_status == 'partial'"
                            class="badge badge-outline-primary"
                            >{{ $t("partial") }}</span
                        >
                        <span v-else class="badge badge-outline-warning">{{
                            $t("Unpaid")
                        }}</span>
                    </div>
                </template>

                <template slot="table-row" slot-scope="props">
                    <div v-if="props.column.field == 'Ref'">
                        <router-link :to="'/app/sales/detail/' + props.row.id">
                            <span class="ul-btn__text ml-1">{{
                                props.row.Ref
                            }}</span>
                        </router-link>
                    </div>

                    <!-- <div v-else-if="props.column.field == 'total'">
          <span> {{props.row.total}}</span>
        </div> -->
                </template>
            </vue-good-table>
        </b-card>

        <!-- Sidebar Filter -->
        <b-sidebar
            id="sidebar-right"
            :title="$t('Filter')"
            bg-variant="white"
            right
            shadow
        >
            <div class="px-3 py-2">
                <b-row>
                    <!-- Reference -->
                    <b-col md="12">
                        <b-form-group :label="$t('Reference')">
                            <b-form-input
                                label="Reference"
                                :placeholder="$t('Reference')"
                                v-model="Filter_Ref"
                            ></b-form-input>
                        </b-form-group>
                    </b-col>

                    <!-- Customer  -->
                    <b-col md="12">
                        <b-form-group :label="$t('Customer')">
                            <v-select
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Customer')"
                                v-model="Filter_Client"
                                :options="
                                    customers.map((customers) => ({
                                        label: customers.name,
                                        value: customers.id,
                                    }))
                                "
                            />
                        </b-form-group>
                    </b-col>

                    <!-- warehouse -->
                    <b-col md="12">
                        <b-form-group :label="$t('warehouse')">
                            <v-select
                                v-model="Filter_warehouse"
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Warehouse')"
                                :options="
                                    warehouses.map((warehouses) => ({
                                        label: warehouses.name,
                                        value: warehouses.id,
                                    }))
                                "
                            />
                        </b-form-group>
                    </b-col>

                    <!-- Status  -->
                    <b-col md="12">
                        <b-form-group :label="$t('Status')">
                            <select
                                v-model="Filter_status"
                                type="text"
                                class="form-control"
                            >
                                <option value selected>All</option>
                                <option value="completed">Completed</option>
                                <option value="pending">Pending</option>
                                <option value="ordered">Ordered</option>
                            </select>
                        </b-form-group>
                    </b-col>

                    <!-- Payment Status  -->
                    <b-col md="12">
                        <b-form-group :label="$t('PaymentStatus')">
                            <select
                                v-model="Filter_Payment"
                                type="text"
                                class="form-control"
                            >
                                <option value selected>All</option>
                                <option value="paid">Paid</option>
                                <option value="partial">partial</option>
                                <option value="unpaid">UnPaid</option>
                            </select>
                        </b-form-group>
                    </b-col>

                    <b-col md="6" sm="12">
                        <b-button
                            @click="Get_Sales(serverParams.page)"
                            variant="primary ripple m-1"
                            size="sm"
                            block
                        >
                            <i class="i-Filter-2"></i>
                            {{ $t("Filter") }}
                        </b-button>
                    </b-col>
                    <b-col md="6" sm="12">
                        <b-button
                            @click="Reset_Filter()"
                            variant="danger ripple m-1"
                            size="sm"
                            block
                        >
                            <i class="i-Power-2"></i>
                            {{ $t("Reset") }}
                        </b-button>
                    </b-col>
                </b-row>
            </div>
        </b-sidebar>
    </div>
    <!-- </div> -->
</template>

<script>
import {mapGetters} from "vuex";
import NProgress from "nprogress";
import jsPDF from "jspdf";
import "jspdf-autotable";
import DateRangePicker from "vue2-daterange-picker";
//you need to import the CSS manually
import * as CONSTANTS from './../../../../store/constants.js';;
import "vue2-daterange-picker/dist/vue2-daterange-picker.css";
import moment from "moment";
import font from "./../BNAZANIN-normal.js";
import fontt from "./../Calibri Regular-normal.js";
import { localeConfigs,styles } from "../localeConfigs.js";
export default {
    metaInfo: {
        title: "Report Sales",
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
            search: "",
            totalRows: "",
            totalSales: 0,
            totalDue: 0,
            totalPaid: 0,
            Filter_Client: "",
            Filter_warehouse: "",
            Filter_Ref: "",
            Filter_status: "",
            Filter_Payment: "",
            customers: [],
            warehouses: [],
            rows: [
                {
                    statut: "Total",

                    children: [],
                },
            ],
            sales: [],
            today_mode: true,
            to: "",
            from: "",
        };
    },

    computed: {
        ...mapGetters(['dateFormat']),
        CONSTANTS() {
            return CONSTANTS;
        },
        columns() {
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
                    label: this.$t("Customer"),
                    field: "client_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Status"),
                    field: "statut",
                    html: true,
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Total"),
                    field: "GrandTotal",
                    // type: "decimal",
                    headerField: this.sumCount,
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Paid"),
                    field: "formattedAmount",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
        },
    },

    methods: {
        sumCount(rowObj) {
            // let sum = 0;
            // for (let i = 0; i < rowObj.children.length; i++) {
            //   sum += rowObj.children[i].GrandTotal;
            // }
            // return sum;
            return this.totalSales;
        },
        sumCount2(rowObj) {
            // let sum = 0;
            // for (let i = 0; i < rowObj.children.length; i++) {
            //   sum += rowObj.children[i].paid_amount;
            // }
            // return sum;
            return this.totalDue;
        },
        sumCount3(rowObj) {
            // let sum = 0;
            // for (let i = 0; i < rowObj.children.length; i++) {
            //   sum += rowObj.children[i].due;
            // }
            // return sum;
            return this.totalPaid;
        },

        //---- update Params Table
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },

        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.Get_Sales(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.Get_Sales(1);
            }
        },

        //---- Event on Sort Change

        onSortChange(params) {
            let field = "";
            if (params[0].field == "client_name") {
                field = "client_id";
            } else {
                field = params[0].field;
            }
            this.updateParams({
                sort: {
                    type: params[0].type,
                    field: field,
                },
            });
            this.Get_Sales(this.serverParams.page);
        },

        //---- Event on Search
        onSearch(value) {
            this.search = value.searchTerm;
            this.Get_Sales(this.serverParams.page);
        },

        //------ Reset Filter
        Reset_Filter() {
            this.search = "";
            this.Filter_Client = "";
            this.Filter_status = "";
            this.Filter_Payment = "";
            this.Filter_Ref = "";
            this.Filter_warehouse = "";
            this.Get_Sales(this.serverParams.page);
        },

        //------------------------------Formetted Numbers -------------------------\\
        formatNumber(number, dec) {
            const value = (
                typeof number === "string" ? number : number.toString()
            ).split(".");
            if (dec <= 0) return value[0];
            let formated = value[1] || "";
            if (formated.length > dec)
                return `${value[0]}.${formated.substr(0, dec)}`;
            while (formated.length < dec) formated += "0";
            return `${value[0]}.${formated}`;
        },

        //----------------------------------- Sales PDF ------------------------------\\
        Sales_PDF() {
            var self = this;
            const pdf = new jsPDF(
                this.$i18n.locale === "fa" || this.$i18n.locale === "pa"
                    ? { orientation: "portrait", lang: "fa", direction: "rtl" }
                    : { orientation: "portrait", lang: "en", direction: "ltr" }
            );

            // Add custom fonts to the VFS
            pdf.addFileToVFS("BNAZANIN-normal.ttf", font); // Ensure 'font' contains the base64 encoded font string
            pdf.addFont("BNAZANIN-normal.ttf", "BNAZANIN", "normal");

            pdf.addFileToVFS("Calibri Regular-normal.ttf", fontt);
            pdf.addFont(
                "Calibri Regular-normal.ttf",
                "Calibri Regular",
                "normal"
            );

            // Define columns
            let columns = [
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "text-left",
                    thClass: "text-left",
                },

                {
                    label: this.$t("Customer"),
                    field: "client_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Status"),
                    field: "statut",
                    html: true,
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Total"),
                    field: "GrandTotal",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Paid"),
                    field: "formattedAmount",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Shipping_status"),
                    field: "shipping_status",
                    html: true,
                    tdClass: "text-left",
                    thClass: "text-left",
                },
            ];

            // If the language is Persian, reverse the order of the columns
            if (this.$i18n.locale === "fa" || this.$i18n.locale === "pa") {
                columns.reverse();
            }

            // Function to detect if a string contains Persian characters
            const isPersian = (text) => /[\u0600-\u06FF]/.test(text);

            if (this.$i18n.locale === "fa" || this.$i18n.locale === "pa") {
                // For Persian (RTL)
                pdf.setFont("BNAZANIN", "normal");
                pdf.setFontSize(16); // Set desired font size for Persian
                pdf.text(
                    this.$t("ListSales"),
                    pdf.internal.pageSize.width - 14,
                    10,
                    { align: "right" }
                ); // Align text to the right and position above the table
            } else {
                // For English (LTR)
                pdf.setFont("Calibri Regular", "normal");
                pdf.setFontSize(14); // Set desired font size for English
                pdf.text(this.$t("ListSales"), 5, 10, { align: "left" }); // Align text to the left and position above the table
            }
            // Generate the table with the custom fonts and direction based on the language
            pdf.autoTable({
                head: [
                    columns.map((col) => {
                        const headerContent = this.$t(col.label);
                        let headerFont = "Calibri";

                        if (isPersian(headerContent)) {
                            headerFont = "BNAZANIN";
                        }

                        return {
                            content: headerContent,
                            styles: {
                                font: headerFont,
                                fontStyle: "bold", // Apply bold style
                                halign:
                                    this.$i18n.locale === "fa" ||
                                    this.$i18n.locale === "pa"
                                        ? "right"
                                        : "left", // Align based on language
                                fillColor: [255, 87, 34], // Orange background for headers
                                textColor: [255, 255, 255], // Black text color
                            },
                        };
                    }),
                ],
                body: self.sales.map((row) =>
                    columns.map((col) => {
                        let content = row[col.field];
                        let font = "Calibri";

                        if (isPersian(content)) {
                            font = "BNAZANIN";
                        }

                        return {
                            content: content,
                            styles: {
                                font,
                                halign: isPersian(content) ? "right" : "left", // Align based on language
                            },
                        };
                    })
                ),
                margin: {
                    left:
                        this.$i18n.locale === "fa" || this.$i18n.locale === "pa"
                            ? 5
                            : 5,
                }, // Adjust margin for RTL
                theme: "grid",
            });

            // Save the PDF
            pdf.save("Sales.pdf");
        },

        //---------------------------------------- Set To Strings-------------------------\\
        setToStrings() {
            // Simply replaces null values with strings=''
            if (this.Filter_Client === null) {
                this.Filter_Client = "";
            } else if (this.Filter_warehouse === null) {
                this.Filter_warehouse = "";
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
            self.Get_Sales(1);
        },
        submitPersianDate() {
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

        //----------------------------------------- Get all Sales ------------------------------\\
        Get_Sales(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.setToStrings();
            this.get_data_loaded();
            axios
                .get(
                    "/report/sales?page=" +
                        page +
                        "&Ref=" +
                        this.Filter_Ref +
                        "&client_id=" +
                        this.Filter_Client +
                        "&warehouse_id=" +
                        this.Filter_warehouse +
                        "&statut=" +
                        this.Filter_status +
                        "&payment_statut=" +
                        this.Filter_Payment +
                        "&SortField=" +
                        this.serverParams.sort.field +
                        "&SortType=" +
                        this.serverParams.sort.type +
                        "&search=" +
                        this.search +
                        "&limit=" +
                        this.limit +
                        "&to=" +
                        this.endDate +
                        "&from=" +
                        this.startDate
                )
                .then((response) => {
                    console.log(response.data);
                    this.sales = response.data.sales;

                    this.customers = response.data.customers;
                    this.warehouses = response.data.warehouses;
                    this.totalRows = response.data.totalRows;
                    this.rows[0].children = this.sales;
                    this.totalSales = response.data.totalSales;
                    this.totalDue = response.data.totalDue;
                    this.totalPaid = response.data.totalPaid;

                    // Complete the animation of theprogress bar.
                    NProgress.done();
                    this.isLoading = false;
                    this.today_mode = false;
                })
                .catch((response) => {
                    // Complete the animation of theprogress bar.
                    NProgress.done();
                    setTimeout(() => {
                        this.isLoading = false;
                        this.today_mode = false;
                    }, 500);
                });
        },
    },
    //----------------------------- Created function-------------------\\
    created() {
        this.Get_Sales(1);
    },
};
</script>
