<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('StakeholderProfile')" :folder="$t('People')"/>

            <div class="mr-5">
                <a href="https://youtu.be/dhZ32j-S5C4" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div v-if="isLoading" class="loading_page spinner spinner-primary mr-3"></div>
        <b-row v-if="!isLoading">
            <b-col md="5" class="mt-4">
                <table class="table table-hover table-sm">
                    <thead>
                        <tr>
                            <th>{{ $t("Stakeholder") }}</th>
                            <th>{{ $t("Phone") }}</th>
                            <th>{{ $t("Adress") }}</th>
                        </tr>
                        <tr>
                            <th>{{ client.client_name }}</th>
                            <th>{{ client.client_phone }}</th>
                            <th>{{ client.client_address }}</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </b-col>
        </b-row>
        <b-row v-if="!isLoading">
            <b-col lg="4" md="6" sm="12">
                <b-card
                    class="card-icon-bg card-icon-bg-primary o-hidden mb-30 text-center"
                >
                    <i class="i-Full-Cart"></i>
                    <div class="content">
                        <p class="text-muted mt-2 mb-0">{{ $t("Sales") }}</p>
                        <p class="text-primary text-24 line-height-1 mb-2">
                            {{ client.total_sales }}
                        </p>
                    </div>
                </b-card>
            </b-col>
            <b-col lg="4" md="6" sm="12">
                <b-card class="card-icon-bg card-icon-bg-primary o-hidden mb-30 text-center">
                    <i class="i-Financial"></i>
                    <div class="content">
                        <p class="text-muted mt-2 mb-0"> {{ $t("TotalSaleAmount") }} </p>
                        <p class="text-primary text-24 line-height-1 mb-2">
                            {{ client.total_amount ? client.total_amount : 0 }}
                        </p>
                    </div>
                </b-card>
            </b-col>
            <b-col lg="4" md="6" sm="12">
                <b-card class="card-icon-bg card-icon-bg-primary o-hidden mb-30 text-center">
                    <i class="i-Full-Cart"></i>
                    <div class="content">
                        <p class="text-muted mt-2 mb-0">{{ $t("Purchase") }}</p>
                        <p class="text-primary text-24 line-height-1 mb-2">
                            {{ client.total_purchases }}
                        </p>
                    </div>
                </b-card>
            </b-col>
            <b-col lg="4" md="6" sm="12">
                <b-card
                    class="card-icon-bg card-icon-bg-primary o-hidden mb-30 text-center"
                >
                    <i class="i-Financial"></i>
                    <div class="content">
                        <p class="text-muted mt-2 mb-0">
                            {{ $t("TotalPurchaseAmount") }}
                        </p>
                        <p class="text-primary text-24 line-height-1 mb-2">
                            {{
                                client.total_amount_purchase
                                    ? client.total_amount_purchase
                                    : 0
                            }}
                        </p>
                    </div>
                </b-card>
            </b-col>
            <b-col lg="4" md="6" sm="12">
                <b-card
                    class="card-icon-bg card-icon-bg-primary o-hidden mb-30 text-center"
                >
                    <i class="i-Financial"></i>
                    <div class="content">
                        <p class="text-muted mt-2 mb-0">
                            {{ $t("totalPaid") }}
                        </p>
                        <p class="text-primary text-24 line-height-1 mb-2">
                            {{
                                client.totalDeposits ? client.totalDeposits : 0
                            }}
                        </p>
                    </div>
                </b-card>
            </b-col>
            <b-col lg="4" md="6" sm="12">
                <b-card
                    class="card-icon-bg card-icon-bg-primary o-hidden mb-30 tfext-center"
                >
                    <i class="i-Financial"></i>
                    <div class="content">
                        <p class="text-muted mt-2 mb-0">
                            {{ $t("totalReceived") }}
                        </p>
                        <p class="text-primary text-24 line-height-1 mb-2">
                            {{
                                client.totalWithdraws
                                    ? client.totalWithdraws
                                    : 0
                            }}
                        </p>
                    </div>
                </b-card>
            </b-col>
            <b-col lg="6" md="6" sm="12">
                <b-card
                    class="card-icon-bg card-icon-bg-primary o-hidden mb-30 text-center"
                >
                    <i class="i-Money-2"></i>
                    <div class="content">
                        <p class="text-muted mt-2 mb-0">
                            {{ $t("Balance") }}
                        </p>
                        <p class="text-primary text-24 line-height-1 mb-2">
                            {{ client.balance ? client.balance : 0 }}
                        </p>
                    </div>
                </b-card>
            </b-col>
        </b-row>

        <b-row v-if="!isLoading">
            <b-col md="12">
                <b-card class="card mb-30" header-bg-variant="transparent ">
                    <b-tabs active-nav-item-class="nav nav-tabs" content-class="mt-3">

                                 <!-- statement Table -->

                        <b-tab v-if=" currentUserPermissions.includes( 'view_statement')"
                            :title="$t('Statement')"
                            @click="statementsReport">

                            <vue-good-table
                                mode="remote"
                                :columns="columns_payments"
                                :totalRows="totalRows_payments"
                                :rows="statement"
                                @on-page-change="PageChangeStatement"
                                @on-per-page-change="onPerPageChangeStatement"
                                @on-search="onSearch_Statement"
                                :search-options="{
                                    placeholder: $t('Search_this_table'),
                                    enabled: true,
                                }"
                                :pagination-options="{
                                    enabled: true,
                                    mode: 'records',
                                    nextLabel: 'next',
                                    prevLabel: 'prev',
                                }"
                                styleClass="tableOne table-hover vgt-table"
                            >
                                <div slot="table-actions" class="mt-2 mb-3">
                                    <b-button
                                        variant="outline-info ripple m-1"
                                        size="sm"
                                        v-b-toggle.sidebar-right
                                    >
                                        <i class="i-Filter-2"></i>
                                        {{ $t("Filter") }}
                                    </b-button>
                                    <b-button
                                        @click="Statement_PDF()"
                                        size="sm"
                                        variant="outline-success ripple m-1"
                                    >
                                        <i class="i-File-Copy"></i> PDF
                                    </b-button>

                                    <div
                                        v-if="currentUserPermissions.includes('create_statement')"
                                        class="btn-sm btn btn-primary ripple btn-icon m-1"
                                        @click="New_PaymentSent()"
                                    >
                                        <span class="ul-btn__icon">
                                            <i class="i-Add"></i>
                                        </span>
                                        <span class="ul-btn__text ml-1">{{
                                            $t("IPayMoney")
                                        }}</span>
                                    </div>
                                    <div
                                        v-if="
                                            currentUserPermissions.includes(
                                                'create_statement'
                                            )
                                        "
                                        class="btn-sm btn btn-primary ripple btn-icon m-1"
                                        @click="New_PaymentReceived()"
                                    >
                                        <span class="ul-btn__icon">
                                            <i class="i-Add"></i>
                                        </span>
                                        <span class="ul-btn__text ml-1">{{
                                            $t("IReceivedMoney")
                                        }}</span>
                                    </div>
                                </div>
                                <template slot="table-row" slot-scope="props">
                                    <span
                                        v-if="
                                            props.column.field == 'actions' &&
                                            props.row.type != 'purchase' &&
                                            props.row.type != 'sale' &&
                                            props.row.type != 'sale_return' &&
                                            props.row.type != 'purchase_return' &&
                                            props.row.type != 'bill_expense' &&
                                            props.row.type != 'GeneratePayslip' &&
                                            props.row.type != 'exchange_to' &&
                                            props.row.type != 'exchange_from'
                                        "
                                    >
                                        <a  @click="Print_Statement(props.row)" style="cursor: pointer;"
                                            title="Print"
                                            v-b-tooltip.hover >
                                            <i class="i-Printer text-25 text-info"></i>
                                        </a>

                                        <a v-if="currentUserPermissions.includes('edit_statement')"
                                            @click="Edit_Statement(props.row)"
                                            title="Edit"
                                            v-b-tooltip.hover >
                                            <i class="i-Edit text-25 text-success"></i>
                                        </a>

                                        <a v-if="currentUserPermissions.includes('delete_statement') && props.row.type != 'OpeningBalance'"
                                            title="Delete"
                                            v-b-tooltip.hover
                                            @click="Remove_Statement(props.row.id)"> 
                                            <i class="i-Close-Window text-25 text-danger"></i>
                                        </a>
                                    </span>
                                    <div
                                        v-else-if="
                                            props.column.field == 'amount'
                                        "
                                    >
                                        <span
                                            v-if="props.row.debit_or_credit === 'PayMoney'"
                                        >
                                            {{ props.row.amount }}
                                            <i class="i-Arrow-Up"></i>
                                        </span>
                                        <span
                                            v-else-if="props.row.debit_or_credit === 'ReceiveMoney'"
                                        >
                                            <i class="i-Arrow-Down"></i>
                                            {{ props.row.amount }}
                                        </span>
                                    </div>
                                    <div
                                        v-else-if="props.column.field == 'type'"
                                    >
                                        <span
                                            v-if="
                                                props.row.type == 'PaymentSent'
                                            "
                                            >{{ $t("PaymentSent") }}</span
                                        >
                                        <span
                                            v-if="props.row.type =='OpeningBalance'"
                                            >{{ $t("OpeningBalance") }}</span
                                        >
                                        <span
                                            v-else-if="props.row.type == 'PaymentReceived'">
                                            {{ $t("PaymentReceived") }}
                                        </span>
                                        <span
                                            v-else-if="props.row.type == 'purchase'">
                                            {{ $t("purchase") }}
                                            </span>
                                        <span
                                            v-else-if="
                                                props.row.type ==
                                                'purchase_payment'
                                            "
                                            >{{ $t("purchase_payment") }}</span
                                        >
                                        <span
                                            v-else-if="props.row.type == 'sale'"
                                            >{{ $t("sale") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.type == 'sale_payment'
                                            "
                                            >{{ $t("sale_payment") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.type ==
                                                'purchase_return'
                                            "
                                            >{{ $t("purchase_return") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.type ==
                                                'purchase_return_payment'
                                            "
                                            >{{
                                                $t("purchase_return_payment")
                                            }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.type == 'sale_return'
                                            "
                                            >{{ $t("sale_return") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.type ==
                                                'sale_return_payment'
                                            "
                                            >{{
                                                $t("sale_return_payment")
                                            }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.type == 'expense'
                                            "
                                            >{{ $t("expense") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.type ==
                                                'expense_payment'
                                            "
                                            >{{ $t("expense_payment") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.type == 'bill_expense'
                                            "
                                            >{{ $t("bill_expense") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.type ==
                                                'payment_bill_expense'
                                            "
                                            >{{
                                                $t("payment_bill_expense")
                                            }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.type ==
                                                'GeneratePayslip'
                                            "
                                            >{{ $t("GeneratePayslip") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.type == 'PaySalary'
                                            "
                                            >{{ $t("PaySalary") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.type == 'exchange_from'
                                            "
                                            >{{ $t("exchange_from") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.type == 'exchange_to'
                                            "
                                            >{{ $t("exchange_to") }}</span
                                        >
                                    </div>
                                </template>
                            </vue-good-table>
                            <validation-observer ref="edit_statement">
                                <b-modal
                                    hide-footer
                                    size="lg"
                                    id="edit_statement"
                                    :title="$t('Edit')"
                                >
                                    <b-form @submit.prevent="Submit_Statement">
                                        <b-row>
                                            <b-col md="6">
                                                <validation-provider
                                                    name="date"
                                                    :rules="{ required: true }"
                                                    v-slot="validationContext"
                                                >
                                                    <b-form-group
                                                        :label="
                                                            $t('date') +' ' + '*'
                                                        "
                                                    >
                                                        <b-form-input
                                                            v-if="dateFormat ===CONSTANTS.GREGORIAN"
                                                            :state="
                                                                getValidationState(
                                                                    validationContext
                                                                )
                                                            "
                                                            aria-describedby="date-feedback"
                                                            type="date"
                                                            v-model="edit_statement.date"
                                                        ></b-form-input>
                                                        <!-- Hijri-Shamsi Date Picker -->
                                                        <shamsi-date-picker
                                                            v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                                            mode="single"
                                                            :column="1"
                                                            v-model="edit_statement.date"
                                                            :styles="styles"
                                                            locale="fa"
                                                            :locale-config="localeConfigs"
                                                        />
                                                        <b-form-invalid-feedback
                                                            id="OrderTax-feedback"
                                                            >{{
                                                                validationContext
                                                                    .errors[0]
                                                            }}</b-form-invalid-feedback
                                                        >
                                                    </b-form-group>
                                                </validation-provider>
                                            </b-col>
                                            <b-col
                                                md="6"
                                                v-show="
                                                    edit_statement.type !=
                                                    'OpeningBalance'
                                                "
                                            >
                                                <validation-provider
                                                    name="Payment choice"
                                                >
                                                    <b-form-group
                                                        slot-scope="{
                                                            valid,
                                                            errors,
                                                        }"
                                                        :label="
                                                            $t('MoneyAccount') +
                                                            ' ( ' +
                                                            (moneyAccount?.amount ??
                                                                0) +
                                                            ' )'
                                                        "
                                                    >
                                                        <v-select
                                                            :class="{
                                                                'is-invalid':
                                                                    !!errors.length,
                                                            }"
                                                            :disabled="true"
                                                            :state="
                                                                errors[0]
                                                                    ? false
                                                                    : valid
                                                                    ? true
                                                                    : null
                                                            "
                                                            @input="
                                                                SelectPayment
                                                            "
                                                            v-model="
                                                                edit_statement.account_id
                                                            "
                                                            :options="
                                                                moneyAccounts.map(
                                                                    (
                                                                        account
                                                                    ) => ({
                                                                        label: account.name,
                                                                        value: account.id,
                                                                    })
                                                                )
                                                            "
                                                            :reduce="
                                                                (label) =>
                                                                    label.value
                                                            "
                                                            :placeholder="
                                                                $t(
                                                                    'PleaseSelect'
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
                                            </b-col>
                                            <b-col md="6">
                                                <validation-provider
                                                    name="stakeholder_account"
                                                    :rules="{ required: true }"
                                                >
                                                    <b-form-group
                                                        slot-scope="{
                                                            valid,
                                                            errors,
                                                        }"
                                                        :label="
                                                            $t(
                                                                'StakeholderAccount_supplier'
                                                            ) +
                                                            ' ' +
                                                            '*'
                                                        "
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
                                                            @input="
                                                                SelectAccount
                                                            "
                                                            v-model="
                                                                edit_statement.people_account_id
                                                            "
                                                            :reduce="
                                                                (label) =>
                                                                    label.value
                                                            "
                                                            :placeholder="
                                                                $t(
                                                                    'Choose_Stakeholder_Account'
                                                                )
                                                            "
                                                            :options="
                                                                accounts.map(
                                                                    (
                                                                        account
                                                                    ) => ({
                                                                        label: account.name,
                                                                        value: account.id,
                                                                    })
                                                                )
                                                            "
                                                        />
                                                        <b-form-invalid-feedback
                                                            >{{
                                                                errors[0]
                                                            }}</b-form-invalid-feedback
                                                        >
                                                    </b-form-group>
                                                </validation-provider>
                                            </b-col>
                                            <b-col md="6">
                                                <validation-provider
                                                    name="Amount"
                                                    :rules="{
                                                        required: true,
                                                        max: 8,
                                                    }"
                                                    v-slot="validationContext"
                                                >
                                                    <b-form-group
                                                        :label="
                                                            $t('Amount') +
                                                            ' ' +
                                                            '*'
                                                        "
                                                    >
                                                        <b-input-group
                                                            :append="
                                                                currencies[
                                                                    currentCurrencyIndex
                                                                ]
                                                                    ? currencies[
                                                                          currentCurrencyIndex
                                                                      ].code
                                                                    : account.currency
                                                            "
                                                        >
                                                            <b-form-input
                                                                :placeholder="
                                                                    $t(
                                                                        'Enter_Amount'
                                                                    )
                                                                "
                                                                :state="
                                                                    getValidationState(
                                                                        validationContext
                                                                    )
                                                                "
                                                                aria-describedby="amount-feedback"
                                                                label="Amount"
                                                                v-model="
                                                                    edit_statement.only_amount
                                                                "
                                                            ></b-form-input>
                                                        </b-input-group>
                                                        <b-form-invalid-feedback
                                                            id="Rate-feedback"
                                                        >
                                                            {{
                                                                validationContext
                                                                    .errors[0]
                                                            }}
                                                        </b-form-invalid-feedback>
                                                    </b-form-group>
                                                </validation-provider>
                                            </b-col>

                                              <b-col lg="6" md="6" sm="12">
                                                <validation-provider
                                                    name="Invoice_number"
                                                  
                                                    v-slot="validationContext"
                                                >
                                                    <b-form-group :label="$t('Invoice_number')" >
                                                        <b-form-input
                                                                
                                                                label="Invoice Number"
                                                                :placeholder="$t('Invoice_number')"
                                                                v-model.number="edit_statement.invoice_number"
                                                                :state="getValidationState(validationContext)"
                                                                aria-describedby="Invoice_number-feedback"
                                                            ></b-form-input>

                                                        <b-form-invalid-feedback id="Invoice_number-feedback" >
                                                            {{ validationContext.errors[0] }}
                                                        </b-form-invalid-feedback >
                                                    </b-form-group>
                                                </validation-provider>
                                            </b-col>

                                            
                                            <!-- Avatar -->
                                            <b-col md="6" sm="12" class="mb-3">
                                                <validation-provider
                                                    name="Avatar"
                                                    ref="Avatar"
                                                    rules="mimes:image/*,application/pdf"

                                                >
                                                    <b-form-group
                                                        slot-scope="{ validate, valid, errors }"
                                                        :label="$t('image')"
                                                    >
                                                        <input
                                                            :state=" errors[0] ? false : valid ? true : null "
                                                            :class="{
                                                                'is-invalid': !!errors.length,
                                                            }"
                                                            @change="onFileSelectedEdit"
                                                            label="Choose Avatar"
                                                            type="file"
                                                            accept="image/*,application/pdf"
                                                        />
                                                        <b-form-invalid-feedback
                                                            id="Avatar-feedback"
                                                            >{{
                                                                errors[0]
                                                            }}</b-form-invalid-feedback
                                                        >
                                                    </b-form-group>
                                                </validation-provider>


                                                <a v-if="edit_statement.image" :href="edit_statement.image" download="Statement_file">{{ $t('Download') }}</a>
                                            </b-col>

                                            <b-col
                                                v-show="edit_statement.type =='OpeningBalance' "
                                                lg="6"
                                                md="6"
                                                sm="12">
                                                <validation-provider
                                                    name="Payment Type"
                                                    :rules="{
                                                        required:
                                                            edit_statement.type ==
                                                            'Openingbalance'
                                                                ? true
                                                                : false,
                                                    }">
                                                    <b-form-group
                                                        slot-scope="{
                                                            valid,
                                                            errors,
                                                        }"
                                                        :label="
                                                            $t('PayType') + ' *'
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
                                                            v-model="
                                                                edit_statement.debit_or_credit
                                                            "
                                                            :options="[
                                                                {
                                                                    label: $t(
                                                                        'Pay_Money'
                                                                    ),
                                                                    value: 'PayMoney',
                                                                },
                                                                {
                                                                    label: $t(
                                                                        'Receive_Money'
                                                                    ),
                                                                    value: 'ReceiveMoney',
                                                                },
                                                            ]"
                                                            :placeholder="
                                                                $t(
                                                                    'Choose_payment_type'
                                                                )
                                                            "
                                                        />
                                                        <b-form-invalid-feedback
                                                            >{{
                                                                errors[0]
                                                            }}</b-form-invalid-feedback
                                                        >
                                                    </b-form-group>
                                                </validation-provider>
                                            </b-col>
                                            <b-col
                                                lg="12"
                                                md="12"
                                                sm="12"
                                                class="mt-3"
                                            >
                                                <b-form-group
                                                    :label="$t('Note')"
                                                >
                                                    <b-form-textarea
                                                        id="textarea"
                                                        v-model="edit_statement.description"
                                                        rows="3"
                                                        max-rows="6"
                                                    ></b-form-textarea>
                                                </b-form-group>
                                            </b-col>

                                            <b-col md="12" class="mt-3">
                                                <b-button
                                                    variant="primary"
                                                    type="submit"
                                                    :disabled="SubmitProcessing"
                                                >
                                                    {{ $t("submit") }}
                                                </b-button>
                                                <div
                                                    v-once
                                                    class="typo__p"
                                                    v-if="SubmitProcessing"
                                                >
                                                    <div
                                                        class="spinner sm spinner-primary mt-3"
                                                    ></div>
                                                </div>
                                            </b-col>
                                        </b-row>
                                    </b-form>
                                </b-modal>
                            </validation-observer>
                            <validation-observer ref="Add_PaymentSente">
                                <b-modal
                                    hide-footer
                                    size="lg"
                                    id="Add_PaymentSente"
                                    :title="$t('IPayMoney')"
                                >
                                    <b-form @submit.prevent="Submit_Depsit">
                                        <b-row>
                                            <b-col lg="6" md="6" sm="12">
                                                <validation-provider
                                                    name="date"
                                                    :rules="{ required: true }"
                                                    v-slot="validationContext"
                                                >
                                                    <b-form-group
                                                        :label="$t('date')"
                                                    >
                                                        <b-form-input
                                                            v-if="
                                                                dateFormat ===
                                                                CONSTANTS.GREGORIAN
                                                            "
                                                            label="date"
                                                            :state="
                                                                getValidationState(
                                                                    validationContext
                                                                )
                                                            "
                                                            aria-describedby="date-feedback"
                                                            v-model="
                                                                PaymentSent.date
                                                            "
                                                            type="date"
                                                        ></b-form-input>
                                                        <!-- Hijri-Shamsi Date Picker -->
                                                        <shamsi-date-picker
                                                            v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                                            mode="single"
                                                            :column="1"
                                                            v-model="
                                                                PaymentSent.date
                                                            "
                                                            :styles="styles"
                                                            locale="fa"
                                                            :locale-config="
                                                                localeConfigs
                                                            "
                                                        />
                                                        <b-form-invalid-feedback
                                                            id="date-feedback"
                                                            >{{
                                                                validationContext
                                                                    .errors[0]
                                                            }}</b-form-invalid-feedback
                                                        >
                                                    </b-form-group>
                                                </validation-provider>
                                            </b-col>

                                            <b-col md="6">
                                                <validation-provider
                                                    name="Payment choice"
                                                    :rules="{
                                                        required:
                                                            !EditPaiementMode
                                                                ? true
                                                                : false,
                                                    }"
                                                >
                                                    <b-form-group
                                                        slot-scope="{
                                                            valid,
                                                            errors,
                                                        }"
                                                        :label="
                                                            $t('MoneyAccount') +
                                                            ' ( ' +
                                                            (moneyAccount?.amount ??
                                                                0) +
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
                                                            @input="
                                                                SelectPayment
                                                            "
                                                            v-model="
                                                                PaymentSent.account_id
                                                            "
                                                            :options="
                                                                moneyAccounts.map(
                                                                    (
                                                                        account
                                                                    ) => ({
                                                                        label: account.name,
                                                                        value: account.id,
                                                                    })
                                                                )
                                                            "
                                                            :reduce="
                                                                (label) =>
                                                                    label.value
                                                            "
                                                            :placeholder="
                                                                $t(
                                                                    'PleaseSelect'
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
                                            </b-col>
                                            <b-col md="6">
                                                <validation-provider
                                                    name="Payment choice"
                                                    :rules="{
                                                        required:
                                                            !EditPaiementMode
                                                                ? true
                                                                : false,
                                                    }"
                                                >
                                                    <b-form-group
                                                        slot-scope="{
                                                            valid,
                                                            errors,
                                                        }"
                                                        :label="
                                                            $t(
                                                                'StakeholderAccount'
                                                            ) +
                                                            ' ( ' +
                                                            (account?.amount ??
                                                                0) +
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
                                                            @input="
                                                                SelectAccount
                                                            "
                                                            v-model="
                                                                PaymentSent.customer_account_id
                                                            "
                                                            :options="
                                                                accounts.map(
                                                                    (
                                                                        account
                                                                    ) => ({
                                                                        label: account.name,
                                                                        value: account.id,
                                                                    })
                                                                )
                                                            "
                                                            :reduce="
                                                                (label) =>
                                                                    label.value
                                                            "
                                                            :placeholder="
                                                                $t(
                                                                    'PleaseSelect'
                                                                )
                                                            "
                                                        >
                                                        </v-select>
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
                                                                    New_Account()
                                                                "
                                                            >
                                                                <span>
                                                                    <i
                                                                        class="i-Add-User"
                                                                    ></i>
                                                                </span>
                                                            </b-button>
                                                        </b-input-group-append>

                                                        <b-form-invalid-feedback
                                                            >{{
                                                                errors[0]
                                                            }}</b-form-invalid-feedback
                                                        >
                                                    </b-form-group>
                                                </validation-provider>
                                            </b-col>

                                            <b-col lg="6" md="6" sm="12">
                                                <validation-provider
                                                    name="Amount"
                                                    :rules="{
                                                        required: true,
                                                        regex: /^\d*\.?\d*$/,
                                                    }"
                                                    v-slot="validationContext"
                                                >
                                                    <b-form-group
                                                        :label="$t('Amount')"
                                                    >
                                                        <b-input-group
                                                            :append="
                                                                currency ||
                                                                PaymentSent.currencyCode
                                                            "
                                                        >
                                                            <b-form-input
                                                                @keyup="
                                                                    Verified_PaymentSentAmount(
                                                                        PaymentSent.amount
                                                                    )
                                                                "
                                                                label="Amount"
                                                                :placeholder="
                                                                    $t('Amount')
                                                                "
                                                                v-model.number="
                                                                    PaymentSent.amount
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
                                                                validationContext
                                                                    .errors[0]
                                                            }}</b-form-invalid-feedback
                                                        >
                                                    </b-form-group>
                                                </validation-provider>
                                            </b-col>

                                             <b-col lg="6" md="6" sm="12">
                                                <validation-provider
                                                    name="Invoice_number"
                                                
                                                    v-slot="validationContext"
                                                >
                                                    <b-form-group :label="$t('Invoice_number')" >
                                                        <b-form-input
                                                                
                                                                label="Invoice Number"
                                                                :placeholder="$t('Invoice_number')"
                                                                v-model.number="PaymentSent.invoice_number"
                                                                :state="getValidationState(validationContext)"
                                                                aria-describedby="Invoice_number-feedback"
                                                            ></b-form-input>

                                                        <b-form-invalid-feedback id="Invoice_number-feedback" >
                                                            {{ validationContext.errors[0] }}
                                                        </b-form-invalid-feedback >
                                                    </b-form-group>
                                                </validation-provider>
                                            </b-col>

                                            
                                            <!-- Avatar -->
                                            <b-col md="6" sm="12" class="mb-3">
                                                <validation-provider
                                                    name="Avatar"
                                                    ref="Avatar"
                                                    rules="mimes:image/*,application/pdf"
                                                >
                                                    <b-form-group
                                                        slot-scope="{ validate, valid, errors }"
                                                        :label="$t('image')"
                                                    >
                                                        <input
                                                            :state=" errors[0] ? false : valid ? true : null "
                                                            :class="{
                                                                'is-invalid': !!errors.length,
                                                            }"
                                                            @change="onFileSelectedSend"
                                                            label="Choose Avatar"
                                                            type="file"
                                                            accept="image/*,application/pdf"
                                                        />
                                                        <b-form-invalid-feedback
                                                            id="Avatar-feedback"
                                                            >{{
                                                                errors[0]
                                                            }}</b-form-invalid-feedback
                                                        >
                                                    </b-form-group>
                                                </validation-provider>
                                                <a v-if="edit_statement.image" :href="edit_statement.image" download="Statement_file">{{ $t('Download') }}</a>
                                                
                                            </b-col>


                                            <b-col
                                                lg="12"
                                                md="12"
                                                sm="12"
                                                class="mt-3"
                                            >
                                                <b-form-group
                                                    :label="$t('Note')"
                                                >
                                                    <b-form-textarea
                                                        id="textarea"
                                                        v-model="
                                                            PaymentSent.description
                                                        "
                                                        rows="3"
                                                        max-rows="6"
                                                    ></b-form-textarea>
                                                </b-form-group>
                                            </b-col>
                                            <b-col md="12" class="mt-3">
                                                <b-button
                                                    variant="primary"
                                                    type="submit"
                                                    :disabled="
                                                        paymentProcessing
                                                    "
                                                    >{{
                                                        $t("submit")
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
                                            </b-col>
                                        </b-row>
                                    </b-form>
                                </b-modal>
                            </validation-observer>
                            
                            <validation-observer ref="Add_PaymentReceived">
                                <b-modal
                                    hide-footer
                                    size="lg"
                                    id="Add_PaymentReceived"
                                    :title="$t('IReceivedMoney')"
                                >
                                    <b-form
                                        @submit.prevent="Submit_PaymentReceived"
                                    >
                                        <b-row>
                                            <b-col lg="6" md="6" sm="12">
                                                <validation-provider
                                                    name="date"
                                                    :rules="{ required: true }"
                                                    v-slot="validationContext"
                                                >
                                                    <b-form-group :label="$t('date')">
                                                        <b-form-input 
                                                            v-if="dateFormat === CONSTANTS.GREGORIAN"
                                                            label="date"
                                                            :state="
                                                                getValidationState(
                                                                    validationContext
                                                                )
                                                            "
                                                            aria-describedby="date-feedback"
                                                            v-model="PaymentReceived.date"
                                                            type="date"
                                                        ></b-form-input>
                                                        <!-- Hijri-Shamsi Date Picker -->
                                                        <shamsi-date-picker
                                                            v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                                            mode="single"
                                                            :column="1"
                                                            v-model="
                                                                PaymentReceived.date
                                                            "
                                                            :styles="styles"
                                                            locale="fa"
                                                            :locale-config="
                                                                localeConfigs
                                                            "
                                                        />
                                                        <b-form-invalid-feedback
                                                            id="date-feedback"
                                                            >{{
                                                                validationContext
                                                                    .errors[0]
                                                            }}</b-form-invalid-feedback
                                                        >
                                                    </b-form-group>
                                                </validation-provider>
                                            </b-col>

                                            <b-col md="6">
                                                <validation-provider
                                                    name="Payment choice"
                                                    :rules="{
                                                        required:
                                                            !EditPaiementMode
                                                                ? true
                                                                : false,
                                                    }"
                                                >
                                                    <b-form-group
                                                        slot-scope="{
                                                            valid,
                                                            errors,
                                                        }"
                                                        :label="
                                                            $t('MoneyAccount') +
                                                            ' ( ' +
                                                            (moneyAccount?.amount ??
                                                                0) +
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
                                                            @input="
                                                                SelectPayment
                                                            "
                                                            v-model="
                                                                PaymentReceived.account_id
                                                            "
                                                            :options="
                                                                moneyAccounts.map(
                                                                    (
                                                                        account
                                                                    ) => ({
                                                                        label: account.name,
                                                                        value: account.id,
                                                                    })
                                                                )
                                                            "
                                                            :reduce="
                                                                (label) =>
                                                                    label.value
                                                            "
                                                            :placeholder="
                                                                $t(
                                                                    'PleaseSelect'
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
                                            </b-col>
                                            <b-col md="6">
                                                <validation-provider
                                                    name="Payment choice"
                                                    :rules="{
                                                        required:
                                                            !EditPaiementMode
                                                                ? true
                                                                : false,
                                                    }"
                                                >
                                                    <b-form-group slot-scope="{ valid, errors, }"
                                                        :label=" $t( 'StakeholderAccount' ) + ' ( ' + (account?.amount ??  0) + ' )' "  >
                                                        <v-select
                                                            :class="{ 'is-invalid': !!errors.length,  }"
                                                            :disabled="EditPaiementMode ? true : false"
                                                            :state=" errors[0] ? false : valid ? true : null "
                                                            @input=" SelectAccount "
                                                            v-model=" PaymentReceived.customer_account_id "
                                                            :options=" accounts.map( ( account ) => ({ label: account.name, value: account.id, }) )"
                                                            :reduce="
                                                                (label) =>
                                                                    label.value
                                                            "
                                                            :placeholder="
                                                                $t(
                                                                    'PleaseSelect'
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
                                            </b-col>

                                            <b-col lg="6" md="6" sm="12">
                                                <validation-provider
                                                    name="Amount"
                                                    :rules="{ required: true, regex: /^\d*\.?\d*$/, }"
                                                    v-slot="validationContext"
                                                >
                                                    <b-form-group :label="$t('Amount')" >
                                                        <b-input-group
                                                            :append="
                                                                currency ||
                                                                PaymentReceived.currencyCode
                                                            "
                                                        >
                                                            <b-form-input
                                                                @keyup=" Verified_PaymentReceivedAmount( PaymentReceived.amount) "
                                                                label="Amount"
                                                                :placeholder=" $t('Amount')  "
                                                                v-model.number=" PaymentReceived.amount "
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
                                                                validationContext
                                                                    .errors[0]
                                                            }}</b-form-invalid-feedback
                                                        >
                                                    </b-form-group>
                                                </validation-provider>
                                            </b-col>


                                            
                                            <b-col lg="6" md="6" sm="12">
                                                <validation-provider
                                                    name="Invoice_number"
                                                    
                                                    v-slot="validationContext"
                                                >
                                                    <b-form-group :label="$t('Invoice_number')" >
                                                        <b-form-input
                                                                
                                                                label="Invoice Number"
                                                                :placeholder="$t('Invoice_number')"
                                                                v-model.number="PaymentReceived.invoice_number"
                                                                :state="getValidationState(validationContext)"
                                                                aria-describedby="Invoice_number-feedback"
                                                            ></b-form-input>

                                                        <b-form-invalid-feedback id="Invoice_number-feedback" >
                                                            {{ validationContext .errors[0] }}
                                                        </b-form-invalid-feedback >
                                                    </b-form-group>
                                                </validation-provider>
                                            </b-col>

                                            
                                            <!-- Avatar -->
                                            <b-col md="6" sm="12" class="mb-3">
                                                <validation-provider
                                                    name="Avatar"
                                                    ref="Avatar"
                                                    rules="mimes:image/*,application/pdf"
                                                >
                                                    <b-form-group
                                                        slot-scope="{ validate, valid, errors }"
                                                        :label="$t('image')"
                                                    >
                                                        <input
                                                            :state=" errors[0] ? false : valid ? true : null "
                                                            :class="{
                                                                'is-invalid': !!errors.length,
                                                            }"
                                                            @change="onFileSelectedReceived"
                                                            label="Choose Avatar"
                                                            type="file"
                                                            accept="image/*,application/pdf"
                                                        />
                                                        <b-form-invalid-feedback
                                                            id="Avatar-feedback"
                                                            >{{
                                                                errors[0]
                                                            }}</b-form-invalid-feedback
                                                        >
                                                    </b-form-group>
                                                </validation-provider>
                                                
                                            </b-col>

                                            <b-col
                                                lg="12"
                                                md="12"
                                                sm="12"
                                                class="mt-3"
                                            >
                                                <b-form-group
                                                    :label="$t('Note')"
                                                >
                                                    <b-form-textarea
                                                        id="textarea"
                                                        v-model="
                                                            PaymentReceived.description
                                                        "
                                                        rows="3"
                                                        max-rows="6"
                                                    ></b-form-textarea>
                                                </b-form-group>
                                            </b-col>
                                            <b-col md="12" class="mt-3">
                                                <b-button
                                                    variant="primary"
                                                    type="submit"
                                                    :disabled="
                                                        paymentProcessing
                                                    "
                                                    >{{
                                                        $t("submit")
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
                                            </b-col>
                                        </b-row>
                                    </b-form>
                                </b-modal>
                            </validation-observer>

                            <!-- //!merge as transfer -->
                            <validation-observer ref="create_money_exchange">
                                <b-modal
                                    hide-footer
                                    size="lg"
                                    id="create_money_exchange"
                                    :title="editmode ? $t('Edit') : $t('Add')"
                                >
                                    <b-form
                                        @submit.prevent="Submit_MoneyExchange"
                                    >
                                        <b-row>
                                            <!-- date  -->
                                            <b-col md="12">
                                                <validation-provider
                                                    name="date"
                                                    :rules="{ required: true }"
                                                    v-slot="validationContext"
                                                >
                                                    <b-form-group
                                                        :label="
                                                            $t('date') +
                                                            ' ' +
                                                            '*'
                                                        "
                                                    >
                                                        <b-form-input
                                                            v-if="
                                                                dateFormat ===
                                                                CONSTANTS.GREGORIAN
                                                            "
                                                            :state="
                                                                getValidationState(
                                                                    validationContext
                                                                )
                                                            "
                                                            aria-describedby="date-feedback"
                                                            type="date"
                                                            v-model="
                                                                money_exchange.date
                                                            "
                                                        ></b-form-input>
                                                        <!-- Hijri-Shamsi Date Picker -->
                                                        <shamsi-date-picker
                                                            v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                                            mode="single"
                                                            :column="1"
                                                            v-model="
                                                                money_exchange.date
                                                            "
                                                            :styles="styles"
                                                            locale="fa"
                                                            :locale-config="
                                                                localeConfigs
                                                            "
                                                        />
                                                        <b-form-invalid-feedback
                                                            id="date-feedback"
                                                        >
                                                            {{
                                                                validationContext
                                                                    .errors[0]
                                                            }}
                                                        </b-form-invalid-feedback>
                                                    </b-form-group>
                                                </validation-provider>
                                            </b-col>
                                            <b-col md="6">
                                                <validation-provider
                                                    name="MoneyAccount"
                                                    :rules="{ required: true }"
                                                    v-slot="validationContext"
                                                >
                                                    <b-form-group
                                                        :label="
                                                            $t(
                                                                'FromMoneyAccount'
                                                            ) +
                                                            ' ' +
                                                            '*'
                                                        "
                                                    >
                                                        <v-select
                                                            :placeholder="
                                                                $t(
                                                                    'Choose_MoneyAccount'
                                                                )
                                                            "
                                                            v-model="
                                                                money_exchange.from_account
                                                            "
                                                            :options="
                                                                exchange_accounts.map(
                                                                    (
                                                                        account
                                                                    ) => ({
                                                                        label: account.name,
                                                                        value: account.id,
                                                                    })
                                                                )
                                                            "
                                                            :reduce="
                                                                (account) =>
                                                                    account.value
                                                            "
                                                            :state="
                                                                getValidationState(
                                                                    validationContext
                                                                )
                                                            "
                                                            aria-describedby="currency-feedback"
                                                            @input="
                                                                handleChangefromAccount
                                                            "
                                                        ></v-select>
                                                        <b-form-invalid-feedback
                                                            id="currency-feedback"
                                                        >
                                                            {{
                                                                validationContext
                                                                    .errors[0]
                                                            }}
                                                        </b-form-invalid-feedback>
                                                    </b-form-group>
                                                </validation-provider>
                                            </b-col>
                                            <b-col md="6">
                                                <validation-provider
                                                    name="MoneyAccount"
                                                    :rules="{ required: true }"
                                                    v-slot="validationContext"
                                                >
                                                    <b-form-group
                                                        :label="
                                                            $t(
                                                                'ToMoneyAccount'
                                                            ) +
                                                            ' ' +
                                                            '*'
                                                        "
                                                    >
                                                        <v-select
                                                            :placeholder="
                                                                $t(
                                                                    'Choose_MoneyAccount'
                                                                )
                                                            "
                                                            v-model="
                                                                money_exchange.to_account
                                                            "
                                                            :options="
                                                                exchange_accounts
                                                                    .filter(
                                                                        (
                                                                            account
                                                                        ) =>
                                                                            account.id !==
                                                                            money_exchange.from_account
                                                                    )
                                                                    .map(
                                                                        (
                                                                            account
                                                                        ) => ({
                                                                            label: account.name,
                                                                            value: account.id,
                                                                        })
                                                                    )
                                                            "
                                                            :reduce="
                                                                (account) =>
                                                                    account.value
                                                            "
                                                            :state="
                                                                getValidationState(
                                                                    validationContext
                                                                )
                                                            "
                                                            aria-describedby="currency-feedback"
                                                            @input="
                                                                handleChangetoAccount
                                                            "
                                                        ></v-select>
                                                        <b-form-invalid-feedback
                                                            id="currency-feedback"
                                                        >
                                                            {{
                                                                validationContext
                                                                    .errors[0]
                                                            }}
                                                        </b-form-invalid-feedback>
                                                    </b-form-group>
                                                </validation-provider>
                                            </b-col>
                                            <b-col md="6">
                                                <validation-provider
                                                    name="Amount"
                                                    :rules="{ required: true }"
                                                    v-slot="validationContext"
                                                >
                                                    <b-form-group
                                                        :label="
                                                            $t('Amount') +
                                                            ' ' +
                                                            '*'
                                                        "
                                                    >
                                                        <b-input-group
                                                            :append="
                                                                from_account.currency ===
                                                                ''
                                                                    ? 'USD'
                                                                    : from_account
                                                                          .currency
                                                                          ?.code
                                                            "
                                                        >
                                                            <b-form-input
                                                                :placeholder="
                                                                    $t(
                                                                        'Enter_Amount'
                                                                    )
                                                                "
                                                                :state="
                                                                    getValidationState(
                                                                        validationContext
                                                                    )
                                                                "
                                                                aria-describedby="amount-feedback"
                                                                v-model="
                                                                    money_exchange.from_amount
                                                                "
                                                                @input="handleFromAmountChange"
                                                            ></b-form-input>
                                                        </b-input-group>
                                                        <b-form-invalid-feedback
                                                            id="amount-feedback"
                                                        >
                                                            {{
                                                                validationContext
                                                                    .errors[0]
                                                            }}
                                                        </b-form-invalid-feedback>
                                                    </b-form-group>
                                                </validation-provider>
                                            </b-col>
                                            <b-col md="6">
                                                <validation-provider
                                                    name="Amount"
                                                    :rules="{ required: true }"
                                                    v-slot="validationContext"
                                                >
                                                    <b-form-group
                                                        :label="
                                                            $t('Amount') +
                                                            ' ' +
                                                            '*'
                                                        "
                                                    >
                                                        <b-input-group
                                                            :append="
                                                                to_account.currency ===
                                                                ''
                                                                    ? 'USD'
                                                                    : to_account
                                                                          .currency
                                                                          ?.code
                                                            "
                                                        >
                                                            <b-form-input
                                                                :placeholder="
                                                                    $t(
                                                                        'Enter_Amount'
                                                                    )
                                                                "
                                                                :state="
                                                                    getValidationState(
                                                                        validationContext
                                                                    )
                                                                "
                                                                aria-describedby="amount-feedback"
                                                                v-model="
                                                                    money_exchange.to_amount
                                                                "
                                                            ></b-form-input>
                                                        </b-input-group>
                                                        <b-form-invalid-feedback
                                                            id="amount-feedback"
                                                        >
                                                            {{
                                                                validationContext
                                                                    .errors[0]
                                                            }}
                                                        </b-form-invalid-feedback>
                                                    </b-form-group>
                                                </validation-provider>
                                            </b-col>
                                            <!-- Note -->
                                            <b-col lg="12" md="12" sm="12">
                                                <b-form-group
                                                    :label="
                                                        $t(
                                                            'Please_provide_any_details'
                                                        )
                                                    "
                                                >
                                                    <b-form-textarea
                                                        id="textarea"
                                                        v-model="
                                                            money_exchange.description
                                                        "
                                                        rows="3"
                                                        max-rows="6"
                                                    ></b-form-textarea>
                                                </b-form-group>
                                            </b-col>
                                            <b-col md="12" class="mt-3">
                                                <b-button
                                                    variant="primary"
                                                    type="submit"
                                                    :disabled="
                                                        paymentProcessing
                                                    "
                                                    >{{
                                                        $t("submit")
                                                    }}</b-button
                                                >
                                                <div
                                                    v-if="paymentProcessing"
                                                    class="typo__p"
                                                >
                                                    <div
                                                        class="spinner sm spinner-primary mt-3"
                                                    ></div>
                                                </div>
                                            </b-col>
                                        </b-row>
                                    </b-form>
                                </b-modal>
                            </validation-observer>
                            <!-- //!end merge as transfer -->

                            <b-sidebar
                                id="sidebar-right"
                                :title="$t('Filter')"
                                bg-variant="white"
                                right
                                shadow
                            >
                                <div class="px-3 py-2">
                                    <b-row>
                                        <b-col md="12">
                                            <b-form-group
                                                :label="
                                                    $t('Stakeholder_account')
                                                "
                                            >
                                                <v-select
                                                    v-model="Filter_Account"
                                                    :reduce="
                                                        (label) => label.value
                                                    "
                                                    :placeholder="
                                                        $t('Choose_Account')
                                                    "
                                                    :options="
                                                        accounts.map(
                                                            (account) => ({
                                                                label: account.name,
                                                                value: account.id,
                                                            })
                                                        )
                                                    "
                                                />
                                            </b-form-group>
                                        </b-col>
                                        <b-col md="12">
                                            <b-form-group :label="$t('Type')">
                                                <v-select
                                                    v-model="type"
                                                    :reduce="
                                                        (label) => label.value
                                                    "
                                                    :placeholder="
                                                        $t('Choose_Warehouse')
                                                    "
                                                    :options="[
                                                        {
                                                            label: 'Sales',
                                                            value: 'sale',
                                                        },
                                                        {
                                                            label: 'Sale Return',
                                                            value: 'sale_return',
                                                        },
                                                        {
                                                            label: 'Purchase',
                                                            value: 'purchase',
                                                        },
                                                        {
                                                            label: 'Purchase Return',
                                                            value: 'purchase_return',
                                                        },
                                                        
                                                        {
                                                            label: 'Sale Payment',
                                                            value: 'sale_payment',
                                                        },
                                                        {
                                                            label: 'Sale Return Payment',
                                                            value: 'sale_return_payment',
                                                        },
                                                        {
                                                            label: 'Purchase Payment',
                                                            value: 'purchase_payment',
                                                        },
                                                        {
                                                            label: 'Purchase Return Payment',
                                                            value: 'purchase_return_payment',
                                                        },
                                                        {
                                                            label: 'Money Paid',
                                                            value: 'PaymentSent',
                                                        },
                                                        {
                                                            label: 'Received Money',
                                                            value: 'PaymentReceived',
                                                        }
                                            
                                                    ]"
                                                />
                                            </b-form-group>
                                        </b-col>

                                        <b-col md="6" sm="12">
                                            <b-button
                                                @click="
                                                    FechStatement(
                                                        serverParams.page
                                                    )
                                                "
                                                variant="primary ripple m-1"
                                                size="sm"
                                                block
                                            >
                                                <i class="i-Filter-2"></i>
                                                {{ $t("Filter") }}
                                            </b-button>
                                        </b-col>
                                        <b-col md="6" sm="12">
                                            <b-button
                                                @click="Reset_Filter()"
                                                variant="danger ripple m-1"
                                                size="sm"
                                                block
                                            >
                                                <i class="i-Power-2"></i>
                                                {{ $t("Reset") }}
                                            </b-button>
                                        </b-col>
                                    </b-row>
                                </div>
                            </b-sidebar>
                        </b-tab>

                        <!-- Sales Table -->
                        <b-tab
                            v-if="currentUserPermissions.includes('Sales_view')"
                            :title="$t('Sales')"
                            @click="salesReport"
                        >
                            <vue-good-table
                                mode="remote"
                                :columns="columns_sales"
                                :totalRows="totalRows_sales"
                                :rows="sales"
                                @on-page-change="PageChangeSales"
                                @on-per-page-change="onPerPageChangeSales"
                                @on-search="onSearch_sales"
                                :search-options="{
                                    placeholder: $t('Search_this_table'),
                                    enabled: true,
                                }"
                                :pagination-options="{
                                    enabled: true,
                                    mode: 'records',
                                    nextLabel: 'next',
                                    prevLabel: 'prev',
                                }"
                                styleClass="tableOne table-hover vgt-table"
                            >
                                <div slot="table-actions" class="mt-2 mb-3">
                                    <b-button
                                        @click="salePDF()"
                                        size="sm"
                                        variant="outline-success ripple m-1"
                                    >
                                        <i class="i-File-Copy"></i> PDF
                                    </b-button>
                                </div>
                                <template slot="table-row" slot-scope="props">
                                    <div v-if="props.column.field == 'statut'">
                                        <span
                                            v-if="
                                                props.row.statut == 'completed'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("complete") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.statut == 'pending'
                                            "
                                            class="badge badge-outline-info"
                                            >{{ $t("Pending") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-warning"
                                            >{{ $t("Ordered") }}</span
                                        >
                                    </div>
                                    <div
                                        v-else-if="
                                            props.column.field ==
                                            'payment_status'
                                        "
                                    >
                                        <span
                                            v-if="
                                                props.row.payment_status ==
                                                'paid'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("Paid") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.payment_status ==
                                                'partial'
                                            "
                                            class="badge badge-outline-primary"
                                            >{{ $t("partial") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-warning"
                                            >{{ $t("Unpaid") }}</span
                                        >
                                    </div>
                                    <div
                                        v-else-if="
                                            props.column.field ==
                                            'shipping_status'
                                        "
                                    >
                                        <span
                                            v-if="
                                                props.row.shipping_status ==
                                                'ordered'
                                            "
                                            class="badge badge-outline-warning"
                                            >{{ $t("Ordered") }}</span
                                        >

                                        <span
                                            v-else-if="
                                                props.row.shipping_status ==
                                                'packed'
                                            "
                                            class="badge badge-outline-info"
                                            >{{ $t("Packed") }}</span
                                        >

                                        <span
                                            v-else-if="
                                                props.row.shipping_status ==
                                                'shipped'
                                            "
                                            class="badge badge-outline-secondary"
                                            >{{ $t("Shipped") }}</span
                                        >

                                        <span
                                            v-else-if="
                                                props.row.shipping_status ==
                                                'delivered'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("Delivered") }}</span
                                        >

                                        <span
                                            v-else-if="
                                                props.row.shipping_status ==
                                                'cancelled'
                                            "
                                            class="badge badge-outline-danger"
                                            >{{ $t("Cancelled") }}</span
                                        >
                                    </div>
                                </template>

                                <template slot="table-row" slot-scope="props">
                                    <div v-if="props.column.field == 'Ref'">
                                        <router-link
                                            :to="
                                                '/app/sales/detail/' +
                                                props.row.id
                                            "
                                        >
                                            <span class="ul-btn__text ml-1">{{
                                                props.row.Ref
                                            }}</span>
                                        </router-link>
                                    </div>
                                </template>
                            </vue-good-table>
                        </b-tab>

                        <!-- Returns Table -->
                        <b-tab
                            v-if="
                                currentUserPermissions.includes(
                                    'Sale_Returns_view'
                                )
                            "
                            :title="$t('SalesReturn')"
                            @click="saleReturnsReport"
                        >
                            <vue-good-table
                                mode="remote"
                                :columns="columns_returns"
                                :totalRows="totalRows_returns"
                                :rows="returns_customer"
                                @on-page-change="PageChangeReturn"
                                @on-per-page-change="onPerPageChangeReturn"
                                @on-search="onSearch_return_sales"
                                :search-options="{
                                    placeholder: $t('Search_this_table'),
                                    enabled: true,
                                }"
                                :pagination-options="{
                                    enabled: true,
                                    mode: 'records',
                                    nextLabel: 'next',
                                    prevLabel: 'prev',
                                }"
                                styleClass="tableOne table-hover vgt-table"
                            >
                                <div slot="table-actions" class="mt-2 mb-3">
                                    <b-button
                                        @click="saleReturnPDF()"
                                        size="sm"
                                        variant="outline-success ripple m-1"
                                    >
                                        <i class="i-File-Copy"></i> PDF
                                    </b-button>
                                </div>
                                <template slot="table-row" slot-scope="props">
                                    <div v-if="props.column.field == 'statut'">
                                        <span
                                            v-if="
                                                props.row.statut == 'received'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("Received") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-info"
                                            >{{ $t("Pending") }}</span
                                        >
                                    </div>

                                    <div
                                        v-else-if="
                                            props.column.field ==
                                            'payment_status'
                                        "
                                    >
                                        <span
                                            v-if="
                                                props.row.payment_status ==
                                                'paid'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("Paid") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.payment_status ==
                                                'partial'
                                            "
                                            class="badge badge-outline-primary"
                                            >{{ $t("partial") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-warning"
                                            >{{ $t("Unpaid") }}</span
                                        >
                                    </div>
                                    <div
                                        v-else-if="props.column.field == 'Ref'"
                                    >
                                        <router-link
                                            :to="
                                                '/app/sale_return/detail/' +
                                                props.row.id
                                            "
                                        >
                                            <span class="ul-btn__text ml-1">{{
                                                props.row.Ref
                                            }}</span>
                                        </router-link>
                                    </div>
                                    <div
                                        v-else-if="
                                            props.column.field == 'sale_ref' &&
                                            props.row.sale_id
                                        "
                                    >
                                        <router-link
                                            :to="
                                                '/app/sales/detail/' +
                                                props.row.sale_id
                                            "
                                        >
                                            <span class="ul-btn__text ml-1">{{
                                                props.row.sale_ref
                                            }}</span>
                                        </router-link>
                                    </div>
                                </template>
                            </vue-good-table>
                        </b-tab>
                        <!--purchase table-->
                        <b-tab
                            v-if="
                                currentUserPermissions.includes(
                                    'Purchases_view'
                                )
                            "
                            :title="$t('Purchase')"
                            @click="purchasesReport"
                        >
                            <vue-good-table
                                mode="remote"
                                :columns="columns_Purchases"
                                :totalRows="totalRows_purchases"
                                :rows="purchases"
                                @on-page-change="PageChangePurchases"
                                @on-per-page-change="onPerPageChangePurchases"
                                @on-search="onSearch_purchases"
                                :search-options="{
                                    placeholder: $t('Search_this_table'),
                                    enabled: true,
                                }"
                                :pagination-options="{
                                    enabled: true,
                                    mode: 'records',
                                    nextLabel: 'next',
                                    prevLabel: 'prev',
                                }"
                                styleClass="tableOne table-hover vgt-table"
                            >
                                <div slot="table-actions" class="mt-2 mb-3">
                                    <b-button
                                        @click="purchasePDF()"
                                        size="sm"
                                        variant="outline-success ripple m-1"
                                    >
                                        <i class="i-File-Copy"></i> PDF
                                    </b-button>
                                </div>
                                <template slot="table-row" slot-scope="props">
                                    <div v-if="props.column.field == 'statut'">
                                        <span
                                            v-if="
                                                props.row.statut == 'received'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("complete") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.statut == 'pending'
                                            "
                                            class="badge badge-outline-info"
                                            >{{ $t("Pending") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-warning"
                                            >{{ $t("Ordered") }}</span
                                        >
                                    </div>
                                    <div
                                        v-else-if="
                                            props.column.field ==
                                            'payment_status'
                                        "
                                    >
                                        <span
                                            v-if="
                                                props.row.payment_status ==
                                                'paid'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("Paid") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.payment_status ==
                                                'partial'
                                            "
                                            class="badge badge-outline-primary"
                                            >{{ $t("partial") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-warning"
                                            >{{ $t("Unpaid") }}</span
                                        >
                                    </div>
                                    <div
                                        v-else-if="
                                            props.column.field ==
                                            'shipping_status'
                                        "
                                    >
                                        <span
                                            v-if="
                                                props.row.shipping_status ==
                                                'ordered'
                                            "
                                            class="badge badge-outline-warning"
                                            >{{ $t("Ordered") }}</span
                                        >

                                        <span
                                            v-else-if="
                                                props.row.shipping_status ==
                                                'packed'
                                            "
                                            class="badge badge-outline-info"
                                            >{{ $t("Packed") }}</span
                                        >

                                        <span
                                            v-else-if="
                                                props.row.shipping_status ==
                                                'shipped'
                                            "
                                            class="badge badge-outline-secondary"
                                            >{{ $t("Shipped") }}</span
                                        >

                                        <span
                                            v-else-if="
                                                props.row.shipping_status ==
                                                'delivered'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("Delivered") }}</span
                                        >

                                        <span
                                            v-else-if="
                                                props.row.shipping_status ==
                                                'cancelled'
                                            "
                                            class="badge badge-outline-danger"
                                            >{{ $t("Cancelled") }}</span
                                        >
                                    </div>
                                </template>
                            </vue-good-table>
                        </b-tab>
                        <!--purchase return table-->

                        <b-tab
                            v-if="currentUserPermissions.includes( 'Purchase_Returns_view')"
                            :title="$t('PurchasesReturn')"
                            @click="purchaseReturnsReport"
                        >
                            <vue-good-table
                                mode="remote"
                                :columns="columns_purchase_returns"
                                :totalRows="totalRows_returns_purchase"
                                :rows="returns_supplier"
                                @on-page-change="PageChangeReturnPurchase"
                                @on-per-page-change="
                                    onPerPageChangeReturnPurchase
                                "
                                @on-search="onSearch_return_purchases"
                                :search-options="{
                                    placeholder: $t('Search_this_table'),
                                    enabled: true,
                                }"
                                :pagination-options="{
                                    enabled: true,
                                    mode: 'records',
                                    nextLabel: 'next',
                                    prevLabel: 'prev',
                                }"
                                styleClass="tableOne table-hover vgt-table"
                            >
                                <div slot="table-actions" class="mt-2 mb-3">
                                    <b-button
                                        @click="purchaseReturnPDF()"
                                        size="sm"
                                        variant="outline-success ripple m-1"
                                    >
                                        <i class="i-File-Copy"></i> PDF
                                    </b-button>
                                </div>
                                <template slot="table-row" slot-scope="props">
                                    <div v-if="props.column.field == 'statut'">
                                        <span
                                            v-if="
                                                props.row.statut == 'received'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("Received") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-info"
                                            >{{ $t("Pending") }}</span
                                        >
                                    </div>

                                    <div
                                        v-else-if="
                                            props.column.field ==
                                            'payment_status'
                                        "
                                    >
                                        <span
                                            v-if="
                                                props.row.payment_status ==
                                                'paid'
                                            "
                                            class="badge badge-outline-success"
                                            >{{ $t("Paid") }}</span
                                        >
                                        <span
                                            v-else-if="
                                                props.row.payment_status ==
                                                'partial'
                                            "
                                            class="badge badge-outline-primary"
                                            >{{ $t("partial") }}</span
                                        >
                                        <span
                                            v-else
                                            class="badge badge-outline-warning"
                                            >{{ $t("Unpaid") }}</span
                                        >
                                    </div>
                                    <div
                                        v-else-if="props.column.field == 'Ref'"
                                    >
                                        <router-link
                                            :to="
                                                '/app/purchase_return/detail/' +
                                                props.row.id
                                            "
                                        >
                                            <span class="ul-btn__text ml-1">{{
                                                props.row.Ref
                                            }}</span>
                                        </router-link>
                                    </div>
                                    <div
                                        v-else-if="
                                            props.column.field ==
                                                'purchase_ref' &&
                                            props.row.purchase_id
                                        "
                                    >
                                        <router-link
                                            :to="
                                                '/app/purchases/detail/' +
                                                props.row.purchase_id
                                            "
                                        >
                                            <span class="ul-btn__text ml-1">{{
                                                props.row.purchase_ref
                                            }}</span>
                                        </router-link>
                                    </div>
                                </template>
                            </vue-good-table>
                        </b-tab>

               
                        <!-- account tab -->
                        <b-tab v-if="currentUserPermissions.includes('create_account')"
                            :title="$t('Accounts')"
                            @click="accountsReport"
                        >
                            <vue-good-table
                                :columns="columns_account"
                                styleClass="order-table vgt-table"
                                row-style-class="text-left"
                                :rows="customerAccounts"
                            >
                                <div slot="table-actions" class="mt-2 mb-3">
                                    <b-button
                                        v-if="
                                            currentUserPermissions.includes(
                                                'merge_account'
                                            )
                                        "
                                        @click="New_money_exchange()"
                                        size="sm"
                                        variant="outline-danger ripple m-1"
                                    >
                                        <i class="i-File-Excel"></i>
                                        {{ $t("exchange") }}
                                    </b-button>
                                    <div
                                        v-if="
                                            currentUserPermissions.includes(
                                                'create_account'
                                            )
                                        "
                                        class="btn-sm btn btn-primary ripple btn-icon m-1"
                                        @click="New_Account()"
                                    >
                                        <span class="ul-btn__icon">
                                            <i class="i-Add"></i>
                                        </span>
                                        <span class="ul-btn__text ml-1">{{
                                            $t("Add")
                                        }}</span>
                                    </div>
                                </div>
                                <template slot="table-row" slot-scope="props">
                                    <span
                                        v-if="
                                            props.column.field == 'actions' &&
                                            currentUserPermissions.includes(
                                                'edit_account'
                                            )
                                        "
                                    >
                                        <a
                                            @click="
                                                Edit_MoneyAccount(props.row)
                                            "
                                            title="Edit"
                                            v-b-tooltip.hover
                                        >
                                            <i
                                                class="i-Edit text-25 text-success"
                                            ></i>
                                        </a>
                                    </span>
                                </template>
                            </vue-good-table>

                            <validation-observer ref="create_account">
                                <b-modal
                                    hide-footer
                                    size="lg"
                                    id="New_Account"
                                    :title="editmode ? $t('Edit') : $t('Add')"
                                >
                                    <b-form
                                        @submit.prevent="Submit_MoneyAccount"
                                    >
                                        <b-row>
                                            <b-col lg="6" md="6" sm="12">
                                                <validation-provider
                                                    name="account name"
                                                    :rules="{
                                                        required: true,
                                                        min: 3,
                                                    }"
                                                    v-slot="validationContext"
                                                >
                                                    <b-form-group
                                                        :label="
                                                            $t('AccountName') +
                                                            ' ' +
                                                            '*'
                                                        "
                                                    >
                                                        <b-form-input
                                                            :placeholder="
                                                                $t(
                                                                    'Enter_Account_name'
                                                                )
                                                            "
                                                            :state="
                                                                getValidationState(
                                                                    validationContext
                                                                )
                                                            "
                                                            aria-describedby="Name-feedback"
                                                            label="Name"
                                                            v-model="
                                                                account.name
                                                            "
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
                                            <b-col v-show="!editmode" md="6">
                                                <validation-provider
                                                    name="Currency"
                                                    :rules="{
                                                        required: editmode
                                                            ? false
                                                            : true,
                                                    }"
                                                    v-slot="validationContext"
                                                >
                                                    <b-form-group
                                                        :label="
                                                            $t('currency') +
                                                            ' ' +
                                                            '*'
                                                        "
                                                    >
                                                        <v-select
                                                            :placeholder="
                                                                $t(
                                                                    'Choose_Currency'
                                                                )
                                                            "
                                                            v-model="
                                                                account.currency
                                                            "
                                                            :options="
                                                                currencies.map(
                                                                    (
                                                                        currency
                                                                    ) => ({
                                                                        label: currency.name,
                                                                        value: currency.id,
                                                                    })
                                                                )
                                                            "
                                                            :reduce="
                                                                (currency) =>
                                                                    currency.value
                                                            "
                                                            :state="
                                                                getValidationState(
                                                                    validationContext
                                                                )
                                                            "
                                                            @input="
                                                                handleChangeCurrency
                                                            "
                                                            aria-describedby="currency-feedback"
                                                        ></v-select>
                                                        <b-form-invalid-feedback
                                                            id="currency-feedback"
                                                            >{{
                                                                validationContext
                                                                    .errors[0]
                                                            }}</b-form-invalid-feedback
                                                        >
                                                    </b-form-group>
                                                </validation-provider>
                                            </b-col>
                                            <b-col v-show="!editmode" md="6">
                                                <validation-provider
                                                    name="Amount"
                                                    :rules="{
                                                        required: editmode
                                                            ? false
                                                            : true,
                                                        max: 8,
                                                    }"
                                                    v-slot="validationContext"
                                                >
                                                    <b-form-group
                                                        :label="
                                                            $t('Amount') +
                                                            ' ' +
                                                            '*'
                                                        "
                                                    >
                                                        <b-input-group
                                                            :append="
                                                                currencies[
                                                                    currentCurrencyIndex
                                                                ]
                                                                    ? currencies[
                                                                          currentCurrencyIndex
                                                                      ].code
                                                                    : account.currency
                                                            "
                                                        >
                                                            <b-form-input
                                                                :placeholder="
                                                                    $t(
                                                                        'Enter_Amount'
                                                                    )
                                                                "
                                                                :state="
                                                                    getValidationState(
                                                                        validationContext
                                                                    )
                                                                "
                                                                aria-describedby="amount-feedback"
                                                                label="Amount"
                                                                v-model="
                                                                    account.amount
                                                                "
                                                            ></b-form-input>
                                                        </b-input-group>
                                                        <b-form-invalid-feedback
                                                            id="Rate-feedback"
                                                            >{{
                                                                validationContext
                                                                    .errors[0]
                                                            }}</b-form-invalid-feedback
                                                        >
                                                    </b-form-group>
                                                </validation-provider>
                                            </b-col>
                                            <b-col
                                                v-show="
                                                    account
                                                        ? account.amount > 0
                                                        : false
                                                "
                                                lg="6"
                                                md="6"
                                                sm="12"
                                            >
                                                <validation-provider
                                                    name="Payment Type"
                                                >
                                                    <b-form-group
                                                        slot-scope="{
                                                            valid,
                                                            errors,
                                                        }"
                                                        :label="
                                                            $t('PayType') + ' *'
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
                                                            v-model="
                                                                account.debit_or_credit
                                                            "
                                                            :options="[
                                                                {
                                                                    label: $t(
                                                                        'Pay_Money'
                                                                    ),
                                                                    value: 'PayMoney',
                                                                },
                                                                {
                                                                    label: $t(
                                                                        'Receive_Money'
                                                                    ),
                                                                    value: 'ReceiveMoney',
                                                                },
                                                            ]"
                                                            :placeholder="
                                                                $t(
                                                                    'Choose_payment_type'
                                                                )
                                                            "
                                                        />
                                                        <b-form-invalid-feedback
                                                            >{{
                                                                errors[0]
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
                                                    >{{
                                                        $t("submit")
                                                    }}</b-button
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
                                            </b-col>
                                        </b-row>
                                    </b-form>
                                </b-modal>
                            </validation-observer>
                            <validation-observer ref="update_account">
                                <b-modal
                                    hide-footer
                                    size="lg"
                                    id="Update_Account"
                                    :title="$t('Edit')"
                                >
                                    <b-form
                                        @submit.prevent="Update_MoneyAccount"
                                    >
                                        <b-row>
                                            <b-col lg="6" md="6" sm="12">
                                                <validation-provider
                                                    name="account name"
                                                    :rules="{
                                                        required: true,
                                                        min: 3,
                                                    }"
                                                    v-slot="validationContext"
                                                >
                                                    <b-form-group
                                                        :label="
                                                            $t('AccountName') +
                                                            ' ' +
                                                            '*'
                                                        "
                                                    >
                                                        <b-form-input
                                                            :placeholder="
                                                                $t(
                                                                    'Enter_Account_name'
                                                                )
                                                            "
                                                            :state="
                                                                getValidationState(
                                                                    validationContext
                                                                )
                                                            "
                                                            aria-describedby="Name-feedback"
                                                            label="Name"
                                                            v-model="
                                                                account.name
                                                            "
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

                                            <b-col md="12" class="mt-3">
                                                <b-button
                                                    variant="primary"
                                                    type="submit"
                                                    :disabled="SubmitProcessing"
                                                    >{{
                                                        $t("submit")
                                                    }}</b-button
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
                                            </b-col>
                                        </b-row>
                                    </b-form>
                                </b-modal>
                            </validation-observer>
                        </b-tab>

                        <!-- Selling_Product -->
                        <b-tab
                            v-if="currentUserPermissions.includes('Sales_view')"
                            :title="$t('product_sales_report')"
                            @click="productSalesReport"
                        >
                            <vue-good-table
                                mode="remote"
                                :columns="columns_selling"
                                :totalRows="totalRows_selling"
                                :rows="selling_rows"
                                @on-page-change="PageChangeSelling"
                                @on-per-page-change="onPerPageChangeSelling"
                                @on-search="onSearch_selling_sales"
                                :search-options="{
                                    placeholder: $t('Search_this_table'),
                                    enabled: true,
                                }"
                                :group-options="{
                                    enabled: true,
                                    headerPosition: 'bottom',
                                }"
                                :pagination-options="{
                                    enabled: true,
                                    mode: 'records',
                                    nextLabel: 'next',
                                    prevLabel: 'prev',
                                }"
                                styleClass="tableOne table-hover vgt-table"
                            >
                                <div slot="table-actions" class="mt-2 mb-3">
                                    <b-button
                                        @click="productSalePDF()"
                                        size="sm"
                                        variant="outline-success ripple m-1"
                                    >
                                        <i class="i-File-Copy"></i> PDF
                                    </b-button>
                                </div>
                                <template slot="table-row" slot-scope="props">
                                    <div v-if="props.column.field == 'Ref'">
                                        <router-link
                                            :to="
                                                '/app/sales/detail/' +
                                                props.row.id
                                            "
                                        >
                                            <span class="ul-btn__text ml-1">{{
                                                props.row.Ref
                                            }}</span>
                                        </router-link>
                                    </div>
                                </template>
                            </vue-good-table>
                        </b-tab>
                        <!-- Purchasing_Product -->
                        <b-tab
                            v-if="
                                currentUserPermissions.includes(
                                    'Purchases_view'
                                )
                            "
                            :title="$t('Product_purchases_report')"
                            @click="productPurchasesReport"
                        >
                            <vue-good-table
                                mode="remote"
                                :columns="columns_purchasing"
                                :totalRows="totalRows_purchasing"
                                :rows="purchasing_rows"
                                @on-page-change="PageChangePurchasing"
                                @on-per-page-change="onPerPageChangePurchasing"
                                @on-search="onSearch_purchasing_sales"
                                :search-options="{
                                    placeholder: $t('Search_this_table'),
                                    enabled: true,
                                }"
                                :group-options="{
                                    enabled: true,
                                    headerPosition: 'bottom',
                                }"
                                :pagination-options="{
                                    enabled: true,
                                    mode: 'records',
                                    nextLabel: 'next',
                                    prevLabel: 'prev',
                                }"
                                styleClass="tableOne table-hover vgt-table"
                            >
                                <div slot="table-actions" class="mt-2 mb-3">
                                    <b-button
                                        @click="Sale_Purchasing_PDF()"
                                        size="sm"
                                        variant="outline-success ripple m-1"
                                    >
                                        <i class="i-File-Copy"></i> PDF
                                    </b-button>
                                </div>
                                <template slot="table-row" slot-scope="props">
                                    <div v-if="props.column.field == 'Ref'">
                                        <router-link
                                            :to="
                                                '/app/purchases/detail/' +
                                                props.row.id
                                            "
                                        >
                                            <span class="ul-btn__text ml-1">{{
                                                props.row.Ref
                                            }}</span>
                                        </router-link>
                                    </div>
                                </template>
                            </vue-good-table>
                        </b-tab>
                        <!-- people exchange -->
                        <b-tab
                            v-if="
                                currentUserPermissions.includes(
                                    'create_account'
                                )
                            "
                            :title="$t('exchange_money')"
                            @click="exchangeReport"
                        >
                            <vue-good-table
                                mode="remote"
                                :columns="columns_exchanges"
                                :totalRows="totalRows_exchanges"
                                :rows="exchanges"
                                @on-page-change="PageChangeExchanges"
                                @on-per-page-change="onPerPageChangeExchanges"
                                @on-search="onSearch_exchanges"
                                :search-options="{
                                    placeholder: $t('Search_this_table'),
                                    enabled: true,
                                }"
                                :pagination-options="{
                                    enabled: true,
                                    mode: 'records',
                                    nextLabel: 'next',
                                    prevLabel: 'prev',
                                }"
                                styleClass="tableOne table-hover vgt-table"
                            >
                                <template slot="table-row" slot-scope="props">
                                    <span
                                        v-if="props.column.field == 'actions'"
                                    >
                                        <a
                                            v-if="
                                                currentUserPermissions.includes(
                                                    'edit_statement'
                                                )
                                            "
                                            @click="Edit_Exchange(props.row)"
                                            title="Edit"
                                            v-b-tooltip.hover
                                        >
                                            <i
                                                class="i-Edit text-25 text-success"
                                            ></i>
                                        </a>
                                        <a
                                            v-if="
                                                currentUserPermissions.includes(
                                                    'create_statement'
                                                )
                                            "
                                            title="Delete"
                                            v-b-tooltip.hover
                                            @click="
                                                Remove_Exchange(props.row.id)
                                            "
                                        >
                                            <i
                                                class="i-Close-Window text-25 text-danger"
                                            ></i>
                                        </a>
                                    </span>
                                </template>
                            </vue-good-table>
                        </b-tab>
                    </b-tabs>
                </b-card>
            </b-col>
        </b-row>

        <PaymentBill
            :statement="printStatement"
            @print-pos="print_pos"
        />

    </div>
