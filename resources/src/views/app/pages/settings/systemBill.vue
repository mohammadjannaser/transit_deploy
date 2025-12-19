<!-- System Setting Component.vue -->
<template>
    <div class="main-content">
        <breadcumb :page="$t('systemBill')" :folder="$t('Settings')" />

        <div
            v-if="isLoading"
            class="loading_page spinner spinner-primary mr-3"
        ></div>
            <div class="d-flex justify-content-end mb-5" v-if="!isLoading">
            <div>
                <v-select
                    v-if="!isLoading"
                    style="min-width: 300px"
                    @input="Selected_Warehouse"
                    v-model="warehouse_id"
                    :reduce="(label) => label.value"
                    :placeholder="$t('Choose_Warehouse')"
                    :options="
                        warehouses.map((warehouses) => ({
                            label: warehouses.name,
                            value: warehouses.id,
                        }))
                    "
                />
            </div>
        </div>
        <b-form v-if="!isLoading">
            <b-row>
                <b-col lg="12" md="12" sm="12">
                    <b-card
                        no-body
                        :header="$t('Customize_your_invoice_here.')"
                    >
                        <b-card-body>
                            <b-row>
                                <b-col md="6" class="form-data">
                                    <label for="headerImage">
                                        <p style="font-weight: 900">
                                            Upload Your Invoice Header
                                        </p>
                                        <p>
                                            To customize your invoice header,
                                            upload an image of your choice, and
                                            it will be displayed at the top of
                                            your invoice with recommended
                                            dimensions of 749 x 100 px.
                                        </p>
                                        <div class="image-upload mt-2">
                                            <input
                                                type="file"
                                                id="headerImage"
                                                ref="headerFileInput"
                                                @change="handleHeaderFileChange"
                                            />
                                            <span id="camera-icon"
                                                ><i class="fa fa-camera"></i
                                            ></span>
                                            <img
                                                v-if="headerImageURL"
                                                :src="headerImageURL"
                                                alt="Header Bill Image"
                                            />
                                            <span
                                                class="cross-icon"
                                                v-if="headerImageURL"
                                                @click.prevent="
                                                    handleRemoveHeaderImage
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
                                    <label for="footerImage">
                                        <p style="font-weight: 900">
                                            Upload Your Invoice Footer
                                        </p>
                                        <p>
                                            To customize your invoice footer,
                                            upload an image of your choice, and
                                            it will be displayed at the bottom
                                            of your invoice with recommended
                                            dimensions of 749 x 100 px.
                                        </p>
                                        <div class="image-upload mt-2">
                                            <input
                                                type="file"
                                                id="footerImage"
                                                ref="footerFileInput"
                                                @change="handleFooterFileChange"
                                            />
                                            <span id="camera-icon"
                                                ><i class="fa fa-camera"></i
                                            ></span>
                                            <img
                                                v-if="footerImageURL"
                                                :src="footerImageURL"
                                                alt="Footer Bill Image"
                                            />
                                            <span
                                                class="cross-icon"
                                                v-if="footerImageURL"
                                                @click.prevent="
                                                    handleRemoveFooterImage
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
                            <div class="buttons">
                                <button
                                    class="btn btn-rounded btn-btn btn-primary btn-icon m-1 btn-sm"
                                    :disabled="submitProcessing"
                                    @click.prevent="uploadImages"
                                >
                                    {{ $t("UploadBillImage") }}
                                </button>

                                <button
                                    class="btn btn-rounded btn-btn btn-danger btn-icon m-1 btn-sm"
                                    :disabled="submitProcessing"
                                    @click.prevent="deleteImages"
                                >
                                    {{ $t("DeleteBillImage") }}
                                </button>
                                <div
                                    v-once
                                    class="typo__p"
                                    v-if="submitProcessing"
                                >
                                    <div
                                        class="spinner sm spinner-primary mt-3"
                                    ></div>
                                </div>
                            </div>

                            <hr />

                            <div class="mt-4">
                                <b-form-group label="Bill">
                                    <v-select
                                        placeholder="Choose Your Bill"
                                        @input="selectItem"
                                        :reduce="(label) => label.value"
                                        v-model="bill.bill_id"
                                        :options="billOptions"
                                    />
                                </b-form-group>

                                <div
                                    v-if="bill.bill_id == 4"
                                    v-for="n in 5"
                                    :key="n"
                                    class="form-group custom-text-group"
                                >
                                    <label :for="'custom_text' + n"
                                        >Custom Text {{ n }}</label
                                    >
                                    <input
                                        dir="auto"
                                        type="text"
                                        class="form-control"
                                        :id="'custom_text' + n"
                                        :placeholder="
                                            'Enter text for Custom Text ' + n
                                        "
                                        v-model="form_data['custom_text' + n]"
                                    />
                                </div>
                                <button
                                    type="button"
                                    class="btn btn-rounded btn-btn btn-primary btn-icon m-1 btn-sm mt-3"
                                    @click="updateBill"
                                >
                                    {{ $t("SetBillType") }}
                                </button>
                            </div>
                        </b-card-body>
                    </b-card>
                </b-col>
            </b-row>
        </b-form>

        <!-- bill with less options English setting -->
        <validation-observer ref="Submit_En_Bill_Sittings" v-if="!isLoading">
            <b-form @submit.prevent="Submit_En_Bill_Sittings">
                <b-row class="mt-5">
                    <b-col lg="12" md="12" sm="12">
                        <b-card no-body :header="$t('get_bill_settings')">
                            <b-card-body>
                                <b-row>
                                    <!-- Note to customer  -->
                                    <b-col lg="12" md="12" sm="12">
                                        <validation-provider
                                            name="note"
                                            :rules="{ required: true }"
                                            v-slot="validationContext"
                                        >
                                            <b-form-group
                                                :label="
                                                    $t('Note_to_customer') +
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
                                                    aria-describedby="note-feedback"
                                                    label="Note to customer"
                                                    :placeholder="
                                                        $t('Note_to_customer')
                                                    "
                                                    v-model="
                                                        get_bill_settings.note_customer
                                                    "
                                                ></b-form-input>
                                                <b-form-invalid-feedback
                                                    id="note-feedback"
                                                    >{{
                                                        validationContext
                                                            .errors[0]
                                                    }}</b-form-invalid-feedback
                                                >
                                            </b-form-group>
                                        </validation-provider>
                                    </b-col>

                                    <!-- Show Phone-->
                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_Phone") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_phone
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>
                                    <!-- Show created by-->
                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_Create_By") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_created_by
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>

                                    <!-- Show Address -->
                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_Address") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_address
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>

                                    <!-- Show Email  -->
                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_Email") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_email
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>

                                    <!-- Show Customer  -->
                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_Customer") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_customer
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>

                                    <!-- Show Tax & Discount  -->
                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_Discount") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_discount
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>
                                    <!-- Show Tax & Discount  -->
                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_Discount_Detail") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_detail_discount
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>
                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_Customer_Phone") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_customer_phone
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>

                                    <!-- Show barcode  -->
                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_barcode") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_barcode
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>

                                    <!-- Show Note_to_customer  -->
                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_Note_to_customer") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_note
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>

                                    <!-- show_shiping -->
                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("show_shiping") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_shiping
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>

                                    <!-- show_current_remains(current Due) -->
                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_Current_Due") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_current_remains
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>

                                    <!-- Show_previous_remains -->
                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_Previous_Remains") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_previous_remains
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>

                                    <!-- Show_total_remains -->
                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_Total_Remains") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_total_remains
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>
                                    <!-- Show price -->
                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_Price") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_price
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>
                                    <!-- Show Unit -->
                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_Unit") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_unit
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>

                                    <!-- Show QTY -->
                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_QTY") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_qty
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>

                                    <!-- Sub Total -->
                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_Sub_Total") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_sub_total
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>

                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_Net_Total") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_net_total
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>

                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_Bill_Total") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_bill_total
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>

                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_Bill_Paid") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_bill_paid
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>

                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_Expiry_Date") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_expiry_date
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>
                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show Manufacture Date") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_manufacture_date
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>
                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show Generic Name") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_generic_name
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>

                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_Batch_No") }}
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    get_bill_settings.show_batch_no
                                                "
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>
                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_Category") }}
                                            <input
                                                type="checkbox"
                                                v-model="get_bill_settings.show_category"
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>

                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("Show_Brand") }}
                                            <input
                                                type="checkbox"
                                                v-model=" get_bill_settings.show_brand"
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>

                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("show_miladi_date") }}
                                            <input
                                                type="checkbox"
                                                v-model="get_bill_settings.show_miladi_date"
                                            />
                                            <span class="slider"></span>
                                        </label>
                                    </b-col>

                                    <b-col md="4" class="mt-3 mb-3">
                                        <label
                                            class="switch switch-primary mr-3"
                                        >
                                            {{ $t("show_hijri_date") }}
                                            <input
                                                type="checkbox"
                                                v-model="get_bill_settings.show_hijri_date"
                                            />
                                            <span class="slider"></span>
                                        </label>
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
import axios from "axios";
import NProgress from "nprogress";
import "@fortawesome/fontawesome-free/css/all.css"; // Import Font Awesome CSS

