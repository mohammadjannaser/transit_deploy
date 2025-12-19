<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('Expense_Lists')" :folder="$t('Reports')" />

<div class="mr-5">
                <a href="https://youtu.be/xGora27aHRQ" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>

        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>
        <div v-else>
            <b-row class="justify-content-center">
                <b-col md="3" class="text-center" v-if="!isLoading && dateFormat === CONSTANTS.GREGORIAN">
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
                <b-col v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI" md="3" class="text-center">   
                    <shamsi-date-picker
                        mode="range"
                        v-model="persianDate"
                        :styles="styles"
                        locale="fa"
                        :locale-config="localeConfigs"
                        @submit="submitPersianDateRange"
                    />
                </b-col>
            </b-row>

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
                :select-options="{
                    enabled: false,
                    clearSelectionText: '',
                }"
                @on-selected-rows-change="selectionChanged"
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
                        variant="outline-info ripple m-1"
                        size="sm"
                        v-b-toggle.sidebar-right
                    >
                        <i class="i-Filter-2"></i>
                        {{ $t("Filter") }}
                    </b-button>
                    <b-button
                        @click="expensePDF()"
                        size="sm"
                        variant="outline-success ripple m-1"
                    >
                        <i class="i-File-Copy"></i> PDF
                    </b-button>
                    <vue-excel-xlsx
                        class="btn btn-sm btn-outline-danger ripple m-1"
                        :data="expenses"
                        :columns="columns"
                        :file-name="'Expenses'"
                        :file-type="'xlsx'"
                        :sheet-name="'Expenses'"
                    >
                        <i class="i-File-Excel"></i> EXCEL
                    </vue-excel-xlsx>

                </div>
            </vue-good-table>
        </div>

        <!-- Multiple Filters -->
        <b-sidebar
            id="sidebar-right"
            :title="$t('Filter')"
            bg-variant="white"
            right
            shadow
        >
            <div class="px-3 py-2">
                <b-row>
                   
                    <!-- warehouse  -->
                    <b-col md="12">
                        <b-form-group :label="$t('warehouse')">
                            <v-select
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Warehouse')"
                                v-model="Filter_warehouse"
                                :options="
                                    warehouses.map((warehouses) => ({
                                        label: warehouses.name,
                                        value: warehouses.id,
                                    }))
                                "
                            />
                        </b-form-group>
                    </b-col>

                    <!-- Expense_Category  -->
                    <b-col md="12">
                        <b-form-group :label="$t('Expense_Category')">
                            <v-select
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Category')"
                                v-model="Filter_category"
                                :options="
                                    expense_Category.map(
                                        (expense_Category) => ({
                                            label: expense_Category.name,
                                            value: expense_Category.id,
                                        })
                                    )
                                "
                            />
                        </b-form-group>
                    </b-col>

                    <b-col md="6" sm="12">
                        <b-button
                            @click="Get_Expenses(serverParams.page)"
                            variant="primary m-1"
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
                            variant="danger m-1"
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
</template>

<script>
import { mapActions, mapGetters } from "vuex";
import NProgress from "nprogress";
import jsPDF from "jspdf";
import DateRangePicker from "vue2-daterange-picker";
//you need to import the CSS manually
import "vue2-daterange-picker/dist/vue2-daterange-picker.css";
import moment from "moment";
import "jspdf-autotable";
import font from "./../BNAZANIN-normal.js";
import fontt from "./../Calibri Regular-normal.js";
import { localeConfigs,styles } from "../localeConfigs.js";
import { generatePDF } from "../../../../utils/pdfGenerator.js";
import * as CONSTANTS from './../../../../store/constants.js';;


