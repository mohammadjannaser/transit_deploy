<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('Top_Selling_Products')" :folder="$t('Reports')" />

<div class="mr-5">
                <a href="https://youtu.be/OpHHsNZyia4" target="_blank" v-text="$t('Tutorial')"></a>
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
            styleClass="mt-5 table-hover tableOne vgt-table"
        >
            <div slot="table-actions" class="mt-2 mb-3">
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
                <div v-if="props.column.field == 'totals'">
                    <span> {{ props.row.totals }}</span>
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
import * as CONSTANTS from './../../../../store/constants.js';;
export default {
    metaInfo: {
        title: "Top Selling Products",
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
            search_products: "",
            today_mode: true,
            startDate: "",
            endDate: "",
            dateRange: {
                startDate: "",
                endDate: "",
            },
            total: "",
            totalSales: "",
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
                    label: this.$t("TotalSales"),
                    field: "total_sales",
                    headerField: this.sumCount2,

                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },

                {
                    label: this.$t("TotalAmount"),
                    field: "totals",
                    headerField: this.sumCount1,

                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
        },
    },

    methods: {
        sumCount1() {
            return this.total;
        },
        sumCount2() {
            return this.totalSales;
        },

        onSearch_products(value) {
            this.search_products = value.searchTerm;
            this.Get_top_products(1);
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
                    label: this.$t("TotalSales"),
                    field: "total_sales",
                    headerField: this.sumCount2,

                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },

                {
                    label: this.$t("TotalAmount"),
                    field: "totals",
                    headerField: this.sumCount1,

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
                    this.$t("Top_Selling_Products"),
                    pdf.internal.pageSize.width - 14,
                    10,
                    { align: "right" }
                ); // Align text to the right and position above the table
            } else {
                // For English (LTR)
                pdf.setFont("Calibri Regular", "normal");
                pdf.setFontSize(14); // Set desired font size for English
                pdf.text(this.$t("Top_Selling_Products"), 5, 10, { align: "left" }); // Align text to the left and position above the table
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
            pdf.save("Top_Selling_Product.pdf");
        },


        //---- update Params Table
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },

        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.Get_top_products(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.Get_top_products(1);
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
            self.Get_top_products(1);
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

        //----------------------------- Get_top_products------------------\\
        Get_top_products(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.get_data_loaded();

            axios
                .get(
                    "report/top_products?page=" +
                        page +
                        "&limit=" +
                        this.limit +
                        "&to=" +
                        this.endDate +
                        "&from=" +
                        this.startDate +
                        "&search=" +
                        this.search_products
                )
                .then((response) => {
                    this.products = response.data.products;
                    this.totalRows = response.data.totalRows;
                    this.rows[0].children = this.products;
                    this.total = response.data.sum_by_currencies;
                    this.totalSales = response.data.total_sales;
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
    }, //end Methods

    //----------------------------- Created function------------------- \\

    created: function () {
        this.Get_top_products(1);
    },
};
</script>
