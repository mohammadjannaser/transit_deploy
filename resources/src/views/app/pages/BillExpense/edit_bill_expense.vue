<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb
                :page="$t('Update_bill_Expense')"
                :folder="$t('All_Bill_Expense')"
            />

<div class="mr-5">
                <a href="https://youtu.be/81KSwZ-fpyU" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <validation-observer ref="create_expense" v-if="!isLoading">
            <b-form @submit.prevent="Submit_Expense">
                <b-row>
                    <b-col lg="12" md="12" sm="12">
                        <b-card>
                            <b-row>
                                <!-- date  -->
                                <b-col lg="3" md="3" sm="12" class="mb-3">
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
                                                >{{
                                                    validationContext.errors[0]
                                                }}</b-form-invalid-feedback
                                            >
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>
                                <!-- Supplier -->
                                <b-col lg="3" md="3" sm="12" class="mb-3">
                                    <validation-provider
                                        name="Stakeholder"
                                        :rules="{ required: true }"
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="$t('Stakeholder') + ' ' + '*'"
                                        >
                                            <v-select
                                                :class="{
                                                    'is-invalid':
                                                        !!errors.length,
                                                }"
                                        
                                                id="supplier_select_id"
                                                :state="
                                                    errors[0]
                                                        ? false
                                                        : valid
                                                        ? true
                                                        : null
                                                "
                                                v-model=" expense.expense_supplier_id  "
                                                :reduce="(label) => label.value"
                                                :placeholder="  $t('Choose_Stakeholder') "
                                                :disabled="true"

                                            
                                                :options="
                                                    suppliers.map(
                                                        (suppliers) => ({
                                                            label: suppliers.name,
                                                            value: suppliers.id,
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
                                <!-- Category -->
                                <b-col lg="3" md="3" sm="12" class="mb-3">
                                    <validation-provider
                                        name="Expense_Category"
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
                                                class="pr-5"
                                                id="expense_category_select_id"
                                                :state="
                                                    errors[0]
                                                        ? false
                                                        : valid
                                                        ? true
                                                        : null
                                                "
                                                v-model="
                                                    expense.expense_category_id
                                                "
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t(
                                                        'Choose_Expense_Category'
                                                    )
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
                                            <b-form-invalid-feedback>{{
                                                errors[0]
                                            }}</b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>
                            
                                <!-- warehouse -->
                                <b-col lg="3" md="3" sm="12" class="mb-3">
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
                                                :disabled="details.length > 0"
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

                                <!-- Product -->
                                <b-col md="12" class="mb-5">
                                    <h6>{{ $t("ProductName") }}</h6>

                                    <div id="autocomplete" class="autocomplete">
                                        <input
                                            :placeholder="
                                                $t(
                                                    'Scan_Search_Product_by_Code_Name'
                                                )
                                            "
                                            v-model="search_input"
                                            @keyup="search"
                                            @focus="handleFocus"
                                            @blur="handleBlur"
                                            ref="product_autocomplete"
                                            class="autocomplete-input"
                                        />
                                        <ul
                                            class="autocomplete-result-list"
                                            v-show="focused"
                                        >
                                            <li
                                                class="autocomplete-result"
                                                v-for="product in products"
                                                @mousedown="
                                                    SearchProduct(product.id)
                                                "
                                            >
                                                {{ product.name }}
                                            </li>
                                        </ul>
                                    </div>
                                </b-col>

                                <!-- Order products  -->
                                <b-col md="12">
                                    <h5>{{ $t("order_products") }} *</h5>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="bg-gray-300">
                                                <tr>
                                                    <th scope="col">#</th>
                                                    <th scope="col">
                                                        {{ $t("ProductName") }}
                                                    </th>

                                                    <th scope="col">
                                                        {{
                                                            $t("Net_Unit_Cost")
                                                        }}
                                                    </th>
                                                    <th scope="col">
                                                        {{ $t("Qty") }}
                                                    </th>
                                                    <th scope="col">
                                                        {{ $t("Unit") }}
                                                    </th>

                                                    <th scope="col">
                                                        {{ $t("SubTotal") }}
                                                    </th>

                                                    <th
                                                        scope="col"
                                                        class="text-center"
                                                    >
                                                        <i
                                                            class="fa fa-trash"
                                                        ></i>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-if="details.length <= 0">
                                                    <td colspan="11">
                                                        {{
                                                            $t(
                                                                "NodataAvailable"
                                                            )
                                                        }}
                                                    </td>
                                                </tr>

                                                <tr
                                                    v-for="(
                                                        detail, index
                                                    ) in details"
                                                >
                                                    <td>
                                                        {{ index + 1 }}
                                                    </td>
                                                    <td>
                                                        <span>{{
                                                            detail.name
                                                        }}</span>
                                                    </td>

                                                    <td>
                                                        <fieldset
                                                            class="form-group"
                                                            id="__BVID__175"
                                                            style="width: 140px"
                                                        >
                                                            <div
                                                                tabindex="-1"
                                                                role="group"
                                                                class="bv-no-focus-ring"
                                                            >
                                                                <div
                                                                    role="group"
                                                                    class="input-group mb-1"
                                                                >
                                                                    <div
                                                                        class="input-group-prepend"
                                                                    >
                                                                        <button
                                                                            type="button"
                                                                            class="input-group-text bv-no-focus-ring"
                                                                            style="
                                                                                cursor: pointer;
                                                                                background-color: #8b5cf6;
                                                                                color: #ffffff;
                                                                                font-weight: 500;
                                                                            "
                                                                        >
                                                                            {{
                                                                                currencies[
                                                                                    totalCurrencyId
                                                                                ]
                                                                                    ?.code
                                                                            }}
                                                                        </button>
                                                                    </div>
                                                                    <input
                                                                        v-model.number="
                                                                            detail.cost
                                                                        "
                                                                        @keyup="
                                                                            inputPurchase
                                                                        "
                                                                        type="text"
                                                                        placeholder="Amount"
                                                                        class="form-control"
                                                                    />
                                                                </div>
                                                            </div>
                                                        </fieldset>
                                                    </td>

                                                    <td>
                                                        <div class="quantity">
                                                            <b-input-group>
                                                                <b-input-group-prepend>
                                                                    <span
                                                                        class="btn btn-primary btn-sm"
                                                                        @click="
                                                                            decrement(
                                                                                detail.detail_id
                                                                            )
                                                                        "
                                                                        >-</span
                                                                    >
                                                                </b-input-group-prepend>
                                                                <input
                                                                    class="form-control"
                                                                    @keyup="
                                                                        Verified_Qty(
                                                                            detail,
                                                                            detail.detail_id
                                                                        )
                                                                    "
                                                                    :min="0.0"
                                                                    v-model.number="
                                                                        detail.quantity
                                                                    "
                                                                />
                                                                <b-input-group-append>
                                                                    <span
                                                                        class="btn btn-primary btn-sm"
                                                                        @click="
                                                                            increment(
                                                                                detail.detail_id
                                                                            )
                                                                        "
                                                                        >+</span
                                                                    >
                                                                </b-input-group-append>
                                                            </b-input-group>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>{{
                                                            detail.unit
                                                        }}</span>
                                                    </td>
                                                    <td>
                                                        {{
                                                            currencies[
                                                                totalCurrencyId
                                                            ]?.code
                                                        }}
                                                        {{
                                                            parseFloat(
                                                                detail.subtotal
                                                            ).toFixed(2)
                                                        }}
                                                    </td>

                                                    <td>
                                                        <i
                                                            @click="
                                                                delete_Product_Detail(
                                                                    detail.detail_id
                                                                )
                                                            "
                                                            class="i-Close-Window text-25 text-danger"
                                                        ></i>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </b-col>

                                <div class="offset-md-9 col-md-3 mt-4">
                                    <table class="table table-sm">
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <span
                                                        class="font-weight-bold"
                                                        >{{ $t("Total") }}</span
                                                    >
                                                </td>
                                                <td>
                                                    <span
                                                        class="font-weight-bold"
                                                        style="
                                                            display: flex;
                                                            align-items: center;
                                                            gap: 0.5em;
                                                        "
                                                    >
                                                        <button
                                                            type="button"
                                                            class="input-group-text"
                                                            @click="
                                                                changeTheGeneralCurrency
                                                            "
                                                            style="
                                                                cursor: pointer;
                                                                background-color: #8b5cf6;
                                                                color: #ffffff;
                                                                font-weight: 500;
                                                            "
                                                        >
                                                            {{
                                                                currencies[
                                                                    totalCurrencyId
                                                                ]?.code
                                                            }}
                                                        </button>

                                                        {{
                                                            parseFloat(
                                                                GrandTotal
                                                            ).toFixed(2)
                                                        }}
                                                    </span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- customer bill number -->
                                <b-col lg="6" md="6" sm="12" class="mb-3">
                                    <b-form-group
                                        :label="$t('CustomBillNumber')"
                                    >
                                        <b-input-group>
                                            <b-form-input
                                                aria-describedby="CustomBillNumber-feedback"
                                                label="CustomBillNumber"
                                                v-model="
                                                    expense.custom_bill_number
                                                "
                                            ></b-form-input>
                                        </b-input-group>
                                    </b-form-group>
                                </b-col>
                                <!-- Status  -->
                                <b-col lg="6" md="6" sm="12" class="mb-3">
                                    <validation-provider
                                        name="Status"
                                        :rules="{ required: true }"
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="$t('Status') + ' ' + '*'"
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
                                                v-model="expense.status"
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t('Choose_Status')
                                                "
                                                :options="[
                                                    {
                                                        label: $t('Received'),
                                                        value: 'received',
                                                    },
                                                    {
                                                        label: $t('Pending'),
                                                        value: 'pending',
                                                    },
                                                    {
                                                        label: $t('Ordered'),
                                                        value: 'ordered',
                                                    },
                                                ]"
                                            ></v-select>

                                            <b-form-invalid-feedback>{{
                                                errors[0]
                                            }}</b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <b-col md="12">
                                    <b-form-group :label="$t('Note')">
                                        <textarea
                                            v-model="expense.description"
                                            rows="4"
                                            class="form-control"
                                            :placeholder="$t('Afewwords')"
                                        ></textarea>
                                    </b-form-group>
                                </b-col>
                                <b-col md="12">
                                    <b-form-group>
                                        <b-button
                                            variant="primary"
                                            @click="Submit_Expense"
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

          <!-- Add & Edit Provider -->
          <validation-observer ref="Create_Provider">
            <b-modal
                hide-footer
                size="lg"
                id="New_Provider"
                :title="editmode ? $t('Edit') : $t('Add')"
            >
                <b-form @submit.prevent="Submit_Provider">
                    <b-row>
                        <!-- Provider Name -->
                        <b-col md="6" sm="12">
                            <validation-provider
                                name="Name Provider"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('Name') + ' ' + '*'"
                                >
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="name-feedback"
                                        label="name"
                                        v-model="provider.name"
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

                        <!-- Provider Phone -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('Phone')">
                                <b-form-input
                                    label="Phone"
                                    v-model="provider.phone"
                                    :placeholder="$t('Phone')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>
                          <!-- Customer Email -->
                          <b-col md="6" sm="12">
                            <b-form-group :label="$t('Email')">
                                <b-form-input
                                    label="email"
                                    v-model="provider.email"
                                    :placeholder="$t('Email')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>


                        <!-- Customer City -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('City')">
                                <b-form-input
                                    label="City"
                                    v-model="provider.city"
                                    :placeholder="$t('City')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('Country')">
                                <b-form-input
                                    label="Country"
                                    v-model="provider.country"
                                    :placeholder="$t('Country')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>
                         <b-col md="6" sm="12">
                            <b-form-group :label="$t('Company_name')">
                                <b-form-input
                                    label="Company_name"
                                    v-model="provider.company_name"
                                    :placeholder="$t('Company_name')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>
                        <b-col cols="12">
                            <b-form-group :label="$t('Adress')">
                                <textarea
                                    label="Adress"
                                    class="form-control"
                                    rows="4"
                                    v-model="provider.address"
                                    :placeholder="$t('Adress')"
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
import DatePicker from "vue-persian-datetime-picker";
import jMoment from "moment-jalaali";
import VueTagsInput from "@johmun/vue-tags-input";
import { mapActions, mapGetters } from "vuex";
import { localeConfigs, styles } from "../localeConfigs";
import * as CONSTANTS from './../../../../store/constants.js';;
import NProgress from "nprogress";

export default {
    metaInfo: {
        title: "Update Expense",
    },

    data() {
        return {
            localeConfigs: localeConfigs,
            styles: styles,
            currencies: [],
            // currentIndex: 0,
            focused: false,
            date: null,
            search_input: "",

            isLoading: true,
            SubmitProcessing: false,
            Submit_Processing_detail: false,
            warehouses: [],
            suppliers: [],
            expensePeoples: [],
            expenseCategories: [],
            provider: {
                id: "",
                type: "supplier",
                name: "",
                phone: "",
                company_name: "",
                country: "",
                city: "",
                email: "",
                address: "",
            },
            expense_people: {
                id: "",
                type: "expensePeople",
                name: "",
                phone: "",
                company_name: "",
                country: "",
                city: "",
                email: "",
                address: "",
            },
            expense_category: {
                id: "",
                name: "",
                description: "",
            },
            products: [],
            details: [],

            expense: {
                id: "",
                date: new Date().toISOString().slice(0, 10),
                statut: "received",
                notes: "",
                supplier_id: "",
                account_id: "",
                warehouse_id: "",
                expense_people_id: "",
                expense_category_id: "",
                customeBillNumber: "",
            },
            total: 0,
            GrandTotal: 0,
            totalCurrencyId: 0,
            generalCurrencyId: 1,
            product: {},
        };
    },
    computed: {
        ...mapGetters(["currentUser","dateFormat"]),
        CONSTANTS() {
            return CONSTANTS;
        },
    },

    methods: {
        changeTheGeneralCurrency() {
            this.totalCurrencyId =
                (this.totalCurrencyId + 1) % this.currencies.length;

            this.generalCurrencyId = this.currencies[this.totalCurrencyId].id;
            this.Calcul_Total();
        },

        inputPurchase() {
            // console.log(this.details);
            this.Calcul_Total();
        },

        //--- Submit Validate Create Purchase
        Submit_Expense() {
            this.$refs.create_expense.validate().then((success) => {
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

        //------ Submit Update Detail Product

        handleFocus() {
            this.focused = true;
        },

        handleBlur() {
            this.focused = false;
        },
        //---Validate State Fields
        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },
        // Search Products
        search() {
            axios
                .get(
                    `expenseProductsByWarehouse/${this.expense.warehouse_id}?search=${this.search_input}`
                )
                .then((response) => {
                    this.products = response.data.products;
                })
                .catch((error) => {});
        },
        // Submit Search Products
        SearchProduct(id) {
            axios
                .get(`expenseProducts/${id}`)
                .then((response) => {
                    // Check for duplication by finding an item with the same id in the details array
                    const productExists = this.details.some(
                        (product) => product.id === response.data.data.id
                    );

                    // If the product is not a duplicate, add it to the array
                    if (!productExists) {
                        this.details.unshift(response.data.data);
                        this.Calcul_Total();
                    } else {
                        this.makeToast(
                            "warning",
                            this.$t("Product is already exists"),
                            this.$t("Warning")
                        );
                    }
                })
                .catch((error) => {
                    console.error(error);
                });
            // Reset search input and products list
            this.search_input = "";
            this.products = [];
        },

        //-----------------------------------Verified QTY ------------------------------\\
        Verified_Qty(detail, id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].detail_id == id) {
                    if (isNaN(detail.quantity)) {
                        this.details[i].quantity = 1;
                    }

                    this.Calcul_Total();
                    this.$forceUpdate();
                }
            }
        },

        //-----------------------------------increment QTY ------------------------------\\

        increment(id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].detail_id == id) {
                    this.details[i].quantity++;

                    this.Calcul_Total();
                    this.$forceUpdate();
                }
            }
        },

        //-----------------------------------decrement QTY ------------------------------\\

        decrement(id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].detail_id == id) {
                    // Only decrement if quantity is greater than 1
                    if (this.details[i].quantity > 1) {
                        this.details[i].quantity--;
                        this.Calcul_Total();
                        this.$forceUpdate();
                    }
                }
            }
        },

        //-----------------------------------------Calcul Total ------------------------------\\
        Calcul_Total() {
            this.total = 0;

            for (var i = 0; i < this.details.length; i++) {
                this.details[i].subtotal = parseFloat(
                    this.details[i].quantity * this.details[i].cost
                );
                this.total = parseFloat(this.total + this.details[i].subtotal);
            }
            this.GrandTotal = parseFloat(this.total);
        },

        //-----------------------------------Delete Detail Product ------------------------------\\
        delete_Product_Detail(id) {
            for (var i = 0; i < this.details.length; i++) {
                if (id === this.details[i].detail_id) {
                    this.details.splice(i, 1);
                    this.Calcul_Total();
                }
            }
        },

        //-----------------------------------Verified Form Validation ------------------------------\\
        verifiedForm() {
            if (this.details.length <= 0) {
                this.makeToast(
                    "warning",
                    this.$t("AddProductToList"),
                    this.$t("Warning")
                );
                return false;
            } else {
                var count = 0;
                for (var i = 0; i < this.details.length; i++) {
                    if (
                        this.details[i].quantity == "" ||
                        this.details[i].quantity === 0
                    ) {
                        count += 1;
                    }
                }

                if (count > 0) {
                    this.makeToast(
                        "warning",
                        this.$t("AddQuantity"),
                        this.$t("Warning")
                    );
                    return false;
                } else {
                    return true;
                }
            }
        },

        //--------------------------------- Create Purchase -------------------------\\
        Update_Expense() {
            let id = this.$route.params.id;

            if (this.verifiedForm()) {
                this.SubmitProcessing = true;
                NProgress.start();
                NProgress.set(0.1);
                axios
                    .put(`billableExpenses/${id}`, {
                        date: this.expense.date,
                        supplier_id: this.expense.expense_supplier_id,
                        people_id: this.expense.expense_people_id,
                        warehouse_id: this.expense.warehouse_id,
                        expense_category_id: this.expense.expense_category_id,
                        status: this.expense.status,
                        discription: this.expense.discription,
                        custom_bill_number: this.expense.custom_bill_number,
                        currency_id: this.generalCurrencyId,
                        grand_total: this.GrandTotal,
                        details: this.details,
                    })
                    .then((response) => {
                        // Complete the animation of theprogress bar.
                        NProgress.done();

                        this.makeToast(
                            "success",
                            this.$t("Create.Titleexpense"),
                            this.$t("Success")
                        );

                        this.SubmitProcessing = false;
                        this.$router.push({ name: "index_bill_expense" });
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
            }
        },

      
        Create_Expense_People() {
            axios
                .post("people", this.expense_people)
                .then((response) => {
                    this.makeToast(
                        "success",
                        this.$t("Create.TitleExpensePeople"),
                        this.$t("Success")
                    );
                    this.$bvModal.hide("New_Expense_People");
                    this.expensePeoples.push(response.data.data);
                    let lastExpensePeople =
                        this.expensePeoples[this.expensePeoples.length - 1];
                    this.expense.expense_people_id = lastExpensePeople["id"];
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
        reset_Form_Expense_People() {
            this.expense_people = {
                id: "",
                type: "expensePeople",
                name: "",
                phone: "",
                company_name: "",
                country: "",
                city: "",
                email: "",
                address: "",
            };
        },
        New_Expense_People() {
            this.reset_Form_Expense_People();
            this.editmode = false;
            this.$bvModal.show("New_Expense_People");
        },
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
                    this.expenseCategories.push(response.data.category);
                    let lastExpenseCategoru =
                        this.expenseCategories[
                            this.expenseCategories.length - 1
                        ];
                    this.expense.expense_category_id =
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
        reset_Form_Expense_Category() {
            this.expense_category = {
                id: "",
                name: "",
                discription: "",
            };
        },
        New_Expense_Category() {
            this.reset_Form_Expense_Category();
            this.editmode = false;
            this.$bvModal.show("New_Expense_Category");
        },
        //------------- Submit Validation Create & Edit Provider
        Submit_Provider() {
            this.$refs.Create_Provider.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    if (!this.editmode) {
                        this.Create_Provider();
                    }
                }
            });
        },
        Create_Provider() {
            axios
                .post("people", this.provider)
                .then((response) => {
                    this.makeToast(
                        "success",
                        this.$t("Create.TitleSupplier"),
                        this.$t("Success")
                    );
                    this.$bvModal.hide("New_Provider");
                    this.suppliers.push(response.data.data);
                    let lastSupplier =
                        this.suppliers[this.suppliers.length - 1];
                    this.expense.expense_upplier_id = lastSupplier["id"];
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
        reset_Form_Provider() {
            this.provider = {
                id: "",
                type: "supplier",
                name: "",
                phone: "",
                company_name: "",
                country: "",
                city: "",
                email: "",
                address: "",
            };
        },
        New_Provider() {
            this.reset_Form_Provider();
            this.editmode = false;
            this.$bvModal.show("New_Provider");
        },
        //---------------------------------------Get Elements expense ------------------------------\\
        GetElements() {
            let id = this.$route.params.id;
            axios
                .get(`billableExpenses/${id}`)
                .then((response) => {
                    console.log('Edit bill expense data',response.data);
                    this.currencies = response.data.currencies;
                    this.expense = response.data.data.expense;
                    this.details = response.data.data.details;

                    this.generalCurrencyId = response.data.data.currency_id;
                    console.log('editgene',this.generalCurrencyId);
                    this.currencies.forEach((currency, i) => {
                        if (currency.id === Number(this.generalCurrencyId)) {
                            this.totalCurrencyId = i; // Assign the index if currency is found
                        }
                    });
                    this.suppliers = response.data.suppliers;
                    this.expenseCategories = response.data.expenseCategories;
                    this.warehouses = response.data.warehouses;
                    this.expensePeoples = response.data.expensePeoples;
                    this.Calcul_Total();

                    this.isLoading = false;
                })
                .catch((response) => {
                    setTimeout(() => {
                        this.isLoading = false;
                    }, 500);
                });
        },
    },

    //-----------------------------  Created function-------------------
    created() {
        this.GetElements();
    },
    components: { DatePicker, VueTagsInput },
};
</script>

<style></style>
