<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('Expense_People')" :folder="$t('CashFlow')" />

<div class="mr-5">
                <a href="https://youtu.be/TsbEmVuw4wo" target="_blank" v-text="$t('Tutorial')"></a>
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
                :rows="expensePeople"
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
                styleClass="tableOne table-hover vgt-table"
            >
                <div slot="table-actions" class="mt-2 mb-3">
                    <b-button
                        v-if="
                            currentUserPermissions &&
                            currentUserPermissions.includes('expense_add')
                        "
                        @click="New_Expense_People()"
                        size="sm"
                        variant="primary ripple m-1"
                    >
                        <i class="i-Add"></i>
                        {{ $t("Add") }}
                    </b-button>
                </div>

                <template slot="table-row" slot-scope="props">
                    <span v-if="props.column.field == 'actions'">
                        <a
                            @click="Edit_Expense_People(props.row)"
                            v-if="
                                currentUserPermissions &&
                                currentUserPermissions.includes('expense_edit')
                            "
                            title="Edit"
                            class="cursor-pointer"
                            v-b-tooltip.hover
                        >
                            <i class="i-Edit text-25 text-success"></i>
                        </a>
                        <a
                            title="Delete"
                            class="cursor-pointer"
                            v-b-tooltip.hover
                            v-if="
                                currentUserPermissions &&
                                currentUserPermissions.includes(
                                    'expense_delete'
                                )
                            "
                            @click="Delete_Expense_People(props.row.id)"
                        >
                            <i class="i-Close-Window text-25 text-danger"></i>
                        </a>
                    </span>
                </template>
            </vue-good-table>
        </div>

        <validation-observer ref="Create_Expense_People">
            <b-modal
                hide-footer
                size="lg"
                id="New_Expense_People"
                :title="editmode ? $t('Edit') : $t('Add')"
            >
                <b-form @submit.prevent="Submit_Expense_People">
                    <b-row>
                        <!-- Name expense_people -->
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
                                        aria-describedby="expense_people-feedback"
                                        label="name"
                                        v-model="expense_people.name"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="expense_people-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <!-- phone expense_people -->
                        <b-col md="12">
                            <validation-provider
                                name="phone"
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
                                        aria-describedby="expense_people-feedback"
                                        label="phone"
                                        v-model="expense_people.phone"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="expense_people-feedback"
                                        >{{
                                            validationContext.errors[0]
                                        }}</b-form-invalid-feedback
                                    >
                                </b-form-group>
                            </validation-provider>
                        </b-col>
                        <!-- addres expense_people -->
                        <b-col md="12">
                            <validation-provider
                                name="email"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('Email')">
                                    <b-form-input
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="expense_people-feedback"
                                        label="email"
                                        v-model="expense_people.email"
                                    ></b-form-input>
                                    <b-form-invalid-feedback
                                        id="expense_people-feedback"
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

export default {
    metaInfo: {
        title: "Expense People",
    },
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
            search: "",
            expensePeople: [],
            editmode: false,
            limit: "10",
            expense_people: {
                id: "",
                name: "",
                phone: "",
                email: "",
            },
        };
    },

    computed: {
        ...mapGetters(["currentUserPermissions"]),
        columns() {
            return [
                {
                    label: this.$t("Name"),
                    field: "name",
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
        //------------- Submit Validation Create & Edit expense_people
        Submit_Expense_People() {
            this.$refs.Create_Expense_People.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    if (!this.editmode) {
                        this.Create_Expense_People();
                    } else {
                        this.Update_Expense_People();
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

        //------ Update Params Table
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },

        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.Get_Expense_People(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.Get_Expense_People(1);
            }
        },

        //------ Event Sort change
        onSortChange(params) {
            this.updateParams({
                sort: {
                    type: params[0].type,
                    field: params[0].field,
                },
            });
            this.Get_Expense_People(this.serverParams.page);
        },

        //------ Event Search
        onSearch(value) {
            this.search = value.searchTerm;
            this.Get_Expense_People(this.serverParams.page);
        },

        //------ Event Validation State
        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },

        //--------------------------Show Modal (new expense_people) ----------------\\
        New_Expense_People() {
            this.reset_Form();
            this.editmode = false;
            this.$bvModal.show("New_Expense_People");
        },

        //-------------------------- Show Modal (Edit expense_people) ----------------\\
        Edit_Expense_People(sup) {
            this.Get_Expense_People(this.serverParams.page);
            this.reset_Form();
            this.expense_people = sup;
            this.editmode = true;
            this.$bvModal.show("New_Expense_People");
        },

        //--------------------------- reset Form ----------------\\
        reset_Form() {
            this.expense_people = {
                id: "",
                name: "",
                phone: "",
                email: "",
            };
        },

        //--------------------------Get ALL suppliers ---------------------------\\
        Get_Expense_People(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get(
                    "expensePeoples?page=" +
                        page +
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
                    this.expensePeople = response.data.data;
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

        //----------------------------------Create new expense_people ----------------\\
        Create_Expense_People() {
            this.SubmitProcessing = true;
            axios
                .post("expensePeoples", {
                    name: this.expense_people.name,
                    phone: this.expense_people.phone,
                    email: this.expense_people.email,
                })
                .then((response) => {
                    Fire.$emit("Create_Expense_People");

                    this.makeToast(
                        "success",
                        this.$t("Successfully_Created"),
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

        //---------------------------------- Update expense_people ----------------\\
        Update_Expense_People() {
            this.SubmitProcessing = true;
            axios
                .put("expensePeoples/" + this.expense_people.id, {
                    name: this.expense_people.name,
                    phone: this.expense_people.phone,
                    email: this.expense_people.email,
                })
                .then((response) => {
                    Fire.$emit("Create_Expense_People");

                    this.makeToast(
                        "success",
                        this.$t("Successfully_Updated"),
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

        //--------------------------- Delete expense_people----------------\\
        Delete_Expense_People(id) {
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
                        .delete("expensePeoples/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.ExPeopleDeleted"),
                                "success"
                            );

                            Fire.$emit("Delete_Expense_People");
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
    }, //end Methods

    //----------------------------- Created function-------------------

    created: function () {
        this.Get_Expense_People(1);

        Fire.$on("Create_Expense_People", () => {
            this.Get_Expense_People(this.serverParams.page);
            this.$bvModal.hide("New_Expense_People");
        });

        Fire.$on("Delete_Expense_People", () => {
            this.Get_Expense_People(this.serverParams.page);
        });
    },
};
</script>
