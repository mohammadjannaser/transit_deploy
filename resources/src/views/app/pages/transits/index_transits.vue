<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('ListTransit')" :folder="$t('Transits')" />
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
                            <p class="text-muted mt-2 mb-0"> {{ $t("Total_Completed") }} </p>
                            <p class="text-primary text-24 line-height-1 mb-2" >{{ total_completed }}</p>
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
                :rows="transits"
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
                    <button class="btn btn-danger" @click="delete_by_selected()" > {{ $t("Del") }} </button>
                </div>
                <div slot="table-actions" class="mt-2 mb-3">
                    
                    <b-button variant="outline-info ripple m-1" size="sm" v-b-toggle.sidebar-right>
                        <i class="i-Filter-2"></i>
                        {{ $t("Filter") }}
                    </b-button>

                    <b-button
                        @click="createTransit()"
                        size="sm"
                        variant="btn btn-primary btn-icon m-1"
                    > <i class="i-Add"></i> {{ $t("Add") }}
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
                                <template v-slot:button-content class="_r_btn border-0">
                                    <span class="_dot _r_block-dot bg-dark"></span>
                                    <span class="_dot _r_block-dot bg-dark"></span>
                                    <span class="_dot _r_block-dot bg-dark"></span>
                                </template>
                                
                                <b-dropdown-item
                                    @click="createJourneyLog(props.row)">
                                    <i class="nav-icon i-Pen-2 font-weight-bold mr-2"></i>
                                    {{ $t("Add_Journey_Log") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    @click="showJourneyLog(props.row)">
                                    <i class="nav-icon i-Pen-2 font-weight-bold mr-2"></i>
                                    {{ $t("Show_Journey_Log") }}
                                </b-dropdown-item>

                                <!-- In the dropdown menu, add this item: -->
                                <b-dropdown-item
                                    @click="printTransit(props.row)">
                                    <i class="nav-icon i-Printer font-weight-bold mr-2"></i>
                                    {{ $t("Print_Transit_Info") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    @click="Update_Transit(props.row)">
                                    <i class="nav-icon i-Pen-2 font-weight-bold mr-2"></i>
                                    {{ $t("Edit_Transit") }}
                                </b-dropdown-item>

                                <b-dropdown-item
                                    title="Delete"
                                    @click="Remove_Transit(props.row.id)">
                                    <i class="nav-icon i-Close-Window font-weight-bold mr-2"></i>
                                    {{ $t("Delete_Transit") }}
                                </b-dropdown-item>
                            </b-dropdown>
                        </div>
                    </span>

                     <div v-else-if="props.column.field == 'status'">

                        <span class="badge" :class="getStatusBadgeClass(props.row.status)">
                            {{ getStatusText(props.row.status) }}
                        </span>
                        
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
            shadow>
            <div class="px-3 py-2">
                <b-row>
                    <!-- Send date  -->
                    <b-col md="12">
                         <b-form-group :label="$t('start_date')">
                            <b-form-input v-if="dateFormat === CONSTANTS.GREGORIAN"
                                v-model="serverParams.columnFilters.start_date"
                                type="date" >
                            </b-form-input>
                            <!-- Hijri-Shamsi Date Picker -->
                            <shamsi-date-picker  v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                mode="single"
                                :column="1"
                                v-model="serverParams.columnFilters.start_date"
                                :styles="styles"
                                locale="fa"
                                :locale-config="localeConfigs"
                            />
                        </b-form-group>
                    </b-col>

                    <!-- Received date  -->
                    <b-col md="12">
                         <b-form-group :label="$t('arrival_date')">
                            <b-form-input v-if="dateFormat === CONSTANTS.GREGORIAN"
                                v-model="serverParams.columnFilters.arrival_date"
                                type="date" >
                            </b-form-input>
                            <!-- Hijri-Shamsi Date Picker -->
                            <shamsi-date-picker  v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                                mode="single"
                                :column="1"
                                v-model="serverParams.columnFilters.arrival_date"
                                :styles="styles"
                                locale="fa"
                                :locale-config="localeConfigs"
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
                                    { label: 'departured', value: 'departured' },
                                    { label: 'Arrived', value: 'arrived' },
                                    { label: 'Delayed', value: 'delayed' },
                                    { label: 'Canceled', value: 'cancelled' },
                                    { label: 'Completed', value: 'completed' },
                                ]"
                            ></v-select>
                        </b-form-group>
                    </b-col>

            

                    <b-col md="6" sm="12">
                        <b-button
                            @click="fetchTransits()"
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
                            size="sm">
                            <i class="i-Power-2"></i>
                            {{ $t("Reset") }}
                        </b-button>
                    </b-col>
                </b-row>
            </div>
        </b-sidebar>


        <!-- Print Transit Modal -->
        <b-modal id="PrintTransitModal" size="xl" hide-footer>
            <template #modal-header="{ close }">
                <h5 class="modal-title">{{ $t('Print_Transit_Information') }}</h5>
                <button type="button" class="close" @click="close" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </template>
            
            <PrintTransit
                v-if="transitToPrint"
                :transit="transitToPrint"
                :journeyLogs="journeyLogsToPrint"
            />
            
        </b-modal>
         <!-- Add & Edit Transit -->

         
        <CreateJourneyLog
            :transit="transit"
            :editmode="editmode"
            :stations="stations"
            @submit="handleJourneyLogSubmit"
        />

        <ShowJourneyLogs
            :transit="transit"
            :stations="stations"
            @edit-journey-log="handleEditJourneyLog"
        />


        <!-- Add & Edit Transit -->
        <CreateTransit
            :transit="transit"
            :editmode="editmode"
            @submit="handleTransitSubmit"
        />
    </div>
</template>

<script>
import { mapGetters, mapActions } from "vuex";
import CreateTransit from "./create_transit.vue";
import CreateJourneyLog from "./create_journey_log.vue";
import * as CONSTANTS from './../../../../store/constants.js';
import ShowJourneyLogs from "./show_journey_logs.vue"; // Add this import

import PrintTransit from "./print_transit.vue";
export default {
    metaInfo: {
        title: "Transits List",
    },
    components: {
        CreateTransit,
        CreateJourneyLog,
        ShowJourneyLogs,
        PrintTransit,

    },
    data() {
        return {
            columns: [
                {
                    label: this.$t("start_date"),
                    field: "start_date_display",
                },
                {
                    label: this.$t("exporter"),
                    field: "exporter",
              
                },
                {
                    label: this.$t("importer"),
                    field: "importer",
                },
                {
                    label: this.$t("serial_number"),
                    field: "serial_number",
            
                },
                {
                    label: this.$t("track_number"),
                    field: "track_number",
                },
                
                {
                    label: this.$t("Status"),
                    field: "status",
                },
                
                {
                    label: this.$t("arrival_date"),
                    field: "arrival_date_display",
                },
                
                {
                    label: this.$t("Action"),
                    field: "actions",
                    width: "100px",
                },
            ],

            // Add this data property
            printModalVisible: false,
            transitToPrint: null,
            journeyLogsToPrint: [],

            editmode: false,
            transit: null,
            journeyLog: null,

            selectedTransit: null,
            selectedJourneyLog: null,
            journeyLogEditMode: false,

            filter : {
                start_date : '',
                arrival_date : '',
                status: '',
            },
            
            selectedIds: [],
        };
    },

    computed: {
        ...mapGetters("transits", ["transits","stations", "isLoading", "serverParams","total_items","total_completed","total_pending"]),
        ...mapGetters(["currentUserPermissions", "currentUser","dateFormat","setting"]),
        CONSTANTS() {
            return CONSTANTS;
        },
    },

    methods: {
        ...mapActions("transits", [
            "fetchJourneyLog", 
            "addJourneyLog", 
            "editJourneyLog", 
            "deleteJourneyLog", 
            "fetchTransits", 
            "addTransit", 
            "editTransit", 
            "deleteTransit",
            "setTransit",
            "clearJourneyLog", 
            "updateServerParams", 
            "deleteTransitBySelection",
            "fetchJourneyLogsForTransit",

            ]),

        selectionChanged({ selectedRows }) {
            this.selectedIds = [];
            selectedRows.forEach((row, index) => {
                this.selectedIds.push(row.id);
            });
        },

        // Add this method
        async printTransit(transit) {
            try {
                this.isLoading = true;
                this.transitToPrint = { ...transit };
                
                // Fetch journey logs for this transit
                const response = await this.fetchJourneyLogsForTransit(transit.id);
                console.log("Journey Logs Response:", response);
                this.journeyLogsToPrint = response.data.journey_logs || [];
                this.transitToPrint = response.data.transit;
                
                // Show print modal
                this.$bvModal.show("PrintTransitModal");
            } catch (error) {
                console.error("Error fetching journey logs:", error);
                this.makeToast("danger", this.$t("Failed_to_load_journey_logs"), this.$t("Error"));
            } finally {
                this.isLoading = false;
            }
        },

        Reset_Filter() {
            // Reset all filters to their default values
            this.serverParams.columnFilters = {
                start_date: null,
                arrival_date: null,
                status: null,
            };

            // Fetch transits with the reset filters
            this.fetchTransits();
        },
        createTransit() {
            this.editmode = false;
            this.$bvModal.show("CreateTransitModel");
        },

        createJourneyLog(updatedTransit) {
            this.editmode = false;
            this.transit = { ...updatedTransit };
            this.$bvModal.show("CreateJourneyLogModel");
        },



        // Update the showJourneyLog method
        async showJourneyLog(updatedTransit) {
            this.transit = { ...updatedTransit };

            // IMPORTANT: set active transit in Vuex
            await this.setTransit(this.transit);
            await this.clearJourneyLog();
            
            // Open modal AFTER transit is set
            this.$bvModal.show("ShowJourneyLogsModel");
        },


        Update_Transit(updatedTransit) {
            this.editmode = true;
            this.transit = { ...updatedTransit };
            console.log("Passing transit to CreateTransit:", this.transit);
            this.$bvModal.show("CreateTransitModel");
        },

        async handleTransitSubmit({ transit, editmode }) {
            try {
                if (editmode) {
                    await this.editTransit(transit);
                    this.makeToast("success", this.$t("Transit Updated Successfully"), this.$t("Success"));
                } else {
                    await this.addTransit(transit);
                    this.makeToast("success", this.$t("Transit Added Successfully"), this.$t("Success"));
                    this.transit = {
                        'status': 'pending',
                        'start_date': new Date().toISOString().slice(0, 10),

                    };
                }
                this.$bvModal.hide("CreateTransitModel");
            } catch (error) {
                console.error("Error handling transit submission:", error);
                this.makeToast("danger", this.$t("An error occurred. Please try again."), this.$t("Failed"));
            }
        },


        async handleJourneyLogSubmit({ journeyLog, editmode }) {
            try {
                if (editmode) {
                    await this.editJourneyLog(journeyLog);
                    this.makeToast("success", this.$t("Transit Updated Successfully"), this.$t("Success"));
                } else {
                    await this.addJourneyLog(journeyLog);
                    this.makeToast("success", this.$t("Transit Added Successfully"), this.$t("Success"));
                    this.journeyLog = {};
                }
                this.$bvModal.hide("CreateTransitModel");
            } catch (error) {
                console.error("Error handling transit submission:", error);
                this.makeToast("danger", this.$t("An error occurred. Please try again."), this.$t("Failed"));
            }
        },

        Remove_Transit(id) {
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
                    
                    this.deleteTransit(id).then(() => {
                            
                            this.makeToast("success", this.$t("Delete.Deleted"), this.$t("Delete.TransitDeleted"));
                            this.fetchTransits();
                        })
                        .catch(() => {
                            
                            this.makeToast("danger", this.$t("Delete.Failed"), "this Transit already linked with other operation");
                        });
                }
            });
        },

        onPageChange({ currentPage }) {
            if (this.serverParams.page !== currentPage) {
                this.updateServerParams({ page: currentPage });
                this.fetchTransits();
            }
        },

        onPerPageChange({ currentPerPage }) {
            if (this.serverParams.perPage !== currentPerPage) {
                this.updateServerParams({ perPage: currentPerPage, page: 1 });
                this.fetchTransits();
            }
        },

        onSearch(value) {
            this.updateServerParams({ search: value.searchTerm });
            this.fetchTransits();
        },
        //------ Toast
        makeToast(variant, msg, title) {
            this.$root.$bvToast.toast(msg, {
                title: title,
                variant: variant,
                solid: true,
            });
        },

        //---- Delete transits by selection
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
                   
                    this.deleteTransitBySelection(this.selectedIds).then(() => {
                            this.makeToast("success", this.$t("Delete.Deleted"), this.$t("Delete.TransitDeleted"));
                            this.fetchTransits();
                        })
                        .catch(() => {
                            this.makeToast("danger", this.$t("Delete.Failed"), "this Transit already linked with other operation");
                        });
                }
            });
        },

        getStatusBadgeClass(status) {
            const classes = {
                pending: 'badge-warning',
                departured: 'badge-info',
                arrived: 'badge-success',
                delayed: 'badge-danger',
                cancelled: 'badge-secondary',
                completed: 'badge-primary',
            };
            return classes[status] || 'badge-secondary';
        },

          getStatusText(status) {
            const statusMap = {
                pending: this.$t('Pending'),
                departured: this.$t('Departured'),
                arrived: this.$t('Arrived'),
                delayed: this.$t('Delayed'),
                cancelled: this.$t('Cancelled'),
                completed: this.$t('Completed'),
            };
            return statusMap[status] || status;
            },
    },

    created() {
        this.fetchTransits();
    },
};
</script>
