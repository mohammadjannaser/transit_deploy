<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
                <breadcumb :page="$t('user_settings')" :folder="$t('Settings')" />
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
                                                v-model="setting.default_currency"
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

                                 
                                    <!-- Default Language -->
                                    <b-col lg="4" md="4" sm="12">
                                        <validation-provider
                                            name="DefaultLanguage"
                                            :rules="{ required: true }"
                                        >
                                            <b-form-group
                                                slot-scope="{ valid, errors }"
                                                :label="
                                                    $t('DefaultLanguage') +
                                                    ' ' +
                                                    '*'
                                                "
                                            >
                                                <v-select
                                                    :class="{
                                                        'is-invalid':
                                                            !!errors.length,
                                                    }"
                                                    :state="
                                                        errors[0]
                                                            ? false
                                                            : valid
                                                            ? true
                                                            : null
                                                    "
                                                    v-model="
                                                        setting.default_language
                                                    "
                                                    :reduce="
                                                        (label) => label.value
                                                    "
                                                    :placeholder="
                                                        $t('DefaultLanguage')
                                                    "
                                                    :options="[
                                                        {
                                                            label: 'English',
                                                            value: 'en',
                                                        },
                                                        {
                                                            label: 'Dari',
                                                            value: 'fa',
                                                        },
                                                        {
                                                            label: 'Pashto',
                                                            value: 'pa',
                                                        },
                                                        
                                                    ]"
                                                ></v-select>
                                                <b-form-invalid-feedback>{{
                                                    errors[0]
                                                }}</b-form-invalid-feedback>
                                            </b-form-group>
                                        </validation-provider>
                                    </b-col>

                                    <!-- Default Customer -->
                                    <b-col lg="4" md="4" sm="12">
                                        <b-form-group
                                            :label="$t('DefaultCustomer')"
                                        >
                                            <v-select
                                                v-model="setting.default_customer"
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
                                                v-model="setting.default_warehouse"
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

                               
                                    <!-- Time_Zone -->
                                    <b-col lg="4" md="4" sm="12">
                                        <b-form-group :label="$t('Time_Zone')">
                                            <v-select
                                                @input="Selected_Time_Zone"
                                                :placeholder="$t('Time_Zone')"
                                                v-model="setting.timezone"
                                                :reduce="(label) => label.value"
                                                :options="
                                                    zones_array.map(
                                                        (zones_array) => ({
                                                            label: zones_array.label,
                                                            value: zones_array.zone,
                                                        })
                                                    )
                                                "
                                            >
                                            </v-select>
                                        </b-form-group>
                                    </b-col>

                                    <!-- Date Type -->
                                    <b-col lg="4" md="4" sm="12">
                                        <b-form-group :label="$t('date_type')">
                                            <v-select
                                                @input="dateTypeOnChange"
                                                :placeholder="$t('select_date_type')"
                                                v-model="setting.date_type"
                                                :reduce="(label) => label.value"
                                                :options="[
                                                        {
                                                            label: 'Hijri Shamsi',
                                                            value: 'hijri_shamsi',
                                                        },
                                                        {
                                                            label: 'Miladi',
                                                            value: 'gregorian',
                                                        },
                                                        
                                                        
                                                    ]"
                                            >
                                            </v-select>
                                        </b-form-group>
                                    </b-col>

                                    <b-col lg="4" md="4" sm="12">
                                        <b-form-group label="api key">
                                            <b-form-input 
                                                aria-describedby="footer-feedback"
                                                v-model="setting.whatsapp_api_key"
                                                class="form-control"
                                            ></b-form-input>
                                        </b-form-group>
                                    </b-col>
                                    <b-col lg="4" md="4" sm="12">
                                        <b-form-group label="session name">
                                            <b-form-input
                                                aria-describedby="footer-feedback"
                                                v-model="setting.whatsapp_session_name"
                                                class="form-control"
                                            ></b-form-input>
                                        </b-form-group>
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
    
            zones_array: [],
   
            setting: {
                default_currency: "",
                default_language: "",
                default_customer: "",
                default_warehouse: "",
                timezone: "",
                date_type: "",
                whatsapp_api_key: "",
                whatsapp_session_name: "",
           
               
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
                    this.makeToast();
                } else {
                    this.updateUserSetting();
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


        Selected_Time_Zone(value) {
            if (value === null) {
                this.setting.timezone = "";
            }
        },
        dateTypeOnChange(value){
            // TODO -> CHANGE THE DATE TYPE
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

        updateUserSetting() {
            NProgress.start();
            NProgress.set(0.1);
            axios
                .patch("updateUserSetting",this.setting)
                .then((response) => {
                    Fire.$emit("Event_User_Setting");
                    this.makeToast(  "success",  this.$t("User settings updated successfully."), this.$t("Success")  );
                    NProgress.done();

                    this.SetLocal(this.setting.default_language);
                })
                .catch((error) => {
                    NProgress.done();
                    this.makeToast(  "danger", this.$t("User settings Failed To Update."), this.$t("Failed") );
                    console.log('error:',error);
                });
        },
        SetLocal(locale) {
            this.$i18n.locale = locale;
            this.$store.dispatch("language/setLanguage", locale);
            Fire.$emit("ChangeLanguage");
        },

     
    
        //---------------------------------- Get SETTINGS ----------------\\
        getUserSettings() {
            axios
                .get("get_user_settings")
                .then((response) => {
                    console.log('get user setting',response.data);
                 
                    this.setting = response.data.user_settings;
                    this.currencies = response.data.currencies;
                    this.clients = response.data.clients;
                    this.warehouses = response.data.warehouses;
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
        this.getUserSettings();

        Fire.$on("Event_User_Setting", () => {
            this.getUserSettings();
        });
    },
};
</script>
