<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('Stakeholders')" :folder="$t('People')" />

            <div class="mr-5">
                <a
                    href="https://youtu.be/dhZ32j-S5C4"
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
                :rows="peoples"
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
                :styleClass="
                    showDropdown
                        ? 'tableOne table-hover vgt-table full-height'
                        : 'tableOne table-hover vgt-table non-height'
                "
            >
                <div slot="selected-row-actions">

                    <button
                        class="btn btn-success btn-sm"
                        @click="clients_PDF()"
                    >
                        {{ $t("PDF") }}
                    </button>

                    <button
                        class="btn btn-danger btn-sm"
                        @click="delete_by_selected()"
                    >
                        {{ $t("Del") }}
                    </button>
                </div>
                <div slot="table-actions" class="mt-2 mb-3">
                    <b-button
                        variant="outline-info m-1"
                        size="sm"
                        v-b-toggle.sidebar-right
                    >
                        <i class="i-Filter-2"></i>
                        {{ $t("Filter") }}
                    </b-button>
                    <b-button
                        @click="clients_PDF()"
                        size="sm"
                        variant="outline-success m-1"
                    >
                        <i class="i-File-Copy"></i> PDF
                    </b-button>
                    <vue-excel-xlsx
                        class="btn btn-sm btn-outline-danger ripple m-1"
                        :data="peoples"
                        :columns="columns"
                        :file-name="'peoples'"
                        :file-type="'xlsx'"
                        :sheet-name="'peoples'"
                    >
                        <i class="i-File-Excel"></i> EXCEL
                    </vue-excel-xlsx>

                    <b-button
                        @click="New_People()"
                        size="sm"
                        variant="btn btn-primary btn-icon m-1"
                        v-if="
                            currentUserPermissions &&
                            currentUserPermissions.includes('Customers_add')
                        "
                    >
                        <i class="i-Add"></i>
                        {{ $t("Add") }}
                    </b-button>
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

                                <b-dropdown-item
                                    v-if="
                                        currentUserPermissions &&
                                        currentUserPermissions.includes(
                                            'customer_profile'
                                        )
                                    "
                                    :to="
                                        '/app/People/Stakeholder/Profile/' +
                                        props.row.id
                                    "
                                >
                                    <i
                                        class="nav-icon i-Dollar font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("StakeholderProfile") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    @click="showDetails(props.row)"
                                >
                                    <i
                                        class="nav-icon i-Eye font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Stakeholder_details") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    v-if="
                                        currentUserPermissions &&
                                        currentUserPermissions.includes(
                                            'Customers_edit'
                                        )
                                    "
                                    @click="Edit_People(props.row)"
                                >
                                    <i
                                        class="nav-icon i-Edit font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Edit_Stakeholder") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    title="Delete"
                                    v-if=" currentUserPermissions.includes( 'Customers_delete' ) && props.row.id != 1"
                                    @click="Remove_People(props.row.id)"
                                >
                                    <i
                                        class="nav-icon i-Close-Window font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Delete_Stakeholder") }}
                                </b-dropdown-item>
                            </b-dropdown>
                        </div>
                    </span>
                    <div
                        v-else-if="
                            props.column.field == 'name' &&
                            currentUserPermissions &&
                            currentUserPermissions.includes('customer_profile')
                        "
                    >
                        <router-link
                            :to="
                                '/app/People/Stakeholder/Profile/' +
                                props.row.id
                            "
                        >
                            <span class="ul-btn__text ml-1">{{
                                props.row.name
                            }}</span>
                        </router-link>
                        <br />
                    </div>
                </template>
            </vue-good-table>
        </div>
        <!-- Modal Create & Edit Customer -->
        <validation-observer ref="Create_People">
            <b-modal
                hide-footer
                size="lg"
                id="New_People"
                :title="editmode ? $t('Edit') : $t('Add')"
            >
                <b-form @submit.prevent="Submit_Customer">
                    <b-row>
                        <!--  Name -->
                        <b-col md="4" sm="12">
                            <validation-provider
                                name="Name Customer"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('Name') + ' ' + '*'">
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="name-feedback"
                                        label="name"
                                        :placeholder="$t('Name')"
                                        v-model="people.name"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="name-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <!-- Type Section -->
                        <b-col md="4" sm="12">
                            <validation-provider
                                name="Type"
                                :rules="{ required: true }"
                            >
                                <b-form-group :label="$t('Type') + ' ' + '*'">
                                    <v-select
                                        :reduce="(label) => label.value"
                                        v-model="people.type"
                                        :placeholder="$t('Type')"
                                        :default-value="{ label: $t('Customer'), value: 'customer' }"
                                        
                                        :options="[
                                            {
                                                label: $t('Customer'),
                                                value: 'customer',
                                            },
                                            {
                                                label: $t('Supplier'),
                                                value: 'supplier',
                                            },
                                            {
                                                label: $t('Cargo'),
                                                value: 'cargo',
                                            }
                                        ]"
                                    ></v-select>
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <!-- Group Section -->
                        <b-col md="4" sm="12">
                            <validation-provider name="Group">
                                <b-form-group :label="$t('group')">
                                    <v-select
                                        :reduce="(label) => label.value"
                                        v-model="people.group.id"
                                        :placeholder="$t('group')"
                                        :options="groups.map((group) => ({label: group.name, value: group.id}))"
                                    ></v-select>
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <!--  Company -->
                        <b-col md="4" sm="12">
                            <b-form-group :label="$t('Company_name')">
                                <b-form-input
                                    label="Company_name"
                                    v-model="people.company_name"
                                    :placeholder="$t('Company_name')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Customer Email -->
                        <b-col md="4" sm="12">
                            <b-form-group :label="$t('Email')">
                                <b-form-input
                                    label="email"
                                    v-model="people.email"
                                    :placeholder="$t('Email')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Customer Phone -->
                        <b-col md="4" sm="12">
                            <b-form-group :label="$t('Phone')">
                                <b-form-input
                                    label="Phone"
                                    v-model="people.phone"
                                    :placeholder="$t('Phone')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Customer City -->
                        <b-col md="4" sm="12">
                            <b-form-group :label="$t('City')">
                                <b-form-input
                                    label="City"
                                    v-model="people.city"
                                    :placeholder="$t('City')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <b-col md="4" sm="12">
                            <b-form-group :label="$t('Country')">
                                <b-form-input
                                    label="Country"
                                    v-model="people.country"
                                    :placeholder="$t('Country')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>
                        <b-col md="4" sm="12">
                            <b-form-group :label="$t('kata_number')">
                                <b-form-input
                                    label="Kata Number"
                                    v-model="people.kata_number"
                                    :placeholder="$t('kata_number')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <b-col md="4" sm="12">
                            <b-form-group :label="$t('TazkiraNumber')">
                                <b-form-input
                                    label="TazkiraNumber"
                                    v-model="people.TazkiraNumber"
                                    :placeholder="$t('TazkiraNumber')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>
                        <b-col md="4" sm="12">
                            <b-form-group :label="$t('previousAddress')">
                                <b-form-input
                                    label="previousAddress"
                                    v-model="people.previousAddress"
                                    :placeholder="$t('previousAddress')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Customer Adress -->
                        <b-col md="4" sm="12">
                            <b-form-group :label="$t('CurrentAddress')">
                                <b-form-input
                                    label="Adress"
                                    v-model="people.address"
                                    :placeholder="$t('Adress')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>
                    </b-row>

                    <b-row> <b-col md="12"><hr class="my-4" /> </b-col></b-row>


                    <b-row>
                        <b-col lg="4" md="4" sm="12" v-show="!editmode">
                            <b-form-group :label="$t('AccountName') + ' ' + '*'">
                                <b-form-input 
                                    :placeholder="$t('Enter_Account_name')"
                                    label="Name" v-model="people.account_name">
                                </b-form-input>
                            </b-form-group>
                        </b-col>
                        <b-col  md="4" v-show="!editmode">
                            <b-form-group :label="$t('currency') + ' ' + '*'">
                                <v-select
                                    :placeholder="$t('Choose_Currency')"
                                    v-model="people.currency_id"
                                    :options="currencies.map((currency) => ({ label: currency.name, value: currency.id,}))"
                                    :reduce="(currency) => currency.value"
                                    aria-describedby="currency-feedback"
                                ></v-select>
                            </b-form-group>
                        </b-col>
                        <b-col md="4" v-show="!editmode">
                            <b-form-group :label="$t('Amount') + ' ' + '*'">
                                <b-input-group>
                                    <b-form-input
                                        :placeholder="$t('Enter_Amount')"
                                        aria-describedby="amount-feedback"
                                        label="Amount" v-model="people.amount"
                                    ></b-form-input>
                                </b-input-group>

                            </b-form-group>
                        </b-col>
                        <b-col v-show="(people && !editmode) ? people.amount > 0 : false" lg="4" md="4" sm="12">
                            <validation-provider name="Payment Type">
                                <b-form-group slot-scope="{ valid, errors }" :label="$t('PayType') + ' *'">
                                    <v-select
                                        :class="{ 'is-invalid': !!errors.length, }"
                                        :state="errors[0] ? false : valid ? true : null"
                                        v-model="people.debit_or_credit"
                                        :options="[
                                            {
                                                label: $t('Pay_Money'),
                                                value: 'PayMoney',
                                            },
                                            {
                                                label: $t('Receive_Money'),
                                                value: 'ReceiveMoney',
                                            },
                                        ]"
                                        :placeholder="$t('Choose_payment_type')"
                                    />
                                    <b-form-invalid-feedback>{{
                                        errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <b-col md="12" class="mt-3">
                            <b-button variant="primary" type="submit" :disabled="SubmitProcessing">{{ $t("submit") }}</b-button>
                            <div v-once class="typo__p" v-if="SubmitProcessing">
                                <div class="spinner sm spinner-primary mt-3"></div>
                            </div>
                        </b-col>
                    </b-row>
                </b-form>
            </b-modal>
        </validation-observer>

        <!-- Modal Show Customer Details -->
        <b-modal
            ok-only
            size="md"
            id="showDetails"
            :title="$t('CustomerDetails')"
        >
            <b-row>
                <b-col lg="12" md="12" sm="12" class="mt-3">
                    <table class="table table-striped table-md">
                        <tbody>
                            <tr>
                                <!-- Customer Name -->
                                <td>{{ $t("Name") }}</td>
                                <th>{{ people.name }}</th>
                            </tr>
                            <tr>
                                <!-- Customer Phone -->
                                <td>{{ $t("Type") }}</td>
                                <th>{{ people.type }}</th>
                            </tr>
                            <tr>
                                <!-- Customer Phone -->
                                <td>{{ $t("Phone") }}</td>
                                <th>{{ people.phone }}</th>
                            </tr>
                            <tr>
                                <!-- Customer Email -->
                                <td>{{ $t("Email") }}</td>
                                <th>{{ people.email }}</th>
                            </tr>
                            <tr>
                                <!-- Customer country -->
                                <td>{{ $t("Country") }}</td>
                                <th>{{ people.country }}</th>
                            </tr>
                            <tr>
                                <!-- Customer City -->
                                <td>{{ $t("City") }}</td>
                                <th>{{ people.city }}</th>
                            </tr>
                            <tr>
                                <!-- Customer Adress -->
                                <td>{{ $t("Adress") }}</td>
                                <th>{{ people.address }}</th>
                            </tr>
                            <tr>
                                <td>{{ $t("Compnay") }}</td>
                                <th>{{ people.company_name }}</th>
                            </tr>
                            <tr>
                                <td>{{ $t("kata_number") }}</td>
                                <th>{{ people.kata_number }}</th>
                            </tr>
                        </tbody>
                    </table>
                </b-col>
            </b-row>
        </b-modal>
        <!-- Multiple filters -->
        <b-sidebar
            id="sidebar-right"
            :title="$t('Filter')"
            bg-variant="white"
            right
            shadow
        >
            <div class="px-3 py-2">
                <b-row>
                    <!-- Type Section -->
                    <b-col md="12" >
                        <b-form-group :label="$t('Type')">
                            <v-select
                                :reduce="(label) => label.value"
                                v-model="Filter.type"
                                :placeholder="$t('Type')"
                                :options="[
                                    {
                                        label: $t('Customer'),
                                        value: 'customer',
                                    },
                                    {
                                        label: $t('Supplier'),
                                        value: 'supplier',
                                    },
                                    {
                                        label: $t('Cargo'),
                                        value: 'cargo',
                                    }
                                    
                                ]">
                            </v-select>
                        </b-form-group>
                    </b-col>

                    <!-- Group Section -->
                    <b-col md="12">
                        <b-form-group :label="$t('group')">
                            <v-select
                                :reduce="(label) => label.value"
                                v-model="Filter.group"
                                :placeholder="$t('group')"
                                :options="groups.map((group) => ({label: group.name, value: group.id}))"
                            ></v-select>
                        </b-form-group>
                    </b-col>


                    <!-- Type Section -->
                    <b-col md="12" >
                        <b-form-group :label="$t('accountType')">
                            <v-select
                                :reduce="(label) => label.value"
                                v-model="Filter.accountType"
                                :placeholder="$t('accountType')"
                                :options="[
                                    {
                                        label: $t('receivableAccount'),
                                        value: 'receivable',
                                    },
                                    {
                                        label: $t('payableAccount'),
                                        value: 'payable',
                                    }
                                    
                                ]">
                            </v-select>
                        </b-form-group>
                    </b-col>

                    <!-- Name Customer   -->
                    <b-col md="12">
                        <b-form-group :label="$t('Name')">
                            <b-form-input
                                label="Name"
                                :placeholder="$t('SearchByName')"
                                v-model="Filter.name"
                            ></b-form-input>
                        </b-form-group>
                    </b-col>



                    <!-- Phone Customer   -->
                    <b-col md="12">
                        <b-form-group :label="$t('Phone')">
                            <b-form-input
                                label="Phone"
                                :placeholder="$t('SearchByPhone')"
                                v-model="Filter.phone"
                            ></b-form-input>
                        </b-form-group>
                    </b-col>

                    <!-- Email Customer   -->
                    <b-col md="12">
                        <b-form-group :label="$t('Email')">
                            <b-form-input
                                label="Email"
                                :placeholder="$t('SearchByEmail')"
                                v-model="Filter.email"
                            ></b-form-input>
                        </b-form-group>
                    </b-col>

                    <b-col md="6" sm="12">
                        <b-button
                            @click="FetchPeoples(serverParams.page)"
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
import {  mapGetters } from "vuex";
import NProgress from "nprogress";

