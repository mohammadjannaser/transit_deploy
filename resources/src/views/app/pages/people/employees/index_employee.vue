<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('Employees')" :folder="$t('hrm')" />

            <div class="mr-5">
                <a
                    href="https://youtu.be/JCb0E-dN87s"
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
                :rows="employees"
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
                        v-if="
                            currentUserPermissions &&
                            currentUserPermissions.includes('delete_employee')
                        "
                        class="btn btn-danger btn-sm"
                        @click="delete_by_selected()"
                    >
                        {{ $t("Del") }}
                    </button>
                </div>
                <div slot="table-actions" class="mt-2 mb-3">
                    <b-button
                        @click="Employee_PDF()"
                        size="sm"
                        variant="outline-success ripple m-1"
                    >
                        <i class="i-File-Copy"></i> PDF
                    </b-button>
                    <vue-excel-xlsx
                        class="btn btn-sm btn-outline-danger ripple m-1"
                        :data="employees"
                        :columns="columns"
                        :file-name="'employees'"
                        :file-type="'xlsx'"
                        :sheet-name="'employees'"
                    >
                        <i class="i-File-Excel"></i> EXCEL
                    </vue-excel-xlsx>
                    <router-link
                        class="btn-sm btn btn-primary ripple btn-icon m-1"
                        to="/app/people/employee_create"
                        v-if="
                            currentUserPermissions &&
                            currentUserPermissions.includes('add_employee')
                        "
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
                                        title="payslip payment"
                                        v-if="
                                            currentUserPermissions &&
                                            currentUserPermissions.includes(
                                                'payslip_payment_employee'
                                            )
                                        "
                                        @click="New_PaymentSent(props.row)"
                                    >
                                        <i
                                            class="i-Add nav-icon font-weight-bold mr-2"
                                        ></i>
                                        {{ $t("Pay_Salary") }}
                                    </b-dropdown-item>
                                </b-navbar-nav>

                                <b-dropdown-item
                                    title="generate payslip"
                                    v-if="
                                        currentUserPermissions &&
                                        currentUserPermissions.includes(
                                            'generate_payslip_employee'
                                        )
                                    "
                                    @click="New_PaymentReceived(props.row)"
                                >
                                    <i
                                        class="i-Add nav-icon font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("generate_payslip") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    v-if="
                                        currentUserPermissions &&
                                        currentUserPermissions.includes(
                                            'view_employee'
                                        )
                                    "
                                    title="Show"
                                    :to="
                                        '/app/people/employees/detail/' +
                                        props.row.id
                                    "
                                >
                                    <i
                                        class="nav-icon i-Eye font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Details") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    title="Edit"
                                    v-if="
                                        currentUserPermissions &&
                                        currentUserPermissions.includes(
                                            'edit_employee'
                                        )
                                    "
                                    :to="
                                        '/app/people/employees/edit/' +
                                        props.row.id
                                    "
                                >
                                    <i
                                        class="nav-icon i-Pen-2 font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Edit") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    title="Delete"
                                    v-if="
                                        currentUserPermissions &&
                                        currentUserPermissions.includes(
                                            'delete_employee'
                                        )
                                    "
                                    @click="Remove_Employee(props.row.id)"
                                >
                                    <i
                                        class="nav-icon i-Close-Window font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("delete") }}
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
        <!-- Salary up modal -->
        <validation-observer ref="Add_PaymentSente">
            <b-modal
                hide-footer
                size="lg"
                id="Add_PaymentSente"
                :title="$t('IPayMoney')"
            >
                <b-form @submit.prevent="Submit_Depsit">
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
                                        v-if="dateFormat === CONSTANTS.GREGORIAN"
                                        label="date"
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="date-feedback"
                                        v-model="PaymentSent.date"
                                        type="date"
                                    ></b-form-input>
                                    <!-- Hijri-Shamsi Date Picker -->
                                    <shamsi-date-picker
                                        v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                        mode="single"
                                        :column="1"
                                        v-model="PaymentSent.date"
                                        :styles="styles"
                                        locale="fa"
                                        :locale-config="localeConfigs"
                                    />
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
                                        $t('MoneyAccount') +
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
                                        v-model="PaymentSent.account_id"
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
                                        $t('StakeholderAccount') +
                                        ' ( ' +
                                        (account?.amount ?? 0) +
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
                                        @input="SelectAccount"
                                        v-model="
                                            PaymentSent.customer_account_id
                                        "
                                        :options="
                                            accounts?.map((account) => ({
                                                label: account.name,
                                                value: account.id,
                                            }))
                                        "
                                        :reduce="(label) => label.value"
                                        :placeholder="$t('PleaseSelect')"
                                    >
                                    </v-select>
                                    <b-input-group-append
                                        style="
                                            position: absolute;
                                            right: 0;
                                            top: 0;
                                        "
                                    >
                                        <b-button
                                            variant="primary"
                                            @click="New_Account()"
                                        >
                                            <span>
                                                <i class="i-Add-User"></i>
                                            </span>
                                        </b-button>
                                    </b-input-group-append>

                                    <b-form-invalid-feedback>{{
                                        errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col>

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
                                            currency || PaymentSent.currencyCode
                                        "
                                    >
                                        <b-form-input
                                            @keyup="
                                                Verified_PaymentSentAmount(
                                                    PaymentSent.amount
                                                )
                                            "
                                            label="Amount"
                                            :placeholder="$t('Amount')"
                                            v-model.number="PaymentSent.amount"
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
                        <b-col lg="12" md="12" sm="12" class="mt-3">
                            <b-form-group>
                                <b-form-checkbox v-model="pay_and_generate">
                                    {{ $t("Auto Generate Payslip") }}
                                </b-form-checkbox>
                            </b-form-group>
                        </b-col>
                        <!-- Note -->
                        <b-col lg="12" md="12" sm="12" class="mt-3">
                            <b-form-group :label="$t('Note')">
                                <b-form-textarea
                                    id="textarea"
                                    v-model="PaymentSent.description"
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
        <validation-observer ref="create_account">
            <b-modal hide-footer size="lg" id="New_Account" :title="$t('Add')">
                <b-form @submit.prevent="Submit_MoneyAccount">
                    <b-row>
                        <!--  MoneyAccount  name-->
                        <b-col lg="6" md="6" sm="12">
                            <validation-provider
                                name="account name"
                                :rules="{ required: true, min: 3 }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('AccountName') + ' ' + '*'"
                                >
                                    <b-form-input
                                        :placeholder="$t('Enter_Account_name')"
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="Name-feedback"
                                        label="Name"
                                        v-model="account.name"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="Name-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <b-col md="6">
                            <validation-provider
                                name="Currency"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('currency') + ' ' + '*'"
                                >
                                    <!-- :reduce="label => label.value" -->
                                    <v-select
                                        :placeholder="$t('Choose_Currency')"
                                        v-model="account.currency"
                                        :options="
                                            currencies.map((currency) => ({
                                                label: currency.name,
                                                value: currency.id,
                                            }))
                                        "
                                        :reduce="(currency) => currency.value"
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        @input="handleChangeCurrency"
                                        aria-describedby="currency-feedback"
                                    ></v-select>
                                    <b-form-invalid-feedback
                                        id="currency-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <b-col md="6">
                            <!-- <b-col md="6"> -->
                            <validation-provider
                                name="Amount"
                                :rules="{ required: true, max: 8 }"
                                v-slot="validationContext"
                            >
                                <!-- currencies[account.currency ?? 0].code -->
                                <b-form-group
                                    :label="$t('Initial_Amount') + ' ' + '*'"
                                >
                                    <b-input-group
                                        :append="
                                            currencies[currentCurrencyIndex]
                                                ? currencies[
                                                      currentCurrencyIndex
                                                  ].code
                                                : account.currency
                                        "
                                    >
                                        <b-form-input
                                            :placeholder="$t('Enter_Amount')"
                                            :state="
                                                getValidationState(
                                                    validationContext
                                                )
                                            "
                                            aria-describedby="amount-feedback"
                                            label="Amount"
                                            v-model="account.amount"
                                        ></b-form-input>
                                    </b-input-group>
                                    <b-form-invalid-feedback
                                        id="Rate-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <!-- v-model="" -->
                        <!-- class="mr-2" -->
                        <b-col
                            v-show="account.amount > 0"
                            lg="6"
                            md="6"
                            sm="12"
                        >
                            <validation-provider
                                name="Payment Type"
                                :rules="
                                    account.amount > 0
                                        ? { required: true }
                                        : { required: false }
                                "
                            >
                                <b-form-group
                                    slot-scope="{ valid, errors }"
                                    :label="$t('PayType') + ' *'"
                                >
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
                                        v-model="account.debit_or_credit"
                                        :options="[
                                            {
                                                label: 'Pay Money',
                                                value: 'PayMoney',
                                            },
                                            {
                                                label: 'Receive Money',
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
                            <b-button
                                variant="primary"
                                type="submit"
                                :disabled="SubmitProcessing"
                                >{{ $t("submit") }}</b-button
                            >
                            <div v-once class="typo__p" v-if="SubmitProcessing">
                                <div
                                    class="spinner sm spinner-primary mt-3"
                                ></div>
                            </div>
                        </b-col>
                    </b-row>
                </b-form>
            </b-modal>
        </validation-observer>
        <validation-observer ref="Add_PaymentReceived">
            <b-modal
                hide-footer
                size="lg"
                id="Add_PaymentReceived"
                :title="$t('IReceivedMoney')"
            >
                <b-form @submit.prevent="Submit_PaymentReceived">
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
                                        v-if="dateFormat === CONSTANTS.GREGORIAN"
                                        label="date"
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="date-feedback"
                                        v-model="PaymentReceived.date"
                                        type="date"
                                    ></b-form-input>
                                    <!-- Hijri-Shamsi Date Picker -->
                                    <shamsi-date-picker
                                        v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                        mode="single"
                                        :column="1"
                                        v-model="PaymentReceived.date"
                                        :styles="styles"
                                        locale="fa"
                                        :locale-config="localeConfigs"
                                    />
                                    <b-form-invalid-feedback
                                        id="date-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>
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
                                        $t('StakeholderAccount') +
                                        ' ( ' +
                                        (account?.amount ?? 0) +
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
                                        @input="SelectAccount"
                                        v-model="
                                            PaymentReceived.customer_account_id
                                        "
                                        :options="
                                            accounts?.map((account) => ({
                                                label: account.name,
                                                value: account.id,
                                            }))
                                        "
                                        :reduce="(label) => label.value"
                                        :placeholder="$t('PleaseSelect')"
                                    >
                                    </v-select>
                                    <b-input-group-append
                                        style="
                                            position: absolute;
                                            right: 0;
                                            top: 0;
                                        "
                                    >
                                        <b-button
                                            variant="primary"
                                            @click="New_Account()"
                                        >
                                            <span>
                                                <i class="i-Add-User"></i>
                                            </span>
                                        </b-button>
                                    </b-input-group-append>

                                    <b-form-invalid-feedback>{{
                                        errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col>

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
                                            currency ||
                                            PaymentReceived.currencyCode
                                        "
                                    >
                                        <b-form-input
                                            @keyup="
                                                Verified_PaymentReceivedAmount(
                                                    PaymentReceived.amount
                                                )
                                            "
                                            label="Amount"
                                            :placeholder="$t('Amount')"
                                            v-model.number="
                                                PaymentReceived.amount
                                            "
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

                        <!-- Note -->
                        <b-col lg="12" md="12" sm="12" class="mt-3">
                            <b-form-group :label="$t('Note')">
                                <b-form-textarea
                                    id="textarea"
                                    v-model="PaymentReceived.description"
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
import "jspdf-autotable";
import { localeConfigs, styles } from "../../localeConfigs.js";
import * as CONSTANTS from './../../../../../store/constants.js';
import { generatePDF } from "../../../../../utils/pdfGenerator.js";

export default {
    metaInfo: {
        title: "Employee",
    },
    data() {
        return {
            localeConfigs: localeConfigs,
            styles: styles,
            isLoading: true,
            serverParams: {
                sort: {
                    field: "id",
                    type: "desc",
                },
                page: 1,
                perPage: 10,
            },
            moneyAccount: {},
            PaymentSent: {
                amount: "",
                people_id: "",
                account_id: "",
                moneyAccount: "",
                stakeholderAccount: "",
                customer_account_id: "",
                type: "PaySalary",
                currency_id: "",
                debit_or_credit: "PayMoney",
                description: "",
                currencyCode: "",
                date: new Date().toISOString().slice(0, 10),
            },
            PaymentReceived: {
                amount: "",
                people_id: "",
                account_id: "",
                moneyAccount: "",
                stakeholderAccount: "",
                customer_account_id: "",
                type: "GeneratePayslip",
                currency_id: "",
                debit_or_credit: "ReceiveMoney",
                description: "",
                currencyCode: "",
                date: new Date().toISOString().slice(0, 10),
            },
            pay_and_generate: false,
            calculatSalary: "",
            currentCurrencyIndex: 0,
            people_id: "",
            selectedIds: [],
            currencies: [],
            currencyCode: "",
            totalRows: "",
            type: "",
            search: "",
            limit: "10",
            Filter_username: "",
            Filter_employment_type: "",
            Filter_company: "",
            employees: [],
            companies: [],
            moneyAccounts: [],
            accounts: [],
            employeeCurrency: {},
            employeeSalary: 0,
            customerAccount: {},
            account: {
                id: "",
                name: "",
                amount: "",
                currency: 1,
                currency_id: "",
            },
        };
    },

    computed: {
        ...mapGetters(["currentUserPermissions", "currentUser", "dateFormat"]),
        CONSTANTS() {
            return CONSTANTS;
        },
        columns() {
            return [
                {
                    label: this.$t("Name"),
                    field: "name",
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
                    label: this.$t("email"),
                    field: "email",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Salary"),
                    field: "salary",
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
        //---------------------- Employee PDF -------------------------------\\
        Employee_PDF() {

            generatePDF({
                columns: this.columns, // Array of column definitions
                rows: this.employees,      // Array of row data
                title: this.$t("Employees"), // Title of the PDF
                vm : this    // Current locale
            });

        },
        makeToast(variant, msg, title) {
            this.$root.$bvToast.toast(msg, {
                title: title,
                variant: variant,
                solid: true,
            });
        },
        //------ Validate Form Submit_Depsit
        Submit_Depsit() {
            this.$refs.Add_PaymentSente.validate().then((success) => {
                if (!success) {
                    return;
                } else {
                    this.Creaet_PaymentSent();
                }
            });
        },
        Submit_PaymentReceived() {
            this.$refs.Add_PaymentReceived.validate().then((success) => {
                if (!success) {
                    return;
                } else {
                    this.Creaet_PaymentReceived();
                }
            });
        },
        Creaet_PaymentReceived() {
            this.paymentProcessing = true;
            NProgress.start();
            NProgress.set(0.1);
            axios
                .post("pay_or_generate_salary", this.PaymentReceived)
                .then((response) => {
                    this.paymentProcessing = false;
                    setTimeout(() => {
                        NProgress.done();
                        this.$bvModal.hide("Add_PaymentReceived");
                        this.Get_Employees(this.serverParams.page);
                    }, 500);

                    this.makeToast(
                        "success",
                        this.$t("generate_payslip_Successfuly_Created"),
                        this.$t("Success")
                    );
                })
                .catch((error) => {
                    this.paymentProcessing = false;
                    NProgress.done();
                });
        },
        reset_Account_Form() {
            this.account = {
                id: "",
                name: "",
                amount: "",
            };
        },
        New_PaymentReceived(data) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.people_id = data.id;
            this.PaymentReceived.people_id = data.id;
            this.Get_Account(data.id);
            this.reset_PaymentReceived_form();

            this.EditPaiementMode = false;
            // added
            setTimeout(() => {
                // Complete the animation of the  progress bar.
                NProgress.done();
                this.$bvModal.show("Add_PaymentReceived");
            }, 500);
        },
        reset_PaymentReceived_form() {
            this.PaymentSent = {
                amount: "",
                people_id: "",
                account_id: "",
                customer_account_id: "",
                type: "GeneratePayslip",
                currency_id: "",
                debit_or_credit: "ReceiveMoney",
                description: "",
                currencyCode: "",
                date: new Date().toISOString().slice(0, 10),
            };
        },
        New_Account() {
            this.reset_Account_Form();
            this.$bvModal.show("New_Account");
        },
        Submit_MoneyAccount() {
            this.$refs.create_account.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Create_Account();
                }
            });
        },
        async Create_Account() {
            this.SubmitProcessing = true;
            try {
                const response = await axios.post("peopleAccounts", {
                    name: this.account.name,
                    amount: this.account.amount,
                    currency_id: this.account.currency,
                    debit_or_credit:
                        this.account.amount > 0
                            ? this.account.debit_or_credit.value
                            : null,
                    people_id: this.people_id,
                });

                this.SubmitProcessing = false;

                // Emit event to notify other components
                Fire.$emit("Event_Acount");

                // Fetch updated account data
                this.Get_Account(this.people_id);

                // Show success toast
                this.makeToast(
                    "success",
                    this.$t("Create.TitleAccount"),
                    this.$t("Success")
                );
            } catch (error) {
                this.SubmitProcessing = false;

                // Check for 403 error
                if (error.response && error.response.status === 403) {
                    // Show specific message for 403 error
                    this.makeToast(
                        "danger",
                        this.$t("Account Already Exists"),
                        this.$t("Failed")
                    );
                } else {
                    // Show generic error message for other errors
                    this.makeToast(
                        "danger",
                        this.$t("Account Already Exists"),
                        this.$t("Failed")
                    );
                }

                // Optional: Log the error for debugging
                console.error("Error creating account:", error);
            }
        },
        New_PaymentSent(data) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            console.log("data row", data);
            this.people_id = data.id;

            this.PaymentSent.people_id = data.id;
            this.Get_Account(data.id);
            this.reset_PaymentSent_form();
            this.EditPaiementMode = false;
            // added
            setTimeout(() => {
                // Complete the animation of the  progress bar.
                NProgress.done();
                this.$bvModal.show("Add_PaymentSente");
            }, 500);
        },
        reset_PaymentSent_form() {
            this.PaymentSent = {
                amount: "",
                people_id: "",
                account_id: "",
                customer_account_id: "",
                type: "PaySalary",
                currency_id: "",
                debit_or_credit: "PayMoney",
                description: "",
                currencyCode: "",
                date: new Date().toISOString().slice(0, 10),
            };
        },
        //------ update Params Table
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },

        Verified_PaymentSentAmount() {
            if (isNaN(this.PaymentSent.amount)) {
                this.PaymentSent.amount = 0;
            }
        },
        Verified_PaymentReceivedAmount() {
            if (isNaN(this.PaymentReceived.amount)) {
                this.PaymentReceived.amount = 0;
            }
        },

        Get_Account(id) {
            axios
                .get("specificPeopleAccounts/" + id)
                .then((response) => {
                    this.accounts = response.data.data;
                })
                .catch((response) => {});
        },
        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.Get_Employees(currentPage);
            }
        },
        //---- Validation State Form
        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },
        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.Get_Employees(1);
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
            let field = "";
            if (params[0].field == "company_name") {
                field = "company_id";
            } else if (params[0].field == "department_name") {
                field = "department_id";
            } else if (params[0].field == "designation_name") {
                field = "designation_id";
            } else {
                field = params[0].field;
            }
            this.updateParams({
                sort: {
                    type: params[0].type,
                    field: field,
                },
            });
            this.Get_Employees(this.serverParams.page);
        },

        //------ Event Search
        onSearch(value) {
            this.search = value.searchTerm;
            this.Get_Employees(this.serverParams.page);
        },
        Submit_Salary() {
            this.$refs.create_salary.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Create_Salary();
                }
            });
        },
        Verified_Amount() {
            // Ensure percentage and amount are numbers, default to 0 if they are not valid
            let percentage = parseFloat(this.salary.percentage) || 0;
            let amount = parseFloat(this.salary.amount) || 0;
            let percentageAmount = 0;
            // Check if the percentage is within the valid range (0 to 100)
            if (percentage < 0 || percentage > 100) {
                // If the percentage is out of range, set it to 0 and log an error
                percentage = 0;
                this.salary.percentage = 0;
                console.error("Percentage should be between 0 and 100.");
            } else {
                // Calculate percentage of the amount
                percentageAmount = (percentage / 100) * amount;
                // Ensure employeeSalary is valid and then calculate the net salary
                this.calculatSalary =
                    (parseFloat(this.employeeSalary) || 0) + percentageAmount;
                this.salary.net_salary = this.calculatSalary;
                // Debugging logs
                console.log("Percentage:", percentage);
                console.log("Amount:", amount);
                console.log("Net Salary:", this.salary.net_salary);
            }
        },

        Creaet_PaymentSent() {
            this.paymentProcessing = true;
            NProgress.start();
            NProgress.set(0.1);
            axios
                .post("pay_or_generate_salary", this.PaymentSent)
                .then((response) => {
                    if (this.pay_and_generate) {
                        this.PaymentReceived = JSON.parse(
                            JSON.stringify(this.PaymentSent)
                        );
                        this.PaymentReceived.type = "GeneratePayslip";
                        this.PaymentReceived.debit_or_credit = "ReceiveMoney";

                        this.Creaet_PaymentReceived();
                    }
                    this.paymentProcessing = false;
                    setTimeout(() => {
                        NProgress.done();
                        this.$bvModal.hide("Add_PaymentSente");
                        this.Get_Employees(this.serverParams.page);
                    }, 500);

                    this.makeToast(
                        "success",
                        this.$t("Pay_Salary_Successfuly_Created"),
                        this.$t("Success")
                    );
                })
                .catch((error) => {
                    this.paymentProcessing = false;
                    NProgress.done();
                });
        },
        // Create_Salary() {
        //     this.SubmitProcessing = true;

        //     axios
        //         .post("payslipPayments", {
        //             employee: this.salary.employee,
        //             net_salary: this.salary.net_salary,
        //             type: this.salary.type,
        //             percentage: this.salary.percentage,
        //             amount: this.salary.amount,
        //             date: this.salary.date,
        //             money_account_id: this.salary.money_account_id,
        //             notes: this.salary.notes,
        //             currency: this.salary.currency,
        //         })
        //         .then((response) => {
        //             this.SubmitProcessing = false;
        //             Fire.$emit("Add_PaymentSente");

        //             this.makeToast(
        //                 "success",
        //                 this.$t("Pay_Salary_Successfuly_Created"),
        //                 this.$t("Success")
        //             );
        //         })
        //         .catch((error) => {
        //             this.SubmitProcessing = false;
        //             this.makeToast(
        //                 "danger",
        //                 this.$t("InvalidData"),
        //                 this.$t("Failed")
        //             );
        //         });
        // },

        //--------------------------- reset Form ----------------\\

        reset_Form() {
            this.salary = {
                id: "",
                employee: "",
                amount: "",
                type: "Fix Salary",
                // money_account: "",
                percentage: "",
                net_salary: "",
                notes: "",
                date: new Date().toISOString().slice(0, 10), // Default to today's date
                currency: "",
                currencyCode: "",
            };
            this.type = "Fix Salary";
        },
        SelectType(selected) {
            this.type = null;
            console.log("Selected Payment Type:", selected);
            if (selected === "Fix Salary") {
                this.salary.type = selected;
                this.salary.amount = null;
                this.salary.percentage = null;
                this.Verified_Amount();
            } else {
                this.salary.type = selected;
            }
            this.type = selected;
        },
        SelectPayment(index) {
            this.moneyAccount =
                this.moneyAccounts[
                    this.moneyAccounts.findIndex((i) => i.id === index)
                ];
            this.PaymentSent.currency_id = this.moneyAccount.currency_id;
            this.PaymentSent.people_id = this.people_id;
            this.PaymentSent.moneyAccount = this.moneyAccount;
        },
        SelectAccount(index) {
            this.account =
                this.accounts[this.accounts.findIndex((i) => i.id === index)];
            this.PaymentReceived.currency_id = this.account.currency_id;
            this.PaymentReceived.people_id = this.people_id;
            this.PaymentSent.stakeholderAccount = this.account;
            this.PaymentReceived.stakeholderAccount = this.account;
            console.log("account", this.account);
        },
        //------ Reset Filter
        Reset_Filter() {
            this.search = "";
            this.Filter_username = "";
            this.Filter_employment_type = "";
            this.Filter_company = "";
            this.Get_Employees(this.serverParams.page);
        },

        // Simply replaces null values with strings=''
        setToStrings() {
            if (this.Filter_employment_type === null) {
                this.Filter_employment_type = "";
            } else if (this.Filter_company === null) {
                this.Filter_company = "";
            }
        },

        //------------------------------------------------ Get All Expense -------------------------------\\
        Get_Employees(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.setToStrings();
            axios
                .get(
                    "employees?page=" +
                        page +
                        "&search=" +
                        this.search +
                        "&limit=" +
                        this.limit
                )
                .then((response) => {
                    this.employees = response.data.data;
                    this.totalRows = response.data.totalRows;
                    this.moneyAccounts =
                        response.data.additionalData.moneyAccounts;
                    this.accounts = response.data.additionalData.accounts;
                    this.currencies = response.data.additionalData.currencies;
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

        //------------------------------- Remove Employee -------------------------\\

        Remove_Employee(id) {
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
                        .delete("employees/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Deleted_in_successfully"),
                                "success"
                            );
                            Fire.$emit("Delete_Employee");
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

        //---- Delete Expense by selection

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
                        .post("employees/delete/by_selection", {
                            selectedIds: this.selectedIds,
                        })
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Deleted_in_successfully"),
                                "success"
                            );

                            Fire.$emit("Delete_Employee");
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

    //----------------------------- Created function-------------------
    created: function () {
        this.Get_Employees(1);

        Fire.$on("Event_Acount", () => {
            setTimeout(() => {
                this.$bvModal.hide("New_Account");
            }, 500);
        });
        Fire.$on("Delete_Employee", () => {
            setTimeout(() => {
                // Complete the animation of theprogress bar.
                NProgress.done();
                this.Get_Employees(this.serverParams.page);
            }, 500);
        });
        Fire.$on("Event_Salary", () => {
            setTimeout(() => {
                this.Get_Employees(this.serverParams.page);
                this.$bvModal.hide("Add_PaymentSente");
            }, 500);
        });
    },
};
</script>