export default {
    metaInfo: {
        title: "Expense",
    },
    components: { DateRangePicker },
    data() {
        return {
            localeConfigs:localeConfigs,
            styles:styles,
            isLoading: true,
            persianDate:[
                moment('1997-01-01').format("YYYY/MM/DD"),
                moment().format("YYYY/MM/DD"),
            ],
            serverParams: {
                columnFilters: {},
                sort: {
                    field: "id",
                    type: "desc",
                },
                page: 1,
                perPage: 10,
            },
            rows: [
                {
                    category_name: "Total",
                    children: [],
                },
            ],
            selectedIds: [],
            totalRows: "",
            search: "",
            limit: "10",
            totalExpense: "",
            grand_total_expense: "",

            Filter_date: "",
            startDateNew: "",
            endDateNew: "",
            Filter_Ref: "",
            today_mode: true,
            startDate: "",
            endDate: "",
            total: "",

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

            Filter_warehouse: "",
            Filter_category: "",
            expenses: [],
            expense_Category: [],
        };
    },

    computed: {
        ...mapGetters(["currentUserPermissions", "currentUser","dateFormat","warehouses"]),
        
        CONSTANTS() {
            return CONSTANTS;
        },
        columns() {
            return [
              
                {
                    label: this.$t("Expense_Category"),
                    field: "category_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Amount"),
                    field: "amount",
                    headerField: this.sumCount,
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Total"),
                    field: "total_amount",
                    headerField: this.grandTotalExpense,
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                
            ];
        },

        headerTitles() {
            return [
                { [this.$t("Total")]: `${this.totalExpense} = ${this.grand_total_expense}` }
            ];
        },
    },

    methods: {
        sumCount(rowObj) {
            return this.totalExpense;
        },
        grandTotalExpense(rowObj) {
            return this.grand_total_expense;
        },

        expensePDF() {

            generatePDF({
                columns: this.columns,
                rows: this.expenses,    
                vm : this,
                title : this.$t("Expense_Lists"),
                headerTitles : this.headerTitles,
            });

        },

        //---------------------- Expenses PDF -------------------------------\\
        Expense_PDF() {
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
                    label: this.$t("CategoryName"),
                    field: "category_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Amount"),
                    field: "amount",
                    headerField: this.sumCount,
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Total"),
                    field: "total_amount",
                    headerField: this.grandTotalExpense,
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
                    this.$t("Expense_Lists"),
                    pdf.internal.pageSize.width - 14,
                    10,
                    { align: "right" }
                ); // Align text to the right and position above the table
            } else {
                // For English (LTR)
                pdf.setFont("Calibri Regular", "normal");
                pdf.setFontSize(14); // Set desired font size for English
                pdf.text(this.$t("Expense_Lists"), 5, 10, { align: "left" }); // Align text to the left and position above the table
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
                body: self.expenses.map((row) =>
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
            pdf.save("Expenses.pdf");
        },

        //------ update Params Table
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },

        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.Get_Expenses(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.Get_Expenses(1);
            }
        },

        //---- Event Select Rows
        selectionChanged({ selectedRows }) {
            this.selectedIds = [];
            selectedRows.forEach((row, index) => {
                this.selectedIds.push(row.id);
            });
        },

        //------ Event Sort Change
        onSortChange(params) {
            let field = "";
            if (params[0].field == "warehouse_name") {
                field = "warehouse_id";
            } else if (params[0].field == "category_name") {
                field = "expense_category_id";
            } else {
                field = params[0].field;
            }
            this.updateParams({
                sort: {
                    type: params[0].type,
                    field: field,
                },
            });
            this.Get_Expenses(this.serverParams.page);
        },

        //------ Event Search
        onSearch(value) {
            this.search = value.searchTerm;
            this.Get_Expenses(this.serverParams.page);
        },

        //------ Reset Filter
        Reset_Filter() {
            this.search = "";
            this.Filter_date = "";
            this.Filter_Ref = "";
            this.Filter_warehouse = "";
            this.Filter_category = "";
            this.Get_Expenses(this.serverParams.page);
        },

        // Simply replaces null values with strings=''
        setToStrings() {
            if (this.Filter_warehouse === null) {
                this.Filter_warehouse = "";
            } else if (this.Filter_category === null) {
                this.Filter_category = "";
            }
        },
        submitPersianDateRange(){
            this.Submit_filter_dateRange()
        },
        //----------------------------- Submit Date Picker -------------------\\
        Submit_filter_dateRange() {
            // var self = this;
            if(this.dateFormat===CONSTANTS.GREGORIAN){
                this.startDateNew = this.dateRange.startDate.toJSON().slice(0, 10);
                this.endDateNew = this.dateRange.endDate.toJSON().slice(0, 10);
            }else{
                this.startDateNew=this.persianDate[0];
                this.endDateNew=this.persianDate[1];
            }
            this.Get_Expenses(1);
        },

        get_data_loaded() {
            // var self = this;
            if (this.today_mode) {
                let today = new Date();

                this.startDate = today.getFullYear();
                this.endDate = new Date().toJSON().slice(0, 10);

                this.dateRange.startDate = today.getFullYear();
                this.dateRange.endDate = new Date().toJSON().slice(0, 10);
            }
        },

        get_current_date() {
            let today = new Date();

            this.startDateNew = today.getFullYear();
            this.endDateNew = new Date().toJSON().slice(0, 10);
        },

        //------------------------------------------------ Get All Expense -------------------------------\\
        Get_Expenses(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.setToStrings();
            this.get_data_loaded();

            console.log(this.startDateNew, this.endDateNew);
            axios
                .get(
                    "report/expense_report?page=" +
                        page +
                        "&Ref=" +
                        this.Filter_Ref +
                        "&warehouse_id=" +
                        this.Filter_warehouse +
                        "&from=" +
                        this.startDateNew +
                        "&to=" +
                        this.endDateNew +
                        "&expense_category_id=" +
                        this.Filter_category +
                        "&SortField=" +
                        this.serverParams.sort.field +
                        "&SortType=" +
                        this.serverParams.sort.type +
                        "&search=" +
                        this.search +
                        "&limit=" +
                        this.limit
                )
                .then((response) => {
                    this.rows[0].children = response.data.expenses;
                    this.expenses = response.data.expenses;
              
                    this.expense_Category = response.data.Expenses_category;
           
                    this.totalRows = response.data.totalRows;
                    this.totalExpense = response.data.total_expenses;
                    this.grand_total_expense = response.data.grand_total_expense;

                    // Complete the animation of theprogress bar.
                    NProgress.done();
                    this.isLoading = false;
                })
                .catch((response) => {
                    // Complete the animation of theprogress bar.
                    NProgress.done();
                    setTimeout(() => {
                        this.isLoading = false;
                    }, 500);
                });
        },
    },

    //----------------------------- Created function-------------------
    created: function () {
        this.get_current_date();
        this.Get_Expenses(1);

        Fire.$on("Delete_Expense", () => {
            setTimeout(() => {
                // Complete the animation of theprogress bar.
                NProgress.done();
                this.Get_Expenses(this.serverParams.page);
            }, 500);
        });
    },
};
</script>
