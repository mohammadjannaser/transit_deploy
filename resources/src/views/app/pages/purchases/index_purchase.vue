<template>
    <div class="main-content">
        
        <div class="d-flex justify-content-between">
                <breadcumb :page="$t('ListPurchases')" :folder="$t('Purchases')" />

<div class="mr-5">
                <a href="https://www.youtube.com/watch?v=aLQlF5Aimck" target="_blank" v-text="$t('Tutorial')"></a>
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
                :rows="purchases"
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
                        @click="Purchase_PDF()"
                        size="sm"
                        variant="outline-success ripple m-1"
                    >
                        <i class="i-File-Copy"></i> PDF
                    </b-button>
                    <vue-excel-xlsx
                        class="btn btn-sm btn-outline-danger ripple m-1"
                        :data="purchases"
                        :columns="columns"
                        :file-name="'purchases'"
                        :file-type="'xlsx'"
                        :sheet-name="'purchases'"
                    >
                        <i class="i-File-Excel"></i> EXCEL
                    </vue-excel-xlsx>
                    <router-link
                        class="btn-sm btn btn-primary ripple btn-icon m-1"
                        v-if="
                            currentUserPermissions &&
                            currentUserPermissions.includes('Purchases_add')
                        "
                        to="/app/purchases/store"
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
                                <b-dropdown-item
                                    title="Show"
                                    :to="
                                        '/app/purchases/detail/' + props.row.id
                                    "
                                >
                                    <i
                                        class="nav-icon i-Eye font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("PurchaseDetail") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    title="Edit"
                                    v-if="
                                        currentUserPermissions.includes(
                                            'Purchases_edit'
                                        ) &&
                                        props.row.purchase_has_return == 'no'
                                    "
                                    :to="'/app/purchases/edit/' + props.row.id"
                                >
                                    <i
                                        class="nav-icon i-Pen-2 font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("EditPurchase") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    title="Purchase Return"
                                    v-if="
                                        currentUserPermissions.includes(
                                            'Purchase_Returns_add'
                                        ) &&
                                        props.row.purchase_has_return == 'no'
                                    "
                                    :to="
                                        '/app/purchases/purchase_return/' +
                                        props.row.id
                                    "
                                >
                                    <i
                                        class="nav-icon i-Back font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Purchase_Return") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    title="Purchase Return"
                                    v-if="
                                        currentUserPermissions.includes(
                                            'Purchase_Returns_add'
                                        ) &&
                                        props.row.purchase_has_return == 'yes'
                                    "
                                    :to="
                                        '/app/purchase_return/edit/' +
                                        props.row.purchasereturn_id +
                                        '/' +
                                        props.row.id
                                    "
                                >
                                    <i
                                        class="nav-icon i-Back font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Purchase_Return") }}
                                </b-dropdown-item>

                            
                                <b-dropdown-item
                                    v-if="
                                        currentUserPermissions.includes(
                                            'create_payment_purchase'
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
                                            'payment_purchases_add'
                                        )
                                    "
                                    @click="New_Shipment(props.row)"
                                >
                                    <i
                                        class="nav-icon i-Add font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("CreateShipment") }}
                                </b-dropdown-item>
                                <b-dropdown-item
                                    v-if="
                                        currentUserPermissions.includes(
                                            'payment_purchases_view'
                                        )
                                    "
                                    @click="
                                        Show_Shipments(props.row.id, props.row)
                                    "
                                >
                                    <i
                                        class="nav-icon i-Money-Bag font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("ShowShipment") }}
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
                                            'Purchases_delete'
                                        )
                                    "
                                    @click="
                                        Remove_Purchase(
                                            props.row.id,
                                            props.row.purchase_has_return
                                        )
                                    "
                                >
                                    <i
                                        class="nav-icon i-Close-Window font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("DeletePurchase") }}
                                </b-dropdown-item>
                            </b-dropdown>
                        </div>
                    </span>
                    <div v-else-if="props.column.field == 'statut'">
                        <span
                            v-if="props.row.statut == 'received'"
                            class="badge badge-outline-success"
                            >{{ $t("Received") }}</span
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
                    <div v-else-if="props.column.field == 'Ref'">
                        <router-link
                            :to="'/app/purchases/detail/' + props.row.id"
                        >
                            <span class="ul-btn__text ml-1">{{
                                props.row.Ref
                            }}</span>
                        </router-link>
                        <br />
                        <small v-if="props.row.purchase_has_return == 'yes'"
                            ><i class="text-15 text-danger i-Back"></i
                        ></small>
                    </div>
                    <div v-else-if="props.column.field == 'provider_name' && currentUserPermissions.includes('customer_profile')">
                        <router-link :to="'/app/People/Stakeholder/Profile/' + props.row.people_id">
                            <span class="ul-btn__text ml-1">{{
                                props.row.provider_name
                            }}</span>
                        </router-link>
                        <br />
                        <small v-if="props.row.purchase_has_return == 'yes'"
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

                    <!-- Supplier  -->
                    <b-col md="12">
                        <b-form-group :label="$t('Stakeholder_provider')">
                            <v-select
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Stakeholder_provider')"
                                v-model="Filter_Supplier"
                                :options="
                                    suppliers.map((suppliers) => ({
                                        label: suppliers.name,
                                        value: suppliers.id,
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
                                    { label: 'Received', value: 'received' },
                                    { label: 'Pending', value: 'pending' },
                                    { label: 'Ordered', value: 'ordered' },
                                ]"
                            ></v-select>
                        </b-form-group>
                    </b-col>



                    <b-col md="6" sm="12">
                        <b-button
                            @click="Get_Purchases(serverParams.page)"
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
                                <tr v-if="factures.length <= 0">
                                    <td colspan="5">
                                        {{ $t("NodataAvailable") }}
                                    </td>
                                </tr>
                                <tr v-for="facture in factures">
                                    <td>{{ facture.date }}</td>
                                    <td>{{ facture.Ref }}</td>
                                    <td>
                                        {{ facture.currency.code }}
                                        {{ formatNumber(facture.montant, 2) }}
                                    </td>
                                    <td>{{ facture.money_account.name }}</td>
                                    <td>
                                        <div
                                            role="group"
                                            aria-label="Basic example"
                                            class="btn-group"
                                        >
                                            <span
                                                title="Print"
                                                class="btn btn-icon btn-info btn-sm"
                                                @click="
                                                    Payment_Purchase_PDF(
                                                        facture,
                                                        facture.id
                                                    )
                                                "
                                            >
                                                <i class="i-Billing"></i>
                                            </span>
                                            <span
                                                v-if="
                                                    currentUserPermissions.includes(
                                                        'payment_purchases_edit'
                                                    )
                                                "
                                                title="Edit"
                                                class="btn btn-icon btn-success btn-sm"
                                                @click="Edit_Payment(facture)"
                                            >
                                                <i class="i-Pen-2"></i>
                                            </span>
                                            <span
                                                title="Email"
                                                class="btn btn-icon btn-primary btn-sm"
                                                @click="
                                                    EmailPayment(
                                                        facture,
                                                        purchase
                                                    )
                                                "
                                            >
                                                <i class="i-Envelope"></i>
                                            </span>
                                            <span
                                                title="SMS"
                                                class="btn btn-icon btn-secondary btn-sm"
                                                @click="
                                                    Payment_Purchase_SMS(
                                                        facture
                                                    )
                                                "
                                            >
                                                <i class="i-Speach-Bubble"></i>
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
                                                    Remove_Payment(facture.id)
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
                                    <b-form-input
                                    v-if="dateFormat === CONSTANTS.GREGORIAN"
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
                                :rules="{
                                    required: !EditPaiementMode ? true : false,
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
                                            'is-invalid': !!errors.length,
                                        }"
                                        :disabled="
                                            EditPaiementMode ? true : false
                                        "
                                        :state="
                                            errors[0]
                                                ? false
                                                : valid
                                                ? true
                                                : null
                                        "
                                        @input="SelectPayment"
                                        v-model="facture.account_id"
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
                       <b-col
                                    md="6"
                                >
                                    <validation-provider 
                                    name="Account"
                                    :rules="{
                                            required: true,
                                            regex: /^\d*\.?\d*$/,
                                        }"
                                        
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="
                                        $t('StakeholderAccount_supplier') +
                                        ' ( ' +
                                        (customerAccount?.amount ?? 0) +
                                        ' )'
                                    "                                            style="width: 100%"
                                        >
                                            <!-- Account Selector -->
                                            <v-select
                                            :class="{
                                            'is-invalid': !!errors.length,
                                        }"
                                        :disabled="
                                            EditPaiementMode ? true : false
                                        "
                                        :state="
                                            errors[0]
                                                ? false
                                                : valid
                                                ? true
                                                : null
                                        "
                                                v-model="facture.stakeholder_account_id"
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
                                        :append="
                                            currency || moneyAccount.code
                                        "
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
                                    v-model="payment.note"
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

        <!-- Modal Add shipment-->
        <validation-observer ref="Add_Shipment">
            <b-modal
                hide-footer
                size="lg"
                id="Add_Shipment"
                :title="
                    EditShipmentMode
                        ? $t('Edit Shipment')
                        : $t('Create Shipment')
                "
            >
                <b-form @submit.prevent="Submit_Shipment">
                    <b-row>
                        <!-- date -->
                        <b-col lg="6" md="12" sm="12">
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
                                        v-model="shipmentData.date"
                                        type="date"
                                    ></b-form-input>
                                     <!-- Hijri-Shamsi Date Picker -->
                                     <shamsi-date-picker
                                                v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                                mode="single"
                                                :column="1"
                                                v-model="shipmentData.date"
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
                        <b-col lg="6" md="12" sm="12">
                            <validation-provider
                                name="Money Account"
                                :rules="{
                                    required: !EditShipmentMode ? true : false,
                                }"
                            >
                                <b-form-group
                                    slot-scope="{ valid, errors }"
                                    :label="$t('Money Account')"
                                >
                                    <v-select
                                        :class="{
                                            'is-invalid': !!errors.length,
                                        }"
                                        :disabled="
                                            EditShipmentMode ? true : false
                                        "
                                        :state="
                                            errors[0]
                                                ? false
                                                : valid
                                                ? true
                                                : null
                                        "
                                        v-model="shipmentData.moneyAccount"
                                        :options="
                                            moneyAccounts.map((account) => ({
                                                label: account.name,
                                                value: account.id,
                                            }))
                                        "
                                        @input="
                                            Selected_PaymentMethod_Shippment
                                        "
                                        :reduce="(label) => label.value"
                                        :placeholder="$t('PleaseSelect')"
                                    ></v-select>

                                    <b-form-invalid-feedback>{{
                                        errors[0]
                                    }}</b-form-invalid-feedback>
                                </b-form-group>
                            </validation-provider>
                            <!-- :options="[
                                  { label: 'Cash', value: 'Cash' },
                                  {
                                      label: 'credit card',
                                      value: 'credit card',
                                  },
                                  { label: 'TPE', value: 'tpe' },
                                  {
                                      label: 'cheque',
                                      value: 'cheque',
                                  },
                                  {
                                      label: 'Western Union',
                                      value: 'Western Union',
                                  },
                                  {
                                      label: 'bank transfer',
                                      value: 'bank transfer',
                                  },
                                  { label: 'other', value: 'other' },
                              ]" -->
                        </b-col>
                        <!-- Paying Amount  -->
                        <b-col lg="12" md="12" sm="12">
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
                                        :append="shipmentData.currency"
                                    >
                                        <b-form-input
                                            @keyup="
                                                Verified_paidAmount(
                                                    shipmentData.amount
                                                )
                                            "
                                            label="Amount"
                                            :placeholder="$t('Amount')"
                                            v-model.number="shipmentData.amount"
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
                            <b-form-group :label="$t('Description')">
                                <b-form-textarea
                                    id="textarea"
                                    v-model="shipmentData.description"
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
        <!-- Modal Show Shipment-->
        <b-modal
            hide-footer
            size="lg"
            id="Show_Shipment"
            :title="$t('ShowShipment')"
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
                                    <!-- <th scope="col">{{ $t("Reference") }}</th> -->
                                    <th scope="col">{{ $t("Amount") }}</th>
                                    <th scope="col">{{ $t("PayeBy") }}</th>
                                    <th scope="col">{{ $t("Action") }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="shipments.length <= 0">
                                    <td colspan="5">
                                        {{ $t("NodataAvailable") }}
                                    </td>
                                </tr>
                                <tr v-for="shipment in shipments">
                                    <td>{{ shipment.formatedDate }}</td>
                                    <!-- <td>{{ shipment?.reference }}</td> -->
                                    <td>
                                        {{ shipment.amount }}
                                        {{ shipment.currency }}
                                    </td>
                                    <td>{{ shipment.moneyAccount.name }}</td>

                                    <td>
                                        <div
                                            role="group"
                                            aria-label="Basic example"
                                            class="btn-group"
                                        >
                                            <!-- <span
                                                title="Print"
                                                class="btn btn-icon btn-info btn-sm"
                                                @click="
                                                    shipment_Purchase_PDF(
                                                        shipment,
                                                        shipment.id
                                                    )
                                                "
                                            > -->
                                                <!-- <i class="i-Billing"></i>
                                            </span> -->
                                            <span
                                                v-if="
                                                    currentUserPermissions.includes(
                                                        'payment_purchases_edit'
                                                    )
                                                "
                                                title="Edit"
                                                class="btn btn-icon btn-success btn-sm"
                                                @click="Edit_Shipment(shipment)"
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
                                                    Remove_Shipment(shipment.id)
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
    </div>
</template>

<script>
import { mapActions, mapGetters } from "vuex";
import NProgress from "nprogress";
import jsPDF from "jspdf";
import "jspdf-autotable";
import font from "./../BNAZANIN-normal.js";
import fontt from "./../Calibri Regular-normal.js";
import { localeConfigs,styles } from "../localeConfigs.js";
import * as CONSTANTS from './../../../../store/constants.js';;
export default {
    metaInfo: {
        title: "Purchases",
    },

    data() {
        return {
            localeConfigs:localeConfigs,
            styles:styles,
            paymentProcessing: false,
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
            search: "",
            totalRows: "",
            showDropdown: false,
            EditPaiementMode: false,
            EditShipmentMode: false,
            Filter_Supplier: "",
            Filter_status: "",
            Filter_Payment: "",
            Filter_warehouse: "",
            Filter_Ref: "",
            Filter_date: "",
            Purchase_id: "",
            suppliers: [],
            accounts: [],
            balance: "",

            exchangeMoneyAccounts: [],
            exchangeMoneyAccount: {},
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

            warehouses: [],
            details: [],
            baseCurrency: {},
            purchases: [],
            fromCurrencyAmmount: 0,
            toCurrencyAmmount: 0,
            purchase: {},
            moneyAccounts: [],
            moneyAccount: {},
            factures: [],
            facture: {},
            shipments: [],
            purchase_due: "",
            due: 0,
            customerAccount: {},
            
            payment: {
                date: new Date().toISOString().slice(0, 10),
                Ref:"",
                amount: "",
                moneyAccount: "",
                stakeholderAccount: "",
                currency_id: "",
                note:"",
            },
            shipmentData: {
                purchase: "",
                date: "",
                amount: "",
                moneyAccount: "",
                description: "",
            },
            limit: "10",
            email: {
                to: "",
                subject: "",
                message: "",
                client_name: "",
                purchase_Ref: "",
            },
            emailPayment: {
                id: "",
                to: "",
                subject: "",
                message: "",
                client_name: "",
                Ref: "",
            },
            paymentCurrency: "",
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
                    label: this.$t("Stakeholder_provider"),
                    field: "provider_name",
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
                    // type: "decimal",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                
                {
                    label: this.$t("TotalShipment"),
                    field: "totalShipment",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("CustomBillNumber"),
                    field: "custom_bill_number",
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
    },

    methods: {
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },
        SelectPayment(index) {
            this.moneyAccount =
                this.moneyAccounts[
                    this.moneyAccounts.findIndex((i) => i.id === index)
                ];
        },
        // SelectPaymentExchange(index) {
        //     this.exchangeMoneyAccount =
        //         this.exchangeMoneyAccounts[
        //             this.exchangeMoneyAccounts.findIndex((i) => i.id === index)
        //         ];

          
        //     this.fromCurrencyAmmount =
        //         (this.exchangeMoneyAccount.rate *
        //             (this.payment.amount )) /
        //         this.firstMoneyAccountCurrencyRate;
        // },

        Selected_PaymentMethod(index) {
            this.moneyAccount =
                this.moneyAccounts[
                    this.moneyAccounts.findIndex((i) => i.id === index)
                ];
        },

        Selected_PaymentMethod_Shippment(index) {
            this.moneyAccount =
                this.moneyAccounts[
                    this.moneyAccounts.findIndex((i) => i.id === index)
                ];
            this.shipmentData.currency =
                this.moneyAccounts[
                    this.moneyAccounts.findIndex((i) => i.id === index)
                ].code;
        },

        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.Get_Purchases(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.Get_Purchases(1);
            }
        },

        //---- Event Select Rows
        selectionChanged({ selectedRows }) {
            this.selectedIds = [];
            selectedRows.forEach((row, index) => {
                this.selectedIds.push(row.id);
            });
        },

        //---- Event on Sort Change
        onSortChange(params) {
            let field = "";
            if (params[0].field == "provider_name") {
                field = "provider_id";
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
            this.Get_Purchases(this.serverParams.page);
        },

        onSearch(value) {
            this.search = value.searchTerm;
            this.Get_Purchases(this.serverParams.page);
        },

        //------ Validate Form Submit_Payment
        Submit_Payment() {
            this.$refs.Add_payment.validate().then((success) => {
                if (!success) {
                    return;
                } else if (!this.EditPaiementMode) {
                    this.Create_Payment();
                } else {
                    this.Update_Payment();
                }
            });
        },

        //---------- keyup paid Amount

        Verified_paidAmount() {
            this.exchangeMoneyAccount = this.moneyAccount;
            this.facture.exchangeMoneyAccount_id =
                this.exchangeMoneyAccount["id"];
            this.fromCurrencyAmmount =
                (this.exchangeMoneyAccount.rate *
                    (this.facture.montant - this.due)) /
                this.firstMoneyAccountCurrencyRate;

            // }
            if (isNaN(this.facture.montant)) {
                this.facture.montant = 0;
            }
            if (this.due == this.facture.montant) {
                this.fromCurrencyAmmount = 0;
                this.facture.exchangeMoneyAccount_id = "";
            }
        },

        //---------- keyup Received Amount

        Verified_Received_Amount() {
            if (isNaN(this.facture.received_amount)) {
                this.facture.received_amount = 0;
            }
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
            this.Filter_Supplier = "";
            this.Filter_status = "";
            this.Filter_Payment = "";
            this.Filter_Ref = "";
            this.Filter_date = "";
            this.Filter_warehouse = "";
            this.Get_Purchases(this.serverParams.page);
        },

        //-------------------------------------- Products PDF ------------------------------\\
        Purchase_PDF() {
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
                    label: this.$t("Stakeholder_provider"),
                    field: "provider_name",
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
                    this.$t("ListPurchases"),
                    pdf.internal.pageSize.width - 14,
                    10,
                    { align: "right" }
                ); // Align text to the right and position above the table
            } else {
                // For English (LTR)
                pdf.setFont("Calibri Regular", "normal");
                pdf.setFontSize(14); // Set desired font size for English
                pdf.text(this.$t("ListPurchases"), 5, 10, { align: "left" }); // Align text to the left and position above the table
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
                body: self.purchases.map((row) =>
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
            pdf.save("Purchase_List.pdf");
        },
        //--------------------------- Invoice Purchase -------------------------------\\
        Invoice_PDF(purchase, id) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);

            axios
                .get("purchase_pdf/" + id, {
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
                        "Purchase-" + purchase.Ref + ".pdf"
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
        Selected_Account(index) {
            this.customerAccount =
                this.accounts[this.accounts.findIndex((i) => i.id === index)];
          
        },
        //------------------------------ Payment Purchase -------------------------------\\
        Payment_Purchase_PDF(facture, id) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);

            axios
                .get("payment_purchase_pdf/" + id, {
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
                        "Payment-" + facture.Ref + ".pdf"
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
            if (this.Filter_Supplier === null) {
                this.Filter_Supplier = "";
            } else if (this.Filter_warehouse === null) {
                this.Filter_warehouse = "";
            } else if (this.Filter_status === null) {
                this.Filter_status = "";
            } else if (this.Filter_Payment === null) {
                this.Filter_Payment = "";
            }
        },

        //------------------------------------------------ Get All Purchases -------------------------------\\
        Get_Purchases(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.setToStrings();
            axios
                .get(
                    "purchases?page=" +
                        page +
                        "&Ref=" +
                        this.Filter_Ref +
                        "&date=" +
                        this.Filter_date +
                        "&people_id=" +
                        this.Filter_Supplier +
                        "&statut=" +
                        this.Filter_status +
                        "&warehouse_id=" +
                        this.Filter_warehouse +
                        "&payment_statut=" +
                        this.Filter_Payment +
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
                    console.log(response.data);
                    this.moneyAccounts = response.data.moneyAccounts;
                    this.exchangeMoneyAccounts = response.data.moneyAccounts;
                    this.purchases = response.data.data;
                    this.suppliers = response.data.suppliers;
                    this.warehouses = response.data.warehouses;
                    this.totalRows = response.data.totalRows;
                    this.baseCurrency = response.data.baseCurrency;

                    // Complete the animation of theprogress bar.
                    NProgress.done();
                    this.isLoading = false;
                })
                .catch((response) => {
                    // Complete the animation of theprogress bar.
                    NProgress.done();
                    this.isLoading = false;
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

        //------------------------------- Remove Purchase -------------------------\\

        Remove_Purchase(id, purchase_has_return) {
            if (purchase_has_return == "yes") {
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
                            .delete("purchases/" + id)
                            .then(() => {
                                this.$swal(
                                    this.$t("Delete.Deleted"),
                                    this.$t("Delete.PurchaseDeleted"),
                                    "success"
                                );
                                Fire.$emit("Delete_Purchase");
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

        //---- Delete purchases by selection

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
                        .post("purchases_delete_by_selection", {
                            selectedIds: this.selectedIds,
                        })
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.PurchaseDeleted"),
                                "success"
                            );

                            Fire.$emit("Delete_Purchase");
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

        //---------SMS notification
        Payment_Purchase_SMS(facture) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .post("payment_purchase_send_sms", {
                    id: facture.id,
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

        //--------------------------------------------- Send Purchase to Email -------------------------------\\

        EmailPayment(facture, purchase) {
            this.emailPayment.id = facture.id;
            this.emailPayment.to = purchase.provider_email;
            this.emailPayment.Ref = facture.Ref;
            this.emailPayment.supplier_name = purchase.provider_name;
            this.Send_Email_Payment();
        },

        Send_Email_Payment() {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .post("payment_purchase_send_email", {
                    id: this.emailPayment.id,
                    to: this.emailPayment.to,
                    supplier_name: this.emailPayment.supplier_name,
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

        //---------------------------------------------------- Purchase Email -------------------------------\\
        // Purchase_Email(purchase) {
        //     this.email.to = purchase.provider_email;
        //     this.email.purchase_Ref = purchase.Ref;
        //     this.email.supplier_name = purchase.provider_name;
        //     this.Send_Email(purchase.id);
        // },

        //--------------------------------------------- Send Purchase to Email -------------------------------\\
        // Send_Email(id) {
        //     // Start the progress bar.
        //     NProgress.start();
        //     NProgress.set(0.1);
        //     axios
        //         .post("purchase_send_email", {
        //             id: id,
        //             to: this.email.to,
        //             supplier_name: this.email.supplier_name,
        //             Ref: this.email.purchase_Ref,
        //         })
        //         .then((response) => {
        //             // Complete the animation of the  progress bar.
        //             setTimeout(() => NProgress.done(), 500);
        //             this.makeToast(
        //                 "success",
        //                 this.$t("Send.TitleEmail"),
        //                 this.$t("Success")
        //             );
        //         })
        //         .catch((error) => {
        //             // Complete the animation of the  progress bar.
        //             setTimeout(() => NProgress.done(), 500);
        //             this.makeToast(
        //                 "danger",
        //                 this.$t("SMTPIncorrect"),
        //                 this.$t("Failed")
        //             );
        //         });
        // },

        //----------------------------------------------------- Add Payment to Purchase -------------------------------\\
        New_Payment(purchase) {
            if (purchase.payment_status == "paid") {
                this.makeToast(
                    "warning",
                    this.$t("PaymentComplete"),
                    this.$t("Warning")
                );
            } else {
                // Start the progress bar.
                NProgress.start();
                NProgress.set(0.1);
                this.reset_form_payment();
                this.EditPaiementMode = false;
                this.purchase = purchase;

                this.facture.date = new Date().toISOString().slice(0, 10);
                this.Get_Account();
                this.facture.montant = 0;
                this.facture.Reglement = "Cash";
                this.facture.currency_id = purchase.currency_id;
                // added
                this.moneyAccount = this.moneyAccounts.find(
                    (account) => account.currency_id === purchase.currency_id
                );
                this.exchangeMoneyAccount = this.exchangeMoneyAccounts.find(
                    (account) => account.currency_id === purchase.currency_id
                );
                this.facture.exchangeMoneyAccount_id =
                    this.exchangeMoneyAccount["id"];
                this.facture.account_id = this.moneyAccount["id"];
                this.currency = this.moneyAccount["code"];
                this.firstMoneyAccountCurrencyRate = this.moneyAccount["rate"];
                //  ------------------------
                this.facture.received_amount = purchase.only_due;
                this.facture.origin_payment = purchase.only_due;
                this.due = parseFloat(this.purchase.only_due);
                this.facture.currency = purchase.currency;
                console.log(purchase);
                setTimeout(() => {
                    // Complete the animation of the  progress bar.
                    NProgress.done();
                    this.$bvModal.show("Add_Payment");
                }, 500);
            }
        },

        Get_Account() {
            axios
                .get("specificPeopleAccounts/" + this.purchase.people_id)
                .then((response) => {
                    this.accounts = response.data.data;
                    this.balance = response.data.balance;
                })
                .catch((response) => {});
            console.log(this.accounts);
        },
        //------------------------------------------------ Edit Pyament -------------------------------\\
        Edit_Payment(facture) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.reset_form_payment();

            this.facture.id = facture.id;
            this.facture.Ref = facture.Ref;
            this.facture.Reglement = facture.Reglement;
            this.facture.date = facture.date;
            this.facture.change = facture.change;

            this.facture.montant = facture.montant;
            this.facture.received_amount = parseFloat(
                facture.montant + facture.change
            ).toFixed(2);
            //added
            this.facture.currencyCode = facture.currency.code;
            this.facture.account_id = facture.money_account.id;
            this.exchangeMoneyAccount =
                facture.exchange_account == null
                    ? facture.money_account
                    : facture.exchange_account;
            this.moneyAccount = facture.money_account;
            this.facture.exchangeMoneyAccount_id =
                facture.exchange_account == null
                    ? facture.money_account.id
                    : facture.exchange_account.id;
            this.due = this.facture.change + this.facture.montant;
            this.fromCurrencyAmmount =
                (this.exchangeMoneyAccount.rate *
                    (facture.montant - this.due)) /
                facture.money_account.rate;
            this.firstMoneyAccountCurrencyRate = facture.money_account.rate;

            //---------------------
            this.facture.notes = facture.notes;
            this.EditPaiementMode = true;
            setTimeout(() => {
                // Complete the animation of the  progress bar.
                NProgress.done();
                this.$bvModal.show("Add_Payment");
            }, 500);
        },

        //--------------------------------- Show All Payments by Purchase -------------------------------\\
        Show_Payments(id, purchase) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.reset_form_payment();
            this.Purchase_id = id;
            this.purchase = purchase;
            this.Get_Payments(id);
        },

        reset_form_payment() {
            this.facture = {
                id: "",
                purchase_id: "",
                date: "",
                Ref: "",
                montant: "",
                received_amount: "",
                Reglement: "",
                notes: "",
            };
        },

        //---------------------------------------- Create Payment --------------------------------------\\
        Create_Payment() {
            this.paymentProcessing = true;
            NProgress.start();
            NProgress.set(0.1);
            axios
                .post("payment", {
                    purchase_id: this.purchase.id,
                    record_id: this.purchase.id,
                    people_id: this.purchase.people_id,
                    Ref: this.purchase.Ref,
                    date: this.payment.date,
                    amount:this.payment.amount,
                    note: this.payment.note,
                    moneyAccount:this.moneyAccount,
                    currency_id:this.moneyAccount.currency_id,
                    stakeholderAccount:this.customerAccount,
                    debit_or_credit:"PayMoney",
                    is_purchase:true
                })
                .then((response) => {
                    this.paymentProcessing = false;
                    Fire.$emit("Create_Facture_purchase");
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
        },

        //------------------------------------------- Update Payment -------------------------------\\
        Update_Payment() {
            this.paymentProcessing = true;
            NProgress.start();
            NProgress.set(0.1);

            axios
                .put("payment_purchase/" + this.facture.id, {
                    purchase_id: this.purchase.id,
                    date: this.facture.date,
                    montant: parseFloat(this.facture.montant).toFixed(2),
                    received_amount: parseFloat(
                        this.facture.received_amount
                    ).toFixed(2),
                    Reglement: this.facture.Reglement,
                    // added
                    change: parseFloat(this.due - this.facture.montant).toFixed(
                        2
                    ),
                    exchangeAmount: this.fromCurrencyAmmount,
                    exchangeMoneyAccount_id: this.exchangeMoneyAccount.id,

                    account: this.moneyAccount,

                    // ------
                    change: parseFloat(
                        this.facture.received_amount - this.facture.montant
                    ).toFixed(2),
                    notes: this.facture.notes,
                })
                .then((response) => {
                    this.paymentProcessing = false;
                    Fire.$emit("Update_Facture_purchase");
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
        },

        //------------------------------------ Remove Payment -------------------------------\\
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
                        .delete("payment_purchase/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.PaymentDeleted"),
                                "success"
                            );
                            Fire.$emit("Delete_Facture_purchase");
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

        //----------------------------------------- Get All Payments  -------------------------------\\
        Get_Payments(id) {
            axios
                .get("get_payments_by_purchase/" + id)
                .then((response) => {
                    this.factures = response.data.payments;
                    this.purchase_due = response.data.due;
                    this.paymentCurrency = response.data.currency;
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

        // shippment
        //----------------------------------------------------- Add Shipment to Purchase -------------------------------\\
        New_Shipment(purchase) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.reset_form_Shipment();
            this.EditShipmentMode = false;
            this.purchase = purchase;

            this.shipmentData.date = new Date().toISOString().slice(0, 10);
            this.shipmentData.amount = null;
            this.shipmentData.moneyAccount = null;
            this.shipmentData.currency = purchase.currency;

            setTimeout(() => {
                // Complete the animation of the  progress bar.
                NProgress.done();
                this.$bvModal.show("Add_Shipment");
            }, 500);
        },
        //------------------------------------------------ Edit Pyament -------------------------------\\
        Edit_Shipment(facture) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.reset_form_Shipment();

            this.shipmentData.id = facture.id;
            this.shipmentData.purchase = facture.purchase;
            // this.shipmentData.reference = facture.reference;
            this.shipmentData.currency = facture.currency;
            this.shipmentData.date = facture.date;
            this.shipmentData.moneyAccount = facture.moneyAccount.id;
            this.shipmentData.description = facture.description;
            this.shipmentData.amount = facture.amount;

            this.EditShipmentMode = true;
            setTimeout(() => {
                // Complete the animation of the  progress bar.
                NProgress.done();
                this.$bvModal.show("Add_Shipment");
            }, 500);
        },

        //--------------------------------- Show All Payments by Purchase -------------------------------\\
        Show_Shipments(id, purchase) {
            // Start the progress bar.
            console.log(purchase);
            NProgress.start();
            NProgress.set(0.1);
            this.reset_form_Shipment();
            this.Purchase_id = id;
            this.purchase = purchase;
            this.Get_Shipments(id);
        },

        reset_form_Shipment() {
            this.shipmentData = {
                purchase: "",
                moneyAccount: "",
                date: "",
                amount: "",
                description: "",
            };
        },

        //---------------------------------------- Create Payment --------------------------------------\\
        Create_Shipment() {
            this.shipmentProcessing = true;
            NProgress.start();
            NProgress.set(0.1);
            axios
                .post("shipmentCosts", {
                    purchase: this.purchase.id,
                    warehouse: this.purchase.warehouse_id,
                    date: this.shipmentData.date,
                    amount: parseFloat(this.shipmentData.amount).toFixed(2),
                    moneyAccount: this.shipmentData.moneyAccount,
                    description: this.shipmentData.description,
                })
                .then((response) => {
                    this.paymentProcessing = false;
                    Fire.$emit("Create_Facture_purchase");
                    console.log(this.shipmentData);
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
        },

        //------------------------------------------- Update Payment -------------------------------\\
        Update_Shipment() {
            this.shipmentProcessing = true;
            NProgress.start();
            NProgress.set(0.1);

            console.log(this.shipmentData);

            axios
                .put("shipmentCosts/" + this.shipmentData.id, {
                    purchase: this.purchase.id,
                    date: this.shipmentData.date,
                    amount: parseFloat(this.shipmentData.amount).toFixed(2),
                    moneyAccount: this.shipmentData.moneyAccount,
                    description: this.shipmentData.description,
                })
                .then((response) => {
                    this.shipmentProcessing = false;
                    Fire.$emit("Update_Facture_shipment");
                    this.makeToast(
                        "success",
                        this.$t("Shipment Successfuly Updated"),
                        this.$t("Success")
                    );
                })
                .catch((error) => {
                    this.shipmentProcessing = false;
                    NProgress.done();
                });
        },

        //------------------------------------ Remove Payment -------------------------------\\
        Remove_Shipment(id) {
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
                        .delete("shipmentCosts/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.PaymentDeleted"),
                                "success"
                            );
                            Fire.$emit("Delete_Facture_Shipments");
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

        //----------------------------------------- Get All Payments  -------------------------------\\
        Get_Shipments(id) {
            axios
                .get("purchaseShipmentCosts/" + id)
                .then((response) => {
                    this.shipments = response.data.data;
                    setTimeout(() => {
                        // Complete the animation of the  progress bar.
                        NProgress.done();
                        this.$bvModal.show("Show_Shipment");
                    }, 500);
                })
                .catch(() => {
                    // Complete the animation of the  progress bar.
                    setTimeout(() => NProgress.done(), 500);
                });
        },

        //------ Validate Form Submit_Shipment
        Submit_Shipment() {
            this.$refs.Add_Shipment.validate().then((success) => {
                if (!success) {
                    return;
                } else if (!this.EditShipmentMode) {
                    this.Create_Shipment();
                } else {
                    this.Update_Shipment();
                }
            });
        },
    },

    //-----------------------------Created function-------------------
    created: function () {
        this.Get_Purchases(1);

        Fire.$on("Delete_Purchase", () => {
            setTimeout(() => {
                this.Get_Purchases(this.serverParams.page);
                // Complete the animation of the  progress bar.
                NProgress.done();
            }, 800);
        });

        Fire.$on("Create_Facture_purchase", () => {
            setTimeout(() => {
                this.Get_Purchases(this.serverParams.page);
                // Complete the animation of the  progress bar.
                NProgress.done();
                this.$bvModal.hide("Add_Payment");
            }, 800);
        });

        Fire.$on("Update_Facture_purchase", () => {
            setTimeout(() => {
                this.Get_Payments(this.purchase.id);
                this.Get_Purchases(this.serverParams.page);
                // Complete the animation of the  progress bar.
                NProgress.done();
                this.$bvModal.hide("Add_Payment");
            }, 800);
        });

        Fire.$on("Delete_Facture_purchase", () => {
            setTimeout(() => {
                this.Get_Payments(this.purchase.id);
                this.Get_Purchases(this.serverParams.page);
                // Complete the animation of the  progress bar.
                NProgress.done();
            }, 800);
        });

        Fire.$on("Create_Facture_purchase", () => {
            setTimeout(() => {
                this.Get_Purchases(this.serverParams.page);
                // Complete the animation of the  progress bar.
                NProgress.done();
                this.$bvModal.hide("Add_Shipment");
            }, 800);
        });

        Fire.$on("Update_Facture_shipment", () => {
            setTimeout(() => {
                this.Get_Shipments(this.purchase.id);
                // Complete the animation of the  progress bar.
                NProgress.done();
                this.$bvModal.hide("Add_Shipment");
            }, 800);
        });

        Fire.$on("Delete_Facture_Shipments", () => {
            setTimeout(() => {
                this.Get_Shipments(this.purchase.id);
                this.Get_Purchases(this.serverParams.page);
                // Complete the animation of the  progress bar.
                NProgress.done();
            }, 800);
        });
    },
};
</script>
