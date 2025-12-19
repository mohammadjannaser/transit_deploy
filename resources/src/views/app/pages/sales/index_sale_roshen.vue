<template>
    <div class="main-content">
        <breadcumb :page="$t('ListSales')" :folder="$t('Sales')" />
        <div v-if="isLoading" class="loading_page spinner spinner-primary mr-3"></div>
        <div v-else>
            <vue-good-table mode="remote" :columns="columns" :totalRows="totalRows" :rows="sales"
                @on-page-change="onPageChange" @on-per-page-change="onPerPageChange" @on-sort-change="onSortChange"
                @on-search="onSearch" :search-options="{
            placeholder: $t('Search_this_table'),
            enabled: true,
        }" :select-options="{
            enabled: true,
            clearSelectionText: '',
        }" @on-selected-rows-change="selectionChanged" :pagination-options="{
            enabled: true,

            mode: 'records',

            nextLabel: 'next',

            prevLabel: 'prev',
        }" :styleClass="showDropdown
            ? 'tableOne table-hover vgt-table full-height'
            : 'tableOne table-hover vgt-table non-height'
            ">
                <div slot="selected-row-actions">
                    <button class="btn btn-danger btn-sm" @click="delete_by_selected()">
                        {{ $t("Del") }}
                    </button>
                </div>
                <div slot="table-actions" class="mt-2 mb-3">
                    <b-button variant="outline-info ripple m-1" size="sm" v-b-toggle.sidebar-right>
                        <i class="i-Filter-2"></i>
                        {{ $t("Filter") }}
                    </b-button>
                    <b-button @click="Sales_PDF()" size="sm" variant="outline-success ripple m-1">
                        <i class="i-File-Copy"></i> PDF
                    </b-button>
                    <vue-excel-xlsx class="btn btn-sm btn-outline-danger ripple m-1" :data="sales" :columns="columns"
                        :file-name="'sales'" :file-type="'xlsx'" :sheet-name="'sales'">
                        <i class="i-File-Excel"></i> EXCEL
                    </vue-excel-xlsx>
                    <router-link class="btn-sm btn btn-primary ripple btn-icon m-1" v-if="currentUserPermissions &&
            currentUserPermissions.includes('Sales_add')
            " to="/app/sales/store">
                        <span class="ul-btn__icon">
                            <i class="i-Add"></i>
                        </span>
                        <span class="ul-btn__text ml-1">{{ $t("Add") }}</span>
                    </router-link>
                </div>

                <template slot="table-row" slot-scope="props">
                    <span v-if="props.column.field == 'actions'">
                        <div>
                            <b-dropdown id="dropdown-right" variant="link" text="right align"
                                toggle-class="text-decoration-none" size="lg" right no-caret>
                                <template v-slot:button-content class="_r_btn border-0">
                                    <span class="_dot _r_block-dot bg-dark"></span>
                                    <span class="_dot _r_block-dot bg-dark"></span>
                                    <span class="_dot _r_block-dot bg-dark"></span>
                                </template>
                                <b-navbar-nav>
                                    <b-dropdown-item title="Show" :to="'/app/sales/detail/' + props.row.id
            ">
                                        <i class="nav-icon i-Eye font-weight-bold mr-2"></i>
                                        {{ $t("SaleDetail") }}
                                    </b-dropdown-item>
                                </b-navbar-nav>

                                <b-dropdown-item title="Edit" v-if="currentUserPermissions.includes(
            'Sales_edit'
        ) && props.row.sale_has_return == 'no'
            " :to="'/app/sales/edit/' + props.row.id">
                                    <i class="nav-icon i-Pen-2 font-weight-bold mr-2"></i>
                                    {{ $t("EditSale") }}
                                </b-dropdown-item>

                                <b-dropdown-item title="Sell Return" v-if="currentUserPermissions.includes(
            'Sale_Returns_add'
        ) && props.row.sale_has_return == 'no'
            " :to="'/app/sales/sale_return/' + props.row.id
            ">
                                    <i class="nav-icon i-Back font-weight-bold mr-2"></i>
                                    {{ $t("Sell_Return") }}
                                </b-dropdown-item>

                                <b-dropdown-item title="Sell Return" v-if="currentUserPermissions.includes(
            'Sale_Returns_add'
        ) && props.row.sale_has_return == 'yes'
            " :to="'/app/sale_return/edit/' +
            props.row.salereturn_id +
            '/' +
            props.row.id
            ">
                                    <i class="nav-icon i-Back font-weight-bold mr-2"></i>
                                    {{ $t("Sell_Return") }}
                                </b-dropdown-item>

                                <b-dropdown-item v-if="currentUserPermissions.includes(
            'payment_sales_view'
        ) && props.row.payment_status != 'unpaid'
            " @click="
            Show_Payments(props.row.id, props.row)
            ">
                                    <i class="nav-icon i-Money-Bag font-weight-bold mr-2"></i>
                                    {{ $t("ShowPayment") }}
                                </b-dropdown-item>

                                <b-dropdown-item v-if="currentUserPermissions.includes(
            'payment_sales_add'
        ) && props.row.payment_status != 'paid'
            " @click="New_Payment(props.row)">
                                    <i class="nav-icon i-Add font-weight-bold mr-2"></i>
                                    {{ $t("AddPayment") }}
                                </b-dropdown-item>

                                <b-dropdown-item v-if="currentUserPermissions.includes(
            'shipment'
        )
            " @click="Edit_Shipment(props.row.id)">
                                    <i class="nav-icon i-Pen-2 font-weight-bold mr-2"></i>
                                    {{ $t("Edit_Shipping") }}
                                </b-dropdown-item>

                                <b-dropdown-item title="Invoice" @click="Invoice_POS(props.row.id)">
                                    <i class="nav-icon i-File-TXT font-weight-bold mr-2"></i>
                                    {{ $t("Invoice_POS") }}
                                </b-dropdown-item>

                                <b-dropdown-item title="Invoice" @click="Invoice_WAREHOUSE(props.row.id)">
                                    <i class="nav-icon i-File-TXT font-weight-bold mr-2"></i>
                                    {{ $t("Invoice_Warehouse") }}
                                </b-dropdown-item>

                                <b-dropdown-item title="PDF" @click="
            Invoice_PDF(props.row, props.row.id)
            ">
                                    <i class="nav-icon i-File-TXT font-weight-bold mr-2"></i>
                                    {{ $t("DownloadPdf") }}
                                </b-dropdown-item>

                                <b-dropdown-item title="Email" @click="Sale_Email(props.row, props.row.id)">
                                    <i class="nav-icon i-Envelope-2 font-weight-bold mr-2"></i>
                                    {{ $t("EmailSale") }}
                                </b-dropdown-item>

                                <b-dropdown-item title="Delete" v-if="currentUserPermissions.includes(
            'Sales_delete'
        )
            " @click="
            Remove_Sale(
                props.row.id,
                props.row.sale_has_return
            )
            ">
                                    <i class="nav-icon i-Close-Window font-weight-bold mr-2"></i>
                                    {{ $t("DeleteSale") }}
                                </b-dropdown-item>
                            </b-dropdown>
                        </div>
                    </span>
                    <div v-else-if="props.column.field == 'statut'">
                        <span v-if="props.row.statut == 'completed'" class="badge badge-outline-success">{{
            $t("complete") }}</span>
                        <span v-else-if="props.row.statut == 'pending'" class="badge badge-outline-info">{{
            $t("Pending") }}</span>
                        <span v-else class="badge badge-outline-warning">{{
            $t("Ordered")
        }}</span>
                    </div>

                    <div v-else-if="props.column.field == 'payment_status'">
                        <span v-if="props.row.payment_status == 'paid'" class="badge badge-outline-success">{{
            $t("Paid") }}</span>
                        <span v-else-if="props.row.payment_status == 'partial'" class="badge badge-outline-primary">{{
            $t("partial")
        }}</span>
                        <span v-else class="badge badge-outline-warning">{{
                $t("Unpaid")
            }}</span>
                    </div>
                    <div v-else-if="props.column.field == 'shipping_status'">
                        <span v-if="props.row.shipping_status == 'ordered'" class="badge badge-outline-warning">{{
            $t("Ordered") }}</span>

                        <span v-else-if="props.row.shipping_status == 'packed'" class="badge badge-outline-info">{{
            $t("Packed") }}</span>

                        <span v-else-if="props.row.shipping_status == 'shipped'"
                            class="badge badge-outline-secondary">{{ $t("Shipped")
                            }}</span>

                        <span v-else-if="props.row.shipping_status == 'delivered'"
                            class="badge badge-outline-success">{{ $t("Delivered")
                            }}</span>

                        <span v-else-if="props.row.shipping_status == 'cancelled'" class="badge badge-outline-danger">{{
            $t("Cancelled")
        }}</span>
                    </div>
                    <div v-else-if="props.column.field == 'Ref'">
                        <router-link :to="'/app/sales/detail/' + props.row.id">
                            <span class="ul-btn__text ml-1">{{
            props.row.Ref
        }}</span>
                        </router-link>
                        <br />
                        <small v-if="props.row.sale_has_return == 'yes'"><i
                                class="text-15 text-danger i-Back"></i></small>
                    </div>
                </template>
            </vue-good-table>
        </div>

        <!-- Sidebar Filter -->
        <b-sidebar id="sidebar-right" :title="$t('Filter')" bg-variant="white" right shadow>
            <div class="px-3 py-2">
                <b-row>
                    <!-- date  -->
                    <b-col md="12">
                        <b-form-group :label="$t('date')">
                            <b-form-input type="date" v-model="Filter_date"></b-form-input>
                        </b-form-group>
                    </b-col>

                    <!-- Reference -->
                    <b-col md="12">
                        <b-form-group :label="$t('Reference')">
                            <b-form-input label="Reference" :placeholder="$t('Reference')"
                                v-model="Filter_Ref"></b-form-input>
                        </b-form-group>
                    </b-col>

                    <!-- Customer  -->
                    <b-col md="12">
                        <b-form-group :label="$t('Customer')">
                            <v-select :reduce="(label) => label.value" :placeholder="$t('Choose_Customer')"
                                v-model="Filter_Client" :options="customers.map((customers) => ({
            label: customers.name,
            value: customers.id,
        }))
            " />
                        </b-form-group>
                    </b-col>

                    <!-- warehouse -->
                    <b-col md="12">
                        <b-form-group :label="$t('warehouse')">
                            <v-select v-model="Filter_warehouse" :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Warehouse')" :options="warehouses.map((warehouses) => ({
            label: warehouses.name,
            value: warehouses.id,
        }))
            " />
                        </b-form-group>
                    </b-col>

                    <!-- Status  -->
                    <b-col md="12">
                        <b-form-group :label="$t('Status')">
                            <v-select v-model="Filter_status" :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Status')" :options="[
            { label: 'completed', value: 'completed' },
            { label: 'Pending', value: 'pending' },
            { label: 'Ordered', value: 'ordered' },
        ]"></v-select>
                        </b-form-group>
                    </b-col>

                    <!-- Payment Status  -->
                    <b-col md="12">
                        <b-form-group :label="$t('PaymentStatus')">
                            <v-select v-model="Filter_Payment" :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Status')" :options="[
            { label: 'Paid', value: 'paid' },
            { label: 'partial', value: 'partial' },
            { label: 'UnPaid', value: 'unpaid' },
        ]"></v-select>
                        </b-form-group>
                    </b-col>

                    <!-- Shipping Status  -->
                    <b-col md="12">
                        <b-form-group :label="$t('Shipping_status')">
                            <v-select v-model="Filter_shipping" :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Status')" :options="[
            { label: 'Ordered', value: 'ordered' },
            { label: 'Packed', value: 'packed' },
            { label: 'Shipped', value: 'shipped' },
            { label: 'Delivered', value: 'delivered' },
            { label: 'Cancelled', value: 'cancelled' },
        ]"></v-select>
                        </b-form-group>
                    </b-col>

                    <b-col md="6" sm="12">
                        <b-button @click="Get_Sales(serverParams.page)" variant="primary btn-block ripple m-1"
                            size="sm">
                            <i class="i-Filter-2"></i>
                            {{ $t("Filter") }}
                        </b-button>
                    </b-col>
                    <b-col md="6" sm="12">
                        <b-button @click="Reset_Filter()" variant="danger ripple btn-block m-1" size="sm">
                            <i class="i-Power-2"></i>
                            {{ $t("Reset") }}
                        </b-button>
                    </b-col>
                </b-row>
            </div>
        </b-sidebar>

        <!-- Modal Show Payments-->
        <b-modal hide-footer size="lg" id="Show_payment" :title="$t('ShowPayment')">
            <b-row>
                <b-col lg="12" md="12" sm="12" class="mt-3">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered table-md">
                            <thead>
                                <tr>
                                    <th scope="col">{{ $t("date") }}</th>
                                    <th scope="col">{{ $t("Reference") }}</th>
                                    <th scope="col">{{ $t("Amount") }}</th>
                                    <th scope="col">{{ $t("PayeBy") }}</th>
                                    <th scope="col">{{ $t("Action") }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="payments.length <= 0">
                                    <td colspan="5">
                                        {{ $t("NodataAvailable") }}
                                    </td>
                                </tr>
                                <tr v-for="payment in payments">
                                    <td>{{ payment.date }}</td>
                                    <td>{{ payment.Ref }}</td>
                                    <td>
                                        {{ payment.currency.code}}
                                        {{ formatNumber(payment.montant, 2) }}
                                    </td>
                                    <td>{{ payment.money_account.name }}</td>
                                    <td>
                                        <div role="group" aria-label="Basic example" class="btn-group">
                                            <span title="Print" class="btn btn-icon btn-info btn-sm" @click="
            Payment_Sale_PDF(
                payment,
                payment.id
            )
            ">
                                                <i class="i-Billing"></i>
                                            </span>
                                            <span v-if="currentUserPermissions.includes(
            'payment_sales_edit'
        )
            " title="Edit" class="btn btn-icon btn-success btn-sm" @click="Edit_Payment(payment)">
                                                <i class="i-Pen-2"></i>
                                            </span>
                                            <span title="Email" class="btn btn-icon btn-primary btn-sm" @click="
            EmailPayment(payment, sale)
            ">
                                                <i class="i-Envelope"></i>
                                            </span>
                                            <span title="SMS" class="btn btn-icon btn-secondary btn-sm" @click="
            Payment_Sale_SMS(payment)
            ">
                                                <i class="i-Speach-Bubble"></i>
                                            </span>
                                            <span v-if="currentUserPermissions.includes(
            'payment_sales_delete'
        )
            " title="Delete" class="btn btn-icon btn-danger btn-sm" @click="
            Remove_Payment(payment.id)
            ">
                                                <i class="i-Close"></i>
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </b-col>
            </b-row>
        </b-modal>


        <!-- Modal Add Payment-->
        <validation-observer ref="Add_payment">
            <b-modal hide-footer size="lg" id="Add_Payment"
                :title="EditPaiementMode ? $t('EditPayment') : $t('AddPayment')">
                <b-form @submit.prevent="Submit_Payment">
                    <b-row>
                        <!-- date -->
                        <b-col lg="6" md="6" sm="12">
                            <validation-provider name="date" :rules="{ required: true }" v-slot="validationContext">
                                <b-form-group :label="$t('date')">
                                    <b-form-input label="date" :state="getValidationState(
                                            validationContext
                                        )
                                            " aria-describedby="date-feedback" v-model="payment.date" type="date"></b-form-input>
                                    <b-form-invalid-feedback id="date-feedback">{{
                                        validationContext.errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <!-- Reference  -->
                        <!-- <b-col lg="4" md="12" sm="12">
                            <b-form-group :label="$t('Reference')">
                                <b-form-input disabled="disabled" label="Reference" :placeholder="$t('Reference')"
                                    v-model="payment.Ref"></b-form-input>
                            </b-form-group>
                        </b-col> -->


                        <!-- Payment choice -->
                        <b-col md="6">
                            <validation-provider name="Payment choice" :rules="{
                                        required: !EditPaiementMode ? true : false,
                                    }">
                                <b-form-group slot-scope="{ valid, errors }" :label="$t('moneyAccount') +
                                                ' ( ' +
                                                (moneyAccount?.amount ?? 0) +
                                                ' )'
                                                ">
                                                <v-select :class="{
                                                'is-invalid': !!errors.length,
                                            }" :disabled="EditPaiementMode ? true : false
                                                " :state="errors[0]
                                                ? false
                                                : valid
                                                    ? true
                                                    : null
                                                " @input="SelectPayment" v-model="payment.account_id" :options="moneyAccounts.map((account) => ({
                                                label: account.name,
                                                value: account.id,
                                            }))
                                                " :reduce="(label) => label.value" :placeholder="$t('PleaseSelect')"
                                                >

                                            </v-select>

                                    <b-form-invalid-feedback>{{
                                        errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>

                        </b-col>

                        <!-- Received  Amount  -->

                        <!--
                        <b-col lg="4" md="12" sm="12">
                            <validation-provider name="Received Amount" :rules="{
                                    required: true,
                                    regex: /^\d*\.?\d*$/,
                                }" v-slot="validationContext">
                                                    <b-form-group :label="$t('Received_Amount')">
                                                        <b-input-group :append="currency || payment.currencyCode">
                                                            <b-form-input @keyup="
                                                                    Verified_Received_Amount(
                                                                        payment.received_amount
                                                                    )
                                                                    " label="Received_Amount" :placeholder="$t('Received_Amount')" v-model.number="payment.received_amount
                                                                    " :state="getValidationState(
                                                                    validationContext
                                                                )
                                                                    " aria-describedby="Received_Amount-feedback">
                                                        </b-form-input>
                                                        </b-input-group>
                                                        <b-form-invalid-feedback id="Received_Amount-feedback">{{
                                validationContext.errors[0]
                            }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        -->


                        <!-- Paying Amount  -->
                        <b-col lg="6" md="6" sm="12">
                            <validation-provider name="Amount" :rules="{
                                            required: true,
                                            regex: /^\d*\.?\d*$/,
                                        }" v-slot="validationContext">
                                                            <b-form-group :label="$t('Amount')">
                                                                <b-input-group :append="currency || payment.currencyCode">
                                                                    <b-form-input @keyup="
                                        Verified_paidAmount(
                                            payment.montant
                                        )
                                        " label="Amount" :placeholder="$t('Amount')" v-model.number="payment.montant" :state="getValidationState(
                                        validationContext
                                    )
                                        " aria-describedby="Amount-feedback"></b-form-input>
                                    </b-input-group>

                                    <b-form-invalid-feedback id="Amount-feedback">{{
                                        validationContext.errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <!-- change Amount  -->
                        <b-col lg="3" md="3" sm="12"  v-if="due < payment.montant">
                            <label>{{ $t("Change") }} :</label>
                            <p class="change_amount">
                                {{
                                    parseFloat(
                                        due - payment.montant

                                    ).toFixed(2)
                                }}
                                {{currency || payment.currencyCode}}
                                                    </p>
                        </b-col>
                        <!-- Remaining Amount  -->
                        <b-col lg="3" md="3" sm="12"  v-if="due > payment.montant">
                            <label>{{ $t("Remaining_Due") }}</label>
                            <p class="change_amount">
                                {{
                                    parseFloat(
                                        due - payment.montant

                                    ).toFixed(2)
                                }}
                                {{currency || payment.currencyCode}}
                                                    </p>
                        </b-col>
                        <!-- Due  -->
                        <b-col lg="3" md="3" sm="12">
                            <label>{{ $t("Due") }} :</label>
                            <p class="change_amount">
                                {{
                                    parseFloat(
                                        due

                                    ).toFixed(2)
                                }}
                                {{currency || payment.currencyCode}}
                                                    </p>
                        </b-col>




                        <b-col md="12" v-if="payment.Reglement == 'credit card'">
                            <form id="payment-form">
                                <label for="card-element" class="leading-7 text-sm text-gray-600">{{
                                    $t("Credit_Card_Info")
                                }}</label>
                                <div id="card-element">
                                    <!-- Elements will create input elements here -->
                                </div>
                                <!-- We'll put the error messages in this element -->
                                <div id="card-errors" class="is-invalid" role="alert"></div>
                            </form>
                        </b-col>

                        <!-- Exchange  Amount  -->
                       <b-col
                            v-if="due < payment.montant"
                            lg="6"
                            md="6"
                            sm="12"
                            >
                                <b-form-group :label="$t('Exchange_amount')">
                                    <b-input-group :append="this.exchangeMoneyAccount.code">
                                        <b-form-input
                                        label="Exchange_amount"
                                        :placeholder="$t('Exchange_amount')"
                                        v-model.number="fromCurrencyAmmount"
                                        aria-describedby="Received_Amount-feedback">
                                        </b-form-input>
                                    </b-input-group>
                                </b-form-group>
                       </b-col>


                        <!--Exchanged amount  -->
                        <!-- <b-col lg="4" md="12" sm="12">
                            <label>{{ $t("Exchanged_Amount") }} :</label>
                            <p class="change_amount">
                                {{ parseFloat(toCurrencyAmmount).toFixed(2) }}

                                {{ payment.currencyCode }}
                            </p>
                        </b-col> -->
                        <!-- Payment choice -->
                        <b-col v-if="due < payment.montant " lg="6" md="6" sm="12">
                            <validation-provider name="Payment choice" :rules="{
                                            required: exchangeMoneyAccount?.amount > 0 ? true : false,
                                        }">
                                                                <b-form-group slot-scope="{ valid, errors }" :label="$t('moneyAccount') +
                                            ' ( ' +
                                            (exchangeMoneyAccount?.amount ?? 0) +
                                            ' )'
                                            ">
                                    <!-- :disabled= "payment.received_amount >
                                        payment.montant" -->
                                    <v-select :class="{
                                            'is-invalid': !!errors.length,

                                        }"
                                          :state="errors[0]
                                            ? false
                                            : valid
                                                ? true
                                                : null
                                            " @input="SelectPaymentExchange" v-model="payment.exchangeMoneyAccount_id" :options="exchangeMoneyAccounts.map((account) => ({
                                            label: account.name,
                                            value: account.id,
                                        }))
                                            " :reduce="(label) => label.value" :placeholder="$t('PleaseSelect')"></v-select>

                                    <b-form-invalid-feedback>{{
                                        errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>

                        </b-col>
                        <!-- Note -->
                        <b-col lg="12" md="12" sm="12" class="mt-3">
                            <b-form-group :label="$t('Note')">
                                <b-form-textarea id="textarea" v-model="payment.notes" rows="3"
                                    max-rows="6"></b-form-textarea>
                            </b-form-group>
                        </b-col>
                        <b-col md="12" class="mt-3">
                            <b-button variant="primary" type="submit" :disabled="paymentProcessing">{{ $t("submit")
                                }}</b-button>
                            <div v-once class="typo__p" v-if="paymentProcessing">
                                <div class="spinner sm spinner-primary mt-3"></div>
                            </div>
                        </b-col>
                    </b-row>
                </b-form>
            </b-modal>
        </validation-observer>

        <!-- Modal Edit Shipment -->
        <validation-observer ref="shipment_ref">
            <b-modal hide-footer size="md" id="modal_shipment" :title="$t('Edit')">
                <b-form @submit.prevent="Submit_Shipment">
                    <b-row>
                        <!-- Status  -->
                        <b-col md="12">
                            <validation-provider name="Status" :rules="{ required: true }">
                                <b-form-group slot-scope="{ valid, errors }" :label="$t('Status') + ' ' + '*'">
                                    <v-select :class="{
            'is-invalid': !!errors.length,
        }" :state="errors[0]
            ? false
            : valid
                ? true
                : null
            " v-model="shipment.status" :reduce="(label) => label.value" :placeholder="$t('Choose_Status')" :options="[
            {
                label: 'Ordered',
                value: 'ordered',
            },
            {
                label: 'Packed',
                value: 'packed',
            },
            {
                label: 'Shipped',
                value: 'shipped',
            },
            {
                label: 'Delivered',
                value: 'delivered',
            },
            {
                label: 'Cancelled',
                value: 'cancelled',
            },
        ]"></v-select>
                                    <b-form-invalid-feedback>{{
            errors[0]
        }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <b-col md="12">
                            <b-form-group :label="$t('delivered_to')">
                                <b-form-input label="delivered_to" v-model="shipment.delivered_to"
                                    :placeholder="$t('delivered_to')"></b-form-input>
                            </b-form-group>
                        </b-col>

                        <b-col md="12">
                            <b-form-group :label="$t('Adress')">
                                <textarea v-model="shipment.shipping_address" rows="4" class="form-control"
                                    :placeholder="$t('Enter_Address')"></textarea>
                            </b-form-group>
                        </b-col>

                        <b-col md="12">
                            <b-form-group :label="$t('Please_provide_any_details')">
                                <textarea v-model="shipment.shipping_details" rows="4" class="form-control"
                                    :placeholder="$t('Please_provide_any_details')
            "></textarea>
                            </b-form-group>
                        </b-col>

                        <b-col md="12" class="mt-3">
                            <b-button variant="primary" type="submit" :disabled="Submit_Processing_shipment">{{
            $t("submit")
        }}</b-button>
                            <div v-once class="typo__p" v-if="Submit_Processing_shipment">
                                <div class="spinner sm spinner-primary mt-3"></div>
                            </div>
                        </b-col>
                    </b-row>
                </b-form>
            </b-modal>
        </validation-observer>

        <!-- bill start here -->
        <!-- bill start here -->
        <b-modal v-if="bill_type == 2" hide-footer class="bill-modal" scrollable id="Show_invoice"
            :title="$t('Invoice_POS')">

            <div id="invoice-POS" style="font-family: Calibri">
                <div style="padding: 0 20px;">
                    <div style="
      display: flex;
      justify-content: space-between;
      align-items: center; gap:20px">
                        <div>
                            <h1 style="
         font-size: 35px;
                                            font-weight: 800;
                                            line-height: 40.19px;">
                                {{ invoice_pos.setting.CompanyName }}
                            </h1>
                            <p style="
      font-size: 18px;
                                            font-weight: 800;
                                            line-height: 20.06px;">
                                {{ invoice_pos.setting.footer }}</p>
                        </div>
                        <img class="logo" width="140px" :src="'/images/' + invoice_pos.setting.logo" alt="">
                    </div>
                    <hr style="
                                    height: 2px;
                                    background: #353535;
                                    margin-top: 0px;
                                " />
                    <div style="
      display: flex;
      justify-content: space-between;
      width: 100%;
      margin:0px; margin-top:0px">
                        <p v-show="custom_bill_settings.show_phone">Phone Number: <span style="
                                            font-size: 14px;
                                            font-weight: bold;
                                            line-height: 0px;
                                        ">{{ invoice_pos.setting.CompanyPhone }}</span></p>
                        <p v-show="custom_bill_settings.show_address">Address: <span style="
                                            font-size: 14px;
                                            font-weight: bold;
                                            line-height: 0px;
                                        ">
                                {{ invoice_pos.setting.CompanyAdress }}</span></p>
                    </div>

                    <div style="
                        display: flex;
                        justify-content: space-between;
                        margin-bottom: 0px;">
                        <p v-show="custom_bill_settings.show_customer" style="
                        font-size: 14px;
                        font-weight: 400;
                        line-height: 27.6px;"">Customer: <span style=" font-weight: 700;">{{
            invoice_pos.sale.client_name
        }}</span></p>
                        <p style=" font-size: 14px; font-weight: 400; line-height: 27.6px;"">Invoice No: <span style="
                            font-weight: 700;">
                            {{ invoice_pos.sale.Ref }}</span> </p>
                        <p style="
      font-size: 14px;
      font-weight: 400;
      line-height: 27.6px;"">Date: <span style=" font-weight: 700;">{{ invoice_pos.sale.date }}</span></p>
                        <p style="
      font-size: 14px;
      font-weight: 400;
      line-height: 27.6px;"">Date: <span style=" font-weight: 700;">{{ hijri_date }}</span></p>
                    </div>

                    <table style="
                                    width: 100%;
                                    text-align: center;
                                    margin-bottom: 12px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 6px;
                                ">
                        <tr>
                            <th style=" font-size: 14px; font-weight: 700; line-height: 27.6px; border: 1px solid black; border-collapse:
        collapse; border-radius: 10px; padding: 8px;">No.</th>
                            <th style="
      font-size: 14px;
      font-weight: 700;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">Product Description</th>
                            <th v-show="custom_bill_settings.show_expiry_date" style="
      font-size: 14px;
      font-weight: 700;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">Expiry Date</th>
                            <th v-show="custom_bill_settings.show_manufacture_date" style="
      font-size: 14px;
      font-weight: 700;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">Manufacture Date</th>



                            <th v-show="custom_bill_settings.show_generic_name" style="
      font-size: 14px;
      font-weight: 700;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">Generic  Name</th>
      <th v-show="custom_bill_settings.show_batch_no" style="
      font-size: 14px;
      font-weight: 700;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">Batch No</th>

                            <th v-show="custom_bill_settings.show_brand" style="
      font-size: 14px;
      font-weight: 700;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">Brand Name</th>

                            <th v-show="custom_bill_settings.show_category" style="
      font-size: 14px;
      font-weight: 700;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">Category Name</th>

                            <th v-show="custom_bill_settings.show_qty" style="
      font-size: 14px;
      font-weight: 700;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">QTY</th>
                            <th v-show="custom_bill_settings.show_unit" style="
      font-size: 14px;
      font-weight: 700;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">Unit</th>
                            <th v-show="custom_bill_settings.show_price" style="
      font-size: 14px;
      font-weight: 700;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">Price</th>
                            <th v-show="custom_bill_settings.show_sub_total" style="
      font-size: 14px;
      font-weight: 700;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">Sub Total</th>
                        </tr>

                        <tr v-for="(
                                    detail_invoice, index
                                ) in invoice_pos.details" :key="index">
                            <td style="
      font-size: 14px;
      font-weight: 400;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">{{ index + 1 }}</td>
                            <td style="
      font-size: 14px;
      font-weight: 400;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      /* $product->is_expire_date */
      padding: 8px;">{{ detail_invoice.name }}



                                <br v-show="detail_invoice.is_imei &&
            detail_invoice.imeis !==
            null
            " />

                                <span v-show="detail_invoice.is_imei &&
            detail_invoice.imeis !==
            null
            ">{{ $t("IMEI_SN") }} :

                                    <span v-for="imei in detail_invoice.imeis">
                                        [{{ imei.imei_number }}]
                                    </span>
                                </span>



                                <!-- <br
                                                v-show="
                                                    detail_invoice.is_expire_date &&
                                                    detail_invoice.expiry_date !==
                                                        null
                                                "
                                            />
                                            <span
                                            style="text-align: left"
                                                v-show="custom_bill_settings.show_expiry_date &&
                                                    detail_invoice.is_expire_date &&
                                                    detail_invoice.expiry_date !==
                                                        null
                                                "
                                                >{{ $t("ExpiryDate") }} :
                                                {{
                                                    detail_invoice.expiry_date
                                                }}</span
                                            > -->


                            </td>

                            <td v-show="custom_bill_settings.show_expiry_date" style="
      font-size: 14px;
      font-weight: 400;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">{{ detail_invoice.expiry_date }}</td>
                            <td v-show="custom_bill_settings.show_manufacture_date" style="
      font-size: 14px;
      font-weight: 400;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">{{ detail_invoice.manufacture_date }}</td>



                            <td v-show="custom_bill_settings.show_generic_name" style="
      font-size: 14px;
      font-weight: 400;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">{{ detail_invoice.generic_name }}</td>
                            <td v-show="custom_bill_settings.show_batch_no" style="
      font-size: 14px;
      font-weight: 400;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">{{ detail_invoice.batch_no }}</td>

                            <td v-show="custom_bill_settings.show_brand" style="
      font-size: 14px;
      font-weight: 400;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">{{ detail_invoice.brand_name }}</td>

                            <td v-show="custom_bill_settings.show_category" style="
      font-size: 14px;
      font-weight: 400;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">{{ detail_invoice.category_name }}</td>
                            <td v-show="custom_bill_settings.show_qty" style="
      font-size: 14px;
      font-weight: 400;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">{{ detail_invoice.quantity }}</td>
                            <td v-show="custom_bill_settings.show_unit" style="
      font-size: 14px;
      font-weight: 400;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">{{ detail_invoice.unit_sale }}</td>
                            <td v-show="custom_bill_settings.show_price" style="
      font-size: 14px;
      font-weight: 400;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;"> {{
            detail_invoice.total /
            detail_invoice.quantity,
                                }}
                                {{ detail_invoice.currency }}</td>
                            <td v-show="custom_bill_settings.show_sub_total" style="
      font-size: 14px;
      font-weight: 400;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">{{ detail_invoice.total }}
                                {{ detail_invoice.currency }}</td>
                        </tr>


                        <tr>
                            <td colspan="5">
                                <p>Grand Total : <span style="
      font-size: 16px;
      font-weight: 400;
      line-height: 18.4px;">{{ saleAmountsTotal }}</span> </p>
                            </td>
                            <!-- <td style="font-weight: 700; border:1px solid black">{{

invoice_pos.sale.GrandTotal

}}
                    {{ invoice_pos.sale.currency }}</td> -->
                        </tr>
                    </table>

                    <table style=" width:40.28%;
                                margin-top:20px;
                                border-collapse: collapse;
                                float: right;
                                ">
                        <!-- v-for="(detail_invoice, index) in invoice_pos.details"
                             :key="index" -->
                        <tr v-show="custom_bill_settings.show_net_total">
                            <td style="border:1px solid black;
                                font-weight: bold;
                                padding: 10px;">Net Total</td>
                            <td style="border:1px solid black;
                                width:60.5%;
                                padding: 10px;">
                                {{
            parseFloat(invoice_pos.sale.GrandTotal) - parseFloat(invoice_pos.sale.shipping) +
            parseFloat(invoice_pos.sale.discount),

                                }}
                                {{ invoice_pos.sale.currency }}
                                <!-- {
                                    { invoice_pos.sale.GrandTotal }} {{ invoice_pos.sale.currency }} -->
                            </td>
                        </tr>

                        <!-- v-show="en_bill_settings.show_shiping" -->
                        <tr v-show="custom_bill_settings.show_shiping">
                            <td style="border:1px solid black;
                                font-weight: bold;
                                padding: 10px;">Shipping</td>
                            <td style="border:1px solid black;
                                width:60.5%;
                                padding: 10px;"> {{

            invoice_pos.sale.shipping,

                                }}
                                {{ invoice_pos.sale.currency }}</td>
                        </tr>

                        <tr v-show="custom_bill_settings.show_discount">
                            <td style="border:1px solid black;
                                font-weight: bold;
                                padding: 10px;">Discount</td>
                            <td style="border:1px solid black;
                                width:60.5%;
                                padding: 10px;">

                                {{
            invoice_pos.sale.discount,

                                }}
                                {{ invoice_pos.sale.currency }}

                            </td>
                        </tr>
                        <!-- v-show="en_bill_settings.show_receipt"
                        v-for="(detail_invoice, index) in invoice_pos.details"
                           :key="index" -->
                        <tr v-show="custom_bill_settings.show_bill_total">
                            <td style="border:1px solid black;
                                font-weight: bold;
                                padding: 10px;">Grand Total</td>
                            <td style="border:1px solid black;
                                width:60.5%;
                                padding: 10px;"> {{

            invoice_pos.sale.GrandTotal

        }}
                                {{ invoice_pos.sale.currency }}</td>
                        </tr>
                        <tr v-show="custom_bill_settings.show_bill_paid">
                            <td style="border:1px solid black;
                                font-weight: bold;
                                padding: 10px;">Total Paid</td>
                            <td style="border:1px solid black;
                                width:60.5%;
                                padding: 10px;">
                                {{

            invoice_pos.sale.paid_amount,

                                }}
                                {{ invoice_pos.sale.currency }}</td>
                        </tr>
                        <!-- v-show="en_bill_settings.show_current_remains" -->
                        <tr v-show="custom_bill_settings.show_current_remains">
                            <td style="border:1px solid black;
                                font-weight: bold;
                                padding: 10px;">Current Due</td>
                            <td style="border:1px solid black;
                                width:60.5%;
                                padding: 10px;">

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
                            <td style="border:1px solid black;
                                font-weight: bold;
                                padding: 10px;">Previous Due</td>
                            <td style="border:1px solid black;
                                width:80.5%;
                                padding: 10px;"> {{ totalPreviousDue }}</td>
                        </tr>
                        <!-- v-show="en_bill_settings.show_total_remains" -->
                        <tr v-show="custom_bill_settings.show_total_remains">
                            <td style="border:1px solid black;
                                font-weight: bold; width:60%;
                                padding: 10px;">Total Due</td>
                            <td style="border:1px solid black;
                                width:60.5%;
                                padding: 10px;"> {{ totalClientDue }}</td>
                        </tr>
                    </table>
                    <p>Note: {{custom_bill_settings.note_customer}}</p>
                </div>
            </div>

            <button @click="print_pos()" class="btn btn-outline-primary">
                <i class="i-Billing"></i>
                {{ $t("print") }}
            </button>
        </b-modal>

        <!-- bill start here -->
       
 <b-modal v-if="bill_type == 3" hide-footer class="bill-modal" scrollable id="Show_invoice"
            :title="$t('Invoice_POS')">

            <div id="invoice-POS" style="font-family: Calibri">
                <div style="padding: 0 20px">
                    <div style="
                                    display: flex;
                                    justify-content: space-between;
                                    align-items: center;
                                ">
                        <img class="logo" width="140px" :src="'/images/' + invoice_pos.setting.logo" alt="" />
                        <div>
                            <h1 style="
                                            font-size: 50px;
                                            font-weight: 800;
                                            line-height: 40.19px;
                                            text-align: right;
                                        ">

                                {{ invoice_pos.setting.CompanyName }}
                            </h1>
                            <p style="
                                            font-size: 28px;
                                            font-weight: 800;
                                            line-height: 20.06px;
                                            text-align: left;
                                        ">

                                {{ invoice_pos.setting.footer }}
                            </p>
                        </div>
                    </div>
                    <hr style="
                                    height: 2px;
                                    background: #353535;
                                    margin-top: 0px;
                                " />
                    <div style="
                                    display: flex;
                                    justify-content: flex-end;
                                    gap: 100px;
                                    margin: 0px;
                                ">
                        <p v-show="custom_bill_settings.show_address" style="
                                        font-size: 14px;
                                        font-weight: 400;
                                        line-height: 0px;
                                        text-align: right;
                                    ">
                            ادرس:
                            <span style="
                                            font-size: 14px;
                                            font-weight: bold;
                                            line-height: 0px;
                                        ">
                                {{ invoice_pos.setting.CompanyAdress }}
                            </span>
                        </p>
                        <p v-show="custom_bill_settings.show_phone" style="
                                            font-size: 14px;
                                            font-weight: bold;
                                            line-height: 0px;
                                        ">
                            <span style="
                                            font-size: 14px;
                                            font-weight: bold;
                                            line-height: 0px;
                                        ">
                                {{ invoice_pos.setting.CompanyPhone }}
                            </span>
                            :شماره تماس
                        </p>
                    </div>

                    <div style="
                                margin-top:10px;
                                    display: flex;
                                    justify-content: space-between;
                                    flex-direction: row-reverse;
                                    margin-bottom: 0px;
                                ">
                        <p v-show="custom_bill_settings.show_customer" style="
                                        font-size: 14px;
                                        font-weight: 400;
                                        line-height: 29.3px;
                                        text-align: right;
                                    ">
                            اسم مشتری:
                            <span style="
                                            font-size: 14px;
                                            font-weight: bold;
                                            line-height: 29.3px;
                                        ">
                                {{
            invoice_pos.sale.client_name
        }}
                            </span>
                        </p>
                        <p style="
                                        font-size: 14px;
                                        font-weight: 400;
                                        line-height: 29.3px;
                                        text-align: right;
                                    ">
                            <span style="
                                            font-size: 14px;
                                            font-weight: bold;
                                            line-height: 29.3px;
                                        ">
                                {{ invoice_pos.sale.Ref }}
                            </span>
                            :نمبر بیل
                        </p>
                        <p style="
                                        font-size: 14px;
                                        font-weight: 400;
                                        line-height: 29.3px;
                                        text-align: right;
                                    ">
                            <span style="
                                            font-size: 14px;
                                            font-weight: bold;
                                            line-height: 29.3px;
                                        ">
                                {{ invoice_pos.sale.date }}
                            </span>
                            :تاریخ
                        </p>
                        <p style="
                                        font-size: 14px;
                                        font-weight: 400;
                                        line-height: 29.3px;
                                        text-align: right;
                                    ">
                            <span style="
                                            font-size: 14px;
                                            font-weight: bold;
                                            line-height: 29.3px;
                                        ">
                                {{ hijri_date }}
                            </span>
                            :تاریخ
                        </p>
                    </div>

                    <table dir="rtl" style="
                                    width: 100%;
                                    text-align: center;
                                    margin-bottom: 12px;
                                    border: 1px solid black;
                                    border-collapse: collapse;
                                    border-radius: 10px;
                                    padding: 6px;
                                ">
                        <tr>
                            <th style="
                                            border: 1px solid black;
                                            border-collapse: collapse;
                                            border-radius: 10px;
                                            padding: 6px;
                                            font-size: 14px;
                                            font-weight: 700;
                                            line-height: 29.3px;
                                        ">
                                شماره
                            </th>
                            <th style="
                                            border: 1px solid black;
                                            border-collapse: collapse;
                                            border-radius: 10px;
                                            padding: 6px;
                                            font-size: 14px;
                                            font-weight: 700;
                                            line-height: 29.3px;
                                        ">
                                نام محصول
                            </th>

                            <th v-show="custom_bill_settings.show_expiry_date" style="
      font-size: 14px;
      font-weight: 700;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">تاریخ انقضاء</th>
                            <th v-show="custom_bill_settings.show_manufacture_date" style="
      font-size: 14px;
      font-weight: 700;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">تاریخ تولید</th>
      <th v-show="custom_bill_settings.show_generic_name" style="
                                            border: 1px solid black;
                                            border-collapse: collapse;
                                            border-radius: 10px;
                                            padding: 6px;
                                            font-size: 14px;
                                            font-weight: 700;
                                            line-height: 29.3px;
                                        ">
                                 نام تجاری
                            </th>
                            <th v-show="custom_bill_settings.show_batch_no" style="
                                            border: 1px solid black;
                                            border-collapse: collapse;
                                            border-radius: 10px;
                                            padding: 6px;
                                            font-size: 14px;
                                            font-weight: 700;
                                            line-height: 29.3px;
                                        ">
                                نمبر بچ
                            </th>

                            <th v-show="custom_bill_settings.show_brand" style="
                                            border: 1px solid black;
                                            border-collapse: collapse;
                                            border-radius: 10px;
                                            padding: 6px;
                                            font-size: 14px;
                                            font-weight: 700;
                                            line-height: 29.3px;
                                        ">
                                برند
                            </th>
                            <th v-show="custom_bill_settings.show_category" style="
                                            border: 1px solid black;
                                            border-collapse: collapse;
                                            border-radius: 10px;
                                            padding: 6px;
                                            font-size: 14px;
                                            font-weight: 700;
                                            line-height: 29.3px;
                                        ">
                                کتگوری
                            </th>

                            <th v-show="custom_bill_settings.show_qty" style="
                                            border: 1px solid black;
                                            border-collapse: collapse;
                                            border-radius: 10px;
                                            padding: 6px;
                                            font-size: 14px;
                                            font-weight: 700;
                                            line-height: 29.3px;
                                        ">
                                تعداد
                            </th>
                            <th v-show="custom_bill_settings.show_unit" style="
                                            border: 1px solid black;
                                            border-collapse: collapse;
                                            border-radius: 10px;
                                            padding: 6px;
                                            font-size: 14px;
                                            font-weight: 700;
                                            line-height: 29.3px;
                                        ">
                                واحد
                            </th>
                            <th v-show="custom_bill_settings.show_price" style="
                                            border: 1px solid black;
                                            border-collapse: collapse;
                                            border-radius: 10px;
                                            padding: 6px;
                                            font-size: 14px;
                                            font-weight: 700;
                                            line-height: 29.3px;
                                        ">
                                قیمت
                            </th>
                            <th v-show="custom_bill_settings.show_sub_total" style="
                                            border: 1px solid black;
                                            border-collapse: collapse;
                                            border-radius: 10px;
                                            padding: 6px;
                                            font-size: 14px;
                                            font-weight: 700;
                                            line-height: 29.3px;
                                        ">
                                مجموعه
                            </th>
                        </tr>

                        <tr v-for="(
                                    detail_invoice, index
                                ) in invoice_pos.details" :key="index">
                            <td style="
                                            border: 1px solid black;
                                            border-collapse: collapse;
                                            border-radius: 10px;
                                            padding: 6px;
                                            font-family: Arial;
                                            font-size: 14px;
                                            font-weight: 400;
                                            line-height: 20px;
                                        ">
                                {{ index + 1 }}
                            </td>
                            <td style="
                                            border: 1px solid black;
                                            border-collapse: collapse;
                                            border-radius: 10px;
                                            padding: 6px;
                                            font-family: Arial;
                                            font-size: 14px;
                                            font-weight: 400;
                                            line-height: 20px;
                                        ">
                                {{ detail_invoice.name }}

                                <br v-show="detail_invoice.is_imei &&
            detail_invoice.imeis !==
            null
            " />

                                <span v-show="detail_invoice.is_imei &&
            detail_invoice.imeis !==
            null
            ">{{ $t("IMEI_SN") }} :

                                    <span v-for="imei in detail_invoice.imeis">
                                        [{{ imei.imei_number }}]
                                    </span>
                                </span>

                            </td>
                            <td v-show="custom_bill_settings.show_expiry_date" style="
      font-size: 14px;
      font-weight: 400;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">{{ detail_invoice.expiry_date }}</td>
                            <td v-show="custom_bill_settings.show_manufacture_date" style="
      font-size: 14px;
      font-weight: 400;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">{{ detail_invoice.manufacture_date }}</td>
                            <td v-show="custom_bill_settings.show_generic_name" style="
                                            border: 1px solid black;
                                            border-collapse: collapse;
                                            border-radius: 10px;
                                            padding: 6px;
                                            font-family: Arial;
                                            font-size: 14px;
                                            font-weight: 400;
                                            line-height: 20px;
                                        ">
                                {{ detail_invoice.generic_name }}
                            </td>
                            <td v-show="custom_bill_settings.show_batch_no" style="
                                            border: 1px solid black;
                                            border-collapse: collapse;
                                            border-radius: 10px;
                                            padding: 6px;
                                            font-family: Arial;
                                            font-size: 14px;
                                            font-weight: 400;
                                            line-height: 20px;
                                        ">
                                {{ detail_invoice.batch_no }}
                            </td>
                            <td v-show="custom_bill_settings.show_brand" style="
      font-size: 14px;
      font-weight: 400;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">{{ detail_invoice.brand_name }}</td>

                            <td v-show="custom_bill_settings.show_category" style="
      font-size: 14px;
      font-weight: 400;
      line-height: 27.6px;
      border: 1px solid black;
      border-collapse: collapse;
      border-radius: 10px;
      padding: 8px;">{{ detail_invoice.category_name }}</td>
                            <td v-show="custom_bill_settings.show_qty" style="
                                            border: 1px solid black;
                                            border-collapse: collapse;
                                            border-radius: 10px;
                                            padding: 6px;
                                            font-family: Arial;
                                            font-size: 14px;
                                            font-weight: 400;
                                            line-height: 20px;
                                        ">
                                {{ detail_invoice.quantity }}
                            </td>
                            <td v-show="custom_bill_settings.show_unit" style="
                                            border: 1px solid black;
                                            border-collapse: collapse;
                                            border-radius: 10px;
                                            padding: 6px;
                                            font-family: Arial;
                                            font-size: 14px;
                                            font-weight: 400;
                                            line-height: 20px;
                                        ">
                                {{ detail_invoice.unit_sale }}
                            </td>
                            <td v-show="custom_bill_settings.show_price" style="
                                            border: 1px solid black;
                                            border-collapse: collapse;
                                            border-radius: 10px;
                                            padding: 6px;
                                            font-family: Arial;
                                            font-size: 14px;
                                            font-weight: 400;
                                            line-height: 20px;
                                        ">
                                {{
            detail_invoice.total /
            detail_invoice.quantity,
                                }}
                                {{ detail_invoice.currency }}
                            </td>
                            <td v-show="custom_bill_settings.show_sub_total" style="
                                            border: 1px solid black;
                                            border-collapse: collapse;
                                            border-radius: 10px;
                                            padding: 6px;
                                            font-family: Arial;
                                            font-size: 14px;
                                            font-weight: 400;
                                            line-height: 20px;
                                        ">
                                {{ detail_invoice.total }}
                                {{ detail_invoice.currency }}
                            </td>
                        </tr>

                       
                        <tr>
                            <td colspan="5">
                                مجموعه:
                                <span style="
                                                /* font-size: 14px; */
                                                font-size: 14px;
                                                font-weight: 400;
                                                padding: 6px;
                                                line-height: 20px;
                                            ">
                                    {{ saleAmountsTotal }}
                                </span>
                            </td>
                          
                        </tr>
                    </table>
                    <table style=" width:40.28%;
                                margin-top:20px;
                                border-collapse: collapse;
                                float: right;
                                ">
                        <!-- v-for="(detail_invoice, index) in invoice_pos.details"
                             :key="index" -->
                        <tr v-show="custom_bill_settings.show_net_total">
                            <td style="border:1px solid black;
                                     /* width:300px !important; */
                                     text-align: center;
                                    padding: 10px;">
                                {{
            parseFloat(invoice_pos.sale.GrandTotal) - parseFloat(invoice_pos.sale.shipping) +
            parseFloat(invoice_pos.sale.discount),

                                }}
                                {{ invoice_pos.sale.currency }}
                              
                            </td>
                            <td style="border:1px solid black;
                                font-weight: bold;
                                width:500px !important;
                                text-align: right;
                                padding: 10px;">مجموع خالص اجناس</td>
                        </tr>

                        <!-- v-show="en_bill_settings.show_shiping" -->
                        <tr v-show="custom_bill_settings.show_shiping">
                            <td style="border:1px solid black;
                                    /* width:60.5%; */
                                    text-align: center;
                                    padding: 10px;"> {{

            invoice_pos.sale.shipping,

                                }}
                                {{ invoice_pos.sale.currency }}</td>
                            <td style="border:1px solid black;
                                font-weight: bold;
                                text-align: right;
                                padding: 10px;">کرایه راه</td>
                        </tr>

                        <tr v-show="custom_bill_settings.show_discount">
                            <td style="border:1px solid black;
                                    /* width:60.5%; */
                                    text-align: center;
                                    padding: 10px;">

                                {{
            invoice_pos.sale.discount,

                                }}
                                {{ invoice_pos.sale.currency }}

                            </td>
                            <td style="border:1px solid black;
                                font-weight: bold;
                                text-align: right;
                                padding: 10px;">تخفیف</td>
                        </tr>
                     
                        <tr v-show="custom_bill_settings.show_bill_total">
                            <td style="border:1px solid black;
                                    /* width:60.5%; */
                                    text-align: center;
                                    padding: 10px;"> {{

            invoice_pos.sale.GrandTotal

        }}
                                {{ invoice_pos.sale.currency }}</td>
                            <td style="border:1px solid black;
                                font-weight: bold;
                                text-align: right;
                                padding: 10px;">جمله</td>
                        </tr>
                        <tr v-show="custom_bill_settings.show_bill_paid">
                            <td style="border:1px solid black;
                                    text-align: center;
                                    padding: 10px;">
                                {{

            invoice_pos.sale.paid_amount,

                                }}
                                {{ invoice_pos.sale.currency }}</td>
                            <td style="border:1px solid black;
                                font-weight: bold;
                                text-align: right;
                                padding: 10px;">رسید</td>
                        </tr>
                        <tr v-show="custom_bill_settings.show_current_remains">
                            <td style="border:1px solid black;
                                    text-align: center;
                                    padding: 10px;">

                                {{
            parseFloat(
                invoice_pos.sale.GrandTotal -
                invoice_pos.sale.paid_amount
            )
        }}
                                {{ invoice_pos.sale.currency }}

                            </td>
                            <td style="border:1px solid black;
                                font-weight: bold;
                                text-align: right;
                                padding: 10px;">باقی فعلی</td>
                        </tr>
                        <tr v-show="custom_bill_settings.show_previous_remains">
                            <td style="border:1px solid black;
                                /* width:80.5%; */
                                text-align: center;
                                padding: 10px;"> {{ totalPreviousDue }}</td>
                            <td style="border:1px solid black;
                                font-weight: bold;
                                text-align: right;
                                padding: 10px;">باقی قبلی</td>
                        </tr>
                        <tr v-show="custom_bill_settings.show_total_remains">
                            <td style="border:1px solid black;
                                text-align: center;
                                padding: 10px;"> {{ totalClientDue }}</td>
                            <td style="border:1px solid black;
                                font-weight: bold; width:60%;
                                text-align: right;
                                padding: 10px;">جمله باقیات</td>
                        </tr>
                    </table>
                    <p style="
                    width:55%;
                                    font-size: 14px;
                                    font-weight: 400;
                                    line-height: 14px;
                                    margin-right:20px;
                                " dir="rtl">

                                نوت:{{custom_bill_settings.note_customer }}

                    </p>
                </div>
            </div>

            <button @click="print_pos()" class="btn btn-outline-primary">
                <i class="i-Billing"></i>
                {{ $t("print") }}
            </button>
        </b-modal>


