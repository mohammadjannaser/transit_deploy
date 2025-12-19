<template>
  <validation-observer ref="CreateTransitRef" v-slot="{ validate }">
    <b-modal
      hide-footer
      size="lg"
      id="CreateTransitModel"
      :title="editmode ? $t('Edit') : $t('Add')"
    >
      <b-form @submit.prevent="onSubmit(validate)" enctype="multipart/form-data">
        <b-row>
          <!-- Send Date -->
          <b-col lg="6" md="6" sm="12" >
            <validation-provider name="date" :rules="{ required: true }" v-slot="vc">
              <b-form-group :label="$t('start_date') + ' *'">
                <!-- Gregorian -->
                <b-form-input
                  v-if="dateFormat === CONSTANTS.GREGORIAN"
                  :state="getValidationState(vc)"
                  aria-describedby="date-feedback"
                  type="date"
                  v-model="form.start_date"
                />
                <!-- Hijri-Shamsi -->
                <shamsi-date-picker
                  v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                  mode="single"
                  :column="1"
                  v-model="form.start_date"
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

           <!-- Send Date -->
          <b-col lg="6" md="6" sm="12" >
            <validation-provider name="date"  v-slot="vc">
              <b-form-group :label="$t('estimated_arrival_date')">
                <!-- Gregorian -->
                <b-form-input
                  v-if="dateFormat === CONSTANTS.GREGORIAN"
                  :state="getValidationState(vc)"
                  aria-describedby="date-feedback"
                  type="date"
                  v-model="form.estimated_arrival_date"
                />
                <!-- Hijri-Shamsi -->
                <shamsi-date-picker
                  v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                  mode="single"
                  :column="1"
                  v-model="form.estimated_arrival_date"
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

        <!-- Exporter -->
        <b-col md="6" sm="12">
            <b-form-group :label="$t('exporter')  + ' *'">
                <b-form-input
                    label="Exporter"
                    v-model="form.exporter"
                    :placeholder="$t('exporter')"
                ></b-form-input>
            </b-form-group>
        </b-col>

        <!-- Importer -->
        <b-col md="6" sm="12">
            <b-form-group :label="$t('importer') + ' *'">
                <b-form-input
                    label="Importer"
                    v-model="form.importer"
                    :placeholder="$t('importer')"
                ></b-form-input>
            </b-form-group>
        </b-col>
          <!-- Customer Phone -->
        <b-col md="6" sm="12">
            <b-form-group :label="$t('serial_number')  + ' *'">
                <b-form-input
                    label="Serial Number"
                    v-model="form.serial_number"
                    :placeholder="$t('serial_number')  + ' *'"
                ></b-form-input>
            </b-form-group>
        </b-col>

        <!-- Customer Phone -->
        <b-col md="6" sm="12">
            <b-form-group :label="$t('track_number')  + ' *'">
                <b-form-input
                    label="Track Number"
                    v-model="form.track_number"
                    :placeholder="$t('track_number')"
                ></b-form-input>
            </b-form-group>
        </b-col>


        <!-- Invoice Number -->
        <b-col md="6" sm="12">
            <b-form-group :label="$t('invoice_number') ">
                <b-form-input
                    label="Invoice Number"
                    v-model="form.invoice_number"
                    :placeholder="$t('invoice_number')"
                ></b-form-input>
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
  },

  data() {
    return {
      SubmitProcessing: false,
      localeConfigs,
      styles,
      // Local, editable clone of the prop
      form: {
        estimated_arrival_date: "",
        start_date: new Date().toISOString().slice(0, 10),
        arrival_date: null,
        importer: null,
        exporter: null,
        quantity: 1,
        description: null,
        serial_number: null,
        track_number: null,
        invoice_number: null,
        status: "pending",
      },
    };
  },

  watch: {
    transit: {
      immediate: true,
      handler(newTransit) {
        if (newTransit) {
          console.log("Initializing form with cargo:", newTransit);
          this.form = {
            ...newTransit,
          };
        }
      },
    },
  },

  mounted() {
    if (this.transit) {
      this.form = this.transit;
    }
    console.log("Create Transit Model:", this.transit);

  },

  computed: {
    ...mapGetters("transits", ["transits", "isLoading", "serverParams"]),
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
          this.$emit("submit", { transit: payload, editmode: true });
        } else {
          this.$emit("submit", { transit: payload, editmode: false });
        }

        this.$bvModal.hide("CreateTransitModel");
      } catch (error) {
        console.error("Error during submission:", error);
      } finally {
        this.SubmitProcessing = false;
      }
    },

    getValidationState({ dirty, validated, valid = null }) {
      return dirty || validated ? valid : null;
    },

    onSupplierSelected(value) {
      // Fire an event if the parent needs to react to selection
      this.$emit("supplier-selected", value);
    },
  },
};
</script>
