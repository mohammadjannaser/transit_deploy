<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('Edit_Expense')" :folder="$t('CashFlow')" />

<div class="mr-5">
                <a href="https://youtu.be/TsbEmVuw4wo" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <validation-observer ref="Edit_Expense" v-if="!isLoading">
            <b-form @submit.prevent="Submit_Expense">
                <b-row>
                    <b-col lg="12" md="12" sm="12">
                        <b-card>
                            <b-row>
                                <!-- date  -->
                                <b-col md="6" sm="12">
                                    <validation-provider
                                        name="date"
                                        :rules="{ required: true }"
                                        v-slot="validationContext"
                                    >
                                        <b-form-group
                                            :label="$t('date') + ' ' + '*'"
                                        >
                                            <b-form-input
                                            v-if="dateFormat === CONSTANTS.GREGORIAN"
                                                :state="
                                                    getValidationState(
                                                        validationContext
                                                    )
                                                "
                                                aria-describedby="date-feedback"
                                                type="date"
                                                v-model="expense.date"
                                            ></b-form-input>
                                            <shamsi-date-picker
                                                v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                                mode="single"
                                                :column="1"
                                                v-model="expense.date"
                                                :styles="styles"
                                                locale="fa"
                                                :locale-config="localeConfigs"
                                            />
                                            <b-form-invalid-feedback
                                                id="OrderTax-feedback"
                                                >{{
                                                    validationContext.errors[0]
                                                }}</b-form-invalid-feedback
                                            >
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <!-- warehouse -->
                                <b-col md="6" sm="12">
                                    <validation-provider
                                        name="warehouse"
                                        :rules="{ required: true }"
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="$t('warehouse') + ' ' + '*'"
                                        >
                                            <v-select
                                                :class="{
                                                    'is-invalid':
                                                        !!errors.length,
                                                }"
                                                :state="
                                                    errors[0]
                                                        ? false
                                                        : valid
                                                        ? true
                                                        : null
                                                "
                                                v-model="expense.warehouse_id"
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t('Choose_Warehouse')
                                                "
                                                :options="
                                                    warehouses.map(
                                                        (warehouses) => ({
                                                            label: warehouses.name,
                                                            value: warehouses.id,
                                                        })
                                                    )
                                                "
                                            />
                                            <b-form-invalid-feedback>{{
                                                errors[0]
                                            }}</b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>
                            </b-row>
                            <b-row>
                                <!-- Expense_Category  -->
                                <b-col md="6" sm="12">
                                    <validation-provider
                                        name="category"
                                        :rules="{ required: true }"
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="
                                                $t('Expense_Category') +
                                                ' ' +
                                                '*'
                                            "
                                        >
                                            <v-select
                                                :class="{
                                                    'is-invalid':
                                                        !!errors.length,
                                                }"
                                                :state="
                                                    errors[0]
                                                        ? false
                                                        : valid
                                                        ? true
                                                        : null
                                                "
                                                v-model="expense.category_id"
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t('Choose_Category')
                                                "
                                                :options="
                                                    expense_Category.map(
                                                        (expense_Category) => ({
                                                            label: expense_Category.name,
                                                            value: expense_Category.id,
                                                        })
                                                    )
                                                "
                                            />
                                            <b-form-invalid-feedback>{{
                                                errors[0]
                                            }}</b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <!-- Amount  -->
                                <b-col md="6" sm="12">
                                    <validation-provider
                                        name="MoneyAccount"
                                        :rules="{ required: true }"
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="
                                                $t('MoneyAccount') + ' ' + '*'
                                            "
                                        >
                                            <!-- :reduce="label => label.value" -->
                                            <v-select
                                                :class="{
                                                    'is-invalid':
                                                        !!errors.length,
                                                }"
                                                :state="
                                                    errors[0]
                                                        ? false
                                                        : valid
                                                        ? true
                                                        : null
                                                "
                                                v-model="
                                                    expense.money_account_id
                                                "
                                                :reduce="
                                                    (account) => account.value
                                                "
                                                :placeholder="
                                                    $t('Choose_Currency')
                                                "
                                                :disabled="editmode"
                                                :options="
                                                    moneyAccounts.map(
                                                        (account) => ({
                                                            label: account.name,
                                                            value: account.id,
                                                            account:
                                                                account.currency,
                                                        })
                                                    )
                                                "
                                                @input="handleChangeCurrency"
                                            ></v-select>
                                            <b-form-invalid-feedback>{{
                                                errors[0]
                                            }}</b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>
                            </b-row>
                            <b-row>
                                <!-- money account -->

                                <b-col md="12">
                                    <validation-provider
                                        name="Amount"
                                        :rules="{
                                            required: true,
                                            regex: /^\d*\.?\d*$/,
                                        }"
                                        v-slot="validationContext"
                                    >
                                        <b-form-group
                                            :label="$t('Amount') + ' ' + '*'"
                                        >
                                            <b-input-group :append="currency">
                                                <b-form-input
                                                    :state="
                                                        getValidationState(
                                                            validationContext
                                                        )
                                                    "
                                                    aria-describedby="Amount-feedback"
                                                    label="Amount"
                                                    :placeholder="$t('Amount')"
                                                    v-model="expense.amount"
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
                            </b-row>
                            <b-row>
                                <!-- Details -->
                                <b-col md="12">
                                    <validation-provider
                                        name="Details"
                                        :rules="{ required: false }"
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="$t('Details')"
                                        >
                                            <textarea
                                                :class="{
                                                    'is-invalid':
                                                        !!errors.length,
                                                }"
                                                :state="
                                                    errors[0]
                                                        ? false
                                                        : valid
                                                        ? true
                                                        : null
                                                "
                                                v-model="expense.details"
                                                rows="4"
                                                class="form-control"
                                                :placeholder="$t('Afewwords')"
                                            ></textarea>
                                            <b-form-invalid-feedback>{{
                                                errors[0]
                                            }}</b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>
                            </b-row>
                            <b-row>
                                <b-col md="12">
                                    <b-form-group>
                                        <b-button
                                            variant="primary"
                                            type="submit"
                                            :disabled="SubmitProcessing"
                                            >{{ $t("submit") }}</b-button
                                        >
                                        <div
                                            v-once
                                            class="typo__p"
                                            v-if="SubmitProcessing"
                                        >
                                            <div
                                                class="spinner sm spinner-primary mt-3"
                                            ></div>
                                        </div>
                                    </b-form-group>
                                </b-col>
                            </b-row>
                        </b-card>
                    </b-col>
                </b-row>
            </b-form>
        </validation-observer>
    </div>
