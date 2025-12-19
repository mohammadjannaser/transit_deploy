<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
                <breadcumb :page="$t('SalesReturn')" :folder="$t('ListReturns')" />

<div class="mr-5">
                <a href="https://youtu.be/8YtLrO6rhkA" target="_blank" v-text="$t('Tutorial')"></a>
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
                :rows="sales_return"
                @on-page-change="onPageChange"
                @on-per-page-change="onPerPageChange"
                @on-sort-change="onSortChange"
                @on-search="onSearch"
                :search-options="{
                    placeholder: $t('Search_this_table'),
                    enabled: true,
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
                :styleClass="
                    showDropdown
                        ? 'tableOne table-hover vgt-table full-height'
                        : 'tableOne table-hover vgt-table non-height'
                "
            >
                <div slot="selected-row-actions">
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
                        @click="Sale_Return_PDF()"
                        size="sm"
                        variant="outline-success ripple m-1"
                    >
                        <i class="i-File-Copy"></i> PDF
                    </b-button>
                    <vue-excel-xlsx
                        class="btn btn-sm btn-outline-danger ripple m-1"
                        :data="sales_return"
                        :columns="columns"
                        :file-name="'sales_return'"
                        :file-type="'xlsx'"
                        :sheet-name="'sales_return'"
                    >
                        <i class="i-File-Excel"></i> EXCEL
                    </vue-excel-xlsx>
                </div>

                <template slot="table-row" slot-scope="props">
                    <span v-if="props.column.field == 'actions'">
                        <div>
                            <b-dropdown
                                id="dropdown-left"
                                variant="link"
                                text="Left align"
                                toggle-class="text-decoration-none"
                                size="lg"
                                no-caret
                            >
                                <template v-slot:button-content class="_r_btn border-0" >
                                    <span class="_dot _r_block-dot bg-dark" ></span>
                                    <span class="_dot _r_block-dot bg-dark" ></span>
                                    <span class="_dot _r_block-dot bg-dark" ></span>
                                </template>
                                <b-navbar-nav>
                                    <b-dropdown-item
                                        title="Show"
                                        :to=" '/app/sale_return/detail/' + props.row.id "
                                    >
                                        <i class="nav-icon i-Eye font-weight-bold mr-2" ></i>
                                        {{ $t("ReturnDetail") }}
                                    </b-dropdown-item>
                                </b-navbar-nav>

                                <b-dropdown-item
                                    title="Edit"
                                    v-if="
                                        currentUserPermissions.includes(
                                            'Sale_Returns_edit'
                                        )
                                    "
                                    :to="
                                        '/app/sale_return/edit/' +
                                        props.row.id +
                                        '/' +
                                        props.row.sale_id
                                    "
                                >
                                    <i
                                        class="nav-icon i-Pen-2 font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("EditReturn") }}
                                </b-dropdown-item>

                             
                                <b-dropdown-item
                                    title="PDF"
                                    @click="Return_PDF(props.row, props.row.id)"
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
                                            'Sale_Returns_delete'
                                        )
                                    "
                                    @click="Remove_Return(props.row.id)"
                                >
                                    <i
                                        class="nav-icon i-Close-Window font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("DeleteReturn") }}
                                </b-dropdown-item>
                            </b-dropdown>
                        </div>
                    </span>
                    <div v-else-if="props.column.field == 'statut'">
                        <span
                            v-if="props.row.statut == 'received'"
                            class="badge badge-outline-success"
                            >{{ $t("Received") }}</span
                        >
                        <span v-else class="badge badge-outline-info">{{
                            $t("Pending")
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
                    <div v-else-if="props.column.field == 'Ref'">
                        <router-link
                            :to="'/app/sale_return/detail/' + props.row.id"
                        >
                            <span class="ul-btn__text ml-1">{{
                                props.row.Ref
                            }}</span>
                        </router-link>
                    </div>
                    <div
                        v-else-if="
                            props.column.field == 'sale_ref' &&
                            props.row.sale_id
                        "
                    >
                        <router-link
                            :to="'/app/sales/detail/' + props.row.sale_id"
                        >
                            <span class="ul-btn__text ml-1">{{
                                props.row.sale_ref
                            }}</span>
                        </router-link>
                    </div>
                    <div v-else-if="props.column.field == 'client_name' && currentUserPermissions.includes('customer_profile')">
                        <router-link
                            :to="
                                '/app/People/Stakeholder/Profile/' +
                                props.row.people_id
                            "
                        >
                            <span class="ul-btn__text ml-1">{{
                                props.row.client_name
                            }}</span>
                        </router-link>
                        <br />
                       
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

                    <!-- sale  -->
                    <b-col md="12">
                        <b-form-group :label="$t('Sale')">
                            <v-select
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Sale_Ref')"
                                v-model="Filter_sale"
                                :options="
                                    sales.map((sales) => ({
                                        label: sales.Ref,
                                        value: sales.id,
                                    }))
                                "
                            />
                        </b-form-group>
                    </b-col>

                    <!-- Customer  -->
                    <b-col md="12">
                        <b-form-group :label="$t('Stakeholder_customer')">
                            <v-select
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Stakeholder_Customer')"
                                v-model="Filter_Client"
                                :options="
                                    customers.map((customers) => ({
                                        label: customers.name,
                                        value: customers.id,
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
                            @click="GET_Sales_Return(serverParams.page)"
                            variant="primary ripple m-1"
                            size="sm"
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
                        >
                            <i class="i-Power-2"></i>
                            {{ $t("Reset") }}
                        </b-button>
                    </b-col>
                </b-row>
            </div>
        </b-sidebar>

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
                                        v-model="facture.date"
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

                        <!-- Reference  -->
                        <!-- <b-col lg="4" md="12" sm="12">
                            <b-form-group :label="$t('Reference')">
                                <b-form-input disabled="disabled" label="Reference" :placeholder="$t('Reference')"
                                    v-model="payment.Ref"></b-form-input>
                            </b-form-group>
                        </b-col> -->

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
                                        v-model="facture.account_id"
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
                                            currency || facture.currencyCode
                                        "
                                    >
                                        <b-form-input
                                            @keyup="
                                                Verified_paidAmount(
                                                    facture.montant
                                                )
                                            "
                                            label="Amount"
                                            :placeholder="$t('Amount')"
                                            v-model.number="facture.montant"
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

                        <!-- change Amount  -->
                        <b-col
                            lg="3"
                            md="3"
                            sm="12"
                            v-if="due < facture.montant"
                        >
                            <label>{{ $t("Change") }} :</label>
                            <p class="change_amount">
                                {{
                                    parseFloat(due - facture.montant).toFixed(2)
                                }}
                                {{ currency || facture.currencyCode }}
                            </p>
                        </b-col>
                        <!-- Remaining Amount  -->
                        <b-col
                            lg="3"
                            md="3"
                            sm="12"
                            v-if="due > facture.montant"
                        >
                            <label>{{ $t("Remaining_Due") }}</label>
                            <p class="change_amount">
                                {{
                                    parseFloat(due - facture.montant).toFixed(2)
                                }}
                                {{ currency || facture.currencyCode }}
                            </p>
                        </b-col>
                        <!-- Due  -->
                        <b-col lg="3" md="3" sm="12">
                            <label>{{ $t("Due") }} :</label>
                            <p class="change_amount">
                                {{ parseFloat(due).toFixed(2) }}
                                {{ currency || facture.currencyCode }}
                            </p>
                        </b-col>

                        <b-col
                            md="12"
                            v-if="facture.Reglement == 'credit card'"
                        >
                            <form id="payment-form">
                                <label
                                    for="card-element"
                                    class="leading-7 text-sm text-gray-600"
                                    >{{ $t("Credit_Card_Info") }}</label
                                >
                                <div id="card-element">
                                    <!-- Elements will create input elements here -->
                                </div>
                                <!-- We'll put the error messages in this element -->
                                <div
                                    id="card-errors"
                                    class="is-invalid"
                                    role="alert"
                                ></div>
                            </form>
                        </b-col>

                        <!-- Exchange  Amount  -->
                        <b-col
                            v-if="due < facture.montant"
                            lg="6"
                            md="6"
                            sm="12"
                        >
                            <b-form-group :label="$t('Exchange_amount')">
                                <b-input-group
                                    :append="this.exchangeMoneyAccount.code"
                                >
                                    <b-form-input
                                        label="Exchange_amount"
                                        :placeholder="$t('Exchange_amount')"
                                        v-model.number="fromCurrencyAmmount"
                                        aria-describedby="Received_Amount-feedback"
                                    >
                                    </b-form-input>
                                </b-input-group>
                            </b-form-group>
                        </b-col>

                        <b-col
                            v-if="due < facture.montant"
                            lg="6"
                            md="6"
                            sm="12"
                        >
                            <validation-provider
                                name="Payment choice"
                                :rules="{
                                    required:
                                        exchangeMoneyAccount?.amount > 0
                                            ? true
                                            : false,
                                }"
                            >
                                <b-form-group
                                    slot-scope="{ valid, errors }"
                                    :label="
                                        $t('moneyAccount') +
                                        ' ( ' +
                                        (exchangeMoneyAccount?.amount ?? 0) +
                                        ' )'
                                    "
                                >
                                    <!-- :disabled= "payment.received_amount >
                                        payment.montant" -->
                                    <v-select
                                        :class="{
                                            'is-invalid': !!errors.length,
                                        }"
                                        :state="
                                            errors[0]
                                                ? false
                                                : valid
                                                ? true
                                                : null
                                        "
                                        @input="SelectPaymentExchange"
                                        v-model="
                                            facture.exchangeMoneyAccount_id
                                        "
                                        :options="
                                            exchangeMoneyAccounts.map(
                                                (account) => ({
                                                    label: account.name,
                                                    value: account.id,
                                                })
                                            )
                                        "
                                        :reduce="(label) => label.value"
                                        :placeholder="$t('PleaseSelect')"
                                    ></v-select>

                                    <b-form-invalid-feedback>{{
                                        errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <!-- Note -->
                        <b-col lg="12" md="12" sm="12" class="mt-3">
                            <b-form-group :label="$t('Note')">
                                <b-form-textarea
                                    id="textarea"
                                    v-model="facture.notes"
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
                                <tr v-if="factures.length <= 0">
                                    <td colspan="5">
                                        {{ $t("NodataAvailable") }}
                                    </td>
                                </tr>
                                <tr v-for="facture in factures">
                                    <td>{{ facture.date }}</td>
                                    <td>{{ facture.Ref }}</td>
                                    <td>
                                        {{ facture.currency.code }}
                                        {{ formatNumber(facture.montant, 2) }}
                                    </td>
                                    <td>{{ facture.money_account.name }}</td>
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
                                                    Payment_Return_PDF(
                                                        facture,
                                                        facture.id
                                                    )
                                                "
                                            >
                                                <i class="i-Billing"></i>
                                            </span>
                                            <span
                                                v-if="
                                                    currentUserPermissions.includes(
                                                        'payment_returns_edit'
                                                    )
                                                "
                                                title="Edit"
                                                class="btn btn-icon btn-success btn-sm"
                                                @click="Edit_Payment(facture)"
                                            >
                                                <i class="i-Pen-2"></i>
                                            </span>
                                            <span
                                                title="Email"
                                                class="btn btn-icon btn-primary btn-sm"
                                                @click="
                                                    EmailPayment(
                                                        facture,
                                                        sale_return
                                                    )
                                                "
                                            >
                                                <i class="i-Envelope"></i>
                                            </span>
                                            <span
                                                title="SMS"
                                                class="btn btn-icon btn-secondary btn-sm"
                                                @click="
                                                    Payment_SaleReturn_SMS(
                                                        facture
                                                    )
                                                "
                                            >
                                                <i class="i-Speach-Bubble"></i>
                                            </span>
                                            <span
                                                v-if="
                                                    currentUserPermissions.includes(
                                                        'payment_returns_delete'
                                                    )
                                                "
                                                title="Delete"
                                                class="btn btn-icon btn-danger btn-sm"
                                                @click="
                                                    Remove_Payment(facture.id)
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
    </div>
</template>

<script>
import { mapActions, mapGetters } from "vuex";
import NProgress from "nprogress";
import jsPDF from "jspdf";
import "jspdf-autotable";
import font from "./../BNAZANIN-normal.js";
import fontt from "./../Calibri Regular-normal.js";
import * as CONSTANTS from './../../../../store/constants.js';

export default {
    metaInfo: {
        title: "Sale Return",
    },

    data() {
        return {
            paymentProcessing: false,
            isLoading: true,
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
            submitStatus: null,
            showDropdown: false,
            EditPaiementMode: false,
            Filter_Client: "",
            Filter_sale: "",
            Filter_status: "",
            Filter_Payment: "",
            Filter_Ref: "",
            Filter_date: "",
            Filter_warehouse: "",
            due: 0,
            return_sale_due: "",
            sales_return: [],
            sale_return: {},
            customers: [],
            fromCurrencyAmmount: 0,
            toCurrencyAmmount: 0,
            sales: [],
            moneyAccounts: [],
            moneyAccount: {},

            exchangeMoneyAccounts: [],
            exchangeMoneyAccount: {},
            currency: "",
            firstMoneyAccountCurrencyRate: "",
            moneyAccountIndex: "",

            warehouses: [],
            sale_return_id: "",
            factures: [],
            facture: {},
            limit: "10",
            // facture: {
            //     id: "",
            //     sale_return_id: "",
            //     date: "",
            //     Ref: "",
            //     montant: "",
            //     received_amount: "",
            //     account_id: "",
            //     Reglement: "",
            //     notes: "",
            //     currency: "",
            //     currencyCode: "",
            // },
            email: {
                to: "",
                subject: "",
                message: "",
            },

            emailPayment: {
                id: "",
                to: "",
                subject: "",
                message: "",
                client_name: "",
                Ref: "",
            },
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
                    label: this.$t("Stakeholder_customer"),
                    field: "client_name",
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
                    label: this.$t("Sale_Ref"),
                    field: "sale_ref",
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
                    label: this.$t("Total"),
                    field: "GrandTotal",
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
        SelectPayment(index) {
            this.moneyAccount =
                this.moneyAccounts[
                    this.moneyAccounts.findIndex((i) => i.id === index)
                ];

            this.currency = this.moneyAccount.code;
            this.firstMoneyAccountCurrencyRate = this.moneyAccount.rate;

            this.facture.received_amount =
                (this.facture.origin_payment * this.moneyAccount.rate) /
                this.sale_return.currency_rate;
            this.facture.montant =
                (this.facture.origin_payment * this.moneyAccount.rate) /
                this.sale_return.currency_rate;
            // this.payment.origin_payment = (this.payment.origin_payment * this.moneyAccount.rate) / this.sale.currency_rate
            this.due =
                (this.facture.origin_payment * this.moneyAccount.rate) /
                this.sale_return.currency_rate;
            console.log(this.moneyAccount);
            console.log("sale curreny", this.sale_return.currency_rate);
            console.log("due", this.due);

            console.log("mont", this.facture.montant);
            console.log("recived", this.facture.received_amount);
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
                    (this.facture.montant - this.due)) /
                this.firstMoneyAccountCurrencyRate;

            // console.log(this.exchangeMoneyAccount,this.payment.received_amount - this.payment.montant)
        },

        //---- update Params Table
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },

        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.GET_Sales_Return(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.GET_Sales_Return(1);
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
            } else if (params[0].field == "sale_ref") {
                field = "sale_id";
            } else {
                field = params[0].field;
            }
            this.updateParams({
                sort: {
                    type: params[0].type,
                    field: field,
                },
            });
            this.GET_Sales_Return(this.serverParams.page);
        },

        //---- Event Search
        onSearch(value) {
            this.search = value.searchTerm;
            this.GET_Sales_Return(this.serverParams.page);
        },

        //------ Validate Form Submit_Payment
        Submit_Payment() {
            this.$refs.Add_payment.validate().then((success) => {
                if (!success) {
                    return;
                }
                // else if (
                //     this.facture.montant > this.facture.received_amount
                // ) {
                //     this.makeToast(
                //         "warning",
                //         this.$t(
                //             "Paying_amount_is_greater_than_Received_amount"
                //         ),
                //         this.$t("Warning")
                //     );
                //     this.facture.received_amount = 0;
                // } else if (this.facture.montant > this.due) {
                //     this.makeToast(
                //         "warning",
                //         this.$t("Paying_amount_is_greater_than_Grand_Total"),
                //         this.$t("Warning")
                //     );
                //     this.facture.montant = 0;
                // }
                else if (!this.EditPaiementMode) {
                    this.Create_Payment();
                } else {
                    this.Update_Payment();
                }
            });
        },

        //---------- keyup paid Amount

        Verified_paidAmount() {
            // if(this.EditPaiementMode){
                this.exchangeMoneyAccount= this.moneyAccount
                this.facture.exchangeMoneyAccount_id = this.exchangeMoneyAccount["id"];
                this.fromCurrencyAmmount = (this.exchangeMoneyAccount.rate * ( this.facture.montant-this.due )) / this.firstMoneyAccountCurrencyRate

            // }
            if (isNaN(this.facture.montant)) {
                this.facture.montant = 0;
            }
            if (this.due == this.facture.montant) {
                this.fromCurrencyAmmount = 0;
                this.facture.exchangeMoneyAccount_id = "";
            }
        },


        //---------- keyup Received Amount

        Verified_Received_Amount() {
            if (isNaN(this.facture.received_amount)) {
                this.facture.received_amount = 0;
            }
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
            this.Filter_Client = "";
            this.Filter_sale = "";
            this.Filter_status = "";
            this.Filter_Payment = "";
            this.Filter_Ref = "";
            this.Filter_date = "";
            this.Filter_warehouse = "";
            this.GET_Sales_Return(this.serverParams.page);
        },

        //---------------------------------------- Set To Strings-------------------------\\
        setToStrings() {
            // Simply replaces null values with strings=''s
            if (this.Filter_Client === null) {
                this.Filter_Client = "";
            } else if (this.Filter_warehouse === null) {
                this.Filter_warehouse = "";
            } else if (this.Filter_status === null) {
                this.Filter_status = "";
            } else if (this.Filter_Payment === null) {
                this.Filter_Payment = "";
            } else if (this.Filter_sale === null) {
                this.Filter_sale = "";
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

        //----------------------------- Invoice Return PDF------------------------------\\
        Return_PDF(sale_return, id) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);

            axios.get("return_sale_pdf/" + id, {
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
                        "Return-Sale-" + sale_return.Ref + ".pdf"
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

        //------------------------ Payment Sale Return PDF ------------------------------\\
        Payment_Return_PDF(facture, id) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);

            axios
                .get("payment_return_sale_pdf/" + id, {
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
                        "Payment-" + facture.Ref + ".pdf"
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

        //----------------------------------------- Sales Return PDF -----------------------\\

        Sale_Return_PDF() {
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
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Stakeholder_customer"),
                    field: "client_name",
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
                    label: this.$t("Sale_Ref"),
                    field: "sale_ref",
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
                    label: this.$t("Total"),
                    field: "GrandTotal",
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
                    this.$t("SalesReturn"),
                    pdf.internal.pageSize.width - 14,
                    10,
                    { align: "right" }
                ); // Align text to the right and position above the table
            } else {
                // For English (LTR)
                pdf.setFont("Calibri Regular", "normal");
                pdf.setFontSize(14); // Set desired font size for English
                pdf.text(this.$t("SalesReturn"), 5, 10, { align: "left" }); // Align text to the left and position above the table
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
                body: self.sales_return.map((row) =>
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
                    left:this.$i18n.locale === "fa" || this.$i18n.locale === "pa" ? 5 : 5,
                }, // Adjust margin for RTL
                theme: "grid",
            });

            // Save the PDF
            pdf.save("Sales_Return.pdf");
        },

        Number_Order_Payment() {
            axios
                .get("payment/returns_sale/Number/order")
                .then(({ data }) => (this.facture.Ref = data));
        },

        //----------------------------------- Add Payment Sale Return ------------------------------\\
        New_Payment(sale_return) {
            if (sale_return.payment_status == "paid") {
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
                this.sale_return = sale_return;
                this.facture.date = new Date().toISOString().slice(0, 10);
                this.Number_Order_Payment();
                this.facture.montant = parseFloat(sale_return.due);
                this.facture.Reglement = "Cash";
                this.facture.currencyCode = sale_return.currency;
                this.facture.currency_id = sale_return.currency_id;
                // added
                this.moneyAccount = this.moneyAccounts.find(
                    (account) => account.currency_id === sale_return.currency_id
                );
                this.exchangeMoneyAccount= this.exchangeMoneyAccounts.find(
                    (account) => account.currency_id === sale_return.currency_id
                );
                this.facture.account_id = this.moneyAccount["id"];
                this.facture.exchangeMoneyAccount_id = this.exchangeMoneyAccount["id"];
                this.currency = this.moneyAccount["code"];
                this.firstMoneyAccountCurrencyRate = this.moneyAccount["rate"];

                this.facture.received_amount = parseFloat(sale_return.due);
                this.facture.origin_payment = parseFloat(sale_return.due);
                this.due = parseFloat(sale_return.due);
                //  ------------------------

                setTimeout(() => {
                    // Complete the animation of the  progress bar.
                    NProgress.done();
                    this.$bvModal.show("Add_Payment");
                }, 500);
            }
        },

        //------------------------------------Edit Payment ------------------------------\\
        Edit_Payment(facture) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.reset_form_payment();
            this.EditPaiementMode = true;
            this.facture.id = facture.id;
            this.facture.Ref = facture.Ref;
            this.facture.Reglement = facture.Reglement;
            this.facture.date = facture.date;
            this.facture.change = facture.change;
            this.facture.montant = parseFloat(facture.montant);
            //added
            this.facture.currencyCode = facture.currency.code;
            this.facture.account_id = facture.money_account.id;
            this.exchangeMoneyAccount = facture.exchange_account==null ? facture.money_account : facture.exchange_account;
            this.moneyAccount = facture.money_account;
            this.facture.exchangeMoneyAccount_id = facture.exchange_account==null ? facture.money_account.id : facture.exchange_account.id;
            this.due = this.facture.change + this.facture.montant
            this.fromCurrencyAmmount = ( this.exchangeMoneyAccount.rate * ( facture.montant-this.due )) /facture.money_account.rate
            this.firstMoneyAccountCurrencyRate = facture.money_account.rate;

            //---------------------
            this.facture.received_amount = parseFloat(
                facture.montant + facture.change
            );
            this.facture.notes = facture.notes;
            this.due = parseFloat(this.return_sale_due) + facture.montant;
            setTimeout(() => {
                // Complete the animation of the  progress bar.
                NProgress.done();
                this.$bvModal.show("Add_Payment");
            }, 1000);
        },

        //------------------------------------ reset form payment  ------------------------------\\

        reset_form_payment() {
            this.due = 0;
            this.facture = {
                id: "",
                sale_return_id: "",
                date: "",
                Ref: "",
                montant: "",
                received_amount: "",
                Reglement: "",
                notes: "",
            };
        },

        //-------------------------------Show All Payment with Sale Return ---------------------\\
        Show_Payments(id, sale_return) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.reset_form_payment();
            this.sale_return_id = id;
            this.sale_return = sale_return;
            this.Get_Payments(id);
        },

        //----------------------------------------- Get Payments -------------------------------\\
        Get_Payments(id) {
            axios
                .get("returns/sale/payment/" + id)
                .then((response) => {
                    this.factures = response.data.payments;
                    this.return_sale_due = response.data.due;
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

        //---------SMS notification
        Payment_SaleReturn_SMS(facture) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .post("payment/returns_sale/send/sms", {
                    id: facture.id,
                })
                .then((response) => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                    this.makeToast(
                        "success",
                        this.$t("Send_SMS"),
                        this.$t("Success")
                    );
                })
                .catch((error) => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                    this.makeToast(
                        "danger",
                        this.$t("sms_config_invalid"),
                        this.$t("Failed")
                    );
                });
        },

        //--------------------------------------------- Send Payment Sale Return to Email -------------------------------\\

        EmailPayment(facture, sale_return) {
            this.emailPayment.id = facture.id;
            this.emailPayment.to = sale_return.client_email;
            this.emailPayment.Ref = facture.Ref;
            this.emailPayment.client_name = sale_return.client_name;
            this.Send_Email_Payment();
        },

        Send_Email_Payment() {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .post("payment/returns_sale/send/email", {
                    id: this.emailPayment.id,
                    to: this.emailPayment.to,
                    client_name: this.emailPayment.client_name,
                    Ref: this.emailPayment.Ref,
                })
                .then((response) => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);

                    this.makeToast(
                        "success",
                        this.$t("Send.TitleEmail"),
                        this.$t("Success")
                    );
                })
                .catch((error) => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                    this.makeToast(
                        "danger",
                        this.$t("SMTPIncorrect"),
                        this.$t("Failed")
                    );
                });
        },

        //--------------------- Send Return in Email ------------------------\\

        Sale_Return_Email(sale_return) {
            this.email.to = sale_return.client_email;
            this.email.Return_Ref = sale_return.Ref;
            this.email.client_name = sale_return.client_name;
            this.Send_Email(sale_return.id);
        },

        Send_Email(id) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .post("returns/sale/send/email", {
                    id: id,
                    to: this.email.to,
                    client_name: this.email.client_name,
                    Ref: this.email.Return_Ref,
                })
                .then((response) => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                    this.makeToast(
                        "success",
                        this.$t("Send.TitleEmail"),
                        this.$t("Success")
                    );
                })
                .catch((error) => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                    this.makeToast(
                        "danger",
                        this.$t("SMTPIncorrect"),
                        this.$t("Failed")
                    );
                });
        },

        //--------------------- Get All Returns ------------------------\\
        GET_Sales_Return(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.setToStrings();
            axios
                .get(
                    "returns/sale?page=" +
                        page +
                        "&Ref=" +
                        this.Filter_Ref +
                        "&date=" +
                        this.Filter_date +
                        "&sale_id=" +
                        this.Filter_sale +
                        "&client_id=" +
                        this.Filter_Client +
                        "&statut=" +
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

                    this.sales_return = response.data.data;
                    this.customers = response.data.customers;
                    this.sales = response.data.sales;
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

        //---------------------  Remove Sale Return ------------------------\\
        Remove_Return(id) {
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
                        .delete("returns/sale/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.ReturnDeleted"),
                                "success"
                            );
                            Fire.$emit("Delete_Return_sale");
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

        //---- Delete Sale Return by selection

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
                        .post("returns/sale/delete/by_selection", {
                            selectedIds: this.selectedIds,
                        })
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.ReturnDeleted"),
                                "success"
                            );

                            Fire.$emit("Delete_Return_sale");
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

        //----------------------------------Create Payment Sale Return ------------------------------\\
        Create_Payment() {
            this.paymentProcessing = true;
            NProgress.start();
            NProgress.set(0.1);
            axios
                .post("payment/returns_sale", {
                    sale_return_id: this.sale_return.id,
                    date: this.facture.date,
                    montant: parseFloat(this.facture.montant).toFixed(2),
                    received_amount: parseFloat(
                        this.facture.received_amount
                    ).toFixed(2),
                    // added
                    change:parseFloat(
                        this.due - this.facture.montant
                    ).toFixed(2),
                    exchange_account_id: this.exchangeMoneyAccount.id,
                    exchangeAmount: this.fromCurrencyAmmount,
                    // ------------
                    Reglement: this.facture.Reglement,
                    account: this.moneyAccount,
                    notes: this.facture.notes,
                })
                .then((response) => {
                    this.paymentProcessing = false;
                    Fire.$emit("Create_payment_Return_sale");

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
        },

        //---------------------------------------- Update Payment Sale Return ------------------------------\\
        Update_Payment() {
            this.paymentProcessing = true;
            NProgress.start();
            NProgress.set(0.1);
            axios
                .put("payment/returns_sale/" + this.facture.id, {
                    sale_return_id: this.sale_return.id,
                    date: this.facture.date,
                    montant: parseFloat(this.facture.montant).toFixed(2),
                    received_amount: parseFloat(
                        this.facture.received_amount
                    ).toFixed(2),
                    // added

                    change: parseFloat(
                        this.due - this.facture.montant
                    ).toFixed(2),
                    exchangeMoneyAccount_id : this.exchangeMoneyAccount.id,
                    exchangeAmount: this.fromCurrencyAmmount,

                    account: this.moneyAccount,

                    // ------
                    Reglement: this.facture.Reglement,
                    notes: this.facture.notes,
                })
                .then((response) => {
                    this.paymentProcessing = false;
                    Fire.$emit("Update_payment_Return_sale");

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
        },

        //----------------------------------------- Remove Payment Return ------------------------------\\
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
                        .delete("payment/returns_sale/" + id)
                        .then(() => {
                            this.makeToast(
                                "success",
                                this.$t("Delete.PaymentDeleted"),
                                this.$t("Delete.Deleted")
                            );

                            Fire.$emit("Delete_payment_Return_sale");
                        })
                        .catch(() => {
                            // Complete the animation of the  progress bar.
                            setTimeout(() => NProgress.done(), 500);
                            this.makeToast(
                                "warning",
                                this.$t("Delete.Therewassomethingwronge"),
                                this.$t("Delete.Failed")
                            );
                        });
                }
            });
        },
    }, //End Methods

    //---------------------------------- Created Function -----------------------------\\
    created() {
        this.GET_Sales_Return(1);

        Fire.$on("Create_payment_Return_sale", () => {
            setTimeout(() => {
                this.GET_Sales_Return(this.serverParams.page);
                // Complete the animation of the  progress bar.
                NProgress.done();
            }, 800);
            this.$bvModal.hide("Add_Payment");
        });

        Fire.$on("Update_payment_Return_sale", () => {
            setTimeout(() => {
                this.Get_Payments(this.sale_return.id);
                this.GET_Sales_Return(this.serverParams.page);
                // Complete the animation of the  progress bar.
                NProgress.done();
            }, 800);
            this.$bvModal.hide("Add_Payment");
        });

        Fire.$on("Delete_payment_Return_sale", () => {
            setTimeout(() => {
                this.GET_Sales_Return(this.serverParams.page);
                // Complete the animation of the  progress bar.
                NProgress.done();
            }, 800);
            this.$bvModal.hide("Show_payment");
        });

        Fire.$on("Delete_Return_sale", () => {
            setTimeout(() => {
                this.GET_Sales_Return(this.serverParams.page);
                // Complete the animation of the  progress bar.
                NProgress.done();
            }, 800);
        });
    },
};
</script>
