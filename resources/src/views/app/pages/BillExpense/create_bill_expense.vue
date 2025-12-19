<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb
                :page="$t('Create_bill_Expense')"
                :folder="$t('All_Bill_Expense')"
            />

            <div class="mr-5">
                <a
                    href="https://youtu.be/81KSwZ-fpyU"
                    target="_blank"
                    v-text="$t('Tutorial')"
                ></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <validation-observer ref="create_expense" v-if="!isLoading">
            <b-form @submit.prevent="Submit_Expense">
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
                                                v-model="expense.date"
                                            ></b-form-input>
                                            <shamsi-date-picker
                                                v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                                mode="single"
                                                :column="1"
                                                v-model="expense.date"
                                                :styles="styles"
                                                locale="fa"
                                                :locale-config="localeConfigs"
                                            />
                                            <b-form-invalid-feedback
                                                id="date-feedback"
                                                >{{
                                                    validationContext.errors[0]
                                                }}</b-form-invalid-feedback
                                            >
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>
                                <!-- Supplier -->
                                <b-col lg="3" md="3" sm="12" class="mb-3">
                                    <validation-provider
                                        name="Stakeholder"
                                        :rules="{ required: true }"
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="
                                                $t('Stakeholder_provider') +
                                                ' ' +
                                                '*'
                                            "
                                        >
                                            <v-select
                                                :class="{
                                                    'is-invalid':
                                                        !!errors.length,
                                                }"
                                                class="pr-5"
                                                id="supplier_select_id"
                                                :state="
                                                    errors[0]
                                                        ? false
                                                        : valid
                                                        ? true
                                                        : null
                                                "
                                                v-model="expense.supplier_id"
                                                @input="Selected_Customer"
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t(
                                                        'Choose_Stakeholder_provider'
                                                    )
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
                                            <b-input-group-append
                                                style="
                                                    position: absolute;
                                                    right: 0;
                                                    top: 0;
                                                "
                                            >
                                                <b-button
                                                    variant="primary"
                                                    @click="New_Provider()"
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
                                <!-- Category -->
                                <b-col lg="3" md="3" sm="12" class="mb-3">
                                    <validation-provider
                                        name="Expense_Category"
                                        :rules="{ required: true }"
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="
                                                $t('Expense_Category') +
                                                ' ' +
                                                '*'
                                            "
                                        >
                                            <v-select
                                                :class="{
                                                    'is-invalid':
                                                        !!errors.length,
                                                }"
                                                class="pr-5"
                                                id="expense_category_select_id"
                                                :state="
                                                    errors[0]
                                                        ? false
                                                        : valid
                                                        ? true
                                                        : null
                                                "
                                                v-model="
                                                    expense.expense_category_id
                                                "
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t(
                                                        'Choose_Expense_Category'
                                                    )
                                                "
                                                :options="
                                                    expenseCategories.map(
                                                        (category) => ({
                                                            label: category.name,
                                                            value: category.id,
                                                        })
                                                    )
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
                                                    @click="
                                                        New_Expense_Category()
                                                    "
                                                >
                                                    <span>
                                                        <i
                                                            class="i-Library-2"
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
                                                v-model="expense.warehouse_id"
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
                                    <span>{{ $t("ProductName") }} </span>
                                    <b-button
                                        variant="link"
                                        @click="New_Expense_Product()"
                                    >
                                    Create New Product
                                    </b-button>

                                    <div id="autocomplete" class="autocomplete">
                                        <input
                                            :placeholder="
                                                $t(
                                                    'Scan_Search_Product_by_Code_Name')"
                                            v-model="search_input"
                                            @keyup="search"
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
                                                v-for="product in products"
                                                @mousedown="
                                                    SearchProduct(product.id)
                                                "
                                            >
                                                {{ product.name }}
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
                                                            $t("Net_Unit_Cost")
                                                        }}
                                                    </th>
                                                    <th scope="col">
                                                        {{ $t("Qty") }}
                                                    </th>
                                                    <th scope="col">
                                                        {{ $t("Unit") }}
                                                    </th>

                                                    <th scope="col">
                                                        {{ $t("SubTotal") }}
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
                                                        {{ index + 1 }}
                                                    </td>
                                                    <td>
                                                        <span>{{
                                                            detail.name
                                                        }}</span>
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
                                                                        >
                                                                            {{
                                                                                currencies[
                                                                                    totalCurrencyId
                                                                                ]
                                                                                    ?.code
                                                                            }}
                                                                        </button>
                                                                    </div>
                                                                    <input
                                                                        v-model.number="
                                                                            detail.cost
                                                                        "
                                                                        @keyup="
                                                                            inputPurchase
                                                                        "
                                                                        type="text"
                                                                        placeholder="Amount"
                                                                        class="form-control"
                                                                    />
                                                                </div>
                                                            </div>
                                                        </fieldset>
                                                    </td>

                                                    <td>
                                                        <div class="quantity">
                                                            <b-input-group>
                                                                <b-input-group-prepend>
                                                                    <span
                                                                        class="btn btn-primary btn-sm"
                                                                        @click="
                                                                            decrement(
                                                                                detail.id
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
                                                                            detail.id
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
                                                                                detail.id
                                                                            )
                                                                        "
                                                                        >+</span
                                                                    >
                                                                </b-input-group-append>
                                                            </b-input-group>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>{{
                                                            detail.unit
                                                        }}</span>
                                                    </td>
                                                    <td>
                                                        {{
                                                            currencies[
                                                                totalCurrencyId
                                                            ]?.code
                                                        }}
                                                        {{
                                                            parseFloat(
                                                                detail.subtotal
                                                            ).toFixed(2)
                                                        }}
                                                    </td>

                                                    <td>
                                                        <i
                                                            @click="
                                                                delete_Product_Detail(
                                                                    detail.id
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
                                    <table class="table table-sm">
                                        <tbody>
                                            <!-- <tr>
                                                <td>
                                                    <span
                                                        class="font-weight-bold"
                                                        >{{ $t("Balance_Expense_People") }}</span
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


                                                        {{
                                                           balanceExpensePeople
                                                        }}
                                                    </span>
                                                </td>
                                            </tr> -->
                                            <tr>
                                                <td>
                                                    <span
                                                        class="font-weight-bold"
                                                        >{{
                                                            $t(
                                                                "Balance_Supplier"
                                                            )
                                                        }}</span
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
                                                        {{ balanceSupplier }}
                                                    </span>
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
                                                            class="input-group-text"
                                                            @click="
                                                                changeTheGeneralCurrency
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
                                <!-- customer bill number -->
                                <b-col lg="4" md="4" sm="12" class="mb-3">
                                    <b-form-group
                                        :label="$t('CustomBillNumber')"
                                    >
                                        <b-input-group>
                                            <b-form-input
                                                aria-describedby="CustomBillNumber-feedback"
                                                label="CustomBillNumber"
                                                v-model="
                                                    expense.customeBillNumber
                                                "
                                            ></b-form-input>
                                        </b-input-group>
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
                                                v-model="expense.statut"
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
                                <!-- PaymentStatus  -->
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
                                    v-if="
                                        payment.status != 'pending' &&
                                        !this.expense.expense_people_id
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
                                        due < payment.amount &&
                                        !this.expense.expense_people_id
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

                                            <b-form-invalid-feedback>{{
                                                errors[0]
                                            }}</b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <b-col md="12">
                                    <b-form-group :label="$t('Note')">
                                        <textarea
                                            v-model="expense.notes"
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
                                            @click="Submit_Expense"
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

        <!-- Add & Edit Provider -->
        <validation-observer ref="Create_Provider">
            <b-modal
                hide-footer
                size="lg"
                id="New_Provider"
                :title="editmode ? $t('Edit') : $t('Add')"
            >
                <b-form @submit.prevent="Submit_Provider">
                    <b-row>
                        <!-- Provider Name -->
                        <b-col md="6" sm="12">
                            <validation-provider
                                name="Name Provider"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('Name') + ' ' + '*'">
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="name-feedback"
                                        label="name"
                                        v-model="provider.name"
                                        :placeholder="$t('Name')"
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

                        <!-- Provider Phone -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('Phone')">
                                <b-form-input
                                    label="Phone"
                                    v-model="provider.phone"
                                    :placeholder="$t('Phone')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>
                        <!-- Customer Email -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('Email')">
                                <b-form-input
                                    label="email"
                                    v-model="provider.email"
                                    :placeholder="$t('Email')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Customer City -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('City')">
                                <b-form-input
                                    label="City"
                                    v-model="provider.city"
                                    :placeholder="$t('City')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('Country')">
                                <b-form-input
                                    label="Country"
                                    v-model="provider.country"
                                    :placeholder="$t('Country')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('Company_name')">
                                <b-form-input
                                    label="Company_name"
                                    v-model="provider.company_name"
                                    :placeholder="$t('Company_name')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>
                        <!-- provider kata number -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('kata_number')">
                                <b-form-input
                                    label="Kata Number"
                                    class="form-control"
                                    rows="4"
                                    v-model="provider.kata_number"
                                    :placeholder="$t('kata_number')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- providerTazkiraNumber -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('TazkiraNumber')">
                                <b-form-input
                                    label="TazkiraNumber"
                                    class="form-control"
                                    rows="4"
                                    v-model="provider.TazkiraNumber"
                                    :placeholder="$t('TazkiraNumber')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Provider previousAddress -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('previousAddress')">
                                <b-form-input
                                    label="previousAddress"
                                    class="form-control"
                                    rows="4"
                                    v-model="provider.previous_address"
                                    :placeholder="$t('previousAddress')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Provider address -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('CurrentAddress')">
                                <b-form-input
                                    label="CurrentAddress"
                                    class="form-control"
                                    rows="4"
                                    v-model="provider.address"
                                    :placeholder="$t('CurrentAddress')"
                                ></b-form-input>
                            </b-form-group>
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
       
        <!-- Add & Edit expense_Category -->
        <validation-observer ref="Create_Expense_Category">
            <b-modal
                hide-footer
                size="lg"
                id="New_Expense_Category"
                :title="editmode ? $t('Edit') : $t('Add')"
            >
                <b-form @submit.prevent="Submit_Expense_Category">
                    <b-row>
                        <!-- Expense_CategoryName -->
                        <b-col cols="12">
                            <validation-provider
                                name="Name Provider"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('Name') + ' ' + '*'">
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="name-feedback"
                                        label="name"
                                        v-model="expense_category.name"
                                        :placeholder="$t('Name')"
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

                        <!-- Description Category -->
                        <b-col cosl="12">
                            <b-form-group :label="$t('Description')">
                                <textarea
                                    v-model="expense_category.description"
                                    rows="4"
                                    name="Description"
                                    id="Description"
                                    class="form-control"
                                    :placeholder="$t('Afewwords')"
                                ></textarea>
                            </b-form-group>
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
        <!-- Add & Edit product -->
        <validation-observer ref="Create_Expense_Product">
            <b-modal
                hide-footer
                size="lg"
                id="New_Expense_Product"
                :title="$t('Add')"
            >
            <b-form @submit.prevent="Submit_Expense_Product">
                    <b-row>
                        <!-- Name  -->
                        <b-col md="12">
                            <validation-provider
                                name="name"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('Name') + ' ' + '*'">
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="product-feedback"
                                        label="name"
                                        v-model="expense_product.name"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="product-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <!-- unit -->
                        <b-col md="12">
                            <validation-provider
                                name="unit"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('Unit') + ' ' + '*'">
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="product-feedback"
                                        label="phone"
                                        v-model="expense_product.unit"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="product-feedback"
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
                                                label: 'Pay Money',
                                                value: 'PayMoney',
                                            },
                                            {
                                                label: 'Receive Money',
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
        <validation-observer ref="create_peopleaccount">
            <b-modal
                hide-footer
                size="lg"
                id="New_PeopleAccount"
                :title="$t('Add')"
            >
                <b-form @submit.prevent="Submit_PeopleAccount">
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
                                        v-model="expensePeopleAccount.name"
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
                                        v-model="expensePeopleAccount.currency"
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
                                            v-model="
                                                expensePeopleAccount.amount
                                            "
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

                        <b-col
                            v-if="expensePeopleAccount.amount > 0"
                            lg="6"
                            md="6"
                            sm="12"
                        >
                            <validation-provider
                                name="Payment Type"
                                :rules="{
                                    required:
                                        expensePeopleAccount.amount > 0
                                            ? true
                                            : false,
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
                                                label: 'Pay Money',
                                                value: 'PayMoney',
                                            },
                                            {
                                                label: 'Receive Money',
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
    </div>
</template>

<script>
import DatePicker from "vue-persian-datetime-picker";
import VueTagsInput from "@johmun/vue-tags-input";
import { mapGetters } from "vuex";
import { localeConfigs, styles } from "../localeConfigs";
import * as CONSTANTS from './../../../../store/constants.js';;
import NProgress from "nprogress";

export default {
    metaInfo: {
        title: "Create Expense",
    },

    data() {
        return {
            currencies: [],
            localeConfigs: localeConfigs,
            styles: styles,
            expireDate: [],
            date: "",
            is_expiryDate: false,
            is_manufactureDate: false,
            detailExpirationDates: {},
            focused: false,
            date: null,
            tag: "",
            imeis: [],
            search_input: "",
            product_filter: [],
            timer: null,
            is_batch_no_set: false,
            is_imei_sat: false,

            isLoading: true,
            SubmitProcessing: false,
            Submit_Processing_detail: false,
            warehouses: [],
            suppliers: [],
            expensePeoples: [],
            expenseCategories: [],
            provider: {
                id: "",
                type: "supplier",
                name: "",
                phone: "",
                company_name: "",
                country: "",
                city: "",
                email: "",
                address: "",
                kata_number: "",
                tazkiraNo: "",
                previous_address: "",
            },
            expense_people: {
                id: "",
                type: "expensePeople",
                name: "",
                phone: "",
                company_name: "",
                country: "",
                city: "",
                email: "",
            },
            expense_category: {
                id: "",
                name: "",
                description: "",
            },
            expense_product: {
                id: "",
                name: "",
                unit: "",
            },
            products: [],
            details: [],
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
            expensePeopleAccount: {
                id: "",
                name: "",
                amount: "",
                currency: 1,
                currency_id: "",
            },
            balanceSupplier: "",
            balanceExpensePeople: "",
            currentCurrencyIndex: 0,
            accounts: [],
            expensePeopleAccounts: [],
            peopleAccount: {},
            ExpensePeopleAccount: {},

            accountCode: "",
            peopleAccountCode: "",
            accountAmount: "",
            peopleAccountAmount: "",
            moneyAccountAmount: "",
            accountId: "",
            peopleAccountId: "",
            accountAllAmount: "",
            peopleAccountAllAmount: "",
            moneyAccountCode: "",
            moneyAccountAmount: "",
            moneyAccountId: "",
            moneyAccountAllAmount: "",
            due: 0,
            fromCurrencyAmmount: 0,
            toCurrencyAmmount: 0,
            rateCurrency: 0,
            currId: 0,
            generalCurrencyRate: 1,

            // -----------------------------------------

            units: [],
            detail: {
                quantity: "",
                discount: "",
                Unit_cost: "",
                discount_Method: "",
                tax_percent: "",
                tax_method: "",
                currentLocale: "en",
                imei_number: "",
                expiry_date: "",
                manufacture_date: "",
                location: "",
                batch_no: "",
            },
            expensess: [],
            expense: {
                id: "",
                date: new Date().toISOString().slice(0, 10),
                statut: "received",
                notes: "",
                supplier_id: "",
                account_id: "",
                warehouse_id: "",
                expense_people_id: "",
                expense_category_id: "",
                customeBillNumber: "",
            },
            // cuurentLocale:"en",
            total: 0,
            GrandTotal: 0,
            totalCurrencyId: 0,
            generalCurrencyId: 1,

            product: {},
        };
    },
    computed: {
        ...mapGetters(["currentUser", "dateFormat"]),
        CONSTANTS() {
            return CONSTANTS;
        },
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
        Submit_PeopleAccount() {
            this.$refs.create_peopleaccount.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Create_PeoopleAccount();
                }
            });
        },
        //------------------------------ Modal (create Currency) -------------------------------\\
        New_Account() {
            this.reset_Account_Form();
            this.$bvModal.show("New_Account");
        },
        New_PeopleAccount() {
            this.reset_PeopleAccount_Form();
            this.$bvModal.show("New_PeopleAccount");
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
                    people_id: this.expense.supplier_id,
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
        async Create_PeoopleAccount() {
            this.SubmitProcessing = true;
            try {
                const response = await axios.post("peopleAccounts", {
                    name: this.expensePeopleAccount.name,
                    amount: this.expensePeopleAccount.amount,
                    currency_id: this.expensePeopleAccount.currency,
                    debit_or_credit:
                        this.expensePeopleAccount.amount > 0
                            ? this.account.debit_or_credit.value
                            : null,
                    people_id: this.expense.expense_people_id,
                });

                this.SubmitProcessing = false;

                // Emit event to notify other components
                Fire.$emit("Event_PeopleAcount");

                // Fetch updated account data
                this.Get_ExpensePeopleAccount();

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
        reset_PeopleAccount_Form() {
            this.expensePeopleAccount = {
                id: "",
                name: "",
                amount: "",
            };
        },

        Selected_People_Account(index) {
            this.peopleAccount =
                this.expensePeopleAccounts[
                    this.expensePeopleAccounts.findIndex((i) => i.id === index)
                ];

            this.ExpensePeopleAccount = this.peopleAccount;

            this.peopleAccountCode = this.peopleAccount.currency.code;
            this.peopleAccountId = this.peopleAccount.id;
            this.peopleAccountAllAmount = this.peopleAccount.amount;

            this.peopleAccountAmount =
                (this.payment.origin_payment *
                    this.peopleAccount.currency.rate) /
                this.generalCurrencyRate;
            this.moneyAccountAmount =
                (this.payment.origin_payment *
                    this.moneyAccount.currency.rate) /
                this.generalCurrencyRate;

            console.log("peopleAccount", this.peopleAccount);
            console.log("origin_payment", this.payment.origin_payment);
            console.log("generalCurrencyRate", this.generalCurrencyRate);
        },
        Selected_Money_Account(index) {
            this.moneyAccount =
                this.moneyAccounts[
                    this.moneyAccounts.findIndex((i) => i.id === index)
                ];

            this.moneyAccount = this.moneyAccount;

            this.moneyAccountCode = this.moneyAccount.currency.code;
            this.moneyAccountId = this.moneyAccount.id;
            this.moneyAccountAllAmount = this.moneyAccount.amount;

            this.moneyAccountAmount =
                (this.payment.origin_payment *
                    this.moneyAccount.currency.rate) /
                this.generalCurrencyRate;

            console.log("moneyAccount", this.moneyAccount);
            console.log("origin_payment", this.payment.origin_payment);
            console.log("generalCurrencyRate", this.generalCurrencyRate);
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
        changeTheGeneralCurrency() {
            this.totalCurrencyId =
                (this.totalCurrencyId + 1) % this.currencies.length;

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
        //---------------------- Event Select Warehouse ------------------------------\\
        Selected_Customer(value) {
            this.Get_Account();

            setTimeout(() => {
                this.isLoading = false;
            }, 1000);
        },
        Selected_ExpensePeople(value) {
            this.Get_ExpensePeopleAccount();

            setTimeout(() => {
                this.isLoading = false;
            }, 1000);
        },
        Get_ExpensePeopleAccount() {
            axios
                .get("specificPeopleAccounts/" + this.expense.expense_people_id)
                .then((response) => {
                    this.expensePeopleAccounts = response.data.data;
                    this.balanceExpensePeople = response.data.balance;
                })
                .catch((response) => {});
            console.log(this.accounts);
        },
        Get_Account() {
            axios
                .get("specificPeopleAccounts/" + this.expense.supplier_id)
                .then((response) => {
                    this.accounts = response.data.data;
                    this.balanceSupplier = response.data.balance;
                })
                .catch((response) => {});
            console.log(this.accounts);
        },

        inputPurchase() {
            // console.log(this.details);
            this.Calcul_Total();
        },

        //--- Submit Validate Create Purchase
        Submit_Expense() {
            this.$refs.create_expense.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Create_Expense();
                }
            });
        },

        //------ Toast
        makeToast(variant, msg, title) {
            this.$root.$bvToast.toast(msg, {
                title: title,
                variant: variant,
                solid: true,
            });
        },

        //------ Submit Update Detail Product

        handleFocus() {
            this.focused = true;
        },

        handleBlur() {
            this.focused = false;
        },
        //---Validate State Fields
        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },
        // Search Products
        search() {
            axios
                .get(
                    `expenseProductsByWarehouse/${this.expense.warehouse_id}?search=${this.search_input}`
                )
                .then((response) => {
                    this.products = response.data.products;
                })
                .catch((error) => {});
        },
        // Submit Search Products
        SearchProduct(id) {
            axios
                .get(`expenseProducts/${id}`)
                .then((response) => {
                    // Check for duplication by finding an item with the same id in the details array
                    const productExists = this.details.some(
                        (product) => product.id === response.data.data.id
                    );

                    // If the product is not a duplicate, add it to the array
                    if (!productExists) {
                        this.details.unshift(response.data.data);
                        this.Calcul_Total();
                    } else {
                        this.makeToast(
                            "warning",
                            this.$t("Product is already exists"),
                            this.$t("Warning")
                        );
                    }
                })
                .catch((error) => {
                    console.error(error);
                });
            // Reset search input and products list
            this.search_input = "";
            this.products = [];
        },

        //-----------------------------------Verified QTY ------------------------------\\
        Verified_Qty(detail, id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].id == id) {
                    if (isNaN(detail.quantity)) {
                        this.details[i].quantity = 1;
                    }

                    this.Calcul_Total();
                    this.$forceUpdate();
                }
            }
        },

        //-----------------------------------increment QTY ------------------------------\\

        increment(id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].id == id) {
                    this.details[i].quantity++;

                    this.Calcul_Total();
                    this.$forceUpdate();
                }
            }
        },

        //-----------------------------------decrement QTY ------------------------------\\

        decrement(id) {
            for (var i = 0; i < this.details.length; i++) {
                if (this.details[i].id == id) {
                    // Only decrement if quantity is greater than 1
                    if (this.details[i].quantity > 1) {
                        this.details[i].quantity--;
                        this.Calcul_Total();
                        this.$forceUpdate();
                    }
                }
            }
        },

        //-----------------------------------------Calcul Total ------------------------------\\
        Calcul_Total() {
            this.total = 0;

            for (var i = 0; i < this.details.length; i++) {
                this.details[i].subtotal = parseFloat(
                    this.details[i].quantity * this.details[i].cost
                );
                this.total = parseFloat(this.total + this.details[i].subtotal);
            }
            this.GrandTotal = parseFloat(this.total);
            this.payment.origin_payment = this.GrandTotal;
            this.due = this.GrandTotal;

            var grand_total = parseFloat(this.GrandTotal).toFixed(2);
            this.GrandTotal = parseFloat(grand_total);

            this.moneyAccount = this.moneyAccounts.find(
                (account) =>
                    account.currency_id === Number(this.generalCurrencyId)
            );
            this.payment.account_id = this.moneyAccount.id;
            this.exchangeMoneyAccount = this.exchangeMoneyAccounts.find(
                (account) => account.currency_id === this.generalCurrencyId
            );
            this.payment.exchangeMoneyAccount_id =
                this.exchangeMoneyAccount["id"];
            this.exchangeMoneyAccount.rate = this.exchangeMoneyAccount.rate;
            this.firstMoneyAccountCurrencyRate = this.moneyAccount.rate;

            this.peopleAccount = this.expensePeopleAccounts.find(
                (acc) => acc.currency_id === this.moneyAccount.currency_id
            );
            this.ExpensePeopleAccount = this.peopleAccount;

            if (this.peopleAccount) {
                this.peopleAccountCode = this.peopleAccount.currency.code;
                this.expense.expense_people_account_id = this.peopleAccount.id;
                this.peopleAccountAllAmount = this.peopleAccount.amount;
                this.peopleAccountAmount =
                    (this.payment.origin_payment *
                        this.peopleAccount.currency.rate) /
                    this.generalCurrencyRate;
            }
            if (this.moneyAccount) {
                this.moneyAccountAmount =
                    (this.payment.origin_payment *
                        this.moneyAccount.currency.rate) /
                    this.generalCurrencyRate;
            }

            if (this.payment.status == "paid") {
                this.payment.amount = this.GrandTotal;
            }
        },

        //-----------------------------------Delete Detail Product ------------------------------\\
        delete_Product_Detail(id) {
            for (var i = 0; i < this.details.length; i++) {
                if (id === this.details[i].id) {
                    this.details.splice(i, 1);
                    this.Calcul_Total();
                }
            }
        },

        //-----------------------------------Verified Form Validation ------------------------------\\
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
        //ooo
        //--------------------------------- Create Purchase -------------------------\\
        Create_Expense() {
            console.log(this.expense);
            if (this.verifiedForm()) {
                this.SubmitProcessing = true;
                NProgress.start();
                NProgress.set(0.1);
                axios
                    .post("billableExpenses", {
                        date: this.expense.date,
                        supplier_id: this.expense.supplier_id,
                        people_id: this.expense.expense_people_id,
                        warehouse_id: this.expense.warehouse_id,
                        expense_category_id: this.expense.expense_category_id,
                        status: this.expense.statut,
                        account: this.moneyAccount,
                        supplier_amount: this.accountAmount,
                        people_account: this.ExpensePeopleAccount,
                        people_amount: this.payment.amount,
                        paid_amount: this.payment.amount,
                        payment: this.payment,
                        exchangeMoneyAccount_id:
                            this.fromCurrencyAmmount > 0
                                ? this.exchangeMoneyAccount.id
                                : null,
                        exchangeAmount:
                            this.fromCurrencyAmmount > 0
                                ? this.fromCurrencyAmmount
                                : 0,
                        discription: this.expense.notes,
                        custom_bill_number: this.expense.customeBillNumber,
                        currency_id: this.generalCurrencyId,
                        grand_total: this.GrandTotal,
                        details: this.details,
                    })
                    .then((response) => {
                        // Complete the animation of theprogress bar.
                        NProgress.done();

                        this.makeToast(
                            "success",
                            this.$t("Create.Titleexpense"),
                            this.$t("Success")
                        );

                        this.SubmitProcessing = false;
                        this.$router.push({ name: "index_bill_expense" });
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


        reset_Form_Expense_People() {
            this.expense_people = {
                id: "",
                name: "",
                type: "expensePeople",
                email: "",
                company_name: "",
                city: "",
                country: "",
                phone: "",
                address: "",
            };
        },
        New_Expense_People() {
            this.reset_Form_Expense_People();
            this.editmode = false;
            this.$bvModal.show("New_Expense_People");
        },
        // Expense Category ----------------------------------------------------------------------------
        Submit_Expense_Category() {
            this.$refs.Create_Expense_Category.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    if (!this.editmode) {
                        this.Create_Expense_Category();
                    }
                }
            });
        },
        Submit_Expense_Product() {
            this.$refs.Create_Expense_Product.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    if (!this.editmode) {
                        this.Create_Expense_Product();
                    }
                }
            });
        },
        Create_Expense_Category() {
            axios
                .post("expenses_category", this.expense_category)
                .then((response) => {
                    this.makeToast(
                        "success",
                        this.$t("Create.TitleExpenseCategory"),
                        this.$t("Success")
                    );
                    this.$bvModal.hide("New_Expense_Category");
                    this.expenseCategories.push(response.data.category);
                    let lastExpenseCategoru =
                        this.expenseCategories[
                            this.expenseCategories.length - 1
                        ];
                    this.expense.expense_category_id =
                        lastExpenseCategoru["id"];
                })
                .catch((error) => {
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                    this.SubmitProcessing = false;
                });
        },
        Create_Expense_Product() {
            this.SubmitProcessing=true
            axios
                .post("expenseProducts", this.expense_product)
                .then(() => {
                    this.makeToast(
                        "success",
                        this.$t("Create.TitleExpenseProduct"),
                        this.$t("Success")
                    );
                    this.SubmitProcessing = false;

                    this.$bvModal.hide("New_Expense_Product");

                })
                .catch(() => {
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                    this.SubmitProcessing = false;
                });
        },
        reset_Form_Expense_Category() {
            this.expense_category = {
                id: "",
                name: "",
                discription: "",
            };
        },
        reset_Form_Expense_Product() {
            this.expense_product = {
                id: "",
                name: "",
                unit: "",
            };
        },
        New_Expense_Category() {
            this.reset_Form_Expense_Category();
            this.editmode = false;
            this.$bvModal.show("New_Expense_Category");
        },
        New_Expense_Product() {
            this.reset_Form_Expense_Product();
            this.editmode = false;
            this.$bvModal.show("New_Expense_Product");
        },
        //------------- Submit Validation Create & Edit Provider
        Submit_Provider() {
            this.$refs.Create_Provider.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    if (!this.editmode) {
                        this.Create_Provider();
                    }
                }
            });
        },
        Create_Provider() {
            axios
                .post("people", this.provider)
                .then((response) => {
                    this.makeToast(
                        "success",
                        this.$t("Create.TitleSupplier"),
                        this.$t("Success")
                    );
                    this.$bvModal.hide("New_Provider");
                    this.suppliers.push(response.data.people);
                    let lastSupplier =
                        this.suppliers[this.suppliers.length - 1];
                    this.expense.supplier_id = lastSupplier["id"];
                })
                .catch((error) => {
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                    this.SubmitProcessing = false;
                });
        },
        reset_Form_Provider() {
            this.provider = {
                id: "",
                name: "",
                type: "supplier",
                email: "",
                company_name: "",
                city: "",
                country: "",
                phone: "",
                address: "",
            };
        },
        New_Provider() {
            this.reset_Form_Provider();
            this.editmode = false;
            this.$bvModal.show("New_Provider");
        },
        //---------------------------------------Get Elements expense ------------------------------\\
        GetElements() {
            axios
                .get("createBillableExpense")
                .then((response) => {
                    console.log(response.data);
                    this.currencies = response.data.data.currencies;

                    this.generalCurrencyId = response.data.data.currency_id;
                    this.moneyAccounts = response.data.data.moneyAccounts;
                    this.exchangeMoneyAccounts = response.data.data.moneyAccounts;
                    this.currencies.forEach((currency, i) => {
                        if (currency.id === this.generalCurrencyId) {
                            this.totalCurrencyId = i; // Assign the index if currency is found
                        }
                    });
                    this.suppliers = response.data.data.suppliers;
                    this.expenseCategories = response.data.data.expenseCategories;
                    this.warehouses = response.data.data.warehouses;
                    this.expensePeoples = response.data.data.expensePeoples;
                    this.isLoading = false;
                    this.expense.warehouse_id = response.data.data.defaultWarehouse;
                })
                .catch((response) => {
                    setTimeout(() => {
                        this.isLoading = false;
                    }, 500);
                });
        },
    },

    //-----------------------------  Created function-------------------
    created() {
        this.GetElements();
        Fire.$on("Event_PeopleAcount", () => {
            setTimeout(() => {
                this.$bvModal.hide("New_PeopleAccount");
            }, 500);
        });
        Fire.$on("Event_Acount", () => {
            setTimeout(() => {
                this.$bvModal.hide("New_Account");
            }, 500);
        });
    },
    components: { DatePicker, VueTagsInput },
};
</script>

<style></style>