<!-- roshen bill start here -->
<b-modal v-if="bill_type == 1" hide-footer class="bill-modal" scrollable id="Show_invoice"
          :title="$t('Invoice_POS')">
          <div id="invoice-POS" class="main-container">
            <main class="bill">
              <img :src="'/images/roshen-icons/after.svg'" class="after-image" alt="">
              <section class="logo-section">
                <div class="text">
                  <img :src="'/images/roshen-icons/facebook.png'" class="facebook-logo" alt="facebook-logo">
                  <img :src="'/images/roshen-icons/instegram.png'" class="instegram-logo" alt="instegram-logo">
                  <p class="title">ROSHAN Afghanistan</p>
                </div>
                <div class="main-logo-box">
                  <img :src="'/images/roshen-icons/roshen-logo-since.png'" class="main-logo" alt="roshan-logo">
                </div>
                <div class="website-link-box">
                  <img :src="'/images/roshen-icons/website.png'" class="website-logo" alt="website-logo">
                  <p class="title">WWW.ROSHAN.COM</p>
                </div>
              </section>
              <section class="bill-details-section">
                <p class="persion-text">نماینده گی انحصاری محصولات روشین درافغانستان</p>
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
                    <span>{{ invoice_pos.sale.client_address }}</span>
                  </div>
                  <div>
                    <span>کد مشتری</span>
                    <span> : {{ invoice_pos.sale.client_code }} </span>
                  </div>
                  <div>
                    <span>جلد</span>
                  </div>
                  <div class="date">
                  <p>{{ hejriShamsiDate  }}</p>  
                    <!-- <p>/&nbsp; &nbsp;&nbsp; &nbsp;/ 1402</p> -->
                    <!-- <p>2023 /&nbsp; &nbsp; &nbsp;/</p> -->
                  <p>{{ invoice_pos.sale.date }}</p>   
                  </div>
                </div>
              </section>
              <section class="table-section">
                <img :src="'/images/roshen-icons/back-logo-removebg-preview.png '" class="background-logo" alt="">
                <table class="bill-table">
                  <tr>
                    <th class="number-col">شماره</th>
                    <th class="details-col">تفصلات</th>
                    <th class="code-col">کود</th>
                    <th class="amount-col">تعداد</th>
                    <th class="price-col">قیمت
                      <!-- <table class="amount-table" style="border:none">
                    <tr class="amount-row"><td colspan="2" class="amount-cols">قیمت</td></tr>
                    <tr class="amount-row"><td class="amount-cols">USD</td><td>AGH</td></tr>
                </table> -->
                    </th>
                    <th class="total-col">مجموعه</th>
                  </tr>
                  <tr v-for="(detail_invoice, index) in invoice_pos.details" :key="index">
                    <td style="text-align: center;">{{ index + 1 }}</td>
                    <td style="text-align: right;"> {{ detail_invoice.name }}
                      <br v-show="detail_invoice.is_imei && detail_invoice.imei_number !== null">
                      <span v-show="detail_invoice.is_imei && detail_invoice.imei_number !== null">{{ $t('IMEI_SN') }} :
                        {{ detail_invoice.imei_number }}</span>
                    </td>
                    <!-- {{ detail_invoice.unit_sale }} -->
                    <td>{{ detail_invoice.code }}</td>
                    <td style="text-align: right;">{{ detail_invoice.quantity }} </td>
                    <td style="text-align: right;">{{ formatNumber(detail_invoice.total / detail_invoice.quantity, 2) }}

                    <td style="text-align: right;">{{ detail_invoice.total }}</td>
                    </td>
                  </tr>


                  <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>پیش پرداخت</td>
                    <td>{{ formatNumber(invoice_pos.sale.paid_amount, 2) }}</td>
                  </tr>
                  <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>باقی مانده</td>
                    <td>{{ parseFloat(invoice_pos.sale.GrandTotal - invoice_pos.sale.paid_amount).toFixed(2) }}</td>
                  </tr>

                </table>
                <section class="bill-footer">
                  <div class="footer-des">
                    <img :src="'/images/roshen-icons/whatsapp-code.png'" class="whatsapp-code" alt="">
                    <div class="details">
                      <p class="addres">ادرس: سرای نواب منزل اول کابل,افغانستان</p>
                      <div class="call-number">
                        <span>+93(0)202108736</span>
                        <span>- +93(0)202101977</span>
                        <span>:شماره تماس</span>
                      </div>
                      <div class="call-number">
                        <img :src="'/images/roshen-icons/whatsapp.png'" class="whatsapp" alt="">
                        <span>+93(0)202108736 -</span>
                        <img :src="'/images/roshen-icons/whatsapp.png'" class="whatsapp" alt="">
                        <span>+93(0)202101977</span>
                        <span>:شماره واتساپ</span>
                      </div>
                    </div>
                    <div class="note-details">
                      <p class="note-text">نوت: جنس فروخته شده واپس گرفته نمیشود</p>
                      <p class="note-text">بل هذا بدون مهروامضاء مدار اعتبار نیست.</p>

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

        <!-- roshen bill end here -->
        <!-- bill end here -->

        <!-- bill warehouse start here -->

        <b-modal v-if="bill_warehouse_type == 1" hide-footer class="bill-modal" scrollable id="Show_invoice_warehouse"
            :title="$t('Invoice_POS')">
            <div id="invoice-Warehouse" class="main-container">
                <template v-if="headerImageURL">
                    <div class="custom-header" v-if="headerImageURL">
                        <img :src="headerImageURL" class="header-image" />
                    </div>
                    <br />
                </template>
                <template v-else>
                    <div class="header">
                        <img :src="'/images/' + invoice_pos.setting.logo" width="60" id="logo" />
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
                                <P>{{ invoice_pos.sale.date }}</P>
                                <div id="bar" v-show="pos_settings.show_barcode">
                                    <barcode class="barcode" :format="barcodeFormat" :value="invoice_pos.sale.Ref"
                                        textmargin="0" fontoptions="bold" fontSize="15" height="25" width="1">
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
        }}</span><img :src="'/icons/location.png'" alt="" />
                                </p>
                            </div>
                        </div>
                        <table class="genral-bill-table">
                            <tr>
                                <!-- <th>قیمت مجموع</th>
                                <th>قیمت</th> -->
                                <th>تعداد</th>
                                <!-- <th>کود</th> -->
                                <th>نام محصول</th>
                                <th>شماره</th>
                            </tr>

                            <tr></tr>
                            <tr></tr>
                            <tr></tr>
                            <tr v-for="(
                                    detail_invoice, index
                                ) in invoice_pos.details" :key="index">
                                <!-- <td style="text-align: right">
                                    {{ detail_invoice.total }}
                                    {{ detail_invoice.currency }}
                                </td>
                                <td style="text-align: right">
                                    {{
                                                    detail_invoice.total /
                                                        detail_invoice.quantity,
                                    }}
                                    {{ detail_invoice.currency }}
                                </td> -->
                                <td style="text-align: right">
                                    {{ detail_invoice.quantity }} {{ detail_invoice.unit_sale }}
                                </td>
                                <!-- {{detail_invoice.unit_sale }} -->
                                <!-- <td>{{ detail_invoice.code }}</td> -->
                                <td style="text-align: right">
                                    {{ detail_invoice.name }}
                                    <br v-show="detail_invoice.is_imei &&
            detail_invoice.imeis !== null
            " />
                                    <span v-show="detail_invoice.is_imei &&
            detail_invoice.imeis !== null
            ">{{ $t("IMEI_SN") }} :
                                        {{ detail_invoice.imei_number }}</span>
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
                                                    totalPreviousDue,

                                    }}
                                </p>
                            </div>
                            <div class="total-calculted-content">
                                <p>باقی فعلی</p>

                                <p>
                                    {{
                                        parseFloat(
                                            invoice_pos.sale.GrandTotal -
                                                invoice_pos.sale.paid_amount
                                        ).toFixed(2)
                                    }}
                                    {{ invoice_pos.sale.currency }}
                                </p>
                            </div>
                            <div class="total-calculted-content">
                                <p>رسید</p>
                                <p>
                                    {{
                                                    invoice_pos.sale
                                                        .paid_amount,

                                    }}

                                    {{ invoice_pos.sale.currency }}
                                </p>
                            </div>
                            <div class="total-calculted-content">
                                <p>جمله</p>
                                <p>
                                    {{

                                                    invoice_pos.sale.GrandTotal,

                                    }}

                                    {{ invoice_pos.sale.currency }}
                                </p>
                            </div>
                        </div>
                    </tr> -->
                </div>
                <span class="clear_fixed" id="bottom-item"></span>

                <footer class="footer footer-container">
                    <template v-if="footerImageURL">
                        <div class="custom-header">
                            <img :src="footerImageURL" class="header-image" />
                        </div>
                    </template>
                    <template v-else>
                        <div class="footer-content">
                            <div class="notice">

                                نوت:{{custom_bill_settings.note_customer }}

                            </div>
                            <div class="contact">
                                <p>
                                    <span v-show="pos_settings.show_address">{{
            invoice_pos.setting.CompanyAdress
        }}</span>
                                    <img :src="'/icons/location.png'" alt="this picture may be contact image" />
                                </p>
                                <p>
                                    <span v-show="pos_settings.show_phone">{{
            invoice_pos.setting.CompanyPhone
        }}</span>
                                    <img :src="'/icons/phone.png'" alt="this picture may be phone image" />
                                </p>
                                <p>
                                    <span v-show="pos_settings.show_email">{{
            invoice_pos.setting.email
        }}</span><img :src="'/icons/whatsapp.png'"
                                        alt="this picture may be location image" />
                                </p>
                            </div>
                        </div>
                    </template>
                </footer>
            </div>
            <button @click="print_warehouse()" class="btn btn-outline-primary">
                <i class="i-Billing"></i>
                {{ $t("print") }}
            </button>
        </b-modal>

        <!-- bill warehouse end here -->

        <!-- Modal Show Invoice POS-->
        <b-modal v-if="bill_type == 0" hide-footer size="sm" scrollable id="Show_invoice" :title="$t('Invoice_POS')">
            <div id="invoice-POS">
                <div style="max-width: 400px; margin: 0px auto">
                    <div class="info">
                        <h2 class="text-center">
                            {{ invoice_pos.setting.CompanyName }}
                        </h2>

                        <p>
                            <span>{{ $t("date") }} : {{ invoice_pos.sale.date }}
                                <br /></span>
                                <span>{{ $t("date") }} : {{ hijri_date}}
                                    <br /></span>
                            <span v-show="pos_settings.show_address">{{ $t("Adress") }} :
                                {{ invoice_pos.setting.CompanyAdress }} <br /></span>
                            <span v-show="pos_settings.show_email">{{ $t("Email") }} :
                                {{ invoice_pos.setting.email }} <br /></span>
                            <span v-show="pos_settings.show_phone">{{ $t("Phone") }} :
                                {{ invoice_pos.setting.CompanyPhone }} <br /></span>
                            <span v-show="pos_settings.show_customer">{{ $t("Customer") }} :
                                {{ invoice_pos.sale.client_name }} <br /></span>
                        </p>
                    </div>

                    <table>
                        <tbody>
                            <tr v-for="detail_invoice in invoice_pos.details">
                                <td colspan="3">
                                    {{ detail_invoice.name }}
                                    <br v-show="detail_invoice.is_imei &&
            detail_invoice.imeis !== null
            " />
                                    <span v-show="detail_invoice.is_imei &&
            detail_invoice.imeis !== null
            ">{{ $t("IMEI_SN") }} :
                                        <span v-for="imei in detail_invoice.imeis">
                                            [{{ imei.imei_number }}]
                                        </span></span>
                                    <br />

                                    <br v-show="detail_invoice.is_expire_date &&
            detail_invoice.expiry_date !==
            null
            " />
                                    <span style="text-align:left" v-show="detail_invoice.is_expire_date &&
            detail_invoice.expiry_date !==
            null
            ">{{ $t("ExpiryDate") }} :
                                        {{
            detail_invoice.expiry_date
        }}</span>
                                    <br v-show="detail_invoice.is_manufacture_date &&
            detail_invoice.manufacture_date !==
            null
            " />
                                    <span style="text-align:left" v-show="detail_invoice.is_manufacture_date &&
            detail_invoice.manufacture_date !==
            null
            ">{{ $t("Manufacture Date") }} :
                                        {{
            detail_invoice.manufacture_date
        }}</span>

                                    <br v-show="detail_invoice.is_generic_name &&
            detail_invoice.generic_name !==
            null
            " />
                                    <span style="text-align:left" v-show="detail_invoice.is_generic_name &&
            detail_invoice.generic_name !==
            null
            ">{{ $t("Generic Name") }} :
                                        {{
            detail_invoice.generic_name
        }}</span>
                                    <br v-show="detail_invoice.is_batch_no_set &&
            detail_invoice.batch_no !==
            null
            " />
                                    <span style="text-align:left" v-show="detail_invoice.is_batch_no_set &&
            detail_invoice.batch_no !==
            null
            ">{{ $t("BatchNo") }} :
                                        {{
            detail_invoice.batch_no
        }}</span>
                                    <span>{{
                formatNumber(
                                        detail_invoice.quantity,
                                        2
                                        )
                                        }}
                                        {{ detail_invoice.unit_sale }} x
                                        {{
                                        formatNumber(
                                        detail_invoice.total /
                                        detail_invoice.quantity,
                                        2
                                        )
                                        }}

                                        {{ detail_invoice.currency }}
                                    </span>
                                </td>
                                <td style="
                                        text-align: right;
                                        vertical-align: bottom;
                                    ">
                                    {{ formatNumber(detail_invoice.total, 2) }}
                                </td>
                            </tr>

                            <tr style="margin-top: 10px" v-show="pos_settings.show_discount">
                                <td colspan="3" class="total">
                                    {{ $t("OrderTax") }}
                                </td>
                                <td style="text-align: right" class="total">
                                    {{ invoice_pos.sale.currency }}
                                    {{ formatNumber(invoice_pos.sale.taxe, 2) }}
                                    ({{
                                    formatNumber(
                                    invoice_pos.sale.tax_rate,
                                    2
                                    )
                                    }}
                                    %)
                                </td>
                            </tr>

                            <tr style="margin-top: 10px" v-show="pos_settings.show_discount">
                                <td colspan="3" class="total">
                                    {{ $t("Discount") }}
                                </td>
                                <td style="text-align: right" class="total">
                                    {{ invoice_pos.sale.currency }}
                                    {{
                                    formatNumber(
                                    invoice_pos.sale.discount,
                                    2
                                    )
                                    }}
                                </td>
                            </tr>

                            <tr style="margin-top: 10px" v-show="pos_settings.show_discount">
                                <td colspan="3" class="total">
                                    {{ $t("Shipping") }}
                                </td>
                                <td style="text-align: right" class="total">
                                    {{ invoice_pos.sale.currency }}
                                    {{
                                    formatNumber(
                                    invoice_pos.sale.shipping,
                                    2
                                    )
                                    }}
                                </td>
                            </tr>

                            <tr style="margin-top: 10px">
                                <td colspan="3" class="total">
                                    {{ $t("Total") }}
                                </td>
                                <td style="text-align: right" class="total">
                                    {{ invoice_pos.sale.currency }}
                                    {{
                                    formatNumber(
                                    invoice_pos.sale.GrandTotal,
                                    2
                                    )
                                    }}
                                </td>
                            </tr>

                            <tr v-show="invoice_pos.sale.paid_amount <
            invoice_pos.sale.GrandTotal
            ">
                                <td colspan="3" class="total">
                                    {{ $t("Paid") }}
                                </td>
                                <td style="text-align: right" class="total">
                                    {{ invoice_pos.sale.currency }}
                                    {{
                                    formatNumber(
                                    invoice_pos.sale.paid_amount,
                                    2
                                    )
                                    }}
                                </td>
                            </tr>

                            <tr v-show="invoice_pos.sale.paid_amount <
            invoice_pos.sale.GrandTotal
            ">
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

                    <table class="change mt-3" style="font-size: 10px" v-show="invoice_pos.sale.paid_amount > 0">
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
                                    {{ formatNumber(payment_pos.montant, 2) }}
                                    {{ payment_pos.currency.code }}
                                </td>
                                <td style="text-align: right" colspan="1">
                                    {{ formatNumber(payment_pos.change, 2) }}
                                    {{ invoice_pos.sale.currency }}
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div id="legalcopy" class="ml-2">
                        <p class="legal" v-show="pos_settings.show_note">
                            <strong>{{ pos_settings.note_customer }}</strong>
                        </p>
                        <div id="bar" v-show="pos_settings.show_barcode">
                            <barcode class="barcode" :format="barcodeFormat" :value="invoice_pos.sale.Ref"
                                textmargin="0" fontoptions="bold" fontSize="15" height="25" width="1"></barcode>
                        </div>
                    </div>
                </div>
            </div>
            <button @click="print_it()" class="btn btn-outline-primary">
                <i class="i-Billing"></i>
                {{ $t("print") }}
            </button>
        </b-modal>

    </div>
