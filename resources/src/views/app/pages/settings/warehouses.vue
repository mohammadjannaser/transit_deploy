<template>
    <div class="main-content">
        <breadcumb :page="$t('Warehouses')" :folder="$t('Settings')" />
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <b-card class="wrapper" v-if="!isLoading">
            <vue-good-table
                mode="remote"
                :columns="columns"
                :totalRows="totalRows"
                :rows="warehouses"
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
                        @click="New_Warehouse()"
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
                            @click="Edit_Warehouse(props.row)"
                            title="Edit"
                            v-b-tooltip.hover
                        >
                            <i class="i-Edit text-25 text-success"></i>
                        </a>
                        <a
                            v-if="props.row.id != 1"
                            title="Delete"
                            v-b-tooltip.hover
                            @click="Remove_Warehouse(props.row.id)"
                        >
                            <i class="i-Close-Window text-25 text-danger"></i>
                        </a>
                    </span>
                    <span v-else-if="props.column.field == 'logo'">
                        <b-img
                            thumbnail
                            height="50"
                            width="50"
                            fluid
                            :src="'/images/logos/' + props.row.logo"
                            alt="image"
                        ></b-img>
                    </span>
                </template>
            </vue-good-table>
        </b-card>

        <validation-observer ref="Create_Warehouse">
            <b-modal
                hide-footer
                size="lg"
                id="New_Warehouse"
                :title="editmode ? $t('Edit') : $t('Add')"
            >
                <b-form @submit.prevent="Submit_Warehouse">
                    <b-row>
                        <!-- Name -->
                        <b-col md="6">
                            <validation-provider
                                name="Name"
                                :rules="{ required: true }"
                                v-slot="validationContext"
                            >
                                <b-form-group :label="$t('Name') + ' ' + '*'">
                                    <b-form-input
                                        :placeholder="
                                            $t('Enter_Name_Warehouse')
                                        "
                                        :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        aria-describedby="Name-feedback"
                                        label="Name"
                                        v-model="warehouse.name"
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
                       
                        <!-- Phone -->
                        <b-col md="6">
                            <b-form-group :label="$t('invoice_slogan')">
                                <b-form-input
                                    :placeholder="$t('invoice_slogan')"
                                    label="Foooter"
                                    v-model="warehouse.footer"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>
                        <!-- Phone -->
                        <b-col md="6">
                            <b-form-group :label="$t('Phone')">
                                <b-form-input
                                    :placeholder="$t('Enter_Phone_Warehouse')"
                                    label="Phone"
                                    v-model="warehouse.mobile"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Country -->
                        <b-col md="6">
                            <b-form-group :label="$t('Country')">
                                <b-form-input
                                    :placeholder="$t('Enter_Country_Warehouse')"
                                    label="Country"
                                    v-model="warehouse.country"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Adress -->
                        <b-col md="6">
                            <b-form-group :label="$t('Adress')">
                                <b-form-input
                                    :placeholder="$t('Adress')"
                                    label="Adress"
                                    v-model="warehouse.city"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        <!-- Email -->
                        <b-col md="6">
                            <b-form-group :label="$t('Email')">
                                <b-form-input
                                    :placeholder="$t('Enter_Email_Warehouse')"
                                    label="Email"
                                    v-model="warehouse.email"
                                ></b-form-input>
                            </b-form-group>
                        </b-col>

                        
                        <!-- Type Section -->
                        <b-col md="6" sm="12">
                            <validation-provider
                                name="Type"
                                :rules="{ required: true }"
                                 v-slot="validationContext"
                            >
                                <b-form-group :label="$t('Type') + ' ' + '*'">
                                    <v-select
                                        :reduce="(label) => label.value"
                                        v-model="warehouse.type"
                                        :placeholder="$t('Type')"
                                       :state="
                                            getValidationState(
                                                validationContext
                                            )
                                        "
                                        :options="[
                                            {
                                                label: $t('branch'),
                                                value: 'branch',
                                            },
                                            {
                                                label: $t('Warehouse'),
                                                value: 'warehouse',
                                            }
                                        ]"
                                    ></v-select>
                                </b-form-group>
                                <b-form-invalid-feedback id="Name-feedback"> {{ validationContext.errors[0] }} </b-form-invalid-feedback>
                            </validation-provider>
                        </b-col>



                        <!-- Avatar -->
                        <b-col md="6" sm="12" class="mb-3">
                            <validation-provider
                                name="Avatar"
                                ref="Avatar"
                                rules="mimes:image/*"
                            >
                                <b-form-group
                                    slot-scope="{ validate, valid, errors }"
                                    :label="$t('image')"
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
                            <b-form-group v-if="editmode && warehouse.logo">
                                <b-form-checkbox
                                    v-model="removeWarehouseLogo"
                                    :value="true"
                                >
                                    {{ $t("RemoveWarehouseLogo") }}
                                </b-form-checkbox>
                            </b-form-group>
                        </b-col>


                        <b-col md="12" sm="12">
                            <b-form-group >
                                  {{ $t("branch_info") }}
                                  <br>
                                  {{ $t("warehouse_info") }}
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
    </div>
