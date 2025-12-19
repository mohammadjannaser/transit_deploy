<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('CreateTransfer')" :folder="$t('AllTransfer')" />

<div class="mr-5">
                <a href="https://www.youtube.com/watch?v=KoHecROke9k" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <validation-observer ref="create_transfer" v-if="!isLoading">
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
                                                    )"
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
                                                        e.target.value
                                                    )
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
                                                v-for="product_fil in product_filter"
                                                class="autocomplete-result"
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

                                <!-- order products  -->
                                <b-col md="12" class="mb-4">
                                    <h5>{{ $t("order_products") }} *</h5>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="bg-gray-300">
                                                <tr>
                                                    <th scope="col">#</th>
                                                    <th scope="col">
                                                        {{ $t("ProductName") }}
                                                    </th>

                                                    <!-- <th
                                                        v-if="
                                                            is_averageCostVisible
                                                        "
                                                        scope="col"
                                                    >
                                                        {{ $t("AverageCost") }}
                                                    </th> -->
                                                    <!-- <th scope="col">Expire Date</th> -->
                                                    <th scope="col">
                                                        {{
                                                            $t("Net Unit cost")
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
                                                    <!-- <th scope="col">{{ $t('Tax') }}</th> -->
                                                    <th scope="col">
                                                        {{ $t("Tax") }}
                                                    </th>

                                                    <th scope="col">
                                                        {{ $t("SubTotal") }}
                                                    </th>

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
                                                    <th
                                                        scope="col"
                                                        class="text-center"
                                                    >
                                                        <i
                                                            class="i-Close-Window text-25"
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

                                                    <!-- <td
                                                        v-if="
                                                            is_averageCostVisible
                                                        "
                                                    >
                                                        <span
                                                            class="badge badge-primary"
                                                            >{{
                                                                parseFloat(
                                                                    detail.average_cost
                                                                ).toFixed(3)
                                                            }}

                                                            {{
                                                                currencies[
                                                                    detail
                                                                        .currentIndex
                                                                ].code
                                                            }}
                                                        </span>
                                                    </td> -->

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
                                                                            @click="
                                                                                swapCurrency(
                                                                                    detail.currentIndex,
                                                                                    index
                                                                                )
                                                                            "
                                                                        >
                                                                            {{
                                                                                currencies[
                                                                                    detail
                                                                                        .currentIndex
                                                                                ]
                                                                                    .code
                                                                            }}
                                                                        </button>
                                                                    </div>
                                                                    <div
                                                                        class="input-group-prepend"
                                                                    >
                                                                        <button
                                                                            type="button"
                                                                            class="input-group-text bv-no-focus-ring"
                                                                            style="
                                                                                background-color: #8b5cf6;
                                                                                color: #ffffff;
                                                                                font-weight: 500;
                                                                            "
                                                                        >
                                                                            {{
                                                                                parseFloat(
                                                                                    detail.Net_cost
                                                                                ).toFixed(
                                                                                    2
                                                                                )
                                                                            }}
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </fieldset>
                                                    </td>

                                                    <!-- <b-input-group style="width:110px;margin-left: 5px;">
                                <input type="text" class="form-control" v-model="detail.Net_cost" @keyup="inputTransfer">

                              </b-input-group> -->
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
                                                                    v-model.number="
                                                                        detail.quantity
                                                                    "
                                                                />
                                                                <!-- :min="0.0"
                                                                    :max="
                                                                        detail.stock
                                                                    " -->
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
                                                        <span
                                                            class="badge badge-success"
                                                            v-if="is_unique_product_identifier_set && detail.is_unique_product_identifier_set &&
                                                                detail.quantity !==
                                                                    detail
                                                                        ?.identifiers
                                                                        ?.length
                                                            "
                                                            >{{
                                                                detail?.identifiers
                                                                    ?.length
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
                                                            currentUser.currency
                                                        }}
                                                        {{
                                                            formatNumber(
                                                                detail.DiscountNet *
                                                                    detail.quantity,
                                                                2
                                                            )
                                                        }}
                                                    </td>
                                                    <td>
                                                        {{
                                                            currentUser.currency
                                                        }}
                                                        {{
                                                            formatNumber(
                                                                detail.taxe *
                                                                    detail.quantity,
                                                                2
                                                            )
                                                        }}
                                                    </td>

                                                    <!-- <td style="display:flex; align-items: center;">

                            {{ currencies[detail.currentIndex].code }}


                            <b-input-group style="width:80px;margin-left: 5px;">
                              <input type="text" class="form-control" v-model.number="detail.DiscountNet"
                                @keyup="inputDiscount">

                            </b-input-group>

                          </td> -->
                                                    <!-- {{ formatNumber(detail.DiscountNet *
                            detail.quantity, 2) }}</td> -->
                                                    <!-- <td>{{ currencies[detail.currentIndex].code }} {{ formatNumber(detail.taxe * detail.quantity, 2) }}</td> -->

                                                    <td>
                                                        {{
                                                            currencies[
                                                                detail
                                                                    .currentIndex
                                                            ].code
                                                        }}
                                                        {{
                                                            detail.subtotal.toFixed(
                                                                2
                                                            )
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
                                                    <td>
                                                        <!-- <i
                                                            @click="
                                                                Modal_Updat_Detail(
                                                                    detail
                                                                )
                                                            "
                                                            class="i-Edit text-25 text-success"
                                                        ></i> -->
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
                                            <tr>
                                                <td class="bold">
                                                    {{ $t("OrderTax") }}
                                                </td>
                                                <td>
                                                    <span
                                                        >{{
                                                            currencies[
                                                                totalCurrencyId
                                                            ]?.code
                                                        }}
                                                        {{
                                                            transfer.TaxNet.toFixed(
                                                                2
                                                            )
                                                        }}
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
                                                    {{
                                                        currencies[
                                                            totalCurrencyId
                                                        ]?.code
                                                    }}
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
                                                    {{
                                                        currencies[
                                                            totalCurrencyId
                                                        ]?.code
                                                    }}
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
                                                                    totalCurrencyId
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
                                                                    totalCurrencyId
                                                                ]?.code
                                                            }}
                                                            <!-- @click="swapCurrency(detail.currentIndex, index)"> -->

                                                            <!-- {{ currencies[totalCurrencyId] }} -->
                                                        </button>

                                                        {{
                                                            GrandTotal.toFixed(
                                                                2
                                                            )
                                                        }}
                                                    </span>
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
                                                    currencies[totalCurrencyId]
                                                        ?.code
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
                                                    currencies[totalCurrencyId]
                                                        ?.code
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

                                <b-col md="12" class="mt-3">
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
                                            :disabled="paymentProcessing"
                                            @click="Submit_Transfer"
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
                       
                        <b-col md="12 mb-1" >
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
                                                        <th v-for="(value, key) in unique_product_identifiers" :key="key">
                                                            {{ value.value || '' }}
                                                        </th>
                                                        <th>Action</th>
                                                    </tr>

                                                    <!-- Data Rows -->
                                                    <tr v-for="(item, index) in identifiers" :key="index">
                                                        <td>{{ index + 1 }}</td>
                                                        <td v-for="(header, key) in unique_product_identifiers" :key="key">
                                                            {{ item[header.key] || '' }}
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
                        <b-col lg="12" md="12" sm="12" 
                        >
                            <div id="autocomplete" class="autocomplete">
                                <input
                                    :placeholder="$t('Search Identifiers')"
                                    @input="
                                        (e) =>
                                            (search_identifiers_input = e.target.value)
                                    "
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
                                        @mousedown="
                                            SearchProductIdentifiers(product_fil)
                                        "
                                    >
                                        {{ getResultIdentifiers(product_fil) }}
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
            </b-modal>
        </validation-observer>
    </div>
</template>

<script>
import { mapActions, mapGetters } from "vuex";
import NProgress from "nprogress";
import VueTagsInput from "@johmun/vue-tags-input";
import { loadStripe } from "@stripe/stripe-js";
import { localeConfigs,styles } from "../localeConfigs";
import * as CONSTANTS from './../../../../store/constants.js';;
export default {
    metaInfo: {
        title: "Transfer",
    },
    data() {
        return {
            localeConfigs:localeConfigs,
            styles:styles,
            focused: false,
            currencies: [],
            checkingData: [],
            timer: null,
            search_input: "",
           
            current_product_id: "",
            product_filter: [],
          
            product_filter_identifiers: [],
            stripe_key: "",
            stripe: {},
            cardElement: {},
            paymentProcessing: false,
            Submit_Processing_detail: false,
            isLoading: true,
            warehouses: [],
            clients: [],
            currentIme: [],
            client: {},
            unique_product_identifiers:[],
            products: [],
            is_unique_product_identifier_set: false,
                identifiers: [],
            is_averageCostVisible: 0,
            is_negative_warehouse: 1,
            exchangeMoneyAccounts: [],
            search_input_identifier: "",
            exchangeMoneyAccount: {},
     
            details: [],
            detail: {
                quantity: "",
                discount: "",
                Unit_cost: "",
                discount_Method: "",
                tax_percent: "",
                tax_method: "",
            },
            moneyAccounts: [],
            moneyAccount: {},
            transfers: [],
            payment: {
                status: "pending",
                Reglement: "Cash",
                amount: "",
                received_amount: "",
                account_id: "",
            },
            transfer: {
                id: "",
                date: new Date().toISOString().slice(0, 10),
                statut: "completed",
                notes: "",
                client_id: "",
                currency_id: "",
                from_warehouse: "",
                to_warehouse: "",
                items: 0,
                tax_rate: 0,
                TaxNet: 0,
                shipping: 0,
                discount: 0,
            },
            timer: null,
            total: 0,
            GrandTotal: 0,

            fromCurrencyAmmount: 0,
            toCurrencyAmmount: 0,
            totalCurrencyId: 0,
            average_total_bill: 0,
            generalCurrencyId: 1,
            units: [],
            product: {
                id: "",
                code: "",
                stock: "",
                quantity: 1,
                discount: "",
                DiscountNet: "",
                discount_Method: "",
                name: "",
                purchase_unit_id: "",
                fix_stock: "",
                fix_cost: "",
                unitPurchase: "",
                Net_cost: "",
                Unit_cost: "",
                currentIndex: "",
                Total_cost: "",
                // average_cost: "",
                // fixed_average_cost: "",
                is_unique_product_identifier_set: 0,
                identifiers: [],
                subtotal: "",
                currentUnits: [],
                product_id: "",
                detail_id: "",
                taxe: "",
      
                tax_percent: "",
                tax_method: "",
                product_variant_id: "",
                currency_id: 1,
          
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
        exchangeCurrency() {
            let account = this.moneyAccounts.filter(
                (account) =>
                    account.currency_id ==
                    this.currencies[this.totalCurrencyId].id
            );
            // console.log(this.moneyAccount.rate, this.facture.account_id , this.facture , this.moneyAccounts)
            this.toCurrencyAmmount =
                (this.fromCurrencyAmmount / this.moneyAccount.rate) *
                account[0].rate;
            this.payment.montant = this.toCurrencyAmmount;

            // console.log(
            //     account
            //     // console.log(this.moneyAccount.rate, this.fromCurrencyAmmount, this.toCurrencyAmmount)
            //     // ( this.fromCurrencyAmmount / this.moneyAccount.rate) * this.moneyAccounts[this.facture.account_id].rate
            //     // this.moneyAccounts[this.facture.account_id]

            // )
        },

        SelectPaymentExchange(index) {
            this.exchangeMoneyAccount =
                this.exchangeMoneyAccounts[
                    this.exchangeMoneyAccounts.findIndex((i) => i.id === index)
                ];

            this.fromCurrencyAmmount =
                (this.exchangeMoneyAccount.rate *
                    (this.payment.received_amount - this.payment.amount)) /
                this.moneyAccount.rate;
        },
        SelectPayment(index) {
            this.moneyAccount =
                this.moneyAccounts[
                    this.moneyAccounts.findIndex((i) => i.id === index)
                ];

            console.log(this.moneyAccount);
        },

        inputDiscount() {
            // console.log(this.details[index].subtotal, this.details[index].discount,this.details[index].quantity)
            // this.details[index].subtotal = this.details[index].subtotal - (this.details[index].DiscountNet * this.details[index].quantity);
            this.Calcul_Total();
        },

        changeTheGeneralCurrency(previousCurrencyId) {
            this.totalCurrencyId =
                (this.totalCurrencyId + 1) % this.currencies.length;
            this.transfer.discount =
                (this.transfer.discount /
                    this.currencies[previousCurrencyId].rate) *
                this.currencies[this.totalCurrencyId].rate;
            this.transfer.TaxNet =
                (this.transfer.TaxNet /
                    this.currencies[previousCurrencyId].rate) *
                this.currencies[this.totalCurrencyId].rate;
            this.transfer.shipping =
                (this.transfer.shipping /
                    this.currencies[previousCurrencyId].rate) *
                this.currencies[this.totalCurrencyId].rate;

            this.generalCurrencyId = this.currencies[this.totalCurrencyId].id;
            this.transfer.currency_id =
                this.currencies[this.totalCurrencyId].id;
            this.Calcul_Total();
            if (this.payment.status == "paid") {
                console.log(this.payment);
                var payment_amount = this.GrandTotal.toFixed(2);
                this.payment.amount = this.formatNumber(payment_amount, 2);
                this.payment.received_amount = this.formatNumber(
                    payment_amount,
                    2
                );
            }
            // console.log(this.payment.status)
            // this.Selected_PaymentStatus()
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


        Modal_update_detail_identifier(detail){
       
            this.identifiers = [];
          

            this.Modal_Updat_Detail(detail)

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

        removeIdentifier(index) {
            this.identifiers.splice(index, 1); // Remove the item at index from imeis array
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

                this.identifiers.push(result);
                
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
        // identifiers end here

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

            // this.details[i].average_cost =
            //     (this.details[i].average_cost /
            //         this.currencies[previousCurrencyId].rate) *
            //     this.currencies[this.details[i].currentIndex].rate;

            this.Update_Detail();
        },

        inputTransfer() {
            this.Update_Detail();
        },
        handleChange(units, detailId, selectedUnitId) {
            if (selectedUnitId == null) {
                return;
            }
            let selectedUnit = units.find((unit) => unit.id == selectedUnitId);

            this.decheckingData = this.details.map((singleDetail) => {
                if (singleDetail.detail_id == detailId) {
                    for (let i = 0; i < this.details.length; i++) {
                        if (this.details[i].detail_id == detailId) {
                            this.details[i].Net_cost =
                                this.details[i].fix_cost /
                                parseInt(selectedUnit.operator_value);

                            // this is for average cost
                            // this.details[i].average_cost =
                            //     this.details[i].fixed_average_cost /
                            //     parseInt(selectedUnit.operator_value);

                            this.Update_Detail();
                        }
                    }
                }

                // Net_cost
                // :
                // 15
                // Unit_cost
                // :
                // 15

                // fix_cost
                // :
                // 120
                // fix_stock
                // :
                // 100

                // subtotal
                // :
                // 15
            });

            // Do something with selectedUnit
            // console.log(units,productId,selectedUnitId);
        },

        async loadStripe_payment() {
            this.stripe = await loadStripe(`${this.stripe_key}`);
            const elements = this.stripe.elements();

            this.cardElement = elements.create("card", {
                classes: {
                    base: "bg-gray-100 rounded border border-gray-300 focus:border-indigo-500 text-base outline-none text-gray-700 p-3 leading-8 transition-colors duration-200 ease-in-out",
                },
            });

            this.cardElement.mount("#card-element");
        },

        handleFocus() {
            this.focused = true;
        },

        handleBlur() {
            this.focused = false;
        },

        //---------------------- Event Select Payment Method ------------------------------\\

        // SelectPayment(value) {
        //     if (value == "credit card") {
        //         setTimeout(() => {
        //             this.loadStripe_payment();
        //         }, 500);
        //     }
        // },

        //---------------------- Event Select Payment Status ------------------------------\\

        Selected_PaymentStatus(value) {
            if (value == "paid") {
                console.log(this.payment, value);
                var payment_amount = this.GrandTotal.toFixed(2);
                this.payment.amount = this.formatNumber(payment_amount, 2);
                this.payment.received_amount = this.formatNumber(
                    payment_amount,
                    2
                );
            } else {
                this.payment.amount = 0;
                this.payment.received_amount = 0;
            }
        },

        //---------- keyup paid Amount

        Verified_paidAmount() {
            if (isNaN(this.payment.amount)) {
                this.payment.amount = 0;
            } else if (this.payment.amount > this.payment.received_amount) {
                this.makeToast(
                    "warning",
                    this.$t("Paying_amount_is_greater_than_Received_amount"),
                    this.$t("Warning")
                );
                this.payment.amount = 0;
            } else if (this.payment.amount > this.GrandTotal) {
                this.makeToast(
                    "warning",
                    this.$t("Paying_amount_is_greater_than_Grand_Total"),
                    this.$t("Warning")
                );
                this.payment.amount = 0;
            }

            if (this.payment.received_amount == this.payment.amount) {
                this.fromCurrencyAmmount = 0;
                this.payment.exchangeMoneyAccount_id = "";
                this.exchangeMoneyAccount = {};
            }
        },

        //---------- keyup Received Amount

        Verified_Received_Amount() {
            if (isNaN(this.payment.received_amount)) {
                this.payment.received_amount = 0;
            }

            if (this.payment.received_amount == this.payment.amount) {
                this.fromCurrencyAmmount = 0;
                this.payment.exchangeMoneyAccount_id = "";
                this.exchangeMoneyAccount = {};
            }
        },

        //--- Submit Validate Create Transfer
        Submit_Transfer() {
            this.$refs.create_transfer.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else if (this.payment.amount > this.payment.received_amount) {
                    this.makeToast(
                        "warning",
                        this.$t(
                            "Paying_amount_is_greater_than_Received_amount"
                        ),
                        this.$t("Warning")
                    );
                    this.payment.received_amount = 0;
                } else if (this.payment.amount > this.GrandTotal) {
                    this.makeToast(
                        "warning",
                        this.$t("Paying_amount_is_greater_than_Grand_Total"),
                        this.$t("Warning")
                    );
                    this.payment.amount = 0;
                } else {
                    this.Create_Transfer();
                }
            });
        },
        //---Submit Validation Update Detail
        submit_Update_Detail() {
            this.$refs.Update_Detail.validate().then((success) => {
                if (!success) {
                    return;
                } else {
            
                    this.detail.identifiers = this.identifiers;
                    this.Update_Detail();

                    //   setTimeout(() => {
                    this.$bvModal.hide("form_Update_Detail");
                    // }, 1000);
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

        //---------------------- get_units ------------------------------\\
        get_units(value) {
            axios
                .get("get_units?id=" + value)
                .then(({ data }) => (this.units = data));
        },

        //------ Show Modal Update Detail Product

        Modal_Updat_Detail(detail) {
            NProgress.start();
            NProgress.set(0.1);

            this.detail = {};
          
            this.current_product_id = "";
            this.get_units(detail.product_id);
            this.detail.detail_id = detail.detail_id;
            this.detail.purchase_unit_id = detail.purchase_unit_id;
            this.detail.name = detail.name;
            this.detail.Unit_cost = detail.Unit_cost;
            this.detail.fix_cost = detail.fix_cost;
            this.detail.fix_stock = detail.fix_stock;
            this.detail.stock = detail.stock;
            this.detail.tax_method = detail.tax_method;
            this.detail.discount_Method = detail.discount_Method;
            this.detail.discount = detail.discount;
            this.detail.quantity = detail.quantity;
            this.detail.tax_percent = detail.tax_percent;

            this.current_product_id = detail.product_id;
            this.identifiers = detail.identifiers;
            this.detail.is_unique_product_identifier_set = detail.is_unique_product_identifier_set;
            

            setTimeout(() => {
                NProgress.done();
                this.$bvModal.show("form_Update_Detail");
            }, 1000);
        },

        //------ Submit Update Detail Product

        Update_Detail() {
            NProgress.start();
            NProgress.set(0.1);
            this.Submit_Processing_detail = true;
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].detail_id === this.detail.detail_id) {
                    //     console.log(this.detail,'ok');
                    //     // this.convert_unit();
                    //     for (var k = 0; k < this.units.length; k++) {
                    //         if (this.units[k].id == this.detail.purchase_unit_id) {
                    //             if (this.units[k].operator == "/") {
                    //                 this.details[i].stock =
                    //                     this.detail.fix_stock *
                    //                     this.units[k].operator_value;
                    //                 this.details[i].unitPurchase =
                    //                     this.units[k].ShortName;
                    //             } else {
                    //                 this.details[i].stock =
                    //                     this.detail.fix_stock /
                    //                     this.units[k].operator_value;
                    //                 this.details[i].unitPurchase =
                    //                     this.units[k].ShortName;
                    //             }
                    //         }
                    //     }

                    //     if (this.details[i].stock < this.details[i].quantity) {
                    //         this.details[i].quantity = this.details[i].stock;
                    //     } else {
                    //         this.details[i].quantity = 1;
                    //     }

                    //     // console.log('ok',this.details[i].currentUnits,
                    //     // this.details[i].detail_id,this.details[i].purchase_unit_id);

                    //     this.details[i].Unit_cost = this.detail.Unit_cost;
                    //     this.details[i].tax_percent = this.detail.tax_percent;
                    //     this.details[i].tax_method = this.detail.tax_method;
                    //     this.details[i].discount_Method =
                    //         this.detail.discount_Method;
                    //     this.details[i].discount = this.detail.discount;
                    //     this.details[i].purchase_unit_id = this.detail.purchase_unit_id;
                   
                    this.details[i].identifiers = this.detail.identifiers;

                    //     if (this.details[i].discount_Method == "2") {
                    //         //Fixed
                    //         this.details[i].DiscountNet = this.details[i].discount;
                    //     } else {
                    //         //Percentage %
                    //         this.details[i].DiscountNet = parseFloat(
                    //             (this.details[i].Unit_cost *
                    //                 this.details[i].discount) /
                    //                 100
                    //         );
                    //     }

                    //     if (this.details[i].tax_method == "1") {
                    //         //Exclusive
                    //         this.details[i].Net_cost = this.formatNumber(
                    //             parseFloat(
                    //                 this.details[i].Unit_cost -
                    //                     this.details[i].DiscountNet
                    //             ),
                    //             3
                    //         );

                    //         this.details[i].taxe = parseFloat(
                    //             (this.details[i].tax_percent *
                    //                 (this.details[i].Unit_cost -
                    //                     this.details[i].DiscountNet)) /
                    //                 100
                    //         );
                    //     } else {
                    //         //Inclusive
                    //         this.details[i].Net_cost = this.formatNumber(
                    //             parseFloat(
                    //                 (this.details[i].Unit_cost -
                    //                     this.details[i].DiscountNet) /
                    //                     (this.details[i].tax_percent / 100 + 1)
                    //             ),
                    //             3
                    //         );

                    //         this.details[i].taxe = parseFloat(
                    //             this.details[i].Unit_cost -
                    //                 this.details[i].Net_cost -
                    //                 this.details[i].DiscountNet
                    //         );
                    //     }

                    this.$forceUpdate();
                }
            }
            this.Calcul_Total();

            NProgress.done();
            this.Submit_Processing_detail = false;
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
                                        )&& !product.is_service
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

      
        //------------------------- get Result Value Search Product

        getResultValue(result) {
            return result.code + " " + "(" + result.name + ")";
        },

       
        //------------------------- Submit Search Product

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
                this.product.stock = result.qte_transfer;
                this.product.fix_stock = result.qte;
                // if (result.qte_transfer < 1) {
                //     this.product.quantity =
                //     result.qte_transfer;
                // } else {
                this.product.quantity = 1;
                // }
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

        //------------------------------------ Get Products By Warehouse ---------------------------------\\

        Get_Products_By_Warehouse(id) {
            // Start the progress bar.
            NProgress.start();
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get(
                    `get_Products_by_warehouse/${id}?stock=${this.transfer.from_warehouse}&isTransfer=true`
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
                // this.Last_Detail_id();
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

            if (this.product.is_unique_product_identifier_set) {
                this.Modal_update_detail_identifier(this.product);
            }
        },

        //-----------------------------------Verified QTY ------------------------------\\

        Verified_Qty(detail, id) {
            console.log("Verified called");
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].code == detail.code) {
                    console.log('details from verfiy',this.details[i])
                    if (isNaN(detail.quantity)) {
                        this.details[i].quantity = 1;
                    }
                    this.Calcul_Total();
                    this.$forceUpdate();
                }
            }
        },

        //----------------------------------- increment QTY ------------------------------\\


        increment(detail, id) {
            console.log('called increment')
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].code == detail.code) {
                    if (!this.is_negative_warehouse) {
                        if (this.details[i].quantity < this.details[i].stock) {
                            this.details[i].quantity++;
                        } else {
                            this.makeToast(
                                "warning",
                                this.$t(
                                    `Quantity for item ${this.details[i].name} cannot exceed stock.`
                                ),
                                this.$t("Failed")
                            );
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
            // this.average_cost_total=0;
            this.average_total_bill = 0;
            for (var i = 0; i < this.details.length; i++) {
                // Check if quantity exceeds stock
                if (!this.is_negative_warehouse) {
                    if (this.details[i].quantity > this.details[i].stock) {
                        this.details[i].quantity = this.details[i].stock;
                        this.makeToast(
                            "warning",
                            this.$t(
                                `Quantity for item ${this.details[i].name} cannot exceed stock.`
                            ),
                            this.$t("Failed")
                        );
                    }
                }
                if (this.details[i].quantity > this.details[i].stock) {
                        this.details[i].quantity = this.details[i].stock;
                        this.makeToast(
                            "warning",
                            this.$t(
                                `Quantity for item ${this.details[i].name} cannot exceed stock.`
                            ),
                            this.$t("Failed")
                        );
                    }
                var tax = this.details[i].taxe * this.details[i].quantity;
                this.details[i].subtotal = parseFloat(
                    this.details[i].quantity * this.details[i].Net_cost + tax
                );
                // this is for the averageCost

                // this.details[i].average_cost_total = parseFloat(
                //     this.details[i].quantity * this.details[i].average_cost
                // );

                this.details[i].subtotal = parseFloat(
                    this.details[i].subtotal -
                        this.details[i].DiscountNet * this.details[i].quantity
                );

                // this is for the average cost

                // this.details[i].average_cost_total = parseFloat(
                //     this.details[i].average_cost_total -
                //         this.details[i].DiscountNet * this.details[i].quantity
                // );

                this.total = parseFloat(
                    this.total +
                        (this.details[i].subtotal /
                            this.currencies[this.details[i].currentIndex]
                                .rate) *
                            this.currencies[this.totalCurrencyId].rate
                );

                // this is for average cost total

                // this.average_total_bill = parseFloat(
                //     this.average_total_bill +
                //         (this.details[i].average_cost_total /
                //             this.currencies[this.details[i].currentIndex]
                //                 .rate) *
                //             this.currencies[this.totalCurrencyId].rate
                // );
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

            if (this.payment.status == "paid") {
                this.payment.amount = this.formatNumber(this.GrandTotal, 2);
            }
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

        //--------------------------------- Create Transfer -------------------------\\
        Create_Transfer() {
            if (this.verifiedForm()) {
                // Start the progress bar.
                NProgress.start();
                NProgress.set(0.1);
                if (this.payment.Reglement == "credit card") {
                    if (this.stripe_key != "") {
                        this.processPayment();
                    } else {
                        this.makeToast(
                            "danger",
                            this.$t("credit_card_account_not_available"),
                            this.$t("Failed")
                        );
                        NProgress.done();
                    }
                } else {
                    this.paymentProcessing = true;
                    axios
                        .post("transfers", {
                            date: this.transfer.date,
                            transfer: this.transfer,
                            details: this.details,
                            GrandTotal: this.GrandTotal,
                        })
                        .then((response) => {
                            this.makeToast(
                                "success",
                                this.$t("Create_Transfer_Successfully"),
                                this.$t("Success")
                            );
                            NProgress.done();
                            this.paymentProcessing = false;
                            this.$router.push({ name: "transfer_list" });
                        })
                        .catch((error) => {
                            NProgress.done();
                            this.paymentProcessing = false;
                            this.makeToast(
                                "danger",
                                this.$t("InvalidData"),
                                this.$t("Failed")
                            );
                        });
                }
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
                    console.log(response.data);

                    this.product.discount = 0;

                    this.product.currentIndex = 0;

                    this.product.DiscountNet = 0;
                    this.product.discount_Method = "2";
                    this.product.product_id = response.data.id;
                    this.product.name = response.data.name;
                    this.product.Net_cost = response.data.Net_cost;
                    this.product.Unit_cost = response.data.Unit_cost;
                    this.product.taxe = response.data.tax_price;
                    this.product.tax_method = response.data.tax_method;
                    this.product.tax_percent = response.data.tax_percent;

                    // this.details[i].average_cost = this.handleChange( this.details[i].currentUnits,
                    //     this.details[i].detail_id,this.details[i].purchase_unit_id);
                    let detail_id = 0;
                    if (this.details.length > 0) {
                        // this.Last_Detail_id();
                        detail_id = this.details.length + 1;
                    } else if (this.details.length === 0) {
                        detail_id = 1;
                    }
                    // this.product.average_cost = response.data.average_cost;
                    // this.product.fixed_average_cost = response.data.average_cost;
                    this.product.unitPurchase = response.data.unitPurchase;
                    this.product.fix_cost = response.data.fix_cost;
                    this.product.stock = response.data.stock;
                    this.product.purchase_unit_id =
                        response.data.purchase_unit_id;
               
                    this.product.currency_id = response.data.currency_id;
                    this.product.currentUnits = response.data.units;
                    this.product.currentIndex = response.data.currentIndex;
              
                    this.product.is_unique_product_identifier_set = response.data.is_unique_product_identifier_set;
                    this.add_product();
                    this.Calcul_Total();

                    this.handleChange(
                        response.data.units,
                        detail_id,
                        response.data.purchase_unit_id
                    );
                });
        },

        //---------------------------------------Get Elements ------------------------------\\
        GetElements() {
            axios
                .get("transfers/create")
                .then((response) => {
                    this.moneyAccounts = response.data.moneyAccounts;
                    this.exchangeMoneyAccounts = response.data.moneyAccounts;
                    this.currencies = response.data.currencies;
                    this.generalCurrencyId = response.data.currency_id;
                    this.transfer.currency_id = response.data.currency_id;

                    this.currencies.forEach((currency, i) => {
                        if (currency.id === this.generalCurrencyId) {
                            this.totalCurrencyId = i; // Assign the index if currency is found
                        }
                    });

                    this.warehouses = response.data.warehouses;
          
                    this.is_unique_product_identifier_set = parseInt(response.data.is_unique_product_identifier_set);
                    this.unique_product_identifiers = Object.entries(response.data.unique_product_identifiers).map(([key, value]) => ({ key, value }));

                    this.is_averageCostVisible =
                        response.data.is_averageCostVisible;
                    this.is_negative_warehouse =
                        response.data.is_negative_warehouse;

                    this.stripe_key = response.data.stripe_key;
                    this.transfer.from_warehouse =
                        response.data.defaultWarehouse;
                    this.transfer.client_id = response.data.defaultClient;

                    if (response.data.defaultWarehouse != "") {
                        this.Get_Products_By_Warehouse(
                            response.data.defaultWarehouse
                        );
                        67;
                    }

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

    components: { VueTagsInput },
};
</script>
