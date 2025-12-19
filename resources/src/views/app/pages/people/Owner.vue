<template>
    <div class="main-content">
        <breadcumb :page="$t('Owners')" :folder="$t('People')" />
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>
        <div v-else>
            <vue-good-table
                mode="remote"
                :columns="columns"
                :totalRows="totalRows"
                :rows="peoples"
                @on-page-change="onPageChange"
                @on-per-page-change="onPerPageChange"
                @on-sort-change="onSortChange"
                @on-search="onSearch"
                :search-options="{
                    enabled: true,
                    placeholder: $t('Search_this_table'),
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
                        variant="outline-info m-1"
                        size="sm"
                        v-b-toggle.sidebar-right
                    >
                        <i class="i-Filter-2"></i>
                        {{ $t("Filter") }}
                    </b-button>
                    <b-button
                        @click="clients_PDF()"
                        size="sm"
                        variant="outline-success m-1"
                    >
                        <i class="i-File-Copy"></i> PDF
                    </b-button>
                    <vue-excel-xlsx
                        class="btn btn-sm btn-outline-danger ripple m-1"
                        :data="peoples"
                        :columns="columns"
                        :file-name="'peoples'"
                        :file-type="'xlsx'"
                        :sheet-name="'peoples'"
                    >
                        <i class="i-File-Excel"></i> EXCEL
                    </vue-excel-xlsx>

                    <b-button
                        @click="New_People()"
                        size="sm"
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
                                            'customer_profile'
                                        )
                                    "


                                    :to="
                                        '/app/People/Stakeholder/Profile/' +props.row.id
                                    "
                                >
                                    <i
                                        class="nav-icon i-Dollar font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("OwnerProfile") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    @click="showDetails(props.row)"
                                >
                                    <i
                                        class="nav-icon i-Eye font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Owner_details") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    v-if="
                                        currentUserPermissions &&
                                        currentUserPermissions.includes(
                                            'Owners_edit'
                                        )
                                    "
                                    @click="Edit_People(props.row)"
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
                                    @click="Remove_People(props.row.id)"
                                >
                                    <i
                                        class="nav-icon i-Close-Window font-weight-bold mr-2"
                                    ></i>
                                    {{ $t("Delete_Owner") }}
                                </b-dropdown-item>
                            </b-dropdown>
                        </div>
                    </span>
                    <div v-else-if="props.column.field == 'name' &&  currentUserPermissions &&
                                        currentUserPermissions.includes(
                                            'customer_profile'
                                        )">
                        <router-link
                            :to="'/app/People/Stakeholder/Profile/' + props.row.id"
                        >
                            <span class="ul-btn__text ml-1">{{
                                props.row.name
                            }}</span>
                        </router-link>
                        <br />
                       
                    </div>
                </template>
            </vue-good-table>
        </div>
        <!-- Modal Create & Edit Customer -->
        <validation-observer ref="Create_People">
            <b-modal
                hide-footer
                size="lg"
                id="New_People"
                :title="editmode ? $t('Edit') : $t('Add')"
            >
                <b-form @submit.prevent="Submit_Customer">
                    <b-row>
                        <!--  Name -->
                        <b-col md="6" sm="12">
                            <validation-provider
                                name="Name Customer"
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
                                        :placeholder="$t('Name')"
                                        v-model="people.name"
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
                                    v-model="people.email"
                                    :placeholder="$t('Email')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Customer Phone -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('Phone')">
                                <b-form-input
                                    label="Phone"
                                    v-model="people.phone"
                                    :placeholder="$t('Phone')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Customer City -->
                        <b-col md="6" sm="12">
                            <b-form-group :label="$t('City')">
                                <b-form-input
                                    label="City"
                                    v-model="people.city"
                                    :placeholder="$t('City')"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <b-col md="12" sm="12">
                            <b-form-group :label="$t('Country')">
                                <b-form-input
                                    label="Country"
                                    v-model="people.country"
                                    :placeholder="$t('Country')"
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
                                    v-model="people.address"
                                    :placeholder="$t('Adress')"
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

        <!-- Modal Show Customer Details -->
        <b-modal
            ok-only
            size="md"
            id="showDetails"
            :title="$t('CustomerDetails')"
        >
            <b-row>
                <b-col lg="12" md="12" sm="12" class="mt-3">
                    <table class="table table-striped table-md">
                        <tbody>
                            <tr>
                                <!-- Customer Name -->
                                <td>{{ $t("Name") }}</td>
                                <th>{{ people.name }}</th>
                            </tr>

                            <tr>
                                <!-- Customer Phone -->
                                <td>{{ $t("Phone") }}</td>
                                <th>{{ people.phone }}</th>
                            </tr>
                            <tr>
                                <!-- Customer Email -->
                                <td>{{ $t("Email") }}</td>
                                <th>{{ people.email }}</th>
                            </tr>
                            <tr>
                                <!-- Customer country -->
                                <td>{{ $t("Country") }}</td>
                                <th>{{ people.country }}</th>
                            </tr>
                            <tr>
                                <!-- Customer City -->
                                <td>{{ $t("City") }}</td>
                                <th>{{ people.city }}</th>
                            </tr>
                            <tr>
                                <!-- Customer Adress -->
                                <td>{{ $t("Adress") }}</td>
                                <th>{{ people.address }}</th>
                            </tr>
                            <tr>
                                <td>{{ $t("Compnay") }}</td>
                                <th>{{ people.company_name }}</th>
                            </tr>
                        </tbody>
                    </table>
                </b-col>
            </b-row>
        </b-modal>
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


                    <!-- Name Customer   -->
                    <b-col md="12">
                        <b-form-group :label="$t('Name')">
                            <b-form-input
                                label="Name"
                                :placeholder="$t('SearchByName')"
                                v-model="Filter_Name"
                            ></b-form-input>
                        </b-form-group>
                    </b-col>

                    <!-- Phone Customer   -->
                    <b-col md="12">
                        <b-form-group :label="$t('Phone')">
                            <b-form-input
                                label="Phone"
                                :placeholder="$t('SearchByPhone')"
                                v-model="Filter_Phone"
                            ></b-form-input>
                        </b-form-group>
                    </b-col>

                    <!-- Email Customer   -->
                    <b-col md="12">
                        <b-form-group :label="$t('Email')">
                            <b-form-input
                                label="Email"
                                :placeholder="$t('SearchByEmail')"
                                v-model="Filter_Email"
                            ></b-form-input>
                        </b-form-group>
                    </b-col>

                    <b-col md="6" sm="12">
                        <b-button
                            @click="FetchPeoples(serverParams.page)"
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

        <!-- Modal Show Import peoples -->
        <b-modal
            ok-only
            ok-title="Cancel"
            size="md"
            id="importClients"
            :title="$t('Import_Customers')"
        >
            <b-form
                @submit.prevent="Submit_import"
                enctype="multipart/form-data"
            >
                <b-row>
                    <!-- File -->
                    <b-col md="12" sm="12" class="mb-3">
                        <b-form-group>
                            <input
                                type="file"
                                @change="onFileSelected"
                                label="Choose File"
                            />
                            <b-form-invalid-feedback
                                id="File-feedback"
                                class="d-block"
                                >{{
                                    $t("field_must_be_in_csv_format")
                                }}</b-form-invalid-feedback
                            >
                        </b-form-group>
                    </b-col>

                    <b-col md="6" sm="12">
                        <b-button
                            type="submit"
                            variant="primary"
                            :disabled="ImportProcessing"
                            size="sm"
                            block
                            >{{ $t("submit") }}</b-button
                        >
                        <div v-once class="typo__p" v-if="ImportProcessing">
                            <div class="spinner sm spinner-primary mt-3"></div>
                        </div>
                    </b-col>

                    <b-col md="6" sm="12">
                        <b-button
                            :href="'/import/exemples/import_clients.csv'"
                            variant="info"
                            size="sm"
                            block
                            >{{ $t("Download_exemple") }}</b-button
                        >
                    </b-col>

                    <b-col md="12" sm="12">
                        <table class="table table-bordered table-sm mt-4">
                            <tbody>
                                <tr>
                                    <td>{{ $t("Name") }}</td>
                                    <th>
                                        <span
                                            class="badge badge-outline-success"
                                            >{{ $t("Field_is_required") }}</span
                                        >
                                    </th>
                                </tr>

                                <tr>
                                    <td>{{ $t("Phone") }}</td>
                                </tr>

                                <tr>
                                    <td>{{ $t("Email") }}</td>
                                    <th>
                                        <span
                                            class="badge badge-outline-success"
                                        ></span>
                                    </th>
                                </tr>

                                <tr>
                                    <td>{{ $t("Country") }}</td>
                                </tr>

                                <tr>
                                    <td>{{ $t("City") }}</td>
                                </tr>

                                <tr>
                                    <td>{{ $t("Adress") }}</td>
                                </tr>
                                <tr>
                                    <td>{{ $t("Tax_Number") }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </b-col>
                </b-row>
            </b-form>
        </b-modal>
    </div>
</template>

<script>
import { mapActions, mapGetters } from "vuex";
import NProgress from "nprogress";
import "jspdf-autotable";
import { generatePDF } from "../../../../utils/pdfGenerator.js";


export default {
    metaInfo: {
        title: "Customer",
    },
    data() {
        return {
            isLoading: true,
            SubmitProcessing: false,
            ImportProcessing: false,
            paymentProcessing: false,
            currency: "",
            due: "",
            payment_return_Processing: false,
            serverParams: {
                columnFilters: {},
                sort: {
                    field: "id",
                    type: "desc",
                },
                page: 1,
                perPage: 10,
            },
            showDropdown: false,
            payment: {
                client_id: "",
                client_name: "",
                date: new Date().toISOString().slice(0, 10),
                due: "",
                amount: "",
                notes: "",
                Reglement: "",
                currency_id: "",
            },

            company_info: {},
            selectedIds: [],
            totalRows: "",
            search: "",
            limit: "10",
            Filter_Name: "",
            moneyAccounts: [],
            moneyAccount: {},
            Filter_Type: "",
            Filter_Phone: "",
            Filter_Email: "",
            peoples: [],
            editmode: false,
            import_clients: "",
            data: new FormData(),

            people: {
                id: "",
                name: "",
                company_name: "",
                email: "",
                phone: "",
                country: "",
                city: "",
                address: "",
                type: "owner",
            },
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
                    label: this.$t("Name"),
                    field: "name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Balance"),
                    field: "balance",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("totalPaid"),
                    field: "total_payment_sent",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("totalReceived"),
                    field: "total_payment_received",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
            
                {
                    label: this.$t("Phone"),
                    field: "phone",
                    tdClass: "text-left",
                    thClass: "text-left",
                },

                {
                    label: this.$t("Country"),
                    field: "country",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Email"),
                    field: "email",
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


        //------------- Submit Validation Create & Edit Customer
        Submit_Customer() {
            this.$refs.Create_People.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    if (!this.editmode) {
                        this.Create_People();
                    } else {
                        this.Update_People();
                    }
                }
            });
        },

        //------ update Params Table
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },

        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.FetchPeoples(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.FetchPeoples(1);
            }
        },

        //---- Event Select Rows
        selectionChanged({ selectedRows }) {
            this.selectedIds = [];
            selectedRows.forEach((row, index) => {
                this.selectedIds.push(row.id);
            });
        },

        //------ Event Sort Change
        onSortChange(params) {
            this.updateParams({
                sort: {
                    type: params[0].type,
                    field: params[0].field,
                },
            });
            this.FetchPeoples(this.serverParams.page);
        },

        //------ Event Search
        onSearch(value) {
            this.search = value.searchTerm;
            this.FetchPeoples(this.serverParams.page);
        },

        //------ Event Validation State
        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },

        //------ Reset Filter
        Reset_Filter() {
            this.search = "";
            this.Filter_Name = "";
            this.Filter_Type = "";
            this.Filter_Phone = "";
            this.Filter_Email = "";
            this.FetchPeoples(this.serverParams.page);
        },

        //------ Toast
        makeToast(variant, msg, title) {
            this.$root.$bvToast.toast(msg, {
                title: title,
                variant: variant,
                solid: true,
            });
        },

        //--------------------------------- Customers PDF -------------------------------\\
        clients_PDF() {

            generatePDF({
                columns: this.columns,
                excludeColumns : ['actions','country','email'],
                rows: this.peoples, 
                vm : this,
                title : this.$t("Owners"),
            });

           
        },

        //--------------------------------------- Get All peoples -------------------------------\\
        FetchPeoples(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get(
                    "owners?page=" +
                        page +
                        "&name=" +
                        this.Filter_Name +
                        "&phone=" +
                        this.Filter_Phone +
                        "&email=" +
                        this.Filter_Email +
                        "&SortField=" +
                        this.serverParams.sort.field +
                        "&SortType=" +
                        this.serverParams.sort.type +
                        "&search=" +
                        this.search +
                        "&per_page=" +
                        this.limit
                )
                .then((response) => {
                    console.log(response.data);
                    this.moneyAccounts = response.data.moneyAccounts;
                    this.peoples = response.data.data;
                    this.company_info = response.data.company_info;
                    this.totalRows = response.data.totalRows;
                    this.currency = response.data.currency;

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

        //----------------------------------- Show import people -------------------------------\\
        Show_import_clients() {
            this.$bvModal.show("importClients");
        },

        //------------------------------ Event Import peoples -------------------------------\\
        onFileSelected(e) {
            this.import_clients = "";
            let file = e.target.files[0];
            let errorFilesize;

            if (file["size"] < 1048576) {
                // 1 mega = 1,048,576 Bytes
                errorFilesize = false;
            } else {
                this.makeToast(
                    "danger",
                    this.$t("file_size_must_be_less_than_1_mega"),
                    this.$t("Failed")
                );
            }

            if (errorFilesize === false) {
                this.import_clients = file;
            }
        },

        //----------------------------------------Submit  import peoples-----------------\\
        Submit_import() {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            var self = this;
            self.ImportProcessing = true;
            self.data.append("peoples", self.import_clients);
            axios
                .post("peoples/import/csv", self.data)
                .then((response) => {
                    self.ImportProcessing = false;
                    if (response.data.status === true) {
                        this.makeToast(
                            "success",
                            this.$t("Successfully_Imported"),
                            this.$t("Success")
                        );
                        Fire.$emit("Event_import");
                    } else if (response.data.status === false) {
                        this.makeToast(
                            "danger",
                            this.$t("field_must_be_in_csv_format"),
                            this.$t("Failed")
                        );
                    }
                    // Complete the animation of theprogress bar.
                    NProgress.done();
                })
                .catch((error) => {
                    self.ImportProcessing = false;
                    NProgress.done();
                    this.makeToast(
                        "danger",
                        this.$t("Please_follow_the_import_instructions"),
                        this.$t("Failed")
                    );
                });
        },

        //----------------------------------- Show Details people -------------------------------\\
        showDetails(people) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.people = people;
            Fire.$emit("Get_Details_customers");
        },

        //------------------------------ Show Modal (create people) -------------------------------\\
        New_People() {
            this.reset_Form();
            this.editmode = false;
            this.$bvModal.show("New_People");
        },

        //------------------------------ Show Modal (Edit people) -------------------------------\\
        Edit_People(people) {
            this.FetchPeoples(this.serverParams.page);
            this.reset_Form();
            this.people = people;
            this.editmode = true;
            this.$bvModal.show("New_People");
        },

        //---------------------------------------- Create new people -------------------------------\\
        Create_People() {
            this.SubmitProcessing = true;
            axios
                .post("people", {
                    name: this.people.name,
                    email: this.people.email,
                    phone: this.people.phone,
                    company_name: this.people.company_name,
                    type: 'owner',
                    country: this.people.country,
                    city: this.people.city,
                    address: this.people.address,
                })
                .then((response) => {
                    Fire.$emit("Event_Customer");

                    this.makeToast(
                        "success",
                        this.$t("Create.TitleCustomer"),
                        this.$t("Success")
                    );
                    this.SubmitProcessing = false;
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

        //----------------------------------- Update people -------------------------------\\
        Update_People() {
            this.SubmitProcessing = true;
            axios
                .put("people/" + this.people.id, {
                    name: this.people.name,
                    email: this.people.email,
                    type: "owner",
                    phone: this.people.phone,
                    company_name: this.people.company_name,
                    country: this.people.country,
                    city: this.people.city,
                    address: this.people.address,
                })
                .then((response) => {
                    Fire.$emit("Event_Customer");
                    this.makeToast(
                        "success",
                        this.$t("Update.TitleCustomer"),
                        this.$t("Success")
                    );
                    this.SubmitProcessing = false;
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

        //-------------------------------- Reset Form -------------------------------\\
        reset_Form() {
            this.people = {
                id: "",
                name: "",
                email: "",
                type: "owner",
                phone: "",
                country: "",
                company_name: "",
                city: "",
                address: "",
            };
        },

        //------------------------------- Remove people -------------------------------\\
        Remove_People(id) {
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
                        .delete("people/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.CustomerDeleted"),
                                "success"
                            );
                            Fire.$emit("Delete_People");
                        })
                        .catch(() => {
                            this.$swal(
                                this.$t("Delete.Failed"),
                                this.$t("Delete.ClientError"),
                                "warning"
                            );
                        });
                }
            });
        },

        //---- Delete peoples by selection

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
                        .post("delete/by_selection_owner", {
                            selectedIds: this.selectedIds,
                        })
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.CustomerDeleted"),
                                "success"
                            );

                            Fire.$emit("Delete_People");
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


        Verified_paidAmount() {
            // console.log(this.payment.amount_due);
            // this.maxAmountToPay=this.payment.amount_due.filter(amount=>amount.currency_id == this.moneyAccount.currency_id)[0].amountWithoutCurrency;
            //   console.log(maxAmountToPay);
            //   .amountWithoutCurrency;

            if (isNaN(this.payment.amount)) {
                this.payment.amount = 0;
            }
            //  else if (this.payment.amount > this.maxAmountToPay) {
            //     this.makeToast(
            //         "warning",
            //         this.$t("Paying_amount_is_greater_than_Total_Due"),
            //         this.$t("Warning")
            //     );
            //     this.payment.amount = 0;
            // }
        },

    }, // END METHODS

    //----------------------------- Created function-------------------

    created: function () {
        this.FetchPeoples(1);

        Fire.$on("Get_Details_customers", () => {
            // Complete the animation of theprogress bar.
            setTimeout(() => NProgress.done(), 500);
            this.$bvModal.show("showDetails");
        });


        Fire.$on("Event_Customer", () => {
            setTimeout(() => {
                this.FetchPeoples(this.serverParams.page);
                this.$bvModal.hide("New_People");
            }, 500);
        });

        Fire.$on("Delete_People", () => {
            setTimeout(() => {
                this.FetchPeoples(this.serverParams.page);
            }, 500);
        });

        Fire.$on("Event_import", () => {
            setTimeout(() => {
                this.FetchPeoples(this.serverParams.page);
                this.$bvModal.hide("importClients");
            }, 500);
        });
    },
};
</script>
