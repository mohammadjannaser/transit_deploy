<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('People')" :folder="$t('Users')" />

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
                :rows="users"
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
                styleClass="table-hover tableOne vgt-table"
            >
                <div slot="table-actions" class="mt-2 mb-3">
                    <b-button
                        @click="New_User()"
                        size="sm"
                        variant="btn btn-primary btn-icon m-1"
                        
                    >
                        <i class="i-Add"></i>
                        {{ $t("Add") }}
                    </b-button>
                </div>

                <template slot="table-row" slot-scope="props">
                    <span v-if="props.column.field == 'actions'">
                        <a
                            @click="Edit_User(props.row)"
                            
                            title="Edit"
                            class="cursor-pointer"
                            v-b-tooltip.hover
                        >
                            <i class="i-Edit text-25 text-success"></i>
                        </a>
                    </span>

                    <div v-else-if="props.column.field == 'statut'">
                        <label class="switch switch-primary mr-3">
                            <input
                                @change="isChecked(props.row)"
                                type="checkbox"
                                v-model="props.row.statut"
                            />
                            <span class="slider"></span>
                        </label>
                    </div>
                </template>
            </vue-good-table>
        </div>


        <!-- Add & Edit User -->
        <validation-observer ref="Create_User">
            <b-modal
                hide-footer
                size="lg"
                id="New_User"
                :title="editmode ? $t('Edit') : $t('Add')"
            >
                <b-form
                    @submit.prevent="Submit_User"
                    enctype="multipart/form-data"
                >
                    <b-row>
                        <!-- First name -->
                        <b-col md="6" sm="12">
                            <validation-provider
                                name="Firstname"
                                :rules="{ required: true, min: 3, max: 30 }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('Firstname') + ' ' + '*'"
                                >
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="Firstname-feedback"
                                        label="Firstname"
                                        v-model="user.firstname"
                                        :placeholder="$t('Firstname')"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="Firstname-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <!-- Last name -->
                        <b-col md="6" sm="12">
                            <validation-provider
                                name="lastname"
                                :rules="{ required: true, min: 3, max: 30 }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('lastname') + ' ' + '*'"
                                >
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="lastname-feedback"
                                        label="lastname"
                                        v-model="user.lastname"
                                        :placeholder="$t('lastname')"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="lastname-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <!-- Username -->
                        <b-col md="6" sm="12">
                            <validation-provider
                                name="username"
                                :rules="{ required: true, min: 3, max: 30 }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('username') + ' ' + '*'"
                                >
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="username-feedback"
                                        label="username"
                                        v-model="user.username"
                                        :placeholder="$t('username')"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="username-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <!-- Phone -->
                        <b-col md="6" sm="12">
                            <validation-provider
                                name="Phone"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('Phone') + ' ' + '*'">
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="Phone-feedback"
                                        label="Phone"
                                        v-model="user.phone"
                                        :placeholder="$t('Phone')"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="Phone-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <!-- Email -->
                        <b-col md="6" sm="12">
                            <validation-provider
                                name="Email"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('Email') + ' ' + '*'">
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="Email-feedback"
                                        label="Email"
                                        v-model="user.email"
                                        :placeholder="$t('Email')"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="Email-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                    <b-alert
                                        show
                                        variant="danger"
                                        class="error mt-1"
                                        v-if="email_exist != ''"
                                        >{{ email_exist }}</b-alert
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>

                        <!-- password -->
                        <b-col md="6" sm="12" v-if="!editmode">
                            <validation-provider
                                name="password"
                                :rules="{ required: true, min: 6, max: 14 }"
                                v-slot="validationContext"
                            >
                                <b-form-group
                                    :label="$t('password') + ' ' + '*'"
                                >
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="password-feedback"
                                        label="password"
                                        type="password"
                                        v-model="user.password"
                                        :placeholder="$t('password')"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="password-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>


                        <!-- Avatar -->
                        <b-col md="6" sm="12" class="mb-3">
                            <validation-provider
                                name="Avatar"
                                ref="Avatar"
                                rules="mimes:image/*|size:200"
                            >
                                <b-form-group
                                    slot-scope="{ validate, valid, errors }"
                                    :label="$t('UserImage')"
                                >
                                    <input
                                        :state="
                                            errors[0]
                                                ? false
                                                : valid
                                                ? true
                                                : null
                                        "
                                        :class="{
                                            'is-invalid': !!errors.length,
                                        }"
                                        @change="onFileSelected"
                                        label="Choose Avatar"
                                        type="file"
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

                        <!-- New Password -->
                        <b-col md="6" v-if="editmode" class="mb-3">
                            <validation-provider
                                name="New password"
                                :rules="{ min: 6, max: 14 }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('Newpassword')">
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="Nawpassword-feedback"
                                        :placeholder="$t('LeaveBlank')"
                                        label="New password"
                                        v-model="user.NewPassword"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="Nawpassword-feedback"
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
    </div>