</template>

<script>
import NProgress from "nprogress";
import { localeConfigs, styles } from "../localeConfigs";
export default {
    metaInfo: {
        title: "Warehouse",
    },
    data() {
        return {
            localeConfigs: localeConfigs,
            styles: styles,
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
            date: new Date().toISOString().slice(0, 10),
            removeWarehouseLogo: false,
            selectedIds: [],
            totalRows: "",
            search: "",
            limit: "10",
            warehouses: [],
            editmode: false,
            warehouse: {
                id: "",
                name: "",
                mobile: "",
                email: "",
                zip: "",
                country: "",
                city: "",
                footer: "",
                logo: "",
    
                type: 'branch', // Default type set to 'branch'",
            },
        };
    },

    computed: {
        columns() {
            return [
                {
                    label: this.$t("image"),
                    field: "logo",
                    type: "image",
                    html: true,
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Name"),
                    field: "name",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Type"),
                    field: "type",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("Phone"),
                    field: "mobile",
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
                    label: this.$t("Adress"),
                    field: "city",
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
                    label: this.$t("ZipCode"),
                    field: "zip",
                    tdClass: "text-left",
                    thClass: "text-left",
                },
                {
                    label: this.$t("footer"),
                    field: "footer",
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
        //---- update Params Table
        updateParams(newProps) {
            this.serverParams = Object.assign({}, this.serverParams, newProps);
        },

        //---- Event Page Change
        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateParams({ page: currentPage });
                this.Get_Warehouses(currentPage);
            }
        },

        //---- Event Per Page Change
        onPerPageChange({ currentPerPage }) {
            if (this.limit !== currentPerPage) {
                this.limit = currentPerPage;
                this.updateParams({ page: 1, perPage: currentPerPage });
                this.Get_Warehouses(1);
            }
        },



        //---- Event Sort Change

        onSortChange(params) {
            this.updateParams({
                sort: {
                    type: params[0].type,
                    field: params[0].field,
                },
            });
            this.Get_Warehouses(this.serverParams.page);
        },

        //---- Event Search
        onSearch(value) {
            this.search = value.searchTerm;
            this.Get_Warehouses(this.serverParams.page);
        },
        async onFileSelected(e) {
            const { valid } = await this.$refs.Avatar.validate(e);

            if (valid) {
                console.log("valid");
                console.log("file", e.target.files[0]);
                this.warehouse.logo = e.target.files[0];
            } else {
                this.warehouse.logo = "";
            }
        },
        //---- Validation State Form
        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },

        //------------- Submit Validation Create & Edit Warehouse
        Submit_Warehouse() {
            this.$refs.Create_Warehouse.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    if (!this.editmode) {
                        this.Create_Warehouse();
                    } else {
                        this.Update_Warehouse();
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

        //------------------------------ Modal (create Warehouse) -------------------------------\\
        New_Warehouse() {
            this.reset_Form();
            console.log("date", this.date);
            this.editmode = false;
            this.$bvModal.show("New_Warehouse");
        },

        //------------------------------ Modal (Update Warehouse) -------------------------------\\
        Edit_Warehouse(warehouse) {
            this.reset_Form();
            this.warehouse = warehouse;
  
            console.log("warehouse from edit", warehouse);
            this.editmode = true;
            this.$bvModal.show("New_Warehouse");
        },

        //--------------------------Get ALL warehouses ---------------------------\\

        Get_Warehouses(page) {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get(
                    "warehouses?page=" +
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
                    this.warehouses = response.data.data;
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

        //------------------------------- Create Warehouse ------------------------\\
        Create_Warehouse() {
            this.SubmitProcessing = true;
            var self = this;

            let formData = new FormData();
            formData.append("name", self.warehouse.name);
            formData.append("mobile", self.warehouse.mobile);
            formData.append("email", self.warehouse.email);
            formData.append("city", self.warehouse.city);
            formData.append("country", self.warehouse.country);
            formData.append("footer", self.warehouse.footer);
            formData.append("zip", self.warehouse.zip);
      
            formData.append("type", self.warehouse.type);
            formData.append("remove_warehouse_logo", self.removeWarehouseLogo);

            if (self.warehouse.logo) {
                formData.append("logo", self.warehouse.logo);
            }
            axios
                .post("/warehouses", formData, {
                    headers: {
                        "Content-Type": "multipart/form-data",
                    },
                })
                .then((response) => {
                    this.SubmitProcessing = false;
                    Fire.$emit("Event_Warehouse");
                    this.makeToast(
                        "success",
                        this.$t("Create.TitleWarhouse"),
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

        //------------------------------- Update Warehouse ------------------------\\
        Update_Warehouse() {
            this.SubmitProcessing = true;
            var self = this;

            let formData = new FormData();
            formData.append("name", self.warehouse.name);
            formData.append("mobile", self.warehouse.mobile ?? "");
            formData.append("email", self.warehouse.email ?? "");
            formData.append("city", self.warehouse.city ?? "");
            formData.append("country", self.warehouse.country ?? "");
            formData.append("footer", self.warehouse.footer ?? "");
            formData.append("zip", self.warehouse.zip ?? "");
            formData.append("type", self.warehouse.type);
       
            formData.append("remove_warehouse_logo", self.removeWarehouseLogo);
            formData.append("_method", "put");
            if (self.warehouse.logo) {
                formData.append("logo", self.warehouse.logo);
            }
            axios
                .post("warehouses/" + this.warehouse.id, formData)
                .then((response) => {
                    this.SubmitProcessing = false;
                    Fire.$emit("Event_Warehouse");

                    this.makeToast(
                        "success",
                        this.$t("Update.TitleWarhouse"),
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

        //------------------------------- reset Form ------------------------\\
        reset_Form() {
            this.warehouse = {
                id: "",
                name: "",
                mobile: "",
                email: "",
                zip: "",
                country: "",
                city: "",
                footer: "",
                logo: "",
       
                type: "branch",
                removeWarehouseLogo: false,
            };
        },

        //------------------------------- Delete Warehouse ------------------------\\
        Remove_Warehouse(id) {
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
                        .delete("warehouses/" + id)
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.WarehouseDeleted"),
                                "success"
                            );

                            Fire.$emit("Delete_Warehouse");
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

        //---- Delete units by selection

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
                        .post("warehouses/delete/by_selection", {
                            selectedIds: this.selectedIds,
                        })
                        .then(() => {
                            this.$swal(
                                this.$t("Delete.Deleted"),
                                this.$t("Delete.WarehouseDeleted"),
                                "success"
                            );

                            Fire.$emit("Delete_Warehouse");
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

    created: function () {
        this.Get_Warehouses(1);

        Fire.$on("Event_Warehouse", () => {
            setTimeout(() => {
                this.Get_Warehouses(this.serverParams.page);
                this.$bvModal.hide("New_Warehouse");
            }, 500);
        });

        Fire.$on("Delete_Warehouse", () => {
            setTimeout(() => {
                this.Get_Warehouses(this.serverParams.page);
            }, 500);
        });
    },
};
</script>