import "jspdf-autotable";
import { generatePDF } from "../../../../utils/pdfGenerator.js";


export default {
    metaInfo: {
        title: "Customer",
    },
    data() {
        return {
            isLoading: true,
            SubmitProcessing: false,
            ImportProcessing: false,
            paymentProcessing: false,
            due: "",
            payment_return_Processing: false,
            serverParams: {
                columnFilters: {},
                sort: {
                    field: "id",
                    type: "desc",
                },
                page: 1,
                perPage: 10,
            },
            showDropdown: false,
            payment: {
                client_id: "",
                client_name: "",
                date: new Date().toISOString().slice(0, 10),
                due: "",
                amount: "",
                notes: "",
                Reglement: "",
                currency_id: "",
            },

            selectedIds: [],
            // currencies: [],
            totalRows: "",
            search: "",
            limit: "10",
       
            Filter : {
                type: "",
                accountType : "",
                group : "",
                name : "",
                phone : "",
                email : "",
            },
            peoples: [],
            editmode: false,
            import_clients: "",
            data: new FormData(),
            currencyCode: "USD",
    
            people: {
                id: "",
                group: {},
                name: "",
                company_name: "",
                email: "",
                phone: "",
                country: "",
                city: "",
                address: "",
                type: "",
                kata_number: "",
                previousAddress: "",
                TazkiraNumber: "",
                account_name: "",
                currency_id: "",
                currency: 1,
                amount: "",
                debit_or_credit: "PayMoney",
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
        ...mapGetters(["currentUserPermissions", "currentUser","setting","groups","currencies"]),
         
        columns() {
            return [
                {
                    label: this.$t("Name"),
                    field: "name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },

                {
                    label: this.$t("Balance"),
                    field: "balance",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Phone"),
                    field: "phone",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Type"),
                    field: "type",
                    tdClass: "text-left",
                    thClass: "text-left",
                },

                {
                    label: this.$t("group"),
                    field: "group.name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("kata_number"),
                    field: "kata_number",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Country"),
                    field: "country",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Email"),
                    field: "email",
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
        //------------- Submit Validation Create & Edit Customer
        Submit_Customer() {
            this.$refs.Create_People.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    if (!this.editmode) {
                      

                        this.Create_People();
                    } else {
                        this.Update_People();
                    }
                }
            });
        },

        //------ update Params Table
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },

        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.FetchPeoples(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.FetchPeoples(1);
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
            this.updateParams({
                sort: {
                    type: params[0].type,
                    field: params[0].field,
                },
            });
            this.FetchPeoples(this.serverParams.page);
        },

        //------ Event Search
        onSearch(value) {
            this.search = value.searchTerm;
            this.FetchPeoples(this.serverParams.page);
        },

        //------ Event Validation State
        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },

        //------ Reset Filter
        Reset_Filter() {
            this.search = "";
            
            this.Filter.type = "",
            this.Filter.group = "";
            this.Filter.accountType = "";
            this.Filter.name = "";
            this.Filter.phone = "";
            this.Filter.email = "";

            this.FetchPeoples(this.serverParams.page);
        },

        //------ Toast
        makeToast(variant, msg, title) {
            this.$root.$bvToast.toast(msg, {
                title: title,
                variant: variant,
                solid: true,
            });
        },

        //--------------------------------- Customers PDF -------------------------------\\
        clients_PDF() {

            generatePDF({
                columns: this.columns,
                excludeColumns : ['actions','type','group.name','kata_number','country','email'],
                rows: this.selectedIds.length > 0 ? this.peoples.filter((row) => this.selectedIds.includes(row.id)) : this.peoples, 
                vm : this,
                title : this.$t("CustomerManagement"),
            });
        },

        //--------------------------------------- Get All peoples -------------------------------\\
        FetchPeoples(page) {
            // Start the progress bar.

            var paginate = this.limit === -1 ? 0 : 1;

           
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get( "people?paginate=" + paginate + 
                "&page=" + page + 
                "&name=" + this.Filter.name +
                "&group_id="+ (this.Filter.group || "") +
                "&accountType=" + (this.Filter.accountType || "") +
                        "&phone=" + this.Filter.phone +
                        "&email=" + this.Filter.email +
                        "&SortField=" + this.serverParams.sort.field +
                        "&SortType=" + this.serverParams.sort.type +
                        "&search=" + this.search +
                        "&per_page=" + this.limit
                ,
                {
                    headers: {
                        "Content-Type": "application/json",
                    },
                    params: {
                        "type": this.Filter.type == null || this.Filter.type == '' ? ['customer', 'supplier','cargo'] : this.Filter.type,
                    }
                }

                )
                .then((response) => {
                    console.log(response.data, "response stakholders");
  
                    this.peoples = response.data.data;
                    this.totalRows = response.data.meta.total;
                   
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

        //----------------------------------- Show import people -------------------------------\\
        Show_import_clients() {
            this.$bvModal.show("importClients");
        },

        //------------------------------ Event Import peoples -------------------------------\\
        onFileSelected(e) {
            this.import_clients = "";
            let file = e.target.files[0];
            let errorFilesize;

            if (file["size"] < 1048576) {
                // 1 mega = 1,048,576 Bytes
                errorFilesize = false;
            } else {
                this.makeToast(
                    "danger",
                    this.$t("file_size_must_be_less_than_1_mega"),
                    this.$t("Failed")
                );
            }

            if (errorFilesize === false) {
                this.import_clients = file;
            }
        },

        //----------------------------------------Submit  import peoples-----------------\\
        Submit_import() {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            var self = this;
            self.ImportProcessing = true;
            self.data.append("peoples", self.import_clients);
            axios
                .post("peoples/import/csv", self.data)
                .then((response) => {
                    self.ImportProcessing = false;
                    if (response.data.status === true) {
                        this.makeToast(
                            "success",
                            this.$t("Successfully_Imported"),
                            this.$t("Success")
                        );
                        Fire.$emit("Event_import");
                    } else if (response.data.status === false) {
                        this.makeToast(
                            "danger",
                            this.$t("field_must_be_in_csv_format"),
                            this.$t("Failed")
                        );
                    }
                    // Complete the animation of theprogress bar.
                    NProgress.done();
                })
                .catch((error) => {
                    self.ImportProcessing = false;
                    NProgress.done();
                    this.makeToast(
                        "danger",
                        this.$t("Please_follow_the_import_instructions"),
                        this.$t("Failed")
                    );
                });
        },

        //----------------------------------- Show Details people -------------------------------\\
        showDetails(people) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.people = people;
            Fire.$emit("Get_Details_customers");
        },

        //------------------------------ Show Modal (create people) -------------------------------\\
        New_People() {
            this.reset_Form();
            this.editmode = false;
            this.$bvModal.show("New_People");
        },

        //------------------------------ Show Modal (Edit people) -------------------------------\\
        Edit_People(people) {
            // this.FetchPeoples(this.serverParams.page);
            this.reset_Form();
            this.people = people;
            this.editmode = true;
            this.$bvModal.show("New_People");
        },

        //---------------------------------------- Create new people -------------------------------\\
        Create_People() {
            this.SubmitProcessing = true;
            axios
                .post("people", {
                    name: this.people.name,
                    email: this.people.email,
                    phone: this.people.phone,
                    company_name: this.people.company_name,
                    type: this.people.type,
                    group_id : this.people.group.id,
                    country: this.people.country,
                    city: this.people.city,
                    address: this.people.address,
                    kata_number: this.people.kata_number,
                    tazkiraNo: this.people.TazkiraNumber,
                    previous_address: this.people.previousAddress,
                    account_name: this.people.account_name,
                    currency_id: this.people.currency_id,
                    amount: this.people.amount,
                    debit_or_credit: this.people.debit_or_credit&&this.people.debit_or_credit.value?this.people.debit_or_credit.value: "PayMoney",
                })
                .then((response) => {
                 
                    Fire.$emit("Event_Customer");

                    this.makeToast(
                        "success",
                        this.$t("Create.TitleCustomer"),
                        this.$t("Success")
                    );
                    this.SubmitProcessing = false;
                })
                .catch((error) => {
               
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                    this.SubmitProcessing = false;
                });
        },

        //----------------------------------- Update people -------------------------------\\
        Update_People() {
            this.SubmitProcessing = true;
            axios
                .put("people/" + this.people.id, {
                    name: this.people.name,
                    email: this.people.email,
                    type: this.people.type,
                    group_id : this.people.group.id,
                    phone: this.people.phone,
                    company_name: this.people.company_name,
                    country: this.people.country,
                    city: this.people.city,
                    address: this.people.address,
                    kata_number: this.people.kata_number,
                    tazkiraNo: this.people.TazkiraNumber,
                    previous_address: this.people.previousAddress,
                })
                .then((response) => {
                    Fire.$emit("Event_Customer");
               
                    this.makeToast(
                        "success",
                        this.$t("Update.TitleCustomer"),
                        this.$t("Success")
                    );
                    this.SubmitProcessing = false;
                })
                .catch((error) => {
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                    this.SubmitProcessing = false;
                });
        },

        //-------------------------------- Reset Form -------------------------------\\
        reset_Form() {
            this.people = {
                id: "",
                name: "",
                email: "",
                type: "customer",
                group: "",
                phone: "",
                country: "",
                company_name: "",
                city: "",
                address: "",
                kata_number: "",
            };
        },

        //------------------------------- Remove people -------------------------------\\
        Remove_People(id) {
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
                    axios
                        .delete("people/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.CustomerDeleted"),
                                "success"
                            );
                            Fire.$emit("Delete_People");
                        })
                        .catch(() => {
                            this.$swal(
                                this.$t("Delete.Failed"),
                                this.$t("Delete.ClientError"),
                                "warning"
                            );
                        });
                }
            });
        },

        //---- Delete peoples by selection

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
                        .post("delete/by_selection_stakeholder", {
                            selectedIds: this.selectedIds,
                        })
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.CustomerDeleted"),
                                "success"
                            );

                            Fire.$emit("Delete_People");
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

        Verified_paidAmount() {
           
            if (isNaN(this.payment.amount)) {
                this.payment.amount = 0;
            }
            
        },
    }, // END METHODS

    //----------------------------- Created function-------------------

    created: function () {
        this.FetchPeoples(1);

        Fire.$on("Get_Details_customers", () => {
            // Complete the animation of theprogress bar.
            setTimeout(() => NProgress.done(), 500);
            this.$bvModal.show("showDetails");
        });

        Fire.$on("Event_Customer", () => {
            console.log("Event_Customer");
            setTimeout(() => {
                this.FetchPeoples(this.serverParams.page);
                this.$bvModal.hide("New_People");
            }, 500);
        });

        Fire.$on("Delete_People", () => {
            setTimeout(() => {
                this.FetchPeoples(this.serverParams.page);
            }, 500);
        });

        Fire.$on("Event_import", () => {
            setTimeout(() => {
                this.FetchPeoples(this.serverParams.page);
                this.$bvModal.hide("importClients");
            }, 500);
        });
    },
};
</script>
