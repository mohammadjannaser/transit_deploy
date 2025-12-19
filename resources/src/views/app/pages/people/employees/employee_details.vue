<template>
    <div class="main-content">
        <div class="d-flex justify-content-between">
            <breadcumb :page="$t('Employee_Details')" :folder="$t('Employee')" />

<div class="mr-5">
                <a href="https://youtu.be/JCb0E-dN87s" target="_blank" v-text="$t('Tutorial')"></a>
            </div>
        </div>
        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>

        <b-row v-if="!isLoading">
            <b-col md="12">
                <!-- <b-card class="card mb-30" header-bg-variant="transparent "> -->

                <b-row>
                    <b-col md="4">
                        <b-card class="custom-card-height">
                            <b-row>
                                <!-- FirstName -->
                                <b-col md="12">
                                    <strong class="lead font-weight-bold"
                                        >{{ $t("Name") }}:</strong
                                    >
                                    <span class="text-muted lead">{{
                                        employee.name
                                    }}</span>
                                </b-col>
                                <!-- LastName -->
                                <b-col md="12">
                                    <strong class="font-weight-bold lead"
                                        >{{ $t("Phone") }}:</strong
                                    >
                                    <span class="text-muted lead">{{
                                        employee.phone
                                    }}</span>
                                </b-col>
                                <!-- Gender -->
                                <b-col md="6">
                                    <strong class="font-weight-bold lead"
                                        >{{ $t("Email_Address") }}:</strong
                                    >
                                    <span class="text-muted lead">{{
                                        employee.email
                                    }}</span>
                                </b-col>
                                <!-- Birth_date -->
                                <b-col md="12">
                                    <strong class="font-weight-bold lead"
                                        >{{ $t("Address") }}:</strong
                                    >
                                    <span class="text-muted lead">{{
                                        employee.address
                                    }}</span>
                                </b-col>
                                <b-col md="6">
                                    <strong class="font-weight-bold lead"
                                        >{{ $t("Salary") }}:</strong
                                    >
                                    <span class="text-muted lead">{{
                                        employee.salary + " " + employee.currency.code
                                    }}</span>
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
                                        <div
                                            class="image-upload position-relative"
                                        >
                                            <!-- Camera icon when no image is available -->
                                            <span
                                                v-if="!headerImageURL"
                                                id="camera-icon"
                                            >
                                                <i class="fa fa-camera"></i>
                                            </span>

                                            <!-- Display image if available -->
                                            <img
                                                v-if="headerImageURL"
                                                :src="headerImageURL"
                                                alt="personal Image"
                                                class="img-fluid"
                                            />

                                            <!-- Download icon (shown when image exists) -->
                                            <span
                                                class="download-icon position-absolute"
                                                v-if="headerImageURL"
                                                @click.prevent="
                                                    downloadImage(
                                                        headerImageURL,
                                                        'personalImage'
                                                    )
                                                "
                                                style="
                                                    top: 10px;
                                                    right: 10px;
                                                    cursor: pointer;
                                                    color: green;
                                                "
                                            >
                                                <i
                                                    class="fa-solid fa-download fa-lg"
                                                ></i>
                                            </span>
                                        </div>
                                    </label>
                                </b-col>

                                <!-- Tazkira Section -->
                                <b-col md="6">
                                    <label for="tazkira">
                                        {{ $t("Tazkira") }}
                                        <div
                                            class="image-upload position-relative"
                                        >
                                            <!-- Camera icon when no image is available -->
                                            <span
                                                v-if="!tazkiraImageURL"
                                                id="camera-icon"
                                            >
                                                <i class="fa fa-camera"></i>
                                            </span>

                                            <!-- Display Tazkira image if available -->
                                            <img
                                                v-if="tazkiraImageURL"
                                                :src="tazkiraImageURL"
                                                alt="tazkira"
                                                class="img-fluid"
                                            />

                                            <!-- Download icon (shown when image exists) -->
                                            <span
                                                class="download-icon position-absolute"
                                                v-if="tazkiraImageURL"
                                                @click.prevent="
                                                    downloadImage(
                                                        tazkiraImageURL,
                                                        'tazkira'
                                                    )
                                                "
                                                style="
                                                    top: 10px;
                                                    right: 10px;
                                                    cursor: pointer;
                                                    color: green;
                                                "
                                            >
                                                <i
                                                    class="fa-solid fa-download fa-lg"
                                                ></i>
                                            </span>
                                        </div>
                                    </label>
                                </b-col>

                                <!-- Other Document Section -->
                                <b-col md="6">
                                    <label for="document">
                                        {{ $t("Other_Document") }}
                                        <div
                                            class="image-upload position-relative"
                                        >
                                            <!-- Camera icon when no image is available -->
                                            <span
                                                v-if="!documentImageURL"
                                                id="camera-icon"
                                            >
                                                <i class="fa fa-camera"></i>
                                            </span>

                                            <!-- Display document image if available -->
                                            <img
                                                v-if="documentImageURL"
                                                :src="documentImageURL"
                                                alt="document"
                                                class="img-fluid"
                                            />

                                            <!-- Download icon (shown when image exists) -->
                                            <span
                                                class="download-icon position-absolute"
                                                v-if="documentImageURL"
                                                @click.prevent="
                                                    downloadImage(
                                                        documentImageURL,
                                                        'document'
                                                    )
                                                "
                                                style="
                                                    top: 10px;
                                                    right: 10px;
                                                    cursor: pointer;
                                                    color: green;
                                                "
                                            >
                                                <i
                                                    class="fa-solid fa-download fa-lg"
                                                ></i>
                                            </span>
                                        </div>
                                    </label>
                                </b-col>
                            </b-row>
                        </b-card>
                    </b-col>
                </b-row>
                <!-- </b-card> -->
            </b-col>
        </b-row>
    </div>
