<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb
                :page="$t('CreatePurchaseReturn')"
                :folder="$t('ListReturns')"
            />
<div class="mr-5">
                <a href="https://www.youtube.com/watch?v=UA7-kbDzBk4" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <validation-observer ref="create_Return" v-if="!isLoading">
            <b-form @submit.prevent="Submit_Return_Purchase">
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
                                                v-model="purchase_return.date"
                                            ></b-form-input>
                                             <!-- Hijri-Shamsi Date Picker -->
                                             <shamsi-date-picker
                                                v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                                mode="single"
                                                :column="1"
                                                v-model="purchase_return.date"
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

                                <!-- Purchase -->
                                <b-col lg="4" md="4" sm="12" class="mb-3">
                                    <b-form-group :label="$t('Purchase')">
                                        <b-form-input
                                            label="Purchase"
                                            v-model="
                                                purchase_return.purchase_ref
                                            "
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
                                                v-model="purchase_return.statut"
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
                                                ]"
                                            ></v-select>
                                            <b-form-invalid-feedback>{{
                                                errors[0]
                                            }}</b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <!-- Order products  -->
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
                                                            $t("Net_Unit_Cost")
                                                        }}
                                                    </th>
                                                    <th scope="col">
                                                        {{
                                                            $t("qty_purchased")
                                                        }}
                                                    </th>
                                                    <th scope="col">
                                                        {{
                                                            $t("Current_stock")
                                                        }}
                                                    </th>
                                                    <th scope="col">
                                                        {{ $t("Qty_return") }}
                                                    </th>
                                                    <th scope="col">
                                                        {{ $t("Discount") }}
                                                    </th>
                                                    <!-- <th scope="col">{{$t('Tax')}}</th> -->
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
                                                            $t("Imei/Serial No")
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
                                                <tr v-for="detail in details">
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
                                                                .purchaseDetailCurrency
                                                                .code
                                                        }}
                                                        {{ detail.Net_cost }}
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge badge-outline-warning"
                                                            >{{
                                                                detail.purchase_quantity
                                                            }}
                                                            {{
                                                                detail.unitPurchase
                                                            }}</span
                                                        >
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

                                                        <!-- {{ detail }} -->
                                                        <span
                                                            class="badge badge-success"
                                                            v-if="
                                                                is_unique_product_identifier_set &&
                                                                detail.is_unique_product_identifier_set &&
                                                                detail.quantity !==
                                                                    detail
                                                                        ?.returnIdentifiers
                                                                        ?.length
                                                            "
                                                            >{{
                                                                detail
                                                                    ?.returnIdentifiers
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
                                                            detail
                                                                .purchaseDetailCurrency
                                                                .code
                                                        }}
                                                        {{
                                                            detail.DiscountNet *
                                                            detail.quantity
                                                        }}
                                                    </td>
                                                    <!-- <td>{{detail.purchaseDetailCurrency.code}} {{formatNumber(detail.taxe * detail.quantity , 2)}}</td> -->
                                                    <td>
                                                        {{
                                                            detail
                                                                .purchaseDetailCurrency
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
                                                        <span>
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
                                                                !is_unique_product_identifier_set
                                                            "
                                                            class="badge badge-success"
                                                        >
                                                            Identifier Not Set
                                                            to Product
                                                        </span>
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
                                    <table class="table table-striped table-sm">
                                        <tbody>
                                            <!-- <tr>
                                                <td class="bold">
                                                    {{ $t("OrderTax") }}
                                                </td>
                                                <td>
                                                    <span
                                                        >{{
                                                            purchase_return
                                                                .PurchasesCurrency
                                                                .code
                                                        }}
                                                        {{
                                                            parseFloat(
                                                                purchase_return.TaxNet
                                                            ).toFixed(2)
                                                        }}
                                                        ({{
                                                                purchase_return.tax_rate,

                                                        }}
                                                        %)</span
                                                    >
                                                </td>
                                            </tr> -->
                                            <!-- <tr>
                                                <td class="bold">
                                                    {{ $t("Discount") }}
                                                </td>
                                                <td>
                                                    {{
                                                        purchase_return
                                                            .PurchasesCurrency
                                                            .code
                                                    }}
                                                    {{
                                                        parseFloat(
                                                            purchase_return.discount
                                                        ).toFixed(2)
                                                    }}
                                                </td>
                                            </tr> -->
                                            <tr>
                                                <td class="bold">
                                                    {{ $t("Discount") }}
                                                </td>
                                                <td>
                                                    <span
                                                        >{{
                                                            purchase_return
                                                                .PurchasesCurrency
                                                                .code
                                                        }}
                                                        {{
                                                            parseFloat(
                                                                purchase_return.discountNet
                                                            ).toFixed(2)
                                                        }}
                                                        <span
                                                            v-if="
                                                                discountSymbol ===
                                                                '%'
                                                            "
                                                        >
                                                            ({{

                                                                    purchase_return.discount,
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
                                                        purchase_return
                                                            .PurchasesCurrency
                                                            .code
                                                    }}
                                                    {{
                                                        parseFloat(
                                                            purchase_return.shipping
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
                                                            purchase_return
                                                                .PurchasesCurrency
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
                                                        purchase_return.tax_rate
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
                                                        purchase_return.discount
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
                                                >{{
                                                    validationContext.errors[0]
                                                }}</b-form-invalid-feedback
                                            >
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
                                                    purchase_return
                                                        .PurchasesCurrency.code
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
                                                        purchase_return.shipping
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
                                <b-col md="4">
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
                                                $t('MoneyAccount') +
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
                                    md="4"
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
                                                $t('ReturnAmount') +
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
                                                        $t('Enter_Amount')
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
                                                        $t('Choose_Account')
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

                                <b-col md="12">
                                    <b-form-group
                                        :label="
                                            $t('Please_provide_any_details')
                                        "
                                    >
                                        <textarea
                                            v-model="purchase_return.notes"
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
                                            @click="Submit_Return_Purchase"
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
                                    <div class="table-responsive" >
                                        <div style="padding:10px">Purchase Return Serial numbers</div>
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
                                                        ) in unique_product_identifiers"
                                                        :key="key"
                                                    >
                                                        {{ value.value || "" }}
                                                    </th>
                                                    <th>Action</th>
                                                </tr>

                                                <!-- Data Rows -->
                                                <tr
                                                    v-for="(
                                                        item, index
                                                    ) in returnIdentifiers"
                                                    :key="index"
                                                >
                                                    <td>{{ index + 1 }}</td>
                                                    <td
                                                        v-for="(
                                                            header, key
                                                        ) in unique_product_identifiers"
                                                        :key="key"
                                                    >
                                                 
                                                          {{item[header.key]}}
                                                    </td>
                                                    <td >
                                                        <i
                                                        style="cursor: pointer;"
                                                            class="i-Close-Window text-25 text-danger"
                                                            @click="
                                                                removeReturnIdentifiers(
                                                                    item ,index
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

                        <b-col md="12 mb-1">
                            <div class="card o-hidden mb-4">
                                <div class="">
                                    <div class="table-responsive">
                                        <input
                                        style="border:1px solid transparent" 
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
                                                        v-for="(
                                                            value, key
                                                        ) in unique_product_identifiers"
                                                        :key="key"
                                                    >
                                                        {{ value.value || "" }}
                                                    </th>
                                                    <!-- <th>Action</th> -->
                                                </tr>

                                                <!-- Data Rows -->
                                                <tr
                                                style="cursor: pointer;"
                                                    v-for="(
                                                        item, index
                                                    ) in identifiers"
                                                    :key="index"
                                                    @click="
                                                        swapIdentifier(item, index)
                                                    "
                                                >
                                                    <td>{{ index + 1 }}</td>
                                                    <td
                                                        v-for="(
                                                            header, key
                                                        ) in unique_product_identifiers"
                                                        :key="key"
                                                    >
                                                        {{
                                                            item[header.key]
                                                        }}
                                                    </td>
                                                    <!-- <td>
                                                            <i
                                                            class="i-Close-Window text-25 text-danger"
                                                            @click="
                                                                removeReturnIdentifiers(
                                                                    index
                                                                )
                                                            "
                                                        ></i>
                                                        </td> -->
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
                        <!-- <b-col lg="12" md="12" sm="12" 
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
                        -->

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
        title: "Create Return Purchase",
    },
    data() {
        return {
            localeConfigs:localeConfigs,
            styles:styles,
            isLoading: true,
            SubmitProcessing: false,
            details: [],
            search_input_imei: "",
            search_input_shasi: "",
            current_purchase_detail_id: "",
            current_product_id: "",
            product_filter_imeis: [],
            product_filter_shasi: [],
            imeis: [],
            shasi: [],
            originalIdentifiers:[],
            detail: {},
            product_filter_identifiers: [],
            unique_product_identifiers: [],
            is_unique_product_identifier_set: 0,
            identifiers: [],
            returnIdentifiers: [],
            currencies: [],
            is_imei_sat: false,
            is_shasi_set: false,
            discountSymbol: "%",
            // -----------------------------------------
            moneyAccounts: [],
            moneyAccount: {},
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
            accountCode: "",
            accountAmount: "",
            accountId: "",
            accountAllAmount: "",
            due: 0,
            fromCurrencyAmmount: 0,
            toCurrencyAmmount: 0,
            rateCurrency: 0,
            currId: 0,
            generalCurrencyRate: 1,

            searchTerm:"",

            // -----------------------------------------

            purchases: [],
            timer: null,
            purchase_return: {
                id: "",
                date: new Date().toISOString().slice(0, 10),
                statut: "completed",
                notes: "",
                people_id: "",
                warehouse_id: "",
                purchase_id: "",
                tax_rate: 0,
                // totalCurrencyId: "",
                PurchasesCurrency: {},
                TaxNet: 0,
                shipping: 0,
                discountNet: 0,
                discount: 0,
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
        swapIdentifier(item , index) {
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

        handleChangeCurrency() {
            // [this.account.currentCurrencyIndex]
            const index = this.currencies.findIndex(
                (currency) => currency.id === this.account.currency
            );
            this.currentCurrencyIndex = index;
            // Now 'index' contains the index of the currency, or -1 if not found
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
                this.purchase_return.PurchasesCurrency.rate;
            this.due =
                (this.payment.origin_payment * this.moneyAccount.rate) /
                this.purchase_return.PurchasesCurrency.rate;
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
            if (this.due == this.payment.montant) {
                this.fromCurrencyAmmount = 0;
                this.payment.exchangeMoneyAccount_id = "";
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
        addShasi() {
            this.shasi.push({ engine_number: "", shasi_number: "" });
        },
        // Remove a record from the array
        delete_shasi(index) {
            this.shasi.splice(index, 1);
        },
        //--- Submit Validate Create Return Purchase
        Submit_Return_Purchase() {
            this.$refs.create_Return.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Create_Return_Purchase();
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

        // //---------------------- Event Select purchase ------------------------------\\
        // Selected_Purchase_Ref(value) {
        //   this.Get_Products_By_purchase(value);
        // },

        //  //------------------------------------ Get Products By purchase -------------------------\\

        // Get_Products_By_purchase(id) {
        //   // Start the progress bar.
        //     NProgress.start();
        //     NProgress.set(0.1);
        //   axios
        //     .get("get_Products_by_purchase/" + id)
        //      .then(response => {
        //         this.details = response.data.details;
        //         this.purchase_return = response.data.purchase_return;
        //         this.purchase_return.date = new Date().toISOString().slice(0, 10);
        //         this.Calcul_Total();
        //          NProgress.done();

        //         })
        //       .catch(error => {
        //       });
        // },

        // search_input_imei
        // search imei
        search_imei() {
            // if (this.timer) {
            //     clearTimeout(this.timer);
            //     this.timer = null;
            // }

            // this.timer = setTimeout(() => {
            // const product_filter = this.products.filter(
            if (this.search_input_imei != "") {
                this.getImeForPurchaseReturn(this.search_input_imei);
            }
        },
        search_shasi() {
            // if (this.timer) {
            //     clearTimeout(this.timer);
            //     this.timer = null;
            // }

            // this.timer = setTimeout(() => {
            // const product_filter = this.products.filter(
            if (this.search_input_shasi != "") {
                this.getShasiForPurchaseReturn(this.search_input_shasi);
            }
        },

        removeImei(index) {
            this.imeis.splice(index, 1); // Remove the item at index from imeis array
        },
        removeShasi(index) {
            this.shasi.splice(index, 1);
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
                this.imeis.unshift(result);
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
                    this.$t("Shasi/Engine NO already exists."),
                    this.$t("Warning")
                );
            } else {
                this.shasi.unshift(result);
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

        getImeForPurchaseReturn(input) {
            NProgress.start();
            NProgress.set(0.1);

            axios
                .get("get_imei_for_purchase_return", {
                    params: {
                        imei: input,
                        purchase_detail_id: this.current_purchase_detail_id,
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
        getShasiForPurchaseReturn(input) {
            NProgress.start();
            NProgress.set(0.1);

            axios
                .get("get_shasi_for_purchase_return", {
                    params: {
                        shasi: input,
                        purchase_detail_id: this.current_purchase_detail_id,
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

        Modal_Updat_Detail(detail) {
            NProgress.start();
            NProgress.set(0.1);

            this.current_product_id = "";
            this.detail = {};
            this.imeis = [];
            this.shasi = [];
            this.current_purchase_detail_id = "";
            this.detail.detail_id = detail.detail_id;
            this.detail.is_imei = detail.is_imei;
            this.detail.is_shasi = detail.is_shasi;
            this.detail.imei_number = detail.imei_number;
            this.imeis = detail.imeis;
            this.shasi = detail.shasi;
            this.current_purchase_detail_id = detail.id;
            this.detail.is_unique_product_identifier_set =
                detail.is_unique_product_identifier_set;

                this.identifiers = detail.identifiers;

            this.originalIdentifiers = detail.identifiers
            this.returnIdentifiers = detail.returnIdentifiers;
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
                    this.details[i].identifiers = this.detail.identifiers;
                    this.details[i].returnIdentifiers =
                        this.detail.returnIdentifiers;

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

        //---Submit Validation Update Detail
        submit_Update_Detail() {
            // this.$refs.Update_Detail.validate().then((success) => {
            //     if (!success) {
            //         return;
            //     } else {
                    // console.log(this.imeis);
                    // this.detail.imeis = this.imeis;
                    // this.detail.shasi = this.shasi;
                    // this.detail.identifiers = this.identifiers;
                    // this.detail.returnIdentifiers = this.returnIdentifiers;
                    // this.Update_Detail();
// 
                    //   setTimeout(() => {
                    this.$bvModal.hide("form_Update_Detail");
                    // }, 1000);
                // }
            // });
        },

        //-----------------------------------Verified QTY ------------------------------\\
        Verified_Qty(detail, id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].detail_id == id) {
                    if (isNaN(detail.quantity)) {
                        this.details[i].quantity = 1;
                    }

                    if (detail.quantity > detail.purchase_quantity) {
                        this.makeToast(
                            "warning",
                            this.$t("qty_return_is_greater_than_qty_purchased"),
                            this.$t("Warning")
                        );
                        this.details[i].quantity = 0;
                    } else if (detail.quantity > detail.stock) {
                        this.makeToast(
                            "warning",
                            this.$t(
                                "qty_return_is_greater_than_Quantity_Remaining"
                            ),
                            this.$t("Warning")
                        );
                        this.details[i].quantity = 0;
                    } else {
                        this.details[i].quantity = detail.quantity;
                    }
                    this.Calcul_Total();
                    this.$forceUpdate();
                }
            }
        },

        //----------------------------------- increment QTY ------------------------------\\

        increment(detail, id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].detail_id == id) {
                    if (detail.quantity + 1 > detail.purchase_quantity) {
                        this.makeToast(
                            "warning",
                            this.$t("qty_return_is_greater_than_qty_purchased"),
                            this.$t("Warning")
                        );
                    } else if (detail.quantity + 1 > detail.stock) {
                        this.makeToast(
                            "warning",
                            this.$t(
                                "qty_return_is_greater_than_Quantity_Remaining"
                            ),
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

        //----------------------------------- decrement QTY ------------------------------\\

        decrement(detail, id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].detail_id == id) {
                    if (detail.quantity - 1 > 0) {
                        if (detail.quantity - 1 > detail.purchase_quantity) {
                            this.makeToast(
                                "warning",
                                this.$t(
                                    "qty_return_is_greater_than_qty_purchased"
                                ),
                                this.$t("Warning")
                            );
                            // this.details[i].quantity = 0;
                        } else if (detail.quantity - 1 > detail.stock) {
                            this.makeToast(
                                "warning",
                                this.$t(
                                    "qty_return_is_greater_than_Quantity_Remaining"
                                ),
                                this.$t("Warning")
                            );
                            // this.details[i].quantity = 0;
                        } else {
                            this.details[i].quantity--;
                        }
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
            for (var i = 0; i < this.details.length; i++) {
                var tax = this.details[i].taxe * this.details[i].quantity;
                this.details[i].subtotal = parseFloat(
                    this.details[i].quantity * this.details[i].Net_cost + tax
                );
                // , ((this.currencies[this.purchase_return.totalCurrencyId]).rate)
                this.total = parseFloat(
                    this.total +
                        (this.details[i].subtotal /
                            this.details[i].purchaseDetailCurrency.rate) *
                            this.purchase_return.PurchasesCurrency.rate
                );
            }
            if (this.discountSymbol === "%") {
                this.purchase_return.discountNet = parseFloat(
                    (this.total * this.purchase_return.discount) / 100
                );
            } else {
                this.purchase_return.discountNet =
                    this.purchase_return.discount;
            }

            const total_without_discount = parseFloat(
                this.total - this.purchase_return.discountNet
            );
            this.purchase_return.TaxNet = parseFloat(
                (total_without_discount * this.purchase_return.tax_rate) / 100
            );
            this.GrandTotal = parseFloat(
                total_without_discount +
                    this.purchase_return.TaxNet +
                    this.purchase_return.shipping
            );

            this.payment.origin_payment = this.GrandTotal;
            this.due = this.GrandTotal;

            var grand_total = parseFloat(this.GrandTotal).toFixed(2);
            this.GrandTotal = parseFloat(grand_total);

            this.moneyAccount = this.moneyAccounts.find(
                (account) =>
                    account.currency_id ===
                    this.purchase_return.PurchasesCurrency.id
            );
            this.payment.account_id = this.moneyAccount["id"];
            this.exchangeMoneyAccount = this.exchangeMoneyAccounts.find(
                (account) =>
                    account.currency_id ===
                    this.purchase_return.PurchasesCurrency.id
            );
            this.payment.exchangeMoneyAccount_id =
                this.exchangeMoneyAccount["id"];
            this.exchangeMoneyAccount.rate = this.exchangeMoneyAccount.rate;
            this.firstMoneyAccountCurrencyRate = this.moneyAccount.rate;
           
            if (this.payment.status == "paid") {
                this.payment.amount = this.GrandTotal;
            }
        },

        //---------- keyup OrderTax
        keyup_OrderTax() {
            if (isNaN(this.purchase_return.tax_rate)) {
                this.purchase_return.tax_rate = 0;
            } else if (this.purchase_return.tax_rate == "") {
                this.purchase_return.tax_rate = 0;
                this.Calcul_Total();
            } else {
                this.Calcul_Total();
            }
        },

        //---------- keyup Discount

        keyup_Discount() {
            if (isNaN(this.purchase_return.discount)) {
                this.purchase_return.discount = 0;
            } else if (this.purchase_return.discount == "") {
                this.purchase_return.discount = 0;
                this.Calcul_Total();
            } else {
                this.Calcul_Total();
            }
        },
        toggleDiscount() {
            console.log("toggle");
            // Toggle between '%' and 'AFG'
            this.discountSymbol =
                this.discountSymbol === "%"
                    ? `${this.currencies[this.totalCurrencyId]?.code}`
                    : "%";
            this.Calcul_Total();
        },

        //---------- keyup Shipping

        keyup_Shipping() {
            if (isNaN(this.purchase_return.shipping)) {
                this.purchase_return.shipping = 0;
            } else if (this.purchase_return.shipping == "") {
                this.purchase_return.shipping = 0;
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

        // identifier start here

        getResultIdentifiers(result) {
            let identifiersArray = this.unique_product_identifiers;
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
            console.log(detail);
            this.imeis = [];
            this.shasi = [];
            this.identifiers = [];
            this.returnIdentifiers = [];
            this.originalIdentifiers = [];

            this.Modal_Updat_Detail(detail);

            console.log(this.identifiers, "identifiers");
            setTimeout(() => {
                NProgress.done();
                this.$bvModal.show("form_Update_Detail");
            }, 1000);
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
                    this.product_filter_identifiers = response.data;
                })
                .catch((error) => {
                    console.error(error);
                });
        },

        removeReturnIdentifiers(item,index) {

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

            console.log(result, this.identifiers);

            const idExists = this.identifiers.some((innerArray) => {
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
                    this.$t("identifiers/Engine already exists."),
                    this.$t("Warning")
                );
            } else {
                this.identifiers.push(
                   result
                );

                console.log(this.identifiers, "this.identifiers");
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

        // identifier end here

        //----------------------------------- Verified Qty If Null ------------------------------\\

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

        //--------------------------------- Create Return Purchase -------------------------\\
        Create_Return_Purchase() {
            if (this.verifiedForm()) {
                this.SubmitProcessing = true;
                NProgress.start();
                NProgress.set(0.1);
                axios
                    .post("returns/purchase", {
                        date: this.purchase_return.date,
                        people_id: this.purchase_return.people_id,
                        purchase_id: this.purchase_return.purchase_id,
                        warehouse_id: this.purchase_return.warehouse_id,
                        PurchasesCurrency:
                            this.purchase_return.PurchasesCurrency,

                        statut: this.purchase_return.statut,
                        notes: this.purchase_return.notes,
                        tax_rate: this.purchase_return.tax_rate
                            ? this.purchase_return.tax_rate
                            : 0,
                        TaxNet: this.purchase_return.TaxNet
                            ? this.purchase_return.TaxNet
                            : 0,
                        discount: this.purchase_return.discount
                            ? this.purchase_return.discount
                            : 0,
                        discount_symbol: this.discountSymbol,
                        shipping: this.purchase_return.shipping
                            ? this.purchase_return.shipping
                            : 0,
                        account: this.moneyAccount,
                        statement_amount: this.accountAmount,
                        payment: this.payment,
                        exchangeMoneyAccount_id:
                            this.fromCurrencyAmmount > 0
                                ? this.exchangeMoneyAccount.id
                                : null,
                        exchangeAmount:
                            this.fromCurrencyAmmount > 0
                                ? this.fromCurrencyAmmount
                                : 0,
                        amount: parseFloat(this.payment.amount).toFixed(2),
                        GrandTotal: this.GrandTotal,
                        details: this.details,
                    })
                    .then((response) => {
                        NProgress.done();
                        this.makeToast(
                            "success",
                            this.$t("Create.TitleReturn"),
                            this.$t("Success")
                        );

                        this.SubmitProcessing = false;
                        this.$router.push({
                            name: "index_purchase_return",
                        });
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
       
        //--------------------------------------- Get Elements ------------------------------\\
        GetElements() {
            let id = this.$route.params.id;
            axios
                .get(`returns/purchase/create_purchase_return/${id}`)
                .then((response) => {
                    this.currencies = response.data.currenices;

                    this.generalCurrencyId = response.data.currency_id;
                    this.moneyAccounts = response.data.moneyAccounts;
                    this.exchangeMoneyAccounts = response.data.moneyAccounts;
                    this.currencies.forEach((currency, i) => {
                        if (currency.id === this.generalCurrencyId) {
                            this.totalCurrencyId = i; // Assign the index if currency is found
                        }
                    });

                    this.details = response.data.details;
                    this.purchase_return = response.data.purchase_return;
                    // this.is_imei_sat = response.data.is_imei_sat;
                    this.is_imei_sat = parseInt(response.data.is_imei_sat);
                    this.is_shasi_set = parseInt(response.data.is_shasi_set);
                    this.is_unique_product_identifier_set = parseInt(
                        response.data.is_unique_product_identifier_set
                    );
                    this.unique_product_identifiers = Object.entries(
                        response.data.unique_product_identifiers
                    ).map(([key, value]) => ({ key, value }));

                    this.purchase_return.date = new Date()
                        .toISOString()
                        .slice(0, 10);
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
