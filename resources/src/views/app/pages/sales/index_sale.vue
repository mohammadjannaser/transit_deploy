<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('ListSales')" :folder="$t('Sales')" />

            <div class="mr-5">
                <a
                    href="https://youtu.be/hPygiNHHl90"
                    target="_blank"
                    v-text="$t('Tutorial')"
                ></a>
            </div>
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
                :rows="sales"
                @on-page-change="onPageChange"
                @on-per-page-change="onPerPageChange"
                @on-sort-change="onSortChange"
                @on-search="onSearch"
                :search-options="{
                    placeholder: $t('Search_this_table'),
                    enabled: true,
                }"
                :select-options="{
                    enabled: true,
                    clearSelectionText: '',
                }"
                @on-selected-rows-change="selectionChanged"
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
                <div slot="selected-row-actions">
                    <button
                        class="btn btn-danger btn-sm"
                        @click="delete_by_selected()"
                    >
                        {{ $t("Del") }}
                    </button>
                </div>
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
                        @click="Sales_PDF()"
                        size="sm"
                        variant="outline-success ripple m-1"
                    >
                        <i class="i-File-Copy"></i> PDF
                    </b-button>
                    <vue-excel-xlsx
                        class="btn btn-sm btn-outline-danger ripple m-1"
                        :data="sales"
                        :columns="columns"
                        :file-name="'sales'"
                        :file-type="'xlsx'"
                        :sheet-name="'sales'"
                    >
                        <i class="i-File-Excel"></i> EXCEL
                    </vue-excel-xlsx>
                    <router-link
                        class="btn-sm btn btn-primary ripple btn-icon m-1"
                        v-if="
                            currentUserPermissions &&
                            currentUserPermissions.includes('Sales_add')
                        "
                        to="/app/sales/store"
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
                                id="dropdown-right"
                                variant="link"
                                text="right align"
                                toggle-class="text-decoration-none"
                                size="lg"
                                right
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
                                        :to="
                                            '/app/sales/detail/' + props.row.id
                                        "
                                    >
                                        <i
                                            class="nav-icon i-Eye font-weight-bold mr-2"
                                        ></i>
                                        {{ $t("SaleDetail") }}
                                    </b-dropdown-item>
                                </b-navbar-nav>

                                <b-dropdown-item
                                    title="Edit"
                                    v-if="
                                        currentUserPermissions.includes(
                                            'Sales_edit'
                                        ) && props.row.sale_has_return == 'no'
                                    "
                                    :to="'/app/sales/edit/' + props.row.id"
                                >
                                    <i
                                        class="nav-icon i-Pen-2 font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("EditSale") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    title="Sell Return"
                                    v-if="
                                        currentUserPermissions.includes(
                                            'Sale_Returns_add'
                                        ) && props.row.sale_has_return == 'no'
                                    "
                                    :to="
                                        '/app/sales/sale_return/' + props.row.id
                                    "
                                >
                                    <i
                                        class="nav-icon i-Back font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Sell_Return") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    title="Sell Return"
                                    v-if="
                                        currentUserPermissions.includes(
                                            'Sale_Returns_add'
                                        ) && props.row.sale_has_return == 'yes'
                                    "
                                    :to="
                                        '/app/sale_return/edit/' +
                                        props.row.salereturn_id +
                                        '/' +
                                        props.row.id
                                    "
                                >
                                    <i
                                        class="nav-icon i-Back font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Sell_Return") }}
                                </b-dropdown-item>

                             

                                <b-dropdown-item
                                    v-if="
                                        currentUserPermissions.includes(
                                            'create_payment_sale'
                                        )
                                    "
                                    @click="New_Payment(props.row)"
                                >
                                    <i
                                        class="nav-icon i-Add font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("AddPayment") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    v-if="
                                        currentUserPermissions.includes(
                                            'shipment'
                                        )
                                    "
                                    @click="Edit_Shipment(props.row.id)"
                                >
                                    <i
                                        class="nav-icon i-Pen-2 font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Edit_Shipping") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    title="Invoice"
                                    @click="Invoice_POS(props.row.id)"
                                >
                                    <i
                                        class="nav-icon i-File-TXT font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Invoice_POS") }}
                                </b-dropdown-item>
                                <b-dropdown-item
                                    title="whatsappInvoice"
                                    @click="Invoice_WhatsApp(props.row.id)"
                                >
                                    <i
                                        class="nav-icon i-File-TXT font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Invoice_WhatsApp") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    title="Invoice"
                                    @click="Invoice_POS(props.row.id,true)"
                                >
                                    <i
                                        class="nav-icon i-File-TXT font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Invoice_Warehouse") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    title="PDF"
                                    @click="
                                        Invoice_PDF(props.row, props.row.id)
                                    "
                                >
                                    <i
                                        class="nav-icon i-File-TXT font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("DownloadPdf") }}
                                </b-dropdown-item>

                             
                                <b-dropdown-item
                                    title="Delete"
                                    v-if="
                                        currentUserPermissions.includes(
                                            'Sales_delete'
                                        )
                                    "
                                    @click="
                                        Remove_Sale(
                                            props.row.id,
                                            props.row.sale_has_return
                                        )
                                    "
                                >
                                    <i
                                        class="nav-icon i-Close-Window font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("DeleteSale") }}
                                </b-dropdown-item>
                            </b-dropdown>
                        </div>
                    </span>
                    <div v-else-if="props.column.field == 'statut'">
                        <span
                            v-if="props.row.statut == 'completed'"
                            class="badge badge-outline-success"
                            >{{ $t("complete") }}</span
                        >
                        <span
                            v-else-if="props.row.statut == 'pending'"
                            class="badge badge-outline-info"
                            >{{ $t("Pending") }}</span
                        >
                        <span v-else class="badge badge-outline-warning">{{
                            $t("Ordered")
                        }}</span>
                    </div>

                    <div v-else-if="props.column.field == 'payment_status'">
                        <span
                            v-if="props.row.payment_status == 'paid'"
                            class="badge badge-outline-success"
                            >{{ $t("Paid") }}</span
                        >
                        <span
                            v-else-if="props.row.payment_status == 'partial'"
                            class="badge badge-outline-primary"
                            >{{ $t("partial") }}</span
                        >
                        <span v-else class="badge badge-outline-warning">{{
                            $t("Unpaid")
                        }}</span>
                    </div>
                    <div v-else-if="props.column.field == 'shipping_status'">
                        <span
                            v-if="props.row.shipping_status == 'ordered'"
                            class="badge badge-outline-warning"
                            >{{ $t("Ordered") }}</span
                        >

                        <span
                            v-else-if="props.row.shipping_status == 'packed'"
                            class="badge badge-outline-info"
                            >{{ $t("Packed") }}</span
                        >

                        <span
                            v-else-if="props.row.shipping_status == 'shipped'"
                            class="badge badge-outline-secondary"
                            >{{ $t("Shipped") }}</span
                        >

                        <span
                            v-else-if="props.row.shipping_status == 'delivered'"
                            class="badge badge-outline-success"
                            >{{ $t("Delivered") }}</span
                        >

                        <span
                            v-else-if="props.row.shipping_status == 'cancelled'"
                            class="badge badge-outline-danger"
                            >{{ $t("Cancelled") }}</span
                        >
                    </div>
                    <div v-else-if="props.column.field == 'Ref'">
                        <router-link :to="'/app/sales/detail/' + props.row.id">
                            <span class="ul-btn__text ml-1">{{
                                props.row.Ref
                            }}</span>
                        </router-link>
                        <br />
                        <small v-if="props.row.sale_has_return == 'yes'"
                            ><i class="text-15 text-danger i-Back"></i
                        ></small>
                    </div>

                    <!-- stakholder -->

                    <div v-else-if="props.column.field == 'Ref'">
                        <router-link :to="'/app/sales/detail/' + props.row.id">
                            <span class="ul-btn__text ml-1">{{
                                props.row.Ref
                            }}</span>
                        </router-link>
                        <br />
                        <small v-if="props.row.sale_has_return == 'yes'"
                            ><i class="text-15 text-danger i-Back"></i
                        ></small>
                    </div>
                    <div
                        v-else-if="
                            props.column.field == 'client_name' &&
                            currentUserPermissions.includes('customer_profile')
                        "
                    >
                        <router-link
                            :to="
                                '/app/People/Stakeholder/Profile/' +
                                props.row.people_id
                            "
                        >
                            <span class="ul-btn__text ml-1">{{
                                props.row.client_name
                            }}</span>
                        </router-link>
                        <br />
                        <small v-if="props.row.sale_has_return == 'yes'"
                            ><i class="text-15 text-danger i-Back"></i
                        ></small>
                    </div>

                </template>
            </vue-good-table>
        </div>

        <!-- Sidebar Filter -->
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
                            <b-form-input v-if="dateFormat === CONSTANTS.GREGORIAN"
                                v-model="Filter_date"
                                type="date" >
                            </b-form-input>
                            <!-- Hijri-Shamsi Date Picker -->
                            <shamsi-date-picker  v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                mode="single"
                                :column="1"
                                v-model="Filter_date"
                                :styles="styles"
                                locale="fa"
                                :locale-config="localeConfigs"
                            />
                        </b-form-group>
                    </b-col>

                    <!-- Reference -->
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
                        <b-form-group :label="$t('Stakeholder_customer')">
                            <v-select
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Stakeholder_Customer')"
                                v-model="Filter_Client"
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
                                    { label: 'completed', value: 'completed' },
                                    { label: 'Pending', value: 'pending' },
                                    { label: 'Ordered', value: 'ordered' },
                                ]"
                            ></v-select>
                        </b-form-group>
                    </b-col>

                    <!-- Shipping Status  -->
                    <b-col md="12">
                        <b-form-group :label="$t('Shipping_status')">
                            <v-select
                                v-model="Filter_shipping"
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Status')"
                                :options="[
                                    { label: 'Ordered', value: 'ordered' },
                                    { label: 'Packed', value: 'packed' },
                                    { label: 'Shipped', value: 'shipped' },
                                    { label: 'Delivered', value: 'delivered' },
                                    { label: 'Cancelled', value: 'cancelled' },
                                ]"
                            ></v-select>
                        </b-form-group>
                    </b-col>

                    <b-col md="6" sm="12">
                        <b-button
                            @click="Get_Sales(serverParams.page)"
                            variant="primary btn-block ripple m-1"
                            size="sm"
                        >
                            <i class="i-Filter-2"></i>
                            {{ $t("Filter") }}
                        </b-button>
                    </b-col>
                    <b-col md="6" sm="12">
                        <b-button
                            @click="Reset_Filter()"
                            variant="danger ripple btn-block m-1"
                            size="sm"
                        >
                            <i class="i-Power-2"></i>
                            {{ $t("Reset") }}
                        </b-button>
                    </b-col>
                </b-row>
            </div>
        </b-sidebar>

  
        <!-- Modal Add Payment-->
        <validation-observer ref="Add_payment">
            <b-modal
                hide-footer
                size="lg"
                id="Add_Payment"
                :title="EditPaiementMode ? $t('EditPayment') : $t('AddPayment')"
            >
                <b-form @submit.prevent="Submit_Payment">
                    <b-row>
                        <!-- date -->
                        <b-col lg="6" md="6" sm="12">
                            <validation-provider
                                name="date"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('date')">
                                    <b-form-input v-if="dateFormat === CONSTANTS.GREGORIAN"
                                        label="date"
                                        :state=" getValidationState( validationContext ) "
                                        aria-describedby="date-feedback"
                                        v-model="payment.date"
                                        type="date"
                                    ></b-form-input>
                                     <!-- Hijri-Shamsi Date Picker -->
                                     <shamsi-date-picker
                                                v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                                mode="single"
                                                :column="1"
                                                v-model="payment.date"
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

                        <!-- Payment choice -->
                        <b-col md="6">
                            <validation-provider
                                name="Payment choice"
                                :rules="{ required: !EditPaiementMode ? true : false, }"
                            >
                                <b-form-group
                                    slot-scope="{ valid, errors }"
                                    :label=" $t('moneyAccount') + ' ( ' + (moneyAccount?.amount ?? 0) +  ' )' "
                                >
                                    <v-select
                                        :class="{ 'is-invalid': !!errors.length,  }"
                                        :disabled=" EditPaiementMode ? true : false  "
                                        :state="  errors[0]  ? false : valid  ? true : null  "
                                        @input="SelectPayment"
                                        v-model="payment.money_account_id"
                                        :options="
                                            moneyAccounts.map((account) => ({
                                                label: account.name,
                                                value: account.id,
                                            }))
                                        "
                                        :reduce="(label) => label.value"
                                        :placeholder="$t('PleaseSelect')"
                                    >
                                    </v-select>

                                    <b-form-invalid-feedback>{{
                                        errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <!--staekolder account-->
                        <b-col md="6">
                            <validation-provider
                                name="Account"
                                :rules="{
                                    required: true,
                                    regex: /^\d*\.?\d*$/,
                                }"
                            >
                                <b-form-group
                                    slot-scope="{ valid, errors }"
                                    :label=" $t('StakeholderAccount_supplier') +  ' ( ' +  (customerAccount?.amount ?? 0) +  ' )' "
                                    style="width: 100%"
                                >
                                    <!-- Account Selector -->
                                    <v-select
                                        :class="{
                                            'is-invalid': !!errors.length,
                                        }"
                                        :disabled="
                                            EditPaiementMode ? true : false
                                        "
                                        :state="  errors[0] ? false   : valid  ? true : null "
                                        v-model="payment.stakeholder_account_id"
                                        @input="Selected_Account"
                                        :reduce="(label) => label.value"
                                        :placeholder="$t('Choose_Account')"
                                        :options="
                                            accounts.map((account) => ({
                                                label: account.name,
                                                value: account.id,
                                            }))
                                        "
                                    >
                                    </v-select>

                                    <!-- Validation Feedback -->
                                    <b-form-invalid-feedback>
                                        {{ errors[0] }}
                                    </b-form-invalid-feedback>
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
                                <b-form-group :label="$t('Amount')">
                                    <b-input-group
                                        :append="currency || moneyAccount.code"
                                    >
                                        <b-form-input
                                            @keyup="
                                                Verified_paidAmount(
                                                    payment.amount
                                                )
                                            "
                                            label="Amount"
                                            :placeholder="$t('Amount')"
                                            v-model.number="payment.amount"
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

                        <!-- Note -->
                        <b-col lg="12" md="12" sm="12" class="mt-3">
                            <b-form-group :label="$t('Note')">
                                <b-form-textarea
                                    id="textarea"
                                    v-model="note"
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

        <!-- Modal Edit Shipment -->
        <validation-observer ref="shipment_ref">
            <b-modal
                hide-footer
                size="md"
                id="modal_shipment"
                :title="$t('Edit')"
            >
                <b-form @submit.prevent="Submit_Shipment">
                    <b-row>
                        <!-- Status  -->
                        <b-col md="12">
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
                                            'is-invalid': !!errors.length,
                                        }"
                                        :state="
                                            errors[0]
                                                ? false
                                                : valid
                                                ? true
                                                : null
                                        "
                                        v-model="shipment.status"
                                        :reduce="(label) => label.value"
                                        :placeholder="$t('Choose_Status')"
                                        :options="[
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
                                        ]"
                                    ></v-select>
                                    <b-form-invalid-feedback>{{
                                        errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <b-col md="12">
                            <b-form-group :label="$t('delivered_to')">
                                <b-form-input
                                    label="delivered_to"
                                    v-model="shipment.delivered_to"
                                    :placeholder="$t('delivered_to')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <b-col md="12">
                            <b-form-group :label="$t('Adress')">
                                <textarea
                                    v-model="shipment.shipping_address"
                                    rows="4"
                                    class="form-control"
                                    :placeholder="$t('Enter_Address')"
                                ></textarea>
                            </b-form-group>
                        </b-col>

                        <b-col md="12">
                            <b-form-group
                                :label="$t('Please_provide_any_details')"
                            >
                                <textarea
                                    v-model="shipment.shipping_details"
                                    rows="4"
                                    class="form-control"
                                    :placeholder="
                                        $t('Please_provide_any_details')
                                    "
                                ></textarea>
                            </b-form-group>
                        </b-col>

                        <b-col md="12" class="mt-3">
                            <b-button
                                variant="primary"
                                type="submit"
                                :disabled="Submit_Processing_shipment"
                                >{{ $t("submit") }}</b-button
                            >
                            <div
                                v-once
                                class="typo__p"
                                v-if="Submit_Processing_shipment"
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

        <!-- //!bill with  type == 0 invoice pos-->
        <InvoicePos
            v-if="bill_type == 0"
            :invoice_pos="invoice_pos"
            :custom_bill_settings="custom_bill_settings"
            :barcodeFormat="barcodeFormat"
            :miladi_date="miladi_date"
            :hijri_date="hijri_date"
            :unique_product_identifiers="unique_product_identifiers"
            :label_other_label="label_other_label"
            :warehouse="sale_warehouse"
            @print-pos="print_pos"
        />

        <ColorFullInvoice
            v-if="bill_type == 1"
            :invoice_pos="invoice_pos"
            :custom_bill_settings="custom_bill_settings"
            :barcodeFormat="barcodeFormat"
            :miladi_date="miladi_date"
            :hijri_date="hijri_date"
            :unique_product_identifiers="unique_product_identifiers"
            :label_other_label="label_other_label"
            :headerImageURL="headerImageURL"
            :currencies="currenciesForBill"
            :footerImageURL="footerImageURL"
            :pos_settings="pos_settings"
            :warehouse="sale_warehouse"
            :saleAmountsTotal="saleAmountsTotal"
            @print-pos="print_pos"
        />

             <!-- //!english bill -->
        <EnglishBill
            v-if="bill_type == 2"
            :invoice_pos="invoice_pos"
            :custom_bill_settings="custom_bill_settings"
            :barcodeFormat="barcodeFormat"
            :miladi_date="miladi_date"
            :hijri_date="hijri_date"
            :unique_product_identifiers="unique_product_identifiers"
            :label_other_label="label_other_label"
            :headerImageURL="headerImageURL"
            :currencies="currenciesForBill"
            :pos_settings="pos_settings"
            :warehouse="sale_warehouse"
            :footerImageURL="footerImageURL"
            :saleAmountsTotal="saleAmountsTotal"
            @print-pos="print_pos"
        />

        

                <!--//!persian  bill start here -->
        <PersianBill
            v-if="bill_type == 3"
            :invoice_pos="invoice_pos"
            :custom_bill_settings="custom_bill_settings"
            :barcodeFormat="barcodeFormat"
            :miladi_date="miladi_date"
            :hijri_date="hijri_date"
            :unique_product_identifiers="unique_product_identifiers"
            :label_other_label="label_other_label"
            :headerImageURL="headerImageURL"
            :currencies="currenciesForBill"
            :footerImageURL="footerImageURL"
            :pos_settings="pos_settings"
            :warehouse="sale_warehouse"
            :saleAmountsTotal="saleAmountsTotal"
            @print-pos="print_pos"
        />


   




        <!-- //!cycle invoice-->
        <MotorCycleBill
            v-if="bill_type == 4"
            :invoice_pos="invoice_pos"
            :custom_bill_settings="custom_bill_settings"
            :barcodeFormat="barcodeFormat"
            :miladi_date="miladi_date"
            :hijri_date="hijri_date"
            :unique_product_identifiers="unique_product_identifiers"
            :label_other_label="label_other_label"
            :headerImageURL="headerImageURL"
            :pos_settings="pos_settings"
            :systemBill="systemBill"
            :saleAmountsTotal="saleAmountsTotal"
            @print-pos="print_pos"
        />

        <!--//! roshen bill start here == 5 -->
        <RoshenBill
            v-if="bill_type == 5"
            :invoice_pos="invoice_pos"
            :hijri_date="hijri_date"
            @print-pos="print_pos"
        />

        <WarehouseInvoice
            v-if="bill_warehouse_type == 1"
            :invoice_pos="invoice_pos"
            :custom_bill_settings="custom_bill_settings"
            :barcodeFormat="barcodeFormat"
            :miladi_date="miladi_date"
            :hijri_date="hijri_date"
            :unique_product_identifiers="unique_product_identifiers"
            :label_other_label="label_other_label"
            :headerImageURL="headerImageURL"
            :currencies="currenciesForBill"
            :footerImageURL="footerImageURL"
            :pos_settings="pos_settings"
            :warehouse="sale_warehouse"
            :saleAmountsTotal="saleAmountsTotal"
            @print-pos="print_pos"
        />

        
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
import InvoicePos from "../billComponents/InvoicePos.vue";
import RoshenBill from "../billComponents/RoshenBill.vue";
import EnglishBill from "../billComponents/EnglishBill.vue";
import PersianBill from "../billComponents/PersianBill.vue";
import ColorFullInvoice from "../billComponents/ColorFullInvoice.vue";
import MotorCycleBill from "../billComponents/MotorCycleBill.vue";
import DetailedOptionBill from "../billComponents/DetailedOptionBill.vue";
import { localeConfigs,styles } from "../localeConfigs.js";
import WarehouseInvoice from "../billComponents/WarehouseInvoice.vue";
import * as CONSTANTS from './../../../../store/constants.js';
import { generatePDF } from "../../../../utils/pdfGenerator.js";

export default {
    components: {
        localeConfigs:localeConfigs,
        styles:styles,
        vueEasyPrint,
        barcode: VueBarcode,
        InvoicePos,
        RoshenBill,
        EnglishBill,
        PersianBill,
        WarehouseInvoice,
        ColorFullInvoice,
        MotorCycleBill,
        DetailedOptionBill,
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
            label_other_label: [],
            custom_bill_settings: {},
            paymentProcessing: false,
            Submit_Processing_shipment: false,
            bill_type: 0,
            systemBill: {},
            unique_product_identifiers: [],
            headerImageURL: null,
            footerImageURL: null,
            isLoading: true,
            currenciesForBill: [],
            hijri_date: "",
            miladi_date: "",
            jalaali: require("jalaali-js"),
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
            sale_warehouse:{},
            accounts: [],
            balance: "",
            shipment: {},
            customerAccount: {},
            moneyAccounts: [],
            moneyAccount: {},
            note: "",
            currency: "",
            firstMoneyAccountCurrencyRate: "",
            moneyAccountIndex: "",
            payment: {
                date: new Date().toISOString().slice(0, 10),
                Ref: "",
                amount: "",
                moneyAccount: "",
                stakeholderAccount: "",
                currency_id: "",
                note: "",
                money_account_id: "",
                stakeholder_account_id: "",
            },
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
                    id:"",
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
        ...mapGetters(["currentUserPermissions", "currentUser","dateFormat"]),
        CONSTANTS() {
            return CONSTANTS;
        },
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
                    label: this.$t("Stakeholder_customer"),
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
                    field: "formattedAmount",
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
            let account = this.moneyAccounts.filter(
                (account) => account.currency_id == this.payment.currency_id
            );
            this.toCurrencyAmmount =
                (this.fromCurrencyAmmount / this.moneyAccount.rate) *
                account[0].rate;
            this.payment.montant = this.toCurrencyAmmount;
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
        },
        Selected_Account(index) {
            this.customerAccount =
                this.accounts[this.accounts.findIndex((i) => i.id === index)];
        },
        SelectPaymentExchange(index) {
            this.exchangeMoneyAccount =
                this.exchangeMoneyAccounts[
                    this.exchangeMoneyAccounts.findIndex((i) => i.id === index)
                ];

            console.log("exch", this.exchangeMoneyAccounts);
            console.log("selec", this.firstMoneyAccountCurrencyRate);

            this.fromCurrencyAmmount =
                (this.exchangeMoneyAccount.rate *
                    (this.payment.montant - this.due)) /
                this.firstMoneyAccountCurrencyRate;
        },

        //---------------------- Event Select Payment Method ------------------------------\\
        Selected_PaymentMethod(value) {
            if (value == "credit card") {
                setTimeout(() => {
                    this.loadStripe_payment();
                }, 500);
            }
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
            this.exchangeMoneyAccount = this.moneyAccount;
            this.payment.exchangeMoneyAccount_id =
                this.exchangeMoneyAccount["id"];
            this.fromCurrencyAmmount =
                (this.exchangeMoneyAccount.rate *
                    (this.payment.montant - this.due)) /
                this.firstMoneyAccountCurrencyRate;

            if (isNaN(this.payment.montant)) {
                this.payment.montant = 0;
            }
            if (this.due == this.payment.montant) {
                this.fromCurrencyAmmount = 0;
                this.payment.exchangeMoneyAccount_id = "";
            }
        },

        Submit_Payment() {
            this.$refs.Add_payment.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                }
                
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
            generatePDF({
                columns: this.columns, // Array of column definitions
                rows: this.sales,      // Array of row data
                title: this.$t("ListSales"), // Title of the PDF
                vm : this    // Current locale
            });
        },
       
        //------------------------------ Print -------------------------\\
        print_pos() {
            console.log('called print pos');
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

        //------------------------------ Print warehouse -------------------------\\
        print_warehouse() {
            var divContents =
                document.getElementById("invoice-Warehouse").innerHTML;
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
        
        //-------------------------------- Invoice POS ------------------------------\\
        Invoice_POS(id,is_invoice_warehouse=false) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);

            axios
                .get("sales_print_invoice/" + id)
                .then((response) => {
                    console.log(
                        response.data,
                        "response.data sale print invoice"
                    );
                    this.label_other_label = response.data.label_other_label;
         
                    this.invoice_pos = response.data;
                    this.systemBill = response.data.systemBill;
                    this.payments = response.data.payments;
                    this.pos_settings = response.data.pos_settings;
                    this.sale_warehouse = response.data.warehouse;
                    this.custom_bill_settings = response.data.custom_bill_settings;
                    this.totalPreviousDue = response.data.total_previous_due;
                    this.currenciesForBill = response.data.currencies;
                    this.currentDue = response.data.sale.currentDue;
                    this.unique_product_identifiers = Object.entries(  response.data.unique_product_identifiers ).map(([key, value]) => ({ key, value }));

                    console.log(response.data, "sales print invoice");
                    this.hijri_date = this.convertToHijri( response.data.sale.time );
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

                    this.saleAmountsTotal = response.data.saleAmountsTotal;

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
                                this.headerImageURL =
                                    "/images/brands/" +
                                    singleBrand.header_image;
                            } else if (response.data.systemBill.header_image) {
                                this.headerImageURL =
                                    "/images/headers/" +
                                    response.data.systemBill.header_image;
                            } else {
                                // Handle the case when header_image doesn't exist
                                this.headerImageURL = null; // or any default image URL
                            }
                        }
                    }

                    if(is_invoice_warehouse){

                        this.bill_warehouse_type = 1;
                        
                        setTimeout(() => {
                            // Complete the animation of the  progress bar.
                            NProgress.done();
                            this.$bvModal.show("Show_invoice_warehouse");
                        }, 500);

                        
                        setTimeout(() => this.print_pos(), 1000);
                    }
                    else {
                        setTimeout(() => {
                            // Complete the animation of the  progress bar.
                            NProgress.done();
                            this.$bvModal.show("Show_invoice");
                        }, 500);

                    
                        setTimeout(() => this.print_pos(), 1000);
                    }

                 
                
                })
                .catch((e) => {
                    console.log('error',e)
                
                    setTimeout(() => NProgress.done(), 500);
                });
        },

        Invoice_WhatsApp(id) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);

            axios
                .get("sales_print_invoice/" + id+"?is_pdf=true")
                .then((response) => {
                    setTimeout(() => NProgress.done(), 200);
                })
                .catch(() => {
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

            // Build the query string
            const query =
                "sales?page=" +
                page +
                "&Ref=" +
                this.Filter_Ref +
                "&date=" +
                this.Filter_date +
                "&people_id=" +
                this.Filter_Client +
                "&statut=" +
                this.Filter_status +
                "&warehouse_id=" +
                this.Filter_warehouse +
                "&payment_statut=" +
                this.Filter_Payment +
                "&shipping_status=" +
                this.Filter_shipping + // Correct line
                "&SortField=" +
                this.serverParams.sort.field +
                "&SortType=" +
                this.serverParams.sort.type +
                "&search=" +
                this.search +
                "&limit=" +
                this.limit;

            // Make the Axios request
            axios
                .get(query)
                .then((response) => {
                    console.log(response.data, "sales");
                    this.moneyAccounts = response.data.moneyAccounts;
                    this.exchangeMoneyAccounts = response.data.moneyAccounts;
                    this.sales = response.data.data;
                    this.customers = response.data.customers;
                    this.warehouses = response.data.warehouses;
                    this.totalRows = response.data.totalRows;
                    this.stripe_key = response.data.stripe_key;

                    // Complete the animation of the progress bar.
                    NProgress.done();
                    this.isLoading = false;
                })
                .catch((error) => {
                    console.error(error);
                    // Complete the animation of the progress bar.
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

        Number_Order_Payment() {
            axios
                .get("payment_sale_get_number")
                .then(({ data }) => (this.payment.Ref = data));
        },
        //----------------------------------- New Payment Sale ------------------------------\\
        New_Payment(sale) {
            NProgress.start();
            NProgress.set(0.1);
            this.reset_form_payment();
            this.EditPaiementMode = false;
            this.sale = sale;
            this.payment.date = new Date().toISOString().slice(0, 10);
            this.Get_Account();
            this.payment.montant = sale.only_due;
            this.payment.currencyCode = sale.currency;
            this.payment.currency_id = sale.currency_id;
            // added
            this.moneyAccount = this.moneyAccounts.find(
                (account) => account.currency_id === sale.currency_id
            );
            this.exchangeMoneyAccount = this.exchangeMoneyAccounts.find(
                (account) => account.currency_id === sale.currency_id
            );
            this.payment.exchangeMoneyAccount_id =
                this.exchangeMoneyAccount["id"];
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
        },
        Get_Account() {
            axios
                .get("specificPeopleAccounts/" + this.sale.people_id)
                .then((response) => {
                    this.accounts = response.data.data;
                    this.balance = response.data.balance;
                })
                .catch((response) => {});
            console.log(this.accounts);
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
            this.exchangeMoneyAccount =
                payment.exchange_account == null
                    ? payment.money_account
                    : payment.exchange_account;
            this.moneyAccount = payment.money_account;
            this.payment.exchangeMoneyAccount_id =
                payment.exchange_account == null
                    ? payment.money_account.id
                    : payment.exchange_account.id;
            this.due = this.payment.change + this.payment.montant;
            this.fromCurrencyAmmount =
                (this.exchangeMoneyAccount.rate *
                    (payment.montant - this.due)) /
                payment.money_account.rate;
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
            axios
                .post("payment", {
                    sale_id: this.sale.id,
                    record_id: this.sale.id,
                    people_id: this.sale.people_id,
                    Ref: this.sale.Ref,
                    date: this.payment.date,
                    amount: this.payment.amount,
                    note: this.note,
                    moneyAccount: this.moneyAccount,
                    currency_id: this.moneyAccount.currency_id,
                    stakeholderAccount: this.customerAccount,
                    debit_or_credit: "ReceiveMoney",
                    is_sale: true,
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
                    this.makeToast(
                        "danger",
                        this.$t("Create.TitlePayment"),
                        this.$t("Failed")
                    );
                    NProgress.done();
                });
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
                        exchangeMoneyAccount_id: this.exchangeMoneyAccount.id,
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
                    console.log(response.data.payments);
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

    tr > :nth-child(7) {
        width: 1%;
    }



    tr > :nth-child(5) {
        /* width: 38%; */
        width: 1%;
    }

    tr > :nth-child(4) {
        width: 1%;
    }

    tr > :nth-child(3) {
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
