<template>
  <validation-observer ref="cargoFormRef" v-slot="{ validate }">
    <b-modal
      hide-footer
      size="lg"
      id="cargoFormModel"
      :title="editmode ? $t('Edit') : $t('Add')"
    >
      <b-form @submit.prevent="onSubmit(validate)" enctype="multipart/form-data">
        <b-row>
          <!-- Send Date -->
          <b-col lg="6" md="6" sm="12" >
            <validation-provider name="date" :rules="{ required: true }" v-slot="vc">
              <b-form-group :label="$t('send_date') + ' *'">
                <!-- Gregorian -->
                <b-form-input
                  v-if="dateFormat === CONSTANTS.GREGORIAN"
                  :state="getValidationState(vc)"
                  aria-describedby="date-feedback"
                  type="date"
                  v-model="form.send_date"
                />
                <!-- Hijri-Shamsi -->
                <shamsi-date-picker
                  v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                  mode="single"
                  :column="1"
                  v-model="form.send_date"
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

          <!-- Supplier (Stakeholder) -->
          <b-col lg="6" md="6" sm="12" >
            <validation-provider name="Stakeholder" :rules="{ required: true }" v-slot="{ valid, errors }">
              <b-form-group :label="$t('Stakeholder_provider') + ' *'">
                <v-select
                  :class="{ 'is-invalid': !!errors.length }"
                  id="supplier_select_id"
                  :state="errors[0] ? false : valid ? true : null"
                  v-model="form.supplier_id"
                  @input="onSupplierSelected"
                  :reduce="opt => opt.value"
                  :placeholder="$t('Choose_Stakeholder_provider')"
                  :options="suppliers.map(s => ({ label: s.name, value: s.id }))"
                />
             
                <b-form-invalid-feedback>
                  {{ errors[0] }}
                </b-form-invalid-feedback>
              </b-form-group>
            </validation-provider>
          </b-col>

          <!-- Cargo -->
          <b-col lg="6" md="6" sm="12" >
            <validation-provider name="Cargo" :rules="{ required: true }" v-slot="{ valid, errors }">
              <b-form-group :label="$t('Cargo') + ' *'">
                <v-select
                  :class="{ 'is-invalid': !!errors.length }"
                 
                  id="people_cargo_id"
                  :state="errors[0] ? false : valid ? true : null"
                  v-model="form.cargo_id"
                  @input="onCargoSelected"
                  :reduce="opt => opt.value"
                  :placeholder="$t('Choose_Cargo')"
                  :options="people_cargos.map(s => ({ label: s.name, value: s.id }))"
                />
             
                <b-form-invalid-feedback>
                  {{ errors[0] }}
                </b-form-invalid-feedback>
              </b-form-group>
            </validation-provider>
          </b-col>

          <!-- Customer Phone -->
        <b-col md="6" sm="12">
            <b-form-group :label="$t('builti_number')">
                <b-form-input
                    label="Builti Number"
                    v-model="form.builti_number"
                    :placeholder="$t('builti_number')"
                ></b-form-input>
            </b-form-group>
        </b-col>

          <!-- Quantity -->
        <b-col md="6" sm="12">
            <b-form-group :label="$t('Quantity')">
                <b-form-input
                    label="Quantity"
                    v-model="form.quantity"
                    :placeholder="$t('Quantity')"
                ></b-form-input>
            </b-form-group>
        </b-col>

           <!-- Unit Purchase -->
              <b-col md="6" sm="12">
                <validation-provider
                    name="Unit"
                    :rules="{ required: true }"
                >
                    <b-form-group
                        slot-scope="{ valid, errors }"
                        :label=" $t('Unit') + ' ' + '*' "
                    >
                        <v-select
                            :class="{ 'is-invalid':   !!errors.length, }"
                            :state=" errors[0]  ? false   : valid  ? true  : null "
                            v-model=" form.unit_id"
                            :placeholder=" $t('SelectUnit') "
                            :reduce="(label) => label.value"
                            :options="units.map(unit => ({ label: unit.name, value: unit.id }))"
                            
                        />
                        <b-form-invalid-feedback>{{
                            errors[0]
                        }}</b-form-invalid-feedback>
                    </b-form-group>
                </validation-provider>
            </b-col>

            <!-- Type Section -->
            <b-col md="6" sm="12">
                <validation-provider
                    name="Status"
                    :rules="{ required: true }"
                >
                    <b-form-group :label="$t('Status') + ' ' + '*'">
                        <v-select
                            :reduce="(label) => label.value"
                            v-model="form.status"
                            :placeholder="$t('Choose_status')"
                            :default-value="{ label: $t('Pending'), value: 'pending' }"
                            
                            :options="[
                                {
                                    label: $t('Pending'),
                                    value: 'pending',
                                },
                                {
                                    label: $t('Received'),
                                    value: 'received',
                                }
                            ]"
                        ></v-select>
                    </b-form-group>
                </validation-provider>
            </b-col>

             <!-- Receive Date -->
          <b-col lg="6" md="6" sm="12">
            <validation-provider name="received_date"  v-slot="vc">
              <b-form-group :label="$t('received_date')">
                <!-- Gregorian -->
                <b-form-input
                  v-if="dateFormat === CONSTANTS.GREGORIAN"
                  :state="getValidationState(vc)"
                  aria-describedby="date-feedback"
                  type="date"
                  v-model="form.received_date"
                />
                <!-- Hijri-Shamsi -->
                <shamsi-date-picker
                  v-else-if="!isLoading && dateFormat === CONSTANTS.HIJRI_SHAMSI"
                  mode="single"
                  :column="1"
                  v-model="form.received_date"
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
    cargo: { type: Object, required: true },         // incoming model
    editmode: { type: Boolean, required: true },
  },

  data() {
    return {
      SubmitProcessing: false,
      localeConfigs,
      styles,
      // Local, editable clone of the prop
      form: {
        send_date: new Date().toISOString().slice(0, 10),
        received_date: null,
        supplier_id: null,
        cargo_id: null,
        quantity: null,
        description: null,
        builti_number: null,
        status: "pending",
      },
    };
  },

  watch: {
    cargo: {
      immediate: true,
      handler(newCargo) {
        if (newCargo) {
          console.log("Initializing form with cargo:", newCargo);
          this.form = {
            ...newCargo,
            supplier_id: newCargo.supplier?.id || null, // Extract supplier.id
            cargo_id: this.cargo.cargo?.id || null, // Extract cargo.id
            unit_id: this.cargo.unit?.id || null, // Extract unit.id
          };
        }
      },
    },
  },

  mounted() {
    if (this.cargo) {
      this.form = {
        ...this.cargo,
        supplier_id: this.cargo.supplier?.id || null, // Extract supplier.id
        cargo_id: this.cargo.cargo?.id || null, // Extract cargo.id
        unit_id: this.cargo.unit?.id || null, // Extract unit.id
      };
    }
  },

  computed: {
    ...mapGetters("cargo", ["cargos","suppliers","units","people_cargos", "isLoading", "serverParams"]),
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
        const payload = { ...this.form };

        if (this.editmode) {
          this.$emit("submit", { cargo: payload, editmode: true });
        } else {
          this.$emit("submit", { cargo: payload, editmode: false });
        }

        this.$bvModal.hide("cargoFormModel");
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
