<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('MoneyTransfer')" :folder="$t('Reports')" />

<div class="mr-5">
                <a href="https://youtu.be/333i8OgbIXo" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>
        <div class="d-flex mb-5" v-if="!isLoading">
            <div v-if="!isLoading">
                <v-select
                    style="min-width: 300px"
                    v-model="Filter_MoneyAccount"
                    :reduce="(account) => account.value"
                    :placeholder="$t('Choose_Account')"
                    :disabled="editmode"
                    :options="
                        moneyAccounts.map((account) => ({
                            label: account.name,
                            value: account.id,
                        }))
                    "
                    @input="Selected_MoneyAccount"
                ></v-select>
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
            :pagination-options="{
                enabled: true,
                mode: 'records',
                nextLabel: 'next',
                prevLabel: 'prev',
            }"
            styleClass="table-hover tableOne vgt-table"
        >
            <!-- <div slot="table-actions" class="mt-2 mb-3">
        <b-button @click="export_PDF()" size="sm" variant="outline-success ripple m-1">
          <i class="i-File-Copy"></i> PDF
        </b-button>
      </div> -->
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
                    :data="moneyTransfers"
                    :columns="columns"
                    :file-name="'moneyTransfer_report'"
                    :file-type="'xlsx'"
                    :sheet-name="'moneyTransfer_report'"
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
import moment from "moment";
import DateRangePicker from "vue2-daterange-picker";
//you need to import the CSS manually
import "vue2-daterange-picker/dist/vue2-daterange-picker.css";
import "jspdf-autotable";
import { localeConfigs,styles } from "../localeConfigs.js";
import * as CONSTANTS from './../../../../store/constants.js';
import { generatePDF } from "../../../../utils/pdfGenerator.js";

export default {
    metaInfo: {
        title: "moneyTransfers",
    },
    components: { DateRangePicker },

    data() {
        return {
            localeConfigs:localeConfigs,
            styles:styles,
            isLoading: true,
            serverParams: {
                sort: {
                    field: "id",
                    type: "desc",
                },
                page: 1,
                perPage: 10,
            },
            persianDate:[
                moment('1997-01-01').format("YYYY/MM/DD"),
                moment().format("YYYY/MM/DD"),
            ],
            today_mode: true,
            startDate: "",
            endDate: "",
            dateRange: {
                startDate: "",
                endDate: "",
            },
            totalFromAccount: "",
            totalToAccount: "",
            rows: [
                {
                    to_money_account_name: this.$t("Total"),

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
            limit: "10",
            totalRows: "",
            Filter_Date: "",
            Filter_MoneyAccount: "",
            moneyTransfers: [],
            moneyAccounts: [],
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
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("fromMoneyAccount"),
                    field: "from_money_account_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    //   sortable: false
                },
                {
                    label: this.$t("toMoneyAccount"),
                    field: "to_money_account_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    //   sortable: false
                },
                {
                    label: this.$t("fromMoneyAmount"),
                    field: "from_money_amount",
                    headerField: this.sumFromAccount,

                    tdClass: "text-left",
                    thClass: "text-left",
                    //   sortable: false
                },
                {
                    label: this.$t("toMoneyAmount"),
                    field: "to_money_amount",
                    headerField: this.sumToAccount,

                    tdClass: "text-left",
                    thClass: "text-left",
                    //   sortable: false
                },
                {
                    label: this.$t("Details"),
                    field: "notes",
                    tdClass: "text-left",
                    thClass: "text-left",
                    //   sortable: false
                },
                //  {
                //   label: this.$t("TotalAmount"),
                //   field: "totals",
                //   tdClass: "text-left",
                //   thClass: "text-left",
                //   sortable: false
                // },
            ];
        },
    },

    methods: {
        sumFromAccount() {
            return this.totalFromAccount;
        },
        sumToAccount() {
            return this.totalToAccount;
        },
        //----------------------------------- Export PDF ------------------------------\\
        export_PDF() {

            generatePDF({
                columns: this.columns, // Array of column definitions
                rows: this.moneyTransfers,      // Array of row data
                title: this.$t("MoneyTransfer"), // Title of the PDF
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
                this.Get_top_moneyTransfers(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.Get_top_moneyTransfers(1);
            }
        },
        //----------------------------- Submit Date Picker -------------------\\
        Submit_filter_dateRange() {
            var self = this;
            if(self.dateFormat===CONSTANTS.GREGORIAN){

                self.startDate = self.dateRange.startDate.toJSON().slice(0, 10);
                self.endDate = self.dateRange.endDate.toJSON().slice(0, 10);
            }else{
                self.startDate = self.persianDate[0];
                self.endDate = self.persianDate[1];
            }
            self.Get_top_moneyTransfers(1);
        },
        submitPersianDate(){
            this.Submit_filter_dateRange();
        },
        get_data_loaded() {
            var self = this;
            if (self.today_mode) {
                let today = new Date();

                // self.startDate = new Date().toJSON().slice(0, 10);
                // self.endDate = new Date().toJSON().slice(0, 10);

                self.dateRange.startDate = new Date().toJSON().slice(0, 10);
                self.dateRange.endDate = new Date().toJSON().slice(0, 10);
            }
        },
        Selected_MoneyAccount(value) {
            if (value === null) {
                this.Filter_MoneyAccount = "";
            }
            this.Get_top_moneyTransfers(1);
        },
        //----------------------------- Get_top_moneyTransfers-------------------\\
        Get_top_moneyTransfers(page) {
            this.get_data_loaded();

            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get(
                    "report/moneyTransferReport?page=" +
                        page +
                        "&account=" +
                        this.Filter_MoneyAccount +
                        "&to=" +
                        this.endDate +
                        "&from=" +
                        this.startDate +
                        "&limit=" +
                        this.limit
                )
                .then((response) => {
                console.log(response.data.moneyAccountTransferReport)
                    this.moneyTransfers = response.data.moneyAccountTransferReport;
                    this.totalRows = response.data.totalRows;
                    this.moneyAccounts = response.data.money_accounts;
                    this.rows[0].children = this.moneyTransfers;
                    this.totalFromAccount =
                        response.data.sum_from_account_amount;
                    this.totalToAccount = response.data.sum_to_account_amount;

                    // Complete the animation of theprogress bar.
                    NProgress.done();
                    this.today_mode = false;
                    this.isLoading = false;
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
    //------ Reset Filter
    Reset_Filter() {
        this.search = "";
        this.Filter_MoneyAccount = "";
        this.Filter_Date = "";

        this.Get_top_moneyTransfers(this.serverParams.page);
    },
    //----------------------------- Created function------------------- \\

    created: function () {
        this.Get_top_moneyTransfers(1);
    },
};
</script>
