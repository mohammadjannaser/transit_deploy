<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('stock_report')" :folder="$t('Reports')" />

<div class="mr-5">
                <a href="https://youtu.be/2hIKoAcWR1U" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>

        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>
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
                styleClass="tableOne table-hover vgt-table mt-3"
            >
                <div
                    slot="table-actions"
                    class="mt-2 mb-3 quantity_alert_warehouse"
                >
                    <!-- warehouse -->
                    <b-form-group :label="$t('warehouse')">
                        <v-select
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
                    </b-form-group>
                </div>

                <div slot="table-actions" class="mt-2 mb-3">
                    <b-button
                        @click="stock_report_PDF()"
                        size="sm"
                        variant="outline-success ripple m-1"
                    >
                        <i class="i-File-Copy"></i> PDF
                    </b-button>
                    <vue-excel-xlsx
                        class="btn btn-sm btn-outline-danger ripple m-1"
                        :data="reports"
                        :columns="columns"
                        :file-name="'stock_report'"
                        :file-type="'xlsx'"
                        :sheet-name="'stock_report'"
                    >
                        <i class="i-File-Excel"></i> EXCEL
                    </vue-excel-xlsx>
                </div>

                <template slot="table-row" slot-scope="props">
                    <span v-if="props.column.field == 'actions'">
                        <router-link
                            title="Report"
                            :to="'/app/reports/detail_stock/' + props.row.id"
                        >
                            <b-button variant="primary">{{
                                $t("Reports")
                            }}</b-button>
                        </router-link>
                    </span>
                </template>
            </vue-good-table>
        </b-card>
    </div>
</template>

<script>
import NProgress from "nprogress";
import jsPDF from "jspdf";
import "jspdf-autotable";
import font from "./../BNAZANIN-normal.js";
import fontt from "./../Calibri Regular-normal.js";
import { mapActions, mapGetters } from "vuex";
export default {
    metaInfo: {
        title: "Stock Report",
    },
    data() {
        return {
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
            totalPrice: "",
            totalCurrentStock: "",
            totalAverageCost: "",
            totalLastPurchaseCost: "",
            report: {},
            warehouses: [],
            warehouse_id: "",
            rows: [
                {
                    category: this.$t("Total"),

                    children: [],
                },
            ],
            reports: [],
        };
    },

    computed: {
        ...mapGetters(["currentUserPermissions"]),
        columns() {
            return [
                {
                    label: this.$t("ProductCode"),
                    field: "code",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Name_product"),
                    field: "name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Categorie"),
                    field: "category",
                    tdClass: "text-left",
                    html: true,

                    thClass: "text-left",
                    sortable: false,
                },

                ...(this.currentUserPermissions && this.currentUserPermissions.includes("view_price")
                    ? [{
                        label: this.$t("Price"),
                        field: "price",
                        headerField: this.sumCount1,
                        // type: "decimal",
                        tdClass: "text-left",
                        thClass: "text-left",
                    }] : []),
                
                {
                    label: this.$t("Current_stock"),
                    field: "quantity",
                    headerField: this.sumCount2,
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                ...(this.currentUserPermissions && this.currentUserPermissions.includes("view_average_cost")
                    ? [{
                    label: this.$t("AverageCost"),
                    field: "average_cost",
                    headerField: this.sumCount3,

                    tdClass: "text-left",
                    thClass: "text-left",
                 }] : []),
                ...(this.currentUserPermissions && this.currentUserPermissions.includes("view_cost")
                    ? [{
              
                    label: this.$t("LastPurchaseCost"),
                    field: "last_purchase_cost",
                    headerField: this.sumCount4,

                    tdClass: "text-left",
                    thClass: "text-left",
                }] : []),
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
        sumCount1(rowObj) {
            return this.totalPrice;
        },
        sumCount2(rowObj) {
            return this.totalCurrentStock;
        },
        sumCount3(rowObj) {
            return this.totalAverageCost;
        },
        sumCount4(rowObj) {
            return this.totalLastPurchaseCost;
        },

        //----------------------------------- Sales PDF ------------------------------\\
        stock_report_PDF() {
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
                    label: this.$t("ProductCode"),
                    field: "code",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Name_product"),
                    field: "name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Categorie"),
                    field: "category",
                    tdClass: "text-left",
                    html: true,

                    thClass: "text-left",
                    sortable: false,
                },

                {
                    label: this.$t("Price"),
                    field: "price",
                    headerField: this.sumCount1,
                    // type: "decimal",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Current_stock"),
                    field: "quantity",
                    headerField: this.sumCount2,
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Average Cost"),
                    field: "average_cost",
                    headerField: this.sumCount3,

                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Last Purchase Cost"),
                    field: "last_purchase_cost",
                    headerField: this.sumCount4,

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
                    this.$t("stock_report"),
                    pdf.internal.pageSize.width - 14,
                    10,
                    { align: "right" }
                ); // Align text to the right and position above the table
            } else {
                // For English (LTR)
                pdf.setFont("Calibri Regular", "normal");
                pdf.setFontSize(14); // Set desired font size for English
                pdf.text(this.$t("stock_report"), 5, 10, { align: "left" }); // Align text to the left and position above the table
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
                body: self.reports.map((row) =>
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
            pdf.save("StockReport.pdf");
        },

        //---- update Params Table
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },

        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.Get_Stock_Report(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.Get_Stock_Report(1);
            }
        },

        //---- Event on Sort Change
        onSortChange(params) {
            this.updateParams({
                sort: {
                    type: params[0].type,
                    field: params[0].field,
                },
            });
            this.Get_Stock_Report(this.serverParams.page);
        },

        //---- Event on Search

        onSearch(value) {
            this.search = value.searchTerm;
            this.Get_Stock_Report(this.serverParams.page);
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

        //---------------------- Event Select Warehouse ------------------------------\\
        Selected_Warehouse(value) {
            if (value === null) {
                this.warehouse_id = "";
            }
            this.Get_Stock_Report(1);
        },

        //--------------------------- Get Customer Report -------------\\

        Get_Stock_Report(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get(
                    "report/stock?page=" +
                        page +
                        "&SortField=" +
                        this.serverParams.sort.field +
                        "&SortType=" +
                        this.serverParams.sort.type +
                        "&warehouse_id=" +
                        this.warehouse_id +
                        "&search=" +
                        this.search +
                        "&limit=" +
                        this.limit
                )
                .then((response) => {
                    this.reports = response.data.report;
                    this.totalRows = response.data.totalRows;
                    this.rows[0].children = response.data.report;
                    this.warehouses = response.data.warehouses;
                    this.totalPrice = response.data.sum_price;
                    this.totalCurrentStock = response.data.sum_quantity;
                    this.totalAverageCost = response.data.sum_average_cost;
                    this.totalLastPurchaseCost =
                        response.data.sum_last_purchse_cost;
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
    }, //end Methods

    //----------------------------- Created function------------------- \\

    created: function () {
        this.Get_Stock_Report(1);
    },
};
</script>
