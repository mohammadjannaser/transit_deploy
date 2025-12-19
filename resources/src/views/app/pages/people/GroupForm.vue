<template>
    <validation-observer ref="groupFormRef">
        <b-modal hide-footer size="lg" id="groupFormModel" :title="editmode ? $t('Edit') : $t('Add')">
            <b-form @submit.prevent="submitGroup" enctype="multipart/form-data">
                <b-row>
                    <!-- First name -->
                    <b-col md="12" sm="12">
                        <validation-provider name="Name" :rules="{ required: true, min: 3, max: 30 }" v-slot="validationContext" >
                            <b-form-group :label="$t('Name') + ' ' + '*'" >
                                <b-form-input :state="getValidationState(validationContext)"
                                    aria-describedby="Name-feedback"
                                    label="Name"
                                    v-model="group.name"
                                    :placeholder="$t('Name')"
                                ></b-form-input>
                                <b-form-invalid-feedback id="Name-feedback">
                                    {{ validationContext.errors[0] }}
                                </b-form-invalid-feedback>
                            </b-form-group>
                        </validation-provider>
                    </b-col>
                
                    <b-col md="12" class="mt-3">
                        <b-button variant="primary" type="submit" :disabled="SubmitProcessing" >{{ $t("submit") }}</b-button>
                        <div v-once class="typo__p" v-if="SubmitProcessing">
                            <div class="spinner sm spinner-primary mt-3" ></div>
                        </div>
                    </b-col>
                </b-row>
            </b-form>
        </b-modal>
    </validation-observer>
</template>

<script>
export default {
    props: {
        group: {
            type: Object,
            required: false,
        },
        editmode: {
            type: Boolean,
            required: true,
        },
    },
    data() {
        return {
            SubmitProcessing: false,
        };
    },
    methods: {
        submitGroup() {
            this.SubmitProcessing = true;
            this.$emit("submit", { ...this.group, editmode: this.editmode });
            this.SubmitProcessing = false;
            this.$bvModal.hide("groupFormModel");
        },
        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },
    },
};
</script>