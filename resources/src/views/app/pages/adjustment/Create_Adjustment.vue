<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb
                :page="$t('CreateAdjustment')"
                :folder="$t('ListAdjustments')"
            />
<div class="mr-5">
                <a href="https://youtu.be/6Wz6BJYc4I8" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <validation-observer ref="Create_adjustment" v-if="!isLoading">
            <b-form @submit.prevent="Submit_Adjustment">
                <b-row>
                    <b-col lg="12" md="12" sm="12">
                        <b-card>
                            <b-row>
                                <!-- date  -->
                                <b-col lg="6" md="6" sm="12">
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
                                                v-model="adjustment.date"
                                            ></b-form-input>
                                            <shamsi-date-picker
                                               v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                                mode="single"
                                                :column="1"
                                                v-model="adjustment.date"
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
                                <b-col md="6" class="mb-3">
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
                                                @input="Selected_Warehouse"
                                                v-model="
                                                    adjustment.warehouse_id
                                                "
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
                                            @input="
                                                (e) =>
                                                    (search_input =
                                                        e.target.value)
                                            "
                                            @keyup="search(search_input)"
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
                                                v-for="product_fil in product_filter"
                                                @mousedown="
                                                    SearchProduct(product_fil)
                                                "
                                            >
                                                {{
                                                    getResultValue(product_fil)
                                                }}
                                            </li>
                                        </ul>
                                    </div>
                                </b-col>

                                <!-- Products -->
                                <b-col md="12">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="bg-gray-300">
                                                <tr>
                                                    <th scope="col">#</th>
                                                    <th scope="col">
                                                        {{ $t("CodeProduct") }}
                                                    </th>
                                                    <th scope="col">
                                                        {{ $t("ProductName") }}
                                                    </th>
                                                    <th scope="col">
                                                        {{ $t("CurrentStock") }}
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
                                                        {{ $t("type") }}
                                                    </th>
                                                    <!-- <th scope="col" class="text-center">
                            <i class="fa fa-trash"></i>

                          </th> -->
                                                    <th
                                                        v-if="
                                                            is_unique_product_identifier_set
                                                        "
                                                        scope="col"
                                                    >
                                                        {{
                                                            $t("Identifier/Serial No")
                                                        }}
                                                    </th>
                                                    <th scope="col">
                                                        {{ $t("Action") }}
                                                    </th>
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
                                                    :key="detail.detail_id"
                                                >
                                                    <td>
                                                        {{ detail.detail_id }}
                                                    </td>
                                                    <td>{{ detail.code }}</td>
                                                    <td>({{ detail.name }})</td>
                                                    <td>
                                                        <span
                                                            class="badge badge-outline-warning"
                                                            >{{
                                                                formatNumber(
                                                                    detail.current,
                                                                    2
                                                                )
                                                            }}
                                                            {{
                                                                detail.unit
                                                            }}</span
                                                        >
                                                    </td>

                                                    <td>
                                                        {{ detail.unit_cost }}
                                                        {{
                                                            detail.currencies[
                                                                detail
                                                                    .currentIndex
                                                            ].code
                                                        }}
                                                    </td>
                                                    <td>
                                                        <div class="quantity">
                                                            <b-input-group>
                                                                <b-input-group-prepend>
                                                                    <span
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
                                                                    :max="
                                                                        detail.current
                                                                    "
                                                                    v-model.number="
                                                                        detail.quantity
                                                                    "
                                                                />
                                                                <b-input-group-append>
                                                                    <span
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

                                                        <span>
                                                            <span
                                                                v-if="
                                                                detail.type == 'add' &&
                                                                detail.is_unique_product_identifier_set &&
                                                                    detail.quantity !== detail?.addIdentifiers?.length">

                                                                {{detail ?.addIdentifiers?.length}}
                                                                {{  $t("identifiers_selected") }}

                                                            </span>

                                                            <span v-else-if="
                                                            detail.type == 'sub' &&
                                                                    detail.is_unique_product_identifier_set &&
                                                                    detail.quantity !== detail?.subIdentifiers?.length">

                                                                        {{detail?.subIdentifiers?.length}}
                                                                        {{  $t("identifiers_selected") }}
                                                            </span>




                                                        </span>


                                                    </td>
                                                    <td>
                                                        <select
                                                            v-model="
                                                                detail.type
                                                            "
                                                            @change="
                                                                Verified_Qty(
                                                                    detail,
                                                                    detail.detail_id
                                                                )
                                                            "
                                                            type="text"
                                                            required
                                                            class="form-control"
                                                        >
                                                            <option value="add">
                                                                {{
                                                                    $t(
                                                                        "Addition"
                                                                    )
                                                                }}
                                                            </option>
                                                            <option value="sub">
                                                                {{
                                                                    $t(
                                                                        "Subtraction"
                                                                    )
                                                                }}
                                                            </option>
                                                        </select>
                                                    </td>

                                                    <td
                                                        v-if="
                                                            is_unique_product_identifier_set
                                                        "
                                                    >
                                                        <span
                                                            v-if="
                                                                is_unique_product_identifier_set
                                                            "
                                                        >
                                                            <button
                                                                style="
                                                                    background-color: #8b5cf6;
                                                                "
                                                                @click="
                                                                    Modal_Updat_Detail(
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
                                                                !is_unique_product_identifier_set
                                                            "
                                                            class="badge badge-success"
                                                        >
                                                            Identifier Not Set
                                                            to Product
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <!-- <i
                                                            @click="
                                                                Modal_Updat_Detail(
                                                                    detail
                                                                )
                                                            "
                                                            class="i-Edit text-25 text-success"
                                                        ></i> -->
                                                        <!-- <a
                            class="btn btn-icon btn-sm"
                            title="Delete"
                            > -->
                                                        <i
                                                            @click="
                                                                Remove_Product(
                                                                    detail
                                                                )
                                                            "
                                                            class="i-Close-Window text-25 text-danger"
                                                        >
                                                        </i>
                                                        <!-- </a> -->
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </b-col>
                                <b-col md="12">
                                    <b-form-group
                                        :label="$t('Note')"
                                        class="mt-4"
                                    >
                                        <textarea
                                            v-model="adjustment.notes"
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
                                            :disabled="SubmitProcessing"
                                            @click="Submit_Adjustment"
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

        <!-- Show Modal Update Detail Product -->
        <validation-observer ref="Update_Detail_purchase">
            <b-modal
                hide-footer
                size="lg"
                id="form_Update_Detail"
                :title="detail.name"
            >
                <span v-if="modalCheck == 'add'">
                    <b-form @submit.prevent="submit_Update_Detail">
                        <b-row>
                            <b-col
                                md="12 mb-1"
                                v-show="detail.is_unique_product_identifier_set"
                            >
                                <div
                                    v-for="(item, index) in addIdentifiers"
                                    :key="index"
                                >
                                    <b-row class="px-3">
                                        <!-- Name -->
                                        <b-col
                                            v-for="(
                                                identifier, key
                                            ) in unique_product_identifiers_add"
                                            :key="key"
                                            md="10"
                                        >
                                            <validation-provider
                                                name="Name"
                                                :rules="{
                                                    required: true,
                                                    min: 3,
                                                    max: 55,
                                                }"
                                                v-slot="validationContext"
                                            >
                                                <b-form-group
                                                    :label="`${$t(
                                                        unique_product_identifiers_add[
                                                            key
                                                        ]
                                                    )} *`"
                                                >
                                                    <b-form-input
                                                        :state="
                                                            getValidationState(
                                                                validationContext
                                                            )
                                                        "
                                                        aria-describedby="Name-feedback"
                                                        label="Name"
                                                        :placeholder="`${$t(
                                                            'Enter'
                                                        )} ${$t(
                                                            unique_product_identifiers_add[
                                                                key
                                                            ]
                                                        )}`"
                                                        v-model="item[key]"
                                                    ></b-form-input>
                                                    <b-form-invalid-feedback
                                                        id="Name-feedback"
                                                    >
                                                        {{
                                                            validationContext
                                                                .errors[0]
                                                        }}
                                                    </b-form-invalid-feedback>
                                                </b-form-group>
                                            </validation-provider>
                                        </b-col>

                                        <!-- Delete Button -->
                                        <b-col
                                            md="1"
                                            class="d-flex justify-content-center align-items-center"
                                        >
                                            <i
                                                @click="
                                                    deleteIdentifiers(index)
                                                "
                                                class="i-Close-Window text-25 text-danger"
                                            ></i>
                                        </b-col>
                                    </b-row>
                                </div>
                            </b-col>

                            <b-col
                                md="12 mb-1"
                                class="px-3"
                                v-show="detail.is_unique_product_identifier_set"
                            >
                                <!-- v-show="detail.is_shasi" -->
                                <p
                                    class="d-flex align-items-center gap-1"
                                    @click="addNewIdentifiers"
                                >
                                    <i class="i-Add text-25 mr-1"></i>
                                    <span>{{
                                        $t("Add_Shasi_Engine_Number")
                                    }}</span>
                                </p>
                            </b-col>



                            <b-col md="12">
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
                </span>

                <span v-else>
                    <b-form @submit.prevent="submit_Update_Detail">
                        <b-row>
                            <b-col md="12 mb-1">
                                <div class="card o-hidden mb-4">
                                    <div class="">
                                        <div class="table-responsive">
                                            <table
                                                id="user_table"
                                                class="table text-center"
                                            >
                                                <thead>
                                                    <!-- Header Row -->
                                                    <tr>
                                                        <th>#</th>
                                                        <th
                                                            v-for="(
                                                                value, key
                                                            ) in unique_product_identifiers_sub"
                                                            :key="key"
                                                        >
                                                            {{
                                                                value.value ||
                                                                ""
                                                            }}
                                                        </th>
                                                        <th>Action</th>
                                                    </tr>

                                                    <!-- Data Rows -->
                                                    <tr
                                                        v-for="(
                                                            item, index
                                                        ) in subIdentifiers"
                                                        :key="index"
                                                    >
                                                        <td>{{ index + 1 }}</td>
                                                        <td
                                                            v-for="(
                                                                header, key
                                                            ) in unique_product_identifiers_sub"
                                                            :key="key"
                                                        >
                                                            {{
                                                                item[header.key]
                                                            }}
                                                        </td>
                                                        <td>
                                                            <i
                                                                class="i-Close-Window text-25 text-danger"
                                                                @click="
                                                                    removeIdentifier(
                                                                        index
                                                                    )
                                                                "
                                                            ></i>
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

                            <!-- Imei or serial numbers -->
                            <b-col lg="12" md="12" sm="12">
                                <div id="autocomplete" class="autocomplete">
                                    <input
                                        :placeholder="$t('Search Identifiers')"
                                        @input="
                                            (e) =>
                                                (search_identifiers_input =
                                                    e.target.value)
                                        "
                                        @keyup="
                                            search_identifiers(
                                                search_identifiers_input
                                            )
                                        "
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
                                            v-for="product_fil in product_filter_identifiers"
                                            class="autocomplete-result"
                                            @mousedown="
                                                SearchProductIdentifiers(
                                                    product_fil
                                                )
                                            "
                                        >
                                            {{
                                                getResultIdentifiers(
                                                    product_fil
                                                )
                                            }}
                                        </li>
                                    </ul>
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
                </span>
            </b-modal>
        </validation-observer>
    </div>
</template>

<script>
import { mapGetters } from "vuex";
import NProgress from "nprogress";
import VueTagsInput from "@johmun/vue-tags-input";
import { localeConfigs,styles } from "../localeConfigs";
import * as CONSTANTS from './../../../../store/constants.js';;
export default {
    metaInfo: {
        title: "Create Adjustment",
    },
    data() {
        return {
            localeConfigs:localeConfigs,
            styles:styles,
            persianDate:"",
            focused: false,
            timer: null,
            search_input: "",
            tag: "",

            addIdentifiers: [],
            subIdentifiers: [],
            unique_product_identifiers_add: [],
            unique_product_identifiers_sub: [],
            product_filter_identifiers: [],
            product_filter: [],
            modalCheck: "add",
            isLoading: true,
            SubmitProcessing: false,
            Submit_Processing_detail: false,
            is_unique_product_identifier_set: false,
            warehouses: [],

            current_product_id: "",

            products: [],
            details: [],
            detail: {},
            adjustment: {
                id: "",
                notes: "",
                warehouse_id: "",
                date: new Date().toISOString().slice(0, 10),
            },
            product: {
                id: "",
                code: "",
                current: "",
                quantity: 1,
                name: "",
                product_id: "",
                detail_id: "",
                product_variant_id: "",
                unit: "",
                is_unique_product_identifier_set: 0,
                addIdentifiers: [],
                subIdentifiers: [],
                unit_cost: "",

            },
            symbol: "",
        };
    },

    methods: {
        addShasi() {
            if (!Array.isArray(this.shasiTag)) {
                this.shasiTag = []; // Ensure it's an array
            }
            this.shasiTag.push({ engine_number: "", shasi_number: "" });
        },
        delete_shasi(index) {
            if (this.shasiTag && Array.isArray(this.shasiTag)) {
                this.shasiTag.splice(index, 1);
            }
        },
        handleFocus() {
            this.focused = true;
        },

        handleBlur() {
            this.focused = false;
        },

        // Search Products
        search() {
            if (this.timer) {
                clearTimeout(this.timer);
                this.timer = null;
            }

            if (this.search_input.length < 1) {
                return (this.product_filter = []);
            }
            if (
                this.adjustment.warehouse_id != "" &&
                this.adjustment.warehouse_id != null
            ) {
                this.timer = setTimeout(() => {
                    const product_filter = this.products.filter(
                        (product) =>
                            product.code === this.search_input ||
                            product.barcode.includes(this.search_input)
                    );
                    if (product_filter.length === 1) {
                        this.SearchProduct(product_filter[0]);
                    } else {
                        this.product_filter = this.products.filter(
                            (product) => {
                                return (
                                    product.name
                                        .toLowerCase()
                                        .includes(
                                            this.search_input.toLowerCase()
                                        ) ||
                                    product.code
                                        .toLowerCase()
                                        .includes(
                                            this.search_input.toLowerCase()
                                        ) ||
                                    product.barcode
                                        .toLowerCase()
                                        .includes(
                                            this.search_input.toLowerCase()
                                        )
                                );
                            }
                        );
                    }
                }, 800);
            } else {
                this.makeToast(
                    "warning",
                    this.$t("SelectWarehouse"),
                    this.$t("Warning")
                );
            }
        },


        // identifiers start here

        getResultIdentifiers(result) {
            let identifiersArray = this.unique_product_identifiers_sub;
            result = Object.entries(result).map(([key, value]) => ({
                key,
                value,
            }));

            let identifiersOutput = "";
            identifiersArray.forEach((element, index) => {
                identifiersOutput +=
                    element.value + " " + result[index].value + "  ";
            });

            return identifiersOutput;
        },

        Modal_update_detail_identifier(detail) {

            this.identifiers = [];

            this.Modal_Updat_Detail(detail);

            console.log(this.identifiers, "identifiers");
            setTimeout(() => {
                NProgress.done();
                this.$bvModal.show("form_Update_Detail");
            }, 1000);
        },

        search_identifiers() {
            if (this.search_identifiers_input != "") {
                this.getIdentifiers(this.search_identifiers_input);
            }
        },

        getIdentifiers(input) {
            NProgress.start();
            NProgress.set(0.1);

            axios
                .get("get_identifiers_api", {
                    params: {
                        identifier: input,
                        product_id: this.current_product_id,
                        is_exist: true,
                    },
                })
                // product_id,
                .then((response) => {
                    NProgress.done();
                    console.log(response.data);
                    this.product_filter_identifiers = response.data;
                })
                .catch((error) => {
                    console.error(error);
                });
        },

        removeIdentifier(index) {
            this.subIdentifiers.splice(index, 1); // Remove the item at index from imeis array
        },

        SearchProductIdentifiers(result) {
            // Ensure imeis is properly initialized and is an array
            if (!Array.isArray(this.subIdentifiers)) {
                this.subIdentifiers = [];
            }

            console.log(result, this.subIdentifiers);

            const idExists = this.subIdentifiers.some((innerArray) => {
                // Ensure the current item is an array
                if (Array.isArray(innerArray)) {
                    return innerArray.some(
                        (imeiObj) =>
                            imeiObj.key === "id" && imeiObj.value === result.id
                    );
                }
                return false;
            });

            if (idExists) {
                this.makeToast(
                    "warning",
                    this.$t("subIdentifiers/Engine already exists."),
                    this.$t("Warning")
                );
            } else {
                this.subIdentifiers.push(result);

                console.log(this.subIdentifiers, "this.identifiers");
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
        // Remove a record from the array
        deleteIdentifiers(index) {
            this.addIdentifiers.splice(index, 1);
        },

        // identifiers end here

        //------ Show Modal Update Detail Product
        Modal_Updat_Detail(detail) {
            NProgress.start();
            NProgress.set(0.1);

            this.detail = {};

            this.detail.is_unique_product_identifier_set =
                detail.is_unique_product_identifier_set;
            this.addIdentifiers = [];
            this.subIdentifiers = [];
            this.current_product_id = "";
            this.tag = "";
            this.detail.name = detail.name;
            this.detail.detail_id = detail.detail_id;
            this.modalCheck = detail.type;
            this.detail.type = detail.type;



            if (detail.type == "add") {
                this.addIdentifiers = detail.addIdentifiers;
            } else {
                this.subIdentifiers = detail.subIdentifiers;

            }



            this.current_product_id = detail.product_id;
            setTimeout(() => {
                NProgress.done();

                this.$bvModal.show("form_Update_Detail");
            }, 1000);
        },
        //---------------- Submit Search Product-----------------\\
        SearchProduct(result) {
            this.product = {};
            if (
                this.details.length > 0 &&
                this.details.some((detail) => detail.code === result.code)
            ) {
                this.makeToast(
                    "warning",
                    this.$t("AlreadyAdd"),
                    this.$t("Warning")
                );
            } else {
                this.product.code = result.code;
                this.product.current = result.qte;
                if (result.qte < 1) {
                    this.product.quantity = result.qte;
                } else {
                    this.product.quantity = 1;
                }
                this.product.product_variant_id = result.product_variant_id;
                this.Get_Product_Details(result.id);
            }
            this.search_input = "";
            this.$refs.product_autocomplete.value = "";
            this.product_filter = [];
        },

        //---------------------- Event Get Value Search ------------------------------\\
        getResultValue(result) {
            return result.code + " " + "(" + result.name + ")";
        },

        showNotifDuplicate() {
            this.makeToast(
                "warning",
                this.$t("VariantDuplicate"),
                this.$t("Warning")
            );
        },

        Update_Detail() {
            NProgress.start();
            NProgress.set(0.1);
            this.Submit_Processing_detail = true;
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].detail_id === this.detail.detail_id) {
                    if (this.detail.type == "add") {
                        this.details[i].addIdentifiers =
                            this.detail.addIdentifiers;
                    } else if (this.detail.type == "sub") {
                        this.details[i].subIdentifiers =
                            this.detail.subIdentifiers;
                    }

                    this.$forceUpdate();
                }
            }

            setTimeout(() => {
                NProgress.done();
                this.Submit_Processing_detail = false;
                this.$bvModal.hide("form_Update_Detail");
            }, 1000);
        },

        //------------- Submit Validation Create Adjustment
        Submit_Adjustment() {
            this.$refs.Create_adjustment.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Create_Adjustment();
                }
            });
        },

        //---Submit Validation Update Detail
        submit_Update_Detail() {
            this.$refs.Update_Detail_purchase.validate().then((success) => {
                if (!success) {
                    return;
                } else {
                    if (this.detail.type == "add") {
                        this.detail.addIdentifiers = this.addIdentifiers;
                    } else {
                        this.detail.subIdentifiers = this.subIdentifiers;
                    }


                    this.Update_Detail();
                }
            });
        },

        //----------------Event Validation -----------------\\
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

        //---------------------- Event Select Warehouse ------------------------------\\
        Selected_Warehouse(value) {
            this.search_input = "";
            this.product_filter = [];
            this.Get_Products_By_Warehouse(value);
        },

        //------------------------------------ Get Products By Warehouse -------------------------\\

        Get_Products_By_Warehouse(id) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get("get_Products_by_warehouse/" + id + "?stock=" + 0 + "&isAdjustment=" + true)
                .then((response) => {
                    this.products = response.data.data;
                    NProgress.done();
                })
                .catch((error) => {});
        },

        //----------------------------------------- Add Product To list -------------------------\\
        add_product() {
            if (this.details.length > 0) {
                // this.detail_order_id();
                this.product.detail_id = this.details.length + 1;
            } else if (this.details.length === 0) {
                this.product.detail_id = 1;
            }
            this.details.unshift(this.product);
            if (this.product.is_unique_product_identifier_set) {
                this.Modal_Updat_Detail(this.product);
            }
        },

        //-----------------------------------Verified QTY ------------------------------\\
        Verified_Qty(detail, id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].code === detail.code) {
                    if (isNaN(detail.quantity)) {
                        this.details[i].quantity = detail.current;
                    }

                    if (
                        detail.type == "sub" &&
                        detail.quantity > detail.current
                    ) {
                        this.makeToast(
                            "warning",
                            this.$t("LowStock"),
                            this.$t("Warning")
                        );
                        this.details[i].quantity = detail.current;
                    } else {
                        this.details[i].quantity = detail.quantity;
                    }
                }
            }
            this.$forceUpdate();
        },

        //----------------------------------- Increment QTY ------------------------------\\
        increment(detail, id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].code == detail.code) {
                    if (detail.type == "sub") {
                        if (detail.quantity + 1 > detail.current) {
                            this.makeToast(
                                "warning",
                                this.$t("LowStock"),
                                this.$t("Warning")
                            );
                        } else {
                            this.formatNumber(this.details[i].quantity++, 2);
                        }
                    } else {
                        this.formatNumber(this.details[i].quantity++, 2);
                    }
                }
            }
            this.$forceUpdate();
        },

        addNewIdentifiers() {
            console.log("ok");
            this.addIdentifiers.push({});
        },

        //----------------------------------- Decrement QTY ------------------------------\\
        decrement(detail, id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].code == detail.code) {
                    if (detail.quantity - 1 > 0) {
                        if (
                            detail.type == "sub" &&
                            detail.quantity - 1 > detail.current
                        ) {
                            this.makeToast(
                                "warning",
                                this.$t("LowStock"),
                                this.$t("Warning")
                            );
                        } else {
                            this.formatNumber(this.details[i].quantity--, 2);
                        }
                    }
                }
            }
            this.$forceUpdate();
        },

        //------------------------------Formetted Numbers -------------------------\\
        formatNumber(number, dec) {
            if(number == null) return 0;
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

        //-----------------------------------Remove the product from the order list ------------------------------\\
        Remove_Product(product) {
            

            this.details = this.details.filter((item) => item.code !== product.code);
            this.details.map((item, index) => {
                item.detail_id = this.details.length - index;
                return item;
            });
         
        },

        //----------------------------------- Verified Quantity if Null Or zero ------------------------------\\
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

        //--------------------------------- Create New Adjustment -------------------------\\
        Create_Adjustment() {
            if (this.verifiedForm()) {
                this.SubmitProcessing = true;
                // Start the progress bar.
                NProgress.start();
                NProgress.set(0.1);
                axios
                    .post("adjustments", {
                        warehouse_id: this.adjustment.warehouse_id,
                        date: this.adjustment.date,
                        notes: this.adjustment.notes,
                        details: this.details,
                    })
                    .then((response) => {
                        // Complete the animation of theprogress bar.
                        NProgress.done();
                        this.SubmitProcessing = false;
                        this.$router.push({
                            name: "list_adjustment",
                        });

                        this.makeToast(
                            "success",
                            this.$t("Create.TitleAdjust"),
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
            }
        },

        //-------------------------------- detail order id -------------------------\\
        detail_order_id() {
            this.product.detail_id = 0;
            var len = this.details.length;
            this.product.detail_id = this.details[len - 1].detail_id + 1;
        },

        //---------------------------------Get Product Details ------------------------\\

        Get_Product_Details(product_id) {
            axios
                .get(
                    `products/${product_id}?variant_id=${
                        this.product.product_variant_id != null
                            ? this.product.product_variant_id
                            : " "
                    }`
                )
                .then((response) => {
                    console.log(response.data);
                    this.product.unit_cost = response.data.Unit_cost;
                    this.product.currencies = response.data.currencies;
                    this.product.product_id = response.data.id;
                    this.product.currentIndex = response.data.currentIndex;
                    this.product.is_unique_product_identifier_set =
                        response.data.is_unique_product_identifier_set;
                    this.product.name = response.data.name;
                    this.product.type = "add";
                    this.product.unit = response.data.unit;

                    this.product.addIdentifiers = [];
                    this.product.subIdentifiers = [];
                    this.add_product();
                });
        },

        //---------------------------------------Get Adjustment Elements ------------------------------\\
        Get_Elements() {
            axios
                .get("adjustments/create")
                .then((response) => {
                    this.warehouses = response.data.warehouses;
                    this.adjustment.warehouse_id = this.warehouses[0].id;


                    this.unique_product_identifiers_add =
                        response.data.unique_product_identifiers;
                    this.unique_product_identifiers_sub = Object.entries(
                        response.data.unique_product_identifiers
                    ).map(([key, value]) => ({ key, value }));
                    this.is_unique_product_identifier_set = parseInt(
                        response.data.is_unique_product_identifier_set
                    );
                    this.Get_Products_By_Warehouse(
                        this.adjustment.warehouse_id
                    );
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
    //----------------------------- Created function-------------------\\

    created() {
        this.Get_Elements();
    },
    components: { VueTagsInput },
};
</script>
