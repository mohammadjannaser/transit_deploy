<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('Edit')" :folder="$t('Employees')" />

<div class="mr-5">
                <a href="https://youtu.be/JCb0E-dN87s" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <validation-observer ref="Edit_Employee" v-if="!isLoading">
            <b-form
                @submit.prevent="Submit_Employee"
                enctype="multipart/form-data"
            >
                <b-row>
                    <b-col md="8">
                        <b-card>
                            <b-row>
                                <!-- FirstName -->
                                <b-col lg="6" md="6" sm="12" class="mb-2">
                                    <validation-provider
                                        name="FirstName"
                                        :rules="{ required: true }"
                                        v-slot="validationContext"
                                    >
                                        <b-form-group
                                            :label="$t('FirstName') + ' ' + '*'"
                                        >
                                            <b-form-input
                                                :state="
                                                    getValidationState(
                                                        validationContext
                                                    )
                                                "
                                                aria-describedby="FirstName-feedback"
                                                label="FirstName"
                                                :placeholder="
                                                    $t('Enter_FirstName')
                                                "
                                                v-model="employee.name"
                                            ></b-form-input>
                                            <b-form-invalid-feedback
                                                id="FirstName-feedback"
                                                >{{
                                                    validationContext.errors[0]
                                                }}</b-form-invalid-feedback
                                            >
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                                <!-- Address -->
                                <b-col lg="6" md="6" sm="12" class="mb-2">
                                    <validation-provider
                                        name="Address"
                                       
                                        v-slot="validationContext"
                                    >
                                        <b-form-group
                                            :label="$t('Address') + ' ' + '*'"
                                        >
                                            <b-form-input
                                                :state="
                                                    getValidationState(
                                                        validationContext
                                                    )
                                                "
                                                aria-describedby="Address-feedback"
                                                label="Address"
                                                :placeholder="
                                                    $t('Enter_Address')
                                                "
                                                v-model="employee.Address"
                                            ></b-form-input>
                                            <b-form-invalid-feedback
                                                id="Address-feedback"
                                                >{{
                                                    validationContext.errors[0]
                                                }}</b-form-invalid-feedback
                                            >
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>

                       
                                <!-- Email_Address -->
                                <b-col lg="6" md="6" sm="12" class="mb-2">
                                    <b-form-group :label="$t('Email_Address')">
                                        <b-form-input
                                            label="Email_Address"
                                            :placeholder="
                                                $t('Enter_email_address')
                                            "
                                            v-model="employee.email"
                                        ></b-form-input>
                                    </b-form-group>
                                </b-col>

                                <!-- phone -->
                                <b-col lg="6" md="6" sm="12" class="mb-2">
                                    <b-form-group :label="$t('Phone')">
                                        <b-form-input
                                            label="phone"
                                            :placeholder="
                                                $t('Enter_Phone_Number')
                                            "
                                            v-model="employee.phone"
                                        ></b-form-input>
                                    </b-form-group>
                                </b-col>

                                <!-- Salary -->
                                <b-col lg="6" md="6" sm="12" class="mb-2">
                                    <validation-provider
                                        name="Salary"
                                        :rules="{ required: true }"
                                        v-slot="validationContext"
                                    >
                                        <b-form-group
                                            :label="$t('Salary') + ' ' + '*'"
                                        >
                                            <b-form-input
                                                :state="
                                                    getValidationState(
                                                        validationContext
                                                    )
                                                "
                                                aria-describedby="LastName-feedback"
                                                label="Salary"
                                                :placeholder="$t('Salary')"
                                                v-model="employee.salary"
                                                type="number"
                                            ></b-form-input>
                                            <b-form-invalid-feedback
                                                id="LastName-feedback"
                                                >{{
                                                    validationContext.errors[0]
                                                }}</b-form-invalid-feedback
                                            >
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>
                                <!-- currency -->
                                <b-col md="6" class="mb-2">
                                    <validation-provider
                                        name="Currency"
                                        :rules="{ required: true }"
                                    >
                                        <b-form-group
                                            slot-scope="{ valid, errors }"
                                            :label="$t('Currency') + ' ' + '*'"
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
                                                v-model="employee.currency_id"
                                                class="required"
                                                required
                                                @input="Selected_Currency"
                                                :placeholder="
                                                    $t('Choose_Currency')
                                                "
                                                :reduce="(label) => label.value"
                                                :options="
                                                    currencies.map(
                                                        (currency) => ({
                                                            label: currency.code,
                                                            value: currency.id,
                                                        })
                                                    )
                                                "
                                            />
                                            <b-form-invalid-feedback>{{
                                                errors[0]
                                            }}</b-form-invalid-feedback>
                                        </b-form-group>
                                    </validation-provider>
                                </b-col>
                            </b-row>
                        </b-card>
                    </b-col>
                    <b-col md="4">
                        <b-card>
                            <b-row>
                                <b-col md="6">
                                    <label for="personalImage">
                                        {{ $t("Personal_Image") }}
                                        <div class="image-upload">
                                            <input
                                                type="file"
                                                id="personalImage"
                                                ref="personalFileInput"
                                                @change="
                                                    handlePersonalFileChange
                                                "
                                            />
                                            <span id="camera-icon"
                                                ><i class="fa fa-camera"></i
                                            ></span>

                                            <img
                                                v-if="headerImageURL"
                                                :src="headerImageURL"
                                                alt="personal Image"
                                            />
                                            <span
                                                class="cross-icon"
                                                v-if="headerImageURL"
                                                @click.prevent="
                                                    handleRemovePersonalImage
                                                "
                                            >
                                                <i
                                                    class="fa-solid fa-xmark cross-icon-btn"
                                                ></i>
                                            </span>
                                        </div>
                                    </label>
                                </b-col>
                                <b-col md="6">
                                    <label for="tazkira">
                                        {{ $t("Tazkira") }}
                                        <div class="image-upload">
                                            <input
                                                type="file"
                                                id="tazkira"
                                                ref="tazkiraFileInput"
                                                @change="
                                                    handleTazkiraFileChange
                                                "
                                            />
                                            <span id="camera-icon"
                                                ><i class="fa fa-camera"></i
                                            ></span>

                                            <img
                                                v-if="tazkiraImageURL"
                                                :src="tazkiraImageURL"
                                                alt="tazkira"
                                            />
                                            <span
                                                class="cross-icon"
                                                v-if="tazkiraImageURL"
                                                @click.prevent="
                                                    handleRemoveTazkiraImage
                                                "
                                            >
                                                <i
                                                    class="fa-solid fa-xmark cross-icon-btn"
                                                ></i>
                                            </span>
                                        </div>
                                    </label>
                                </b-col>
                                <b-col md="6">
                                    <label for="document">
                                        {{ $t("Other_Document") }}
                                        <div class="image-upload">
                                            <input
                                                type="file"
                                                id="document"
                                                ref="documentFileInput"
                                                @change="
                                                    handleDocumentFileChange
                                                "
                                            />
                                            <span id="camera-icon"
                                                ><i class="fa fa-camera"></i
                                            ></span>

                                            <img
                                                v-if="documentImageURL"
                                                :src="documentImageURL"
                                                alt="document"
                                            />
                                            <span
                                                class="cross-icon"
                                                v-if="documentImageURL"
                                                @click.prevent="
                                                    handleRemoveDocumentImage
                                                "
                                            >
                                                <i
                                                    class="fa-solid fa-xmark cross-icon-btn"
                                                ></i>
                                            </span>
                                        </div>
                                    </label>
                                </b-col>
                            </b-row>
                        </b-card>
                    </b-col>
                    <b-col md="12" class="mt-3">
                        <b-button
                            variant="primary"
                            type="submit"
                            :disabled="SubmitProcessing"
                            >{{ $t("submit") }}</b-button
                        >
                        <div v-once class="typo__p" v-if="SubmitProcessing">
                            <div class="spinner sm spinner-primary mt-3"></div>
                        </div>
                    </b-col>
                </b-row>
            </b-form>
        </validation-observer>
    </div>