</template>

<script>
import { mapActions, mapGetters } from "vuex";
import Datepicker from "vuejs-datepicker";
import NProgress from "nprogress";
import "@fortawesome/fontawesome-free/css/all.css"; // Import Font Awesome CSS

export default {
    metaInfo: {
        title: "Details Employee",
    },
    components: {
        Datepicker,
    },
    data() {
        return {
            isLoading: true,
            SubmitProcessing: false,
            Submit_Processing_social: false,

            Submit_Processing_Experience: false,
            edit_mode_experience: false,
            totalRows_experiences: "",
            limit_experiences: "10",
            experience_page: 1,

            Submit_Processing_Bank: false,
            edit_mode_account: false,
            totalRows_accounts: "",
            limit_accounts: "10",
            account_page: 1,

            data: new FormData(),
            experiences: [],
            companies: [],
            departments: [],
            designations: [],
            office_shifts: [],
            roles: {},
            employee: {},
            experience: {
                title: "",
                company_name: "",
                employment_type: "",
                location: "",
                start_date: "",
                end_date: "",
                description: "",
            },

            account_bank: {
                bank_name: "",
                bank_branch: "",
                account_no: "",
                note: "",
            },
            headerImageURL: null, // Will be set later
            tazkiraImageURL: null,
            documentImageURL: null,
        };
    },

    computed: {
        ...mapGetters(["currentUser"]),
    },

    methods: {
        downloadImage(imageURL, fileName) {
            const link = document.createElement("a");
            link.href = imageURL;
            link.download = fileName; 
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        },

        //------------------------------ Show Details -------------------------\\
        Get_Details() {
            let id = this.$route.params.id;
            axios
                .get(`employees/${id}`)
                .then((response) => {
                    this.employee = response.data.data;
                    this.headerImageURL = this.employee.personal_document;
                    this.tazkiraImageURL = this.employee.tazkira_document;
                    this.documentImageURL = this.employee.other_document;
                    this.isLoading = false;
                })
                .catch((response) => {
                    this.isLoading = false;
                });
        },
       
    }, //end Methods

    //----------------------------- Created function------------------- \\

    created: function () {
        this.Get_Details();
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
.custom-card-height {
    height: 420px;
    overflow-y: auto; /* Add scroll if content overflows */
}
</style>
