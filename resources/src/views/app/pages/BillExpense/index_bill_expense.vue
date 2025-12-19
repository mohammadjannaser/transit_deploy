<template>
    <div class="main-content">

        <div class="d-flex justify-content-between">
                <brea dcumb :page="$t('All_Bill_Expense')" :folder="$t('CashFlow')" />

<div class="mr-5">
                <a href="https://youtu.be/81KSwZ-fpyU" target="_blank" v-text="$t('Tutorial')"></a>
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
                :rows="billExpensess"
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
                :styleClass="
                    showDropdown
                        ? 'tableOne table-hover vgt-table full-height'
                        : 'tableOne table-hover vgt-table non-height'
                "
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
                        @click="Bill_Expense_PDF()"
                        size="sm"
                        variant="outline-success ripple m-1"
                    >
                        <i class="i-File-Copy"></i> PDF
                    </b-button>
                    <vue-excel-xlsx
                        class="btn btn-sm btn-outline-danger ripple m-1"
                        :data="billExpensess"
                        :columns="columns"
                        :file-name="'billExpensess'"
                        :file-type="'xlsx'"
                        :sheet-name="'billExpensess'"
                    >
                        <i class="i-File-Excel"></i> EXCEL
                    </vue-excel-xlsx>
                    <router-link
                        class="btn-sm btn btn-primary ripple btn-icon m-1"
                        v-if="
                            currentUserPermissions &&
                            currentUserPermissions.includes('Sales_add')
                        "
                        to="/app/Expense/bill_expense_store"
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
                                        title="Show"
                                        :to="
                                            '/app/Expense/bill_expense_detail/' +
                                            props.row.id
                                        "
                                    >
                                        <i
                                            class="nav-icon i-Eye font-weight-bold mr-2"
                                        ></i>
                                        {{ $t("Expense_Detail") }}
                                    </b-dropdown-item>
                                </b-navbar-nav>

                                <b-dropdown-item
                                    title="Edit"
                                    v-if="
                                        currentUserPermissions.includes(
                                            'Sales_edit'
                                        )
                                    "
                                    :to="
                                        '/app/Expense/bill_expense_edit/' +
                                        props.row.id
                                    "
                                >
                                    <i
                                        class="nav-icon i-Pen-2 font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Expense_Edit") }}
                                </b-dropdown-item>
                                <b-dropdown-item
                                    title="PDF"
                                    @click="
                                        Invoice_PDF(props.row.id)
                                    "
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
                                            'Sales_delete'
                                        )
                                    "
                                    @click="
                                        Remove_Expense(
                                            props.row.id,
                                        )
                                    "
                                >
                                    <i
                                        class="nav-icon i-Close-Window font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Expense_Delete") }}
                                </b-dropdown-item>
                            </b-dropdown>
                        </div>
                    </span>
                    <div v-else-if="props.column.field == 'status'">
                        <span
                            v-if="props.row.status == 'received'"
                            class="badge badge-outline-success"
                            >{{ $t("complete") }}</span
                        >
                        <span
                            v-else-if="props.row.status == 'pending'"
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
                    <div v-else-if="props.column.field == 'shipping_status'">
                        <span
                            v-if="props.row.shipping_status == 'ordered'"
                            class="badge badge-outline-warning"
                            >{{ $t("Ordered") }}</span
                        >

                        <span
                            v-else-if="props.row.shipping_status == 'packed'"
                            class="badge badge-outline-info"
                            >{{ $t("Packed") }}</span
                        >

                        <span
                            v-else-if="props.row.shipping_status == 'shipped'"
                            class="badge badge-outline-secondary"
                            >{{ $t("Shipped") }}</span
                        >

                        <span
                            v-else-if="props.row.shipping_status == 'delivered'"
                            class="badge badge-outline-success"
                            >{{ $t("Delivered") }}</span
                        >

                        <span
                            v-else-if="props.row.shipping_status == 'cancelled'"
                            class="badge badge-outline-danger"
                            >{{ $t("Cancelled") }}</span
                        >
                    </div>
                    <div v-else-if="props.column.field == 'Ref'">
                        <router-link
                            :to="'/app/Expense/bill_expense_detail/' + props.row.id"
                        >
                            <span class="ul-btn__text ml-1">{{
                                props.row.Ref
                            }}</span>
                        </router-link>
                        <br />
                        <small v-if="props.row.sale_has_return == 'yes'"
                            ><i class="text-15 text-danger i-Back"></i
                        ></small>
                    </div>
                    <div v-else-if="props.column.field == 'expense_supplier_name' && currentUserPermissions.includes('customer_profile')">
                        <router-link :to="'/app/People/Stakeholder/Profile/' + props.row.expense_supplier_id">
                            <span class="ul-btn__text ml-1">{{
                                props.row.expense_supplier_name
                            }}</span>
                        </router-link>
                        
                    </div>
                </template>
            </vue-good-table>
        </div>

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
                    <!-- date  -->
                    <b-col md="12">
                         <b-form-group :label="$t('date')">
                            <b-form-input v-if="dateFormat === CONSTANTS.GREGORIAN"
                                v-model="Filter_date"
                                type="date" >
                            </b-form-input>
                            <!-- Hijri-Shamsi Date Picker -->
                            <shamsi-date-picker  v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                mode="single"
                                :column="1"
                                v-model="Filter_date"
                                :styles="styles"
                                locale="fa"
                                :locale-config="localeConfigs"
                            />
                        </b-form-group>
                    </b-col>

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

                    <!-- Supplier  -->
                    <b-col md="12">
                        <b-form-group :label="$t('Stakeholder_provider')">
                            <v-select
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Stakeholder_provider')"
                                v-model="Filter_Supplier"
                                :options="
                                    suppliers.map((suppliers) => ({
                                        label: suppliers.name,
                                        value: suppliers.id,
                                    }))
                                "
                            />
                        </b-form-group>
                    </b-col>
                  
                    <!-- Expense Category  -->
                    <b-col md="12">
                        <b-form-group :label="$t('Expense_Category')">
                            <v-select
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Expense_Category')"
                                v-model="Filter_Category"
                                :options="
                                    expenseCategories.map((category) => ({
                                        label: category.name,
                                        value: category.id,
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
                            <v-select
                                v-model="Filter_status"
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Status')"
                                :options="[
                                    { label: 'completed', value: 'completed' },
                                    { label: 'Pending', value: 'pending' },
                                    { label: 'Ordered', value: 'ordered' },
                                ]"
                            ></v-select>
                        </b-form-group>
                    </b-col>



                    <b-col md="6" sm="12">
                        <b-button
                            @click="FetchData(serverParams.page)"
                            variant="primary btn-block ripple m-1"
                            size="sm"
                        >
                            <i class="i-Filter-2"></i>
                            {{ $t("Filter") }}
                        </b-button>
                    </b-col>
                    <b-col md="6" sm="12">
                        <b-button
                            @click="Reset_Filter()"
                            variant="danger ripple btn-block m-1"
                            size="sm"
                        >
                            <i class="i-Power-2"></i>
                            {{ $t("Reset") }}
                        </b-button>
                    </b-col>
                </b-row>
            </div>
        </b-sidebar>

        <!-- Modal Show Payments-->
        <b-modal
            hide-footer
            size="lg"
            id="Show_payment"
            :title="$t('ShowPayment')"
        >
            <b-row>
                <b-col lg="12" md="12" sm="12" class="mt-3">
                    <div class="table-responsive">
                        <table
                            class="table table-hover table-bordered table-md"
                        >
                            <thead>
                                <tr>
                                    <th scope="col">{{ $t("date") }}</th>
                                    <th scope="col">{{ $t("Reference") }}</th>
                                    <th scope="col">{{ $t("Amount") }}</th>
                                    <th scope="col">{{ $t("PayeBy") }}</th>
                                    <th scope="col">{{ $t("Action") }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="payments.length <= 0">
                                    <td colspan="5">
                                        {{ $t("NodataAvailable") }}
                                    </td>
                                </tr>
                                <tr v-for="payment in payments">
                                    <td>{{ payment.date }}</td>
                                    <td>{{ payment.Ref }}</td>
                                    <td>
                                        {{ payment.montant_with_currency }}
                                    </td>
                                    <td>{{ payment.money_account_name }}</td>
                                    <td>
                                        <div
                                            role="group"
                                            aria-label="Basic example"
                                            class="btn-group"
                                        >
                                            <span
                                                title="Print"
                                                class="btn btn-icon btn-info btn-sm"
                                                @click="
                                                    Payment_Sale_PDF(
                                                        payment,
                                                        payment.id
                                                    )
                                                "
                                            >
                                                <i class="i-Billing"></i>
                                            </span>
                                            <span
                                                v-if="
                                                    currentUserPermissions.includes(
                                                        'payment_sales_edit'
                                                    )
                                                "
                                                title="Edit"
                                                class="btn btn-icon btn-success btn-sm"
                                                @click="Edit_Payment(payment)"
                                            >
                                                <i class="i-Pen-2"></i>
                                            </span>
                                            <span
                                                v-if="
                                                    currentUserPermissions.includes(
                                                        'payment_sales_delete'
                                                    )
                                                "
                                                title="Delete"
                                                class="btn btn-icon btn-danger btn-sm"
                                                @click="
                                                    Remove_Payment(payment.id)
                                                "
                                            >
                                                <i class="i-Close"></i>
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </b-col>
            </b-row>
        </b-modal>

        <!-- Modal Add Payment-->
        <validation-observer ref="Add_payment">
            <b-modal
                hide-footer
                size="lg"
                id="Add_Payment"
                :title="EditPaiementMode ? $t('EditPayment') : $t('AddPayment')"
            >
                <b-form @submit.prevent="Submit_Payment">
                    <b-row>
                        <!-- date -->
                        <b-col lg="6" md="6" sm="12">
                            <validation-provider
                                name="date"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('date')">
                                    <b-form-input
                                        label="date"
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="date-feedback"
                                        v-model="payment.date"
                                        type="date"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="date-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <!-- Payment choice -->
                        <b-col md="6">
                            <validation-provider
                                name="Payment choice"
                                :rules="{
                                    required: !EditPaiementMode ? true : false,
                                }"
                            >
                                <b-form-group
                                    slot-scope="{ valid, errors }"
                                    :label="
                                        $t('moneyAccount') +
                                        ' ( ' +
                                        (moneyAccount?.amount ?? 0) +
                                        ' )'
                                    "
                                >
                                    <v-select
                                        :class="{
                                            'is-invalid': !!errors.length,
                                        }"
                                        :disabled="
                                            EditPaiementMode ? true : false
                                        "
                                        :state="
                                            errors[0]
                                                ? false
                                                : valid
                                                ? true
                                                : null
                                        "
                                        @input="SelectPayment"
                                        v-model="payment.account_id"
                                        :options="
                                            moneyAccounts.map((account) => ({
                                                label: account.name,
                                                value: account.id,
                                            }))
                                        "
                                        :reduce="(label) => label.value"
                                        :placeholder="$t('PleaseSelect')"
                                    >
                                    </v-select>

                                    <b-form-invalid-feedback>{{
                                        errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <!-- Paying Amount  -->
                        <b-col lg="6" md="6" sm="12">
                            <validation-provider
                                name="Amount"
                                :rules="{
                                    required: true,
                                    regex: /^\d*\.?\d*$/,
                                }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('Amount')">
                                    <b-input-group
                                        :append="
                                            currency || payment.currencyCode
                                        "
                                    >
                                        <b-form-input
                                            @keyup="
                                                Verified_paidAmount(
                                                    payment.montant
                                                )
                                            "
                                            label="Amount"
                                            :placeholder="$t('Amount')"
                                            v-model.number="payment.montant"
                                            :state="
                                                getValidationState(
                                                    validationContext
                                                )
                                            "
                                            aria-describedby="Amount-feedback"
                                        ></b-form-input>
                                    </b-input-group>

                                    <b-form-invalid-feedback
                                        id="Amount-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <!-- Remaining Amount  -->
                        <!-- <b-col
                            lg="3"
                            md="3"
                            sm="12"
                            v-if="due > payment.montant"
                        >
                            <label>{{ $t("Remaining_Due") }}</label>
                            <p class="change_amount">
                                {{
                                    parseFloat(due - payment.montant).toFixed(2)
                                }}
                                {{ currency || payment.currencyCode }}
                            </p>
                        </b-col> -->
                        <!-- Due  -->
                        <!-- <b-col lg="3" md="3" sm="12">
                            <label>{{ $t("Due") }} :</label>
                            <p class="change_amount">
                                {{ parseFloat(due).toFixed(2) }}
                                {{ currency || payment.currencyCode }}
                            </p>
                        </b-col> -->

                        <!-- Note -->
                        <b-col lg="12" md="12" sm="12" class="mt-3">
                            <b-form-group :label="$t('Note')">
                                <b-form-textarea
                                    id="textarea"
                                    v-model="payment.notes"
                                    rows="3"
                                    max-rows="6"
                                ></b-form-textarea>
                            </b-form-group>
                        </b-col>
                        <b-col md="12" class="mt-3">
                            <b-button
                                variant="primary"
                                type="submit"
                                :disabled="paymentProcessing"
                                >{{ $t("submit") }}</b-button
                            >
                            <div
                                v-once
                                class="typo__p"
                                v-if="paymentProcessing"
                            >
                                <div
                                    class="spinner sm spinner-primary mt-3"
                                ></div>
                            </div>
                        </b-col>
                    </b-row>
                </b-form>
            </b-modal>
        </validation-observer>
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
import { generatePDF } from "../../../../utils/pdfGenerator.js";
import * as CONSTANTS from './../../../../store/constants.js';

export default {
    components: {
        vueEasyPrint,
        barcode: VueBarcode,
    },
    metaInfo: {
        title: "billExpensess",
    },
    data() {
        return {
            stripe_key: "",
            stripe: {},
            cardElement: {},
            pos_settings: {},
            custom_bill_settings: {},
            paymentProcessing: false,
            Submit_Processing_shipment: false,
            bill_type: 0,
            headerImageURL: null,
            footerImageURL: null,
            isLoading: true,
            hijri_date: "",
            miladi_date: "",
            jalaali: require("jalaali-js"),
            serverParams: {
                sort: {
                    field: "id",
                    type: "desc",
                },
                page: 1,
                perPage: 10,
            },
            selectedIds: [],
            search: "",
            totalRows: "",
            barcodeFormat: "CODE128",
            showDropdown: false,
            EditPaiementMode: false,
            Filter_Supplier: "",
            Filter_Category: "",
            Filter_Ref: "",
            Filter_date: "",
            Filter_status: "",
            Filter_Payment: "",
            currentDue: 0,
            fromCurrencyAmmount: 0,
            toCurrencyAmmount: 0,
            totalPreviousDue: 0,
            totalClientDue: 0,
            Filter_warehouse: "",
            Filter_ExpensePeople: "",
            suppliers: [],
            bill_warehouse_type: 0,
            warehouses: [],
            expensePeoples: [],
            expenseCategories: [],
            shipment: {},
            moneyAccounts: [],
            moneyAccount: {},

            currency: "",
            firstMoneyAccountCurrencyRate: "",
            moneyAccountIndex: "",

            account: {
                id: "",
                name: "",
                amount: "",
                code: "",
                rate: "",
            },
            exchangeMoneyAccounts: [],
            exchangeMoneyAccount: {},
            billExpensess: [],
            currentLang: "",
            saleAmountsTotal: "",
            expense_due: "",
            due: 0,

            payments: [],
            payment: {},
            billable_expense_id: "",
            limit: "10",
            expense: {},
            email: {
                to: "",
                subject: "",
                message: "",
                client_name: "",
                Sale_Ref: "",
            },
            emailPayment: {
                id: "",
                to: "",
                subject: "",
                message: "",
                client_name: "",
                Ref: "",
            },
            payment_currency: "",
        };
    },
    mounted() {
        this.$root.$on("bv::dropdown::show", (bvEvent) => {
            this.showDropdown = true;
        });
        this.$root.$on("bv::dropdown::hide", (bvEvent) => {
            this.showDropdown = false;
        });
    },
    computed: {
        ...mapGetters(["currentUserPermissions", "currentUser","dateFormat"]),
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
                    label: this.$t("Stakeholder_provider"),
                    field: "expense_supplier_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
               
                {
                    label: this.$t("Category"),
                    field: "expense_category_name",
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
                    field: "status",
                    html: true,
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Total"),
                    field: "grand_total_witch_currency",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },

                {
                    label: this.$t("CustomBillNumber"),
                    field: "custom_bill_number",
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
        },
    },
    methods: {
        async loadStripe_payment() {
            this.stripe = await loadStripe(`${this.stripe_key}`);
            const elements = this.stripe.elements();

            this.cardElement = elements.create("card", {
                classes: {
                    base: "bg-gray-100 rounded border border-gray-300 focus:border-indigo-500 text-base outline-none text-gray-700 p-3 leading-8 transition-colors duration-200 ease-in-out",
                },
            });

            this.cardElement.mount("#card-element");
        },
        SelectPayment(index) {
            this.moneyAccount =
                this.moneyAccounts[
                    this.moneyAccounts.findIndex((i) => i.id === index)
                ];

            this.currency = this.moneyAccount.code;
            this.firstMoneyAccountCurrencyRate = this.moneyAccount.rate;

            this.payment.montant =
                (this.payment.origin_payment * this.moneyAccount.rate) /
                this.expense.currency_rate;
            // this.payment.origin_payment = (this.payment.origin_payment * this.moneyAccount.rate) / this.expense.currency_rate
            this.due =
                (this.payment.origin_payment * this.moneyAccount.rate) /
                this.expense.currency_rate;
            console.log(this.moneyAccount);
            console.log("expense curreny", this.expense.currency_rate);
            console.log("due", this.due);

            console.log("mont", this.payment.montant);
            console.log(
                "currency select id",
                this.firstMoneyAccountCurrencyRate
            );
        },
        SelectPaymentExchange(index) {
            this.exchangeMoneyAccount =
                this.exchangeMoneyAccounts[
                    this.exchangeMoneyAccounts.findIndex((i) => i.id === index)
                ];

            console.log("exch", this.exchangeMoneyAccounts);
            console.log("selec", this.firstMoneyAccountCurrencyRate);

            this.fromCurrencyAmmount =
                (this.exchangeMoneyAccount.rate *
                    (this.payment.montant - this.due)) /
                this.firstMoneyAccountCurrencyRate;
        },
        //---- update Params Table
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },
        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.FetchData(currentPage);
            }
        },
        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.FetchData(1);
            }
        },
        //---- Event Select Rows
        selectionChanged({ selectedRows }) {
            this.selectedIds = [];
            selectedRows.forEach((row, index) => {
                this.selectedIds.push(row.id);
            });
        },
        //---- Event Sort change
        onSortChange(params) {
            let field = "";
            if (params[0].field == "client_name") {
                field = "client_id";
            } else if (params[0].field == "warehouse_name") {
                field = "warehouse_id";
            } else if (params[0].field == "created_by") {
                field = "user_id";
            } else {
                field = params[0].field;
            }
            this.updateParams({
                sort: {
                    type: params[0].type,
                    field: field,
                },
            });
            this.FetchData(this.serverParams.page);
        },

        onSearch(value) {
            this.search = value.searchTerm;
            this.FetchData(this.serverParams.page);
        },
        //---------- keyup paid Amount
        Verified_paidAmount() {
            this.exchangeMoneyAccount = this.moneyAccount;
            this.payment.exchangeMoneyAccount_id =
                this.exchangeMoneyAccount["id"];
            this.fromCurrencyAmmount =
                (this.exchangeMoneyAccount.rate *
                    (this.payment.montant - this.due)) /
                this.firstMoneyAccountCurrencyRate;

            if (isNaN(this.payment.montant)) {
                this.payment.montant = 0;
            }
            if (this.due == this.payment.montant) {
                this.fromCurrencyAmmount = 0;
                this.payment.exchangeMoneyAccount_id = "";
            }
        },
        Invoice_PDF(id) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get("generate_pdf/" + id, {
                    responseType: "blob", // important
                    headers: {
                        "Content-Type": "application/json",
                    },
                })
                .then((response) => {
                    const url = window.URL.createObjectURL(
                        new Blob([response.data])
                    );
                    const link = document.createElement("a");
                    link.href = url;
                    link.setAttribute("download", "Expense.pdf");
                    document.body.appendChild(link);
                    link.click();
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                })
                .catch(() => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                });
        },
        //------ Validate Form Submit_Payment
        Submit_Payment() {
            this.$refs.Add_payment.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else if (!this.EditPaiementMode) {
                    this.Create_Payment();
                } else {
                    this.Update_Payment();
                }
            });
        },

        //---Validate State Fields
        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },
        //------ Toast
        makeToast(variant, msg, title) {
            this.$root.$bvToast.toast(msg, {
                title: title,
                variant: variant,
                solid: true,
            });
        },
        //------ Reset Filter
        Reset_Filter() {
            this.search = "";
            this.Filter_Supplier = "";
            this.Filter_status = "";
            this.Filter_Payment = "";
            this.Filter_ExpensePeople = "";
            this.Filter_Ref = "";
            this.Filter_date = "";
            this.Filter_warehouse = "";
            this.FetchData(this.serverParams.page);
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
        //----------------------------------- billExpensess PDF ------------------------------\\

        Bill_Expense_PDF() {


            generatePDF({
                columns: this.columns,
                rows: this.billExpensess,    
                vm : this,
                title : this.$t("All_Bill_Expense"),
          
            });

           
        },
        //------------------------ Payments expense PDF ------------------------------\\
        Payment_Sale_PDF(payment, id) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);

            axios
                .get("payment_sale_pdf/" + id, {
                    responseType: "blob", // important
                    headers: {
                        "Content-Type": "application/json",
                    },
                })
                .then((response) => {
                    const url = window.URL.createObjectURL(
                        new Blob([response.data])
                    );
                    const link = document.createElement("a");
                    link.href = url;
                    link.setAttribute(
                        "download",
                        "Payment-" + payment.Ref + ".pdf"
                    );
                    document.body.appendChild(link);
                    link.click();
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                })
                .catch(() => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                });
        },
        //---------------------------------------- Set To Strings-------------------------\\
        setToStrings() {
            // Simply replaces null values with strings=''
            if (this.Filter_Supplier === null) {
                this.Filter_Supplier = "";
            } else if (this.Filter_warehouse === null) {
                this.Filter_warehouse = "";
            } else if (this.Filter_status === null) {
                this.Filter_status = "";
            } else if (this.Filter_Payment === null) {
                this.Filter_Payment = "";
            } else if (this.Filter_ExpensePeople === null) {
                this.Filter_ExpensePeople = "";
            }
        },
        //----------------------------------------- Get all billExpensess ------------------------------\\
        FetchData(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.setToStrings();
            axios
                .get(
                    "billableExpenses?page=" +
                        page +
                        "&Ref=" +
                        this.Filter_Ref +
                        "&date=" +
                        this.Filter_date +
                        "&supplier_id=" +
                        this.Filter_Supplier +
                    
                        "&expense_category_id=" +
                        this.Filter_Category +
                        "&status=" +
                        this.Filter_status +
                        "&warehouse_id=" +
                        this.Filter_warehouse +
                        "&payment_statut=" +
                        this.Filter_Payment +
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
                    this.moneyAccounts = response.data.moneyAccounts;
                    this.exchangeMoneyAccounts = response.data.moneyAccounts;
                    this.billExpensess = response.data.data;
                    this.suppliers = response.data.suppliers;
                    this.expensePeoples = response.data.expensePeoples;
                    this.expenseCategories = response.data.expenseCategories;

                    this.warehouses = response.data.warehouses;
                    this.totalRows = response.data.totalRows;

                    // this.moneyAccount = this.moneyAccounts[0];
                    // this.payment.account_id = this.moneyAccount["id"];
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

        Number_Order_Payment() {
            axios
                .get("payment_sale_get_number")
                .then(({ data }) => (this.payment.Ref = data));
        },
        //----------------------------------- New Payment expense ------------------------------\\
        New_Payment(expense) {
            console.log(expense);
            if (expense.payment_status == "paid") {
                this.$swal({
                    icon: "error",
                    title: "Oops...",
                    text: this.$t("PaymentComplete"),
                });
            } else {
                // Start the progress bar.
                NProgress.start();
                NProgress.set(0.1);
                this.reset_form_payment();
                this.EditPaiementMode = false;
                this.expense = expense;
                console.log("expense", this.expense);
                this.payment.date = new Date().toISOString().slice(0, 10);
                this.Number_Order_Payment();
                this.payment.montant = expense.due;
                this.payment.currencyCode = expense.currency;
                this.payment.currency_id = expense.currency_id;
                // added
                this.moneyAccount = this.moneyAccounts.find(
                    (account) => account.currency_id === expense.currency_id
                );
                this.exchangeMoneyAccount = this.exchangeMoneyAccounts.find(
                    (account) => account.currency_id === expense.currency_id
                );
                this.payment.exchangeMoneyAccount_id =
                    this.exchangeMoneyAccount["id"];
                this.payment.account_id = this.moneyAccount["id"];
                this.currency = this.moneyAccount["code"];
                this.firstMoneyAccountCurrencyRate = this.moneyAccount["rate"];
                //  ------------------------
                this.payment.Reglement = "Cash";
                this.payment.origin_payment = expense.due;
                this.due = parseFloat(expense.due);

                console.log("after", expense);

                setTimeout(() => {
                    // Complete the animation of the  progress bar.
                    NProgress.done();
                    this.$bvModal.show("Add_Payment");
                }, 500);
            }
        },
        //------------------------------------Edit Payment ------------------------------\\
        Edit_Payment(payment) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.reset_form_payment();
            this.EditPaiementMode = true;
            this.payment.id = payment.id;
            this.payment.Ref = payment.Ref;
            this.payment.Reglement = payment.Reglement;
            this.payment.date = payment.date;
            this.payment.montant = payment.montant;
            this.payment.account_id = payment.money_account.id;
            this.moneyAccount = payment.money_account;
            // this.due = this.payment.only_montant;
            this.firstMoneyAccountCurrencyRate = payment.money_account.rate;

            this.payment.notes = payment.notes;

            setTimeout(() => {
                NProgress.done();
                this.$bvModal.show("Add_Payment");
            }, 1000);
            if (payment.Reglement == "credit card") {
                setTimeout(() => {
                    this.loadStripe_payment();
                }, 500);
            }
        },
        //-------------------------------Show All Payment with expense ---------------------\\
        Show_Payments(id, expense) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.reset_form_payment();
            this.billable_expense_id = id;
            this.expense = expense;
            this.Get_Payments(id);
        },
        //----------------------------------Process Payment (Mode Create) ------------------------------\\
        async processPayment_Create() {
            const { token, error } = await this.stripe.createToken(
                this.cardElement
            );
            if (error) {
                this.paymentProcessing = false;
                NProgress.done();
                this.makeToast(
                    "danger",
                    this.$t("InvalidData"),
                    this.$t("Failed")
                );
            } else {
                axios
                    .post("paymentBillableExpenses", {
                        billable_expense_id: this.expense.id,
                        date: this.payment.date,
                        montant: parseFloat(this.payment.montant).toFixed(2),
                        Reglement: this.payment.Reglement,
                        notes: this.payment.notes,
                        token: token.id,
                    })
                    .then((response) => {
                        this.paymentProcessing = false;
                        Fire.$emit("Create_Facture_sale");
                        this.makeToast(
                            "success",
                            this.$t("Create.TitlePayment"),
                            this.$t("Success")
                        );
                    })
                    .catch((error) => {
                        this.paymentProcessing = false;
                        // Complete the animation of the  progress bar.
                        NProgress.done();
                        this.makeToast(
                            "danger",
                            this.$t("InvalidData"),
                            this.$t("Failed")
                        );
                    });
            }
        },
        //----------------------------------Process Payment (Mode Edit) ------------------------------\\
        async processPayment_Update() {
            const { token, error } = await this.stripe.createToken(
                this.cardElement
            );
            if (error) {
                this.paymentProcessing = false;
                NProgress.done();
                this.makeToast(
                    "danger",
                    this.$t("InvalidData"),
                    this.$t("Failed")
                );
            } else {
                axios
                    .put("payment_sale/" + this.payment.id, {
                        billable_expense_id: this.expense.id,
                        date: this.payment.date,
                        montant: parseFloat(this.payment.montant).toFixed(2),
                        Reglement: this.payment.Reglement,
                        notes: this.payment.notes,
                        token: token.id,
                    })
                    .then((response) => {
                        this.paymentProcessing = false;
                        Fire.$emit("Update_Facture_sale");
                        this.makeToast(
                            "success",
                            this.$t("Update.TitlePayment"),
                            this.$t("Success")
                        );
                    })
                    .catch((error) => {
                        this.paymentProcessing = false;
                        // Complete the animation of the  progress bar.
                        NProgress.done();
                        this.makeToast(
                            "danger",
                            this.$t("InvalidData"),
                            this.$t("Failed")
                        );
                    });
            }
        },
        //----------------------------------Create Payment expense ------------------------------\\
        Create_Payment() {
            this.paymentProcessing = true;
            NProgress.start();
            NProgress.set(0.1);
            if (this.payment.Reglement == "credit card") {
                if (this.stripe_key != "") {
                    this.processPayment_Create();
                } else {
                    this.makeToast(
                        "danger",
                        this.$t("credit_card_account_not_available"),
                        this.$t("Failed")
                    );
                    NProgress.done();
                    this.paymentProcessing = false;
                }
            } else {
                axios
                    .post("paymentBillableExpenses", {
                        billable_expense_id: this.expense.id,
                        date: this.payment.date,
                        montant: parseFloat(this.payment.montant).toFixed(2),
                        account: this.moneyAccount,
                        money_account_id: this.moneyAccount.id,
                        Reglement: this.payment.Reglement,
                        origin_payment: this.payment.origin_payment,
                        notes: this.payment.notes,
                    })
                    .then((response) => {
                        this.paymentProcessing = false;
                        Fire.$emit("Create_Facture_sale");
                        this.makeToast(
                            "success",
                            this.$t("Create.TitlePayment"),
                            this.$t("Success")
                        );
                    })
                    .catch((error) => {
                        this.paymentProcessing = false;
                        NProgress.done();
                    });
            }
        },
        //---------------------------------------- Update Payment ------------------------------\\
        Update_Payment() {
            this.paymentProcessing = true;
            NProgress.start();
            NProgress.set(0.1);
            if (this.payment.Reglement == "credit card") {
                if (this.stripe_key != "") {
                    this.processPayment_Update();
                } else {
                    this.makeToast(
                        "danger",
                        this.$t("credit_card_account_not_available"),
                        this.$t("Failed")
                    );
                    NProgress.done();
                    this.paymentProcessing = false;
                }
            } else {
                axios
                    .put("paymentBillableExpenses/" + this.payment.id, {
                        billable_expense_id: this.expense.id,
                        date: this.payment.date,
                        money_account_id: this.moneyAccount.id,
                        montant: parseFloat(this.payment.montant).toFixed(2),
                        Reglement: this.payment.Reglement,
                        account: this.moneyAccount,
                        notes: this.payment.notes,
                    })
                    .then((response) => {
                        this.paymentProcessing = false;
                        Fire.$emit("Update_Facture_sale");
                        this.makeToast(
                            "success",
                            this.$t("Update.TitlePayment"),
                            this.$t("Success")
                        );
                    })
                    .catch((error) => {
                        this.paymentProcessing = false;
                        NProgress.done();
                    });
            }
        },
        //----------------------------------------- Remove Payment ------------------------------\\
        Remove_Payment(id) {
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
                        .delete("paymentBillableExpenses/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.PaymentDeleted"),
                                "success"
                            );
                            Fire.$emit("Delete_Facture_sale");
                        })
                        .catch(() => {
                            // Complete the animation of the  progress bar.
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
        //----------------------------------------- Get Payments  -------------------------------\\
        Get_Payments(id) {
            axios
                .get("showBillableExpensePayments/" + id)
                .then((response) => {
                    this.payments = response.data.data;
                    // this.expense_due = response.data.data.only_due;
                    this.payment_currency = response.data.data.currency_id;
                    setTimeout(() => {
                        // Complete the animation of the  progress bar.
                        NProgress.done();
                        this.$bvModal.show("Show_payment");
                    }, 500);
                })
                .catch(() => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                });
        },
        //------------------------------------------ Reset Form Payment ------------------------------\\
        reset_form_payment() {
            this.due = 0;
            this.payment = {
                id: "",
                billable_expense_id: "",
                date: "",
                Ref: "",
                montant: "",
                Reglement: "",
                notes: "",
            };
        },

        //------------------------------------------ Remove expense ------------------------------\\
        Remove_Expense(id) {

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
                            .delete("billableExpenses/" + id)
                            .then(() => {
                                this.$swal(
                                    this.$t("Delete.Deleted"),
                                    this.$t("Delete.InvoiceDeleted"),
                                    "success"
                                );
                                Fire.$emit("Delete_sale");
                            })
                            .catch(() => {
                                // Complete the animation of the  progress bar.
                                setTimeout(() => NProgress.done(), 500);
                                this.$swal(
                                    this.$t("Delete.Failed"),
                                    this.$t("Delete.Therewassomethingwronge"),
                                    "warning"
                                );
                            });
                    }
                });
            }
    },
    //----------------------------- Created function-------------------\\
    created() {
        this.FetchData(1);

        const currentLang = this.$i18n.locale;
        console.log(currentLang);
        this.currentLang = currentLang;
        Fire.$on("Create_Facture_sale", () => {
            setTimeout(() => {
                this.FetchData(this.serverParams.page);
                // Complete the animation of the  progress bar.
                NProgress.done();
                this.$bvModal.hide("Add_Payment");
            }, 800);
        });
        Fire.$on("Update_Facture_sale", () => {
            setTimeout(() => {
                this.Get_Payments(this.expense.id);
                this.FetchData(this.serverParams.page);
                // Complete the animation of the  progress bar.
                NProgress.done();
                this.$bvModal.hide("Add_Payment");
            }, 800);
        });
        Fire.$on("Delete_Facture_sale", () => {
            setTimeout(() => {
                this.Get_Payments(this.expense.id);
                this.FetchData(this.serverParams.page);
                // Complete the animation of the  progress bar.
                NProgress.done();
            }, 800);
        });
        Fire.$on("Delete_sale", () => {
            setTimeout(() => {
                this.FetchData(this.serverParams.page);
                // Complete the animation of the  progress bar.
                NProgress.done();
            }, 800);
        });
    },
};
</script>