</template>

<script>
import NProgress from "nprogress";
import Datepicker from "vuejs-datepicker";
import "@fortawesome/fontawesome-free/css/all.css"; // Import Font Awesome CSS

export default {
    metaInfo: {
        title: "Edit Employee",
    },
    components: {
        Datepicker,
    },
    data() {
        return {
            isLoading: true,
            SubmitProcessing: false,
            data: new FormData(),
           
         
            employee: {},
            // Other data properties
            headerImageURL: null, // Will be set later
            tazkiraImageURL: null,
            documentImageURL: null,
            selectedHeaderFile: null,
        };
    },

    methods: {
        handlePersonalFileChange(event) {
            this.employee.personal_document = event.target.files[0];
            this.headerImageURL = URL.createObjectURL(event.target.files[0]);
        },
        handleRemovePersonalImage() {
            this.headerImageURL = null;
            this.employee.personal_document =null;
            this.$refs.personalFileInput.value = null;
        },
        handleTazkiraFileChange(event) {
            this.employee.tazkira_document = event.target.files[0];
            this.tazkiraImageURL = URL.createObjectURL(event.target.files[0]);
        },
        handleRemoveTazkiraImage() {
            this.tazkiraImageURL = null;
            this.employee.tazkira_document=null;
            this.$refs.tazkiraFileInput.value = null;
        },
        handleDocumentFileChange(event) {
            this.employee.other_document = event.target.files[0];
            this.documentImageURL = URL.createObjectURL(event.target.files[0]);
        },
        handleRemoveDocumentImage() {
            this.documentImageURL = null;
            this.employee.other_document =null;
            this.$refs.documentFileInput.value = null;
        },

        //------------- Submit Validation Edit Employee
        Submit_Employee() {
            this.$refs.Edit_Employee.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Edit_Employee();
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

        //------ Validation State
        getValidationState({ dirty, validated, valid = null }) {
            return dirty || validated ? valid : null;
        },

        formatDate(d) {
            var m1 = d.getMonth() + 1;
            var m2 = m1 < 10 ? "0" + m1 : m1;
            var d1 = d.getDate();
            var d2 = d1 < 10 ? "0" + d1 : d1;
            return [d.getFullYear(), m2, d2].join("-");
        },

        //-------------- Employee Get Elements
        GetElements() {
            let id = this.$route.params.id;
            axios
                .get(`employees/${id}/edit`)
                .then((response) => {
                    this.employee = response.data.employee;
                    this.currencies = response.data.currencies;

                    this.headerImageURL = this.employee.personal_document;
                    this.tazkiraImageURL = this.employee.tazkira_document;
                    this.documentImageURL = this.employee.other_document;
                    this.isLoading = false;
                })
                .catch((response) => {
                    setTimeout(() => {
                        this.isLoading = false;
                    }, 500);
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                });
        },

       

        Selected_Currency(value) {
            if (value === null) {
                this.employee.currency_id = "";
            }
        },

       
        //------------------------------ Edit Employee ------------------------------\\
        Edit_Employee() {
            // Start the progress bar.
            NProgress.start();
            NProgress.set(0.1);
            var self = this;
            self.SubmitProcessing = true;

            // Create a FormData object
            let formData = new FormData();

            // Append the form fields to the FormData object
            formData.append("name", self.employee.name);
            formData.append("phone", self.employee.phone);
            formData.append("address", self.employee.address);
            formData.append("email", self.employee.email);
            formData.append("currency_id", self.employee.currency_id);
            formData.append("salary", self.employee.salary);
            formData.append("type", 'employee');

            // Append the documents (if they exist)
            if (self.employee.other_document) {
                formData.append("other_document", self.employee.other_document);
            }
            if (self.employee.personal_document) {
                formData.append(
                    "personal_document",
                    self.employee.personal_document
                );
            }
            if (self.employee.tazkira_document) {
                formData.append(
                    "tazkira_document",
                    self.employee.tazkira_document
                );
            }

            // Send Data with axios (using FormData and multipart/form-data)
            axios
                .post("/employee/update/" + self.employee.id, formData, {
                    headers: {
                        "Content-Type": "multipart/form-data",
                    },
                })
                .then((response) => {
                    // Complete the progress bar animation
                    NProgress.done();
                    self.SubmitProcessing = false;
                    this.$router.push({ name: "employees" });
                    this.makeToast(
                        "success",
                        this.$t("Updated_in_successfully"),
                        this.$t("Success")
                    );
                })
                .catch((error) => {
                    // Complete the progress bar animation
                    NProgress.done();
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                    self.SubmitProcessing = false;
                });
        },
    }, //end Methods

    //-----------------------------Created function-------------------

    created: function () {
        this.GetElements();
    },
};
</script>
<style>
/* Styles specific to this component go here */

.image-upload {
    position: relative;
    width: 150px;
    height: 150px;
    border: 3px dotted #ccc;
    /* Use dotted border */
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 10px;
    /* Add some spacing between image-upload containers */
}

.image-upload:hover {
    transform: scale(1.1);
}

.image-upload img {
    width: 100%;
    height: 100%;
    cursor: pointer;
}

.image-upload input[type="file"] {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}

/* Camera icon styles */
.image-upload::before {
    content: "";
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 16px;
    height: 16px;
    /* background-image: url('~./camera-icon.png'); Use the require() function to reference the camera icon image */
    background-size: cover;
}

/* Add styles for labels */
.image-upload label {
    display: block;
    text-align: center;
    margin-top: 5px;
}

.headerImage {
    position: absolute;
    top: 0%;
    left: 0%;
}

#camera-icon {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    /* z-index: -1; */
    opacity: 0.2;
    cursor: pointer;
}

#camera-icon i {
    transform: scale(1.7);
}

.cross-icon-btn {
    color: #ffffff;
    font-size: 10px;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

.cross-icon {
    position: absolute;
    top: 5%;
    left: 83%;
    background-color: rgba(215, 199, 199, 0.666);
    width: 20px;
    height: 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 50%;
    cursor: pointer;
}

.cross-icon:hover {
    background-color: rgba(255, 115, 0, 0.43);
}
</style>
