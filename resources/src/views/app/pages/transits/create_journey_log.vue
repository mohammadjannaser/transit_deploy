<template>
  <validation-observer ref="CreateJourneyLogRef" v-slot="{ validate }">
    <b-modal
      hide-footer
      size="lg"
      id="CreateJourneyLogModel"
      :title="editmode ? $t('Edit') : $t('Add')"
    >
      <b-form @submit.prevent="onSubmit(validate)" enctype="multipart/form-data">
        <b-row>
          <!-- Send Date -->
          <b-col lg="6" md="6" sm="12" >
            <validation-provider name="date_time" :rules="{ required: true }" v-slot="vc">
              <b-form-group :label="$t('date_time') + ' *'">
                <!-- Gregorian -->
                <b-form-input
                  v-if="dateFormat === CONSTANTS.GREGORIAN"
                  :state="getValidationState(vc)"
                  aria-describedby="date-feedback"
                  type="date"
                  v-model="form.date_time"
                />
                <!-- Hijri-Shamsi -->
                <shamsi-date-picker
                  v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                  mode="single"
                  :column="1"
                  v-model="form.date_time"
                  :styles="styles"
                  locale="fa"
                  :locale-config="localeConfigs"
                />
                <b-form-invalid-feedback id="date-feedback">
                  {{ vc.errors[0] }}
                </b-form-invalid-feedback>
              </b-form-group>
            </validation-provider>
          </b-col>

       
        <!-- Status  -->
          <b-col md="6" sm="12">
              <b-form-group :label="$t('Status') + ' *'">
                  <v-select
                      v-model="form.status"
                      :reduce="(label) => label.value"
                      :placeholder="$t('location')"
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

          <!-- Station  -->
          <b-col md="6" sm="12">
              <b-form-group :label="$t('Station') + ' *'">
                  <v-select
                      v-model="form.station_id"
                      :reduce="(label) => label.value"
                      :placeholder="$t('Station')"
                      :options="stations.map(station => ({ label: station.name, value: station.id }))"
                  ></v-select>
              </b-form-group>
          </b-col>

          <b-col md="12">
              <b-form-group :label="$t('Description')">
                  <textarea
                      rows="4"
                      class="form-control"
                      :placeholder="$t('Afewwords')"
                      v-model="form.description"
                  ></textarea>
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
</template>

<script>
import { localeConfigs, styles } from "../localeConfigs";
import * as CONSTANTS from "./../../../../store/constants.js";
import { mapGetters } from "vuex";

export default {
  props: {
    transit: { type: Object, required: true },         // incoming model
    editmode: { type: Boolean, required: true },
    stations: { type: Array, required: true},
  },

  data() {
    return {
      SubmitProcessing: false,
      localeConfigs,
      styles,
      // Local, editable clone of the prop
      form: {
        transit_id: "",
        date_time: new Date().toISOString().slice(0, 10),
        station_id: null,
        status: "pending",
        description: null,
      },
    };
  },

  watch: {
    transit: {
      immediate: true,
      handler(newTransit) {
        if (newTransit) {
          console.log("Initializing form with JourneyLog:", newTransit);
          
          this.form.transit_id = newTransit.id;
        }
      },
    },
  },

  mounted() {
    if (this.transit) {
      this.form.transit_id = this.transit.id;
    }
    console.log("Create JourneyLog Model:", this.transit);

  },

  computed: {
    ...mapGetters("transits", [ "isLoading", "serverParams"]),
    ...mapGetters(["currentUserPermissions", "currentUser", "dateFormat", "setting"]),
    CONSTANTS() {
      return CONSTANTS;
    },
  },


  methods: {
    async onSubmit(validate) {
      const ok = await validate();
      if (!ok) return;

      try {
        this.SubmitProcessing = true;
        const payload = this.form;

        if (this.editmode) {
          this.$emit("submit", { journeyLog: payload, editmode: true });
        } else {
          this.$emit("submit", { journeyLog: payload, editmode: false });
        }

        this.$bvModal.hide("CreateJourneyLogModel");
      } catch (error) {
        console.error("Error during submission:", error);
      } finally {
        this.SubmitProcessing = false;
      }
    },

    getValidationState({ dirty, validated, valid = null }) {
      return dirty || validated ? valid : null;
    },

    
  },
};
</script>
