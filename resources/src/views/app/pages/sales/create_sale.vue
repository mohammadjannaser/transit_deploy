<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('AddSale')" :folder="$t('ListSales')" />
            <div class="mr-5">
                <a
                    href="https://youtu.be/pFmRu-LWD1Y"
                    target="_blank"
                    v-text="$t('Tutorial')"
                ></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <validation-observer ref="create_sale" v-if="!isLoading">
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
                                            :label="$t('Stakeholder_customer') + ' ' + '*'"
                                            style="width: 100%"
                                        >
                                            <v-select
                                                class="pr-5"
                                                :class="{ 'is-invalid': !!errors.length, }"
                                                style="width: 100%"
                                                :state=" errors[0] ? false : valid ? true : null"
                                                v-model="sale.client_id"
                                                @input="Selected_Customer"
                                                :reduce="(label) => label.value"
                                                :placeholder="$t('Choose_Stakeholder_Customer')"
                                                :options="clients.map((client) => ({
                                                        label: client.name,
                                                        value: client.id,
                                                    }))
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
                                                    @click="New_Client()"
                                                >
                                                    <span>
                                                        <i
                                                            class="i-Add-User"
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
                                                @input="Selected_Warehouse"
                                                v-model="sale.warehouse_id"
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
                                                v-for="product_fil in product_filter"
                                                class="autocomplete-result"
                                                @mousedown="SearchProduct(product_fil)"
                                            >
                                                {{ getResultValue(product_fil) }}
                                                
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

                                                    <th v-if="currentUserPermissions && currentUserPermissions.includes('view_average_cost')"
                                                        scope="col"
                                                    >
                                                        {{ $t("AverageCost") }}
                                                    </th>
                                                    <!-- <th scope="col">Expire Date</th> -->
                                                    <th scope="col">
                                                        {{
                                                            $t("warehouse")
                                                        }}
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
                                                    <th scope="col">
                                                        {{ $t("SelectUnit") }}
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
                                                            $t( "Identifier/Serial No" )
                                                        }}
                                                    </th>

                                                    <th
                                                        scope="col"
                                                        class="text-center"
                                                    >
                                                        <i class="i-Close-Window text-25" ></i>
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
                                                        <span>{{ detail.code  }}</span>
                                                        <br />
                                                        <span class="badge badge-success" >{{  detail.name }}</span >
                                                    </td>

                                                    <td v-if="currentUserPermissions && currentUserPermissions.includes('view_average_cost')"  >
                                                        <span
                                                            v-if=" detail.type_product !== 'service'  "
                                                            class="badge badge-primary"
                                                            >{{
                                                                parseFloat(
                                                                    detail.average_cost
                                                                ).toFixed(3)
                                                            }}

                                                            {{
                                                                currencies[
                                                                    detail
                                                                        .currentIndexPrice
                                                                ].code
                                                            }}
                                                        </span>
                                                        <span v-else>N/D</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            >{{
                                                                detail.warehouse_name
                                                            }}</span
                                                        >
                                                    </td>
                                                    <td>
                                                        <fieldset  class="form-group"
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
                                                                        @blur="
                                                                            validateInput
                                                                        "
                                                                    />
                                                                </div>
                                                            </div>
                                                        </fieldset>
                                                    </td>

                                                   
                                                    <td>
                                                        <span
                                                            v-if="
                                                                detail.type_product !==
                                                                'service'
                                                            "
                                                            class="badge badge-outline-warning"
                                                            >{{ detail.stock }}
                                                            {{
                                                                detail.unitSale
                                                            }}</span
                                                        >
                                                        <span v-else>N/D</span>
                                                    </td>
                                                    <td>
                                                        <div
                                                            class="quantity"
                                                            v-if="
                                                                detail.type_product !==
                                                                'service'
                                                            "
                                                        >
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
                                                        <div v-else>
                                                            <span>N/D</span>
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
                                                                detail
                                                                    ?.identifiers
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
                                                      
                                                        <b-form-group
                                                            style="
                                                                display: flex;
                                                                align-items: center;
                                                                width: 140px;
                                                            "
                                                            v-if="
                                                                detail.type_product !==
                                                                'service'
                                                            "
                                                        >
                                                            <b-input-group>
                                                                <b-form-input
                                                                    aria-describedby="Discount-feedback"
                                                                    label="Discount"
                                                                    v-model.number="
                                                                        detail.DiscountNet
                                                                    "
                                                                    @keyup="
                                                                        inputDiscount
                                                                    "
                                                                ></b-form-input>
                                                                <b-input-group-append>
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
                                                                            detail.discountSymbolDetail
                                                                        }}
                                                                    </b-button>
                                                                </b-input-group-append>
                                                            </b-input-group>
                                                           
                                                        </b-form-group>
                                                        
                                                        <span v-else>N/D</span>
                                                    </td>
                                                    <td>
                                                        <validation-provider
                                                            v-if="
                                                                detail.type_product !==
                                                                'service'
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
                                                        <span v-else>N/D</span>
                                                    </td>

                                                    <td>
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
                                                    </td>

                                                    <td
                                                        v-if="
                                                            is_unique_product_identifier_set
                                                        "
                                                    >
                                                        <span
                                                            v-if="
                                                                detail.is_unique_product_identifier_set &&
                                                                detail.type_product !==
                                                                    'service'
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
                                                            Identifier Not Set
                                                            to Product
                                                        </span>
                                                    </td>

                                                    <td>
                                                        <i
                                                            v-if="
                                                                detail.type_product !==
                                                                'service'
                                                            "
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
                                            
                                            <tr>
                                                <td class="bold">
                                                    {{ $t("Discount") }}
                                                </td>
                                                <td>
                                                    <span
                                                        >{{
                                                            currencies[
                                                                totalCurrencyId
                                                            ]?.code
                                                        }}
                                                        {{
                                                            parseFloat(
                                                                sale.discountNet
                                                            ).toFixed(2)
                                                        }}
                                                        <span
                                                            v-if="
                                                                discountSymbol ===
                                                                '%'
                                                            "
                                                        >
                                                            ({{

                                                                    sale.discount,

                                                            }}
                                                            %)
                                                        </span>
                                                    </span>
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
                                                        parseFloat(
                                                            sale.shipping
                                                        ).toFixed(2)
                                                    }}
                                                </td>
                                            </tr>

                                            <tr v-if="currentUserPermissions && currentUserPermissions.includes('view_invoice_profit')">
                                                <td class="bold">
                                                    {{ $t("BillProfit") }}
                                                </td>
                                                <td>  {{ currencies[totalCurrencyId]?.code }}
                                                    {{ parseFloat(  billProfit ).toFixed(2) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="bold">
                                                    {{ $t("Balance") }}
                                                </td>
                                                <td>
                                                    {{ balance || 0 }}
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
                                                            <!-- @click="swapCurrency(detail.currentIndexPrice, index)"> -->

                                                            <!-- {{ currencies[totalCurrencyId] }} -->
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
                                                    v-model.number="sale.discount"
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

                                <!-- custom bill number  -->
                                <b-col lg="3" md="4" sm="12" class="mb-3">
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

                                <!-- Shipping  -->
                                <b-col lg="3" md="4" sm="12" class="mb-3">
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
                                <b-col lg="3" md="4" sm="12" class="mb-3">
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

                                <!-- PaymentStatus  -->
                                <b-col md="3">
                                    <validation-provider name="PaymentStatus">
                                        <b-form-group
                                            :label="$t('PaymentStatus')"
                                        >
                                            <v-select
                                                @input="Selected_PaymentStatus"
                                                :reduce="(label) => label.value"
                                                v-model="payment.status"
                                                :placeholder="
                                                    $t('Choose_Status')
                                                "
                                                :options="[
                                                    {
                                                        label: $t('Paid'),
                                                        value: 'paid',
                                                    },
                                                    {
                                                        label: $t('Pending'),
                                                        value: 'pending',
                                                    },
                                                ]"
                                            ></v-select>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>
                                <b-col
                                    md="4"
                                    v-if="payment.status != 'pending'"
                                >
                                    <validation-provider
                                        name="Payment Field"
                                        :rules="{
                                            required: true,
                                            regex: /^\d*\.?\d*$/,
                                        }"
                                        v-slot="{ valid, errors }"
                                    >
                                        <b-form-group
                                            :label="
                                                $t('MoneyAccounts') +
                                                ' ( ' +
                                                (moneyAccount?.amount ?? 0) +
                                                ' )'
                                            "
                                            class="mb-0"
                                        >
                                            <div
                                                class="d-flex g align-items-center"
                                            >
                                                <!-- Input for Amount -->
                                                <b-form-input
                                                    v-model.number="
                                                        payment.amount
                                                    "
                                                    :placeholder="
                                                        $t('Enter_Amount')
                                                    "
                                                    @keyup="
                                                        Verified_paidAmount(
                                                            payment.amount
                                                        )
                                                    "
                                                    :state="
                                                        errors.length
                                                            ? false
                                                            : valid
                                                            ? true
                                                            : null
                                                    "
                                                    class="flex-grow-1 payment-input"
                                                ></b-form-input>

                                                <!-- Dropdown for Money Account -->
                                                <v-select
                                                    :class="{
                                                        'is-invalid':
                                                            !!errors.length,
                                                    }"
                                                    v-model="payment.account_id"
                                                    :options="
                                                        moneyAccounts.map(
                                                            (account) => ({
                                                                label: account.name,
                                                                value: account.id,
                                                            })
                                                        )
                                                    "
                                                    :reduce="
                                                        (label) => label.value
                                                    "
                                                    :placeholder="
                                                        $t('Choose_Account')
                                                    "
                                                    @input="SelectPayment"
                                                    class="payment-dropdown flex-shrink-1"
                                                ></v-select>
                                            </div>

                                            <!-- Validation Feedback -->
                                            <b-form-invalid-feedback>{{
                                                errors[0]
                                            }}</b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <b-col
                                    md="3"
                                    v-if="
                                        payment.status !== 'pending' &&
                                        due < payment.amount
                                    "
                                >
                                    <validation-provider
                                        name="Payment Field"
                                        :rules="{
                                            required: true,
                                            regex: /^\d*\.?\d*$/,
                                        }"
                                        v-slot="{ valid, errors }"
                                    >
                                        <b-form-group
                                            :label="
                                                $t('Return ') +
                                                ' ( ' +
                                                (exchangeMoneyAccount?.amount ??
                                                    0) +
                                                ' )'
                                            "
                                            class="mb-0"
                                        >
                                            <div
                                                class="d-flex g align-items-center"
                                            >
                                                <!-- Input for Amount -->
                                                <b-form-input
                                                    v-model.number="
                                                        fromCurrencyAmmount
                                                    "
                                                    :placeholder="
                                                        $t('Enter Amount')
                                                    "
                                                    :state="
                                                        errors.length
                                                            ? false
                                                            : valid
                                                            ? true
                                                            : null
                                                    "
                                                    class="flex-grow-1 payment-input"
                                                ></b-form-input>

                                                <!-- Dropdown for Money Account -->

                                                <v-select
                                                    :class="{
                                                        'is-invalid':
                                                            !!errors.length,
                                                    }"
                                                    v-model="
                                                        payment.exchangeMoneyAccount_id
                                                    "
                                                    :options="
                                                        exchangeMoneyAccounts.map(
                                                            (account) => ({
                                                                label: account.name,
                                                                value: account.id,
                                                            })
                                                        )
                                                    "
                                                    :reduce="
                                                        (label) => label.value
                                                    "
                                                    :placeholder="
                                                        $t('Select Account')
                                                    "
                                                    @input="
                                                        SelectPaymentExchange
                                                    "
                                                    class="payment-dropdown flex-shrink-1"
                                                ></v-select>
                                            </div>

                                            <!-- Validation Feedback -->
                                            <b-form-invalid-feedback>{{
                                                errors[0]
                                            }}</b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <b-col
                                    md="12"
                                    class="mt-3"
                                    v-if="
                                        payment.status != 'pending' &&
                                        payment.Reglement == 'credit card'
                                    "
                                >
                                    <form id="payment-form">
                                        <label
                                            for="card-element"
                                            class="leading-7 text-sm text-gray-600"
                                            >{{ $t("Credit_Card_Info") }}</label
                                        >
                                        <div id="card-element">
                                            <!-- Elements will create input elements here -->
                                        </div>
                                        <!-- We'll put the error messages in this element -->
                                        <div
                                            id="card-errors"
                                            role="alert"
                                        ></div>
                                    </form>
                                </b-col>

                                <b-col md="12" class="mt-3">
                                    <b-form-group :label="$t('Note')">
                                        <textarea
                                            v-model="sale.notes"
                                            rows="4"
                                            class="form-control"
                                            :placeholder="$t('Afewwords')"
                                        ></textarea>
                                    </b-form-group>
                                </b-col>

                                <b-col
                                    md="12"
                                    class="mt-3"
                                    style="
                                        display: flex;
                                        justify-content: space-between;
                                        gap: 10px;
                                    "
                                >
                                    <div style="display: flex; gap: 10px">
                                        <div>
                                            <b-button
                                                variant="primary"
                                                type="button"
                                                @click="SubmitWithPrintBill"
                                                :disabled="paymentProcessing"
                                                >{{
                                                    $t("submit_and_print")
                                                }}</b-button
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
                                        </div>
                                        <div>
                                            <b-button
                                                variant="primary"
                                                type="button"
                                                @click="SubmitWithoutPrintBill"
                                                :disabled="paymentProcessing"
                                                >{{ $t("submit") }}</b-button
                                            >
                                        </div>
                                    </div>
                                    <div>
                                        <b-button
                                            variant="primary"
                                            type="button"
                                            @click="saveDraft"
                                            :disabled="paymentProcessing"
                                            >{{ $t("new_invoice") }}</b-button
                                        >
                                    </div>
                                </b-col>
                            </b-row>
                        </b-card>
                    </b-col>
                </b-row>
            </b-form>
            <!-- All Drafts  -->

            <div class="mt-3" v-if="drafts.length > 0">
                <h3>{{ $t("Your_Draft_Sales") }}</h3>
                <div class="table-responsive">
                    <table class="table table-hover table-auto w-100">
                        <thead class="bg-gray-300">
                            <tr>
                                <th scope="col" style="width: 5%">#</th>
                                <th scope="col">
                                    {{ $t("Date") }}
                                </th>
                                <th scope="col">
                                    {{ $t("Stakeholder") }}
                                </th>
                                <th scope="col">
                                    {{ $t("Total") }}
                                </th>
                                <th class="text-right" scope="col">
                                    {{ $t("Action") }}
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(draft, index) in drafts"
                                :key="draft.id"
                            >
                                <td>{{ index + 1 }}</td>
                                <td>
                                    <span>{{ draft.date }}</span>
                                </td>
                                <td>
                                    <span>{{ draft.customer.name }}</span>
                                </td>
                                <td>
                                    <span>{{ draft.grand_total }}</span>
                                </td>
                                <td class="text-right">
                                    <i
                                        @click="resumeDraft(draft.id)"
                                        class="i-Edit mr-1 text-25 text-success cursor-pointer"
                                    ></i>
                                    <i
                                        @click="deleteDraft(draft.id)"
                                        class="i-Close-Window text-25 text-danger cursor-pointer"
                                    ></i>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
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
                                        <table
                                            id="user_table"
                                            class="table text-center"
                                        >
                                            <thead>
                                                <!-- Header Row -->
                                                <tr>
                                                    <th>#</th>
                                                    <th v-for="(  value, key ) in unique_product_identifiers" :key="key" >
                                                        {{ value.value || "" }}
                                                    </th>
                                                    <th>Action</th>
                                                </tr>

                                                <!-- Data Rows -->
                                                <tr v-for="( item, index ) in identifiers"
                                                    :key="index" >

                                                    <td>{{ index + 1 }}</td>
                                                    <td v-for="( header, singleHeader ) in unique_product_identifiers"
                                                        :key="singleHeader"
                                                    >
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
                        <b-col md="12 mb-1">
                            <div v-for="(item, index) in other_columns">
                                <b-row class="px-3">
                                    <!-- Name -->
                                    <b-col md="6">
                                        <validation-provider
                                            name="Name"
                                            :rules="{
                                                required: true,
                                                min: 2,
                                                max: 100,
                                            }"
                                            v-slot="validationContext"
                                        >
                                            <b-form-group
                                                :label="
                                                    $t('Label_Name') + ' ' + '*'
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
                                                        $t('Enter_Label')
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
                                                min: 2,
                                                max: 100,
                                            }"
                                            v-slot="validationContext"
                                        >
                                            <b-form-group
                                                :label="$t('Value') + ' ' + '*'"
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
                        <b-col md="12 mb-1" class="px-3">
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
        <validation-observer ref="Create_Customer">
            <b-modal hide-footer size="lg" id="New_Customer" :title="$t('Add')">
                <b-form @submit.prevent="Submit_Customer">
                    <b-row>
                        <!-- Customer Name -->
                        <b-col md="6" sm="12">
                            <validation-provider
                                name="Name"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('Stakeholder') + ' ' + '*'"
                                >
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="name-feedback"
                                        label="name"
                                        v-model="client.name"
                                        :placeholder="$t('Stakeholder')"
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

                        <!-- Customer Email -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('Email')">
                                <b-form-input
                                    label="email"
                                    v-model="client.email"
                                    :placeholder="$t('Email')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Customer Phone -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('Phone')">
                                <b-form-input
                                    label="Phone"
                                    v-model="client.phone"
                                    :placeholder="$t('Phone')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Customer Country -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('Country')">
                                <b-form-input
                                    label="Country"
                                    v-model="client.country"
                                    :placeholder="$t('Country')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Customer City -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('City')">
                                <b-form-input
                                    label="City"
                                    v-model="client.city"
                                    :placeholder="$t('City')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Customer Company -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('Company')">
                                <b-form-input
                                    label="Company"
                                    v-model="client.company_name"
                                    :placeholder="$t('company_name')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Customer kata number -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('kata_number')">
                                <b-form-input
                                    label="Kata Number"
                                    class="form-control"
                                    rows="4"
                                    v-model="client.kata_number"
                                    :placeholder="$t('kata_number')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Customer TazkiraNumber -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('TazkiraNumber')">
                                <b-form-input
                                    label="TazkiraNumber"
                                    class="form-control"
                                    rows="4"
                                    v-model="client.TazkiraNumber"
                                    :placeholder="$t('TazkiraNumber')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Customer previousAddress -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('previousAddress')">
                                <b-form-input
                                    label="previousAddress"
                                    class="form-control"
                                    rows="4"
                                    v-model="client.previousAddress"
                                    :placeholder="$t('previousAddress')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Customer Adress -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('CurrentAddress')">
                                <b-form-input
                                    label="CurrentAddress"
                                    class="form-control"
                                    rows="4"
                                    v-model="client.address"
                                    :placeholder="$t('CurrentAddress')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <b-col md="12" class="mt-3">
                            <b-button variant="primary" type="submit">{{
                                $t("submit")
                            }}</b-button>
                        </b-col>
                    </b-row>
                </b-form>
            </b-modal>
        </validation-observer>

        <validation-observer ref="create_account">
            <b-modal hide-footer size="lg" id="New_Account" :title="$t('Add')">
                <b-form @submit.prevent="Submit_MoneyAccount">
                    <b-row>
                        <!--  MoneyAccount  name-->
                        <b-col lg="6" md="6" sm="12">
                            <validation-provider
                                name="account name"
                                :rules="{ required: true, min: 3 }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('AccountName') + ' ' + '*'"
                                >
                                    <b-form-input
                                        :placeholder="$t('Enter_Account_name')"
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="Name-feedback"
                                        label="Name"
                                        v-model="account.name"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="Name-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <b-col md="6">
                            <validation-provider
                                name="Currency"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('currency') + ' ' + '*'"
                                >
                                    <!-- :reduce="label => label.value" -->
                                    <v-select
                                        :placeholder="$t('Choose_Currency')"
                                        v-model="account.currency"
                                        :options="
                                            currencies.map((currency) => ({
                                                label: currency.name,
                                                value: currency.id,
                                            }))
                                        "
                                        :reduce="(currency) => currency.value"
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        @input="handleChangeCurrency"
                                        aria-describedby="currency-feedback"
                                    ></v-select>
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
                            <!-- <b-col md="6"> -->
                            <validation-provider
                                name="Amount"
                                :rules="{ required: true, max: 8 }"
                                v-slot="validationContext"
                            >
                                <!-- currencies[account.currency ?? 0].code -->
                                <b-form-group
                                    :label="$t('Initial_Amount') + ' ' + '*'"
                                >
                                    <b-input-group
                                        :append="
                                            currencies[currentCurrencyIndex]
                                                ? currencies[
                                                      currentCurrencyIndex
                                                  ].code
                                                : account.currency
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
                                            v-model="account.amount"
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
                        <b-col v-if="account.amount > 0" lg="6" md="6" sm="12">
                            <validation-provider
                                name="Payment Type"
                                :rules="{
                                    required: account.amount > 0 ? true : false,
                                }"
                            >
                                <b-form-group
                                    slot-scope="{ valid, errors }"
                                    :label="$t('PayType') + ' *'"
                                >
                                    <v-select
                                        :class="{
                                            'is-invalid': !!errors.length,
                                        }"
                                        :state="
                                            errors[0]
                                                ? false
                                                : valid
                                                ? true
                                                : null
                                        "
                                        v-model="account.debit_or_credit"
                                        :options="[
                                            {
                                                label: $t('Pay_Money'),
                                                value: 'PayMoney',
                                            },
                                            {
                                                label: $t('Receive_Money'),
                                                value: 'ReceiveMoney',
                                            },
                                        ]"
                                        :placeholder="$t('Choose_payment_type')"
                                    />
                                    <b-form-invalid-feedback>{{
                                        errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <!-- account -->

                        <!-- v-model="" -->
                        <!-- class="mr-2" -->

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

        <validation-observer ref="create_motercycle">
            <b-modal
                hide-footer
                size="lg"
                id="New_Motercycle"
                :title="$t('Add')"
            >
                <b-form @submit.prevent="Submit_Motercycle">
                    <b-row>
                        <!-- date  -->
                        <b-col lg="6" md="6" sm="12" class="mb-3">
                            <validation-provider
                                name="date"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('date') + ' ' + '*'">
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="date-feedback"
                                        type="date"
                                        v-model="extra_details.date"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="OrderTax-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <b-col md="6">
                            <validation-provider
                                name="Father Name"
                                :rules="{ required: true, min: 3 }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('Father Name') + ' ' + '*'"
                                >
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="Name-feedback"
                                        label="Name"
                                        v-model="
                                            extra_details.customer_father_name
                                        "
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="Name-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <b-col md="6">
                            <validation-provider
                                name="Original Address"
                                :rules="{ required: true, min: 3 }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('Original Address') + ' ' + '*'"
                                >
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="Address-feedback"
                                        label="Original Address"
                                        v-model="
                                            extra_details.customer_original_address
                                        "
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="Address-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <b-col md="6">
                            <validation-provider
                                name="National ID"
                                :rules="{ required: true, min: 3 }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('National ID') + ' ' + '*'"
                                >
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="Name-feedback"
                                        label="Name"
                                        v-model="
                                            extra_details.customer_national_id
                                        "
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="Name-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <b-col md="6">
                            <validation-provider
                                name="Model"
                                :rules="{ required: true, min: 3 }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('Model') + ' ' + '*'">
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="Model-feedback"
                                        label="Model"
                                        v-model="extra_details.model"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="Model-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <b-col md="6">
                            <validation-provider
                                name="color"
                                :rules="{ required: true, min: 3 }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('Color') + ' ' + '*'">
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="color-feedback"
                                        label="color"
                                        v-model="extra_details.color"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="color-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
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

        <!-- Modal Show Invoice POS-->
        <b-modal
            v-if="bill_type == 0"
            hide-footer
            size="sm"
            scrollable
            id="Show_invoice"
            :title="$t('Invoice_POS')">

            <div id="invoice-POS">
                <div style="max-width: 400px; margin: 0px auto">
                    <div class="info">
                        <h2 class="text-center">{{ sale_warehouse.name }}</h2>

                        <p>
                            <span v-show="custom_bill_settings.show_miladi_date" >{{ $t("date") }} : {{ miladi_date }}<br /></span>
                            <span v-show="custom_bill_settings.show_hijri_date">{{ $t("date") }} : {{ hijri_date }}<br /></span>
                            <span v-show="pos_settings.show_address">{{ $t("Adress") }} : {{ sale_warehouse.city }} <br/></span>
                            <span v-show="pos_settings.show_email">{{ $t("Email") }} : {{ sale_warehouse.email }} <br/></span>
                            <span v-show="pos_settings.show_phone">{{ $t("Phone") }} : {{ sale_warehouse.mobile }}<br/></span>
                            <span v-show="pos_settings.show_customer">{{ $t("Customer") }} : {{ invoice_pos.sale.client_name }} <br/></span>
                            <span v-show="custom_bill_settings.show_customer_phone">{{ $t("Customer_Phone") }} : {{ invoice_pos.sale.client_phone }} <br/></span>
                        </p>
                    </div>
                    <table border="1"
                    style="
                        border-collapse: collapse;
                        width: 100%;
                        font-size: 12px;
                    "
                >
                <thead>
                        <tr style="border: 1px solid black">
                            <th style="border: 1px solid black;padding: 2px;text-align: center;" v-text="$t('Product')"></th>
                            <th style="border: 1px solid black;padding: 2px;text-align: center;" v-text="$t('Qty')"></th>
                            <th style="border: 1px solid black;padding: 2px;text-align: center;" v-text="$t('Price')"></th>
                            <th v-if="custom_bill_settings.show_detail_discount"
                                style=" border: 1px solid black; padding: 2px; text-align: center; " v-text="$t('Discount')" ></th>
                            <th style=" border: 1px solid black; padding: 2px; text-align: center; " v-text="$t('SubTotal')" ></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            style="border: 1px solid black"
                            v-for="detail_invoice in invoice_pos.details"
                            :key="detail_invoice.name"
                        >
                            <td style=" border-left: 1px solid black; padding: 2px; text-align: center; " >
                                {{ detail_invoice.name }}
                                <p v-for="item in detail_invoice.others"
                                    :key="item.label"
                                    style="margin: 0; padding: 2px"
                                > {{ item.label }}: {{ item.value }}
                                </p>
                            </td>
                            <td
                                style="
                                    border: 1px solid black;
                                    padding: 2px;
                                    text-align: center;
                                "
                            >
                                {{ detail_invoice.quantity }}
                            </td>
                            <td
                                style="
                                    border: 1px solid black;
                                    padding: 2px;
                                    text-align: center;
                                "
                            >
                                {{ detail_invoice.price }}
                            </td>
                            <td
                            v-if="custom_bill_settings.show_detail_discount"
                                style="
                                    border: 1px solid black;
                                    padding: 2px;
                                    text-align: center;
                                "
                            >
                            {{ formatDetailDiscount(detail_invoice)}}
                            </td>
                            <td
                                style="
                                    border: 1px solid black;
                                    padding: 2px;
                                    text-align: center;
                                "
                            >
                            {{ detail_invoice.currency }}
                                {{ detail_invoice.total }}
                                
                            </td>
                        </tr>
                    </tbody>
                </table>

                <table
                    style="
                        border-collapse: collapse;
                        width: 100%;
                        font-size: 12px;
                        margin-top: 10px;
                    "
                >
                    <tbody>
                        <!-- Discount Row -->
                        <tr v-if="custom_bill_settings.show_discount">
                            <td colspan="2" class="total">
                                {{ $t("Discount") }}
                            </td>
                            <td
                                colspan="2"
                                style="text-align: right"
                                class="total"
                            >
                                {{ formatDiscount(invoice_pos.sale) }}
                            </td>
                        </tr>

                        <!-- Shipping Row -->
                        <tr v-if="custom_bill_settings.show_shipping">
                            <td colspan="2" class="total">
                                {{ $t("Shipping") }}
                            </td>
                            <td
                                colspan="2"
                                style="text-align: right"
                                class="total"
                            >
                                {{ invoice_pos.sale.currency }}
                                {{ invoice_pos.sale.shipping }}
                            </td>
                        </tr>

                        <!-- Grand Total -->
                        <tr>
                            <td colspan="2" class="total">
                                {{ $t("TotalAmount") }}
                            </td>
                            <td
                                colspan="2"
                                style="text-align: right"
                                class="total"
                            >
                                {{ invoice_pos.sale.currency }}
                                {{ invoice_pos.sale.GrandTotal }}
                            </td>
                        </tr>

                        <!-- Paid Amount (Only if Paid) -->
                        <tr>
                            <td colspan="2" class="total">{{ $t("Paid") }}:</td>
                            <td
                                colspan="2"
                                style="text-align: right"
                                class="total"
                            >
                            {{ invoice_pos.sale.payments }}
                            </td>
                        </tr>

                        <!-- Balance -->
                        <tr v-show="custom_bill_settings.show_current_remains && invoice_pos.sale.current_client_due != 0">
                            <td colspan="2" class="total">
                                باقی فعلی
                            </td>
                            <td
                                colspan="2"
                                style="text-align: right"
                                class="total"
                            >
                            {{ invoice_pos.sale.currency }}
                            {{ invoice_pos.sale.current_client_due }}
                            
                            </td>
                        </tr>

                        <tr v-show="custom_bill_settings.show_current_remains && invoice_pos.sale.current_provider_due != 0">
                            <td colspan="2" class="total"> طلب فعلی</td>
                            <td colspan="2"  style="text-align: right" class="total" >
                            {{ invoice_pos.sale.currency }}
                            {{ invoice_pos.sale.current_provider_due }}
                            
                            </td>
                        </tr>

                        <tr v-show="custom_bill_settings.show_previous_remains && invoice_pos.sale.previous_client_due">
                            <td colspan="2" class="total">باقی قبلی </td>
                            <td colspan="2" style="text-align: right" class="total">
                                {{ invoice_pos.sale.previous_client_due }}
                            </td> 
                        </tr>

                        <tr v-show="custom_bill_settings.show_total_remains && invoice_pos.sale.total_client_due != 0">
                            <td colspan="2" class="total">
                                جمله باقیات
                            </td>
                            <td
                                colspan="2"
                                style="text-align: right"
                                class="total"
                            >
                                {{ invoice_pos.sale.total_client_due }}
                            </td>
                        </tr>

                        <tr v-show="custom_bill_settings.show_total_remains && invoice_pos.sale.total_provider_due != 0">
                            <td colspan="2" class="total">
                                جمله طلبات
                            </td>
                            <td
                                colspan="2"
                                style="text-align: right"
                                class="total"
                            >
                                {{ invoice_pos.sale.total_provider_due }}
                            </td>
                        </tr>
                        
                    </tbody>
                </table>

                    <div id="legalcopy" class="ml-2">
                        <p v-if="invoice_pos.sale.notes">
                            Sale Note: {{ invoice_pos.sale.notes }}
                        </p>
                        <p class="legal" v-show="pos_settings.show_note">
                            <strong>{{ pos_settings.note_customer }}</strong>
                        </p>
                        <div id="bar" v-show="custom_bill_settings.show_barcode">
                            <barcode
                                class="barcode"
                                :format="barcodeFormat"
                                :value="invoice_pos.sale.Ref"
                                textmargin="0"
                                fontoptions="bold"
                                fontSize="15"
                                height="25"
                                width="1"
                            ></barcode>
                        </div>
                    </div>
                </div>
            </div>
            <button @click="print_pos()" class="btn btn-outline-primary">
                <i class="i-Billing"></i>
                {{ $t("print") }}
            </button>
        </b-modal>

        
        <b-modal
            v-if="bill_type == 1"
            hide-footer
            class="bill-modal"
            scrollable
            id="Show_invoice"
            :title="$t('Invoice_POS')"
            >
            <div id="invoice-POS" class="main-container">

                <template v-if="headerImageURL">
                    <div class="custom-header" v-if="headerImageURL">
                        <img :src="headerImageURL" class="header-image" />
                    </div>
                    <br />
                    
                </template>

                <template v-else>

                    <div class="header" style="margin-left: 30px; margin-block-end: 30px; margin-bottom: 30px;">
                        <img
                            :src="'/images/logos/' + sale_warehouse.logo"
                            width="60"
                            id="logo"
                        />
                        <div class="companies-bio" style="margin-right: 30px;">
                            <h1>
                                {{ sale_warehouse.name }}
                            </h1>
                            <h6>{{ sale_warehouse.footer }}</h6>
                        </div>
                    </div>
                    
                </template>

                <span class="clear_fixed"></span>

                <div class="main-container-content">
                    <main class="main">

                    <div style="
                        display: flex;
                        justify-content: space-between;
                        margin-left: 30px;
                        margin-right: 30px;
                        gap: 5px;">

                        <div
                            style="
                                display: flex;
                                flex-direction: column;
                                justify-content: start;
                                align-items: start;
                            "
                        >
                            <span
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    text-align: right;
                                    direction: rtl;
                                "
                                v-show="custom_bill_settings.show_created_by"
                            >
                                ایجاد بیل توسط:
                                <span style="font-weight: 700; text-align: right">
                                    {{ invoice_pos.sale.user }}
                                </span>
                            </span>
                            <span
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    text-align: right;
                                "
                            >
                                <span
                                    style="
                                        font-size: 14px;
                                        font-weight: 700;
                                        text-align: right;
                                    "
                                >
                                    {{ sale_warehouse.mobile }}
                                </span>
                                :شماره تماس
                            </span>

                            <span
                                v-if="!invoice_pos.sale.city"
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    text-align: right;
                                    direction:rtl;
                                "
                            >
                                <span
                                    style="
                                        font-size: 14px;
                                        font-weight: 700;
                                        text-align: right;
                                    "
                                >
                                ادرس:
                                    {{ sale_warehouse.city }}
                                </span>
                            </span>
                            <span
                                v-if="invoice_pos.sale.city"
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    text-align: right;
                                    direction:rtl;
                                "
                            >
                                <span
                                    style="
                                        font-size: 14px;
                                        font-weight: 700;
                                        text-align: right;
                                    "
                                >
                                ادرس:
                                    {{ invoice_pos.sale.city }}
                                </span>
                            </span>
                        </div>

                        <div
                            style="
                                display: flex;
                                justify-content: center;
                                align-items: center;
                            "
                        >
                            <div id="bar" v-show="custom_bill_settings.show_barcode">
                                <barcode
                                    class="barcode"
                                    :format="barcodeFormat"
                                    :value="invoice_pos.sale.Ref"
                                    textmargin="0"
                                    fontoptions="bold"
                                    fontSize="15"
                                    height="25"
                                    width="1"
                                ></barcode>
                            </div>
                        </div>

                        <div
                            style="
                                display: flex;
                                flex-direction: column;
                                text-align: right;
                            "
                        >
                            <span v-if="custom_bill_settings.show_miladi_date" style="font-size: 14px; font-weight: 400">
                                <span style="font-size: 14px; font-weight: 700"> {{ miladi_date }}</span> :تاریخ
                            </span>

                            <span v-if="custom_bill_settings.show_hijri_date" style="font-size: 14px; font-weight: 400">
                                <span style="font-size: 14px; font-weight: 700">{{ hijri_date }}</span> :تاریخ
                            </span>
                            
                            <span style="font-size: 14px; font-weight: 400;direction: rtl;">
                                اسم مشتری:
                                <span style="font-size: 14px; font-weight: 700">
                                    {{ invoice_pos.sale.client_name }}
                                </span>
                            </span>
                            <span v-if="custom_bill_settings.show_customer_phone" style="font-size: 14px; font-weight: 400;direction: rtl;">
                                شماره تماس مشتری:
                                <span style="font-size: 14px; font-weight: 700">
                                    {{ invoice_pos.sale.client_phone }}
                                </span>
                            </span>
                        </div>
                    </div>

                        
                        <table class="genral-bill-table" style="margin-left: 30px; margin-right: 30px; margin-top: 5px;">
                            <tr>
                                <th style="width: 18%;" >قیمت مجموع</th>
                                <th                             
                                v-if="custom_bill_settings.show_detail_discount"
                                style="width: 8%;"
                                >تخفیف</th>
                                <th style="width: 15%;">قیمت</th>
                                <th style="width: 12%;">واحد</th>
                                <th style="width: 8%;">تعداد</th>
                                

                                <th
                                    v-for="(value, key) in unique_product_identifiers"
                                    style="width: 35%;"
                                    >
                                    {{ value.value }}
                                    </th>
                                <th style="width: 35%;">نام محصول</th>
                                <th style="width: 8%;">شماره</th>
                            </tr>

                        
                            <tr  v-for="(  detail_invoice, index  ) in invoice_pos.details"
                                :key="index"
                                style="width: 18%;"
                            >
                                <td style="text-align: right">
                                    {{ detail_invoice.total }}
                                    {{ detail_invoice.currency }}
                                </td>
                                <td   v-if="custom_bill_settings.show_detail_discount"
                            
                                style="text-align: right; width: 8%;">
                                    {{ formatDetailDiscount(detail_invoice)}}
                    
                                </td>
                                <td style="text-align: right; width: 15%;">
                                    {{detail_invoice.price}}
                                    {{ detail_invoice.currency }}
                                </td>
                                <td>{{ detail_invoice.unit_sale }}</td>
                                <td style="text-align: right; width: 8%;">
                                    {{ detail_invoice.quantity }}
                                </td>

                            

                                <td v-for="(header, key) in unique_product_identifiers"
                                    :key="key"
                                    
                                    style="text-align: right; width: 35%;"
                                    >
                                    <div v-for="(item, index) in detail_invoice.identifiers" :key="index">
                                        {{ item[header.key] || "" }}
                                    </div>
                                    </td>


                                <td style="text-align: right">
                                    {{ detail_invoice.name }}
                                    <p style="margin:0 !important;padding: 2px !important; width: 35% !important;" 

                                    v-for="item in detail_invoice.others">{{ item.label }}:{{ item.value }}</p>


                                    <br
                                        v-show="
                                            detail_invoice.is_expire_date &&
                                            detail_invoice.expiry_date !== null
                                        "
                                    />
                                    <span
                                        style="text-align: left"
                                        v-show="
                                            detail_invoice.is_expire_date &&
                                            detail_invoice.expiry_date !== null
                                        "
                                        >{{ $t("Exp Date") }} :
                                        {{ detail_invoice.expiry_date }}</span
                                    >
                                    <br
                                        v-show="
                                            detail_invoice.is_batch_no_set &&
                                            detail_invoice.batch_no !== null
                                        "
                                    />
                                    <span
                                        style="text-align: left"
                                        v-show="
                                            detail_invoice.is_batch_no_set &&
                                            detail_invoice.batch_no !== null
                                        "
                                        >{{ $t("BatchNo") }} :
                                        {{ detail_invoice.batch_no }}</span
                                    >
                                </td>
                                <td style="text-align: right">
                                    {{ index + 1 }}
                                </td>
                            </tr>
                        </table>
                    </main>


                    <table class="invoice-total-table" style=" 
                    width: 40%;
                    margin-left: 30px;
                    margin-right: 30px;
                    margin-top: 4px;"
                    >
                        
                        <tr v-show="custom_bill_settings.show_net_total">
                            <td style="padding: 5px" >
                                {{
                                    parseFloat(invoice_pos.sale.GrandTotal) - parseFloat(invoice_pos.sale.shipping)
                                    +
                                    parseFloat(invoice_pos.sale.discount),

                                }}
                                {{ invoice_pos.sale.currency }}
                            </td>
                            <td style="text-align: right; padding: 5px">
                                مجموع خالص اجناس
                            </td>
                        </tr>
                        <tr v-show="custom_bill_settings.show_shipping">
                            <td style="padding: 5px">
                                {{
                    invoice_pos.sale.shipping,

                                }}
                                {{ invoice_pos.sale.currency }}
                            </td>
                            <td style="text-align: right; padding: 5px">
                                کرایه راه
                            </td>
                        </tr>
                        <tr v-show="custom_bill_settings.show_discount">
                            <td style="padding: 5px">
                                {{ formatDiscount(invoice_pos.sale) }}
                            </td>
                            <td style="text-align: right; padding: 5px">
                                تخفیف
                            </td>
                        </tr>

                        <tr>
                            <td style="padding: 5px">
                                {{invoice_pos.sale.GrandTotal}}
                                {{ invoice_pos.sale.currency }}
                            </td>
                            <td style="text-align: right; padding: 5px">
                                جمله
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 5px">
                                {{ invoice_pos.sale.payments }}
                                
                            </td>
                            <td style="text-align: right; padding: 5px">
                                رسید
                            </td>
                        </tr>

                        <tr v-show="custom_bill_settings.show_current_remains && invoice_pos.sale.current_client_due != 0">
                            <td style="padding: 5px">
                                {{ parseFloat(invoice_pos.sale.current_client_due) }}
                                {{ invoice_pos.sale.currency }}
                                
                            </td>
                            <td style="text-align: right; padding: 5px">
                                باقی فعلی

                            </td>
                        </tr>

                        <tr v-show="custom_bill_settings.show_current_remains && invoice_pos.sale.current_provider_due != 0">
                            <td style="padding: 5px">
                                {{ parseFloat(invoice_pos.sale.current_provider_due) }}
                                 {{ invoice_pos.sale.currency }}
                                
                            </td>
                            <td style="text-align: right; padding: 5px"> طلب فعلی </td>
                        </tr>

                        <tr v-show="custom_bill_settings.show_previous_remains && invoice_pos.sale.previous_client_due">
                            <td style="padding: 5px"> {{ invoice_pos.sale.previous_client_due }} </td>
                            <td style="text-align: right; padding: 5px"> باقی قبلی</td>
                        </tr>

                        <tr v-show="custom_bill_settings.show_current_remains && invoice_pos.sale.total_client_due != 0">
                            <td style="padding: 5px"> {{ invoice_pos.sale.total_client_due }} </td>
                            <td style="text-align: right; padding: 5px"> جمله باقیات </td>
                        </tr>

                        <tr v-show="custom_bill_settings.show_total_remains && invoice_pos.sale.total_provider_due">
                            <td style="padding: 5px"> {{ invoice_pos.sale.total_provider_due }}</td>
                            <td style="text-align: right; padding: 5px">جمله طلبات</td>
                        </tr>

                        
                    </table>
                </div>

                <span class="clear_fixed" id="bottom-item"></span>
                <span v-if="invoice_pos.sale.notes">
                    نوت فروش: {{ invoice_pos.sale.notes }}
                </span>
                

                <template v-if="footerImageURL" style="position: absolute; bottom: 0; width: 100%; text-align: center;">
                    <div class="custom-header" style="position: absolute; bottom: 0; width: 100%; text-align: center;">
                        <img :src="footerImageURL" class="header-image" />
                    </div>
                </template>
            </div>
            <button class="btn btn-outline-primary">
                <i class="i-Billing"></i>
                {{ $t("print") }}
            </button>
        </b-modal>
        

        <!-- English  bill start here -->
        <b-modal
            v-if="bill_type == 2"
            hide-footer
            class="bill-modal"
            scrollable
            id="Show_invoice"
            :title="$t('Invoice_POS')"
        >
            <div id="invoice-POS" style="font-family: Calibri">
                <template v-if="headerImageURL">
                    <div class="custom-header" v-if="headerImageURL">
                        <img :src="headerImageURL" class="header-image" />
                    </div>
                    <br />
                </template>
                <div style="padding: 0 20px">
                    <div
                        v-if="!headerImageURL"
                        style="
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                        "
                    >
                        <div>
                            <h1
                                style="
                                    font-size: 50px;
                                    font-weight: 800;
                                    line-height: 40.19px;
                                "
                            >
                                {{ sale_warehouse.name }}
                            </h1>
                            <p
                                style="
                                    font-size: 28px;
                                    font-weight: 800;
                                    line-height: 20.06px;
                                "
                            >
                                {{ sale_warehouse.footer }}
                            </p>
                        </div>
                        <img
                            class="logo"
                            width="140px"
                            :src="'/images/logos/' + sale_warehouse.logo"
                            alt=""
                        />
                    </div>
                    <hr
                        style="
                            height: 2px;
                            background: #353535;
                            margin-top: 0px;
                        "
                    />

                    <div
                        style="
                            display: flex;
                            justify-content: space-between;
                            gap: 5px;
                        "
                    >
                        <span
                            style="
                                display: flex;
                                flex-direction: column;
                                margin-bottom: 0px;
                            "
                        >
                            <span
                                style="font-size: 14px; font-weight: 400"
                                v-show="custom_bill_settings.show_created_by"
                            >
                                Created By:
                                <span style="font-weight: 700">
                                    {{ invoice_pos.sale.user }}
                                </span>
                            </span>
                            <span v-show="custom_bill_settings.show_phone">
                                Phone:  <span  style="font-size: 14px; font-weight: bold" >
                                    {{ sale_warehouse.mobile }}
                                </span>
                            </span>

                            <span
                                v-show="
                                    custom_bill_settings.show_address &&
                                    !invoice_pos.sale.city
                                "
                            >
                                Address:
                                <span
                                    style="
                                        font-size: 14px;
                                        font-weight: bold;
                                        width: 200px;
                                        word-wrap: break-word;
                                        overflow-wrap: break-word;
                                        display: inline-block;
                                    "
                                >
                                    {{ sale_warehouse.city }}
                                </span>
                            </span>
                            <span
                                v-show="
                                    custom_bill_settings.show_address &&
                                    invoice_pos.sale.city
                                "
                            >
                                Address:
                                <span
                                    style="
                                        font-size: 14px;
                                        font-weight: bold;
                                        width: 200px;
                                        word-wrap: break-word;
                                        overflow-wrap: break-word;
                                        display: inline-block;
                                    "
                                >
                                    {{ invoice_pos.sale.city }}
                                </span>
                            </span>
                        </span>
                        <span
                            style="
                                display: flex;
                                justify-content: center;
                                align-items: center;
                                margin-top: 0px;
                                margin-bottom: 0px;
                            "
                        >
                            <div id="bar" v-show="custom_bill_settings.show_barcode">
                                <barcode
                                    class="barcode"
                                    :format="barcodeFormat"
                                    :value="invoice_pos.sale.Ref"
                                    textmargin="0"
                                    fontoptions="bold"
                                    fontSize="15"
                                    height="25"
                                    width="1"
                                ></barcode>
                            </div>
                        </span>
                        <span
                            style="
                                display: flex;
                                flex-direction: column;
                                margin-top: 0px;
                                margin-bottom: 0px;
                                text-align: right;
                            "
                        >
                            <span v-show="custom_bill_settings.show_miladi_date" style="font-size: 14px; font-weight: 400">
                                Date: <span style="font-weight: 700">{{ miladi_date }}</span>
                            </span>
                            <span v-show="custom_bill_settings.show_hijri_date" style="font-size: 14px; font-weight: 400">
                                Date: <span style="font-weight: 700">{{hijri_date}}</span>
                            </span>
                            <span
                                v-show="custom_bill_settings.show_customer"
                                style="font-size: 14px; font-weight: 400"
                            >
                                Customer:
                                <span style="font-weight: 700">
                                    {{ invoice_pos.sale.client_name }}
                                </span>
                            </span>
                            <span v-show="custom_bill_settings.show_customer" style="font-size: 14px; font-weight: 400">
                                Phone: <span v-show="custom_bill_settings.show_customer_phone" style="font-weight: 700">
                                    {{ invoice_pos.sale.client_phone }}
                                </span>
                            </span>

                            
                        </span>
                    </div>

                    <table
                        style="
                            width: 100%;
                            text-align: center;
                            margin-bottom: 12px;
                            border: 1px solid black;
                            border-collapse: collapse;
                            border-radius: 10px;
                            padding: 6px;
                        "
                    >
                        <tr>
                            <th
                                style="
                                    font-size: 12px;
                                    font-weight: 700;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                No.
                            </th>
                            <th
                                style="
                                    font-size: 12px;
                                    font-weight: 700;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                Product Description
                            </th>

                            <th
                                v-for="(
                                    value, key
                                ) in unique_product_identifiers"
                                style="
                                    font-size: 12px;
                                    font-weight: 700;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                {{ value.value }}
                            </th>

                            <th
                                v-show="custom_bill_settings.show_generic_name"
                                style="
                                    font-size: 12px;
                                    font-weight: 700;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                Generic Name
                            </th>
                            <th
                                v-show="custom_bill_settings.show_expiry_date"
                                style="
                                    font-size: 12px;
                                    font-weight: 700;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                Exp Date
                            </th>
                            <th
                                v-show="
                                    custom_bill_settings.show_manufacture_date
                                "
                                style="
                                    font-size: 12px;
                                    font-weight: 700;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                Manufacture Date
                            </th>
                            <th
                                v-show="custom_bill_settings.show_batch_no"
                                style="
                                    font-size: 12px;
                                    font-weight: 700;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                Batch No
                            </th>
                            <th
                                v-show="custom_bill_settings.show_brand"
                                style="
                                    font-size: 12px;
                                    font-weight: 700;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                Brand
                            </th>
                            <th
                                v-show="custom_bill_settings.show_category"
                                style="
                                    font-size: 12px;
                                    font-weight: 700;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                Category
                            </th>

                            <th
                                v-show="custom_bill_settings.show_qty"
                                style="
                                    font-size: 12px;
                                    font-weight: 700;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                QTY
                            </th>
                            <th
                                v-show="custom_bill_settings.show_unit"
                                style="
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                Unit
                            </th>
                            <th
                                v-show="custom_bill_settings.show_price"
                                style="
                                    font-size: 12px;
                                    font-weight: 700;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                Price
                            </th>
                            <th
                                v-show="custom_bill_settings.show_detail_discount"
                                style="
                                    font-size: 12px;
                                    font-weight: 700;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                Discount
                            </th>
                            <th
                                v-show="custom_bill_settings.show_sub_total"
                                style="
                                    font-size: 12px;
                                    font-weight: 700;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                Sub Total
                            </th>
                        </tr>
                        <tr
                            v-for="(
                                detail_invoice, index
                            ) in invoice_pos.details"
                            :key="index"
                        >
                            <td
                                style="
                                    font-size: 12px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                {{ index + 1 }}
                            </td>
                            <td
                                style="
                                    font-size: 12px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                {{ detail_invoice.name }}
                                <p
                                    style="
                                        margin: 0 !important;
                                        padding: 2px !important;
                                    "
                                    v-for="item in detail_invoice.others"
                                >
                                    {{ item.label }}:{{ item.value }}
                                </p>
                            </td>

                            <td
                                v-for="(
                                    header, key
                                ) in unique_product_identifiers"
                                :key="key"
                                style="
                                    font-size: 12px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                <div
                                    v-for="(
                                        item, index
                                    ) in detail_invoice.identifiers"
                                    :key="index"
                                >
                                    {{ item[header.key] || "" }}
                                </div>
                            </td>
                            <td
                                v-show="custom_bill_settings.show_generic_name"
                                style="
                                    font-size: 12px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                {{ detail_invoice.generic_name }}
                            </td>
                            <td
                                v-show="custom_bill_settings.show_expiry_date"
                                style="
                                    font-size: 12px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                {{ detail_invoice.expiry_date }}
                            </td>
                            <td
                                v-show="
                                    custom_bill_settings.show_manufacture_date
                                "
                                style="
                                    font-size: 12px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                {{ detail_invoice.manufacture_date }}
                            </td>
                            <td
                                v-show="custom_bill_settings.show_batch_no"
                                style="
                                    font-size: 12px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                {{ detail_invoice.batch_no }}
                            </td>
                            <td
                                v-show="custom_bill_settings.show_brand"
                                style="
                                    font-size: 12px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                {{ detail_invoice.brand_name }}
                            </td>
                            <td
                                v-show="custom_bill_settings.show_category"
                                style="
                                    font-size: 12px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                {{ detail_invoice.category_name }}
                            </td>

                            <td
                                v-show="custom_bill_settings.show_qty"
                                style="
                                    font-size: 12px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                {{ detail_invoice.quantity }}
                            </td>
                            <td
                                v-show="custom_bill_settings.show_unit"
                                style="
                                    font-size: 12px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                {{ detail_invoice.unit_sale }}
                            </td>
                            <td
                                v-show="custom_bill_settings.show_price"
                                style="
                                    font-size: 12px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                {{ detail_invoice.price }}
                                {{
                                    currencies[detail_invoice.currentIndex].code
                                }}
                            </td>
                            <td
                                v-show="custom_bill_settings.show_detail_discount"
                                style="
                                    font-size: 12px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                            {{ formatDetailDiscount(detail_invoice) }}

                            </td>
                            <td
                                v-show="custom_bill_settings.show_sub_total"
                                style="
                                    font-size: 12px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                {{ detail_invoice.total }}
                                {{
                                    currencies[detail_invoice.currentIndex].code
                                }}
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td style="font-size: 12px; line-height: 15px">
                                Total : {{ invoice_pos.sale.currency }}
                                {{
                                    parseFloat(invoice_pos.sale.GrandTotal) -
                                    parseFloat(invoice_pos.sale.shipping) + parseFloat(invoice_pos.sale.discount)
                                }}
                            </td>
                        </tr>
                    </table>

                  

                    <div
                        style="
                            display: flex;
                            flex-direction: row-reverse;
                            justify-content: space-between;
                        "
                    >
                        <table
                            style="
                                margin-top: 20px;
                                font-size: 12px;
                                border-collapse: collapse;
                                width: 30%;
                            "
                        >
                            <tr v-show="custom_bill_settings.show_net_total">
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: 700;
                                        padding: 6px;
                                    "
                                >
                                    Net Total
                                </td>
                                <td style="border: 1px solid black; padding: 6px">
                                    {{ invoice_pos.sale.currency }}
                                    {{
                                        parseFloat(invoice_pos.sale.GrandTotal) -
                                        parseFloat(invoice_pos.sale.shipping) + 
                                        parseFloat(invoice_pos.sale.discount)
                                    }}
                                
                                </td>
                            </tr>
                            <tr v-show="custom_bill_settings.show_shiping">
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: 700;
                                        padding: 6px;
                                    "
                                >
                                    Shipping
                                </td>
                                <td style="border: 1px solid black; padding: 6px">
                                    {{ invoice_pos.sale.currency }}
                                    {{ invoice_pos.sale.shipping }}
                                
                                </td>
                            </tr>
                            <tr v-show="custom_bill_settings.show_discount">
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: 700;
                                        padding: 6px;
                                    "
                                >
                                    Discount
                                </td>
                                <td style="border: 1px solid black; padding: 6px">
                                    {{ formatDiscount(invoice_pos.sale) }}
                                </td>
                            </tr>
                            <tr v-show="custom_bill_settings.show_bill_total">
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: 700;
                                        padding: 6px;
                                    "
                                >
                                    Grand Total
                                </td>
                                <td style="border: 1px solid black; padding: 6px">
                                    {{ invoice_pos.sale.currency }}
                                    {{ invoice_pos.sale.GrandTotal }}
                                    
                                </td>
                            </tr>
                            <tr v-show="custom_bill_settings.show_bill_paid">
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: 700;
                                        padding: 6px;
                                    "
                                >
                                    Total Paid
                                </td>
                                <td style="border: 1px solid black; padding: 6px">
                                    {{ invoice_pos.sale.payments }}
                                </td>
                            </tr>

                            <tr v-show="custom_bill_settings.show_current_remains && invoice_pos.sale.current_client_due != 0">
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: 700;
                                        padding: 6px;
                                    "
                                >
                                    Customer Due
                                </td>
                                <td style="border: 1px solid black; padding: 6px">
                                    {{ invoice_pos.sale.currency }}
                                    {{ parseFloat(invoice_pos.sale.current_client_due) }}
                                    
                                </td>
                            </tr>

                            <tr v-show="custom_bill_settings.show_current_remains && invoice_pos.sale.current_provider_due != 0">
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: 700;
                                        padding: 6px;
                                    "
                                >
                                    Provider Due
                                </td>
                                <td style="border: 1px solid black; padding: 6px">
                                    {{ invoice_pos.sale.currency }}
                                    {{ parseFloat(invoice_pos.sale.current_provider_due) }}
                                    
                                </td>
                            </tr>

                            <tr v-show="custom_bill_settings.show_previous_remains && invoice_pos.sale.previous_client_due">
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: 700;
                                        padding: 6px;
                                    "
                                >
                                    Customer Previous Due
                                </td>
                                <td style="border: 1px solid black; padding: 6px">
                                    {{ invoice_pos.sale.previous_client_due }}
                                </td>
                            </tr>

                            <tr v-show="custom_bill_settings.show_total_remains && invoice_pos.sale.total_client_due">
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: 700;
                                        padding: 6px;
                                    "
                                >
                                    Total Customer Due
                                </td>
                                <td style="border: 1px solid black; padding: 6px">
                                    {{ invoice_pos.sale.total_client_due }}
                                </td>
                            </tr>

                            <tr v-show="custom_bill_settings.show_total_remains && invoice_pos.sale.total_provider_due">
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: 700;
                                        padding: 6px;
                                    "
                                >
                                    Total Provider Due
                                </td>
                                <td style="border: 1px solid black; padding: 6px">
                                    {{ invoice_pos.sale.total_provider_due }}
                                </td>
                            </tr>
                        </table>

                        <div style="width: 80%;">
                            <p v-if="invoice_pos.sale.notes">
                                Sale Note: {{ invoice_pos.sale.notes }}
                            </p>
                            <p v-if="custom_bill_settings.note_customer">
                                Note: {{ custom_bill_settings.note_customer }}
                            </p>
                        </div>

                        
                    </div>
                </div>
                <footer class="footer footer-container">
                    <template v-if="footerImageURL">
                        <div class="custom-header">
                            <img :src="footerImageURL" class="header-image" />
                        </div>
                    </template>
                </footer>
            </div>

            <button @click="print_pos()" class="btn btn-outline-primary">
                <i class="i-Billing"></i>
                {{ $t("print") }}
            </button>
        </b-modal>


        <!--persian  bill start here -->
        <b-modal
            v-if="bill_type == 3"
            hide-footer
            class="bill-modal"
            scrollable
            id="Show_invoice"
            :title="$t('Invoice_POS')">

            <div id="invoice-POS" style="font-family: Calibri">
                <template v-if="headerImageURL">
                    <div class="custom-header" v-if="headerImageURL">
                        <img :src="headerImageURL" class="header-image" />
                    </div>
                    <br />
                </template>

            <div v-if="!headerImageURL"
                    style="
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        margin-left: 30px;
                        margin-right: 30px;">

                    <img
                        class="logo"
                        width="140px"
                        :src="'/images/logos/' + sale_warehouse.logo"
                        alt=""
                    />
                    <div>
                        <h1
                            style="
                                font-size: 50px;
                                font-weight: 800;
                                line-height: 40.19px;
                                text-align: right;
                            "
                        >
                            {{ sale_warehouse.name }}
                        </h1>
                        <p
                            style="
                                font-size: 28px;
                                font-weight: 800;
                                line-height: 20.06px;
                                text-align: left;
                            "
                        >
                            {{ sale_warehouse.footer }}
                        </p>
                    </div>
                </div>
                <hr
                    style="
                        height: 2px;
                        background: #353535;
                        margin-top: 0px;"
                />

            <div style=" margin-left: 30px; margin-right:30px;">
                    
                    <div
                        style="
                            display: flex;
                            justify-content: space-between;
                            gap: 5px;
                        "
                    >
                        <div
                            style="
                                display: flex;
                                flex-direction: column;
                                justify-content: start;
                                align-items: start;
                            "
                        >
                        
                            <span
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    text-align: right;
                                    direction: rtl;
                                "
                                v-show="custom_bill_settings.show_created_by"
                            >
                                ایجاد بیل توسط:
                                <span
                                    style="font-weight: 700; text-align: right"
                                >
                                    {{ invoice_pos.sale.user }}
                                </span>
                            </span>
                            <span
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    text-align: right;
                                "
                            >
                                <span
                                    style="
                                        font-size: 14px;
                                        font-weight: 700;
                                        text-align: right;
                                    "
                                >
                                    {{ sale_warehouse.mobile }}
                                </span>
                                :شماره تماس
                            </span>

                            <span
                                v-if="!invoice_pos.sale.city"
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    text-align: right;
                                    direction: rtl;
                                "
                            >
                                <span
                                    style="
                                        font-size: 14px;
                                        font-weight: 700;
                                        text-align: right;
                                    "
                                >
                                    ادرس:
                                    {{ sale_warehouse.city }}
                                </span>
                            </span>
                            <span
                                v-if="invoice_pos.sale.city"
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    text-align: right;
                                    direction: rtl;
                                "
                            >
                                <span
                                    style="
                                        font-size: 14px;
                                        font-weight: 700;
                                        text-align: right;
                                    "
                                >
                                    ادرس:
                                    {{ invoice_pos.sale.city }}
                                </span>
                            </span>
                        </div>

                        <div style="
                                display: flex;
                                justify-content: center;
                                align-items: center;
                            ">

                            <div id="bar" v-show="custom_bill_settings.show_barcode">
                                <barcode
                                    class="barcode"
                                    :format="barcodeFormat"
                                    :value="invoice_pos.sale.Ref"
                                    textmargin="0"
                                    fontoptions="bold"
                                    fontSize="15"
                                    height="25"
                                    width="1"
                                ></barcode>
                            </div>
                        </div>

                        <div
                            style="
                                display: flex;
                                flex-direction: column;
                                text-align: right;
                            "
                        >
                            <span style="font-size: 14px; font-weight: 400">
                                <span style="font-size: 14px; font-weight: 700">
                                    {{ hijri_date }}
                                </span>
                                :تاریخ
                            </span>
                            
                            <span
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    direction: rtl;
                                "
                            >
                                اسم مشتری:
                                <span style="font-size: 14px; font-weight: 700">
                                    {{ invoice_pos.sale.client_name }}
                                </span>
                            </span>
                            <span
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    direction: rtl;
                                "
                            >
                                 شماره تماس مشتری:
                                <span v-show="custom_bill_settings.show_customer_phone" style="font-size: 14px; font-weight: 700">
                                    {{ invoice_pos.sale.client_phone }}
                                </span>
                            </span>
                        </div>
                    </div>

                    <table
                        dir="rtl"
                        style="
                            width: 100%;
                            text-align: center;
                            border: 1px solid black;
                            border-collapse: collapse;
                            border-radius: 10px;
                            margin-bottom: 12px;
                            margin-left: 0px;
                            margin-right:0px;
                            padding: 6px; 

                        "
                    >
                        <tr
                            style="
                                width: 100%;
                                text-align: center;
                                margin-bottom: 12px;
                                padding: 6px;
                            "
                        >
                            <th
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                شماره
                            </th>
                            <th
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                نام محصول
                            </th>

                            <th
                                v-for="(
                                    value, key
                                ) in unique_product_identifiers"
                                style="
                                    font-size: 12px;
                                    font-weight: 700;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                {{ value.value }}
                            </th>

                            <th
                                v-show="custom_bill_settings.show_generic_name"
                                style="
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                "
                            >
                                نام اقتصادی
                            </th>
                            <th
                                v-show="custom_bill_settings.show_expiry_date"
                                style="
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                "
                            >
                                تاریخ انقضاء
                            </th>
                            <th
                                v-show="
                                    custom_bill_settings.show_manufacture_date
                                "
                                style="
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                "
                            >
                                تاریخ تولید
                            </th>
                            <th
                                v-show="custom_bill_settings.show_batch_no"
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                نمبر بچ
                            </th>
                            <th
                                v-show="custom_bill_settings.show_brand"
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                برند
                            </th>
                            <th
                                v-show="custom_bill_settings.show_category"
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                کتگوری
                            </th>

                            <th
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                تعداد
                            </th>
                            <th
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                واحد
                            </th>
                            <th
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                قیمت
                            </th>
                            <th
                            v-if="custom_bill_settings.show_detail_discount"
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                تخفیف
                            </th>
                            <th
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                مجموعه
                            </th>
                        </tr>

                        <tr
                            v-for="(
                                detail_invoice, index
                            ) in invoice_pos.details"
                            :key="index"
                        >
                            <td
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-family: Arial;
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                "
                            >
                                {{ index + 1 }}
                            </td>
                            <td
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-family: Arial;
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                "
                            >
                                {{ detail_invoice.name }}
                                <p
                                    style="
                                        margin: 0 !important;
                                        padding: 2px !important;
                                    "
                                    v-for="item in detail_invoice.others"
                                >
                                    {{ item.label }}:{{ item.value }}
                                </p>
                            </td>

                            <td
                                v-for="(
                                    header, key
                                ) in unique_product_identifiers"
                                :key="key"
                                style="
                                    font-size: 12px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 3px;
                                "
                            >
                                <div
                                    v-for="(
                                        item, index
                                    ) in detail_invoice.identifiers"
                                    :key="index"
                                >
                                    {{ item[header.key] || "" }}
                                </div>
                            </td>

                            <td
                                v-show="custom_bill_settings.show_generic_name"
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                "
                            >
                                {{ detail_invoice.generic_name }}
                            </td>
                            <td
                                v-show="custom_bill_settings.show_expiry_date"
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                "
                            >
                                {{ detail_invoice.expiry_date }}
                            </td>
                            <td
                                v-show="
                                    custom_bill_settings.show_manufacture_date
                                "
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                "
                            >
                                {{ detail_invoice.manufacture_date }}
                            </td>
                            <td
                                v-show="custom_bill_settings.show_batch_no"
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-family: Arial;
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                "
                            >
                                {{ detail_invoice.batch_no }}
                            </td>
                            <td
                                v-show="custom_bill_settings.show_brand"
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                "
                            >
                                {{ detail_invoice.brand_name }}
                            </td>

                            <td
                                v-show="custom_bill_settings.show_category"
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                "
                            >
                                {{ detail_invoice.category_name }}
                            </td>

                            <td
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-family: Arial;
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                "
                            >
                                {{ detail_invoice.quantity }}
                            </td>
                            <td
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-family: Arial;
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                "
                            >
                                {{ detail_invoice.unit_sale }}
                            </td>
                            <td
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-family: Arial;
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                "
                            >
                            {{currencies[detail_invoice.currentIndex].code}} {{ detail_invoice.price }}
                                
                            </td>
                            <td
                            v-if="custom_bill_settings.show_detail_discount"
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-family: Arial;
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                "
                            >
                                {{ formatDetailDiscount(detail_invoice)}}
                            </td>
                            <td
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-family: Arial;
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                "
                            >
                               
                                {{currencies[detail_invoice.currentIndex].code}}  {{ detail_invoice.total }}
                            </td>
                        </tr>

                        <tr style="border: none">
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>
                                <span
                                    style="
                                        font-size: 14px;
                                        padding: 6px;
                                        line-height: 15px;
                                    "
                                >
                                    مجموعه: {{
                                        parseFloat(invoice_pos.sale.GrandTotal) -
                                        parseFloat(invoice_pos.sale.shipping) + parseFloat(invoice_pos.sale.discount)
                                    }}
                                    {{ invoice_pos.sale.currency }}
                                </span>
                            </td>
                        </tr>
                    </table>
                    
                    <div
                        style="
                            display: flex;
                            justify-content: space-between;
                            flex-direction: row-reverse;
                        
                        "
                    >
                        <div>
                            <p dir="rtl" v-if="invoice_pos.sale.notes">
                                <span style="margin-right: 10px"
                                    >نوت فروش:
                                    {{ invoice_pos.sale.notes }}</span
                                >
                            </p>
                            <p
                                dir="rtl"
                                v-if="custom_bill_settings.note_customer"
                            >
                                <span style="margin-right: 10px"
                                    >نوت:
                                    {{
                                        custom_bill_settings.note_customer
                                    }}</span
                                >
                            </p>
                        </div>
                        <div>
                            <table
                                style="
                                    width: auto; /* Adjusts width based on content */
                                    margin-top: 20px;
                                    border-collapse: collapse;
                                    table-layout: auto; /* Allows table to resize automatically */
                                    margin: 0px;
                                    
                                "
                            >
                                <tr
                                    v-show="custom_bill_settings.show_net_total"
                                >
                                    <td
                                        style="
                                            border: 1px solid black;
                                            text-align: center;
                                            padding: 5px; /* Reduced padding for autofitting */
                                            white-space: nowrap; /* Prevent wrapping, if necessary */
                                        "
                                    >
                                    {{
                                        parseFloat(invoice_pos.sale.GrandTotal) -
                                        parseFloat(invoice_pos.sale.shipping) + parseFloat(invoice_pos.sale.discount)
                                    }}
                                        {{ invoice_pos.sale.currency }}
                                    </td>
                                    <td
                                        style="
                                            border: 1px solid black;
                                            font-weight: bold;
                                            text-align: right;
                                            padding: 5px; /* Reduced padding for autofitting */
                                            white-space: nowrap; /* Prevent wrapping, if necessary */
                                        "
                                    >
                                        مجموع خالص اجناس
                                    </td>
                                </tr>

                                <tr v-show="custom_bill_settings.show_shiping">
                                    <td
                                        style="
                                            border: 1px solid black;
                                            text-align: center;
                                            padding: 5px; /* Reduced padding for autofitting */
                                            white-space: nowrap; /* Prevent wrapping, if necessary */
                                        "
                                    >
                                        {{ invoice_pos.sale.shipping }}
                                        {{ invoice_pos.sale.currency }}
                                    </td>
                                    <td
                                        style="
                                            border: 1px solid black;
                                            font-weight: bold;
                                            text-align: right;
                                            padding: 5px; /* Reduced padding for autofitting */
                                            white-space: nowrap; /* Prevent wrapping, if necessary */
                                        "
                                    >
                                        کرایه راه
                                    </td>
                                </tr>

                                <tr v-show="custom_bill_settings.show_discount">
                                    <td
                                        style="
                                            border: 1px solid black;
                                            text-align: center;
                                            padding: 5px; /* Reduced padding for autofitting */
                                            white-space: nowrap; /* Prevent wrapping, if necessary */
                                        "
                                    >
                                    {{ formatDiscount(invoice_pos.sale) }}
                                    </td>
                                    <td
                                        style="
                                            border: 1px solid black;
                                            font-weight: bold;
                                            text-align: right;
                                            padding: 5px; /* Reduced padding for autofitting */
                                            white-space: nowrap; /* Prevent wrapping, if necessary */
                                        "
                                    >
                                        تخفیف
                                    </td>
                                </tr>

                                <tr
                                    v-show="
                                        custom_bill_settings.show_bill_total
                                    "
                                >
                                    <td
                                        style="
                                            border: 1px solid black;
                                            text-align: center;
                                            padding: 5px; /* Reduced padding for autofitting */
                                            white-space: nowrap; /* Prevent wrapping, if necessary */
                                        "
                                    >
                                        {{ invoice_pos.sale.GrandTotal }}
                                        {{ invoice_pos.sale.currency }}
                                    </td>
                                    <td
                                        style="
                                            border: 1px solid black;
                                            font-weight: bold;
                                            text-align: right;
                                            padding: 5px; /* Reduced padding for autofitting */
                                            white-space: nowrap; /* Prevent wrapping, if necessary */
                                        "
                                    >
                                        جمله
                                    </td>
                                </tr>

                                <tr
                                    v-show="custom_bill_settings.show_bill_paid"
                                >
                                    <td
                                        style="
                                            border: 1px solid black;
                                            text-align: center;
                                            padding: 5px; /* Reduced padding for autofitting */
                                            white-space: nowrap; /* Prevent wrapping, if necessary */
                                        "
                                    >
                                    {{ invoice_pos.sale.payments }}
                                    </td>
                                    <td
                                        style="
                                            border: 1px solid black;
                                            font-weight: bold;
                                            text-align: right;
                                            padding: 5px; /* Reduced padding for autofitting */
                                            white-space: nowrap; /* Prevent wrapping, if necessary */
                                        "
                                    >
                                        رسید
                                    </td>
                                </tr>

                                <tr v-show="custom_bill_settings.show_current_remains && invoice_pos.sale.current_client_due != 0">
                                <td
                                    style="
                                        border: 1px solid black;
                                        text-align: center;
                                        padding: 5px; 
                                        white-space: nowrap;
                                    "
                                >
                                    {{ parseFloat(invoice_pos.sale.current_client_due) }}
                                    {{ invoice_pos.sale.currency }}
                                </td>
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: bold;
                                        text-align: right;
                                        padding: 5px; /* Reduced padding for autofitting */
                                        white-space: nowrap; /* Prevent wrapping, if necessary */
                                    "
                                >
                                    باقی فعلی
                                </td>
                            </tr>

                            <tr v-show="custom_bill_settings.show_current_remains && invoice_pos.sale.current_provider_due != 0">
                                <td
                                    style="
                                        border: 1px solid black;
                                        text-align: center;
                                        padding: 5px; 
                                        white-space: nowrap;
                                    "
                                >
                                    {{ parseFloat(invoice_pos.sale.current_provider_due) }}
                                    {{ invoice_pos.sale.currency }}
                                </td>
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: bold;
                                        text-align: right;
                                        padding: 5px; /* Reduced padding for autofitting */
                                        white-space: nowrap; /* Prevent wrapping, if necessary */
                                    "
                                >
                                    طلب فعلی
                                </td>
                            </tr>

                        <tr v-show="custom_bill_settings.show_previous_remains && invoice_pos.sale.previous_client_due">
                            <td style="
                                    border: 1px solid black;
                                    text-align: center;
                                    padding: 5px; /* Reduced padding for autofitting */
                                    white-space: nowrap; /* Prevent wrapping, if necessary */
                                "> 
                                    {{ invoice_pos.sale.previous_client_due }} </td>
                            <td  style="
                                    border: 1px solid black;
                                    font-weight: bold;
                                    width: 60%;
                                    text-align: right;
                                    padding: 5px; /* Reduced padding for autofitting */
                                    white-space: nowrap; /* Prevent wrapping, if necessary */
                                "> باقی قبلی
                                </td>
                        </tr>

                            <tr v-show="custom_bill_settings.show_total_remains && invoice_pos.sale.total_client_due">
                                <td
                                    style="
                                        border: 1px solid black;
                                        text-align: center;
                                        padding: 5px; /* Reduced padding for autofitting */
                                        white-space: nowrap; /* Prevent wrapping, if necessary */
                                    "
                                >
                                    {{ invoice_pos.sale.total_client_due }}
                                </td>
                                <td
                                    style="
                                        border: 1px solid black;
                                        font-weight: bold;
                                        width: 60%;
                                        text-align: right;
                                        padding: 5px; /* Reduced padding for autofitting */
                                        white-space: nowrap; /* Prevent wrapping, if necessary */
                                    "
                                >
                                    جمله باقیات
                                </td>
                            </tr>

                            <tr v-show="custom_bill_settings.show_total_remains && invoice_pos.sale.total_provider_due">
                                <td
                                    style="
                                        border: 1px solid black;
                                        text-align: center;
                                        padding: 5px; /* Reduced padding for autofitting */
                                        white-space: nowrap; /* Prevent wrapping, if necessary */
                                    "
                                >
                                    {{ invoice_pos.sale.total_provider_due }}
                                </td>
                                <td style="
                                        border: 1px solid black;
                                        font-weight: bold;
                                        width: 60%;
                                        text-align: right;
                                        padding: 5px; 
                                        white-space: nowrap;">
                                    جمله طلبات
                                </td>
                            </tr>
                            </table>
                        </div>
                    </div>
                
                </div>

                <footer class="footer footer-container">
                
                    <template v-if="footerImageURL" style="position: absolute; bottom: 0; width: 100%; text-align: center;">
                        <div class="custom-header" style="position: absolute; bottom: 0; width: 100%; text-align: center;">
                            <img :src="footerImageURL" class="header-image" />
                        </div>
                    </template>
            
                </footer>
            </div>

            <button @click="print_pos()" class="btn btn-outline-primary">
                <i class="i-Billing"></i>
                {{ $t("print") }}
            </button>
        </b-modal>


        <!--motercycle  bill start here -->
        <b-modal
            v-if="bill_type == 4"
            hide-footer
            class="bill-modal"
            scrollable
            id="Show_invoice"
            :title="$t('Invoice_POS')"
        >
            <!-- Invoice Section -->
            <div id="invoice-POS" style="font-family: Calibri">
                <template v-if="headerImageURL">
                    <div class="custom-header" v-if="headerImageURL">
                        <img :src="headerImageURL" class="header-image" />
                    </div>
                    <br />
                </template>
                <div>
                    <div
                        v-if="!headerImageURL"
                        style="
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                        "
                    >
                        <img
                            class="logo"
                            width="140px"
                            :src="'/images/' + invoice_pos.setting.logo"
                            alt=""
                        />
                        <div>
                            <h1
                                style="
                                    font-size: 50px;
                                    font-weight: 800;
                                    line-height: 40.19px;
                                    text-align: right;
                                "
                            >
                                {{ invoice_pos.setting.CompanyName }}
                            </h1>
                            <p
                                style="
                                    font-size: 28px;
                                    font-weight: 800;
                                    line-height: 20.06px;
                                    text-align: left;
                                "
                            >
                                {{ invoice_pos.setting.footer }}
                            </p>
                        </div>
                    </div>
                    <br />
                    <hr
                        style="
                            height: 2px;
                            background: #353535;
                            margin-top: 0px;
                        "
                    />
                    <br />
                    <div
                        style="
                            display: flex;
                            justify-content: space-between;
                            gap: 5px;
                        "
                    >
                        <div
                            style="
                                display: flex;
                                flex-direction: column;
                                text-align: left;
                            "
                        >
                            <!-- {{ hijri_date }} -->
                            <span style="font-size: 16px; font-weight: 400">
                                <span style="font-size: 16px; font-weight: 700">
                                    {{ miladi_date }}
                                </span>
                                :تاریخ میلادی
                            </span>

                        </div>
                        
                        <div style="display: flex; flex-direction: column">
                            <!-- v-show="custom_bill_settings.show_created_by" -->
                            <span
                                style="
                                    font-size: 16px;
                                    font-weight: 400;
                                    text-align: right;
                                    direction: rtl;
                                "
                            >
                                تاریخ هجری شمسی :
                                <span
                                    style="font-weight: 700; text-align: right"
                                >
                                    {{ hijri_date }}

                                    <!-- {{ invoice_pos.sale.user }} -->
                                </span>
                            </span>

                            <!-- <span
                                style="
                                    font-size: 16px;
                                    font-weight: 400;
                                    text-align: right;
                                    direction: rtl;
                                "
                            >
                                سکونت اصلی:
                                <span
                                    style="
                                        font-size: 16px;
                                        font-weight: 700;
                                        text-align: right;
                                        word-wrap: break-word;
                                        overflow-wrap: break-word;
                                        display: inline-block;
                                    "
                                >
                                    {{ invoice_pos.sale.client_previous_address }}
                                </span>
                            </span>

                            <span
                                style="
                                    font-size: 16px;
                                    font-weight: 400;
                                    text-align: right;
                                    direction: rtl;
                                "
                            >
                                سکونت فعلی:
                                <span
                                    style="
                                        font-size: 16px;
                                        font-weight: 700;
                                        text-align: right;
                                        word-wrap: break-word;
                                        overflow-wrap: break-word;
                                        display: inline-block;
                                    "
                                >
                                    {{ invoice_pos.sale.client_address }}
                                </span>
                            </span> -->
                        </div>
                    </div>
                    <br />
                    <hr
                        style="
                            height: 2px;
                            background: #353535;
                            margin-top: 0px;
                        "
                    />
                    <br />
                    <div
                        style="
                            display: flex;
                            justify-content: space-between;
                            gap: 5px;
                        "
                    >
                        <div
                            style="
                                display: flex;
                                flex-direction: column;
                                text-align: left;
                            "
                        >
                            <span style="font-size: 16px; font-weight: 400">
                                <span style="font-size: 16px; font-weight: 700">
                                    {{ invoice_pos.sale.tazkiraNo }}
                                </span>
                                :نمبر تذکره</span
                            >

                            <span
                                style="
                                    font-size: 16px;
                                    font-weight: 400;
                                    text-align: left;
                                "
                            >
                                <span
                                    style="
                                        font-size: 16px;
                                        font-weight: 700;
                                        text-align: left;
                                    "
                                >
                                    {{ invoice_pos.sale.client_phone }}
                                </span>
                                :نمبر تماس خریدار
                            </span>

                            <span
                                style="
                                    font-size: 16px;
                                    font-weight: 400;
                                    text-align: left;
                                "
                            >
                                <span style="font-size: 16px; font-weight: 700">
                                    <!-- {{ hijri_date }} -->
                                    {{ invoice_pos.sale.Ref }}
                                </span>
                                :نمبر مسلسل
                            </span>
                            <!-- {{ miladi_date }} -->
                            <!-- {{ invoice_pos.sale.client_address }} -->
                            <!-- <span style="font-size: 16px; font-weight: 400">
                                <span style="font-size: 16px; font-weight: 700">
                                    {{ hijri_date }} | {{ miladi_date }}
                                </span>
                                :تاریخ
                            </span> -->
                        </div>
                      

                        <div style="display: flex; flex-direction: column">
                            <!-- v-show="custom_bill_settings.show_created_by" -->
                            <span
                                style="
                                    font-size: 16px;
                                    font-weight: 400;
                                    text-align: right;
                                    direction: rtl;
                                "
                            >
                                اسم خریدار:
                                <span
                                    style="font-weight: 700; text-align: right"
                                >
                                    {{ invoice_pos.sale.client_name }}

                                    <!-- {{ invoice_pos.sale.user }} -->
                                </span>
                            </span>

                            <span
                                style="
                                    font-size: 16px;
                                    font-weight: 400;
                                    text-align: right;
                                    direction: rtl;
                                "
                            >
                                سکونت اصلی:
                                <span
                                    style="
                                        font-size: 16px;
                                        font-weight: 700;
                                        text-align: right;
                                        word-wrap: break-word;
                                        overflow-wrap: break-word;
                                        display: inline-block;
                                    "
                                >
                                    {{
                                        invoice_pos.sale.client_previous_address
                                    }}
                                </span>
                            </span>

                            <span
                                style="
                                    font-size: 16px;
                                    font-weight: 400;
                                    text-align: right;
                                    direction: rtl;
                                "
                            >
                                سکونت فعلی:
                                <span
                                    style="
                                        font-size: 16px;
                                        font-weight: 700;
                                        text-align: right;
                                        word-wrap: break-word;
                                        overflow-wrap: break-word;
                                        display: inline-block;
                                    "
                                >
                                    {{ invoice_pos.sale.client_address }}
                                </span>
                            </span>
                            <!-- <span
                                v-if="invoice_pos.sale.city"
                                style="
                                    font-size: 16px;
                                    font-weight: 400;
                                    text-align: right;
                                    direction: rtl;
                                "
                            >
                                ادرس:
                                <span
                                    style="
                                        font-size: 16px;
                                        font-weight: 700;
                                        text-align: right;
                                        width: 200px;
                                        word-wrap: break-word;
                                        overflow-wrap: break-word;
                                        display: inline-block;
                                    "
                                >
                                    {{ invoice_pos.sale.city }}
                                </span>
                            </span> -->
                        </div>
                    </div>

                    <br />
                    <hr
                        style="
                            height: 2px;
                            background: #353535;
                            margin-top: 0px;
                        "
                    />
                    <br />
                    <p dir="auto">
                        {{ systemBill?.custom_text1 }}
                        <!-- موتر سیکلت های , خنجر سوپر کمک دار , سوپر یونیکس , سوپر
                        میهن , سوپر شینواری , تیز رفتار , سوپر بدری 313 , سوپر
                        امفور , اسپ کوه رسان , و تونیس پیما از مشهوترین کمپنی
                        های جهان. -->
                    </p>

                    <br />

                    <table
                        dir="rtl"
                        style="
                            width: 100%;
                            text-align: center;
                            border: 1px solid black;
                            border-collapse: collapse;
                            border-radius: 10px;
                            margin-bottom: 12px;
                            padding: 6px;
                        "
                    >
                        <tr
                            style="
                                width: 100%;
                                text-align: center;
                                margin-bottom: 12px;
                                padding: 6px;
                            "
                        >
                            <th
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                شماره
                            </th>
                            <th
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                نام محصول
                            </th>

                            <th
                                v-for="(
                                    value, key
                                ) in unique_product_identifiers"
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                {{ value.value }}
                            </th>

                            <th
                                v-show="custom_bill_settings.show_brand"
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                برند
                            </th>

                            <th
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                تعداد
                            </th>
                        
                            <th
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                قیمت
                            </th>
                            <th
                            v-if="custom_bill_settings.show_detail_discount"
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                تخفیف
                            </th>
                            <th
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-size: 14px;
                                    font-weight: 700;
                                    line-height: 15px;
                                "
                            >
                                مجموعه
                            </th>
                        </tr>

                        <tr
                            v-for="(
                                detail_invoice, index
                            ) in invoice_pos.details"
                            :key="index"
                        >
                            <td
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-family: Arial;
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                "
                            >
                                {{ index + 1 }}
                            </td>
                            <td
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-family: Arial;
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                "
                            >
                                {{ detail_invoice.name }}
                                <p
                                    style="
                                        margin: 0 !important;
                                        padding: 2px !important;
                                    "
                                    v-for="item in detail_invoice.others"
                                >
                                    {{ item.label }}:{{ item.value }}
                                </p>
                            </td>

                            <td
                                v-for="(
                                    header, key
                                ) in unique_product_identifiers"
                                :key="key"
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                "
                            >
                                <div
                                    v-for="(
                                        item, index
                                    ) in detail_invoice.identifiers"
                                    :key="index"
                                >
                                    {{ item[header.key] || "" }}
                                </div>
                            </td>

                            <td
                                v-show="custom_bill_settings.show_brand"
                                style="
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                "
                            >
                                {{ detail_invoice.brand_name }}
                            </td>

                            <td
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-family: Arial;
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                "
                            >
                                {{ detail_invoice.quantity }}
                            </td>
                            <!-- <td
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-family: Arial;
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                "
                            >
                                {{ detail_invoice.unit_sale }}
                            </td> -->
                            <td
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-family: Arial;
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                "
                            >
                                {{ detail_invoice.price }}
                                {{ detail_invoice.currency }}
                            </td>
                            <td
                            v-if="custom_bill_settings.show_detail_discount"
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-family: Arial;
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                "
                            >
                                {{ formatDetailDiscount(detail_invoice)}}
                            </td>
                            <td
                                style="
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 5px;
                                    font-family: Arial;
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 15px;
                                "
                            >
                                {{ detail_invoice.total }}
                                {{ detail_invoice.currency }}
                            </td>
                        </tr>

                        <tr style="border: none">
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>
                                <span
                                    style="
                                        font-size: 14px;
                                        padding: 6px;
                                        line-height: 15px;
                                    "
                                >
                                    مجموعه: {{ saleAmountsTotal }}
                                </span>
                            </td>
                        </tr>
                    </table>

                    <!-- <div
                        v-for="payment_pos in payments"
                        class="d-flex my-1"
                        dir="rtl"
                    >
                        <span
                            style="margin-right: 10px"
                            v-if="payment_pos.sale.notes"
                        >
                            نوت فروش:
                        </span>
                        <span v-if="payment_pos.sale.notes">
                            {{ payment_pos.sale.notes }}
                        </span>
                    </div> -->
                    <p style="text-align: right" dir="auto">
                        {{ systemBill?.custom_text2 }}
                    </p>
                    <p style="text-align: right" dir="auto">
                        <!-- آدرس دوم : شهر نو چهارای انصاری فردوس مارکیت . -->
                        {{ systemBill?.custom_text3 }}
                    </p>
                    <br />
                    <!-- invoice_pos.sale.client_name -->
                    <p style="text-align: right" dir="auto">
                        <!-- موتر سیکلت متذکره صحی و سالم با اسناد اصلی گمرکی به
                        تاریخ ذکر شده تسلیم محترم ({{
                            invoice_pos.sale.client_name
                        }}
                        ) گردیده و هیچ گونه ادعای بعدی قابل قبول نیست. -->
                        {{ systemBill?.custom_text4 }}
                    </p>

                    <p style="text-align: right" dir="auto">
                        <!-- موتر سیکلت فروخته شده بعد از تاریخ متذکره مسولیت ترافیکی
                        و جرایم جنای مربوط خریدار میگردد. -->
                        {{ systemBill?.custom_text5 }}
                    </p>

                    <p dir="auto" v-if="invoice_pos.sale.notes">
                        <span>نوت فروش: {{ invoice_pos.sale.notes }}</span>
                    </p>
                    <p dir="auto" v-if="custom_bill_settings.note_customer">
                        <span
                            >نوت: {{ custom_bill_settings.note_customer }}</span
                        >
                    </p>
                </div>
            </div>

            <button @click="print_pos()" class="btn btn-outline-primary">
                <i class="i-Billing"></i>
                {{ $t("print") }}
            </button>
        </b-modal>
     

        <!-- roshen bill start here -->
        <b-modal
            v-if="bill_type == 5"
            hide-footer
            class="bill-modal"
            scrollable
            id="Show_invoice"
            :title="$t('Invoice_POS')"
        >
            <div id="invoice-POS" class="main-container">
                <main class="bill">
                    <img
                        :src="'/images/roshen-icons/after.svg'"
                        class="after-image"
                        alt=""
                    />
                    <section class="logo-section">
                        <div class="text">
                            <img
                                :src="'/images/roshen-icons/facebook.png'"
                                class="facebook-logo"
                                alt="facebook-logo"
                            />
                            <img
                                :src="'/images/roshen-icons/instegram.png'"
                                class="instegram-logo"
                                alt="instegram-logo"
                            />
                            <p class="title">ROSHEN Afghanistan</p>
                        </div>
                        <div class="main-logo-box">
                            <img
                                :src="'/images/roshen-icons/roshen-logo-since.png'"
                                class="main-logo"
                                alt="roshan-logo"
                            />
                        </div>
                        <div class="website-link-box">
                            <img
                                :src="'/images/roshen-icons/website.png'"
                                class="website-logo"
                                alt="website-logo"
                            />
                            <p class="title">WWW.ROSHEN.COM</p>
                        </div>
                    </section>
                    <section class="bill-details-section">
                        <p class="persion-text">
                            نماینده گی انحصاری محصولات روشین درافغانستان
                        </p>
                        <div class="desc">
                            <div>
                                <span>اسم مشتري:</span>
                                <span>{{ invoice_pos.sale.client_name }}</span>
                            </div>
                            <div>
                                <span>شماره تماس:</span>
                                <span>{{ invoice_pos.sale.client_phone }}</span>
                            </div>
                            <div>
                                <span>نمبربل</span>
                                <span> {{ invoice_pos.sale.Ref }}</span>
                            </div>
                        </div>
                        <div class="desc">
                            <div>
                                <span>ادرس مشتری:</span>
                                <span>{{
                                    invoice_pos.sale.client_address
                                }}</span>
                            </div>
                            <!-- <div>
                    <span>کد مشتری</span>
                    <span> : {{ invoice_pos.sale.client_code }} </span>
                  </div> -->
                            <div>
                                <span>جلد</span>
                            </div>
                            <div class="date">
                                <!-- <p>{{ hejriShamsiDate  }}</p>   -->
                                <!-- <p>/&nbsp; &nbsp;&nbsp; &nbsp;/ 1402</p> -->
                                <!-- <p>2023 /&nbsp; &nbsp; &nbsp;/</p> -->
                                <p>{{ invoice_pos.sale.date }}</p>
                            </div>
                        </div>
                    </section>
                    <section class="table-section">
                        <img
                            :src="'/images/roshen-icons/back-logo-removebg-preview.png '"
                            class="background-logo"
                            alt=""
                        />
                        <table class="bill-table">
                            <tr>
                                <th class="number-col">شماره</th>
                                <th class="details-col">تفصلات</th>
                                <th class="code-col">کود</th>
                                <th class="amount-col">تعداد</th>
                                <th class="price-col">
                                    قیمت
                                    <!-- <table class="amount-table" style="border:none">
                    <tr class="amount-row"><td colspan="2" class="amount-cols">قیمت</td></tr>
                    <tr class="amount-row"><td class="amount-cols">USD</td><td>AGH</td></tr>
                </table> -->
                                </th>
                                <th class="total-col">مجموعه</th>
                            </tr>
                            <tr
                                v-for="(
                                    detail_invoice, index
                                ) in invoice_pos.details"
                                :key="index"
                            >
                                <td style="text-align: center">
                                    {{ index + 1 }}
                                </td>
                                <td style="text-align: right">
                                    {{ detail_invoice.name }}
                                    <!-- <br v-show="detail_invoice.is_unique_product_identifier_set && detail_invoice.imei_number !== null">
                      <span v-show="detail_invoice.is_unique_product_identifier_set && detail_invoice.imei_number !== null">{{ $t('IMEI_SN') }} :
                        {{ detail_invoice.imei_number }}</span> -->
                                </td>
                                {{
                                    detail_invoice.unit_sale
                                }}
                                <td>{{ detail_invoice.code }}</td>
                                <td style="text-align: right">
                                    {{ detail_invoice.quantity }}
                                </td>
                                <td style="text-align: right">
                                    {{
                                        formatNumber(
                                            detail_invoice.total /
                                                detail_invoice.quantity,
                                            2
                                        )
                                    }}
                                </td>
                                <td style="text-align: right">
                                    {{ detail_invoice.total }}
                                </td>
                            </tr>

                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>پیش پرداخت</td>
                                <td>
                                    {{
                                        formatNumber(
                                            invoice_pos.sale.paid_amount,
                                            2
                                        )
                                    }}
                                </td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>باقی مانده</td>
                                <td>
                                    {{
                                        parseFloat(
                                            invoice_pos.sale.GrandTotal -
                                                invoice_pos.sale.paid_amount
                                        ).toFixed(2)
                                    }}
                                </td>
                            </tr>
                        </table>
                        <section class="bill-footer">
                            <div class="footer-des">
                                <img
                                    :src="'/images/roshen-icons/whatsapp-code.png'"
                                    class="whatsapp-code"
                                    alt=""
                                />
                                <div class="details">
                                    <p class="addres">
                                        ادرس: سرای نواب منزل اول کابل,افغانستان
                                    </p>
                                    <div class="call-number">
                                        <span>+93(0)202108736</span>
                                        <span>- +93(0)748794309</span>
                                        <span>:شماره تماس</span>
                                    </div>
                                    <div class="call-number">
                                        <img
                                            :src="'/images/roshen-icons/whatsapp.png'"
                                            class="whatsapp"
                                            alt=""
                                        />
                                        <span>+93(0)730518002 -</span>
                                        <span>:شماره واتساپ</span>
                                    </div>
                                </div>
                                <div class="note-details">
                                    <p class="note-text">
                                        نوت: جنس فروخته شده واپس گرفته نمیشود
                                    </p>
                                    <p class="note-text">
                                        بل هذا بدون مهروامضاء مدار اعتبار نیست.
                                    </p>
                                </div>
                                <!-- <button @click="print_pos()" class="btn btn-outline-primary">
                      <i class="i-Billing"></i>
                      {{ $t('print') }}
                    </button> -->
                            </div>
                        </section>
                    </section>
                </main>
            </div>
        </b-modal>


    
    </div>
