<template>
    <div class="main-content">
        <breadcumb :page="$t('Owner')" :folder="$t('CashFlow')" />

        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>
        <div class="d-flex mb-5" v-if="!isLoading">
            <!-- :reduce="label => label.value" -->
            <v-select
                :placeholder="$t('Choose_Owners')"
                v-model="Filter_Name"
                style="min-width: 250px"
                @input="Selected_Owner"
                :options="
                    Owners.map((owner) => ({
                        label: owner.name,
                        value: owner.name,
                    }))
                "
                :reduce="(owner) => owner.value"
                aria-describedby="currency-feedback"
            ></v-select>
            <div class="ml-3" v-if="!isLoading">
                <date-range-picker
                    v-model="dateRange"
                    :startDate="startDate"
                    :endDate="endDate"
                    @update="Submit_filter_dateRange"
                    :locale-data="locale"
                >
                    <template v-slot:input="picker" style="min-width: 350px">
                        {{ picker.startDate.toJSON().slice(0, 10) }} -
                        {{ picker.endDate.toJSON().slice(0, 10) }}
                    </template>
                </date-range-picker>
            </div>
        </div>
        <b-card class="wrapper" v-if="!isLoading">
            <vue-good-table
                mode="remote"
                :columns="columns"
                :totalRows="totalRows"
                :rows="Owners"
                @on-page-change="onPageChange"
                @on-per-page-change="onPerPageChange"
                @on-sort-change="onSortChange"
                @on-search="onSearch"
                :search-options="{
                    enabled: true,
                    placeholder: 'search table',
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
                styleClass="table-hover tableOne vgt-table"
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
                    <!-- <b-button
                        variant="outline-info ripple m-1"
                        size="sm"
                        v-b-toggle.sidebar-right
                    >
                        <i class="i-Filter-2"></i>
                        {{ $t("Filter") }}
                    </b-button> -->
                    <b-button
                        @click="New_Owner()"
                        class="btn-rounded"
                        variant="btn btn-primary btn-icon m-1"
                        v-if="
                            currentUserPermissions &&
                            currentUserPermissions.includes('Owners_add')
                        "
                    >
                        <i class="i-Add"></i>
                        {{ $t("Add") }}
                    </b-button>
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
                                <b-dropdown-item
                                    v-if="
                                        currentUserPermissions &&
                                        currentUserPermissions.includes(
                                            'Owners_add'
                                        )
                                    "
                                    @click="New_OwnerPickup(props.row.id)"
                                >
                                    <i
                                        class="i-Add nav-icon font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Create_OwnerPickup") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    v-if="
                                        currentUserPermissions &&
                                        currentUserPermissions.includes(
                                            'Owners_view'
                                        )
                                    "
                                    :to="
                                        '/app/cashflow/showOwnerPickup/' +
                                        props.row.id
                                    "
                                >
                                    <i
                                        class="nav-icon i-Eye font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Show_Owner_Pickups") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    v-if="
                                        currentUserPermissions &&
                                        currentUserPermissions.includes(
                                            'Owners_edit'
                                        )
                                    "
                                    @click="Edit_Owner(props.row)"
                                >
                                    <i
                                        class="nav-icon i-Edit font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Edit_Owner") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    title="Delete"
                                    v-if="
                                        currentUserPermissions.includes(
                                            'Owners_delete'
                                        )
                                    "
                                    @click="Remove_Owner(props.row.id)"
                                >
                                    <i
                                        class="nav-icon i-Close-Window font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Delete_Owner") }}
                                </b-dropdown-item>
                            </b-dropdown>
                        </div>
                    </span>
                </template>
            </vue-good-table>
        </b-card>

        <!-- create owner -->
        <validation-observer ref="create_owner">
            <b-modal
                hide-footer
                size="lg"
                id="New_Owner"
                :title="editmode ? $t('Edit') : $t('Add')"
            >
                <b-form @submit.prevent="Submit_Owner">
                    <b-row>
                        <!--  Owner  name-->
                        <b-col md="12">
                            <validation-provider
                                name="Owner Name"
                                :rules="{ required: true, min: 3 }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('OwnerName') + ' ' + '*'"
                                >
                                    <b-form-input
                                        :placeholder="$t('Enter_Owner_name')"
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="Name-feedback"
                                        label="Name"
                                        v-model="owner.name"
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
        <!-- owner pick up modal -->
        <validation-observer ref="create_account">
            <b-modal
                hide-footer
                size="lg"
                id="New_OwnerPickup"
                :title="$t('Add')"
            >
                <b-form @submit.prevent="Submit_OwnerPickup">
                    <b-row>
                        <!-- date  -->
                        <b-col md="12">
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
                                        v-model="OwnerPickup.date"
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

                        <!-- account -->
                        <b-col md="6">
                            <!-- <b-col md="6"> -->
                            <validation-provider
                                name="Amount"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <!-- currencies[account.currency ?? 0].code -->
                                <b-form-group :label="$t('Amount') + ' ' + '*'">
                                    <b-input-group
                                        :append="OwnerPickup.currency"
                                    >
                                        <!-- moneyAccounts[OwnerPickup.account_id].currency -->
                                        <!-- currencies[currentCurrencyIndex]
                                        .code -->
                                        <b-form-input
                                            :placeholder="$t('Enter_Amount')"
                                            :state="
                                                getValidationState(
                                                    validationContext
                                                )
                                            "
                                            aria-describedby="amount-feedback"
                                            label="Amount"
                                            v-model="OwnerPickup.amount"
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
                                name="MoneyAccount"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('MoneyAccount') + ' ' + '*'"
                                >
                                    <!-- :disabled="editmode ? true : false" -->
                                    <!-- :reduce="label => label.value" -->
                                    <v-select
                                        v-model="OwnerPickup.account_id"
                                        :options="
                                            moneyAccounts.map((accountObj) => ({
                                                label: accountObj.name,
                                                value: accountObj.id,
                                            }))
                                        "
                                        :reduce="
                                            (accountObj) => accountObj.value
                                        "
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        @input="handleChangeCurrency"
                                        :placeholder="$t('Choose_MoneyAccount')"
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

                        <!-- Details -->
                        <b-col md="12" sm="12">
                            <validation-provider
                                name="Details"
                                :rules="{ required: false }"
                            >
                                <b-form-group
                                    slot-scope="{ valid, errors }"
                                    :label="$t('Details')"
                                >
                                    <textarea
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
                                        v-model="OwnerPickup.notes"
                                        rows="4"
                                        class="form-control"
                                        :placeholder="$t('Afewwords')"
                                    ></textarea>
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
        <!-- Multiple filters -->
        <b-sidebar
            id="sidebar-right"
            :title="$t('Filter')"
            bg-variant="white"
            right
            shadow
        >
            <div class="px-3 py-2">
                <b-row>
                    <!--  OwnerPickup  name-->
                    <b-col md="12">
                        <validation-provider
                            name="Currency"
                            v-slot="validationContext"
                        >
                            <b-form-group :label="$t('Owner')">
                                <!-- :reduce="label => label.value" -->
                                <v-select
                                    :placeholder="$t('Choose_Owners')"
                                    v-model="Filter_Name"
                                    :options="
                                        Owners.map((owner) => ({
                                            label: owner.name,
                                            value: owner.name,
                                        }))
                                    "
                                    :reduce="(owner) => owner.value"
                                    aria-describedby="currency-feedback"
                                ></v-select>
                                <!-- @input="" -->
                                <b-form-invalid-feedback
                                    id="currency-feedback"
                                    >{{
                                        validationContext.errors[0]
                                    }}</b-form-invalid-feedback
                                >
                            </b-form-group>
                        </validation-provider>
                    </b-col>
                    <!-- date  -->
                    <b-col md="12">
                        <b-form-group :label="$t('date')">
                            <date-range-picker
                                v-model="dateRange"
                                :startDate="startDate"
                                :endDate="endDate"
                                @update="Submit_filter_dateRange"
                                :locale-data="locale"
                            >
                                <template
                                    v-slot:input="picker"
                                    style="min-width: 350px"
                                >
                                    {{ picker.startDate.toJSON().slice(0, 10) }}
                                    -
                                    {{ picker.endDate.toJSON().slice(0, 10) }}
                                </template>
                            </date-range-picker>
                        </b-form-group>
                    </b-col>

                    <b-col md="6" sm="12">
                        <b-button
                            @click="Get_Owners(serverParams.page)"
                            variant="primary m-1"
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
                            variant="danger m-1"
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
import { mapGetters } from "vuex";
import NProgress from "nprogress";
import DateRangePicker from "vue2-daterange-picker";
//you need to import the CSS manually
import "vue2-daterange-picker/dist/vue2-daterange-picker.css";
import moment from "moment";
export default {
    metaInfo: {
        title: "Owner",
    },
    components: { DateRangePicker },

    data() {
        return {
            isLoading: true,
            SubmitProcessing: false,
            serverParams: {
                columnFilters: {},
                sort: {
                    field: "id",
                    type: "desc",
                },
                page: 1,
                perPage: 10,
            },
            selectedIds: [],
            totalRows: "",
            moneyAccounts: [],

            currencies: [],
            Filter_Name: "",
            Filter_Date: "",
            search: "",
            limit: "10",
            Owners: [],
            owner: {},
            OwnerPickup: {
                id: "",
                owner_id: "",
                amount: "",
                account_id: "",
                notes: "",
                date: new Date().toISOString().slice(0, 10), // Default to today's date
                currency: "",
            },
            name: "",
            ownerPickupId: "",
            editmode: false,
            currentCurrencyIndex: 0,
            // added by javeed mohammadi
            today_mode: true,
            startDate: "",
            endDate: "",
            dateRange: {
                startDate: "",
                endDate: "",
            },
            locale: {
                //separator between the two ranges apply
                Label: "Apply",
                cancelLabel: "Cancel",
                weekLabel: "W",
                customRangeLabel: "Custom Range",
                daysOfWeek: moment.weekdaysMin(),
                //array of days - see moment documenations for details
                monthNames: moment.monthsShort(), //array of month names - see moment documenations for details
                firstDay: 1, //ISO first day of week - see moment documenations for details
            },
        };
    },
    computed: {
        ...mapGetters(["currentUserPermissions", "currentUser"]),
        columns() {
            return [
                {
                    label: this.$t("OwnerName"),
                    field: "name",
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
    },

    methods: {
        handleChangeCurrency(moneyAccountId) {
            let currentMoneyAccountIndex = this.moneyAccounts.findIndex(
                (account) => account.id === moneyAccountId
            );

            this.OwnerPickup.currency =
                this.moneyAccounts[currentMoneyAccountIndex].code;

            // this.currentCurrencyIndex = index;
            // Now 'index' contains the index of the currency, or -1 if not found
        },
        //---- update Params Table
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },

        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.Get_Owners(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.Get_Owners(1);
            }
        },

        //---- Event Select Rows
        selectionChanged({ selectedRows }) {
            this.selectedIds = [];
            selectedRows.forEach((row, index) => {
                this.selectedIds.push(row.id);
            });
        },

        //---- Event on SortChange
        onSortChange(params) {
            this.updateParams({
                sort: {
                    type: params[0].type,
                    field: params[0].field,
                },
            });
            this.Get_Owners(this.serverParams.page);
        },
        //----------------------------- Submit Date Picker added by javeed mohammadi 2024-9-8 -------------------\\
        Submit_filter_dateRange() {
            var self = this;
            self.startDate = self.dateRange.startDate.toJSON().slice(0, 10);
            self.endDate = self.dateRange.endDate.toJSON().slice(0, 10);
            self.Get_Owners(1);
        },

        get_data_loaded() {
            var self = this;
            if (self.today_mode) {
                let today = new Date();

                // self.startDate = today.getFullYear();
                // self.endDate = new Date().toJSON().slice(0, 10);

                self.dateRange.startDate = today.getFullYear();
                self.dateRange.endDate = new Date().toJSON().slice(0, 10);
            }
        },
        //---- Event on Search
        onSearch(value) {
            this.search = value.searchTerm;
            this.Get_Owners(this.serverParams.page);
        },

        //---- Validation State Form
        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },
        //------------- Submit Validation Create & Edit Currency
        Submit_OwnerPickup() {
            this.$refs.create_account.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Create_OwnerPickup();
                }
            });
        },

        New_OwnerPickup(id) {
            this.reset_OwnerPickup();
            console.log(id);
            this.OwnerPickup.owner_id = id;
            this.$bvModal.show("New_OwnerPickup");
        },

        //----------------------------------Create OwnerPickup ----------------\\
        Create_OwnerPickup() {
            this.SubmitProcessing = true;

            axios
                .post("ownerPickup", {
                    owner_id: this.OwnerPickup.owner_id,
                    amount: this.OwnerPickup.amount,
                    date: this.OwnerPickup.date,
                    money_account_id: this.OwnerPickup.account_id,
                    notes: this.OwnerPickup.notes,
                })
                .then((response) => {
                    this.SubmitProcessing = false;
                    Fire.$emit("Event_OwnerPickup");

                    this.makeToast(
                        "success",
                        this.$t("Create.TitleOwnerPickup"),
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

        //--------------------------- reset Form ----------------\\

        reset_OwnerPickup() {
            this.OwnerPickup = {
                id: "",
                owner_id: "",
                amount: "",
                account_id: "",
                notes: "",
                date: new Date().toISOString().slice(0, 10), // Default to today's date
                currency: "USD",
            };
        },

        //------------- Submit Validation Create & Edit Currency
        Submit_Owner() {
            this.$refs.create_owner.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    if (!this.editmode) {
                        this.Create_Owner();
                    } else {
                        this.Update_Owner();
                    }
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

        //------------------------------ Modal (create Currency) -------------------------------\\
        New_Owner() {
            this.reset_Form();
            this.editmode = false;
            this.$bvModal.show("New_Owner");
        },

        Edit_Owner(owner) {
            console.log(owner);
            // this.Get_Owners(this.serverParams.page);
            this.reset_Form();
            this.owner = owner;
            this.editmode = true;

            this.$bvModal.show("New_Owner");
        },
        Selected_Owner(value) {
            if (value === null) {
                this.Filter_Name = "";
            }
            this.Get_Owners(1);
        },
        //--------------------------Get ALL Owners ---------------------------\\

        Get_Owners(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.get_data_loaded();

            axios
                .get(
                    // "money_accounts")
                    "owner?page=" +
                        page +
                        "&name=" +
                        this.Filter_Name +
                        "&to=" +
                        this.endDate +
                        "&from=" +
                        this.startDate +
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
                    this.Owners = response.data.owners;
                    this.moneyAccounts = response.data.moneyAccounts;

                    //   console.log(this.Owners, response.data.owners);

                    NProgress.done();
                    this.isLoading = false;
                    this.today_mode = false;
                })
                .catch((response) => {
                    // Complete the animation of theprogress bar.
                    NProgress.done();
                    setTimeout(() => {
                        this.isLoading = false;
                        this.today_mode = false;
                    }, 500);
                });
        },

        //----------------------------------Create new currency ----------------\\
        Create_Owner() {
            this.SubmitProcessing = true;
            axios
                .post("owner", {
                    name: this.owner.name,
                })
                .then((response) => {
                    this.SubmitProcessing = false;
                    Fire.$emit("Event_Owner");

                    this.makeToast(
                        "success",
                        this.$t("Create.TitleOwner"),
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

        //---------------------------------- Update Currency ----------------\\
        Update_Owner() {
            this.SubmitProcessing = true;
            console.log(this.owner);
            axios
                .put("owner/" + this.owner.id, {
                    name: this.owner.name,
                })
                .then((response) => {
                    this.SubmitProcessing = false;
                    Fire.$emit("Event_Owner");

                    this.makeToast(
                        "success",
                        this.$t("Update.TitleOwner"),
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
        //------ Reset Filter
        Reset_Filter() {
            this.search = "";
            this.Filter_Name = "";
            this.Filter_Date = "";

            this.Get_Owners(this.serverParams.page);
        },
        //--------------------------- reset Form ----------------\\

        reset_Form() {
            this.owner = {
                name: "",
            };
        },

        //--------------------------- Remove Money Account----------------\\
        Remove_Owner(id) {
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
                        .delete("owner/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.TitleOwner"),
                                "success"
                            );

                            Fire.$emit("Delete_Owner");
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

        //---- Delete currency by selection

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
                        .post("owner/delete/by_selection", {
                            selectedIds: this.selectedIds,
                        })
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.TitleOwner"),
                                "success"
                            );

                            Fire.$emit("Delete_Owner");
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
    }, //end Methods

    //----------------------------- Created function-------------------

    created: function () {
        this.Get_Owners(1);

        Fire.$on("Event_Owner", () => {
            setTimeout(() => {
                this.Get_Owners(this.serverParams.page);
                this.$bvModal.hide("New_Owner");
            }, 500);
        });
        Fire.$on("Event_OwnerPickup", () => {
            setTimeout(() => {
                this.Get_Owners(this.serverParams.page);
                this.$bvModal.hide("New_OwnerPickup");
            }, 500);
        });
        Fire.$on("Delete_Owner", () => {
            setTimeout(() => {
                this.Get_Owners(this.serverParams.page);
            }, 500);
        });

        Fire.$on("Event_MoneyExchange", () => {
            setTimeout(() => {
                this.Get_Owners(this.serverParams.page);
                this.$bvModal.hide("New_Exchange");
            }, 500);
        });
    },
};
</script>
