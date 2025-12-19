<template>
    <div class="main-content">
        <breadcumb :page="$t('Service')" :folder="$t('Products')" />

        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>
        <b-card class="wrapper" v-if="!isLoading">
            <vue-good-table
                mode="remote"
                :columns="columns"
                :totalRows="totalRows"
                :rows="processedData"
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
                        @click="New_Service()"
                        class="btn-rounded"
                        variant="btn btn-primary btn-icon m-1"
                    >
                        <i class="i-Add"></i>
                        {{ $t("Add") }}
                    </b-button>
                </div>

                <template slot="table-row" slot-scope="props">
                    <span v-if="props.column.field == 'actions'">
                        <a
                            @click="Edit_Service(props.row)"
                            title="Edit"
                            v-b-tooltip.hover
                        >
                            <i class="i-Edit text-25 text-success"></i>
                        </a>
                        <a
                            title="Delete"
                            v-b-tooltip.hover
                            @click="Remove_Service(props.row.id)"
                        >
                            <i class="i-Close-Window text-25 text-danger"></i>
                        </a>
                    </span>
                </template>
            </vue-good-table>
        </b-card>

        <validation-observer ref="Create_Service">
            <b-modal
                hide-footer
                id="New_Service"
                :title="editmode ? $t('Edit') : $t('Add')"
            >
                <b-form @submit.prevent="Submit_Service">
                    <b-row>
                        <!-- Name Service -->
                        <b-col md="12">
                            <validation-provider
                                name="Name Service"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('Name') + ' ' + '*'">
                                    <b-form-input
                                        :placeholder="$t('Enter_name')"
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="Name-feedback"
                                        label="Name"
                                        v-model="service.name"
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
                        <b-col md="12">
                            <validation-provider
                                name="Price"
                                :rules="{
                                    required: true,
                                    regex: /^\d*\.?\d*$/,
                                }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('Price') + ' ' + '*'">
                                    <fieldset
                                        class="form-group"
                                        id="__BVID__175"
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
                                                <input
                                                    :state="
                                                        getValidationState(
                                                            validationContext
                                                        )
                                                    "
                                                    aria-describedby="Price-feedback"
                                                    label="Price"
                                                    :placeholder="
                                                        $t('Enter_Price')
                                                    "
                                                    v-model="service.price"
                                                    type="text"
                                                    class="form-control"
                                                />
                                                <!-- placeholder="Enter_Price" -->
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
                                                        @click="swapCurrency"
                                                    >
                                                        {{
                                                            currencies[
                                                                currentIndex
                                                            ].code
                                                        }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                    <b-form-invalid-feedback
                                        id="Price-feedback"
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
import NProgress from "nprogress";

export default {
    metaInfo: {
        title: "Service",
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
            limit: "10",
            services: [],
            editmode: false,

            currentIndex: 0,
            currency_id: "",
            currencies: [],

            service: {
                id: "",
                name: "",
                price: "",
            },
        };
    },
    computed: {
        processedData() {
            console.log(this.services);
            return this.services.map((row) => ({
                ...row,
                priceWithCurrency: `${row.price} ${row.currency.code} `,
            }));
        },
        columns() {
            return [
                {
                    label: this.$t("Name"),
                    field: "name",
                    tdClass: "text-left",
                    thClass: "text-left",
                    sortable: false,
                },
                {
                    label: this.$t("Price"),
                    field: "priceWithCurrency",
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
        swapCurrency() {
            this.currentIndex =
                (this.currentIndex + 1) % this.currencies.length;
            this.currency_id = this.currencies[this.currentIndex].id;

            console.log(this.currency_id);
        },
        //---- update Params Table
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },

        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.Get_Service(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.Get_Service(1);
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
            this.updateParams({
                sort: {
                    type: params[0].type,
                    field: params[0].field,
                },
            });
            this.Get_Service(this.serverParams.page);
        },

        //---- Event on Search

        onSearch(value) {
            this.search = value.searchTerm;
            this.Get_Service(this.serverParams.page);
        },

        //---- Validation State Form

        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },

        //------------- Submit Validation Create & Edit Service
        Submit_Service() {
            this.$refs.Create_Service.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    if (!this.editmode) {
                        this.Create_Service();
                    } else {
                        this.Update_Service();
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

        //------------------------------ Modal  (create service) -------------------------------\\
        New_Service() {
            this.reset_Form();
            this.editmode = false;
            this.$bvModal.show("New_Service");
        },

        //------------------------------ Modal (Update serivce) -------------------------------\\
        Edit_Service(service) {
            console.log("Service edit",service);
            this.Fetch_Service(service.id);
            this.reset_Form();
            this.service = service;
            this.currency_id = this.service.currency_id;
            this.currentIndex = this.service.currentIndexPrice;
            this.editmode = true;
            this.$bvModal.show("New_Service");
        },

        //----------------------------------Create new service ----------------\\
        Create_Service() {
            this.SubmitProcessing = true;
            axios
                .post("serviceProducts", {
                    name: this.service.name,
                    price: this.service.price,
                    currency_id: this.currency_id,
                })
                .then((response) => {
                    this.SubmitProcessing = false;
                    Fire.$emit("Event_Service");
                    this.makeToast(
                        "success",
                        this.$t("Create.TitleService"),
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

        //---------------------------------- Update service ----------------\\
        Update_Service() {
            this.SubmitProcessing = true;
            axios
                .put("serviceProducts/" + this.service.id, {
                    name: this.service.name,
                    price: this.service.price,
                    currency_id: this.currency_id,
                })
                .then((response) => {
                    this.SubmitProcessing = false;
                    Fire.$emit("Event_Service");
                    this.makeToast(
                        "success",
                        this.$t("Update.TitleCat"),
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

        reset_Form() {
            this.service = {
                id: "",
                name: "",
                price: "",
            };
        },

        //--------------------------- Remove service----------------\\
        Remove_Service(id) {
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
                        .delete("serviceProducts/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.ServiceDeleted"),
                                "success"
                            );

                            Fire.$emit("Delete_Service");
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
        //fetch service for update 
        Fetch_Service(id) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get(
                    "serviceProducts/" +id 
                )
                .then((response) => {
                    console.log('response',response.data.data);
                    this.services = response.data.data;
                   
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
        //--------------------------services ---------------------------\\

        Get_Service(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get(
                    "serviceProducts?page=" +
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
                    console.log('response',response.data.data);
                    this.services = response.data.data;
                    this.currencies = response.data.currencies;
                    this.currentIndex = response.data.currentIndex;
                    this.currency_id = response.data.currency_id;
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
    }, //end Methods

    //----------------------------- Created function-------------------

    created: function () {
        this.Get_Service(1);

        Fire.$on("Event_Service", () => {
            setTimeout(() => {
                this.Get_Service(this.serverParams.page);
                this.$bvModal.hide("New_Service");
            }, 500);
        });

        Fire.$on("Delete_Service", () => {
            setTimeout(() => {
                this.Get_Service(this.serverParams.page);
            }, 500);
        });
    },
};
</script>