</template>

<script>
import { mapActions, mapGetters } from "vuex";
import NProgress from "nprogress";
import "jspdf-autotable";
import { generatePDF } from "../../../../utils/pdfGenerator.js";

export default {
    metaInfo: {
        title: "Users",
    },
    data() {
        return {
            editmode: false,
            isLoading: true,
            SubmitProcessing: false,
            email_exist: "",
            serverParams: {
                columnFilters: {},
                sort: {
                    field: "id",
                    type: "desc",
                },
                page: 1,
                perPage: 10,
            },
            totalRows: "",
            search: "",
            limit: "10",
            Filter_Name: "",
            Filter_Email: "",
            Filter_status: "",
            Filter_Phone: "",
            permissions: {},
            users: [],
            roles: [],
            warehouses: [],
            moneyAccounts: [],
            data: new FormData(),
            user: {
                firstname: "",
                lastname: "",
                username: "",
                password: "",
                NewPassword: null,
                email: "",
                phone: "",
                statut: "",
                role_id: "",
                avatar: "",
                is_billProfitVisible: 1,
                is_averageCostVisible: 1,
                can_view_dashboard_profit: 1,
            },
            assigned_warehouses: [],
            assigned_moneyAccounts: [],
        };
    },

    computed: {
        ...mapGetters(["currentUserPermissions","setting"]),
        columns() {
            return [
                {
                    label: this.$t("Firstname"),
                    field: "firstname",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("lastname"),
                    field: "lastname",
                    tdClass: "text-left",
                    thClass: "text-left",
                },

                {
                    label: this.$t("username"),
                    field: "username",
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
                    label: this.$t("Phone"),
                    field: "phone",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Status"),
                    field: "statut",
                    html: true,
                    sortable: false,
                    tdClass: "text-center",
                    thClass: "text-center",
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
        //------------- Submit Validation Create & Edit User
        Submit_User() {
            this.$refs.Create_User.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    if (!this.editmode) {
                        this.Create_User();
                    } else {
                        this.Update_User();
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
                this.Get_Users(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.Get_Users(1);
            }
        },

        //------ Event Sort Change
        onSortChange(params) {
            this.updateParams({
                sort: {
                    type: params[0].type,
                    field: params[0].field,
                },
            });
            this.Get_Users(this.serverParams.page);
        },

        //------ Event Search
        onSearch(value) {
            this.search = value.searchTerm;
            this.Get_Users(this.serverParams.page);
        },

        //------ Event Validation State
        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },

        //------ Reset Filter
        Reset_Filter() {
            this.search = "";
            this.Filter_Name = "";
            this.Filter_status = "";
            this.Filter_Phone = "";
            this.Filter_Email = "";
            this.Get_Users(this.serverParams.page);
        },

        //------ Toast
        makeToast(variant, msg, title) {
            this.$root.$bvToast.toast(msg, {
                title: title,
                variant: variant,
                solid: true,
            });
        },

        Selected_Warehouse(value) {
            if (!value.length) {
                this.assigned_warehouses = [];
            }
        },

        Selected_MoneyAccounts(value) {
            if (!value.length) {
                this.assigned_moneyAccounts = [];
            }
        },

        //------ Checked Status User
        isChecked(user) {
            axios
                .put("users_switch_activated/" + user.id, {
                    statut: user.statut,
                    id: user.id,
                })
                .then((response) => {
                    if (response.data.success) {
                        if (user.statut) {
                            user.statut = 1;
                            this.makeToast(
                                "success",
                                this.$t("ActivateUser"),
                                this.$t("Success")
                            );
                        } else {
                            user.statut = 0;
                            this.makeToast(
                                "success",
                                this.$t("DisActivateUser"),
                                this.$t("Success")
                            );
                        }
                    } else {
                        user.statut = 1;
                        this.makeToast(
                            "warning",
                            this.$t("Delete.Therewassomethingwronge"),
                            this.$t("Warning")
                        );
                    }
                })
                .catch((error) => {
                    user.statut = 1;
                    this.makeToast(
                        "warning",
                        this.$t("Delete.Therewassomethingwronge"),
                        this.$t("Warning")
                    );
                });
        },

        //--------------------------- Users PDF ---------------------------\\
        Users_PDF() {

            generatePDF({
                columns: this.columns, // Array of column definitions
                excludeColumns: ['actions','statut'],
                rows: this.users,      // Array of row data
                title: this.$t("UserManagement"), // Title of the PDF
                vm : this    // Current locale
            });

        },


        // Simply replaces null values with strings=''
        setToStrings() {
            if (this.Filter_status === null) {
                this.Filter_status = "";
            }
        },

        //----------------------------------- Get All Users  ---------------------------\\
        Get_Users(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            this.setToStrings();
            axios
                .get(
                    "users?page=" +
                        page +
                        "&name=" +
                        this.Filter_Name +
                        "&statut=" +
                        this.Filter_status +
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
                        "&limit=" +
                        this.limit
                )
                .then((response) => {
                    console.log(response.data);
                    this.users = response.data.users;
                    this.roles = response.data.roles;
                    this.warehouses = response.data.warehouses;
                    this.moneyAccounts = response.data.moneyAccounts;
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

        //------------------------------ Show Modal (Create User) -------------------------------\\
        New_User() {
            this.reset_Form();
            this.editmode = false;
            this.$bvModal.show("New_User");
        },

        //------------------------------ Show Modal (Update User) -------------------------------\\
        Edit_User(user) {
            this.Get_Users(this.serverParams.page);
            this.reset_Form();
            this.Get_Data_Edit(user.id);
            this.user = user;
            this.user.NewPassword = null;
            this.editmode = true;
            this.$bvModal.show("New_User");
        },

        //---------------------- Get_Data_Edit  ------------------------------\\
        Get_Data_Edit(id) {
            axios
                .get("/users/" + id + "/edit")
                .then((response) => {
                    this.assigned_warehouses =
                        response.data.assigned_warehouses;
                    this.assigned_moneyAccounts = response.data.money_accounts;
                })
                .catch((error) => {});
        },

        //------------------------------ Event Upload Avatar -------------------------------\\
        async onFileSelected(e) {
            const { valid } = await this.$refs.Avatar.validate(e);

            if (valid) {
                this.user.avatar = e.target.files[0];
            } else {
                this.user.avatar = "";
            }
        },

        //------------------------ Create User ---------------------------\\
        Create_User() {
            var self = this;
            self.SubmitProcessing = true;
            self.data.append("firstname", self.user.firstname);
            self.data.append("lastname", self.user.lastname);
            self.data.append("username", self.user.username);
            self.data.append("email", self.user.email);
            self.data.append("password", self.user.password);
            self.data.append("phone", self.user.phone);
            self.data.append("role", self.user.role_id);
           

            self.data.append("avatar", self.user.avatar);

            // append array assigned_warehouses
            if (self.assigned_warehouses.length) {
                for (var i = 0; i < self.assigned_warehouses.length; i++) {
                    self.data.append(
                        "assigned_to[" + i + "]",
                        self.assigned_warehouses[i]
                    );
                }
            } else {
                self.data.append("assigned_to", []);
            }

            if (self.assigned_moneyAccounts.length) {
                for (var i = 0; i < self.assigned_moneyAccounts.length; i++) {
                    self.data.append(
                        "assigned_moneyAccount_to[" + i + "]",
                        self.assigned_moneyAccounts[i]
                    );
                }
            } else {
                self.data.append("assigned_to", []);
            }

            axios
                .post("users", self.data)
                .then((response) => {
                    self.SubmitProcessing = false;
                    Fire.$emit("Event_User");

                    this.makeToast(
                        "success",
                        this.$t("Create.TitleUser"),
                        this.$t("Success")
                    );
                })
                .catch((error) => {
                    self.SubmitProcessing = false;
                    if (error.errors.email.length > 0) {
                        self.email_exist = error.errors.email[0];
                    }
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                });
        },

        //----------------------- Update User ---------------------------\\
        Update_User() {
            var self = this;
            self.SubmitProcessing = true;
            self.data.append("firstname", self.user.firstname);
            self.data.append("lastname", self.user.lastname);
            self.data.append("username", self.user.username);
            self.data.append("email", self.user.email);
            self.data.append("NewPassword", self.user.NewPassword);
            self.data.append("phone", self.user.phone);
            self.data.append("role", self.user.role_id);
            self.data.append("statut", self.user.statut);
           

            self.data.append(
                "is_averageCostVisible",
                self.user.is_averageCostVisible
            );
            self.data.append(
                "is_billProfitVisible",
                self.user.is_billProfitVisible
            );
            self.data.append(
                "can_view_dashboard_profit",
                self.user.can_view_dashboard_profit
            );
            self.data.append("avatar", self.user.avatar);

            self.data.append("_method", "put");

            axios
                .post("users/" + this.user.id, self.data)
                .then((response) => {
                    this.makeToast(
                        "success",
                        this.$t("Update.TitleUser"),
                        this.$t("Success")
                    );
                    Fire.$emit("Event_User");
                    self.SubmitProcessing = false;
                })
                .catch((error) => {
                    if (error.errors.email.length > 0) {
                        self.email_exist = error.errors.email[0];
                    }
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                    self.SubmitProcessing = false;
                });
        },

        //----------------------------- Reset Form ---------------------------\\
        reset_Form() {
            this.user = {
                id: "",
                firstname: "",
                lastname: "",
                username: "",
                password: "",
                NewPassword: null,
                email: "",
                phone: "",
                statut: "",
                role_id: "",
                avatar: "",
                is_averageCostVisible: 1,
                is_billProfitVisible: 1,
                can_view_dashboard_profit: 1,
            };
            this.data = new FormData();
            this.assigned_warehouses = [];
            this.assigned_moneyAccounts = [];
            this.email_exist = "";
        },

        //--------------------------------- Remove User ---------------------------\\
        Remove_User(id) {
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
                        .delete("users/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.UserDeleted"),
                                "success"
                            );

                            Fire.$emit("Delete_User");
                        })
                        .catch(() => {
                            this.$swal(
                                this.$t("Delete.Failed"),
                                "this User already linked with other operation",
                                "warning"
                            );
                        });
                }
            });
        },
    }, // END METHODS

    //----------------------------- Created function-------------------
    created: function () {
        this.Get_Users(1);

        Fire.$on("Event_User", () => {
            setTimeout(() => {
                this.Get_Users(this.serverParams.page);
                this.$bvModal.hide("New_User");
            }, 500);
        });

        Fire.$on("Delete_User", () => {
            setTimeout(() => {
                this.Get_Users(this.serverParams.page);
            }, 500);
        });
    },
};
</script>
