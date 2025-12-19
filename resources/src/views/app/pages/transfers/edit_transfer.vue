<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('EditTransfer')" :folder="$t('ListPurchases')" />

            <div class="mr-5">
                <a href="https://www.youtube.com/watch?v=KoHecROke9k" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <validation-observer ref="edit_transfer" v-if="!isLoading">
            <b-form @submit.prevent="Submit_Transfer">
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
                                                v-model="transfer.date"
                                            ></b-form-input>
                                            <shamsi-date-picker
                                                v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                                mode="single"
                                                :column="1"
                                                v-model="transfer.date"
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
                                <!-- From warehouse -->
                                <b-col lg="4" md="4" sm="12" class="mb-3">
                                    <validation-provider
                                        name="From Warehouse"
                                        :rules="{ required: true }"
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="
                                                $t('FromWarehouse') + ' ' + '*'
                                            "
                                        >
                                            <v-select
                                                :class="{
                                                    'is-invalid':
                                                        !!errors.length,
                                                }"
                                                :state=" errors[0] ? false : valid  ? true : null "
                                                :disabled="details.length > 0"
                                                @input="Selected_Warehouse"
                                                v-model="
                                                    transfer.from_warehouse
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

                                <!-- To warehouse -->
                                <b-col lg="4" md="4" sm="12" class="mb-3">
                                    <validation-provider
                                        name="To Warehouse"
                                        :rules="{ required: true }"
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="
                                                $t('ToWarehouse') + ' ' + '*'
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
                                                v-model="transfer.to_warehouse"
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t('Choose_Warehouse')
                                                "
                                                :options="
                                                    warehouses
                                                        .filter(
                                                            (warehouses) =>
                                                                warehouses.id !==
                                                                transfer.from_warehouse
                                                        )
                                                        .map((warehouses) => ({
                                                            label: warehouses.name,
                                                            value: warehouses.id,
                                                        }))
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
                                                            $t("Net Unit Cost")
                                                        }}
                                                    </th>
                                                    <th scope="col">
                                                        {{ $t("CurrentStock") }}
                                                    </th>
                                                    <th scope="col">
                                                        {{ $t("Qty") }}
                                                    </th>
                                                    <th scope="col">
                                                        {{ $t("Discount") }}
                                                    </th>
                                                    <!-- <th scope="col">{{$t('Tax')}}</th> -->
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
                                                            $t("Identifier/Serial No")
                                                        }}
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
                                                    <td colspan="9">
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
                                                            currencies[
                                                                detail
                                                                    .currentIndex
                                                            ].code
                                                        }}
                                                        {{ detail.Net_cost }}
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge badge-outline-warning"
                                                            >{{
                                                                formatNumber(
                                                                    detail.stock,
                                                                    2
                                                                )
                                                            }}
                                                            {{
                                                                detail.unitPurchase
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
                                                                    :max="
                                                                        detail.stock
                                                                    "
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
                                                                    <span v-show=" detail.no_unit !== 0 "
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
                                                        <span class="badge badge-success"
                                                            v-if=" detail.is_unique_product_identifier_set &&  detail.quantity !==  detail  ?.identifiers  ?.length " >
                                                            {{  detail?.identifiers  ?.length }}
                                                            {{  $t(  "identifiers_selected" ) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{
                                                            currencies[
                                                                detail
                                                                    .currentIndex
                                                            ].code
                                                        }}
                                                        {{ detail.discount }}
                                                    </td>
                                                    <!-- <td>{{ currencies[detail.currentIndex].code }} {{formatNumber(detail.taxe * detail.quantity , 2)}}</td> -->

                                                    <td>
                                                        {{
                                                            currencies[
                                                                detail
                                                                    .currentIndex
                                                            ].code
                                                        }}
                                                        {{ detail.tax }}
                                                    </td>

                                                    <td>
                                                        {{
                                                            currencies[
                                                                detail
                                                                    .currentIndex
                                                            ].code
                                                        }}
                                                        {{ detail.subtotal }}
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

                                                    <td
                                                        v-show="
                                                            detail.no_unit !== 0
                                                        "
                                                    >
                                                       
                                                        <i @click="delete_Product_Detail(detail)"
                                                            class="i-Close-Window text-25 text-danger"
                                                        ></i>
                                                    </td>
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
                                                        >{{ transfer.currency }}
                                                        {{ transfer.TaxNet }}
                                                        ({{
                                                            formatNumber(
                                                                transfer.tax_rate,
                                                                2
                                                            )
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
                                                    {{ transfer.currency }}
                                                    {{
                                                        transfer.discount.toFixed(
                                                            2
                                                        )
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="bold">
                                                    {{ $t("Shipping") }}
                                                </td>
                                                <td>
                                                    {{ transfer.currency }}
                                                    {{
                                                        transfer.shipping.toFixed(
                                                            2
                                                        )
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
                                                        style="
                                                            display: flex;
                                                            align-items: center;
                                                            gap: 0.5em;
                                                        "
                                                    >
                                                        <button
                                                            type="button"
                                                            class="input-group-text bv-no-focus-ring"
                                                            @click="
                                                                changeTheGeneralCurrency(
                                                                    transfer.totalCurrencyId
                                                                )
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
                                                                    transfer
                                                                        .totalCurrencyId
                                                                ]?.code
                                                            }}
                                                            <!-- @click="swapCurrency(detail.currentIndex, index)"> -->

                                                            <!-- {{ currencies[totalCurrencyId] }} -->
                                                        </button>
                                                        {{ GrandTotal }}</span
                                                    >
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Order Tax  -->
                                <b-col lg="3" md="3" sm="12" class="mb-3">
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
                                                        transfer.tax_rate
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
                                <b-col lg="3" md="3" sm="12" class="mb-3">
                                    <validation-provider
                                        name="Discount"
                                        :rules="{ regex: /^\d*\.?\d*$/ }"
                                        v-slot="validationContext"
                                    >
                                        <b-form-group :label="$t('Discount')">
                                            <b-input-group
                                                :append="
                                                    currencies[
                                                        transfer.totalCurrencyId
                                                    ]?.code
                                                "
                                            >
                                                <b-form-input
                                                    :state="
                                                        getValidationState(
                                                            validationContext
                                                        )
                                                    "
                                                    aria-describedby="Discount-feedback"
                                                    label="Discount"
                                                    v-model.number="
                                                        transfer.discount
                                                    "
                                                    @keyup="keyup_Discount()"
                                                ></b-form-input>
                                            </b-input-group>
                                            <b-form-invalid-feedback
                                                id="Discount-feedback"
                                                >{{
                                                    validationContext.errors[0]
                                                }}</b-form-invalid-feedback
                                            >
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <!-- Shipping  -->
                                <b-col lg="3" md="3" sm="12" class="mb-3">
                                    <validation-provider
                                        name="Shipping"
                                        :rules="{ regex: /^\d*\.?\d*$/ }"
                                        v-slot="validationContext"
                                    >
                                        <b-form-group :label="$t('Shipping')">
                                            <b-input-group
                                                :append="
                                                    currencies[
                                                        transfer.totalCurrencyId
                                                    ]?.code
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
                                                        transfer.shipping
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

                                <!-- Status  -->
                                <b-col lg="3" md="3" sm="12" class="mb-3">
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
                                                v-model="transfer.statut"
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t('Choose_Status')
                                                "
                                                :options="[
                                                    {
                                                        label: 'completed',
                                                        value: 'completed',
                                                    },
                                                    {
                                                        label: 'Pending',
                                                        value: 'pending',
                                                    },
                                                    {
                                                        label: 'ordered',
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
                                            v-model="transfer.notes"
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
                                            @click="Submit_Transfer"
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

        <!-- Modal Update Detail Product -->
        <validation-observer ref="Update_Detail">
            <b-modal
                hide-footer
                size="lg"
                id="form_Update_Detail"
                :title="detail.name"
            >
            <b-form @submit.prevent="submit_Update_Detail">
                    <b-row>
           

                        <b-col md="12 mb-1" >
                            <div class="card o-hidden mb-4">
                                <div class="">
                                    <div class="table-responsive">
                                        <table
                                            id="user_table"
                                            class="table text-center"
                                        >
                                            <thead>
                                                <tr>
                                                        <th>#</th>
                                                        <th v-for="(value, key) in unique_product_identifiers" :key="key">
                                                            {{ value.value || '' }}
                                                        </th>
                                                        <th>Action</th>
                                                    </tr>

                                                         <!-- Data Rows -->
                                                         <tr v-for="(item, index) in identifiers" :key="index">
                                                        <td>{{ index + 1 }}</td>
                                                        <td v-for="(header, key) in unique_product_identifiers" :key="key">
                                                            {{item[header.key]}}
                                                       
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

                                            </thead>
                                         
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </b-col>

                        <!-- Identifier or serial numbers -->
                        <b-col lg="12" md="12" sm="12" 
                        >
                            <div id="autocomplete" class="autocomplete">
                                <input
                                    :placeholder="$t('Search Identifiers')"
                                    @input=" (e) => (search_identifiers_input = e.target.value) "
                                    @keyup="search_identifiers(search_identifiers_input)"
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
                                        @mousedown=" SearchProductIdentifiers(product_fil) "
                                    >
                                        {{ getResultIdentifiers(product_fil) }}
                                    </li>
                                </ul>
                            </div>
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
        title: "Edit Transfer",
    },
    data() {
        return {
            localeConfigs:localeConfigs,
            styles:styles,
            focused: false,
            timer: null,
            search_input: "",
            product_filter: [],
            isLoading: true,
            search_input_imei: "",
            product_filter_imeis: [],
            current_product_id: "",
            SubmitProcessing: false,
            Submit_Processing_detail: false,
            is_unique_product_identifier_set:false,
            warehouses: [],
            search_identifiers_input : "",
            currencies: [],
            clients: [],
            products: [],
            identifiers:[],
            generalCurrencyId: 1,
            product_filter_identifiers: [],
            unique_product_identifiers:[],
            is_negative_warehouse: 1,

            is_imei_sat: false,
            is_shasi_set: false,
            details: [],
            imeis: [],
            shasi: [],
            detail: {},
            transfers: [],
            transfer: {
                id: "",
                date: "",
                statut: "",
                notes: "",
                client_id: "",
                currency_id: "",
                from_warehouse: "",
                to_warehouse: "",
                tax_rate: 0,
                TaxNet: 0,
                shipping: 0,
                totalCurrencyId: "",
                discount: 0,
            },
            total: 0,
            GrandTotal: 0,
            product: {
                id: "",
                code: "",
                stock: "",
                quantity: 1,
                discount: "",
                DiscountNet: "",
                discount_Method: "",
                purchase_unit_id: "",
                no_unit: "",
                name: "",
                unitPurchase: "",
                Net_cost: "",
                Total_cost: "",
                Unit_cost: "",
                subtotal: "",
                product_id: "",
                detail_id: "",
                taxe: "",
                tax_percent: "",
                tax_method: "",
                product_variant_id: "",
                is_unique_product_identifier_set: 0,
                del: "",
                etat: "",
                is_imei: "",
                is_shasi: "",
                imei_number: "",
                identifiers: [],
            },
        };
    },

    computed: {
        ...mapGetters(["currentUser","dateFormat"]),
        CONSTANTS() {
            return CONSTANTS;
        },
    },

    methods: {
        inputDiscount() {
            // console.log(this.details[index].subtotal, this.details[index].discount,this.details[index].quantity)
            // this.details[index].subtotal = this.details[index].subtotal - (this.details[index].DiscountNet * this.details[index].quantity);
            this.Calcul_Total();
        },

        changeTheGeneralCurrency(previousCurrencyId) {
            this.transfer.totalCurrencyId =
                (this.transfer.totalCurrencyId + 1) % this.currencies.length;
            this.transfer.discount =
                (this.transfer.discount /
                    this.currencies[previousCurrencyId].rate) *
                this.currencies[this.transfer.totalCurrencyId].rate;
            this.transfer.TaxNet =
                (this.transfer.TaxNet /
                    this.currencies[previousCurrencyId].rate) *
                this.currencies[this.transfer.totalCurrencyId].rate;
            this.transfer.shipping =
                (this.transfer.shipping /
                    this.currencies[previousCurrencyId].rate) *
                this.currencies[this.transfer.totalCurrencyId].rate;

            this.generalCurrencyId =
                this.currencies[this.transfer.totalCurrencyId].id;
            this.transfer.currency_id =
                this.currencies[this.transfer.totalCurrencyId].id;

            this.transfer.currency_id =
                this.currencies[this.transfer.totalCurrencyId].id;
            this.Calcul_Total();
        },

        swapCurrency(previousCurrencyId, i) {
            this.details[i].currentIndex =
                (this.details[i].currentIndex + 1) % this.currencies.length;
            // console.log(this.currencies[this.details[i].currentIndex]);

            this.details[i].currency_id =
                this.currencies[this.details[i].currentIndex].id;

            this.details[i].Net_cost =
                (this.details[i].Net_cost /
                    this.currencies[previousCurrencyId].rate) *
                this.currencies[this.details[i].currentIndex].rate;

            this.Update_Detail();
        },

        inputTransfer() {
            this.Update_Detail();
        },

        handleChange(units, detailId, selectedUnitId) {
            // console.log(units,detailId,selectedUnitId)

            if (selectedUnitId == null) {
                return;
            }
            let selectedUnit = units.find((unit) => unit.id == selectedUnitId);

            this.decheckingData = this.details.map((singleDetail) => {
                if (singleDetail.detail_id == detailId) {
                    // console.log(units);
                    // console.log(singleDetail);
                    // console.log(singleDetail.Net_cost);

                    for (let i = 0; i < this.details.length; i++) {
                        if (this.details[i].detail_id == detailId) {
                            // console.log(this.details[i].Net_cost, this.details[i].fix_price / parseInt(selectedUnit.operator_value), this.details[i].fix_price)

                            this.details[i].Net_cost =
                                this.details[i].fix_price /
                                parseInt(selectedUnit.operator_value);

                            this.Update_Detail();
                        }
                    }
                }
            });

            // Do something with selectedUnit
            // console.log(units,productId,selectedUnitId);
        },

        handleFocus() {
            this.focused = true;
        },

        handleBlur() {
            this.focused = false;
        },

        //--- Submit Validate Update Transfer
        Submit_Transfer() {
            this.$refs.edit_transfer.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Update_Transfer();
                }
            });
        },
        //---Submit Validation Update Detail
        submit_Update_Detail() {
            this.$refs.Update_Detail.validate().then((success) => {
                if (!success) {
                    return;
                } else {
                    this.detail.imeis = this.imeis;
                    this.detail.shasi = this.shasi;
                    this.detail.identifiers = this.identifiers;

                    this.Update_Detail();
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

        //---------------------------- Show Modal Update Detail Product
        Modal_Updat_Detail(detail) {
            console.log(detail);
            NProgress.start();
            NProgress.set(0.1);
            this.detail = {};
            this.current_product_id = "";
            this.detail.name = detail.name;
            this.detail.detail_id = detail.detail_id;
            this.detail.Unit_cost = detail.Unit_cost;
            this.detail.tax_method = detail.tax_method;
            this.detail.discount_Method = detail.discount_Method;
            this.detail.discount = detail.discount;
            this.detail.quantity = detail.quantity;
            this.detail.tax_percent = detail.tax_percent;
            this.detail.is_imei = detail.is_imei;
            this.detail.is_shasi = detail.is_shasi;
            this.detail.imei_number = detail.imei_number;

            if (!Array.isArray(this.imeis)) {
                this.imeis = [];
            }
            if (!Array.isArray(this.shasi)) {
                this.shasi = [];
            }

            this.imeis = detail.imeis;
            this.shasi = detail.shasi;

            this.identifiers = detail.identifiers;
            this.detail.is_unique_product_identifier_set = detail.is_unique_product_identifier_set;

            this.current_product_id = detail.product_id;

            // console.log(this.imeis);

            // console.log(this.imeis, detail.imeis);

            setTimeout(() => {
                NProgress.done();
                this.$bvModal.show("form_Update_Detail");
            }, 1000);
        },

        
        //---------------------------- Submit Update Detail Product

        Update_Detail() {
            NProgress.start();
            NProgress.set(0.1);
            this.Submit_Processing_detail = true;
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].detail_id === this.detail.detail_id) {
                    
                   
                
                    this.details[i].identifiers = this.detail.identifiers;


                    this.$forceUpdate();
                }
            }
            this.Calcul_Total();

            setTimeout(() => {
                NProgress.done();
                this.Submit_Processing_detail = false;
                this.$bvModal.hide("form_Update_Detail");
            }, 1000);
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
                this.transfer.from_warehouse != "" &&
                this.transfer.from_warehouse != null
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

        //-------------- get Result Value Search Product

        getResultValue(result) {
            return result.code + " " + "(" + result.name + ")";
        },

        //-------------- Submit Search Product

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
                this.product.no_unit = 1;
                this.product.stock = result.qte_transfer;
                if (result.qte_transfer < 1) {
                    this.product.quantity = result.qte_transfer;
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
                .get(
                    `get_Products_by_warehouse/${id}?stock=${this.transfer.from_warehouse}`
                )
                .then((response) => {
                    this.products = response.data.data;
                    NProgress.done();
                })
                .catch((error) => {});
        },

        //----------------------------------------- Add Product to order list -------------------------\\
        add_product() {
            if (this.details.length > 0) {
          
                this.product.detail_id = this.details.length + 1;
            } else if (this.details.length === 0) {
                this.product.detail_id = 1;
            }

            if (!this.is_negative_warehouse) {
                if (this.product.stock > 0) {
                    this.details.unshift(this.product);
                } else {
                    this.makeToast(
                        "warning",
                        this.$t(
                            `this item ${this.product.name} cannot be in stock, Please purchase`
                        ),
                        this.$t("Failed")
                    );
                }
            } else {
                this.details.unshift(this.product);
            }

            if (this.product.is_imei || this.product.is_shasi) {
                this.Modal_Updat_Detail(this.product);
            }
        },

        //-----------------------------------Verified QTY ------------------------------\\
        Verified_Qty(detail, id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].code == detail.code) {
                    if (isNaN(detail.quantity)) {
                        this.details[i].quantity = 1;
                    }
                    this.Calcul_Total();
                    this.$forceUpdate();
                }
            }
        },

        //-----------------------------------increment QTY ------------------------------\\

        increment(detail, id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].code == detail.code) {
                    if (!this.is_negative_warehouse) {                     
                        if (this.details[i].quantity < this.details[i].stock) {
                            this.details[i].quantity++;
                        } else {
                            this.makeToast(
                                "warning",
                                this.$t(
                                    `Quantity for item ${this.details[i].name} cannot exceed ${this.details[i].stock } stock.`
                                ),
                                this.$t("Failed")
                            );
                            this.details[i].quantity = this.details[i].stock;
                        }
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
                if (this.details[i].code == detail.code) {
                    if (this.details[i].quantity > 0) {
                        this.details[i].quantity--;
                    } else {
                        this.makeToast(
                            "warning",
                            this.$t(
                                `Quantity item ${this.details[i].name} cannot be less than zero.`
                            ),
                            this.$t("Failed")
                        );
                    }
                }
            }
            this.$forceUpdate();
            this.Calcul_Total();
        },

        //---------- keyup OrderTax
        keyup_OrderTax() {
            if (isNaN(this.transfer.tax_rate)) {
                this.transfer.tax_rate = 0;
            } else if (this.transfer.tax_rate == "") {
                this.transfer.tax_rate = 0;
                this.Calcul_Total();
            } else {
                this.Calcul_Total();
            }
        },

        //---------- keyup Discount

        keyup_Discount() {
            if (isNaN(this.transfer.discount)) {
                this.transfer.discount = 0;
            } else if (this.transfer.discount == "") {
                this.transfer.discount = 0;
                this.Calcul_Total();
            } else {
                this.Calcul_Total();
            }
        },

        //---------- keyup Shipping

        keyup_Shipping() {
            if (isNaN(this.transfer.shipping)) {
                this.transfer.shipping = 0;
            } else if (this.transfer.shipping == "") {
                this.transfer.shipping = 0;
                this.Calcul_Total();
            } else {
                this.Calcul_Total();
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

        //-----------------------------------------Calcul Total ------------------------------\\
        Calcul_Total() {
            this.total = 0;
            for (var i = 0; i < this.details.length; i++) {
                // Check if quantity exceeds stock
                if (!this.is_negative_warehouse) {
                    let updateStock =  this.details[i].stock + this.details[i].qte_copy;
                    if (this.details[i].quantity > updateStock) {
                            
                        this.details[i].quantity = updateStock;
                        this.makeToast(
                            "warning",
                            this.$t(
                                `Quantity for item ${this.details[i].name} cannot exceed stock.`
                            ),
                            this.$t("Failed")
                        );
                    }
                }
                var tax = this.details[i].taxe * this.details[i].quantity;
                this.details[i].subtotal = parseFloat(
                    this.details[i].quantity * this.details[i].Net_cost + tax
                );
                this.details[i].subtotal = parseFloat(
                    this.details[i].subtotal -
                        this.details[i].DiscountNet * this.details[i].quantity
                );
                this.total = parseFloat(
                    this.total +
                        (this.details[i].subtotal /
                            this.currencies[this.details[i].currentIndex]
                                .rate) *
                            this.currencies[this.transfer.totalCurrencyId].rate
                );
            }

            const total_without_discount = parseFloat(
                this.total - this.transfer.discount
            );
            this.transfer.TaxNet = parseFloat(
                (total_without_discount * this.transfer.tax_rate) / 100
            );
            this.GrandTotal = parseFloat(
                total_without_discount +
                    this.transfer.TaxNet +
                    this.transfer.shipping
            );

            var grand_total = this.GrandTotal.toFixed(2);
            this.GrandTotal = parseFloat(grand_total);
        },

        //-----------------------------------Delete Detail Product ------------------------------\\
        delete_Product_Detail(product) {
            
            this.details = this.details.filter((item) => item.code !== product.code);
            this.details.map((item, index) => {
                item.detail_id = this.details.length - index;
                return item;
            });
            this.Calcul_Total();
        },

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
                        is_exist:true,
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

          SearchProductIdentifiers(result) {
            // Ensure imeis is properly initialized and is an array
            if (!Array.isArray(this.identifiers)) 
            {
                this.identifiers = [];
            }
          
            const idExists = this.identifiers.some(item => item.custom_unique_number1 === result.custom_unique_number1);

            if (idExists) 
            {
                this.makeToast( "warning", this.$t("identifiers/Engine already exists."),  this.$t("Warning") );
            }
            else 
            {
                this.identifiers.push(result);
            
                this.errorMessage = "";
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


        Modal_update_detail_identifier(detail){
            this.imeis = [];
            this.shasi = [];
            this.identifiers = [];
          

            this.Modal_Updat_Detail(detail)

            console.log(this.identifiers, 'identifiers');
            setTimeout(() => {
                    NProgress.done();
                    this.$bvModal.show("form_Update_Detail");
                }, 1000);
        },
        // identifiers end here

        //-----------------------------------verified Order List ------------------------------\\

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

        //--------------------------------- Update transfer -------------------------\\
        Update_Transfer() {
            if (this.verifiedForm()) {
                this.SubmitProcessing = true;
                // Start the progress bar.
                NProgress.start();
                NProgress.set(0.1);
                let id = this.$route.params.id;
                axios
                    .put(`transfers/${id}`, {
                        transfer: this.transfer,
                        details: this.details,
                        GrandTotal: this.GrandTotal,
                    })
                    .then((response) => {
                        this.makeToast(
                            "success",
                            this.$t("Update_Transfer_Successfuly"),
                            this.$t("Success")
                        );
                        NProgress.done();
                        this.SubmitProcessing = false;

                        this.$router.push({ name: "transfer_list" });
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

        //-------------------------------- Get Last Detail Id -------------------------\\
        Last_Detail_id() {
            this.product.detail_id = 0;
            var len = this.details.length;
            this.product.detail_id = this.details[len - 1].detail_id + 1;
        },

        //---------------------------------Get Product Details ------------------------\\

        Get_Product_Details(product_id) {
            axios
                .get(
                    `products/${product_id}?warehouse_id=${
                        this.transfer.from_warehouse
                    }&variant_id=${
                        this.product.product_variant_id != null
                            ? this.product.product_variant_id
                            : " "
                    }`
                )
                .then((response) => {
                    this.product.del = 0;
                    this.product.id = 0;
                    this.product.etat = "new";
                    this.product.discount = 0;
                    this.product.DiscountNet = 0;
                    this.product.discount_Method = "2";
                    this.product.product_id = response.data.id;
                    this.product.name = response.data.name;
                    this.product.Net_cost = response.data.Net_cost;
                    this.product.Unit_cost = response.data.Unit_cost;
                    this.product.taxe = response.data.tax_price;
                    this.product.stock = response.data.stock;

                    this.product.tax_method = response.data.tax_method;
                    this.product.tax_percent = response.data.tax_percent;
                    this.product.unitPurchase = response.data.unitPurchase;
                    this.product.purchase_unit_id =
                        response.data.purchase_unit_id;
                    this.product.is_imei = response.data.is_imei;
                    this.product.is_shasi = response.data.is_shasi;
                    this.product.currency_id = response.data.currency_id;
                    this.product.currentIndex = response.data.currentIndex;
                    this.product.currentUnits = response.data.units;
                    
                    this.product.imei_number = "";
                    this.product.is_imei_sat = response.data.is_imei_sat;
                    this.product.is_shasi_set = response.data.is_shasi_set;
                    this.product.is_unique_product_identifier_set = response.data.is_unique_product_identifier_set;
                    
                    this.add_product();
                    this.Calcul_Total();
                });
        },

        //--------------------------------------- Get Elements ------------------------------\\
        GetElements() {
            let id = this.$route.params.id;
            axios
                .get(`transfers/${id}/edit`)
                .then((response) => {
                    console.log(response.data , 'transfer');
                    this.transfer = response.data.transfer;

                    this.details = response.data.details.reverse();


                    this.warehouses = response.data.warehouses;
                    this.is_imei_sat = parseInt(response.data.is_imei_sat);
                    this.is_shasi_set = parseInt(response.data.is_shasi_set);
                    this.currencies = response.data.currencies;
                    this.transfer.currency_id = this.transfer.currency_id;
                    this.is_unique_product_identifier_set = parseInt(response.data.is_unique_product_identifier_set);
                    this.unique_product_identifiers = Object.entries(response.data.unique_product_identifiers).map(([key, value]) => ({ key, value }));
                    this.warehouses = response.data.warehouses;
                    this.is_negative_warehouse =
                        response.data.is_negative_warehouse;
                    this.Get_Products_By_Warehouse( this.transfer.from_warehouse  );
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
