<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('ListCargo')" :folder="$t('Purchases')" />

            <div class="mr-5">
                <a href="https://youtu.be/6INN7HVZqKY" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>


        <div v-if="isLoading" class="loading_page spinner spinner-primary mr-3"></div>


        <div v-else>
            <b-row>
                <!-- ICON BG -->
                <b-col lg="4" md="6" sm="12">
                    <b-card  class="card-icon-bg card-icon-bg-primary o-hidden mb-30 text-center">
                        <i class="i-Full-Cart"></i>
                        <div class="content">
                            <p class="text-muted mt-2 mb-0"> {{ $t("Total_Quantities") }}  </p>
                            <p class="text-primary text-24 line-height-1 mb-2">  {{ total_items }}  </p>
                        </div>
                    </b-card>
                </b-col>

                <b-col lg="4" md="6" sm="12">
                    <b-card class="card-icon-bg card-icon-bg-primary o-hidden mb-30 text-center" >
                        <i class="i-Add-Cart"></i>
                        <div class="content">
                            <p class="text-muted mt-2 mb-0"> {{ $t("Total_Received") }} </p>
                            <p class="text-primary text-24 line-height-1 mb-2" >{{ total_received }}</p>
                        </div>
                    </b-card>
                </b-col>


                <b-col lg="4" md="6" sm="12">
                    <b-card class="card-icon-bg card-icon-bg-primary o-hidden mb-30 text-center" >
                            <i class="i-Receipt"></i>
                            <div class="content">
                                <p class="text-muted mt-2 mb-0"> {{ $t("Total_Pending") }} </p>
                                <p class="text-primary text-24 line-height-1 mb-2" > {{ total_pending }} </p>
                            </div>
                        </b-card>
                </b-col>
            </b-row>
            <vue-good-table
                mode="remote"
                :columns="columns"
                :totalRows="serverParams.totalRows"
                :rows="cargos"
                
                @on-page-change="onPageChange"
                @on-per-page-change="onPerPageChange"
                @on-sort-change="onSortChange"
                @on-search="onSearch"
                :select-options="{
                    enabled: true,
                    clearSelectionText: '',
                }"
                @on-selected-rows-change="selectionChanged"
                :search-options="{ enabled: true, placeholder: $t('Search_this_table'), }"
                :pagination-options="{
                    enabled: true,
                    mode: 'records',
                    nextLabel: 'next',
                    prevLabel: 'prev',
                }"
                styleClass="table-hover tableOne vgt-table">
                <div slot="selected-row-actions">
                    <button 
                        class="btn btn-danger" @click="delete_by_selected()" 
                        v-if=" currentUserPermissions && currentUserPermissions.includes( 'delete_cargo')" > {{ $t("Del") }} 
                    </button>

                
                </div>
                <div slot="table-actions" class="mt-2 mb-3">
                    
                    <b-button variant="outline-info ripple m-1" size="sm" v-b-toggle.sidebar-right>
                        <i class="i-Filter-2"></i>
                        {{ $t("Filter") }}
                    </b-button>

                    <b-button
                        @click="createCargo()"
                        size="sm"
                        variant="btn btn-primary btn-icon m-1"
                        v-if="currentUserPermissions && currentUserPermissions.includes('add_cargo')"
                    > <i class="i-Add"></i> {{ $t("Add") }}
                    </b-button>
                    
                </div>

                <template slot="table-row" slot-scope="props">

                    
                    <span v-if="props.column.field == 'actions'">
                        <a @click="Update_Cargo(props.row)"
                            v-if="currentUserPermissions && currentUserPermissions.includes('edit_cargo')" 
                            title="Edit"
                            class="cursor-pointer"
                            v-b-tooltip.hover
                        > <i class="i-Edit text-25 text-success"></i>
                        </a>
                        <a v-if=" currentUserPermissions && currentUserPermissions.includes( 'delete_cargo')"
                            @click="Remove_Cargo(props.row.id)"
                            v-b-tooltip.hover
                            title="Delete"
                            class="cursor-pointer" >
                            <i class="i-Close-Window text-25 text-danger"></i>
                        </a>
                    </span>

                     <div v-else-if="props.column.field == 'status'">
                        <span
                            v-if="props.row.status == 'received'"
                            class="badge badge-outline-success"
                            >{{ $t("Received") }}</span
                        >
                        <span
                            v-else-if="props.row.status == 'pending'"
                            class="badge badge-outline-info"
                            >{{ $t("Pending") }}</span
                        >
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
                    <!-- Send date  -->
                    <b-col md="12">
                         <b-form-group :label="$t('send_date')">
                            <b-form-input v-if="dateFormat === CONSTANTS.GREGORIAN"
                                v-model="serverParams.columnFilters.send_date"
                                type="date" >
                            </b-form-input>
                            <!-- Hijri-Shamsi Date Picker -->
                            <shamsi-date-picker  v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                mode="single"
                                :column="1"
                                v-model="serverParams.columnFilters.send_date"
                                :styles="styles"
                                locale="fa"
                                :locale-config="localeConfigs"
                            />
                        </b-form-group>
                    </b-col>

                    <!-- Received date  -->
                    <b-col md="12">
                         <b-form-group :label="$t('received_date')">
                            <b-form-input v-if="dateFormat === CONSTANTS.GREGORIAN"
                                v-model="serverParams.columnFilters.received_date"
                                type="date" >
                            </b-form-input>
                            <!-- Hijri-Shamsi Date Picker -->
                            <shamsi-date-picker  v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                mode="single"
                                :column="1"
                                v-model="serverParams.columnFilters.received_date"
                                :styles="styles"
                                locale="fa"
                                :locale-config="localeConfigs"
                            />
                        </b-form-group>
                    </b-col>

                  

                    <!-- Supplier  -->
                    <b-col md="12">
                        <b-form-group :label="$t('Choose_Supplier')">
                            <v-select
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Supplier')"
                                v-model="serverParams.columnFilters.supplier_id"
                                :options="suppliers.map((supplier) => ({ label: supplier.name, value: supplier.id,}))"
                            />
                        </b-form-group>
                    </b-col>

                    <!-- Cargo  -->
                    <b-col md="12">
                        <b-form-group :label="$t('Choose_Cargo')">
                            <v-select
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Cargo')"
                                v-model="serverParams.columnFilters.cargo_id"
                                :options="people_cargos.map((cargo) => ({ label: cargo.name, value: cargo.id,}))"
                            />
                        </b-form-group>
                    </b-col>

                    <!-- Status  -->
                    <b-col md="12">
                        <b-form-group :label="$t('Choose_status')">
                            <v-select
                                v-model="serverParams.columnFilters.status"
                                :reduce="(label) => label.value"
                                :placeholder="$t('Choose_Status')"
                                :options="[
                                    { label: 'Pending', value: 'pending' },
                                    { label: 'received', value: 'received' },
                                   
                                ]"
                            ></v-select>
                        </b-form-group>
                    </b-col>

            

                    <b-col md="6" sm="12">
                        <b-button
                            @click="fetchCargos()"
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


        <!-- Add & Edit Cargo -->
        <CargoForm
            :cargo="cargo"
            :editmode="editmode"
            @submit="handleCargoSubmit"
        />
    </div>
