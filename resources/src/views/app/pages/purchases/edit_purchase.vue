<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('EditPurchase')" :folder="$t('ListPurchases')" />

<div class="mr-5">
                <a href="https://www.youtube.com/watch?v=pyB9KjN2VUA" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <validation-observer ref="edit_purchase" v-if="!isLoading">
            <b-form @submit.prevent="Submit_Purchase">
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
                                                v-model="purchase.date"
                                            ></b-form-input>
                                             <!-- Hijri-Shamsi Date Picker -->
                                             <shamsi-date-picker
                                                v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                                mode="single"
                                                :column="1"
                                                v-model="purchase.date"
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
                                <!-- Supplier -->
                                <b-col lg="4" md="4" sm="12" class="mb-3">
                                    <validation-provider
                                        name="Stakeholder"
                                        :rules="{ required: true }"
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="$t('Stakeholder') + ' ' + '*'"
                                        >
                                            <v-select
                                            :disabled="true"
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
                                                v-model="purchase.people_id"
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t('Choose_Stakeholder')
                                                "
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

                                <!-- warehouse -->
                                <b-col lg="4" md="4" sm="12" class="mb-3">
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
                                                v-model="purchase.warehouse_id"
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
                                                    <th
                                                        scope="col"
                                                        v-if="is_expiryDate"
                                                    >
                                                        {{ $t("ExpireDate") }}
                                                    </th>
                                                    <th
                                                        scope="col"
                                                        v-if="
                                                            is_manufactureDate
                                                        "
                                                    >
                                                        {{
                                                            $t(
                                                                "Manufacture Date"
                                                            )
                                                        }}
                                                    </th>
                                                    <th
                                                        scope="col"
                                                        v-if="is_batch_no_set"
                                                    >
                                                        {{ $t("BatchNo") }}
                                                    </th>
                                                    <th scope="col">
                                                        {{
                                                            $t("Net_Unit_Cost")
                                                        }}
                                                    </th>
                                                    <th scope="col">
                                                        {{ $t("Total_Cost") }}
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
                                                    <!-- <th scope="col">
                                                        {{ $t("Tax") }}
                                                    </th> -->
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
                                                        <span>{{ detail.code }}</span> <br />
                                                        <span class="badge badge-success" >{{ detail.name }}</span>
                                                    </td>

                                                    <td v-if="is_expiryDate">
                                                     
                                                        <span v-if="detail.is_expire_date == 1" style=" display: flex; ">
                                                            <input
                                                                class="input-group-text bv-no-focus-ring mb-3"
                                                                type="date"
                                                                style="padding: 0.4em; "
                                                                v-model=" detail.expiry_date"
                                                            />
                                                            
                                                        </span>
                                                        <span v-else>
                                                            <span class="badge" >expiry date not sat</span
                                                            >
                                                        </span>
                                                        <!-- </span> -->
                                                    </td>
                                                    <td v-if="is_manufactureDate" >
                                                     
                                                        <span v-if=" detail.is_manufacture_date == 1" style=" display: flex; " >
                                                            <input
                                                                class="input-group-text bv-no-focus-ring mb-3"
                                                                type="date"
                                                                style=" padding: 0.4em; "
                                                                v-model=" detail.manufacture_date
                                                                "
                                                            />
                                                            
                                                        </span>
                                                        <span v-else>
                                                            <span class="badge"
                                                                >Manufacture
                                                                date not
                                                                sat</span
                                                            >
                                                        </span>
                                                        <!-- </span> -->
                                                    </td>
                                                    
                                                    <td v-if="is_batch_no_set">
                                                        <span v-if="detail.is_batch_no_set == 1 " style=" display: flex;  " >
                                                            <input
                                                                class="bv-no-focus-ring mb-3"
                                                                type="text"
                                                                style=" padding: 0.4em; "
                                                                v-model="detail.batch_no "
                                                            />
                                                        </span>
                                                        <span v-else>
                                                            <span class="badge">Batch Number not sat</span>
                                                        </span>
                                                        <!-- </span> -->
                                                    </td>
                                                    <td>
                                                        <fieldset class="form-group" id="__BVID__175" style="width: 140px" >
                                                            <div tabindex="-1" role="group" class="bv-no-focus-ring" >
                                                                <div role="group" class="input-group mb-1" >
                                                                    <div class="input-group-prepend" >
                                                                        <button
                                                                            type="button"
                                                                            class="input-group-text bv-no-focus-ring"
                                                                            style="
                                                                                cursor: pointer;
                                                                                background-color: #8b5cf6;
                                                                                color: #ffffff;
                                                                                font-weight: 500;
                                                                            "
                                                                            @click="swapCurrency( detail.currentIndex, index  ) "
                                                                        >
                                                                            {{ currencies[ detail .currentIndex ] .code }}
                                                                        </button>
                                                                    </div>
                                                                    <input  v-model.number="detail.Net_cost"
                                                                        @keyup="inputPurchase"
                                                                     
                                                                        type="text"
                                                                        placeholder="Amount"
                                                                        class="form-control"
                                                                    />
                                                                </div>
                                                            </div>
                                                        </fieldset>
                                                    </td>

                                                    <td>
                                                      
                                                        <b-form-group
                                                            style="
                                                                display: flex;
                                                                align-items: center;
                                                                width: 140px;
                                                            "
                                                        >
                                                            <b-input-group
                                                                :append="
                                                                    currencies[
                                                                        detail
                                                                            .currentIndex
                                                                    ].code
                                                                "
                                                            >
                                                                <b-form-input
                                                                    aria-describedby="Discount-feedback"
                                                                    label="Total Cost"
                                                                    v-model.number=" detail.total_cost "
                                                                   
                                                                ></b-form-input>
                                                            </b-input-group>
                                                          
                                                        </b-form-group>
                                                        
                                                    </td>

                                                    <td>
                                                        <span
                                                            class="badge badge-outline-warning"
                                                            >{{ detail.stock }}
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
                                                                            increment(detail, detail.detail_id )
                                                                        "
                                                                        >+</span
                                                                    >
                                                                </b-input-group-append>
                                                            </b-input-group>
                                                        </div>
                                                        <span
                                                            class="badge badge-success"
                                                            v-if="
                                                                detail.is_unique_product_identifier_set &&
                                                                detail.quantity !==
                                                                    detail.identifiers
                                                                        .length
                                                            "
                                                            >{{
                                                                detail.identifiers
                                                                    .length
                                                            }}
                                                            {{
                                                                $t(
                                                                    "identifiers_selected"
                                                                )
                                                            }}</span
                                                        >
                                                        
                                                    </td>
                                                    <td
                                                        style="
                                                            display: flex;
                                                            align-items: center;
                                                        "
                                                    >
                                                    <b-button
                                                                        variant="light"
                                                                        @click="
                                                                            toggleDiscountDetail(
                                                                            detail.detail_id
                                                                            )
                                                                        "
                                                                        class="symbol-button"
                                                                    >
                                                        {{
                                                           detail.discount_symbol
                                                        }}
                                                                    </b-button>

                                                        <b-input-group
                                                            style="
                                                                width: 80px;
                                                                margin-left: 5px;
                                                            "
                                                        >
                                                            <input
                                                                type="text"
                                                                class="form-control"
                                                                v-model.number="
                                                                    detail.DiscountNet
                                                                "
                                                                @keyup="
                                                                    inputDiscount
                                                                "
                                                            />
                                                        </b-input-group>
                                                        <!-- {{
                                                            formatNumber(
                                                                detail.DiscountNet *
                                                                    detail.quantity,
                                                                2
                                                            )
                                                        }} -->
                                                    </td>
                                                    <!-- <td>
                                                        {{ currencies[detail.currentIndex].code }}
                                                        {{
                                                            formatNumber(
                                                                detail.taxe *
                                                                detail.quantity,
                                                                2
                                                            )
                                                        }}
                                                    </td> -->
                                                    <td>
                                                        {{
                                                            currencies[
                                                                detail
                                                                    .currentIndex
                                                            ].code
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
                                                                detail.is_unique_product_identifier_set"
                                                        >
                                                            <button
                                                                @click="
                                                                    Modal_Updat_Detail(
                                                                        detail
                                                                    )
                                                                "
                                                                class="btn btn-info btn-icon m-1"
                                                                type="button"
                                                                style="
                                                                    background-color: #8b5cf6;
                                                                "
                                                            >
                                                                <span
                                                                    class="link-icon me-3"
                                                                >
                                                                    <i
                                                                        class="i-RSS"
                                                                        style="
                                                                            color: white;
                                                                        "
                                                                    ></i>
                                                                </span>
                                                            </button>
                                                        </span>

                                                        <span
                                                            v-else
                                                            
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
                                                        <i
                                                            @click="
                                                                delete_Product_Detail(
                                                                    detail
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
                                    <table class="table table-striped table-sm">
                                        <tbody>
                                            <!-- <tr>
                                                <td class="bold">
                                                    {{ $t("OrderTax") }}
                                                </td>
                                                <td>
                                                    <span
                                                        >{{ purchase.currency }}
                                                        {{
                                                            parseFloat(
                                                                purchase.TaxNet
                                                            ).toFixed(2)
                                                        }}
                                                        ({{
                                                                purchase.tax_rate,

                                                        }}
                                                        %)</span
                                                    >
                                                </td>
                                            </tr> -->
                                            <tr>
                                                <td class="bold">
                                                    {{ $t("Discount") }}
                                                </td>
                                                <td>
                                                    {{ discountSymbol }}
                                                    {{
                                                        parseFloat(
                                                            purchase.discount
                                                        ).toFixed(2)
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="bold">
                                                    {{ $t("Shipping") }}
                                                </td>
                                                <td>
                                                    {{ purchase.currency }}
                                                    {{
                                                        parseFloat(
                                                            purchase.shipping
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
                                                        style="
                                                            display: flex;
                                                            align-items: center;
                                                            gap: 0.5em;
                                                        "
                                                    >
                                                        <!-- {{
                                                        currentUser.currency
                                                    }} -->

                                                        <button
                                                            type="button"
                                                            class="input-group-text bv-no-focus-ring"
                                                            @click="
                                                                changeTheGeneralCurrency(
                                                                    purchase.totalCurrencyId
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
                                                                    purchase
                                                                        .totalCurrencyId
                                                                ]?.code
                                                            }}
                                                            <!-- @click="swapCurrency(detail.currentIndex, index)"> -->

                                                            <!-- {{ currencies[totalCurrencyId] }} -->
                                                        </button>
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

                           

                                <!-- Discount -->
                                <b-col lg="3" md="4" sm="12" class="mb-3">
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
                                                        purchase.discount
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
                                                        purchase.totalCurrencyId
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
                                                        purchase.shipping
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

                                <b-col lg="3" md="3" sm="12" class="mb-3">
                                    <b-form-group
                                        :label="$t('CustomBillNumber')"
                                    >
                                        <b-input-group>
                                            <b-form-input
                                                aria-describedby="CustomBillNumber-feedback"
                                                label="CustomBillNumber"
                                                v-model="
                                                    purchase.customeBillNumber
                                                "
                                            ></b-form-input>
                                        </b-input-group>
                                    </b-form-group>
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
                                                v-model="purchase.statut"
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
                                            v-model="purchase.notes"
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
                                            @click="Submit_Purchase"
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
        <!-- Show Modal Update Detail Product -->
        <validation-observer ref="Update_Detail_purchase">
            <b-modal
                hide-footer
                size="lg"
                id="form_Update_Detail"
                :title="detail.name"
            >
                <b-form @submit.prevent="submit_Update_Detail">
                    <b-row>
                    
                        <b-col md="12 mb-1" v-show="detail.is_unique_product_identifier_set">
        <div v-for="(item, index) in identifiers" :key="index">
            <b-row class="px-3">
                <!-- Name -->

                
                <b-col v-for="(identifier, key) in unique_product_identifiers" :key="key" md="10">
                        <validation-provider
                            name="Name"
                            :rules="{
                                required: true,
                                min: 3,
                                max: 55
                            }"
                            v-slot="validationContext"
                        >
                            <b-form-group :label="`${$t(unique_product_identifiers[key])} *`">
                                <b-form-input
                                    :state="getValidationState(validationContext)"
                                    aria-describedby="Name-feedback"
                                    label="Name"
                                    :placeholder="`${$t('Enter')} ${$t(unique_product_identifiers[key])}`"
                                    v-model="item[key]"
                                ></b-form-input>
                                <b-form-invalid-feedback id="Name-feedback">
                                    {{ validationContext.errors[0] }}
                                </b-form-invalid-feedback>
                            </b-form-group>
                        </validation-provider>
                </b-col>

                <!-- Delete Button -->
                <b-col md="1" class="d-flex justify-content-center align-items-center">
                    <i @click="deleteIdentifiers(index)" class="i-Close-Window text-25 text-danger"></i>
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
                                @click="addIdentifiers"
                            >
                                <i class="i-Add text-25 mr-1"></i>
                                <span>{{ $t("Add_Shasi_Engine_Number") }}</span>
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
            </b-modal>
        </validation-observer>
    </div>
</template>

<script>
import { mapActions, mapGetters } from "vuex";
import DatePicker from "vue-persian-datetime-picker";
import jMoment from "moment-jalaali";
import VueTagsInput from "@johmun/vue-tags-input";
import NProgress from "nprogress";
// const jMoment = require('jalali-moment');
import { localeConfigs,styles } from "../localeConfigs";
import * as CONSTANTS from './../../../../store/constants.js';;

export default {
    metaInfo: {
        title: "Edit Purchase",
    },
    data() {
        return {
            localeConfigs:localeConfigs,
            styles:styles,
            miladiDate: new Date(),
            jalaliDate: "",
            differenceInSeconds: 0,
            currencies: [],

            checkDate: new Date(),
            focused: false,
            timer: null,
            search_input: "",
            product_filter: [],
            isLoading: true,
            SubmitProcessing: false,
            Submit_Processing_detail: false,
            warehouses: [],
            suppliers: [],
            
            identifiers:[],
            unique_product_identifiers:[],
            tag: "",
            
            is_unique_product_identifier_set:false,

            products: [],
            details: [],
            detail: {},
            purchases: [],
            purchase: {
                id: "",
                statut: "",
                date: "",
                notes: "",
                people_id: "",
                warehouse_id: "",
                currency: "",
                tax_rate: 0,
                generalCurrencyId: "",

                TaxNet: 0,
                shipping: 0,
                discount: 0,
                discountNet: 0,
            },
            total: 0,
            GrandTotal: 0,
            is_expiryDate_set: 0,
            is_manufactureDate_set: 0,
            is_expiryDate: false,
            is_manufacutreDate: false,
            is_batch_no_set: false,
            discountSymbol:"",
            product: {
                id: "",
                code: "",
                brand: "",
                stock: "",
                quantity: 1,
                discount: "",
                DiscountNet: "",
                discount_Method: "",
                name: "",
                no_unit: "",
                unitPurchase: "",
                purchase_unit_id: "",
                Net_cost: "",
                Unit_cost: "",
                total_cost: "",
                currentIndex: "",
                subtotal: "",
                product_id: "",
                detail_id: "",
                taxe: "",
                tax_percent: "",
                tax_method: "",
                product_variant_id: "",
               

                is_expire_date : 0,
                is_manufacture_date : 0,
                is_batch_no_set: false,

                expiry_date : "",
                manufacture_date : "",
                batch_no: "",

                identifiers: [],
                del: "",
                is_unique_product_identifier_set : "",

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
        
        addIdentifiers() {
            this.identifiers.push({});
        },
        // Remove a record from the array
        deleteIdentifiers(index) {
            this.identifiers.splice(index, 1);
        },
        inputDiscount() {
            this.Calcul_Total();
        },

        changeTheGeneralCurrency(previousCurrencyId) {
            this.purchase.totalCurrencyId =
                (this.purchase.totalCurrencyId + 1) % this.currencies.length;
            this.purchase.discount =
                (this.purchase.discount /
                    this.currencies[previousCurrencyId].rate) *
                this.currencies[this.purchase.totalCurrencyId].rate;
            this.purchase.TaxNet =
                (this.purchase.TaxNet /
                    this.currencies[previousCurrencyId].rate) *
                this.currencies[this.purchase.totalCurrencyId].rate;
            this.purchase.shipping =
                (this.purchase.shipping /
                    this.currencies[previousCurrencyId].rate) *
                this.currencies[this.purchase.totalCurrencyId].rate;

            this.generalCurrencyId =
                this.currencies[this.purchase.totalCurrencyId].id;
            this.Calcul_Total();
        },
        inputPurchase() {
            this.Update_Detail();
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

            this.details[i].total_cost =
                (this.details[i].total_cost /
                    this.currencies[previousCurrencyId].rate) *
                this.currencies[this.details[i].currentIndex].rate;

            this.Update_Detail();
        },

        handleDateChange(i) {
            if (this.details[i].currentLocale == "en") {
                let updateDate = jMoment(
                    this.details[i].formattedExpiryDate,
                    "jYYYY/jM/jD"
                ).toDate();
                console.log(updateDate.toISOString().split("T")[0]);
                this.details[i].changeExpiry = updateDate
                    .toISOString()
                    .split("T")[0];
                this.details[i].is_date_changed = true;
            } else {
                this.details[i].changeExpiry =
                    this.details[i].formattedExpiryDate;
                this.details[i].is_date_changed = true;
            }
          
        },

        handleFocus() {
            this.focused = true;
        },

        handleBlur() {
            this.focused = false;
        },

        //--- Submit Validate Update Purchase
        Submit_Purchase() {
            this.$refs.edit_purchase.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Update_Purchase();
                }
            });
        },
        checkTotalCost(){
            for (var i = 0; i < this.details.length; i++) {
                const totalCost = this.details[i].total_cost;
                const netCost = this.details[i].Net_cost;
                const isValid = /^\d*\.?\d*$/.test(totalCost);
                const isValidNetCost = /^\d*\.?\d*$/.test(netCost) ;

                if (!isValid) {
                this.details[i].total_cost = "0";
                }
                if(!isValidNetCost){
                    this.details[i].Net_cost = "0";
                }

            if (this.details[i].total_cost < this.details[i].Net_cost) {
                    this.details[i].total_cost = this.details[i].Net_cost;
                    this.makeToast(
                        "warning",
                        this.$t(
                            `total cost for item ${this.details[i].name} cannot be less than net cost.`
                        ),
                        this.$t("Failed")
                    );
                }
            }
        },
        //---Submit Validation Update Detail
        submit_Update_Detail() {
            this.$refs.Update_Detail_purchase.validate().then((success) => {
                if (!success) {
                    return;
                } else {
                 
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

        //------  Show Modal Update Detail Product
        Modal_Updat_Detail(detail) {
            NProgress.start();
            NProgress.set(0.1);
            this.detail = {};
       
            this.identifiers = [];
            this.tag = "";
            this.detail.name = detail.name;
            this.detail.detail_id = detail.detail_id;
            this.detail.Unit_cost = detail.Unit_cost;
            this.detail.tax_method = detail.tax_method;
            this.detail.discount_Method = detail.discount_Method;
            this.detail.discount = detail.discount;
            this.detail.quantity = detail.quantity;
            this.detail.tax_percent = detail.tax_percent;
                
            this.detail.is_unique_product_identifier_set = detail.is_unique_product_identifier_set;
            this.identifiers = detail.identifiers;


            setTimeout(() => {
                NProgress.done();
                this.$bvModal.show("form_Update_Detail");
            }, 1000);
        },

        showNotifDuplicate() {
            this.makeToast(
                "warning",
                this.$t("VariantDuplicate"),
                this.$t("Warning")
            );
        },

        //------ Submit Detail Product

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
                this.purchase.warehouse_id != "" &&
                this.purchase.warehouse_id != null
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
                                    product.brand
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

        //------  get Result Value Search Products

        getResultValue(result) {
            const brandDisplay = result.brand ? `(${result.brand})` : "";
            return `${result.code} (${result.name}) ${brandDisplay}`;
        },

        //------  Submit Search Products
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
                this.product.quantity = 1;
                this.product.no_unit = 1;
                this.product.stock = result.qte_purchase;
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
                .get("get_Products_by_warehouse/" + id + "?stock=" + 0)
                .then((response) => {
                    this.products = response.data.data;
                    NProgress.done();
                })
                .catch((error) => {});
        },

        //----------------------------------------- Add Product -------------------------\\
        add_product() {
            if (this.details.length > 0) {
                // this.Last_Detail_id();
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
                    this.details[i].quantity++;
                }
            }
            this.$forceUpdate();
            this.Calcul_Total();
        },

        //-----------------------------------decrement QTY ------------------------------\\

        decrement(detail, id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].code == detail.code) {
                    if (detail.quantity - 1 > 0) {
                        this.details[i].quantity--;
                    }
                }
            }
            this.$forceUpdate();
            this.Calcul_Total();
        },

        //---------- keyup OrderTax
        keyup_OrderTax() {
            if (isNaN(this.purchase.tax_rate)) {
                this.purchase.tax_rate = 0;
            } else if (this.purchase.tax_rate == "") {
                this.purchase.tax_rate = 0;
                this.Calcul_Total();
            } else {
                this.Calcul_Total();
            }
        },

        //---------- keyup Discount

        keyup_Discount() {
            if (isNaN(this.purchase.discount)) {
                this.purchase.discount = 0;
            } else if (this.purchase.discount == "") {
                this.purchase.discount = 0;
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
        toggleDiscountDetail(detail_id) {
            const detailIndex = this.details.findIndex((detail) => detail.detail_id === detail_id);
            console.log('currencies',this.currencies)
            if (detailIndex !== -1) {
                const detail = this.details[detailIndex];
                console.log('detail edit',detail)
                detail.discount_symbol = detail.discount_symbol === "%"
                ? `${this.currencies[detail.currentIndex]?.code}`
                : "%";
                this.details = [...this.details];
            }
            this.Calcul_Total();
        },
        //---------- keyup Shipping

        keyup_Shipping() {
            if (isNaN(this.purchase.shipping)) {
                this.purchase.shipping = 0;
            } else if (this.purchase.shipping == "") {
                this.purchase.shipping = 0;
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
                var tax = this.details[i].taxe * this.details[i].quantity;

                if (this.details[i].Net_cost > this.details[i].total_cost) {
                    this.details[i].total_cost = this.details[i].Net_cost;
                }

                this.details[i].subtotal = parseFloat(
                    this.details[i].quantity * this.details[i].Net_cost + tax
                );
                //!detail discount
                let detailDiscount = this.details[i].DiscountNet;
                if (this.details[i].discount_symbol === "%") {
                    detailDiscount = parseFloat(
                        (this.details[i].subtotal *
                            this.details[i].DiscountNet) /
                            100
                    );
                }
                this.details[i].subtotal = parseFloat(
                    this.details[i].subtotal -
                        // this.details[i].DiscountNet * this.details[i].quantity
                        detailDiscount
                );
                //!end discount
                this.total = parseFloat(
                    this.total +
                        (this.details[i].subtotal /
                            this.currencies[this.details[i].currentIndex]
                                .rate) *
                            this.currencies[this.purchase.totalCurrencyId].rate
                );
            }
            if (this.discountSymbol === "%") {
                    this.purchase.discountNet = parseFloat(
                        (this.total * this.purchase.discount) / 100
                    );
                } else {
                    this.purchase.discountNet = this.purchase.discount;
                }
            const total_without_discount = parseFloat(
                this.total - this.purchase.discountNet
            );
            this.purchase.TaxNet = parseFloat(
                (total_without_discount * this.purchase.tax_rate) / 100
            );
            this.GrandTotal = parseFloat(
                total_without_discount +
                    this.purchase.TaxNet +
                    this.purchase.shipping
            );

            var grand_total = parseFloat(this.GrandTotal).toFixed(2);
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

        //-----------------------------------Verified Detail Qty If Null ------------------------------\\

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

        //--------------------------------- Update Purchase -------------------------\\
        Update_Purchase() {
            if (this.verifiedForm()) {
                this.SubmitProcessing = true;
                // Start the progress bar.
                NProgress.start();
                NProgress.set(0.1);
                let id = this.$route.params.id;
                axios
                    .put(`purchases/${id}`, {
                        date: this.purchase.date,
                        people_id: this.purchase.people_id,
                        warehouse_id: this.purchase.warehouse_id,
                        statut: this.purchase.statut,
                        notes: this.purchase.notes,
                        customeBillNumber: this.purchase.customeBillNumber,
                        tax_rate: this.purchase.tax_rate
                            ? this.purchase.tax_rate
                            : 0,
                        TaxNet: this.purchase.TaxNet ? this.purchase.TaxNet : 0,
                        discount: this.purchase.discount
                            ? this.purchase.discount
                            : 0,
                            discount_symbol:this.discountSymbol,
                        shipping: this.purchase.shipping
                            ? this.purchase.shipping
                            : 0,
                        GrandTotal: this.GrandTotal,
                        generalCurrencyId:
                            this.currencies[this.purchase.totalCurrencyId].id,
                        details: this.details,
                    })
                    .then((response) => {
                        // Complete the animation of theprogress bar.
                        NProgress.done();
                        this.makeToast(
                            "success",
                            this.$t("Update.TitlePurchase"),
                            this.$t("Success")
                        );

                        this.SubmitProcessing = false;
                        this.$router.push({ name: "index_purchases" });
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

        //-------------------------------- Get Last Detail Id -------------------------\\
        Last_Detail_id() {
            this.product.detail_id = 0;
            var len = this.details.length;
            this.product.detail_id = this.details[len - 1].detail_id + 1;
        },

        //---------------------------------get Product Details ------------------------\\

        Get_Product_Details(product_id,discountSymbolDetail="%") {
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
                    this.product.del = 0;
                    this.product.id = 0;
                    this.product.discount = 0;
                    this.product.DiscountNet = 0;
                    this.product.discount_symbol = discountSymbolDetail;
                    this.product.discount_Method = "2";
                    this.product.currentIndex = response.data.currentIndex;
                    this.product.product_id = response.data.id;
           
                    this.product.name = response.data.name;
                    this.product.Net_cost = response.data.Net_cost;
                    this.product.total_cost = response.data.Net_cost;
                    this.product.Unit_cost = response.data.Unit_cost;
                    this.product.taxe = response.data.tax_cost;
                    this.product.tax_method = response.data.tax_method;
                    this.product.tax_percent = response.data.tax_percent;
                    this.product.unitPurchase = response.data.unitPurchase;
                    this.product.purchase_unit_id =  response.data.purchase_unit_id;

        

                    this.product.is_batch_no_set =  response.data.is_batch_no_set;
                    this.product.is_expire_date = response.data.is_expire_date;
                    this.product.is_manufacture_date = response.data.is_manufacture_date;

                    this.product.batch_no = response.data.batch_no;
                    this.product.expiry_date = response.data.expiry_date;
                    this.product.manufacture_date = response.data.manufacture_date;

                    this.product.currentLocale = response.data.currentLocale;
                    this.product.currency_id = response.data.currency_id;
                    this.product.tag = "";
                    this.product.identifiers = [];
                    this.product.is_unique_product_identifier_set = response.data.is_unique_product_identifier_set;

                    
                    this.add_product();
                    this.Calcul_Total();
                });
        },

        //---------------------------------------Get Elements Purchase ------------------------------\\
        GetElements() {
            let id = this.$route.params.id;
            axios
                .get(`purchases/${id}/edit`)
                .then((response) => {
                    console.log(response.data.details);
                    this.purchase = response.data.purchase;
                    this.discountSymbol=this.purchase.discount_symbol;

                    this.GrandTotal = this.purchase.GrandTotal;

                    this.totalCurrencyId = this.purchase.totalCurrencyId;

                    // Ensure that details is an array and has length before mapping
                    this.details = Array.isArray(response.data.details) ? response.data.details.reverse()  : [];

                    
                    this.currencies = response.data.currencies;

                    this.details = this.details.map((item) => {
                        let new_date = item.expiry_date;
                        const formattedExpiryDate =
                            item.currentLocale == "en"
                                ? this.gregorianToHijri(new_date)
                                : new_date;

                        return {
                            ...item,
                            formattedExpiryDate,
                        };
                    });

                    this.is_expiryDate = parseInt( response.data.is_expiryDate_set );
                    this.is_manufactureDate = parseInt(  response.data.is_manufactureDate_set );
                    this.is_batch_no_set = parseInt( response.data.is_batch_no_set );
                    this.is_unique_product_identifier_set = parseInt(response.data.is_unique_product_identifier_set);
                    this.unique_product_identifiers = response.data.unique_product_identifiers;
                    this.suppliers = response.data.suppliers;
                    this.warehouses = response.data.warehouses;
                    this.Get_Products_By_Warehouse(this.purchase.warehouse_id);
                    this.Calcul_Total();
                    this.isLoading = false;
                })
                .catch((response) => {
                    setTimeout(() => {
                        this.isLoading = false;
                    }, 500);
                });
        },

        gregorianToHijri(gregorianYear) {
            const jalaliDate = jMoment(gregorianYear).format("jYYYY-jMM-jDD");
            return jalaliDate;
        },
    },

    // ------------------------------ mounted function

    //----------------------------- Created function-------------------
    created() {
        this.GetElements();

    },
    components: { DatePicker, VueTagsInput },
};
</script>

<style>

.symbol-button {
    background-color: #e9ecef; /* Match the input field background */
    color: #495057; /* Match text color */
    height: 100%; /* Ensure full height */
    width: 50px; /* Adjust this to fit "USD" properly */
    min-width: 50px; /* Prevent shrinking */
    padding: 4px 10px; /* Adjust padding */
    font-size: 1rem; /* Match font size */
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
