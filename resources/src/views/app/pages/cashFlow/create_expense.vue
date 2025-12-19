<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('Create_Expense')" :folder="$t('CashFlow')" />

<div class="mr-5">
                <a href="https://youtu.be/TsbEmVuw4wo" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <validation-observer ref="Create_Expense" v-if="!isLoading">
            <b-form @submit.prevent="Submit_Expense">
                <b-row>
                    <b-col md="12">
                        <b-card>
                            <b-row>
                                <!-- Date -->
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
                                                id="date-feedback"
                                            >
                                                {{
                                                    validationContext.errors[0]
                                                }}
                                            </b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <!-- Warehouse -->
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
                                                        (warehouse) => ({
                                                            label: warehouse.name,
                                                            value: warehouse.id,
                                                        })
                                                    )
                                                "
                                            />
                                            <b-form-invalid-feedback>
                                                {{ errors[0] }}
                                            </b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>
                            </b-row>
                            <b-row>
                                <!-- Expense Category -->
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
                                            class="pr-5"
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
                                                    expenseCategories.map(
                                                        (category) => ({
                                                            label: category.name,
                                                            value: category.id,
                                                        })
                                                    )
                                                "
                                            />
                                            <b-input-group-append
                                                style="
                                                    position: absolute;
                                                    right: 0;
                                                    top: 0;
                                                "
                                            >
                                                <b-button
                                                    variant="primary"
                                                    @click="
                                                        New_Expense_Category()
                                                    "
                                                >
                                                    <span>
                                                        <i
                                                            class="i-Library-2"
                                                        ></i>
                                                    </span>
                                                </b-button>
                                            </b-input-group-append>
                                            <b-form-invalid-feedback>
                                                {{ errors[0] }}
                                            </b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <!-- Amount -->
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
                                                v-model="expense.money_account_id"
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
                                            <b-form-invalid-feedback>
                                                {{ errors[0] }}
                                            </b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>
                            </b-row>
                            <b-row>
                                <!-- Money Account -->
                                <b-col md="12" sm="12">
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
                                            >
                                                {{
                                                    validationContext.errors[0]
                                                }}
                                            </b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>
                            </b-row>
                            <b-row>
                                <!-- Details -->
                                <b-col md="12" sm="12">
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
                                            <b-form-invalid-feedback>
                                                {{ errors[0] }}
                                            </b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>
                            </b-row>
                            <b-row>
                                <!-- Submit Button -->
                                <b-col md="12">
                                    <b-form-group>
                                        <b-button
                                            variant="primary"
                                            type="submit"
                                            :disabled="SubmitProcessing"
                                        >
                                            {{ $t("submit") }}
                                        </b-button>
                                        <div
                                            v-if="SubmitProcessing"
                                            class="typo__p"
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

        <!-- Add & Edit expense_Category -->
        <validation-observer ref="Create_Expense_Category">
            <b-modal
                hide-footer
                size="lg"
                id="New_Expense_Category"
                :title="editmode ? $t('Edit') : $t('Add')"
            >
                <b-form @submit.prevent="Submit_Expense_Category">
                    <b-row>
                        <!-- Expense_CategoryName -->
                        <b-col cols="12">
                            <validation-provider
                                name="Name Provider"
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
                                        v-model="expense_category.name"
                                        :placeholder="$t('Name')"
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

                        <!-- Description Category -->
                        <b-col cosl="12">
                            <b-form-group :label="$t('Description')">
                                <textarea
                                    v-model="expense_category.description"
                                    rows="4"
                                    name="Description"
                                    id="Description"
                                    class="form-control"
                                    :placeholder="$t('Afewwords')"
                                ></textarea>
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
import NProgress from "nprogress";
import { localeConfigs,styles } from "../localeConfigs";
import { mapGetters } from "vuex";
import * as CONSTANTS from './../../../../store/constants.js';;
export default {
    metaInfo: {
        title: "Create Expense",
    },
    data() {
        return {
            localeConfigs:localeConfigs,
            styles:styles,
            isLoading: true,
            SubmitProcessing: false,
            currency: "",
            warehouses: [],

            currencies: [],
            moneyAccounts: [],
            account_id: "",

            account: {
                id: "",
                name: "",
                amount: "",
                // code: "",
                // currency_id: "",
            },
            expenseCategories: [],
            expense: {
                date: new Date().toISOString().slice(0, 10),
                warehouse_id: "",
                category_id: "",
                money_account_id: "",
                details: "",
                amount: "",
            },

            expense_category: {
                id: "",
                name: "",
                description: "",
            },
        };
    },

    methods: {
        handleChangeCurrency(index) {
            let singleMoneyAccount = this.moneyAccounts.filter(
                (money) => money.id == index
            );
            this.account = singleMoneyAccount;

            this.currency = singleMoneyAccount[0].code;
        },
        //------------- Submit Validation Create Expense
        Submit_Expense() {
            this.$refs.Create_Expense.validate().then((success) => {
                console.log(this.$refs.Create_Expense);
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Create_Expense();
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

        // ---------------------------Create Expense
        Create_Expense() {
            this.SubmitProcessing = true;
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .post("expenses", {
                    expense: this.expense,
                    account: this.account,
                })
                .then((response) => {
                    // Complete the animation of theprogress bar.
                    NProgress.done();
                    this.SubmitProcessing = false;
                    this.$router.push({
                        name: "index_expense",
                    });
                    this.makeToast(
                        "success",
                        this.$t("Successfully_Created"),
                        this.$t("Success")
                    );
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

        // expense category start here

          // Expense Category ----------------------------------------------------------------------------
          Submit_Expense_Category() {
            this.$refs.Create_Expense_Category.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    if (!this.editmode) {
                        this.Create_Expense_Category();
                    }
                }
            });
        },

        Create_Expense_Category() {
            axios
                .post("expenses_category", this.expense_category)
                .then((response) => {
                    this.makeToast(
                        "success",
                        this.$t("Create.TitleExpenseCategory"),
                        this.$t("Success")
                    );
                    this.$bvModal.hide("New_Expense_Category");
                    console.log(response.data)
                    this.expenseCategories.push(response.data.category);
                    let lastExpenseCategoru =
                        this.expenseCategories[
                            this.expenseCategories.length - 1
                        ];
                    this.expense.category_id =
                        lastExpenseCategoru["id"];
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

        New_Expense_Category() {
            this.reset_Form_Expense_Category();
            this.editmode = false;
            this.$bvModal.show("New_Expense_Category");
        },

        reset_Form_Expense_Category() {
            this.expense_category = {
                id: "",
                name: "",
                discription: "",
            };
        },


        // expense category end here




        //---------------------------------------Get Expense Elements ------------------------------\\
        GetElements() {
            axios
                .get("expenses/create")
                .then((response) => {
                    console.log(response.data);
                    this.currency = response.data.currency;
                    this.moneyAccounts = response.data.money_accounts;
                    this.currencies = response.data.currencies;
                    this.expenseCategories = response.data.Expenses_category;
                    this.warehouses = response.data.warehouses;
                    this.isLoading = false;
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