</template>

<script>
import NProgress from "nprogress";
import { mapGetters } from "vuex";
import jsPDF from "jspdf";
import "jspdf-autotable";
import font from "./../BNAZANIN-normal.js";
import fontt from "./../Calibri Regular-normal.js";
import riyazFont from "../RIYAZ-normal.js"; 
import { localeConfigs, styles } from "../localeConfigs.js";
import PaymentBill from "./PaymentBill.vue";
import { generatePDF } from "../../../../utils/pdfGenerator.js";
import * as CONSTANTS from './../../../../store/constants.js';;
export default {

    components : {
        PaymentBill,
    },
   
    
    data() {
        return {
            localeConfigs: localeConfigs,
            styles: styles,
            printStatement : {
                people: {
                    name : "",
                    address : "",
                    phone : "",
                },
                description : "",
                date : "",
                amount : "",
       
            },
            
           
            serverParams: {
                columnFilters: {},
                sort: {
                    field: "id",
                    type: "desc",
                },
                page: 1,
                perPage: 10,
            },
            selling_rows: [
                {
                    statut: "Total",

                    children: [],
                },
            ],
            purchasing_rows: [
                {
                    statut: "Total",

                    children: [],
                },
            ],
            totalRows_quotations: "",
            totalRows_sales: "",
            totalRows_purchases: "",
            totalRows_returns: "",
            totalRows_returns_purchase: "",
            totalRows_selling: "",
            totalRows_purchasing: "",
            totalRows_exchanges: "",
            totalRows_payments: "",
            totalRows_payment: "",
            totalRows_account: "",
            limit_account: "10",
            limit_returns: "10",
            limit_returns_purchase: "10",
            limit_sellings: "10",
            limit_purchasings: "10",
            limit_exchanges: "10",
            limit_sales: "10",
            limit_purchases: "10",
            limit_statements: "10",
            limit_statement: "10",
            sales_page: 1,
            quotations_page: 1,
            Return_sale_page: 1,
            Return_purchase_page: 1,
            sale_page: 1,
            purchase_page: 1,
            Selling_page: 1,
            purchasing_page: 1,
            exchanges_page: 1,
            Payment_sale_page: 1,
            Payment_page: 1,
            isLoading: true,
            payments: [],
            sales: [],
            purchases: [],
            saleDetails: [],
            purchaseDetails: [],
            quotations: [],
            returns_customer: [],
            returns_supplier: [],
            customerAccounts: [],
            sellingProducts: [],
            purchasingProducts: [],
            exchanges: [],

            search_sales: "",
            search_purchases: "",
            search_payments: "",
            search_payment: "",
            search_quotations: "",
            search_return_sales: "",
            search_return_purchases: "",
            search_selling: "",
            search_purchasing: "",
            search_exchanges: "",
            onSearch_account: "",

            salesTab: true,
            saleReturnsTab: false,
            purchasesTab: false,
            purchaseReturnsTab: false,
            statementsTab: false,
            accountsTab: false,
            productSalesTab: false,
            productPurhasesTab: false,
            exchangeReportTab: false,
            paymentProcessing: false,
            SubmitProcessing: false,

            type: "",
            Filter_Account: "",
            // added
            company_info: {},
            statement: [],
            customerPayAllReturnDue: [],

            moneyAccounts: [],
            moneyAccount: {},
            stakeholderAccount: {},
            currency: "",
            PaymentSent: {
                amount: "",
                moneyAccount: "",
                stakeholderAccount: "",
                people_id: "",
                account_id: "",
                customer_account_id: "",
                type: "PaymentSent",
                currency_id: "",
                debit_or_credit: "PayMoney",
                description: "",
                currencyCode: "",
                invoice_number : "",
                image : "",
                date: new Date().toISOString().slice(0, 10),
            },
            PaymentReceived: {
                amount: "",
                moneyAccount: "",
                stakeholderAccount: "",
                people_id: "",
                account_id: "",
                customer_account_id: "",
                type: "PaymentReceived",
                invoice_number : "",
                image : "",

                currency_id: "",
                debit_or_credit: "ReceiveMoney",
                description: "",
                currencyCode: "",
                date: new Date().toISOString().slice(0, 10),
            },
            exchange_id: "",
            money_exchange: {
                from_account: "",
                to_account: "",
                from_amount: "",
                to_amount: "",
                date: new Date().toISOString().slice(0, 10),
                description: "",
                people_id: this.$route.params.id,
            },
            from_account: {},
            to_account: {},

            currentCurrencyIndex: 0,
            notes: "",
            date: new Date().toISOString().slice(0, 10),
            account: {
                id: "",
                name: "",
                debit_or_credit: "",
                amount: "",
                currency: 1,
                currency_id: "",
                code: "",
            },
            edit_statement: {
                id: "",
                date: "",
                moneyAccount: "",
                stakeholderAccount: "",
                type: "",
                debit_or_credit: "",
                amount: "",
                currency_id: "",
                people_account_id: "",
                account_id: "",
                description: "",
                invoice_number : "",
                image : "",
            },
            accounts: [],
            exchange_accounts: [],
            currencies: [],
            SupplierAccount: {},
            accountCode: "",
            accountAmount: "",
            accountId: "",
            client_id: "",
            accountAllAmount: "",
            due: 0,
            fromCurrencyAmmount: 0,
            toCurrencyAmmount: 0,
            totalCurrencyId: 0,
            generalCurrencyId: 1,
            generalCurrencyRate: 1,
            editmode: false,
            //-----------------
            client: {
                id: "",
                name: "",
                total_sales: 0,
                total_amount: 0,
                total_paid: 0,
                due: 0,
            },
            totalAmount: 0,
            totalAmount1: 0,
        };
    },

    computed: {
        ...mapGetters(["currentUserPermissions", "currentUser", "dateFormat"]),
        CONSTANTS() {
            return CONSTANTS;
        },
        processedData() {
            return this.statement.map((row) => ({
                ...row,
                amountWithCurrency: `${row.amount}  ${row.code}`,
            }));
        },



        processedDataPaymentReceived() {
            return this.customerPayAllReturnDue.map((row) => ({
                ...row,
                amountWithCurrency: `${row.amount}  ${row.code}`,
            }));
        },

       
        columns_sales() {
            return [
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },

                
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Total"),
                    field: "GrandTotal",
                    // type: "decimal",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Status"),
                    field: "statut",
                    html: true,
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Paid"),
                    field: "formattedAmount",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Shipping_status"),
                    field: "shipping_status",
                    html: true,
                    tdClass: "text-left",
                    thClass: "text-left",
                },
            ];
        },

        columns_Purchases() {
            return [
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },

                
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Total"),
                    field: "GrandTotal",
                    // type: "decimal",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Status"),
                    field: "statut",
                    html: true,
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("TotalShipment"),
                    field: "total_shipment",
                    html: true,
                    tdClass: "text-left",
                    thClass: "text-left",
                },
            ];
        },

        columns_account() {
            return [
                {
                    label: this.$t("Name"),
                    field: "name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },

                {
                    label: this.$t("Currency"),
                    field: "currency.code",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Amount"),
                    field: "amount",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Action"),
                    field: "actions",
                    html: true,
                    tdClass: "text-right",
                    thClass: "text-right",
                    sortable: false,
                },
            ];
        },
        columns_returns() {
            return [
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                
                {
                    label: this.$t("Sale_Ref"),
                    field: "sale_ref",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },

                {
                    label: this.$t("Total"),
                    field: "GrandTotal",
                    // type: "decimal",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Status"),
                    field: "statut",
                    html: true,
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
        },
        columns_purchase_returns() {
            return [
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                
                {
                    label: this.$t("Purchase_Ref"),
                    field: "purchase_ref",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },

                {
                    label: this.$t("Total"),
                    field: "GrandTotal",
                    // type: "decimal",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Status"),
                    field: "statut",
                    html: true,
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
        },
        columns_selling() {
            return [
                {
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "text-left",
                    thClass: "text-left",
                },

                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },

                {
                    label: this.$t("Name_product"),
                    field: "product_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Qty_sold"),
                    field: "quantity",
                    type: "decimal",
                    headerField: this.sumCount1,
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false
                },

                {
                    label: this.$t("Cost"),
                    field: "cost",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false
                },

                {
                    label: this.$t("Total_Cost"),
                    field: "total_cost",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false
                },
                {
                    label: this.$t("Price"),
                    field: "price",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false
                },
                {
                    label: this.$t("Discount"),
                    field: "discount",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false
                },
                {
                    label: this.$t("Total"),
                    field: "total",
                    headerField: this.sumCount2,
               
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false
                },
                {
                    label: this.$t("Profit"),
                    field: "profit",
                    headerField : this.saleProfit,
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false
                },
            ];
        },
        columns_purchasing() {
            return [
                {
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "text-left",
                    thClass: "text-left",
                },

                {
                    label: this.$t("warehouse"),
                    field: "warehouse_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },

                {
                    label: this.$t("Name_product"),
                    field: "product_name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Qty_purchased"),
                    field: "quantity",
                    type: "decimal",
                    headerField: this.sumCount3,
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Total"),
                    field: "total",
                    // type: "decimal",
                    headerField: this.sumCount4,
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
            ];
        },

        columns_exchanges() {
            return [
                {
                    label: this.$t("date"),
                    field: "date",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("From Account"),
                    field: "fromAccount.name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("To Account"),
                    field: "toAccount.name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("From Amount"),
                    field: "amountWithCurrency1",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("To Amount"),
                    field: "amountWithCurrency2",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Discritpion"),
                    field: "description",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Action"),
                    field: "actions",
                    html: true,
                    tdClass: "text-right",
                    thClass: "text-right",
                    sortable: false,
                },
            ];
        },
        columns_payments() {
            return [
                {
                    label: this.$t("date"),
                    field: "formatedDate",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Reference"),
                    field: "ref",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Invoice_number"),
                    field: "invoice_number",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Type"),
                    field: "type",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },

                {
                    label: this.$t("Amount"),
                    field: "amount",
                    tdClass: "text-left",
                    thClass: "text-left",
                    // type: "decimal",
                    sortable: false,
                },
                {
                    label: this.$t("Balance"),
                    field: "balance",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Description"),
                    field: "description",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Action"),
                    field: "actions",
                    html: true,
                    tdClass: "text-right",
                    thClass: "text-right",
                    sortable: false,
                },
            ];
        },

        headerTitles() {
            return [
                { [this.$t("Customer")]: this.client.client_name },
                { [this.$t("Sales")]: this.client.total_sales },
                { [this.$t("TotalSaleAmount")]: this.client.total_amount },
                { [this.$t("Purchase")]: this.client.total_purchases },
                { [this.$t("TotalPurchaseAmount")]: this.client.total_amount_purchase },
                { [this.$t("totalPaid")]: this.client.totalDeposits },
                { [this.$t("totalReceived")]: this.client.totalWithdraws },
                { [this.$t("Balance")]: this.client.balance }
            ];
        }
    },

    methods: {

        print_pos() {
            console.log('called print pos');
            const invoiceElement = document.getElementById("payment_bill_modal_content");

            if (!invoiceElement) {
                console.error("Element with ID 'payment_bill_modal_content' not found. Ensure the modal is open.");
                return;
            }

            const divContents = invoiceElement.innerHTML;
            const a = window.open("", "", "height=500, width=500");
            a.document.write('<link rel="stylesheet" href="/css/payment_invoice.css"><html>');
            a.document.write("<body>");
            a.document.write(divContents);
            a.document.write("</body></html>");
            a.document.close();

            setTimeout(() => {
                a.print();
            }, 1000);
        },

        Print_Statement(statement)
        {
            this.printStatement = statement;
            setTimeout(() => { this.$bvModal.show("payment_bill_modal");}, 500);
            setTimeout(() => this.print_pos(), 1000);
        },


        detectLanguage(text) {
            const persianRegex = /[\u0600-\u06FF]/; // Persian Unicode range
            const englishRegex = /^[A-Za-z0-9\s.,!?]*$/; // English characters and common symbols

            if (persianRegex.test(text)) {
                return "Persian";
            } else if (englishRegex.test(text)) {
                return "English";
            } else {
                return "Mixed or Unknown";
            };
        },

        sumCount1(rowObj) {
            let sum = 0;
            for (let i = 0; i < rowObj.children.length; i++) {
                sum += rowObj.children[i].quantity;
            }
            return sum;
        },

       

        sumCount2(rowObj) {
            return this.totalAmount;
        },
        sumCount3(rowObj) {
            let sum = 0;
            for (let i = 0; i < rowObj.children.length; i++) {
                sum += rowObj.children[i].quantity;
            }
            return sum;
        },

        sumCount4(rowObj) {
            
            return this.totalAmount1;
        },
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
                    this.editmode = false;
                    this.Create_Account();
                }
            });
        },
        Update_MoneyAccount() {
            this.$refs.update_account.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Update_MoneyAccount();
                }
            });
        },
        Submit_Statement() {
            this.$refs.edit_statement.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Update_Statement();
                }
            });
        },


     

        Edit_Statement(edit_statement) {
            this.edit_statement = edit_statement;
            this.edit_statement.moneyAccount = edit_statement.moneyAccount;
            this.edit_statement.type = edit_statement.type;
            this.account = edit_statement.moneyAccount;
            this.edit_statement.stakeholderAccount = edit_statement.stakeholderAccount;
            this.edit_statement.debit_or_credit = edit_statement.debit_or_credit;
            this.edit_statement.description = edit_statement.description;
            let index = 0;
            if (!edit_statement.type == "OpeningBalance") {
                index = this.currencies.findIndex(
                    (currency) =>
                        currency.id ===
                        this.edit_statement.moneyAccount.currency_id
                );
            }
            this.currentCurrencyIndex = index || 0;

            this.editmode = true;

            this.$bvModal.show("edit_statement");
        },
        Edit_Exchange(edit_exchange) {
            this.exchange_id = edit_exchange.id;
            this.money_exchange.from_account = edit_exchange.from_account;
            this.money_exchange.to_account = edit_exchange.to_account;
            this.money_exchange.date = edit_exchange.date;
            this.money_exchange.from_amount = edit_exchange.from_amount;
            this.money_exchange.to_amount = edit_exchange.to_amount;
            this.money_exchange.description = edit_exchange.description;
            this.editmode = true;
            this.$bvModal.show("create_money_exchange");
        },
        Update_Exchange() {
            this.paymentProcessing = true;
            axios
                .put("exchange/update/" + this.exchange_id, this.money_exchange)
                .then((response) => {
                    this.paymentProcessing = false;
                    this.makeToast(
                        "success",
                        this.$t("Update.TitleExchange"),
                        this.$t("Success")
                    );
                    this.$bvModal.hide("create_money_exchange");
                    this.FechExchanges();
                    this.CustomerProfile();
                    this.editmode = false;
                })
                .catch((error) => {
                    this.paymentProcessing = false;
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                });
        },

    
        Update_Statement() {

            this.SubmitProcessing = true; // keep naming consistent

            const formData = new FormData();

            // Append primitive fields except image
            Object.keys(this.edit_statement).forEach((key) => {
                if (key !== "image" && this.edit_statement[key] !== undefined) {
                  
                    if (typeof this.edit_statement[key] !== "object") {
                        formData.append(key, this.edit_statement[key]);
                    }
                }
            });

            // Handle stakeholderAccount separately
            if ( this.edit_statement.stakeholderAccount && typeof this.edit_statement.stakeholderAccount === "object" ) {
                Object.entries(this.edit_statement.stakeholderAccount).forEach( ([key, value]) => {
                    formData.append(`stakeholderAccount[${key}]`, value);
                });
            }

            // Debit or credit
            let debitOrCredit =
                this.edit_statement.type === "OpeningBalance"
                ? this.edit_statement.debit_or_credit?.value ??
                    this.edit_statement.debit_or_credit
                : this.edit_statement.debit_or_credit;

            if (debitOrCredit !== undefined && debitOrCredit !== null) {
                formData.append("debit_or_credit", debitOrCredit);
            }
            // Amount
            formData.append("amount",this.edit_statement.only_amount);

            // Handle image file
            if (this.edit_statement.image instanceof File) {
                formData.append("image", this.edit_statement.image);
            }

            // Some backends require _method override because PUT with multipart/form-data is problematic
            formData.append("_method", "PUT");

            axios
                .post(`/peopleStatements/${this.edit_statement.id}`, formData, {
                headers: {
                    "Content-Type": "multipart/form-data",
                },
                })
                .then((response) => {
                    this.SubmitProcessing = false;
                    Fire.$emit("Event_Statement");

                    this.CustomerProfile();
                    this.FechStatement();
                    this.makeToast(
                        "success",
                        this.$t("Update.TitleStatement"),
                        this.$t("Success")
                    );

                    this.editmode = false;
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

        Remove_Statement(id) {
            this.$swal({
                title: this.$t("Delete.Title"),
                text: this.$t("Delete.Text"),
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                cancelButtonText: this.$t("Delete.cancelButtonText"),
                confirmButtonText: this.$t("Delete.confirmButtonText"),
            }).then((result) => {
                if (result.value) {
                    axios
                        .delete("peopleStatements/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.TitleStatement"),
                                "success"
                            );
                            Fire.$emit("Delete_Statement");
                            this.CustomerProfile();
                        })
                        .catch(() => {
                            this.$swal(
                                this.$t("Delete.Failed"),
                                this.$t("Delete.Therewassomethingwronge"),
                                "warning"
                            );
                        });
                }
            });
        },
        Remove_Exchange(id) {
            this.$swal({
                title: this.$t("Delete.Title"),
                text: this.$t("Delete.Text"),
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                cancelButtonText: this.$t("Delete.cancelButtonText"),
                confirmButtonText: this.$t("Delete.confirmButtonText"),
            }).then((result) => {
                if (result.value) {
                    axios
                        .delete("exchange/delete/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.TitleStatement"),
                                "success"
                            );
                            this.CustomerProfile();
                            this.FechExchanges();
                        })
                        .catch(() => {
                            this.$swal(
                                this.$t("Delete.Failed"),
                                this.$t("Delete.Therewassomethingwronge"),
                                "warning"
                            );
                        });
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
                .post("peopleAccounts", {
                    name: this.account.name,
                    amount: this.account.amount,
                    debit_or_credit:
                        this.account.amount > 0 && !this.editmode
                            ? this.account.debit_or_credit.value
                            : "PayMoney",
                    currency_id: this.account.currency,
                    people_id: this.$route.params.id,
                })
                .then((response) => {
                    this.SubmitProcessing = false;
                    Fire.$emit("Event_Acount");

                    this.makeToast(
                        "success",
                        this.$t("Create.TitleAccount"),
                        this.$t("Success")
                    );
                    this.CustomerProfile();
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
        Update_MoneyAccount() {
            this.SubmitProcessing = true;
            // console.log();
            axios
                .put("peopleAccounts/" + this.account.id, {
                    name: this.account.name,
                })
                .then((response) => {
                    this.SubmitProcessing = false;
                    Fire.$emit("Event_Acount_Update");
                    this.makeToast(
                        "success",
                        this.$t("Update.TitleAccount"),
                        this.$t("Success")
                    );

                    this.editmode = false;
                    this.CustomerProfile();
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
        //--------------------------- reset Form ----------------\\

        reset_Account_Form() {
            this.account = {
                id: "",
                name: "",
                amount: "",
                currency_id: "",
            };
        },
        Reset_Filter() {
            this.type = "";
            this.Filter_Account = "";
            this.FechStatement(this.serverParams.page);
        },

        Edit_MoneyAccount(account) {
            console.log(account);
            // this.Get_MoneyAccount(this.serverParams.page);
            this.reset_Account_Form();
            this.account = account;
            const index = this.currencies.findIndex(
                (currency) => currency.id === this.account.currency_id
            );

            this.currentCurrencyIndex = index;

            this.editmode = true;

            this.$bvModal.show("Update_Account");
        },
        //------ Toast
        makeToast(variant, msg, title) {
            this.$root.$bvToast.toast(msg, {
                title: title,
                variant: variant,
                solid: true,
            });
        },
        //----------------------------------------------------- Add Payment to Purchase -------------------------------\\
        New_PaymentSent() {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);

            this.reset_PaymentSent_form();
            this.EditPaiementMode = false;
            // added
            setTimeout(() => {
                // Complete the animation of the  progress bar.
                NProgress.done();
                this.$bvModal.show("Add_PaymentSente");
            }, 500);
        },
        reset_PaymentSent_form() {
            this.PaymentSent = {
                amount: "",
                people_id: "",
                stakeholderAccount: {},
                moneyAccount: {},
                account_id: "",
                customer_account_id: "",
                type: "PaymentSent",
                invoice_number: "",
                image: "",
                currency_id: "",
                debit_or_credit: "PayMoney",
                description: "",
                currencyCode: "",
                date: new Date().toISOString().slice(0, 10),
            };
        },

        
        New_PaymentReceived() {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);

            this.reset_PaymentReceived_form();
            this.EditPaiementMode = false;
            // added
            setTimeout(() => {
                // Complete the animation of the  progress bar.
                NProgress.done();
                this.$bvModal.show("Add_PaymentReceived");
            }, 500);
        },
        reset_PaymentReceived_form() {
            this.PaymentReceived = {
                amount: "",
                people_id: "",
                account_id: "",
                customer_account_id: "",
                type: "withdraw",
                currency_id: "",
                invoice_number: "",
                image: "",
                debit_or_credit: "ReceiveMoney",
                description: "",
                currencyCode: "",
                date: new Date().toISOString().slice(0, 10),
            };

        },

        async onFileSelectedReceived(e) {
            const { valid } = await this.$refs.Avatar.validate(e);

            if (valid) {
              
                console.log("file", e.target.files[0]);
                this.PaymentReceived.image = e.target.files[0];
            } else {
                this.PaymentReceived.image = "";
            }
        },

        async onFileSelectedSend(e) {
            const { valid } = await this.$refs.Avatar.validate(e);

            if (valid) {
              
                console.log("file", e.target.files[0]);
                this.PaymentSent.image = e.target.files[0];
            } else {
                this.PaymentSent.image = "";
            }
        },

        async onFileSelectedEdit(e) {
            const { valid } = await this.$refs.Avatar.validate(e);

            if (valid) {
              
                console.log("file", e.target.files[0]);
                this.edit_statement.image = e.target.files[0];
            } else {
                this.edit_statement.image = "";
            }
        },
        
        reset_money_exchange_form() {
            this.money_exchange = {
                from_account: "",
                to_account: "",
                from_amount: "",
                to_amount: "",
                date: new Date().toISOString().slice(0, 10),
                description: "",
                people_id: this.$route.params.id,
            };
        },
        New_money_exchange() {
            console.log("new_exchnage called");
            NProgress.start();
            NProgress.set(0.1);
            this.reset_money_exchange_form();
            setTimeout(() => {
                NProgress.done();
                this.$bvModal.show("create_money_exchange");
            }, 500);
        },

        //---------------------------------------- Create Payment --------------------------------------\\
       

        //---------------------------------------- Create Payment --------------------------------------\\
        Creaet_PaymentSent() {
           this.paymentProcessing = true;

            let formData = new FormData();

            for (const key in this.PaymentSent) {
                if (
                    key !== "image" && // image is handled separately below
                    Object.prototype.hasOwnProperty.call(this.PaymentSent, key) &&
                    this.PaymentSent[key] !== undefined &&
                    this.PaymentSent[key] !== null
                ) {
                    formData.append(key, this.PaymentSent[key]);
                }
            }

            if (this.PaymentSent.stakeholderAccount && typeof this.PaymentSent.stakeholderAccount === 'object') {
                Object.entries(this.PaymentSent.stakeholderAccount).forEach(([key, value]) => {
                    formData.append(`stakeholderAccount[${key}]`, value);
                });
            }

            if (this.PaymentSent.moneyAccount && typeof this.PaymentSent.moneyAccount === 'object') {
                Object.entries(this.PaymentSent.moneyAccount).forEach(([key, value]) => {
                    formData.append(`moneyAccount[${key}]`, value);
                });
            }

            if (this.PaymentSent.image) {
                formData.append("image", this.PaymentSent.image);
            }
            axios
                .post("/peopleStatements", formData, {
                    headers: {
                        "Content-Type": "multipart/form-data",
                    },
                })
                .then((response) => {
                    this.paymentProcessing = false;
                    Fire.$emit("Creaet_PaymentSent");
                    this.makeToast( "success",  this.$t("Create.TitlePaymentSent"), this.$t("Success"));
                    this.CustomerProfile();
                    this.FechStatement();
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
        },

        //---------------------------------------- Create Payment --------------------------------------\\
        

        Creaet_PaymentReceived() {
            this.paymentProcessing = true;
  

            let formData = new FormData();

            
            for (const key in this.PaymentReceived) {
                if (
                    key !== "image" && // image is handled separately below
                    Object.prototype.hasOwnProperty.call(this.PaymentReceived, key) &&
                    this.PaymentReceived[key] !== undefined &&
                    this.PaymentReceived[key] !== null
                ) {
                    formData.append(key, this.PaymentReceived[key]);
                }
            }

            if (this.PaymentReceived.stakeholderAccount && typeof this.PaymentReceived.stakeholderAccount === 'object') {
                Object.entries(this.PaymentReceived.stakeholderAccount).forEach(([key, value]) => {
                    formData.append(`stakeholderAccount[${key}]`, value);
                });
            }

            if (this.PaymentSent.moneyAccount && typeof this.PaymentSent.moneyAccount === 'object') {
                Object.entries(this.PaymentSent.moneyAccount).forEach(([key, value]) => {
                    formData.append(`moneyAccount[${key}]`, value);
                });
            }
           
            if (this.PaymentReceived.image) {
                formData.append("image", this.PaymentReceived.image);
            }
            axios
                .post("/peopleStatements", formData, {
                    headers: {
                        "Content-Type": "multipart/form-data",
                    },
                })
                .then((response) => {
                    this.paymentProcessing = false;
                    Fire.$emit("Creaet_PaymentReceived");
                    this.makeToast( "success",  this.$t("Create.TitlePaymentReceived"), this.$t("Success"));
                    this.CustomerProfile();
                    this.FechStatement();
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
        },

        SelectPayment(index) {
            this.moneyAccount =
                this.moneyAccounts[
                    this.moneyAccounts.findIndex((i) => i.id === index)
                ];
            console.log("index", index);
            console.log("moneyaccount", this.moneyAccount);
            this.currency = this.moneyAccount.code;
            this.PaymentSent.moneyAccount = this.moneyAccount;
            this.PaymentSent.currency_id = this.moneyAccount.currency_id;
            this.PaymentSent.account_id = this.moneyAccount.id;
            this.PaymentSent.people_id = this.$route.params.id;

            this.PaymentReceived.moneyAccount = this.moneyAccount;
            this.PaymentReceived.currency_id = this.moneyAccount.currency_id;
            this.PaymentReceived.account_id = this.moneyAccount.id;
            this.PaymentReceived.people_id = this.$route.params.id;

            this.edit_statement.moneyAccount = this.moneyAccount;
            this.edit_statement.account_id = this.moneyAccount.id;

            console.log(this.moneyAccount);
        },
        SelectAccount(index) {
            this.account =
                this.accounts[this.accounts.findIndex((i) => i.id === index)];
            console.log("account", this.account);
            this.PaymentSent.stakeholderAccount = this.account;
            this.PaymentReceived.stakeholderAccount = this.account;
            this.edit_statement.stakeholderAccount = this.account;
            console.log(this.account);
        },

        //------ Validate Form Submit_Depsit
        Submit_Depsit() {
            this.$refs.Add_PaymentSente.validate().then((success) => {
                if (!success) {
                    return;
                } else {
                    this.Creaet_PaymentSent();
                }
            });
        },
        reset_Account_Form() {
            this.account = {
                id: "",
                name: "",
                amount: "",
            };
        },
        New_Account() {
            this.reset_Account_Form();
            this.$bvModal.show("New_Account");
        },
        Update_Account() {
            this.reset_Account_Form();
            this.$bvModal.show("Update_Account");
        },


        Submit_PaymentReceived() {
            this.$refs.Add_PaymentReceived.validate().then((success) => {
                if (!success) {
                    return;
                } else {
                    this.Creaet_PaymentReceived();
                }
            });
        },
        Submit_MoneyExchange() {
            this.$refs.create_money_exchange.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                }
                if (this.editmode) {
                    this.Update_Exchange();
                } else {
                    this.Create_MoneyExchange();
                }
            });
        },
        Create_MoneyExchange() {
            this.paymentProcessing = true;
            NProgress.start();
            NProgress.set(0.1);
            axios
                .post("exchange/peopleStatements", this.money_exchange)
                .then((response) => {
                    this.paymentProcessing = false;
                    setTimeout(() => {
                        NProgress.done();
                        this.$bvModal.hide("create_money_exchange");
                    }, 500);
                    this.makeToast(
                        "success",
                        this.$t("Create Money Transfer"),
                        this.$t("Success")
                    );
                    this.CustomerProfile();
                    this.Get_Account();
                })
                .catch((error) => {
                    this.paymentProcessing = false;
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                });
        },
        //---------- keyup paid Amount

        Verified_PaymentSentAmount() {
            if (isNaN(this.PaymentSent.amount)) {
                this.PaymentSent.amount = 0;
            }
        },

        Verified_PaymentReceivedAmount() {
            if (isNaN(this.PaymentReceived.amount)) {
                this.PaymentReceived.amount = 0;
            }
        },
        //---Validate State Fields
        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },
        //----------------------------------- Sales PDF ------------------------------\\
      
      
                
        salePDF(){
            generatePDF({
                columns: this.columns_sales,
                rows: this.sales,    
                vm : this,
                title : this.$t("ListSales"),
                headerTitles : this.headerTitles,

            });
        },

        
        purchasePDF(){
            generatePDF({
                columns: this.columns_Purchases,
                rows: this.purchases,    
                vm : this,
                title : this.$t("Purchase"),
                headerTitles : this.headerTitles,

            });
        },

        //----------------------------------------- Sales Return PDF -----------------------\\
        saleReturnPDF(){
            generatePDF({
                columns: this.columns_returns,
                rows: this.returns_customer,    
                vm : this,
                title : this.$t("SalesReturn"),
                headerTitles : this.headerTitles,

            });
        },

       

        purchaseReturnPDF(){
            generatePDF({
                columns: this.columns_purchase_returns,
                rows: this.returns_supplier,    
                vm : this,
                title : this.$t("Purchase_Returns"),
                headerTitles : this.headerTitles,

            });
        },
      
        productSalePDF(){
            generatePDF({
                columns: this.columns_selling,
                excludeColumns : ['cost','total_cost','profit','warehouse_name','discount'],
                rows: this.sellingProducts,    
                vm : this,
                title : this.$t("ListSales"),
                headerTitles : this.headerTitles,

            });
        },


        Sale_Purchasing_PDF(){
            generatePDF({
                columns: this.columns_purchasing,
                rows: this.purchasingProducts,    
                vm : this,
                title : this.$t("Product_purchases_report"),
                headerTitles : this.headerTitles,

            });
        },

        Statement_PDF(){
            generatePDF({
                columns: this.columns_payments,
                rows: this.statement,    
                vm : this,
                title : this.$t("ListStatements"),
                headerTitles : this.headerTitles,
            });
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

      
      

        //--------------------------- Event Page Change -------------\\
        PageChangeStatement({ currentPage }) {
            
            if (this.Payment_page !== currentPage) {
                this.Payment_page = currentPage;
                this.FechStatement(currentPage);
            }
        },

        //--------------------------- Limit Page Payments -------------\\
        onPerPageChangeStatement({ currentPerPage }) {
            if (this.limit_statement !== currentPerPage) {
                this.limit_statement = currentPerPage;
                this.FechStatement(1);
            }
        },

        onSearch_Statement(value) {
            this.search_payment = value.searchTerm;
            this.FechStatement(1);
        },
        FechStatement(page) {
            let id = this.$route.params.id;

            axios.get(
                    `report/generateStatementWithBalance/${id}?people_account_id=
                    ${this.Filter_Account}&type=${this.type}&search=${this.search_payment}
                    &limit=${this.limit_statement}&page=${this.Payment_page}&people_id=${id}`
                )
                .then((response) => {

                    console.log(response.data);

                    this.statement = response.data.data;
                    this.moneyAccounts = response.data.moneyAccounts;
                    this.totalRows_payments = response.data.meta.total;
                    this.isLoading = false;
                })
                .catch((response) => {
                    setTimeout(() => {
                        this.isLoading = false;
                    }, 500);
                });
        },
        handleChangetoAccount(account_id) {
            const account = this.exchange_accounts.find(
                (account) => account.id == account_id
            );
            this.to_account = account;
        },
        handleChangefromAccount(account_id) {
            const account = this.exchange_accounts.find(
                (account) => account.id == account_id
            );
            this.from_account = account;
        },
        handleFromAmountChange(from_amount)
        {
            if (this.from_account && this.to_account) {
                const rate = this.to_account.currency.rate / this.from_account.currency.rate;
                this.money_exchange.to_amount = this.formatNumber( from_amount * rate, 2 );
            }
        },
        //------------------------------ Show Reports -------------------------\\
        CustomerProfile() {
            let id = this.$route.params.id;
            axios
                .get(`report/client/${id}`)
                .then((response) => {
                    this.client = response.data.report;
                    this.currencies = response.data.report.currencies;
                })
                .catch((response) => {});
        },
        //--------------------------- Event Page Change -------------\\

        //--------------------------- Limit Page Sales -------------\\
        onPerPageChangeSales({ currentPerPage }) {
            if (this.limit_sales !== currentPerPage) {
                this.limit_sales = currentPerPage;
                this.FechSales(1);
            }
        },
        onPerPageChangePurchases({ currentPerPage }) {
            if (this.limit_purchases !== currentPerPage) {
                this.limit_purchases = currentPerPage;
                this.FechPurchases(1);
            }
        },

        onSearch_sales(value) {
            this.search_sales = value.searchTerm;
            this.FechSales(1);
        },
        onSearch_purchases(value) {
            this.search_purchases = value.searchTerm;
            this.FechPurchases(1);
        },

        //--------------------------- Get sales By Customer -------------\\
        FechSales(page) {
            axios
                .get(
                    "/report/client_sales?page=" +
                        page +
                        "&limit=" +
                        this.limit_sales +
                        "&search=" +
                        this.search_sales +
                        "&id=" +
                        this.$route.params.id
                )
                .then((response) => {
                    console.log("API response:", response.data);
                    this.sales = response.data.sales;
                    this.saleDetails = response.data.saleDetails;
                    this.totalRows_sales = response.data.totalRows;
                    this.isLoading = false;
                })
                .catch((error) => {
                    console.error("Error fetching sales:", error);
                });
        },

        FechPurchases(page) {
            axios
                .get(
                    "/report/provider_purchases?page=" +
                        page +
                        "&limit=" +
                        this.limit_purchases +
                        "&search=" +
                        this.search_purchases +
                        "&id=" +
                        this.$route.params.id
                )
                .then((response) => {
                    this.purchases = response.data.purchases;
                    this.purchaseDetails = response.data.purchaseDetails;
                    this.totalRows_purchases = response.data.totalRows;
                    this.isLoading = false;
                })
                .catch((response) => {});
        },

        //--------------------------- Event Page Change -------------\\
        PageChangeReturn({ currentPage }) {
            if (this.Return_sale_page !== currentPage) {
                this.FechSalesReturn(currentPage);
            }
        },
        PageChangeReturnPurchase({ currentPage }) {
            if (this.Return_purchase_page !== currentPage) {
                this.FechPurchaseReturn(currentPage);
            }
        },
        PageChangeSales({ currentPage }) {
            if (this.sale_page !== currentPage) {
                this.FechSales(currentPage);
            }
        },
        PageChangePurchases({ currentPage }) {
            if (this.purchase_page !== currentPage) {
                this.FechPurchases(currentPage);
            }
        },

        //--------------------------- Limit Page Returns -------------\\
        onPerPageChangeReturn({ currentPerPage }) {
            if (this.limit_returns_purchase !== currentPerPage) {
                this.limit_returns_purchase = currentPerPage;
                this.FechSalesReturn(1);
            }
        },
        onPerPageChangeReturnPurchase({ currentPerPage }) {
            if (this.limit_returns !== currentPerPage) {
                this.limit_returns = currentPerPage;
                this.FechPurchaseReturn(1);
            }
        },

        onSearch_return_sales(value) {
            this.search_return_sales = value.searchTerm;
            this.FechSalesReturn(1);
        },
        onSearch_return_purchases(value) {
            this.search_return_purchases = value.searchTerm;
            this.FechPurchaseReturn(1);
        },
        //--------------------------- Event Page Change -------------\\
        PageChangeSelling({ currentPage }) {
            if (this.Selling_page !== currentPage) {
                this.FechSelling(currentPage);
            }
        },

        //--------------------------- Limit Page Returns -------------\\
        onPerPageChangeSelling({ currentPerPage }) {
            if (this.limit_sellings !== currentPerPage) {
                this.limit_sellings = currentPerPage;
                this.FechSelling(1);
            }
        },

        onSearch_selling_sales(value) {
            this.search_selling = value.searchTerm;
            this.FechSelling(1);
        },
        //--------------------------- Event Page Change -------------\\
        PageChangePurchasing({ currentPage }) {
            if (this.purchasing_page !== currentPage) {
                this.FechPurchasing(currentPage);
            }
        },
        PageChangeExchanges({ currentPage }) {
            if (this.exchanges_page !== currentPage) {
                this.FechExchanges(currentPage);
            }
        },

        //--------------------------- Limit Page Returns -------------\\
        onPerPageChangePurchasing({ currentPerPage }) {
            if (this.limit_purchasings !== currentPerPage) {
                this.limit_purchasings = currentPerPage;
                this.FechPurchasing(1);
            }
        },
        onPerPageChangeExchanges({ currentPerPage }) {
            if (this.limit_exchanges !== currentPerPage) {
                this.limit_exchanges = currentPerPage;
                this.FechPurchasing(1);
            }
        },

        onSearch_purchasig_sales(value) {
            this.search_purchasing = value.searchTerm;
            this.FechPurchasing(1);
        },
        onSearch_exchanges(value) {
            this.search_exchanges = value.searchTerm;
            this.FechExchanges(1);
        },

        Get_Account() {
            let id = this.$route.params.id;
            axios
                .get("specificPeopleAccounts/" + id)
                .then((response) => {
                    this.accounts = response.data.data;
                    this.exchange_accounts = response.data.data;
                    this.customerAccounts = response.data.data;
                })
                .catch((response) => {});
            console.log(this.accounts);
        },

        //--------------------------- Get Returns By Customer -------------\\
        FechSalesReturn(page) {
            axios
                .get(
                    "/report/client_returns?page=" +
                        page +
                        "&limit=" +
                        this.limit_returns +
                        "&search=" +
                        this.search_return_sales +
                        "&id=" +
                        this.$route.params.id
                )
                .then((response) => {
                    this.returns_customer = response.data.returns_customer;
                    this.totalRows_returns = response.data.totalRows;
                    this.isLoading = false;
                })
                .catch((response) => {});
        },
        //--------------------------- Get Returns By Supplier -------------\\
        FechPurchaseReturn(page) {
            axios
                .get(
                    "/report/provider_returns?page=" +
                        page +
                        "&limit=" +
                        this.limit_returns_purchase +
                        "&search=" +
                        this.search_return_purchases +
                        "&id=" +
                        this.$route.params.id
                )
                .then((response) => {
                    this.returns_supplier = response.data.returns_supplier;
                    this.totalRows_returns_purchase = response.data.totalRows;
                    this.isLoading = false;
                })
                .catch((response) => {});
        },
        //--------------------------- Get Returns By Customer -------------\\
        FechSelling(page) {
            axios
                .get(
                    `/report/product_sales_report_customer/${this.$route.params.id}?page=${page}&limit=${this.limit_sellings}&search=${this.search_selling}`
                )
                .then((response) => {
                    this.sellingProducts = response.data.sales;
                    this.totalRows_selling = response.data.totalRows;
                    this.selling_rows[0].children = response.data.sales;
                    this.totalAmount = response.data.totalAmount;
                    this.isLoading = false;
                })
                .catch((error) => {
                    console.error("Error fetching selling products:", error);
                });
        },

        FechPurchasing(page) {
            axios
                .get(
                    `/report/product_purchase_report_supplier/${this.$route.params.id}?page=${page}&limit=${this.limit_purchasings}&search=${this.search_purchasing}
            `
                )
                .then((response) => {
                    this.purchasingProducts = response.data.purchases;
                    this.totalRows_purchasing = response.data.totalRows;
                    this.purchasing_rows[0].children = this.purchasingProducts;
                    this.totalAmount1 = response.data.totalAmount;
                    this.isLoading = false;
                })
                .catch((error) => {
                    console.error("Error fetching purchasing products:", error);
                });
        },
        FechExchanges(page) {
            axios
                .get(
                    `/exchanges/${this.$route.params.id}?page=${page}&limit=${this.limit_exchanges}&search=${this.search_exchanges}
            `
                )
                .then((response) => {
                    this.exchanges = response.data.data;
                    console.log("exchnages", response.data.data);
                    this.totalRows_exchanges = response.data.totalRows;
                    this.isLoading = false;
                })
                .catch((error) => {
                    console.error("Error fetching exchanges products:", error);
                });
        },
        resetTabs() {
            this.salesTab = false;
            this.saleReturnsTab = false;
            this.purchasesTab = false;
            this.purchaseReturnsTab = false;
            this.statementsTab = false;
            this.accountsTab = false;
            this.productSalesTab = false;
            this.productPurchaseTab = false;
            this.exchangeReportTab = false;
        },
        //tab function
        salesReport() {
            this.resetTabs();
            if (!this.salesTab) {
                this.FechSales(1);
            }
            this.salesTab = true;
        },
        saleReturnsReport() {
            this.resetTabs();
            if (!this.saleReturnsTab) {
                this.FechSalesReturn(1);
            }
            this.saleReturnsTab = true;
        },
        purchasesReport() {
            this.resetTabs();
            if (!this.purchasesTab) {
                this.FechPurchases(1);
            }

            this.purchasesTab = true;
        },
        purchaseReturnsReport() {
            this.resetTabs();
            if (!this.purchaseReturnsTab) {
                this.FechPurchaseReturn(1);
            }

            this.purchaseReturnsTab = true;
        },
        statementsReport() {
            this.resetTabs();
            if (!this.statementsTab) {
                this.FechStatement(1);
            }

            this.statementsTab = true;
        },
        accountsReport() {
            this.resetTabs();
            if (!this.accountsTab) {
                this.Get_Account(1);
            }
            this.accountsTab = true;
        },
        productSalesReport() {
            this.resetTabs();
            if (!this.productSalesTab) {
                this.FechSelling(1);
            }
            this.productSalesTab = true;
        },
        productPurchasesReport() {
            this.resetTabs();
            if (!this.productPurhasesTab) {
                this.FechPurchasing(1);
            }

            this.productPurhasesTab = true;
        },
        exchangeReport() {
            this.resetTabs();
            if (!this.exchangeReportTab) {
                this.FechExchanges(1);
            }
            this.exchangeReportTab = true;
        },
        activateFirstAvailableTab() {
            const permissions = this.currentUserPermissions;

            let permissionToActivate;
            if (permissions.includes("view_statement")) {
                permissionToActivate = "view_statement";
            }
            else if (permissions.includes("Sales_view")) {
                permissionToActivate = "Sales_view";
            } else if (permissions.includes("Sale_Returns_view")) {
                permissionToActivate = "Sale_Returns_view";
            } else if (permissions.includes("Purchases_view")) {
                permissionToActivate = "Purchases_view";
            } else if (permissions.includes("Purchase_Returns_view")) {
                permissionToActivate = "Purchase_Returns_view";
            }  else if (permissions.includes("create_account")) {
                permissionToActivate = "create_account";
            }

            switch (permissionToActivate) {
                case "view_statement":
                    this.statementsReport(1);
                    break;
                case "Sales_view":
                    this.salesReport(1);
                    break;
                case "Sale_Returns_view":
                    this.saleReturnsReport(1);
                    break;
                case "Purchases_view":
                    this.purchasesReport(1);
                    break;
                case "Purchase_Returns_view":
                    this.purchaseReturnsReport(1);
                    break;
                
                case "create_account":
                    this.Get_Account(1);
                    break;
                default:
                    console.log("No valid permission found to activate a tab.");
                    break;
            }
        },
    }, 
    created: function () {
        this.CustomerProfile();
        this.activateFirstAvailableTab();
        this.Get_Account(1);

        Fire.$on("Delete_Statement", () => {
            setTimeout(() => {
                this.FechStatement(this.serverParams.page);
            }, 500);
        });

        Fire.$on("Event_Statement", () => {
            setTimeout(() => {
                this.FechStatement(this.serverParams.page);
                this.$bvModal.hide("edit_statement");
            }, 500);
        });
        Fire.$on("Event_Acount", () => {
            setTimeout(() => {
                this.Get_Account(this.serverParams.page);
                NProgress.done();
                this.$bvModal.hide("New_Account");
            }, 500);
        });
        Fire.$on("Event_Acount_Update", () => {
            setTimeout(() => {
                this.Get_Account(this.serverParams.page);
                NProgress.done();
                this.$bvModal.hide("Update_Account");
            }, 500);
        });
        Fire.$on("Creaet_PaymentSent", () => {
            setTimeout(() => {
                this.FechStatement(this.serverParams.page);
                // Complete the animation of the  progress bar.
                NProgress.done();
                this.$bvModal.hide("Add_PaymentSente");
            }, 800);
        });
        Fire.$on("Creaet_PaymentReceived", () => {
            setTimeout(() => {
                this.FechStatement(this.serverParams.page);
                // Complete the animation of the  progress bar.
                NProgress.done();
                this.$bvModal.hide("Add_PaymentReceived");
            }, 800);
        });
    },
};
</script>
