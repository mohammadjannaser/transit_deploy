<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb
                :page="$t('expense_product_report')"
                :folder="$t('Reports')"
            />

<div class="mr-5">
                <a href="https://youtu.be/Gyd3O_Pb_zw" target="_blank" v-text="$t('Tutorial')"></a>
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
                    :file-name="'expense_product_report'"
                    :file-type="'xlsx'"
                    :sheet-name="'expense_product_report'"
                >
                    <i class="i-File-Excel"></i> EXCEL
                </vue-excel-xlsx>
            </div>
            <template slot="table-row" slot-scope="props">
                <div v-if="props.column.field == 'expense_amount'">
                    <span> {{ props.row.expense_amount }}</span>
                </div>
                <!-- <span v-if="props.column.field == 'actions'">
                    <router-link
                        title="Report"
                        :to="'/app/reports/detail_product/' + props.row.id"
                    >
                        <b-button variant="primary">{{
                            $t("Reports")
                        }}</b-button>
                    </router-link>
                </span> -->

                <!--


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
                </div> -->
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
import * as CONSTANTS from './../../../../store/constants.js';;
export default {
    metaInfo: {
        title: "Expense Products Report",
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
            total_expenses: "",
            // total_purchase: "",
            // total_sales: "",
            // total_average_cost: "",
            // total_sale_profit: "",
            total_expense_amount: "",
            // total_sales_amount: "",
            // total_sold_product_cost: "",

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
                    label: this.$t("ProductName"),
                    field: "product_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("totalExpenses"),
                    field: "expense_amount",
                    headerField: this.totalExpenseAmount,
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
        },
    },

    methods: {

        totalExpenseAmount() {
            return this.total_expense_amount;
        },


        //----------------------------------- Export PDF ------------------------------\\
        export_PDF() {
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
                    label: this.$t("ProductName"),
                    field: "product_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("totalExpenses"),
                    field: "expense_amount",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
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
                    this.$t("product_report"),
                    pdf.internal.pageSize.width - 14,
                    10,
                    { align: "right" }
                ); // Align text to the right and position above the table
            } else {
                // For English (LTR)
                pdf.setFont("Calibri Regular", "normal");
                pdf.setFontSize(14); // Set desired font size for English
                pdf.text(this.$t("product_report"), 5, 10, { align: "left" }); // Align text to the left and position above the table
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
                body: self.products.map((row) =>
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
            pdf.save("expense_product_report.pdf");
        },

        //---- update Params Table
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },

        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.Get_expense_products_report(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.Get_expense_products_report(1);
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
            self.Get_expense_products_report(1);
        },
        submitPersianDate() {
            this.Submit_filter_dateRange();
        },

        get_data_loaded() {
            var self = this;
            if (self.today_mode) {
                let today = new Date();

                self.startDate = new Date().toJSON().slice(0, 10);
                self.endDate = new Date().toJSON().slice(0, 10);

                self.dateRange.startDate = new Date().toJSON().slice(0, 10);
                self.dateRange.endDate = new Date().toJSON().slice(0, 10);
            }
        },

        //---------------------- Event Select Warehouse ------------------------------\\
        Selected_Warehouse(value) {
            if (value === null) {
                this.warehouse_id = "";
            }
            this.Get_expense_products_report(1);
        },

        //----------------------------- Get_expense_products_report------------------\\
        Get_expense_products_report(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.get_data_loaded();

            axios
                .get(
                    "report/expenseProductReport?page=" +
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
                    this.warehouses = response.data.warehouses;
                    this.products = response.data.data;
                    this.rows[0].children = response.data.data;
                    this.total_expense_amount =
                        response.data.total_expense_amount;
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
        this.Get_expense_products_report(1);
    },
};
</script>
