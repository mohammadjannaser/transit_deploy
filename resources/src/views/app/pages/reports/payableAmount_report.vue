<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('PayableAccount')" :folder="$t('Reports')" />

<div class="mr-5">
                <a href="https://youtu.be/ehFe_7brt18" target="_blank" v-text="$t('Tutorial')"></a>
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
                styleClass="tableOne table-hover vgt-table mt-4"
            >
                <div slot="table-actions" class="mt-2 mb-3">
                    <b-button
                        @click="Product_PDF()"
                        size="sm"
                        variant="outline-success m-1"
                    >
                        <i class="i-File-Copy"></i> PDF
                    </b-button>
                </div>
            </vue-good-table>
        </b-card>
    </div>
</template>

<script>
import NProgress from "nprogress";
import { mapActions, mapGetters } from "vuex";
import jsPDF from "jspdf";
import "jspdf-autotable";
import font from "./../BNAZANIN-normal.js";
import fontt from "./../Calibri Regular-normal.js";

export default {
    metaInfo: {
        title: "Payable Amount List",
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
            totalAmount: 0,
            totalPaid: 0,
            totalPurchaseDue: 0,
            totalPurchaseReturnDue: 0,
            totalProviderTotalAmountDue: 0,
            totalBalances:0,
            totalRows: "",
            providers: [],
            provider: {},
            rows: [
                {
                    phone: "Total",

                    children: [],
                },
            ],
        };
    },

    computed: {
        ...mapGetters(["currentUser"]),
        columns() {
            return [
                {
                    label: this.$t("Name"),
                    field: "name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("phoneNumber"),
                    field: "phone",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                  {
                    label: this.$t("Balance"),
                    field: "balances",
                    headerField: this.totalBalancesAmount,
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false
                  },

            ];
        },
    },

    methods: {
        totalBalancesAmount() {
            return this.totalBalances;
        },
        Product_PDF() {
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
                    label: this.$t("Name"),
                    field: "name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("phoneNumber"),
                    field: "phone",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                  {
                    label: this.$t("Balance"),
                    field: "balances",
                    headerField: this.totalBalancesAmount,
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false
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
                    this.$t("PayableAccount"),
                    pdf.internal.pageSize.width - 14,
                    10,
                    { align: "right" }
                ); // Align text to the right and position above the table
            } else {
                // For English (LTR)
                pdf.setFont("Calibri Regular", "normal");
                pdf.setFontSize(14); // Set desired font size for English
                pdf.text(this.$t("PayableAccount"), 5, 10, { align: "left" }); // Align text to the left and position above the table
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
                body: self.providers.map((row) =>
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
            pdf.save("PayableAccount.pdf");
        },


        sumCount3(rowObj) {
            return this.totalPurchaseDue;
        },
        sumCount4(rowObj) {
            return this.totalPurchaseReturnDue;
        },

        sumCount5(rowObj) {
            return this.totalProviderCashDue;
        },
        sumCount6(rowObj) {
            return this.totalProviderTotalAmountDue;
        },

        //--------------------------- Download_PDF -------------------------------\\
        //   Download_PDF(provider , id) {
        //     // Start the progress bar.
        //     NProgress.start();
        //     NProgress.set(0.1);

        //      axios
        //       .get("report/provider_pdf/" + id, {
        //         responseType: "blob", // important
        //         headers: {
        //           "Content-Type": "application/json"
        //         }
        //       })
        //       .then(response => {
        //         const url = window.URL.createObjectURL(new Blob([response.data]));
        //         const link = document.createElement("a");
        //         link.href = url;
        //         link.setAttribute("download", "report-" + provider.name + ".pdf");
        //         document.body.appendChild(link);
        //         link.click();
        //         // Complete the animation of the  progress bar.
        //         setTimeout(() => NProgress.done(), 500);
        //       })
        //       .catch(() => {
        //         // Complete the animation of the  progress bar.
        //         setTimeout(() => NProgress.done(), 500);
        //       });
        //   },

        //---- update Params Table
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },

        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.Get_Provider_Report(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.Get_Provider_Report(1);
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
            this.Get_Provider_Report(this.serverParams.page);
        },

        //---- Event on Search

        onSearch(value) {
            this.search = value.searchTerm;
            this.Get_Provider_Report(this.serverParams.page);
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

        //--------------------------- Get Customer Report -----------------------------\\

        Get_Provider_Report(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get(
                    "report/providerPayableAmount?page=" +
                        page +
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
                    this.providers = response.data.report;
                    this.totalRows = response.data.totalRows;
                    this.rows[0].children = this.providers;
                    this.totalBalances =
                        response.data.total_balances;
                    this.totalPurchaseDue = response.data.totalPurchaseDue;
                    this.totalPurchaseReturnDue =
                        response.data.totalPurchaseReturnDue;
                    this.totalProviderCashDue =
                        response.data.totalProviderCashDue;
                    this.totalProviderTotalAmountDue =
                        response.data.totalAmountDue;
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
        this.Get_Provider_Report(1);
    },
};
</script>
