<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('AllRents')" :folder="$t('Rent')" />

<a href="#" v-text="$t('Tutorial')"></a>
      </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>
        <div v-else>
            <vue-good-table
                mode="remote"
                :columns="columns"
                :totalRows="totalRows"
                :rows="rents"
                @on-page-change="onPageChange"
                @on-per-page-change="onPerPageChange"
                @on-sort-change="onSortChange"
                @on-search="onSearch"
                :search-options="{
                    enabled: true,
                    placeholder: $t('Search_this_table'),
                }"
                :pagination-options="{
                    enabled: true,
                    mode: 'records',
                    nextLabel: 'next',
                    prevLabel: 'prev',
                }"
                :styleClass="
                    showDropdown
                        ? 'tableOne table-hover vgt-table full-height'
                        : 'tableOne table-hover vgt-table non-height'
                "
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
                        @click="Rents_PDF()"
                        size="sm"
                        variant="outline-success ripple m-1"
                    >
                        <i class="i-File-Copy"></i> PDF
                    </b-button>
                    <vue-excel-xlsx
                        class="btn btn-sm btn-outline-danger ripple m-1"
                        :data="rents"
                        :columns="columns"
                        :file-name="'rents'"
                        :file-type="'xlsx'"
                        :sheet-name="'rents'"
                    >
                        <i class="i-File-Excel"></i> EXCEL
                    </vue-excel-xlsx>
                    <router-link
                        class="btn-sm btn btn-primary ripple btn-icon m-1"
                        v-if="
                            currentUserPermissions &&
                            currentUserPermissions.includes('Quotations_add')
                        "
                        to="/app/Rent/store"
                    >
                        <span class="ul-btn__icon">
                            <i class="i-Add"></i>
                        </span>
                        <span class="ul-btn__text ml-1">{{ $t("Add") }}</span>
                    </router-link>
                </div>

                <template slot="table-row" slot-scope="props">
                    <span v-if="props.column.field == 'actions'">
                        <div>
                            <b-dropdown
                                id="dropdown-left"
                                variant="link"
                                text="Left align"
                                toggle-class="text-decoration-none"
                                size="lg"
                                no-caret
                            >
                                <template
                                    v-slot:button-content
                                    class="_r_btn border-0"
                                >
                                    <span
                                        class="_dot _r_block-dot bg-dark"
                                    ></span>
                                    <span
                                        class="_dot _r_block-dot bg-dark"
                                    ></span>
                                    <span
                                        class="_dot _r_block-dot bg-dark"
                                    ></span>
                                </template>
                                <b-navbar-nav>
                                    <b-dropdown-item
                                        title="Show"
                                        :to="'/app/Rent/detail/' + props.row.id"
                                    >
                                        <i
                                            class="nav-icon i-Eye font-weight-bold mr-2"
                                        ></i>
                                        {{ $t("detail_rent") }}
                                    </b-dropdown-item>
                                </b-navbar-nav>

                                <b-dropdown-item
                                    title="Edit"
                                    v-if="
                                        currentUserPermissions.includes(
                                            'Quotations_edit'
                                        )
                                    "
                                    :to="'/app/Rent/edit/' + props.row.id"
                                >
                                    <i
                                        class="nav-icon i-Pen-2 font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("edit_rent") }}
                                </b-dropdown-item>
                                <b-dropdown-item
                                    @click="Pay_cash(props.row)"
                                    v-if="props.row.only_due > 0"
                                >
                                    <i
                                        class="nav-icon i-Dollar font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Payment") }}
                                </b-dropdown-item>
                                <b-dropdown-item
                                    @click="
                                        Show_Payments(props.row.id, props.row)
                                    "
                                >
                                    <i
                                        class="nav-icon i-Money-Bag font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("ShowPayment") }}
                                </b-dropdown-item>
                                <b-dropdown-item
                                    title="Delete"
                                    v-if="
                                        currentUserPermissions.includes(
                                            'Quotations_delete'
                                        )
                                    "
                                    @click="Remove_Rent(props.row.id)"
                                >
                                    <i
                                        class="nav-icon i-Close-Window font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("delete_rent") }}
                                </b-dropdown-item>
                            </b-dropdown>
                        </div>
                    </span>
                    <div v-else-if="props.column.field == 'status'">
                        <span
                            v-if="props.row.status == 'Sent'"
                            class="badge badge-outline-success"
                            >{{ $t("Sent") }}</span
                        >
                        <span v-else class="badge badge-outline-info">{{
                            $t("Pending")
                        }}</span>
                    </div>
                    <div v-else-if="props.column.field == 'Ref'">
                        <router-link :to="'/app/Rent/detail/' + props.row.id">
                            <span class="ul-btn__text ml-1">{{
                                props.row.Ref
                            }}</span>
                        </router-link>
                    </div>
                </template>
            </vue-good-table>
        </div>
        <!-- Modal Show Payments-->
        <b-modal
            hide-footer
            size="lg"
            id="Show_payment"
            :title="$t('ShowPayment')"
        >
            <b-row>
                <b-col lg="12" md="12" sm="12" class="mt-3">
                    <div class="table-responsive">
                        <table
                            class="table table-hover table-bordered table-md"
                        >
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
                                    <td>{{ payment.ref }}</td>
                                    <td>
                                        {{ payment.currency.code }}
                                        {{ payment.montant }}
                                    </td>
                                    <td>{{ payment.money_account.name }}</td>
                                    <td>
                                        <div
                                            role="group"
                                            aria-label="Basic example"
                                            class="btn-group"
                                        >
                                            <span
                                                v-if="
                                                    currentUserPermissions.includes(
                                                        'payment_purchases_edit'
                                                    )
                                                "
                                                title="Edit"
                                                class="btn btn-icon btn-success btn-sm"
                                                @click="Edit_Payment(payment)"
                                            >
                                                <i class="i-Pen-2"></i>
                                            </span>

                                            <span
                                                v-if="
                                                    currentUserPermissions.includes(
                                                        'payment_purchases_delete'
                                                    )
                                                "
                                                title="Delete"
                                                class="btn btn-icon btn-danger btn-sm"
                                                @click="
                                                    Remove_Payment(payment.id)
                                                "
                                            >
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
        <!-- Modal add payment -->
        <validation-observer ref="ref_payment">
            <b-modal hide-footer size="lg" id="modal_Payment" title="Payment">
                <b-form @submit.prevent="Submit_Payments">
                    <b-row>
                        <!-- date -->
                        <b-col lg="6" md="6" sm="12" class="mb-2">
                            <validation-provider
                                name="date"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('date')">
                                    <b-form-input
                                        label="date"
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="date-feedback"
                                        v-model="payment.date"
                                        type="date"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="date-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <b-col lg="6" md="6" sm="12">
                            <validation-provider
                                name="Payment choice"
                                :rules="{
                                    required: true,
                                }"
                            >
                                <b-form-group
                                    slot-scope="{ valid, errors }"
                                    :label="
                                        $t('Paymentchoice') +
                                        ' ( ' +
                                        (moneyAccount?.amount ?? 0) +
                                        ' )'
                                    "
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
                                        @input="SelectPayment"
                                        v-model="payment.money_account_id"
                                        :disabled="true"
                                        :options="
                                            moneyAccounts
                                                .filter((account) => {
                                                    // Your filter condition goes here
                                                    // For example, let's say you want to filter accounts with a specific condition
                                                    return (
                                                        parseFloat(
                                                            account.amount
                                                        ) > 0
                                                    );
                                                })
                                                .map((account) => ({
                                                    label: account.name,
                                                    value: account.id,
                                                }))
                                        "
                                        :reduce="(label) => label.value"
                                        :placeholder="$t('PleaseSelect')"
                                    ></v-select>

                                    <b-form-invalid-feedback>{{
                                        errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <!-- Paying Amount  -->
                        <b-col lg="6" md="6" sm="12">
                            <validation-provider
                                name="Amount"
                                :rules="{
                                    required: true,
                                    regex: /^\d*\.?\d*$/,
                                }"
                                v-slot="validationContext"
                            >
                                <!-- moneyAccount.currency -->
                                <b-form-group :label="$t('Amount') + ' ' + '*'">
                                    <b-input-group :append="moneyAccount.code">
                                        <b-form-input
                                            label="Amount"
                                            :placeholder="$t('Amount')"
                                            v-model.number="payment.montant"
                                            :disabled="true"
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
                        <!-- Is demage  -->
                        <b-col
                            lg="6"
                            md="6"
                            sm="12"
                            class="d-flex align-items-center"
                        >
                            <div class="form-check">
                                <label
                                    class="checkbox checkbox-outline-primary"
                                >
                                    <input
                                        type="checkbox"
                                        v-model="is_demage"
                                    />
                                    <h5>
                                        {{ $t("Product_Damages") }}
                                    </h5>
                                    <span class="checkmark"></span>
                                </label>
                            </div>
                        </b-col>
                        <b-col lg="6" md="6" sm="12" v-if="is_demage">
                            <validation-provider name="Products">
                                <b-form-group
                                    slot-scope="{ valid, errors }"
                                    :label="$t('Products')"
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
                                        v-model="payment.damageIds"
                                        @input="Selected_Products"
                                        :options="
                                            Rentdetails.map((detail) => ({
                                                label: detail.name,
                                                value: detail.product_id,
                                            }))
                                        "
                                        :reduce="(label) => label.value"
                                        :placeholder="$t('PleaseSelect')"
                                        :multiple="true"
                                    ></v-select>

                                    <b-form-invalid-feedback>{{
                                        errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <!-- charges  -->
                        <b-col lg="6" md="6" sm="12" v-if="is_demage">
                            <validation-provider
                                name="Charges"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('Charges') + ' ' + '*'"
                                >
                                    <b-input-group :append="moneyAccount.code">
                                        <b-form-input
                                            label="Charges"
                                            :placeholder="$t('Charges')"
                                            @keyup="Verified_Charges()"
                                            v-model.number="payment.charges"
                                            :state="
                                                getValidationState(
                                                    validationContext
                                                )
                                            "
                                            aria-describedby="Charges-feedback"
                                        ></b-form-input>
                                    </b-input-group>
                                    <b-form-invalid-feedback
                                        id="Charges-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <!-- Note -->
                        <b-col lg="12" md="12" sm="12" class="mt-2">
                            <b-form-group
                                :label="$t('Please_provide_any_details')"
                            >
                                <b-form-textarea
                                    id="textarea"
                                    v-model="payment.discription"
                                    rows="3"
                                    max-rows="6"
                                ></b-form-textarea>
                            </b-form-group>
                        </b-col>

                        <b-col md="12" class="mt-3">
                            <b-button
                                variant="primary"
                                type="submit"
                                :disabled="paymentProcessing"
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
                        </b-col>
                    </b-row>
                </b-form>
            </b-modal>
        </validation-observer>
        <!-- Modal edit payment -->
        <validation-observer ref="ref_edit_payment">
            <b-modal
                hide-footer
                size="lg"
                id="modal_edit_Payment"
                title="Payment"
            >
                <b-form @submit.prevent="Submit_Edit_Payments">
                    <b-row>
                        <!-- date -->
                        <b-col lg="6" md="6" sm="12" class="mb-2">
                            <validation-provider
                                name="date"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('date')">
                                    <b-form-input
                                        label="date"
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="date-feedback"
                                        v-model="payment.date"
                                        type="date"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="date-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <b-col lg="6" md="6" sm="12">
                            <validation-provider
                                name="Payment choice"
                                :rules="{
                                    required: true,
                                }"
                            >
                                <b-form-group
                                    slot-scope="{ valid, errors }"
                                    :label="
                                        $t('Paymentchoice') +
                                        ' ( ' +
                                        (moneyAccount?.amount ?? 0) +
                                        ' )'
                                    "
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
                                        @input="SelectPayment"
                                        v-model="payment.money_account_id"
                                        :disabled="true"
                                        :options="
                                            moneyAccounts
                                                .filter((account) => {
                                                    // Your filter condition goes here
                                                    // For example, let's say you want to filter accounts with a specific condition
                                                    return (
                                                        parseFloat(
                                                            account.amount
                                                        ) > 0
                                                    );
                                                })
                                                .map((account) => ({
                                                    label: account.name,
                                                    value: account.id,
                                                }))
                                        "
                                        :reduce="(label) => label.value"
                                        :placeholder="$t('PleaseSelect')"
                                    ></v-select>

                                    <b-form-invalid-feedback>{{
                                        errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <!-- Paying Amount  -->
                        <b-col lg="6" md="6" sm="12">
                            <validation-provider
                                name="Amount"
                                :rules="{
                                    required: true,
                                    regex: /^\d*\.?\d*$/,
                                }"
                                v-slot="validationContext"
                            >
                                <!-- moneyAccount.currency -->
                                <b-form-group :label="$t('Amount') + ' ' + '*'">
                                    <b-input-group :append="moneyAccount.code">
                                        <b-form-input
                                            label="Amount"
                                            :placeholder="$t('Amount')"
                                            v-model.number="payment.montant"
                                            :disabled="true"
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
                        <!-- Is demage  -->
                        <b-col
                            lg="6"
                            md="6"
                            sm="12"
                            class="d-flex align-items-center"
                        >
                            <div class="form-check">
                                <label
                                    class="checkbox checkbox-outline-primary"
                                >
                                    <input
                                        type="checkbox"
                                        v-model="is_demage"
                                    />
                                    <h5>
                                        {{ $t("Product_Damages") }}
                                    </h5>
                                    <span class="checkmark"></span>
                                </label>
                            </div>
                        </b-col>
                        <b-col lg="6" md="6" sm="12" v-if="is_demage">
                            <validation-provider name="Products">
                                <b-form-group
                                    slot-scope="{ valid, errors }"
                                    :label="$t('Products')"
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
                                        v-model="payment.damageIds"
                                        @input="Selected_Products"
                                        :options="
                                            Rentdetails.map((detail) => ({
                                                label: detail.name,
                                                value: detail.product_id,
                                            }))
                                        "
                                        :reduce="(label) => label.value"
                                        :placeholder="$t('PleaseSelect')"
                                        :multiple="true"
                                    ></v-select>

                                    <b-form-invalid-feedback>{{
                                        errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <!-- charges  -->
                        <b-col lg="6" md="6" sm="12" v-if="is_demage">
                            <validation-provider
                                name="Charges"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('Charges') + ' ' + '*'"
                                >
                                    <b-input-group :append="moneyAccount.code">
                                        <b-form-input
                                            label="Charges"
                                            :placeholder="$t('Charges')"
                                            @keyup="Verified_Charges()"
                                            v-model.number="payment.charges"
                                            :state="
                                                getValidationState(
                                                    validationContext
                                                )
                                            "
                                            aria-describedby="Charges-feedback"
                                        ></b-form-input>
                                    </b-input-group>
                                    <b-form-invalid-feedback
                                        id="Charges-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <!-- Note -->
                        <b-col lg="12" md="12" sm="12" class="mt-2">
                            <b-form-group
                                :label="$t('Please_provide_any_details')"
                            >
                                <b-form-textarea
                                    id="textarea"
                                    v-model="payment.discription"
                                    rows="3"
                                    max-rows="6"
                                ></b-form-textarea>
                            </b-form-group>
                        </b-col>

                        <b-col md="12" class="mt-3">
                            <b-button
                                variant="primary"
                                type="submit"
                                :disabled="paymentProcessing"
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
                        </b-col>
                    </b-row>
                </b-form>
            </b-modal>
        </validation-observer>

        <b-sidebar
            id="sidebar-right"
            :title="$t('Filter')"
            bg-variant="white"
            right
            shadow
        >
            <div class="px-3 py-2">
                <b-row>
                    <!-- date  -->
                    <b-col md="12">
                        <b-form-group :label="$t('date')">
                            <b-form-input
                                type="date"
                                v-model="Filter_date"
                            ></b-form-input>
                        </b-form-group>
                    </b-col>

                    <!-- Reference  -->
                    <b-col md="12">
                        <b-form-group :label="$t('Reference')">
                            <b-form-input
                                label="Reference"
                                :placeholder="$t('Reference')"
                                v-model="Filter_Ref"
                            ></b-form-input>
                        </b-form-group>
                    </b-col>

                    <!-- Customer  -->
                    <b-col md="12">
                        <b-form-group :label="$t('Customer')">
                            <v-select
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Customer')"
                                v-model="Filter_client"
                                :options="
                                    customers.map((customers) => ({
                                        label: customers.name,
                                        value: customers.id,
                                    }))
                                "
                            />
                        </b-form-group>
                    </b-col>

                    <!-- warehouse -->
                    <b-col md="12">
                        <b-form-group :label="$t('warehouse')">
                            <v-select
                                v-model="Filter_warehouse"
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Warehouse')"
                                :options="
                                    warehouses.map((warehouses) => ({
                                        label: warehouses.name,
                                        value: warehouses.id,
                                    }))
                                "
                            />
                        </b-form-group>
                    </b-col>

                    <!-- Status  -->
                    <b-col md="12">
                        <b-form-group :label="$t('Status')">
                            <v-select
                                v-model="Filter_status"
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Status')"
                                :options="[
                                    { label: 'Sent', value: 'sent' },
                                    { label: 'Pending', value: 'pending' },
                                ]"
                            ></v-select>
                        </b-form-group>
                    </b-col>

                    <b-col md="6" sm="12">
                        <b-button
                            @click="Get_Rents(serverParams.page)"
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
    </div>
</template>

<script>
import { mapActions, mapGetters } from "vuex";
import NProgress from "nprogress";
import jsPDF from "jspdf";
import "jspdf-autotable";
import font from "./../BNAZANIN-normal.js";
import fontt from "./../Calibri Regular-normal.js";

export default {
    metaInfo: {
        title: "AllRents",
    },
    data() {
        return {
            isLoading: true,
            serverParams: {
                sort: {
                    field: "id",
                    type: "desc",
                },
                page: 1,
                perPage: 10,
            },
            selectedIds: [],
            totalRows: "",
            search: "",
            showDropdown: false,
            Filter_date: "",
            Filter_client: "",
            Filter_status: "",
            Filter_Ref: "",
            Filter_warehouse: "",
            original_payment: 0,
            customers: [],
            warehouses: [],
            moneyAccounts: [],
            moneyAccount: {},
            currencies: [],
            details: [],
            Rentdetails: [],

            payments: [],
            rents: [],
            rent: {},
            editPayment: {},
            rent_id: "",
            limit: "10",
            is_demage: false,
            email: {
                to: "",
                subject: "",
                message: "",
                client_name: "",
                quote_Ref: "",
            },
            payment: {
                date: new Date().toISOString().slice(0, 10),
                montant: "",
                discription: "",
                money_account_id: "",
                damageIds: [],
                account: {},
                charges: "",
                rent_id: "",
            },
        };
    },
    mounted: function () {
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
                    label: this.$t("fromDate"),
                    field: "date",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("toDate"),
                    field: "to_date",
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
                    label: this.$t("Customer"),
                    field: "client",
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
                    field: "status",
                    html: true,
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Total"),
                    field: "grand_total",
                    // type: "decimal",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("PaidAmount"),
                    field: "paid_amount",
                    // type: "decimal",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("due"),
                    field: "due",
                    // type: "decimal",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Charges"),
                    field: "charges",
                    // type: "decimal",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("PrePaid"),
                    field: "pre_paid",
                    // type: "decimal",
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
        // Payment Issue -------------------------------------------------------------------------------
        Selected_Products(ids) {
            console.log("ids", ids);
            this.payment.damageIds = ids;
        },
        SelectPayment(index) {
            this.moneyAccount = {};
            this.moneyAccount =
                this.moneyAccounts[
                    this.moneyAccounts.findIndex((i) => i.id === index)
                ];
            this.payment.Reglement = this.moneyAccount.name;
            this.payment.code = this.moneyAccount.code;
            this.payment.account = this.moneyAccount;
            console.log(this.moneyAccount);
        },
        //--------------------------------- Show All Payments by Purchase -------------------------------\\
        Show_Payments(id, rent) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.reset_Form_payment();
            this.rent_id = id;
            this.rent = rent;
            this.Get_Payments(id);
        },
        //----------------------------------------- Get All Payments  -------------------------------\\
        Get_Payments(id) {
            axios
                .get("specificPaymentRents/" + id)
                .then((response) => {
                    this.payments = response.data.data;
                    // this.purchase_due = response.data.due;
                    // this.paymentCurrency = response.data.currency;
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
        Edit_Payment(payment) {
            axios
                .get("paymentRents/" + payment.id)
                .then((response) => {
                    this.payment = response.data.data;
                    this.rent_id = response.data.data.rent_id;
                    this.moneyAccount = response.data.data.money_account;
                    this.original_payment = response.data.data.montant;
                    let demagesDetails = response.data.data.rent.details;
                    this.payment.damageIds = demagesDetails
                        .filter((item) => item.status === "damage")
                        .map((item) => item.id);
                    if (this.payment.damageIds.length > 0) {
                        this.is_demage = true;
                        this.payment.charges = response.data.data.rent.charges;
                    }

                    this.Get_Details(payment.rent_id);
                    setTimeout(() => {
                        this.$bvModal.show("modal_edit_Payment");
                    }, 500);
                })
                .catch(() => {});
        },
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
                        .delete("paymentRents/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.PaymentDeleted"),
                                "success"
                            );
                            Fire.$emit("Delete_payment");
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
        //------ Validate Form Submit_Payment_sell_due
        Submit_Payments() {
            this.$refs.ref_payment.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                }
                this.payment.currency_id = this.moneyAccount.currency_id;

                this.Submit_Payment();
            });
        },
        //------ Validate Form Submit_Payment_sell_due
        Submit_Edit_Payments() {
            this.$refs.ref_edit_payment.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                }
                this.payment.currency_id = this.moneyAccount.currency_id;

                this.Submit_Edit_Payment();
            });
        },
        //---------- keyup paid Amount

        Verified_Charges() {
            let amount = this.original_payment + this.payment.charges;
            this.payment.montant = amount;
        },

        reset_Form_payment() {
            (this.payment = {
                date: new Date().toISOString().slice(0, 10),
                montant: "",
                discription: "",
                money_account_id: "",
                charges: 0,
                damageIds: [],
                account: {},
            }),
                (this.moneyAccount = {}),
                (this.Rentdetails = []),
                (this.is_demage = false);
        },
        //------------------------------ Show Modal Payment sent-------------------------------\\
        Pay_cash(row) {
            this.reset_Form_payment();
            let grandTotal =
                (row.only_grand_total /
                    this.currencies[row.currencyIndex].rate) *
                this.currencies[row.pre_paid_currency_index].rate;
            let amount = grandTotal - row.prePaid;
            let account = this.moneyAccounts.filter(
                (account) => account.id === row.pre_paid_currency_id
            );
            console.log("cc", account);
            this.payment.montant = amount;
            this.original_payment = amount;
            this.payment.account = account[0];
            this.payment.moneyAccount = account[0];
            this.moneyAccount.amount = account[0].amount;
            this.moneyAccount.code = account[0].code;
            this.payment.money_account_id = account[0].id;
            this.payment.rent_id = row.id;
            this.Get_Details(row.id);
            setTimeout(() => {
                this.$bvModal.show("modal_Payment");
            }, 500);
        },
        //---------------------------------------- Submit_Pay_due-------------------------------\\
        Submit_Payment() {
            this.paymentProcessing = true;
            axios
                .post("paymentRents", this.payment)
                .then((response) => {
                    Fire.$emit("Event_Payment");

                    this.makeToast(
                        "success",
                        this.$t("Create.TitlePayment"),
                        this.$t("Success")
                    );
                    this.paymentProcessing = false;
                })
                .catch((error) => {
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                    this.paymentProcessing = false;
                });
        },
        Submit_Edit_Payment() {
            this.paymentProcessing = true;
            axios
                .put(`paymentRents/${this.payment.id}`, this.payment)
                .then((response) => {
                    Fire.$emit("Event_Edit_Payment");

                    this.makeToast(
                        "success",
                        this.$t("Create.TitlePayment"),
                        this.$t("Success")
                    );
                    this.paymentProcessing = false;
                })
                .catch((error) => {
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                    this.paymentProcessing = false;
                });
        },
        Get_Details(id) {
            axios
                .get(`rents/${id}`)
                .then((response) => {
                    this.Rentdetails = response.data.details;
                })
                .catch((response) => {});
        },
        //------ Event Validation State
        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },
        // -------------------------------------------------------------------------------------------------
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },

        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.Get_Rents(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.Get_Rents(1);
            }
        },

        //---- Event Select Rows
        selectionChanged({ selectedRows }) {
            this.selectedIds = [];
            selectedRows.forEach((row, index) => {
                this.selectedIds.push(row.id);
            });
        },

        //---- Event Sort
        onSortChange(params) {
            let field = "";
            if (params[0].field == "client_name") {
                field = "client_id";
            } else if (params[0].field == "warehouse_name") {
                field = "warehouse_id";
            } else {
                field = params[0].field;
            }
            this.updateParams({
                sort: {
                    type: params[0].type,
                    field: field,
                },
            });
            this.Get_Rents(this.serverParams.page);
        },

        //---- Event Search
        onSearch(value) {
            this.search = value.searchTerm;
            this.Get_Rents(this.serverParams.page);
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
            this.Filter_date = "";
            this.Filter_client = "";
            this.Filter_status = "";
            this.Filter_Ref = "";
            this.Filter_warehouse = "";
            this.Get_Rents(this.serverParams.page);
        },

        //------------------------------------- Quotations PDF -------------------------\\
        Rents_PDF() {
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
                    label: this.$t("fromDate"),
                    field: "date",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("toDate"),
                    field: "to_date",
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
                    label: this.$t("Customer"),
                    field: "client",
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
                    field: "grand_total",
                    // type: "decimal",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("PaidAmount"),
                    field: "paid_amount",
                    // type: "decimal",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("due"),
                    field: "due",
                    // type: "decimal",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("PrePaid"),
                    field: "pre_paid",
                    // type: "decimal",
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
                    this.$t("AllRents"),
                    pdf.internal.pageSize.width - 14,
                    10,
                    { align: "right" }
                ); // Align text to the right and position above the table
            } else {
                // For English (LTR)
                pdf.setFont("Calibri Regular", "normal");
                pdf.setFontSize(14); // Set desired font size for English
                pdf.text(this.$t("AllRents"), 5, 10, { align: "left" }); // Align text to the left and position above the table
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
                body: self.rents.map((row) =>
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
            pdf.save("AllRents.pdf");
        },

        //----------------------------------- Quotation PDF by id -------------------------\\
        Rent_PDF(quote, id) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get("Rent_PDF/" + id, {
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
                        "Quotation_" + quote.Ref + ".pdf"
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
            // Simply replaces null values with strings=''s
            if (this.Filter_client === null) {
                this.Filter_client = "";
            } else if (this.Filter_warehouse === null) {
                this.Filter_warehouse = "";
            } else if (this.Filter_status === null) {
                this.Filter_status = "";
            }
        },

        //---------------------------------------- Get All Quotations -------------------------\\
        Get_Rents(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.setToStrings();
            axios
                .get(
                    "rents?page=" +
                        this.serverParams.page +
                        "&Ref=" +
                        this.Filter_Ref +
                        "&client_id=" +
                        this.Filter_client +
                        "&statut=" +
                        this.Filter_status +
                        "&warehouse_id=" +
                        this.Filter_warehouse +
                        "&date=" +
                        this.Filter_date +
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
                    this.rents = response.data.rents;
                    this.customers = response.data.clients;
                    this.warehouses = response.data.warehouses;
                    this.moneyAccounts = response.data.moneyAccounts;
                    this.currencies = response.data.currencies;
                    this.totalRows = response.data.totalRows;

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

        //-------------------------------------------- Delete Quotation -------------------------\\
        Remove_Rent(id) {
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
                        .delete("rents/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.RentDeleted"),
                                "success"
                            );
                            Fire.$emit("Delete_Rent");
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
    },

    //-----------------------------Autoload function-------------------
    created: function () {
        this.Get_Rents(1);

        Fire.$on("Event_Payment", () => {
            setTimeout(() => {
                this.Get_Rents(this.serverParams.page);
                this.$bvModal.hide("modal_Payment");
            }, 500);
        });

        Fire.$on("Event_Edit_Payment", () => {
            setTimeout(() => {
                this.$bvModal.hide("modal_edit_Payment");
                this.Get_Payments(this.rent_id);
                this.Get_Rents(this.serverParams.page);
                // Complete the animation of the  progress bar.
                NProgress.done();
            }, 800);
        });
        Fire.$on("Delete_payment", () => {
            setTimeout(() => {
                this.Get_Payments(this.rent_id);
                this.Get_Rents(this.serverParams.page);
                // Complete the animation of the  progress bar.
                NProgress.done();
            }, 800);
        });
        Fire.$on("Delete_Rent", () => {
            setTimeout(() => {
                this.Get_Rents(this.serverParams.page);
                // Complete the animation of the  progress bar.
                setTimeout(() => NProgress.done(), 500);
            }, 500);
        });
    },
};
</script>