</template>

<script>
import { mapActions, mapGetters } from "vuex";
import NProgress from "nprogress";
import jsPDF from "jspdf";
import "jspdf-autotable";
import vueEasyPrint from "vue-easy-print";
import VueBarcode from "vue-barcode";
import { loadStripe } from "@stripe/stripe-js";
import font from "../BNAZANIN-normal.js";
import fontt from "../Calibri Regular-normal.js";
export default {
    components: {
        vueEasyPrint,
        barcode: VueBarcode,
    },
    metaInfo: {
        title: "Sales",
    },
    data() {
        return {
            stripe_key: "",
            stripe: {},
            cardElement: {},
            pos_settings: {},
            custom_bill_settings: {},
            paymentProcessing: false,
            Submit_Processing_shipment: false,
            bill_type: 0,
            headerImageURL: null,
            footerImageURL: null,
            isLoading: true,
            hijri_date: "",
            jalaali : require('jalaali-js'),
            serverParams: {
                sort: {
                    field: "id",
                    type: "desc",
                },
                page: 1,
                perPage: 10,
            },
            selectedIds: [],
            search: "",
            totalRows: "",
            barcodeFormat: "CODE128",
            showDropdown: false,
            EditPaiementMode: false,
            Filter_Client: "",
            Filter_Ref: "",
            Filter_date: "",
            Filter_status: "",
            Filter_Payment: "",
            currentDue: 0,
            fromCurrencyAmmount: 0,
            toCurrencyAmmount: 0,
            totalPreviousDue: 0,
            totalClientDue: 0,
            Filter_warehouse: "",
            Filter_shipping: "",
            customers: [],
            bill_warehouse_type: 0,
            warehouses: [],
            shipment: {},
            moneyAccounts: [],
            moneyAccount: {},


            currency: "",
            firstMoneyAccountCurrencyRate: "",
            moneyAccountIndex: "",

            account: {
                id: "",
                name: "",
                amount: "",
                code: "",
                rate: "",
            },
            exchangeMoneyAccounts: [],
            exchangeMoneyAccount: {},
            sales: [],
            currentLang: "",
            saleAmountsTotal: "",
            sale_due: "",
            due: 0,
            invoice_pos: {
                sale: {
                    Ref: "",
                    client_name: "",
                    discount: "",
                    taxe: "",
                    tax_rate: "",
                    shipping: "",
                    GrandTotal: "",
                    paid_amount: "",
                },
                details: [],
                setting: {
                    logo: "",
                    CompanyName: "",
                    CompanyAdress: "",
                    email: "",
                    CompanyPhone: "",
                },
            },
            payments: [],
            payment: {},
            Sale_id: "",
            limit: "10",
            sale: {},
            email: {
                to: "",
                subject: "",
                message: "",
                client_name: "",
                Sale_Ref: "",
            },
            emailPayment: {
                id: "",
                to: "",
                subject: "",
                message: "",
                client_name: "",
                Ref: "",
            },
            payment_currency: "",
        };
    },
    mounted() {
        this.$root.$on("bv::dropdown::show", (bvEvent) => {
            this.showDropdown = true;
        });
        this.$root.$on("bv::dropdown::hide", (bvEvent) => {
            this.showDropdown = false;
        });
    },
    computed: {
        ...mapGetters(["currentUserPermissions", "currentUser"]),
        columns() {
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
                    label: this.$t("Created_by"),
                    field: "created_by",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Customer"),
                    field: "client_name",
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
                    label: this.$t("Status"),
                    field: "statut",
                    html: true,
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Total"),
                    field: "GrandTotal",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Paid"),
                    field: "paid_amount_in_different_currencies",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Due"),
                    field: "due",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },

                {
                    label: this.$t("CustomBillNumber"),
                    field: "custom_bill_number",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("PaymentStatus"),
                    field: "payment_status",
                    html: true,
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Shipping_status"),
                    field: "shipping_status",
                    html: true,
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
    },
    methods: {
        exchangeCurrency() {
            let account = this.moneyAccounts.filter(account => account.currency_id == this.payment.currency_id);
            // console.log(this.moneyAccount.rate, this.facture.account_id , this.facture , this.moneyAccounts)
            this.toCurrencyAmmount = (this.fromCurrencyAmmount / this.moneyAccount.rate) * account[0].rate;
            this.payment.montant = this.toCurrencyAmmount;

            // console.log(
            //     account
            //     // console.log(this.moneyAccount.rate, this.fromCurrencyAmmount, this.toCurrencyAmmount)
            //     // ( this.fromCurrencyAmmount / this.moneyAccount.rate) * this.moneyAccounts[this.facture.account_id].rate
            //     // this.moneyAccounts[this.facture.account_id]

            // )
        },
        convertToHijri(gregorianDate) {
            const [year, month, day] = gregorianDate.split('-').map(Number);
    const hijriShamsiDate = this.jalaali.toJalaali(year, month, day);

    return `${hijriShamsiDate.jy}-${hijriShamsiDate.jm}-${hijriShamsiDate.jd}`;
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

        SelectPayment(index) {

            this.moneyAccount =
                this.moneyAccounts[
                this.moneyAccounts.findIndex((i) => i.id === index)
                ];


            this.currency = this.moneyAccount.code;
            this.firstMoneyAccountCurrencyRate = this.moneyAccount.rate;

            this.payment.received_amount = (this.payment.origin_payment * this.moneyAccount.rate) / this.sale.currency_rate
            this.payment.montant = (this.payment.origin_payment * this.moneyAccount.rate) / this.sale.currency_rate
            // this.payment.origin_payment = (this.payment.origin_payment * this.moneyAccount.rate) / this.sale.currency_rate
            this.due = (this.payment.origin_payment * this.moneyAccount.rate) / this.sale.currency_rate
            console.log(this.moneyAccount)
            console.log("sale curreny",this.sale.currency_rate)
            console.log("due",this.due)

            console.log("mont",this.payment.montant)
            console.log("recived",this.payment.received_amount)
            console.log("currency select id",this.firstMoneyAccountCurrencyRate)


        },

        SelectPaymentExchange(index) {
            this.exchangeMoneyAccount =
                this.exchangeMoneyAccounts[
                this.exchangeMoneyAccounts.findIndex((i) => i.id === index)
                ];


            console.log("exch",this.exchangeMoneyAccounts);
            console.log("selec",this.firstMoneyAccountCurrencyRate);

            this.fromCurrencyAmmount = (this.exchangeMoneyAccount.rate * ( this.payment.montant-this.due )) / this.firstMoneyAccountCurrencyRate

        },

        //---------------------- Event Select Payment Method ------------------------------\\
        Selected_PaymentMethod(value) {
            if (value == "credit card") {
                setTimeout(() => {
                    this.loadStripe_payment();
                }, 500);
            }
        },

        //------------------------------ Print -------------------------\\
        print_it() {
            var divContents = document.getElementById("invoice-POS").innerHTML;
            var a = window.open("", "", "height=500, width=500");
            a.document.write(
                '<link rel="stylesheet" href="/css/pos_print.css"><html>'
            );
            a.document.write("<body >");
            a.document.write(divContents);
            a.document.write("</body></html>");
            a.document.close();

            setTimeout(() => {
                a.print();
            }, 1000);
        },

        //---- update Params Table
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },

        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.Get_Sales(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.Get_Sales(1);
            }
        },

        //---- Event Select Rows
        selectionChanged({ selectedRows }) {
            this.selectedIds = [];
            selectedRows.forEach((row, index) => {
                this.selectedIds.push(row.id);
            });
        },

        //---- Event Sort change
        onSortChange(params) {
            let field = "";
            if (params[0].field == "client_name") {
                field = "client_id";
            } else if (params[0].field == "warehouse_name") {
                field = "warehouse_id";
            } else if (params[0].field == "created_by") {
                field = "user_id";
            } else {
                field = params[0].field;
            }
            this.updateParams({
                sort: {
                    type: params[0].type,
                    field: field,
                },
            });
            this.Get_Sales(this.serverParams.page);
        },

        onSearch(value) {
            this.search = value.searchTerm;
            this.Get_Sales(this.serverParams.page);
        },

        //---------- keyup paid Amount

        Verified_paidAmount() {
            // if(this.EditPaiementMode){
                this.fromCurrencyAmmount = (this.exchangeMoneyAccount.rate * ( this.payment.montant-this.due )) / this.firstMoneyAccountCurrencyRate

            // }

            if (isNaN(this.payment.montant)) {
                this.payment.montant = 0;
            }
            if (this.due == this.payment.montant) {
                this.fromCurrencyAmmount = 0;
                this.payment.exchangeMoneyAccount_id = ""
            }
        },

        //---------- keyup Received Amount

        // Verified_Received_Amount() {

        //     if (isNaN(this.payment.received_amount)) {
        //         this.payment.received_amount = 0;
        //     }
        //     if (this.payment.received_amount == this.payment.montant) {
        //         this.fromCurrencyAmmount = 0;
        //         this.payment.exchangeMoneyAccount_id = ""
        //     }
        // },

        //------ Validate Form Submit_Payment
        Submit_Payment() {
            this.$refs.Add_payment.validate().then((success) => {

                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                }
                //  else if (
                //     this.payment.montant > this.payment.received_amount
                // ) {
                //     this.makeToast(
                //         "warning",
                //         this.$t(
                //             "Paying_amount_is_greater_than_Received_amount"
                //         ),
                //         this.$t("Warning")
                //     );
                //     this.payment.received_amount = 0;
                // } else if (this.payment.montant > this.due) {
                //     this.makeToast(
                //         "warning",
                //         this.$t("Paying_amount_is_greater_than_Grand_Total"),
                //         this.$t("Warning")
                //     );
                //     this.payment.montant = 0;
                // }
                 else if (!this.EditPaiementMode) {
                    this.Create_Payment();
                } else {
                    this.Update_Payment();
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
        //------ Reset Filter
        Reset_Filter() {
            this.search = "";
            this.Filter_Client = "";
            this.Filter_status = "";
            this.Filter_Payment = "";
            this.Filter_shipping = "";
            this.Filter_Ref = "";
            this.Filter_date = "";
            this.Filter_warehouse = "";
            this.Get_Sales(this.serverParams.page);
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
        //----------------------------------- Sales PDF ------------------------------\\

        Sales_PDF() {
            var self = this;
            const pdf = new jsPDF(
                this.$i18n.locale === "fa" || this.$i18n.locale === "pa"
                    ? { orientation: "portrait", lang: "fa", direction: "rtl" }
                    : { orientation: "portrait", lang: "en", direction: "ltr" }
            );

            // Add custom fonts to the VFS
            pdf.addFileToVFS("BNAZANIN-normal.ttf", font); // Ensure 'font' contains the base64 encoded font string
            pdf.addFont("BNAZANIN-normal.ttf", "BNAZANIN", "normal");

            pdf.addFileToVFS("Calibri Regular-normal.ttf", fontt);
            pdf.addFont(
                "Calibri Regular-normal.ttf",
                "Calibri Regular",
                "normal"
            );

            // Define columns
            let columns = [

                {
                    label: this.$t("Reference"),
                    field: "Ref",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Created_by"),
                    field: "created_by",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Customer"),
                    field: "client_name",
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
                    label: this.$t("Status"),
                    field: "statut",
                    html: true,
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Total"),
                    field: "GrandTotal",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Paid"),
                    field: "paid_amount",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Due"),
                    field: "due",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("PaymentStatus"),
                    field: "payment_status",
                    html: true,
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Shipping_status"),
                    field: "shipping_status",
                    html: true,
                    tdClass: "text-left",
                    thClass: "text-left",
                },

            ];

            // If the language is Persian, reverse the order of the columns
            if (this.$i18n.locale === "fa" || this.$i18n.locale === "pa") {
                columns.reverse();
            }

            // Function to detect if a string contains Persian characters
            const isPersian = (text) => /[\u0600-\u06FF]/.test(text);

            if (this.$i18n.locale === "fa" || this.$i18n.locale === "pa") {
                // For Persian (RTL)
                pdf.setFont("BNAZANIN", "normal");
                pdf.setFontSize(16); // Set desired font size for Persian
                pdf.text(
                    this.$t("ListSales"),
                    pdf.internal.pageSize.width - 14,
                    10,
                    { align: "right" }
                ); // Align text to the right and position above the table
            } else {
                // For English (LTR)
                pdf.setFont("Calibri Regular", "normal");
                pdf.setFontSize(14); // Set desired font size for English
                pdf.text(this.$t("ListSales"), 5, 10, { align: "left" }); // Align text to the left and position above the table
            }
            // Generate the table with the custom fonts and direction based on the language
            pdf.autoTable({
                head: [
                    columns.map((col) => {
                        const headerContent = this.$t(col.label);
                        let headerFont = "Calibri";

                        if (isPersian(headerContent)) {
                            headerFont = "BNAZANIN";
                        }

                        return {
                            content: headerContent,
                            styles: {
                                font: headerFont,
                                fontStyle: "bold", // Apply bold style
                                halign:
                                    this.$i18n.locale === "fa" ||
                                    this.$i18n.locale === "pa"
                                        ? "right"
                                        : "left", // Align based on language
                                fillColor: [255, 87, 34], // Orange background for headers
                                textColor: [255, 255, 255], // Black text color
                            },
                        };
                    }),
                ],
                body: self.sales.map((row) =>
                    columns.map((col) => {
                        let content = row[col.field];
                        let font = "Calibri";

                        if (isPersian(content)) {
                            font = "BNAZANIN";
                        }

                        return {
                            content: content,
                            styles: {
                                font,
                                halign: isPersian(content) ? "right" : "left", // Align based on language
                            },
                        };
                    })
                ),
                margin: {
                    left:
                        this.$i18n.locale === "fa" || this.$i18n.locale === "pa"
                            ? 5
                            : 5,
                }, // Adjust margin for RTL
                theme: "grid",
            });

            // Save the PDF
            pdf.save("Sales.pdf");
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
                    '<link rel="stylesheet" href="/css/roshen_bill_setting.css"><html>'
                );
            }
            else {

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

        //------------------------------ Print warehouse -------------------------\\
        print_warehouse() {
            var divContents = document.getElementById("invoice-Warehouse").innerHTML;
            var a = window.open("", "", "height=500, width=500");


            a.document.write(
                '<link rel="stylesheet" href="/css/pos_custom_bill.css"><html>'
            );

            a.document.write("<body >");
            a.document.write(divContents);
            a.document.write("</body></html>");
            a.document.close();

            setTimeout(() => {
                a.print();
            }, 1000);
        },
        //-
        //-------------------------------- Invoice POS ------------------------------\\
        Invoice_POS(id) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            
            axios
                .get("sales_print_invoice/" + id)
                .then((response) => {

                    console.log(response.data);

                    this.totalPreviousDue =
                        response.data.total_previous_due;
                    this.totalClientDue = response.data.total_client_due;
                    this.invoice_pos = response.data;
                    this.payments = response.data.payments;
                    this.pos_settings = response.data.pos_settings;
                    this.custom_bill_settings = response.data.custom_bill_settings;
                    this.totalPreviousDue = response.data.total_previous_due;
                    this.currentDue = response.data.sale.currentDue;
                    this.hijri_date=this.convertToHijri(this.invoice_pos.sale.date);

                    this.saleAmountsTotal = response.data.saleAmountsTotal;

                    // custom bill

                    this.bill_type = response.data?.systemBill?.bill_type || 0;
                    // valueItem = response.data.systemBill.header_image;
                    // console.log(valueItem)

                    // this.headerImageURL = '/images/headers/' + response.data.systemBill.header_image
                    // this.footerImageURL = '/images/footers/' + response.data.systemBill.footer_image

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
                    setTimeout(() => {
                        // Complete the animation of the  progress bar.
                        NProgress.done();
                        this.$bvModal.show("Show_invoice");
                    }, 500);

                    // if (response.data.pos_settings.is_printable) {
                    //     setTimeout(() => this.print_it(), 1000);
                    // }
                    setTimeout(() => this.print_pos(), 1000);
                })
                .catch(() => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                });
        },


        //-------------------------------- Invoice Warehouse ------------------------------\\
        Invoice_WAREHOUSE(id) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get("sales_print_invoice/" + id)
                .then((response) => {
                    console.log(response.data);
                    this.invoice_pos = response.data;
                    // this.payments = response.data.payments;
                    this.pos_settings = response.data.pos_settings;
                    this.totalPreviousDue = response.data.total_previous_due;
                    this.currentDue = response.data.sale.currentDue;

                    // custom bill

                    this.bill_warehouse_type = 1;
                    // valueItem = response.data.systemBill.header_image;
                    // console.log(valueItem)

                    // this.headerImageURL = '/images/headers/' + response.data.systemBill.header_image
                    // this.footerImageURL = '/images/footers/' + response.data.systemBill.footer_image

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
                    setTimeout(() => {
                        // Complete the animation of the  progress bar.
                        NProgress.done();
                        this.$bvModal.show("Show_invoice_warehouse");
                    }, 500);

                    // if (response.data.pos_settings.is_printable) {
                    //     setTimeout(() => this.print_it(), 1000);
                    // }
                    setTimeout(() => this.print_warehouse(), 1000);
                })
                .catch(() => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                });
        },




        //-----------------------------  Invoice PDF ------------------------------\\
        Invoice_PDF(sale, id) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get("sale_pdf/" + id, {
                    responseType: "blob", // important
                    headers: {
                        "Content-Type": "application/json",
                    },
                })
                .then((response) => {
                    const url = window.URL.createObjectURL(
                        new Blob([response.data])
                    );
                    const link = document.createElement("a");
                    link.href = url;
                    link.setAttribute("download", "Sale-" + sale.Ref + ".pdf");
                    document.body.appendChild(link);
                    link.click();
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                })
                .catch(() => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                });
        },
        //------------------------ Payments Sale PDF ------------------------------\\
        Payment_Sale_PDF(payment, id) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);

            axios
                .get("payment_sale_pdf/" + id, {
                    responseType: "blob", // important
                    headers: {
                        "Content-Type": "application/json",
                    },
                })
                .then((response) => {
                    const url = window.URL.createObjectURL(
                        new Blob([response.data])
                    );
                    const link = document.createElement("a");
                    link.href = url;
                    link.setAttribute(
                        "download",
                        "Payment-" + payment.Ref + ".pdf"
                    );
                    document.body.appendChild(link);
                    link.click();
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                })
                .catch(() => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                });
        },
        //---------------------------------------- Set To Strings-------------------------\\
        setToStrings() {
            // Simply replaces null values with strings=''
            if (this.Filter_Client === null) {
                this.Filter_Client = "";
            } else if (this.Filter_warehouse === null) {
                this.Filter_warehouse = "";
            } else if (this.Filter_status === null) {
                this.Filter_status = "";
            } else if (this.Filter_Payment === null) {
                this.Filter_Payment = "";
            } else if (this.Filter_shipping === null) {
                this.Filter_shipping = "";
            }
        },
        //----------------------------------------- Get all Sales ------------------------------\\
        Get_Sales(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.setToStrings();
            axios
                .get(
                    "sales?page=" +
                    page +
                    "&Ref=" +
                    this.Filter_Ref +
                    "&date=" +
                    this.Filter_date +
                    "&client_id=" +
                    this.Filter_Client +
                    "&statut=" +
                    this.Filter_status +
                    "&warehouse_id=" +
                    this.Filter_warehouse +
                    "&payment_statut=" +
                    this.Filter_Payment +
                    "&shipping_status=" +
                    this.Filter_shipping +
                    "&SortField=" +
                    this.serverParams.sort.field +
                    "&SortType=" +
                    this.serverParams.sort.type +
                    "&search=" +
                    this.search +
                    "&limit=" +
                    this.limit
                )
                .then((response) => {
                    this.moneyAccounts = response.data.moneyAccounts;
                    this.exchangeMoneyAccounts = response.data.moneyAccounts;
                    this.sales = response.data.sales;
                    this.customers = response.data.customers;
                    this.warehouses = response.data.warehouses;
                    this.totalRows = response.data.totalRows;
                    this.stripe_key = response.data.stripe_key;

                    // this.moneyAccount = this.moneyAccounts[0];
                    // this.payment.account_id = this.moneyAccount["id"];
                    // Complete the animation of theprogress bar.
                    NProgress.done();
                    this.isLoading = false;
                })
                .catch((response) => {
                    // Complete the animation of theprogress bar.
                    NProgress.done();
                    setTimeout(() => {
                        this.isLoading = false;
                    }, 500);
                });
        },

        //---------SMS notification
        Payment_Sale_SMS(payment) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .post("payment_sale_send_sms", {
                    id: payment.id,
                })
                .then((response) => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                    this.makeToast(
                        "success",
                        this.$t("Send_SMS"),
                        this.$t("Success")
                    );
                })
                .catch((error) => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                    this.makeToast(
                        "danger",
                        this.$t("sms_config_invalid"),
                        this.$t("Failed")
                    );
                });
        },

        //--------------------------------------------- Send Payment to Email -------------------------------\\
        EmailPayment(payment, sale) {
            this.emailPayment.id = payment.id;
            this.emailPayment.to = sale.client_email;
            this.emailPayment.Ref = payment.Ref;
            this.emailPayment.client_name = sale.client_name;
            this.Send_Email_Payment();
        },
        Send_Email_Payment() {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .post("payment_sale_send_email", {
                    id: this.emailPayment.id,
                    to: this.emailPayment.to,
                    client_name: this.emailPayment.client_name,
                    Ref: this.emailPayment.Ref,
                })
                .then((response) => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                    this.makeToast(
                        "success",
                        this.$t("Send.TitleEmail"),
                        this.$t("Success")
                    );
                })
                .catch((error) => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                    this.makeToast(
                        "danger",
                        this.$t("SMTPIncorrect"),
                        this.$t("Failed")
                    );
                });
        },
        //--------------------------------- Send Sale in Email ------------------------------\\
        Sale_Email(sale) {
            this.email.to = sale.client_email;
            this.email.Sale_Ref = sale.Ref;
            this.email.client_name = sale.client_name;
            this.Send_Email(sale.id);
        },
        Send_Email(id) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .post("sales_send_email", {
                    id: id,
                    to: this.email.to,
                    client_name: this.email.client_name,
                    Ref: this.email.Sale_Ref,
                })
                .then((response) => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                    this.makeToast(
                        "success",
                        this.$t("Send.TitleEmail"),
                        this.$t("Success")
                    );
                })
                .catch((error) => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                    this.makeToast(
                        "danger",
                        this.$t("SMTPIncorrect"),
                        this.$t("Failed")
                    );
                });
        },
        Number_Order_Payment() {
            axios
                .get("payment_sale_get_number")
                .then(({ data }) => (this.payment.Ref = data));
        },
        //----------------------------------- New Payment Sale ------------------------------\\
        New_Payment(sale) {
            console.log(sale);
            if (sale.payment_status == "paid") {
                this.$swal({
                    icon: "error",
                    title: "Oops...",
                    text: this.$t("PaymentComplete"),
                });
            } else {
                // Start the progress bar.
                NProgress.start();
                NProgress.set(0.1);
                this.reset_form_payment();
                this.EditPaiementMode = false;
                this.sale = sale;
                this.payment.date = new Date().toISOString().slice(0, 10);
                this.Number_Order_Payment();
                this.payment.montant = sale.only_due;
                this.payment.currencyCode = sale.currency;
                this.payment.currency_id = sale.currency_id;
                // added
                this.moneyAccount = this.moneyAccounts.find(account => account.currency_id === sale.currency_id);
                this.exchangeMoneyAccount= this.exchangeMoneyAccounts.find(
                    (account) => account.currency_id === sale.currency_id
                );
                this.payment.exchangeMoneyAccount_id = this.exchangeMoneyAccount["id"];
                this.payment.account_id = this.moneyAccount["id"];
                this.currency = this.moneyAccount["code"];
                this.firstMoneyAccountCurrencyRate = this.moneyAccount["rate"];
                //  ------------------------
                this.payment.Reglement = "Cash";
                this.payment.received_amount = sale.only_due;
                this.payment.origin_payment = sale.only_due;
                this.due = parseFloat(sale.only_due);
                setTimeout(() => {
                    // Complete the animation of the  progress bar.
                    NProgress.done();
                    this.$bvModal.show("Add_Payment");
                }, 500);
            }
        },
        //------------------------------------Edit Payment ------------------------------\\
        Edit_Payment(payment) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.reset_form_payment();
            this.EditPaiementMode = true;
            this.payment.id = payment.id;
            this.payment.Ref = payment.Ref;
            this.payment.Reglement = payment.Reglement;
            this.payment.date = payment.date;
            this.payment.change = payment.change;
            this.payment.montant = payment.montant;
            //added
            this.payment.currencyCode = payment.currency.code;
            this.payment.account_id = payment.money_account.id;
            this.exchangeMoneyAccount = payment.exchange_account==null ? payment.money_account : payment.exchange_account;
            this.moneyAccount = payment.money_account;
            this.payment.exchangeMoneyAccount_id = payment.exchange_account==null ? payment.money_account.id : payment.exchange_account.id;
            this.due = this.payment.change + this.payment.montant
            this.fromCurrencyAmmount = ( this.exchangeMoneyAccount.rate * ( payment.montant-this.due )) /payment.money_account.rate
            this.firstMoneyAccountCurrencyRate = payment.money_account.rate;

            //---------------------
            this.payment.received_amount = parseFloat(
                payment.montant + payment.change
            ).toFixed(2);
            this.payment.notes = payment.notes;

            // this.due = parseFloat(this.sale_due) + payment.montant;
            setTimeout(() => {
                // Complete the animation of the  progress bar.
                NProgress.done();
                this.$bvModal.show("Add_Payment");
            }, 1000);
            if (payment.Reglement == "credit card") {
                setTimeout(() => {
                    this.loadStripe_payment();
                }, 500);
            }
        },
        //-------------------------------Show All Payment with Sale ---------------------\\
        Show_Payments(id, sale) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.reset_form_payment();
            this.Sale_id = id;
            this.sale = sale;
            this.Get_Payments(id);
        },
        //----------------------------------Process Payment (Mode Create) ------------------------------\\
        async processPayment_Create() {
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
                    .post("payment_sale", {
                        sale_id: this.sale.id,
                        client_email: this.sale.client_email,
                        client_id: this.sale.client_id,
                        date: this.payment.date,
                        montant: parseFloat(this.payment.montant).toFixed(2),
                        received_amount: parseFloat(
                            this.payment.received_amount
                        ).toFixed(2),
                        change: parseFloat(
                            this.payment.received_amount - this.payment.montant
                        ).toFixed(2),
                        Reglement: this.payment.Reglement,
                        notes: this.payment.notes,
                        token: token.id,
                    })
                    .then((response) => {
                        this.paymentProcessing = false;
                        Fire.$emit("Create_Facture_sale");
                        this.makeToast(
                            "success",
                            this.$t("Create.TitlePayment"),
                            this.$t("Success")
                        );
                    })
                    .catch((error) => {
                        this.paymentProcessing = false;
                        // Complete the animation of the  progress bar.
                        NProgress.done();
                        this.makeToast(
                            "danger",
                            this.$t("InvalidData"),
                            this.$t("Failed")
                        );
                    });
            }
        },
        //----------------------------------Process Payment (Mode Edit) ------------------------------\\
        async processPayment_Update() {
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
                    .put("payment_sale/" + this.payment.id, {
                        sale_id: this.sale.id,
                        client_email: this.sale.client_email,
                        client_id: this.sale.client_id,
                        date: this.payment.date,
                        montant: parseFloat(this.payment.montant).toFixed(2),
                        received_amount: parseFloat(
                            this.payment.received_amount
                        ).toFixed(2),
                        change: parseFloat(
                            this.payment.received_amount - this.payment.montant
                        ).toFixed(2),
                        Reglement: this.payment.Reglement,
                        notes: this.payment.notes,
                        token: token.id,
                    })
                    .then((response) => {
                        this.paymentProcessing = false;
                        Fire.$emit("Update_Facture_sale");
                        this.makeToast(
                            "success",
                            this.$t("Update.TitlePayment"),
                            this.$t("Success")
                        );
                    })
                    .catch((error) => {
                        this.paymentProcessing = false;
                        // Complete the animation of the  progress bar.
                        NProgress.done();
                        this.makeToast(
                            "danger",
                            this.$t("InvalidData"),
                            this.$t("Failed")
                        );
                    });
            }
        },
        //----------------------------------Create Payment sale ------------------------------\\
        Create_Payment() {
            this.paymentProcessing = true;
            NProgress.start();
            NProgress.set(0.1);
            if (this.payment.Reglement == "credit card") {
                if (this.stripe_key != "") {
                    this.processPayment_Create();
                } else {
                    this.makeToast(
                        "danger",
                        this.$t("credit_card_account_not_available"),
                        this.$t("Failed")
                    );
                    NProgress.done();
                    this.paymentProcessing = false;
                }
            } else {
                axios
                    .post("payment_sale", {
                        sale_id: this.sale.id,
                        date: this.payment.date,
                        montant: parseFloat(this.payment.montant).toFixed(2),
                        received_amount: parseFloat(
                            this.payment.received_amount
                        ).toFixed(2),
                        change: parseFloat(
                            this.due - this.payment.montant
                        ).toFixed(2),
                        account: this.moneyAccount,
                        Reglement: this.payment.Reglement,
                        exchangeMoneyAccount_id: this.exchangeMoneyAccount.id,
                        exchangeAmount: this.fromCurrencyAmmount,
                        origin_payment: this.payment.origin_payment,
                        billCurrency_id: this.payment.currency_id,
                        notes: this.payment.notes,
                    })
                    .then((response) => {
                        this.paymentProcessing = false;
                        Fire.$emit("Create_Facture_sale");
                        this.makeToast(
                            "success",
                            this.$t("Create.TitlePayment"),
                            this.$t("Success")
                        );
                    })
                    .catch((error) => {
                        this.paymentProcessing = false;
                        NProgress.done();
                    });
            }
        },
        //---------------------------------------- Update Payment ------------------------------\\
        Update_Payment() {
            this.paymentProcessing = true;
            NProgress.start();
            NProgress.set(0.1);
            if (this.payment.Reglement == "credit card") {
                if (this.stripe_key != "") {
                    this.processPayment_Update();
                } else {
                    this.makeToast(
                        "danger",
                        this.$t("credit_card_account_not_available"),
                        this.$t("Failed")
                    );
                    NProgress.done();
                    this.paymentProcessing = false;
                }
            } else {
                axios
                    .put("payment_sale/" + this.payment.id, {
                        sale_id: this.sale.id,
                        date: this.payment.date,
                        montant: parseFloat(this.payment.montant).toFixed(2),
                        received_amount: parseFloat(
                            this.payment.received_amount
                        ).toFixed(2),
                        change: parseFloat(
                            this.due - this.payment.montant
                        ).toFixed(2),
                        Reglement: this.payment.Reglement,
                        account: this.moneyAccount,
                        exchangeMoneyAccount_id : this.exchangeMoneyAccount.id,
                    exchangeAmount: this.fromCurrencyAmmount,

                        notes: this.payment.notes,
                    })
                    .then((response) => {
                        this.paymentProcessing = false;
                        Fire.$emit("Update_Facture_sale");
                        this.makeToast(
                            "success",
                            this.$t("Update.TitlePayment"),
                            this.$t("Success")
                        );
                    })
                    .catch((error) => {
                        this.paymentProcessing = false;
                        NProgress.done();
                    });
            }
        },
        //----------------------------------------- Remove Payment ------------------------------\\
        Remove_Payment(id) {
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
                    // Start the progress bar.
                    NProgress.start();
                    NProgress.set(0.1);
                    axios
                        .delete("payment_sale/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.PaymentDeleted"),
                                "success"
                            );
                            Fire.$emit("Delete_Facture_sale");
                        })
                        .catch(() => {
                            // Complete the animation of the  progress bar.
                            setTimeout(() => NProgress.done(), 500);
                            this.$swal(
                                this.$t("Delete.Failed"),
                                this.$t("Delete.Therewassomethingwronge"),
                                "warning"
                            );
                        });
                }
            });
        },
        //----------------------------------------- Get Payments  -------------------------------\\
        Get_Payments(id) {
            axios
                .get("get_payments_by_sale/" + id)
                .then((response) => {
                    console.log(response.data.payments)
                    this.payments = response.data.payments;
                    this.sale_due = response.data.due;
                    this.payment_currency = response.data.payment_currency;
                    setTimeout(() => {
                        // Complete the animation of the  progress bar.
                        NProgress.done();
                        this.$bvModal.show("Show_payment");
                    }, 500);
                })
                .catch(() => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                });
        },
        //------------------------------------------ Reset Form Payment ------------------------------\\
        reset_form_payment() {
            this.due = 0;
            this.payment = {
                id: "",
                Sale_id: "",
                date: "",
                Ref: "",
                montant: "",
                received_amount: "",
                Reglement: "",
                notes: "",
            };
        },

        //---------------------- Get_Data_Create  ------------------------------\\

        Get_shipment_by_sale(sale_id) {
            axios
                .get("/shipments/" + sale_id)
                .then((response) => {
                    this.shipment = response.data.shipment;

                    setTimeout(() => {
                        NProgress.done();
                        this.$bvModal.show("modal_shipment");
                    }, 1000);
                })
                .catch((error) => {
                    NProgress.done();
                });
        },

        //------------- Submit Validation Edit shipment
        Submit_Shipment() {
            this.$refs.shipment_ref.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Update_Shipment();
                }
            });
        },

        //----------------------- Update_Shipment ---------------------------\\
        Update_Shipment() {
            var self = this;
            self.Submit_Processing_shipment = true;
            axios
                .post("shipments", {
                    Ref: self.shipment.Ref,
                    sale_id: self.shipment.sale_id,
                    shipping_address: self.shipment.shipping_address,
                    delivered_to: self.shipment.delivered_to,
                    shipping_details: self.shipment.shipping_details,
                    status: self.shipment.status,
                })
                .then((response) => {
                    this.makeToast(
                        "success",
                        this.$t("Updated_in_successfully"),
                        this.$t("Success")
                    );
                    Fire.$emit("event_update_shipment");
                    self.Submit_Processing_shipment = false;
                })
                .catch((error) => {
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                    self.Submit_Processing_shipment = false;
                });
        },

        //------------------------------ Show Modal (Edit shipment) -------------------------------\\
        Edit_Shipment(sale_id) {
            NProgress.start();
            NProgress.set(0.1);
            this.reset_Form_shipment();
            this.Get_shipment_by_sale(sale_id);
        },

        //-------------------------------- Reset Form -------------------------------\\
        reset_Form_shipment() {
            this.shipment = {
                id: "",
                date: "",
                Ref: "",
                sale_id: "",
                attachment: "",
                delivered_to: "",
                shipping_address: "",
                status: "",
                shipping_details: "",
            };
        },

        //------------------------------------------ Remove Sale ------------------------------\\
        Remove_Sale(id, sale_has_return) {
            if (sale_has_return == "yes") {
                this.makeToast(
                    "danger",
                    this.$t("Return_exist_for_the_Transaction"),
                    this.$t("Failed")
                );
            } else {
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
                        // Start the progress bar.
                        NProgress.start();
                        NProgress.set(0.1);
                        axios
                            .delete("sales/" + id)
                            .then(() => {
                                this.$swal(
                                    this.$t("Delete.Deleted"),
                                    this.$t("Delete.SaleDeleted"),
                                    "success"
                                );
                                Fire.$emit("Delete_sale");
                            })
                            .catch(() => {
                                // Complete the animation of the  progress bar.
                                setTimeout(() => NProgress.done(), 500);
                                this.$swal(
                                    this.$t("Delete.Failed"),
                                    this.$t("Delete.Therewassomethingwronge"),
                                    "warning"
                                );
                            });
                    }
                });
            }
        },
        //---- Delete sales by selection
        delete_by_selected() {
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
                    // Start the progress bar.
                    NProgress.start();
                    NProgress.set(0.1);
                    axios
                        .post("sales_delete_by_selection", {
                            selectedIds: this.selectedIds,
                        })
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.SaleDeleted"),
                                "success"
                            );
                            Fire.$emit("Delete_sale");
                        })
                        .catch(() => {
                            // Complete the animation of theprogress bar.
                            setTimeout(() => NProgress.done(), 500);
                            this.$swal(
                                this.$t("Delete.Failed"),
                                this.$t("Delete.Therewassomethingwronge"),
                                "warning"
                            );
                        });
                }
            });
        },
    },
    //----------------------------- Created function-------------------\\
    created() {
        this.Get_Sales(1);

        const currentLang = this.$i18n.locale;
        console.log(currentLang);
        this.currentLang = currentLang;
        Fire.$on("Create_Facture_sale", () => {
            setTimeout(() => {
                this.Get_Sales(this.serverParams.page);
                // Complete the animation of the  progress bar.
                NProgress.done();
                this.$bvModal.hide("Add_Payment");
            }, 800);
        });
        Fire.$on("Update_Facture_sale", () => {
            setTimeout(() => {
                this.Get_Payments(this.sale.id);
                this.Get_Sales(this.serverParams.page);
                // Complete the animation of the  progress bar.
                NProgress.done();
                this.$bvModal.hide("Add_Payment");
            }, 800);
        });
        Fire.$on("Delete_Facture_sale", () => {
            setTimeout(() => {
                this.Get_Payments(this.sale.id);
                this.Get_Sales(this.serverParams.page);
                // Complete the animation of the  progress bar.
                NProgress.done();
            }, 800);
        });
        Fire.$on("Delete_sale", () => {
            setTimeout(() => {
                this.Get_Sales(this.serverParams.page);
                // Complete the animation of the  progress bar.
                NProgress.done();
            }, 800);
        });

        Fire.$on("event_update_shipment", () => {
            setTimeout(() => {
                this.Get_Sales(this.serverParams.page);
                this.$bvModal.hide("modal_shipment");
            }, 800);
        });
    },
};
</script>