</template>

<script>
import { mapGetters, mapActions } from "vuex";
import CargoForm from "./CargoForm.vue";
import * as CONSTANTS from './../../../../store/constants.js';


export default {
    metaInfo: {
        title: "Users",
    },
    components: {
        CargoForm,
    },
    data() {
        return {
            columns: [
                {
                    label: this.$t("send_date"),
                    field: "send_date_display",
                },
                {
                    label: this.$t("supplier"),
                    field: "supplier.name",
              
                },
                {
                    label: this.$t("Cargo"),
                    field: "cargo.name",
                },
                {
                    label: this.$t("Quantity"),
                    field: "quantity",
            
                },
                {
                    label: this.$t("Unit"),
                    field: "unit.name",
                },
                {
                    label: this.$t("builti_number"),
                    field: "builti_number",
                },
                {
                    label: this.$t("Status"),
                    field: "status",
                },
                {
                    label: this.$t("received_date"),
                    field: "received_date_display",
                },
                {
                    label: this.$t("Description"),
                    field: "description",
                },
                {
                    label: this.$t("Action"),
                    field: "actions",
                    width: "100px",
                },
            ],
            editmode: false,
            cargo: null,

            filter : {
                send_date : '',
                received_date : '',
                supplier: '',
                cargo: '',
                status: '',
            },
            
            selectedIds: [],
        };
    },

    computed: {
        ...mapGetters("cargo", ["cargos","suppliers","people_cargos", "isLoading", "serverParams","total_items","total_received","total_pending"]),
        ...mapGetters(["currentUserPermissions", "currentUser","dateFormat"]),
        CONSTANTS() {
            return CONSTANTS;
        },
    },

    methods: {
        ...mapActions("cargo", ["fetchCargos", "addCargo", "editCargo", "deleteCargo", "updateServerParams", "deleteCargoBySelection"]),

        selectionChanged({ selectedRows }) {
            this.selectedIds = [];
            selectedRows.forEach((row, index) => {
                this.selectedIds.push(row.id);
            });
        },

        Reset_Filter() {
            // Reset all filters to their default values
            this.serverParams.columnFilters = {
                send_date: null,
                received_date: null,
                supplier_id: null,
                cargo_id: null,
                status: null,
            };

            // Fetch cargos with the reset filters
            this.fetchCargos();
        },
        createCargo() {
            this.editmode = false;
            this.$bvModal.show("cargoFormModel");
        },

        Update_Cargo(updatedCargo) {
            this.editmode = true;
            this.cargo = { ...updatedCargo };
            console.log("Passing cargo to CargoForm:", this.cargo);
            this.$bvModal.show("cargoFormModel");
        },

        async handleCargoSubmit({ cargo, editmode }) {
            try {
                if (editmode) {
                    await this.editCargo(cargo);
                    this.makeToast("success", this.$t("Cargo Updated Successfully"), this.$t("Success"));
                } else {
                    await this.addCargo(cargo);
                    this.makeToast("success", this.$t("Cargo Added Successfully"), this.$t("Success"));
                }
                this.$bvModal.hide("cargoFormModel");
            } catch (error) {
                console.error("Error handling cargo submission:", error);
                this.makeToast("danger", this.$t("An error occurred. Please try again."), this.$t("Failed"));
            }
        },

        Remove_Cargo(id) {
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
                    
                    this.deleteCargo(id).then(() => {
                            
                            this.makeToast("success", this.$t("Delete.Deleted"), this.$t("Delete.CargoDeleted"));
                            this.fetchCargos();
                        })
                        .catch(() => {
                            
                            this.makeToast("danger", this.$t("Delete.Failed"), "this Cargo already linked with other operation");
                        });
                }
            });
        },

        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateServerParams({ page: currentPage });
                this.fetchCargos();
            }
        },

        onPerPageChange({ currentPerPage }) {
            if (this.serverParams.perPage !== currentPerPage) {
                this.updateServerParams({ perPage: currentPerPage, page: 1 });
                this.fetchCargos();
            }
        },

        onSearch(value) {
            this.updateServerParams({ search: value.searchTerm });
            this.fetchCargos();
        },
        //------ Toast
        makeToast(variant, msg, title) {
            this.$root.$bvToast.toast(msg, {
                title: title,
                variant: variant,
                solid: true,
            });
        },

        //---- Delete cargos by selection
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
                   
                    this.deleteCargoBySelection(this.selectedIds).then(() => {
                            this.makeToast("success", this.$t("Delete.Deleted"), this.$t("Delete.CargoDeleted"));
                            this.fetchCargos();
                        })
                        .catch(() => {
                            this.makeToast("danger", this.$t("Delete.Failed"), "this Cargo already linked with other operation");
                        });
                }
            });
        },
    },

    created() {
        this.fetchCargos();
    },
};
</script>
