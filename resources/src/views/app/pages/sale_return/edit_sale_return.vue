<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('EditSaleReturn')" :folder="$t('ListReturns')" />

                <div class="mr-5">
                <a href="https://youtu.be/8YtLrO6rhkA" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <validation-observer ref="edit_sale_return" v-if="!isLoading">
            <b-form @submit.prevent="Submit_Sale_return">
                <b-row>
                    <b-col lg="12" md="12" sm="12">
                        <b-card>
                            <b-row>
                                <!-- date  -->
                                <b-col lg="4" md="4" sm="12" class="mb-3">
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
                                                v-model="sale_return.date"
                                            ></b-form-input>
                                            <shamsi-date-picker
                                                v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                                mode="single"
                                                :column="1"
                                                v-model="sale_return.date"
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

                                <!-- Sale -->
                                <b-col lg="4" md="4" sm="12" class="mb-3">
                                    <b-form-group :label="$t('Sale')">
                                        <b-form-input
                                            label="Sale"
                                            v-model="sale_return.sale_ref"
                                            disabled="disabled"
                                        ></b-form-input>
                                    </b-form-group>
                                </b-col>

                                <!-- Status  -->
                                <b-col lg="4" md="4" sm="12" class="mb-3">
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
                                                v-model="sale_return.statut"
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
                                                ]"
                                            ></v-select>
                                            <b-form-invalid-feedback>{{
                                                errors[0]
                                            }}</b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <!-- details product  -->
                                <b-col md="12">
                                    <h5>{{ $t("list_product_returns") }} *</h5>
                                    <div class="alert alert-danger">
                                        {{ $t("products_refunded_alert") }}
                                    </div>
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
                                                            $t("Net_Unit_Price")
                                                        }}
                                                    </th>
                                                    <th scope="col">
                                                        {{
                                                            $t("Quantity_sold")
                                                        }}
                                                    </th>
                                                    <th scope="col">
                                                        {{ $t("Qty_return") }}
                                                    </th>
                                                    <th scope="col">
                                                        {{ $t("Discount") }}
                                                    </th>
                                                    <th scope="col">
                                                        {{ $t("Tax") }}
                                                    </th>
                                                    <th scope="col">
                                                        {{ $t("SubTotal") }}
                                                    </th>
                                               <th
                                                        v-if="is_unique_product_identifier_set"
                                                        scope="col"
                                                    >
                                                        {{
                                                            $t("Imei/Serial No")
                                                        }}
                                                    </th>

                                                    <!-- <th scope="col">{{$t('Action')}}</th> -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-if="details.length <= 0">
                                                    <td colspan="9">
                                                        {{
                                                            $t(
                                                                "NodataAvailable"
                                                            )
                                                        }}
                                                    </td>
                                                </tr>
                                                <tr
                                                    v-for="detail in details"
                                                    :class="{
                                                        row_deleted:
                                                            detail.del === 1 ||
                                                            detail.no_unit ===
                                                                0,
                                                    }"
                                                    :key="detail.detail_id"
                                                >
                                                    <td>
                                                        {{ detail.detail_id }}
                                                    </td>
                                                    <td>
                                                        <span>{{
                                                            detail.code
                                                        }}</span>
                                                        <br />
                                                        <span
                                                            class="badge badge-success"
                                                            >{{
                                                                detail.name
                                                            }}</span
                                                        >
                                                    </td>
                                                    <td>
                                                        {{
                                                            detail
                                                                .saleDetailCurrency
                                                                .code
                                                        }}
                                                        {{ detail.Net_price }}
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge badge-outline-warning"
                                                            >{{
                                                                detail.sale_quantity
                                                            }}
                                                            {{
                                                                detail.unitSale
                                                            }}</span
                                                        >
                                                    </td>
                                                    <td>
                                                        <div class="quantity">
                                                            <b-input-group>
                                                                <b-input-group-prepend>
                                                                    <span
                                                                        v-show="
                                                                            detail.no_unit !==
                                                                            0
                                                                        "
                                                                        class="btn btn-primary btn-sm"
                                                                        @click="
                                                                            decrement(
                                                                                detail,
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
                                                                    :disabled="
                                                                        detail.del ===
                                                                            1 ||
                                                                        detail.no_unit ===
                                                                            0
                                                                    "
                                                                />
                                                                <b-input-group-append>
                                                                    <span
                                                                        v-show="
                                                                            detail.no_unit !==
                                                                            0
                                                                        "
                                                                        class="btn btn-primary btn-sm"
                                                                        @click="
                                                                            increment(
                                                                                detail,
                                                                                detail.detail_id
                                                                            )
                                                                        "
                                                                        >+</span
                                                                    >
                                                                </b-input-group-append>
                                                            </b-input-group>
                                                        </div>
                                                        <span
                                                            class="badge badge-success"
                                                            v-if="
                                                                 is_unique_product_identifier_set && detail.is_unique_product_identifier_set &&
                                                                detail.quantity !== detail ?.returnIdentifiers ?.length
                                                            "
                                                            >{{
                                                                detail?.returnIdentifiers ?.length
                                                            }}
                                                            {{
                                                                $t(
                                                                    "identifiers_selected"
                                                                )
                                                            }}</span
                                                        >
                                                    </td>
                                                    <td>
                                                        {{
                                                            detail
                                                                .saleDetailCurrency
                                                                .code
                                                        }}
                                                        {{
                                                            detail.DiscountNet *
                                                            detail.quantity
                                                        }}
                                                    </td>
                                                    <td>
                                                        {{
                                                            detail
                                                                .saleDetailCurrency
                                                                .code
                                                        }}
                                                        {{
                                                            detail.taxe *
                                                            detail.quantity
                                                        }}
                                                    </td>
                                                    <td>
                                                        {{
                                                            detail
                                                                .saleDetailCurrency
                                                                .code
                                                        }}
                                                        {{
                                                            parseFloat(
                                                                detail.subtotal
                                                            ).toFixed(2)
                                                        }}
                                                    </td>

                                                    <td
                                                        v-if="
                                                            is_unique_product_identifier_set
                                                        "
                                                    >
                                                        <span
                                                            v-if="
                                                                detail.is_unique_product_identifier_set

                                                            "
                                                        >
                                                            <button
                                                                style="
                                                                    background-color: #8b5cf6;
                                                                "
                                                                @click="
                                                                    Modal_update_detail_identifier(
                                                                        detail
                                                                    )
                                                                "
                                                                class="btn btn-info btn-icon m-1"
                                                                type="button"
                                                            >
                                                                <span
                                                                    class="link-icon me-3"
                                                                    ><i
                                                                        class="i-RSS"
                                                                        style="
                                                                            color: white;
                                                                        "
                                                                    ></i
                                                                ></span>
                                                            </button>
                                                        </span>

                                                        <span
                                                            v-if="
                                                                !detail.is_unique_product_identifier_set &&
                                                                is_unique_product_identifier_set
                                                            "
                                                            class="badge badge-success"
                                                        >
                                                            Identifier Not Set to
                                                            Product
                                                        </span>

                                                    </td>

                                                    <!-- <td v-show="detail.no_unit !== 0">
                            <i @click="delete_Product_Detail(detail.detail_id)" class="i-Close-Window text-25 text-danger"></i>
                          </td> -->
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </b-col>

                                <div class="offset-md-9 col-md-3 mt-4">
                                    <table class="table table-striped table-sm">
                                        <tbody>
                                            <tr>
                                                <td class="bold">
                                                    {{ $t("OrderTax") }}
                                                </td>
                                                <td>
                                                    <span
                                                        >{{
                                                            sale_return
                                                                .SalesCurrency
                                                                .code
                                                        }}
                                                        {{
                                                            parseFloat(
                                                                sale_return.TaxNet
                                                            ).toFixed(2)
                                                        }}
                                                        ({{
                                                            sale_return.tax_rate
                                                        }}
                                                        %)</span
                                                    >
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="bold">
                                                    {{ $t("Discount") }}
                                                </td>
                                                <td>
                                                    {{
                                                        sale_return
                                                            .discount_symbol
                                                    }}
                                                    {{
                                                        parseFloat(
                                                            sale_return.discount
                                                        ).toFixed(2)
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="bold">
                                                    {{ $t("Shipping") }}
                                                </td>
                                                <td>
                                                    {{
                                                        sale_return
                                                            .SalesCurrency.code
                                                    }}
                                                    {{
                                                        parseFloat(
                                                            sale_return.shipping
                                                        ).toFixed(2)
                                                    }}
                                                </td>
                                            </tr>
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
                                                        >{{
                                                            sale_return
                                                                .SalesCurrency
                                                                .code
                                                        }}
                                                        {{
                                                            parseFloat(
                                                                GrandTotal
                                                            ).toFixed(2)
                                                        }}</span
                                                    >
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Order Tax  -->
                                <b-col lg="4" md="4" sm="12" class="mb-3">
                                    <validation-provider
                                        name="Order Tax"
                                        :rules="{ regex: /^\d*\.?\d*$/ }"
                                        v-slot="validationContext"
                                    >
                                        <b-form-group :label="$t('OrderTax')">
                                            <b-input-group append="%">
                                                <b-form-input
                                                    :state="
                                                        getValidationState(
                                                            validationContext
                                                        )
                                                    "
                                                    aria-describedby="OrderTax-feedback"
                                                    label="Order Tax"
                                                    v-model.number="
                                                        sale_return.tax_rate
                                                    "
                                                    @keyup="keyup_OrderTax()"
                                                ></b-form-input>
                                            </b-input-group>
                                            <b-form-invalid-feedback
                                                id="OrderTax-feedback"
                                                >{{
                                                    validationContext.errors[0]
                                                }}</b-form-invalid-feedback
                                            >
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                 <!-- Discount -->
                                 <b-col lg="4" md="4" sm="12" class="mb-3">
                                    <validation-provider
                                        name="Discount"
                                        :rules="{ regex: /^\d*\.?\d*$/ }"
                                        v-slot="validationContext"
                                    >
                                        <b-form-group :label="$t('Discount')">
                                            <b-input-group>
                                                <b-form-input
                                                    :state="
                                                        getValidationState(
                                                            validationContext
                                                        )
                                                    "
                                                    aria-describedby="Discount-feedback"
                                                    label="Discount"
                                                    v-model.number="
                                                        sale_return.discount
                                                    "
                                                    @keyup="keyup_Discount()"
                                                ></b-form-input>
                                                <b-input-group-append>
                                                    <b-button
                                                        variant="light"
                                                        @click="toggleDiscount"
                                                        class="symbol-button"
                                                    >
                                                        {{ discountSymbol }}
                                                    </b-button>
                                                </b-input-group-append>
                                            </b-input-group>
                                            <b-form-invalid-feedback
                                                id="Discount-feedback"
                                            >
                                                {{
                                                    validationContext.errors[0]
                                                }}
                                            </b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <!-- Shipping  -->
                                <b-col lg="4" md="4" sm="12" class="mb-3">
                                    <validation-provider
                                        name="Shipping"
                                        :rules="{ regex: /^\d*\.?\d*$/ }"
                                        v-slot="validationContext"
                                    >
                                        <b-form-group :label="$t('Shipping')">
                                            <b-input-group
                                                :append="
                                                    sale_return.SalesCurrency
                                                        .code
                                                "
                                            >
                                                <b-form-input
                                                    :state="
                                                        getValidationState(
                                                            validationContext
                                                        )
                                                    "
                                                    aria-describedby="Shipping-feedback"
                                                    label="Shipping"
                                                    v-model.number="
                                                        sale_return.shipping
                                                    "
                                                    @keyup="keyup_Shipping()"
                                                ></b-form-input>
                                            </b-input-group>
                                            <b-form-invalid-feedback
                                                id="Shipping-feedback"
                                                >{{
                                                    validationContext.errors[0]
                                                }}</b-form-invalid-feedback
                                            >
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <b-col md="12">
                                    <b-form-group
                                        :label="
                                            $t('Please_provide_any_details')
                                        "
                                    >
                                        <textarea
                                            v-model="sale_return.notes"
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
                                            @click="Submit_Sale_return"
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

        <!-- Modal Update detail Product -->
        <validation-observer ref="Update_Detail">
            <b-modal
                hide-footer
                size="lg"
                id="form_Update_Detail"
                :title="detail.name"
            >
            <b-form @submit.prevent="submit_Update_Detail">
                    <b-row>
                        <b-col md="12 mb-1">
                            <div class="card o-hidden mb-4">
                                <div class="">
                                    <div class="table-responsive">
                                        <div style="padding: 10px">
                                            Sale Return Serial numbers
                                        </div>
                                        <table
                                            id="user_table"
                                            class="table text-center"
                                        >
                                            <thead>
                                                <!-- Header Row -->
                                                <tr>
                                                    <th>#</th>
                                                    <th v-for="( value, key ) in unique_product_identifiers"
                                                        :key="key"
                                                    >
                                                        {{ value.value || "" }}
                                                    </th>
                                                    <th>Action</th>
                                                </tr>

                                                <!-- Data Rows -->
                                                <tr v-for="( item, index  ) in returnIdentifiers"
                                                    :key="index"
                                                >
                                                    <td>{{ index + 1 }}</td>
                                                    <td v-for="(  header, key ) in unique_product_identifiers"
                                                        :key="key"
                                                    >
                                                        {{item[header.key]}}
                                                    </td>
                                                    <td>
                                                        <i style=" cursor: pointer; "
                                                            class="i-Close-Window text-25 text-danger"
                                                            @click="
                                                                removeReturnIdentifiers(
                                                                    item,
                                                                    index
                                                                )
                                                            "
                                                        ></i>
                                                    </td>
                                                </tr>

                                               

                                            </thead>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </b-col>

                        <b-col md="12 mb-1">
                            <div class="card o-hidden mb-4">
                                <div class="">
                                    <div class="table-responsive">
                                        <input
                                            style="
                                                border: 1px solid transparent;
                                            "
                                            type="text"
                                            v-model="searchTerm"
                                            class="form-control"
                                            placeholder="Search Purchased Identifiers..."
                                            @input="search_identifiers"
                                        />
                                        <table
                                            id="user_table"
                                            class="table text-center"
                                        >
                                            <thead>
                                                <!-- Header Row -->
                                                <tr>
                                                    <th>#</th>
                                                    <th
                                                        v-for="( value, key ) in unique_product_identifiers"
                                                        :key="key"
                                                    >
                                                        {{ value.value || "" }}
                                                    </th>
                                                    <!-- <th>Action</th> -->
                                                </tr>

                                                <!-- Data Rows -->
                                                <tr
                                                    style="cursor: pointer"
                                                    v-for="(
                                                        item, index
                                                    ) in identifiers"
                                                    :key="index"
                                                    @click="
                                                        swapIdentifier(
                                                            item,
                                                            index
                                                        )
                                                    "
                                                >
                                                    <td>{{ index + 1 }}</td>
                                                    <td v-for="( header, key ) in unique_product_identifiers"
                                                        :key="key"
                                                    >
                                                        {{
                                                            item[header.key] || ""
                                                        }}
                                                    </td>
                                                   
                                                </tr>

                                                <!-- <th scope="col">
                                                    Imei/Serial No
                                                </th>

                                                <th scope="col">Action</th> -->
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </b-col>

                       
                        <b-col md="12 mt-2">
                            <b-form-group>
                                <b-button
                                    variant="primary"
                                    type="submit"
                                    :disabled="Submit_Processing_detail"
                                    >{{ $t("submit") }}</b-button
                                >
                                <div
                                    v-once
                                    class="typo__p"
                                    v-if="Submit_Processing_detail"
                                >
                                    <div
                                        class="spinner sm spinner-primary mt-3"
                                    ></div>
                                </div>
                            </b-form-group>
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
import { localeConfigs,styles } from "../localeConfigs";
import * as CONSTANTS from './../../../../store/constants.js';;

export default {
    metaInfo: {
        title: "Edit Return",
    },
    data() {
        return {
             localeConfigs:localeConfigs,
            styles:styles,
            isLoading: true,
            SubmitProcessing: false,
            discountSymbol:"",
            details: [],
            search_input_imei: "",
            search_input_shasi: "",
            current_sale_detail_id: "",
            totalCurrencyId: "",
            product_filter_imeis: [],
            product_filter_shasi: [],
            is_unique_product_identifier_set: 0,
            product_filter_identifiers: [],
            unique_product_identifiers:[],
            currencies:[],
            identifiers:[],
            returnIdentifiers: [],
            searchTerm: "",
            imeis: [],
            shasi: [],
            detail: {},
            is_imei_sat: false,
            is_shasi_set: false,
            sale_return: {
                id: "",
                date: "",
                notes: "",
                statut: "",
                people_id: "",
                warehouse_id: "",
                sale_id: "",
                SalesCurrency: {},

                tax_rate: 0,
                TaxNet: 0,
                shipping: 0,
                discount: 0,
                discountNet: 0,
            },
            total: 0,
            GrandTotal: 0,
        };
    },

    computed: {
        ...mapGetters(["currentUser","dateFormat"]),
        CONSTANTS() {
            return CONSTANTS;
        },
    },

    methods: {
        swapIdentifier(item, index) {
            // Initialize returnIdentifiers if not already done
            if (!Array.isArray(this.returnIdentifiers)) {
                this.returnIdentifiers = [];
            }

            // Add the item to returnIdentifiers if it's not already there
            if (!this.returnIdentifiers.includes(item)) {
                this.returnIdentifiers.push(item);
            }

            // Remove the item from identifiers array if it exists
            // const index = this.identifiers.indexOf(item);
            // if (index !== -1) {
            this.identifiers.splice(index, 1);
            // }

            // Sync with the detail object
            this.detail.returnIdentifiers = [...this.returnIdentifiers];
            this.detail.identifiers = [...this.identifiers];

            // Call the update function
            this.Update_Detail();
        },
        //--- Submit Validate Update Sale Return
        Submit_Sale_return() {
            this.$refs.edit_sale_return.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Update_Return();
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

        //-----------------------------------Verified QTY ------------------------------\\
        Verified_Qty(detail, id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].detail_id == id) {
                    if (isNaN(detail.quantity)) {
                        this.details[i].quantity = 1;
                    }

                    if (detail.quantity > detail.sale_quantity) {
                        this.makeToast(
                            "warning",
                            this.$t("qty_return_is_greater_than_qty_sold"),
                            this.$t("Warning")
                        );
                        this.details[i].quantity = detail.sale_quantity;
                    } else {
                        this.details[i].quantity = detail.quantity;
                    }

                    this.Calcul_Total();
                    this.$forceUpdate();
                }
            }
        },

        //-----------------------------------increment QTY ------------------------------\\

        increment(detail, id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].detail_id == id) {
                    if (detail.quantity + 1 > detail.sale_quantity) {
                        this.makeToast(
                            "warning",
                            this.$t("qty_return_is_greater_than_qty_sold"),
                            this.$t("Warning")
                        );
                    } else {
                        this.details[i].quantity++;
                    }
                }
            }
            this.$forceUpdate();
            this.Calcul_Total();
        },

        //-----------------------------------decrement QTY ------------------------------\\

        decrement(detail, id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].detail_id == id) {
                    if (detail.quantity - 1 > 0) {
                        if (detail.quantity - 1 > detail.sale_quantity) {
                            this.makeToast(
                                "warning",
                                this.$t("qty_return_is_greater_than_qty_sold"),
                                this.$t("Warning")
                            );
                        } else {
                            this.details[i].quantity--;
                        }
                    }
                }
            }
            this.$forceUpdate();
            this.Calcul_Total();
        },


        // identifiers start here
        getResultIdentifiers(result) {
           let identifiersArray = this.unique_product_identifiers;
           result = Object.entries(result).map(([key, value]) => ({ key, value }));


           let identifiersOutput = '';
            identifiersArray.forEach((element , index) => {
                identifiersOutput+= element.value + ' ' + result[index].value + '  ';
            });

            return identifiersOutput;
        },
        search_identifiers() {
                const term = this.searchTerm.toLowerCase(); // Convert search term to lowercase for case-insensitive search

                // Filter identifiers based on searchTerm
                if (term === '') {
                    // If search term is empty, reset identifiers (restore original data)
                    this.identifiers = this.originalIdentifiers;
                } else {
                    this.identifiers = this.originalIdentifiers.filter((item) => {
                        // Check if any field in the item matches the search term
                        return item.some((field) => {
                            // Convert field.value to a string and check if it includes the search term
                            return (
                                field.value &&
                                String(field.value).toLowerCase().includes(term)
                            );
                        });
                    });
                }
            },

        Modal_update_detail_identifier(detail){
            this.imeis = [];
            this.shasi = [];
            this.identifiers = [];

            this.returnIdentifiers = [];
            this.originalIdentifiers = [];

            this.Modal_Updat_Detail(detail)

            console.log(this.identifiers, 'identifiers');
            setTimeout(() => {
                    NProgress.done();
                    this.$bvModal.show("form_Update_Detail");
                }, 1000);
        },

        getIdentifiers(input) {
            NProgress.start();
            NProgress.set(0.1);

            axios
                .get("get_identifiers_api", {
                    params: {
                        identifier: input,
                        product_id: this.current_product_id,
                    },
                })
                // product_id,
                .then((response) => {
                    NProgress.done();
                    this.product_filter_identifiers = response.data;
                })
                .catch((error) => {
                    console.error(error);
                });
        },

        removeReturnIdentifiers(item, index) {
            if (!this.identifiers.includes(item)) {
                this.identifiers.push(item);
            }

            this.returnIdentifiers.splice(index, 1);

            // Sync with the detail object
            this.detail.returnIdentifiers = [...this.returnIdentifiers];
            this.detail.identifiers = [...this.identifiers];
            this.Update_Detail();
        },


        SearchProductIdentifiers(result) {
            // Ensure imeis is properly initialized and is an array
            if (!Array.isArray(this.identifiers)) {
                this.identifiers = [];
            }

            console.log(result,this.identifiers)

            const idExists = this.identifiers.some((innerArray) => {
    // Ensure the current item is an array
    if (Array.isArray(innerArray)) {
        return innerArray.some((imeiObj) => imeiObj.key === "id" && imeiObj.value === result.id);
    }
    return false;
});

if (idExists) {
    this.makeToast(
        "warning",
        this.$t("identifiers/Engine already exists."),
        this.$t("Warning")
    );
}
else {

                this.identifiers.push(Object.entries(result).map(([key, value]) => ({ key, value })));



                this.errorMessage = "";

                // Clear input after search
                this.search_input_identifier = "";

                // Clear the value of the input field using refs, if applicable
                if (this.$refs.product_autocomplete) {
                    this.$refs.product_autocomplete.value = "";
                }
            }

            // Clear any other related data
            this.product_filter_identifiers = [];
        },

        removeIdentifier(index) {
            this.identifiers.splice(index, 1); // Remove the item at index from imeis array
        },

        // identifiers end here

        // imeis start here
        Modal_Updat_Detail(detail) {
            console.log(detail);
            NProgress.start();
            NProgress.set(0.1);

            this.detail = {};
            this.imeis = [];
            this.shasi = [];
            this.current_sale_detail_id = "";
            this.detail.detail_id = detail.detail_id;
            this.detail.is_imei = detail.is_imei;
            this.detail.is_shasi = detail.is_shasi;
            this.detail.imei_number = detail.imei_number;
            this.imeis = detail.imeis;
            this.shasi = detail.shasi;
            this.current_sale_detail_id = detail.sale_detail_id;
            this.identifiers = detail.identifiers;

            this.originalIdentifiers = detail.identifiers;
            this.returnIdentifiers = detail.returnIdentifiers;
            this.detail.is_unique_product_identifier_set = detail.is_unique_product_identifier_set;

            this.current_product_id = detail.product_id;
            setTimeout(() => {
                NProgress.done();
                this.$bvModal.show("form_Update_Detail");
            }, 1000);
        },

        Update_Detail() {
            NProgress.start();
            NProgress.set(0.1);
            this.Submit_Processing_detail = true;
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].detail_id === this.detail.detail_id) {
                    
                    this.details[i].imei_number = this.detail.imei_number;
                    this.details[i].imeis = this.detail.imeis;
                    this.details[i].shasi = this.detail.shasi;
                    this.details[i].identifiers = this.detail.identifiers;
                    this.details[i].identifiers = this.detail.identifiers;
                    this.details[i].returnIdentifiers =  this.detail.returnIdentifiers;

                   

                    this.$forceUpdate();
                }
            }
            this.Calcul_Total();

            NProgress.done();
            this.Submit_Processing_detail = false;
        },

        search_imei() {
            // if (this.timer) {
            //     clearTimeout(this.timer);
            //     this.timer = null;
            // }

            // this.timer = setTimeout(() => {
            // const product_filter = this.products.filter(
            if (this.search_input_imei != "") {
                this.getImeiForSale(this.search_input_imei);
            }
            // }, 2000);
        },
        search_shasi() {
            // if (this.timer) {
            //     clearTimeout(this.timer);
            //     this.timer = null;
            // }

            // this.timer = setTimeout(() => {
            // const product_filter = this.products.filter(
            if (this.search_input_shasi != "") {
                this.getShasiForSale(this.search_input_shasi);
            }
            // }, 2000);
        },

        removeImei(index) {
            this.imeis.splice(index, 1); // Remove the item at index from imeis array
        },
        removeShasi(index) {
            this.shasi.splice(index, 1); // Remove the item at index from imeis array
        },

        handleFocus() {
            this.focused = true;
        },

        handleBlur() {
            this.focused = false;
        },
        SearchProductImei(result) {
            // Ensure imeis is properly initialized and is an array
            if (!Array.isArray(this.imeis)) {
                this.imeis = [];
            }
            const idExists = this.imeis.some(
                (imeiObj) => imeiObj.id === result.id
            );

            if (idExists) {
                // this.errorMessage = "IMEI already exists.";
                this.makeToast(
                    "warning",
                    this.$t("IMEI already exists."),
                    this.$t("Warning")
                );
            } else {
                this.imeis.push(result);
                this.errorMessage = "";

                // Clear input after search
                this.search_input_imei = "";

                // Clear the value of the input field using refs, if applicable
                if (this.$refs.product_autocomplete) {
                    this.$refs.product_autocomplete.value = "";
                }
            }

            // Clear any other related data
            this.product_filter_imeis = [];
        },
        SearchProductShasi(result) {
            // Ensure imeis is properly initialized and is an array
            if (!Array.isArray(this.shasi)) {
                this.shasi = [];
            }
            const idExists = this.shasi.some(
                (imeiObj) => imeiObj.id === result.id
            );

            if (idExists) {
                // this.errorMessage = "IMEI already exists.";
                this.makeToast(
                    "warning",
                    this.$t("Shasi/Engine already exists."),
                    this.$t("Warning")
                );
            } else {
                this.shasi.push(result);
                this.errorMessage = "";

                // Clear input after search
                this.search_input_shasi = "";

                // Clear the value of the input field using refs, if applicable
                if (this.$refs.product_autocomplete) {
                    this.$refs.product_autocomplete.value = "";
                }
            }

            // Clear any other related data
            this.product_filter_shasi = [];
        },
        getResultImei(result) {
            return result.imei_number;
        },

        getImeiForSale(input) {
            NProgress.start();
            NProgress.set(0.1);

            axios
                .get("get_imei_for_sale_return", {
                    params: {
                        imei: input,
                        sale_detail_id: this.current_sale_detail_id,
                    },
                })
                // product_id,
                .then((response) => {
                    NProgress.done();
                    this.product_filter_imeis = response.data;
                })
                .catch((error) => {
                    console.error(error);
                });
        },
        getShasiForSale(input) {
            NProgress.start();
            NProgress.set(0.1);

            axios
                .get("get_shasi_for_sale_return", {
                    params: {
                        shasi: input,
                        sale_detail_id: this.current_sale_detail_id,
                    },
                })
                // product_id,
                .then((response) => {
                    NProgress.done();
                    this.product_filter_shasi = response.data;
                })
                .catch((error) => {
                    console.error(error);
                });
        },

        //---Submit Validation Update Detail
        submit_Update_Detail() {
            // this.$refs.Update_Detail.validate().then((success) => {
            //     if (!success) {
            //         return;
            //     } else {
            //         console.log(this.imeis);
            //         this.detail.imeis = this.imeis;
            //         this.detail.shasi = this.shasi;
            //         this.detail.identifiers = this.identifiers;
            //         this.Update_Detail();

                    //   setTimeout(() => {
                    this.$bvModal.hide("form_Update_Detail");
                    // }, 1000);
            //     }
            // });
        },

        // imeis end here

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

        //-----------------------------------------Calcul Total ------------------------------\\
        Calcul_Total() {
            this.total = 0;
            for (var i = 0; i < this.details.length; i++) {
                var tax = this.details[i].taxe * this.details[i].quantity;
                this.details[i].subtotal = parseFloat(
                    this.details[i].quantity * this.details[i].Net_price + tax
                );
                // this.total = parseFloat(this.total + this.details[i].subtotal);
                this.total = parseFloat(
                    this.total +
                        (this.details[i].subtotal /
                            this.details[i].saleDetailCurrency.rate) *
                            this.sale_return.SalesCurrency.rate
                );
            }
            if (this.discountSymbol === "%") {
                    this.sale_return.discountNet = parseFloat(
                        (this.total * this.sale_return.discount) / 100
                    );
                } else {
                    this.sale_return.discountNet = this.sale_return.discount;
                }

            const total_without_discount = parseFloat(
                this.total - this.sale_return.discountNet
            );
            this.sale_return.TaxNet = parseFloat(
                (total_without_discount * this.sale_return.tax_rate) / 100
            );
            this.GrandTotal = parseFloat(
                total_without_discount +
                    this.sale_return.TaxNet +
                    this.sale_return.shipping
            );

            var grand_total = parseFloat(this.GrandTotal).toFixed(2);
            this.GrandTotal = parseFloat(grand_total);
        },

        //---------- keyup OrderTax
        keyup_OrderTax() {
            if (isNaN(this.sale_return.tax_rate)) {
                this.sale_return.tax_rate = 0;
            } else if (this.sale_return.tax_rate == "") {
                this.sale_return.tax_rate = 0;
                this.Calcul_Total();
            } else {
                this.Calcul_Total();
            }
        },

        //---------- keyup Discount

        keyup_Discount() {
            if (isNaN(this.sale_return.discount)) {
                this.sale_return.discount = 0;
            } else if (this.sale_return.discount == "") {
                this.sale_return.discount = 0;
                this.Calcul_Total();
            } else {
                this.Calcul_Total();
            }
        },
        toggleDiscount() {
            // Toggle between '%' and 'AFG'
            this.discountSymbol =
                this.discountSymbol === "%"
                    ? `${this.currencies[this.totalCurrencyId]?.code}`
                    : "%";
            this.Calcul_Total();
        },

        //---------- keyup Shipping

        keyup_Shipping() {
            if (isNaN(this.sale_return.shipping)) {
                this.sale_return.shipping = 0;
            } else if (this.sale_return.shipping == "") {
                this.sale_return.shipping = 0;
                this.Calcul_Total();
            } else {
                this.Calcul_Total();
            }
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

        //-----------------------------------verified Qty If Null || 0 ------------------------------\\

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
                        this.details[i].quantity != "" ||
                        this.details[i].quantity !== 0
                    ) {
                        count += 1;
                    }
                }

                if (count === 0) {
                    this.makeToast(
                        "warning",
                        this.$t("Please_add_return_quantity"),
                        this.$t("Warning")
                    );

                    return false;
                } else {
                    return true;
                }
            }
        },

        //--------------------------------- Update Return -------------------------\\
        Update_Return() {
            if (this.verifiedForm()) {
                this.SubmitProcessing = true;
                NProgress.start();
                NProgress.set(0.1);
                let id = this.$route.params.id;
                axios
                    .put(`returns/sale/${id}`, {
                        date: this.sale_return.date,
                        people_id: this.sale_return.people_id,
                        sale_id: this.sale_return.sale_id,
                        warehouse_id: this.sale_return.warehouse_id,
                        statut: this.sale_return.statut,
                        notes: this.sale_return.notes,
                        tax_rate: this.sale_return.tax_rate
                            ? this.sale_return.tax_rate
                            : 0,
                        TaxNet: this.sale_return.TaxNet
                            ? this.sale_return.TaxNet
                            : 0,
                        discount: this.sale_return.discount
                            ? this.sale_return.discount
                            : 0,
                            discount_symbol:this.discountSymbol,
                        shipping: this.sale_return.shipping
                            ? this.sale_return.shipping
                            : 0,
                        GrandTotal: this.GrandTotal,
                        SalesCurrency: this.sale_return.SalesCurrency,
                        details: this.details,
                    })
                    .then((response) => {
                        NProgress.done();
                        this.makeToast(
                            "success",
                            this.$t("Update.TitleReturn"),
                            this.$t("Success")
                        );

                        this.SubmitProcessing = false;
                        this.$router.push({ name: "index_sale_return" });
                    })
                    .catch((error) => {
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

        //---------------------------------------Get Elements ------------------------------\\
        GetElements() {
            let id = this.$route.params.id;
            let sale_id = this.$route.params.sale_id;
            axios
                .get(`returns/sale/edit_sell_return/${id}/${sale_id}`)
                .then((response) => {
                    console.log(response.data , 'sale return')
                    this.sale_return = response.data.sale_return;
                    this.currencies = response.data.currencies;
                    this.totalCurrencyId = this.sale_return.totalCurrencyId;
                    this.discountSymbol = this.sale_return.discount_symbol;
                    this.GrandTotal = this.sale_return.GrandTotal;

                    this.is_unique_product_identifier_set = parseInt(response.data.is_unique_product_identifier_set);
                    this.unique_product_identifiers = Object.entries(response.data.unique_product_identifiers).map(([key, value]) => ({ key, value }));
                    this.details = response.data.details;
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

    //----------------------------- Created function-------------------
    created() {
        this.GetElements();
    },
};
</script>
