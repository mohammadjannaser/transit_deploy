<template>
    <div class="main-content">
        <breadcumb :page="$t('AddSale')" :folder="$t('ListSales')" />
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
                                                :state="
                                                    getValidationState(
                                                        validationContext
                                                    )
                                                "
                                                aria-describedby="date-feedback"
                                                type="date"
                                                v-model="sale.date"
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
                                <!-- Customer -->
                                <b-col lg="4" md="4" sm="12" class="mb-3">
                                    <validation-provider
                                        name="Customer"
                                        :rules="{ required: true }"
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="$t('Customer') + ' ' + '*'"
                                            style="width: 100%"
                                        >
                                            <v-select
                                                class="pr-5"
                                                :class="{
                                                    'is-invalid':
                                                        !!errors.length,
                                                }"
                                                style="width: 100%"
                                                :state="
                                                    errors[0]
                                                        ? false
                                                        : valid
                                                        ? true
                                                        : null
                                                "
                                                v-model="sale.client_id"
                                                @input="Selected_Customer"
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t('Choose_Customer')
                                                "
                                                :options="
                                                    clients.map((client) => ({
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

                                                    <th
                                                        v-if="
                                                            is_averageCostVisible
                                                        "
                                                        scope="col"
                                                    >
                                                        {{ $t("AverageCost") }}
                                                    </th>
                                                    <!-- <th scope="col">Expire Date</th> -->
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
                                                    <!-- <th scope="col">{{ $t('Tax') }}</th> -->
                                                    <th scope="col">
                                                        {{ $t("SelectUnit") }}
                                                    </th>

                                                    <th scope="col">
                                                        {{ $t("SubTotal") }}
                                                    </th>

                                                    <th
                                                        v-if="
                                                            is_imei_sat &&
                                                            is_shasi_set
                                                        "
                                                        scope="col"
                                                    >
                                                        {{
                                                            $t("Imei/Serial No")
                                                        }}
                                                        <br />
                                                        {{
                                                            $t(
                                                                "Shasi_Engine_No"
                                                            )
                                                        }}
                                                    </th>

                                                    <th
                                                        v-else-if="is_imei_sat"
                                                        scope="col"
                                                    >
                                                        {{
                                                            $t("Imei/Serial No")
                                                        }}
                                                    </th>

                                                    <th
                                                        v-else-if="is_shasi_set"
                                                        scope="col"
                                                    >
                                                        {{
                                                            $t(
                                                                "Shasi_Engine_No"
                                                            )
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

                                                    <td
                                                        v-if="
                                                            is_averageCostVisible
                                                        "
                                                    >
                                                        <span
                                                            v-if="
                                                                !detail.is_service
                                                            "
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
                                                        <span
                                                            v-if="
                                                                detail.is_service
                                                            "
                                                            >N/D</span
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
                                                                    />
                                                                </div>
                                                            </div>
                                                        </fieldset>
                                                    </td>

                                                    <!-- <b-input-group style="width:110px;margin-left: 5px;">
                                <input type="text" class="form-control" v-model="detail.Net_price" @keyup="inputSale">

                              </b-input-group> -->
                                                    <td>
                                                        <span
                                                            v-if="
                                                                !detail.is_service
                                                            "
                                                            class="badge badge-outline-warning"
                                                            >{{ detail.stock }}
                                                            {{
                                                                detail.unitSale
                                                            }}</span
                                                        >
                                                        <span
                                                            v-if="
                                                                detail.is_service
                                                            "
                                                            >N/D</span
                                                        >
                                                    </td>
                                                    <td>
                                                        <div
                                                            class="quantity"
                                                            v-if="
                                                                !detail.is_service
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
                                                            v-if="
                                                                detail.is_imei &&
                                                                detail.quantity !==
                                                                    detail
                                                                        ?.imeis
                                                                        ?.length
                                                            "
                                                            >{{
                                                                detail?.imeis
                                                                    ?.length
                                                            }}
                                                            {{
                                                                $t(
                                                                    "imei_selected"
                                                                )
                                                            }}</span
                                                        >
                                                        <!-- <span
                                                            class="badge badge-success"
                                                            v-if="
                                                                detail.is_shasi &&
                                                                detail.quantity !==
                                                                    detail.shasi
                                                                        .length
                                                            "
                                                            >{{
                                                                detail.shasi
                                                                    .length
                                                            }}
                                                            {{
                                                                $t(
                                                                    "shasi_selected"
                                                                )
                                                            }}</span
                                                        > -->
                                                        <span
                                                            v-if="
                                                                detail.is_service
                                                            "
                                                            >N/D</span
                                                        >
                                                    </td>

                                                    <td>
                                                        <!-- :state="getValidationState(validationContext)" -->
                                                        <!-- Discount -->
                                                        <!-- <b-col lg="4" md="4" sm="12" class="mb-3"> -->
                                                        <!-- <validation-provider name="Discount" :rules="{ regex: /^\d*\.?\d*$/ }"
                                v-slot="validationContext"> -->
                                                        <b-form-group
                                                            style="
                                                                display: flex;
                                                                align-items: center;
                                                                width: 140px;
                                                            "
                                                            v-if="
                                                                !detail.is_service
                                                            "
                                                        >
                                                            <b-input-group
                                                                :append="
                                                                    currencies[
                                                                        detail
                                                                            .currentIndexPrice
                                                                    ].code
                                                                "
                                                            >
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
                                                            </b-input-group>
                                                            <!-- <b-form-invalid-feedback id="Discount-feedback">{{ validationContext.errors[0] -->
                                                            <!-- }}</b-form-invalid-feedback> -->
                                                        </b-form-group>
                                                        <!-- </validation-provider> -->
                                                        <!-- </b-col> -->
                                                        <span
                                                            v-if="
                                                                detail.is_service
                                                            "
                                                            >N/D</span
                                                        >
                                                    </td>

                                                    <!-- <td style="display:flex; align-items: center;">

                            {{ currencies[detail.currentIndexPrice].code }}


                            <b-input-group style="width:80px;margin-left: 5px;">
                              <input type="text" class="form-control" v-model.number="detail.DiscountNet"
                                @keyup="inputDiscount">

                            </b-input-group>

                          </td> -->
                                                    <!-- {{ formatNumber(detail.DiscountNet *
                            detail.quantity, 2) }}</td> -->
                                                    <!-- <td>{{ currencies[detail.currentIndexPrice].code }} {{ formatNumber(detail.taxe * detail.quantity, 2) }}</td> -->
                                                    <td>
                                                        <!-- Unit Sale -->
                                                        <validation-provider
                                                            v-if="
                                                                !detail.is_service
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
                                                            v-if="
                                                                detail.is_service
                                                            "
                                                            >N/D</span
                                                        >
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
                                                            is_imei_sat ||
                                                            is_shasi_set
                                                        "
                                                    >
                                                        <span
                                                            v-if="
                                                                detail.is_imei_sat ||
                                                                detail.is_shasi_set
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
                                                                !detail.is_imei_sat &&
                                                                is_imei_sat
                                                            "
                                                            class="badge badge-success"
                                                        >
                                                            IMEI Not Set to
                                                            Product
                                                        </span>
                                                        <span
                                                            v-if="
                                                                !detail.is_shasi_set &&
                                                                is_shasi_set
                                                            "
                                                            class="badge badge-success"
                                                        >
                                                            Shasi/Engine Not Set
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
                                            </tr>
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

                                            <tr v-if="is_billProfitVisible">
                                                <td class="bold">
                                                    {{ $t("BillProfit") }}
                                                </td>
                                                <td>
                                                    {{
                                                        currencies[
                                                            totalCurrencyId
                                                        ]?.code
                                                    }}
                                                    {{
                                                        parseFloat(
                                                            billProfit
                                                        ).toFixed(2)
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="bold">
                                                    {{
                                                        $t(
                                                            "CustomerPreviousDue"
                                                        )
                                                    }}
                                                </td>
                                                <td>
                                                    {{ previousDue || 0 }}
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
                                <b-col md="4">
                                    <validation-provider name="PaymentStatus">
                                        <b-form-group
                                            :label="$t('PaymentStatus')"
                                        >
                                            <v-select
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
                                <!-- Payment choice -->
                                <b-col
                                    md="4"
                                    v-if="payment.status == 'paid'"

                                >
                                    <validation-provider
                                        name="Payment choice"
                                        :rules="{
                                            required: !EditPaiementMode
                                                ? true
                                                : false,
                                        }"
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="
                                                $t('Money Account') +
                                                ' ( ' +
                                                (moneyAccount?.amount ?? 0) +
                                                ' )'
                                            "
                                        >
                                            <v-select
                                                :class="{
                                                    'is-invalid':
                                                        !!errors.length,
                                                }"
                                                :disabled="
                                                    EditPaiementMode
                                                        ? true
                                                        : false
                                                "
                                                :state="
                                                    errors[0]
                                                        ? false
                                                        : valid
                                                        ? true
                                                        : null
                                                "
                                                @input="SelectPayment"
                                                v-model="payment.account_id"
                                                :options="
                                                    moneyAccounts.map(
                                                        (account) => ({
                                                            label: account.name,
                                                            value: account.id,
                                                        })
                                                    )
                                                "
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t('PleaseSelect')
                                                "
                                            ></v-select>

                                            <b-form-invalid-feedback>{{
                                                errors[0]
                                            }}</b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>
                                <!-- Amount  -->
                                <b-col
                                    md="4"
                                    v-if="payment.status == 'paid'"

                                >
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
                                                    label="Amount"
                                                    :placeholder="$t('Amount')"
                                                    v-model.number="
                                                        payment.amount
                                                    "
                                                    @keyup="
                                                        Verified_paidAmount(
                                                            payment.amount
                                                        )
                                                    "
                                                    :state="
                                                        getValidationState(
                                                            validationContext
                                                        )
                                                    "
                                                    aria-describedby="Amount-feedback"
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

                                    <b-col lg="4" md="4" sm="12" class="mb-3" v-if="payment.status == 'paid'" >
                                    <validation-provider
                                        name="Account"
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="$t('Account') + ' ' + '*' +
                                                ' ( ' +
                                                (accountAllAmount ?? 0) +
                                                ' )'"
                                            style="width: 100%"
                                        >
                                            <v-select
                                                class="pr-5"
                                                :class="{
                                                    'is-invalid':
                                                        !!errors.length,
                                                }"
                                                style="width: 100%"
                                                :state="
                                                    errors[0]
                                                        ? false
                                                        : valid
                                                        ? true
                                                        : null
                                                "
                                                v-model="sale.account_id"
                                                @input="Selected_Account"
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t('Choose_Account')
                                                "
                                                :options="
                                                    accounts.map((account) => ({
                                                        label: account.name,
                                                        value: account.id,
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
                                                    @click="New_Account()"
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
                                <b-col
                                    md="4"
                                    v-if="payment.status == 'paid'"

                                >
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
                                            <b-input-group :append="accountCode">
                                                <b-form-input
                                                    label="Amount"
                                                    :placeholder="$t('Amount')"
                                                    v-model.number="
                                                        accountAmount
                                                    "
                                                    @keyup="
                                                        Verified_paidAmount(
                                                            accountAmount
                                                        )
                                                    "
                                                    :state="
                                                        getValidationState(
                                                            validationContext
                                                        )
                                                    "
                                                    aria-describedby="Amount-feedback"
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
                                                type="submit"
                                                :disabled="paymentProcessing"
                                                >{{
                                                    $t("Submit And Print")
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
                                                @click="printBillFun"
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
                                            >{{ $t("SaveـasـDraft") }}</b-button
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
                                    {{ $t("Customer") }}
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
                        <!-- Unit Price -->
                        <!-- <b-col lg="6" md="6" sm="12">
                            <validation-provider
                                name="Product Price"
                                :rules="{
                                    required: true,
                                    regex: /^\d*\.?\d*$/,
                                }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('ProductPrice') + ' ' + '*'"
                                    id="Price-input"
                                >
                                    <b-form-input
                                        label="Product Price"
                                        v-model="detail.Unit_price"
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="Price-feedback"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="Price-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col> -->

                        <!-- Tax Method -->
                        <!-- <b-col lg="6" md="6" sm="12">
                            <validation-provider
                                name="Tax Method"
                                :rules="{ required: true }"
                            >
                                <b-form-group
                                    slot-scope="{ valid, errors }"
                                    :label="$t('TaxMethod') + ' ' + '*'"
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
                                        v-model="detail.tax_method"
                                        :reduce="(label) => label.value"
                                        :placeholder="$t('Choose_Method')"
                                        :options="[
                                            { label: 'Exclusive', value: '1' },
                                            { label: 'Inclusive', value: '2' },
                                        ]"
                                    ></v-select>
                                    <b-form-invalid-feedback>{{
                                        errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col> -->

                        <!-- Tax Rate -->
                        <!-- <b-col lg="6" md="6" sm="12">
                            <validation-provider
                                name="Order Tax"
                                :rules="{
                                    required: true,
                                    regex: /^\d*\.?\d*$/,
                                }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('OrderTax') + ' ' + '*'"
                                >
                                    <b-input-group append="%">
                                        <b-form-input
                                            label="Order Tax"
                                            v-model="detail.tax_percent"
                                            :state="
                                                getValidationState(
                                                    validationContext
                                                )
                                            "
                                            aria-describedby="OrderTax-feedback"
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

                        <!-- Discount Method -->
                        <!-- <b-col lg="6" md="6" sm="12">
                            <validation-provider
                                name="Discount Method"
                                :rules="{ required: true }"
                            >
                                <b-form-group
                                    slot-scope="{ valid, errors }"
                                    :label="$t('Discount_Method') + ' ' + '*'"
                                >
                                    <v-select
                                        v-model="detail.discount_Method"
                                        :reduce="(label) => label.value"
                                        :placeholder="$t('Choose_Method')"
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
                                        :options="[
                                            { label: 'Percent %', value: '1' },
                                            { label: 'Fixed', value: '2' },
                                        ]"
                                    ></v-select>
                                    <b-form-invalid-feedback>{{
                                        errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col> -->

                        <!-- Discount Rate -->
                        <!-- <b-col lg="6" md="6" sm="12">
                            <validation-provider
                                name="Discount Rate"
                                :rules="{
                                    required: true,
                                    regex: /^\d*\.?\d*$/,
                                }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('Discount') + ' ' + '*'"
                                >
                                    <b-form-input
                                        label="Discount"
                                        v-model.number="detail.discount"
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="Discount-feedback"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="Discount-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col> -->

                        <!-- Unit Sale -->
                        <!-- <b-col lg="6" md="6" sm="12">
                            <validation-provider
                                name="Unit Sale"
                                :rules="{ required: true }"
                            >
                                <b-form-group
                                    slot-scope="{ valid, errors }"
                                    :label="$t('UnitSale') + ' ' + '*'"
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
                                        v-model="detail.sale_unit_id"
                                        :placeholder="$t('Choose_Unit_Sale')"
                                        :reduce="(label) => label.value"
                                        :options="
                                            units.map((units) => ({
                                                label: units.name,
                                                value: units.id,
                                            }))
                                        "
                                    />
                                    <b-form-invalid-feedback>{{
                                        errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col> -->
                        <b-col md="12 mb-1" v-show="detail.is_imei">
                            <div class="card o-hidden mb-4">
                                <div class="">
                                    <div class="table-responsive">
                                        <table
                                            id="user_table"
                                            class="table text-center"
                                        >
                                            <thead>
                                                <tr>
                                                    <th scope="col">#</th>
                                                    <th scope="col">
                                                        Imei/Serial No
                                                    </th>

                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr
                                                    v-for="(
                                                        imei, index
                                                    ) in imeis"
                                                    :key="imei.id"
                                                >
                                                    <th scope="row">
                                                        {{ index + 1 }}
                                                    </th>
                                                    <td>
                                                        {{ imei.imei_number }}
                                                    </td>
                                                    <td>
                                                        <i
                                                            class="i-Close-Window text-25 text-danger"
                                                            @click="
                                                                removeImei(
                                                                    index
                                                                )
                                                            "
                                                        ></i>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </b-col>

                        <!-- Imei or serial numbers -->
                        <b-col lg="12" md="12" sm="12" v-show="detail.is_imei">
                            <div id="autocomplete" class="autocomplete">
                                <input
                                    :placeholder="$t('Search Imei')"
                                    @input="
                                        (e) =>
                                            (search_input_imei = e.target.value)
                                    "
                                    @keyup="search_imei(search_input_imei)"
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
                                        v-for="product_fil in product_filter_imeis"
                                        class="autocomplete-result"
                                        @mousedown="
                                            SearchProductImei(product_fil)
                                        "
                                    >
                                        {{ getResultImei(product_fil) }}
                                    </li>
                                </ul>
                            </div>
                        </b-col>
                        <b-col md="12 mb-1" v-show="detail.is_shasi">
                            <div class="card o-hidden my-4">
                                <div class="">
                                    <div class="table-responsive">
                                        <table
                                            id="user_table"
                                            class="table text-center"
                                        >
                                            <thead>
                                                <tr>
                                                    <th scope="col">#</th>
                                                    <th scope="col">
                                                        Shasi No
                                                    </th>
                                                    <th scope="col">
                                                        Engine No
                                                    </th>

                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr
                                                    v-for="(
                                                        sha, index
                                                    ) in shasi"
                                                    :key="sha.id"
                                                >
                                                    <th scope="row">
                                                        {{ index + 1 }}
                                                    </th>
                                                    <td>
                                                        {{ sha.shasi_number }}
                                                    </td>
                                                    <td>
                                                        {{ sha.engine_number }}
                                                    </td>
                                                    <td>
                                                        <i
                                                            class="i-Close-Window text-25 text-danger"
                                                            @click="
                                                                removeShasi(
                                                                    index
                                                                )
                                                            "
                                                        ></i>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </b-col>

                        <!-- Shasi numbers -->
                        <b-col
                            lg="12"
                            md="12"
                            sm="12"
                            v-show="detail.is_shasi"
                            class="mb-4"
                        >
                            <div id="autocomplete" class="autocomplete">
                                <input
                                    :placeholder="$t('Search Shasi / Engine')"
                                    @input="
                                        (e) =>
                                            (search_input_shasi =
                                                e.target.value)
                                    "
                                    @keyup="search_shasi(search_input_shasi)"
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
                                        v-for="product_fil in product_filter_shasi"
                                        class="autocomplete-result"
                                        @mousedown="
                                            SearchProductShasi(product_fil)
                                        "
                                    >
                                        Shasi No ({{
                                            product_fil.shasi_number
                                        }}) Engine No (
                                        {{ product_fil.engine_number }})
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

        <validation-observer ref="Create_Customer">
            <b-modal hide-footer size="lg" id="New_Customer" :title="$t('Add')">
                <b-form @submit.prevent="Submit_Customer">
                    <b-row>
                        <!-- Customer Name -->
                        <b-col md="6" sm="12">
                            <validation-provider
                                name="Name Customer"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('CustomerName') + ' ' + '*'"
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
                                        :placeholder="$t('CustomerName')"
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

                        <!-- Customer Tax Number -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('Tax_Number')">
                                <b-form-input
                                    label="Tax Number"
                                    v-model="client.tax_number"
                                    :placeholder="$t('Tax_Number')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Customer Adress -->
                        <b-col md="12" sm="12">
                            <b-form-group :label="$t('Adress')">
                                <textarea
                                    label="Adress"
                                    class="form-control"
                                    rows="4"
                                    v-model="client.adresse"
                                    :placeholder="$t('Adress')"
                                ></textarea>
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
            <b-modal
                hide-footer
                size="lg"
                id="New_Account"
                :title="$t('Add')"
            >
                <b-form @submit.prevent="Submit_MoneyAccount">
                    <b-row>
                        <!--  MoneyAccount  name-->
                        <b-col md="12">
                            <validation-provider
                                name="account name"
                                :rules="{ required: true, min: 3 }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('AccountName') + ' ' + '*'"
                                >
                                    <b-form-input
                                        :placeholder="
                                            $t('Enter_Account_name')
                                        "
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

                        <!-- account -->
                        <b-col md="6">
                            <!-- <b-col md="6"> -->
                            <validation-provider
                                name="Amount"
                                :rules="{ required: true, max: 8 }"
                                v-slot="validationContext"
                            >
                                <!-- currencies[account.currency ?? 0].code -->
                                <b-form-group :label="$t('Amount') + ' ' + '*'">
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

                        <!-- v-model="" -->
                        <!-- class="mr-2" -->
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

        <!--persian  bill start here -->
        <b-modal
            v-if="bill_type == 3"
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
                        <div
                            style="
                                display: flex;
                                flex-direction: column;
                                text-align: left;
                            "
                        >
                            <span style="font-size: 14px; font-weight: 400">
                                <span style="font-size: 14px; font-weight: 700">
                                    {{ invoice_pos.sale.client_name }}
                                </span>
                                :اسم مشتری
                            </span>

                            <span style="font-size: 14px; font-weight: 400">
                                <span style="font-size: 14px; font-weight: 700">
                                    {{ hijri_date }}
                                </span>
                                :تاریخ
                            </span>
                            <span style="font-size: 14px; font-weight: 400">
                                <span style="font-size: 14px; font-weight: 700">
                                    {{ miladi_date }}
                                </span>
                                :تاریخ
                            </span>
                        </div>
                        <div
                            style="
                                display: flex;
                                justify-content: center;
                                align-items: center;
                            "
                        >
                            <div id="bar" v-show="pos_settings.show_barcode">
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

                        <div style="display: flex; flex-direction: column">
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
                                    {{ invoice_pos.setting.CompanyPhone }}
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
                                ادرس:
                                <span
                                    style="
                                        font-size: 14px;
                                        font-weight: 700;
                                        text-align: right;
                                        width: 200px;
                                        word-wrap: break-word;
                                        overflow-wrap: break-word;
                                        display: inline-block;
                                    "
                                >
                                    {{ invoice_pos.setting.CompanyAdress }}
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
                                ادرس:
                                <span
                                    style="
                                        font-size: 14px;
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
                                <br
                                    v-show="
                                        detail_invoice.is_imei &&
                                        detail_invoice.imeis !== null
                                    "
                                />

                                <span
                                    v-show="
                                        detail_invoice.is_imei &&
                                        detail_invoice.imeis !== null
                                    "
                                >
                                    {{ $t("IMEI_SN") }} :
                                    <span
                                        v-for="imei in detail_invoice.imeis"
                                        :key="imei.imei_number"
                                    >
                                        [{{ imei.imei_number }}]
                                    </span>
                                </span>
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
                                {{
                                    detail_invoice.total /
                                    detail_invoice.quantity
                                }}
                                {{
                                    currencies[detail_invoice.currentIndex].code
                                }}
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
                                {{
                                    currencies[detail_invoice.currentIndex].code
                                }}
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
                    <table
                        style="
                            width: auto; /* Adjusts width based on content */
                            margin-top: 20px;
                            border-collapse: collapse;
                            float: right;
                            table-layout: auto; /* Allows table to resize automatically */
                        "
                    >
                        <tr v-show="custom_bill_settings.show_net_total">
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
                                    parseFloat(invoice_pos.sale.shipping) +
                                    parseFloat(invoice_pos.sale.discount)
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
                                {{ invoice_pos.sale.discount }}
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
                                تخفیف
                            </td>
                        </tr>

                        <tr v-show="custom_bill_settings.show_bill_total">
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

                        <tr v-show="custom_bill_settings.show_bill_paid">
                            <td
                                style="
                                    border: 1px solid black;
                                    text-align: center;
                                    padding: 5px; /* Reduced padding for autofitting */
                                    white-space: nowrap; /* Prevent wrapping, if necessary */
                                "
                            >
                                {{ invoice_pos.sale.paid_amount }}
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
                                رسید
                            </td>
                        </tr>

                        <tr v-show="custom_bill_settings.show_current_remains">
                            <td
                                style="
                                    border: 1px solid black;
                                    text-align: center;
                                    padding: 5px; /* Reduced padding for autofitting */
                                    white-space: nowrap; /* Prevent wrapping, if necessary */
                                "
                            >
                                {{
                                    parseFloat(
                                        invoice_pos.sale.GrandTotal -
                                            invoice_pos.sale.paid_amount
                                    )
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
                                باقی فعلی
                            </td>
                        </tr>

                        <tr v-show="custom_bill_settings.show_previous_remains">
                            <td
                                style="
                                    border: 1px solid black;
                                    text-align: center;
                                    padding: 5px; /* Reduced padding for autofitting */
                                    white-space: nowrap; /* Prevent wrapping, if necessary */
                                "
                            >
                                {{ totalPreviousDue }}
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
                                باقی قبلی
                            </td>
                        </tr>

                        <tr v-show="custom_bill_settings.show_total_remains">
                            <td
                                style="
                                    border: 1px solid black;
                                    text-align: center;
                                    padding: 5px; /* Reduced padding for autofitting */
                                    white-space: nowrap; /* Prevent wrapping, if necessary */
                                "
                            >
                                {{ totalClientDue }}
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
                    </table>
                    <div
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
                    </div>
                    <p dir="rtl" v-if="custom_bill_settings.note_customer">
                        <span style="margin-right: 10px"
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
                                {{ invoice_pos.setting.CompanyName }}
                            </h1>
                            <p
                                style="
                                    font-size: 28px;
                                    font-weight: 800;
                                    line-height: 20.06px;
                                "
                            >
                                {{ invoice_pos.setting.footer }}
                            </p>
                        </div>
                        <img
                            class="logo"
                            width="140px"
                            :src="'/images/' + invoice_pos.setting.logo"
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
                                Phone Number:
                                <span
                                    style="font-size: 14px; font-weight: bold"
                                >
                                    {{ invoice_pos.setting.CompanyPhone }}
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
                                    {{ invoice_pos.setting.CompanyAdress }}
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
                            <div id="bar" v-show="pos_settings.show_barcode">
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
                            <span
                                v-show="custom_bill_settings.show_customer"
                                style="font-size: 14px; font-weight: 400"
                            >
                                Customer:
                                <span style="font-weight: 700">
                                    {{ invoice_pos.sale.client_name }}
                                </span>
                            </span>

                            <span style="font-size: 14px; font-weight: 400">
                                Date:
                                <span style="font-weight: 700">
                                    {{ miladi_date }}
                                </span>
                            </span>
                            <span style="font-size: 14px; font-weight: 400">
                                Date:
                                <span style="font-weight: 700">{{
                                    hijri_date
                                }}</span>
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
                                <br
                                    v-show="
                                        detail_invoice.is_imei &&
                                        detail_invoice.imeis !== null
                                    "
                                />
                                <span
                                    v-show="
                                        detail_invoice.is_imei &&
                                        detail_invoice.imeis !== null
                                    "
                                    >{{ $t("IMEI_SN") }}:
                                    <span v-for="imei in detail_invoice.imeis"
                                        >[{{ imei.imei_number }}]</span
                                    >
                                </span>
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
                                {{
                                    detail_invoice.total /
                                    detail_invoice.quantity
                                }}
                                {{
                                    currencies[detail_invoice.currentIndex].code
                                }}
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
                                Total : {{ saleAmountsTotal }}
                            </td>
                        </tr>
                    </table>
                    <table
                        style="
                            margin-top: 20px;
                            font-size: 12px;
                            border-collapse: collapse;
                            float: right;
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
                                {{
                                    parseFloat(invoice_pos.sale.GrandTotal) -
                                    parseFloat(invoice_pos.sale.shipping) +
                                    parseFloat(invoice_pos.sale.discount)
                                }}
                                {{ invoice_pos.sale.currency }}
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
                                {{ invoice_pos.sale.shipping }}
                                {{ invoice_pos.sale.currency }}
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
                                {{ invoice_pos.sale.discount }}
                                {{ invoice_pos.sale.currency }}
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
                                {{ invoice_pos.sale.GrandTotal }}
                                {{ invoice_pos.sale.currency }}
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
                                {{ invoice_pos.sale.paid_amount }}
                                {{ invoice_pos.sale.currency }}
                            </td>
                        </tr>
                        <tr v-show="custom_bill_settings.show_current_remains">
                            <td
                                style="
                                    border: 1px solid black;
                                    font-weight: 700;
                                    padding: 6px;
                                "
                            >
                                Current Due
                            </td>
                            <td style="border: 1px solid black; padding: 6px">
                                {{
                                    parseFloat(
                                        invoice_pos.sale.GrandTotal -
                                            invoice_pos.sale.paid_amount
                                    )
                                }}
                                {{ invoice_pos.sale.currency }}
                            </td>
                        </tr>
                        <tr v-show="custom_bill_settings.show_previous_remains">
                            <td
                                style="
                                    border: 1px solid black;
                                    font-weight: 700;
                                    padding: 6px;
                                "
                            >
                                Previous Due
                            </td>
                            <td style="border: 1px solid black; padding: 6px">
                                {{ totalPreviousDue }}
                            </td>
                        </tr>
                        <tr v-show="custom_bill_settings.show_total_remains">
                            <td
                                style="
                                    border: 1px solid black;
                                    font-weight: 700;
                                    padding: 6px;
                                "
                            >
                                Total Due
                            </td>
                            <td style="border: 1px solid black; padding: 6px">
                                {{ totalClientDue }}
                            </td>
                        </tr>
                    </table>

                    <div v-for="payment_pos in payments" class="d-flex my-1">
                        <span v-if="payment_pos.sale.notes">
                            {{ $t("Sale Note") }}:
                        </span>
                        <span v-if="payment_pos.sale.notes">
                            {{ payment_pos.sale.notes }}
                        </span>
                    </div>
                    <p v-if="custom_bill_settings.note_customer">
                        Note: {{ custom_bill_settings.note_customer }}
                    </p>
                </div>
            </div>

            <button @click="print_pos()" class="btn btn-outline-primary">
                <i class="i-Billing"></i>
                {{ $t("print") }}
            </button>
        </b-modal>
        <!-- details  bill -->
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
                    <div class="header">
                        <img
                            :src="'/images/' + invoice_pos.setting.logo"
                            width="60"
                            id="logo"
                        />
                        <div class="companies-bio">
                            <h1>
                                {{ invoice_pos.setting.CompanyName }}
                            </h1>
                            <h6>{{ invoice_pos.setting.footer }}</h6>
                        </div>
                    </div>
                    <!-- <br />
                            <br />
                            <br />
                            <br />
                            <br />
                            <br /> -->
                </template>
                <span class="clear_fixed"></span>
                <div class="main-container-content">
                    <main class="main">
                        <div class="client-bio">
                            <div class="info">
                                <!-- <h6>نمبر بیل : {{ invoice_pos.sale.Ref }}</h6> -->
                                <P>{{ miladi_date }}</P>
                                <P>{{ hijri_date }}</P>
                                <div
                                    id="bar"
                                    v-show="pos_settings.show_barcode"
                                >
                                    <barcode
                                        class="barcode"
                                        :format="barcodeFormat"
                                        :value="invoice_pos.sale.Ref"
                                        textmargin="0"
                                        fontoptions="bold"
                                        fontSize="15"
                                        height="25"
                                        width="1"
                                    >
                                    </barcode>
                                </div>
                            </div>

                            <div class="info-client">
                                <h1>معلومات مشتری</h1>
                                <p>
                                    <span>{{
                                        invoice_pos.sale.client_name
                                    }}</span>
                                    <img :src="'/icons/contact.png'" alt="" />
                                </p>
                                <p>
                                    <span>{{
                                        invoice_pos.sale.client_phone
                                    }}</span>
                                    <img :src="'/icons/phone.png'" alt="" />
                                </p>
                                <p>
                                    <span>{{
                                        invoice_pos.sale.client_address
                                    }}</span
                                    ><img :src="'/icons/location.png'" alt="" />
                                </p>
                            </div>
                        </div>
                        <table class="genral-bill-table">
                            <tr>
                                <th>قیمت مجموع</th>
                                <th>قیمت</th>
                                <th>واحد</th>
                                <th>تعداد</th>
                                <th>نام محصول</th>
                                <th>شماره</th>
                            </tr>

                            <!-- <tr></tr>
                                    <tr></tr>
                                    <tr></tr> -->
                            <tr
                                v-for="(
                                    detail_invoice, index
                                ) in invoice_pos.details"
                                :key="index"
                            >
                                <td style="text-align: right">
                                    {{ detail_invoice.total }}
                                    {{
                                        currencies[detail_invoice.currentIndex]
                                            .code
                                    }}
                                </td>
                                <td style="text-align: right">
                                    {{

                    detail_invoice.total /
                    detail_invoice.quantity,

                                    }}
                                    {{
                                        currencies[detail_invoice.currentIndex]
                                            .code
                                    }}
                                </td>
                                <td>{{ detail_invoice.unit_sale }}</td>
                                <td style="text-align: right">
                                    {{ detail_invoice.quantity }}
                                </td>
                                <!-- {{detail_invoice.unit_sale }} -->
                                <td style="text-align: right">
                                    {{ detail_invoice.name }}
                                    <br
                                        v-show="
                                            detail_invoice.is_imei &&
                                            detail_invoice.imeis !== null
                                        "
                                    />
                                    <span
                                        v-show="
                                            detail_invoice.is_imei &&
                                            detail_invoice.imeis !== null
                                        "
                                        >{{ $t("IMEI_SN") }} :

                                        <span
                                            v-for="imei in detail_invoice.imeis"
                                        >
                                            [{{ imei.imei_number }}]
                                        </span></span
                                    >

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

                    <!-- <div class="total-calculated-container left-report-container"> -->
                    <!-- <tr>
                                <div class="table-report-container">
                                    <div class="total-calculted-content">
                                        <p>جمله باقی</p>
                                        <p>
                                            {{
                                                parseFloat(totalPreviousDue) +
                                                parseFloat(this.currentDue)
                                            }}
                                        </p>
                                    </div>
                                    <div class="total-calculted-content">
                                        <p>باقی قبلی</p>
                                        <p>
                                            {{
                                                formatNumber(
                                                    totalPreviousDue,
                                                    2
                                                )
                                            }}
                                        </p>
                                    </div>
                                    <div class="total-calculted-content">
                                        <p>باقی فعلی</p>

                                        <p>
                                            {{
                                                parseFloat(
                                                    invoice_pos.sale
                                                        .GrandTotal -
                                                        invoice_pos.sale
                                                            .paid_amount
                                                ).toFixed(2)
                                            }}
                                            {{
                                                currencies[totalCurrencyId]
                                                    ?.code
                                            }}
                                        </p>
                                    </div>
                                    <div class="total-calculted-content">
                                        <p>رسید</p>
                                        <p>
                                            {{
                                                formatNumber(
                                                    invoice_pos.sale
                                                        .paid_amount,
                                                    2
                                                )
                                            }}

                                            {{
                                                currencies[totalCurrencyId]
                                                    ?.code
                                            }}
                                        </p>
                                    </div>
                                    <div class="total-calculted-content">
                                        <p>جمله</p>
                                        <p>
                                            {{
                                                formatNumber(
                                                    invoice_pos.sale.GrandTotal,
                                                    2
                                                )
                                            }}

{{
                                                currencies[totalCurrencyId]
                                                    ?.code
                                            }}
                                        </p>
                                    </div>
                                </div>
                            </tr> -->
                    <table style="border-collapse: collapse; width: 40%">
                        <!-- <tr>
                                    <th>مورد</th>
                                    <th>مقدار</th>
                                </tr> -->

                        <tr>
                            <td style="padding: 5px">
                                {{
                parseFloat(invoice_pos.sale.GrandTotal) - parseFloat(invoice_pos.sale.shipping)
                +
                parseFloat(invoice_pos.sale.discount),

                                }}
                                {{ currencies[totalCurrencyId]?.code }}
                            </td>
                            <td style="text-align: right; padding: 5px">
                                مجموع خالص اجناس
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 5px">
                                {{
                    invoice_pos.sale.shipping,

                                }}
                                {{ currencies[totalCurrencyId]?.code }}
                            </td>
                            <td style="text-align: right; padding: 5px">
                                کرایه راه
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 5px">
                                {{ invoice_pos.sale.discount }}
                                {{ currencies[totalCurrencyId]?.code }}
                            </td>
                            <td style="text-align: right; padding: 5px">
                                تخفیف
                            </td>
                        </tr>

                        <tr>
                            <td style="padding: 5px">
                                {{
                    invoice_pos.sale.GrandTotal,

                                }}
                                {{ currencies[totalCurrencyId]?.code }}
                            </td>
                            <td style="text-align: right; padding: 5px">
                                جمله
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 5px">
                                {{
                    invoice_pos.sale.paid_amount,

                                }}
                                {{ currencies[totalCurrencyId]?.code }}
                            </td>
                            <td style="text-align: right; padding: 5px">
                                رسید
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 5px">
                                {{
                                    parseFloat(
                                        invoice_pos.sale.GrandTotal -
                                            invoice_pos.sale.paid_amount
                                    )
                                }}
                                {{ currencies[totalCurrencyId]?.code }}
                            </td>
                            <td style="text-align: right; padding: 5px">
                                باقی فعلی
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 5px">
                                {{ totalPreviousDue }}
                            </td>
                            <td style="text-align: right">باقی قبلی</td>
                        </tr>
                        <tr>
                            <td style="padding: 5px">
                                {{ totalClientDue }}
                            </td>
                            <td style="text-align: right; padding: 5px">
                                جمله باقیات
                            </td>
                        </tr>
                    </table>
                </div>

                <span class="clear_fixed" id="bottom-item"></span>
                <div v-for="payment_pos in payments" class="text-right my-6">
                    <span v-if="payment_pos.sale.notes"> نوت: </span>
                    <span>
                        {{ payment_pos.sale.notes }}
                    </span>
                </div>
                <footer class="footer footer-container">
                    <template v-if="footerImageURL">
                        <div class="custom-header">
                            <img :src="footerImageURL" class="header-image" />
                        </div>
                    </template>
                    <template v-else>
                        <div class="footer-content">
                            <div class="notice">
                                <p>
                                    نوت:{{ custom_bill_settings.note_customer }}
                                </p>
                            </div>
                            <div class="contact">
                                <p>
                                    <span v-show="pos_settings.show_address">{{
                                        invoice_pos.setting.CompanyAdress
                                    }}</span>
                                    <img
                                        :src="'/icons/location.png'"
                                        alt="this picture may be contact image"
                                    />
                                </p>
                                <p>
                                    <span v-show="pos_settings.show_phone">{{
                                        invoice_pos.setting.CompanyPhone
                                    }}</span>
                                    <img
                                        :src="'/icons/phone.png'"
                                        alt="this picture may be phone image"
                                    />
                                </p>
                                <p>
                                    <span v-show="pos_settings.show_email">{{
                                        invoice_pos.setting.email
                                    }}</span
                                    ><img
                                        :src="'/icons/whatsapp.png'"
                                        alt="this picture may be location image"
                                    />
                                </p>
                            </div>
                        </div>
                    </template>
                </footer>
            </div>
            <button @click="print_pos()" class="btn btn-outline-primary">
                <i class="i-Billing"></i>
                {{ $t("print") }}
            </button>
        </b-modal>
        <!-- Modal Show Invoice POS-->
        <b-modal
            v-if="bill_type == 0"
            hide-footer
            size="sm"
            scrollable
            id="Show_invoice"
            :title="$t('Invoice_POS')"
        >
            <div id="invoice-POS">
                <div style="max-width: 400px; margin: 0px auto">
                    <div class="info">
                        <h2 class="text-center">
                            {{ invoice_pos.setting.CompanyName }}
                        </h2>

                        <p>
                            <span
                                >{{ $t("date") }} :
                                {{ miladi_date }}
                                <br
                            /></span>
                            <span
                                >{{ $t("date") }} : {{ hijri_date }} <br
                            /></span>
                            <span
                                v-show="
                                    pos_settings.show_address &&
                                    !invoice_pos.sale.city
                                "
                                >{{ $t("Adress") }} :
                                {{ invoice_pos.setting.CompanyAdress }}
                                <br
                            /></span>
                            <span
                                v-show="
                                    pos_settings.show_address &&
                                    invoice_pos.sale.city
                                "
                                >{{ $t("Adress") }} :
                                {{ invoice_pos.sale.city }}
                                <br
                            /></span>
                            <span v-show="pos_settings.show_email"
                                >{{ $t("Email") }} :
                                {{ invoice_pos.setting.email }} <br
                            /></span>
                            <span v-show="pos_settings.show_phone"
                                >{{ $t("Phone") }} :
                                {{ invoice_pos.setting.CompanyPhone }}
                                <br
                            /></span>
                            <span v-show="pos_settings.show_customer"
                                >{{ $t("Customer") }} :
                                {{ invoice_pos.sale.client_name }} <br
                            /></span>
                        </p>
                    </div>

                    <table>
                        <tbody>
                            <tr v-for="detail_invoice in invoice_pos.details">
                                <td colspan="3">
                                    {{ detail_invoice.name }}
                                    <br
                                        v-show="
                                            detail_invoice.is_imei &&
                                            detail_invoice.imeis !== null
                                        "
                                    />
                                    <span
                                        v-show="
                                            detail_invoice.is_imei &&
                                            detail_invoice.imeis !== null
                                        "
                                        >{{ $t("IMEI_SN") }} :
                                        <span
                                            v-for="imei in detail_invoice.imeis"
                                        >
                                            [{{ imei.imei_number }}]
                                        </span></span
                                    >
                                    <br />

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
                                        >{{ $t("ExpiryDate") }} :
                                        {{ detail_invoice.expiry_date }}</span
                                    >
                                    <br
                                        v-show="
                                            detail_invoice.is_manufacture_date &&
                                            detail_invoice.manufacture_date !==
                                                null
                                        "
                                    />
                                    <span
                                        style="text-align: left"
                                        v-show="
                                            detail_invoice.is_manufacture_date &&
                                            detail_invoice.manufacture_date !==
                                                null
                                        "
                                        >{{ $t("Manufacture Date") }} :
                                        {{
                                            detail_invoice.manufacture_date
                                        }}</span
                                    >

                                    <br
                                        v-show="
                                            detail_invoice.is_generic_name &&
                                            detail_invoice.generic_name !== null
                                        "
                                    />
                                    <span
                                        style="text-align: left"
                                        v-show="
                                            detail_invoice.is_generic_name &&
                                            detail_invoice.generic_name !== null
                                        "
                                        >{{ $t("Generic Name") }} :
                                        {{ detail_invoice.generic_name }}</span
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
                                    <span
                                        >{{
                                        detail_invoice.quantity,

                                        }}
                                        {{ detail_invoice.unit_sale }} x
                                        {{
                                        detail_invoice.total /
                                        detail_invoice.quantity,

                                        }}

                                        {{ detail_invoice.currency }}
                                    </span>
                                </td>
                                <td
                                    style="
                                        text-align: right;
                                        vertical-align: bottom;
                                    "
                                >
                                    {{ detail_invoice.total }}
                                </td>
                            </tr>

                            <tr
                                style="margin-top: 10px"
                                v-show="pos_settings.show_discount"
                            >
                                <td colspan="3" class="total">
                                    {{ $t("OrderTax") }}
                                </td>
                                <td style="text-align: right" class="total">
                                    {{ invoice_pos.sale.currency }}
                                    {{ invoice_pos.sale.taxe }}
                                    ({{ invoice_pos.sale.tax_rate }}
                                    %)
                                </td>
                            </tr>

                            <tr
                                style="margin-top: 10px"
                                v-show="pos_settings.show_discount"
                            >
                                <td colspan="3" class="total">
                                    {{ $t("Discount") }}
                                </td>
                                <td style="text-align: right" class="total">
                                    {{ invoice_pos.sale.currency }}
                                    {{ invoice_pos.sale.discount }}
                                </td>
                            </tr>

                            <tr
                                style="margin-top: 10px"
                                v-show="pos_settings.show_discount"
                            >
                                <td colspan="3" class="total">
                                    {{ $t("Shipping") }}
                                </td>
                                <td style="text-align: right" class="total">
                                    {{ invoice_pos.sale.currency }}
                                    {{ invoice_pos.sale.shipping }}
                                </td>
                            </tr>

                            <tr style="margin-top: 10px">
                                <td colspan="3" class="total">
                                    {{ $t("Total") }}
                                </td>
                                <td style="text-align: right" class="total">
                                    {{ invoice_pos.sale.currency }}
                                    {{ invoice_pos.sale.GrandTotal }}
                                </td>
                            </tr>

                            <tr
                                v-show="
                                    invoice_pos.sale.paid_amount <
                                    invoice_pos.sale.GrandTotal
                                "
                            >
                                <td colspan="3" class="total">
                                    {{ $t("Paid") }}
                                </td>
                                <td style="text-align: right" class="total">
                                    {{ invoice_pos.sale.currency }}
                                    {{ invoice_pos.sale.paid_amount }}
                                </td>
                            </tr>

                            <tr
                                v-show="
                                    invoice_pos.sale.paid_amount <
                                    invoice_pos.sale.GrandTotal
                                "
                            >
                                <td colspan="3" class="total">
                                    {{ $t("Due") }}
                                </td>
                                <td style="text-align: right" class="total">
                                    {{ invoice_pos.sale.currency }}
                                    {{
                                        parseFloat(
                                            invoice_pos.sale.GrandTotal -
                                                invoice_pos.sale.paid_amount
                                        ).toFixed(2)
                                    }}
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <table
                        class="change mt-3"
                        style="font-size: 10px"
                        v-show="invoice_pos.sale.paid_amount > 0"
                    >
                        <thead>
                            <tr style="background: #eee">
                                <th style="text-align: left" colspan="1">
                                    {{ $t("PayeBy") }}:
                                </th>
                                <th style="text-align: center" colspan="2">
                                    {{ $t("Amount") }}:
                                </th>
                                <th style="text-align: right" colspan="1">
                                    {{ $t("Change") }}:
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr v-for="payment_pos in payments">
                                <td style="text-align: left" colspan="1">
                                    {{ payment_pos.Reglement }}
                                </td>
                                <td style="text-align: center" colspan="2">
                                    {{ payment_pos.montant }}
                                    {{ payment_pos.money_account.code }}
                                </td>
                                <td style="text-align: right" colspan="1">
                                    {{ payment_pos.exchange_amount }}
                                    {{ payment_pos.exchange_account.code }}
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div id="legalcopy" class="ml-2">
                        <p class="legal" v-show="pos_settings.show_note">
                            <strong>{{ pos_settings.note_customer }}</strong>
                        </p>
                        <div id="bar" v-show="pos_settings.show_barcode">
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
    </div>
</template>

<script>
import { mapActions, mapGetters } from "vuex";
import NProgress from "nprogress";
import VueTagsInput from "@johmun/vue-tags-input";
import { loadStripe } from "@stripe/stripe-js";

export default {
    metaInfo: {
        title: "Create Sale",
    },
    data() {
        return {
            bill_type: 0,
            headerImageURL: null,
            footerImageURL: null,
            currentDue: 0,
            custom_bill_settings: {},
            totalPreviousDue: 0,
            focused: false,
            checkingData: [],
            timer: null,
            previousDue: "",
            search_input: "",
            search_input_shasi: "",
            search_input_imei: "",
            current_product_id: "",
            product_filter: [],
            product_filter_shasi: [],
            product_filter_imeis: [],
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
            imeis: [],
            shasi: [],
            products: [],
            is_averageCostVisible: 0,
            is_billProfitVisible: 0,
            is_negative_warehouse: 1,
            exchangeMoneyAccounts: [],
            exchangeMoneyAccount: {},
            is_imei_sat: false,
            is_shasi_set: false,
            is_service: false,
            details: [],
            detail: {},


            invoice_pos: {
                sale: {
                    Ref: "",
                    client_name: "",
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
            },
            sale: {
                id: "",
                date: new Date().toISOString().slice(0, 10),
                statut: "completed",
                notes: "",
                client_id: '',
                warehouse_id: "",
                account_id: "",
                tax_rate: 0,
                TaxNet: 0,
                customeBillNumber: "",
                shipping: 0,
                discountNet: 0,
                discount: 0,
            },
            discountSymbol: "%",
            timer: null,

            jalaali: require("jalaali-js"),
            hijri_date: "",
            miladi_date: "",
            billProfit: 0,
            pos_settings: {},
            printBill: true,
            sales: [],

// drafs issue
drafts: [],


            //-----------------------------
            moneyAccounts: [],
            moneyAccount: {},
            currencies: [],
            status: "pending",

            payment: {
                status: "pending",
                Reglement: "Cash",
                amount: "",
                received_amount: "",
                account_id: "",
            },
            currentCurrencyIndex: 0,
            notes: "",
            date: new Date().toISOString().slice(0, 10),
            account: {
                id: "",
                name: "",
                amount: "",
                currency: 1,
                currency_id: "",
            },
            accounts: [],
            customerAccount: {},
            accountCode:'',
            accountAmount:'',
            accountId:'',
            accountAllAmount:'',
            due: 0,
            fromCurrencyAmmount: 0,
            toCurrencyAmmount: 0,
            totalCurrencyId: 0,
            generalCurrencyId: 1,
            generalCurrencyRate: 1,
            total: 0,
            rateCurrency: 0,
            currId: 0,
            GrandTotal: 0,

            //------------------------------------
            average_total_bill: 0,


            units: [],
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
                sale_unit_id: "",
                fix_stock: "",
                fix_price: "",
                unitSale: "",
                Net_price: "",
                Unit_price: "",
                currentIndexPrice: "",
                currentIndex: "",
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
                tax_percent: "",
                tax_method: "",
                product_variant_id: "",
                price_currency_id: 1,
                fixed_currency_index: 1,

                currency_id: 1,
                is_imei: "",
                is_shasi: "",
                imei_number: "",
                shasi_number: "",
                engine_number: "",
            },
            client: {
                id: "",
                name: "",
                code: "",
                email: "",
                phone: "",
                country: "",
                tax_number: "",
                city: "",
                adresse: "",
            },
        };
    },

    computed: {
        ...mapGetters(["currentUser"]),
    },

    methods: {
        handleChangeCurrency() {
            // [this.account.currentCurrencyIndex]
            const index = this.currencies.findIndex(
                (currency) => currency.id === this.account.currency
            );
            this.currentCurrencyIndex = index;
            // Now 'index' contains the index of the currency, or -1 if not found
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
        //------------------------------ Modal (create Currency) -------------------------------\\
        New_Account() {
            this.reset_Account_Form();
            this.$bvModal.show("New_Account");
        },
        //----------------------------------Create new currency ----------------\\
        Create_Account() {
            this.SubmitProcessing = true;
            axios
                .post("customerAccounts", {
                    name: this.account.name,
                    amount: this.account.amount,
                    currency_id: this.account.currency,
                    client_id: this.sale.client_id
                })
                .then((response) => {
                    this.SubmitProcessing = false;
                    Fire.$emit("Event_Acount");
                    this.Get_Account()

                    this.makeToast(
                        "success",
                        this.$t("Create.TitleAccount"),
                        this.$t("Success")
                    );
                })
                .catch((error) => {
                    this.SubmitProcessing = false;

                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                });
        },
        Selected_PaymentStatus(value) {
           this.status = value;
        },
        //--------------------------- reset Form ----------------\\

        reset_Account_Form() {
            this.account = {
                id: "",
                name: "",
                amount: "",
            };
        },
        Selected_Account(index) {
            this.customerAccount =
                this.accounts[
                    this.accounts.findIndex((i) => i.id === index)
                ];

            this.accountCode = this.customerAccount.currency.code;
            this.accountId = this.customerAccount.id;
            this.accountAllAmount = this.customerAccount.amount;
            this.accountAmount =
                (this.payment.origin_payment * this.customerAccount.currency.rate) /
                this.generalCurrencyRate;
            this.due =
                (this.payment.origin_payment * this.customerAccount.currency.rate) /
                this.generalCurrencyRate;

            console.log(this.customerAccount);
            console.log("ori", this.payment.origin_payment);
        },

        SelectPayment(index) {
            this.moneyAccount =
                this.moneyAccounts[
                    this.moneyAccounts.findIndex((i) => i.id === index)
                ];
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



        toggleDiscount() {
            // Toggle between '%' and 'AFG'
            this.discountSymbol =
                this.discountSymbol === "%"
                    ? `${this.currencies[this.totalCurrencyId]?.code}`
                    : "%";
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
            // console.log(this.moneyAccount.rate, this.facture.account_id , this.facture , this.moneyAccounts)
            this.toCurrencyAmmount =
                (this.fromCurrencyAmmount / this.moneyAccount.rate) *
                account[0].rate;
            this.payment.montant = this.toCurrencyAmmount;
        },

        changeTheGeneralCurrency(previousCurrencyId) {
            this.totalCurrencyId =
                (this.totalCurrencyId + 1) % this.currencies.length;
            this.sale.discount =
                (this.sale.discount /
                    this.currencies[previousCurrencyId].rate) *
                this.currencies[this.totalCurrencyId].rate;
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
            if (
                this.payment.status == 'paid'
            ) {

                console.log('is paid','ok');
                console.log(this.payment);
                var payment_amount = parseFloat(this.GrandTotal).toFixed(2);
                // this.payment.origin_payment=payment_amount;
                this.payment.amount = payment_amount;
            }
        },


        inputDiscount() {
            // console.log(this.details[index].subtotal, this.details[index].discount,this.details[index].quantity)
            // this.details[index].subtotal = this.details[index].subtotal - (this.details[index].DiscountNet * this.details[index].quantity);
            this.Calcul_Total();
        },
        printBillFun() {
            this.printBill = false;
            this.Create_Sale();
        },

        inputSale() {
            this.Update_Detail();
        },

        swapCurrency(previousCurrencyId, i) {
            console.log(previousCurrencyId);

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

            this.details[i].average_cost =
                (this.details[i].average_cost /
                    this.currencies[previousCurrencyId].rate) *
                this.currencies[this.details[i].currentIndexPrice].rate;

            this.Update_Detail();
        },

        handleChange(units, detailId, selectedUnitId) {
            // console.log(units, detailId, selectedUnitId)
            // console.log(this.rateCurrency)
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

                            //this.details[i].Net_price =
                            // this.details[i].fix_price /
                            // parseInt(selectedUnit.operator_value);

                            // this is for average cost
                            //    this.details[i].average_cost =
                            //        this.details[i].fixed_average_cost /
                            //        parseInt(selectedUnit.operator_value);
                            this.Update_Detail();
                        }
                    }
                }

                // Net_price
                // :
                // 15
                // Unit_price
                // :
                // 15

                // fix_price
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

        // ------------------------------------Draft Bill ------------------------------------------
        async saveDraft() {
            if (this.verifiedForm()) {
                const data = {
                    date: this.sale.date,
                    client_id: this.sale.client_id,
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
                    this.sale.client_id = response.data.data.client_id;
                    this.sale.warehouse_id = response.data.data.warehouse_id;
                    this.sale.statut = response.data.data.statut;
                    this.sale.customeBillNumber =
                        response.data.data.customeBillNumber;
                    this.sale.notes = response.data.data.notes;
                    this.sale.tax_rate = response.data.data.tax_rate || 0;
                    this.sale.TaxNet = response.data.data.TaxNet || 0;
                    this.sale.discount = response.data.data.discount || 0;
                    this.sale.shipping = response.data.data.shipping || 0;
                    this.GrandTotal = response.data.data.GrandTotal;
                    this.due = response.data.data.GrandTotal;
                    this.moneyAccount = response.data.data.account;
                    this.generalCurrencyId =
                        response.data.data.generalCurrencyId;
                    this.details = response.data.data.details;
                    this.payment = response.data.data.payment;
                    this.billProfit = response.data.data.billProfit;

                    this.payment.exchangeMoneyAccount_id =
                        response.data.data.exchangeMoneyAccount_id;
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
            this.Get_Customer_previous_due();
            this.Get_Account();

            setTimeout(() => {
                this.isLoading = false;
            }, 1000);
        },
        //------------------------------ Show Reports -------------------------\\
        Get_Customer_previous_due() {
            axios
                .get("get_customer_previous_due/" + this.sale.client_id)
                .then((response) => {
                    this.previousDue = response.data.total_client_due;
                })
                .catch((response) => {});
            console.log(this.previousDue);
        },
        Get_Account() {
            axios
                .get("specificCustomerAccounts/" + this.sale.client_id)
                .then((response) => {
                    this.accounts = response.data.data;
                })
                .catch((response) => {});
            console.log(this.accounts);
        },
        //---------------------- Event Select Payment Method ------------------------------\\

        // SelectPayment(value) {
        //     if (value == "credit card") {
        //         setTimeout(() => {
        //             this.loadStripe_payment();
        //         }, 500);
        //     }
        // },



        //---------- keyup paid Amount

        Verified_paidAmount() {


            if (isNaN(this.payment.montant)) {
                this.payment.montant = 0;
            }

        },

        //---------- keyup Received Amount

        Verified_Received_Amount() {
            if (this.payment.status == 'paid') {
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
                }
                //  else if (this.payment.amount > this.payment.received_amount) {
                //     this.makeToast(
                //         "warning",
                //         this.$t(
                //             "Paying_amount_is_greater_than_Received_amount"
                //         ),
                //         this.$t("Warning")
                //     );
                //     this.payment.received_amount = 0;
                // } else if (this.payment.amount > this.GrandTotal) {
                //     this.makeToast(
                //         "warning",
                //         this.$t("Paying_amount_is_greater_than_Grand_Total"),
                //         this.$t("Warning")
                //     );
                //     this.payment.amount = 0;
                // }
                else {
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
            this.imeis = [];
            this.shasi = [];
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
            this.detail.is_imei = detail.is_imei;
            this.detail.is_shasi = detail.is_shasi;
            this.detail.imei_number = detail.imei_number;
            this.imeis = detail.imeis;
            this.shasi = detail.shasi;
            this.current_product_id = detail.product_id;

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
                    //         if (this.units[k].id == this.detail.sale_unit_id) {
                    //             if (this.units[k].operator == "/") {
                    //                 this.details[i].stock =
                    //                     this.detail.fix_stock *
                    //                     this.units[k].operator_value;
                    //                 this.details[i].unitSale =
                    //                     this.units[k].ShortName;
                    //             } else {
                    //                 this.details[i].stock =
                    //                     this.detail.fix_stock /
                    //                     this.units[k].operator_value;
                    //                 this.details[i].unitSale =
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
                    //     // this.details[i].detail_id,this.details[i].sale_unit_id);

                    //     this.details[i].Unit_price = this.detail.Unit_price;
                    //     this.details[i].tax_percent = this.detail.tax_percent;
                    //     this.details[i].tax_method = this.detail.tax_method;
                    //     this.details[i].discount_Method =
                    //         this.detail.discount_Method;
                    //     this.details[i].discount = this.detail.discount;
                    //     this.details[i].sale_unit_id = this.detail.sale_unit_id;
                    this.details[i].imei_number = this.detail.imei_number;
                    this.details[i].imeis = this.detail.imeis;
                    this.details[i].shasi = this.detail.shasi;

                    //     if (this.details[i].discount_Method == "2") {
                    //         //Fixed
                    //         this.details[i].DiscountNet = this.details[i].discount;
                    //     } else {
                    //         //Percentage %
                    //         this.details[i].DiscountNet = parseFloat(
                    //             (this.details[i].Unit_price *
                    //                 this.details[i].discount) /
                    //                 100
                    //         );
                    //     }

                    //     if (this.details[i].tax_method == "1") {
                    //         //Exclusive
                    //         this.details[i].Net_price = this.formatNumber(
                    //             parseFloat(
                    //                 this.details[i].Unit_price -
                    //                     this.details[i].DiscountNet
                    //             ),
                    //             3
                    //         );

                    //         this.details[i].taxe = parseFloat(
                    //             (this.details[i].tax_percent *
                    //                 (this.details[i].Unit_price -
                    //                     this.details[i].DiscountNet)) /
                    //                 100
                    //         );
                    //     } else {
                    //         //Inclusive
                    //         this.details[i].Net_price = this.formatNumber(
                    //             parseFloat(
                    //                 (this.details[i].Unit_price -
                    //                     this.details[i].DiscountNet) /
                    //                     (this.details[i].tax_percent / 100 + 1)
                    //             ),
                    //             3
                    //         );

                    //         this.details[i].taxe = parseFloat(
                    //             this.details[i].Unit_price -
                    //                 this.details[i].Net_price -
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
                this.sale.warehouse_id != "" &&
                this.sale.warehouse_id != null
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

        // search_input_imei
        // search imei
        search_imei() {
            // if (this.timer) {
            //     clearTimeout(this.timer);
            //     this.timer = null;
            // }

            // if (this.search_input_imei.length < 1) {
            //     return (this.product_filter = []);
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

            // if (this.search_input_imei.length < 1) {
            //     return (this.product_filter = []);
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
        //------------------------- get Result Value Search Product

        getResultValue(result) {
            const brandDisplay = result.brand ? `(${result.brand})` : "";
            return `${result.code} (${result.name}) ${brandDisplay}`;
        },

        getResultImei(result) {
            return result.imei_number;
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
                this.product.brand = result.brand.name;
                this.product.stock = result.qte_sale;
                this.product.fix_stock = result.qte;
                // this.product.fix_stock = result.qte;
                // if (result.qte_sale < 1) {
                //     this.product.quantity =
                //     result.qte_sale;
                // } else {
                this.product.quantity = 1;
                // }
                this.product.product_variant_id = result.product_variant_id;
                if (result.is_service) {
                    this.Get_Product_Service(result.id);
                } else {
                    this.Get_Product_Details(result.id);
                }
            }

            this.search_input = "";
            this.$refs.product_autocomplete.value = "";
            this.product_filter = [];
        },

        getImeiForSale(input) {
            NProgress.start();
            NProgress.set(0.1);

            axios
                .get("get_imei_for_sale", {
                    params: {
                        imei: input,
                        product_id: this.current_product_id,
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
                .get("get_shasi_for_sale", {
                    params: {
                        shasi: input,
                        product_id: this.current_product_id,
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
        // SearchProductImei(result){

        //         this.Get_Product_Details(result.id);

        //     this.search_input = "";
        //     this.$refs.product_autocomplete.value = "";
        //     this.product_filter = [];

        // },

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
                    this.products = products.concat(services);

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

            if (this.product.is_imei || this.product.is_shasi) {
                this.Modal_Updat_Detail(this.product);
            }
        },

        //-----------------------------------Verified QTY ------------------------------\\
        Verified_Qty() {
            this.$forceUpdate();
            this.Calcul_Total();
        },

        //-----------------------------------increment QTY ------------------------------\\

        increment(detail, id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].detail_id == id) {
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
                if (this.details[i].detail_id == id) {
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
                var tax = this.details[i].taxe * this.details[i].quantity;
                this.details[i].subtotal = parseFloat(
                    this.details[i].quantity * this.details[i].Net_price + tax
                );

                // Calculate averageCost
                this.details[i].average_cost_total = parseFloat(
                    this.details[i].quantity * this.details[i].average_cost
                );

                this.details[i].subtotal = parseFloat(
                    this.details[i].subtotal -
                        this.details[i].DiscountNet * this.details[i].quantity
                );

                this.details[i].average_cost_total = parseFloat(
                    this.details[i].average_cost_total -
                        this.details[i].DiscountNet * this.details[i].quantity
                );

                // Update total with currency rates
                this.total = parseFloat(
                    this.total +
                        (this.details[i].subtotal /
                            this.currencies[this.details[i].currentIndexPrice]
                                .rate) *
                            this.currencies[this.totalCurrencyId].rate
                );

                this.average_total_bill = parseFloat(
                    this.average_total_bill +
                        (this.details[i].average_cost_total /
                            this.currencies[this.details[i].currentIndexPrice]
                                .rate) *
                            this.currencies[this.totalCurrencyId].rate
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

                this.payment.origin_payment = this.GrandTotal;
                this.due = this.GrandTotal;
                this.billProfit = this.GrandTotal - this.average_total_bill;

                var grand_total = parseFloat(this.GrandTotal).toFixed(2);
                this.GrandTotal = parseFloat(grand_total);

                this.moneyAccount = this.moneyAccounts.find(
                    (account) => account.currency_id === this.generalCurrencyId
                );
                this.payment.account_id = this.moneyAccount["id"];



                // if (
                //     this.this.payment.status == 'paid'
                // ) {
                    this.payment.amount = this.GrandTotal;
                // }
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
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get("sales_print_invoice/" + id)
                .then((response) => {
                    console.log(response.data);

                    this.invoice_pos = response.data;
                    this.payments = response.data.payments;
                    this.custom_bill_settings =
                        response.data.custom_bill_settings;
                    this.currentDue = response.data.sale.currentDue;
                    this.totalPreviousDue = response.data.total_previous_due;
                    this.totalClientDue = response.data.total_client_due;
                    this.saleAmountsTotal = response.data.saleAmountsTotal;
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
                    this.miladi_date = date.toLocaleString("en-US", options);
                    this.pos_settings = response.data.pos_settings;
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
                        client_id: this.sale.client_id,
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
                        .post("sales", {
                            date: this.sale.date,
                            client_id: this.sale.client_id,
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
                            discountNet: this.sale.discountNet
                                ? this.sale.discountNet
                                : 0,
                            shipping: this.sale.shipping
                                ? this.sale.shipping
                                : 0,
                            GrandTotal: this.GrandTotal,
                            account: this.moneyAccount,
                            customer_account: this.customerAccount,
                            statement_amount: this.accountAmount,
                            generalCurrencyId: this.generalCurrencyId,
                            details: this.details,
                            payment: this.payment,
                            billProfit: this.billProfit,
                            amount: parseFloat(this.payment.amount).toFixed(2),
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
                            if (response.data.success === true) {
                                if (this.printBill) {
                                    this.Invoice_POS(response.data.id);
                                    setTimeout(() => {
                                        this.$router.push({
                                            name: "index_sales",
                                        });
                                    }, 2000);
                                }
                                NProgress.done();
                                this.paymentProcessing = false;
                                if (!this.printBill) {
                                    this.$router.push({ name: "index_sales" });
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

                    this.product.discount = 0;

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

                    // this.details[i].average_cost = this.handleChange( this.details[i].currentUnits,
                    //     this.details[i].detail_id,this.details[i].sale_unit_id);
                    let detail_id = 0;
                    if (this.details.length > 0) {
                        // this.Last_Detail_id();
                        detail_id = this.details.length + 1;
                    } else if (this.details.length === 0) {
                        detail_id = 1;
                    }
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
                    this.product.currency_id = response.data.currency_id;
                    this.product.price_currency_id =
                        response.data.price_currency_id;
                    this.product.currentUnits = response.data.units;
                    this.product.currentIndexPrice =
                        response.data.currentIndexPrice;
                    this.product.is_imei_sat = response.data.is_imei_sat;
                    this.product.is_shasi_set = response.data.is_shasi_set;
                    this.product.fixed_currency_index =
                        response.data.currentIndexPrice;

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

        Get_Product_Service(serviceId) {
            axios.get(`serviceProducts/${serviceId}`).then((response) => {
                console.log(response.data.data);

                this.product.discount = 0;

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

                // this.details[i].average_cost = this.handleChange( this.details[i].currentUnits,
                //     this.details[i].detail_id,this.details[i].sale_unit_id);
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

        //---------------------------------------Get Elements ------------------------------\\
        GetElements() {
            axios
                .get("sales/create")
                .then((response) => {
                    this.bill_type = response.data?.systemBill?.bill_type || 0;

                    // Check if header_image exists in the response
                    if (response.data.systemBill.header_image) {
                        this.headerImageURL =
                            "/images/headers/" +
                            response.data.systemBill.header_image;
                    } else {
                        this.headerImageURL = null;
                    }

                    // Check if footer_image exists in the response
                    if (response.data.systemBill.footer_image) {
                        this.footerImageURL =
                            "/images/footers/" +
                            response.data.systemBill.footer_image;
                    } else {
                        this.footerImageURL = null; // or any default image URL
                    }
                    this.moneyAccounts = response.data.moneyAccounts;
                    this.currencies = response.data.currencies;
                    this.generalCurrencyId = response.data.currency_id;
                    this.currencies.forEach((currency, i) => {
                        if (currency.id === this.generalCurrencyId) {
                            this.totalCurrencyId = i; // Assign the index if currency is found
                        }
                    });
                    this.clients = response.data.clients;

                    this.warehouses = response.data.warehouses;
                    // this.is_imei_sat = response.data.is_imei_sat;
                    this.is_imei_sat = parseInt(response.data.is_imei_sat);
                    this.is_shasi_set = parseInt(response.data.is_shasi_set);

                    this.is_averageCostVisible =
                        response.data.is_averageCostVisible;
                    this.is_billProfitVisible =
                        response.data.is_billProfitVisible;
                    this.is_negative_warehouse =
                        response.data.is_negative_warehouse;
                    this.stripe_key = response.data.stripe_key;
                    this.sale.warehouse_id = response.data.defaultWarehouse;
                    this.sale.client_id = response.data.defaultClient;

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
                .post("clients", {
                    name: this.client.name,
                    email: this.client.email,
                    phone: this.client.phone,
                    tax_number: this.client.tax_number,
                    country: this.client.country,
                    city: this.client.city,
                    adresse: this.client.adresse,
                })
                .then((response) => {
                    NProgress.done();
                    this.makeToast(
                        "success",
                        this.$t("Create.TitleCustomer"),
                        this.$t("Success")
                    );
                    this.clients.push(response.data.client);

                    let lastCustomers = this.clients[this.clients.length - 1];
                    this.sale.client_id = lastCustomers["id"];
                    this.Get_Client_Without_Paginate();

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
                tax_number: "",
                country: "",
                city: "",
                adresse: "",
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

    components: { VueTagsInput },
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
