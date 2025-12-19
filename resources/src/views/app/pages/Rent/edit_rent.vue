<template>
    <div class="main-content">
        <breadcumb :page="$t('edit_rent')" :folder="$t('AllRents')" />
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <validation-observer ref="edit_sale" v-if="!isLoading">
            <b-form @submit.prevent="Submit_Quotation">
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
                                            :label="$t('from_date') + ' ' + '*'"
                                        >
                                            <b-form-input
                                                :state="
                                                    getValidationState(
                                                        validationContext
                                                    )
                                                "
                                                aria-describedby="date-feedback"
                                                type="date"
                                                v-model="rent.date"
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
                                <!-- date  -->
                                <b-col lg="3" md="3" sm="12" class="mb-3">
                                    <validation-provider
                                        name="date"
                                        :rules="{ required: true }"
                                        v-slot="validationContext"
                                    >
                                        <b-form-group
                                            :label="$t('to_date') + ' ' + '*'"
                                        >
                                            <b-form-input
                                                :state="
                                                    getValidationState(
                                                        validationContext
                                                    )
                                                "
                                                aria-describedby="date-feedback"
                                                type="date"
                                                v-model="rent.to_date"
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
                                <b-col lg="3" md="3" sm="12" class="mb-3">
                                    <validation-provider
                                        name="Customer"
                                        :rules="{ required: true }"
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="$t('Customer') + ' ' + '*'"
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
                                                v-model="rent.client_id"
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t('Choose_Customer')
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
                                                @input="Selected_Warehouse"
                                                v-model="rent.warehouse_id"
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
                                                        {{ $t("SelectUnit") }}
                                                    </th>

                                                    <th scope="col">
                                                        {{ $t("Rent_Amount") }}
                                                    </th>
                                                    <th scope="col">
                                                        {{ $t("SubTotal") }}
                                                    </th>

                                                    <th
                                                        v-if="is_imei_sat"
                                                        scope="col"
                                                    >
                                                        {{
                                                            $t("Imei/Serial No")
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
                                                                                    detail.Net_price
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
                                                    <td>
                                                        <span
                                                            class="badge badge-outline-warning"
                                                            >{{ detail.stock }}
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
                                                                        detail.rent_unit_id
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
                                                                            .currentIndexPrice
                                                                    ].code
                                                                "
                                                            >
                                                                <b-form-input
                                                                    aria-describedby="Discount-feedback"
                                                                    label="Rent_Amount"
                                                                    v-model.number="
                                                                        detail.rent_amount
                                                                    "
                                                                    @keyup="
                                                                        keyup_rent_amount()
                                                                    "
                                                                ></b-form-input>
                                                            </b-input-group>
                                                            <!-- <b-form-invalid-feedback id="Discount-feedback">{{ validationContext.errors[0] -->
                                                            <!-- }}</b-form-invalid-feedback> -->
                                                        </b-form-group>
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

                                                    <td v-if="is_imei_sat">
                                                        <span
                                                            v-if="
                                                                detail.is_imei_sat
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
                                                            v-else
                                                            class="badge badge-success"
                                                            >Imei Not Sat to
                                                            Product</span
                                                        >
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
                                                                changeTheGeneralCurrency(
                                                                    rent.totalCurrencyId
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
                                                                    rent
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

                                <!-- Money Account  -->
                                <b-col lg="3" md="3" sm="12" class="mb-3">
                                    <validation-provider
                                        name="Payment choice"
                                        :rules="{
                                            required: true,
                                        }"
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="
                                                $t('moneyAccount') +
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
                                                :state="
                                                    errors[0]
                                                        ? false
                                                        : valid
                                                        ? true
                                                        : null
                                                "
                                                @input="SelectPayment"
                                                v-model="rent.money_account_id"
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
                                            >
                                            </v-select>

                                            <b-form-invalid-feedback>{{
                                                errors[0]
                                            }}</b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>
                                <!-- Pre Paid Amount  -->
                                <b-col lg="3" md="3" sm="12" class="mb-3">
                                    <validation-provider
                                        name="Pre_Paid_Amount"
                                        :rules="{ regex: /^\d*\.?\d*$/ }"
                                        v-slot="validationContext"
                                    >
                                        <b-form-group
                                            :label="$t('Pre_Paid_Amount')"
                                        >
                                            <b-input-group :append="currency">
                                                <b-form-input
                                                    :state="
                                                        getValidationState(
                                                            validationContext
                                                        )
                                                    "
                                                    aria-describedby="Pre_Paid_Amount-feedback"
                                                    label="Pre_Paid_Amount"
                                                    v-model.number="
                                                        rent.pre_paid
                                                    "
                                                    @keyup="keyup_Pre_Paid()"
                                                ></b-form-input>
                                            </b-input-group>

                                            <b-form-invalid-feedback
                                                id="Pre_Paid_Amount-feedback"
                                                >{{
                                                    validationContext.errors[0]
                                                }}</b-form-invalid-feedback
                                            >
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>
                                <!-- custom bill number  -->
                                <b-col lg="3" md="3" sm="12" class="mb-3">
                                    <b-form-group
                                        :label="$t('CustomBillNumber')"
                                    >
                                        <b-input-group>
                                            <b-form-input
                                                aria-describedby="CustomBillNumber-feedback"
                                                label="CustomBillNumber"
                                                v-model="
                                                    rent.custom_bill_number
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
                                                v-model="rent.status"
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t('Choose_Status')
                                                "
                                                :options="[
                                                    {
                                                        label: 'Sent',
                                                        value: 'sent',
                                                    },
                                                    {
                                                        label: 'Pending',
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
                                <b-col md="12">
                                    <b-form-group :label="$t('Note')">
                                        <textarea
                                            v-model="rent.discription"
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
                                            @click="Submit_Quotation"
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
                        <!-- Imei or serial numbers -->
                        <b-col lg="12" md="12" sm="12" v-show="detail.is_imei">
                            <div id="autocomplete" class="autocomplete">
                                <input
                                    :placeholder="$t('Search_Imei')"
                                    @input="
                                        (e) =>
                                            (search_input_imei = e.target.value)
                                    "
                                    @keyup="search_imei(search_input_imei)"
                                    @focus="handleFocus"
                                    @blur="handleBlur"
                                    ref="product_autocomplete_imei"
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

export default {
    metaInfo: {
        title: "Edit Rent",
    },
    data() {
        return {
            focused: false,
            timer: null,
            search_input: "",
            product_filter: [],
            isLoading: true,
            search_input_imei: "",
            currency: "",
            product_filter_imeis: [],
            current_product_id: "",
            SubmitProcessing: false,
            Submit_Processing_detail: false,
            warehouses: [],
            currencies: [],
            moneyAccounts: [],
            moneyAccount: [],
            clients: [],
            products: [],
            is_imei_sat: false,
            details: [],
            imeis: [],
            detail: {},
            sales: [],
            rent: {
                id: "",
                date: "",
                to_date: "",
                status: "",
                client_id: "",
                warehouse_id: "",
                totalCurrencyId: "",
                currency_id: "",
                money_account_id: "",
                custom_bill_number: "",
                pre_paid: 0,
                grand_total: 0,
                description: "",
            },
            total: 0,
            GrandTotal: 0,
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
                rent_unit_id: "",
                fix_stock: "",
                fix_price: "",
                unitSale: "",
                Net_price: "",
                Unit_price: "",
                currentIndexPrice: "",
                currentIndex: "",
                rent_amount: "",
                Total_price: "",
                subtotal: "",
                currentUnits: [],
                currencies: [],
                product_id: "",
                detail_id: "",
                taxe: "",
                imeis: [],
                tax_percent: "",
                tax_method: "",
                product_variant_id: "",
                price_currency_id: 1,
                fixed_currency_index: 1,

                currency_id: 1,
                is_imei: "",
                imei_number: "",
            },
        };
    },

    computed: {
        ...mapGetters(["currentUser"]),
    },

    methods: {
        inputDiscount() {
            // console.log(this.details[index].subtotal, this.details[index].discount,this.details[index].quantity)
            // this.details[index].subtotal = this.details[index].subtotal - (this.details[index].DiscountNet * this.details[index].quantity);
            this.Calcul_Total();
        },

        changeTheGeneralCurrency(previousCurrencyId) {
            this.rent.totalCurrencyId =
                (this.rent.totalCurrencyId + 1) % this.currencies.length;

            this.generalCurrencyId =
                this.currencies[this.rent.totalCurrencyId].id;
            this.rent.currency_id =
                this.currencies[this.rent.totalCurrencyId].id;
            this.Calcul_Total();
        },
        SelectPayment(index) {
            this.moneyAccount =
                this.moneyAccounts[
                    this.moneyAccounts.findIndex((i) => i.id === index)
                ];

            this.currency = this.moneyAccount.code;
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
                            // const currentCurrencyRate =
                            //     this.currencies.find(
                            //         (currency) =>
                            //             currency.id ===
                            //             this.details[i].price_currency_id
                            //     ).rate
                            // ;
                            // this.details[i].Net_price =
                            //     (this.details[i].fix_price *
                            //         currentCurrencyRate) /
                            //     parseInt(selectedUnit.operator_value);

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

        //--- Submit Validate Update Sale
        Submit_Quotation() {
            this.$refs.edit_sale.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Update_Rent();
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
            this.detail.Unit_price = detail.Unit_price;
            this.detail.tax_method = detail.tax_method;
            this.detail.discount_Method = detail.discount_Method;
            this.detail.discount = detail.discount;
            this.detail.quantity = detail.quantity;
            this.detail.stock = detail.stock;
            this.detail.fix_stock = detail.stock;
            this.detail.rent_amount = detail.rent_amount;

            this.detail.tax_percent = detail.tax_percent;
            this.detail.is_imei = detail.is_imei;
            this.detail.imei_number = detail.imei_number;
            if (!Array.isArray(this.imeis)) {
                this.imeis = [];
            }

            this.imeis = detail.imeis;
            this.current_product_id = detail.product_id;

            // console.log(this.imeis);

            // console.log(this.imeis, detail.imeis);

            setTimeout(() => {
                NProgress.done();
                this.$bvModal.show("form_Update_Detail");
            }, 1000);
        },

        // imei start here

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

        removeImei(index) {
            // console.log(this.imeis, index);
            this.imeis.splice(index, 1); // Remove the item at index from imeis array
        },

        // imei end here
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
                    console.log(response.data);
                })
                .catch((error) => {
                    console.error(error);
                });
        },

        SearchProductImei(result) {
            // Ensure imeis is properly initialized and is an array
            if (!Array.isArray(this.imeis)) {
                this.imeis = [];
            }
            // Push result into imeis array
            this.imeis.unshift(result);

            // Clear input after search
            this.search_input_imei = "";

            // Clear the value of the input field using refs, if applicable
            if (this.$refs.product_autocomplete_imei) {
                this.$refs.product_autocomplete_imei.value = "";
            }

            // Clear any other related data
            this.product_filter_imeis = [];
        },

        getResultImei(result) {
            return result.imei_number;
        },

        //---------------------------- Submit Update Detail Product

        Update_Detail() {
            NProgress.start();
            NProgress.set(0.1);
            this.Submit_Processing_detail = true;
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].detail_id === this.detail.detail_id) {
                    // this.details[i].tax_percent = this.detail.tax_percent;
                    // this.details[i].Unit_price = this.detail.Unit_price;
                    // this.details[i].quantity = this.detail.quantity;
                    // this.details[i].tax_method = this.detail.tax_method;
                    // this.details[i].discount_Method =
                    //     this.detail.discount_Method;
                    // this.details[i].discount = this.detail.discount;
                    // this.details[i].imei_number = this.detail.imei_number;

                    // if (this.details[i].discount_Method == "2") {
                    //     //Fixed
                    //     this.details[i].DiscountNet = this.detail.discount;
                    // } else {
                    //     //Percentage %
                    //     this.details[i].DiscountNet = parseFloat(
                    //         (this.detail.Unit_price *
                    //             this.details[i].discount) /
                    //             100
                    //     );
                    // }

                    // if (this.details[i].tax_method == "1") {
                    //     //Exclusive
                    //     this.details[i].Net_price = parseFloat(
                    //         this.detail.Unit_price - this.details[i].DiscountNet
                    //     );

                    //     this.details[i].taxe = parseFloat(
                    //         (this.detail.tax_percent *
                    //             (this.detail.Unit_price -
                    //                 this.details[i].DiscountNet)) /
                    //             100
                    //     );
                    // } else {
                    //     //Inclusive
                    //     this.details[i].Net_price = parseFloat(
                    //         (this.detail.Unit_price -
                    //             this.details[i].DiscountNet) /
                    //             (this.detail.tax_percent / 100 + 1)
                    //     );

                    //     this.details[i].taxe = parseFloat(
                    //         this.detail.Unit_price -
                    //             this.details[i].Net_price -
                    //             this.details[i].DiscountNet
                    //     );
                    // }

                    this.details[i].imei_number = this.detail.imei_number;
                    this.details[i].imeis = this.detail.imeis;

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
                this.rent.warehouse_id != "" &&
                this.rent.warehouse_id != null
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

        //-------------- get Result Value Search Product
        getResultValue(result) {
            const brandDisplay = result.brand ? `(${result.brand})` : "";
            return `${result.code} (${result.name}) ${brandDisplay}`;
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
                this.product.stock = result.qte_sale;
                this.product.fix_stock = result.qte;

                if (result.qte_sale < 1) {
                    this.product.quantity = result.qte_sale;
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
                    "get_Products_by_warehouse/" +
                        id +
                        "?stock=" +
                        1 +
                        "&is_sale=" +
                        1
                )
                .then((response) => {
                    this.products = response.data;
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

            // this.details.push(this.product);
            this.details.unshift(this.product);

            if (this.product.is_imei) {
                this.Modal_Updat_Detail(this.product);
            }
        },

        //-----------------------------------Verified QTY ------------------------------\\
        Verified_Qty(detail, id) {
            // for (var i = 0; i < this.details.length; i++) {
            //     if (this.details[i].detail_id === id) {
            //         if (isNaN(detail.quantity)) {
            //             this.details[i].quantity = detail.qte_copy;
            //         }

            //         if (
            //             detail.etat == "new" &&
            //             detail.quantity > detail.stock
            //         ) {
            //             this.makeToast(
            //                 "warning",
            //                 this.$t("LowStock"),
            //                 this.$t("Warning")
            //             );
            //             this.details[i].quantity = detail.stock;
            //         } else if (
            //             detail.etat == "current" &&
            //             detail.quantity > detail.stock + detail.qte_copy
            //         ) {
            //             this.makeToast(
            //                 "warning",
            //                 this.$t("LowStock"),
            //                 this.$t("Warning")
            //             );
            //             this.details[i].quantity = detail.qte_copy;
            //         } else {
            //             this.details[i].quantity = detail.quantity;
            //         }
            //     }
            // }

            this.$forceUpdate();
            this.Calcul_Total();
        },

        //-----------------------------------increment QTY ------------------------------\\

        increment(detail, id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].detail_id == id) {
                    // if (
                    //     detail.etat == "new" &&
                    //     detail.quantity + 1 > detail.stock
                    // ) {
                    //     this.makeToast(
                    //         "warning",
                    //         this.$t("LowStock"),
                    //         this.$t("Warning")
                    //     );
                    // } else if (
                    //     detail.etat == "current" &&
                    //     detail.quantity + 1 > detail.stock + detail.qte_copy
                    // ) {
                    //     this.makeToast(
                    //         "warning",
                    //         this.$t("LowStock"),
                    //         this.$t("Warning")
                    //     );
                    // } else {
                    this.details[i].quantity++;
                    // }
                }
            }
            this.$forceUpdate();
            this.Calcul_Total();
        },

        //-----------------------------------decrement QTY ------------------------------\\

        decrement(detail, id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].detail_id == id) {
                    // if (detail.quantity - 1 > 0) {
                    //     if (
                    //         detail.etat == "new" &&
                    //         detail.quantity - 1 > detail.stock
                    //     ) {
                    //         this.makeToast(
                    //             "warning",
                    //             this.$t("LowStock"),
                    //             this.$t("Warning")
                    //         );
                    //     } else if (
                    //         detail.etat == "current" &&
                    //         detail.quantity - 1 > detail.stock + detail.qte_copy
                    //     ) {
                    //         this.makeToast(
                    //             "warning",
                    //             this.$t("LowStock"),
                    //             this.$t("Warning")
                    //         );
                    //     } else {
                    this.details[i].quantity--;
                    // }
                    // }
                }
            }
            this.$forceUpdate();
            this.Calcul_Total();
        },
        keyup_Pre_Paid() {
            if (isNaN(this.rent.pre_paid)) {
                this.rent.pre_paid = 0;
            } else if (this.rent.pre_paid == "") {
                this.rent.pre_paid = 0;
                this.Calcul_Total();
            } else {
                this.Calcul_Total();
            }
        },

        //---------- keyup Discount

        keyup_rent_amount() {
            if (isNaN(this.rent.rent_amount)) {
                this.rent.rent_amount = 0;
            } else if (this.rent.rent_amount == "") {
                this.rent.rent_amount = 0;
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
            // this.average_cost_total=0;
            this.average_total_bill = 0;
            for (var i = 0; i < this.details.length; i++) {
                this.details[i].subtotal = parseFloat(
                    this.details[i].quantity * this.details[i].rent_amount
                );

                this.total = parseFloat(
                    this.total +
                        (this.details[i].subtotal /
                            this.currencies[this.details[i].currentIndexPrice]
                                .rate) *
                            this.currencies[this.rent.totalCurrencyId].rate
                );
            }

            this.due = this.total;
            this.GrandTotal = parseFloat(this.total);
            this.rent.grand_total = parseFloat(this.total);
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

        //--------------------------------- Update Sale -------------------------\\
        Update_Rent() {
            if (this.verifiedForm()) {
                this.SubmitProcessing = true;
                // Start the progress bar.
                NProgress.start();
                NProgress.set(0.1);
                let id = this.$route.params.id;
                axios
                    .put(`rents/${id}`, {
                        date: this.rent.date,
                        to_date: this.rent.to_date,
                        client_id: this.rent.client_id,
                        warehouse_id: this.rent.warehouse_id,
                        money_account_id: this.rent.money_account_id,
                        grand_total: this.rent.grand_total,
                        custom_bill_number: this.rent.custom_bill_number,
                        pre_paid: this.rent.pre_paid,
                        status: this.rent.status,
                        description: this.rent.description,
                        currency_id: this.rent.currency_id,
                        details: this.details,
                    })
                    .then((response) => {
                        this.makeToast(
                            "success",
                            this.$t("Update.TitleRent"),
                            this.$t("Success")
                        );
                        NProgress.done();
                        this.SubmitProcessing = false;

                        this.$router.push({ name: "index_rent" });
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
                    this.product.DiscountNet = 0;
                    this.product.discount_Method = "2";
                    this.product.product_id = response.data.id;
                    this.product.name = response.data.name;
                    this.product.Net_price = response.data.Net_price;
                    this.product.Unit_price = response.data.Unit_price;
                    this.product.fix_price = response.data.fix_price;
                    this.product.taxe = response.data.tax_price;
                    this.product.tax_method = response.data.tax_method;
                    this.product.tax_percent = response.data.tax_percent;
                    this.product.unitSale = response.data.unitSale;
                    this.product.rent_unit_id = response.data.sale_unit_id;
                    this.product.is_imei = response.data.is_imei;
                    this.product.currency_id = response.data.currency_id;
                    this.product.rent_amount = response.data.rent_amount;

                    this.product.price_currency_id =
                        response.data.price_currency_id;
                    this.product.currentIndexPrice =
                        response.data.currentIndexPrice;
                    this.product.currentUnits = response.data.units;
                    this.product.imei_number = "";
                    this.product.is_imei_sat = response.data.is_imei_sat;
                    this.product.fixed_currency_index =
                        response.data.currentIndexPrice;

                    this.add_product();
                    this.Calcul_Total();
                });
        },

        //--------------------------------------- Get Elements ------------------------------\\
        GetElements() {
            let id = this.$route.params.id;
            axios
                .get(`rents/${id}`)
                .then((response) => {
                    console.log(response.data);
                    this.rent = response.data.rents;
                    this.details = response.data.details;
                    this.clients = response.data.clients;
                    this.currencies = response.data.currencies;
                    this.is_imei_sat = parseInt(response.data.is_imei_sat);
                    this.warehouses = response.data.warehouses;
                    this.moneyAccounts = response.data.moneyAccounts;
                    const MoneyAccount = response.data.moneyAccounts.find(
                        (account) => account.id === this.rent.money_account_id
                    );
                    this.currency = MoneyAccount.code;
                    this.Get_Products_By_Warehouse(this.rent.warehouse_id);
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
