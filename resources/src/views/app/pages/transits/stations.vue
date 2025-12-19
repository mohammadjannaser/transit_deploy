<template>
  <div class="main-content">
    <div class="d-flex justify-content-between">
      <breadcumb :page="$t('Station')" :folder="$t('Transit')"/>
    </div>
  <div v-if="isLoading" class="loading_page spinner spinner-primary mr-3"></div>
    <b-card class="wrapper" v-if="!isLoading">
      <vue-good-table
        mode="remote"
        :columns="columns"
        :totalRows="totalRows"
        :rows="stations"
        @on-page-change="onPageChange"
        @on-per-page-change="onPerPageChange"
        @on-sort-change="onSortChange"
        @on-search="onSearch"
        :search-options="{
        enabled: true,
        placeholder: $t('Search_this_table'),  
      }"
        :select-options="{ 
          enabled: true ,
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
          <button class="btn btn-danger btn-sm" @click="delete_by_selected()">{{$t('Del')}}</button>
        </div>
        <div slot="table-actions" class="mt-2 mb-3">
          

          <b-button
              @click="New_Station()"
              size="sm"
              variant="btn btn-primary btn-icon m-1"> 
              <i class="i-Add"></i> {{ $t("Add") }}
          </b-button>
        </div>

        <template slot="table-row" slot-scope="props">
          <span v-if="props.column.field == 'actions'">
            <a @click="Edit_Station(props.row)" title="Edit" v-b-tooltip.hover>
              <i class="i-Edit text-25 text-success"></i>
            </a>
            <a title="Delete" v-b-tooltip.hover @click="Delete_Station(props.row.id)">
              <i class="i-Close-Window text-25 text-danger"></i>
            </a>
          </span>
        
        </template>
      </vue-good-table>
    </b-card>

    <validation-observer ref="Create_station">
  <b-modal hide-footer size="md" id="New_station" :title="editmode ? $t('Edit') : $t('Add')">
    <b-form @submit.prevent="Submit_Station" enctype="multipart/form-data">
      <b-row>
        <!-- Station Name -->
        <b-col md="12">
          <validation-provider
            name="Station Name"
            :rules="{ required: true, min: 3, max: 20 }"
            v-slot="validationContext"
          >
            <b-form-group :label="$t('StationName') + ' *'">
              <b-form-input
                :placeholder="$t('Enter_Name_Station')"
                :state="getValidationState(validationContext)"
                aria-describedby="Name-feedback"
                v-model="station.name"
              ></b-form-input>
              <b-form-invalid-feedback id="Name-feedback">
                {{ validationContext.errors[0] }}
              </b-form-invalid-feedback>
            </b-form-group>
          </validation-provider>
        </b-col>

        <!-- Station Name -->
        <b-col md="12">
          <validation-provider
            name="Estimated Days"
            :rules="{ required: true, min: 1, max: 3 }"
            v-slot="validationContext"
          >
            <b-form-group :label="$t('Estimated_Days') + ' ' + '*'">
              <b-form-input
                :placeholder="$t('Enter_Estimated_Days')"
                :state="getValidationState(validationContext)"
                aria-describedby="Estimated_Day-feedback"
                v-model="station.estimated_days"
              ></b-form-input>
              <b-form-invalid-feedback id="Estimated_Day-feedback">
                {{ validationContext.errors[0] }}
              </b-form-invalid-feedback>
            </b-form-group>
          </validation-provider>
        </b-col>

        <!-- Station Name -->
        <b-col md="12">
          <validation-provider
            name="Order"
            :rules="{ required: true, min: 1, max: 3 }"
            v-slot="validationContext"
          >
            <b-form-group :label="$t('Order') + ' ' + '*'">
              <b-form-input
                :placeholder="$t('Order')"
                :state="getValidationState(validationContext)"
                aria-describedby="Order-feedback"
                v-model="station.order"
              ></b-form-input>
              <b-form-invalid-feedback id="Order-feedback">
                {{ validationContext.errors[0] }}
              </b-form-invalid-feedback>
            </b-form-group>
          </validation-provider>
        </b-col>


         <!-- Status  -->
          <b-col md="12">
              <b-form-group :label="$t('Transport_Mode') + ' *'">
                  <v-select
                      v-model="station.transport_mode"
                      :reduce="(label) => label.value"
                      :placeholder="$t('Transport_Mode')"
                      :options="[
                          { label: 'Road', value: 'road' },
                          { label: 'Sea', value: 'sea' },
                          { label: 'Air', value: 'air' },
                      ]"
                  ></v-select>
              </b-form-group>
          </b-col>

          <!-- Status  -->
          <b-col md="12">
              <b-form-group :label="$t('location') + ' *'">
                  <v-select
                      v-model="station.location"
                      :reduce="(label) => label.value"
                      :placeholder="$t('location')"
                      :options="[
                          { label: 'Start Point', value: 'start_point' },
                          { label: 'On The Way', value: 'on_the_way' },
                          { label: 'End Point', value: 'end_point' },
                      ]"
                  ></v-select>
              </b-form-group>
          </b-col>


       
        <b-col md="12" class="mt-3">
          <b-button variant="primary" type="submit" :disabled="SubmitProcessing">
            {{ $t('submit') }}
          </b-button>
          <div v-once class="typo__p" v-if="SubmitProcessing">
            <div class="spinner sm spinner-primary mt-3"></div>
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
    title: "Station"
  },
  data() {
    return {
      isLoading: true,
      SubmitProcessing:false,
      serverParams: {
        columnFilters: {},
        sort: {
          field: "id",
          type: "desc"
        },
        page: 1,
        perPage: 10
      },
      selectedIds: [],
      totalRows: "",
      search: "",
      data: new FormData(),
      editmode: false,
      stations: [],
      limit: "10",
      station: {
        id: "",
        name: "",
        estimated_days: 1,
        transport_mode : "road",
        location : "",
        order : "",

      }
    };
  },
  computed: {
    columns() {
      return [
        {
          label: this.$t("Name"),
          field: "name",
          tdClass: "text-left",
          thClass: "text-left"
        },
        {
          label: this.$t("Estimated_Day"),
          field: "estimated_days",
          tdClass: "text-left",
          thClass: "text-left"
        },
        {
          label: this.$t("Transport_Mode"),
          field: "transport_mode",
          tdClass: "text-left",
          thClass: "text-left"
        },
        {
          label: this.$t("Location"),
          field: "location",
          tdClass: "text-left",
          thClass: "text-left"
        },
        {
          label: this.$t("Order"),
          field: "order",
          tdClass: "text-left",
          thClass: "text-left"
        },
        {
          label: this.$t("Action"),
          field: "actions",
          html: true,
          tdClass: "text-right",
          thClass: "text-right",
          sortable: false
        }
      ];
    }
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
        this.Get_Stations(currentPage);
      }
    },

    //---- Event Per Page Change
    onPerPageChange({ currentPerPage }) {
      if (this.limit !== currentPerPage) {
        this.limit = currentPerPage;
        this.updateParams({ page: 1, perPage: currentPerPage });
        this.Get_Stations(1);
      }
    },

    //---- Event on Sort Change
    onSortChange(params) {
      this.updateParams({
        sort: {
          type: params[0].type,
          field: params[0].field
        }
      });
      this.Get_Stations(this.serverParams.page);
    },

    //---- Event Select Rows
    selectionChanged({ selectedRows }) {
      this.selectedIds = [];
      selectedRows.forEach((row, index) => {
        this.selectedIds.push(row.id);
      });
    },

    //---- Event on Search

    onSearch(value) {
      this.search = value.searchTerm;
      this.Get_Stations(this.serverParams.page);
    },

    //---- Validation State Form

    getValidationState({ dirty, validated, valid = null }) {
      return dirty || validated ? valid : null;
    },

    //------------- Submit Validation Create & Edit Station
    Submit_Station() {
      this.$refs.Create_station.validate().then(success => {
        if (!success) {
          this.makeToast(
            "danger",
            this.$t("Please_fill_the_form_correctly"),
            this.$t("Failed")
          );
        } else {
          if (!this.editmode) {
            this.Create_Station();
          } else {
            this.Update_Station();
          }
        }
      });
    },

    //------ Toast
    makeToast(variant, msg, title) {
      this.$root.$bvToast.toast(msg, {
        title: title,
        variant: variant,
        solid: true
      });
    },




    //------------------------------ Modal (create Station) -------------------------------\\
    New_Station() {
      this.reset_Form();
      this.editmode = false;
      this.$bvModal.show("New_station");
    },

    //------------------------------ Modal (Update Station) -------------------------------\\
    Edit_Station(station) {

      console.log(station , 'station');
      
      this.Get_Stations(this.serverParams.page);
      this.reset_Form();
      this.station = station;
      this.editmode = true;
      this.$bvModal.show("New_station");
    },

    //---------------------------------------- Get All stations-----------------\\
    Get_Stations(page) {
      // Start the progress bar.
      NProgress.start();
      NProgress.set(0.1);

        axios.get(`stations?paginate=1&page=${page}&
                search=${this.search}
                &limit=${this.limit}
                &order_column=order
                &order_type=asc
                `)
        .then(response => {
          this.stations = response.data.data;
          console.log('stations',response.data.data);
          this.totalRows = response.data.total_items;

          // Complete the animation of theprogress bar.
          NProgress.done();
          this.isLoading = false;
        })
        .catch(response => {
          // Complete the animation of theprogress bar.
          NProgress.done();
          console.log("error while loading stations")
          setTimeout(() => {
            this.isLoading = false;
          }, 500);
        });
    },

    //---------------------------------------- Create new station-----------------\\
    Create_Station() {
      var self = this;
      self.SubmitProcessing = true;
      self.data.append("name", self.station.name);
      self.data.append("estimated_days", self.station.estimated_days);
      self.data.append("transport_mode", self.station.transport_mode);
      self.data.append("location", self.station.location);
      self.data.append("order", self.station.order);
      
      
      axios
        .post("stations", self.data)
        .then(response => {
          self.SubmitProcessing = false;
          Fire.$emit("Event_Station");

          this.makeToast(
            "success",
            this.$t("Create.TitleStation"),
            this.$t("Success")
          );
        })
        .catch(error => {
           self.SubmitProcessing = false;
          this.makeToast("danger", this.$t("InvalidData"), this.$t("Failed"));
        });
      
    },

    //---------------------------------------- Update Station-----------------\\
    Update_Station() {
      var self = this;
       self.SubmitProcessing = true;
      self.data.append("name", self.station.name);
      self.data.append("estimated_days", self.station.estimated_days);
      self.data.append("transport_mode", self.station.transport_mode);
      self.data.append("location", self.station.location);
      self.data.append("order", self.station.order);
      self.data.append("_method", "put");

      axios
        .post("stations/" + self.station.id, self.data)
        .then(response => {
           self.SubmitProcessing = false;
          Fire.$emit("Event_Station");

          this.makeToast(
            "success",
            this.$t("Update.TitleStation"),
            this.$t("Success")
          );
        })
        .catch(error => {
           self.SubmitProcessing = false;
          this.makeToast("danger", this.$t("InvalidData"), this.$t("Failed"));
        });
       
    },

    //---------------------------------------- Reset Form -----------------\\
    reset_Form() {
      this.station = {
        id: "",
        name: "",
        estimated_days: "",
        transport_mode: "",
        location: "",
      };
      this.data = new FormData();
    },

    //---------------------------------------- Delete Station -----------------\\
    Delete_Station(id) {
      this.$swal({
        title: this.$t("Delete.Title"),
        text: this.$t("Delete.Text"),
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        cancelButtonText: this.$t("Delete.cancelButtonText"),
        confirmButtonText: this.$t("Delete.confirmButtonText")
      }).then(result => {
        if (result.value) {
          axios
            .delete("stations/" + id)
            .then(() => {
              this.$swal(
                this.$t("Delete.Deleted"),
                this.$t("Delete.TitleStation"),
                "success"
              );

              Fire.$emit("Delete_Station");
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

    //---- Delete stations by selection

    delete_by_selected() {
      this.$swal({
        title: this.$t("Delete.Title"),
        text: this.$t("Delete.Text"),
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        cancelButtonText: this.$t("Delete.cancelButtonText"),
        confirmButtonText: this.$t("Delete.confirmButtonText")
      }).then(result => {
        if (result.value) {
          // Start the progress bar.
          NProgress.start();
          NProgress.set(0.1);
          axios
            .post("stations/delete_by_selection", { selectedIds: this.selectedIds})
            .then(() => {
              this.$swal(
                this.$t("Delete.Deleted"),
                this.$t("Delete.TitleStation"),
                "success"
              );

              Fire.$emit("Delete_Station");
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
      
    }
  }, //end Methods
  created: function() {
    this.Get_Stations(1);

    Fire.$on("Event_Station", () => {
      setTimeout(() => {
        this.Get_Stations(this.serverParams.page);
        this.$bvModal.hide("New_station");
      }, 500);
    });

    Fire.$on("Delete_Station", () => {
      setTimeout(() => {
        this.Get_Stations(this.serverParams.page);
      }, 500);
    });
  }
};
</script>