</template>

<script>
import { mapActions, mapGetters } from "vuex";
import NProgress from "nprogress";
import VueTagsInput from "@johmun/vue-tags-input";
import { loadStripe } from "@stripe/stripe-js";
import VueBarcode from "vue-barcode";
import { localeConfigs, styles } from "../localeConfigs";
import ColorFullInvoice from "../billComponents/ColorFullInvoice.vue";
import SimplePaymentSection from "../billComponents/SimplePaymentSection.vue";
import * as CONSTANTS from './../../../../store/constants.js';;

export default {
    metaInfo: {
        title: "Create Sale",
    },
    components: {
        ColorFullInvoice,
        SimplePaymentSection,
    },

    data() {
        return {
            localeConfigs: localeConfigs,
            styles: styles,
            bill_type: 0,
            headerImageURL: null,
            footerImageURL: null,
            currentDue: 0,
            custom_bill_settings: {},
            totalPreviousDue: 0,
            barcodeFormat: "CODE128",
            focused: false,
            is_Service: false,
            search_identifiers_input: "",
            currencies: [],
            checkingData: [],
            timer: null,
            previousDue: "",
            balance: 0,
            systemBill: {},
            search_input: "",
            search_input_identifier: "",
            current_product_id: "",
            product_filter: [],
            product_filter_shasi: [],
            product_filter_identifiers: [],
      
            stripe: {},
            cardElement: {},
            unique_product_identifiers: [],
            paymentProcessing: false,
            Submit_Processing_detail: false,
            isLoading: true,
            warehouses: [],
            clients: [],
            currentIme: [],
            client: {},
            imeis: [],
            shasi: [],
            identifiers: [],
            others_label: [],
            products: [],
    
            is_negative_warehouse: 1,
            is_imei_sat: false,
            is_shasi_set: false,
            is_unique_product_identifier_set: false,
            is_service: false,
            details: [],
            detail: {},
            sales: [],
            // drafs issue
            drafts: [],

            // -----------------------------------------
            moneyAccounts: [],
            moneyAccount: {},
            extra_details: {
                sale_id: "",
                people_id: "",
                customer_father_name: "",
                customer_national_id: "",
                date: "",
                model: "",
                color: "",
            },
            exchangeMoneyAccounts: [],
            exchangeMoneyAccount: {},
            payment: {
                status: "pending",
                Reglement: "Cash",
                amount: "",
                received_amount: "",
                account_id: "",
            },
            account: {
                id: "",
                name: "",
                amount: "",
                currency: 1,
                currency_id: "",
            },
            currentCurrencyIndex: 0,
            accounts: [],
            customerAccount: {},
            accountCode: "",
            accountAmount: "",
            accountId: "",
            accountAllAmount: "",
            due: 0,
            fromCurrencyAmmount: 0,
            toCurrencyAmmount: 0,
            rateCurrency: 0,
            currId: 0,
            // -----------------------------------------

            other_columns: [],

            invoice_pos: {
                sale: {
                    Ref: "",
                    client_name: "",
                    client_phone: "",
                    discount: "",
                    taxe: "",
                    date: "",
                    tax_rate: "",
                    shipping: "",
                    GrandTotal: "",
                    paid_amount: "",
                },
                firstMoneyAccountCurrencyRate: "",
                currency: "",
                exchCur: "",

                details: [],
                setting: {
                    logo: "",
                    CompanyName: "",
                    CompanyAdress: "",
                    email: "",
                    CompanyPhone: "",
                },
                extra_details: {
                    product_model: "",
                    product_color: "",
                    customer_father_name: "",
                    date: "",
                    customer_national_id: "",
                    customer_original_address: "",
                },
            },
            sale: {
                id: "",
                date: new Date().toISOString().slice(0, 10),
                statut: "completed",
                notes: "",
                client_id: "",
                warehouse_id: "",
                tax_rate: 0,
                TaxNet: 0,
                customeBillNumber: "",

                shipping: 0,
                discountNet: 0,
                discount: 0,
            },
            discountSymbol: "%",
            timer: null,
            total: 0,

            GrandTotal: 0,
            jalaali: require("jalaali-js"),
            hijri_date: "",
            miladi_date: "",
            billProfit: 0,
            pos_settings: {},
            printBill: true,

            returnPaid: 0,
            sale_warehouse: {},
            warehouse_sale: {},
            totalCurrencyId: 0,
            average_total_bill: 0,
            generalCurrencyId: 1,
            generalCurrencyRate: 1,
            units: [],
            product: {
                id: "",
                code: "",
                brand: "",
                stock: "",
                quantity: 1,
                discount: "",
                DiscountNet: "",
                discountSymbolDetail: "%",
                discount_Method: "",
                warehouse_id: "",
                warehouse_name: "",
                name: "",
                sale_unit_id: "",
                fix_stock: "",
                fix_price: "",
                unitSale: "",
                Net_price: "",
                Unit_price: "",
                currentIndexPrice: "",
                currentIndex: "",
                type_product: "",
                Total_price: "",
                average_cost: "",
                fixed_average_cost: "",
                subtotal: "",
                currentUnits: [],
                currencies: [],
                product_id: "",
                detail_id: "",
                taxe: "",
                imeis: [],
                shasi: [],
                identifiers: [],
                other_columns: [],

                other_column: true,
                tax_percent: "",
                tax_method: "",
                product_variant_id: "",
                price_currency_id: 1,
                fixed_currency_index: 1,
                is_shasi_set: 0,
                is_unique_product_identifier_set: 0,
                currency_id: 1,
                is_imei: "",
                is_shasi: "",
                imei_number: "",
                shasi_number: "",
                engine_number: "",
            },
            client: {
                id: "",
                type: "customer",
                name: "",
                code: "",
                email: "",
                phone: "",
                country: "",
                company_name: "",
                city: "",
                address: "",
                kata_number: "",
                tazkiraNo: "",
                previous_address: "",
            },
        };
    },

    computed: {
        ...mapGetters(["currentUser", "dateFormat","currentUserPermissions"]),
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

        handleChangeCurrency() {
            const index = this.currencies.findIndex(
                (currency) => currency.id === this.account.currency
            );
            this.currentCurrencyIndex = index;
        },
        //------------- Submit Validation Create & Edit Currency
        Submit_MoneyAccount() {
            this.$refs.create_account.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Create_Account();
                }
            });
        },

        addOthersColumns() {
            this.other_columns.push({ label: "", value: "" });
        },

        // Remove a record from the array
        deleteOthersColumns(index) {
            this.other_columns.splice(index, 1);
        },
        //------------------------------ Modal (create Currency) -------------------------------\\
        New_Account() {
            this.reset_Account_Form();
            this.$bvModal.show("New_Account");
        },
        //----------------------------------Create new currency ----------------\\
        async Create_Account() {
            this.SubmitProcessing = true;
            try {
                const response = await axios.post("peopleAccounts", {
                    name: this.account.name,
                    amount: this.account.amount,
                    currency_id: this.account.currency,
                    debit_or_credit:
                        this.account.amount > 0
                            ? this.account.debit_or_credit.value
                            : null,
                    people_id: this.sale.client_id,
                });

                this.SubmitProcessing = false;

                // Emit event to notify other components
                Fire.$emit("Event_Acount");

                // Fetch updated account data
                this.Get_Account();

                // Show success toast
                this.makeToast(
                    "success",
                    this.$t("Create.TitleAccount"),
                    this.$t("Success")
                );
            } catch (error) {
                this.SubmitProcessing = false;

                // Check for 403 error
                if (error.response && error.response.status === 403) {
                    // Show specific message for 403 error
                    this.makeToast(
                        "danger",
                        this.$t("Account Already Exists"),
                        this.$t("Failed")
                    );
                } else {
                    // Show generic error message for other errors
                    this.makeToast(
                        "danger",
                        this.$t("Account Already Exists"),
                        this.$t("Failed")
                    );
                }

                // Optional: Log the error for debugging
                console.error("Error creating account:", error);
            }
        },
        //--------------------------- reset Form ----------------\\
        reset_Account_Form() {
            this.account = {
                id: "",
                name: "",
                amount: "",
            };
        },

        SelectPaymentExchange(index) {
            this.exchangeMoneyAccount =
                this.exchangeMoneyAccounts[
                    this.exchangeMoneyAccounts.findIndex((i) => i.id === index)
                ];

            this.fromCurrencyAmmount =
                (this.exchangeMoneyAccount.rate *
                    (this.payment.amount - this.due)) /
                this.firstMoneyAccountCurrencyRate;
        },
        SelectPayment(index) {
            this.moneyAccount =
                this.moneyAccounts[
                    this.moneyAccounts.findIndex((i) => i.id === index)
                ];

            this.exchangeMoneyAccount = this.moneyAccount;
            this.payment.exchangeMoneyAccount_id = this.exchangeMoneyAccount.id;
            this.firstMoneyAccountCurrencyRate = this.moneyAccount.rate;
            this.currency = this.moneyAccount.code;

            this.payment.amount =
                (this.payment.origin_payment * this.moneyAccount.rate) /
                this.generalCurrencyRate;
            this.due =
                (this.payment.origin_payment * this.moneyAccount.rate) /
                this.generalCurrencyRate;

            console.log(this.moneyAccount);
            console.log("ori", this.payment.origin_payment);
        },
        changeTheGeneralCurrency(previousCurrencyId) {
            this.totalCurrencyId =
                (this.totalCurrencyId + 1) % this.currencies.length;

            this.sale.TaxNet =
                (this.sale.TaxNet / this.currencies[previousCurrencyId].rate) *
                this.currencies[this.totalCurrencyId].rate;
            this.sale.shipping =
                (this.sale.shipping /
                    this.currencies[previousCurrencyId].rate) *
                this.currencies[this.totalCurrencyId].rate;

            this.generalCurrencyId = this.currencies[this.totalCurrencyId].id;
            this.generalCurrencyRate =
                this.currencies[this.totalCurrencyId].rate;
            this.Calcul_Total();
            if (this.payment.status == "paid") {
                console.log(this.payment);
                var payment_amount = parseFloat(this.GrandTotal).toFixed(2);
                // this.payment.origin_payment=payment_amount;
                this.payment.amount = payment_amount;
            }
        },
        Selected_PaymentStatus(value) {
            if (value == "paid") {
                console.log(this.payment, value);
                var payment_amount = parseFloat(this.GrandTotal).toFixed(2);
                this.payment.amount = payment_amount;
                // this.payment.received_amount = payment_amount
            } else {
                this.payment.amount = 0;
                this.payment.received_amount = 0;
            }
        },

        //------------- Submit Validation Create & Edit Currency
        Submit_Motercycle() {
            this.$refs.create_account.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Create_Motercycle();
                }
            });
        },
        
        //--------------------------- reset Form ----------------\\
        reset_motercycle_Form() {
            this.extra_details = {
                id: "",
                date: new Date().toISOString().slice(0, 10),
                color: "",
                model: "",
                customer_father_name: "",
                customer_national_id: "",
                customer_original_address: "",
            };
        },

        //---------- keyup paid Amount

        Verified_paidAmount() {
            this.exchangeMoneyAccount = this.moneyAccount;
            this.payment.exchangeMoneyAccount_id =
                this.exchangeMoneyAccount["id"];
            this.fromCurrencyAmmount =
                (this.exchangeMoneyAccount.rate *
                    (this.payment.amount - this.due)) /
                this.firstMoneyAccountCurrencyRate;

            if (isNaN(this.payment.montant)) {
                this.payment.montant = 0;
            }
            if (this.due == this.payment.amount) {
                this.fromCurrencyAmmount = 0;
                this.payment.exchangeMoneyAccount_id = "";
            }
        },


        toggleDiscount() {
            this.discountSymbol = this.discountSymbol === "%"  ? `${this.currencies[this.totalCurrencyId]?.code}`: "%";
            this.Calcul_Total();
        },
        toggleDiscountDetail(detail_id) {
            const detailIndex = this.details.findIndex(
                (detail) => detail.detail_id === detail_id
            );
            if (detailIndex !== -1) {
                const detail = this.details[detailIndex];
                console.log("detail", detail);
                console.log("currencies", this.currencies);
                detail.discountSymbolDetail =
                    detail.discountSymbolDetail === "%"
                        ? `${this.currencies[detail.currentIndexPrice]?.code}`
                        : "%";
                this.details = [...this.details];
            }
            this.Calcul_Total();
        },
        convertToHijri(gregorianDateTime) {
            const [date, time] = gregorianDateTime.split(" "); // Split date and time
            const [year, month, day] = date.split("-").map(Number); // Extract year, month, day
            const hijriShamsiDate = this.jalaali.toJalaali(year, month, day); // Convert to Hijri Shamsi

            // Split the time into hours, minutes, and seconds
            let [hours, minutes, seconds] = time.split(":").map(Number);
            let period = "AM";

            // Convert to 12-hour format
            if (hours >= 12) {
                period = "PM";
                if (hours > 12) {
                    hours -= 12;
                }
            } else if (hours === 0) {
                hours = 12; // Midnight case
            }

            // Ensure two digits for hours, minutes, and seconds
            const formattedTime = `${hours
                .toString()
                .padStart(2, "0")}:${minutes
                .toString()
                .padStart(2, "0")}:${seconds
                .toString()
                .padStart(2, "0")} ${period}`;

            // Return the Hijri Shamsi date along with the converted time
            return `${hijriShamsiDate.jy}-${hijriShamsiDate.jm}-${hijriShamsiDate.jd} ${formattedTime}`;
        },
        exchangeCurrency() {
            let account = this.moneyAccounts.filter(
                (account) =>
                    account.price_currency_id ==
                    this.currencies[this.totalCurrencyId].id
            );
            this.toCurrencyAmmount =
                (this.fromCurrencyAmmount / this.moneyAccount.rate) *
                account[0].rate;
            this.payment.montant = this.toCurrencyAmmount;
        },

        inputDiscount() {
            this.Calcul_Total();
        },
        SubmitWithoutPrintBill() {
            this.printBill = false;
            this.Create_Sale();
        },

        SubmitWithPrintBill() {
            this.printBill = true;
     
            this.Create_Sale();
        },

        inputSale() {
            this.Update_Detail();
        },

        swapCurrency(previousCurrencyId, i) {
            console.log(previousCurrencyId);

            this.details[i].currentIndexPrice = (this.details[i].currentIndexPrice + 1) % this.currencies.length;
            this.details[i].price_currency_id = this.currencies[this.details[i].currentIndexPrice].id;

            this.details[i].Net_price = (this.details[i].Net_price / this.currencies[previousCurrencyId].rate) *
                this.currencies[this.details[i].currentIndexPrice].rate;

            this.details[i].average_cost =(this.details[i].average_cost /this.currencies[previousCurrencyId].rate) *
                this.currencies[this.details[i].currentIndexPrice].rate;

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
                            if (selectedUnit?.operator == "/") {
                                this.details[i].stock = this.details[i].fix_stock * selectedUnit.operator_value;
                                this.details[i].unitSale = selectedUnit.unit_name;
                            } else {
                                this.details[i].stock = this.details[i].fix_stock /  selectedUnit?.operator_value;
                                this.details[i].unitSale = selectedUnit.unit_name;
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
                                    parseInt(selectedUnit.operator_value);
                            } else {
                                this.details[i].Net_price =
                                    ((this.details[i].fix_price /
                                        this.currencies[
                                            this.details[i].fixed_currency_index
                                        ].rate) *
                                        this.currencies[
                                            this.details[i].currentIndexPrice
                                        ].rate) /
                                    parseInt(selectedUnit.operator_value);
                            }
                            if (selectedUnit.operator == "*") {
                                this.details[i].average_cost =
                                    (this.details[i].fixed_average_cost /
                                        this.currencies[
                                            this.details[i].fixed_currency_index
                                        ].rate) *
                                    this.currencies[
                                        this.details[i].currentIndexPrice
                                    ].rate *
                                    parseInt(selectedUnit.operator_value);
                            } else {
                                this.details[i].average_cost =
                                    ((this.details[i].fixed_average_cost /
                                        this.currencies[
                                            this.details[i].fixed_currency_index
                                        ].rate) *
                                        this.currencies[
                                            this.details[i].currentIndexPrice
                                        ].rate) /
                                    parseInt(selectedUnit.operator_value);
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
        reset_sale() {
            this.details = [];
            this.billProfit = 0;
            this.sale.shipping = 0;
            this.sale.discount = 0;
            this.sale.TaxNet = 0;
            this.sale.notes = "";
            this.sale.tax_rate = 0;
            this.sale.customeBillNumber = "";
            this.sale.client_id = 1;
            this.GrandTotal = 0;
            this.generalCurrencyId = this.generalCurrencyId;
            this.fromCurrencyAmmount = 0;
            this.payment.status = "pending";
            this.payment.amount = 0;
            this.payment.received_amount = 0;
            this.change = 0;
            this.due = 0;
        },
        // ------------------------------------Draft Bill ------------------------------------------
        async saveDraft() {
            if (this.verifiedForm()) {
                const data = {
                    date: this.sale.date,
                    customer_id: this.sale.client_id,
                    warehouse_id: this.sale.warehouse_id,
                    statut: this.sale.statut,
                    customeBillNumber: this.sale.customeBillNumber,
                    notes: this.sale.notes,
                    tax_rate: this.sale.tax_rate || 0,
                    TaxNet: this.sale.TaxNet || 0,
                    discount: this.sale.discount || 0,
                    shipping: this.sale.shipping || 0,
                    GrandTotal: this.GrandTotal,
                    account: this.moneyAccount,
                    generalCurrencyId: this.generalCurrencyId,
                    details: this.details,
                    payment: this.payment,
                    billProfit: this.billProfit,
                    exchangeMoneyAccount_id: this.exchangeMoneyAccount.id,
                    exchangeAmount: this.fromCurrencyAmmount,
                    amount: parseFloat(this.payment.amount).toFixed(2),
                    received_amount: parseFloat(
                        this.payment.received_amount
                    ).toFixed(2),
                    change: parseFloat(this.due - this.payment.amount).toFixed(
                        2
                    ),
                };

                try {
                    const response = await axios.post("storeDraft", {
                        data,
                        currency_id: this.generalCurrencyId,
                        customer_id: this.sale.client_id,
                        date: this.sale.date,
                        grand_total: this.GrandTotal,
                    });
                    this.makeToast(
                        "success",
                        this.$t("Draft_saved_successfully!"),
                        this.$t("Success")
                    );
                    this.Get_Drafts();
                    this.reset_sale();
                } catch (error) {
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                }
            }
        },
        Get_Drafts() {
            axios
                .get("userAllDrafts") // Adjust this URL if necessary
                .then((response) => {
                    this.drafts = response.data.data;
                })
                .catch((error) => {
                    console.error("Error fetching drafts:", error);
                });
        },
        deleteDraft(id) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);

            axios
                .delete(`deleteDraft/${id}`) // Adjust this URL if necessary
                .then((response) => {
                    this.makeToast(
                        "success",
                        this.$t("Draft_Delete_successfully"),
                        this.$t("Success")
                    );
                    this.Get_Drafts();
                    NProgress.done();
                })
                .catch((error) => {
                    console.error("Error fetching drafts:", error);
                    NProgress.done();
                });
        },
        resumeDraft(id) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);

            axios
                .get(`retriveDraft/${id}`) // Adjust this URL if necessary
                .then((response) => {
                    this.makeToast(
                        "success",
                        this.$t("Draft_loaded_successfully"),
                        this.$t("Success")
                    );
                    this.Get_Drafts();
                    this.sale.people_id = response.data.data.customer_id;
                    this.sale.warehouse_id = response.data.data.warehouse_id;
                    this.sale.statut = response.data.data.statut;
                    this.sale.customeBillNumber =
                        response.data.data.customeBillNumber;
                    this.sale.notes = response.data.data.notes;
                    this.sale.tax_rate = response.data.data.tax_rate || 0;
                    this.sale.TaxNet = response.data.data.TaxNet || 0;
                    this.sale.discount = response.data.data.discount || 0;
                    this.sale.shipping = response.data.data.shipping || 0;
                    this.payment.status = 'pending';
                    this.GrandTotal = response.data.data.GrandTotal;
                    this.due = response.data.data.GrandTotal;
                    this.moneyAccount = response.data.data.account;
                    this.generalCurrencyId =
                        response.data.data.generalCurrencyId;
                    this.details = response.data.data.details;
                    this.billProfit = response.data.data.billProfit;

                   
                    this.fromCurrencyAmmount =
                        response.data.data.exchangeAmount;
                    this.firstMoneyAccountCurrencyRate = this.moneyAccount.rate;
                    NProgress.done();
                })
                .catch((error) => {
                    console.error("Error fetching drafts:", error);
                    NProgress.done();
                });
        },

        //---------------------- Event Select Warehouse ------------------------------\\
        Selected_Customer(value) {
            this.Get_Account();

            setTimeout(() => {
                this.isLoading = false;
            }, 1000);
        },

        Get_Account() {
            axios
                .get("/specificPeopleAccounts/" + this.sale.client_id)
                .then((response) => {
                    this.balance = response.data.balance;
                })
                .catch((response) => {});
            console.log(this.accounts);
        },

 
        //---------- keyup Received Amount

        Verified_Received_Amount() {
            if (this.payment.status == "partial") {
                if (
                    this.payment.received_amount >
                    parseFloat(this.GrandTotal).toFixed(2)
                ) {
                    var payment_amount = parseFloat(this.GrandTotal).toFixed(2);
                    this.payment.amount = payment_amount;
                } else {
                    this.payment.amount = this.payment.received_amount;
                }
            }
            if (isNaN(this.payment.received_amount)) {
                this.payment.received_amount = 0;
            }

            if (this.payment.received_amount == this.payment.amount) {
                this.fromCurrencyAmmount = 0;
                this.payment.exchangeMoneyAccount_id = "";
                this.exchangeMoneyAccount = {};
            }
        },

        //--- Submit Validate Create Sale
        Submit_Sale() {
            this.$refs.create_sale.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Create_Sale();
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

                    //   setTimeout(() => {
                    this.$bvModal.hide("form_Update_Detail");
                    // }, 1000);
                }
            });
        },

        submit_Update_Detail_Other_Columns() {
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

        Modal_update_detail_identifier(detail) {
            this.imeis = [];
            this.shasi = [];
            this.identifiers = [];

            this.Modal_Updat_Detail(detail);

            console.log(this.identifiers, "identifiers");
            setTimeout(() => {
                NProgress.done();
                this.$bvModal.show("form_Update_Detail");
            }, 1000);
        },

        Modal_Updat_Detail_other_columns(detail) {

            this.other_columns = detail.other_columns;
            console.log(this.other_columns, "if open modal");

            console.log(
                this.other_columns,
                this.others_label,
                "else open modal"
            );
         
            setTimeout(() => {
                NProgress.done();
                this.$bvModal.show("other_columns_popup_id");
            }, 1000);
        },

        Modal_Updat_Detail(detail) {
            this.detail = {};

            NProgress.start();
            NProgress.set(0.1);

            this.current_product_id = "";
            this.get_units(detail.product_id);
            this.detail.detail_id = detail.detail_id;
            this.detail.sale_unit_id = detail.sale_unit_id;
            this.detail.name = detail.name;
            this.detail.Unit_price = detail.Unit_price;
            this.detail.fix_price = detail.fix_price;
            this.detail.fix_stock = detail.stock;
            this.detail.stock = detail.stock;
            this.detail.tax_method = detail.tax_method;
            this.detail.is_service = detail.is_service;
            this.detail.discount_Method = detail.discount_Method;
            this.detail.discount = detail.discount;
            this.detail.quantity = detail.quantity;
            this.detail.tax_percent = detail.tax_percent;
            this.detail.type_product = detail.type_product;

            this.current_product_id = detail.product_id;

            this.detail.is_imei = detail.is_imei;
            this.detail.is_shasi = detail.is_shasi;
            this.detail.imei_number = detail.imei_number;
            this.imeis = detail.imeis;
            this.shasi = detail.shasi;
            this.identifiers = detail.identifiers;
            this.detail.is_unique_product_identifier_set = detail.is_unique_product_identifier_set;
        },

        //------ Submit Update Detail Product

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
                    console.log(
                        this.detail.other_columns,
                        this.details[i].other_columns,
                        "update_details"
                    );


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
            if ( this.sale.warehouse_id != "" && this.sale.warehouse_id != null ) {
                this.timer = setTimeout(() => {
                    const product_filter = this.products.filter( (product) =>
                            product.code === this.search_input || product.barcode.includes(this.search_input)
                    );
                    if (product_filter.length === 1) {
                        this.SearchProduct(product_filter[0]);
                    } else {
                        this.product_filter = this.products.filter(
                            (product) => {
                                return (
                                    product.name.toLowerCase() .includes( this.search_input.toLowerCase() ) ||
                                    product.brand.toLowerCase().includes(this.search_input.toLowerCase()) ||
                                    product.code.toLowerCase().includes(this.search_input.toLowerCase()) ||
                                    product.barcode.toLowerCase().includes(this.search_input.toLowerCase())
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

  
        search_identifiers() {
            if (this.search_identifiers_input != "") {
                this.getIdentifiers(this.search_identifiers_input);
            }
        },

        removeIdentifier(index) {
            this.identifiers.splice(index, 1); // Remove the item at index from imeis array
        },
        removeShasi(index) {
            this.shasi.splice(index, 1); // Remove the item at index from imeis array
        },
        //------------------------- get Result Value Search Product

        getResultValue(result) {
            const brandDisplay = result.brand ? `(${result.brand})` : "";
            const displayCategory = result.category ? `(${result.category})` : "";

            return `${result.code} (${result.name}) ${brandDisplay} ${displayCategory} (${result.qte})`;
        },

        getResultIdentifiers(result) {
            console.log("result", result);
            let identifiersArray = this.unique_product_identifiers;
            result = Object.entries(result).map(([key, value]) => ({ key, value, }));

            let identifiersOutput = "";
            identifiersArray.forEach((element, index) => { identifiersOutput += element.value + " " + result[index].value + "  "; });
            console.log("output", identifiersOutput);
            return identifiersOutput;
        },

        SearchProduct(result) {
            this.product = {};
            if (
                (console.log("details", this.details),
                this.details.length > 0 &&
                    this.details.some(  (detail) => detail.code === result.code ) &&
                    this.details.some( (detail) => detail.warehouse_id === result.warehouse_id
                    ))
            ) {
                this.makeToast(  "warning",  this.$t("AlreadyAdd"), this.$t("Warning") );
            } else {
                this.product.code = result.code;
                this.product.brand = result.brand;
                this.product.stock = result.qte_sale;
                this.product.fix_stock = result.qte;
                this.product.quantity = 1;
                this.product.product_variant_id = result.product_variant_id;

                if (result.is_service) {
                    this.Get_Product_Service(result.id, result.warehouse_id);
                } else {
                    this.Get_Product_Details(result.id, result.warehouse_id,result.warehouse_name);
                }
            }

            this.search_input = "";
            this.$refs.product_autocomplete.value = "";
            this.product_filter = [];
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
                    console.log(response.data, 'getIdentifiers')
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

            console.log(result, 'this.identifiers');

            const idExists = this.identifiers.some(item => item.custom_unique_number1 === result.custom_unique_number1);


            if (idExists) {
                this.makeToast(  "warning",  this.$t("identifiers/Engine already exists."), this.$t("Warning") );
            } else {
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

        //---------------------- Event Select Warehouse ------------------------------\\
        Selected_Warehouse(value) {
         
            this.search_input = "";
            this.product_filter = [];
            this.warehouse_sale=this.warehouses.find((warehouse)=>warehouse.id==value);
            console.log(this.warehouses, 'this.warehouses', value , this.warehouse_sale)
            this.Get_Products_By_Warehouse(value);
        },

        //------------------------------------ Get Products By Warehouse ---------------------------------\\

        Get_Products_By_Warehouse(id) {

            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios.get("get_Products_by_warehouse/" + id + "?stock=" +  1 + "&is_sale=" +  1 )
                .then((response) => {
                    this.products = response.data.data;
                    NProgress.done();
                })
                .catch((error) => {});
        },

        //----------------------------------------- Add Product to order list -------------------------\\
        add_product() {
            console.log("service", this.is_service);
            if (this.details.length > 0) {
                // this.Last_Detail_id();
                this.product.detail_id = this.details.length + 1;
            } else if (this.details.length === 0) {
                this.product.detail_id = 1;
            }


            if ( !this.is_negative_warehouse && this.product.type_product !== "service" ) {
                if (this.product.stock > 0) {
                    this.details.unshift(this.product);
                    console.log("cahge", this.product);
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
                console.log("cahge", this.product);
            }

            if (this.product.is_unique_product_identifier_set) {
                this.Modal_update_detail_identifier(this.product);
            }
            // this.Modal_Updat_Detail_other_columns(this.product);
        },

        //-----------------------------------Verified QTY ------------------------------\\
        Verified_Qty() {
            this.$forceUpdate();
            this.Calcul_Total();
        },

        //-----------------------------------increment QTY ------------------------------\\

        increment(detail, id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].code == detail.code) {
                    if (!this.is_negative_warehouse) {
                        if (this.details[i].quantity < this.details[i].stock) {
                            this.details[i].quantity++;
                        } else {
                            this.makeToast( "warning", this.$t( `Quantity for item ${this.details[i].name} cannot exceed stock.`  ), this.$t("Failed"));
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
            this.average_total_bill = 0;
            for (var i = 0; i < this.details.length; i++) {
                // Check if quantity exceeds stock
                console.log(this.details[i], "this.details[i]");
                if (this.details[i].type_product !== "service") {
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
                }
                var tax = this.details[i].taxe * this.details[i].quantity;
                this.details[i].subtotal = parseFloat(
                    this.details[i].quantity * this.details[i].Net_price
                );

                // Calculate averageCost
                this.details[i].average_cost_total = parseFloat(
                    this.details[i].quantity * this.details[i].average_cost
                );

                //!detail discount
                let detailDiscount = this.details[i].DiscountNet * this.details[i].quantity;

                if (this.details[i].discountSymbolDetail === "%") {
                    detailDiscount = parseFloat(
                        (this.details[i].subtotal * this.details[i].DiscountNet) / 100
                    );
                }
               
                this.details[i].subtotal = parseFloat( this.details[i].subtotal - detailDiscount);
                //!end discount

                this.details[i].average_cost_total = parseFloat( this.details[i].average_cost_total);

                // Update total with currency rates
                this.total = parseFloat(
                    this.total + (this.details[i].subtotal / this.currencies[this.details[i].currentIndexPrice].rate) *
                        this.currencies[this.totalCurrencyId].rate
                );

                this.average_total_bill = parseFloat(
                    this.average_total_bill +
                        (this.details[i].average_cost_total / this.currencies[this.details[i].currentIndexPrice].rate) *
                            this.currencies[this.totalCurrencyId].rate
                );
                if (this.discountSymbol === "%") {
                    this.sale.discountNet = parseFloat( (this.total * this.sale.discount) / 100
                    );
                } else {
                    this.sale.discountNet = this.sale.discount;
                }

                const total_without_discount = parseFloat( this.total - this.sale.discountNet);

                this.sale.TaxNet = parseFloat( (total_without_discount * this.sale.tax_rate) / 100);

                this.GrandTotal = parseFloat( total_without_discount + this.sale.TaxNet + this.sale.shipping);

                this.payment.origin_payment = this.GrandTotal;
                this.due = this.GrandTotal;
                this.billProfit = this.GrandTotal - this.average_total_bill;

                var grand_total = parseFloat(this.GrandTotal).toFixed(2);
                this.GrandTotal = parseFloat(grand_total);

                this.moneyAccount = this.moneyAccounts.find(
                    (account) => account.currency_id === this.generalCurrencyId
                );
                if(this.moneyAccount == undefined){
                    this.makeToast("warning", "You Dont have permission to Money Account",  this.$t("Failed"));
                    return false;
                }

                this.payment.account_id = this.moneyAccount["id"];

                
                this.exchangeMoneyAccount = this.exchangeMoneyAccounts.find(
                    (account) => account.currency_id === this.generalCurrencyId
                );
                this.payment.exchangeMoneyAccount_id =
                    this.exchangeMoneyAccount["id"];
                this.exchangeMoneyAccount.rate = this.exchangeMoneyAccount.rate;
                this.firstMoneyAccountCurrencyRate = this.moneyAccount.rate;

                if (this.payment.status == "paid") {
                    this.payment.amount = this.GrandTotal;
                }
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

        formatDiscount(sale)
        {
            if(sale.discount_method == 'percentage')
            {
                return sale.currency + " " + sale.discount + " (" + this.formatNumber(((sale.discount / (sale.GrandTotal + sale.discount)) * 100),2) + "%)";
            }
            return sale.currency + " " + sale.discount;
        },
        formatDetailDiscount(detail_invoice)
        {
            if(detail_invoice.discount_method == 'percentage')
            {
                return detail_invoice.currency + " " + detail_invoice.discount 
                + " (" + this.formatNumber(((detail_invoice.discount / (detail_invoice.total + detail_invoice.discount)) * 100),2) + "%)";
            }
            return detail_invoice.currency + " " + detail_invoice.discount;
        },

        

        //------------------------------ Print -------------------------\\
        print_pos() {
            var divContents = document.getElementById("invoice-POS").innerHTML;


            var a = window.open("", "", "height=500, width=500");

            if (this.bill_type == 0) {
                a.document.write(
                    '<link rel="stylesheet" href="/css/pos_print.css"><html>'
                );
            } else if (this.bill_type == 1) {
                a.document.write(
                    '<link rel="stylesheet" href="/css/pos_custom_bill.css"><html>'
                );
            } else if (this.bill_type == 5) {
                a.document.write(
                    '<link rel="stylesheet" href="/css/roshen_bill_setting.css"><html>'
                );
            } else {
                a.document.write(
                    '<link rel="stylesheet" href="/css/pos_custom_bill_2.css"><html>'
                );
            }

            a.document.write("<body >");
            a.document.write(divContents);
            a.document.write("</body></html>");
            a.document.close();

            setTimeout(() => {
                a.print();
            }, 1000);
        },
        //-------------------------------- Invoice POS ------------------------------\\
        Invoice_POS(id) {
            this.paymentProcessing = true;
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get("sales_print_invoice/" + id)
                .then((response) => {
                    console.log(response.data, "create sale invice pos");
                    this.label_other_label = response.data.label_other_label;
                    this.invoice_pos = response.data;
                    this.payments = response.data.payments;
                    this.systemBill = response.data.systemBill;
                    this.sale_warehouse = response.data.warehouse;
                    this.custom_bill_settings = response.data.custom_bill_settings;
                    this.currentDue = response.data.sale.currentDue;
                    // this.totalPreviousDue = response.data.total_previous_due;
                    this.totalClientDue = response.data.total_client_due;
                    this.saleAmountsTotal = response.data.saleAmountsTotal;

                    this.unique_product_identifiers = Object.entries(
                        response.data.unique_product_identifiers
                    ).map(([key, value]) => ({ key, value }));

                    this.hijri_date = this.convertToHijri(
                        this.invoice_pos.sale.time
                    );
                    let date = new Date(this.invoice_pos.sale.time);
                    let options = {
                        year: "numeric",
                        month: "2-digit",
                        day: "2-digit",
                        hour: "numeric",
                        minute: "2-digit",
                        second: "2-digit",
                        hour12: true,
                    };
                    // custom bill

                    this.bill_type = response.data?.systemBill?.bill_type || 0;

                    // Check if header_image exists in the response
                    if (response.data.systemBill.header_image) {
                        this.headerImageURL =
                            "/images/headers/" +
                            response.data.systemBill.header_image;
                    } else {
                        // Handle the case when header_image doesn't exist
                        this.headerImageURL = null; // or any default image URL
                    }

                    // Check if footer_image exists in the response
                    if (response.data.systemBill.footer_image) {
                        this.footerImageURL =
                            "/images/footers/" +
                            response.data.systemBill.footer_image;
                    } else {
                        // Handle the case when footer_image doesn't exist
                        this.footerImageURL = null; // or any default image URL
                    }

                    let arrayOfBrands = response.data.arrayOfBrands;

                    if (arrayOfBrands && typeof arrayOfBrands === "object") {
                        let brandKeys = Object.keys(arrayOfBrands); // Get the keys of the object
                        console.log(brandKeys, "brandKeys");
                        if (brandKeys.length === 1) {
                            let singleBrand = arrayOfBrands[brandKeys[0]]; // Access the single brand
                            console.log(singleBrand);
                            console.log(singleBrand, "singleBrand");
                            if (singleBrand.header_image !== "no-image.png") {
                                this.headerImageURL =  "/images/brands/" +  singleBrand.header_image;
                            } else if (response.data.systemBill.header_image) {
                                this.headerImageURL =  "/images/headers/" + response.data.systemBill.header_image;
                            } else {
                                // Handle the case when header_image doesn't exist
                                this.headerImageURL = null; // or any default image URL
                            }
                        }
                    }

                    this.miladi_date = date.toLocaleString("en-US", options);
                    this.pos_settings = response.data.pos_settings;
                    console.log("pos_settings", this.pos_settings);
                    this.paymentProcessing = false;

                    setTimeout(() => {
                        // Complete the animation of the  progress bar.
                        NProgress.done();
                        this.$bvModal.show("Show_invoice");
                    }, 1000);

                    if (response.data.pos_settings.is_printable) {
                        setTimeout(() => this.print_pos(), 1000);

                    }
                })
                .catch(() => {
                    this.paymentProcessing = false;

                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                });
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

        async processPayment() {
            this.paymentProcessing = true;
            const { token, error } = await this.stripe.createToken(
                this.cardElement
            );
            if (error) {
                this.paymentProcessing = false;
                NProgress.done();
                this.makeToast(
                    "danger",
                    this.$t("InvalidData"),
                    this.$t("Failed")
                );
            } else {
                axios
                    .post("sales", {
                        date: this.sale.date,
                        people_id: this.sale.client_id,
                        warehouse_id: this.sale.warehouse_id,
                        statut: this.sale.statut,
                        notes: this.sale.notes,
                        tax_rate: this.sale.tax_rate ? this.sale.tax_rate : 0,
                        TaxNet: this.sale.TaxNet ? this.sale.TaxNet : 0,
                        discount: this.sale.discount ? this.sale.discount : 0,
                        discountNet: this.sale.discountNet
                            ? this.sale.discountNet
                            : 0,
                        shipping: this.sale.shipping ? this.sale.shipping : 0,
                        GrandTotal: this.GrandTotal,
                        details: this.details,
                        payment: this.payment,
                        amount: parseFloat(this.payment.amount).toFixed(2),
                        received_amount: parseFloat(
                            this.payment.received_amount
                        ).toFixed(2),
                        change: parseFloat(
                            this.due - this.payment.amount
                        ).toFixed(2),
                        token: token.id,
                    })
                    .then((response) => {
                        this.paymentProcessing = false;
                        this.makeToast(
                            "success",
                            this.$t("Create.TitleSale"),
                            this.$t("Success")
                        );
                        NProgress.done();
                        this.$router.push({ name: "index_sales" });
                    })
                    .catch((error) => {
                        this.paymentProcessing = false;
                        NProgress.done();
                        this.makeToast(
                            "danger",
                            this.$t("InvalidData"),
                            this.$t("Failed")
                        );
                    });
            }
        },
        //--------------------------------- Create Sale -------------------------\\
        Create_Sale() {
            if (this.verifiedForm()) {
                // Start the progress bar.
                NProgress.start();
                NProgress.set(0.1);
                console.log('warehouse_sale',this.warehouse_sale);
                if (!this.warehouse_sale.is_branch) {
                        this.makeToast(
                            "warning",
                            this.$t("please select a branch to sell from"),
                            this.$t("Warning")
                        );
                        NProgress.done();
                    
                } else {
                    this.paymentProcessing = true;
                    axios
                        .post("sales", {
                            date: this.sale.date,
                            people_id: this.sale.client_id,
                            warehouse_id: this.sale.warehouse_id,
                            statut: this.sale.statut,
                            customeBillNumber: this.sale.customeBillNumber,
                            notes: this.sale.notes,
                            tax_rate: this.sale.tax_rate
                                ? this.sale.tax_rate
                                : 0,
                            TaxNet: this.sale.TaxNet ? this.sale.TaxNet : 0,
                            discount: this.sale.discount
                                ? this.sale.discount
                                : 0,
                            discount_symbol: this.discountSymbol,
                            discountNet: this.sale.discountNet
                                ? this.sale.discountNet
                                : 0,
                            shipping: this.sale.shipping
                                ? this.sale.shipping
                                : 0,
                            details: this.details,
                            GrandTotal: this.GrandTotal,
                            account: this.moneyAccount,

                            statement_amount: this.accountAmount,
                            payment: this.payment,
                            billProfit: this.billProfit,
                            exchangeMoneyAccount_id:
                                this.fromCurrencyAmmount > 0
                                    ? this.exchangeMoneyAccount.id
                                    : null,
                            exchangeAmount:
                                this.fromCurrencyAmmount > 0
                                    ? this.fromCurrencyAmmount
                                    : 0,
                            amount: parseFloat(this.payment.amount).toFixed(2),
                            generalCurrencyId: this.generalCurrencyId,
                            received_amount: parseFloat(
                                this.payment.received_amount
                            ).toFixed(2),
                            change: parseFloat(
                                this.due - this.payment.amount
                            ).toFixed(2),
                        })
                        .then((response) => {
                            this.makeToast(
                                "success",
                                this.$t("Create.TitleSale"),
                                this.$t("Success")
                            );
                            console.log("success", response.data.success);
                            if (response.data.success === true) {
                                if (this.printBill) {
                                    console.log(
                                        response,
                                        "create sale response.data"
                                    );
                                    console.log(
                                        "darftslenght",
                                        this.drafts.length
                                    );
                                    this.Invoice_POS(response.data.id);
                                    if (this.drafts.length != 0) {
                                        this.reset_sale();
                                    } else {
                                        setTimeout(() => {
                                            this.$router.push({
                                                name: "index_sales",
                                            });
                                        }, 2000);
                                    }
                                }
                                NProgress.done();
                                this.paymentProcessing = false;

                                if (!this.printBill) {
                                    if (this.drafts.length != 0) {
                                        this.reset_sale();
                                    } else {
                                        this.$router.push({
                                            name: "index_sales",
                                        });
                                    }
                                }
                            }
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

        Get_Product_Details(
            product_id,
            warehouse_id,
            warehouse_name,
            discountSymbolDetail = "%"
        ) {
            axios
                .get(
                    `products/${product_id}?variant_id=${
                        this.product.product_variant_id != null
                            ? this.product.product_variant_id
                            : " "
                    }`
                )
                .then((response) => {
                    console.log(response.data, "get product details");

                    this.product.discount = 0;
                    this.product.warehouse_id = warehouse_id;
                    this.product.warehouse_name = warehouse_name;
                    this.is_service = response.data.is_service;
                    this.product.currentIndexPrice = 0;
                    this.product.discountSymbolDetail = discountSymbolDetail;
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
                    let detail_id = 0;

                    if (this.details.length > 0) {
                        detail_id = this.details.length + 1;
                    } else if (this.details.length === 0) {
                        detail_id = 1;
                    }
                    
                    this.product.average_cost = response.data.average_cost;
                    this.product.fixed_average_cost = response.data.average_cost;
                    this.product.unitSale = response.data.unitSale;
                    this.product.fix_price = response.data.fix_price;
                    this.product.sale_unit_id = response.data.sale_unit_id;
                    if (this.is_imei_sat) {
                        this.product.is_imei = response.data.is_imei;
                        this.product.imei_number = "";
                    }
                    this.product.is_shasi = response.data.is_shasi;
                    this.product.currency_id = response.data.currency_id;
                    this.product.price_currency_id =
                        response.data.price_currency_id;
                    this.product.currentUnits = response.data.units;
                    this.product.currentIndexPrice = response.data.currentIndexPrice;
                    this.product.type_product = response.data.type_product;
                    this.product.is_imei_sat = response.data.is_imei_sat;
                    this.product.is_shasi_set = response.data.is_shasi_set;
                    this.product.is_unique_product_identifier_set = response.data.is_unique_product_identifier_set;

                    this.product.fixed_currency_index = response.data.currentIndexPrice;
                    this.product.other_columns = [];
                    this.product.other_column = true;

                    this.add_product();
                    this.Calcul_Total();

                    this.handleChange(
                        response.data.units,
                        detail_id,
                        response.data.sale_unit_id
                    );
                });
        },
        //---------------------------------Get Service Details ------------------------\\

        Get_Product_Service(serviceId, warehouseId) {
            axios.get(`serviceProducts/${serviceId}`).then((response) => {
                console.log(response.data.data);

                this.product.discount = 0;
                this.product.warehouse_id = warehouseId;

                this.product.currentIndexPrice = 0;
                this.product.product_id = response.data.data.id;
                this.product.DiscountNet = 0;
                this.product.discount_Method = "2";
                this.product.name = response.data.data.name;
                this.product.Net_price = response.data.data.price;
                this.product.Unit_price = response.data.data.price;
                this.product.taxe = 0;
                this.product.tax_method = response.data.data.tax_method;
                this.product.is_service = response.data.data.is_service;
                this.product.tax_percent = 0;
                let detail_id = 0;
                if (this.details.length > 0) {
              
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
                this.product.warehouse_id = response.data.data.warehouse_id;

                this.product.currency_id = response.data.data.currency_id;
                this.product.price_currency_id =
                    response.data.data.price_currency_id;
                this.product.currentIndexPrice =
                    response.data.data.currentIndexPrice;
                this.product.is_imei_sat = response.data.data.is_imei_sat;
                this.product.is_shasi_set = response.data.data.is_shasi_set;
                this.product.is_unique_product_identifier_set =
                    response.data.data.is_unique_product_identifier_set;
                this.product.fixed_currency_index =
                    response.data.data.currentIndexPrice;

                this.add_product();
                this.Calcul_Total();
            });
        },

       
        GetElements() {
            axios
                .get("sales/create")
                .then((response) => {
                    console.log("Response data:", response.data);

                    this.moneyAccounts = response.data.moneyAccounts || [];
                    this.exchangeMoneyAccounts = response.data.moneyAccounts || [];
                    this.currencies = response.data.currencies || [];
                    this.generalCurrencyId = response.data.currency_id || null;

                    if (response.data.unique_product_identifiers) {
                        this.unique_product_identifiers = Object.entries( response.data.unique_product_identifiers ).map(([key, value]) => ({ key, value }));
                    }

                    this.currencies.forEach((currency, i) => {
                        if (currency.id === this.generalCurrencyId) {
                            this.totalCurrencyId = i; // Assign the index if currency is found
                        }
                    });

                    if (Array.isArray(response.data.clients)) {
                        console.log("Clients:", response.data.clients);
                        this.clients = response.data.clients;
                    }

                    if (Array.isArray(response.data.warehouses)) {
                        this.warehouses = response.data.warehouses;
                    }
                  
                    this.is_negative_warehouse = response.data.is_negative_warehouse || false;
              

                    // Default values
                    this.sale.warehouse_id = response.data.defaultWarehouse || null;
                    
                    if(this.sale.warehouse_id){
                        this.warehouse_sale=this.warehouses.find((warehouse)=>warehouse.id==this.sale.warehouse_id);
                    }
                    this.sale.client_id = response.data.defaultClient || null;
                    this.is_unique_product_identifier_set = parseInt(
                        response.data.is_unique_product_identifier_set || 0
                    );

                    this.Get_Account();
                    if (response.data.defaultWarehouse) {
                        this.Get_Products_By_Warehouse(
                            response.data.defaultWarehouse
                        );
                    }


                    this.isLoading = false;
                })
                .catch((error) => {
                    console.error("Error fetching data:", error);
                    this.isLoading = false;
                });
        },

        //------------- Submit Validation Create & Edit Customer
        Submit_Customer() {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.$refs.Create_Customer.validate().then((success) => {
                if (!success) {
                    NProgress.done();
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Create_Client();
                }
            });
        },
        //---------------------------------------- Create new Customer -------------------------------\\
        Create_Client() {
            axios
                .post("people", {
                    name: this.client.name,
                    type: "customer",
                    email: this.client.email,
                    phone: this.client.phone,
                    company_name: this.client.company_name,
                    country: this.client.country,
                    city: this.client.city,
                    address: this.client.address,
                    kata_number: this.client.kata_number,
                    tazkiraNo: this.client.TazkiraNumber,
                    previous_address: this.client.previousAddress,
                })
                .then((response) => {
                    NProgress.done();
                    this.makeToast(
                        "success",
                        this.$t("Create.TitleCustomer"),
                        this.$t("Success")
                    );
                    this.clients.push(response.data.people);

                    let lastCustomers = this.clients[this.clients.length - 1];
                    this.sale.client_id = lastCustomers["id"];
                    // this.Get_Client_Without_Paginate();
                    this.Get_Account();
                    this.$bvModal.hide("New_Customer");
                })
                .catch((error) => {
                    NProgress.done();
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                });
        },
        //------------------------------ New Model (create Customer) -------------------------------\\
        New_Client() {
            this.reset_Form_client();
            this.$bvModal.show("New_Customer");
        },
        //-------------------------------- reset Form -------------------------------\\
        reset_Form_client() {
            this.client = {
                id: "",
                name: "",
                email: "",
                phone: "",
                company_name: "",
                country: "",
                city: "",
                address: "",
                kata_number: "",
            };
        },
        //------------------------------------ Get Clients Without Paginate -------------------------\\
        Get_Client_Without_Paginate() {
            axios
                .get("get_clients_without_paginate")
                .then(({ data }) => (this.clients = data));
        },
    },

    //----------------------------- Created function-------------------
    created() {
        this.GetElements();
        this.Get_Drafts();
        Fire.$on("Event_Acount", () => {
            setTimeout(() => {
                this.$bvModal.hide("New_Account");
            }, 500);
        });

    },

    components: {
        VueTagsInput,
        barcode: VueBarcode,
    },
};
</script>
<style>
.symbol-button {
    background-color: #e9ecef; /* Match the input field background */
    color: #495057; /* Match text color */
    height: 100%; /* Ensure full height */
    padding: 0 10px; /* Adjust padding */
    font-size: 1rem; /* Match font size */
    display: flex;
    align-items: center;
    justify-content: center;
}

.total {
    font-weight: bold;
    font-size: 14px;
    /* text-transform: uppercase; */
    /* height: 50px; */
}

.contact img {
    width: 0.625em;
}
.custom-width {
    width: 130px;
}
.custom-header .header-image {
    width: 794px;
    height: 100px;
    object-fit: cover;
}
</style>
