<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('EditSale')" :folder="$t('ListSales')" />

<div class="mr-5">
                <a href="https://youtu.be/pFmRu-LWD1Y" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <validation-observer ref="edit_sale" v-if="!isLoading">
            <b-form @submit.prevent="Submit_Sale">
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
                                                v-model="sale.date"
                                            ></b-form-input>

                                            <shamsi-date-picker
                                                v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                                mode="single"
                                                :column="1"
                                                v-model="sale.date"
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
                                <!-- Stakeholder -->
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
                                                v-model="sale.people_id"
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t('Choose_Stakeholder')
                                                "
                                                :options="
                                                    clients.map((clients) => ({
                                                        label: clients.name,
                                                        value: clients.id,
                                                    }))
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
                                                v-model="sale.warehouse_id"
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
                                                    <th scope="col">
                                                        {{
                                                            $t("Net_Unit_Price")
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
                                                        {{ $t("SelectUnit") }}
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
                                                            class="i-Close-Window text-25"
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
                                                    :class="{row_deleted: detail.del === 1 || detail.no_unit === 0,}"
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
                                                                                    detail.currentIndexPrice,
                                                                                    index
                                                                                )
                                                                            "
                                                                        >
                                                                            {{
                                                                                currencies[
                                                                                    detail
                                                                                        .currentIndexPrice
                                                                                ]
                                                                                    .code
                                                                            }}
                                                                        </button>
                                                                    </div>
                                                                    <input
                                                                        class="form-control"
                                                                        v-model.number="
                                                                            detail.Net_price
                                                                        "
                                                                        @keyup="
                                                                            inputSale
                                                                        "
                                                                        @blur="validateInput"
                                                                    />
                                                                </div>
                                                            </div>
                                                        </fieldset>
                                                    </td>
                                                    <td>
                                                        <span
                                                            v-if="
                                                                detail.type_product !== 'service'
                                                            "
                                                            class="badge badge-outline-warning"
                                                            >{{

                                                                    detail.stock,

                                                            }}
                                                            {{
                                                                detail.unitSale
                                                            }}</span
                                                        >

                                                        <span
                                                            v-else
                                                            >N/A</span
                                                        >
                                                    </td>
                                                    <td>
                                                        <div
                                                            class="quantity"
                                                            v-if="
                                                                detail.type_product !== 'service'
                                                            "
                                                        >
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
                                                                    
                                                                    v-model.number="
                                                                        detail.quantity
                                                                    "
                                                                   
                                                                />
                                                                <b-input-group-append>
                                                                    <span
                                                                       
                                                                        class="btn btn-primary btn-sm"
                                                                        @click="increment(detail, detail.detail_id) "
                                                                        >+</span
                                                                    >
                                                                </b-input-group-append>
                                                            </b-input-group>
                                                        </div>

                                                        <div v-else>
                                                            <span>N/A</span>

                                                        </div>
                                                        <span
                                                            class="badge badge-success"
                                                            v-if="
                                                                detail.is_unique_product_identifier_set &&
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
                                                    <td
                                                        style="
                                                            display: flex;
                                                            align-items: center;
                                                        "
                                                    >
                                                        <span
                                                            v-if="
                                                                detail.type_product !== 'service'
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
                                                        </span>

                                                        <b-input-group
                                                            v-if="
                                                                detail.type_product !== 'service'
                                                            "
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
                                                        <span
                                                           v-else
                                                            >N/A</span
                                                        >
                                                    </td>
                                                    <!-- <td>{{ currencies[detail.currentIndexPrice].code }} {{formatNumber(detail.taxe * detail.quantity , 2)}}</td> -->

                                                    <td>
                                                        <!-- Unit Sale -->
                                                        <validation-provider
                                                            v-if="
                                                               detail.type_product !== 'service'
                                                            "
                                                            name="Unit Sale"
                                                            :rules="{
                                                                required: true,
                                                            }"
                                                            v-slot="{
                                                                valid,
                                                                errors,
                                                            }"
                                                        >
                                                            <b-form-group
                                                                class="compact-form-group mb-0 p-0"
                                                            >
                                                                <v-select
                                                                    :class="[
                                                                        'compact-v-select',
                                                                        'custom-width',
                                                                        {
                                                                            'is-invalid':
                                                                                !!errors.length,
                                                                        },
                                                                    ]"
                                                                    :state="
                                                                        errors[0]
                                                                            ? false
                                                                            : valid
                                                                            ? true
                                                                            : null
                                                                    "
                                                                    v-model="
                                                                        detail.sale_unit_id
                                                                    "
                                                                    :placeholder="
                                                                        $t(
                                                                            'Choose_Unit_Sale'
                                                                        )
                                                                    "
                                                                    :reduce="
                                                                        (
                                                                            label
                                                                        ) =>
                                                                            label.value
                                                                    "
                                                                    :options="
                                                                        detail.currentUnits.map(
                                                                            (
                                                                                units
                                                                            ) => ({
                                                                                label: units.unit_name,
                                                                                value: units.id,
                                                                            })
                                                                        )
                                                                    "
                                                                    @input="
                                                                        $event &&
                                                                            handleChange(
                                                                                detail.currentUnits,
                                                                                detail.detail_id,
                                                                                $event
                                                                            )
                                                                    "
                                                                >
                                                                </v-select>
                                                                <b-form-invalid-feedback
                                                                    >{{
                                                                        errors[0]
                                                                    }}</b-form-invalid-feedback
                                                                >
                                                            </b-form-group>
                                                        </validation-provider>
                                                        <span
                                                          v-else
                                                            >N/A</span
                                                        >
                                                    </td>
                                                    <td>
                                                        <span>
                                                            {{
                                                                currencies[
                                                                    detail
                                                                        .currentIndexPrice
                                                                ].code
                                                            }}
                                                            {{
                                                                parseFloat(
                                                                    detail.subtotal
                                                                ).toFixed(2)
                                                            }}
                                                        </span>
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
                                                            detail.no_unit !==
                                                                0 
                                                            
                                                        "
                                                    >
                                                        <i
                                                        v-if="detail.type_product !== 'service'"
                                                            @click="
                                                                Modal_Updat_Detail_other_columns(
                                                                    detail
                                                                )
                                                            "
                                                            class="i-Edit text-25 text-success"
                                                        ></i>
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
                                                        >{{ sale.currency }}
                                                        {{
                                                            parseFloat(
                                                                sale.TaxNet
                                                            ).toFixed(2)
                                                        }}
                                                        ({{

                                                                sale.tax_rate,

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
                                                    <span
                                                        >{{discountSymbol }}
                                                        {{
                                                            parseFloat(
                                                                sale.discount
                                                            ).toFixed(2)
                                                        }}
                                                        </span
                                                    >
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="bold">
                                                    {{ $t("Shipping") }}
                                                </td>
                                                <td>
                                                    {{ sale.currency }}
                                                    {{
                                                        parseFloat(
                                                            sale.shipping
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
                                                        <button
                                                            type="button"
                                                            class="input-group-text bv-no-focus-ring"
                                                            @click="
                                                                changeTheGeneralCurrency(
                                                                    sale.totalCurrencyId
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
                                                                    sale
                                                                        .totalCurrencyId
                                                                ]?.code
                                                            }}
                                                            <!-- @click="swapCurrency(detail.currentIndexPrice, index)"> -->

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

                                <!-- Order Tax  -->
                                <!-- <b-col lg="4" md="4" sm="12" class="mb-3">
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
                                                        sale.tax_rate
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
                                </b-col> -->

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
                                                        sale.discount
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
                                                    currencies[
                                                        sale.totalCurrencyId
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
                                                        sale.shipping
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
                                                v-model="sale.statut"
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t('Choose_Status')
                                                "
                                                :options="[
                                                    {
                                                        label: $t('Completed'),
                                                        value: 'completed',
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

                                <!-- custom bill number  -->
                                <b-col lg="4" md="4" sm="12" class="mb-3">
                                    <b-form-group
                                        :label="$t('CustomBillNumber')"
                                    >
                                        <b-input-group>
                                            <b-form-input
                                                aria-describedby="CustomBillNumber-feedback"
                                                label="CustomBillNumber"
                                                v-model="sale.customeBillNumber"
                                            ></b-form-input>
                                        </b-input-group>
                                    </b-form-group>
                                </b-col>

                                <b-col md="12">
                                    <b-form-group :label="$t('Note')">
                                        <textarea
                                            v-model="sale.notes"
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
                                            @click="Submit_Sale"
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
                id="other_columns_popup_id"
                :title="detail.name"
            >
                <b-form @submit.prevent="submit_Update_Detail_Other_Columns">
                    <b-row>

                      
                        <b-col md="12 mb-1" >
                            <div v-for="(item, index) in other_columns">
                                <b-row class="px-3">
                                    <!-- Name -->
                                    <b-col md="6">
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
                                                :label="
                                                    $t('Label_Name') +
                                                    ' ' +
                                                    '*'
                                                "
                                            >
                                                <b-form-input
                                                    :state="
                                                        getValidationState(
                                                            validationContext
                                                        )
                                                    "
                                                    aria-describedby="Name-feedback"
                                                    label="Name"
                                                    :placeholder="
                                                        $t(
                                                            'Enter_Label'
                                                        )
                                                    "
                                                    v-model="item.label"
                                                ></b-form-input>
                                                <b-form-invalid-feedback
                                                    id="Name-feedback"
                                                    >{{
                                                        validationContext
                                                            .errors[0]
                                                    }}</b-form-invalid-feedback
                                                >
                                            </b-form-group>
                                        </validation-provider>
                                    </b-col>
                                    <b-col md="5">
                                        <validation-provider
                                            name="Shasi"
                                            :rules="{
                                                required: true,
                                                min: 3,
                                                max: 55,
                                            }"
                                            v-slot="validationContext"
                                        >
                                            <b-form-group
                                                :label="
                                                    $t('Value') +
                                                    ' ' +
                                                    '*'
                                                "
                                            >
                                                <b-form-input
                                                    :state="
                                                        getValidationState(
                                                            validationContext
                                                        )
                                                    "
                                                    aria-describedby="Shasi-feedback"
                                                    label="Value"
                                                    :placeholder="
                                                        $t('Enter_Value_Number')
                                                    "
                                                    v-model="item.value"
                                                ></b-form-input>
                                                <b-form-invalid-feedback
                                                    id="Shasi-feedback"
                                                    >{{
                                                        validationContext
                                                            .errors[0]
                                                    }}</b-form-invalid-feedback
                                                >
                                            </b-form-group>
                                        </validation-provider>
                                    </b-col>
                                    <b-col
                                        md="1"
                                        class="d-flex justify-content-center align-items-center"
                                    >
                                        <i
                                            @click="deleteOthersColumns(index)"
                                            class="i-Close-Window text-25 text-danger"
                                        ></i>
                                    </b-col>
                                </b-row>
                            </div>
                        </b-col>
                        <b-col
                            md="12 mb-1"
                            class="px-3"
                            
                        >
                            <!--  -->
                            <p
                                class="d-flex align-items-center gap-1"
                                @click="addOthersColumns"
                            >
                                <i class="i-Add text-25 mr-1"></i>
                                <span>{{ $t("Add_Other_Columns") }}</span>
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
        
        <!-- others column end here -->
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
                                        <table id="user_table" class="table text-center" >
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

                        <!-- Imei or serial numbers -->
                        <b-col lg="12" md="12" sm="12" 
                        >
                            <div id="autocomplete" class="autocomplete">
                                <input
                                    :placeholder="$t('Search Identifiers')"
                                    @input=" (e) =>  (search_identifiers_input = e.target.value) "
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
                                    <li  v-for="product_fil in product_filter_identifiers"
                                        class="autocomplete-result"
                                        @mousedown="  SearchProductIdentifiers(product_fil)  "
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
        title: "Edit Sale",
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
            discountSymbol:"",
        
            search_identifiers_input : "",
            
            product_filter_identifiers: [],
            unique_product_identifiers:[],
            current_product_id: "",
            is_negative_warehouse: 1,
            SubmitProcessing: false,
            Submit_Processing_detail: false,
            warehouses: [],
            currencies: [],
            clients: [],
            products: [],
            other_column:true,
          
            is_unique_product_identifier_set:false,
            details: [],
            identifiers:[],
            other_columns: [],
            detail: {},
            sales: [],
            sale: {
                id: "",
                date: "",
                statut: "",
                notes: "",
                people_id: "",
                warehouse_id: "",
                tax_rate: 0,
                TaxNet: 0,
                shipping: 0,
                generalCurrencyId: "",
                discount: 0,
                discountNet: 0,
            },
            total: 0,
            GrandTotal: 0,
            product: {
                id: "",
                code: "",
                brand: "",
                stock: "",
                warehouse_id: "",
                quantity: 1,
                discount: "",
                DiscountNet: "",
                discount_Method: "",
                name: "",
                sale_unit_id: "",
                fix_stock: "",
                fix_price: "",
                unitSale: "",
                Net_price: "",
                Unit_price: "",
                currentIndexPrice: "",
                currentIndex: "",
                Total_price: "",
                is_unique_product_identifier_set: 0,
                subtotal: "",
                currentUnits: [],
                currencies: [],
                product_id: "",
                detail_id: "",
                taxe: "",
                other_column:true,
               
                other_columns: [],
                identifiers: [],
                tax_percent: "",
                tax_method: "",
                product_variant_id: "",
                price_currency_id: 1,
                fixed_currency_index: 1,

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
        validateInput() {
            for (let i = 0; i < this.details.length; i++) {
                const netPrice = this.details[i].Net_price;

                const isValid = /^\d*\.?\d*$/.test(netPrice);

                if (!isValid) {
                this.details[i].Net_price = "0";
                }
            }
        },
        inputDiscount() {
            this.Calcul_Total();
        },

        changeTheGeneralCurrency(previousCurrencyId) {
            this.sale.totalCurrencyId =
                (this.sale.totalCurrencyId + 1) % this.currencies.length;
            this.sale.discount =
                (this.sale.discount /
                    this.currencies[previousCurrencyId].rate) *
                this.currencies[this.sale.totalCurrencyId].rate;
            this.sale.TaxNet =
                (this.sale.TaxNet / this.currencies[previousCurrencyId].rate) *
                this.currencies[this.sale.totalCurrencyId].rate;
            this.sale.shipping =
                (this.sale.shipping /
                    this.currencies[previousCurrencyId].rate) *
                this.currencies[this.sale.totalCurrencyId].rate;

            this.generalCurrencyId =
                this.currencies[this.sale.totalCurrencyId].id;
            this.Calcul_Total();
        },

        swapCurrency(previousCurrencyId, i) {
            this.details[i].currentIndexPrice =
                (this.details[i].currentIndexPrice + 1) %
                this.currencies.length;
            // console.log(this.currencies[this.details[i].currentIndexPrice]);

            this.details[i].price_currency_id =
                this.currencies[this.details[i].currentIndexPrice].id;

            this.details[i].Net_price =
                (this.details[i].Net_price /
                    this.currencies[previousCurrencyId].rate) *
                this.currencies[this.details[i].currentIndexPrice].rate;

            this.Update_Detail();
        },

        addOthersColumns() {
            this.other_columns.push({ label: "", value: "" });
        },

          // Remove a record from the array
          deleteOthersColumns(index) {
            this.other_columns.splice(index, 1);
        },

        inputSale() {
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
                    for (let i = 0; i < this.details.length; i++) {
                        if (this.details[i].detail_id == detailId) {
                            if (selectedUnit.operator == "/") {
                                this.details[i].stock =
                                    this.details[i].fix_stock *
                                    selectedUnit.operator_value;
                                this.details[i].unitSale =
                                    selectedUnit.unit_name;
                            } else {
                                this.details[i].stock =
                                    this.details[i].fix_stock /
                                    selectedUnit.operator_value;
                                this.details[i].unitSale =
                                    selectedUnit.unit_name;
                            }

                            if (selectedUnit.operator == "*") {
                                this.details[i].Net_price =
                                    (this.details[i].fix_price /
                                        this.currencies[
                                            this.details[i].fixed_currency_index
                                        ].rate) *
                                    this.currencies[
                                        this.details[i].currentIndexPrice
                                    ].rate *
                                    parseFloat(selectedUnit.operator_value);
                            } else {
                                this.details[i].Net_price =
                                    ((this.details[i].fix_price /
                                        this.currencies[
                                            this.details[i].fixed_currency_index
                                        ].rate) *
                                        this.currencies[
                                            this.details[i].currentIndexPrice
                                        ].rate) /
                                    parseFloat(selectedUnit.operator_value);
                            }
                           
                            this.Update_Detail();
                        }
                    }
                }
            });

        },

        handleFocus() {
            this.focused = true;
        },

        handleBlur() {
            this.focused = false;
        },

        //--- Submit Validate Update Sale
        Submit_Sale() {
            this.$refs.edit_sale.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Update_Sale();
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

        Modal_update_detail_identifier(detail){
           
            this.identifiers = [];
          

            this.Modal_Updat_Detail(detail)

            setTimeout(() => {
                    NProgress.done();
                    this.$bvModal.show("form_Update_Detail");
                }, 1000);
        },

        Modal_Updat_Detail_other_columns(detail){

            this.other_columns = detail.other_columns;
             
            setTimeout(() => {
                NProgress.done();
                this.$bvModal.show("other_columns_popup_id");
            }, 1000);
            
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
            this.detail.Unit_price = detail.Unit_price;
            this.detail.tax_method = detail.tax_method;
            this.detail.discount_Method = detail.discount_Method;
            this.detail.discount = detail.discount;
            this.detail.quantity = detail.quantity;
            this.detail.stock = detail.stock;
            this.detail.fix_stock = detail.stock;
            this.detail.tax_percent = detail.tax_percent;
           

           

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
                    console.log(response.data);
                    NProgress.done();
                    this.product_filter_identifiers = response.data;
                })
                .catch((error) => {
                    console.error(error);
                });
        },

        SearchProductIdentifiers(result) {
            // Ensure imeis is properly initialized and is an array
            if (!Array.isArray(this.identifiers)) {
                this.identifiers = [];
            }

            console.log(result,this.identifiers)

            const idExists = this.identifiers.some(item => item.custom_unique_number1 === result.custom_unique_number1);

            if (idExists) {
                this.makeToast( "warning", this.$t("identifiers/Engine already exists."),  this.$t("Warning") );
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

        removeIdentifier(index) {
            this.identifiers.splice(index, 1); // Remove the item at index from imeis array
        },

        submit_Update_Detail_Other_Columns(){
            this.$refs.Update_Detail_purchase.validate().then((success) => {
                if (!success) {
                    return;
                } else {

                    this.detail.other_columns = this.other_columns;
                    this.Update_Detail();
                    this.$bvModal.hide("other_columns_popup_id");

                    
                }
            });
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
                this.sale.warehouse_id != "" &&
                this.sale.warehouse_id != null
            ) {
                this.timer = setTimeout(() => {
                    console.log(this.search_input , 'this.search_input' , this.products , 'this.products')
                    
                    const product_filter = this.products.filter(
                        (product) => product.code === this.search_input || product.barcode.includes(this.search_input)
                    );

                    if (product_filter.length === 1) {
                        this.SearchProduct(product_filter[0]);
                    } else {
                        this.product_filter = this.products.filter((product) => {
                                return (
                                    product.name.toLowerCase().includes(this.search_input.toLowerCase()) ||
                                    product.brand.toLowerCase().includes(this.search_input.toLowerCase()) ||
                                    product.code.toLowerCase().includes(this.search_input.toLowerCase()) ||
                                    product.barcode.toLowerCase().includes(this.search_input.toLowerCase())
                                );
                            }
                        );
                    }
                }, 800);
            } else {
                this.makeToast( "warning", this.$t("SelectWarehouse"),  this.$t("Warning") );
            }
        },

        //-------------- get Result Value Search Product

        getResultValue(result) {
            const brandDisplay = result.brand ? `(${result.brand})` : "";
            const displayCategory = result.category ? `(${result.category})` : "";

            return `${result.code} (${result.name}) ${brandDisplay} ${displayCategory} (${result.qte})`;
        },

        //-------------- Submit Search Product

        SearchProduct(result) {
            this.product = {};
            console.log(this.details, 'this.details' , result , 'this.result')
            if (
                this.details.length > 0 && this.details.some((detail) => detail.code == result.code) &&
                this.details.some((detail) => detail.warehouse_id == result.warehouse_id) 
            ) {
                this.makeToast("warning", this.$t("AlreadyAdd"), this.$t("Warning"));
            } else {
                this.product.code = result.code;
                this.product.no_unit = 1;
                this.product.stock = result.qte_sale;
                this.product.fix_stock = result.qte;
                this.product.discount_symbol = "%";

                if (result.qte_sale < 1) {
                    this.product.quantity = result.qte_sale;
                } else {
                    this.product.quantity = 1;
                }
                this.product.product_variant_id = result.product_variant_id;
                if (result.is_service) {
                    this.Get_Product_Service(result.id,result.warehouse_id);
                } else {
                    this.Get_Product_Details(result.id,result.warehouse_id);
                }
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
                    "get_Products_by_warehouse/" +
                        id +
                        "?stock=" +
                        1 +
                        "&is_sale=" +
                        1
                )
                .then((response) => {
                    let products = response.data.data;
                    let services = response.data.service_products;
                    if(services){

                        this.products = products.concat(services);
                    }
                    else{

                        this.products = products
                    }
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
            console.log(detail);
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
            if (isNaN(this.sale.tax_rate)) {
                this.sale.tax_rate = 0;
            } else if (this.sale.tax_rate == "") {
                this.sale.tax_rate = 0;
                this.Calcul_Total();
            } else {
                this.Calcul_Total();
            }
        },

        //---------- keyup Discount

        keyup_Discount() {
            if (isNaN(this.sale.discount)) {
                this.sale.discount = 0;
            } else if (this.sale.discount == "") {
                this.sale.discount = 0;
                this.Calcul_Total();
            } else {
                this.Calcul_Total();
            }
        },
        toggleDiscount() {
            // Toggle between '%' and 'AFG'
            this.discountSymbol =
                this.discountSymbol === "%"
                    ? `${this.currencies[this.sale.totalCurrencyId]?.code}`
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
          ? `${this.currencies[detail.currentIndexPrice]?.code}`
          : "%";
        this.details = [...this.details];
      }
      this.Calcul_Total();
    },
        //---------- keyup Shipping

        keyup_Shipping() {
            if (isNaN(this.sale.shipping)) {
                this.sale.shipping = 0;
            } else if (this.sale.shipping == "") {
                this.sale.shipping = 0;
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
                this.details[i].subtotal = parseFloat(
                    this.details[i].quantity * this.details[i].Net_price + tax
                );
                
                let detailDiscount = this.details[i].DiscountNet * this.details[i].quantity;

                if (this.details[i].discount_symbol === "%") {
                    detailDiscount = parseFloat(
                        (this.details[i].subtotal *
                            this.details[i].DiscountNet) /
                            100
                    );
                }
                
                this.details[i].subtotal = parseFloat( this.details[i].subtotal - detailDiscount );

                // 7284.930 20000 2 * 10000 مفاد  5430.14


                this.total = parseFloat(
                    this.total +
                        (this.details[i].subtotal /
                            this.currencies[this.details[i].currentIndexPrice]
                                .rate) *
                            this.currencies[this.sale.totalCurrencyId].rate
                );
                if (this.discountSymbol === "%") {
                    this.sale.discountNet = parseFloat(
                        (this.total * this.sale.discount) / 100
                    );
                } else {
                    this.sale.discountNet = this.sale.discount;
                }
                const total_without_discount = parseFloat(
                    this.total - this.sale.discountNet
                );
                this.sale.TaxNet = parseFloat(
                    (total_without_discount * this.sale.tax_rate) / 100
                );
                this.GrandTotal = parseFloat(
                    total_without_discount +
                        this.sale.TaxNet +
                        this.sale.shipping
                );

                var grand_total = parseFloat(this.GrandTotal).toFixed(2);
                this.GrandTotal = parseFloat(grand_total);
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

        //--------------------------------- Update Sale -------------------------\\
        Update_Sale() {
            if (this.verifiedForm()) {
                this.SubmitProcessing = true;
                // Start the progress bar.
                NProgress.start();
                NProgress.set(0.1);
                let id = this.$route.params.id;
                axios
                    .put(`sales/${id}`, {
                        date: this.sale.date,
                        people_id: this.sale.people_id,
                        GrandTotal: this.GrandTotal,
                        warehouse_id: this.sale.warehouse_id,
                        statut: this.sale.statut,
                        notes: this.sale.notes,
                        tax_rate: this.sale.tax_rate ? this.sale.tax_rate : 0,
                        customeBillNumber: this.sale.customeBillNumber,
                        TaxNet: this.sale.TaxNet ? this.sale.TaxNet : 0,
                        discount: this.sale.discount ? this.sale.discount : 0,
                        discount_symbol:this.discountSymbol,
                        shipping: this.sale.shipping ? this.sale.shipping : 0,
                        generalCurrencyId:
                            this.currencies[this.sale.totalCurrencyId].id,
                        details: this.details,
                    })
                    .then((response) => {
                        this.makeToast(
                            "success",
                            this.$t("Update.TitleSale"),
                            this.$t("Success")
                        );
                        NProgress.done();
                        this.SubmitProcessing = false;

                        this.$router.push({ name: "index_sales" });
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

        Get_Product_Details(product_id,warehouse_id) {
            axios
                .get(
                    `products/${product_id}?variant_id=${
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
                    this.product.warehouse_id = warehouse_id;

                    this.product.currentIndexPrice = 0;

                    this.product.DiscountNet = 0;
                    this.product.discount_Method = "2";
                    this.product.product_id = response.data.id;
                    this.product.name = response.data.name;
                    this.product.Net_price = response.data.Net_price;
                    this.product.Unit_price = response.data.Unit_price;
                    this.product.taxe = response.data.tax_price;
                    this.product.tax_method = response.data.tax_method;
                    this.product.is_service = response.data.is_service;
                    this.product.tax_percent = response.data.tax_percent;

                    
                    this.product.average_cost = response.data.average_cost;
                    this.product.fixed_average_cost =
                        response.data.average_cost;
                    this.product.unitSale = response.data.unitSale;
                    this.product.fix_price = response.data.fix_price;
                    this.product.sale_unit_id = response.data.sale_unit_id;
                    if (this.is_imei_sat) {
                        this.product.is_imei = response.data.is_imei;
                        this.product.imei_number = "";
                    }
                    this.product.is_shasi = response.data.is_shasi;
                    this.product.is_imei = response.data.is_imei;

                    this.product.currency_id = response.data.currency_id;
                    this.product.price_currency_id =
                        response.data.price_currency_id;
                    this.product.currentUnits = response.data.units;
                    this.product.currentIndexPrice =
                        response.data.currentIndexPrice;
                    this.product.is_imei_sat = response.data.is_imei_sat;
                    this.product.is_shasi_set = response.data.is_shasi_set;
                    this.product.is_unique_product_identifier_set = response.data.is_unique_product_identifier_set;
                    
                    this.product.fixed_currency_index =
                        response.data.currentIndexPrice;
                        this.product.other_columns =[];
                        this.product.other_column = true;
                    this.add_product();
                    this.Calcul_Total();
                });
        },

        //---------------------------------Get Service Details ------------------------\\
        Get_Product_Service(product_id,warehouse_id) {
            axios.get(`serviceProducts/${product_id}`).then((response) => {
                this.product.del = 0;
                this.product.id = 0;
                this.product.etat = "new";
                this.product.warehouse_id =warehouse_id;
                this.product.discount = 0;
                this.product.DiscountNet = 0;
                this.product.discount_Method = "2";
                this.product.product_id = response.data.data.id;
                this.product.name = response.data.data.name;
                this.product.Net_price = response.data.data.Net_price;
                this.product.Unit_price = response.data.data.Unit_price;
                this.product.fix_price = response.data.data.fix_price;
                this.product.taxe = response.data.data.tax_price;
                this.product.tax_method = response.data.data.tax_method;
                this.product.tax_percent = response.data.data.tax_percent;
                this.product.unitSale = response.data.data.unitSale;
                this.product.sale_unit_id = response.data.data.sale_unit_id;
                this.product.is_imei = response.data.data.is_imei;
                this.product.is_shasi = response.data.data.is_shasi;
                this.product.currency_id = response.data.data.currency_id;
                this.product.price_currency_id =
                    response.data.data.price_currency_id;
                this.product.currentIndexPrice =
                    response.data.data.currentIndexPrice;
                let detail_id = 0;
                if (this.details.length > 0) {
           
                    detail_id = this.details.length + 1;
                } else if (this.details.length === 0) {
                    detail_id = 1;
                }
                this.product.currentUnits = response.data.data.units;
                this.product.imei_number = "";
                this.product.is_imei_sat = response.data.data.is_imei_sat;
                this.product.is_shasi_set = response.data.data.is_shasi_set;
                this.product.fixed_currency_index =
                    response.data.data.currentIndexPrice;

                    this.product.is_unique_product_identifier_set = response.data.data.is_unique_product_identifier_set;
                this.add_product();
                this.Calcul_Total();
            });
        },
        Get_Product_Service(serviceId,warehouse_id) {
            axios.get(`serviceProducts/${serviceId}`).then((response) => {
                this.product.del = 0;
                this.product.id = 0;
                this.product.warehouse_id = warehouse_id;
                this.product.discount = 0;

                this.product.currentIndexPrice = 0;
                this.product.product_id = response.data.data.id;
                this.product.DiscountNet = 0;
                this.product.discount_Method = "2";
                this.product.name = response.data.data.name;
                this.product.Net_price = response.data.data.price;
                this.product.Unit_price = response.data.data.price;
                this.product.taxe = response.data.data.price;
                this.product.tax_method = response.data.data.tax_method;
                this.product.is_service = response.data.data.is_service;
                this.product.tax_percent = 0;
                let detail_id = 0;
                if (this.details.length > 0) {
                    // this.Last_Detail_id();
                    detail_id = this.details.length + 1;
                } else if (this.details.length === 0) {
                    detail_id = 1;
                }
                this.product.average_cost = response.data.data.average_cost;
                this.product.fixed_average_cost =
                    response.data.data.average_cost;
                this.product.unitSale = response.data.data.unitSale;
                this.product.fix_price = response.data.data.fix_price;
                this.product.sale_unit_id = 1;

                this.product.currency_id = response.data.data.currency_id;
                this.product.price_currency_id =
                    response.data.data.price_currency_id;
                this.product.currentIndexPrice =
                    response.data.data.currentIndexPrice;
                this.product.is_imei_sat = response.data.data.is_imei_sat;
                this.product.is_shasi_set = response.data.data.is_shasi_set;
                this.product.fixed_currency_index =
                    response.data.data.currentIndexPrice;

                this.add_product();
                this.Calcul_Total();
            });
        },
        //--------------------------------------- Get Elements ------------------------------\\
        GetElements() {
            let id = this.$route.params.id;
            axios
                .get(`sales/${id}/edit`)
                .then((response) => {
                    console.log(response.data, 'response.data')
                    this.sale = response.data.sale;
                    this.discountSymbol=this.sale.discount_symbol,
                    this.GrandTotal=this.sale.GrandTotal,

                    this.details = response.data.details.reverse();

                    // this.details = response.data.details;
                    
                    this.clients = response.data.clients;
                    this.currencies = response.data.currencies;
                    this.is_negative_warehouse =
                        response.data.is_negative_warehouse;
                    // this.is_imei_sat = response.data.is_imei_sat;
                    this.is_imei_sat = parseInt(response.data.is_imei_sat);
                    this.is_shasi_set = parseInt(response.data.is_shasi_set);
                    this.is_unique_product_identifier_set = parseInt(response.data.is_unique_product_identifier_set);
                    this.unique_product_identifiers = Object.entries(response.data.unique_product_identifiers).map(([key, value]) => ({ key, value }));
                    this.warehouses = response.data.warehouses;

                    console.log('warehouses' ,this.warehouses, response.data.warehouses);
                    this.Get_Products_By_Warehouse(this.sale.warehouse_id);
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
