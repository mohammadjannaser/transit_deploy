<template>
    <div class="main-content">

        <div class="d-flex justify-content-between">
                <breadcumb :page="$t('MoneyAccount')" :folder="$t('Settings')" />

        <div class="mr-5">
                <a href="https://youtu.be/K_86fxwnNbo"  target="_blank" v-text="$t('Tutorial')"></a>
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
                :search-options="{
                    enabled: true,
                    placeholder: 'search table',
                }"
                :totalRows="totalRows"
                :rows="processedData"
                @on-page-change="onPageChange"
                @on-per-page-change="onPerPageChange"
                @on-sort-change="onSortChange"
                @on-search="onSearch"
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
                styleClass="table-hover tableOne vgt-table"
            >
                <!-- <div slot="selected-row-actions">
                    <button
                        class="btn btn-danger btn-sm"
                        @click="delete_by_selected()"
                    >
                        {{ $t("Del") }}
                    </button>
                </div> -->
                <div slot="table-actions" class="mt-2 mb-3">
                    <b-button
                        v-if="
                            currentUserPermissions &&
                            currentUserPermissions.includes(
                                'Money_Transfer_add'
                            )
                        "
                        @click="New_Exchange()"
                        class="btn-rounded"
                        variant="btn btn-primary btn-icon m-1"
                    >
                        <i class="i-Add"></i>
                        {{ $t("MoneyTransfer") }}
                    </b-button>

                    <b-button
                        v-if="
                            currentUserPermissions &&
                            currentUserPermissions.includes('MoneyAccount_add')
                        "
                        @click="New_MoneyAccount()"
                        class="btn-rounded"
                        variant="btn btn-primary btn-icon m-1"
                    >
                        <i class="i-Add"></i>
                        {{ $t("Add") }}
                    </b-button>
                </div>

                <template slot="table-row" slot-scope="props">
                    <span v-if="props.column.field == 'actions'">
                        <a
                            @click="Edit_MoneyAccount(props.row)"
                            title="Edit"
                            v-b-tooltip.hover
                        >
                            <i class="i-Edit text-25 text-success"></i>
                        </a>


                        <router-link
                            title="Report"
                            :to="'/app/reports/moneyAccountReport/' + props.row.id"
                        >
                            <i class="i-Eye text-25 text-info"></i>
                        </router-link>
                        <!-- <a

                            title="Delete"
                            v-b-tooltip.hover
                            @click="Remove_MoneyAccount(props.row.id)"
                        >
                            <i class="i-Close-Window text-25 text-danger"></i>
                        </a> -->
                    </span>
                </template>
            </vue-good-table>
        </b-card>


        <validation-observer ref="create_account">
            <b-modal
                hide-footer
                size="lg"
                id="New_MoneyAccount"
                :title="editmode ? $t('Edit') : $t('Add')"
            >
                <b-form @submit.prevent="Submit_MoneyAccount">
                    <b-row>
                        <!--  MoneyAccount name -->
                        <b-col md="12">
                            <validation-provider
                                name="account name"
                                :rules="{ required: true, min: 3 }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('AccountName') + ' ' + '*'">
                                    <b-form-input
                                        :placeholder="$t('Enter_MoneyAccount_name')"
                                        :state="getValidationState(validationContext)"
                                        aria-describedby="Name-feedback"
                                        label="Name"
                                        v-model="account.name"
                                        :readonly="false"
                                    ></b-form-input>
                                    <b-form-invalid-feedback id="Name-feedback">
                                        {{ validationContext.errors[0] }}
                                    </b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <!-- Account Amount -->
                        <b-col md="6">
                            <validation-provider
                                name="Amount"
                                :rules="!editmode ? { required: true, max: 8 } : ''"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('Initial_Amount') + ' ' + '*'">
                                    <b-input-group
                                        :append="
                                            currencies[currentCurrencyIndex]
                                                ? currencies[currentCurrencyIndex].code
                                                : account.currency
                                        "
                                    >
                                        <b-form-input
                                            :placeholder="$t('Enter_Amount')"
                                            :state="getValidationState(validationContext)"
                                            aria-describedby="amount-feedback"
                                            label="Amount"
                                            v-model="account.amount"
                                         
                                        ></b-form-input>
                                    </b-input-group>
                                    <b-form-invalid-feedback id="Rate-feedback">
                                        {{ validationContext.errors[0] }}
                                    </b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <!-- Currency -->
                        <b-col md="6">
                            <validation-provider
                                name="Currency"
                                :rules="!editmode?{ required: true }:''"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('currency') + ' ' + '*'">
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
                                        :state="getValidationState(validationContext)"
                                        @input="handleChangeCurrency"
                                        :disabled="editmode"
                                        aria-describedby="currency-feedback"
                                    ></v-select>
                                    <b-form-invalid-feedback id="currency-feedback">
                                        {{ validationContext.errors[0] }}
                                    </b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <!-- Submit Button -->
                        <b-col md="12" class="mt-3">
                            <b-button
                                variant="primary"
                                type="submit"
                                :disabled="SubmitProcessing"
                            >
                                {{ $t("submit") }}
                            </b-button>
                            <div v-once class="typo__p" v-if="SubmitProcessing">
                                <div class="spinner sm spinner-primary mt-3"></div>
                            </div>
                        </b-col>
                    </b-row>
                </b-form>
            </b-modal>
        </validation-observer>


        <!-- exchange start here -->

        <validation-observer ref="Create_Exchange">
            <b-modal
                hide-footer
                size="lg"
                id="New_Exchange"
                :title="$t('MoneyTransfer')"
            >
                <b-form @submit.prevent="Submit_Exchange">
                    <b-row>
                        <!-- date  -->
                        <b-col md="12">
                            <validation-provider
                                name="date"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('date') + ' ' + '*'">
                                    <b-form-input
                                    v-if="dateFormat === CONSTANTS.GREGORIAN"
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="date-feedback"
                                        type="date"
                                        v-model="date"
                                    ></b-form-input>
                                     <!-- Hijri-Shamsi Date Picker -->
                                     <shamsi-date-picker
                                                v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                                mode="single"
                                                :column="1"
                                                v-model="date"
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
                                name="MoneyAccount"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('FromMoneyAccount') + ' ' + '*'"
                                >
                                    <!-- :reduce="label => label.value" -->
                                    <v-select
                                        :placeholder="$t('Choose_MoneyAccount')"
                                        v-model="fromAccount.id"
                                        :options="
                                            moneyAccounts.map((account) => ({
                                                label: account.name,
                                                value: account.id,
                                                currency: account.currency, // Include currency property
                                            }))
                                        "
                                        :reduce="(account) => account.value"
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="currency-feedback"
                                        @input="handleChangefromAccount"
                                    ></v-select>

                                    <!-- @input="handleChangeCurrency" -->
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
                            <validation-provider
                                name="MoneyAccount"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('ToMoneyAccount') + ' ' + '*'"
                                >
                                    <!-- :reduce="label => label.value" -->
                                    <v-select
                                        :placeholder="$t('Choose_MoneyAccount')"
                                        v-model="accountTwo.id"

                                        :options="
                                            moneyAccounts
                                                .filter(
                                                    (account) =>
                                                        account.id !==
                                                        fromAccount.id
                                                )
                                                .map((account) => ({
                                                    label: account.name,
                                                    value: account.id,
                                                    currency: account.currency, // Include currency property
                                                }))
                                        "
                                        :reduce="(account) => account.value"
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="currency-feedback"
                                        @input="handleChangeAccountTwo"
                                    ></v-select>

                                    <!-- @input="handleChangeCurrency" -->
                                    <b-form-invalid-feedback
                                        id="currency-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <!-- v-model="" -->
                        <!-- class="mr-2" -->
                        <!-- account -->
                        <b-col md="6">
                            <!-- <b-col md="6"> -->
                            <validation-provider
                                name="Amount"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <!-- currencies[account.currency ?? 0].code -->
                                <b-form-group :label="$t('Amount') + ' ' + '*'">
                                    <b-input-group
                                        :append="
                                            fromAccount.currency === ''
                                                ? 'USD'
                                                : fromAccount.currency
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
                                            v-model="fromAccount.amount"
                                            @input="
                                                transferAmount(
                                                    fromAccount.amount,
                                                    fromAccount.rate,
                                                    accountTwo.rate
                                                )
                                            "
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

                        <b-col md="6">
                            <!-- <b-col md="6"> -->
                            <validation-provider
                                name="Amount"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <!-- currencies[account.currency ?? 0].code -->
                                <b-form-group :label="$t('Amount') + ' ' + '*'">
                                    <b-input-group
                                        :append="
                                            accountTwo.currency === ''
                                                ? 'USD'
                                                : accountTwo.currency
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
                                            v-model="accountTwo.amount"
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
                        <!-- Note -->
                        <b-col lg="12" md="12" sm="12">
                            <b-form-group
                                :label="$t('Please_provide_any_details')"
                            >
                                <b-form-textarea
                                    id="textarea"
                                    v-model="notes"
                                    rows="3"
                                    max-rows="6"
                                ></b-form-textarea>
                            </b-form-group>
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

        <!-- exchange end here -->
    </div>
