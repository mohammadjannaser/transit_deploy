<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('Imei_Report')" :folder="$t('Reports')" />

<div class="mr-5">
                <a href="#" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <vue-good-table
            v-if="!isLoading"
            mode="remote"
            :columns="columns"
            :totalRows="totalRows"
            :rows="identifiers_detail"
            @on-page-change="PageChangeIdentifiers"
            @on-per-page-change="onPerPageChangeIdentifiers"
            @on-search="onSearch_identifier"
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

            <template slot="table-row" slot-scope="props">
                <span v-if="props.column && props.column.field === 'operation_ref'"> 
                    
                    <router-link :to="getDynamicRoute(props.row.operation_type, props.row.operation_id)">
                        {{ props.row[props.column.field] || "N/A" }}
                    </router-link>

                </span>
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

export default {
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
            products: [],
            identifiers: [],
            unique_product_identifiers: [],

            identifiers_detail: [],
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
        };
    },

    computed: {
        columns() {
            return [
                {
                    label: this.$t("code"),
                    field: "id",
                    html: true,
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("operation_type"),
                    field: "operation_type",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("operation_ref"),
                    field: "operation_ref",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("note"),
                    field: "note",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
            ];
        },
    },

    methods: {

        getDynamicRoute(operationType, operationId) {
            switch (operationType) {
                case 'purchase':
                    return `/app/purchases/detail/${operationId}`;
                case 'purchaseReturn':
                    return `/app/purchase_return/detail/${operationId}`;
                case 'sale':
                    return `/app/sales/detail/${operationId}`;
                case 'saleReturn':
                    return `/app/sale_return/detail/${operationId}`;
                default:
                    return '#';
            }
        },

        onSearch_identifier(value) {
            this.search = value.searchTerm;
            this.showDetails(1);
        },
        onPerPageChangeIdentifiers({ currentPerPage }) {
            if (this.serverParams.perPage !== currentPerPage) {
                this.serverParams.perPage = currentPerPage;
                this.showDetails(1);
            }
        },
        PageChangeIdentifiers({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.showDetails(currentPage);
            }
        },
        //----------------------------------- Get Details Product ------------------------------\\
        showDetails() {
            let id = this.$route.params.id;
            axios
                .get(
                    "get_product_identifiers_detail/" +
                        id +
                        "?limit=" +
                        this.limit +
                        "&search=" +
                        this.search
                )
                .then((response) => {
                    console.log("Response data:", response.data.data.data); // Debugging the response data
                    if (response.data && response.data.data.data) {
                        this.identifiers_detail = response.data.data.data;
                        this.totalRows = response.data.totalRows;
                        this.isLoading = false; // Set loading state to false
                    } else {
                        console.error(
                            "No identifiers_detail found in response."
                        );
                        this.isLoading = false;
                    }
                    NProgress.done();
                })
                .catch((error) => {
                    console.error("Error fetching data:", error);
                    NProgress.done();
                    this.isLoading = false; // Set loading state to false if there is an error
                });
        },
    },

    //----------------------------- Created function------------------- \\

    created: function () {
        this.showDetails();
    },
};
</script>