export default {
    data() {
        return {
            submitProcessing: false,
            form_data: {
                custom_text1: "",
                custom_text2: "",
                custom_text3: "",
                custom_text4: "",
                custom_text5: "",
                custom_text6: "",
            },
            activeImage: null,
            billOptions: [],
            warehouses: [],
            warehouse_id: 1,
            bill: {
                bill_id: null, // You can set a default value here if needed
            },
            // Other data properties
            headerImageURL: null,
            footerImageURL: null,
            selectedHeaderFile: null,
            selectedFooterFile: null,
            bill_images_id: null,
            bill_type: null,

            get_bill_settings: {
                show_qty: "",
                show_unit: "",
                show_price: "",
                show_sub_total: "",
                show_net_total: "",
                show_shiping: "",
                show_discount: "",
                show_customer_phone: "",
                show_detail_discount: "",
                show_bill_total: "",
                show_bill_paid: "",
                show_current_remains: "",
                show_previous_remains: "",
                show_total_remains: "",
                show_created_by: "",

                show_phone: "",
                show_address: "",
                show_email: "",
                note_customer: "",
                show_customer: "",
                show_expiry_date: "",
                show_manufacture_date: "",
                show_batch_no: "",
                show_generic_name: "",
                show_category: "",
                show_brand: "",
                show_barcode: "",
                show_note: "",
                show_miladi_date : "",
                show_hijri_date : ""
            },
        };
    },

    methods: {
        // selectItem() {
        //     this.bill_type = this.bill.bill_id;
        //     // You can call other functions or perform actions based on the selected value
        // },
        handleHeaderFileChange(event) {
            this.selectedHeaderFile = event.target.files[0];
            this.headerImageURL = URL.createObjectURL(this.selectedHeaderFile);
        },

        handleFooterFileChange(event) {
            this.selectedFooterFile = event.target.files[0];
            this.footerImageURL = URL.createObjectURL(this.selectedFooterFile);
        },

        handleRemoveHeaderImage() {
            this.headerImageURL = null;
            this.$refs.headerFileInput.value = null;
        },
        handleRemoveFooterImage() {
            this.footerImageURL = null;
            this.$refs.footerFileInput.value = null;
        },

        //------ Toast
        makeToast(variant, msg, title) {
            this.$root.$bvToast.toast(msg, {
                title: title,
                variant: variant,
                solid: true,
            });
        },
        Selected_Warehouse(value) {
            if (value === null) {
                this.warehouse_id = "";
            }
            this.get_bill_images();
            this.get_pos_Settings();
            this.get_bill_types();
        },

        async updateBill() {
            if (this.bill.bill_id === null) {
                this.makeToast(
                    "warning",
                    this.$t("Choose your bill first"),
                    this.$t("Warning")
                );
                return;
            }

            const formData = new FormData();
            formData.append("id", this.bill_images_id);
            formData.append("warehouse_id", this.warehouse_id);
            formData.append("bill_type", this.bill.bill_id);
            formData.append("texts", JSON.stringify(this.form_data));

            try {
                const response = await axios.post(
                    "/update_bill_images",
                    formData
                );
                this.makeToast(
                    "success",
                    this.$t(response.data.message),
                    this.$t("Success")
                );
                this.get_bill_images();
            } catch (error) {
                console.error("Upload Error:", error.errors);
            }
        },

        uploadImages() {
            this.submitProcessing = true;
            NProgress.start();
            NProgress.set(0.1);
            const formData = new FormData();
            formData.append("headerImage", this.selectedHeaderFile);
            formData.append("footerImage", this.selectedFooterFile);
            formData.append("imagesID", this.bill_images_id);

            axios
                .post("/bill_images", formData)
                .then((response) => {
                    NProgress.done();
                    this.makeToast(
                        "success",
                        this.$t(response.data.message),
                        this.$t("Success")
                    );

                    this.get_bill_images();
                    this.submitProcessing = false;

                    // Clear the selected files and image URLs after successful upload
                    this.selectedHeaderFile = null;
                    this.selectedFooterFile = null;
                    this.headerImageURL = null;
                    this.footerImageURL = null;
                })
                .catch((error) => {
                    NProgress.done();
                    this.submitProcessing = false;
                    this.makeToast(
                        "danger",
                        this.$t(response.data.message),
                        this.$t("Danger")
                    );
                    console.error("Upload Error:", error.errors);
                });
        },

        // deleteImages

        //---------------------------------- delete bill images ----------------\\

        async deleteImages() {
            const formData = new FormData();
            formData.append("id", this.bill_images_id);
            formData.append("warehouse_id", this.warehouse_id);
            this.submitProcessing = true;

            try {
                const response = await axios.post(
                    "delete_bill_images",
                    formData
                );

                this.makeToast(
                    "success",
                    this.$t(response.data.message),
                    this.$t("Success")
                );
                // Clear the selected files and image URLs after successful upload
                this.submitProcessing = false;
                this.selectedHeaderFile = null;
                this.selectedFooterFile = null;
                this.headerImageURL = null;
                this.footerImageURL = null;
            } catch (error) {
                this.submitProcessing = false;
                console.error("Upload Error:", error.errors);
            }
        },

        //---------------------------------- get bill images ----------------\\
        get_bill_images() {
            axios
                .get("get_bill_images?warehouse_id=" + this.warehouse_id)
                .then((response) => {
                    const data = response.data.bill_images[0];
                    console.log('data',data);
                    this.bill_images_id = response.data.bill_images[0].id;
                    this.bill.bill_id = response.data.bill_images[0].bill_type;

                    this.form_data = response.data.custom_text;

                    if (data.header_image) {
                        this.headerImageURL =
                            "/images/headers/" + data.header_image;
                    }
                    else{
                        this.headerImageURL=null;
                    }
                    if (data.footer_image) {
                        this.footerImageURL =
                            "/images/footers/" + data.footer_image;
                    }else{
                        this.footerImageURL=null;

                    }
                })
                .catch((error) => {
                    setTimeout(() => {
                        this.isLoading = false;
                    }, 500);
                });
        },

        // bill option permissions start here
        //------------- Submit Validation Pos Setting
        Submit_Pos_Settings() {
            this.$refs.Submit_Pos_Settings.validate().then((success) => {
                if (!success) {
                    this.makeToast(
                        "danger",
                        this.$t("Please_fill_the_form_correctly"),
                        this.$t("Failed")
                    );
                } else {
                    this.Update_Pos_Settings();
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

        //---------------------------------- Update_Pos_Settings ----------------\\

        Submit_En_Bill_Sittings() {
            NProgress.start();
            NProgress.set(0.1);
            axios
                .put("update_Custom_Bill_settings/" + this.get_bill_settings.id,
                    {
                        show_qty: this.get_bill_settings.show_qty,
                        show_unit: this.get_bill_settings.show_unit,
                        show_price: this.get_bill_settings.show_price,
                        show_sub_total: this.get_bill_settings.show_sub_total,
                        show_net_total: this.get_bill_settings.show_net_total,
                        show_shiping: this.get_bill_settings.show_shiping,
                        show_discount: this.get_bill_settings.show_discount,
                        show_detail_discount: this.get_bill_settings.show_detail_discount,
                        show_customer_phone: this.get_bill_settings.show_customer_phone,
                        show_bill_total: this.get_bill_settings.show_bill_total,
                        show_bill_paid: this.get_bill_settings.show_bill_paid,
                        show_current_remains:
                            this.get_bill_settings.show_current_remains,
                        show_previous_remains:
                            this.get_bill_settings.show_previous_remains,
                        show_total_remains:
                            this.get_bill_settings.show_total_remains,
                        show_phone: this.get_bill_settings.show_phone,
                        show_address: this.get_bill_settings.show_address,
                        show_email: this.get_bill_settings.show_email,
                        show_created_by: this.get_bill_settings.show_created_by,
                        note_customer: this.get_bill_settings.note_customer,
                        show_customer: this.get_bill_settings.show_customer,
                        show_expiry_date:
                            this.get_bill_settings.show_expiry_date,
                        show_manufacture_date:
                            this.get_bill_settings.show_manufacture_date,
                        show_batch_no: this.get_bill_settings.show_batch_no,
                        show_generic_name:
                            this.get_bill_settings.show_generic_name,
                        show_category: this.get_bill_settings.show_category,
                        show_brand: this.get_bill_settings.show_brand,
                        show_barcode: this.get_bill_settings.show_barcode,
                        show_note: this.get_bill_settings.show_note,
                        show_miladi_date : this.get_bill_settings.show_miladi_date,
                        show_hijri_date : this.get_bill_settings.show_hijri_date,
                    }
                )
                .then((response) => {
                    Fire.$emit("Event_Pos_Settings");
                    this.makeToast(
                        "success",
                        this.$t("Successfully_Updated"),
                        this.$t("Success")
                    );
                    NProgress.done();
                })
                .catch((error) => {
                    NProgress.done();
                    this.makeToast(
                        "danger",
                        this.$t("InvalidData"),
                        this.$t("Failed")
                    );
                });
        },

        //---------------------------------- Get_pos_Settings ----------------\\
        get_pos_Settings() {
            axios
                .get("get_bill_Settings?warehouse_id=" + this.warehouse_id)
                .then((response) => {
                    this.get_bill_settings = response.data.custom_bill_setting;

                    this.isLoading = false;
                })
                .catch((error) => {
                    this.isLoading = false;
                });
        },
        get_bill_types() {
            axios
                .get("get_bill_types")
                .then((response) => {
                    this.billOptions = response.data;

                    this.isLoading = false;
                })
                .catch((error) => {
                    this.isLoading = false;
                });
        },
        Get_Warehouses() {
            NProgress.start();
            NProgress.set(0.1);
            axios
                .get("getWarehouses")
                .then((response) => {
                    this.warehouses = response.data.warehouses;
                })
                .catch((response) => {
                    NProgress.done();
                });
        },

        // bill option permissions end here
    },

    created: function () {
        this.get_bill_images();
        this.get_pos_Settings();
        this.get_bill_types();
        this.Get_Warehouses();
    },
};
</script>

<style>
/* Bill Container */
#bill-container {
    width: 800px;
    margin: 20px auto;
    border: 1px solid #ccc;
    border-radius: 10px;
    padding: 20px;
    font-family: Arial, sans-serif;
    background-color: #f9f9f9;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

/* Header Section */
.bill-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #ddd;
    padding-bottom: 15px;
    margin-bottom: 20px;
}

.logo {
    width: 100px;
    height: auto;
}

.bill-title {
    font-size: 24px;
    font-weight: bold;
    text-align: center;
    flex-grow: 1;
}

/* Footer Section */
.bill-footer {
    text-align: center;
    font-size: 14px;
    color: #555;
    border-top: 1px solid #ddd;
    padding-top: 15px;
}
/* Styles specific to this component go here */

.image-upload {
    position: relative;
    width: 100%;
    min-width: 300px;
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
