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
            :columns="computedColumns"
            :totalRows="totalRows"
            :rows="identifiers"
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
        <template slot="table-row" slot-scope="props">
        <span v-if="props.column && props.column.field === 'actions'">
            <router-link :to="'/app/reports/detail_identifier_report/' + props.row.id">
            <b-button variant="primary">{{ $t("Reports") }}</b-button>
            </router-link>
        </span>

        <div v-else-if="props.column && props.column.field === 'is_exist'">
            <span
            v-if="props.row.is_exist === 1"
            class="badge badge-outline-success"
            >
            {{ $t("Yes") }}
            </span>
            <span
            v-else
            class="badge badge-outline-primary"
            >
            {{ $t("No") }}
            </span>
        </div>
        <span
        v-else-if="
                props.column && uniqueProductFields.includes(props.column.field)
                "
            >
            <router-link :to="'/app/reports/detail_identifier_report/' + props.row.id">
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
    metaInfo: {
        title: "Products Report",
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
            totalRows: "",
            products: [],
            identifiers: [],
            unique_product_identifiers:[],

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
        computedColumns() {
    const baseColumns = [
        {
            label: this.$t("Code"),
            field: "id",
            tdClass: "text-left",
            thClass: "text-left",
            sortable: false,
        },
 
        {
            label: this.$t("product_name"),
            field: "product_name",
            tdClass: "text-left",
            thClass: "text-left",
            sortable: false,
        },
        {
            label: this.$t("is_exist"),
            field: "is_exist",
            tdClass: "text-left",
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

    const dynamicColumns = this.unique_product_identifiers.map((identifier) => ({
        label: identifier.value || 'Dynamic Column',
        field: identifier.field,
        tdClass: "text-left",
        thClass: "text-left",
        sortable: false,
    }));

    // Insert dynamic columns after 'code' and before 'product_name'
    const codeIndex = baseColumns.findIndex((col) => col.field === "id");
    const productNameIndex = baseColumns.findIndex((col) => col.field === "product_name");

    return [
        ...baseColumns.slice(0, codeIndex + 1),
        ...dynamicColumns,
        ...baseColumns.slice(productNameIndex),
    ];
}
,

    uniqueProductFields() {
        // Extract the field names from unique_product_identifiers
        return this.unique_product_identifiers.map((identifier) => identifier.field);
    },
},


    methods: {
        onSearch_products(value) {
            this.search_products = value.searchTerm;
            this.Get_products_report(1);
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
            self.startDate = self.dateRange.startDate.toJSON().slice(0, 10);
            self.endDate = self.dateRange.endDate.toJSON().slice(0, 10);
            self.Get_products_report(1);
        },


        Get_Identifiers_columns(){

            axios
                .get(
                    "unique_product_identifiers_columns"
                )
                .then((response) => {
                    // this.warehouses = response.data.warehouses;
                 // Adjusted dynamic column mapping
                    this.unique_product_identifiers = Object.entries(response.data.unique_product_identifiers)
                        .map(([key, value]) => ({
                            field: key, // Ensure this matches the key in the `identifiers` rows
                            value,      // Label or display value for the column
                        }));

                    console.log(response.data.unique_product_identifiers)
                    // Complete the animation of theprogress bar.
                })
              

            
        },

        //----------------------------- Get_products_report------------------\\
        Get_products_report(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            
            var paginate = this.limit === -1 ? 0 : 1;

            axios
                .get(
                    "report/identifier_report?search=" +
                        this.search_products +
                        "&paginate=" + paginate +
                        "&page=" + page +
                        "&per_page=" + this.limit
                ,
                {
                    headers: {
                            "Content-Type": "application/json",
                        },
                })
                .then((response) => {
                    // this.warehouses = response.data.warehouses;
                    this.identifiers = response.data.data;

                    this.totalRows = response.data.meta.total;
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
        this.Get_Identifiers_columns();
        this.Get_products_report(1);
    },
};
</script>