</template>

<script>
import { mapGetters } from "vuex";
import NProgress from "nprogress";
import { localeConfigs,styles } from "../localeConfigs";
import * as CONSTANTS from './../../../../store/constants.js';;
export default {
    metaInfo: {
        title: "Money Account",
    },
    data() {
        return {
            localeConfigs:localeConfigs,
            styles:styles,
            isLoading: true,
            SubmitProcessing: false,
            serverParams: {
                columnFilters: {},
                sort: {
                    field: "id",
                    type: "desc",
                },
                page: 1,
                perPage: 10,
            },
            selectedIds: [],
            totalRows: "",

            currencies: [],
            search: "",
            limit: "10",
            moneyAccounts: [],
            editmode: false,
            currentCurrencyIndex: 0,

            notes: "",
            date: new Date().toISOString().slice(0, 10),

            account: {
                id: "",
                name: "",
                amount: "",
                currency: 1,
                currency_id: "",
            },

            fromAccount: {
                id: "",
                amount: "",
                currency: "",
                rate: "",
            },
            accountTwo: {
                id: "",
                amount: "",
                currency: "",
                rate: "",
            },
        };
    },
    computed: {
        processedData() {
            // (${row.currency})
            return this.moneyAccounts.map((row) => ({
                ...row,
                amountWithCurrency: `${row.amount}  (${row.currency})`,
            }));
        },
        ...mapGetters(["currentUserPermissions", "currentUser","dateFormat"]),
        CONSTANTS() {
            return CONSTANTS;
        },
        columns() {
            return [
                {
                    label: this.$t("AccountName"),
                    field: "name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Amount"),
                    field: "amountWithCode",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("currency"),
                    field: "currency",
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
        handleChangeCurrency() {
            // [this.account.currentCurrencyIndex]
            const index = this.currencies.findIndex(
                (currency) => currency.id === this.account.currency
            );
            this.currentCurrencyIndex = index;
            // Now 'index' contains the index of the currency, or -1 if not found
        },
        handleChangefromAccount(account) {
            const MoneyAccountId = account;
            let newAccount = this.moneyAccounts.filter(
                (account) => account.id === MoneyAccountId
            );
            this.fromAccount.currency = newAccount[0].currency;
            this.fromAccount.rate = newAccount[0].rate;
            console.log(this.fromAccount);
        },

        handleChangeAccountTwo(account) {
            const MoneyAccountId = account;
            let newAccount = this.moneyAccounts.filter(
                (account) => account.id === MoneyAccountId
            );
            this.accountTwo.currency = newAccount[0].currency;
            this.accountTwo.rate = newAccount[0].rate;
            console.log(newAccount);
        },
        transferAmount(amount, sourceCurrencyRate, destinationCurrencyRate) {
            console.log(amount, sourceCurrencyRate, destinationCurrencyRate);
            // If source and destination currencies are the same or both rates are 1
            if (
                sourceCurrencyRate === destinationCurrencyRate ||
                (sourceCurrencyRate === 1 && destinationCurrencyRate === 1)
            ) {
                this.accountTwo.amount = amount;
            } // If source currency is base currency but destination currency isn't

            if (sourceCurrencyRate === 1) {
                this.accountTwo.amount = amount * destinationCurrencyRate;
            } // If destination currency is base currency but source currency isn't

            if (destinationCurrencyRate === 1) {
                this.accountTwo.amount = amount / sourceCurrencyRate;
            } // If source and destination currencies are different

            const amountInBase = amount / sourceCurrencyRate;
            this.accountTwo.amount = amountInBase * destinationCurrencyRate;
        },
        //---- update Params Table
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },

        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.Get_MoneyAccount(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.Get_MoneyAccount(1);
            }
        },

        //---- Event Select Rows
        selectionChanged({ selectedRows }) {
            this.selectedIds = [];
            selectedRows.forEach((row, index) => {
                this.selectedIds.push(row.id);
            });
        },

        //---- Event on SortChange
        onSortChange(params) {
            this.updateParams({
                sort: {
                    type: params[0].type,
                    field: params[0].field,
                },
            });
            this.Get_MoneyAccount(this.serverParams.page);
        },

        //---- Event on Search
        onSearch(value) {
            this.search = value.searchTerm;
            this.Get_MoneyAccount(this.serverParams.page);
        },

        //---- Validation State Form
        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },

        //------------- Submit Validation Create & Edit Currency
        Submit_MoneyAccount() {
            this.$refs.create_account.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    if (!this.editmode) {
                        this.Create_moneyAccount();
                    } else {
                        this.Update_MoneyAccount();
                    }
                }
            });
        },

        Submit_Exchange() {
            this.$refs.Create_Exchange.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.SubmitProcessing = true;

                    axios
                        .post("moneyTransfers", {
                            fromAccount: this.fromAccount,
                            toAccount: this.accountTwo,
                            notes: this.notes,
                            date: this.date,
                        })
                        .then((response) => {
                            this.SubmitProcessing = false;
                            Fire.$emit("Event_MoneyExchange");

                            this.makeToast(
                                "success",
                                this.$t("Create.TitleMoneyAccount"),
                                this.$t("Success")
                            );
                        })
                        .catch((error) => {
                            this.SubmitProcessing = false;

                            this.makeToast(
                                "danger",
                                this.$t("InvalidData"),
                                this.$t("Failed")
                            );
                        });
                }
            });
        },

        //------ Toast
        makeToast(variant, msg, title) {
            this.$root.$bvToast.toast(msg, {
                title: title,
                variant: variant,
                solid: true,
            });
        },

        //------------------------------ Modal (create Currency) -------------------------------\\
        New_MoneyAccount() {
            this.reset_Form();
            this.editmode = false;
            this.$bvModal.show("New_MoneyAccount");
        },

        // ----------------------------- Modal (Create Exchanges) -----------------------------\\
        New_Exchange() {
            this.$bvModal.show("New_Exchange");
        },

        //------------------------------ Modal (Update Currency) -------------------------------\\
        Edit_MoneyAccount(account) {
            // console.log(account);
            // this.Get_MoneyAccount(this.serverParams.page);
            this.reset_Form();
            this.account = account;
            const index = this.currencies.findIndex(
                (currency) => currency.id === this.account.currency_id
            );

            this.currentCurrencyIndex = index;

            this.editmode = true;

            this.$bvModal.show("New_MoneyAccount");
        },

        //--------------------------Get ALL moneyAccounts ---------------------------\\

        Get_MoneyAccount(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get(
                    // "money_accounts")
                    "money_accounts?page=" +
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
                    console.log(response.data.money_accounts);
                    this.moneyAccounts = response.data.money_accounts;
                    this.currencies = response.data.currencies;
                    this.totalRows = 10;
                    this.currentCurrencyIndex = 0;

                    // console.log(this.moneyAccounts);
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

        //----------------------------------Create new currency ----------------\\
        Create_moneyAccount() {
            this.SubmitProcessing = true;
            axios
                .post("money_accounts", {
                    name: this.account.name,
                    amount: this.account.amount,
                    currency_id: this.account.currency,
                    updateMode: this.editmode,
                })
                .then((response) => {
                    this.SubmitProcessing = false;
                    Fire.$emit("Event_MoneyAccount");

                    this.makeToast(
                        "success",
                        this.$t("Create.TitleMoneyAccount"),
                        this.$t("Success")
                    );
                })
                .catch((error) => {
                    this.SubmitProcessing = false;

                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                });
        },

        //---------------------------------- Update Currency ----------------\\
        Update_MoneyAccount() {
            this.SubmitProcessing = true;
            // console.log();
            axios
                .put("money_accounts/" + this.account.id, {
                    name: this.account.name,
                    amount: this.account.amount,
                    currency_id: this.account.currency_id,
                    updateMode: this.editmode,
                })
                .then((response) => {
                    this.SubmitProcessing = false;
                    Fire.$emit("Event_MoneyAccount");

                    this.makeToast(
                        "success",
                        this.$t("Update.TitleMoneyAccount"),
                        this.$t("Success")
                    );
                })
                .catch((error) => {
                    this.SubmitProcessing = false;
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                });
        },

        //--------------------------- reset Form ----------------\\

        reset_Form() {
            this.account = {
                id: "",
                name: "",
                amount: "",
            };
        },

        //--------------------------- Remove Money Account----------------\\
        Remove_MoneyAccount(id) {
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
                        .delete("money_accounts/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.TitleMoneyAccount"),
                                "success"
                            );

                            Fire.$emit("Delete_MoneyAccount");
                        })
                        .catch(() => {
                            this.$swal(
                                this.$t("Delete.Failed"),
                                this.$t("Delete.Therewassomethingwronge"),
                                "warning"
                            );
                        });
                }
            });
        },

        //---- Delete currency by selection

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
                        .post("money_accounts/delete/by_selection", {
                            selectedIds: this.selectedIds,
                        })
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.TitleMoneyAccount"),
                                "success"
                            );

                            Fire.$emit("Delete_MoneyAccount");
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
    }, //end Methods

    //----------------------------- Created function-------------------

    created: function () {
        this.Get_MoneyAccount(1);

        Fire.$on("Event_MoneyAccount", () => {
            setTimeout(() => {
                this.Get_MoneyAccount(this.serverParams.page);
                this.$bvModal.hide("New_MoneyAccount");
            }, 500);
        });

        Fire.$on("Delete_MoneyAccount", () => {
            setTimeout(() => {
                this.Get_MoneyAccount(this.serverParams.page);
            }, 500);
        });

        Fire.$on("Event_MoneyExchange", () => {
            setTimeout(() => {
                this.Get_MoneyAccount(this.serverParams.page);
                this.$bvModal.hide("New_Exchange");
            }, 500);
        });
    },
};
</script>