<style>
.total {
    font-weight: bold;
    font-size: 14px;
    /* text-transform: uppercase; */
    /* height: 50px; */
}

.contact img {
    width: 0.625em;
}

/* custom bill start here */
@media print {
    * {
        margin: 0%;
        padding: 0%;
    }

    body {
        max-width: 100%;
        height: auto;
        font-family: Arial;
        margin: 0;
        padding: 0;
    }

    .header {
        width: 100%;
        height: 6em !important;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #ebf8ff;
        align-items: center;
        padding: 0 5%;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
    }

    .logo {
        width: 11em;
        margin: 0;
    }

    .companies-bio h1 {
        font-weight: 900;
        font-size: 1.7rem;
        text-align: right;
    }

    .companies-bio h6 {
        font-size: 0.8rem;
        line-height: 25px;
    }

    .client-bio {
        display: flex;
        justify-content: space-between;
        width: 90%;
        /* margin-block: 30px; */
        padding: 0 5%;
    }

    .info {
        font-size: 1.25rem;
        line-height: 1.5em;
    }

    .info p {
        font-size: 0.81rem;
    }

    .info-client {
        line-height: 1.5em;
        text-align: right;
    }

    .info-client img {
        width: 0.93em;
    }

    .info-client span {
        padding-inline: 1.25em;
    }

    .info-client h1 {
        font-size: 1.25rem;
    }

    .info-client p {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        font-size: 0.81rem;
    }

    .main {
        margin-top: 7em !important;
    }

    .footer {
        width: 100%;
        height: 6.25em;
        background-color: #ebf8ff;

        /* top: 2180px; */
        /* padding: 0 5%; */

        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;

        /* padding: 10px 0; */
        margin-top: 1em;
    }

    .notice {
        width: 18.87em;
        font-size: 1.2rem;
        justify-items: center;
        width: fit-content;
    }

    .contact {
        line-height: 1.5em;
        text-align: right;
    }

    .contact span {
        font-size: 1.25rem;
        padding-inline: 1.25em;
    }

    .genral-bill-table td {
        text-align: right;
        padding: 0.2em 1.2em;
    }

    tr > :nth-child(7) {
        width: 1%;
    }


    tr > :nth-child(5) {
        /* width: 38%; */
        width: 1%;
    }

    tr > :nth-child(4) {
        width: 1%;
    }

    tr > :nth-child(3) {
        width: 4%;
    }

    tr:nth-child(odd) {
        background-color: #ebf8ff;
        margin: 1em;
    }

    tr:nth-child(even) {
        background-color: #f5f5f5;
    }

    .genral-bill-table tr th {
        font-size: 16px;
        background-color: #0085d1;
        padding: 0.3em 1em;
        color: #ffffff;
        margin-bottom: 1.5em;
    }

    .table-report-container {
        width: 90%;
        display: flex;
        justify-content: space-between;
        margin: 0 auto;
    }

    .total-calculated-container {
        width: 30%;
        display: flex;
        flex-direction: column;
        gap: 0.2em;
    }

    .left-report-container {
        align-self: flex-start;
    }

    .total-calculted-content {
        display: flex;
        justify-content: space-between;
        background-color: #ebf8ff;
        padding: 0.5em 1em;
    }

    .footer p,
    .footer .contact p span,
    .total-calculted-content p,
    .genral-bill-table tr td {
        font-size: 12px;
    }

    .contact img {
        width: 0.625em;
    }

    .barcode {
        margin-left: -1px;
    }

    .header,
    .footer {
        position: fixed;
    }

    .header {
        width: 90%;
    }

    .main {
        margin-top: 10em;
    }

    .footer-content {
        width: 90%;
        height: 6.25em;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 0 auto;
    }

    .table-report-container {
        margin-top: 1em;
    }

    .main-container-content {
        break-before: avoid;
        margin-block-end: 12.5;
        /* margin-block-end: 200px;
    margin-block-start: 300px; */
        /* margin-block: 400px; */
    }

    #wrapTable {
        display: inline-block;
        /* break-before: avoid;

    margin-top: 400px; */
        page-break-before: always;
        margin-block-start: 9.375em;
    }
}

/* custom bill end here */
</style>
