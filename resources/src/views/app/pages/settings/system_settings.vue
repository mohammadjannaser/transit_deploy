<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
                <breadcumb :page="$t('SystemSettings')" :folder="$t('Settings')" />

<div class="mr-5">
                <a href="https://youtu.be/wbZJOQagFpQ" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <!-- System Settings -->
        <validation-observer ref="form_setting" v-if="!isLoading">
            <b-form @submit.prevent="Submit_Setting">
                <b-row>
                    <b-col lg="12" md="12" sm="12">
                        <b-card no-body :header="$t('SystemSettings')">
                            <b-card-body>
                                <b-row>
                                    <!-- Default Currency -->
                                    <b-col lg="4" md="4" sm="12">
                                        <b-form-group
                                            :label="$t('DefaultCurrency')"
                                        >
                                            <!-- :disabled="true" -->
                                            <v-select
                                                v-model="setting.currency_id"
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t('Choose_Currency')
                                                "
                                                :options="
                                                    currencies.map(
                                                        (currencies) => ({
                                                            label: currencies.name,
                                                            value: currencies.id,
                                                        })
                                                    )
                                                "
                                            />
                                        </b-form-group>
                                    </b-col>

                                    <!-- Email  -->
                                    <b-col lg="4" md="4" sm="12">
                                        <validation-provider
                                            name="Email"
                                            :rules="{ required: true }"
                                            v-slot="validationContext"
                                        >
                                            <b-form-group
                                                :label="
                                                    $t('DefaultEmail') +
                                                    ' ' +
                                                    '*'
                                                "
                                            >
                                                <b-form-input
                                                    :state="
                                                        getValidationState(
                                                            validationContext
                                                        )
                                                    "
                                                    aria-describedby="Email-feedback"
                                                    label="Email"
                                                    :placeholder="
                                                        $t('DefaultEmail')
                                                    "
                                                    v-model="setting.email"
                                                ></b-form-input>
                                                <b-form-invalid-feedback
                                                    id="Email-feedback"
                                                    >{{
                                                        validationContext
                                                            .errors[0]
                                                    }}</b-form-invalid-feedback
                                                >
                                            </b-form-group>
                                        </validation-provider>
                                    </b-col>

                                    <!-- - Logo -->
                                    <b-col lg="4" md="4" sm="12">
                                        <validation-provider
                                            name="Logo"
                                            ref="Logo"
                                            rules="mimes:image/*|size:200"
                                        >
                                            <b-form-group
                                                slot-scope="{
                                                    validate,
                                                    valid,
                                                    errors,
                                                }"
                                                :label="$t('ChangeLogo')"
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
                                                        'is-invalid':
                                                            !!errors.length,
                                                    }"
                                                    @change="onFileSelected"
                                                    label="Choose Logo"
                                                    type="file"
                                                />
                                                <b-form-invalid-feedback
                                                    id="Logo-feedback"
                                                    >{{
                                                        errors[0]
                                                    }}</b-form-invalid-feedback
                                                >
                                            </b-form-group>
                                        </validation-provider>
                                    </b-col>

                                    <!-- Company Name  -->
                                    <b-col lg="4" md="4" sm="12">
                                        <validation-provider
                                            name="Company Name"
                                            :rules="{ required: true }"
                                            v-slot="validationContext"
                                        >
                                            <b-form-group
                                                :label="
                                                    $t('CompanyName') +
                                                    ' ' +
                                                    '*'
                                                "
                                            >
                                                <b-form-input
                                                    :state="
                                                        getValidationState(
                                                            validationContext
                                                        )
                                                    "
                                                    aria-describedby="Company-feedback"
                                                    label="Company Name"
                                                    :placeholder="
                                                        $t('CompanyName')
                                                    "
                                                    v-model="
                                                        setting.CompanyName
                                                    "
                                                ></b-form-input>
                                                <b-form-invalid-feedback
                                                    id="Company-feedback"
                                                    >{{
                                                        validationContext
                                                            .errors[0]
                                                    }}</b-form-invalid-feedback
                                                >
                                            </b-form-group>
                                        </validation-provider>
                                    </b-col>

                                    <!-- Company Phone  -->
                                    <b-col lg="4" md="4" sm="12">
                                        <validation-provider
                                            name="Company Phone"
                                            :rules="{ required: true }"
                                            v-slot="validationContext"
                                        >
                                            <b-form-group
                                                :label="
                                                    $t('CompanyPhone') +
                                                    ' ' +
                                                    '*'
                                                "
                                            >
                                                <b-form-input
                                                    :state="
                                                        getValidationState(
                                                            validationContext
                                                        )
                                                    "
                                                    aria-describedby="Phone-feedback"
                                                    label="Company Phone"
                                                    :placeholder="
                                                        $t('CompanyPhone')
                                                    "
                                                    v-model="
                                                        setting.CompanyPhone
                                                    "
                                                ></b-form-input>
                                                <b-form-invalid-feedback
                                                    id="Phone-feedback"
                                                    >{{
                                                        validationContext
                                                            .errors[0]
                                                    }}</b-form-invalid-feedback
                                                >
                                            </b-form-group>
                                        </validation-provider>
                                    </b-col>

                                   

                                 
                                 

                                    <!-- Default Customer -->
                                    <b-col lg="4" md="4" sm="12">
                                        <b-form-group
                                            :label="$t('DefaultCustomer')"
                                        >
                                            <v-select
                                                v-model="setting.people_id"
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t('Choose_Customer')
                                                "
                                                :options="
                                                    clients.map((clients) => ({
                                                        label: clients.name,
                                                        value: clients.id,
                                                    }))
                                                "
                                            />
                                        </b-form-group>
                                    </b-col>

                                    <!-- Default Warehouse -->
                                    <b-col lg="4" md="4" sm="12">
                                        <b-form-group
                                            :label="$t('DefaultWarehouse')"
                                        >
                                            <v-select
                                                v-model="setting.warehouse_id"
                                                :reduce="(label) => label.value"
                                                :placeholder="
                                                    $t('Choose_Warehouse')
                                                "
                                                :options="
                                                    warehouses.map(
                                                        (warehouses) => ({
                                                            label: warehouses.name,
                                                            value: warehouses.id,
                                                        })
                                                    )
                                                "
                                            />
                                        </b-form-group>
                                    </b-col>

                               
                                    <!-- Company Adress -->
                                    <b-col lg="12" md="12" sm="12">
                                        <validation-provider
                                            name="Adress"
                                            :rules="{ required: true }"
                                            v-slot="validationContext"
                                        >
                                            <b-form-group
                                                :label="
                                                    $t('Adress') + ' ' + '*'
                                                "
                                            >
                                                <textarea
                                                    :state="
                                                        getValidationState(
                                                            validationContext
                                                        )
                                                    "
                                                    aria-describedby="Adress-feedback"
                                                    v-model="
                                                        setting.CompanyAdress
                                                    "
                                                    class="form-control"
                                                    :placeholder="
                                                        $t('Afewwords')
                                                    "
                                                ></textarea>
                                                <b-form-invalid-feedback
                                                    id="Adress-feedback"
                                                    >{{
                                                        validationContext
                                                            .errors[0]
                                                    }}</b-form-invalid-feedback
                                                >
                                            </b-form-group>
                                        </validation-provider>
                                    </b-col>

                                 

                                    <b-col md="12">
                                        <b-form-group>
                                            <b-button
                                                variant="primary"
                                                type="submit"
                                                >{{ $t("submit") }}</b-button
                                            >
                                        </b-form-group>
                                    </b-col>
                                </b-row>
                            </b-card-body>
                        </b-card>
                    </b-col>
                </b-row>
            </b-form>
        </validation-observer>

        <!-- expiry date  -->

        <b-form @submit.prevent="Pharmacy" v-if="!isLoading">
            <b-row class="mt-5">
                <b-col lg="12" md="12" sm="12">
                    <b-card no-body :header="$t('Pharmacy')">
                        <b-card-body>
                            <b-row>
                                <b-col md="12">
                                    <b-form-group>
                                        <b-col md="4" class="mt-3 mb-3">
                                            <label class="switch switch-primary mr-3"  >
                                                {{ $t("Do_you_use_expiry_date")  }}
                                                <input  type="checkbox" v-model="is_expiryDate_set" />
                                                <span class="slider"></span>
                                            </label>
                                        </b-col>
                                        <b-col md="4" class="mt-3 mb-3">
                                            <label class="switch switch-primary mr-3" >
                                                {{ $t("do_you_use_manufacture_date")}}
                                                <input type="checkbox" v-model="is_manufactureDate_set" />
                                                <span class="slider"></span>
                                            </label>
                                        </b-col>

                                        <b-col md="4" class="mt-3 mb-3">
                                            <label  class="switch switch-primary mr-3"  >
                                                {{ $t("Do_you_use_batch_no") }}
                                                <input type="checkbox" v-model="is_batch_no_set" />
                                                <span class="slider"></span>
                                            </label>
                                        </b-col>

                                        <b-button
                                            variant="primary"
                                            @click="Pharmacy()" >{{ $t("Submit") }}</b-button
                                        >
                                    </b-form-group>
                                </b-col>
                            </b-row>
                        </b-card-body>
                    </b-card>
                </b-col>
            </b-row>
        </b-form>

        <!--Imei start here  -->

        <b-form @submit.prevent="Mobile" v-if="!isLoading">
            <b-row class="mt-5">
                <b-col lg="12" md="12" sm="12">
                    <b-card no-body :header="$t('Mobile')">
                        <b-card-body>
                            <b-row>
                                <b-col md="12">
                                    <b-form-group>
                                        <b-col md="4" class="mt-3 mb-3">
                                            <label
                                                class="switch switch-primary mr-3"
                                            >
                                                {{
                                                    $t(
                                                        "Do_you_use_imei_or_Serial_Number"
                                                    )
                                                }}
                                                <input
                                                    type="checkbox"
                                                    v-model="is_unique_product_identifier_set"
                                                />

                                                <span class="slider"></span>
                                            </label>
                                        </b-col>

                                        <b-row v-if="is_unique_product_identifier_set">

                                            <!-- Identifier Number 1  -->
                                            <b-col lg="4" md="4" sm="12">
                                                <validation-provider name="identifier1"  v-slot="validationContext"  >
                                                    <b-form-group :label="$t('identifier_number_1') +  ' ' +  '*'" >
                                                        <b-form-input
                                                            :state=" getValidationState( validationContext ) "
                                                            aria-describedby="identifier1-feedback"
                                                            label="identifier1"
                                                            :placeholder=" $t('identifier_number_1')"
                                                            v-model="identifier1"
                                                        ></b-form-input>
                                                        <b-form-invalid-feedback id="identifier1-feedback" >{{  validationContext .errors[0] }}</b-form-invalid-feedback >
                                                    </b-form-group>
                                                </validation-provider>
                                            </b-col>

                                            <!--  Identifier Number 2  -->
                                            <b-col lg="4" md="4" sm="12">
                                                <validation-provider name="identifier2"  v-slot="validationContext"  >
                                                    <b-form-group :label="$t('identifier_number_2') +  ' ' +  '*'" >
                                                        <b-form-input
                                                            :state=" getValidationState( validationContext ) "
                                                            aria-describedby="identifier2-feedback"
                                                            label="identifier2"
                                                            :placeholder=" $t('identifier_number_2')"
                                                            v-model="identifier2"
                                                        ></b-form-input>
                                                        <b-form-invalid-feedback id="identifier2-feedback" >{{  validationContext .errors[0] }}</b-form-invalid-feedback >
                                                    </b-form-group>
                                                </validation-provider>
                                            </b-col>
                                            <!--  Identifier Number 3  -->
                                            <b-col lg="4" md="4" sm="12">
                                                <validation-provider name="identifier3"  v-slot="validationContext"  >
                                                    <b-form-group :label="$t('identifier_number_3') +  ' ' +  '*'" >
                                                        <b-form-input
                                                            :state=" getValidationState( validationContext ) "
                                                            aria-describedby="identifier3-feedback"
                                                            label="identifier3"
                                                            :placeholder=" $t('identifier_number_3')"
                                                            v-model="identifier3"
                                                        ></b-form-input>
                                                        <b-form-invalid-feedback id="identifier3-feedback" >{{  validationContext .errors[0] }}</b-form-invalid-feedback >
                                                    </b-form-group>
                                                </validation-provider>
                                            </b-col>

                                        </b-row>

                                        <b-button
                                            variant="primary"
                                            @click="Mobile()"
                                            >{{ $t("Submit") }}</b-button
                                        >
                                    </b-form-group>
                                </b-col>
                            </b-row>
                        </b-card-body>
                    </b-card>
                </b-col>
            </b-row>
        </b-form>

        <!-- Imei End here -->


             <!-- Clear Cache -->
        <b-form @submit.prevent="Clear_Cache" v-if="!isLoading">
            <b-row class="mt-5">
                <b-col lg="12" md="12" sm="12">
                    <b-card no-body :header="$t('Clear_Cache')">
                        <b-card-body>
                            <b-row>
                                <b-col md="12">
                                    <b-form-group>
                                        <b-button
                                            variant="primary"
                                            @click="Clear_Cache()"
                                            >{{ $t("Clear_Cache") }}</b-button
                                        >
                                    </b-form-group>
                                </b-col>
                            </b-row>
                        </b-card-body>
                    </b-card>
                </b-col>
            </b-row>
        </b-form>
        <!-- Clear Cache End here -->
    </div>