<style>
.total {
    font-weight: bold;
    font-size: 14px;
    /* text-transform: uppercase; */
    /* height: 50px; */
}

.contact img {
    width: 0.625em;
}

/* custom bill start here */
@media print {
    * {
        margin: 0%;
        padding: 0%;
    }

    body {
        max-width: 100%;
        height: auto;
        font-family: Arial;
        margin: 0;
        padding: 0;
    }

    .header {
        width: 100%;
        height: 6em !important;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #ebf8ff;
        align-items: center;
        padding: 0 5%;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
    }

    .logo {
        width: 11em;
        margin: 0;
    }

    .companies-bio h1 {
        font-weight: 900;
        font-size: 1.7rem;
        text-align: right;
    }

    .companies-bio h6 {
        font-size: 0.8rem;
        line-height: 25px;
    }

    .client-bio {
        display: flex;
        justify-content: space-between;
        width: 90%;
        /* margin-block: 30px; */
        padding: 0 5%;
    }

    .info {
        font-size: 1.25rem;
        line-height: 1.5em;
    }

    .info p {
        font-size: 0.81rem;
    }

    .info-client {
        line-height: 1.5em;
        text-align: right;
    }

    .info-client img {
        width: 0.93em;
    }

    .info-client span {
        padding-inline: 1.25em;
    }

    .info-client h1 {
        font-size: 1.25rem;
    }

    .info-client p {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        font-size: 0.81rem;
    }

    .main {
        margin-top: 7em !important;
    }

    .footer {
        width: 100%;
        height: 6.25em;
        background-color: #ebf8ff;

        /* top: 2180px; */
        /* padding: 0 5%; */

        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;

        /* padding: 10px 0; */
        margin-top: 1em;
    }

    .notice {
        width: 18.87em;
        font-size: 1.2rem;
        justify-items: center;
        width: fit-content;
    }

    .contact {
        line-height: 1.5em;
        text-align: right;
    }

    .contact span {
        font-size: 1.25rem;
        padding-inline: 1.25em;
    }

    .genral-bill-table td {
        text-align: right;
        padding: 0.2em 1.2em;
    }

    tr> :nth-child(7) {
        width: 1%;
    }

    tr> :nth-child(6) {
        /* width: 1%; */
    }

    tr> :nth-child(5) {
        /* width: 38%; */
        width: 1%;

    }

    tr> :nth-child(4) {
        width: 1%;
    }

    tr> :nth-child(3) {
        width: 4%;
    }

    tr:nth-child(odd) {
        background-color: #ebf8ff;
        margin: 1em;
    }

    tr:nth-child(even) {
        background-color: #f5f5f5;
    }

    .genral-bill-table tr th {
        font-size: 16px;
        background-color: #0085d1;
        padding: 0.3em 1em;
        color: #ffffff;
        margin-bottom: 1.5em;
    }

    .table-report-container {
        width: 90%;
        display: flex;
        justify-content: space-between;
        margin: 0 auto;
    }

    .total-calculated-container {
        width: 30%;
        display: flex;
        flex-direction: column;
        gap: 0.2em;
    }

    .left-report-container {
        align-self: flex-start;
    }

    .total-calculted-content {
        display: flex;
        justify-content: space-between;
        background-color: #ebf8ff;
        padding: 0.5em 1em;
    }

    .footer p,
    .footer .contact p span,
    .total-calculted-content p,
    .genral-bill-table tr td {
        font-size: 12px;
    }

    .contact img {
        width: 0.625em;
    }

    .barcode {
        margin-left: -1px;
    }

    .header,
    .footer {
        position: fixed;
    }

    .header {
        width: 90%;
    }

    .main {
        margin-top: 10em;
    }

    .footer-content {
        width: 90%;
        height: 6.25em;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 0 auto;
    }

    .table-report-container {
        margin-top: 1em;
    }

    .main-container-content {
        break-before: avoid;
        margin-block-end: 12.5;
        /* margin-block-end: 200px;
    margin-block-start: 300px; */
        /* margin-block: 400px; */
    }

    #wrapTable {
        display: inline-block;
        /* break-before: avoid;

    margin-top: 400px; */
        page-break-before: always;
        margin-block-start: 9.375em;
    }
}

/* custom bill end here */
</style>
