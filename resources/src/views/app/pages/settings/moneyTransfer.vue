<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('MoneyAccountStatementReport')" :folder="$t('Settings')" />
            <div class="mr-5">
                <a href="https://youtu.be/4ISzHPmgOqQ" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div v-if="isLoading" class="loading_page spinner spinner-primary mr-3"></div>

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
                        v-if="
                            currentUserPermissions &&
                            currentUserPermissions.includes('Money_Transfer_add')
                        "
                        @click="New_MoneyTransfer"
                        class="btn-rounded"
                        variant="btn btn-primary btn-icon m-1"
                    >
                        <i class="i-Add"></i>
                        {{ $t("Add") }}
                    </b-button>
                </div>

                <template slot="table-row" slot-scope="props">
                    <span v-if="props.column.field == 'actions'">
                        <a @click="Edit_MoneyTransfer(props.row)"
                            title="Edit"
                            v-b-tooltip.hover
                        >
                            <i class="i-Edit text-25 text-success"></i>
                        </a>
                        <a
                            title="Delete"
                            v-b-tooltip.hover
                            @click="Remove_MoneyTransfer(props.row.id)"
                        >
                            <i class="i-Close-Window text-25 text-danger"></i>
                        </a>
                    </span>
                </template>
            </vue-good-table>
        </b-card>

        <b-sidebar
            id="sidebar-right"
            :title="$t('Filter')"
            bg-variant="white"
            right
            shadow
        >
            <div class="px-3 py-2">
                <b-row>
                    <!-- account  -->
                    <b-col md="12">
                        <b-form-group :label="$t('From_Account')">
                            <v-select
                                :reduce="(label) => label.value"
                                :placeholder="$t('choose_from_account')"
                                v-model="filter_fromAccount"
                                :options="
                                    auth_money_accounts.map((money_account) => ({
                                        label: money_account.name,
                                        value: money_account.id,
                                    }))
                                "
                            />
                        </b-form-group>
                    </b-col>

                    <b-col md="12">
                        <b-form-group :label="$t('To_Account')">
                            <v-select
                                :reduce="(label) => label.value"
                                :placeholder="$t('choose_to_account')"
                                v-model="filter_toAccount"
                                :options="
                                    moneyAccounts.map((money_account) => ({
                                        label: money_account.name,
                                        value: money_account.id,
                                    }))
                                "
                            />
                        </b-form-group>
                    </b-col>

                    <b-col md="6" sm="12">
                        <b-button
                            @click="Get_MoneyTransfer(serverParams.page)"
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


        <validation-observer ref="New_MoneyTransfer">
            <b-modal
                hide-footer
                size="lg"
                id="money_transfer_modal"
                :title="editmode ? $t('Edit') : $t('Add')">

            
                <b-form @submit.prevent="Submit_MoneyTransfer">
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
                                        :disabled="editmode ? true : false"
                                        :options="
                                            auth_money_accounts.map((account) => ({
                                                label: account.name,
                                                value: account.id,
                                                currency: account.currency, // Include currency property
                                                rate: account.rate, // Include currency property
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
                                    <v-select
                                        :placeholder="$t('Choose_MoneyAccount')"
                                        v-model="accountTwo.id"
                                        :disabled="editmode ? true : false"
                                        :options="
                                            moneyAccounts
                                                .filter((account) => account.id !== fromAccount.id)
                                                .map((account) => ({
                                                    label: account.name,
                                                    value: account.id,
                                                    rate: account.rate,
                                                    currency: account.currency,
                                                }))
                                        "
                                        :reduce="(account) => account.value"
                                        :state="getValidationState(validationContext)"
                                        aria-describedby="currency-feedback"
                                        @input="handleChangeAccountTwo"
                                    ></v-select>

                                    <!-- @input="handleChangeCurrency" -->
                                    <b-form-invalid-feedback id="currency-feedback">
                                        {{validationContext.errors[0]}}
                                    </b-form-invalid-feedback>

                                </b-form-group>
                            </validation-provider>
                        </b-col>
                    
                        <!-- account -->
                        <b-col md="6">
                            <!-- <b-col md="6"> -->
                            <validation-provider
                                name="Amount"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('Amount') + ' ' + '*'">
                                    <b-input-group
                                        :append="fromAccount.currency === '' ? 'USD' : fromAccount.currency"
                                    >
                                        <b-form-input
                                            :placeholder="$t('Enter_Amount')"
                                            :state="getValidationState(validationContext)"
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
                                    <b-form-invalid-feedback id="Rate-feedback">
                                        {{validationContext.errors[0]}}
                                    </b-form-invalid-feedback>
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
    </div>
</template>

<script>
import { mapGetters } from "vuex";
import NProgress from "nprogress";
import { localeConfigs, styles } from "../localeConfigs";
import * as CONSTANTS from './../../../../store/constants.js';;
export default {
   
    metaInfo: {
        title: "Currency",
    },
    data() {
        return {
            localeConfigs: localeConfigs,
            styles: styles,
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
            date: new Date().toISOString().slice(0, 10),
            limit: "10",
            moneyAccounts: [],
            auth_money_accounts : [],
            moneyTransfer: [],
            editmode: false,
            currentCurrencyIndex: 0,
            acountId: 0,
            toAccountRate: 0,
            filter_fromAccount:'',
            filter_toAccount:'',
            notes: "",
            account: {
                id: "",
            },

            fromAccount: {
                id: "",
                amount: "",
                rate: "",
                currency: "",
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
            return this.moneyTransfer.map((row) => ({
                ...row,
                amountWithCurrency1: `${row.from_account_amount} (${row.from_account_currency})`,
                amountWithCurrency2: `${row.to_account_amount} (${row.to_account_currency})`,
            }));
        },

        ...mapGetters(["currentUserPermissions", "currentUser","dateFormat"]),
        CONSTANTS() {
            return CONSTANTS;
        },
        columns() {
            return [
                {
                    label: this.$t("date"),
                    field: "display_date",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("From Account"),
                    field: "from_account.name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("To Account"),
                    field: "to_account.name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("From Amount"),
                    field: "amountWithCurrency1",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("To Amount"),
                    field: "amountWithCurrency2",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Discritpion"),
                    field: "notes",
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
        Reset_Filter() {

            this.filter_fromAccount = "";
            this.filter_toAccount = "";

            this.Get_MoneyTransfer(this.serverParams.page);
        },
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
                this.Get_MoneyTransfer(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.Get_MoneyTransfer(1);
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
            this.Get_MoneyTransfer(this.serverParams.page);
        },

        //---- Event on Search
        onSearch(value) {
            this.search = value.searchTerm;
            this.Get_MoneyTransfer(this.serverParams.page);
        },

        //---- Validation State Form
        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },

        //------------- Submit Validation Create & Edit Currency
        Submit_MoneyTransfer() {
            this.$refs.New_MoneyTransfer.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    if (!this.editmode) {
                        this.Create_moneyTransfer();
                    } else {
                        this.Update_moneyTransfer();
                    }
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
        New_MoneyTransfer() {
            this.reset_Form();
            this.editmode = false;
            this.$bvModal.show("money_transfer_modal");
        },

        //------------------------------ Modal (Update Currency) -------------------------------\\
        Edit_MoneyTransfer(account) {
            // console.log(account);
            this.reset_Form();
            this.acountId = account.id;
            this.notes = account.notes;
            this.date = account.date;
            console.log(account.date,'date');

            this.fromAccount = {
                id: account.from_account.id,
                amount: account.from_account_amount,
                currency: account.from_account_currency,
                rate: account.from_account_rate,
            };
            this.accountTwo = {
                id: account.to_account.id,
                amount: account.to_account_amount,
                currency: account.to_account_currency,
                rate: account.to_account_rate,
            };
            this.editmode = true;

            this.$bvModal.show("money_transfer_modal");
        },

        //--------------------------Get ALL moneyAccounts ---------------------------\\

        Get_MoneyTransfer(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
            .get(
            "moneyTransfers?page=" +
            page +
            "&SortField=" +
            this.serverParams.sort.field +
            "&SortType=" +
            this.serverParams.sort.type +
            "&search=" +
            this.search +
            "&per_page=" +
            this.limit +
            "&fromAccount=" +
            this.filter_fromAccount +
            "&toAccount=" +
            this.filter_toAccount
        )
                .then((response) => {
                    console.log(response.data);
                    this.moneyTransfer = response.data.data;
                    this.moneyAccounts = response.data.money_accounts;
                    this.auth_money_accounts = response.data.auth_money_accounts;
                    this.currencies = response.data.currencies;
                    this.totalRows = response.data.total;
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
        Create_moneyTransfer() {
            this.SubmitProcessing = true;
            axios.post("moneyTransfers", {
                    fromAccount: this.fromAccount,
                    toAccount: this.accountTwo,
                    notes: this.notes,
                    date: this.date,
                })
                .then((response) => {
                    this.SubmitProcessing = false;
                    Fire.$emit("Event_MoneyTransfer");
                    this.makeToast(
                        "success",
                        this.$t("Create Money Transfer"),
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
        Update_moneyTransfer() {
            this.SubmitProcessing = true;
            // console.log();
            axios
                .put("moneyTransfers/" + this.acountId, {
                    fromAccount: this.fromAccount,
                    toAccount: this.accountTwo,
                    notes: this.notes,
                    date: this.date,
                })
                .then((response) => {
                    this.SubmitProcessing = false;
                    Fire.$emit("Event_MoneyTransfer");

                    this.makeToast(
                        "success",
                        this.$t("Update Money Transfer"),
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
            (this.fromAccount = {
                id: "",
                amount: "",
                currency: "",
            }),
                (this.accountTwo = {
                    id: "",
                    amount: "",
                    currency: "",
                }),
                (this.notes = ""),
                (this.date = new Date().toISOString().slice(0, 10));
        },

        //--------------------------- Remove Money Account----------------\\
        Remove_MoneyTransfer(id) {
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
                        .delete("moneyTransfers/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete Money Transer"),
                                "success"
                            );

                            Fire.$emit("Delete_MoneyTransfer");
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
                                this.$t("Delete Money Account"),
                                "success"
                            );

                            Fire.$emit("Delete Money Transfer");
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

    created() {
        this.Get_MoneyTransfer(1);

        Fire.$on("Event_MoneyTransfer", () => {
            setTimeout(() => {
                this.Get_MoneyTransfer(this.serverParams.page);
                this.$bvModal.hide("money_transfer_modal");
            }, 500);
        });

        Fire.$on("Delete_MoneyTransfer", () => {
            setTimeout(() => {
                this.Get_MoneyTransfer(this.serverParams.page);
            }, 500);
        });
    },
};
</script>