</template>

<script>
import { mapActions, mapGetters } from "vuex";
import NProgress from "nprogress";

export default {
    metaInfo: {
        title: "System Settings",
    },
    data() {
        return {
            isLoading: true,
            data: new FormData(),
            settings: [],
            currencies: [],
            clients: [],
            warehouses: [],
            sms_gateway: [],
            zones_array: [],
            is_expiryDate_set: false,
            is_batch_no_set: false,
            is_manufactureDate_set: false,
            is_unique_product_identifier_set: false,

            identifier1: "IMEI",
            identifier2: "",
            identifier3: "",

            setting: {
                people_id: "",
                api_key: "",
                session_name: "",
                warehouse_id: "",
                currency_id: "",
                email: "",
                logo: "",
                CompanyName: "",
                CompanyPhone: "",
                CompanyAdress: "",
                footer: "",
                developed_by: "",
                default_language: "",
                // is_default_currency_set:false,
                sms_gateway: "",
                is_invoice_footer: "",
                invoice_footer: "",
            },
        };
    },

    methods: {
        ...mapActions(["refreshUserPermissions"]),

        SetLocal(locale) {
            this.$i18n.locale = locale;
            this.$store.dispatch("language/setLanguage", locale);
            Fire.$emit("ChangeLanguage");
        },

        //------------- Submit Validation Setting
        Submit_Setting() {
            this.$refs.form_setting.validate().then((success) => {
                if (!success) {
                    this
                        .makeToast
                        // "danger",
                        // this.$t("Please_fill_the_form_correctly"),
                        // this.$t("Failed")
                        ();
                } else {
                    this.Update_Settings();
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

        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },

        //------------------------------ Event Upload Logo -------------------------------\\
        async onFileSelected(e) {
            const { valid } = await this.$refs.Logo.validate(e);

            if (valid) {
                this.setting.logo = e.target.files[0];
            } else {
                this.setting.logo = "";
            }
        },

        Selected_Time_Zone(value) {
            if (value === null) {
                this.setting.timezone = "";
            }
        },

        //---------------------------------- Update Settings ----------------\\
        Update_Settings() {
            NProgress.start();
            NProgress.set(0.1);
            var self = this;
            self.data.append("people", self.setting.people_id);
            self.data.append("warehouse", self.setting.warehouse_id);
            self.data.append("currency", self.setting.currency_id);
            self.data.append("email", self.setting.email);
            self.data.append("logo", self.setting.logo);
            self.data.append("CompanyName", self.setting.CompanyName);
            self.data.append("CompanyPhone", self.setting.CompanyPhone);
            self.data.append("CompanyAdress", self.setting.CompanyAdress);
            self.data.append("footer", self.setting.footer);
            self.data.append("developed_by", self.setting.developed_by);
            self.data.append("default_language", self.setting.default_language);
            self.data.append("sms_gateway", self.setting.sms_gateway);
            
            self.data.append("invoice_footer", self.setting.invoice_footer);
            self.data.append("timezone", self.setting.timezone);
            self.data.append("_method", "put");

            axios
                .post("settings/" + self.setting.id, self.data)
                .then((response) => {
                    Fire.$emit("Event_Setting");
                    this.makeToast(
                        "success",
                        this.$t("Successfully_Updated"),
                        this.$t("Success")
                    );
        
                    NProgress.done();
                    this.SetLocal(self.setting.default_language);
                })
                .catch((error) => {
                    this
                        .makeToast
                        // "danger",
                        // this.$t("InvalidData"),
                        // this.$t("Failed")
                        ();
                    NProgress.done();
                });
        },

    

        //---------------------------------- Clear_Cache ----------------\\
        Clear_Cache() {
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get("clear_cache")
                .then((response) => {
                    this.makeToast(
                        "success",
                        this.$t("Cache_cleared_successfully"),
                        this.$t("Success")
                    );
                    NProgress.done();
                })
                .catch((error) => {
                    NProgress.done();
                    this.makeToast(
                        "danger",
                        this.$t("Failed_to_clear_cache"),
                        this.$t("Failed")
                    );
                });
        },
   
        //---------------------------------- Pharmacy ----------------\\
        Pharmacy() {
            NProgress.start();
            NProgress.set(0.1);


            axios .get("pharma", {
                    params: {
                        is_manufacture_date_set : this.is_manufactureDate_set,
                        is_expiry_date_set: this.is_expiryDate_set,
                        is_batch_no_set: this.is_batch_no_set,
                    },
                })
                .then((response) => {
                    console.log(response.data);
                    this.makeToast("success",this.$t("Success") );
                    NProgress.done();
                    this.is_expiryDate_set = response.data.setting.is_expiryDate_set;
                    this.is_batch_no_set =  response.data.setting.is_batch_no_set;
                    this.is_manufactureDate_set = response.data.setting.is_manufactureDate_set;
                })
                .catch((error) => {
                    NProgress.done();
                    
                });
        },

        //---------------------------------- Mobile ----------------\\
        Mobile() {
            NProgress.start();
            NProgress.set(0.1);

            axios.get("mobile", {
                    params: {
                        is_unique_product_identifier_set: this.is_unique_product_identifier_set,
                        identifier1: this.identifier1,
                        identifier2: this.identifier2,
                        identifier3: this.identifier3,
                    },
                })
                .then((response) => {
                    console.log(response.data);
                    this.makeToast("success",this.$t("Success"));
                    NProgress.done();

                })
                .catch((error) => {
                    NProgress.done();
                    console.log("mobile error: ",error);
                    this.makeToast("danger",error.message,this.$t("Failed"))
                   
                });
        },

        //---------------------------------- Get SETTINGS ----------------\\
        Get_Settings() {
            axios
                .get("get_Settings_data")
                .then((response) => {
                    console.log(response.data);
                    this.is_manufactureDate_set = response.data.settings.is_manufactureDate_set;
                    this.is_expiryDate_set =  response.data.settings.is_expiryDate_set;
                    this.is_batch_no_set =  response.data.settings.is_batch_no_set;
                    this.is_unique_product_identifier_set = response.data.settings.is_unique_product_identifier_set;

                    this.identifier1 = response.data.settings.custom_unique_number1;
                    this.identifier2 = response.data.settings.custom_unique_number2;
                    this.identifier3 = response.data.settings.custom_unique_number3;

                    this.setting = response.data.settings;
                    this.currencies = response.data.currencies;
                    this.clients = response.data.clients;
                    this.warehouses = response.data.warehouses;
                    this.sms_gateway = response.data.sms_gateway;
                    this.zones_array = response.data.zones_array;
                    this.isLoading = false;
                })
                .catch((error) => {
                    setTimeout(() => {
                        this.isLoading = false;
                    }, 500);
                });
        },
    }, //end Methods

    //----------------------------- Created function-------------------

    created: function () {
        this.Get_Settings();

        Fire.$on("Event_Setting", () => {
            this.Get_Settings();
        });
    },
};
</script>