</template>

<script>
import NProgress from "nprogress";
import { mapGetters } from "vuex";
import { localeConfigs,styles } from "../localeConfigs";
import * as CONSTANTS from './../../../../store/constants.js';;
export default {
    metaInfo: {
        title: "Edit Expense",
    },
    data() {
        return {
            localeConfigs:localeConfigs,
            styles:styles,
            isLoading: true,
            SubmitProcessing: false,
            warehouses: [],
            currencies: [],
            moneyAccounts: [],
            currency: "",
            // money_account_id:"",
            expense_Category: [],
            expense: {
                date: "",
                warehouse_id: "",
                category_id: "",
                details: "",
                amount: "",
            },
        };
    },

    methods: {
        handleChangeCurrency(index) {
            let singleMoneyAccount = this.moneyAccounts.filter(
                (money) => money.id == index
            );
            this.account = singleMoneyAccount;

            // this.money_account_id = singleMoneyAccount[0].id;

            this.currency = singleMoneyAccount[0].currency;
        },
        //------------- Submit Validation Update Expense
        Submit_Expense() {
            this.$refs.Edit_Expense.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Update_Expense();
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

        //------ Validation State
        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },

        //--------------------------------- Update Expense -------------------------\\
        Update_Expense() {
            this.SubmitProcessing = true;
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            let id = this.$route.params.id;
            axios
                .put(`expenses/${id}`, {
                    expense: this.expense,
                    account: this.account,
                })
                .then((response) => {
                    // Complete the animation of theprogress bar.
                    NProgress.done();
                    this.makeToast(
                        "success",
                        this.$t("Successfully_Updated"),
                        this.$t("Success")
                    );
                    this.SubmitProcessing = false;
                    this.$router.push({ name: "index_expense" });
                })
                .catch((error) => {
                    // Complete the animation of theprogress bar.
                    NProgress.done();
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                    this.SubmitProcessing = false;
                });
        },

        //---------------------------------------Get Expense Elements ------------------------------\\
        GetElements() {
            let id = this.$route.params.id;
            axios
                .get(`expenses/${id}/edit`)
                .then((response) => {
                    this.moneyAccounts = response.data.money_accounts;
                    this.currencies = response.data.currencies;
                    this.expense = response.data.data;
                    this.expense_Category = response.data.expense_Category;
                    this.warehouses = response.data.warehouses;
                    this.isLoading = false;
                    // this.money_account_id = response.data.expense.money_account_id;
                    this.currency = response.data.currency;
                })
                .catch((response) => {
                    setTimeout(() => {
                        this.isLoading = false;
                    }, 500);
                });
        },
    },
    computed: {
        ...mapGetters(["dateFormat"]),
        CONSTANTS() {
            return CONSTANTS;
        },
    },

    //----------------------------- Created function-------------------
    created() {
        this.GetElements();
    },
};
</script>
