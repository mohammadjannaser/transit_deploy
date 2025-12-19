<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb
                :page="$t('ListTransfers')"
                :folder="$t('StockTransfers')"
            />

            <div class="mr-5">
                <a
                    href="https://www.youtube.com/watch?v=KoHecROke9k"
                    target="_blank"
                    v-text="$t('Tutorial')"
                ></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>
        <div v-else>
            <vue-good-table
                mode="remote"
                :columns="columns"
                :totalRows="totalRows"
                :rows="TransferData"
                @on-page-change="onPageChange"
                @on-per-page-change="onPerPageChange"
                @on-sort-change="onSortChange"
                @on-search="onSearch"
                :search-options="{
                    enabled: true,
                    placeholder: $t('Search_this_table'),
                }"
                :select-options="{
                    enabled: true,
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
                <div
                    v-if="currentUserPermissions.includes('transfer_delete')"
                    slot="selected-row-actions"
                >
                    <button
                        class="btn btn-danger btn-sm"
                        @click="delete_by_selected()"
                    >
                        {{ $t("Del") }}
                    </button>
                </div>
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
                        @click="Transfer_PDF()"
                        size="sm"
                        variant="outline-success ripple m-1"
                    >
                        <i class="i-File-Copy"></i> PDF
                    </b-button>
                    <vue-excel-xlsx
                        class="btn btn-sm btn-outline-danger ripple m-1"
                        :data="transfers"
                        :columns="columns"
                        :file-name="'transfers'"
                        :file-type="'xlsx'"
                        :sheet-name="'transfers'"
                    >
                        <i class="i-File-Excel"></i> EXCEL
                    </vue-excel-xlsx>
                    <router-link
                        class="btn-sm btn btn-primary ripple btn-icon m-1"
                        v-if="
                            currentUserPermissions &&
                            currentUserPermissions.includes('transfer_add')
                        "
                        to="/app/purchases/transfers/store"
                    >
                        <span class="ul-btn__icon">
                            <i class="i-Add"></i>
                        </span>
                        <span class="ul-btn__text ml-1">{{ $t("Add") }}</span>
                    </router-link>
                </div>

                <template slot="table-row" slot-scope="props">
                    <span v-if="props.column.field == 'actions'">
                        <div>
                            <b-dropdown
                                id="dropdown-right"
                                variant="link"
                                text="right align"
                                toggle-class="text-decoration-none"
                                size="lg"
                                right
                                no-caret
                            >
                                <template
                                    v-slot:button-content
                                    class="_r_btn border-0"
                                >
                                    <span
                                        class="_dot _r_block-dot bg-dark"
                                    ></span>
                                    <span
                                        class="_dot _r_block-dot bg-dark"
                                    ></span>
                                    <span
                                        class="_dot _r_block-dot bg-dark"
                                    ></span>
                                </template>
                                <b-navbar-nav>
                                    <b-dropdown-item
                                        title="View"
                                        @click="showDetails(props.row.id)"
                                    >
                                        <i
                                            class="nav-icon i-Eye font-weight-bold mr-2"
                                        ></i>
                                        {{ $t("View") }}
                                    </b-dropdown-item>
                                </b-navbar-nav>

                                <b-dropdown-item
                                    title="Edit"
                                    v-if="
                                        currentUserPermissions.includes(
                                            'transfer_edit'
                                        )
                                    "
                                    :to="
                                        '/app/purchases/transfers/edit/' +
                                        props.row.id
                                    "
                                >
                                    <i
                                        class="nav-icon i-Pen-2 font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Edit") }}
                                </b-dropdown-item>
                                <b-dropdown-item
                                    title="PDF"
                                    @click="Invoice_POS(props.row.id)"
                                >
                                    <i
                                        class="nav-icon i-File-TXT font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("DownloadPdf") }}
                                </b-dropdown-item>
                                <b-dropdown-item
                                    title="Delete"
                                    v-if="
                                        currentUserPermissions.includes(
                                            'transfer_delete'
                                        )
                                    "
                                    @click="Remove_Transfer(props.row.id)"
                                >
                                    <i
                                        class="nav-icon i-Close-Window font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("delete") }}
                                </b-dropdown-item>
                            </b-dropdown>
                        </div>
                    </span>
                    <div v-else-if="props.column.field == 'statut'">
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
                </template>
            </vue-good-table>
        </div>
        <!--persian  bill start here -->
        <b-modal
            v-if="bill_type == 3"
            hide-footer
            class="bill-modal"
            scrollable
            id="Show_invoice"
            :title="$t('Invoice_POS')"
        >
            <div id="invoice-POS" style="font-family: Calibri">
                <template v-if="headerImageURL">
                    <div class="custom-header" v-if="headerImageURL">
                        <img :src="headerImageURL" class="header-image" />
                    </div>
                    <br />
                </template>
                <div>
                    <div
                        v-if="!headerImageURL"
                        style="
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                        "
                    >
                        <img
                            class="logo"
                            width="140px"
                            :src="'/images/' + setting.logo"
                            alt=""
                        />
                        <div>
                            <h1
                                style="
                                    font-size: 50px;
                                    font-weight: 800;
                                    line-height: 40.19px;
                                    text-align: right;
                                "
                            >
                                {{ setting.CompanyName }}
                            </h1>
                            <p
                                style="
                                    font-size: 28px;
                                    font-weight: 800;
                                    line-height: 20.06px;
                                    text-align: left;
                                "
                            >
                                {{ setting.footer }}
                            </p>
                        </div>
                    </div>
                    <hr
                        style="
                            height: 2px;
                            background: #353535;
                            margin-top: 0px;
                        "
                    />
                    <div
                        style="
                            display: flex;
                            justify-content: space-between;
                            gap: 5px;
                        "
                    >
                        <div
                            style="
                                display: flex;
                                flex-direction: column;
                                text-align: left;
                            "
                        >
                            <span style="font-size: 14px; font-weight: 400">
                                <span style="font-size: 14px; font-weight: 700">
                                    {{ billTransfer.statut }}
                                </span>
                                :حالت
                            </span>
                            <span style="font-size: 14px; font-weight: 400">
                                <span style="font-size: 14px; font-weight: 700">
                                    {{ billTransfer.date }}
                                </span>
                                :تاریخ
                            </span>
                        </div>
                        <div
                            style="
                                display: flex;
                                justify-content: center;
                                align-items: center;
                            "
                        >
                            <div id="bar">
                                <barcode
                                    class="barcode"
                                    :format="barcodeFormat"
                                    :value="billTransfer.ref"
                                    textmargin="0"
                                    fontoptions="bold"
                                    fontSize="15"
                                    height="25"
                                    width="1"
                                ></barcode>
                            </div>
                        </div>

                        <div style="display: flex; flex-direction: column">
                            <span
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    text-align: right;
                                    direction: rtl;
                                "
                            >
                                از گدام:
                                <span
                                    style="font-weight: 700; text-align: right"
                                >
                                    {{ billTransfer.fromWarehouse }}
                                </span>
                            </span>
                            <span
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    text-align: right;
                                "
                            >
                                <span
                                    style="
                                        font-size: 14px;
                                        font-weight: 700;
                                        text-align: right;
                                    "
                                >
                                    {{ billTransfer.toWarehouse }}
                                </span>
                                : به گدام
                            </span>
                        </div>
                    </div>

                    <table
                        dir="rtl"
                        style="
                            width: 100%;
                            text-align: center;
                            border: 1px solid black;
                            border-collapse: collapse;
                            border-radius: 10px;
                            margin-bottom: 12px;
                            padding: 6px;
                        "
                    >
                        <tr
                            style="
                                width: 100%;
                                text-align: center;
                                margin-bottom: 12px;
                                padding: 6px;
                            "
                        >
                            <th
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                شماره
                            </th>
                            <th
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                    text-align: right;
                                "
                            >
                                نام محصول
                            </th>

                            
                            <th
                                style="
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                "
                            >
                                تعداد
                            </th>
                        </tr>

                        <tr
                            v-for="(detail_invoice, index) in billDetails"
                            :key="index"
                        >
                            <td
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-family: Arial;
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                "
                            >
                                {{ index + 1 }}
                            </td>
                            <td
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-family: Arial;
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    text-align: right;
                                "
                            >
                                {{ detail_invoice.name }}
                                ({{ detail_invoice.code }})
                            </td>

                          
                            <td
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                "
                            >
                                {{ detail_invoice.qte_copy }}
                            </td>
                        </tr>
                    </table>
                    <table
                        style="
                            width: auto; /* Adjusts width based on content */
                            margin-top: 20px;
                            border-collapse: collapse;
                            float: right;
                            table-layout: auto; /* Allows table to resize automatically */
                        "
                    ></table>
                </div>
            </div>

            <button @click="print_pos()" class="btn btn-outline-primary">
                <i class="i-Billing"></i>
                {{ $t("print") }}
            </button>
        </b-modal>

        <!-- multiple filters -->
        <b-sidebar
            id="sidebar-right"
            :title="$t('Filter')"
            bg-variant="white"
            right
            shadow
        >
            <div class="px-3 py-2">
                <b-row>
                    <!-- Reference  -->
                    <b-col md="12">
                        <b-form-group :label="$t('Reference')">
                            <b-form-input
                                label="Reference"
                                :placeholder="$t('Reference')"
                                v-model="Filter_Ref"
                            ></b-form-input>
                        </b-form-group>
                    </b-col>

                    <!-- From warehouse  -->
                    <b-col md="12">
                        <b-form-group :label="$t('FromWarehouse')">
                            <v-select
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Warehouse')"
                                v-model="Filter_From"
                                :options="
                                    warehouses.map((warehouses) => ({
                                        label: warehouses.name,
                                        value: warehouses.id,
                                    }))
                                "
                            />
                        </b-form-group>
                    </b-col>

                    <!-- To warehouse  -->
                    <b-col md="12">
                        <b-form-group :label="$t('ToWarehouse')">
                            <v-select
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Warehouse')"
                                v-model="Filter_To"
                                :options="
                                    warehouses
                                        .filter(
                                            (warehouses) =>
                                                warehouses.id !== Filter_From
                                        )
                                        .map((warehouses) => ({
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
                            <v-select
                                v-model="Filter_status"
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Status')"
                                :options="[
                                    { label: 'Completed', value: 'completed' },
                                    { label: 'Sent', value: 'sent' },
                                    { label: 'Pending', value: 'pending' },
                                ]"
                            ></v-select>
                        </b-form-group>
                    </b-col>

                    <b-col md="6" sm="12">
                        <b-button
                            @click="Get_Transfers(serverParams.page)"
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
        <!-- Transfer Details -->
        <b-modal
            ok-only
            size="lg"
            id="showDetails"
            :title="$t('TransferDetail')"
        >
            <b-row>
                <b-col lg="5" md="12" sm="12" class="mt-3">
                    <table class="table table-hover table-bordered table-sm">
                        <tbody>
                            <!-- date -->
                            <tr>
                                <td>{{ $t("date") }}</td>
                                <th>{{ transfer.date }}</th>
                            </tr>
                            <!-- Reference -->
                            <tr>
                                <td>{{ $t("Reference") }}</td>
                                <th>{{ transfer.Ref }}</th>
                            </tr>
                            <!-- From warehouse -->
                            <tr>
                                <td>{{ $t("FromWarehouse") }}</td>
                                <th>{{ transfer.from_warehouse }}</th>
                            </tr>
                            <!-- To warehouse -->
                            <tr>
                                <td>{{ $t("ToWarehouse") }}</td>
                                <th>{{ transfer.to_warehouse }}</th>
                            </tr>
                            <!-- Grand Total -->
                            <tr>
                                <td>{{ $t("Total") }}</td>
                                <th>
                                    {{ transfer.currency
                                    }}{{ formatNumber(transfer.GrandTotal, 2) }}
                                </th>
                            </tr>
                            <!-- Status -->
                            <tr>
                                <td>{{ $t("Status") }}</td>
                                <th>
                                    <span
                                        v-if="transfer.statut == 'completed'"
                                        class="badge badge-outline-success"
                                        >{{ $t("complete") }}</span
                                    >
                                    <span
                                        v-else-if="transfer.statut == 'sent'"
                                        class="badge badge-outline-warning"
                                        >{{ $t("Sent") }}</span
                                    >
                                    <span
                                        v-else
                                        class="badge badge-outline-danger"
                                        >{{ $t("Pending") }}</span
                                    >
                                </th>
                            </tr>
                        </tbody>
                    </table>
                </b-col>
                <b-col lg="7" md="12" sm="12" class="mt-3">
                    <div class="table-responsive">
                        <table
                            class="table table-hover table-bordered table-sm"
                        >
                            <thead>
                                <tr>
                                    <th scope="col">{{ $t("ProductName") }}</th>
                                    <th scope="col">{{ $t("CodeProduct") }}</th>
                                    <th
                                        scope="col"
                                        v-for="(
                                            value, key
                                        ) in unique_product_identifiers"
                                    >
                                        {{ value.value }}
                                    </th>
                                    <th scope="col">{{ $t("Quantity") }}</th>
                                    <th scope="col">{{ $t("SubTotal") }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="detail in details">
                                    <td>{{ detail.name }}</td>
                                    <td>{{ detail.code }}</td>
                                    <td
                                        v-for="(
                                            header, key
                                        ) in unique_product_identifiers"
                                        :key="key"
                                    >
                                        <span
                                            v-for="(
                                                item, index
                                            ) in detail.identifiers"
                                            :key="index"
                                        >
                                            [{{ item[header.key] }}]
                                        </span>
                                    </td>
                                    <td>
                                        {{ formatNumber(detail.quantity, 2) }}
                                        {{ detail.unit }}
                                    </td>
                                    <td>
                                        <!-- {{ detail.currency_id }} -->
                                        {{ detail.total }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </b-col>
            </b-row>
            <hr v-show="transfer.note" />
            <b-row class="mt-4">
                <b-col md="12">
                    <p>{{ transfer.note }}</p>
                </b-col>
            </b-row>
        </b-modal>
    </div>
</template>

<script>
import { mapActions, mapGetters } from "vuex";
import NProgress from "nprogress";
import jsPDF from "jspdf";
import "jspdf-autotable";
import vueEasyPrint from "vue-easy-print";
import VueBarcode from "vue-barcode";
import { loadStripe } from "@stripe/stripe-js";
import font from "./../BNAZANIN-normal.js";
import fontt from "./../Calibri Regular-normal.js";

export default {
    components: {
        vueEasyPrint,
        barcode: VueBarcode,
    },
    metaInfo: {
        title: "Transfer",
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

            bill_type: 0,
            headerImageURL: null,
            footerImageURL: null,
            hijri_date: "",
            unique_product_identifiers: [],
            miladi_date: "",
            jalaali: require("jalaali-js"),
            barcodeFormat: "CODE128",

            selectedIds: [],
            search: "",
            totalRows: "",
            loading: true,
            spinner: false,
            limit: "10",
            Filter_date: "",
            Filter_status: "",
            Filter_Ref: "",
            Filter_From: "",
            Filter_To: "",
            details: [],
            bilDetails: [],
            warehouses: [],
            transfers: [],
            billTransfer: [],
            setting: {},
            transfer: {
                GrandTotal: "",
            },
        };
    },
    computed: {
        TransferData() {
            return this.transfers.map((row) => ({
                ...row,
                amountWithCurrency: `${row.GrandTotal} (${row.currency})`,
            }));
        },
        ...mapGetters(["currentUserPermissions", "currentUser"]),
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
                    label: this.$t("FromWarehouse"),
                    field: "from_warehouse",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("ToWarehouse"),
                    field: "to_warehouse",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Items"),
                    field: "items",
                    type: "decimal",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Total"),
                    field: "amountWithCurrency",
                    // type: "decimal",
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
        //---- update Params Table
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },

        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.Get_Transfers(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.Get_Transfers(1);
            }
        },

        //---- Event Select Rows
        selectionChanged({ selectedRows }) {
            this.selectedIds = [];
            selectedRows.forEach((row, index) => {
                this.selectedIds.push(row.id);
            });
        },

        //---- Event sort change

        onSortChange(params) {
            let field = "";
            if (params[0].field == "from_warehouse") {
                field = "from_warehouse_id";
            } else if (params[0].field == "to_warehouse") {
                field = "to_warehouse_id";
            } else {
                field = params[0].field;
            }
            this.updateParams({
                sort: {
                    type: params[0].type,
                    field: field,
                },
            });
            this.Get_Transfers(this.serverParams.page);
        },

        //---- Event on Search
        onSearch(value) {
            this.search = value.searchTerm;
            this.Get_Transfers(this.serverParams.page);
        },

        setToStrings() {
            // Simply replaces null values with strings=''
            if (this.Filter_From === null) {
                this.Filter_From = "";
            } else if (this.Filter_To === null) {
                this.Filter_To = "";
            } else if (this.Filter_status === null) {
                this.Filter_status = "";
            }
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

        //------ Reset Filter
        Reset_Filter() {
            this.search = "";
            this.Filter_date = "";
            this.Filter_status = "";
            this.Filter_Ref = "";
            this.Filter_From = "";
            this.Filter_To = "";
            this.Get_Transfers(this.serverParams.page);
        },
        //------------------------------ Print -------------------------\\
        print_pos() {
            var divContents = document.getElementById("invoice-POS").innerHTML;
            var a = window.open("", "", "height=500, width=500");

            if (this.bill_type == 0) {
                a.document.write(
                    '<link rel="stylesheet" href="/css/pos_print.css"><html>'
                );
            } else if (this.bill_type == 1) {
                a.document.write(
                    '<link rel="stylesheet" href="/css/pos_custom_bill.css"><html>'
                );
            } else {
                a.document.write(
                    '<link rel="stylesheet" href="/css/pos_custom_bill_2.css"><html>'
                );
            }

            a.document.write("<body >");
            a.document.write(divContents);
            a.document.write("</body></html>");
            a.document.close();

            setTimeout(() => {
                a.print();
            }, 1000);
        },

        //-------------------------------- Invoice POS ------------------------------\\
        Invoice_POS(id) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get(`transfers/${id}/edit`)
                .then((response) => {
                    console.log(response.data);
                    this.billTransfer = response.data.transfer;
                    this.billDetails = response.data.details;
                    this.setting = response.data.settings;
                    // this.bill_type = response.data?.systemBill?.bill_type || 1;
                    this.bill_type = 3;
                    console.log("detal", this.billDetails);
                    console.log("trans", this.billTransfer);
                    console.log("biil type", this.bill_type);
                    
                    this.headerImageURL = null;
                    this.footerImageURL = null;

                    setTimeout(() => {
                        // Complete the animation of the  progress bar.
                        NProgress.done();
                        this.$bvModal.show("Show_invoice");
                    }, 500);

                    setTimeout(() => this.print_pos(), 1000);
                })
                .catch(() => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                });
        },
        //--------------------------------Get All Transfers ----------------------\\
        Get_Transfers(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.setToStrings();
            axios
                .get(
                    "transfers?page=" +
                        page +
                        "&Ref=" +
                        this.Filter_Ref +
                        "&statut=" +
                        this.Filter_status +
                        "&from_warehouse_id=" +
                        this.Filter_From +
                        "&to_warehouse_id=" +
                        this.Filter_To +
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
                    this.transfers = response.data.transfers;
                    this.warehouses = response.data.warehouses;
                    this.totalRows = response.data.totalRows;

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

        //----------------------------------- Get Details Transfer ------------------------------\\
        showDetails(id) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get("transfers/" + id)
                .then((response) => {
                    this.transfer = response.data.transfer;
                    this.details = response.data.details;
                    this.unique_product_identifiers = Object.entries(
                        response.data.unique_product_identifiers
                    ).map(([key, value]) => ({ key, value }));
                    Fire.$emit("Get_Details_Transfer");
                })
                .catch((response) => {
                    Fire.$emit("Get_Details_Transfer");
                });
        },

        //-------------------------------------- Transfer PDF ------------------------------\\
        Transfer_PDF() {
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
                    label: this.$t("FromWarehouse"),
                    field: "from_warehouse",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("ToWarehouse"),
                    field: "to_warehouse",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Items"),
                    field: "items",
                    type: "decimal",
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
                    this.$t("ListTransfers"),
                    pdf.internal.pageSize.width - 14,
                    10,
                    { align: "right" }
                ); // Align text to the right and position above the table
            } else {
                // For English (LTR)
                pdf.setFont("Calibri Regular", "normal");
                pdf.setFontSize(14); // Set desired font size for English
                pdf.text(this.$t("ListTransfers"), 5, 10, { align: "left" }); // Align text to the left and position above the table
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
                body: self.transfers.map((row) =>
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
            pdf.save("Transfers.pdf");
        },

        //---------------------------------- Delete Transfer ----------------------\\
        Remove_Transfer(id) {
            this.$swal({
                title: this.$t("Delete.Title"),
                text: this.$t("Delete.Text"),
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                cancelButtonText: this.$t("Delete.cancelButtonText"),
                confirmButtonText: this.$t("Delete.confirmButtonText"),
            }).then((result) => {
                if (result.value) {
                    // Start the progress bar.
                    NProgress.start();
                    NProgress.set(0.1);
                    axios
                        .delete("transfers/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.TitleTransfer"),
                                "success"
                            );

                            Fire.$emit("Delete_Transfer");
                        })
                        .catch(() => {
                            // Complete the animation of theprogress bar.
                            setTimeout(() => NProgress.done(), 500);
                            this.$swal(
                                this.$t("Delete.Failed"),
                                this.$t("Delete.Therewassomethingwronge"),
                                "warning"
                            );
                        });
                }
            });
        },

        //---- Delete transfers by selection

        delete_by_selected() {
            this.$swal({
                title: this.$t("Delete.Title"),
                text: this.$t("Delete.Text"),
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                cancelButtonText: this.$t("Delete.cancelButtonText"),
                confirmButtonText: this.$t("Delete.confirmButtonText"),
            }).then((result) => {
                if (result.value) {
                    // Start the progress bar.
                    NProgress.start();
                    NProgress.set(0.1);
                    axios
                        .post("transfers/delete/by_selection", {
                            selectedIds: this.selectedIds,
                        })
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.TitleTransfer"),
                                "success"
                            );

                            Fire.$emit("Delete_Transfer");
                        })
                        .catch(() => {
                            // Complete the animation of theprogress bar.
                            setTimeout(() => NProgress.done(), 500);
                            this.$swal(
                                this.$t("Delete.Failed"),
                                this.$t("Delete.Therewassomethingwronge"),
                                "warning"
                            );
                        });
                }
            });
        },
    },

    //-----------------------------Autoload function-------------------
    created: function () {
        this.Get_Transfers(1);

        Fire.$on("Get_Details_Transfer", () => {
            this.$bvModal.show("showDetails");
            // Complete the animation of theprogress bar.
            setTimeout(() => NProgress.done(), 500);
        });

        Fire.$on("Delete_Transfer", () => {
            setTimeout(() => {
                this.Get_Transfers(this.serverParams.page);
                // Complete the animation of theprogress bar.
                setTimeout(() => NProgress.done(), 500);
            }, 500);
        });
    },
};
</script>
